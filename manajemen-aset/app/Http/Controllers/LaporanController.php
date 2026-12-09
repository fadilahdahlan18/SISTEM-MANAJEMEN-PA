<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\LokasiAset;
use App\Models\Maintenance;
use App\Models\Pembelian;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $asets = Aset::with(['kategori', 'lokasi'])
            ->when($request->filled('kategori_id'), fn ($q) => $q->where('kategori_id', $request->integer('kategori_id')))
            ->when($request->filled('lokasi_id'), fn ($q) => $q->where('lokasi_id', $request->integer('lokasi_id')))
            ->when($request->filled('dari'), fn ($q) => $q->whereDate('tanggal_perolehan', '>=', $request->string('dari')->toString()))
            ->when($request->filled('sampai'), fn ($q) => $q->whereDate('tanggal_perolehan', '<=', $request->string('sampai')->toString()))
            ->orderByDesc('tanggal_perolehan')
            ->get();

        $totalNilaiAset = $asets->sum('harga_perolehan');
        $totalBiayaMaintenance = Maintenance::sum('biaya_maintenance');
        $totalPembelian = Pembelian::sum('total_nilai_pembelian');

        $kategoris = KategoriAset::orderBy('nama_kategori')->get();
        $lokasis = LokasiAset::orderBy('nama_lokasi')->get();

        return view('laporan.index', compact(
            'asets',
            'totalNilaiAset',
            'totalBiayaMaintenance',
            'totalPembelian',
            'kategoris',
            'lokasis'
        ));
    }
}
