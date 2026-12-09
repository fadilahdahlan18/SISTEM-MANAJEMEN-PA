<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\LokasiAset;
use App\Models\Maintenance;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MaintenanceController extends Controller
{
    public function index(Request $request): View
    {
        $today = Carbon::today();
        $filter = $request->string('filter')->toString();
        $periode = trim($request->string('periode')->toString());
        $status = $request->string('status')->toString();
        $kategoriId = $request->integer('kategori_id') ?: null;
        $lokasiId = $request->integer('lokasi_id') ?: null;

        $applyScopeFilters = function (Builder $query) use ($kategoriId, $lokasiId): void {
            $query->when($kategoriId, fn (Builder $q) => $q->whereHas('aset', fn (Builder $a) => $a->where('kategori_id', $kategoriId)))
                ->when($lokasiId, fn (Builder $q) => $q->whereHas('aset', fn (Builder $a) => $a->where('lokasi_id', $lokasiId)));
        };

        $historyQuery = Maintenance::with(['aset.kategori', 'aset.lokasi', 'pelapor'])
            ->tap($applyScopeFilters)
            ->when(preg_match('/^\d{4}-\d{2}$/', $periode) === 1, function (Builder $q) use ($periode) {
                [$year, $month] = explode('-', $periode);
                $q->whereYear('tanggal_maintenance', (int) $year)
                    ->whereMonth('tanggal_maintenance', (int) $month);
            })
            ->when($filter === 'minggu_ini', function (Builder $q) use ($today) {
                $q->where('status_pekerjaan', '!=', 'selesai')
                    ->whereBetween('jadwal_berikutnya', [$today->toDateString(), $today->copy()->addDays(7)->toDateString()]);
            })
            ->when($filter === 'bulan_ini', function (Builder $q) use ($today) {
                $q->where('status_pekerjaan', '!=', 'selesai')
                    ->whereBetween('jadwal_berikutnya', [$today->toDateString(), $today->copy()->addDays(30)->toDateString()]);
            })
            ->when($filter === 'terlewati', function (Builder $q) use ($today) {
                $q->where('status_pekerjaan', '!=', 'selesai')
                    ->whereDate('jadwal_berikutnya', '<', $today->toDateString());
            })
            ->when(in_array($status, ['dijadwalkan', 'dalam_proses', 'selesai'], true), fn (Builder $q) => $q->where('status_pekerjaan', $status));

        $maintenances = $historyQuery
            ->orderByDesc('tanggal_maintenance')
            ->orderByDesc('id')
            ->paginate(5)
            ->withQueryString();

        $upcomingMaintenances = Maintenance::with(['aset.kategori', 'aset.lokasi', 'pelapor'])
            ->tap($applyScopeFilters)
            ->where('status_pekerjaan', '!=', 'selesai')
            ->whereNotNull('jadwal_berikutnya')
            ->orderBy('jadwal_berikutnya')
            ->limit(5)
            ->get();

        $targetMonth = preg_match('/^\d{4}-\d{2}$/', $periode) === 1
            ? Carbon::createFromFormat('Y-m', $periode)->startOfMonth()
            : $today->copy()->startOfMonth();

        $totalAset = Aset::count();
        $pemeliharaanHariIni = Maintenance::where('status_pekerjaan', '!=', 'selesai')
            ->where(function (Builder $q) use ($today) {
                $q->whereDate('tanggal_maintenance', $today->toDateString())
                    ->orWhereDate('jadwal_berikutnya', $today->toDateString());
            })
            ->count();

        $selesaiBulanIni = Maintenance::where('status_pekerjaan', 'selesai')
            ->where(function (Builder $q) use ($targetMonth) {
                $q->where(function (Builder $sub) use ($targetMonth) {
                    $sub->whereNotNull('tanggal_selesai')
                        ->whereYear('tanggal_selesai', $targetMonth->year)
                        ->whereMonth('tanggal_selesai', $targetMonth->month);
                })->orWhere(function (Builder $sub) use ($targetMonth) {
                    $sub->whereNull('tanggal_selesai')
                        ->whereYear('tanggal_maintenance', $targetMonth->year)
                        ->whereMonth('tanggal_maintenance', $targetMonth->month);
                });
            })
            ->count();

        $biayaBulanIni = (float) Maintenance::whereYear('tanggal_maintenance', $targetMonth->year)
            ->whereMonth('tanggal_maintenance', $targetMonth->month)
            ->sum('biaya_maintenance');

        $periodeOptions = Maintenance::query()
            ->select('tanggal_maintenance')
            ->orderByDesc('tanggal_maintenance')
            ->get()
            ->map(fn (Maintenance $mt) => $mt->tanggal_maintenance?->format('Y-m'))
            ->push($today->format('Y-m'))
            ->filter()
            ->unique()
            ->sortDesc()
            ->values()
            ->mapWithKeys(fn (string $ym) => [
                $ym => Carbon::createFromFormat('Y-m', $ym)->locale('id')->translatedFormat('F Y'),
            ]);

        $asets = Aset::orderBy('nama_aset')->get();
        $kategoris = KategoriAset::orderBy('nama_kategori')->get();
        $lokasis = LokasiAset::orderBy('nama_lokasi')->get();
        $selectedMaintenance = $maintenances->first() ?? $upcomingMaintenances->first();

        return view('maintenance.index', compact(
            'maintenances',
            'upcomingMaintenances',
            'selectedMaintenance',
            'asets',
            'kategoris',
            'lokasis',
            'periodeOptions',
            'filter',
            'periode',
            'status',
            'kategoriId',
            'lokasiId',
            'totalAset',
            'pemeliharaanHariIni',
            'selesaiBulanIni',
            'biayaBulanIni'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->normalizeBiayaInput($request);

        $validated = $request->validate([
            'aset_id' => ['required', 'exists:aset,id'],
            'tanggal_maintenance' => ['required', 'date'],
            'jenis_maintenance' => ['required', 'in:rutin,perbaikan_kerusakan'],
            'deskripsi_kendala' => ['required', 'string'],
            'tindakan_perbaikan' => ['nullable', 'string'],
            'nama_teknisi' => ['nullable', 'string', 'max:100'],
            'biaya_maintenance' => ['nullable', 'numeric', 'min:0'],
            'status_pekerjaan' => ['required', 'in:dijadwalkan,dalam_proses,selesai'],
            'jadwal_berikutnya' => ['nullable', 'date', 'after_or_equal:today', 'after_or_equal:tanggal_maintenance'],
        ], [
            'jadwal_berikutnya.after_or_equal' => 'Jadwal berikutnya tidak boleh menggunakan tanggal yang sudah terlewat atau sebelum tanggal pemeliharaan.',
        ]);

        $validated['biaya_maintenance'] = $validated['biaya_maintenance'] ?? 0;

        DB::transaction(function () use ($validated) {
            if ($validated['status_pekerjaan'] === 'selesai') {
                $validated['tanggal_selesai'] = now()->toDateString();
            }

            Maintenance::create($validated);

            if ($validated['status_pekerjaan'] === 'dalam_proses') {
                Aset::where('id', $validated['aset_id'])->update(['status' => 'dalam_perbaikan']);
            }
        });

        return back()->with('success', 'Catatan pemeliharaan berhasil disimpan.');
    }

    public function updateStatus(Request $request, Maintenance $maintenance): RedirectResponse
    {
        $hasBiayaField = $request->exists('biaya_maintenance');
        $this->normalizeBiayaInput($request);

        $validated = $request->validate([
            'status_pekerjaan' => ['required', 'in:dijadwalkan,dalam_proses,selesai'],
            'tindakan_perbaikan' => ['nullable', 'string'],
            'biaya_maintenance' => ['nullable', 'numeric', 'min:0'],
            'kondisi_aset' => ['nullable', 'in:baik,cukup,rusak'],
        ]);

        $biaya = $hasBiayaField
            ? ($validated['biaya_maintenance'] ?? 0)
            : $maintenance->biaya_maintenance;

        DB::transaction(function () use ($maintenance, $validated, $biaya) {
            $maintenance->update([
                'status_pekerjaan' => $validated['status_pekerjaan'],
                'tindakan_perbaikan' => $validated['tindakan_perbaikan'] ?? $maintenance->tindakan_perbaikan,
                'biaya_maintenance' => $biaya,
                'tanggal_selesai' => $validated['status_pekerjaan'] === 'selesai' ? now()->toDateString() : null,
            ]);

            if ($validated['status_pekerjaan'] === 'selesai') {
                $maintenance->aset()->update([
                    'status' => 'aktif',
                    'kondisi' => $validated['kondisi_aset'] ?? $maintenance->aset->kondisi,
                ]);
            } elseif ($validated['status_pekerjaan'] === 'dalam_proses') {
                $maintenance->aset()->update(['status' => 'dalam_perbaikan']);
            }
        });

        return back()->with('success', 'Status pemeliharaan berhasil diperbarui.');
    }

    private function normalizeBiayaInput(Request $request): void
    {
        if (! $request->exists('biaya_maintenance')) {
            return;
        }

        $cleaned = str_replace(['.', ' '], '', trim((string) $request->input('biaya_maintenance')));
        $request->merge([
            'biaya_maintenance' => $cleaned === '' ? null : $cleaned,
        ]);
    }
}
