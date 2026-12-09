<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('pembelian')
            ->where('status', 'menunggu_verifikasi')
            ->update(['status' => 'diproses']);
    }

    public function down(): void
    {
        // Status lama menunggu_verifikasi disatukan menjadi diproses.
    }
};
