@extends('layouts.app')

@section('title', 'Data Pemasok')

@section('content')
    <div class="max-w-[1200px] mx-auto space-y-5">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-stone-900">Data Pemasok</h1>
            <p class="text-sm text-stone-500 mt-1">Referensi vendor dan pemasok barang kantor.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
            <form method="POST" action="{{ route('pemasok.store') }}" class="bg-white rounded-xl border border-[#E8E4DE] p-5 space-y-3">
                @csrf
                <h2 class="text-xs font-semibold uppercase tracking-wider text-stone-600">Tambah Pemasok</h2>
                <div>
                    <label class="block text-xs font-medium text-stone-600 mb-1">Nama Pemasok *</label>
                    <input type="text" name="nama_pemasok" required class="w-full rounded-lg border border-[#DCD6CE] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-600 mb-1">Kontak Person</label>
                    <input type="text" name="kontak_person" class="w-full rounded-lg border border-[#DCD6CE] px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-stone-600 mb-1">Telepon</label>
                        <input type="text" name="telepon" class="w-full rounded-lg border border-[#DCD6CE] px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-stone-600 mb-1">Email</label>
                        <input type="email" name="email" class="w-full rounded-lg border border-[#DCD6CE] px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-600 mb-1">Alamat</label>
                    <textarea name="alamat" rows="2" class="w-full rounded-lg border border-[#DCD6CE] px-3 py-2 text-sm"></textarea>
                </div>
                <button type="submit" class="w-full rounded-xl bg-[#2B2523] text-white py-2 text-sm font-medium cursor-pointer">Simpan Pemasok</button>
            </form>

            <div class="lg:col-span-2 bg-white rounded-xl border border-[#E8E4DE] overflow-hidden">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-[#EFECE6] bg-[#FAF9F7] text-xs uppercase tracking-wider text-stone-500">
                            <th class="py-3 px-4 font-semibold">Pemasok</th>
                            <th class="py-3 px-4 font-semibold">Kontak</th>
                            <th class="py-3 px-4 font-semibold">Transaksi</th>
                            <th class="py-3 px-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F3F0EB]">
                        @foreach($pemasoks as $pm)
                            <tr class="hover:bg-[#FAF9F7]">
                                <td class="py-3 px-4">
                                    <div class="font-medium text-stone-900">{{ $pm->nama_pemasok }}</div>
                                    <div class="text-xs text-stone-500">{{ $pm->alamat }}</div>
                                </td>
                                <td class="py-3 px-4 text-xs text-stone-600">
                                    <div>{{ $pm->kontak_person ?? '-' }}</div>
                                    <div>{{ $pm->telepon }} {{ $pm->email ? '• ' . $pm->email : '' }}</div>
                                </td>
                                <td class="py-3 px-4">{{ $pm->pembelians_count }} PO</td>
                                <td class="py-3 px-4 text-right">
                                    <form method="POST" action="{{ route('pemasok.destroy', $pm) }}" onsubmit="return confirm('Hapus pemasok ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs text-red-700 hover:underline cursor-pointer">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
