<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aset', function (Blueprint $table) {
            $table->id();
            $table->string('kode_aset')->unique();
            $table->string('nomor_seri')->nullable();
            $table->string('nama_aset');
            $table->foreignId('kategori_id')->constrained('kategori_aset')->restrictOnDelete();
            $table->foreignId('lokasi_id')->constrained('lokasi_aset')->restrictOnDelete();
            $table->foreignId('pembelian_id')->nullable()->constrained('pembelian')->nullOnDelete();
            $table->foreignId('penanggung_jawab_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('spesifikasi')->nullable();
            $table->date('tanggal_perolehan');
            $table->decimal('harga_perolehan', 15, 2)->default(0);
            $table->enum('kondisi', ['baik', 'cukup', 'rusak'])->default('baik');
            $table->enum('status', ['aktif', 'dipinjam', 'dalam_perbaikan', 'tidak_aktif'])->default('aktif');
            $table->string('foto_aset_path')->nullable();
            $table->string('qr_code_path')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aset');
    }
};
