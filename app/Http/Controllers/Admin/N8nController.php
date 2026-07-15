<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\N8nLog;
use App\Models\ProjectUpdate;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class N8nController extends Controller
{
    public function trigger(Request $request)
    {
        $request->validate([
            'bulan' => ['required', 'integer', 'min:1', 'max:12'],
            'tahun' => ['required', 'integer', 'min:2020'],
        ]);

        $webhookUrl = config('services.n8n.webhook_url');

        if (! $webhookUrl) {
            return back()->with('error', 'URL webhook N8N belum dikonfigurasi di .env');
        }

        $bulan = (int) $request->bulan;
        $tahun = (int) $request->tahun;

        $bulanNames = [
            1 => 'Januari',   2 => 'Februari', 3 => 'Maret',
            4 => 'April',     5 => 'Mei',      6 => 'Juni',
            7 => 'Juli',      8 => 'Agustus',  9 => 'September',
            10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        // Ambil semua AM aktif beserta project yang belum F5
        $ams = User::where('role', 'am')
            ->where('is_active', true)
            ->with(['projects' => function ($q) use ($bulan, $tahun) {
                $q->whereHas('updates', function ($q) use ($bulan, $tahun) {
                    $q->where('bulan', $bulan)
                    ->where('tahun', $tahun)
                    ->whereIn('funnel_mytens', ['F0','F1', 'F2', 'F3', 'F4']);
                })->with(['customer', 'updates' => fn($q) => $q->where('bulan', $bulan)->where('tahun', $tahun)]);
            }])
            ->get();

        $summary = $ams->map(function ($am) use ($bulan, $tahun, $bulanNames) {

            // Filter: hanya project yang F1-F4 DAN bukan Cancel
            $projectsBelumF5 = $am->projects->filter(function ($project) use ($bulan, $tahun) {
                $update = $project->updates->first();
                return $update
                    && in_array($update->funnel_mytens, ['F0','F1', 'F2', 'F3', 'F4'])
                    && $update->status_project !== 'Cancel';  // ← exclude Cancel
            });

            return [
                'account_manager'   => strtoupper($am->name),
                'am_nik'            => $am->nik,
                'am_email'          => $am->email,
                'telegram_chat_id'  => $am->telegram_chat_id,
                'telegram_username' => $am->telegram_username,
                'periode'           => ($bulanNames[$bulan] ?? $bulan) . ' ' . $tahun,
                'total_project'     => $projectsBelumF5->count(),
                'projects'          => $projectsBelumF5->map(function ($p) use ($bulan, $tahun) {
                    $update = $p->updates->first();
                    return [
                        'id_lop'         => $p->id_lop,
                        'nama_cc'        => $p->customer->nama_cc,
                        'nama_project'   => $p->nama_project,
                        'detail_layanan' => $p->detail_layanan ?? '-',
                        'funnel_mei'     => $update?->funnel_mytens ?? '-',
                        'status_mei'     => $update?->status_project ?? '-',
                        'keterangan'     => $update?->catatan ?? '-',
                    ];
                })->values(),
            ];

        // Filter: hanya AM yang punya project belum F5 (dan bukan cancel)
        })->filter(fn($am) => $am['total_project'] > 0)->values();

        $payload = [
           'triggered_by' => Auth::user()?->name,
            'triggered_at' => now()->toIso8601String(),
            'periode'      => ($bulanNames[$bulan] ?? $bulan) . ' ' . $tahun,
            'bulan'        => $bulan,
            'tahun'        => $tahun,
            'total_am'     => $summary->count(),
            'summary'      => $summary,
        ];

        // Simpan log dengan status pending
        $log = N8nLog::create([
            'triggered_by' => Auth::id(),
            'webhook_url'  => $webhookUrl,
            'payload'      => $payload,
            'status'       => 'pending',
            'triggered_at' => now(),
        ]);

        try {
            $response = Http::timeout(15)
                ->withHeaders([
                    'Content-Type'    => 'application/json',
                    'ngrok-skip-browser-warning' => 'true',  // ← bypass ngrok warning page
                ])
                ->withoutVerifying() 
                ->post($webhookUrl, $payload);

            $log->update([
                'response_code' => $response->status(),
                'response_body' => $response->body(),
                'status'        => $response->successful() ? 'success' : 'failed',
            ]);

            if ($response->successful()) {
                return back()->with('success',
                    "Notifikasi berhasil dikirim ke {$summary->count()} AM via Telegram!");
            }

            return back()->with('error',
                "N8N merespons kode {$response->status()}. Cek log N8N untuk detail.");

        } catch (\Exception $e) {
            Log::error('N8N webhook failed', [
                'error'  => $e->getMessage(),
                'log_id' => $log->id,
            ]);

            $log->update([
                'status'        => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            return back()->with('error', 'Gagal terhubung ke N8N: ' . $e->getMessage());
        }
    }

    public function logs(Request $request)
    {
        $logs = N8nLog::with('triggeredBy')
            ->latest('triggered_at')
            ->paginate(20);

        return view('admin.n8n.logs', compact('logs'));
    }
}