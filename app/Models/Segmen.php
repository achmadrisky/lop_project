<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Segmen extends Model
{
    use HasFactory;

    protected $fillable = ['kode', 'nama'];

    public function projects()
    {
        return $this->hasMany(Project::class);
    }
}