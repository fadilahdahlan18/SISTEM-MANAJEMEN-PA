<?php

namespace Tests\Feature;

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\LokasiAset;
use App\Models\Maintenance;
use App\Models\Pemasok;
use App\Models\Pembelian;
use App\Models\Pengadaan;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DashboardManajemenTest extends TestCase
{
    use RefreshDatabase;

    public function test_manajemen_can_view_dashboard_with_seeded_statistics(): void
    {
        $this->seed(DatabaseSeeder::class);

        $manajemen = User::where('email', 'manajemen@initsolusi.id')->firstOrFail();

        $response = $this->actingAs($manajemen)->get('/dashboard');

        $response->assertStatus(200)
            ->assertSee('Dashboard Manajemen')
            ->assertSee('Ringkasan aset, kondisi, pemeliharaan, dan pengadaan kantor.')
            ->assertSee('TOTAL ASET')
            ->assertSee('58')
            ->assertSee('52')
            ->assertSee('36 (62%)')
            ->assertSee('15 (26%)')
            ->assertSee('7 (12%)')
            ->assertSee('Laptop Dell Inspiron 14')
            ->assertSee('Monitor LG 24MK430')
            ->assertSee('Keyboard Logitech K120')
            ->assertSee('Mouse Logitech B100')
            ->assertSee('Kursi Kantor Ergotec B61');
    }

    public function test_karyawan_is_blocked_from_manajemen_dashboard_and_financial_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $karyawan = User::where('email', 'karyawan@initsolusi.id')->firstOrFail();
        $aset = Aset::firstOrFail();

        $this->actingAs($karyawan)
            ->get('/dashboard')
            ->assertRedirect('/karyawan/dashboard');

        $this->actingAs($karyawan)
            ->get(route('aset.show', $aset))
            ->assertStatus(200)
            ->assertSee($aset->nama_aset)
            ->assertDontSee('Harga Perolehan')
            ->assertDontSee('Riwayat Pemeliharaan');
    }

    public function test_manajemen_can_create_asset_with_auto_generated_code(): void
    {
        $this->seed(DatabaseSeeder::class);
        Storage::fake('public');

        $manajemen = User::where('email', 'manajemen@initsolusi.id')->firstOrFail();
        $kategori = KategoriAset::firstOrFail();
        $lokasi = LokasiAset::firstOrFail();

        $response = $this->actingAs($manajemen)->post(route('aset.store'), [
            'nama_aset' => 'MacBook Pro M3',
            'nomor_seri' => 'MBP-2026-XYZ',
            'kategori_id' => $kategori->id,
            'lokasi_id' => $lokasi->id,
            'tanggal_perolehan' => '2026-11-25',
            'harga_perolehan' => 25000000,
            'kondisi' => 'baik',
            'status' => 'aktif',
        ]);

        $aset = Aset::where('nama_aset', 'MacBook Pro M3')->first();
        $this->assertNotNull($aset);
        $this->assertStringStartsWith("INIT-{$kategori->kode_kategori}-2026-", $aset->kode_aset);
        $response->assertRedirect(route('aset.show', $aset));
    }

    public function test_manajemen_can_manage_karyawan_profiles(): void
    {
        $this->seed(DatabaseSeeder::class);

        $manajemen = User::where('email', 'manajemen@initsolusi.id')->firstOrFail();

        $this->actingAs($manajemen)
            ->get(route('profile.edit'))
            ->assertStatus(200)
            ->assertSee('Profil Karyawan')
            ->assertSee('Budi Santoso')
            ->assertSee('Siti Rahmawati');

        $this->actingAs($manajemen)
            ->post(route('users.store'), [
                'name' => 'Rina Kusuma',
                'email' => 'rina@initsolusi.id',
                'phone' => '081233344455',
                'jabatan' => 'QA Engineer',
                'role' => 'karyawan',
                'password' => 'secret123',
                'password_confirmation' => 'secret123',
            ])
            ->assertRedirect(route('profile.edit'));

        $rina = User::where('email', 'rina@initsolusi.id')->firstOrFail();
        $this->assertSame('QA Engineer', $rina->jabatan);

        $this->actingAs($manajemen)
            ->put(route('users.update', $rina), [
                'name' => 'Rina Kusuma Putri',
                'email' => 'rina@initsolusi.id',
                'phone' => '081233344455',
                'jabatan' => 'Senior QA',
                'role' => 'karyawan',
            ])
            ->assertRedirect(route('profile.edit'));

        $this->assertSame('Senior QA', $rina->fresh()->jabatan);

        $this->actingAs($manajemen)
            ->delete(route('users.destroy', $rina))
            ->assertRedirect(route('profile.edit'));

        $this->assertNull(User::find($rina->id));
    }

    public function test_karyawan_cannot_access_user_management_endpoints(): void
    {
        $this->seed(DatabaseSeeder::class);

        $karyawan = User::where('email', 'karyawan@initsolusi.id')->firstOrFail();

        $this->actingAs($karyawan)
            ->get(route('profile.edit'))
            ->assertStatus(200)
            ->assertDontSee('Tambah Akun Karyawan');

        $this->actingAs($karyawan)
            ->post(route('users.store'), [
                'name' => 'Unauthorized User',
                'email' => 'unauth@initsolusi.id',
                'role' => 'manajemen',
                'password' => 'secret123',
                'password_confirmation' => 'secret123',
            ])
            ->assertRedirect(route('karyawan.dashboard'));
    }

    public function test_manajemen_can_view_and_filter_daftar_aset(): void
    {
        $this->seed(DatabaseSeeder::class);

        $manajemen = User::where('email', 'manajemen@initsolusi.id')->firstOrFail();

        $this->actingAs($manajemen)
            ->get(route('aset.index'))
            ->assertStatus(200)
            ->assertSee('Daftar Aset')
            ->assertSee('Kelola dan pantau seluruh data aset kantor.')
            ->assertSee('Aset Elektronik')
            ->assertSee('Aset Furniture')
            ->assertSee('Aset Lainnya')
            ->assertSee('Tanggal Diterima')
            ->assertSee('Menampilkan');

        $this->actingAs($manajemen)
            ->get(route('aset.index', ['search' => 'Ruang Server', 'group' => 'lainnya']))
            ->assertStatus(200)
            ->assertSee('MikroTik');

        // Typing category or condition in search bar matches dynamically
        $this->actingAs($manajemen)
            ->get(route('aset.index', ['search' => 'Monitor', 'partial' => 1]))
            ->assertStatus(200)
            ->assertSee('Monitor LG 24MK430')
            ->assertDontSee('<!DOCTYPE html>');

        $this->actingAs($manajemen)
            ->get(route('aset.index', ['search' => 'cukup', 'partial' => 1]))
            ->assertStatus(200)
            ->assertSee('Cukup')
            ->assertDontSee('partial=1');
    }

    public function test_manajemen_can_use_tambah_aset_form_with_multiple_users_and_shared_option(): void
    {
        $this->seed(DatabaseSeeder::class);
        Storage::fake('public');

        $manajemen = User::where('email', 'manajemen@initsolusi.id')->firstOrFail();
        $karyawan1 = User::where('email', 'karyawan@initsolusi.id')->firstOrFail();
        $karyawan2 = User::where('email', 'siti@initsolusi.id')->firstOrFail();
        $kategori = KategoriAset::firstOrFail();
        $lokasi = LokasiAset::firstOrFail();

        $this->actingAs($manajemen)
            ->get(route('aset.create'))
            ->assertStatus(200)
            ->assertSee('Tambah Aset')
            ->assertSee('Meja (MJA)')
            ->assertSee('JPG, PNG, WEBP, PDF')
            ->assertSee('harga_perolehan_display')
            ->assertSee('Informasi Utama')
            ->assertSee('Detail Aset')
            ->assertSee('Pengguna / Penanggung Jawab Aset')
            ->assertSee('Aset digunakan bersama oleh seluruh karyawan')
            ->assertSee('Foto Aset / Dokumen (Opsional)');

        $this->actingAs($manajemen)
            ->post(route('aset.store'), [
                'nama_aset' => 'Laptop Lenovo ThinkPad X1',
                'merek' => 'Lenovo',
                'model_tipe' => 'ThinkPad X1 Carbon',
                'nomor_seri' => 'SN-X1-9988',
                'kategori_id' => $kategori->id,
                'lokasi_id' => $lokasi->id,
                'tanggal_perolehan' => '2026-11-26',
                'harga_perolehan' => '22.000.000',
                'kondisi' => 'baik',
                'status' => 'aktif',
                'pengguna_ids' => [$karyawan1->id, $karyawan2->id],
                'spesifikasi' => 'Core i7, 16GB RAM',
                'foto_aset' => UploadedFile::fake()->create('nota-x1.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect();

        $aset = Aset::where('nama_aset', 'Laptop Lenovo ThinkPad X1')->firstOrFail();
        $this->assertSame('22000000.00', (string) $aset->harga_perolehan);
        $this->assertSame('Lenovo', $aset->merek);
        $this->assertSame('ThinkPad X1 Carbon', $aset->model_tipe);
        $this->assertFalse($aset->aset_bersama);
        $this->assertCount(2, $aset->pengguna);
        $this->assertNotNull($aset->foto_aset_path);
        Storage::disk('public')->assertExists($aset->foto_aset_path);

        $this->actingAs($manajemen)
            ->post(route('aset.store'), [
                'nama_aset' => 'Meja Rapat Besar',
                'merek' => 'Informa',
                'kategori_id' => $kategori->id,
                'lokasi_id' => $lokasi->id,
                'tanggal_perolehan' => '2026-11-26',
                'harga_perolehan' => 4500000,
                'kondisi' => 'baik',
                'status' => 'aktif',
                'aset_bersama' => '1',
                'pengguna_ids' => [$karyawan1->id],
            ])
            ->assertRedirect();

        $meja = Aset::where('nama_aset', 'Meja Rapat Besar')->firstOrFail();
        $this->assertTrue($meja->aset_bersama);
        $this->assertNull($meja->penanggung_jawab_user_id);
        $this->assertCount(0, $meja->pengguna);
    }

    public function test_qr_code_is_auto_generated_on_create_and_available_on_qr_page(): void
    {
        $this->seed(DatabaseSeeder::class);
        Storage::fake('public');

        $manajemen = User::where('email', 'manajemen@initsolusi.id')->firstOrFail();
        $kategori = KategoriAset::firstOrFail();
        $lokasi = LokasiAset::firstOrFail();

        $this->actingAs($manajemen)->post(route('aset.store'), [
            'nama_aset' => 'Scanner Dokumen Fujitsu',
            'kategori_id' => $kategori->id,
            'lokasi_id' => $lokasi->id,
            'tanggal_perolehan' => '2026-11-26',
            'harga_perolehan' => 5500000,
            'kondisi' => 'baik',
            'status' => 'aktif',
        ])->assertRedirect();

        $aset = Aset::where('nama_aset', 'Scanner Dokumen Fujitsu')->firstOrFail();
        $this->assertNotNull($aset->qr_code_path);
        Storage::disk('public')->assertExists($aset->qr_code_path);
        $this->assertStringContainsString('<svg', Storage::disk('public')->get($aset->qr_code_path));

        $this->actingAs($manajemen)
            ->get(route('qr.index'))
            ->assertStatus(200)
            ->assertSee('QR Code Aset')
            ->assertSee('TOTAL QR CODE')
            ->assertSee('PRATINJAU QR CODE')
            ->assertSee('INFORMASI AKSES')
            ->assertSee('Scanner Dokumen Fujitsu')
            ->assertSee($aset->kode_aset)
            ->assertSee('data:image/svg+xml;base64,');

        $this->actingAs($manajemen)
            ->get(route('aset.show', $aset))
            ->assertStatus(200)
            ->assertSee('Foto / Dokumen Aset')
            ->assertDontSee('Identitas QR Aset')
            ->assertDontSee('Arsipkan');

        // Verify .webp upload works and previews on detail page
        $this->actingAs($manajemen)
            ->post(route('aset.store'), [
                'nama_aset' => 'Meja Kerja Minimalis',
                'merek' => 'IKEA',
                'model_tipe' => 'TROTTEN',
                'kategori_id' => $kategori->id,
                'lokasi_id' => $lokasi->id,
                'tanggal_perolehan' => '2026-11-27',
                'harga_perolehan' => '1.800.000',
                'kondisi' => 'baik',
                'status' => 'aktif',
                'foto_aset' => UploadedFile::fake()->image('meja.webp'),
            ])
            ->assertRedirect();

        $mejaWebp = Aset::where('nama_aset', 'Meja Kerja Minimalis')->firstOrFail();
        $this->assertStringEndsWith('.webp', (string) $mejaWebp->foto_aset_path);
        Storage::disk('public')->assertExists($mejaWebp->foto_aset_path);

        $this->actingAs($manajemen)
            ->get(route('aset.show', $mejaWebp))
            ->assertStatus(200)
            ->assertSee('IKEA')
            ->assertSee('TROTTEN')
            ->assertSee(basename($mejaWebp->foto_aset_path))
            ->assertDontSee('Identitas QR Aset');

        $this->actingAs($manajemen)
            ->get(route('qr.label', $aset))
            ->assertStatus(200)
            ->assertSee('data:image/svg+xml;base64,');

        $this->actingAs($manajemen)
            ->get(route('qr.download', ['aset' => $aset, 'inline' => 1]))
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'image/svg+xml')
            ->assertSee('<svg', false);

        $this->actingAs($manajemen)
            ->get(route('qr.index', ['search' => 'Scanner Dokumen', 'partial' => 1]))
            ->assertStatus(200)
            ->assertSee('Scanner Dokumen Fujitsu')
            ->assertDontSee('<!DOCTYPE html>');

        $this->actingAs($manajemen)
            ->get(route('qr.download', $aset))
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'image/svg+xml');

        // Camera QR scanner lookup by asset URL and by kode_aset
        $this->actingAs($manajemen)
            ->get(route('qr.index'))
            ->assertSee('Pindai QR Code')
            ->assertSee('qr-scanner-modal');

        $this->actingAs($manajemen)
            ->getJson(route('qr.lookup', ['q' => "http://127.0.0.1:8000/aset/{$aset->id}"]))
            ->assertStatus(200)
            ->assertJson([
                'found' => true,
                'redirect_url' => route('aset.show', $aset),
                'aset' => [
                    'kode_aset' => $aset->kode_aset,
                    'nama_aset' => 'Scanner Dokumen Fujitsu',
                ],
            ]);

        $this->actingAs($manajemen)
            ->getJson(route('qr.lookup', ['q' => $aset->kode_aset]))
            ->assertStatus(200)
            ->assertJson([
                'found' => true,
                'aset' => ['id' => $aset->id],
            ]);

        $this->actingAs($manajemen)
            ->getJson(route('qr.lookup', ['q' => 'KODE-TIDAK-ADA']))
            ->assertStatus(404)
            ->assertJson(['found' => false]);
    }

    public function test_manajemen_can_view_riwayat_aset_summary_and_karyawan_is_blocked(): void
    {
        $this->seed(DatabaseSeeder::class);

        $manajemen = User::where('email', 'manajemen@initsolusi.id')->firstOrFail();
        $karyawan1 = User::where('email', 'karyawan@initsolusi.id')->firstOrFail();
        $karyawan2 = User::where('email', 'siti@initsolusi.id')->firstOrFail();
        $kategori = KategoriAset::firstOrFail();
        $lokasi = LokasiAset::firstOrFail();

        // Create shared asset + archived asset
        $this->actingAs($manajemen)->post(route('aset.store'), [
            'nama_aset' => 'Meja Rapat Riwayat',
            'kategori_id' => $kategori->id,
            'lokasi_id' => $lokasi->id,
            'tanggal_perolehan' => '2026-11-28',
            'harga_perolehan' => 3500000,
            'kondisi' => 'baik',
            'status' => 'aktif',
            'aset_bersama' => '1',
        ])->assertRedirect();

        $this->actingAs($manajemen)->post(route('aset.store'), [
            'nama_aset' => 'Laptop Lama Nonaktif',
            'kategori_id' => $kategori->id,
            'lokasi_id' => $lokasi->id,
            'tanggal_perolehan' => '2024-05-01',
            'harga_perolehan' => 9000000,
            'kondisi' => 'rusak',
            'status' => 'tidak_aktif',
            'pengguna_ids' => [$karyawan2->id],
        ])->assertRedirect();

        $this->actingAs($manajemen)->post(route('aset.store'), [
            'nama_aset' => 'Aset Salah Input Hapus',
            'kategori_id' => $kategori->id,
            'lokasi_id' => $lokasi->id,
            'tanggal_perolehan' => '2026-12-04',
            'harga_perolehan' => 100000,
            'kondisi' => 'baik',
            'status' => 'aktif',
        ])->assertRedirect();

        $deletedAsset = Aset::where('nama_aset', 'Aset Salah Input Hapus')->firstOrFail();
        $this->actingAs($manajemen)
            ->delete(route('aset.destroy', $deletedAsset))
            ->assertRedirect(route('aset.index'));
        $this->assertNull(Aset::withTrashed()->find($deletedAsset->id));

        // Follow redirect to consume flash message cleanly
        $this->actingAs($manajemen)
            ->get(route('aset.index'))
            ->assertSee('Aset Aset Salah Input Hapus berhasil dihapus.');

        // Sidebar link & page rendering (without Diarsipkan)
        $this->actingAs($manajemen)
            ->get(route('riwayat-aset.index'))
            ->assertStatus(200)
            ->assertSee('Riwayat Aset')
            ->assertSee('Total Semua Aset')
            ->assertSee('Digunakan Karyawan')
            ->assertSee('Fasilitas Bersama')
            ->assertSee('Tidak Digunakan')
            ->assertSee('Rangkuman Status Aset')
            ->assertSee('Rangkuman Kondisi Fisik')
            ->assertSee('Rangkuman Per Kategori')
            ->assertSee('Budi Santoso')
            ->assertSee('Siti Rahmawati')
            ->assertSee('Meja Rapat Riwayat')
            ->assertSee('Laptop Lama Nonaktif')
            ->assertDontSee('Aset Salah Input Hapus')
            ->assertDontSee('Diarsipkan');

        // Filter shared assets specifically
        $this->actingAs($manajemen)
            ->get(route('riwayat-aset.index', ['bagian' => 'penggunaan', 'pemegang' => 'shared']))
            ->assertStatus(200)
            ->assertSee('Meja Rapat Riwayat')
            ->assertSee('Fasilitas Bersama (Seluruh Karyawan)')
            ->assertDontSee('Laptop Lama Nonaktif');

        // Filter inactive / damaged section
        $this->actingAs($manajemen)
            ->get(route('riwayat-aset.index', ['bagian' => 'tidak_digunakan']))
            ->assertStatus(200)
            ->assertSee('Laptop Lama Nonaktif')
            ->assertSee('Tidak Aktif')
            ->assertDontSee('Diarsipkan');

        // Karyawan must be blocked
        $this->actingAs($karyawan1)
            ->get(route('riwayat-aset.index'))
            ->assertRedirect(route('karyawan.dashboard'));
    }

    public function test_unused_and_damaged_assets_have_configurable_retention_and_cleanup(): void
    {
        $this->seed(DatabaseSeeder::class);

        $manajemen = User::where('email', 'manajemen@initsolusi.id')->firstOrFail();
        $kategori = KategoriAset::firstOrFail();
        $lokasi = LokasiAset::firstOrFail();

        // 1. Expired inactive asset (> 1 year old)
        $expiredInactive = Aset::create([
            'kode_aset' => 'INIT-EXP-2024-0001',
            'nama_aset' => 'Printer Rusak Lama',
            'kategori_id' => $kategori->id,
            'lokasi_id' => $lokasi->id,
            'tanggal_perolehan' => '2024-01-01',
            'harga_perolehan' => 1500000,
            'kondisi' => 'rusak',
            'status' => 'tidak_aktif',
        ]);
        $expiredInactive->timestamps = false;
        $expiredInactive->updated_at = Carbon::now()->subMonths(14);
        $expiredInactive->save();

        // 2. Expired damaged asset still in active perbaikan (must NOT be auto-pruned)
        $damagedInRepair = Aset::create([
            'kode_aset' => 'INIT-REP-2024-0002',
            'nama_aset' => 'Laptop Sedang Servis Lama',
            'kategori_id' => $kategori->id,
            'lokasi_id' => $lokasi->id,
            'tanggal_perolehan' => '2024-01-01',
            'harga_perolehan' => 8000000,
            'kondisi' => 'rusak',
            'status' => 'dalam_perbaikan',
        ]);
        $damagedInRepair->timestamps = false;
        $damagedInRepair->updated_at = Carbon::now()->subMonths(14);
        $damagedInRepair->save();

        // 3. Recent inactive asset (only 1 month old, must be kept)
        $recentInactive = Aset::create([
            'kode_aset' => 'INIT-NEW-2026-0003',
            'nama_aset' => 'Monitor Nonaktif Baru',
            'kategori_id' => $kategori->id,
            'lokasi_id' => $lokasi->id,
            'tanggal_perolehan' => '2026-10-01',
            'harga_perolehan' => 2200000,
            'kondisi' => 'rusak',
            'status' => 'tidak_aktif',
        ]);
        $recentInactive->timestamps = false;
        $recentInactive->updated_at = Carbon::now()->subMonth();
        $recentInactive->save();

        // Default retention is 1 Tahun (12 Bulan)
        $this->actingAs($manajemen)
            ->get(route('riwayat-aset.index', ['bagian' => 'tidak_digunakan']))
            ->assertStatus(200)
            ->assertSee('Batas Simpan: 1 Tahun (12 Bulan)')
            ->assertSee('Printer Rusak Lama')
            ->assertSee('Lewat batas')
            ->assertSee('Laptop Sedang Servis Lama')
            ->assertSee('Sedang Diperbaiki')
            ->assertSee('Monitor Nonaktif Baru')
            ->assertDontSee('Diarsipkan')
            ->assertSee('Bersihkan Lewat Batas (1)');

        // Filter lewat_batas isolates expired asset
        $this->actingAs($manajemen)
            ->get(route('riwayat-aset.index', ['bagian' => 'tidak_digunakan', 'retensi_filter' => 'lewat_batas']))
            ->assertStatus(200)
            ->assertSee('Printer Rusak Lama')
            ->assertDontSee('Monitor Nonaktif Baru');

        // Run cleanup: prunes Printer Rusak Lama, preserves Monitor Nonaktif Baru and Laptop Sedang Servis Lama
        $this->actingAs($manajemen)
            ->post(route('riwayat-aset.cleanup'))
            ->assertRedirect(route('riwayat-aset.index', ['bagian' => 'tidak_digunakan']));

        $this->assertNull(Aset::withTrashed()->find($expiredInactive->id));
        $this->assertNotNull(Aset::find($recentInactive->id));
        $this->assertNotNull(Aset::find($damagedInRepair->id));

        // Update retention period to 6 Bulan via controller and check Settings page
        $this->actingAs($manajemen)
            ->patch(route('riwayat-aset.retensi'), ['retensi_bulan' => 6])
            ->assertRedirect();

        $this->actingAs($manajemen)
            ->get(route('settings.index'))
            ->assertStatus(200)
            ->assertSee('Jangka Waktu Simpan Aset Tidak Digunakan')
            ->assertSee('6 Bulan');
    }

    public function test_karyawan_portal_has_mockup_dashboard_five_sidebar_menus_and_service_submissions(): void
    {
        $this->seed(DatabaseSeeder::class);
        Storage::fake('public');

        $manajemen = User::where('email', 'manajemen@initsolusi.id')->firstOrFail();
        $karyawan = User::where('email', 'karyawan@initsolusi.id')->firstOrFail();
        $aset = Aset::assignedToUser($karyawan->id)->orderByDesc('updated_at')->orderByDesc('id')->firstOrFail();

        // 1. Dashboard Karyawan + 5 sidebar items matching user spec
        $this->actingAs($karyawan)
            ->get(route('karyawan.dashboard'))
            ->assertStatus(200)
            ->assertSee('Dashboard Karyawan')
            ->assertSee('Selamat datang kembali!')
            ->assertSee('Ringkasan Aset Saya')
            ->assertSee('Aset yang Saya Gunakan')
            ->assertSee('Detail Aset')
            ->assertSee('Informasi keuangan, harga, faktur, dan biaya perawatan tidak tersedia.')
            ->assertSee('Data Aset')
            ->assertSee('Scan QR')
            ->assertSee('Pengajuan layanan')
            ->assertSee('Profil')
            ->assertDontSee('Harga Perolehan');

        // 2. Data Aset page (mine, shared, all scopes)
        $this->actingAs($karyawan)
            ->get(route('karyawan.aset.index', ['scope' => 'mine']))
            ->assertStatus(200)
            ->assertSee($aset->nama_aset)
            ->assertDontSee('Tambah Aset');

        // 3. Scan QR page
        $this->actingAs($karyawan)
            ->get(route('karyawan.scan'))
            ->assertStatus(200)
            ->assertSee('Scan QR Code Aset')
            ->assertSee('Pindai dari Gambar QR');

        // 4. Pengajuan layanan: damage report -> feeds Maintenance for Manajemen
        $this->actingAs($karyawan)
            ->post(route('karyawan.layanan.kerusakan.store'), [
                'aset_id' => $aset->id,
                'deskripsi_kendala' => 'Layar berkedip saat baterai lemah',
                'foto_bukti' => UploadedFile::fake()->image('kendala.webp'),
            ])
            ->assertRedirect(route('karyawan.layanan.index', ['tab' => 'kerusakan']));

        $mt = Maintenance::where('pelapor_user_id', $karyawan->id)
            ->where('aset_id', $aset->id)
            ->firstOrFail();
        $this->assertSame('perbaikan_kerusakan', $mt->jenis_maintenance);
        $this->assertSame('dijadwalkan', $mt->status_pekerjaan);
        $this->assertNotNull($mt->foto_bukti_path);
        Storage::disk('public')->assertExists($mt->foto_bukti_path);

        $this->actingAs($karyawan)
            ->get(route('karyawan.layanan.index', ['tab' => 'kerusakan']))
            ->assertStatus(200)
            ->assertSee('Layar berkedip saat baterai lemah');

        $this->actingAs($manajemen)
            ->get(route('maintenance.index'))
            ->assertStatus(200)
            ->assertSee('Layar berkedip saat baterai lemah');

        // 5. Pengajuan layanan: asset request -> feeds Pengadaan for Manajemen
        $this->actingAs($karyawan)
            ->post(route('karyawan.layanan.permintaan.store'), [
                'judul_kegiatan' => 'Permintaan Mouse Wireless Kerja',
                'nama_barang' => 'Mouse Logitech MX',
                'jumlah_unit' => 1,
                'spesifikasi' => 'Mouse lama scroll wheel rusak',
            ])
            ->assertRedirect(route('karyawan.layanan.index', ['tab' => 'permintaan']));

        $pg = Pengadaan::where('user_id', $karyawan->id)
            ->where('judul_kegiatan', 'Permintaan Mouse Wireless Kerja')
            ->firstOrFail();
        $this->assertSame('diajukan', $pg->status_pengadaan);

        $this->actingAs($karyawan)
            ->get(route('karyawan.layanan.index', ['tab' => 'permintaan']))
            ->assertStatus(200)
            ->assertSee('Permintaan Mouse Wireless Kerja')
            ->assertSee('Mouse Logitech MX');

        $this->actingAs($manajemen)
            ->get(route('pengadaan.index'))
            ->assertStatus(200)
            ->assertSee('Permintaan Mouse Wireless Kerja');
    }

    public function test_manajemen_pemeliharaan_page_matches_redesigned_layout_and_filters(): void
    {
        $this->seed(DatabaseSeeder::class);

        $manajemen = User::where('email', 'manajemen@initsolusi.id')->firstOrFail();
        $aset = Aset::with(['kategori', 'lokasi'])->firstOrFail();

        $this->actingAs($manajemen)
            ->get(route('maintenance.index'))
            ->assertStatus(200)
            ->assertSee('Pemeliharaan Aset')
            ->assertSee('TOTAL ASET')
            ->assertSee('PEMELIHARAAN HARI INI')
            ->assertSee('SELESAI BULAN INI')
            ->assertSee('BIAYA BULAN INI')
            ->assertSee('Riwayat Pemeliharaan')
            ->assertSee('Pemeliharaan Berikutnya')
            ->assertSee('Detail Pemeliharaan')
            ->assertSee('ID Pemeliharaan')
            ->assertSee('Catat Pemeliharaan');

        $this->actingAs($manajemen)
            ->post(route('maintenance.store'), [
                'aset_id' => $aset->id,
                'tanggal_maintenance' => '2026-12-04',
                'jenis_maintenance' => 'rutin',
                'deskripsi_kendala' => 'Servis berkala filter pendingin',
                'nama_teknisi' => 'Rudi Hartono',
                'biaya_maintenance' => 750000,
                'status_pekerjaan' => 'dalam_proses',
                'jadwal_berikutnya' => '2027-03-04',
            ])
            ->assertRedirect();

        $mt = Maintenance::where('deskripsi_kendala', 'Servis berkala filter pendingin')->firstOrFail();

        $this->actingAs($manajemen)
            ->get(route('maintenance.index', [
                'periode' => '2026-12',
                'status' => 'dalam_proses',
                'kategori_id' => $aset->kategori_id,
                'lokasi_id' => $aset->lokasi_id,
            ]))
            ->assertStatus(200)
            ->assertSee($aset->nama_aset)
            ->assertSee('Rudi Hartono')
            ->assertSee('Rp 750.000');

        $this->actingAs($manajemen)
            ->patch(route('maintenance.update-status', $mt), [
                'status_pekerjaan' => 'selesai',
                'tindakan_perbaikan' => 'Filter sudah diganti bersih',
                'biaya_maintenance' => 800000,
            ])
            ->assertRedirect();

        $this->assertSame('selesai', $mt->fresh()->status_pekerjaan);
        $this->assertEquals(800000, (float) $mt->fresh()->biaya_maintenance);

        // Optional cost (blank) defaults cleanly to 0 & dotted nominal parses cleanly
        $this->actingAs($manajemen)
            ->post(route('maintenance.store'), [
                'aset_id' => $aset->id,
                'tanggal_maintenance' => '2026-12-04',
                'jenis_maintenance' => 'rutin',
                'deskripsi_kendala' => 'Pembersihan kipas internal tanpa biaya',
                'nama_teknisi' => 'karyawan',
                'biaya_maintenance' => '',
                'status_pekerjaan' => 'dalam_proses',
            ])
            ->assertRedirect();

        $mtFree = Maintenance::where('deskripsi_kendala', 'Pembersihan kipas internal tanpa biaya')->firstOrFail();
        $this->assertEquals(0, (float) $mtFree->biaya_maintenance);

        $this->actingAs($manajemen)
            ->patch(route('maintenance.update-status', $mtFree), [
                'status_pekerjaan' => 'selesai',
                'biaya_maintenance' => '1.250.000',
            ])
            ->assertRedirect();

        $this->assertEquals(1250000, (float) $mtFree->fresh()->biaya_maintenance);

        // Past dates for jadwal_berikutnya must be rejected & date picker carries today min attribute
        $this->actingAs($manajemen)
            ->get(route('maintenance.index'))
            ->assertSee('min="' . date('Y-m-d') . '"', false);

        $this->actingAs($manajemen)
            ->post(route('maintenance.store'), [
                'aset_id' => $aset->id,
                'tanggal_maintenance' => Carbon::today()->toDateString(),
                'jenis_maintenance' => 'rutin',
                'deskripsi_kendala' => 'Jadwal salah ke masa lalu',
                'status_pekerjaan' => 'dijadwalkan',
                'jadwal_berikutnya' => Carbon::yesterday()->toDateString(),
            ])
            ->assertSessionHasErrors('jadwal_berikutnya');

        $this->assertNull(Maintenance::where('deskripsi_kendala', 'Jadwal salah ke masa lalu')->first());
    }

    public function test_manajemen_pengadaan_page_matches_redesigned_layout_and_filters(): void
    {
        $this->seed(DatabaseSeeder::class);

        $manajemen = User::where('email', 'manajemen@initsolusi.id')->firstOrFail();
        $kategori = KategoriAset::firstOrFail();
        $pemasok = Pemasok::firstOrFail();

        $this->actingAs($manajemen)
            ->get(route('pengadaan.index'))
            ->assertStatus(200)
            ->assertSee('Pengadaan')
            ->assertSee('Total Permintaan')
            ->assertSee('Dalam Proses')
            ->assertSee('Selesai')
            ->assertSee('Dibatalkan')
            ->assertDontSee('Diajukan')
            ->assertDontSee('Disetujui')
            ->assertSee('Cari Permintaan')
            ->assertSee('Detail Permintaan Terpilih')
            ->assertSee('Nama Barang')
            ->assertSee('Merek')
            ->assertSee('Jumlah')
            ->assertSee('Deskripsi Kebutuhan')
            ->assertSee('Estimasi Anggaran')
            ->assertSee('Vendor')
            ->assertSee('open-edit-pg-modal')
            ->assertSee('Buat Pengadaan');

        $this->actingAs($manajemen)
            ->post(route('pengadaan.store'), [
                'judul_kegiatan' => 'Pengadaan laptop untuk tim operasional IT',
                'tanggal_pengadaan' => '2026-12-07',
                'status_pengadaan' => 'dalam_pembelian',
                'kategori_id' => $kategori->id,
                'pemasok_id' => $pemasok->id,
                'prioritas' => 'tinggi',
                'nama_barang' => 'Laptop ThinkPad E14',
                'merek' => 'Lenovo',
                'jumlah_unit' => 3,
                'estimasi_harga_satuan' => '15.000.000',
            ])
            ->assertRedirect();

        $pg = Pengadaan::where('judul_kegiatan', 'Pengadaan laptop untuk tim operasional IT')->firstOrFail();
        $originalNomor = $pg->nomor_pengadaan;

        $this->actingAs($manajemen)
            ->get(route('pengadaan.index', [
                'search' => 'Lenovo',
                'status' => 'dalam_pembelian',
                'kategori_id' => $kategori->id,
                'dari' => '2026-12-01',
                'sampai' => '2026-12-31',
            ]))
            ->assertStatus(200)
            ->assertSee($pg->nomor_pengadaan)
            ->assertSee($kategori->nama_kategori)
            ->assertSee($pemasok->nama_pemasok)
            ->assertSee('Laptop ThinkPad E14')
            ->assertSee('Lenovo')
            ->assertSee('3 unit')
            ->assertSee('Tinggi')
            ->assertSee('Rp 45.000.000');

        $this->actingAs($manajemen)
            ->put(route('pengadaan.update', $pg), [
                'judul_kegiatan' => 'Pengadaan laptop tim developer backend',
                'tanggal_pengadaan' => '2026-12-08',
                'status_pengadaan' => 'dalam_pembelian',
                'kategori_id' => $kategori->id,
                'pemasok_id' => $pemasok->id,
                'prioritas' => 'mendesak',
                'nama_barang' => 'Laptop ZenBook Pro',
                'merek' => 'ASUS',
                'jumlah_unit' => 2,
                'estimasi_harga_satuan' => '17.000.000',
                'keterangan' => 'Urgent onboarding developer baru',
            ])
            ->assertRedirect()
            ->assertSessionHas('selected_pengadaan_id', $pg->id);

        $pg->refresh();
        $detail = $pg->details()->firstOrFail();
        $this->assertSame($originalNomor, $pg->nomor_pengadaan);
        $this->assertSame('Pengadaan laptop tim developer backend', $pg->judul_kegiatan);
        $this->assertSame('mendesak', $pg->prioritas);
        $this->assertSame('Laptop ZenBook Pro', $detail->nama_barang);
        $this->assertSame('ASUS', $detail->merek);
        $this->assertSame(2, $detail->jumlah_unit);
        $this->assertSame('34000000.00', $detail->subtotal_estimasi);

        $this->actingAs($manajemen)
            ->get(route('pengadaan.index', ['selected' => $pg->id]))
            ->assertStatus(200)
            ->assertSee('Laptop ZenBook Pro')
            ->assertSee('ASUS')
            ->assertSee('2 unit')
            ->assertSee('Mendesak')
            ->assertSee('Rp 34.000.000');

        $karyawan = User::where('email', 'karyawan@initsolusi.id')->firstOrFail();
        $this->actingAs($karyawan)
            ->put(route('pengadaan.update', $pg), [
                'judul_kegiatan' => 'Tidak diizinkan',
                'tanggal_pengadaan' => '2026-12-08',
                'status_pengadaan' => 'dalam_pembelian',
                'nama_barang' => 'Monitor',
                'jumlah_unit' => 1,
            ])
            ->assertRedirect('/karyawan/dashboard');

        $this->assertSame('Laptop ZenBook Pro', $pg->details()->firstOrFail()->nama_barang);

        $this->actingAs($manajemen)
            ->patch(route('pengadaan.update-status', $pg), [
                'status_pengadaan' => 'selesai',
                'prioritas' => 'normal',
                'pemasok_id' => $pemasok->id,
            ])
            ->assertRedirect();

        $this->assertSame('selesai', $pg->fresh()->status_pengadaan);
        $this->assertSame('normal', $pg->fresh()->prioritas);

        $this->actingAs($manajemen)
            ->patch(route('pengadaan.update-status', $pg), [
                'status_pengadaan' => 'dibatalkan',
            ])
            ->assertRedirect();

        $this->assertSame('dibatalkan', $pg->fresh()->status_pengadaan);
    }

    public function test_manajemen_pembelian_page_matches_redesigned_layout_and_crud(): void
    {
        $this->seed(DatabaseSeeder::class);
        Storage::fake('public');

        $manajemen = User::where('email', 'manajemen@initsolusi.id')->firstOrFail();
        $pemasok = Pemasok::firstOrFail();

        $this->actingAs($manajemen)
            ->get(route('pembelian.index'))
            ->assertStatus(200)
            ->assertSee('Pembelian')
            ->assertSee('Tambah Pembelian')
            ->assertSee('Total Transaksi')
            ->assertSee('Total Nilai Pembelian')
            ->assertSee('Sedang Diproses')
            ->assertDontSee('Menunggu Verifikasi')
            ->assertSee('Pembelian Bulan Ini')
            ->assertSee('Detail Pembelian')
            ->assertSee('Rincian Barang')
            ->assertSee('Bukti Barang / Nota')
            ->assertSee('pb-modal-subtotal')
            ->assertSee('pb-modal-total')
            ->assertSee('js-pb-row-subtotal');

        $this->actingAs($manajemen)
            ->post(route('pembelian.store'), [
                'pemasok_id' => $pemasok->id,
                'tanggal_pembelian' => '2026-12-07',
                'status' => 'diproses',
                'keterangan' => 'Pembelian perangkat kerja baru',
                'bukti_transaksi' => UploadedFile::fake()->create('nota-pb.pdf', 120, 'application/pdf'),
                'items' => [
                    [
                        'nama_barang' => 'Laptop Dell Latitude 3440',
                        'merek' => 'Dell',
                        'jumlah_unit' => 2,
                        'harga_satuan' => '6.000.000',
                    ],
                    [
                        'nama_barang' => 'Mouse Logitech B100',
                        'merek' => 'Logitech',
                        'jumlah_unit' => 2,
                        'harga_satuan' => '150.000',
                    ],
                ],
            ])
            ->assertRedirect();

        $pb = Pembelian::where('keterangan', 'Pembelian perangkat kerja baru')->firstOrFail();
        $this->assertSame('diproses', $pb->status);
        $this->assertNull($pb->aset_synced_at);
        $this->assertSame(0, Aset::where('pembelian_id', $pb->id)->count());
        $this->assertEquals(12300000, (float) $pb->total_nilai_pembelian);
        $this->assertCount(2, $pb->details);
        $this->assertSame('Dell', $pb->details->first()->merek);
        $this->assertEquals(6000000, (float) $pb->details->first()->harga_satuan);
        $this->assertEquals(12000000, (float) $pb->details->first()->subtotal);
        $this->assertEquals(150000, (float) $pb->details->last()->harga_satuan);
        $this->assertEquals(300000, (float) $pb->details->last()->subtotal);
        Storage::disk('public')->assertExists($pb->bukti_transaksi_path);

        $this->actingAs($manajemen)
            ->get(route('pembelian.index', [
                'search' => 'Logitech',
                'pemasok_id' => $pemasok->id,
                'status' => 'diproses',
                'periode' => '2026-12',
            ]))
            ->assertStatus(200)
            ->assertSee($pb->nomor_pembelian)
            ->assertSee('Rp 12.300.000')
            ->assertSee('Laptop Dell Latitude 3440')
            ->assertSee('Dell')
            ->assertSee('Mouse Logitech B100')
            ->assertSee('Logitech')
            ->assertSee(basename($pb->bukti_transaksi_path))
            ->assertSee('Preview')
            ->assertDontSee('Unduh Nota');

        $buktiResponse = $this->actingAs($manajemen)
            ->get(route('pembelian.bukti', $pb))
            ->assertStatus(200);
        $this->assertStringContainsString('inline', strtolower((string) $buktiResponse->headers->get('content-disposition')));
        $this->assertStringNotContainsString('attachment', strtolower((string) $buktiResponse->headers->get('content-disposition')));

        $this->actingAs($manajemen)
            ->put(route('pembelian.update', $pb), [
                'pemasok_id' => $pemasok->id,
                'tanggal_pembelian' => '2026-12-07',
                'status' => 'selesai',
                'items' => [
                    [
                        'nama_barang' => 'Laptop Dell Latitude 3440',
                        'merek' => 'Dell Enterprise',
                        'jumlah_unit' => 2,
                        'harga_satuan' => '6.250.000',
                    ],
                ],
            ])
            ->assertRedirect()
            ->assertSessionHas('selected_pembelian_id', $pb->id);

        $this->assertSame('selesai', $pb->fresh()->status);
        $this->assertNotNull($pb->fresh()->aset_synced_at);
        $this->assertEquals(12500000, (float) $pb->fresh()->total_nilai_pembelian);
        $this->assertSame('Dell Enterprise', $pb->fresh()->details()->firstOrFail()->merek);

        $syncedLaptops = Aset::where('pembelian_id', $pb->id)->orderBy('id')->get();
        $this->assertCount(2, $syncedLaptops);
        $this->assertSame('Laptop Dell Latitude 3440 #1', $syncedLaptops[0]->nama_aset);
        $this->assertSame('Dell Enterprise', $syncedLaptops[0]->merek);
        $this->assertEquals(6250000, (float) $syncedLaptops[0]->harga_perolehan);
        Storage::disk('public')->assertExists($syncedLaptops[0]->qr_code_path);

        // Mengedit ulang pembelian yang sudah selesai tidak membuat duplikat aset.
        $this->actingAs($manajemen)
            ->put(route('pembelian.update', $pb), [
                'pemasok_id' => $pemasok->id,
                'tanggal_pembelian' => '2026-12-07',
                'status' => 'selesai',
                'keterangan' => 'Catatan diperbarui tanpa duplikasi aset',
                'items' => [
                    [
                        'nama_barang' => 'Laptop Dell Latitude 3440',
                        'merek' => 'Dell Enterprise',
                        'jumlah_unit' => 2,
                        'harga_satuan' => '6.250.000',
                    ],
                ],
            ])
            ->assertRedirect();
        $this->assertCount(2, Aset::where('pembelian_id', $pb->id)->get());

        $this->actingAs($manajemen)
            ->get(route('pembelian.index', ['selected' => $pb->id]))
            ->assertStatus(200)
            ->assertSee('Dell Enterprise')
            ->assertSee('2 unit tercatat');

        $kategoriKursi = KategoriAset::where('nama_kategori', 'Kursi')->first() ?? KategoriAset::firstOrFail();
        $lokasiAset = LokasiAset::firstOrFail();

        $this->actingAs($manajemen)
            ->post(route('pembelian.store'), [
                'pemasok_id' => '',
                'tanggal_pembelian' => '2026-12-08',
                'status' => 'selesai',
                'aset_bersama' => '1',
                'keterangan' => 'Pembelian kursi dan meja tanpa vendor tetap',
                'items' => [
                    [
                        'nama_barang' => 'Kursi Kantor Lipat',
                        'merek' => 'Chitose',
                        'model_tipe' => 'Yamato Lipat MNN',
                        'nomor_seri' => 'SN-KRS-01, SN-KRS-02, SN-KRS-03, SN-KRS-04',
                        'kategori_id' => $kategoriKursi->id,
                        'lokasi_id' => $lokasiAset->id,
                        'jumlah_unit' => 4,
                        'harga_satuan' => '350.000',
                    ],
                ],
            ])
            ->assertRedirect();

        $pbTanpaPemasok = Pembelian::where('keterangan', 'Pembelian kursi dan meja tanpa vendor tetap')->firstOrFail();
        $this->assertNull($pbTanpaPemasok->pemasok_id);
        $this->assertTrue($pbTanpaPemasok->aset_bersama);
        $this->assertNotNull($pbTanpaPemasok->aset_synced_at);

        $syncedKursi = Aset::where('pembelian_id', $pbTanpaPemasok->id)->orderBy('id')->get();
        $this->assertCount(4, $syncedKursi);
        $this->assertSame($kategoriKursi->id, $syncedKursi->first()->kategori_id);
        $this->assertSame($lokasiAset->id, $syncedKursi->first()->lokasi_id);
        $this->assertSame('Yamato Lipat MNN', $syncedKursi->first()->model_tipe);
        $this->assertSame('SN-KRS-01', $syncedKursi->first()->nomor_seri);
        $this->assertSame('SN-KRS-04', $syncedKursi->last()->nomor_seri);
        $this->assertTrue($syncedKursi->first()->aset_bersama);
        $this->assertNull($syncedKursi->first()->penanggung_jawab_user_id);
        $this->assertEquals(350000, (float) $syncedKursi->first()->harga_perolehan);

        $this->actingAs($manajemen)
            ->get(route('aset.index', ['search' => 'Kursi Kantor Lipat']))
            ->assertStatus(200)
            ->assertSee('Kursi Kantor Lipat')
            ->assertSee('Tambah Aset');

        $this->actingAs($manajemen)
            ->get(route('pembelian.index', ['selected' => $pbTanpaPemasok->id]))
            ->assertStatus(200)
            ->assertSee('Pengguna / Penanggung Jawab Aset')
            ->assertSee('Aset digunakan bersama oleh seluruh karyawan')
            ->assertSee('Fasilitas Bersama (Seluruh Karyawan)')
            ->assertSee('Kursi Kantor Lipat')
            ->assertSee('Chitose')
            ->assertSee('Yamato Lipat MNN')
            ->assertSee('SN-KRS-01, SN-KRS-02, SN-KRS-03, SN-KRS-04')
            ->assertSee('4 unit tercatat');

        $karyawan = User::where('role', 'karyawan')->first()
            ?? User::factory()->create(['role' => 'karyawan']);

        $this->actingAs($manajemen)
            ->post(route('pembelian.store'), [
                'pemasok_id' => $pemasok->id,
                'tanggal_pembelian' => '2026-12-09',
                'status' => 'selesai',
                'aset_bersama' => '0',
                'pengguna_ids' => [$karyawan->id, $manajemen->id],
                'keterangan' => 'Pembelian unit kerja personal karyawan',
                'items' => [
                    [
                        'nama_barang' => 'Laptop Kerja Tim',
                        'merek' => 'Lenovo',
                        'model_tipe' => 'ThinkPad T14 Gen 4',
                        'nomor_seri' => 'SN-TP14-099',
                        'kategori_id' => $kategoriKursi->id,
                        'lokasi_id' => $lokasiAset->id,
                        'jumlah_unit' => 1,
                        'harga_satuan' => '12.500.000',
                    ],
                ],
            ])
            ->assertRedirect();

        $pbPersonal = Pembelian::where('keterangan', 'Pembelian unit kerja personal karyawan')->firstOrFail();
        $this->assertFalse($pbPersonal->aset_bersama);
        $this->assertEqualsCanonicalizing([$karyawan->id, $manajemen->id], $pbPersonal->pengguna()->pluck('users.id')->all());

        $syncedLaptop = Aset::where('pembelian_id', $pbPersonal->id)->firstOrFail();
        $this->assertSame('ThinkPad T14 Gen 4', $syncedLaptop->model_tipe);
        $this->assertSame('SN-TP14-099', $syncedLaptop->nomor_seri);
        $this->assertFalse($syncedLaptop->aset_bersama);
        $this->assertSame($karyawan->id, $syncedLaptop->penanggung_jawab_user_id);
        $this->assertEqualsCanonicalizing([$karyawan->id, $manajemen->id], $syncedLaptop->pengguna()->pluck('users.id')->all());

        $this->actingAs($manajemen)
            ->get(route('pembelian.index', ['selected' => $pbPersonal->id]))
            ->assertStatus(200)
            ->assertSee($karyawan->name)
            ->assertSee('ThinkPad T14 Gen 4')
            ->assertSee('SN-TP14-099')
            ->assertSee('1 unit tercatat');

        $this->actingAs($manajemen)
            ->post(route('pembelian.store'), [
                'pemasok_id' => $pemasok->id,
                'tanggal_pembelian' => '2026-12-07',
                'status' => 'menunggu_verifikasi',
                'nama_barang' => 'Printer Kantor',
                'jumlah_unit' => 1,
                'harga_satuan' => '2.000.000',
            ])
            ->assertSessionHasErrors('status');

        $this->actingAs($manajemen)
            ->delete(route('pembelian.destroy', $pb))
            ->assertRedirect(route('pembelian.index'));

        $this->assertNull(Pembelian::withTrashed()->find($pb->id));
    }

    public function test_manajemen_kategori_page_matches_redesigned_layout_and_crud(): void
    {
        $this->seed(DatabaseSeeder::class);

        $manajemen = User::where('email', 'manajemen@initsolusi.id')->firstOrFail();

        $this->actingAs($manajemen)
            ->get(route('kategori.index'))
            ->assertStatus(200)
            ->assertSee('Kategori')
            ->assertSee('Total Kategori')
            ->assertSee('Total Aset')
            ->assertSee('Kategori Aktif')
            ->assertSee('Kategori Nonaktif')
            ->assertSee('Detail Kategori')
            ->assertSee('Tambah Kategori Baru')
            ->assertSee('Dibuat Pada');

        $this->actingAs($manajemen)
            ->post(route('kategori.store'), [
                'nama_kategori' => 'Perangkat Jaringan',
                'deskripsi' => 'Router, switch, dan access point',
                'status' => 'aktif',
            ])
            ->assertRedirect();

        $kat = KategoriAset::where('nama_kategori', 'Perangkat Jaringan')->firstOrFail();
        $this->assertNotEmpty($kat->kode_kategori);
        $this->assertSame('aktif', $kat->status);

        $this->actingAs($manajemen)
            ->put(route('kategori.update', $kat), [
                'nama_kategori' => 'Perangkat Jaringan Core',
                'kode_kategori' => 'PJC',
                'deskripsi' => 'Router inti dan core switch',
                'status' => 'nonaktif',
            ])
            ->assertRedirect()
            ->assertSessionHas('selected_kategori_id', $kat->id);

        $kat->refresh();
        $this->assertSame('PJC', $kat->kode_kategori);
        $this->assertSame('nonaktif', $kat->status);

        $this->actingAs($manajemen)
            ->get(route('kategori.index', [
                'search' => 'Jaringan Core',
                'status' => 'nonaktif',
            ]))
            ->assertStatus(200)
            ->assertSee('Perangkat Jaringan Core')
            ->assertSee('Router inti dan core switch')
            ->assertSee('Nonaktif');

        $this->actingAs($manajemen)
            ->delete(route('kategori.destroy', $kat))
            ->assertRedirect(route('kategori.index'));

        $this->assertNull(KategoriAset::find($kat->id));
    }

    public function test_manajemen_lokasi_page_matches_redesigned_layout_and_crud(): void
    {
        $this->seed(DatabaseSeeder::class);

        $manajemen = User::where('email', 'manajemen@initsolusi.id')->firstOrFail();

        $this->actingAs($manajemen)
            ->get(route('lokasi.index'))
            ->assertStatus(200)
            ->assertSee('Lokasi Aset')
            ->assertSee('Total Lokasi')
            ->assertSee('Total Aset')
            ->assertSee('Lokasi Aktif')
            ->assertSee('Lokasi Nonaktif')
            ->assertSee('Detail Lokasi')
            ->assertSee('Tambah Lokasi Baru')
            ->assertSee('L001')
            ->assertDontSee('open-create-lok-modal');

        $this->actingAs($manajemen)
            ->post(route('lokasi.store'), [
                'nama_lokasi' => 'Ruang Studio Konten',
                'keterangan' => 'Area produksi video dan fotografi',
                'status' => 'aktif',
            ])
            ->assertRedirect();

        $lok = LokasiAset::where('nama_lokasi', 'Ruang Studio Konten')->firstOrFail();
        $this->assertSame('L006', $lok->kode_lokasi);
        $this->assertSame('aktif', $lok->status);

        $this->actingAs($manajemen)
            ->put(route('lokasi.update', $lok), [
                'kode_lokasi' => 'L099',
                'nama_lokasi' => 'Ruang Studio Multimedia',
                'gedung_lantai' => 'Lantai 2',
                'keterangan' => 'Area rekaman dan editing konten',
                'status' => 'nonaktif',
            ])
            ->assertRedirect()
            ->assertSessionHas('selected_lokasi_id', $lok->id);

        $lok->refresh();
        $this->assertSame('L099', $lok->kode_lokasi);
        $this->assertSame('nonaktif', $lok->status);

        $this->actingAs($manajemen)
            ->get(route('lokasi.index', [
                'search' => 'L099',
                'status' => 'nonaktif',
            ]))
            ->assertStatus(200)
            ->assertSee('L099')
            ->assertSee('Ruang Studio Multimedia')
            ->assertSee('Area rekaman dan editing konten')
            ->assertSee('Nonaktif');

        $this->actingAs($manajemen)
            ->delete(route('lokasi.destroy', $lok))
            ->assertRedirect(route('lokasi.index'));

        $this->assertNull(LokasiAset::find($lok->id));
    }
}
