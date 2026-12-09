# DOKUMEN PROSES BISNIS & ALUR KERJA (SOP)
## Sistem Informasi Manajemen Aset Kantor
### PT INIT Solusi Digital

| Dokumen | Keterangan |
| :--- | :--- |
| **Judul Dokumen** | Standar Alur Proses Bisnis & Alur Kerja (*Business Process Flow*) |
| **Sistem** | Sistem Informasi Manajemen Aset Kantor PT INIT Solusi Digital |
| **Versi Dokumen** | 1.1 (Revisi: Penegasan 2 Aktor Pengguna Sesuai PRD) |
| **Penyusun** | Tim Pengembang Sistem (PKL & Internal Tech Team) |
| **Format** | Markdown (.MD) |
| **Tanggal Efektif** | November 2026 |

---

## 1. PENDAHULUAN & RUANG LINGKUP

Dokumen ini memetakan seluruh siklus hidup (*lifecycle*) pengelolaan aset fisik internal milik **PT INIT Solusi Digital**. Sistem dirancang terpusat dengan fokus pada efisiensi operasional kantor, pencatatan transaksi pembelian, registrasi fisik dengan kodefikasi QR Code unik, pemantauan penanggung jawab dan lokasi, riwayat pemeliharaan (*maintenance*), hingga pengarsipan aset usang.

### 1.1 Aktor Sistem (Hanya 2 Peran Pengguna)
Sistem ini secara ketat **hanya memiliki 2 peran pengguna (aktor)** yang memiliki akses akun dan login ke sistem:

1. **Manajemen (Admin / Pengelola Aset Kantor)**:
   - Memiliki hak akses penuh (*Full Access*) terhadap seluruh modul sistem.
   - Mengelola master data (kategori aset, lokasi/ruangan, dan data referensi pemasok).
   - Mencatat perencanaan pengadaan, transaksi faktur pembelian barang, dan unggah nota.
   - Mendaftarkan unit aset fisik ke sistem serta mengunduh & mencetak label stiker QR Code.
   - Mengatur penempatan lokasi barang dan menetapkan penanggung jawab barang (karyawan).
   - Mengelola catatan pemeliharaan (*maintenance*), menginput biaya perbaikan, dan memperbarui status kondisi barang.
   - Mengakses dashboard analitik dan laporan rekapitulasi data aset & keuangan.

2. **Karyawan (Pengguna Akhir / Pemegang Aset)**:
   - Menggunakan dan bertanggung jawab atas aset kantor yang ditugaskan kepadanya.
   - Memindai (*scan*) stiker QR Code pada unit aset menggunakan kamera smartphone atau laptop untuk verifikasi data aset.
   - Mengakses halaman detail aset versi publik/terbatas (melihat nama barang, kode aset, kategori, kondisi fisik, dan lokasi penempatan).
   - Mendapatkan proteksi keamanan data finansial: **secara sistem diblokir** dari melihat harga beli, akumulasi biaya servis, dokumen nota transaksi, maupun menu edit data.

*(Catatan: Pemasok/Vendor bukan merupakan aktor pengguna sistem dan tidak memiliki akses akun. Data pemasok murni berfungsi sebagai data master/referensi transaksi yang dikelola sepihak oleh Manajemen).*

---

## 2. MATRIKS PERAN & TANGGUNG JAWAB (RACI MATRIX)

| Tahapan Siklus Aset | Manajemen | Karyawan | Keterangan & Batas Wewenang |
| :--- | :---: | :---: | :--- |
| **1. Pencatatan Pengadaan Barang** | **A / R** | C | Manajemen menginput kebutuhan; Karyawan memberi masukan spesifikasi jika dibutuhkan. |
| **2. Realisasi Pembelian & Unggah Nota** | **A / R** | I | Manajemen mencatat nilai pembelian dan nota dari vendor; Karyawan tidak dilibatkan. |
| **3. Registrasi Unit & Generate QR Code** | **A / R** | I | Sistem menghasilkan QR Code unik secara otomatis setelah Manajemen menyimpan unit. |
| **4. Cetak Stiker & Pelabelan Fisik** | **A / R** | I | Manajemen mencetak label stiker dan menempelkannya ke fisik barang. |
| **5. Penempatan & Serah Terima Barang** | **A / R** | **R** | Manajemen menetapkan penanggung jawab; Karyawan menerima unit barang. |
| **6. Pengecekan Lapangan (Scan QR Code)** | **R** | **R** | Karyawan scan untuk cek spek umum; Manajemen scan untuk audit dan kelola data. |
| **7. Pencatatan Servis / Maintenance** | **A / R** | C | Manajemen mencatat kendala, data perbaikan, teknisi, biaya, dan foto bukti. |
| **8. Pengarsipan Aset Usang (Disposal)** | **A / R** | I | Hanya Manajemen yang berwenang melakukan *soft delete* pada unit yang tidak layak pakai. |
| **9. Monitoring Dashboard & Laporan** | **A / R** | - | Akses eksklusif Manajemen untuk memantau nilai aset kantor dan rekapitulasi. |

*Keterangan: **R** = Responsible (Pelaksana), **A** = Accountable (Penanggung Jawab Utama), **C** = Consulted (Pihak Berkonsultasi), **I** = Informed (Pihak Terinformasi).*

---

## 3. DIAGRAM ALUR PROSES MAKRO (END-TO-END LIFECYCLE)

```mermaid
graph TD
    Start([Kebutuhan Operasional Kantor]) --> P1[1. Pengadaan: Manajemen Catat Rencana Kebutuhan]
    P1 --> P2[2. Pembelian: Manajemen Catat Transaksi & Unggah Nota]
    P2 --> P3[3. Registrasi: Manajemen Daftarkan Unit Fisik ke Sistem]
    P3 --> P4[4. Sistem Generate QR Code Unik Secara Otomatis]
    P4 --> P5[5. Labeling: Manajemen Cetak & Tempel Stiker QR di Unit]
    P5 --> P6[6. Penempatan: Manajemen Tetapkan Ruangan & PIC Karyawan]
    
    P6 --> Ops{Operasional Sehari-hari}
    Ops -->|Karyawan / Manajemen Scan Kamera| Scan[7. Pengecekan Lapangan via Web QR Scanner]
    Ops -->|Kendala Kerusakan / Servis Rutin| Maint[8. Manajemen Catat & Kelola Maintenance]
    
    Maint --> MaintCheck{Hasil Pemeliharaan?}
    MaintCheck -->|Unit Siap Pakai Kembali| Ops
    MaintCheck -->|Rusak Berat / Tidak Layak Pakai| P7[9. Manajemen Arsipkan Aset via Soft Delete]
    
    P7 --> Fin([Selesai: Aset Masuk Arsip Histori])
```

---

## 4. RINCIAN ALUR KERJA MIKRO (STEP-BY-STEP WORKFLOW)

---

### SUB-PROSES 1: PERENCANAAN PENGADAAN BARANG (PROCUREMENT PLANNING)

```mermaid
sequenceDiagram
    autonumber
    actor M as Manajemen
    participant S as Sistem Web Aset

    M->>S: Buka Modul Pengadaan -> Tambah Pengadaan
    M->>S: Input Nomor Pengadaan, Judul Kegiatan, Tanggal Target
    M->>S: Tambahkan Item Barang (Nama, Spek Kebutuhan, Jumlah Unit, Estimasi Harga)
    S-->>M: Hitung Estimasi Total Anggaran Otomatis
    M->>S: Simpan Status sebagai 'Draft' / 'Diajukan'
    Note over M: Manajemen memvalidasi kebutuhan operasional kantor
    alt Pengadaan Disetujui
        M->>S: Ubah Status Menjadi 'Disetujui'
        S-->>M: Data Siap Menjadi Rujukan Pembelian
    else Pengadaan Dibatalkan
        M->>S: Ubah Status Menjadi 'Dibatalkan'
    end
```

#### Langkah Kerja:
1. **Identifikasi Kebutuhan**: Manajemen merangkum kebutuhan operasional kantor (contoh: pengadaan 2 unit monitor kerja untuk tim desain).
2. **Pencatatan Form Pengadaan**:
   - Manajemen membuka menu **Pengadaan Barang** dan memilih **Tambah Pengadaan**.
   - Mengisi nomor pengadaan, judul kegiatan, dan rincian item barang.
   - Sistem secara otomatis menghitung subtotal estimasi anggaran.
3. **Penyimpanan Status**: Disimpan dalam status `draft`, `diajukan`, atau `disetujui`.

---

### SUB-PROSES 2: REALISASI PEMBELIAN & PENERIMAAN BARANG (PURCHASING & INVOICING)

```mermaid
graph TD
    A([Barang Fisik & Nota Tiba di Kantor]) --> B[Manajemen Cek Fisik Barang Sesuai Nota Pembelian]
    B --> C[Manajemen Buka Modul Pembelian di Sistem Web]
    C --> D[Pilih Pengadaan Terkait opsional & Pilih Data Vendor]
    D --> E[Input Nomor Faktur/Nota, Tanggal, & Rincian Harga Riil]
    E --> F[Unggah Berkas Foto / PDF Bukti Kuitansi Nota]
    F --> G[Sistem Simpan Transaksi Pembelian ke Database]
    G --> H([Data Pembelian Tersimpan & Siap Di-link ke Unit Aset Fisik])
```

#### Langkah Kerja:
1. **Penerimaan Barang**: Barang fisik tiba di kantor bersama kuitansi/faktur pembelian resmi.
2. **Pencatatan Transaksi oleh Manajemen**:
   - Membuka menu **Pembelian** $\rightarrow$ **Tambah Pembelian**.
   - Menghubungkan data dengan ID Pengadaan sebelumnya (jika ada) dan memilih data pemasok (*vendor*).
   - Menginput rincian item, harga satuan riil, dan mengunggah bukti nota fisik (format JPG, PNG, atau PDF).
3. **Penyimpanan**: Transaksi tercatat aman sebagai arsip pengeluaran kantor internal.

---

### SUB-PROSES 3: REGISTRASI ASET, KODEFIKASI & PENERBITAN QR CODE

```mermaid
graph TD
    A([Barang Siap Diberi Identitas Kantor]) --> B[Manajemen Buka Menu Aset -> Tambah Aset]
    B --> C[Hubungkan dengan Referensi Pembelian untuk Tarik Data]
    C --> D[Lengkapi Kategori, Lokasi Ruangan, Spesifikasi, & Foto Unit]
    D --> E[Sistem Generate Kode Aset Unik Otomatis]
    E --> F[Simpan Data Aset ke Database DB Transaction]
    F --> G[Engine QR Code Otomatis Buat File QR Code Berisi URL Detail Aset]
    G --> H[Manajemen Buka Menu Preview Cetak Label Stiker]
    H --> I[Cetak Stiker Label Resmi PT INIT Solusi Digital]
    I --> J[Manajemen Tempelkan Stiker QR Code pada Bodi Fisik Aset]
    J --> K([Aset Resmi Terdaftar & Teridentifikasi Unik])
```

#### Standar Format Kodefikasi Aset:
Kode unik dibentuk secara sistematis dari kombinasi identitas perusahaan, kode kategori, tahun perolehan, dan nomor urut:
$$\mathbf{INIT} - [\text{KODE\_KATEGORI}] - [\text{TAHUN}] - [\text{NOMOR\_URUT}]$$
- Unit Komputer: `INIT-KOM-2026-0001`
- Unit Monitor: `INIT-MON-2026-0008`
- Unit Jaringan: `INIT-NET-2026-0003`

#### Tampilan Stiker Label:
- Header: Logo resmi **PT INIT Solusi Digital**.
- Body Kiri: **Nama Aset** dan **Kode Identitas Unik** (teks terbaca manusia).
- Body Kanan: Gambar **QR Code** resolusi tajam yang siap dipindai kamera.

---

### SUB-PROSES 4: PENEMPATAN, ALOKASI & PENANGGUNG JAWAB

```mermaid
sequenceDiagram
    autonumber
    actor M as Manajemen
    participant S as Sistem Web Aset
    actor K as Karyawan (Pemegang Aset)

    M->>S: Buka Detail Unit Aset
    M->>S: Pilih Lokasi Ruangan (misal: 'Ruang Kerja Lt. 1')
    M->>S: Tetapkan Karyawan Penanggung Jawab (User ID Karyawan)
    S-->>M: Update Status Unit: 'Aktif'
    M->>K: Serahkan Fisik Barang & Tunjukkan Label QR Code
    K->>S: Karyawan scan QR Code via HP untuk memverifikasi data penugasan
```

#### Langkah Kerja:
1. **Penugasan**: Manajemen menetapkan apakah unit ditempatkan sebagai fasilitas bersama di ruangan tertentu (misal: Router, AC) atau diserahkan khusus kepada seorang karyawan (misal: Laptop kerja).
2. **Pembaruan Sistem**: Manajemen memilih nama akun Karyawan pada field `penanggung_jawab_user_id`.
3. **Serah Terima**: Barang fisik diserahkan kepada Karyawan dengan stiker QR yang telah terpasang.

---

### SUB-PROSES 5: PEMINDAIAN (SCANNING) & AUDIT LAPANGAN

```mermaid
graph TD
    A([Pengguna Membuka Web di HP / Laptop]) --> B[Buka Menu 'Scan QR' via Kamera Browser]
    B --> C[Arahkan Lensa Kamera ke Stiker QR Code Aset]
    C --> D[Sistem Scan Mendeteksi QR & Mengekstrak URL Aset]
    D --> E{Apakah Pengguna Sudah Login?}
    E -- Belum Login --> F[Arahkan Pengguna ke Form Login]
    F --> G[Setelah Login Berhasil, Redirect ke URL Aset Tersebut]
    
    E -- Sudah Login --> H{Identifikasi Peran / Role Akun}
    
    H -- Peran: Karyawan --> I[Tampilan Detail Terbatas & Publik]
    I --> I1[Melihat: Nama Aset, Kode, Kategori, Kondisi, Lokasi, PIC]
    I --> I2[Proteksi Keamanan: Harga Beli, Biaya Servis, & Nota Disembunyikan]
    
    H -- Peran: Manajemen --> J[Tampilan Detail Lengkap Administrator]
    J --> J1[Melihat: Seluruh Data Fisik + Riwayat Servis Lengkap + Nilai Pembelian]
    J --> J2[Akses Tombol Operasional: Edit Data, Cetak Label, Tambah Servis]
```

#### Prinsip Keamanan Akses:
1. **Bebas Akses Luar**: Orang luar kantor yang memindai QR Code tidak akan bisa melihat data karena langsung dihadang oleh sistem login.
2. **Pemisahan Finansial**: Karyawan hanya dapat melihat status kondisi dan lokasi kerja. Biaya pembelian dan histori pengeluaran pemeliharaan dibatasi hanya untuk Manajemen di level *Laravel Authorization Policy*.

---

### SUB-PROSES 6: PEMELIHARAAN & PERBAIKAN ASET (MAINTENANCE LIFECYCLE)

```mermaid
graph TD
    A([Aset Mengalami Kendala / Tiba Jadwal Servis Rutin]) --> B[Manajemen Menerima Laporan Kerusakan dari Karyawan]
    B --> C[Manajemen Buka Detail Aset -> Tambah Riwayat Maintenance]
    C --> D[Input Jenis Pemeliharaan: 'Perbaikan Kerusakan' / 'Rutin']
    D --> E[Input Deskripsi Kendala & Set Status 'Dalam Proses']
    E --> F[Status Aset Otomatis Berubah menjadi 'Dalam Perbaikan']
    
    F --> G[Proses Perbaikan Fisik Berjalan Teknisi Internal / Servis Luar]
    
    G --> H[Perbaikan Selesai: Manajemen Buka Form Maintenance]
    H --> I[Input Tindakan yang Dilakukan, Nama Teknisi, & Total Biaya]
    I --> J[Unggah Foto Bukti Selesai Servis / Kuitansi Biaya]
    J --> K[Perbarui Kondisi Aset: 'Baik' / 'Rusak Ringan']
    K --> L[Tentukan Jadwal Servis Rutin Berikutnya jika ada]
    L --> M[Simpan: Status Aset Kembali Menjadi 'Aktif']
    M --> N([Catatan Tersimpan di Riwayat Maintenance Unit Aset])
```

#### Klasifikasi Kondisi Aset:
- **Baik**: Unit prima dan siap dipakai tanpa kendala.
- **Rusak Ringan**: Unit masih berfungsi namun ada kekurangan minor.
- **Dalam Perbaikan**: Unit sedang dalam penanganan teknisi (tidak dapat digunakan).
- **Tidak Layak Pakai**: Unit rusak permanen / biaya servis tidak sebanding dengan nilai barang.

---

### SUB-PROSES 7: PENGARSIPAN ASET USANG (DISPOSAL VIA SOFT DELETE)

```mermaid
graph TD
    A([Aset Ditetapkan 'Tidak Layak Pakai' / Rusak Total]) --> B[Manajemen Membuka Halaman Aset]
    B --> C[Klik Tombol 'Arsipkan / Hapus' Aset]
    C --> D[Sistem Menampilkan Dialog Konfirmasi Pengarsipan]
    D --> E[Sistem Menerapkan Soft Delete: Mengisi Kolom deleted_at]
    E --> F[Unit Aset Otomatis Hilang dari Daftar Operasional Aktif]
    F --> G[Data Historis Pengadaan, Pembelian, & Servis Tetap Tersimpan Utuh]
    G --> H([Integritas Data Laporan Keuangan Masa Lalu Terjaga])
```

---

### SUB-PROSES 8: PEMANTAUAN DASHBOARD & LAPORAN REKAPITULASI

```mermaid
graph TD
    A([Manajemen Mengakses Menu Laporan / Dashboard]) --> B{Pilih Fitur}
    
    B -->|Dashboard Analitik| C[Ringkasan Statistik Real-Time]
    C --> C1[Total Unit Aset Kantor]
    C --> C2[Rasio Kondisi: Baik vs Rusak vs Dalam Servis]
    C --> C3[Akumulasi Nilai Aset Kantor]
    C --> C4[Notifikasi Aset Mendekati Jadwal Servis]
    
    B -->|Laporan Rekapitulasi| D[Tabel Rekapitulasi Dinamis]
    D --> D1[Filter Berdasarkan Rentang Tanggal Perolehan]
    D --> D2[Filter Berdasarkan Kategori & Lokasi Ruangan]
    D --> D3[Ekspor / Cetak Rekapitulasi untuk Evaluasi Internal]
```

---

## 5. PENANGANAN KASUS KHUSUS OPERASIONAL (EDGE CASES)

| Skenario Khusus | Masalah / Kondisi | Solusi Standar Operasional Sistem |
| :--- | :--- | :--- |
| **1. Stiker QR Tergores / Rusak Fisik** | Kamera smartphone gagal membaca kode QR. | Karyawan/Manajemen membaca kode teks yang tertera di stiker (misal: `INIT-KOM-2026-0001`) dan mencarinya di kolom pencarian aplikasi. Manajemen mencetak stiker baru via tombol *Cetak Ulang Label*. |
| **2. Pemindahan Lokasi Barang Antar Ruangan** | Lokasi fisik barang berpindah ruangan. | Manajemen cukup memindai QR Code di unit tersebut, klik **Ubah Data**, ganti field lokasi ke ruangan baru, lalu simpan. |
| **3. Rotasi Staf / Karyawan Resign** | Aset yang dipegang harus dialihkan. | Manajemen memeriksa fisik unit dengan scan QR, memastikan kondisi baik, lalu memperbarui data `penanggung_jawab_user_id` ke karyawan pengganti. |
| **4. Scan oleh Pihak Luar / Non-Karyawan** | Orang tak dikenal mencoba memindai stiker aset. | Sistem langsung menolak dan mengalihkan ke form login. Data aset internal tidak akan pernah terbuka tanpa akun valid. |

---

## 6. KESIMPULAN

Seluruh rancangan alur proses bisnis ini secara konsisten hanya melibatkan **2 peran pengguna (Manajemen dan Karyawan)**. Dokumen ini selaras 100% dengan dokumen [PRD.md](file:///d:/PA/Sistem%20Aset/PRD.md) dan siap digunakan sebagai dasar perancangan database (ERD), controller, serta hak akses pada aplikasi Laravel.

---
*Dokumen resmi alur kerja sistem informasi manajemen aset internal PT INIT Solusi Digital.*
