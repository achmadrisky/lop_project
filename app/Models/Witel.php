<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Witel extends Model
{
    use HasFactory;

    protected $fillable = ['treg_id', 'kode', 'nama'];

    public function treg()
    {
        return $this->belongsTo(Treg::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }
}