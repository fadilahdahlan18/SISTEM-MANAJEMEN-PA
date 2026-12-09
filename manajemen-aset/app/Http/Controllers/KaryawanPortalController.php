<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\DetailPengadaan;
use App\Models\KategoriAset;
use App\Models\LokasiAset;
use App\Models\Maintenance;
use App\Models\Pengadaan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KaryawanPortalController extends Controller
{
    public function asetIndex(Request $request): View
    {
        $user = $request->user();
        $scope = $request->string('scope', 'mine')->toString();
        if (! in_array($scope, ['mine', 'shared', 'all'], true)) {
            $scope = 'mine';
        }

        $search = trim($request->string('search')->toString());
        $kategoriId = $request->integer('kategori_id') ?: null;
        $lokasiId = $request->integer('lokasi_id') ?: null;
        $kondisi = $request->string('kondisi')->toString();

        $baseQuery = Aset::with(['kategori', 'lokasi', 'penanggungJawab', 'pengguna']);

        $countMine = Aset::assignedToUser($user->id)->count();
        $countShared = Aset::where('aset_bersama', true)->count();
        $countAll = Aset::count();

        $query = (clone $baseQuery)
            ->when($scope === 'mine', fn (Builder $q) => $q->assignedToUser($user->id))
            ->when($scope === 'shared', fn (Builder $q) => $q->where('aset_bersama', true))
            ->when($search !== '', function (Builder $q) use ($search) {
                $q->where(function (Builder $sub) use ($search) {
                    $sub->where('nama_aset', 'like', "%{$search}%")
                        ->orWhere('kode_aset', 'like', "%{$search}%")
                        ->orWhere('merek', 'like', "%{$search}%")
                        ->orWhere('model_tipe', 'like', "%{$search}%")
                        ->orWhere('nomor_seri', 'like', "%{$search}%")
                        ->orWhereHas('kategori', fn (Builder $k) => $k->where('nama_kategori', 'like', "%{$search}%"))
                        ->orWhereHas('lokasi', fn (Builder $l) => $l->where('nama_lokasi', 'like', "%{$search}%"));
                });
            })
            ->when($kategoriId, fn (Builder $q) => $q->where('kategori_id', $kategoriId))
            ->when($lokasiId, fn (Builder $q) => $q->where('lokasi_id', $lokasiId))
            ->when(in_array($kondisi, ['baik', 'cukup', 'rusak'], true), fn (Builder $q) => $q->where('kondisi', $kondisi))
            ->orderByDesc('updated_at')
            ->orderByDesc('id');

        $asets = $query->paginate(10)->withQueryString();
        $kategoris = KategoriAset::orderBy('nama_kategori')->get();
        $lokasis = LokasiAset::orderBy('nama_lokasi')->get();

        return view('karyawan.aset', compact(
            'asets',
            'scope',
            'search',
            'kategoriId',
            'lokasiId',
            'kondisi',
            'kategoris',
            'lokasis',
            'countMine',
            'countShared',
            'countAll'
        ));
    }

    public function scanQr(): View
    {
        return view('karyawan.scan');
    }

    public function layananIndex(Request $request): View
    {
        $user = $request->user();
        $activeTab = $request->query('tab') === 'permintaan' ? 'permintaan' : 'kerusakan';
        $selectedAsetId = $request->integer('aset_id') ?: null;

        $asetPilihan = Aset::with(['kategori', 'lokasi'])
            ->where(function (Builder $q) use ($user) {
                $q->assignedToUser($user->id)
                    ->orWhere('aset_bersama', true);
            })
            ->orderBy('nama_aset')
            ->get();

        if ($asetPilihan->isEmpty()) {
            $asetPilihan = Aset::with(['kategori', 'lokasi'])
                ->orderBy('nama_aset')
                ->limit(30)
                ->get();
        }

        $laporanKerusakanSaya = Maintenance::with(['aset.kategori', 'aset.lokasi'])
            ->where('pelapor_user_id', $user->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $pengajuanAsetSaya = Pengadaan::with('details')
            ->where('user_id', $user->id)
            ->orderByDesc('tanggal_pengadaan')
            ->orderByDesc('id')
            ->get();

        return view('karyawan.layanan', compact(
            'activeTab',
            'selectedAsetId',
            'asetPilihan',
            'laporanKerusakanSaya',
            'pengajuanAsetSaya'
        ));
    }

    public function storeDamageReport(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'aset_id' => ['required', 'integer', 'exists:aset,id'],
            'deskripsi_kendala' => ['required', 'string', 'max:2000'],
            'foto_bukti' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $aset = Aset::findOrFail($validated['aset_id']);
        $fotoPath = $request->hasFile('foto_bukti')
            ? $request->file('foto_bukti')->store('maintenance-reports', 'public')
            : null;

        Maintenance::create([
            'aset_id' => $aset->id,
            'pelapor_user_id' => $request->user()->id,
            'tanggal_maintenance' => now()->toDateString(),
            'jenis_maintenance' => 'perbaikan_kerusakan',
            'deskripsi_kendala' => $validated['deskripsi_kendala'],
            'biaya_maintenance' => 0,
            'status_pekerjaan' => 'dijadwalkan',
            'foto_bukti_path' => $fotoPath,
        ]);

        return redirect()->route('karyawan.layanan.index', ['tab' => 'kerusakan'])
            ->with('success', "Laporan kendala untuk {$aset->nama_aset} berhasil dikirim ke tim Manajemen.");
    }

    public function storeServiceRequest(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul_kegiatan' => ['required', 'string', 'max:255'],
            'nama_barang' => ['required', 'string', 'max:255'],
            'jumlah_unit' => ['required', 'integer', 'min:1', 'max:50'],
            'spesifikasi' => ['nullable', 'string', 'max:2000'],
        ]);

        $user = $request->user();

        DB::transaction(function () use ($validated, $user) {
            $tahun = date('Y');
            $count = Pengadaan::withTrashed()->count() + 1;

            do {
                $nomor = sprintf('PRQ-%s-%03d', $tahun, $count);
                $count++;
            } while (Pengadaan::withTrashed()->where('nomor_pengadaan', $nomor)->exists());

            $pengadaan = Pengadaan::create([
                'nomor_pengadaan' => $nomor,
                'tanggal_pengadaan' => now()->toDateString(),
                'judul_kegiatan' => $validated['judul_kegiatan'],
                'diajukan_oleh' => $user->name,
                'user_id' => $user->id,
                'status_pengadaan' => 'diajukan',
                'keterangan' => $validated['spesifikasi'] ?? null,
            ]);

            DetailPengadaan::create([
                'pengadaan_id' => $pengadaan->id,
                'nama_barang' => $validated['nama_barang'],
                'spesifikasi' => $validated['spesifikasi'] ?? null,
                'jumlah_unit' => $validated['jumlah_unit'],
                'estimasi_harga_satuan' => 0,
                'subtotal_estimasi' => 0,
            ]);
        });

        return redirect()->route('karyawan.layanan.index', ['tab' => 'permintaan'])
            ->with('success', 'Pengajuan layanan / kebutuhan aset baru berhasil dikirim ke Manajemen.');
    }
}
