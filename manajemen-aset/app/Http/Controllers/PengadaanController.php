<?php

namespace App\Http\Controllers;

use App\Models\DetailPengadaan;
use App\Models\KategoriAset;
use App\Models\Pemasok;
use App\Models\Pengadaan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PengadaanController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('search')->toString());
        $status = $request->string('status')->toString();
        $kategoriId = $request->integer('kategori_id') ?: null;
        $dari = trim($request->string('dari')->toString());
        $sampai = trim($request->string('sampai')->toString());

        $query = Pengadaan::with(['details', 'user', 'kategori', 'pemasok', 'pembelians.pemasok'])
            ->when($search !== '', function (Builder $q) use ($search) {
                $q->where(function (Builder $sub) use ($search) {
                    $sub->where('nomor_pengadaan', 'like', "%{$search}%")
                        ->orWhere('judul_kegiatan', 'like', "%{$search}%")
                        ->orWhere('diajukan_oleh', 'like', "%{$search}%")
                        ->orWhere('keterangan', 'like', "%{$search}%")
                        ->orWhereHas('details', function (Builder $d) use ($search) {
                            $d->where('nama_barang', 'like', "%{$search}%")
                                ->orWhere('merek', 'like', "%{$search}%");
                        })
                        ->orWhereHas('kategori', fn (Builder $k) => $k->where('nama_kategori', 'like', "%{$search}%"))
                        ->orWhereHas('pemasok', fn (Builder $p) => $p->where('nama_pemasok', 'like', "%{$search}%"));
                });
            })
            ->when(
                in_array($status, ['dalam_proses', 'dalam_pembelian'], true),
                fn (Builder $q) => $q->whereIn('status_pengadaan', ['draft', 'diajukan', 'disetujui', 'dalam_pembelian'])
            )
            ->when(
                in_array($status, ['selesai', 'dibatalkan'], true),
                fn (Builder $q) => $q->where('status_pengadaan', $status)
            )
            ->when($kategoriId, fn (Builder $q) => $q->where('kategori_id', $kategoriId))
            ->when($dari !== '', fn (Builder $q) => $q->whereDate('tanggal_pengadaan', '>=', $dari))
            ->when($sampai !== '', fn (Builder $q) => $q->whereDate('tanggal_pengadaan', '<=', $sampai));

        $pengadaans = $query->orderByDesc('tanggal_pengadaan')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $totalPermintaan = Pengadaan::count();
        $dalamProses = Pengadaan::whereIn('status_pengadaan', ['draft', 'diajukan', 'disetujui', 'dalam_pembelian'])->count();
        $selesai = Pengadaan::where('status_pengadaan', 'selesai')->count();
        $dibatalkan = Pengadaan::where('status_pengadaan', 'dibatalkan')->count();

        $kategoris = KategoriAset::orderBy('nama_kategori')->get();
        $pemasoks = Pemasok::orderBy('nama_pemasok')->get();
        $selectedId = $request->integer('selected') ?: (int) session('selected_pengadaan_id', 0);
        $selectedPengadaan = ($selectedId > 0 ? $pengadaans->firstWhere('id', $selectedId) : null)
            ?? $pengadaans->first();

        return view('pengadaan.index', compact(
            'pengadaans',
            'selectedPengadaan',
            'kategoris',
            'pemasoks',
            'totalPermintaan',
            'dalamProses',
            'selesai',
            'dibatalkan',
            'search',
            'status',
            'kategoriId',
            'dari',
            'sampai'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProcurementPayload($request);
        $estimasiHarga = (float) ($validated['estimasi_harga_satuan'] ?? 0);

        $created = DB::transaction(function () use ($validated, $request, $estimasiHarga): Pengadaan {
            $tahun = date('Y', strtotime($validated['tanggal_pengadaan']));
            $count = Pengadaan::withTrashed()->count() + 1;

            do {
                $nomor = sprintf('PRQ-%s-%03d', $tahun, $count);
                $count++;
            } while (Pengadaan::withTrashed()->where('nomor_pengadaan', $nomor)->exists());

            $pengadaan = Pengadaan::create([
                'nomor_pengadaan' => $nomor,
                'tanggal_pengadaan' => $validated['tanggal_pengadaan'],
                'judul_kegiatan' => $validated['judul_kegiatan'],
                'diajukan_oleh' => $request->user()->name,
                'user_id' => $request->user()->id,
                'kategori_id' => $validated['kategori_id'] ?? null,
                'pemasok_id' => $validated['pemasok_id'] ?? null,
                'status_pengadaan' => $validated['status_pengadaan'],
                'prioritas' => $validated['prioritas'] ?? 'normal',
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            DetailPengadaan::create([
                'pengadaan_id' => $pengadaan->id,
                'nama_barang' => $validated['nama_barang'],
                'merek' => filled($validated['merek'] ?? null) ? trim((string) $validated['merek']) : null,
                'spesifikasi' => $validated['spesifikasi'] ?? null,
                'jumlah_unit' => $validated['jumlah_unit'],
                'estimasi_harga_satuan' => $estimasiHarga,
                'subtotal_estimasi' => $validated['jumlah_unit'] * $estimasiHarga,
            ]);

            return $pengadaan;
        });

        return back()
            ->with('success', 'Rencana pengadaan berhasil dibuat.')
            ->with('selected_pengadaan_id', $created->id);
    }

    public function update(Request $request, Pengadaan $pengadaan): RedirectResponse
    {
        $validated = $this->validateProcurementPayload($request);
        $estimasiHarga = (float) ($validated['estimasi_harga_satuan'] ?? 0);

        DB::transaction(function () use ($pengadaan, $validated, $estimasiHarga) {
            $pengadaan->update([
                'tanggal_pengadaan' => $validated['tanggal_pengadaan'],
                'judul_kegiatan' => $validated['judul_kegiatan'],
                'kategori_id' => $validated['kategori_id'] ?? null,
                'pemasok_id' => $validated['pemasok_id'] ?? null,
                'status_pengadaan' => $validated['status_pengadaan'],
                'prioritas' => $validated['prioritas'] ?? 'normal',
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            $detailPayload = [
                'nama_barang' => $validated['nama_barang'],
                'merek' => filled($validated['merek'] ?? null) ? trim((string) $validated['merek']) : null,
                'jumlah_unit' => $validated['jumlah_unit'],
                'estimasi_harga_satuan' => $estimasiHarga,
                'subtotal_estimasi' => $validated['jumlah_unit'] * $estimasiHarga,
            ];
            if (array_key_exists('spesifikasi', $validated)) {
                $detailPayload['spesifikasi'] = $validated['spesifikasi'];
            }

            $primaryDetail = $pengadaan->details()->orderBy('id')->first();
            if ($primaryDetail) {
                $primaryDetail->update($detailPayload);
            } else {
                DetailPengadaan::create($detailPayload + [
                    'pengadaan_id' => $pengadaan->id,
                    'spesifikasi' => $validated['spesifikasi'] ?? null,
                ]);
            }
        });

        return back()
            ->with('success', 'Data pengadaan berhasil diperbarui.')
            ->with('selected_pengadaan_id', $pengadaan->id);
    }

    public function updateStatus(Request $request, Pengadaan $pengadaan): RedirectResponse
    {
        if ($request->input('status_pengadaan') === 'dalam_proses') {
            $request->merge(['status_pengadaan' => 'dalam_pembelian']);
        }

        $validated = $request->validate([
            'status_pengadaan' => ['required', 'in:dalam_pembelian,selesai,dibatalkan'],
            'prioritas' => ['nullable', 'in:normal,tinggi,mendesak'],
            'pemasok_id' => ['nullable', 'exists:pemasok,id'],
        ]);

        $payload = ['status_pengadaan' => $validated['status_pengadaan']];
        if (array_key_exists('prioritas', $validated) && $validated['prioritas'] !== null) {
            $payload['prioritas'] = $validated['prioritas'];
        }
        if ($request->exists('pemasok_id')) {
            $payload['pemasok_id'] = $validated['pemasok_id'] ?: null;
        }

        $pengadaan->update($payload);

        return back()
            ->with('success', 'Status pengadaan berhasil diperbarui.')
            ->with('selected_pengadaan_id', $pengadaan->id);
    }

    /**
     * Normalize form inputs and validate procurement payload for create and update actions.
     */
    private function validateProcurementPayload(Request $request): array
    {
        if ($request->input('status_pengadaan') === 'dalam_proses') {
            $request->merge(['status_pengadaan' => 'dalam_pembelian']);
        }
        if ($request->exists('estimasi_harga_satuan')) {
            $cleanedHarga = str_replace(['.', ' '], '', trim((string) $request->input('estimasi_harga_satuan')));
            $request->merge(['estimasi_harga_satuan' => $cleanedHarga === '' ? null : $cleanedHarga]);
        }

        return $request->validate([
            'judul_kegiatan' => ['required', 'string', 'max:255'],
            'tanggal_pengadaan' => ['required', 'date'],
            'status_pengadaan' => ['required', 'in:dalam_pembelian,selesai,dibatalkan'],
            'kategori_id' => ['nullable', 'exists:kategori_aset,id'],
            'pemasok_id' => ['nullable', 'exists:pemasok,id'],
            'prioritas' => ['nullable', 'in:normal,tinggi,mendesak'],
            'keterangan' => ['nullable', 'string'],
            'nama_barang' => ['required', 'string', 'max:255'],
            'merek' => ['nullable', 'string', 'max:100'],
            'spesifikasi' => ['nullable', 'string'],
            'jumlah_unit' => ['required', 'integer', 'min:1'],
            'estimasi_harga_satuan' => ['nullable', 'numeric', 'min:0'],
        ]);
    }
}
