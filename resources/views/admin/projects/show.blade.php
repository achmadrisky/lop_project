<x-layouts::app :title="__('Detail Project')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <flux:button href="{{ route('admin.projects.index') }}" variant="ghost" icon="arrow-left" wire:navigate/>
                <div>
                    <flux:heading size="xl">{{ $project->id_lop }}</flux:heading>
                    <flux:text class="mt-1">{{ $project->nama_project }}</flux:text>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <flux:button href="{{ route('admin.projects.edit', $project) }}"
                    variant="ghost" icon="pencil" wire:navigate>
                    Edit Project
                </flux:button>
                <flux:button href="{{ route('admin.projects.create-update', $project) }}"
                    variant="primary" icon="plus-circle" wire:navigate>
                    Input Update
                </flux:button>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-6">

            {{-- Info Utama --}}
            <div class="col-span-2 flex flex-col gap-6">
                <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6">
                    <flux:heading size="lg" class="mb-4">Informasi Project</flux:heading>
                    <dl class="grid grid-cols-2 gap-4">
                        <div>
                            <flux:text size="sm" class="text-zinc-400 mb-1">ID LOP</flux:text>
                            <p class="font-mono text-sm font-medium text-zinc-900 dark:text-zinc-100">{{ $project->id_lop }}</p>
                        </div>
                        <div>
                            <flux:text size="sm" class="text-zinc-400 mb-1">No. LOP</flux:text>
                            <p class="text-sm text-zinc-700 dark:text-zinc-300">{{ $project->no_lop ?? '—' }}</p>
                        </div>
                        <div>
                            <flux:text size="sm" class="text-zinc-400 mb-1">Corporate Customer</flux:text>
                            <p class="text-sm font-medium text-zinc-900 dark:text-zinc-100">{{ $project->customer->nama_cc }}</p>
                            <p class="text-xs text-zinc-400">NIPNAS: {{ $project->customer->nipnas }}</p>
                        </div>
                        <div>
                            <flux:text size="sm" class="text-zinc-400 mb-1">Account Manager</flux:text>
                            <p class="text-sm font-medium text-zinc-900 dark:text-zinc-100">{{ $project->accountManager->name }}</p>
                            <p class="text-xs text-zinc-400">NIK: {{ $project->accountManager->nik }}</p>
                        </div>
                        <div>
                            <flux:text size="sm" class="text-zinc-400 mb-1">Witel</flux:text>
                            <p class="text-sm text-zinc-700 dark:text-zinc-300">{{ $project->witel->kode }}</p>
                        </div>
                        <div>
                            <flux:text size="sm" class="text-zinc-400 mb-1">BUD / Segmen</flux:text>
                            <p class="text-sm text-zinc-700 dark:text-zinc-300">{{ $project->bud->kode }} / {{ $project->segmen->kode }}</p>
                        </div>
                        <div>
                            <flux:text size="sm" class="text-zinc-400 mb-1">Strategi GTM</flux:text>
                            <p class="text-sm text-zinc-700 dark:text-zinc-300">{{ $project->strategiGtm->nama }}</p>
                        </div>
                        <div>
                            <flux:text size="sm" class="text-zinc-400 mb-1">Type Order</flux:text>
                            <p class="text-sm text-zinc-700 dark:text-zinc-300">{{ $project->type_order_awal ?? '—' }}</p>
                        </div>
                        <div class="col-span-2">
                            <flux:text size="sm" class="text-zinc-400 mb-1">Detail Layanan</flux:text>
                            <p class="text-sm text-zinc-700 dark:text-zinc-300">{{ $project->detail_layanan ?? '—' }}</p>
                        </div>
                        <div>
                            <flux:text size="sm" class="text-zinc-400 mb-1">Nilai Project MyTens</flux:text>
                            <p class="text-sm text-zinc-700 dark:text-zinc-300">
                                {{ $project->nilai_project_mytens ? 'Rp ' . number_format($project->nilai_project_mytens, 0, ',', '.') : '—' }}
                            </p>
                        </div>
                        <div>
                            <flux:text size="sm" class="text-zinc-400 mb-1">Detail Mitra</flux:text>
                            <p class="text-sm text-zinc-700 dark:text-zinc-300">{{ $project->detail_mitra ?? '—' }}</p>
                        </div>
                    </dl>
                </div>

                {{-- History Update --}}
                <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6">
                    <flux:heading size="lg" class="mb-4">History Update Bulanan</flux:heading>
                    @if($project->updates->isEmpty())
                        <div class="text-center py-8">
                            <flux:icon name="calendar" class="w-10 h-10 mx-auto mb-3 text-zinc-300"/>
                            <flux:text class="text-zinc-400">Belum ada update bulanan</flux:text>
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
                                        <th class="pb-3 text-left text-xs font-semibold text-zinc-500 uppercase">Nilai Scalling</th>
                                        <th class="pb-3 text-left text-xs font-semibold text-zinc-500 uppercase">Update Oleh</th>
                                        <th class="pb-3 text-left text-xs font-semibold text-zinc-500 uppercase">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-zinc-50 dark:divide-zinc-800">
                                    @foreach($project->updates->sortByDesc(fn($u) => $u->tahun * 100 + $u->bulan) as $update)
                                        @php
                                            $color = match($update->status_project) {
                                                'WIN' => 'green', 'LOSS' => 'red', 'HOLD' => 'yellow',
                                                'Pipeline' => 'purple', 'Prospek' => 'blue', default => 'zinc',
                                            };
                                        @endphp
                                        <tr>
                                            <td class="py-3 text-zinc-700 dark:text-zinc-300">{{ $update->periode_label }}</td>
                                            <td class="py-3">
                                                @if($update->funnel_mytens)
                                                    <flux:badge color="blue" size="sm">{{ $update->funnel_mytens }}</flux:badge>
                                                @else <span class="text-zinc-400">—</span> @endif
                                            </td>
                                            <td class="py-3">
                                                <flux:badge color="{{ $color }}" size="sm">{{ $update->status_project }}</flux:badge>
                                            </td>
                                            <td class="py-3 text-zinc-500">{{ $update->type_order ?? '—' }}</td>
                                            <td class="py-3 text-zinc-500">
                                                {{ $update->nilai_scalling ? 'Rp ' . number_format($update->nilai_scalling, 0, ',', '.') : '—' }}
                                            </td>
                                            <td class="py-3 text-zinc-400 text-xs">{{ $update->updatedBy->name }}</td>
                                            <td class="py-3">
                                                <div class="flex items-center gap-2">
                                                    <flux:button
                                                        href="{{ route('admin.projects.edit-update', [$project, $update]) }}"
                                                        size="sm" variant="ghost" icon="pencil" wire:navigate/>
                                                    <form method="POST"
                                                        action="{{ route('admin.projects.destroy-update', [$project, $update]) }}"
                                                        onsubmit="return confirm('Hapus update periode {{ $update->periode_label }}?')">
                                                        @csrf @method('DELETE')
                                                        <flux:button type="submit" size="sm" variant="ghost"
                                                            icon="trash" class="text-red-500"/>
                                                    </form>
                                                </div>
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
                <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-5">
                    <flux:heading size="sm" class="mb-3">Status Terkini</flux:heading>
                    @if($project->latestUpdate)
                        <flux:badge color="{{ match($project->latestUpdate->status_project) {
                            'WIN' => 'green', 'LOSS' => 'red', 'HOLD' => 'yellow',
                            'Pipeline' => 'purple', 'Prospek' => 'blue', default => 'zinc'
                        } }}" size="lg">
                            {{ $project->latestUpdate->status_project }}
                        </flux:badge>
                        <p class="text-xs text-zinc-400 mt-2">{{ $project->latestUpdate->periode_label }}</p>
                    @else
                        <flux:text class="text-zinc-400">Belum ada update</flux:text>
                    @endif
                </div>

                <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-5">
                    <flux:heading size="sm" class="mb-3">Produk Digital</flux:heading>
                    @if($project->has_produk_digital)
                        <flux:badge color="green" size="sm">Ada</flux:badge>
                        <p class="text-xs text-zinc-400 mt-2">{{ $project->qty_produk_digital ?? '—' }}</p>
                        @if($project->est_rev_digital)
                            <p class="text-sm font-medium text-zinc-700 dark:text-zinc-300 mt-1">
                                Rp {{ number_format($project->est_rev_digital, 0, ',', '.') }}
                            </p>
                        @endif
                    @else
                        <flux:badge color="zinc" size="sm">Tidak Ada</flux:badge>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-layouts::app>