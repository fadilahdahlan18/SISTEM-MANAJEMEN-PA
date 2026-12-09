<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembelian', function (Blueprint $table) {
            $table->dropForeign(['pemasok_id']);
        });

        Schema::table('pembelian', function (Blueprint $table) {
            $table->unsignedBigInteger('pemasok_id')->nullable()->change();
            $table->foreign('pemasok_id')->references('id')->on('pemasok')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pembelian', function (Blueprint $table) {
            $table->dropForeign(['pemasok_id']);
        });

        Schema::table('pembelian', function (Blueprint $table) {
            $table->unsignedBigInteger('pemasok_id')->nullable(false)->change();
            $table->foreign('pemasok_id')->references('id')->on('pemasok')->restrictOnDelete();
        });
    }
};
