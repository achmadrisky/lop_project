<x-layouts::app :title="__('Data Project')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div>
            <flux:heading size="xl">Data Project</flux:heading>
            <flux:text class="mt-1">Lihat semua data project LOP</flux:text>
        </div>

        {{-- Filter --}}
        <form method="GET" class="flex gap-3 flex-wrap">
            <flux:input name="search" placeholder="Cari ID LOP, nama project, pelanggan..."
                :value="request('search')" icon="magnifying-glass" class="flex-1 min-w-48"/>
            <flux:select name="status" class="w-36">
                <option value="">Semua Status</option>
                @foreach(['Draft','Prospek','Pipeline','WIN','LOSS','HOLD','Cancel'] as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
                @endforeach
            </flux:select>
            <flux:select name="bulan" class="w-36">
                <option value="">Semua Bulan</option>
                @foreach([1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',
                           7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember']
                           as $num => $nama)
                    <option value="{{ $num }}" @selected(request('bulan') == $num)>{{ $nama }}</option>
                @endforeach
            </flux:select>
            <flux:select name="tahun" class="w-28">
                <option value="">Tahun</option>
                @foreach(range(now()->year, 2024) as $y)
                    <option value="{{ $y }}" @selected(request('tahun') == $y)>{{ $y }}</option>
                @endforeach
            </flux:select>
            <flux:button type="submit" variant="filled">Filter</flux:button>
            @if(request()->hasAny(['search','status','bulan','tahun']))
                <flux:button href="{{ route('user.projects') }}" variant="ghost">Reset</flux:button>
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
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">Funnel</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">Status</th>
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
                            <td class="px-4 py-3 max-w-[160px]">
                                <p class="truncate font-medium text-zinc-900 dark:text-zinc-100">{{ $project->customer->nama_cc }}</p>
                            </td>
                            <td class="px-4 py-3 max-w-[200px]">
                                <p class="truncate text-zinc-700 dark:text-zinc-300">{{ $project->nama_project }}</p>
                            </td>
                            <td class="px-4 py-3 text-zinc-500 text-xs">{{ $project->accountManager->name }}</td>
                            <td class="px-4 py-3">
                                @if($project->latestUpdate?->funnel_mytens)
                                    <flux:badge
                                        color="{{ $project->latestUpdate->funnel_mytens === 'F5' ? 'green' : 'blue' }}"
                                        size="sm">
                                        {{ $project->latestUpdate->funnel_mytens }}
                                    </flux:badge>
                                @else
                                    <span class="text-zinc-400 text-xs">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($project->latestUpdate?->status_project)
                                    <flux:badge color="{{ $statusColor }}" size="sm">
                                        {{ $project->latestUpdate->status_project }}
                                    </flux:badge>
                                @else
                                    <span class="text-zinc-400 text-xs">—</span>
                                @endif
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