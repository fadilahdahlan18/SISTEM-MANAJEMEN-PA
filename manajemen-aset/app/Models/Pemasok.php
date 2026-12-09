<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pemasok extends Model
{
    protected $table = 'pemasok';

    protected $fillable = [
        'nama_pemasok',
        'kontak_person',
        'telepon',
        'email',
        'alamat',
    ];

    public function pembelians(): HasMany
    {
        return $this->hasMany(Pembelian::class, 'pemasok_id');
    }
}
