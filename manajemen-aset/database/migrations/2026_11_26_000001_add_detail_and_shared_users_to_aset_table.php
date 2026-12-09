<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('aset', function (Blueprint $table) {
            $table->string('merek', 100)->nullable()->after('nama_aset');
            $table->string('model_tipe', 150)->nullable()->after('merek');
            $table->boolean('aset_bersama')->default(false)->after('penanggung_jawab_user_id');
        });

        Schema::create('aset_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aset_id')->constrained('aset')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['aset_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aset_user');

        Schema::table('aset', function (Blueprint $table) {
            $table->dropColumn(['merek', 'model_tipe', 'aset_bersama']);
        });
    }
};
