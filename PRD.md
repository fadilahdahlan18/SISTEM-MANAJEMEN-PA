# PRODUCT REQUIREMENTS DOCUMENT (PRD)
## Sistem Informasi Manajemen Aset Kantor
### PT INIT Solusi Digital

| Dokumen | Keterangan |
| :--- | :--- |
| **Proyek** | Sistem Informasi Manajemen Aset Kantor PT INIT Solusi Digital |
| **Versi Dokumen** | 1.0 (Draft Analisis Kebutuhan & Spesifikasi) |
| **Penyusun** | Tim Pengembang (Mahasiswa PKL & Senior Tech Team) |
| **Status** | Menunggu Review & Validasi Pembimbing PKL |
| **Tanggal Pembaruan** | 29 Oktober 2026 |

---

## 1. LATAR BELAKANG PROYEK

- `[TERKONFIRMASI]` PT INIT Solusi Digital merupakan perusahaan yang bergerak di bidang teknologi dan solusi digital. Seiring berjalannya operasional, perusahaan mengelola berbagai aset fisik penunjang kerja, seperti komputer/laptop kerja, monitor, perangkat jaringan, server lokal, furnitur kantor, hingga pendingin ruangan.
- `[TERKONFIRMASI]` Sistem ini difokuskan secara eksklusif untuk mengelola **aset milik kantor internal PT INIT Solusi Digital**, bukan aset milik klien/eksternal.
- `[TERKONFIRMASI]` Pengelolaan aset kantor memerlukan pencatatan sistematis mulai dari perencanaan kebutuhan, realisasi pembelian barang, penempatan lokasi, identifikasi penanggung jawab, pencatatan histori pemeliharaan (*maintenance*), hingga pengarsipan aset yang sudah usang atau rusak.
- `[TERKONFIRMASI]` Diperlukan pelabelan identitas fisik berbasis **QR Code** unik untuk setiap unit aset agar proses inventarisasi berkala (*stock opname*), pengecekan lapangan, dan penelusuran riwayat dapat dilakukan secara instan melalui pemindaian kamera perangkat seluler atau pemindai web.
- `[TERKONFIRMASI]` Sistem dikembangkan untuk kebutuhan internal perusahaan dan dibangun secara bertahap dengan memvalidasi setiap asumsi operasional kepada pihak pembimbing PKL.

---

## 2. MASALAH YANG INGIN DISELESAIKAN

1. **Pencatatan Inventaris Tersebar & Rentan Tidak Sinkron** `[TERKONFIRMASI]`
   Pencatatan manual atau menggunakan spreadsheet rentan mengalami inkonsistensi data, duplikasi, dan kesulitan verifikasi fisik saat terjadi pergantian penanggung jawab barang.
2. **Ketiadaan Riwayat Pemeliharaan (Maintenance History)** `[TERKONFIRMASI]`
   Sulit menelusuri riwayat servis suatu barang: kapan terakhir dirawat, apa kerusakan spesifiknya, tindakan apa yang sudah diambil, siapa teknisi yang menangani, serta berapa akumulasi biaya yang telah dikeluarkan kantor untuk unit tersebut.
3. **Ketidakjelasan Identitas Unit yang Mirip** `[TERKONFIRMASI]`
   Perangkat kerja dengan tipe dan merek yang sama (misalnya 10 unit laptop dengan model identik) sulit dibedakan satu sama lain tanpa adanya kode identifikasi fisik unik yang terhubung langsung ke database.
4. **Pencatatan Pembelian Belum Terintegrasi dengan Registrasi Unit Fisik** `[TERKONFIRMASI]`
   Sering terjadi ketidaksesuaian antara nota/faktur pembelian barang dari pemasok dengan jumlah unit aset fisik yang benar-benar teregistrasi di kantor.
5. **Kurangnya Visibilitas Nilai Aset bagi Manajemen** `[TERKONFIRMASI]`
   Manajemen menghadapi kesulitan dalam memantau total nilai investasi aset kantor secara agregat, persentase aset yang layak pakai vs rusak, serta perkiraan beban pengeluaran pemeliharaan secara berkala.

---

## 3. TUJUAN SISTEM

1. **Digitalisasi Terpusat** `[TERKONFIRMASI]`: Mengintegrasikan seluruh siklus hidup aset kantor ke dalam satu platform web yang aman dan mudah diakses.
2. **Keterlacakan Pengadaan & Pembelian** `[TERKONFIRMASI]`: Membedakan secara tegas antara perencanaan pengadaan dan transaksi pembelian riil, lengkap dengan pencatatan pemasok dan bukti transaksi.
3. **Pemantauan Kondisi Fisik Real-Time** `[TERKONFIRMASI]`: Memberikan status kondisi barang yang akurat (Baik, Rusak Ringan, Dalam Perbaikan, Rusak Berat/Tidak Layak Digunakan).
4. **Pencatatan Histori Pemeliharaan Lengkap** `[TERKONFIRMASI]`: Menyimpan catatan tindakan perbaikan, biaya servis, teknisi yang menangani, serta jadwal estimasi servis berikutnya.
5. **Identifikasi Berbasis QR Code Unik** `[TERKONFIRMASI]`: Menghasilkan QR Code unik untuk setiap unit aset yang siap dicetak menjadi stiker label fisik.
6. **Pemindaian Lapangan Cepat** `[TERKONFIRMASI]`: Mempermudah petugas atau karyawan memeriksa identitas dan spesifikasi aset di tempat menggunakan kamera browser tanpa input manual yang lambat.
7. **Penyajian Laporan & Dashboard Pengambil Keputusan** `[TERKONFIRMASI]`: Menyediakan ringkasan eksekutif berbasis angka riil dari database untuk membantu manajemen mengambil keputusan strategis.

---

## 4. RUANG LINGKUP (SCOPE)

### A. Ruang Lingkup Masuk (*In-Scope*)
- Manajemen master data aset internal PT INIT Solusi Digital `[TERKONFIRMASI]`.
- Manajemen master kategori aset, lokasi/ruangan kantor, dan data pemasok (*vendor*) `[TERKONFIRMASI]`.
- Pencatatan dokumen perencanaan pengadaan barang `[TERKONFIRMASI]`.
- Pencatatan faktur/nota transaksi pembelian barang `[TERKONFIRMASI]`.
- Pencatatan riwayat pemeliharaan (*maintenance*) dan pencatatan biaya servis `[TERKONFIRMASI]`.
- Generator otomatis berkas QR Code unik berbasis format SVG/PNG `[TERKONFIRMASI]`.
- Fitur cetak label stiker aset standar kantor `[TERKONFIRMASI]`.
- Fitur pemindai QR Code terintegrasi web (*webcam / mobile camera*) `[TERKONFIRMASI]`.
- Dua peran pengguna: **Manajemen** dan **Karyawan** `[TERKONFIRMASI]`.
- Pengarsipan data dengan strategi *Soft Deletes* untuk menjaga integritas riwayat `[TERKONFIRMASI]`.
- Dashboard analitik dan filter laporan interaktif `[TERKONFIRMASI]`.

### B. Ruang Lingkup Luar (*Out-of-Scope*)
- Pengelolaan aset milik klien PT INIT Solusi Digital `[TERKONFIRMASI]`.
- Perhitungan depresiasi/penyusutan nilai buku aset secara akuntansi fiskal otomatis `[ASUMSI]`.
- Alur *approval workflow* berjenjang yang rumit antar divisi sebelum dikonfirmasi oleh pembimbing `[TERKONFIRMASI]`.
- Integrasi pembayaran otomatis (*payment gateway*) — sistem hanya mencatat arsip pembayaran `[ASUMSI]`.
- Peran terpisah seperti "Super Admin" atau "Petugas Aset" — seluruh kebutuhan sistem dicakup oleh dua peran: Manajemen dan Karyawan `[TERKONFIRMASI]`.

---

## 5. PENGGUNA DAN HAK AKSES (ROLE & PERMISSIONS)

Sistem hanya memiliki 2 peran pengguna. Pembatasan hak akses diterapkan pada sisi server (*Server-side Authorization via Laravel Middleware & Policy*):

| Modul / Tindakan | Manajemen | Karyawan | Keterangan & Proteksi Keamanan |
| :--- | :---: | :---: | :--- |
| **Login & Logout** | Ya | Ya | Autentikasi sesi aman `[TERKONFIRMASI]` |
| **Akses Dashboard Lengkap & Finansial** | Ya | Tidak | Karyawan dialihkan ke tampilan terbatas `[TERKONFIRMASI]` |
| **Kelola Master Kategori & Lokasi** | Ya (CRUD) | Tidak | Hanya Manajemen `[TERKONFIRMASI]` |
| **Kelola Pemasok (Vendor)** | Ya (CRUD) | Tidak | Hanya Manajemen `[TERKONFIRMASI]` |
| **Tambah, Ubah, dan Arsipkan Aset** | Ya (CRUD) | Tidak | Karyawan tidak berhak memodifikasi `[TERKONFIRMASI]` |
| **Lihat Detail Aset Terbuka (Publik)** | Ya | Ya | Nama aset, kode, kategori, kondisi, lokasi `[TERKONFIRMASI]` |
| **Lihat Informasi Sensitif (Harga Beli, Biaya Servis, Nota)** | Ya | **Dilarang** | Diblokir pada level Controller & Blade `[TERKONFIRMASI]` |
| **Pindai QR Code via Kamera** | Ya | Ya | Membuka rute detail aset yang diizinkan `[TERKONFIRMASI]` |
| **Cetak Label QR Code** | Ya | Tidak | Manajemen yang berwenang mencetak stiker `[ASUMSI]` |
| **Kelola Pengadaan & Pembelian** | Ya (CRUD) | Tidak | Karyawan dilarang melihat data transaksi `[TERKONFIRMASI]` |
| **Kelola Riwayat Maintenance & Biaya** | Ya (CRUD) | Tidak | Hanya Manajemen `[TERKONFIRMASI]` |
| **Lapor Kerusakan Barang** | Ya | Ya *(Opsional)* | Form lapor kendala saat scan QR `[ASUMSI]` |
| **Lihat & Ekspor Laporan Rekapitulasi** | Ya | Tidak | Akses eksklusif Manajemen `[TERKONFIRMASI]` |

---

## 6. DAFTAR FITUR BESERTA MANFAATNYA

1. **Autentikasi & Otorisasi Server-Side** `[TERKONFIRMASI]`
   - *Manfaat*: Menjamin keamanan data operasional, mencegah penyalahgunaan rute URL, serta melindungi rahasia finansial kantor.
2. **Dashboard Visual & Statistik Dinamis** `[TERKONFIRMASI]`
   - *Manfaat*: Menyajikan *helicopter view* mengenai total aset, kondisi aset saat ini, serta peringatan jadwal pemeliharaan tanpa perlu menghitung manual.
3. **Manajemen Master Aset (Single Source of Truth)** `[TERKONFIRMASI]`
   - *Manfaat*: Menghilangkan duplikasi pencatatan unit. Memberikan riwayat lengkap tentang siapa penanggung jawab barang dan di mana posisinya.
4. **Pemisahan Pengadaan dan Pembelian** `[TERKONFIRMASI]`
   - *Manfaat*: Memisahkan tahapan rencana kebutuhan barang (*planning*) dengan realisasi transaksi belanja riil (*purchasing*), menjaga transparansi alur pengeluaran.
5. **Histori Pemeliharaan (Maintenance Lifecycle Tracking)** `[TERKONFIRMASI]`
   - *Manfaat*: Memantau kondisi kelayakan barang secara berkala. Manajemen dapat mengevaluasi apakah suatu barang masih layak dirawat atau lebih baik diganti baru.
6. **Engine QR Code Unik & Print Preview Label** `[TERKONFIRMASI]`
   - *Manfaat*: Otomatisasi pembuatan label identifikasi unik yang siap dicetak dan ditempelkan langsung pada unit barang.
7. **Scanner QR Berbasis Web** `[TERKONFIRMASI]`
   - *Manfaat*: Pengguna tidak perlu menginstal aplikasi seluler terpisah; cukup buka browser di ponsel/tablet dan gunakan kamera untuk memindai label barang.
8. **Pengarsipan Aman (Soft Deletes)** `[TERKONFIRMASI]`
   - *Manfaat*: Menghindari kehilangan riwayat transaksi masa lalu ketika suatu aset sudah tidak digunakan atau dipensiunkan.

---

## 7. ALUR PROSES BISNIS (BUSINESS PROCESS FLOW)

### A. Alur Siklus Hidup Aset (Pengadaan -> Pembelian -> Registrasi Unit)
```mermaid
graph TD
    A([Mulai: Kebutuhan Aset Kantor]) --> B[Manajemen Buat Draft Pengadaan]
    B --> C{Persetujuan Pengadaan?}
    C -- Ditolak / Ditunda --> D([Pengadaan Dibatalkan / Ditunda])
    C -- Disetujui --> E[Realisasi Pembelian via Vendor]
    E --> F[Manajemen Catat Transaksi Pembelian & Upload Bukti Nota]
    F --> G[Sistem Registrasi Unit Aset Fisik Otomatis / Manual]
    G --> H[Sistem Menghasilkan QR Code Unik Per Unit]
    H --> I[Cetak Label QR Code & Tempelkan pada Fisik Aset]
    I --> J[Aset Ditempatkan di Ruangan / Diserahkan ke Karyawan]
    J --> K([Selesai: Aset Berstatus Aktif])
```

### B. Alur Pemeliharaan (Maintenance) Aset
```mermaid
graph TD
    A([Mulai: Aset Mengalami Kendala / Servis Rutin]) --> B[Pencatatan Masalah Maintenance oleh Manajemen]
    B --> C[Status Pemeliharaan: Sedang Berjalan]
    C --> D[Perbaikan oleh Teknisi Internal / Vendor Luar]
    D --> E[Pekerjaan Selesai: Input Biaya, Tindakan, & Foto Hasil]
    E --> F[Update Kondisi Fisik Aset: Baik / Rusak / Tidak Layak]
    F --> G[Tentukan Estimasi Tanggal Servis Berikutnya jika Rutin]
    G --> H([Selesai: Catatan Masuk ke Riwayat Aset])
```

### C. Alur Pemindaian QR Code (Karyawan vs Manajemen)
```mermaid
graph TD
    A([Karyawan / Manajemen Scan QR Code Aset]) --> B[Browser Membuka URL Detail Aset]
    B --> C{Sudah Login ke Sistem?}
    C -- Belum --> D[Dialihkan ke Halaman Login]
    C -- Sudah --> E{Peran Akun Pengguna?}
    E -- Karyawan --> F[Tampilkan Data Publik: Nama, Kode, Kategori, Kondisi, Lokasi]
    F --> G[Proteksi: Sembunyikan Harga Beli, Biaya Servis, & Nota]
    E -- Manajemen --> H[Tampilkan Data Lengkap Termasuk Finansial & Opsi Edit]
```

---

## 8. STRUKTUR DATA UTAMA YANG DIBUTUHKAN

1. **`users`**:
   - `id`, `name`, `email`, `password`, `role` (`manajemen`, `karyawan`), `phone`, `avatar`, timestamps.
2. **`kategori_aset`**:
   - `id`, `nama_kategori`, `kode_kategori` (misal: `KOM`, `FUR`, `NET`), `deskripsi`, timestamps.
3. **`lokasi_aset`**:
   - `id`, `nama_lokasi` (misal: Ruang Server, Ruang Kerja Lt. 1), `gedung_lantai`, `keterangan`, timestamps.
4. **`pemasok`**:
   - `id`, `nama_pemasok`, `kontak_person`, `telepon`, `email`, `alamat`, timestamps.
5. **`pengadaan`**:
   - `id`, `nomor_pengadaan`, `tanggal_pengadaan`, `judul_kegiatan`, `diajukan_oleh`, `status_pengadaan` (`draft`, `diajukan`, `disetujui`, `selesai`, `dibatalkan`), `keterangan`, `dokumen_pendukung`, timestamps, soft_deletes.
6. **`detail_pengadaan`**:
   - `id`, `pengadaan_id`, `nama_barang`, `spesifikasi`, `jumlah_unit`, `estimasi_harga_satuan`, `subtotal_estimasi`.
7. **`pembelian`**:
   - `id`, `nomor_pembelian`, `pengadaan_id` (opsional), `pemasok_id`, `tanggal_pembelian`, `total_nilai_pembelian`, `bukti_transaksi_path`, `keterangan`, timestamps, soft_deletes.
8. **`detail_pembelian`**:
   - `id`, `pembelian_id`, `nama_barang`, `spesifikasi`, `jumlah_unit`, `harga_satuan`, `subtotal`.
9. **`aset`**:
   - `id`, `kode_aset` (unik), `nomor_seri` (opsional), `nama_aset`, `kategori_id`, `lokasi_id`, `pembelian_id` (opsional), `penanggung_jawab_user_id` (opsional), `spesifikasi`, `tanggal_perolehan`, `harga_perolehan`, `kondisi` (`baik`, `rusak_ringan`, `dalam_perbaikan`, `tidak_layak`), `status` (`aktif`, `dipinjam`, `dalam_perbaikan`, `diarsipkan`), `foto_aset_path`, `qr_code_path`, timestamps, soft_deletes.
10. **`maintenance`**:
    - `id`, `aset_id`, `tanggal_maintenance`, `jenis_maintenance` (`rutin`, `perbaikan_kerusakan`), `deskripsi_kendala`, `tindakan_perbaikan`, `nama_teknisi`, `biaya_maintenance`, `status_pekerjaan` (`dijadwalkan`, `dalam_proses`, `selesai`), `tanggal_selesai`, `jadwal_berikutnya`, `foto_bukti_path`, timestamps.

---

## 9. KEBUTUHAN FUNGSIONAL (FUNCTIONAL REQUIREMENTS)

| Kode | Kebutuhan Fungsional | Deskripsi |
| :--- | :--- | :--- |
| **FR-01** | Autentikasi Pengguna | Login dengan validasi kredensial aman, logout yang memusnahkan sesi, serta proteksi CSRF. |
| **FR-02** | Otorisasi Berdasarkan Role | Pembatasan rute server via Middleware Laravel; Karyawan dilarang mengakses modul Manajemen. |
| **FR-03** | Manajemen Data Aset | Tambah, lihat detail, edit, dan arsipkan (*soft delete*) aset dengan nomor identitas unik. |
| **FR-04** | Pencarian & Multi-Filter | Pencarian instan dan filter simultan berdasarkan kategori, lokasi, kondisi, dan status aset. |
| **FR-05** | Generator QR Code Otomatis | Sistem otomatis men-generate file QR Code yang mengarah ke URL unik detail aset saat aset disimpan. |
| **FR-06** | Halaman Cetak Label Stiker | Tampilan siap cetak (standar ukuran stiker) berisi Logo PT INIT, Nama Barang, Kode Aset, dan QR Code. |
| **FR-07** | Pemindai QR Web Terintegrasi | Fitur scan QR Code via kamera browser tanpa aplikasi pihak ketiga menggunakan HTML5 QR Scanner. |
| **FR-08** | Pencatatan Pengadaan & Pembelian | Formulir pencatatan rencana pengadaan barang dan faktur transaksi pembelian barang dari pemasok. |
| **FR-09** | Riwayat Pemeliharaan Aset | Pencatatan detail pekerjaan servis, teknisi, biaya, dan riwayat yang tampil pada kartu detail aset. |
| **FR-10** | Proteksi Informasi Finansial | Harga beli, biaya servis, dan nota pembayaran disanitasi secara ketat dari tampilan Karyawan. |
| **FR-11** | Dashboard Analitik Real-Time | Kartu statistik dan grafik yang menghitung agregasi total aset, total pengeluaran, dan kondisi aset dari DB. |
| **FR-12** | Laporan Rekapitulasi | Tabel laporan rekapitulasi inventaris, pengadaan, pembelian, dan maintenance dengan opsi filter rentang tanggal. |

---

## 10. KEBUTUHAN NONFUNGSIONAL (NON-FUNCTIONAL REQUIREMENTS)

- **NFR-01 (Keamanan)**: Password dienkripsi dengan algoritma standar industri (Bcrypt/Argon2). Seluruh input disanitasi terhadap serangan SQL Injection dan XSS.
- **NFR-02 (Integritas Transaksional)**: Menggunakan `DB::transaction()` pada alur yang melibatkan multi-tabel (misal: menyimpan pembelian beserta rincian itemnya).
- **NFR-03 (Pencegahan Kehilangan Data / Soft Deletes)**: Modul aset dan transaksi menggunakan mekanisme `SoftDeletes` untuk memastikan riwayat audit pembukuan tetap terlacak.
- **NFR-04 (Performa Query)**: Mengimplementasikan *Eager Loading* (`with()`) untuk mencegah masalah performa *N+1 Query Problem* pada pemanggilan data relasional.
- **NFR-05 (Antarmuka Responsif & Modern)**: Menggunakan Bootstrap 5 yang adaptif untuk resolusi Desktop, Laptop, Tablet, dan Smartphone.
- **NFR-06 (Kompatibilitas Lingkungan)**: Berjalan secara mulus di lingkungan Laragon lokal (Apache, PHP 8.x, MySQL/MariaDB).

---

## 11. RISIKO DAN ASUMSI

### A. Asumsi
1. `[ASUMSI]` PT INIT Solusi Digital menyetujui format kode aset otomatis berseri dengan format: `INIT-[KODE_KAT]-[TAHUN]-[URUTAN]` (contoh: `INIT-KOM-2026-0001`).
2. `[ASUMSI]` Volume aset kantor berkisar antara puluhan hingga ratusan unit, sehingga infrastruktur monolitik Laravel di Laragon sangat memadai dan cepat.
3. `[ASUMSI]` Karyawan kantor memiliki akun masing-masing yang didaftarkan oleh Manajemen untuk keperluan identifikasi saat login dan scan QR.
4. `[ASUMSI]` Karyawan menggunakan smartphone masing-masing saat memindai label aset di meja kerja atau ruangan kantor.

### B. Analisis Risiko & Mitigasi
1. **Risiko**: URL aset pada QR Code diakses oleh pihak luar secara langsung.
   - *Mitigasi*: Seluruh rute aset dilindungi middleware autentikasi. Tanpa login, pengguna diarahkan ke form autentikasi. Setelah login pun otorisasi role tetap berlaku.
2. **Risiko**: Kerusakan referensi data jika kategori atau vendor yang sedang digunakan tiba-tiba dihapus.
   - *Mitigasi*: Menetapkan *Foreign Key Constraint* (`restrictOnDelete`) serta validasi controller yang menolak penghapusan entitas yang masih memiliki relasi aktif.
3. **Risiko**: Kerusakan stiker fisik QR Code akibat goresan atau cairan.
   - *Mitigasi*: Pada desain label cetak, selalu sertakan kode teks aset yang jelas di bawah gambar QR Code agar petugas dapat melakukan pencarian manual jika QR Code tidak terbaca.

---

## 12. HAL-HAL YANG PERLU DIKONFIRMASI KE PEMBIMBING PKL

Daftar pertanyaan yang disarankan untuk diajukan kepada pembimbing lapangan PT INIT Solusi Digital:

1. **Standar Kode Aset**: Apakah kantor sudah memiliki formula penomoran aset kantor sendiri, ataukah pengembang boleh menerapkan format penomoran otomatis yang sistematis?
2. **Kategori Aset Utama**: Apa saja kategori aset fisik utama yang ada di kantor saat ini? (Contoh: Laptop/PC, Monitor, Jaringan/Server, Perabot/Meja-Kursi, Elektronik AC/Dispenser).
3. **Mekanisme Lapor Kerusakan oleh Karyawan**: Apakah Karyawan diperkenankan membuat tiket laporan kendala/kerusakan langsung dari halaman detail aset saat scan QR, ataukah laporan kerusakan sepenuhnya dicatat langsung oleh Manajemen?
4. **Format Bukti Pembelian**: Apakah kuitansi atau nota fisik cukup difoto via HP (JPG/PNG) ataukah sering berupa berkas PDF faktur digital?
5. **Ukuran Kertas Label Stiker**: Apakah kantor memiliki preferensi ukuran kertas stiker label untuk QR Code (misal: stiker thermal 50x30 mm atau kertas stiker HVS A4 untuk dipotong manual)?

---

## 13. PRIORITAS PENGEMBANGAN (MVP & PHASE ROLLOUT)

```mermaid
gantt
    title Tahapan Rencana Pengembangan Sistem Aset
    dateFormat  YYYY-MM-DD
    section Fase 1: MVP Utama
    Autentikasi & Otorisasi 2 Role          :done, 2026-11-01, 2d
    Master Kategori, Lokasi, Pemasok        :active, 2026-11-03, 3d
    Manajemen Master Aset & Filter          :2026-11-06, 4d
    Engine QR Code & Print Label            :2026-11-10, 3d
    Detail Aset & Web Scanner               :2026-11-13, 3d
    Riwayat Maintenance Aset                :2026-11-16, 4d
    section Fase 2: Pengadaan & Pembelian
    Pencatatan Rencana Pengadaan            :2026-11-20, 3d
    Pencatatan Transaksi Pembelian & Nota   :2026-11-23, 4d
    Koneksi Transaksi Pembelian ke Aset     :2026-11-27, 2d
    section Fase 3: Dashboard & Pelaporan
    Dashboard Visual & Statistik            :2026-11-29, 3d
    Laporan Rekapitulasi & Filter           :2026-12-02, 3d
    Pengujian Lengkap & Dokumentasi Final   :2026-12-05, 4d
```

### Rincian Fase:

- **Fase 1: MVP Inti (Fondasi Terpenting)**
  - Sistem autentikasi 2 role (Manajemen vs Karyawan) dengan proteksi middleware ketat.
  - CRUD master kategori, lokasi penempatan, dan data pemasok.
  - CRUD aset kantor, filter kondisi, dan mekanisme *Soft Deletes*.
  - Generator QR Code otomatis per unit barang & template cetak stiker label.
  - Halaman detail aset dengan pemisahan akses finansial.
  - Pemindai QR Code via kamera browser (*Webcam/Mobile Scanner*).
  - Pencatatan riwayat pemeliharaan (*maintenance*) dan penentuan kondisi barang.

- **Fase 2: Integrasi Pengadaan & Pembelian**
  - Modul pencatatan perencanaan pengadaan barang kantor.
  - Modul pencatatan faktur pembelian barang dan unggah bukti nota.
  - Pengaitan unit aset fisik dengan sumber faktur pembelian asalnya.

- **Fase 3: Analitik, Pelaporan & Penyempurnaan**
  - Dashboard analitik dengan grafik distribusi aset dan pengeluaran servis.
  - Haporan rekapitulasi data aset, pembelian, dan maintenance yang dapat difilter.
  - Fitur pelaporan kerusakan oleh Karyawan (jika disetujui pembimbing).
  - Pengujian fungsional menyeluruh (*Black-box testing*) dan perapian dokumentasi PKL.

---

*Dokumen ini dirancang sebagai acuan arsitektur sistem sebelum melanjutkan ke tahap pembuatan Entity Relationship Diagram (ERD), skema migrasi database, dan implementasi kode Laravel.*
