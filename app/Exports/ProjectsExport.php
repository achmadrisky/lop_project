<?php

namespace App\Exports;

use App\Models\Project;
use App\Models\ProjectUpdate;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ProjectsExport implements
    FromCollection,
    WithHeadings,
    WithStyles,
    WithTitle,
    ShouldAutoSize
{
    protected int $bulan;
    protected int $tahun;
    protected ?int $amId;

    public function __construct(int $bulan, int $tahun, ?int $amId = null)
    {
        $this->bulan = $bulan;
        $this->tahun = $tahun;
        $this->amId  = $amId;
    }

    public function collection()
    {
        $query = Project::with([
            'customer',
            'accountManager',
            'witel',
            'bud',
            'segmen',
            'strategiGtm',
            'updates' => fn($q) => $q->where('bulan', $this->bulan)->where('tahun', $this->tahun),
        ]);

        if ($this->amId) {
            $query->where('am_id', $this->amId);
        }

        $bulanNames = [
            1 => 'Januari',   2 => 'Februari', 3 => 'Maret',
            4 => 'April',     5 => 'Mei',      6 => 'Juni',
            7 => 'Juli',      8 => 'Agustus',  9 => 'September',
            10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        return $query->get()->map(function ($project) use ($bulanNames) {
            $update = $project->updates->first();

            return [
                'NO'                  => '',  // auto-increment di bawah
                'ID LOP'              => $project->id_lop,
                'WITEL'               => $project->witel->kode,
                'BUD'                 => $project->bud->kode,
                'SEGMEN'              => $project->segmen->kode,
                'STRATEGI GTM'        => $project->strategiGtm->nama,
                'ACCOUNT MANAGER'     => $project->accountManager->name,
                'NIK AM'              => $project->accountManager->nik,
                'NIPNAS'              => $project->customer->nipnas,
                'NAMA CC'             => $project->customer->nama_cc,
                'NAMA PROJECT'        => $project->nama_project,
                'DETAIL LAYANAN'      => $project->detail_layanan ?? '-',
                'TYPE ORDER AWAL'     => $project->type_order_awal ?? '-',
                'DETAIL MITRA'        => $project->detail_mitra ?? '-',
                'NILAI PROJECT MYTENS'=> $project->nilai_project_mytens ?? 0,
                // Update bulan ini
                'FUNNEL'              => $update?->funnel_mytens ?? '-',
                'STATUS'              => $update?->status_project ?? '-',
                'TYPE ORDER UPDATE'   => $update?->type_order ?? '-',
                'NILAI SCALLING'      => $update?->nilai_scalling ?? 0,
                'SKEMA PEMBAYARAN'    => $update?->skema_pembayaran ?? '-',
                'CATATAN'             => $update?->catatan ?? '-',
                'PERIODE'             => ($bulanNames[$this->bulan] ?? $this->bulan) . ' ' . $this->tahun,
            ];
        })->values()->map(function ($row, $index) {
            $row['NO'] = $index + 1;
            return $row;
        });
    }

    public function headings(): array
    {
        return [
            'NO',
            'ID LOP',
            'WITEL',
            'BUD',
            'SEGMEN',
            'STRATEGI GTM',
            'ACCOUNT MANAGER',
            'NIK AM',
            'NIPNAS',
            'NAMA CC',
            'NAMA PROJECT',
            'DETAIL LAYANAN',
            'TYPE ORDER AWAL',
            'DETAIL MITRA',
            'NILAI PROJECT MYTENS',
            'FUNNEL',
            'STATUS',
            'TYPE ORDER UPDATE',
            'NILAI SCALLING',
            'SKEMA PEMBAYARAN',
            'CATATAN',
            'PERIODE',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Header row styling
            1 => [
                'font' => [
                    'bold'  => true,
                    'color' => ['argb' => 'FFFFFFFF'],
                    'size'  => 11,
                ],
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF1E3A8A'], // Merah Telkom
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical'   => Alignment::VERTICAL_CENTER,
                ],
            ],
        ];
    }

    public function title(): string
    {
        $bulanNames = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agt',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        return 'LOP ' . ($bulanNames[$this->bulan] ?? $this->bulan) . ' ' . $this->tahun;
    }
}