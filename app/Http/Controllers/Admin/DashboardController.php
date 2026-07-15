<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectUpdate;
use App\Models\User;
use App\Models\Customer;
use Illuminate\Http\Request; 



class DashboardController extends Controller
{
    public function index(Request $request)
    {

        $bulanIni = $request->filled('bulan') ? (int)$request->bulan : now()->month;
        $tahunIni = $request->filled('tahun') ? (int)$request->tahun : now()->year;

        // ── Stat Cards ────────────────────────────────────────────────────────
        $totalProject  = Project::count();
        $totalCustomer = Customer::count();
        $totalAm       = User::where('role', 'am')->where('is_active', true)->count();

        $updatesBulanIni = ProjectUpdate::where('bulan', $bulanIni)->where('tahun', $tahunIni);

        $totalF5       = (clone $updatesBulanIni)->where('funnel_mytens', 'F5')->count();
        $totalAktif    = (clone $updatesBulanIni)->whereIn('funnel_mytens', ['F0','F1','F2','F3','F4'])
                            ->where('status_project', '!=', 'Cancel')->count();
        $totalCancel   = (clone $updatesBulanIni)->where('status_project', 'Cancel')->count();
        $totalHold     = (clone $updatesBulanIni)->where('status_project', 'HOLD')->count();

        // Project belum diupdate bulan ini
        $belumUpdate = Project::whereDoesntHave('updates', fn($q) =>
            $q->where('bulan', $bulanIni)->where('tahun', $tahunIni)
        )->count();

        // Status bulan ini
        $updatesBulanIni = ProjectUpdate::where('bulan', $bulanIni)
            ->where('tahun', $tahunIni);

        $totalWin      = (clone $updatesBulanIni)->where('status_project', 'WIN')->count();
        $totalPipeline = (clone $updatesBulanIni)->where('status_project', 'Pipeline')->count();
        $totalCancel     = (clone $updatesBulanIni)->where('status_project', 'Cancel')->count();
        $totalHold     = (clone $updatesBulanIni)->where('status_project', 'HOLD')->count();

        // ── Chart: Status per bulan (6 bulan terakhir) ────────────────────────
        $chartData = [];
        for ($i = 5; $i >= 0; $i--) {
            $date  = now()->subMonths($i);
            $bulan = $date->month;
            $tahun = $date->year;

            // ── Chart: Distribusi Funnel bulan yang dipilih ───────────────────────
            $chartData = [
                'labels' => ['F0', 'F1', 'F2', 'F3', 'F4', 'F5', 'Cancel'],
                'data'   => [
                    ProjectUpdate::where('bulan', $bulanIni)->where('tahun', $tahunIni)->where('funnel_mytens', 'F0')->count(),
                    ProjectUpdate::where('bulan', $bulanIni)->where('tahun', $tahunIni)->where('funnel_mytens', 'F1')->count(),
                    ProjectUpdate::where('bulan', $bulanIni)->where('tahun', $tahunIni)->where('funnel_mytens', 'F2')->count(),
                    ProjectUpdate::where('bulan', $bulanIni)->where('tahun', $tahunIni)->where('funnel_mytens', 'F3')->count(),
                    ProjectUpdate::where('bulan', $bulanIni)->where('tahun', $tahunIni)->where('funnel_mytens', 'F4')->count(),
                    ProjectUpdate::where('bulan', $bulanIni)->where('tahun', $tahunIni)->where('funnel_mytens', 'F5')->count(),
                    ProjectUpdate::where('bulan', $bulanIni)->where('tahun', $tahunIni)->where('status_project', 'Cancel')->count(),
                ],
                'periode' => ($bulanNames[$bulanIni] ?? $bulanIni) . ' ' . $tahunIni,
            ];
        }
        // ── Chart: Distribusi Funnel bulan ini ───────────────────────────────
        $funnelData = [];
        foreach (['F0','F1', 'F2', 'F3', 'F4', 'F5'] as $funnel) {
            $funnelData[$funnel] = ProjectUpdate::where('bulan', $bulanIni)
                ->where('tahun', $tahunIni)
                ->where('funnel_mytens', $funnel)
                ->count();
        }

        // Total project yang belum F5 (perlu reminder N8N)
        $perluReminder = ProjectUpdate::where('bulan', $bulanIni)
            ->where('tahun', $tahunIni)
            ->whereIn('funnel_mytens', ['F0','F1', 'F2', 'F3', 'F4'])
            ->count();

        $sudahF5 = $funnelData['F5'];

        // ── Tabel: Project terbaru ────────────────────────────────────────────
        $projectTerbaru = Project::with(['customer', 'accountManager', 'latestUpdate'])
            ->latest()
            ->take(5)
            ->get();

        // ── Tabel: Rekap per AM bulan ini ─────────────────────────────────────
        $rekapAm = User::where('role', 'am')
            ->where('is_active', true)
            ->withCount([
                'projects',
                'projects as win_count' => fn($q) => $q->whereHas('updates', fn($q) =>
                    $q->where('bulan', $bulanIni)->where('tahun', $tahunIni)->where('status_project', 'WIN')
                ),
                'projects as pipeline_count' => fn($q) => $q->whereHas('updates', fn($q) =>
                    $q->where('bulan', $bulanIni)->where('tahun', $tahunIni)->where('status_project', 'Pipeline')
                ),
            ])
            ->get();

        return view('admin.dashboard', compact(
            'totalProject', 'totalAm', 'totalCustomer',
            'totalF5', 'totalAktif', 'totalCancel', 'totalHold', 'belumUpdate',
            'chartData', 'funnelData',
            'projectTerbaru', 'rekapAm',
            'bulanIni', 'tahunIni',
            'perluReminder', 'sudahF5'
        ));
    }
}