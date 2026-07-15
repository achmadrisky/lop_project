<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StrategiGtm extends Model
{
    use HasFactory;

    protected $table = 'strategi_gtm';

    protected $fillable = ['nama'];

    public function projects()
    {
        return $this->hasMany(Project::class, 'strategi_gtm_id');
    }
}