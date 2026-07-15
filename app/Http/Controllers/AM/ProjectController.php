<?php

namespace App\Http\Controllers\AM;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectUpdate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    /**
     * Pastikan AM hanya bisa akses project miliknya sendiri.
     */
    private function authorizeProject(Project $project): void
    {
        if ($project->am_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke project ini.');
        }
    }

    public function index(Request $request)
    {
        $query = Project::with(['customer', 'latestUpdate', 'witel'])
            ->where('am_id', Auth::id())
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

        if ($request->filled('funnel')) {
            $query->whereHas('latestUpdate', fn($q) => $q->where('funnel_mytens', $request->funnel));
        }

        $projects = $query->paginate(15)->withQueryString();

        return view('am.projects.index', compact('projects'));
    }

    public function show(Project $project)
    {
        $this->authorizeProject($project);

        $project->load([
            'customer',
            'witel.treg',
            'bud',
            'segmen',
            'strategiGtm',
            'updates' => fn($q) => $q->orderByDesc('tahun')->orderByDesc('bulan'),
            'updates.updatedBy',
        ]);

        return view('am.projects.show', compact('project'));
    }

    public function create()
    {
        $customers   = \App\Models\Customer::orderBy('nama_cc')->get();
        $witels      = \App\Models\Witel::with('treg')->orderBy('kode')->get();
        $buds        = \App\Models\Bud::orderBy('kode')->get();
        $segmens     = \App\Models\Segmen::orderBy('kode')->get();
        $strategiGtm = \App\Models\StrategiGtm::orderBy('nama')->get();

        return view('am.projects.create', compact(
            'customers', 'witels', 'buds', 'segmens', 'strategiGtm'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_lop'              => ['required', 'string', 'max:30', 'unique:projects,id_lop'],
            'no_lop'              => ['nullable', 'string', 'max:20'],
            'customer_id'         => ['required', 'exists:customers,id'],
            'witel_id'            => ['required', 'exists:witels,id'],
            'bud_id'              => ['required', 'exists:buds,id'],
            'segmen_id'           => ['required', 'exists:segmens,id'],
            'strategi_gtm_id'     => ['required', 'exists:strategi_gtm,id'],
            'nama_project'        => ['required', 'string', 'max:255'],
            'detail_layanan'      => ['nullable', 'string'],
            'has_produk_digital'  => ['nullable', 'boolean'],
            'qty_produk_digital'  => ['nullable', 'string', 'max:100'],
            'est_rev_digital'     => ['nullable', 'numeric', 'min:0'],
            'type_order_awal'     => ['nullable', 'in:AO,MO,RO'],
            'detail_mitra'        => ['nullable', 'string', 'max:100'],
            'nilai_project_mytens'=> ['nullable', 'numeric', 'min:0'],
        ]);

        // AM hanya bisa tambah project untuk dirinya sendiri
        $validated['am_id']              = Auth::id();
        $validated['has_produk_digital'] = $request->boolean('has_produk_digital');

        $project = \App\Models\Project::create($validated);

        return redirect()->route('am.projects.show', $project)
            ->with('success', "Project {$project->id_lop} berhasil ditambahkan.");
    }
    public function createUpdate(Project $project)
    {
        $this->authorizeProject($project);

        $bulanIni = now()->month;
        $tahunIni = now()->year;

        // Cek apakah update bulan ini sudah ada
        $existingUpdate = $project->updateForPeriod($bulanIni, $tahunIni);

        // Kalau sudah ada → langsung ke edit
        if ($existingUpdate) {
            return redirect()->route('am.projects.edit-update', [$project, $existingUpdate]);
        }

        // Belum ada → ke form create-update
        return view('am.projects.create-update', compact(
            'project', 'bulanIni', 'tahunIni'
        ));
    }
    public function storeUpdate(Request $request, Project $project)
    {
        $this->authorizeProject($project);

        $validated = $request->validate([
            'bulan'            => ['required', 'integer', 'min:1', 'max:12'],
            'tahun'            => ['required', 'integer', 'min:2020'],
            'funnel_mytens'    => ['nullable', 'in:F0,F1,F2,F3,F4,F5'],
            'status_project'   => ['required', 'in:Draft,Prospek,Pipeline,WIN,LOSS,HOLD,Cancel'],
            'type_order'       => ['nullable', 'in:AO,MO,RO'],
            'nilai_scalling'   => ['nullable', 'numeric', 'min:0'],
            'skema_pembayaran' => ['nullable', 'in:RECURRING,ONE TIME,INSTALLMENT'],
            'catatan'          => ['nullable', 'string', 'max:1000'],
        ], [
            'status_project.required' => 'Status project wajib diisi.',
            'status_project.in'       => 'Status project tidak valid.',
        ]);

        // Cek duplikat periode
        $exists = ProjectUpdate::where('project_id', $project->id)
            ->where('bulan', $validated['bulan'])
            ->where('tahun', $validated['tahun'])
            ->exists();

        if ($exists) {
            return back()->withErrors([
                'bulan' => 'Update untuk periode ini sudah ada. Silakan edit yang sudah ada.',
            ])->withInput();
        }

        $validated['project_id'] = $project->id;
        $validated['updated_by'] = Auth::id();

        ProjectUpdate::create($validated);

        return redirect()->route('am.projects.show', $project)
            ->with('success', 'Update project berhasil disimpan.');
    }

    public function editUpdate(Project $project, ProjectUpdate $update)
    {
        $this->authorizeProject($project);

        // Pastikan update ini milik project yang benar
        if ($update->project_id !== $project->id) {
            abort(403);
        }

        return view('am.projects.edit-update', compact('project', 'update'));
    }

    public function updateUpdate(Request $request, Project $project, ProjectUpdate $update)
    {
        $this->authorizeProject($project);

        if ($update->project_id !== $project->id) {
            abort(403);
        }

        $validated = $request->validate([
            'funnel_mytens'    => ['nullable', 'in:F0,F1,F2,F3,F4,F5'],
            'status_project'   => ['required', 'in:Draft,Prospek,Pipeline,WIN,LOSS,HOLD,Cancel'],
            'type_order'       => ['nullable', 'in:AO,MO,RO'],
            'nilai_scalling'   => ['nullable', 'numeric', 'min:0'],
            'skema_pembayaran' => ['nullable', 'in:RECURRING,ONE TIME,INSTALLMENT'],
            'catatan'          => ['nullable', 'string', 'max:1000'],
        ]);

        $update->update($validated);

        return redirect()->route('am.projects.show', $project)
            ->with('success', 'Update project berhasil diperbarui.');
    }
}