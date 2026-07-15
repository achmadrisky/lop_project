<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'id_lop',
        'no_lop',
        'customer_id',
        'am_id',
        'witel_id',
        'bud_id',
        'segmen_id',
        'strategi_gtm_id',
        'nama_project',
        'detail_layanan',
        'has_produk_digital',
        'qty_produk_digital',
        'est_rev_digital',
        'type_order_awal',
        'detail_mitra',
        'nilai_project_mytens',
    ];

    protected function casts(): array
    {
        return [
            'has_produk_digital'   => 'boolean',
            'est_rev_digital'      => 'decimal:2',
            'nilai_project_mytens' => 'decimal:2',
        ];
    }

    // ─── Relasi ──────────────────────────────────────────────────────────────

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function accountManager()
    {
        return $this->belongsTo(User::class, 'am_id');
    }

    public function witel()
    {
        return $this->belongsTo(Witel::class);
    }

    public function bud()
    {
        return $this->belongsTo(Bud::class);
    }

    public function segmen()
    {
        return $this->belongsTo(Segmen::class);
    }

    public function strategiGtm()
    {
        return $this->belongsTo(StrategiGtm::class, 'strategi_gtm_id');
    }

    public function updates()
    {
        return $this->hasMany(ProjectUpdate::class)
            ->orderBy('tahun')
            ->orderBy('bulan');
    }

    public function latestUpdate()
    {
        return $this->hasOne(ProjectUpdate::class)
            ->orderByDesc('tahun')
            ->orderByDesc('bulan');
    }

    public function updateForPeriod(int $bulan, int $tahun)
    {
        return $this->updates()
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->first();
    }

    // ─── Scopes ──────────────────────────────────────────────────────────────

    public function scopeForAm($query, int $amId)
    {
        return $query->where('am_id', $amId);
    }

    public function scopeWithLatestUpdate($query)
    {
        return $query->with(['latestUpdate']);
    }

    // ─── Accessors ───────────────────────────────────────────────────────────

    public function getStatusTerkiniAttribute(): ?string
    {
        return $this->latestUpdate?->status_project;
    }

    public function getFunnelTerkiniAttribute(): ?string
    {
        return $this->latestUpdate?->funnel_mytens;
    }
}