@extends('layouts.app')

@section('title', 'Cetak Label QR — ' . $aset->kode_aset)

@section('content')
    <div class="max-w-xl mx-auto space-y-5">
        <div class="no-print flex items-center justify-between">
            <a href="{{ route('qr.index') }}" class="text-sm font-medium text-stone-600 hover:text-stone-900">&larr; Kembali ke Daftar QR</a>
            <div class="flex items-center gap-2">
                <button onclick="window.downloadQrPng && window.downloadQrPng(@js(route('aset.show', $aset)), '{{ $aset->kode_aset }}.png')" class="rounded-xl border border-[#DDD7CE] bg-white px-3.5 py-2 text-xs font-semibold text-stone-700 cursor-pointer">
                    Unduh PNG
                </button>
                <button onclick="window.print()" class="rounded-xl bg-[#231E1C] text-white px-4 py-2 text-xs font-semibold cursor-pointer">
                    Cetak Label Stiker
                </button>
            </div>
        </div>

        <!-- Sticker Preview -->
        <div class="bg-white rounded-2xl border-2 border-stone-900 p-5 shadow-sm max-w-[400px] mx-auto">
            <div class="border-b border-stone-300 pb-2.5 mb-3 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <img
                        src="{{ asset('images/logo-init.webp') }}"
                        alt="Logo PT INIT Solusi Digital"
                        class="w-6 h-6 rounded-full object-cover shrink-0"
                    >
                    <span class="text-xs font-extrabold tracking-wider uppercase text-stone-900">PT INIT SOLUSI DIGITAL</span>
                </div>
                <span class="text-[10px] font-semibold uppercase tracking-wider text-stone-500">INVENTARIS</span>
            </div>
            <div class="flex items-center justify-between gap-4">
                <div class="min-w-0 space-y-1">
                    <p class="text-sm font-bold text-stone-900 leading-snug">{{ $aset->nama_aset }}</p>
                    <p class="font-mono text-xs font-bold text-stone-800">{{ $aset->kode_aset }}</p>
                    <p class="text-[11px] text-stone-600">{{ $aset->kategori?->nama_kategori }} &bull; {{ $aset->lokasi?->nama_lokasi }}</p>
                </div>
                <div id="label-qr" class="w-24 h-24 shrink-0 flex items-center justify-center">
                    <img
                        src="{{ $qrDataUri }}"
                        alt="QR Code {{ $aset->kode_aset }}"
                        class="w-24 h-24 object-contain"
                    >
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const target = document.getElementById('label-qr');
            if (target && !target.querySelector('img') && window.renderQrCanvas) {
                window.renderQrCanvas(target, @json(route('aset.show', $aset)), 96);
            }
        });
    </script>
@endpush
