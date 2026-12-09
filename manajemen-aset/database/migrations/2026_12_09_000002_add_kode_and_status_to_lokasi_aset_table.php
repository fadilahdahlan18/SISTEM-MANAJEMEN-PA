<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lokasi_aset', function (Blueprint $table) {
            $table->string('kode_lokasi', 20)->nullable()->unique()->after('id');
            $table->string('status', 20)->default('aktif')->after('keterangan');
        });

        $existingIds = DB::table('lokasi_aset')->orderBy('id')->pluck('id');
        $seq = 1;
        foreach ($existingIds as $id) {
            DB::table('lokasi_aset')
                ->where('id', $id)
                ->whereNull('kode_lokasi')
                ->update(['kode_lokasi' => sprintf('L%03d', $seq)]);
            $seq++;
        }
    }

    public function down(): void
    {
        Schema::table('lokasi_aset', function (Blueprint $table) {
            $table->dropUnique(['kode_lokasi']);
            $table->dropColumn(['kode_lokasi', 'status']);
        });
    }
};
