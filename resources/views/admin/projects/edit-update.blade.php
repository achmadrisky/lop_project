<x-layouts::app :title="__('Edit Update Project')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div class="flex items-center gap-3">
            <flux:button href="{{ route('admin.projects.show', $project) }}"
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
                    action="{{ route('admin.projects.update-update', [$project, $update]) }}"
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
                            <flux:text size="sm" class="text-zinc-400 mb-1">Input Oleh</flux:text>
                            <p class="text-sm font-medium text-zinc-900 dark:text-zinc-100">
                                {{ $update->updatedBy->name ?? '—' }}
                            </p>
                        </div>
                    </div>

                    {{-- Funnel & Status --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <flux:select name="funnel_mytens" label="Funnel MyTens">
                                <option value="">-- Pilih Funnel --</option>
                                <option value="F0" @selected(old('funnel_mytens', $update->funnel_mytens) === 'F0')>F0 — Lead</option>
                                <option value="F1" @selected(old('funnel_mytens', $update->funnel_mytens) === 'F1')>F1 — Opportunity</option>
                                <option value="F2" @selected(old('funnel_mytens', $update->funnel_mytens) === 'F2')>F2 — Solution Management</option>
                                <option value="F3" @selected(old('funnel_mytens', $update->funnel_mytens) === 'F3')>F3 — Bidding</option>
                                <option value="F4" @selected(old('funnel_mytens', $update->funnel_mytens) === 'F4')>F4 — Negotiation</option>
                                <option value="F5" @selected(old('funnel_mytens', $update->funnel_mytens) === 'F5')>F5 — Contract ✓</option>
                            </flux:select>
                        </div>
                        <div>
                            <flux:select name="status_project" label="Status Project" required>
                                <option value="">-- Pilih Status --</option>
                                @foreach(['Draft','Prospek','Pipeline','WIN','LOSS','HOLD','Cancel'] as $s)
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
                        placeholder="Keterangan tambahan..."
                        rows="3"/>

                    <div class="flex gap-3 pt-2">
                        <flux:button type="submit" variant="primary">Simpan Perubahan</flux:button>
                        <flux:button href="{{ route('admin.projects.show', $project) }}"
                            variant="ghost" wire:navigate>Batal</flux:button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts::app>