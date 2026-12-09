<?php

use App\Models\KategoriAset;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        KategoriAset::firstOrCreate(
            ['kode_kategori' => 'MJA'],
            [
                'nama_kategori' => 'Meja',
                'deskripsi' => 'Meja kerja, meja rapat, dan meja kantor',
            ]
        );
    }

    public function down(): void
    {
        $meja = KategoriAset::where('kode_kategori', 'MJA')->first();
        if ($meja && ! $meja->asets()->exists()) {
            $meja->delete();
        }
    }
};
