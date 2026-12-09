<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengadaan', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pengadaan')->unique();
            $table->date('tanggal_pengadaan');
            $table->string('judul_kegiatan');
            $table->string('diajukan_oleh')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status_pengadaan', ['draft', 'diajukan', 'disetujui', 'dalam_pembelian', 'selesai', 'dibatalkan'])->default('draft');
            $table->text('keterangan')->nullable();
            $table->string('dokumen_pendukung')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('detail_pengadaan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengadaan_id')->constrained('pengadaan')->cascadeOnDelete();
            $table->string('nama_barang');
            $table->text('spesifikasi')->nullable();
            $table->unsignedInteger('jumlah_unit');
            $table->decimal('estimasi_harga_satuan', 15, 2)->default(0);
            $table->decimal('subtotal_estimasi', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pengadaan');
        Schema::dropIfExists('pengadaan');
    }
};
