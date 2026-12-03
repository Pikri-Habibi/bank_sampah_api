<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'role', 'status', 'google_id', 'is_deleted', 'email_verified_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    public const NAME_CHANGE_COOLDOWN_DAYS = 30;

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
            'name_changed_at' => 'datetime',
            'password' => 'hashed',
            'is_superadmin' => 'boolean',
            'is_deleted' => 'boolean',
        ];
    }

    public function nameChangeAvailableAt(): ?Carbon
    {
        if ($this->name_changed_at === null) {
            return null;
        }

        return $this->name_changed_at->copy()->addDays(self::NAME_CHANGE_COOLDOWN_DAYS);
    }

    public function canChangeName(): bool
    {
        $availableAt = $this->nameChangeAvailableAt();

        return $availableAt === null || $availableAt->lessThanOrEqualTo(now());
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
