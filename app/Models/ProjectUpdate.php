<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectUpdate extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'updated_by',
        'bulan',
        'tahun',
        'funnel_mytens',
        'status_project',
        'type_order',
        'nilai_scalling',
        'skema_pembayaran',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'bulan'          => 'integer',
            'tahun'          => 'integer',
            'nilai_scalling' => 'decimal:2',
        ];
    }

    // ─── Konstanta ───────────────────────────────────────────────────────────

    public const STATUS_LIST = [
        'Draft',     // Project baru, belum aktif
        'Prospek',   // F0-F1: Lead & Opportunity
        'Pipeline',  // F2-F4: Solution Mgmt, Bidding, Negotiation
        'WIN',       // F5: Contract signed, billing complete
        'LOSS',      // Kalah tender/bidding
        'HOLD',      // Ditunda sementara
        'Cancel',    // Dibatalkan (pindah segmen, dll)
    ];

    public const FUNNEL_LIST = ['F0', 'F1', 'F2', 'F3', 'F4', 'F5'];    

    public const SKEMA_LIST = ['RECURRING', 'ONE TIME', 'INSTALLMENT'];

    // ─── Relasi ──────────────────────────────────────────────────────────────

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // ─── Accessors ───────────────────────────────────────────────────────────

    public function getPeriodeLabelAttribute(): string
    {
        $bulanNames = [
            1 => 'Januari',   2 => 'Februari', 3 => 'Maret',
            4 => 'April',     5 => 'Mei',      6 => 'Juni',
            7 => 'Juli',      8 => 'Agustus',  9 => 'September',
            10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        return ($bulanNames[$this->bulan] ?? '-') . ' ' . $this->tahun;
    }

    public function getStatusBadgeColorAttribute(): string
    {
        return match ($this->status_project) {
            'WIN'      => 'green',
            'LOSS'     => 'red',
            'HOLD'     => 'yellow',
            'Cancel'   => 'gray',
            'Draft'    => 'blue',
            'Prospek'  => 'indigo',
            'Pipeline' => 'purple',
            default    => 'gray',
        };
    }

    // ─── Scopes ──────────────────────────────────────────────────────────────

    public function scopeForPeriod($query, int $bulan, int $tahun)
    {
        return $query->where('bulan', $bulan)->where('tahun', $tahun);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status_project', $status);
    }

    public function scopeByFunnel($query, string $funnel)
    {
        return $query->where('funnel_mytens', $funnel);
    }
}