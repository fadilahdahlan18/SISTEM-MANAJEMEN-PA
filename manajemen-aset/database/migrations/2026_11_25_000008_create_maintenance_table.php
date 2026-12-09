<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aset_id')->constrained('aset')->cascadeOnDelete();
            $table->date('tanggal_maintenance');
            $table->enum('jenis_maintenance', ['rutin', 'perbaikan_kerusakan'])->default('rutin');
            $table->text('deskripsi_kendala');
            $table->text('tindakan_perbaikan')->nullable();
            $table->string('nama_teknisi')->nullable();
            $table->decimal('biaya_maintenance', 15, 2)->default(0);
            $table->enum('status_pekerjaan', ['dijadwalkan', 'dalam_proses', 'selesai'])->default('dijadwalkan');
            $table->date('tanggal_selesai')->nullable();
            $table->date('jadwal_berikutnya')->nullable();
            $table->string('foto_bukti_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance');
    }
};
