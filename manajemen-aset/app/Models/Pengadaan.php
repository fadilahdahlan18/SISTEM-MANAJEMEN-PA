<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pengadaan extends Model
{
    use SoftDeletes;

    protected $table = 'pengadaan';

    protected $fillable = [
        'nomor_pengadaan',
        'tanggal_pengadaan',
        'judul_kegiatan',
        'diajukan_oleh',
        'user_id',
        'kategori_id',
        'pemasok_id',
        'status_pengadaan',
        'prioritas',
        'keterangan',
        'dokumen_pendukung',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pengadaan' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriAset::class, 'kategori_id');
    }

    public function pemasok(): BelongsTo
    {
        return $this->belongsTo(Pemasok::class, 'pemasok_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(DetailPengadaan::class, 'pengadaan_id');
    }

    public function pembelians(): HasMany
    {
        return $this->hasMany(Pembelian::class, 'pengadaan_id');
    }
}
