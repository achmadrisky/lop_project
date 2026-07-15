<x-layouts::app :title="__('Edit User')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div class="flex items-center gap-3">
            <flux:button href="{{ route('admin.users.index') }}" variant="ghost" icon="arrow-left" wire:navigate/>
            <div>
                <flux:heading size="xl">Edit User</flux:heading>
                <flux:text class="mt-1">{{ $user->name }}</flux:text>
            </div>
        </div>

        <div class="max-w-2xl">
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6">
                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="flex flex-col gap-5">
                    @csrf @method('PUT')

                    <div class="grid grid-cols-2 gap-4">
                        <flux:input
                            name="nik"
                            label="NIK"
                            :value="old('nik', $user->nik)"
                            required
                            :invalid="$errors->has('nik')"
                            :error="$errors->first('nik')"
                        />
                        <flux:select name="role" label="Role" required
                            :disabled="$user->id === auth()->id()">
                            <option value="user"  @selected(old('role') === 'user')>User (Viewer)</option>
                            <option value="am" @selected(old('role', $user->role) === 'am')>Account Manager</option>
                            <option value="admin" @selected(old('role', $user->role) === 'admin')>Administrator</option>
                        </flux:select>
                    </div>

                    <flux:input
                        name="name"
                        label="Nama Lengkap"
                        :value="old('name', $user->name)"
                        required
                        :invalid="$errors->has('name')"
                        :error="$errors->first('name')"
                    />

                    <flux:input
                        name="email"
                        type="email"
                        label="Email"
                        :value="old('email', $user->email)"
                        required
                        :invalid="$errors->has('email')"
                        :error="$errors->first('email')"
                    />

                    <flux:input
                        name="telegram_chat_id"
                        label="Telegram Chat ID"
                        :value="old('telegram_chat_id', $user->telegram_chat_id)"
                        placeholder="Contoh: 6291471717"
                        :invalid="$errors->has('telegram_chat_id')"
                        :error="$errors->first('telegram_chat_id')"
                    />
                    <flux:input
                        name="telegram_username"
                        label="Telegram Username"
                        :value="old('telegram_username', $user->telegram_username)"
                        placeholder="Contoh: rani_rieska (tanpa @)"
                        :invalid="$errors->has('telegram_username')"
                        :error="$errors->first('telegram_username')"
                    />

                    <div class="border-t border-zinc-100 dark:border-zinc-800 pt-4">
                        <flux:text size="sm" class="text-zinc-400 mb-3">
                            Kosongkan password jika tidak ingin mengubahnya
                        </flux:text>
                        <div class="grid grid-cols-2 gap-4">
                            <flux:input
                                name="password"
                                type="password"
                                label="Password Baru"
                                placeholder="Kosongkan jika tidak diubah"
                                viewable
                                :invalid="$errors->has('password')"
                                :error="$errors->first('password')"
                            />
                            <flux:input
                                name="password_confirmation"
                                type="password"
                                label="Konfirmasi Password"
                                placeholder="Ulangi password baru"
                                viewable
                            />
                        </div>
                    </div>

                    <div class="flex gap-3 pt-2">
                        <flux:button type="submit" variant="primary">Simpan Perubahan</flux:button>
                        <flux:button href="{{ route('admin.users.index') }}" variant="ghost" wire:navigate>Batal</flux:button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-layouts::app>