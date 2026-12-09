<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPengadaan extends Model
{
    protected $table = 'detail_pengadaan';

    protected $fillable = [
        'pengadaan_id',
        'nama_barang',
        'merek',
        'spesifikasi',
        'jumlah_unit',
        'estimasi_harga_satuan',
        'subtotal_estimasi',
    ];

    protected function casts(): array
    {
        return [
            'estimasi_harga_satuan' => 'decimal:2',
            'subtotal_estimasi' => 'decimal:2',
        ];
    }

    public function pengadaan(): BelongsTo
    {
        return $this->belongsTo(Pengadaan::class, 'pengadaan_id');
    }
}
