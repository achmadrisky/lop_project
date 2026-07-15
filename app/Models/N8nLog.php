<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class N8nLog extends Model
{
    use HasFactory;

    protected $table = 'n8n_logs';

    protected $fillable = [
        'triggered_by',
        'webhook_url',
        'payload',
        'response_code',
        'response_body',
        'status',
        'error_message',
        'triggered_at',
    ];

    protected function casts(): array
    {
        return [
            'payload'      => 'array',
            'triggered_at' => 'datetime',
        ];
    }

    public function triggeredBy()
    {
        return $this->belongsTo(User::class, 'triggered_by');
    }

    public function isSuccess(): bool
    {
        return $this->status === 'success';
    }
}