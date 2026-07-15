<x-layouts::app :title="__('Account Manager')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div>
                <flux:heading size="xl">Account Manager</flux:heading>
                <flux:text class="mt-1">Kelola data Account Manager</flux:text>
            </div>
            <flux:button href="{{ route('admin.users.create') }}" variant="primary" icon="plus" wire:navigate>
                Tambah AM
            </flux:button>
        </div>

        {{-- Flash --}}
        @if(session('success'))
            <div class="flex items-center gap-3 px-4 py-3 rounded-lg bg-green-500/10 border border-green-500/20 text-green-400 text-sm">
                <flux:icon name="check-circle" class="w-5 h-5 flex-shrink-g-0"/>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="flex items-center gap-3 px-4 py-3 rounded-lg bg-red-500/10 border border-red-500/20 text-red-400 text-sm">
                <flux:icon name="x-circle" class="w-5 h-5 flex-shrink-g-0"/>
                {{ session('error') }}
            </div>
        @endif

        {{-- Filter --}}
        <div class="flex gap-3">
            <form method="GET" class="flex gap-3 flex-1">
                <flux:input
                    name="search"
                    placeholder="Cari nama, NIK, atau email..."
                    :value="request('search')"
                    icon="magnifying-glass"
                    class="flex-1"
                />
                <flux:select name="role" class="w-40">
                    <option value="">Semua Role</option>
                    <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                    <option value="am"    @selected(request('role') === 'am')>AM</option>
                    <option value="user"  @selected(request('role') === 'user')>User</option>
                </flux:select>
                <flux:select name="status" class="w-40">
                    <option value="">Semua Status</option>
                    <option value="active" @selected(request('status') === 'active')>Aktif</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
                </flux:select>
                <flux:button type="submit" variant="filled">Filter</flux:button>
                @if(request()->hasAny(['search','role','status']))
                    <flux:button href="{{ route('admin.users.index') }}" variant="ghost">Reset</flux:button>
                @endif
            </form>
        </div>

        {{-- Tabel --}}
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-hidden">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800/50">
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">NIK</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">Nama</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">Email</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">Role</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">Telegram</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse($users as $user)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                            <td class="px-4 py-3 font-mono text-xs text-zinc-500">{{ $user->nik }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-red-100 dark:bg-red-950 flex items-center justify-center flex-shrink-g-0">
                                        <span class="text-xs font-semibold text-red-600 dark:text-red-400">
                                            {{ strtoupper(substr($user->name, 0, 2)) }}
                                        </span>
                                    </div>
                                    <span class="font-medium text-zinc-900 dark:text-zinc-100">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-zinc-500">{{ $user->email }}</td>
                            <td class="px-4 py-3">
                                @if($user->role === 'admin')
                                    <flux:badge color="red" size="sm">Admin</flux:badge>
                                @elseif($user->role === 'am')
                                    <flux:badge color="blue" size="sm">AM</flux:badge>
                                @else
                                    <flux:badge color="zinc" size="sm">User</flux:badge>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-zinc-500 text-xs">
                                @if($user->telegram_chat_id)
                                    <div class="flex items-center gap-1.5">
                                        <flux:icon name="chat-bubble-left-ellipsis" class="w-3.5 h-3.5 text-blue-400"/>
                                        <span>{{ $user->telegram_chat_id }}</span>
                                    </div>
                                    @if($user->telegram_username)
                                        <p class="text-zinc-400">{{ $user->telegram_username }}</p>
                                    @endif
                                @else
                                    <span class="text-zinc-300">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($user->is_active)
                                    <flux:badge color="green" size="sm">Aktif</flux:badge>
                                @else
                                    <flux:badge color="zinc" size="sm">Nonaktif</flux:badge>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <flux:button
                                        href="{{ route('admin.users.edit', $user) }}"
                                        size="sm" variant="ghost" icon="pencil"
                                        wire:navigate>
                                    </flux:button>

                                    @if($user->id !== auth()->id())
                                        {{-- Toggle Active --}}
                                        <form method="POST" action="{{ route('admin.users.toggle-active', $user) }}">
                                            @csrf @method('PATCH')
                                            <flux:button type="submit" size="sm" variant="ghost"
                                                icon="{{ $user->is_active ? 'eye-slash' : 'eye' }}"
                                                class="{{ $user->is_active ? 'text-yellow-500' : 'text-green-500' }}">
                                            </flux:button>
                                        </form>

                                        {{-- Delete --}}
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                            onsubmit="return confirm('Hapus user {{ $user->name }}?')">
                                            @csrf @method('DELETE')
                                            <flux:button type="submit" size="sm" variant="ghost"
                                                icon="trash" class="text-red-500">
                                            </flux:button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-zinc-400">
                                <flux:icon name="users" class="w-10 h-10 mx-auto mb-3 opacity-30"/>
                                <p>Belum ada data user</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if($users->hasPages())
                <div class="px-4 py-3 border-t border-zinc-100 dark:border-zinc-800">
                    {{ $users->links() }}
                </div>
            @endif
        </div>

    </div>
</x-layouts::app>