<x-layouts::app :title="__('Tambah Project')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div class="flex items-center gap-3">
            <flux:button href="{{ route('am.projects.index') }}" variant="ghost" icon="arrow-left" wire:navigate/>
            <div>
                <flux:heading size="xl">Tambah Project Baru</flux:heading>
                <flux:text class="mt-1">Project akan otomatis terdaftar atas nama Anda</flux:text>
            </div>
        </div>

        <form method="POST" action="{{ route('am.projects.store') }}" class="flex flex-col gap-6 max-w-4xl">
            @csrf

            {{-- Identitas Project --}}
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6">
                <flux:heading size="lg" class="mb-4">Identitas Project</flux:heading>
                <div class="grid grid-cols-2 gap-4">
                    <flux:input name="id_lop" label="ID LOP"
                        :value="old('id_lop')"
                        placeholder="Contoh: S26-200626" required
                        :invalid="$errors->has('id_lop')"
                        :error="$errors->first('id_lop')"/>
                    <flux:input name="no_lop" label="No. LOP"
                        :value="old('no_lop')"
                        placeholder="Nomor urut (opsional)"/>
                </div>
            </div>

            {{-- Data Referensi --}}
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6">
                <flux:heading size="lg" class="mb-4">Data Referensi</flux:heading>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <flux:select name="customer_id" label="Corporate Customer" required
                            :invalid="$errors->has('customer_id')"
                            :error="$errors->first('customer_id')">
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}"
                                    @selected(old('customer_id') == $customer->id)>
                                    {{ $customer->nama_cc }} ({{ $customer->nipnas }})
                                </option>
                            @endforeach
                        </flux:select>
                    </div>
                    <div>
                        <flux:select name="witel_id" label="Witel" required
                            :invalid="$errors->has('witel_id')"
                            :error="$errors->first('witel_id')">
                            <option value="">-- Pilih Witel --</option>
                            @foreach($witels as $witel)
                                <option value="{{ $witel->id }}"
                                    @selected(old('witel_id') == $witel->id)>
                                    {{ $witel->kode }} - {{ $witel->treg->kode }}
                                </option>
                            @endforeach
                        </flux:select>
                    </div>
                    <div>
                        <flux:select name="bud_id" label="BUD" required
                            :invalid="$errors->has('bud_id')"
                            :error="$errors->first('bud_id')">
                            <option value="">-- Pilih BUD --</option>
                            @foreach($buds as $bud)
                                <option value="{{ $bud->id }}"
                                    @selected(old('bud_id') == $bud->id)>
                                    {{ $bud->kode }} - {{ $bud->nama }}
                                </option>
                            @endforeach
                        </flux:select>
                    </div>
                    <div>
                        <flux:select name="segmen_id" label="Segmen" required
                            :invalid="$errors->has('segmen_id')"
                            :error="$errors->first('segmen_id')">
                            <option value="">-- Pilih Segmen --</option>
                            @foreach($segmens as $segmen)
                                <option value="{{ $segmen->id }}"
                                    @selected(old('segmen_id') == $segmen->id)>
                                    {{ $segmen->kode }} - {{ $segmen->nama }}
                                </option>
                            @endforeach
                        </flux:select>
                    </div>
                    <div class="col-span-2">
                        <flux:select name="strategi_gtm_id" label="Strategi GTM" required
                            :invalid="$errors->has('strategi_gtm_id')"
                            :error="$errors->first('strategi_gtm_id')">
                            <option value="">-- Pilih Strategi --</option>
                            @foreach($strategiGtm as $gtm)
                                <option value="{{ $gtm->id }}"
                                    @selected(old('strategi_gtm_id') == $gtm->id)>
                                    {{ $gtm->nama }}
                                </option>
                            @endforeach
                        </flux:select>
                    </div>
                </div>
            </div>

            {{-- Detail Project --}}
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6">
                <flux:heading size="lg" class="mb-4">Detail Project</flux:heading>
                <div class="flex flex-col gap-4">
                    <flux:input name="nama_project" label="Nama Project"
                        :value="old('nama_project')"
                        placeholder="Nama lengkap project" required
                        :invalid="$errors->has('nama_project')"
                        :error="$errors->first('nama_project')"/>

                    <flux:textarea name="detail_layanan" label="Detail Layanan"
                        :value="old('detail_layanan')"
                        placeholder="Contoh: Astinet 60 Mbps, VPN IP 64 kbps..."
                        rows="3"/>

                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <flux:select name="type_order_awal" label="Type Order">
                                <option value="">-- Pilih --</option>
                                <option value="AO" @selected(old('type_order_awal') === 'AO')>AO - Add Order</option>
                                <option value="MO" @selected(old('type_order_awal') === 'MO')>MO - Modify Order</option>
                                <option value="RO" @selected(old('type_order_awal') === 'RO')>RO - Renewal Order</option>
                            </flux:select>
                        </div>
                        <flux:input name="detail_mitra" label="Detail Mitra"
                            :value="old('detail_mitra')"
                            placeholder="Contoh: TELKOM"/>
                        <flux:input name="nilai_project_mytens" label="Nilai Project MyTens (Rp)"
                            type="number"
                            :value="old('nilai_project_mytens')"
                            placeholder="0"/>
                    </div>
                </div>
            </div>

            {{-- Produk Digital --}}
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6">
                <flux:heading size="lg" class="mb-4">Produk Digital</flux:heading>
                <div class="flex flex-col gap-4">
                    <flux:checkbox name="has_produk_digital"
                        label="Project ini memiliki produk digital"
                        :checked="old('has_produk_digital')"/>
                    <div class="grid grid-cols-2 gap-4">
                        <flux:input name="qty_produk_digital" label="QTY Produk Digital"
                            :value="old('qty_produk_digital')"
                            placeholder="Bandwidth/User"/>
                        <flux:input name="est_rev_digital" label="Est. Revenue Digital (Rp)"
                            type="number"
                            :value="old('est_rev_digital')"
                            placeholder="0"/>
                    </div>
                </div>
            </div>

            {{-- Info AM --}}
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800/50 p-4">
                <div class="flex items-center gap-3">
                    <flux:icon name="information-circle" class="w-5 h-5 text-blue-500 flex-shrink-0"/>
                    <flux:text size="sm" class="text-zinc-500">
                        Project ini akan otomatis terdaftar atas nama
                        <span class="font-semibold text-zinc-700 dark:text-zinc-300">{{ Auth::user()->name }}</span>
                        (NIK: {{ Auth::user()->nik }})
                    </flux:text>
                </div>
            </div>

            <div class="flex gap-3">
                <flux:button type="submit" variant="primary">Simpan Project</flux:button>
                <flux:button href="{{ route('am.projects.index') }}" variant="ghost" wire:navigate>
                    Batal
                </flux:button>
            </div>
        </form>

    </div>
</x-layouts::app>