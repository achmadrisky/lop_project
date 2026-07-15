<x-layouts::app :title="__('Edit Update Bulanan')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div class="flex items-center gap-3">
            <flux:button href="{{ route('am.projects.index', $project) }}"
                variant="ghost" icon="arrow-left" wire:navigate/>
            <div>
                <flux:heading size="xl">Edit Update Bulanan</flux:heading>
                <flux:text class="mt-1">
                    {{ $project->id_lop }} — {{ $update->periode_label }}
                </flux:text>
            </div>
        </div>

        <div class="max-w-2xl">
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6">
                <form method="POST"
                    action="{{ route('am.projects.update-update', [$project, $update]) }}"
                    class="flex flex-col gap-5">
                    @csrf
                    @method('PUT')

                    {{-- Periode readonly --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div class="rounded-lg bg-zinc-50 dark:bg-zinc-800 px-4 py-3">
                            <flux:text size="sm" class="text-zinc-400 mb-1">Periode</flux:text>
                            <p class="text-sm font-medium text-zinc-900 dark:text-zinc-100">
                                {{ $update->periode_label }}
                            </p>
                        </div>
                        <div class="rounded-lg bg-zinc-50 dark:bg-zinc-800 px-4 py-3">
                            <flux:text size="sm" class="text-zinc-400 mb-1">Project</flux:text>
                            <p class="text-sm font-medium text-zinc-900 dark:text-zinc-100 truncate">
                                {{ $project->customer->nama_cc }}
                            </p>
                        </div>
                    </div>

                    {{-- Funnel & Status --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <flux:select name="funnel_mytens" label="Funnel MyTens">
                                <option value="">-- Pilih Funnel --</option>
                                @foreach(['FO','F1','F2','F3','F4','F5'] as $f)
                                    <option value="{{ $f }}"
                                        @selected(old('funnel_mytens', $update->funnel_mytens) === $f)>
                                        {{ $f }}{{ $f === 'F5' ? ' — WIN/Billing Complete' : '' }}
                                    </option>
                                @endforeach
                            </flux:select>
                        </div>
                        <div>
                            <flux:select name="status_project" label="Status Project" required>
                                <option value="">-- Pilih Status --</option>
                                @foreach(['Lead','Opportunity','Solution Management','Bidding','Negotiation','Contract/Billing Complete','WIN','LOSS','CANCEL'] as $s)
                                    <option value="{{ $s }}"
                                        @selected(old('status_project', $update->status_project) === $s)>
                                        {{ $s }}
                                    </option>
                                @endforeach
                            </flux:select>
                        </div>
                    </div>

                    {{-- Type Order & Skema --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <flux:select name="type_order" label="Type Order">
                                <option value="">-- Pilih --</option>
                                <option value="AO" @selected(old('type_order', $update->type_order) === 'AO')>AO - Add Order</option>
                                <option value="MO" @selected(old('type_order', $update->type_order) === 'MO')>MO - Modify Order</option>
                                <option value="RO" @selected(old('type_order', $update->type_order) === 'RO')>RO - Renewal Order</option>
                            </flux:select>
                        </div>
                        <div>
                            <flux:select name="skema_pembayaran" label="Skema Pembayaran">
                                <option value="">-- Pilih --</option>
                                <option value="RECURRING" @selected(old('skema_pembayaran', $update->skema_pembayaran) === 'RECURRING')>RECURRING</option>
                                <option value="ONE TIME" @selected(old('skema_pembayaran', $update->skema_pembayaran) === 'ONE TIME')>ONE TIME</option>
                                <option value="INSTALLMENT" @selected(old('skema_pembayaran', $update->skema_pembayaran) === 'INSTALLMENT')>INSTALLMENT</option>
                            </flux:select>
                        </div>
                    </div>

                    <flux:input name="nilai_scalling" label="Nilai Scalling (Rp)"
                        type="number"
                        :value="old('nilai_scalling', $update->nilai_scalling)"
                        placeholder="Isi jika Type Order = MO"/>

                    <flux:textarea name="catatan" label="Catatan"
                        :value="old('catatan', $update->catatan)"
                        placeholder="Contoh: CANCEL PINDAH SEGMEN GS"
                        rows="3"/>

                    {{-- Info F5 --}}
                    <div class="rounded-lg bg-green-500/5 border border-green-500/20 px-4 py-3">
                        <div class="flex items-center gap-2">
                            <flux:icon name="information-circle" class="w-4 h-4 text-green-500 flex-shrink-0"/>
                            <flux:text size="sm" class="text-zinc-500">
                                Pilih <strong class="text-green-600">F5 (Contract)</strong> jika project sudah
                                <strong class="text-green-600">Billing Complete</strong> —
                                project F0–F4 akan mendapat reminder via Telegram bot.
                            </flux:text>
                        </div>
                    </div>
                    <div class="flex gap-3 pt-2">
                        <flux:button type="submit" variant="primary">Simpan Perubahan</flux:button>
                        <flux:button href="{{ route('am.projects.show', $project) }}"
                            variant="ghost" wire:navigate>Batal</flux:button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts::app>