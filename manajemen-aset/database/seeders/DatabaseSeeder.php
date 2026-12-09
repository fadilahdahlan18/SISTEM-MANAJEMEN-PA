<?php

namespace Database\Seeders;

use App\Models\Aset;
use App\Models\DetailPengadaan;
use App\Models\KategoriAset;
use App\Models\LokasiAset;
use App\Models\Maintenance;
use App\Models\Pemasok;
use App\Models\Pembelian;
use App\Models\Pengadaan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $manajemen = User::updateOrCreate(
            ['email' => 'manajemen@initsolusi.id'],
            [
                'name' => 'Manajemen',
                'password' => Hash::make('password'),
                'role' => 'manajemen',
                'phone' => '081234567890',
                'jabatan' => 'Manajer Operasional & Aset',
            ]
        );

        $karyawan1 = User::updateOrCreate(
            ['email' => 'karyawan@initsolusi.id'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => 'karyawan',
                'phone' => '081298765432',
                'jabatan' => 'Software Engineer',
            ]
        );

        $karyawan2 = User::updateOrCreate(
            ['email' => 'siti@initsolusi.id'],
            [
                'name' => 'Siti Rahmawati',
                'password' => Hash::make('password'),
                'role' => 'karyawan',
                'phone' => '081345678901',
                'jabatan' => 'UI/UX Designer',
            ]
        );

        // Master Kategori
        $kategoris = [
            'Laptop' => KategoriAset::updateOrCreate(['kode_kategori' => 'LPT'], ['nama_kategori' => 'Laptop', 'deskripsi' => 'Perangkat laptop kerja karyawan']),
            'Monitor' => KategoriAset::updateOrCreate(['kode_kategori' => 'MON'], ['nama_kategori' => 'Monitor', 'deskripsi' => 'Layar monitor kerja eksternal']),
            'Keyboard' => KategoriAset::updateOrCreate(['kode_kategori' => 'KEY'], ['nama_kategori' => 'Keyboard', 'deskripsi' => 'Perangkat input keyboard kantor']),
            'Mouse' => KategoriAset::updateOrCreate(['kode_kategori' => 'MOU'], ['nama_kategori' => 'Mouse', 'deskripsi' => 'Perangkat input mouse kerja']),
            'Kursi' => KategoriAset::updateOrCreate(['kode_kategori' => 'KRS'], ['nama_kategori' => 'Kursi', 'deskripsi' => 'Kursi ergonomis dan furnitur ruang kerja']),
            'Meja' => KategoriAset::updateOrCreate(['kode_kategori' => 'MJA'], ['nama_kategori' => 'Meja', 'deskripsi' => 'Meja kerja, meja rapat, dan meja kantor']),
            'Jaringan' => KategoriAset::updateOrCreate(['kode_kategori' => 'NET'], ['nama_kategori' => 'Jaringan', 'deskripsi' => 'Router, switch, access point, dan perangkat jaringan']),
            'Elektronik' => KategoriAset::updateOrCreate(['kode_kategori' => 'ELK'], ['nama_kategori' => 'Elektronik', 'deskripsi' => 'AC, proyektor, printer, dan elektronik kantor']),
        ];

        // Master Lokasi
        $lokasi3A = LokasiAset::updateOrCreate(['nama_lokasi' => 'Ruang Kerja 3A'], ['gedung_lantai' => 'Lantai 3', 'keterangan' => 'Area kerja tim engineering & produk']);
        $lokasi3B = LokasiAset::updateOrCreate(['nama_lokasi' => 'Ruang Kerja 3B'], ['gedung_lantai' => 'Lantai 3', 'keterangan' => 'Area kerja tim desain & QA']);
        $lokasiServer = LokasiAset::updateOrCreate(['nama_lokasi' => 'Ruang Server'], ['gedung_lantai' => 'Lantai 2', 'keterangan' => 'Ruang infrastruktur jaringan & server lokal']);
        $lokasiMeeting = LokasiAset::updateOrCreate(['nama_lokasi' => 'Ruang Meeting Utama'], ['gedung_lantai' => 'Lantai 2', 'keterangan' => 'Ruang rapat klien dan internal']);
        $lokasiGudang = LokasiAset::updateOrCreate(['nama_lokasi' => 'Gudang Penyimpanan'], ['gedung_lantai' => 'Lantai 1', 'keterangan' => 'Penyimpanan aset cadangan dan arsip unit']);

        // Master Pemasok
        $pemasok1 = Pemasok::updateOrCreate(
            ['nama_pemasok' => 'PT Sumber Teknologi Jaya'],
            ['kontak_person' => 'Hendra Wijaya', 'telepon' => '021-5551234', 'email' => 'sales@sumbertek.co.id', 'alamat' => 'Jl. Jend. Sudirman No. 45, Jakarta']
        );
        $pemasok2 = Pemasok::updateOrCreate(
            ['nama_pemasok' => 'CV Mitra Perkantoran'],
            ['kontak_person' => 'Dewi Lestari', 'telepon' => '021-5559876', 'email' => 'order@mitraperkantoran.id', 'alamat' => 'Jl. Gatot Subroto Kav. 12, Jakarta']
        );
        $pemasok3 = Pemasok::updateOrCreate(
            ['nama_pemasok' => 'PT Digital Komputindo'],
            ['kontak_person' => 'Andi Pratama', 'telepon' => '021-5554567', 'email' => 'b2b@digitalkomputindo.com', 'alamat' => 'Mangga Dua Mall Lt. 3, Jakarta']
        );

        if (Aset::count() === 0) {
            $pembelianAwal = Pembelian::create([
                'nomor_pembelian' => 'PO-2024-001',
                'pemasok_id' => $pemasok1->id,
                'tanggal_pembelian' => '2024-01-10',
                'total_nilai_pembelian' => 115000000,
                'keterangan' => 'Pengadaan perlengkapan workstation Ruang Kerja 3A',
            ]);

            $templates = [
                ['Laptop ThinkPad E14 Gen 5', 'Laptop', $lokasi3A->id, 13500000, 'Intel Core i5, 16GB RAM, 512GB SSD'],
                ['Laptop Asus Zenbook 14', 'Laptop', $lokasi3B->id, 14800000, 'Intel Core i7, 16GB RAM, 512GB SSD'],
                ['Monitor Dell P2422H', 'Monitor', $lokasi3A->id, 3200000, '24 inch Full HD IPS'],
                ['Monitor Samsung S24R350', 'Monitor', $lokasi3B->id, 2100000, '24 inch IPS 75Hz'],
                ['Keyboard Mechanical Keychron K2', 'Keyboard', $lokasi3A->id, 1250000, 'Wireless Mechanical Hot-swappable'],
                ['Mouse Logitech MX Master 3S', 'Mouse', $lokasi3B->id, 1450000, 'Wireless Ergonomic Mouse'],
                ['Kursi Kerja Ergotec 850', 'Kursi', $lokasi3B->id, 2400000, 'Mesh back, adjustable armrest'],
                ['MikroTik RB4011iGS+', 'Jaringan', $lokasiServer->id, 3800000, '10-Port Gigabit Ethernet Router'],
                ['Switch Cisco Catalyst 2960', 'Jaringan', $lokasiServer->id, 7500000, '24-Port Managed Gigabit Switch'],
                ['Proyektor Epson EB-X500', 'Elektronik', $lokasiMeeting->id, 6800000, '3600 Lumens XGA Projector'],
                ['Printer Epson EcoTank L3250', 'Elektronik', $lokasi3A->id, 2850000, 'All-in-One Wi-Fi Ink Tank'],
                ['AC Daikin Inverter 1.5 PK', 'Elektronik', $lokasiMeeting->id, 6200000, 'Split Wall Mounted Inverter'],
            ];

            // 53 older assets: 47 aktif, 3 dalam_perbaikan, 3 tidak_aktif
            // Conditions: 31 baik, 15 cukup, 7 rusak
            // Plus 5 latest assets (all aktif & baik) => Total: 58 (52 aktif, 3 dalam_perbaikan, 3 tidak_aktif | 36 baik, 15 cukup, 7 rusak)
            $olderStatuses = array_merge(
                array_fill(0, 47, 'aktif'),
                array_fill(0, 3, 'dalam_perbaikan'),
                array_fill(0, 3, 'tidak_aktif')
            );
            $olderKondisis = array_merge(
                array_fill(0, 31, 'baik'),
                array_fill(0, 15, 'cukup'),
                array_fill(0, 7, 'rusak')
            );

            $createdAsets = [];
            $baseTime = Carbon::now()->subDays(60);

            for ($i = 0; $i < 53; $i++) {
                $tpl = $templates[$i % count($templates)];
                $kat = $kategoris[$tpl[1]];
                $status = $olderStatuses[$i];
                $kondisi = $olderKondisis[$i];
                $lokasiId = $status === 'tidak_aktif' ? $lokasiGudang->id : $tpl[2];
                $num = str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT);
                $createdAt = $baseTime->copy()->addHours($i * 12);

                $aset = new Aset([
                    'kode_aset' => "INIT-{$kat->kode_kategori}-2024-{$num}",
                    'nomor_seri' => 'SN-' . strtoupper(substr(md5((string) ($i + 100)), 0, 8)),
                    'nama_aset' => $tpl[0] . ' #' . ($i + 1),
                    'kategori_id' => $kat->id,
                    'lokasi_id' => $lokasiId,
                    'pembelian_id' => $pembelianAwal->id,
                    'penanggung_jawab_user_id' => $i % 2 === 0 ? $karyawan1->id : $karyawan2->id,
                    'spesifikasi' => $tpl[4],
                    'tanggal_perolehan' => Carbon::create(2024, 1, 5)->addDays($i % 20)->toDateString(),
                    'harga_perolehan' => $tpl[3],
                    'kondisi' => $kondisi,
                    'status' => $status,
                ]);
                $aset->created_at = $createdAt;
                $aset->updated_at = $createdAt;
                $aset->save();
                $createdAsets[] = $aset;
            }

            // 5 newest assets displayed at the top of ASET TERBARU
            $latestAssets = [
                ['Kursi Kantor Ergotec B61', 'Kursi', 'INIT-KRS-2024-0058', 1850000, 'Kursi kerja ergonomis standar kantor'],
                ['Mouse Logitech B100', 'Mouse', 'INIT-MOU-2024-0057', 95000, 'Optical USB Mouse 800 DPI'],
                ['Keyboard Logitech K120', 'Keyboard', 'INIT-KEY-2024-0056', 165000, 'USB Wired Keyboard Standard'],
                ['Monitor LG 24MK430', 'Monitor', 'INIT-MON-2024-0055', 1850000, '24 inch Full HD IPS 75Hz'],
                ['Laptop Dell Inspiron 14', 'Laptop', 'INIT-LPT-2024-0054', 11500000, 'Intel Core i5-1335U, 16GB RAM, 512GB SSD'],
            ];

            foreach ($latestAssets as $idx => $item) {
                $kat = $kategoris[$item[1]];
                $ts = Carbon::now()->subMinutes(10 - $idx);
                $aset = new Aset([
                    'kode_aset' => $item[2],
                    'nomor_seri' => 'SN-INIT-' . (58 - $idx),
                    'nama_aset' => $item[0],
                    'kategori_id' => $kat->id,
                    'lokasi_id' => $lokasi3A->id,
                    'pembelian_id' => $pembelianAwal->id,
                    'penanggung_jawab_user_id' => $karyawan1->id,
                    'spesifikasi' => $item[4],
                    'tanggal_perolehan' => '2024-01-10',
                    'harga_perolehan' => $item[3],
                    'kondisi' => 'baik',
                    'status' => 'aktif',
                ]);
                $aset->created_at = $ts;
                $aset->updated_at = $ts;
                $aset->save();
                $createdAsets[] = $aset;
            }

            $today = Carbon::today();

            // 4 due this week (next 7 days)
            for ($m = 0; $m < 4; $m++) {
                Maintenance::create([
                    'aset_id' => $createdAsets[$m]->id,
                    'tanggal_maintenance' => $today->copy()->subMonths(3)->toDateString(),
                    'jenis_maintenance' => 'rutin',
                    'deskripsi_kendala' => 'Pemeliharaan berkala kuartalan dan pembersihan komponen',
                    'nama_teknisi' => 'Tim IT Support',
                    'biaya_maintenance' => 150000,
                    'status_pekerjaan' => 'dijadwalkan',
                    'jadwal_berikutnya' => $today->copy()->addDays($m + 1)->toDateString(),
                ]);
            }

            // 7 more due within 30 days (4 + 7 = 11)
            for ($m = 4; $m < 11; $m++) {
                Maintenance::create([
                    'aset_id' => $createdAsets[$m]->id,
                    'tanggal_maintenance' => $today->copy()->subMonths(3)->toDateString(),
                    'jenis_maintenance' => 'rutin',
                    'deskripsi_kendala' => 'Pengecekan performa dan update firmware perangkat',
                    'nama_teknisi' => 'Tim IT Support',
                    'biaya_maintenance' => 100000,
                    'status_pekerjaan' => 'dijadwalkan',
                    'jadwal_berikutnya' => $today->copy()->addDays(10 + $m)->toDateString(),
                ]);
            }

            // 2 overdue
            for ($m = 11; $m < 13; $m++) {
                Maintenance::create([
                    'aset_id' => $createdAsets[$m]->id,
                    'tanggal_maintenance' => $today->copy()->subMonths(4)->toDateString(),
                    'jenis_maintenance' => 'perbaikan_kerusakan',
                    'deskripsi_kendala' => 'Perbaikan unit tertunda menunggu komponen pengganti',
                    'nama_teknisi' => 'Vendor Servis Resmi',
                    'biaya_maintenance' => 450000,
                    'status_pekerjaan' => 'dalam_proses',
                    'jadwal_berikutnya' => $today->copy()->subDays($m - 9)->toDateString(),
                ]);
            }

            // 3 completed historical maintenances
            for ($m = 13; $m < 16; $m++) {
                Maintenance::create([
                    'aset_id' => $createdAsets[$m]->id,
                    'tanggal_maintenance' => $today->copy()->subDays(20)->toDateString(),
                    'jenis_maintenance' => 'rutin',
                    'deskripsi_kendala' => 'Servis rutin pembersihan debu & ganti thermal paste',
                    'tindakan_perbaikan' => 'Sudah dibersihkan dan diuji normal',
                    'nama_teknisi' => 'Rizky Pratama',
                    'biaya_maintenance' => 250000,
                    'status_pekerjaan' => 'selesai',
                    'tanggal_selesai' => $today->copy()->subDays(19)->toDateString(),
                ]);
            }

            // 5 Pengajuan Terbuka
            for ($p = 1; $p <= 5; $p++) {
                $pg = Pengadaan::create([
                    'nomor_pengadaan' => 'PRQ-2026-00' . $p,
                    'tanggal_pengadaan' => $today->copy()->subDays($p)->toDateString(),
                    'judul_kegiatan' => "Pengajuan Kebutuhan Perangkat Divisi #{$p}",
                    'diajukan_oleh' => $manajemen->name,
                    'user_id' => $manajemen->id,
                    'status_pengadaan' => 'diajukan',
                    'keterangan' => 'Menunggu review anggaran pengadaan kuartal ini',
                ]);
                DetailPengadaan::create([
                    'pengadaan_id' => $pg->id,
                    'nama_barang' => 'Monitor Kerja 24 Inch',
                    'spesifikasi' => 'IPS Full HD',
                    'jumlah_unit' => 2,
                    'estimasi_harga_satuan' => 2100000,
                    'subtotal_estimasi' => 4200000,
                ]);
            }

            // 3 Dalam Proses Pembelian
            for ($p = 6; $p <= 8; $p++) {
                $pg = Pengadaan::create([
                    'nomor_pengadaan' => 'PRQ-2026-00' . $p,
                    'tanggal_pengadaan' => $today->copy()->subDays($p)->toDateString(),
                    'judul_kegiatan' => "Proses Pembelian Perangkat Operasional #{$p}",
                    'diajukan_oleh' => $manajemen->name,
                    'user_id' => $manajemen->id,
                    'status_pengadaan' => 'dalam_pembelian',
                    'keterangan' => 'PO telah diterbitkan ke vendor',
                ]);
                DetailPengadaan::create([
                    'pengadaan_id' => $pg->id,
                    'nama_barang' => 'Laptop Kerja Tim Dev',
                    'spesifikasi' => 'Core i5, 16GB RAM',
                    'jumlah_unit' => 1,
                    'estimasi_harga_satuan' => 12500000,
                    'subtotal_estimasi' => 12500000,
                ]);
            }

            // 7 Selesai Bulan Ini
            for ($p = 9; $p <= 15; $p++) {
                $num = str_pad((string) $p, 3, '0', STR_PAD_LEFT);
                $pg = Pengadaan::create([
                    'nomor_pengadaan' => "PRQ-2026-{$num}",
                    'tanggal_pengadaan' => $today->copy()->startOfMonth()->addDays(min($p - 8, $today->day - 1))->toDateString(),
                    'judul_kegiatan' => "Pengadaan Perlengkapan Kantor Batch #{$p}",
                    'diajukan_oleh' => $manajemen->name,
                    'user_id' => $manajemen->id,
                    'status_pengadaan' => 'selesai',
                    'keterangan' => 'Barang sudah diterima dan teregistrasi',
                ]);
                DetailPengadaan::create([
                    'pengadaan_id' => $pg->id,
                    'nama_barang' => 'Aksesoris Workstation',
                    'spesifikasi' => 'Keyboard & Mouse Set',
                    'jumlah_unit' => 3,
                    'estimasi_harga_satuan' => 350000,
                    'subtotal_estimasi' => 1050000,
                ]);
            }
        }
    }
}
