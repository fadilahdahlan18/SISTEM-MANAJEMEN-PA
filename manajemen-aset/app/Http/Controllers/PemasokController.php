<?php

namespace App\Http\Controllers;

use App\Models\Pemasok;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PemasokController extends Controller
{
    public function index(): View
    {
        $pemasoks = Pemasok::withCount('pembelians')->orderBy('nama_pemasok')->get();

        return view('master.pemasok', compact('pemasoks'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pemasok' => ['required', 'string', 'max:150'],
            'kontak_person' => ['nullable', 'string', 'max:100'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'alamat' => ['nullable', 'string'],
        ]);

        Pemasok::create($validated);

        return back()->with('success', 'Data pemasok berhasil ditambahkan.');
    }

    public function update(Request $request, Pemasok $pemasok): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pemasok' => ['required', 'string', 'max:150'],
            'kontak_person' => ['nullable', 'string', 'max:100'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'alamat' => ['nullable', 'string'],
        ]);

        $pemasok->update($validated);

        return back()->with('success', 'Data pemasok berhasil diperbarui.');
    }

    public function destroy(Pemasok $pemasok): RedirectResponse
    {
        if ($pemasok->pembelians()->exists()) {
            return back()->with('error', 'Pemasok tidak dapat dihapus karena memiliki riwayat pembelian.');
        }

        $pemasok->delete();

        return back()->with('success', 'Data pemasok berhasil dihapus.');
    }
}
