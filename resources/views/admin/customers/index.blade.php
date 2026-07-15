<x-layouts::app :title="__('Pelanggan')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div class="flex items-center justify-between">
            <div>
                <flux:heading size="xl">Pelanggan</flux:heading>
                <flux:text class="mt-1">Kelola data Corporate Customer</flux:text>
            </div>
            <flux:button href="{{ route('admin.customers.create') }}" variant="primary" icon="plus" wire:navigate>
                Tambah Pelanggan
            </flux:button>
        </div>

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
        <form method="GET" class="flex gap-3">
            <flux:input
                name="search"
                placeholder="Cari nama atau NIPNAS..."
                :value="request('search')"
                icon="magnifying-glass"
                class="flex-1"
            />
            <flux:button type="submit" variant="filled">Cari</flux:button>
            @if(request('search'))
                <flux:button href="{{ route('admin.customers.index') }}" variant="ghost">Reset</flux:button>
            @endif
        </form>

        {{-- Tabel --}}
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-hidden">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800/50">
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">NIPNAS</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">Nama CC</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">PIC</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">Total Project</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse($customers as $customer)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                            <td class="px-4 py-3 font-mono text-xs text-zinc-500">{{ $customer->nipnas }}</td>
                            <td class="px-4 py-3 font-medium text-zinc-900 dark:text-zinc-100">
                                {{ $customer->nama_cc }}
                                @if($customer->alamat)
                                    <p class="text-xs text-zinc-400 font-normal mt-0.5">{{ Str::limit($customer->alamat, 50) }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-zinc-500">
                                {{ $customer->pic_name ?? '—' }}
                                @if($customer->pic_phone)
                                    <p class="text-xs text-zinc-400">{{ $customer->pic_phone }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <flux:badge color="zinc" size="sm">{{ $customer->projects_count }} project</flux:badge>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <flux:button
                                        href="{{ route('admin.customers.edit', $customer) }}"
                                        size="sm" variant="ghost" icon="pencil" wire:navigate>
                                    </flux:button>
                                    @if($customer->projects_count === 0)
                                        <form method="POST" action="{{ route('admin.customers.destroy', $customer) }}"
                                            onsubmit="return confirm('Hapus pelanggan {{ $customer->nama_cc }}?')">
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
                            <td colspan="5" class="px-4 py-12 text-center text-zinc-400">
                                <flux:icon name="building-office" class="w-10 h-10 mx-auto mb-3 opacity-30"/>
                                <p>Belum ada data pelanggan</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if($customers->hasPages())
                <div class="px-4 py-3 border-t border-zinc-100 dark:border-zinc-800">
                    {{ $customers->links() }}
                </div>
            @endif
        </div>

    </div>
</x-layouts::app>