<x-layouts::app :title="__('Input Update Project')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div class="flex items-center gap-3">
            <flux:button href="{{ route('admin.projects.show', $project) }}"
                variant="ghost" icon="arrow-left" wire:navigate/>
            <div>
                <flux:heading size="xl">Input Update Bulanan</flux:heading>
                <flux:text class="mt-1">
                    {{ $project->id_lop }} — {{ $project->customer->nama_cc }}
                </flux:text>
            </div>
        </div>

        <div class="max-w-2xl">
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6">
                <form method="POST"
                    action="{{ route('admin.projects.store-update', $project) }}"
                    class="flex flex-col gap-5">
                    @csrf

                    {{-- Periode --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <flux:select name="bulan" label="Bulan" required
                                :invalid="$errors->has('bulan')"
                                :error="$errors->first('bulan')">
                                @foreach([
                                    1=>'Januari', 2=>'Februari', 3=>'Maret', 4=>'April',
                                    5=>'Mei', 6=>'Juni', 7=>'Juli', 8=>'Agustus',
                                    9=>'September', 10=>'Oktober', 11=>'November', 12=>'Desember'
                                ] as $num => $nama)
                                    <option value="{{ $num }}"
                                        @selected(old('bulan', $bulanIni) == $num)>
                                        {{ $nama }}
                                    </option>
                                @endforeach
                            </flux:select>
                        </div>
                        <div>
                            <flux:select name="tahun" label="Tahun" required>
                                @foreach(range(now()->year, 2024) as $tahun)
                                    <option value="{{ $tahun }}"
                                        @selected(old('tahun', $tahunIni) == $tahun)>
                                        {{ $tahun }}
                                    </option>
                                @endforeach
                            </flux:select>
                        </div>
                    </div>

                    {{-- Funnel & Status --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <flux:select name="funnel_mytens" label="Funnel MyTens">
                                <option value="">-- Pilih Funnel --</option>
                                <option value="F0" @selected(old('funnel_mytens') === 'F0')>F0 — Lead</option>
                                <option value="F1" @selected(old('funnel_mytens') === 'F1')>F1 — Opportunity</option>
                                <option value="F2" @selected(old('funnel_mytens') === 'F2')>F2 — Solution Management</option>
                                <option value="F3" @selected(old('funnel_mytens') === 'F3')>F3 — Bidding</option>
                                <option value="F4" @selected(old('funnel_mytens') === 'F4')>F4 — Negotiation</option>
                                <option value="F5" @selected(old('funnel_mytens') === 'F5')>F5 — Contract ✓</option>
                            </flux:select>
                        </div>
                        <div>
                            <flux:select name="status_project" label="Status Project" required
                                :invalid="$errors->has('status_project')"
                                :error="$errors->first('status_project')">
                                <option value="">-- Pilih Status --</option>
                                @foreach(['Draft','Prospek','Pipeline','WIN','LOSS','HOLD','Cancel'] as $s)
                                    <option value="{{ $s }}"
                                        @selected(old('status_project') === $s)>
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
                                <option value="AO" @selected(old('type_order') === 'AO')>AO - Add Order</option>
                                <option value="MO" @selected(old('type_order') === 'MO')>MO - Modify Order</option>
                                <option value="RO" @selected(old('type_order') === 'RO')>RO - Renewal Order</option>
                            </flux:select>
                        </div>
                        <div>
                            <flux:select name="skema_pembayaran" label="Skema Pembayaran">
                                <option value="">-- Pilih --</option>
                                <option value="RECURRING" @selected(old('skema_pembayaran') === 'RECURRING')>RECURRING</option>
                                <option value="ONE TIME" @selected(old('skema_pembayaran') === 'ONE TIME')>ONE TIME</option>
                                <option value="INSTALLMENT" @selected(old('skema_pembayaran') === 'INSTALLMENT')>INSTALLMENT</option>
                            </flux:select>
                        </div>
                    </div>

                    {{-- Nilai Scalling --}}
                    <flux:input name="nilai_scalling" label="Nilai Scalling (Rp)"
                        type="number" :value="old('nilai_scalling')"
                        placeholder="Isi jika Type Order = MO"
                        :invalid="$errors->has('nilai_scalling')"
                        :error="$errors->first('nilai_scalling')"/>

                    {{-- Catatan --}}
                    <flux:textarea name="catatan" label="Catatan"
                        :value="old('catatan')"
                        placeholder="Keterangan tambahan..."
                        rows="3"/>

                    {{-- Info --}}
                    <div class="rounded-lg bg-blue-500/5 border border-blue-500/20 px-4 py-3">
                        <div class="flex items-center gap-2">
                            <flux:icon name="information-circle" class="w-4 h-4 text-blue-500 flex-shrink-0"/>
                            <flux:text size="sm" class="text-zinc-500">
                                Update ini dicatat atas nama <strong class="text-zinc-700 dark:text-zinc-300">{{ Auth::user()->name }}</strong> (Admin).
                                Project F0–F4 akan mendapat reminder bot Telegram.
                            </flux:text>
                        </div>
                    </div>

                    <div class="flex gap-3 pt-2">
                        <flux:button type="submit" variant="primary">Simpan Update</flux:button>
                        <flux:button href="{{ route('admin.projects.show', $project) }}"
                            variant="ghost" wire:navigate>Batal</flux:button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts::app>