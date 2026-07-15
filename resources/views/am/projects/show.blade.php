<x-layouts::app :title="__('Detail Project')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <flux:button href="{{ route('am.projects.index') }}"
                    variant="ghost" icon="arrow-left" wire:navigate/>
                <div>
                    <flux:heading size="xl">{{ $project->id_lop }}</flux:heading>
                    <flux:text class="mt-1">{{ $project->nama_project }}</flux:text>
                </div>
            </div>
            <flux:button href="{{ route('am.projects.create-update', $project) }}"
                variant="primary" icon="plus-circle" wire:navigate>
                Input Update Bulan Ini
            </flux:button>
        </div>

        @if(session('success'))
            <div class="flex items-center gap-3 px-4 py-3 rounded-lg bg-green-500/10 border border-green-500/20 text-green-400 text-sm">
                <flux:icon name="check-circle" class="w-5 h-5 flex-shrink-0"/>
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-3 gap-6">

            {{-- Info Project --}}
            <div class="col-span-2 flex flex-col gap-6">
                <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6">
                    <flux:heading size="lg" class="mb-4">Informasi Project</flux:heading>
                    <dl class="grid grid-cols-2 gap-4">
                        <div>
                            <flux:text size="sm" class="text-zinc-400 mb-1">Corporate Customer</flux:text>
                            <p class="text-sm font-medium text-zinc-900 dark:text-zinc-100">
                                {{ $project->customer->nama_cc }}
                            </p>
                            <p class="text-xs text-zinc-400">NIPNAS: {{ $project->customer->nipnas }}</p>
                        </div>
                        <div>
                            <flux:text size="sm" class="text-zinc-400 mb-1">Witel / BUD / Segmen</flux:text>
                            <p class="text-sm text-zinc-700 dark:text-zinc-300">
                                {{ $project->witel->kode }} / {{ $project->bud->kode }} / {{ $project->segmen->kode }}
                            </p>
                        </div>
                        <div>
                            <flux:text size="sm" class="text-zinc-400 mb-1">Strategi GTM</flux:text>
                            <p class="text-sm text-zinc-700 dark:text-zinc-300">
                                {{ $project->strategiGtm->nama }}
                            </p>
                        </div>
                        <div>
                            <flux:text size="sm" class="text-zinc-400 mb-1">Type Order Awal</flux:text>
                            <p class="text-sm text-zinc-700 dark:text-zinc-300">
                                {{ $project->type_order_awal ?? '—' }}
                            </p>
                        </div>
                        <div>
                            <flux:text size="sm" class="text-zinc-400 mb-1">Detail Mitra</flux:text>
                            <p class="text-sm text-zinc-700 dark:text-zinc-300">
                                {{ $project->detail_mitra ?? '—' }}
                            </p>
                        </div>
                        <div>
                            <flux:text size="sm" class="text-zinc-400 mb-1">Nilai Project MyTens</flux:text>
                            <p class="text-sm text-zinc-700 dark:text-zinc-300">
                                {{ $project->nilai_project_mytens
                                    ? 'Rp ' . number_format($project->nilai_project_mytens, 0, ',', '.')
                                    : '—' }}
                            </p>
                        </div>
                        <div class="col-span-2">
                            <flux:text size="sm" class="text-zinc-400 mb-1">Detail Layanan</flux:text>
                            <p class="text-sm text-zinc-700 dark:text-zinc-300">
                                {{ $project->detail_layanan ?? '—' }}
                            </p>
                        </div>
                    </dl>
                </div>

                {{-- History Update --}}
                <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6">
                    <flux:heading size="lg" class="mb-4">History Update Bulanan</flux:heading>
                    @if($project->updates->isEmpty())
                        <div class="text-center py-8">
                            <flux:icon name="calendar" class="w-10 h-10 mx-auto mb-3 text-zinc-300"/>
                            <flux:text class="text-zinc-400 mb-3">Belum ada update bulanan</flux:text>
                            <flux:button href="{{ route('am.projects.create-update', $project) }}"
                                variant="primary" size="sm" wire:navigate>
                                Input Update Pertama
                            </flux:button>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b border-zinc-100 dark:border-zinc-800">
                                        <th class="pb-3 text-left text-xs font-semibold text-zinc-500 uppercase">Periode</th>
                                        <th class="pb-3 text-left text-xs font-semibold text-zinc-500 uppercase">Funnel</th>
                                        <th class="pb-3 text-left text-xs font-semibold text-zinc-500 uppercase">Status</th>
                                        <th class="pb-3 text-left text-xs font-semibold text-zinc-500 uppercase">Type Order</th>
                                        <th class="pb-3 text-left text-xs font-semibold text-zinc-500 uppercase">Catatan</th>
                                        <th class="pb-3 text-left text-xs font-semibold text-zinc-500 uppercase">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-zinc-50 dark:divide-zinc-800">
                                    @foreach($project->updates as $update)
                                        @php
                                            $color = match($update->status_project) {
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
                                            <td class="py-3 text-zinc-700 dark:text-zinc-300 font-medium">
                                                {{ $update->periode_label }}
                                            </td>
                                            <td class="py-3">
                                                @if($update->funnel_mytens)
                                                    <flux:badge
                                                        color="{{ $update->funnel_mytens === 'F5' ? 'green' : 'blue' }}"
                                                        size="sm">
                                                        {{ $update->funnel_mytens }}
                                                    </flux:badge>
                                                @else
                                                    <span class="text-zinc-400">—</span>
                                                @endif
                                            </td>
                                            <td class="py-3">
                                                <flux:badge color="{{ $color }}" size="sm">
                                                    {{ $update->status_project }}
                                                </flux:badge>
                                            </td>
                                            <td class="py-3 text-zinc-500 text-xs">
                                                {{ $update->type_order ?? '—' }}
                                            </td>
                                            <td class="py-3 text-zinc-400 text-xs max-w-[150px]">
                                                <p class="truncate">{{ $update->catatan ?? '—' }}</p>
                                            </td>
                                            <td class="py-3">
                                                <flux:button
                                                    href="{{ route('am.projects.edit-update', [$project, $update]) }}"
                                                    size="sm" variant="ghost" icon="pencil" wire:navigate/>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Sidebar Info --}}
            <div class="flex flex-col gap-4">

                {{-- Status Terkini --}}
                <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-5">
                    <flux:heading size="sm" class="mb-3">Status Terkini</flux:heading>
                    @if($project->updates->first())
                        @php
                            $latest = $project->updates->first();
                            $c = match($latest->status_project) {
                                'WIN'      => 'green',
                                'LOSS'     => 'red',
                                'HOLD'     => 'yellow',
                                'Cancel'   => 'zinc',
                                'Pipeline' => 'purple',
                                default    => 'zinc'
                            };
                        @endphp
                        <flux:badge color="{{ $c }}" size="lg">
                            {{ $latest->status_project }}
                        </flux:badge>
                        <p class="text-xs text-zinc-400 mt-2">{{ $latest->periode_label }}</p>

                        @if($latest->funnel_mytens)
                            <div class="mt-3 pt-3 border-t border-zinc-100 dark:border-zinc-800">
                                <flux:text size="sm" class="text-zinc-400 mb-2">Funnel MyTens</flux:text>
                                <flux:badge
                                    color="{{ $latest->funnel_mytens === 'F5' ? 'green' : 'yellow' }}"
                                    size="lg">
                                    {{ $latest->funnel_mytens }}
                                </flux:badge>
                                @if($latest->funnel_mytens === 'F5')
                                    <p class="text-xs text-green-500 mt-2">✓ Billing complete</p>
                                @else
                                    <p class="text-xs text-yellow-500 mt-2">
                                        ⚠ Belum F5 — akan mendapat reminder via Telegram
                                    </p>
                                @endif
                            </div>
                        @endif
                    @else
                        <flux:text class="text-zinc-400 text-sm">Belum ada update</flux:text>
                    @endif
                </div>

                {{-- Nilai Project --}}
                @if($project->nilai_project_mytens)
                    <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-5">
                        <flux:heading size="sm" class="mb-2">Nilai Project</flux:heading>
                        <p class="text-lg font-semibold text-zinc-900 dark:text-zinc-100">
                            Rp {{ number_format($project->nilai_project_mytens, 0, ',', '.') }}
                        </p>
                        @if($project->latestUpdate?->nilai_scalling)
                            <flux:text size="sm" class="text-zinc-400 mt-1">
                                Scalling: Rp {{ number_format($project->latestUpdate->nilai_scalling, 0, ',', '.') }}
                            </flux:text>
                        @endif
                    </div>
                @endif

                {{-- Produk Digital --}}
                @if($project->has_produk_digital)
                    <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-5">
                        <flux:heading size="sm" class="mb-2">Produk Digital</flux:heading>
                        <flux:badge color="green" size="sm">Ada</flux:badge>
                        @if($project->qty_produk_digital)
                            <p class="text-xs text-zinc-400 mt-2">{{ $project->qty_produk_digital }}</p>
                        @endif
                        @if($project->est_rev_digital)
                            <p class="text-sm font-medium text-zinc-700 dark:text-zinc-300 mt-1">
                                Rp {{ number_format($project->est_rev_digital, 0, ',', '.') }}
                            </p>
                        @endif
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-layouts::app>