<x-layouts::app :title="__('Dashboard Admin')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div>
                <flux:heading size="xl">Dashboard</flux:heading>
                <flux:text class="mt-1">
                    Monitoring LOP — {{ \Carbon\Carbon::create()->month($bulanIni)->isoFormat('MMMM') }} {{ $tahunIni }}
                </flux:text>
            </div>
            <div class="flex items-center gap-3">
                {{-- Filter Periode --}}
               <form method="GET" class="flex items-center gap-3">
                   <flux:select name="bulan" class="w-36">
                       @foreach([
                           1=>'Januari', 2=>'Februari', 3=>'Maret', 4=>'April',
                           5=>'Mei', 6=>'Juni', 7=>'Juli', 8=>'Agustus',
                           9=>'September', 10=>'Oktober', 11=>'November', 12=>'Desember'
                       ] as $num => $nama)
                           <option value="{{ $num }}" @selected($bulanIni == $num)>{{ $nama }}</option>
                       @endforeach
                   </flux:select>
                   <flux:select name="tahun" class="w-28">
                       @foreach(range(now()->year, 2024) as $tahun)
                           <option value="{{ $tahun }}" @selected($tahunIni == $tahun)>{{ $tahun }}</option>
                       @endforeach
                   </flux:select>
                   <flux:button type="submit" variant="filled" icon="funnel">Filter</flux:button>
               </form>
                <div class="flex items-center gap-3">
                    {{-- Export bulan ini --}}
                    <flux:button
                        href="{{ route('admin.projects.export', ['bulan' => $bulanIni, 'tahun' => $tahunIni]) }}"
                        icon="arrow-down-tray">
                        Export Excel
                    </flux:button>

                    {{-- Trigger N8N --}}
                    <form method="POST" action="{{ route('admin.n8n.trigger') }}">
                        @csrf
                        <input type="hidden" name="bulan" value="{{ $bulanIni }}">
                        <input type="hidden" name="tahun" value="{{ $tahunIni }}">
                        <flux:button type="submit" variant="primary" icon="bell">
                            Kirim Notifikasi
                        </flux:button>
                    </form>
                </div>
            </div>
        </div>



        @if(session('success'))
            <div class="flex items-center gap-3 px-4 py-3 rounded-lg bg-green-500/10 border border-green-500/20 text-green-400 text-sm">
                <flux:icon name="check-circle" class="w-5 h-5 flex-flex-shrink-g-0"/>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="flex items-center gap-3 px-4 py-3 rounded-lg bg-red-500/10 border border-red-500/20 text-red-400 text-sm">
                <flux:icon name="x-circle" class="w-5 h-5 flex-flex-shrink-g-0"/>
                {{ session('error') }}
            </div>
        @endif

 {{-- Stat Cards --}}
<div class="grid grid-cols-2 md:grid-cols-5 gap-4">

    {{-- Total Project --}}
    <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-5">
        <div class="flex items-center justify-between mb-3">
            <flux:text size="sm" class="text-zinc-500">Total Project</flux:text>
            <div class="w-8 h-8 bg-blue-500/10 rounded-lg flex items-center justify-center">
                <flux:icon name="document-text" class="w-4 h-4 text-blue-500"/>
            </div>
        </div>
        <p class="text-3xl font-bold text-zinc-900 dark:text-zinc-100">{{ $totalProject }}</p>
        <flux:text size="sm" class="text-zinc-400 mt-1">{{ $totalCustomer }} pelanggan</flux:text>
    </div>

    {{-- F5 WIN --}}
    <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-5">
        <div class="flex items-center justify-between mb-3">
            <flux:text size="sm" class="text-zinc-500">F5 — Billing Complete</flux:text>
            <div class="w-8 h-8 bg-green-500/10 rounded-lg flex items-center justify-center">
                <flux:icon name="check-badge" class="w-4 h-4 text-green-500"/>
            </div>
        </div>
        <p class="text-3xl font-bold text-green-600">{{ $totalF5 }}</p>
        <flux:text size="sm" class="text-zinc-400 mt-1">contract signed</flux:text>
    </div>

    {{-- Aktif F0-F4 --}}
    <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-5">
        <div class="flex items-center justify-between mb-3">
            <flux:text size="sm" class="text-zinc-500">Aktif (F0–F4)</flux:text>
            <div class="w-8 h-8 bg-purple-500/10 rounded-lg flex items-center justify-center">
                <flux:icon name="arrow-trending-up" class="w-4 h-4 text-purple-500"/>
            </div>
        </div>
        <p class="text-3xl font-bold text-purple-600">{{ $totalAktif }}</p>
        <flux:text size="sm" class="text-zinc-400 mt-1">sedang berjalan</flux:text>
    </div>

    {{-- Cancel --}}
    <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-5">
        <div class="flex items-center justify-between mb-3">
            <flux:text size="sm" class="text-zinc-500">Cancel</flux:text>
            <div class="w-8 h-8 bg-red-500/10 rounded-lg flex items-center justify-center">
                <flux:icon name="x-circle" class="w-4 h-4 text-red-500"/>
            </div>
        </div>
        <p class="text-3xl font-bold text-red-500">{{ $totalCancel }}</p>
        <flux:text size="sm" class="text-zinc-400 mt-1">project dibatalkan</flux:text>
    </div>

    {{-- Belum Update --}}
    <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-5">
        <div class="flex items-center justify-between mb-3">
            <flux:text size="sm" class="text-zinc-500">Belum Update</flux:text>
            <div class="w-8 h-8 bg-yellow-500/10 rounded-lg flex items-center justify-center">
                <flux:icon name="exclamation-triangle" class="w-4 h-4 text-yellow-500"/>
            </div>
        </div>
        <p class="text-3xl font-bold text-yellow-600">{{ $belumUpdate }}</p>
        <flux:text size="sm" class="text-zinc-400 mt-1">bulan {{ \Carbon\Carbon::create()->month($bulanIni)->isoFormat('MMMM') }}</flux:text>
    </div>

</div>

        {{-- Charts --}}
        <div class="grid grid-cols-3 gap-6">

            {{-- Chart: Distribusi Funnel Bulan Ini --}}
            <div class="col-span-2 rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6 flex flex-col">
                <div class="flex items-center justify-between mb-1">
                    <flux:heading size="lg">Distribusi Funnel</flux:heading>
                    <flux:badge color="zinc" size="sm">{{ $chartData['periode'] }}</flux:badge>
                </div>
                <flux:text size="sm" class="text-zinc-400 mb-4">
                    Jumlah project per funnel pada periode ini
                </flux:text>
                <div class="relative flex-1 min-h-[260px]">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>

            {{-- Chart: Funnel --}}
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6 flex flex-col">
                <div class="flex items-center justify-between mb-1">
                    <flux:heading size="lg">Distribusi Funnel</flux:heading>
                    {{-- Badge perlu reminder --}}
                    @if($perluReminder > 0)
                        <flux:badge color="yellow" size="sm">{{ $perluReminder }} perlu reminder</flux:badge>
                    @endif
                </div>
                <flux:text size="sm" class="text-zinc-400 mb-4">
                    {{ \Carbon\Carbon::create()->month($bulanIni)->isoFormat('MMMM') }} {{ $tahunIni }}
                </flux:text>

                {{-- Kalau semua data 0, tampilkan pesan --}}
                @if(array_sum($funnelData) === 0)
                    <div class="flex-1 flex items-center justify-center min-h-[200px]">
                        <div class="text-center">
                            <flux:icon name="chart-pie" class="w-10 h-10 mx-auto mb-2 text-zinc-300"/>
                            <flux:text size="sm" class="text-zinc-400">Belum ada data funnel bulan ini</flux:text>
                        </div>
                    </div>
                @else
                    <div class="relative h-[200px] flex items-center justify-center">
                        <canvas id="funnelChart"></canvas>
                    </div>
                @endif

                {{-- Legend dengan keterangan N8N --}}
                <div class="mt-4 space-y-2 border-t border-zinc-100 dark:border-zinc-800 pt-4">
                    @php
                        $funnelConfig = [
                            'F0' => ['color' => 'bg-gray-500',   'badge' => 'zinc',   'label' => 'F0 — Lead'],
                            'F1' => ['color' => 'bg-blue-500',   'badge' => 'blue',   'label' => 'F1 — Opportunity'],
                            'F2' => ['color' => 'bg-indigo-500', 'badge' => 'blue',   'label' => 'F2 — Solution Mgmt'],
                            'F3' => ['color' => 'bg-purple-500', 'badge' => 'purple', 'label' => 'F3 — Bidding'],
                            'F4' => ['color' => 'bg-yellow-500', 'badge' => 'yellow', 'label' => 'F4 — Negotiation'],
                            'F5' => ['color' => 'bg-green-500',  'badge' => 'green',  'label' => 'F5 — Contract ✓'],
                        ];
                    @endphp
                    @foreach($funnelData as $funnel => $count)
                        <div class="flex items-center justify-between text-sm">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full {{ $funnelConfig[$funnel]['color'] }}"></span>
                                <span class="text-zinc-500 text-xs">{{ $funnelConfig[$funnel]['label'] }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                {{-- Indikator reminder untuk F1-F4 --}}
                                @if($funnel !== 'F5' && $count > 0)
                                    <flux:icon name="bell" class="w-3 h-3 text-yellow-500"/>
                                @endif
                                <flux:badge color="{{ $funnelConfig[$funnel]['badge'] }}" size="sm">
                                    {{ $count }}
                                </flux:badge>
                            </div>
                        </div>
                    @endforeach

                    {{-- Summary --}}
                    <div class="pt-2 mt-2 border-t border-zinc-100 dark:border-zinc-800 flex justify-between text-xs">
                        <span class="text-zinc-400">Billing complete</span>
                        <span class="font-medium text-green-600">{{ $sudahF5 }} project</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-zinc-400">Perlu follow-up</span>
                        <span class="font-medium text-yellow-600">{{ $perluReminder }} project</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom Section --}}
        <div class="grid grid-cols-3 gap-6">

            {{-- Project Terbaru --}}
            <div class="col-span-2 rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6">
                <div class="flex items-center justify-between mb-4">
                    <flux:heading size="lg">Project Terbaru</flux:heading>
                    <flux:button href="{{ route('admin.projects.index') }}" variant="ghost" size="sm" wire:navigate>
                        Lihat Semua
                    </flux:button>
                </div>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-zinc-100 dark:border-zinc-800">
                            <th class="pb-3 text-left text-xs font-semibold text-zinc-500 uppercase">ID LOP</th>
                            <th class="pb-3 text-left text-xs font-semibold text-zinc-500 uppercase">Pelanggan</th>
                            <th class="pb-3 text-left text-xs font-semibold text-zinc-500 uppercase">AM</th>
                            <th class="pb-3 text-left text-xs font-semibold text-zinc-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-50 dark:divide-zinc-800">
                        @forelse($projectTerbaru as $project)
                            @php
                                $color = match($project->latestUpdate?->status_project) {
                                    'WIN' => 'green', 'LOSS' => 'red', 'HOLD' => 'yellow',
                                    'Pipeline' => 'purple', 'Prospek' => 'blue', default => 'zinc',
                                };
                            @endphp
                            <tr>
                                <td class="py-3 font-mono text-xs text-zinc-500">{{ $project->id_lop }}</td>
                                <td class="py-3 text-zinc-700 dark:text-zinc-300 max-w-0[140px] truncate">
                                    {{ $project->customer->nama_cc }}
                                </td>
                                <td class="py-3 text-zinc-500 text-xs">{{ $project->accountManager->name }}</td>
                                <td class="py-3">
                                    @if($project->latestUpdate?->status_project)
                                        <flux:badge color="{{ $color }}" size="sm">
                                            {{ $project->latestUpdate->status_project }}
                                        </flux:badge>
                                    @else
                                        <span class="text-zinc-400 text-xs">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-zinc-400 text-sm">
                                    Belum ada data project
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Rekap per AM --}}
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6">
                <flux:heading size="lg" class="mb-4">Rekap per AM</flux:heading>
                <div class="space-y-4">
                    @forelse($rekapAm as $am)
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-red-100 dark:bg-red-950 flex items-center justify-center flex-flex-shrink-g-0">
                                <span class="text-xs font-semibold text-red-600 dark:text-red-400">
                                    {{ strtoupper(substr($am->name, 0, 2)) }}
                                </span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-zinc-900 dark:text-zinc-100 truncate">
                                    {{ $am->name }}
                                </p>
                                <div class="flex items-center gap-2 mt-1">
                                    <flux:badge color="zinc" size="sm">{{ $am->projects_count }} project</flux:badge>
                                    <flux:badge color="green" size="sm">{{ $am->win_count }} WIN</flux:badge>
                                    <flux:badge color="purple" size="sm">{{ $am->pipeline_count }} pipe</flux:badge>
                                </div>
                            </div>
                        </div>
                    @empty
                        <flux:text class="text-zinc-400">Belum ada AM aktif</flux:text>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

    {{-- Chart.js --}}
    {{-- Pass data ke JS via data attribute --}}
    <div id="dashboard-data"
        data-chart='@json($chartData)'
        data-funnel='@json($funnelData)'
        style="display:none">
    </div>
    @push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    <script>
        const el         = document.getElementById('dashboard-data');
        const chartData  = JSON.parse(el.dataset.chart);
        const funnelData = JSON.parse(el.dataset.funnel);

        const isDark    = document.documentElement.classList.contains('dark');
        const gridColor = isDark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)';
        const textColor = isDark ? '#a1a1aa' : '#71717a';

        // ── Bar Chart Vertikal per Bulan ─────────────────────────────────────
        new Chart(document.getElementById('trendChart'), {
            type: 'bar',
            data: {
                labels: chartData.labels,
                datasets: [{
                    label: 'Jumlah Project',
                    data: chartData.data,
                    backgroundColor: [
                        'rgba(113, 113, 122, 0.8)',  // F0 — gray
                        'rgba(59,  130, 246, 0.8)',  // F1 — blue
                        'rgba(99,  102, 241, 0.8)',  // F2 — indigo
                        'rgba(168,  85, 247, 0.8)',  // F3 — purple
                        'rgba(251, 191,  36, 0.8)',  // F4 — yellow
                        'rgba(34,  197,  94, 0.8)',  // F5 — green
                        'rgba(239,  68,  68, 0.8)',  // Cancel — red
                    ],
                    borderRadius: 6,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return ` ${context.parsed.y} project`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { color: gridColor },
                        ticks: { color: textColor }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: gridColor },
                        ticks: {
                            color: textColor,
                            stepSize: 1,
                            precision: 0
                        }
                    }
                }
            }
        });
        // ── Funnel Chart ─────────────────────────────────────────────────────
        new Chart(document.getElementById('funnelChart'), {
            type: 'doughnut',
            data: {
                labels: Object.keys(funnelData),
                datasets: [{
                    data: Object.values(funnelData),
                    backgroundColor: [
                        'rgba(113, 113, 122, 0.8)',  
                        'rgba(59, 130, 246, 0.8)',   
                        'rgba(99, 102, 241, 0.8)',   
                        'rgba(168, 85, 247, 0.8)',   
                        'rgba(251, 191, 36, 0.8)',  
                        'rgba(34, 197, 94, 0.8)',   
                    ],
                borderWidth: 0,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: { display: false },
                }
            }
        });
    </script>
    @endpush

</x-layouts::app>