<?php

use App\Models\Aset;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        Aset::onlyTrashed()->get()->each(function (Aset $aset): void {
            if ($aset->foto_aset_path) {
                Storage::disk('public')->delete($aset->foto_aset_path);
            }
            if ($aset->qr_code_path) {
                Storage::disk('public')->delete($aset->qr_code_path);
            }
            $aset->forceDelete();
        });
    }

    public function down(): void
    {
        // Purged rows cannot be restored cleanly.
    }
};
