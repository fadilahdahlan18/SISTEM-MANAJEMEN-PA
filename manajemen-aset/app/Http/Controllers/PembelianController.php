<?php

namespace App\Http\Controllers;

use App\Models\DetailPembelian;
use App\Models\KategoriAset;
use App\Models\LokasiAset;
use App\Models\Pemasok;
use App\Models\Pembelian;
use App\Models\Pengadaan;
use App\Models\User;
use App\Services\PembelianAssetSyncService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PembelianController extends Controller
{
    public function __construct(
        private readonly PembelianAssetSyncService $assetSyncService,
    ) {}
    public function index(Request $request): View
    {
        $today = Carbon::today();
        $search = trim($request->string('search')->toString());
        $pemasokId = $request->integer('pemasok_id') ?: null;
        $status = $request->string('status')->toString();
        $periode = trim($request->string('periode')->toString());

        $query = Pembelian::with(['pemasok', 'pengadaan', 'details', 'pengguna'])
            ->withCount('asets')
            ->when($search !== '', function (Builder $q) use ($search) {
                $q->where(function (Builder $sub) use ($search) {
                    $sub->where('nomor_pembelian', 'like', "%{$search}%")
                        ->orWhere('keterangan', 'like', "%{$search}%")
                        ->orWhereHas('pemasok', fn (Builder $p) => $p->where('nama_pemasok', 'like', "%{$search}%"))
                        ->orWhereHas('details', function (Builder $d) use ($search) {
                            $d->where('nama_barang', 'like', "%{$search}%")
                                ->orWhere('merek', 'like', "%{$search}%");
                        });
                });
            })
            ->when($pemasokId, fn (Builder $q) => $q->where('pemasok_id', $pemasokId))
            ->when($status === 'diproses', fn (Builder $q) => $q->whereIn('status', ['diproses', 'menunggu_verifikasi']))
            ->when($status === 'selesai', fn (Builder $q) => $q->where('status', 'selesai'))
            ->when(preg_match('/^\d{4}-\d{2}$/', $periode) === 1, function (Builder $q) use ($periode) {
                [$year, $month] = explode('-', $periode);
                $q->whereYear('tanggal_pembelian', (int) $year)
                    ->whereMonth('tanggal_pembelian', (int) $month);
            });

        $pembelians = $query->orderByDesc('tanggal_pembelian')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $totalTransaksi = Pembelian::count();
        $totalNilaiPembelian = (float) Pembelian::sum('total_nilai_pembelian');
        $sedangDiproses = Pembelian::whereIn('status', ['diproses', 'menunggu_verifikasi'])->count();
        $pembelianBulanIni = Pembelian::whereYear('tanggal_pembelian', $today->year)
            ->whereMonth('tanggal_pembelian', $today->month)
            ->count();

        $periodeOptions = Pembelian::query()
            ->select('tanggal_pembelian')
            ->orderByDesc('tanggal_pembelian')
            ->get()
            ->map(fn (Pembelian $pb) => $pb->tanggal_pembelian?->format('Y-m'))
            ->push($today->format('Y-m'))
            ->filter()
            ->unique()
            ->sortDesc()
            ->values()
            ->mapWithKeys(fn (string $ym) => [
                $ym => Carbon::createFromFormat('Y-m', $ym)->locale('id')->translatedFormat('F Y'),
            ]);

        $pemasoks = Pemasok::orderBy('nama_pemasok')->get();
        $kategoris = KategoriAset::where('status', 'aktif')->orderBy('nama_kategori')->get();
        $lokasis = LokasiAset::where('status', 'aktif')->orderBy('nama_lokasi')->get();
        $users = User::orderBy('name')->get();
        $pengadaans = Pengadaan::whereIn('status_pengadaan', ['disetujui', 'dalam_pembelian'])
            ->orderByDesc('tanggal_pengadaan')
            ->get();
        $selectedId = $request->integer('selected') ?: (int) session('selected_pembelian_id', 0);
        $selectedPembelian = ($selectedId > 0 ? $pembelians->firstWhere('id', $selectedId) : null)
            ?? $pembelians->first();

        return view('pembelian.index', compact(
            'pembelians',
            'selectedPembelian',
            'pemasoks',
            'kategoris',
            'lokasis',
            'users',
            'pengadaans',
            'periodeOptions',
            'totalTransaksi',
            'totalNilaiPembelian',
            'sedangDiproses',
            'pembelianBulanIni',
            'search',
            'pemasokId',
            'status',
            'periode'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePembelian($request);
        $items = $this->extractNormalizedItems($validated);
        $totalNilai = collect($items)->sum(fn (array $item) => $item['jumlah_unit'] * $item['harga_satuan']);
        $asetBersama = $request->boolean('aset_bersama');
        $userIds = $this->extractUserIds($request, $asetBersama);

        $buktiPath = $request->hasFile('bukti_transaksi')
            ? $request->file('bukti_transaksi')->store('pembelian-nota', 'public')
            : null;

        $result = DB::transaction(function () use ($validated, $items, $totalNilai, $asetBersama, $userIds, $buktiPath): array {
            $tahun = date('Y', strtotime($validated['tanggal_pembelian']));
            $count = Pembelian::withTrashed()->count() + 1;

            do {
                $nomor = sprintf('PO-%s-%03d', $tahun, $count);
                $count++;
            } while (Pembelian::withTrashed()->where('nomor_pembelian', $nomor)->exists());

            $pembelian = Pembelian::create([
                'nomor_pembelian' => $nomor,
                'pengadaan_id' => $validated['pengadaan_id'] ?? null,
                'pemasok_id' => ! empty($validated['pemasok_id']) ? $validated['pemasok_id'] : null,
                'tanggal_pembelian' => $validated['tanggal_pembelian'],
                'total_nilai_pembelian' => $totalNilai,
                'status' => $validated['status'] ?? 'diproses',
                'aset_bersama' => $asetBersama,
                'bukti_transaksi_path' => $buktiPath,
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            $this->syncDetails($pembelian, $items);
            $pembelian->pengguna()->sync($userIds);

            if (! empty($validated['pengadaan_id'])) {
                $pengadaanStatus = ($validated['status'] ?? 'selesai') === 'selesai' ? 'selesai' : 'dalam_pembelian';
                Pengadaan::where('id', $validated['pengadaan_id'])->update(['status_pengadaan' => $pengadaanStatus]);
            }

            $createdAsets = $this->assetSyncService->syncCompletedPurchase($pembelian);

            return [
                'pembelian' => $pembelian,
                'createdAsets' => $createdAsets,
            ];
        });

        $this->assetSyncService->generateQrCodes($result['createdAsets']);

        $syncedCount = $result['createdAsets']->count();
        $message = $syncedCount > 0
            ? "Transaksi {$result['pembelian']->nomor_pembelian} berhasil dicatat dan {$syncedCount} unit aset otomatis ditambahkan ke Daftar Aset."
            : 'Transaksi pembelian berhasil dicatat.';

        return back()
            ->with('success', $message)
            ->with('selected_pembelian_id', $result['pembelian']->id);
    }

    public function update(Request $request, Pembelian $pembelian): RedirectResponse
    {
        $validated = $this->validatePembelian($request);
        $items = $this->extractNormalizedItems($validated);
        $totalNilai = collect($items)->sum(fn (array $item) => $item['jumlah_unit'] * $item['harga_satuan']);
        $asetBersama = $request->boolean('aset_bersama');
        $userIds = $this->extractUserIds($request, $asetBersama);

        $buktiPath = $pembelian->bukti_transaksi_path;
        if ($request->hasFile('bukti_transaksi')) {
            if ($buktiPath) {
                Storage::disk('public')->delete($buktiPath);
            }
            $buktiPath = $request->file('bukti_transaksi')->store('pembelian-nota', 'public');
        }

        $createdAsets = DB::transaction(function () use ($pembelian, $validated, $items, $totalNilai, $asetBersama, $userIds, $buktiPath) {
            $nextStatus = $validated['status'] ?? ($pembelian->status === 'selesai' ? 'selesai' : 'diproses');

            $pembelian->update([
                'pengadaan_id' => $validated['pengadaan_id'] ?? null,
                'pemasok_id' => ! empty($validated['pemasok_id']) ? $validated['pemasok_id'] : null,
                'tanggal_pembelian' => $validated['tanggal_pembelian'],
                'total_nilai_pembelian' => $totalNilai,
                'status' => $nextStatus,
                'aset_bersama' => $asetBersama,
                'bukti_transaksi_path' => $buktiPath,
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            $this->syncDetails($pembelian, $items);
            $pembelian->pengguna()->sync($userIds);

            if (! empty($validated['pengadaan_id'])) {
                $pengadaanStatus = $nextStatus === 'selesai' ? 'selesai' : 'dalam_pembelian';
                Pengadaan::where('id', $validated['pengadaan_id'])->update(['status_pengadaan' => $pengadaanStatus]);
            }

            return $this->assetSyncService->syncCompletedPurchase($pembelian);
        });

        $this->assetSyncService->generateQrCodes($createdAsets);

        $syncedCount = $createdAsets->count();
        $message = $syncedCount > 0
            ? "Transaksi {$pembelian->nomor_pembelian} selesai dan {$syncedCount} unit aset otomatis ditambahkan ke Daftar Aset."
            : "Transaksi {$pembelian->nomor_pembelian} berhasil diperbarui.";

        return back()
            ->with('success', $message)
            ->with('selected_pembelian_id', $pembelian->id);
    }

    public function destroy(Pembelian $pembelian): RedirectResponse
    {
        $nomor = $pembelian->nomor_pembelian;
        if ($pembelian->bukti_transaksi_path) {
            Storage::disk('public')->delete($pembelian->bukti_transaksi_path);
        }

        $pembelian->forceDelete();

        return redirect()->route('pembelian.index')
            ->with('success', "Transaksi pembelian {$nomor} berhasil dihapus.");
    }

    public function downloadBukti(Pembelian $pembelian): StreamedResponse
    {
        $path = $pembelian->bukti_transaksi_path;
        if (! $path || ! Storage::disk('public')->exists($path)) {
            abort(404, 'Berkas bukti/nota tidak ditemukan.');
        }

        $ext = pathinfo($path, PATHINFO_EXTENSION) ?: 'pdf';

        return Storage::disk('public')->response(
            $path,
            "Nota_{$pembelian->nomor_pembelian}.{$ext}",
            [],
            'inline'
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePembelian(Request $request): array
    {
        if ($request->has('items') && is_array($request->input('items'))) {
            $cleanedItems = collect($request->input('items'))
                ->filter(fn ($row) => is_array($row) && trim((string) ($row['nama_barang'] ?? '')) !== '')
                ->map(function (array $row) {
                    $harga = str_replace(['.', ' '], '', trim((string) ($row['harga_satuan'] ?? '0')));

                    return [
                        'nama_barang' => trim((string) ($row['nama_barang'] ?? '')),
                        'merek' => filled($row['merek'] ?? null) ? trim((string) $row['merek']) : null,
                        'model_tipe' => filled($row['model_tipe'] ?? null) ? trim((string) $row['model_tipe']) : null,
                        'nomor_seri' => filled($row['nomor_seri'] ?? null) ? trim((string) $row['nomor_seri']) : null,
                        'kategori_id' => filled($row['kategori_id'] ?? null) ? $row['kategori_id'] : null,
                        'lokasi_id' => filled($row['lokasi_id'] ?? null) ? $row['lokasi_id'] : null,
                        'spesifikasi' => isset($row['spesifikasi']) ? trim((string) $row['spesifikasi']) : null,
                        'jumlah_unit' => $row['jumlah_unit'] ?? 1,
                        'harga_satuan' => $harga === '' ? 0 : $harga,
                    ];
                })
                ->values()
                ->all();

            $request->merge(['items' => $cleanedItems]);
        }

        if ($request->exists('harga_satuan')) {
            $harga = str_replace(['.', ' '], '', trim((string) $request->input('harga_satuan')));
            $request->merge(['harga_satuan' => $harga === '' ? 0 : $harga]);
        }

        $hasItemsArray = is_array($request->input('items')) && count($request->input('items')) > 0;

        return $request->validate([
            'pengadaan_id' => ['nullable', 'exists:pengadaan,id'],
            'pemasok_id' => ['nullable', 'exists:pemasok,id'],
            'tanggal_pembelian' => ['required', 'date'],
            'status' => ['nullable', 'in:diproses,selesai'],
            'aset_bersama' => ['nullable', 'boolean'],
            'pengguna_ids' => ['nullable', 'array'],
            'pengguna_ids.*' => ['integer', 'exists:users,id'],
            'keterangan' => ['nullable', 'string'],
            'bukti_transaksi' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'items' => [$hasItemsArray ? 'required' : 'nullable', 'array', 'min:1'],
            'items.*.nama_barang' => ['required_with:items', 'string', 'max:255'],
            'items.*.merek' => ['nullable', 'string', 'max:100'],
            'items.*.model_tipe' => ['nullable', 'string', 'max:150'],
            'items.*.nomor_seri' => ['nullable', 'string', 'max:100'],
            'items.*.kategori_id' => ['nullable', 'exists:kategori_aset,id'],
            'items.*.lokasi_id' => ['nullable', 'exists:lokasi_aset,id'],
            'items.*.spesifikasi' => ['nullable', 'string'],
            'items.*.jumlah_unit' => ['required_with:items', 'integer', 'min:1'],
            'items.*.harga_satuan' => ['required_with:items', 'numeric', 'min:0'],
            'nama_barang' => [$hasItemsArray ? 'nullable' : 'required', 'string', 'max:255'],
            'merek' => ['nullable', 'string', 'max:100'],
            'model_tipe' => ['nullable', 'string', 'max:150'],
            'nomor_seri' => ['nullable', 'string', 'max:100'],
            'kategori_id' => ['nullable', 'exists:kategori_aset,id'],
            'lokasi_id' => ['nullable', 'exists:lokasi_aset,id'],
            'spesifikasi' => ['nullable', 'string'],
            'jumlah_unit' => [$hasItemsArray ? 'nullable' : 'required', 'integer', 'min:1'],
            'harga_satuan' => [$hasItemsArray ? 'nullable' : 'required', 'numeric', 'min:0'],
        ]);
    }

    /**
     * @return array<int, int>
     */
    private function extractUserIds(Request $request, bool $asetBersama): array
    {
        if ($asetBersama) {
            return [];
        }

        return collect($request->input('pengguna_ids', []))
            ->map(fn ($id) => (int) $id)
            ->filter(fn (int $id) => $id > 0)
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @return array<int, array{nama_barang: string, merek: ?string, model_tipe: ?string, nomor_seri: ?string, kategori_id: ?int, lokasi_id: ?int, spesifikasi: ?string, jumlah_unit: int, harga_satuan: float}>
     */
    private function extractNormalizedItems(array $validated): array
    {
        if (! empty($validated['items'])) {
            return array_map(fn (array $row) => [
                'nama_barang' => $row['nama_barang'],
                'merek' => $row['merek'] ?? null,
                'model_tipe' => $row['model_tipe'] ?? null,
                'nomor_seri' => $row['nomor_seri'] ?? null,
                'kategori_id' => ! empty($row['kategori_id']) ? (int) $row['kategori_id'] : null,
                'lokasi_id' => ! empty($row['lokasi_id']) ? (int) $row['lokasi_id'] : null,
                'spesifikasi' => $row['spesifikasi'] ?? null,
                'jumlah_unit' => (int) $row['jumlah_unit'],
                'harga_satuan' => (float) $row['harga_satuan'],
            ], $validated['items']);
        }

        return [[
            'nama_barang' => $validated['nama_barang'],
            'merek' => filled($validated['merek'] ?? null) ? trim((string) $validated['merek']) : null,
            'model_tipe' => filled($validated['model_tipe'] ?? null) ? trim((string) $validated['model_tipe']) : null,
            'nomor_seri' => filled($validated['nomor_seri'] ?? null) ? trim((string) $validated['nomor_seri']) : null,
            'kategori_id' => ! empty($validated['kategori_id']) ? (int) $validated['kategori_id'] : null,
            'lokasi_id' => ! empty($validated['lokasi_id']) ? (int) $validated['lokasi_id'] : null,
            'spesifikasi' => $validated['spesifikasi'] ?? null,
            'jumlah_unit' => (int) $validated['jumlah_unit'],
            'harga_satuan' => (float) $validated['harga_satuan'],
        ]];
    }

    /**
     * @param  array<int, array{nama_barang: string, merek: ?string, model_tipe: ?string, nomor_seri: ?string, kategori_id: ?int, lokasi_id: ?int, spesifikasi: ?string, jumlah_unit: int, harga_satuan: float}>  $items
     */
    private function syncDetails(Pembelian $pembelian, array $items): void
    {
        $pembelian->details()->delete();

        foreach ($items as $item) {
            DetailPembelian::create([
                'pembelian_id' => $pembelian->id,
                'nama_barang' => $item['nama_barang'],
                'merek' => $item['merek'],
                'model_tipe' => $item['model_tipe'],
                'nomor_seri' => $item['nomor_seri'],
                'kategori_id' => $item['kategori_id'],
                'lokasi_id' => $item['lokasi_id'],
                'spesifikasi' => $item['spesifikasi'],
                'jumlah_unit' => $item['jumlah_unit'],
                'harga_satuan' => $item['harga_satuan'],
                'subtotal' => $item['jumlah_unit'] * $item['harga_satuan'],
            ]);
        }
    }
}
