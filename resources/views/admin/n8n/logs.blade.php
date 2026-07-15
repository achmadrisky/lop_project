<x-layouts::app :title="__('Log Notifikasi N8N')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div class="flex items-center justify-between">
            <div>
                <flux:heading size="xl">Log Notifikasi N8N</flux:heading>
                <flux:text class="mt-1">Riwayat pengiriman notifikasi ke Telegram</flux:text>
            </div>

            {{-- Trigger dari halaman log --}}
            <form method="POST" action="{{ route('admin.n8n.trigger') }}" class="flex items-center gap-2">
                @csrf
                <flux:select name="bulan" class="w-32">
                    @foreach([1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',
                               7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember']
                               as $num => $nama)
                        <option value="{{ $num }}" @selected(now()->month == $num)>{{ $nama }}</option>
                    @endforeach
                </flux:select>
                <flux:select name="tahun" class="w-24">
                    @foreach(range(now()->year, 2024) as $y)
                        <option value="{{ $y }}">{{ $y }}</option>
                    @endforeach
                </flux:select>
                <flux:button type="submit" variant="primary" icon="bell">
                    Kirim Notifikasi
                </flux:button>
            </form>
        </div>

        @if(session('success'))
            <div class="flex items-center gap-3 px-4 py-3 rounded-lg bg-green-500/10 border border-green-500/20 text-green-400 text-sm">
                <flux:icon name="check-circle" class="w-5 h-5 flex-shrink-0"/>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="flex items-center gap-3 px-4 py-3 rounded-lg bg-red-500/10 border border-red-500/20 text-red-400 text-sm">
                <flux:icon name="x-circle" class="w-5 h-5 flex-shrink-0"/>
                {{ session('error') }}
            </div>
        @endif

        {{-- Tabel Log --}}
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-hidden">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800/50">
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">Waktu</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">Periode</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">Dikirim Oleh</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">Total AM</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider">Response</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse($logs as $log)
                        @php
                            $payload = is_array($log->payload) ? $log->payload : json_decode($log->payload, true);
                        @endphp
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                            <td class="px-4 py-3 text-zinc-500 text-xs">
                                {{ $log->triggered_at->isoFormat('D MMM Y, HH:mm') }}
                            </td>
                            <td class="px-4 py-3 text-zinc-700 dark:text-zinc-300">
                                {{ $payload['periode'] ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-zinc-700 dark:text-zinc-300">
                                {{ $log->triggeredBy->name ?? '-' }}
                            </td>
                            <td class="px-4 py-3">
                                <flux:badge color="blue" size="sm">
                                    {{ $payload['total_am'] ?? 0 }} AM
                                </flux:badge>
                            </td>
                            <td class="px-4 py-3">
                                @if($log->status === 'success')
                                    <flux:badge color="green" size="sm">Berhasil</flux:badge>
                                @elseif($log->status === 'failed')
                                    <flux:badge color="red" size="sm">Gagal</flux:badge>
                                @else
                                    <flux:badge color="yellow" size="sm">Pending</flux:badge>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-zinc-400 text-xs">
                                @if($log->response_code)
                                    <span class="{{ $log->response_code === 200 ? 'text-green-500' : 'text-red-500' }}">
                                        HTTP {{ $log->response_code }}
                                    </span>
                                @elseif($log->error_message)
                                    <span class="text-red-400 truncate max-w-[200px] block">
                                        {{ Str::limit($log->error_message, 50) }}
                                    </span>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-zinc-400">
                                <flux:icon name="bell" class="w-10 h-10 mx-auto mb-3 opacity-30"/>
                                <p>Belum ada log notifikasi</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if($logs->hasPages())
                <div class="px-4 py-3 border-t border-zinc-100 dark:border-zinc-800">
                    {{ $logs->links() }}
                </div>
            @endif
        </div>

    </div>
</x-layouts::app>