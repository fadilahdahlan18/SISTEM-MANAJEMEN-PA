<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\KategoriAset;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class KategoriAsetController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('search')->toString());
        $status = $request->string('status')->toString();

        $query = KategoriAset::withCount('asets')
            ->when($search !== '', function (Builder $q) use ($search) {
                $q->where(function (Builder $sub) use ($search) {
                    $sub->where('nama_kategori', 'like', "%{$search}%")
                        ->orWhere('kode_kategori', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, ['aktif', 'nonaktif'], true), fn (Builder $q) => $q->where('status', $status));

        $kategoris = $query->orderBy('nama_kategori')
            ->paginate(10)
            ->withQueryString();

        $totalKategori = KategoriAset::count();
        $totalAset = Aset::count();
        $kategoriAktif = KategoriAset::where('status', 'aktif')->count();
        $kategoriNonaktif = KategoriAset::where('status', 'nonaktif')->count();

        $selectedId = $request->integer('selected') ?: (int) session('selected_kategori_id', 0);
        $selectedKategori = ($selectedId > 0 ? $kategoris->firstWhere('id', $selectedId) : null)
            ?? $kategoris->first();

        return view('master.kategori', compact(
            'kategoris',
            'selectedKategori',
            'totalKategori',
            'totalAset',
            'kategoriAktif',
            'kategoriNonaktif',
            'search',
            'status'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
            'kode_kategori' => ['nullable', 'string', 'max:20', 'unique:kategori_aset,kode_kategori'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['nullable', 'in:aktif,nonaktif'],
        ]);

        $kode = filled($validated['kode_kategori'] ?? null)
            ? strtoupper(trim((string) $validated['kode_kategori']))
            : $this->generateUniqueKode($validated['nama_kategori']);

        $kategori = KategoriAset::create([
            'nama_kategori' => trim($validated['nama_kategori']),
            'kode_kategori' => $kode,
            'deskripsi' => filled($validated['deskripsi'] ?? null) ? trim((string) $validated['deskripsi']) : null,
            'status' => $validated['status'] ?? 'aktif',
        ]);

        return back()
            ->with('success', 'Kategori aset berhasil ditambahkan.')
            ->with('selected_kategori_id', $kategori->id);
    }

    public function update(Request $request, KategoriAset $kategori): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
            'kode_kategori' => ['nullable', 'string', 'max:20', 'unique:kategori_aset,kode_kategori,' . $kategori->id],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['nullable', 'in:aktif,nonaktif'],
        ]);

        $kode = filled($validated['kode_kategori'] ?? null)
            ? strtoupper(trim((string) $validated['kode_kategori']))
            : $kategori->kode_kategori;

        $kategori->update([
            'nama_kategori' => trim($validated['nama_kategori']),
            'kode_kategori' => $kode,
            'deskripsi' => filled($validated['deskripsi'] ?? null) ? trim((string) $validated['deskripsi']) : null,
            'status' => $validated['status'] ?? ($kategori->status ?: 'aktif'),
        ]);

        return back()
            ->with('success', 'Kategori aset berhasil diperbarui.')
            ->with('selected_kategori_id', $kategori->id);
    }

    public function destroy(KategoriAset $kategori): RedirectResponse
    {
        if ($kategori->asets()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh data aset.');
        }

        $kategori->delete();

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori aset berhasil dihapus.');
    }

    private function generateUniqueKode(string $namaKategori): string
    {
        $letters = preg_replace('/[^A-Z]/', '', strtoupper(Str::ascii($namaKategori))) ?? '';
        $words = preg_split('/\s+/', trim(strtoupper(Str::ascii($namaKategori)))) ?: [];
        $initials = collect($words)
            ->map(fn (string $w) => preg_replace('/[^A-Z0-9]/', '', $w))
            ->filter()
            ->map(fn (string $w) => $w[0])
            ->implode('');

        $base = strlen($initials) >= 2
            ? substr($initials, 0, 4)
            : substr($letters !== '' ? $letters : 'KAT', 0, 3);
        $base = str_pad($base, 2, 'K');

        $candidate = $base;
        $suffix = 2;
        while (KategoriAset::where('kode_kategori', $candidate)->exists()) {
            $candidate = substr($base, 0, 14) . $suffix;
            $suffix++;
        }

        return $candidate;
    }
}
