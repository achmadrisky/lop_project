<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div class="flex items-center justify-between">
            <div>
                <flux:heading size="xl">Dashboard</flux:heading>
                <flux:text class="mt-1">
                    Monitoring LOP — {{ \Carbon\Carbon::create()->month($bulanIni)->isoFormat('MMMM') }} {{ $tahunIni }}
                </flux:text>
            </div>
            <flux:badge color="zinc" size="lg">Viewer</flux:badge>
        </div>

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
                <flux:text size="sm" class="text-zinc-400 mt-1">{{ $totalCustomer }} pelanggan</flux:text>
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
                    <flux:text size="sm" class="text-zinc-500">Pipeline</flux:text>
                    <div class="w-8 h-8 bg-purple-500/10 rounded-lg flex items-center justify-center">
                        <flux:icon name="arrow-trending-up" class="w-4 h-4 text-purple-500"/>
                    </div>
                </div>
                <p class="text-3xl font-bold text-purple-600">{{ $totalPipeline }}</p>
                <flux:text size="sm" class="text-zinc-400 mt-1">sedang berjalan</flux:text>
            </div>

            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-5">
                <div class="flex items-center justify-between mb-3">
                    <flux:text size="sm" class="text-zinc-500">Total AM</flux:text>
                    <div class="w-8 h-8 bg-red-500/10 rounded-lg flex items-center justify-center">
                        <flux:icon name="users" class="w-4 h-4 text-red-500"/>
                    </div>
                </div>
                <p class="text-3xl font-bold text-zinc-900 dark:text-zinc-100">{{ $totalAm }}</p>
                <flux:text size="sm" class="text-zinc-400 mt-1">account manager</flux:text>
            </div>
        </div>

        {{-- Chart --}}
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6">
            <flux:heading size="lg" class="mb-1">Trend Status Project</flux:heading>
            <flux:text size="sm" class="text-zinc-400 mb-4">6 bulan terakhir</flux:text>
            <div id="dashboard-data"
                data-chart='@json($chartData)'
                style="display:none">
            </div>
            <div class="relative h-[250px]">
                <canvas id="trendChart"></canvas>
            </div>
        </div>

    </div>

    @push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const el        = document.getElementById('dashboard-data');
            const chartData = JSON.parse(el.dataset.chart);
            const isDark    = document.documentElement.classList.contains('dark');
            const gridColor = isDark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)';
            const textColor = isDark ? '#a1a1aa' : '#71717a';

            new Chart(document.getElementById('trendChart'), {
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
                        legend: { labels: { color: textColor, boxRadius: 4, padding: 16 } }
                    },
                    scales: {
                        x: { grid: { color: gridColor }, ticks: { color: textColor } },
                        y: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: textColor, stepSize: 1 } }
                    }
                }
            });
        });
    </script>
    @endpush

</x-layouts::app>