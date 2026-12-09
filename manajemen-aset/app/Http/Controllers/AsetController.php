<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\LokasiAset;
use App\Models\Pembelian;
use App\Models\User;
use App\Services\AssetRetentionService;
use App\Services\QrCodeService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AsetController extends Controller
{
    public function __construct(
        private readonly QrCodeService $qrCodeService,
        private readonly AssetRetentionService $retentionService,
    ) {}
    public function index(Request $request): View
    {
        $elektronikCodes = ['LPT', 'MON', 'ELK', 'KOM', 'PRN', 'AC', 'SRV'];
        $furnitureCodes = ['KRS', 'FUR', 'TBL', 'MJA', 'LMR'];
        $elektronikNames = ['laptop', 'monitor', 'elektronik', 'komputer', 'pc', 'printer', 'ac', 'server', 'proyektor'];
        $furnitureNames = ['kursi', 'meja', 'furniture', 'furnitur', 'lemari', 'rak'];

        $kategoris = KategoriAset::orderBy('nama_kategori')->get();
        $lokasis = LokasiAset::orderBy('nama_lokasi')->get();

        $elektronikIds = $kategoris->filter(
            fn ($k) => in_array(strtoupper($k->kode_kategori), $elektronikCodes, true)
                || in_array(strtolower($k->nama_kategori), $elektronikNames, true)
        )->pluck('id');

        $furnitureIds = $kategoris->filter(
            fn ($k) => in_array(strtoupper($k->kode_kategori), $furnitureCodes, true)
                || in_array(strtolower($k->nama_kategori), $furnitureNames, true)
        )->pluck('id');

        $groupFilter = $request->string('group')->toString();

        $query = Aset::with(['kategori', 'lokasi', 'penanggungJawab'])
            ->when($request->filled('search'), fn ($q) => $this->applyAssetSearch($q, $request->string('search')->toString()))
            ->when($request->filled('kategori_id'), fn ($q) => $q->where('kategori_id', $request->integer('kategori_id')))
            ->when($request->filled('lokasi_id'), fn ($q) => $q->where('lokasi_id', $request->integer('lokasi_id')))
            ->when($request->filled('kondisi'), fn ($q) => $q->where('kondisi', $request->string('kondisi')->toString()))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')->toString()))
            ->when(in_array($groupFilter, ['elektronik', 'furniture', 'lainnya'], true), function ($q) use ($groupFilter, $elektronikIds, $furnitureIds) {
                if ($groupFilter === 'elektronik') {
                    $q->whereIn('kategori_id', $elektronikIds);
                } elseif ($groupFilter === 'furniture') {
                    $q->whereIn('kategori_id', $furnitureIds);
                } else {
                    $q->whereNotIn('kategori_id', $elektronikIds->merge($furnitureIds)->unique());
                }
            });

        $asets = $query->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(8)
            ->appends($request->except('partial'));

        if ($request->boolean('partial')) {
            return view('aset._table', compact('asets'));
        }

        $totalAset = Aset::count();
        $asetElektronik = Aset::whereIn('kategori_id', $elektronikIds)->count();
        $asetFurniture = Aset::whereIn('kategori_id', $furnitureIds)->count();
        $asetLainnya = max(0, $totalAset - $asetElektronik - $asetFurniture);

        return view('aset.index', compact(
            'asets',
            'kategoris',
            'lokasis',
            'totalAset',
            'asetElektronik',
            'asetFurniture',
            'asetLainnya',
            'groupFilter'
        ));
    }

    public function create(): View
    {
        $kategoris = KategoriAset::orderBy('nama_kategori')->get();
        $lokasis = LokasiAset::orderBy('nama_lokasi')->get();
        $pembelians = Pembelian::orderByDesc('tanggal_pembelian')->get();
        $users = User::orderBy('name')->get();

        $tahun = date('Y');
        $previewCodes = [];
        foreach ($kategoris as $kat) {
            $previewCodes[$kat->id] = $this->generateNextCode($kat, $tahun);
        }

        return view('aset.form', compact('kategoris', 'lokasis', 'pembelians', 'users', 'previewCodes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateAsset($request);

        $aset = DB::transaction(function () use ($request, $validated) {
            $kategori = KategoriAset::findOrFail($validated['kategori_id']);
            $tahun = date('Y', strtotime($validated['tanggal_perolehan']));

            $payload = $this->buildAssetPayload($request, $validated);
            $payload['kode_aset'] = $this->generateNextCode($kategori, $tahun);

            $aset = Aset::create($payload);
            $this->syncAssetUsers($aset, $request);

            return $aset;
        });

        $this->qrCodeService->generateForAset($aset);

        return redirect()->route('aset.show', $aset)
            ->with('success', "Aset {$aset->nama_aset} ({$aset->kode_aset}) berhasil ditambahkan.");
    }

    public function show(Aset $aset): View
    {
        $aset->load(['kategori', 'lokasi', 'pembelian.pemasok', 'penanggungJawab', 'pengguna', 'maintenances' => function ($q) {
            $q->orderByDesc('tanggal_maintenance');
        }]);

        return view('aset.show', compact('aset'));
    }

    public function edit(Aset $aset): View
    {
        $aset->load('pengguna');
        $kategoris = KategoriAset::orderBy('nama_kategori')->get();
        $lokasis = LokasiAset::orderBy('nama_lokasi')->get();
        $pembelians = Pembelian::orderByDesc('tanggal_pembelian')->get();
        $users = User::orderBy('name')->get();
        $previewCodes = [];

        return view('aset.form', compact('aset', 'kategoris', 'lokasis', 'pembelians', 'users', 'previewCodes'));
    }

    public function update(Request $request, Aset $aset): RedirectResponse
    {
        $validated = $this->validateAsset($request);

        DB::transaction(function () use ($request, $validated, $aset) {
            $payload = $this->buildAssetPayload($request, $validated, $aset);
            $aset->update($payload);
            $this->syncAssetUsers($aset, $request);
        });

        return redirect()->route('aset.show', $aset)
            ->with('success', 'Data aset berhasil diperbarui.');
    }

    private function validateAsset(Request $request): array
    {
        if ($request->has('harga_perolehan')) {
            $rawHarga = str_replace(['.', ' '], '', trim((string) $request->input('harga_perolehan')));
            $request->merge(['harga_perolehan' => $rawHarga]);
        }

        return $request->validate([
            'nama_aset' => ['required', 'string', 'max:255'],
            'merek' => ['nullable', 'string', 'max:100'],
            'model_tipe' => ['nullable', 'string', 'max:150'],
            'nomor_seri' => ['nullable', 'string', 'max:100'],
            'kategori_id' => ['required', 'exists:kategori_aset,id'],
            'lokasi_id' => ['required', 'exists:lokasi_aset,id'],
            'pembelian_id' => ['nullable', 'exists:pembelian,id'],
            'penanggung_jawab_user_id' => ['nullable', 'exists:users,id'],
            'pengguna_ids' => ['nullable', 'array'],
            'pengguna_ids.*' => ['exists:users,id'],
            'aset_bersama' => ['nullable', 'boolean'],
            'spesifikasi' => ['nullable', 'string'],
            'tanggal_perolehan' => ['required', 'date'],
            'harga_perolehan' => ['required', 'numeric', 'min:0'],
            'kondisi' => ['required', 'in:baik,cukup,rusak'],
            'status' => ['required', 'in:aktif,dipinjam,dalam_perbaikan,tidak_aktif'],
            'foto_aset' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ]);
    }

    private function buildAssetPayload(Request $request, array $validated, ?Aset $existing = null): array
    {
        $asetBersama = $request->boolean('aset_bersama');
        $userIds = $this->extractUserIds($request, $asetBersama);

        $payload = collect($validated)->except(['pengguna_ids', 'foto_aset'])->all();
        $payload['aset_bersama'] = $asetBersama;
        $payload['penanggung_jawab_user_id'] = $asetBersama ? null : ($userIds[0] ?? null);

        if ($request->hasFile('foto_aset')) {
            if ($existing?->foto_aset_path) {
                Storage::disk('public')->delete($existing->foto_aset_path);
            }
            $payload['foto_aset_path'] = $request->file('foto_aset')->store('aset-files', 'public');
        }

        return $payload;
    }

    private function syncAssetUsers(Aset $aset, Request $request): void
    {
        $asetBersama = $request->boolean('aset_bersama');
        $userIds = $this->extractUserIds($request, $asetBersama);
        $aset->pengguna()->sync($userIds);
    }

    /**
     * @return array<int, int>
     */
    private function extractUserIds(Request $request, bool $asetBersama): array
    {
        if ($asetBersama) {
            return [];
        }

        $userIds = collect($request->input('pengguna_ids', []))
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        if (empty($userIds) && $request->filled('penanggung_jawab_user_id')) {
            $userIds = [(int) $request->input('penanggung_jawab_user_id')];
        }

        return $userIds;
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

    public function destroy(Aset $aset): RedirectResponse
    {
        $nama = $aset->nama_aset;
        $this->retentionService->permanentlyDelete($aset);

        return redirect()->route('aset.index')
            ->with('success', "Aset {$nama} berhasil dihapus.");
    }

    public function qrIndex(Request $request): View
    {
        $query = Aset::with(['kategori', 'lokasi'])
            ->when($request->filled('search'), fn ($q) => $this->applyAssetSearch($q, $request->string('search')->toString()))
            ->when($request->filled('lokasi_id'), fn ($q) => $q->where('lokasi_id', $request->integer('lokasi_id')))
            ->when($request->filled('kategori_id'), fn ($q) => $q->where('kategori_id', $request->integer('kategori_id')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')->toString()));

        $asets = $query->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(5)
            ->appends($request->except('partial'));

        if ($request->boolean('partial')) {
            return view('aset._qr_table', compact('asets'));
        }

        $kategoris = KategoriAset::orderBy('nama_kategori')->get();
        $lokasis = LokasiAset::orderBy('nama_lokasi')->get();

        $totalQr = Aset::count();
        $qrAktif = Aset::where('status', 'aktif')->count();
        $qrTidakAktif = Aset::where('status', 'tidak_aktif')->count();
        $qrHariIni = Aset::whereDate('created_at', Carbon::today()->toDateString())->count();
        $previewAset = $asets->first();
        $previewQrUri = $previewAset ? $this->qrCodeService->svgDataUri($previewAset) : null;

        return view('aset.qr-index', compact(
            'asets',
            'kategoris',
            'lokasis',
            'totalQr',
            'qrAktif',
            'qrTidakAktif',
            'qrHariIni',
            'previewAset',
            'previewQrUri'
        ));
    }

    public function qrDownload(Request $request, Aset $aset): StreamedResponse|Response
    {
        $path = $this->qrCodeService->ensureForAset($aset);

        if ($request->boolean('inline')) {
            return response(Storage::disk('public')->get($path), 200, [
                'Content-Type' => 'image/svg+xml',
                'Cache-Control' => 'public, max-age=3600',
            ]);
        }

        return Storage::disk('public')->download($path, "{$aset->kode_aset}.svg", [
            'Content-Type' => 'image/svg+xml',
        ]);
    }

    public function qrLabel(Aset $aset): View
    {
        $qrDataUri = $this->qrCodeService->svgDataUri($aset);
        $aset->load(['kategori', 'lokasi']);

        return view('aset.qr-label', compact('aset', 'qrDataUri'));
    }

    public function qrLookup(Request $request): JsonResponse
    {
        $raw = trim($request->string('q')->toString());
        if ($raw === '') {
            return response()->json([
                'found' => false,
                'message' => 'Data QR Code kosong.',
            ], 422);
        }

        $aset = null;
        $path = parse_url($raw, PHP_URL_PATH) ?: $raw;
        if (preg_match('#/aset/(\d+)/?$#', $path, $matches)) {
            $aset = Aset::with(['kategori', 'lokasi'])->find((int) $matches[1]);
        }

        if (! $aset) {
            $aset = Aset::with(['kategori', 'lokasi'])
                ->where('kode_aset', $raw)
                ->orWhere('nomor_seri', $raw)
                ->first();
        }

        if (! $aset) {
            return response()->json([
                'found' => false,
                'message' => 'QR Code tidak cocok dengan aset kantor yang terdaftar.',
            ], 404);
        }

        return response()->json([
            'found' => true,
            'redirect_url' => route('aset.show', $aset),
            'label_url' => route('qr.label', $aset),
            'download_url' => route('qr.download', $aset),
            'aset' => [
                'id' => $aset->id,
                'kode_aset' => $aset->kode_aset,
                'nama_aset' => $aset->nama_aset,
                'kategori' => $aset->kategori?->nama_kategori ?? '-',
                'lokasi' => $aset->lokasi?->nama_lokasi ?? '-',
                'kondisi' => $aset->kondisi_label,
                'status' => $aset->status_label,
            ],
        ]);
    }

    private function applyAssetSearch(Builder $query, string $rawTerm): void
    {
        $term = trim($rawTerm);
        if ($term === '') {
            return;
        }

        $normalizedTerm = str_replace(' ', '_', strtolower($term));

        $query->where(function ($sub) use ($term, $normalizedTerm) {
            $sub->where('nama_aset', 'like', "%{$term}%")
                ->orWhere('kode_aset', 'like', "%{$term}%")
                ->orWhere('merek', 'like', "%{$term}%")
                ->orWhere('model_tipe', 'like', "%{$term}%")
                ->orWhere('nomor_seri', 'like', "%{$term}%")
                ->orWhere('kondisi', 'like', "%{$normalizedTerm}%")
                ->orWhere('status', 'like', "%{$normalizedTerm}%")
                ->orWhereHas('kategori', fn ($kat) => $kat->where('nama_kategori', 'like', "%{$term}%"))
                ->orWhereHas('lokasi', fn ($loc) => $loc->where('nama_lokasi', 'like', "%{$term}%"));
        });
    }

    public function history(Request $request): View
    {
        $activeSection = $request->string('bagian', 'semua')->toString();
        if (! in_array($activeSection, ['semua', 'penggunaan', 'tidak_digunakan', 'ringkasan'], true)) {
            $activeSection = 'semua';
        }

        $retensiFilter = $request->string('retensi_filter', 'semua')->toString();
        if (! in_array($retensiFilter, ['semua', 'dalam_masa', 'lewat_batas'], true)) {
            $retensiFilter = 'semua';
        }

        $search = trim($request->string('search')->toString());
        $selectedKategoriId = $request->integer('kategori_id') ?: null;
        $selectedPemegang = trim($request->string('pemegang')->toString());

        $retentionMonths = $this->retentionService->getRetentionMonths();
        $retentionOptions = AssetRetentionService::allowedOptions();

        $kategoris = KategoriAset::orderBy('nama_kategori')->get();
        $allAssets = Aset::with(['kategori', 'lokasi', 'penanggungJawab', 'pengguna'])
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();

        $assignedByAssetId = [];
        foreach ($allAssets as $aset) {
            $assignedByAssetId[$aset->id] = $this->resolveAssignedUsers($aset);
        }

        $activeAssets = $allAssets->filter(
            fn (Aset $aset) => $aset->status !== 'tidak_aktif'
        )->values();

        $unusedAssets = $allAssets->filter(
            fn (Aset $aset) => $this->retentionService->isTrackedForRetention($aset)
        )->values();

        $retentionByAssetId = [];
        foreach ($unusedAssets as $aset) {
            $retentionByAssetId[$aset->id] = $this->retentionService->describeRetention($aset, $retentionMonths);
        }

        $totalSemuaAset = $allAssets->count();
        $totalTidakAktif = $allAssets->where('status', 'tidak_aktif')->count();
        $totalRusakAktif = $allAssets->filter(
            fn (Aset $aset) => $aset->status !== 'tidak_aktif' && $aset->kondisi === 'rusak'
        )->count();
        $totalRusak = $allAssets->where('kondisi', 'rusak')->count();
        $totalTidakDigunakan = $unusedAssets->count();
        $expiredRetentionCount = $unusedAssets->filter(
            fn (Aset $aset) => $retentionByAssetId[$aset->id]['is_expired'] && $retentionByAssetId[$aset->id]['can_prune']
        )->count();

        $totalFasilitasBersama = $activeAssets->filter->aset_bersama->count();
        $totalBelumDitentukan = $activeAssets->filter(
            fn (Aset $aset) => ! $aset->aset_bersama && $assignedByAssetId[$aset->id]->isEmpty()
        )->count();
        $totalDigunakanPerorangan = $activeAssets->filter(
            fn (Aset $aset) => ! $aset->aset_bersama && $assignedByAssetId[$aset->id]->isNotEmpty()
        )->count();

        $userSummaries = $this->buildUserSummaries($activeAssets, $assignedByAssetId);
        $jumlahKaryawanPemegang = $userSummaries->count();

        $statusSummary = $this->buildStatusSummary($allAssets, $totalSemuaAset);
        $kondisiSummary = $this->buildKondisiSummary($allAssets, $totalSemuaAset);
        $kategoriSummaries = $this->buildKategoriSummaries($kategoris, $allAssets);

        $filteredUsage = $activeAssets->filter(
            fn (Aset $aset) => $this->matchesHistoryFilter($aset, $assignedByAssetId[$aset->id], $search, $selectedKategoriId)
                && $this->matchesHolderFilter($aset, $assignedByAssetId[$aset->id], $selectedPemegang)
        )->values();

        $filteredUnused = $unusedAssets->filter(function (Aset $aset) use ($assignedByAssetId, $retentionByAssetId, $search, $selectedKategoriId, $selectedPemegang, $retensiFilter) {
            if (! $this->matchesHistoryFilter($aset, $assignedByAssetId[$aset->id], $search, $selectedKategoriId)) {
                return false;
            }

            if (! $this->matchesHolderFilter($aset, $assignedByAssetId[$aset->id], $selectedPemegang)) {
                return false;
            }

            $retention = $retentionByAssetId[$aset->id];

            if ($retensiFilter === 'dalam_masa') {
                return ! $retention['is_expired'];
            }

            if ($retensiFilter === 'lewat_batas') {
                return $retention['is_expired'];
            }

            return true;
        })->values();

        $usageAssets = $this->paginateCollection($filteredUsage, 10, 'page_penggunaan', $request);
        $unusedPaginated = $this->paginateCollection($filteredUnused, 10, 'page_nonaktif', $request);

        return view('aset.history', compact(
            'activeSection',
            'retensiFilter',
            'search',
            'selectedKategoriId',
            'selectedPemegang',
            'retentionMonths',
            'retentionOptions',
            'kategoris',
            'assignedByAssetId',
            'retentionByAssetId',
            'totalSemuaAset',
            'totalTidakAktif',
            'totalRusakAktif',
            'totalRusak',
            'totalTidakDigunakan',
            'expiredRetentionCount',
            'totalDigunakanPerorangan',
            'totalFasilitasBersama',
            'totalBelumDitentukan',
            'jumlahKaryawanPemegang',
            'userSummaries',
            'statusSummary',
            'kondisiSummary',
            'kategoriSummaries',
            'usageAssets',
            'unusedPaginated'
        ));
    }

    public function updateRetention(Request $request): RedirectResponse
    {
        $allowedKeys = implode(',', array_keys(AssetRetentionService::allowedOptions()));
        $validated = $request->validate([
            'retensi_bulan' => ['required', 'integer', "in:{$allowedKeys}"],
        ]);

        $months = (int) $validated['retensi_bulan'];
        $this->retentionService->setRetentionMonths($months);
        $label = AssetRetentionService::allowedOptions()[$months] ?? "{$months} Bulan";

        return back()->with('success', "Jangka waktu simpan aset tidak digunakan/rusak diatur ke {$label}.");
    }

    public function cleanupExpired(): RedirectResponse
    {
        $months = $this->retentionService->getRetentionMonths();
        $deletedCount = $this->retentionService->pruneExpired($months);
        $label = AssetRetentionService::allowedOptions()[$months] ?? "{$months} Bulan";

        if ($deletedCount === 0) {
            return redirect()->route('riwayat-aset.index', ['bagian' => 'tidak_digunakan'])
                ->with('success', "Belum ada aset tidak digunakan atau rusak yang melewati jangka waktu {$label}.");
        }

        return redirect()->route('riwayat-aset.index', ['bagian' => 'tidak_digunakan'])
            ->with('success', "{$deletedCount} aset yang melewati batas waktu {$label} berhasil dibersihkan.");
    }

    private function resolveAssignedUsers(Aset $aset): Collection
    {
        if ($aset->aset_bersama) {
            return collect();
        }

        return $aset->pengguna
            ->when($aset->penanggungJawab, fn (Collection $users, User $pic) => $users->push($pic))
            ->unique('id')
            ->values();
    }

    /**
     * @param  array<int, Collection<int, User>>  $assignedByAssetId
     */
    private function buildUserSummaries(Collection $activeAssets, array $assignedByAssetId): Collection
    {
        $userGroups = [];

        foreach ($activeAssets as $aset) {
            foreach ($assignedByAssetId[$aset->id] as $holder) {
                if (! isset($userGroups[$holder->id])) {
                    $userGroups[$holder->id] = [
                        'user' => $holder,
                        'count' => 0,
                        'categories' => collect(),
                        'recent_assets' => collect(),
                    ];
                }

                $userGroups[$holder->id]['count']++;
                if ($aset->kategori) {
                    $userGroups[$holder->id]['categories']->push($aset->kategori->nama_kategori);
                }
                if ($userGroups[$holder->id]['recent_assets']->count() < 3) {
                    $userGroups[$holder->id]['recent_assets']->push($aset->nama_aset);
                }
            }
        }

        return collect($userGroups)
            ->map(function (array $entry) {
                $entry['categories'] = $entry['categories']->unique()->values();

                return $entry;
            })
            ->sortByDesc('count')
            ->values();
    }

    /**
     * @return array<int, array{label: string, count: int, percent: float, barClass: string, badgeClass: string}>
     */
    private function buildStatusSummary(Collection $allAssets, int $totalSemuaAset): array
    {
        $divisor = max($totalSemuaAset, 1);
        $aktif = $allAssets->where('status', 'aktif')->count();
        $dipinjam = $allAssets->where('status', 'dipinjam')->count();
        $perbaikan = $allAssets->where('status', 'dalam_perbaikan')->count();
        $tidakAktif = $allAssets->where('status', 'tidak_aktif')->count();

        $rows = [
            ['label' => 'Aktif', 'count' => $aktif, 'barClass' => 'bg-emerald-600', 'badgeClass' => 'bg-[#EDF5E8] text-[#43722E]'],
            ['label' => 'Dipinjam', 'count' => $dipinjam, 'barClass' => 'bg-sky-500', 'badgeClass' => 'bg-sky-50 text-sky-700'],
            ['label' => 'Dalam Perbaikan', 'count' => $perbaikan, 'barClass' => 'bg-amber-500', 'badgeClass' => 'bg-[#FEF5D8] text-[#9A6E14]'],
            ['label' => 'Tidak Aktif', 'count' => $tidakAktif, 'barClass' => 'bg-stone-400', 'badgeClass' => 'bg-stone-100 text-stone-700'],
        ];

        return array_map(function (array $row) use ($divisor, $totalSemuaAset) {
            $row['percent'] = $totalSemuaAset > 0 ? round(($row['count'] / $divisor) * 100, 1) : 0;

            return $row;
        }, $rows);
    }

    /**
     * @return array<int, array{label: string, count: int, percent: float, barClass: string, badgeClass: string}>
     */
    private function buildKondisiSummary(Collection $allAssets, int $totalSemuaAset): array
    {
        $divisor = max($totalSemuaAset, 1);
        $baik = $allAssets->where('kondisi', 'baik')->count();
        $cukup = $allAssets->where('kondisi', 'cukup')->count();
        $rusak = $allAssets->where('kondisi', 'rusak')->count();

        $rows = [
            ['label' => 'Baik', 'count' => $baik, 'barClass' => 'bg-emerald-600', 'badgeClass' => 'bg-[#EDF5E8] text-[#43722E]'],
            ['label' => 'Cukup', 'count' => $cukup, 'barClass' => 'bg-amber-500', 'badgeClass' => 'bg-[#FEF5D8] text-[#9A6E14]'],
            ['label' => 'Rusak', 'count' => $rusak, 'barClass' => 'bg-red-500', 'badgeClass' => 'bg-[#FBEAE7] text-[#B14A32]'],
        ];

        return array_map(function (array $row) use ($divisor, $totalSemuaAset) {
            $row['percent'] = $totalSemuaAset > 0 ? round(($row['count'] / $divisor) * 100, 1) : 0;

            return $row;
        }, $rows);
    }

    private function buildKategoriSummaries(Collection $kategoris, Collection $allAssets): Collection
    {
        $grouped = $allAssets->groupBy('kategori_id');

        return $kategoris->map(function (KategoriAset $kat) use ($grouped) {
            $items = $grouped->get($kat->id, collect());
            $digunakan = $items->where('status', '!=', 'tidak_aktif')->count();
            $tidakDigunakan = $items->where('status', 'tidak_aktif')->count();

            return [
                'id' => $kat->id,
                'nama' => $kat->nama_kategori,
                'kode' => $kat->kode_kategori,
                'total' => $items->count(),
                'digunakan' => $digunakan,
                'tidak_digunakan' => $tidakDigunakan,
            ];
        })->sortByDesc('total')->values();
    }

    private function matchesHistoryFilter(Aset $aset, Collection $assignedUsers, string $search, ?int $kategoriId): bool
    {
        if ($kategoriId && (int) $aset->kategori_id !== $kategoriId) {
            return false;
        }

        if ($search === '') {
            return true;
        }

        $haystack = implode(' ', array_filter([
            $aset->nama_aset,
            $aset->kode_aset,
            $aset->merek,
            $aset->model_tipe,
            $aset->nomor_seri,
            $aset->kategori?->nama_kategori,
            $aset->lokasi?->nama_lokasi,
            $aset->status_label,
            $aset->kondisi_label,
            $aset->aset_bersama ? 'fasilitas bersama seluruh karyawan' : null,
            $assignedUsers->pluck('name')->implode(' '),
        ]));

        return mb_stripos($haystack, $search) !== false;
    }

    private function matchesHolderFilter(Aset $aset, Collection $assignedUsers, string $selectedPemegang): bool
    {
        if ($selectedPemegang === '') {
            return true;
        }

        if ($selectedPemegang === 'shared') {
            return (bool) $aset->aset_bersama;
        }

        if ($selectedPemegang === 'unassigned') {
            return ! $aset->aset_bersama && $assignedUsers->isEmpty();
        }

        if (ctype_digit($selectedPemegang)) {
            return $assignedUsers->contains('id', (int) $selectedPemegang);
        }

        return true;
    }

    private function paginateCollection(Collection $items, int $perPage, string $pageName, Request $request): LengthAwarePaginator
    {
        $currentPage = LengthAwarePaginator::resolveCurrentPage($pageName);
        $sliced = $items->slice(($currentPage - 1) * $perPage, $perPage)->values();

        return (new LengthAwarePaginator(
            $sliced,
            $items->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'pageName' => $pageName,
            ]
        ))->appends($request->except($pageName));
    }
}
