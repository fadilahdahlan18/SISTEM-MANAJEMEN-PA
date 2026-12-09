<?php

namespace App\Services;

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\LokasiAset;
use App\Models\Pembelian;
use Illuminate\Support\Collection;

class PembelianAssetSyncService
{
    public function __construct(
        private readonly QrCodeService $qrCodeService,
    ) {}

    /**
     * Create tracked Aset rows for each purchased unit when a Pembelian reaches "selesai"
     * and has not yet been synced into Daftar Aset.
     *
     * @return Collection<int, Aset>
     */
    public function syncCompletedPurchase(Pembelian $pembelian): Collection
    {
        if ($pembelian->status !== 'selesai' || $pembelian->aset_synced_at !== null) {
            return collect();
        }

        if (Aset::withTrashed()->where('pembelian_id', $pembelian->id)->exists()) {
            $pembelian->forceFill(['aset_synced_at' => now()])->saveQuietly();

            return collect();
        }

        $pembelian->load(['details.kategori', 'details.lokasi', 'pengadaan.kategori', 'pengguna']);
        if ($pembelian->details->isEmpty()) {
            return collect();
        }

        $defaultLokasi = $this->resolveDefaultLokasi();
        if (! $defaultLokasi) {
            return collect();
        }

        $isShared = (bool) $pembelian->aset_bersama;
        $userIds = $isShared
            ? []
            : $pembelian->pengguna
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->filter(fn (int $id) => $id > 0)
                ->unique()
                ->values()
                ->all();
        $penanggungJawabId = $userIds[0] ?? null;

        $tahun = $pembelian->tanggal_pembelian->format('Y');
        $createdAsets = collect();

        foreach ($pembelian->details as $detail) {
            $kategori = $detail->kategori
                ?? $pembelian->pengadaan?->kategori
                ?? $this->resolveCategoryByItemName($detail->nama_barang);

            if (! $kategori) {
                continue;
            }

            $lokasiId = $detail->lokasi_id ?: $defaultLokasi->id;
            $units = max(1, (int) $detail->jumlah_unit);

            for ($unitIndex = 1; $unitIndex <= $units; $unitIndex++) {
                $namaAset = $units > 1
                    ? "{$detail->nama_barang} #{$unitIndex}"
                    : $detail->nama_barang;

                $aset = Aset::create([
                    'kode_aset' => $this->generateNextCode($kategori, $tahun),
                    'nomor_seri' => $this->resolveSerialForUnit($detail->nomor_seri, $units, $unitIndex),
                    'nama_aset' => $namaAset,
                    'merek' => $detail->merek,
                    'model_tipe' => $detail->model_tipe,
                    'kategori_id' => $kategori->id,
                    'lokasi_id' => $lokasiId,
                    'pembelian_id' => $pembelian->id,
                    'penanggung_jawab_user_id' => $penanggungJawabId,
                    'aset_bersama' => $isShared,
                    'spesifikasi' => $detail->spesifikasi ?: $pembelian->keterangan,
                    'tanggal_perolehan' => $pembelian->tanggal_pembelian->toDateString(),
                    'harga_perolehan' => $detail->harga_satuan,
                    'kondisi' => 'baik',
                    'status' => 'aktif',
                ]);

                if (! $isShared && $userIds !== []) {
                    $aset->pengguna()->sync($userIds);
                }

                $createdAsets->push($aset);
            }
        }

        if ($createdAsets->isNotEmpty()) {
            $pembelian->forceFill(['aset_synced_at' => now()])->saveQuietly();
        }

        return $createdAsets;
    }

    /**
     * Generate SVG QR codes after database transaction commits.
     *
     * @param  Collection<int, Aset>  $asets
     */
    public function generateQrCodes(Collection $asets): void
    {
        foreach ($asets as $aset) {
            $this->qrCodeService->generateForAset($aset);
        }
    }

    private function resolveSerialForUnit(?string $rawSerial, int $units, int $unitIndex): ?string
    {
        if (! filled($rawSerial)) {
            return null;
        }

        $trimmed = trim($rawSerial);
        if ($units > 1 && str_contains($trimmed, ',')) {
            $parts = array_values(array_filter(
                array_map('trim', explode(',', $trimmed)),
                fn (string $value) => $value !== ''
            ));

            if (count($parts) > 1) {
                return $parts[$unitIndex - 1] ?? null;
            }

            return $parts[0] ?? null;
        }

        return $trimmed;
    }

    private function resolveDefaultLokasi(): ?LokasiAset
    {
        return LokasiAset::query()
            ->where('status', 'aktif')
            ->where('nama_lokasi', 'like', '%gudang%')
            ->orderBy('id')
            ->first()
            ?? LokasiAset::query()->where('status', 'aktif')->orderBy('id')->first()
            ?? LokasiAset::query()->orderBy('id')->first();
    }

    private function resolveCategoryByItemName(string $namaBarang): ?KategoriAset
    {
        $kategoris = KategoriAset::query()
            ->where('status', 'aktif')
            ->orderBy('id')
            ->get();

        if ($kategoris->isEmpty()) {
            $kategoris = KategoriAset::query()->orderBy('id')->get();
        }

        if ($kategoris->isEmpty()) {
            return null;
        }

        $haystack = strtolower($namaBarang);

        foreach ($kategoris as $kat) {
            if (str_contains($haystack, strtolower($kat->nama_kategori))) {
                return $kat;
            }
        }

        $keywordGroups = [
            [['notebook', 'macbook', 'laptop'], ['laptop', 'komputer', 'elektronik']],
            [['monitor', 'layar', 'display'], ['monitor', 'elektronik']],
            [['mouse'], ['mouse', 'elektronik']],
            [['keyboard'], ['keyboard', 'elektronik']],
            [['kursi', 'sofa', 'stool'], ['kursi', 'perabot', 'furniture']],
            [['meja', 'desk'], ['meja', 'perabot', 'furniture']],
            [['router', 'switch', 'mikrotik', 'access point', 'modem'], ['jaringan', 'elektronik']],
            [['printer', 'scanner', 'proyektor', 'ac ', 'dispenser'], ['elektronik', 'peralatan']],
        ];

        foreach ($keywordGroups as [$needles, $categoryMatches]) {
            foreach ($needles as $needle) {
                if (str_contains($haystack, $needle)) {
                    foreach ($categoryMatches as $catKeyword) {
                        $found = $kategoris->first(
                            fn (KategoriAset $k) => str_contains(strtolower($k->nama_kategori), $catKeyword)
                        );
                        if ($found) {
                            return $found;
                        }
                    }
                }
            }
        }

        return $kategoris->first(fn (KategoriAset $k) => str_contains(strtolower($k->nama_kategori), 'elektronik'))
            ?? $kategoris->first();
    }

    private function generateNextCode(KategoriAset $kategori, string $tahun): string
    {
        $count = Aset::withTrashed()
            ->where('kategori_id', $kategori->id)
            ->whereYear('tanggal_perolehan', $tahun)
            ->count() + 1;

        do {
            $kode = sprintf('INIT-%s-%s-%04d', $kategori->kode_kategori, $tahun, $count);
            $count++;
        } while (Aset::withTrashed()->where('kode_aset', $kode)->exists());

        return $kode;
    }
}
