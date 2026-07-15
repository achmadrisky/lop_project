<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div>
                <flux:heading size="xl">Dashboard</flux:heading>
                <flux:text class="mt-1">
                    Selamat datang, {{ Auth::user()->name }} —
                    {{ \Carbon\Carbon::create()->month($bulanIni)->isoFormat('MMMM') }} {{ $tahunIni }}
                </flux:text>
            </div>
            <flux:badge color="blue" size="lg">Account Manager</flux:badge>
        </div>

        @if(session('success'))
            <div class="flex items-center gap-3 px-4 py-3 rounded-lg bg-green-500/10 border border-green-500/20 text-green-400 text-sm">
                <flux:icon name="check-circle" class="w-5 h-5 flex-shrink-0"/>
                {{ session('success') }}
            </div>
        @endif

        {{-- Alert: project belum update --}}
        @if($belumUpdate > 0)
            <div class="flex items-center gap-3 px-4 py-3 rounded-lg bg-yellow-500/10 border border-yellow-500/20 text-yellow-400 text-sm">
                <flux:icon name="exclamation-triangle" class="w-5 h-5 flex-shrink-0"/>
                <span>
                    <strong>{{ $belumUpdate }} project</strong> belum diupdate bulan ini.
                    Segera lengkapi data untuk menghindari reminder otomatis dari sistem.
                </span>
                <flux:button href="{{ route('am.projects.index') }}" size="sm" variant="ghost" wire:navigate class="ml-auto">
                    Lihat Project →
                </flux:button>
            </div>
        @endif

        {{-- Alert: project perlu follow-up --}}
        @if($perluFollowUp > 0)
            <div class="flex items-center gap-3 px-4 py-3 rounded-lg bg-orange-500/10 border border-orange-500/20 text-orange-400 text-sm">
                <flux:icon name="bell" class="w-5 h-5 flex-shrink-0"/>
                <span>
                    <strong>{{ $perluFollowUp }} project</strong> masih di funnel F1–F4.
                    Lakukan follow-up agar bisa naik ke F5 (billing complete).
                </span>
            </div>
        @endif

        {{-- Stat Cards --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-5">
                <div class="flex items-center justify-between mb-3">
                    <flux:text size="sm" class="text-zinc-500">Total Project</flux:text>
                    <div class="w-8 h-8 bg-blue-500/10 rounded-lg flex items-center justify-center">
                        <flux:icon name="document-text" class="w-4 h-4 text-blue-500"/>
                    </div>
                </div>
                <p class="text-3xl font-bold text-zinc-900 dark:text-zinc-100">{{ $totalProject }}</p>
                <flux:text size="sm" class="text-zinc-400 mt-1">semua project saya</flux:text>
            </div>

            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-5">
                <div class="flex items-center justify-between mb-3">
                    <flux:text size="sm" class="text-zinc-500">WIN Bulan Ini</flux:text>
                    <div class="w-8 h-8 bg-green-500/10 rounded-lg flex items-center justify-center">
                        <flux:icon name="check-badge" class="w-4 h-4 text-green-500"/>
                    </div>
                </div>
                <p class="text-3xl font-bold text-green-600">{{ $totalWin }}</p>
                <flux:text size="sm" class="text-zinc-400 mt-1">project berhasil</flux:text>
            </div>

            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-5">
                <div class="flex items-center justify-between mb-3">
                    <flux:text size="sm" class="text-zinc-500">F5 — Billing Complete</flux:text>
                    <div class="w-8 h-8 bg-emerald-500/10 rounded-lg flex items-center justify-center">
                        <flux:icon name="banknotes" class="w-4 h-4 text-emerald-500"/>
                    </div>
                </div>
                <p class="text-3xl font-bold text-emerald-600">{{ $totalF5 }}</p>
                <flux:text size="sm" class="text-zinc-400 mt-1">sudah billing</flux:text>
            </div>

            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-5">
                <div class="flex items-center justify-between mb-3">
                    <flux:text size="sm" class="text-zinc-500">Perlu Follow-up</flux:text>
                    <div class="w-8 h-8 bg-yellow-500/10 rounded-lg flex items-center justify-center">
                        <flux:icon name="bell" class="w-4 h-4 text-yellow-500"/>
                    </div>
                </div>
                <p class="text-3xl font-bold text-yellow-600">{{ $perluFollowUp }}</p>
                <flux:text size="sm" class="text-zinc-400 mt-1">masih F1–F4</flux:text>
            </div>
        </div>

        {{-- Chart + Project List --}}
        <div class="grid grid-cols-3 gap-6">

            {{-- Chart Trend --}}
            <div class="col-span-2 rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6 flex flex-col">
                <flux:heading size="lg" class="mb-1">Trend Project Saya</flux:heading>
                <flux:text size="sm" class="text-zinc-400 mb-4">6 bulan terakhir</flux:text>
                <div class="relative h-[250px]">   {{-- ← ganti min-h flex-1 jadi h fixed --}}
                    <canvas id="trendChart"></canvas>
                </div>
            </div>

            {{-- Funnel Progress --}}
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6">
                <flux:heading size="lg" class="mb-1">Progress Funnel</flux:heading>
                <flux:text size="sm" class="text-zinc-400 mb-4">
                    Target: semua project ke F5
                </flux:text>

                <div class="space-y-3">
                @php
                    $funnelConfig = [
                        'F1' => ['color' => 'bg-blue-500',   'label' => 'F1 — Prospek Awal', 'reminder' => true],
                        'F2' => ['color' => 'bg-indigo-500',  'label' => 'F2 — Qualified',    'reminder' => true],
                        'F3' => ['color' => 'bg-purple-500',  'label' => 'F3 — Proposal',     'reminder' => true],
                        'F4' => ['color' => 'bg-yellow-500',  'label' => 'F4 — Negosiasi',    'reminder' => true],
                        'F5' => ['color' => 'bg-green-500',   'label' => 'F5 — Billing ✓',    'reminder' => false],
                    ];
                @endphp

                @foreach($funnelConfig as $funnel => $config)
                    @php
                        $count = $funnelProgress[$funnel] ?? 0;
                        $pct   = $totalUpdateBulanIni > 0 ? round(($count / $totalUpdateBulanIni) * 100) : 0;
                    @endphp
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1">
                            <div class="flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full {{ $config['color'] }}"></span>
                                <span class="text-zinc-500">{{ $config['label'] }}</span>
                                @if($config['reminder'] && $count > 0)
                                    <flux:icon name="bell" class="w-3 h-3 text-yellow-500"/>
                                @endif
                            </div>
                            <span class="font-medium text-zinc-700 dark:text-zinc-300">{{ $count }}</span>
                        </div>
                            <div class="{{ $config['color'] }} h-1.5 rounded-full transition-all"
                                @style([
                                    "width: {$pct}%"
                                ])>
                            </div>
                        </div>
                @endforeach

                    <div class="pt-3 mt-2 border-t border-zinc-100 dark:border-zinc-800 text-xs text-zinc-400 text-center">
                        🔔 Project F1–F4 akan mendapat reminder via Telegram
                    </div>
                </div>
            </div>
        </div>

        {{-- Project List --}}
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6">
            <div class="flex items-center justify-between mb-4">
                <flux:heading size="lg">Project Saya</flux:heading>
                <flux:button href="{{ route('am.projects.index') }}" variant="ghost" size="sm" wire:navigate>
                    Lihat Semua →
                </flux:button>
            </div>
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-zinc-100 dark:border-zinc-800">
                        <th class="pb-3 text-left text-xs font-semibold text-zinc-500 uppercase">ID LOP</th>
                        <th class="pb-3 text-left text-xs font-semibold text-zinc-500 uppercase">Pelanggan</th>
                        <th class="pb-3 text-left text-xs font-semibold text-zinc-500 uppercase">Funnel</th>
                        <th class="pb-3 text-left text-xs font-semibold text-zinc-500 uppercase">Status</th>
                        <th class="pb-3 text-left text-xs font-semibold text-zinc-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-50 dark:divide-zinc-800">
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
                            <td class="py-3 font-mono text-xs text-zinc-500">{{ $project->id_lop }}</td>
                            <td class="py-3 text-zinc-700 dark:text-zinc-300 max-w-[200px]">
                                <p class="truncate font-medium">{{ $project->customer->nama_cc }}</p>
                            </td>
                            <td class="py-3">
                                @if($project->latestUpdate?->funnel_mytens)
                                    <div class="flex items-center gap-1.5">
                                        <flux:badge color="{{ $isF5 ? 'green' : 'blue' }}" size="sm">
                                            {{ $project->latestUpdate->funnel_mytens }}
                                        </flux:badge>
                                        @if(!$isF5)
                                            <flux:icon name="bell" class="w-3 h-3 text-yellow-500"
                                                title="Perlu follow-up"/>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-zinc-400 text-xs">Belum diisi</span>
                                @endif
                            </td>
                            <td class="py-3">
                                @if($project->latestUpdate?->status_project)
                                    <flux:badge color="{{ $statusColor }}" size="sm">
                                        {{ $project->latestUpdate->status_project }}
                                    </flux:badge>
                                @else
                                    <span class="text-zinc-400 text-xs">—</span>
                                @endif
                            </td>
                            <td class="py-3">
                                <div class="flex items-center gap-2">
                                    <flux:button href="{{ route('am.projects.show', $project) }}"
                                        size="sm" variant="ghost" icon="eye" wire:navigate/>
                                    <flux:button href="{{ route('am.projects.create-update', $project) }}"
                                        size="sm" variant="ghost" icon="plus-circle" wire:navigate/>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-zinc-400">
                                <flux:icon name="document-text" class="w-10 h-10 mx-auto mb-3 opacity-30"/>
                                <p>Belum ada project</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    <div id="dashboard-data"
        data-chart='@json($chartData)'
        style="display:none">
    </div>

   @push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const el        = document.getElementById('dashboard-data');
        const chartData = JSON.parse(el.dataset.chart);

        // Deklarasi semua variabel di sini
        const isDark    = document.documentElement.classList.contains('dark');
        const gridColor = isDark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)';
        const textColor = isDark ? '#a1a1aa' : '#71717a';

        const trendEl = document.getElementById('trendChart');
        if (trendEl) {
            new Chart(trendEl, {
                type: 'line',
                data: {
                    labels: chartData.map(d => d.label),
                    datasets: [
                        {
                            label: 'WIN',
                            data: chartData.map(d => d.win),
                            borderColor: 'rgba(34, 197, 94, 0.8)',
                            backgroundColor: 'rgba(34, 197, 94, 0.1)',
                            tension: 0.4,
                            fill: true,
                            pointRadius: 4,
                        },
                        {
                            label: 'Pipeline',
                            data: chartData.map(d => d.pipeline),
                            borderColor: 'rgba(168, 85, 247, 0.8)',
                            backgroundColor: 'rgba(168, 85, 247, 0.1)',
                            tension: 0.4,
                            fill: true,
                            pointRadius: 4,
                        },
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: { color: textColor, boxRadius: 4, padding: 16 }
                        },
                    },
                    scales: {
                        x: {
                            grid: { color: gridColor },
                            ticks: { color: textColor }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: gridColor },
                            ticks: { color: textColor, stepSize: 1 }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush

</x-layouts::app>