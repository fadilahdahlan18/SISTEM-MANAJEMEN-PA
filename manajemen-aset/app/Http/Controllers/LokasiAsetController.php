<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\LokasiAset;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LokasiAsetController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('search')->toString());
        $status = $request->string('status')->toString();
        $sortDir = $request->string('dir')->toString() === 'desc' ? 'desc' : 'asc';

        $query = LokasiAset::withCount('asets')
            ->when($search !== '', function (Builder $q) use ($search) {
                $q->where(function (Builder $sub) use ($search) {
                    $sub->where('nama_lokasi', 'like', "%{$search}%")
                        ->orWhere('kode_lokasi', 'like', "%{$search}%")
                        ->orWhere('keterangan', 'like', "%{$search}%")
                        ->orWhere('gedung_lantai', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, ['aktif', 'nonaktif'], true), fn (Builder $q) => $q->where('status', $status));

        $lokasis = $query->orderBy('kode_lokasi', $sortDir)
            ->orderBy('nama_lokasi')
            ->paginate(10)
            ->withQueryString();

        $totalLokasi = LokasiAset::count();
        $totalAset = Aset::count();
        $lokasiAktif = LokasiAset::where('status', 'aktif')->count();
        $lokasiNonaktif = LokasiAset::where('status', 'nonaktif')->count();
        $nextKodeLokasi = LokasiAset::generateNextKode();

        $selectedId = $request->integer('selected') ?: (int) session('selected_lokasi_id', 0);
        $selectedLokasi = ($selectedId > 0 ? $lokasis->firstWhere('id', $selectedId) : null)
            ?? $lokasis->first();

        return view('master.lokasi', compact(
            'lokasis',
            'selectedLokasi',
            'totalLokasi',
            'totalAset',
            'lokasiAktif',
            'lokasiNonaktif',
            'nextKodeLokasi',
            'search',
            'status',
            'sortDir'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        if ($request->filled('kode_lokasi')) {
            $request->merge(['kode_lokasi' => strtoupper(trim((string) $request->input('kode_lokasi')))]);
        }

        $validated = $request->validate([
            'kode_lokasi' => ['nullable', 'string', 'max:20', 'unique:lokasi_aset,kode_lokasi'],
            'nama_lokasi' => ['required', 'string', 'max:150'],
            'gedung_lantai' => ['nullable', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['nullable', 'in:aktif,nonaktif'],
        ]);

        $deskripsi = $validated['keterangan'] ?? $validated['deskripsi'] ?? null;

        $lokasi = LokasiAset::create([
            'kode_lokasi' => filled($validated['kode_lokasi'] ?? null) ? $validated['kode_lokasi'] : null,
            'nama_lokasi' => trim($validated['nama_lokasi']),
            'gedung_lantai' => filled($validated['gedung_lantai'] ?? null) ? trim((string) $validated['gedung_lantai']) : null,
            'keterangan' => filled($deskripsi) ? trim((string) $deskripsi) : null,
            'status' => $validated['status'] ?? 'aktif',
        ]);

        return back()
            ->with('success', 'Lokasi aset berhasil ditambahkan.')
            ->with('selected_lokasi_id', $lokasi->id);
    }

    public function update(Request $request, LokasiAset $lokasi): RedirectResponse
    {
        if ($request->filled('kode_lokasi')) {
            $request->merge(['kode_lokasi' => strtoupper(trim((string) $request->input('kode_lokasi')))]);
        }

        $validated = $request->validate([
            'kode_lokasi' => ['nullable', 'string', 'max:20', 'unique:lokasi_aset,kode_lokasi,' . $lokasi->id],
            'nama_lokasi' => ['required', 'string', 'max:150'],
            'gedung_lantai' => ['nullable', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['nullable', 'in:aktif,nonaktif'],
        ]);

        $deskripsi = $validated['keterangan'] ?? $validated['deskripsi'] ?? null;

        $lokasi->update([
            'kode_lokasi' => filled($validated['kode_lokasi'] ?? null) ? $validated['kode_lokasi'] : $lokasi->kode_lokasi,
            'nama_lokasi' => trim($validated['nama_lokasi']),
            'gedung_lantai' => array_key_exists('gedung_lantai', $validated)
                ? (filled($validated['gedung_lantai']) ? trim((string) $validated['gedung_lantai']) : null)
                : $lokasi->gedung_lantai,
            'keterangan' => filled($deskripsi) ? trim((string) $deskripsi) : null,
            'status' => $validated['status'] ?? ($lokasi->status ?: 'aktif'),
        ]);

        return back()
            ->with('success', 'Lokasi aset berhasil diperbarui.')
            ->with('selected_lokasi_id', $lokasi->id);
    }

    public function destroy(LokasiAset $lokasi): RedirectResponse
    {
        if ($lokasi->asets()->exists()) {
            return back()->with('error', 'Lokasi tidak dapat dihapus karena masih memiliki aset terdaftar.');
        }

        $lokasi->delete();

        return redirect()->route('lokasi.index')
            ->with('success', 'Lokasi aset berhasil dihapus.');
    }
}
