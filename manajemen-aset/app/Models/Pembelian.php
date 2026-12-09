<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pembelian extends Model
{
    use SoftDeletes;

    protected $table = 'pembelian';

    protected $fillable = [
        'nomor_pembelian',
        'pengadaan_id',
        'pemasok_id',
        'tanggal_pembelian',
        'total_nilai_pembelian',
        'status',
        'aset_bersama',
        'aset_synced_at',
        'bukti_transaksi_path',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pembelian' => 'date',
            'total_nilai_pembelian' => 'decimal:2',
            'aset_bersama' => 'boolean',
            'aset_synced_at' => 'datetime',
        ];
    }

    public function pengadaan(): BelongsTo
    {
        return $this->belongsTo(Pengadaan::class, 'pengadaan_id');
    }

    public function pemasok(): BelongsTo
    {
        return $this->belongsTo(Pemasok::class, 'pemasok_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(DetailPembelian::class, 'pembelian_id');
    }

    public function asets(): HasMany
    {
        return $this->hasMany(Aset::class, 'pembelian_id');
    }

    public function pengguna(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'pembelian_user', 'pembelian_id', 'user_id')
            ->withTimestamps()
            ->orderByPivot('id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'diproses', 'menunggu_verifikasi' => 'Diproses',
            default => 'Selesai',
        };
    }
}
