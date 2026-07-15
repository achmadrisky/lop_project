<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectUpdate;
use App\Models\User;
use App\Models\Customer;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $bulanIni = now()->month;
        $tahunIni = now()->year;

        // Statistik yang aman ditampilkan ke viewer
        $totalProject  = Project::count();
        $totalCustomer = Customer::count();
        $totalAm       = User::where('role', 'am')->where('is_active', true)->count();

        $totalWin = ProjectUpdate::where('bulan', $bulanIni)
            ->where('tahun', $tahunIni)
            ->where('status_project', 'WIN')
            ->count();

        $totalPipeline = ProjectUpdate::where('bulan', $bulanIni)
            ->where('tahun', $tahunIni)
            ->where('status_project', 'Pipeline')
            ->count();

        // Chart 6 bulan
        $chartData = [];
        for ($i = 5; $i >= 0; $i--) {
            $date  = now()->subMonths($i);
            $bulan = $date->month;
            $tahun = $date->year;

            $chartData[] = [
                'label'    => $date->isoFormat('MMM YY'),
                'win'      => ProjectUpdate::where('bulan', $bulan)->where('tahun', $tahun)->where('status_project', 'WIN')->count(),
                'pipeline' => ProjectUpdate::where('bulan', $bulan)->where('tahun', $tahun)->where('status_project', 'Pipeline')->count(),
            ];
        }

        // Funnel bulan ini
        $funnelData = [];
        foreach (['F1', 'F2', 'F3', 'F4', 'F5'] as $funnel) {
            $funnelData[$funnel] = ProjectUpdate::where('bulan', $bulanIni)
                ->where('tahun', $tahunIni)
                ->where('funnel_mytens', $funnel)
                ->count();
        }

        return view('user.dashboard', compact(
            'totalProject', 'totalCustomer', 'totalAm',
            'totalWin', 'totalPipeline',
            'chartData', 'funnelData',
            'bulanIni', 'tahunIni'
        ));
    }

    public function projects(Request $request)
    {
        $query = Project::with(['customer', 'accountManager', 'latestUpdate', 'witel'])
            ->latest();

        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(function ($q) use ($keyword) {
                $q->where('id_lop', 'like', "%{$keyword}%")
                  ->orWhere('nama_project', 'like', "%{$keyword}%")
                  ->orWhereHas('customer', fn($q) => $q->where('nama_cc', 'like', "%{$keyword}%"));
            });
        }

        if ($request->filled('status')) {
            $query->whereHas('latestUpdate', fn($q) => $q->where('status_project', $request->status));
        }

        if ($request->filled('bulan') && $request->filled('tahun')) {
            $query->whereHas('updates', function ($q) use ($request) {
                $q->where('bulan', $request->bulan)->where('tahun', $request->tahun);
            });
        }

        $projects = $query->paginate(20)->withQueryString();

        return view('user.projects', compact('projects'));
    }

}