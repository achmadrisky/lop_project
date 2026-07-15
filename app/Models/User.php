<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Hidden;  
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;


/**
 * @property int    $id
 * @property string $nik
 * @property string $name
 * @property string $email
 * @property string $role
 * @property bool   $is_active
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @method bool isAdmin()      
 * @method bool isAM()        
 */

#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable, SoftDeletes;

    protected $fillable = [
        'nik',
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'telegram_chat_id',    
        'telegram_username',   
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    // ─── Role Helpers ────────────────────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isAM(): bool
    {
        return $this->role === 'am';
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    // ─── Relasi ──────────────────────────────────────────────────────────────

    public function projects()
    {
        return $this->hasMany(Project::class, 'am_id');
    }

    public function projectUpdates()
    {
        return $this->hasMany(ProjectUpdate::class, 'updated_by');
    }

    public function n8nLogs()
    {
        return $this->hasMany(N8nLog::class, 'triggered_by');
    }

    // ─── Scopes ──────────────────────────────────────────────────────────────

    public function scopeAdmin($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeAccountManagers($query)
    {
        return $query->where('role', 'am');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeViewers($query)
    {
        return $query->where('role', 'user');
    }

    
}