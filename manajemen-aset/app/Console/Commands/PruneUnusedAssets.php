<?php

namespace App\Console\Commands;

use App\Services\AssetRetentionService;
use Illuminate\Console\Command;

class PruneUnusedAssets extends Command
{
    protected $signature = 'aset:bersihkan-retensi {--months= : Override jangka waktu retensi dalam bulan}';

    protected $description = 'Membersihkan aset tidak aktif atau rusak yang sudah melewati jangka waktu retensi';

    public function handle(AssetRetentionService $retentionService): int
    {
        $monthsOption = $this->option('months');
        $months = is_numeric($monthsOption) ? (int) $monthsOption : $retentionService->getRetentionMonths();

        $deletedCount = $retentionService->pruneExpired($months);

        $this->info("Pembersihan selesai: {$deletedCount} aset melewati masa simpan ({$months} bulan) telah dihapus.");

        return self::SUCCESS;
    }
}
