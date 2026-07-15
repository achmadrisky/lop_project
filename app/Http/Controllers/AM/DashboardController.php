<?php

namespace App\Http\Controllers\AM;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectUpdate;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $amId     = Auth::id();
        $bulanIni = now()->month;
        $tahunIni = now()->year;

        // Stat Cards
        $totalProject = Project::where('am_id', $amId)->count();

        $totalWin = Project::where('am_id', $amId)
            ->whereHas('updates', fn($q) => $q->where('bulan', $bulanIni)
                ->where('tahun', $tahunIni)
                ->where('status_project', 'WIN'))
            ->count();

        $totalPipeline = Project::where('am_id', $amId)
            ->whereHas('updates', fn($q) => $q->where('bulan', $bulanIni)
                ->where('tahun', $tahunIni)
                ->where('status_project', 'Pipeline'))
            ->count();

        $totalF5 = Project::where('am_id', $amId)
            ->whereHas('updates', fn($q) => $q->where('bulan', $bulanIni)
                ->where('tahun', $tahunIni)
                ->where('funnel_mytens', 'F5'))
            ->count();

        // Project belum update bulan ini
        $belumUpdate = Project::where('am_id', $amId)
            ->whereDoesntHave('updates', fn($q) => $q->where('bulan', $bulanIni)
                ->where('tahun', $tahunIni))
            ->count();

        // Project perlu follow-up (F1-F4)
        $perluFollowUp = Project::where('am_id', $amId)
            ->whereHas('updates', fn($q) => $q->where('bulan', $bulanIni)
                ->where('tahun', $tahunIni)
                ->whereIn('funnel_mytens', ['F0', 'F1', 'F2', 'F3', 'F4']))  // ← tambah F0
            ->count();

        // Chart: trend 6 bulan
        $chartData = [];
        for ($i = 5; $i >= 0; $i--) {
            $date  = now()->subMonths($i);
            $bulan = $date->month;
            $tahun = $date->year;

            $chartData[] = [
                'label'    => $date->isoFormat('MMM YY'),
                'win'      => ProjectUpdate::whereHas('project', fn($q) => $q->where('am_id', $amId))
                    ->where('bulan', $bulan)->where('tahun', $tahun)->where('status_project', 'WIN')->count(),
                'pipeline' => ProjectUpdate::whereHas('project', fn($q) => $q->where('am_id', $amId))
                    ->where('bulan', $bulan)->where('tahun', $tahun)->where('status_project', 'Pipeline')->count(),
            ];
        }

        // Funnel progress bulan ini per AM
        $funnelProgress = [];
        foreach (['F0', 'F1', 'F2', 'F3', 'F4', 'F5'] as $funnel) {  // ← tambah F0
            $funnelProgress[$funnel] = ProjectUpdate::whereHas('project', fn($q) => $q->where('am_id', $amId))
                ->where('bulan', $bulanIni)
                ->where('tahun', $tahunIni)
                ->where('funnel_mytens', $funnel)
                ->count();
        }
        $totalUpdateBulanIni = array_sum($funnelProgress);

        // Project terbaru milik AM ini
        $projects = Project::with(['customer', 'latestUpdate'])
            ->where('am_id', $amId)
            ->latest()
            ->take(8)
            ->get();

        return view('am.dashboard', compact(
            'totalProject', 'totalWin', 'totalPipeline',
            'totalF5', 'belumUpdate', 'perluFollowUp',
            'chartData', 'projects',
            'bulanIni', 'tahunIni',
            'funnelProgress', 'totalUpdateBulanIni'  
        ));

        
    }
}