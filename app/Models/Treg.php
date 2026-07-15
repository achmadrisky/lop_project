<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Treg extends Model
{
    use HasFactory;

    protected $fillable = ['kode', 'nama'];

    public function witels()
    {
        return $this->hasMany(Witel::class);
    }
}