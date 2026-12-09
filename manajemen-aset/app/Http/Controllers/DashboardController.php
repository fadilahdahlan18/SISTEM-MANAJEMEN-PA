<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\Maintenance;
use App\Models\Pembelian;
use App\Models\Pengadaan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();

        // KPI Cards
        $totalAset = Aset::count();
        $asetAktif = Aset::where('status', 'aktif')->count();
        $asetDalamPerbaikan = Aset::where('status', 'dalam_perbaikan')->count();
        $asetTidakAktif = Aset::where('status', 'tidak_aktif')->count();

        // Nilai Finansial (Ringkasan Eksekutif)
        $totalNilaiAset = (float) Aset::sum('harga_perolehan');
        $totalBiayaMaintenance = (float) Maintenance::sum('biaya_maintenance');
        $totalNilaiPembelian = (float) Pembelian::sum('total_nilai_pembelian');

        // Kondisi Aset (Donut Chart)
        $kondisiBaik = Aset::where('kondisi', 'baik')->count();
        $kondisiCukup = Aset::where('kondisi', 'cukup')->count();
        $kondisiRusak = Aset::where('kondisi', 'rusak')->count();

        $divisor = max($totalAset, 1);
        $persenBaik = (int) round(($kondisiBaik / $divisor) * 100);
        $persenCukup = (int) round(($kondisiCukup / $divisor) * 100);
        $persenRusak = $totalAset > 0 ? max(0, 100 - $persenBaik - $persenCukup) : 0;

        // Distribusi Kategori (Bar Chart)
        $kategoriDistribusi = KategoriAset::withCount('asets')
            ->orderByDesc('asets_count')
            ->get()
            ->map(fn ($kat) => [
                'nama' => $kat->nama_kategori,
                'kode' => $kat->kode_kategori,
                'total' => $kat->asets_count,
            ]);

        // Pengingat Pemeliharaan
        $mingguIni = Maintenance::where('status_pekerjaan', '!=', 'selesai')
            ->whereNotNull('jadwal_berikutnya')
            ->whereBetween('jadwal_berikutnya', [$today->toDateString(), $today->copy()->addDays(7)->toDateString()])
            ->count();

        $bulanIni = Maintenance::where('status_pekerjaan', '!=', 'selesai')
            ->whereNotNull('jadwal_berikutnya')
            ->whereBetween('jadwal_berikutnya', [$today->toDateString(), $today->copy()->addDays(30)->toDateString()])
            ->count();

        $terlewati = Maintenance::where('status_pekerjaan', '!=', 'selesai')
            ->whereNotNull('jadwal_berikutnya')
            ->whereDate('jadwal_berikutnya', '<', $today->toDateString())
            ->count();

        $jadwalTerdekat = Maintenance::with(['aset.lokasi'])
            ->where('status_pekerjaan', '!=', 'selesai')
            ->whereNotNull('jadwal_berikutnya')
            ->orderBy('jadwal_berikutnya')
            ->limit(4)
            ->get();

        // Aktivitas Pengadaan
        $pengajuanTerbuka = Pengadaan::whereIn('status_pengadaan', ['draft', 'diajukan', 'disetujui'])->count();
        $dalamPembelian = Pengadaan::where('status_pengadaan', 'dalam_pembelian')->count();
        $selesaiBulanIni = Pengadaan::where('status_pengadaan', 'selesai')
            ->whereBetween('tanggal_pengadaan', [
                $today->copy()->startOfMonth()->toDateString(),
                $today->copy()->endOfMonth()->toDateString(),
            ])
            ->count();

        // Aset Terbaru (5 items)
        $asetTerbaru = Aset::with(['kategori', 'lokasi', 'penanggungJawab'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('dashboard.manajemen', compact(
            'totalAset',
            'asetAktif',
            'asetDalamPerbaikan',
            'asetTidakAktif',
            'totalNilaiAset',
            'totalBiayaMaintenance',
            'totalNilaiPembelian',
            'kondisiBaik',
            'kondisiCukup',
            'kondisiRusak',
            'persenBaik',
            'persenCukup',
            'persenRusak',
            'kategoriDistribusi',
            'mingguIni',
            'bulanIni',
            'terlewati',
            'jadwalTerdekat',
            'pengajuanTerbuka',
            'dalamPembelian',
            'selesaiBulanIni',
            'asetTerbaru'
        ));
    }

    public function karyawanIndex(Request $request): View
    {
        $user = $request->user();

        $allMyAssets = Aset::with(['kategori', 'lokasi'])
            ->assignedToUser($user->id)
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();

        $stats = [
            'total' => $allMyAssets->count(),
            'aktif' => $allMyAssets->where('status', 'aktif')->count(),
            'perbaikan' => $allMyAssets->where('status', 'dalam_perbaikan')->count(),
            'tidak_aktif' => $allMyAssets->where('status', 'tidak_aktif')->count(),
        ];

        $asetSaya = Aset::with(['kategori', 'lokasi'])
            ->assignedToUser($user->id)
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = $request->string('search')->toString();
                $q->where(function ($sub) use ($term) {
                    $sub->where('nama_aset', 'like', "%{$term}%")
                        ->orWhere('kode_aset', 'like', "%{$term}%");
                });
            })
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(5)
            ->withQueryString();

        $selectedAset = $asetSaya->first();
        if ($request->filled('aset_id')) {
            $requested = $allMyAssets->firstWhere('id', $request->integer('aset_id'));
            if ($requested) {
                $selectedAset = $requested;
            }
        }

        return view('dashboard.karyawan', compact('stats', 'asetSaya', 'selectedAset'));
    }
}
