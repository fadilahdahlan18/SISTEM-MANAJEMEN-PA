<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Maintenance extends Model
{
    protected $table = 'maintenance';

    protected $fillable = [
        'aset_id',
        'pelapor_user_id',
        'tanggal_maintenance',
        'jenis_maintenance',
        'deskripsi_kendala',
        'tindakan_perbaikan',
        'nama_teknisi',
        'biaya_maintenance',
        'status_pekerjaan',
        'tanggal_selesai',
        'jadwal_berikutnya',
        'foto_bukti_path',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_maintenance' => 'date',
            'tanggal_selesai' => 'date',
            'jadwal_berikutnya' => 'date',
            'biaya_maintenance' => 'decimal:2',
        ];
    }

    public function aset(): BelongsTo
    {
        return $this->belongsTo(Aset::class, 'aset_id');
    }

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pelapor_user_id');
    }
}
