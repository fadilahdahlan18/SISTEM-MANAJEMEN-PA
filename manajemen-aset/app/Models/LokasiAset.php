<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LokasiAset extends Model
{
    protected $table = 'lokasi_aset';

    protected $fillable = [
        'kode_lokasi',
        'nama_lokasi',
        'gedung_lantai',
        'keterangan',
        'status',
    ];

    protected static function booted(): void
    {
        static::creating(function (LokasiAset $lokasi): void {
            if (blank($lokasi->kode_lokasi)) {
                $lokasi->kode_lokasi = static::generateNextKode();
            } else {
                $lokasi->kode_lokasi = strtoupper(trim((string) $lokasi->kode_lokasi));
            }

            if (blank($lokasi->status)) {
                $lokasi->status = 'aktif';
            }
        });
    }

    public static function generateNextKode(): string
    {
        $codes = static::query()->pluck('kode_lokasi')->filter();
        $max = 0;

        foreach ($codes as $code) {
            if (preg_match('/^L(\d+)$/i', (string) $code, $matches) === 1) {
                $max = max($max, (int) $matches[1]);
            }
        }

        $next = max($max + 1, $codes->count() + 1);
        do {
            $candidate = sprintf('L%03d', $next);
            $next++;
        } while (static::query()->where('kode_lokasi', $candidate)->exists());

        return $candidate;
    }

    public function asets(): HasMany
    {
        return $this->hasMany(Aset::class, 'lokasi_id');
    }
}
