<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Customer;
use App\Models\User;
use App\Models\Witel;
use App\Models\Bud;
use App\Models\Segmen;
use App\Models\StrategiGtm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Exports\ProjectsExport;
use App\Models\ProjectUpdate;
use Maatwebsite\Excel\Facades\Excel;


class ProjectController extends Controller
{
    private function getMasterData(): array
    {
        return [
            'customers'   => Customer::orderBy('nama_cc')->get(),
            'ams'         => User::where('role', 'am')->where('is_active', true)->orderBy('name')->get(),
            'witels'      => Witel::with('treg')->orderBy('kode')->get(),
            'buds'        => Bud::orderBy('kode')->get(),
            'segmens'     => Segmen::orderBy('kode')->get(),
            'strategiGtm' => StrategiGtm::orderBy('nama')->get(),
        ];
    }

    public function index(Request $request)
    {
        $query = Project::with([
            'customer',
            'accountManager',
            'witel',
            'bud',
            'segmen',
            'latestUpdate',
        ])->latest();

        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(function ($q) use ($keyword) {
                $q->where('id_lop', 'like', "%{$keyword}%")
                  ->orWhere('nama_project', 'like', "%{$keyword}%")
                  ->orWhereHas('customer', fn($q) => $q->where('nama_cc', 'like', "%{$keyword}%"));
            });
        }

        if ($request->filled('am_id')) {
            $query->where('am_id', $request->am_id);
        }

        if ($request->filled('status')) {
            $query->whereHas('latestUpdate', fn($q) => $q->where('status_project', $request->status));
        }

        if ($request->filled('bulan') && $request->filled('tahun')) {
            $query->whereHas('updates', function ($q) use ($request) {
                $q->where('bulan', $request->bulan)
                  ->where('tahun', $request->tahun);
            });
        }

        $projects = $query->paginate(20)->withQueryString();
        $ams      = User::where('role', 'am')->orderBy('name')->get();

        return view('admin.projects.index', compact('projects', 'ams'));
    }

    public function create()
    {
        return view('admin.projects.create', $this->getMasterData());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_lop'              => ['required', 'string', 'max:30', 'unique:projects,id_lop'],
            'no_lop'              => ['nullable', 'string', 'max:20'],
            'customer_id'         => ['required', 'exists:customers,id'],
            'am_id'               => ['required', 'exists:users,id'],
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

        $validated['has_produk_digital'] = $request->boolean('has_produk_digital');

        $project = Project::create($validated);

        return redirect()->route('admin.projects.show', $project)
            ->with('success', "Project {$project->id_lop} berhasil ditambahkan.");
    }

    public function export(Request $request)
    {
        $bulan = $request->filled('bulan') ? (int)$request->bulan : now()->month;
        $tahun = $request->filled('tahun') ? (int)$request->tahun : now()->year;
        $amId  = $request->filled('am_id') ? (int)$request->am_id : null;

        $bulanNames = [
            1 => 'Januari',   2 => 'Februari', 3 => 'Maret',
            4 => 'April',     5 => 'Mei',      6 => 'Juni',
            7 => 'Juli',      8 => 'Agustus',  9 => 'September',
            10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $filename = 'LOP_' . ($bulanNames[$bulan] ?? $bulan) . '_' . $tahun . '.xlsx';

        return Excel::download(new ProjectsExport($bulan, $tahun, $amId), $filename);
    }

    public function show(Project $project)
    {
        $project->load([
            'customer',
            'accountManager',
            'witel.treg',
            'bud',
            'segmen',
            'strategiGtm',
            'updates.updatedBy',
        ]);

        return view('admin.projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', array_merge(
            ['project' => $project],
            $this->getMasterData()
        ));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'id_lop'              => ['required', 'string', 'max:30', "unique:projects,id_lop,{$project->id}"],
            'no_lop'              => ['nullable', 'string', 'max:20'],
            'customer_id'         => ['required', 'exists:customers,id'],
            'am_id'               => ['required', 'exists:users,id'],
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

        $validated['has_produk_digital'] = $request->boolean('has_produk_digital');
        $project->update($validated);

        return redirect()->route('admin.projects.show', $project)
            ->with('success', "Project {$project->id_lop} berhasil diperbarui.");
    }

    public function destroy(Project $project)
        {
            $idLop = $project->id_lop;
            $project->delete();

            return redirect()->route('admin.projects.index')
                ->with('success', "Project {$idLop} berhasil dihapus.");
        }

        public function createUpdate(Project $project)
    {
        $project->load(['customer']);
        $bulanIni = now()->month;
        $tahunIni = now()->year;

        $existingUpdate = $project->updateForPeriod($bulanIni, $tahunIni);

        if ($existingUpdate) {
            return redirect()->route('admin.projects.edit-update', [$project, $existingUpdate]);
        }

        return view('admin.projects.create-update', compact(
            'project', 'bulanIni', 'tahunIni'
        ));
    }

    public function storeUpdate(Request $request, Project $project)
    {
        $validated = $request->validate([
            'bulan'            => ['required', 'integer', 'min:1', 'max:12'],
            'tahun'            => ['required', 'integer', 'min:2020'],
            'funnel_mytens'    => ['nullable', 'in:F0,F1,F2,F3,F4,F5'],
            'status_project'   => ['required', 'in:Draft,Prospek,Pipeline,WIN,LOSS,HOLD,Cancel'],
            'type_order'       => ['nullable', 'in:AO,MO,RO'],
            'nilai_scalling'   => ['nullable', 'numeric', 'min:0'],
            'skema_pembayaran' => ['nullable', 'in:RECURRING,ONE TIME,INSTALLMENT'],
            'catatan'          => ['nullable', 'string', 'max:1000'],
        ]);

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

        return redirect()->route('admin.projects.show', $project)
            ->with('success', 'Update project berhasil disimpan.');
    }

    public function editUpdate(Project $project, ProjectUpdate $update)
    {
        if ($update->project_id !== $project->id) {
            abort(403);
        }

        $project->load(['customer']);

        return view('admin.projects.edit-update', compact('project', 'update'));
    }

    public function updateUpdate(Request $request, Project $project, ProjectUpdate $update)
    {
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

        return redirect()->route('admin.projects.show', $project)
            ->with('success', 'Update project berhasil diperbarui.');
    }

    public function destroyUpdate(Project $project, ProjectUpdate $update)
    {
        if ($update->project_id !== $project->id) {
            abort(403);
        }

        $update->delete();

        return redirect()->route('admin.projects.show', $project)
            ->with('success', 'Update project berhasil dihapus.');
    }
}