<x-layouts::app :title="__('Tambah Pelanggan')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div class="flex items-center gap-3">
            <flux:button href="{{ route('admin.customers.index') }}" variant="ghost" icon="arrow-left" wire:navigate/>
            <div>
                <flux:heading size="xl">Tambah Pelanggan</flux:heading>
                <flux:text class="mt-1">Tambah data Corporate Customer baru</flux:text>
            </div>
        </div>

        <div class="max-w-2xl">
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6">
                <form method="POST" action="{{ route('admin.customers.store') }}" class="flex flex-col gap-5">
                    @csrf

                    <div class="grid grid-cols-2 gap-4">
                        <flux:input
                            name="nipnas"
                            label="NIPNAS"
                            :value="old('nipnas')"
                            placeholder="Contoh: 2007053"
                            required
                            :invalid="$errors->has('nipnas')"
                            :error="$errors->first('nipnas')"
                        />
                        <flux:input
                            name="pic_phone"
                            label="No. Telp PIC"
                            :value="old('pic_phone')"
                            placeholder="Contoh: 08123456789"
                            :invalid="$errors->has('pic_phone')"
                            :error="$errors->first('pic_phone')"
                        />
                    </div>

                    <flux:input
                        name="nama_cc"
                        label="Nama Corporate Customer"
                        :value="old('nama_cc')"
                        placeholder="Contoh: BANK PEMBANGUNAN DAERAH SULTENG"
                        required
                        :invalid="$errors->has('nama_cc')"
                        :error="$errors->first('nama_cc')"
                    />

                    <flux:input
                        name="pic_name"
                        label="Nama PIC"
                        :value="old('pic_name')"
                        placeholder="Person In Charge pelanggan"
                        :invalid="$errors->has('pic_name')"
                        :error="$errors->first('pic_name')"
                    />

                    <flux:textarea
                        name="alamat"
                        label="Alamat"
                        :value="old('alamat')"
                        placeholder="Alamat lengkap pelanggan"
                        rows="3"
                    />

                    <div class="flex gap-3 pt-2">
                        <flux:button type="submit" variant="primary">Simpan</flux:button>
                        <flux:button href="{{ route('admin.customers.index') }}" variant="ghost" wire:navigate>Batal</flux:button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-layouts::app>