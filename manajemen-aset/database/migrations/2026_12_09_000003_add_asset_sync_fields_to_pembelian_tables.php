<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembelian', function (Blueprint $table) {
            $table->timestamp('aset_synced_at')->nullable()->after('status');
        });

        Schema::table('detail_pembelian', function (Blueprint $table) {
            $table->foreignId('kategori_id')->nullable()->after('merek')->constrained('kategori_aset')->nullOnDelete();
            $table->foreignId('lokasi_id')->nullable()->after('kategori_id')->constrained('lokasi_aset')->nullOnDelete();
        });

        $syncedPembelianIds = DB::table('aset')
            ->whereNotNull('pembelian_id')
            ->distinct()
            ->pluck('pembelian_id');

        if ($syncedPembelianIds->isNotEmpty()) {
            DB::table('pembelian')
                ->whereIn('id', $syncedPembelianIds)
                ->update(['aset_synced_at' => now()]);
        }
    }

    public function down(): void
    {
        Schema::table('detail_pembelian', function (Blueprint $table) {
            $table->dropForeign(['kategori_id']);
            $table->dropForeign(['lokasi_id']);
            $table->dropColumn(['kategori_id', 'lokasi_id']);
        });

        Schema::table('pembelian', function (Blueprint $table) {
            $table->dropColumn('aset_synced_at');
        });
    }
};
