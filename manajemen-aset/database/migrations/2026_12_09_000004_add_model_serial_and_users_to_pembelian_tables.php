<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembelian', function (Blueprint $table) {
            if (! Schema::hasColumn('pembelian', 'aset_bersama')) {
                $table->boolean('aset_bersama')->default(false)->after('status');
            }
        });

        Schema::table('detail_pembelian', function (Blueprint $table) {
            if (! Schema::hasColumn('detail_pembelian', 'model_tipe')) {
                $table->string('model_tipe', 150)->nullable()->after('merek');
            }
            if (! Schema::hasColumn('detail_pembelian', 'nomor_seri')) {
                $table->string('nomor_seri', 100)->nullable()->after('model_tipe');
            }
        });

        if (! Schema::hasTable('pembelian_user')) {
            Schema::create('pembelian_user', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pembelian_id')->constrained('pembelian')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['pembelian_id', 'user_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pembelian_user');

        Schema::table('detail_pembelian', function (Blueprint $table) {
            $dropCols = array_values(array_filter(
                ['model_tipe', 'nomor_seri'],
                fn (string $col) => Schema::hasColumn('detail_pembelian', $col)
            ));
            if ($dropCols !== []) {
                $table->dropColumn($dropCols);
            }
        });

        Schema::table('pembelian', function (Blueprint $table) {
            if (Schema::hasColumn('pembelian', 'aset_bersama')) {
                $table->dropColumn('aset_bersama');
            }
        });
    }
};
