<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nipnas',
        'nama_cc',
        'alamat',
        'pic_name',
        'pic_phone',
    ];

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where('nama_cc', 'like', "%{$keyword}%")
                     ->orWhere('nipnas', 'like', "%{$keyword}%");
    }
}