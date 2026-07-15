<x-layouts::app :title="__('Project Saya')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div class="flex items-center justify-between">
            <div>
                <flux:heading size="xl">Project Saya</flux:heading>
                <flux:text class="mt-1">Daftar semua project yang Anda kelola</flux:text>
            </div>
            <flux:button href="{{ route('am.projects.create') }}" variant="primary" icon="plus" wire:navigate>
                Tambah Project
            </flux:button>
        </div>

        @if(session('success'))
            <div class="flex items-center gap-3 px-4 py-3 rounded-lg bg-green-500/10 border border-green-500/20 text-green-400 text-sm">
                <flux:icon name="check-circle" class="w-5 h-5 flex-shrink-0"/>
                {{ session('success') }}
            </div>
        @endif

        {{-- Filter --}}
        <form method="GET" class="flex gap-3 flex-wrap">
            <flux:input name="search" placeholder="Cari ID LOP, nama project, pelanggan..."
                :value="request('search')" icon="magnifying-glass" class="flex-1 min-w-48"/>
            <flux:select name="funnel" class="w-32">
                <option value="">Semua Funnel</option>
                @foreach(['F1','F2','F3','F4','F5'] as $f)
                    <option value="{{ $f }}" @selected(request('funnel') === $f)>{{ $f }}</option>
                @endforeach
            </flux:select>
            <flux:select name="status" class="w-36">
                <option value="">Semua Status</option>
                @foreach(['Draft','Prospek','Pipeline','WIN','LOSS','HOLD','Cancel'] as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
                @endforeach
            </flux:select>
            <flux:button type="submit" variant="filled">Filter</flux:button>
            @if(request()->hasAny(['search','funnel','status']))
                <flux:button href="{{ route('am.projects.index') }}" variant="ghost">Reset</flux:button>
            @endif
        </form>

        {{-- Tabel --}}
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-hidden">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800/50">
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">ID LOP</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">Pelanggan</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">Nama Project</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">Funnel</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse($projects as $project)
                        @php
                            $statusColor = match($project->latestUpdate?->status_project) {
                                'WIN'      => 'green',
                                'LOSS'     => 'red',
                                'HOLD'     => 'yellow',
                                'Cancel'   => 'zinc',
                                'Pipeline' => 'purple',
                                'Prospek'  => 'blue',
                                default    => 'zinc',
                            };
                            $isF5 = $project->latestUpdate?->funnel_mytens === 'F5';
                        @endphp
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                            <td class="px-4 py-3 font-mono text-xs text-zinc-500">{{ $project->id_lop }}</td>
                            <td class="px-4 py-3 max-w-[160px]">
                                <p class="truncate font-medium text-zinc-900 dark:text-zinc-100">{{ $project->customer->nama_cc }}</p>
                                <p class="text-xs text-zinc-400">{{ $project->customer->nipnas }}</p>
                            </td>
                            <td class="px-4 py-3 max-w-[200px]">
                                <p class="truncate text-zinc-700 dark:text-zinc-300">{{ $project->nama_project }}</p>
                            </td>
                            <td class="px-4 py-3">
                                @if($project->latestUpdate?->funnel_mytens)
                                    <div class="flex items-center gap-1.5">
                                        <flux:badge color="{{ $isF5 ? 'green' : 'blue' }}" size="sm">
                                            {{ $project->latestUpdate->funnel_mytens }}
                                        </flux:badge>
                                        @if(!$isF5)
                                            <flux:icon name="bell" class="w-3 h-3 text-yellow-500"/>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-xs text-zinc-400">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($project->latestUpdate?->status_project)
                                    <flux:badge color="{{ $statusColor }}" size="sm">
                                        {{ $project->latestUpdate->status_project }}
                                    </flux:badge>
                                @else
                                    <span class="text-xs text-zinc-400">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <flux:button href="{{ route('am.projects.show', $project) }}"
                                        size="sm" variant="ghost" icon="eye" wire:navigate/>
                                    <flux:button href="{{ route('am.projects.create-update', $project) }}"
                                        size="sm" variant="primary" icon="plus-circle" wire:navigate>
                                        Update
                                    </flux:button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-zinc-400">
                                <flux:icon name="document-text" class="w-10 h-10 mx-auto mb-3 opacity-30"/>
                                <p>Belum ada project</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if($projects->hasPages())
                <div class="px-4 py-3 border-t border-zinc-100 dark:border-zinc-800">
                    {{ $projects->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts::app>