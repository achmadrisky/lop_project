<x-layouts::app :title="__('Project LOP')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div class="flex items-center justify-between">
            <div>
                <flux:heading size="xl">Project LOP</flux:heading>
                <flux:text class="mt-1">Kelola semua data Letter of Project</flux:text>
            </div>
            <div class="flex items-center gap-3">
                {{-- Form Export --}}
                <form method="GET" action="{{ route('admin.projects.export') }}"
                    class="flex items-center gap-2">
                    <flux:select name="bulan" class="w-32">
                        @foreach([
                            1=>'Januari', 2=>'Februari', 3=>'Maret', 4=>'April',
                            5=>'Mei', 6=>'Juni', 7=>'Juli', 8=>'Agustus',
                            9=>'September', 10=>'Oktober', 11=>'November', 12=>'Desember'
                        ] as $num => $nama)
                            <option value="{{ $num }}" @selected(now()->month == $num)>{{ $nama }}</option>
                        @endforeach
                    </flux:select>
                    <flux:select name="tahun" class="w-24">
                        @foreach(range(now()->year, 2024) as $tahun)
                            <option value="{{ $tahun }}">{{ $tahun }}</option>
                        @endforeach
                    </flux:select>
                    <flux:button type="submit" variant="filled" icon="arrow-down-tray">
                        Export Excel
                    </flux:button>
                </form>

                <flux:button href="{{ route('admin.projects.create') }}"
                    variant="primary" icon="plus" wire:navigate>
                    Tambah Project
                </flux:button>
            </div>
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
        <form method="GET" class="flex gap-3 flex-wrap">
            <flux:input
                name="search"
                placeholder="Cari ID LOP, nama project, pelanggan..."
                :value="request('search')"
                icon="magnifying-glass"
                class="flex-1 min-w-48"
            />
            <flux:select name="am_id" class="w-48">
                <option value="">Semua AM</option>
                @foreach($ams as $am)
                    <option value="{{ $am->id }}" @selected(request('am_id') == $am->id)>
                        {{ $am->name }}
                    </option>
                @endforeach
            </flux:select>
            <flux:select name="status" class="w-36">
                <option value="">Semua Status</option>
                @foreach(['Draft','Prospek','Pipeline','WIN','LOSS','HOLD','Cancel'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </flux:select>
            <flux:select name="bulan" class="w-36">
                <option value="">Semua Bulan</option>
                @foreach(['1'=>'Januari','2'=>'Februari','3'=>'Maret','4'=>'April','5'=>'Mei','6'=>'Juni','7'=>'Juli','8'=>'Agustus','9'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'] as $num => $nama)
                    <option value="{{ $num }}" @selected(request('bulan') == $num)>{{ $nama }}</option>
                @endforeach
            </flux:select>
            <flux:select name="tahun" class="w-28">
                <option value="">Tahun</option>
                @foreach(range(now()->year, 2024) as $tahun)
                    <option value="{{ $tahun }}" @selected(request('tahun') == $tahun)>{{ $tahun }}</option>
                @endforeach
            </flux:select>
            <flux:button type="submit" variant="filled">Filter</flux:button>
            @if(request()->hasAny(['search','am_id','status','bulan','tahun']))
                <flux:button href="{{ route('admin.projects.index') }}" variant="ghost">Reset</flux:button>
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
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">AM</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">Funnel</th>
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
                        @endphp
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                            <td class="px-4 py-3 font-mono text-xs text-zinc-500">{{ $project->id_lop }}</td>
                            <td class="px-4 py-3 text-zinc-700 dark:text-zinc-300 max-w-0[160px]">
                                <p class="truncate font-medium">{{ $project->customer->nama_cc }}</p>
                                <p class="text-xs text-zinc-400">{{ $project->customer->nipnas }}</p>
                            </td>
                            <td class="px-4 py-3 text-zinc-700 dark:text-zinc-300 max-w-0[200px]">
                                <p class="truncate">{{ $project->nama_project }}</p>
                                <p class="text-xs text-zinc-400">{{ $project->bud->kode }} · {{ $project->segmen->kode }}</p>
                            </td>
                            <td class="px-4 py-3 text-zinc-500 text-xs">{{ $project->accountManager->name }}</td>
                            <td class="px-4 py-3">
                                @if($project->latestUpdate?->status_project)
                                    <flux:badge color="{{ $statusColor }}" size="sm">
                                        {{ $project->latestUpdate->status_project }}
                                    </flux:badge>
                                @else
                                    <span class="text-zinc-400 text-xs">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($project->latestUpdate?->funnel_mytens)
                                    <flux:badge color="blue" size="sm">{{ $project->latestUpdate->funnel_mytens }}</flux:badge>
                                @else
                                    <span class="text-zinc-400 text-xs">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <flux:button
                                        href="{{ route('admin.projects.show', $project) }}"
                                        size="sm" variant="ghost" icon="eye" wire:navigate/>
                                    <flux:button
                                        href="{{ route('admin.projects.create-update', $project) }}"
                                        size="sm" variant="ghost" icon="arrow-trending-up" wire:navigate/>
                                    <flux:button
                                        href="{{ route('admin.projects.edit', $project) }}"
                                        size="sm" variant="ghost" icon="pencil" wire:navigate/>
                                    <form method="POST" action="{{ route('admin.projects.destroy', $project) }}"
                                        onsubmit="return confirm('Hapus project {{ $project->id_lop }}?')">
                                        @csrf @method('DELETE')
                                        <flux:button type="submit" size="sm" variant="ghost"
                                            icon="trash" class="text-red-500"/>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center text-zinc-400">
                                <flux:icon name="document-text" class="w-10 h-10 mx-auto mb-3 opacity-30"/>
                                <p>Belum ada data project</p>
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