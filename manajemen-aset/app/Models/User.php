<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'phone', 'jabatan', 'avatar'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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
        ];
    }

    public function isManajemen(): bool
    {
        return $this->role === 'manajemen';
    }

    public function isKaryawan(): bool
    {
        return $this->role === 'karyawan';
    }

    public function asets()
    {
        return $this->hasMany(Aset::class, 'penanggung_jawab_user_id');
    }

    public function asetDigunakan()
    {
        return $this->belongsToMany(Aset::class, 'aset_user', 'user_id', 'aset_id')->withTimestamps();
    }

    public function pengadaans()
    {
        return $this->hasMany(Pengadaan::class, 'user_id');
    }
}
