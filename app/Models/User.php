<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'role', 'status', 'google_id', 'is_deleted'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasUlids, HasApiTokens, HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_superadmin' => 'boolean',
            'is_deleted' => 'boolean',
        ];
    }

    // ==========================================
    // RELASI UNTUK FITUR MULTI-ROLE
    // ==========================================

    /**
     * Relasi ke profil Admin
     */
    public function admin()
    {
        return $this->hasOne(Admin::class, 'user_id');
    }

    /**
     * Relasi ke profil Petugas
     */
    public function petugas()
    {
        return $this->hasOne(Petugas::class, 'user_id');
    }

    /**
     * Relasi ke profil Nasabah
     */
    public function nasabah()
    {
        return $this->hasOne(Nasabah::class, 'user_id');
    }

    public function isProtected(): bool
    {
        return (bool) $this->is_superadmin;
    }
}
