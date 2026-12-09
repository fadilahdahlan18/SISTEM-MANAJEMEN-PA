<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['manajemen', 'karyawan'])->default('karyawan')->after('password');
            $table->string('phone', 30)->nullable()->after('role');
            $table->string('jabatan', 100)->nullable()->after('phone');
            $table->string('avatar')->nullable()->after('jabatan');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'jabatan', 'avatar']);
        });
    }
};
