<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengadaan', function (Blueprint $table) {
            $table->foreignId('kategori_id')
                ->nullable()
                ->after('user_id')
                ->constrained('kategori_aset')
                ->nullOnDelete();
            $table->foreignId('pemasok_id')
                ->nullable()
                ->after('kategori_id')
                ->constrained('pemasok')
                ->nullOnDelete();
            $table->string('prioritas', 20)
                ->default('normal')
                ->after('status_pengadaan');
        });
    }

    public function down(): void
    {
        Schema::table('pengadaan', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kategori_id');
            $table->dropConstrainedForeignId('pemasok_id');
            $table->dropColumn('prioritas');
        });
    }
};
