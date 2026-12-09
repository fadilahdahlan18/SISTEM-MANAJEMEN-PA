<?php

namespace App\Services;

use App\Models\AppSetting;
use App\Models\Aset;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class AssetRetentionService
{
    public const SETTING_KEY = 'retensi_aset_bulan';

    public const DEFAULT_MONTHS = 12;

    /**
     * @return array<int, string>
     */
    public static function allowedOptions(): array
    {
        return [
            3 => '3 Bulan',
            6 => '6 Bulan',
            12 => '1 Tahun (12 Bulan)',
            24 => '2 Tahun (24 Bulan)',
        ];
    }

    public function getRetentionMonths(): int
    {
        $months = AppSetting::getInt(self::SETTING_KEY, self::DEFAULT_MONTHS);

        return array_key_exists($months, self::allowedOptions()) ? $months : self::DEFAULT_MONTHS;
    }

    public function setRetentionMonths(int $months): void
    {
        $normalized = array_key_exists($months, self::allowedOptions()) ? $months : self::DEFAULT_MONTHS;
        AppSetting::setValue(self::SETTING_KEY, (string) $normalized);
    }

    public function isTrackedForRetention(Aset $aset): bool
    {
        return $aset->status === 'tidak_aktif' || $aset->kondisi === 'rusak';
    }

    public function canAutoPrune(Aset $aset): bool
    {
        if ($aset->status === 'tidak_aktif') {
            return true;
        }

        return $aset->kondisi === 'rusak' && $aset->status !== 'dalam_perbaikan';
    }

    public function referenceDate(Aset $aset): Carbon
    {
        $date = $aset->updated_at ?? $aset->created_at ?? Carbon::now();

        return $date instanceof Carbon ? $date->copy() : Carbon::parse($date);
    }

    /**
     * @return array{
     *     reference_date: Carbon,
     *     deadline: Carbon,
     *     remaining_days: int,
     *     is_expired: bool,
     *     is_expiring_soon: bool,
     *     can_prune: bool
     * }
     */
    public function describeRetention(Aset $aset, ?int $months = null): array
    {
        $retentionMonths = $months ?? $this->getRetentionMonths();
        $reference = $this->referenceDate($aset);
        $deadline = $reference->copy()->addMonths($retentionMonths);
        $remainingDays = (int) Carbon::today()->diffInDays($deadline->copy()->startOfDay(), false);

        return [
            'reference_date' => $reference,
            'deadline' => $deadline,
            'remaining_days' => $remainingDays,
            'is_expired' => $remainingDays < 0,
            'is_expiring_soon' => $remainingDays >= 0 && $remainingDays <= 30,
            'can_prune' => $this->canAutoPrune($aset),
        ];
    }

    public function isExpired(Aset $aset, ?int $months = null): bool
    {
        if (! $this->isTrackedForRetention($aset) || ! $this->canAutoPrune($aset)) {
            return false;
        }

        return $this->describeRetention($aset, $months)['is_expired'];
    }

    public function permanentlyDelete(Aset $aset): void
    {
        if ($aset->foto_aset_path) {
            Storage::disk('public')->delete($aset->foto_aset_path);
        }
        if ($aset->qr_code_path) {
            Storage::disk('public')->delete($aset->qr_code_path);
        }

        $aset->forceDelete();
    }

    public function pruneExpired(?int $months = null): int
    {
        $retentionMonths = $months ?? $this->getRetentionMonths();

        $candidates = Aset::query()
            ->where(function ($query) {
                $query->where('status', 'tidak_aktif')
                    ->orWhere(function ($sub) {
                        $sub->where('kondisi', 'rusak')
                            ->where('status', '!=', 'dalam_perbaikan');
                    });
            })
            ->get();

        $deletedCount = 0;

        foreach ($candidates as $aset) {
            if (! $this->isExpired($aset, $retentionMonths)) {
                continue;
            }

            $this->permanentlyDelete($aset);
            $deletedCount++;
        }

        return $deletedCount;
    }
}
