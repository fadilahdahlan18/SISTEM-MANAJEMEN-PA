<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Aset extends Model
{
    use SoftDeletes;

    protected $table = 'aset';

    protected $fillable = [
        'kode_aset',
        'nomor_seri',
        'nama_aset',
        'merek',
        'model_tipe',
        'kategori_id',
        'lokasi_id',
        'pembelian_id',
        'penanggung_jawab_user_id',
        'aset_bersama',
        'spesifikasi',
        'tanggal_perolehan',
        'harga_perolehan',
        'kondisi',
        'status',
        'foto_aset_path',
        'qr_code_path',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_perolehan' => 'date',
            'harga_perolehan' => 'decimal:2',
            'aset_bersama' => 'boolean',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriAset::class, 'kategori_id');
    }

    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(LokasiAset::class, 'lokasi_id');
    }

    public function pembelian(): BelongsTo
    {
        return $this->belongsTo(Pembelian::class, 'pembelian_id');
    }

    public function penanggungJawab(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penanggung_jawab_user_id');
    }

    public function pengguna()
    {
        return $this->belongsToMany(User::class, 'aset_user', 'aset_id', 'user_id')->withTimestamps();
    }

    public function maintenances(): HasMany
    {
        return $this->hasMany(Maintenance::class, 'aset_id');
    }

    public function scopeAssignedToUser(Builder $query, int $userId): Builder
    {
        return $query->where(function (Builder $sub) use ($userId) {
            $sub->where('penanggung_jawab_user_id', $userId)
                ->orWhereHas('pengguna', fn (Builder $u) => $u->where('users.id', $userId));
        })->where('aset_bersama', false);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'aktif' => 'Aktif',
            'dipinjam' => 'Dipinjam',
            'dalam_perbaikan' => 'Dalam Perbaikan',
            'tidak_aktif' => 'Tidak Aktif',
            default => ucfirst(str_replace('_', ' ', (string) $this->status)),
        };
    }

    public function getKondisiLabelAttribute(): string
    {
        return match ($this->kondisi) {
            'baik' => 'Baik',
            'cukup' => 'Cukup',
            'rusak' => 'Rusak',
            default => ucfirst((string) $this->kondisi),
        };
    }
}
