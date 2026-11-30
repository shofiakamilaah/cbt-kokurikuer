# Buku Panduan Pengguna (User Manual)
## Sistem Informasi Kokurikuler SMK Wikrama Bogor

---

## Daftar Isi
1. [Pendahuluan & Gambaran Umum](#1-pendahuluan--gambaran-umum)
2. [Akses Sistem & Autentikasi](#2-akses-sistem--autentikasi)
   - [2.1 Halaman Depan (Landing Page)](#21-halaman-depan-landing-page)
   - [2.2 Halaman Masuk (Login)](#22-halaman-masuk-login)
   - [2.3 Manajemen Profil & Ganti Kata Sandi](#23-manajemen-profil--ganti-kata-sandi)
3. [Panduan Guru & Pembina Kokurikuler](#3-panduan-guru--pembina-kokurikuler)
   - [3.1 Dashboard Guru & Monitoring Realtime](#31-dashboard-guru--monitoring-realtime)
   - [3.2 Penugasan Rombel & Siswa (Kebersihan / Kantin)](#32-penugasan-rombel--siswa-kebersihan--kantin)
   - [3.3 Penugasan Piket Toilet](#33-penugasan-piket-toilet)
   - [3.4 Rekap & Pencatatan Absensi Siswa](#34-rekap--pencatatan-absensi-siswa)
4. [Panduan Siswa](#4-panduan-siswa)
   - [4.1 Beranda Siswa & Pengingat Piket Toilet](#41-beranda-siswa--pengingat-piket-toilet)
   - [4.2 Petugas Kebersihan: Denah Lantai & Pengantaran Tempat Sampah](#42-petugas-kebersihan-denah-lantai--pengantaran-tempat-sampah)
   - [4.3 Petugas Kebersihan: Cek & Verifikasi Toilet Jam 12](#43-petugas-kebersihan-cek--verifikasi-toilet-jam-12)
   - [4.4 Petugas Kebersihan: Pemilahan Sampah (Trigger Otomatis)](#44-petugas-kebersihan-pemilahan-sampah-trigger-otomatis)
   - [4.5 Petugas Kebersihan: Catatan Kegiatan (Activity Log)](#45-petugas-kebersihan-catatan-kegiatan-activity-log)
   - [4.6 Petugas Kebersihan: Pengumpulan Limbah (Rabu)](#46-petugas-kebersihan-pengumpulan-limbah-rabu)
   - [4.7 Petugas Kantin: Pencatatan Penjualan & Sisa Stok](#47-petugas-kantin-pencatatan-penjualan--sisa-stok)
5. [Spesifikasi Format Berkas Impor (CSV / Excel)](#5-spesifikasi-format-berkas-impor-csv--excel)
6. [Tanya Jawab & Bantuan (FAQ)](#6-tanya-jawab--bantuan-faq)

---

## 1. Pendahuluan & Gambaran Umum

Sistem Informasi Kokurikuler SMK Wikrama Bogor adalah aplikasi berbasis web yang dirancang untuk mengelola, memantau, dan mendokumentasikan kegiatan kokurikuler harian siswa, meliputi:
- **Jadwal & Penugasan Siswa:** Mengatur giliran rombel dan penugasan per bidang tugas (Kebersihan Gedung & Penjaga Kantin).
- **Penugasan Piket Toilet Harian:** Menugaskan siswa secara spesifik untuk membersihkan toilet tertentu lengkap dengan notifikasi pengingat otomatis di dashboard siswa.
- **Monitoring & Absensi:** Memantau absensi siswa yang bertugas setiap hari secara transparan.
- **Operasional Kebersihan:** Pencatatan verifikasi kebersihan toilet pada jam 12:00 siang, penimbangan dan pemilahan sampah dengan perhitungan otomatis, serta log kegiatan harian.
- **Pencatatan Penjualan Kantin:** Pencatatan omset, jumlah barang terjual, dan sisa stok kantin pada akhir jam operasional.

### Peran Pengguna (User Roles)
| Role | Hak Akses Utama |
|---|---|
| **Guru / Pembina** (`teacher`) | Mengatur jadwal rombel, mengimpor/menambah siswa, mengelola penugasan piket toilet, memverifikasi absensi, serta memonitor seluruh laporan operasional. |
| **Siswa** (`student`) | Melihat tugas aktif dan pengingat piket toilet harian di dashboard, mengisi verifikasi toilet jam 12, mencatat timbangan pemilahan sampah, mengisi catatan kegiatan, serta mengisi penjualan kantin. |

---

## 2. Akses Sistem & Autentikasi

### 2.1 Halaman Depan (Landing Page)
Halaman depan menyajikan informasi umum seputar kegiatan kokurikuler, alur kegiatan, dan tombol pintas untuk masuk ke dalam sistem.

![01 Landing Page](docs/manual/images/01_landing_page.png)

1. Buka browser (Chrome, Edge, dsb) lalu akses alamat aplikasi: `http://127.0.0.1:8000` (atau domain sekolah).
2. Klik tombol **Masuk** di pojok kanan atas untuk menuju formulir login.

---

### 2.2 Halaman Masuk (Login)
Semua pengguna masuk menggunakan akun yang telah didaftarkan.

![02 Login Page](docs/manual/images/02_login_page.png)

- **Untuk Guru / Pembina:**
  - Masukkan **Email** (contoh: `guru@example.com` atau email sekolah).
  - Masukkan **Kata Sandi**.
  - Klik tombol **Masuk**.
- **Untuk Siswa:**
  - Siswa dapat masuk menggunakan **NIS** (atau email berbasis NIS contoh `12511074@wikrama.test`).
  - Masukkan **Kata Sandi** (secara default adalah nomor NIS siswa masing-masing).
  - Klik tombol **Masuk**.

> [!TIP]
> Jika siswa baru pertama kali login, disarankan segera memperbarui kata sandi di menu **Edit Profil**.

---

### 2.3 Manajemen Profil & Ganti Kata Sandi
Pengguna dapat memperbarui nama, alamat email, foto profil, dan kata sandi akun mereka. Tampilan formulir berada rapi di tengah halaman.

![07 Edit Profil](docs/manual/images/07_edit_profil.png)

**Langkah-langkah Edit Profil:**
1. Klik nama akun atau ikon profil di bilah navigasi kanan atas, lalu pilih **Edit Profil**.
2. Untuk mengganti foto profil: Klik **Choose File** dan pilih foto dengan format JPG/PNG (maksimal 2MB).
3. Ubah **Nama** atau **Email** jika diperlukan.
4. **Mengganti Kata Sandi:**
   - Masukkan **Kata Sandi Saat Ini**.
   - Masukkan **Kata Sandi Baru** (minimal 8 karakter).
   - Masukkan kembali pada **Konfirmasi Kata Sandi Baru**.
5. Klik **Simpan Perubahan**.

---

## 3. Panduan Guru & Pembina Kokurikuler

### 3.1 Dashboard Guru & Monitoring Realtime
Dashboard guru menyajikan ringkasan statistik keterlaksanaan kegiatan pada hari aktif secara langsung.

![03 Dashboard Guru](docs/manual/images/03_dashboard_guru.png)

**Fitur pada Dashboard Guru:**
- **Rombel Bertugas Hari Ini:** Menampilkan jumlah rombel yang sedang bertugas hari ini.
- **Petugas Hadir:** Persentase atau rasio petugas yang telah terkonfirmasi hadir melalui absensi.
- **Progress Pengantaran Sampah:** Melacak persentase ruangan kelas yang sampahnya telah diangkut ke tempat pembuangan/pemilahan.
- **Pengumpulan Rabu:** Menampilkan status pengumpulan khusus berkala.
- **Tabel Rekap Penugasan Hari Ini:** Memuat daftar nama siswa, rombel, dan penugasan yang aktif pada hari tersebut.

---

### 3.2 Penugasan Rombel & Siswa (Kebersihan / Kantin)
Halaman ini digunakan oleh guru untuk menyusun jadwal giliran rombel per semester, menambahkan rombel bertugas (bisa beberapa rombel bertugas bersamaan), mengimpor data siswa per rombel, serta mengunduh arsip penugasan.

![04 Penugasan Siswa](docs/manual/images/04_penugasan_siswa.png)

#### A. Membuat Jadwal Rombel Otomatis atau Menugaskan Rombel Baru
1. Pilih **Semester** aktif pada dropdown (contoh: *Semester 1 TA 2026/2027*).
2. Terdapat tombol aksi di sebelah kanan:
   - **Arsip Hari Ini:** Menyimpan snapshot penugasan hari ini ke arsip permanen.
   - **Export Excel:** Mengunduh seluruh daftar penugasan rombel dan siswa dalam format spreadsheet (.xlsx / .csv).
   - **+ Tugaskan Rombel Baru:** Klik untuk menambahkan rombel tertentu pada tanggal penugasan yang diinginkan. Fitur ini memungkinkan dua atau lebih rombel (contoh: **DKV X-1** dan **PPLG X-1**) bertugas bersamaan pada hari yang sama.

#### B. Mengunggah Siswa Petugas Kebersihan & Petugas Kantin
Pada kartu rombel yang telah dijadwalkan:
1. Klik tombol **Unggah Kebersihan** untuk memasukkan daftar siswa yang bertugas kebersihan gedung, ATAU klik **Unggah Petugas Kantin** untuk siswa yang menjaga kantin.
2. Unggah berkas berformat CSV / TXT dengan struktur:
   ```text
   nis;nama;rombel;rayon;tugas
   ```
   *Contoh isi baris:*
   ```text
   1251136;shofia kamilah wahyudi;PPLG X-1;Ciawi-4;kebersihan gedung siliwangi
   ```
3. Klik **Unggah dan Simpan**. Sistem akan secara otomatis mendaftarkan akun siswa jika belum ada dan memetakan penugasannya ke rombel terkait.

---

### 3.3 Penugasan Piket Toilet
Menu ini memungkinkan guru menugaskan siswa spesifik untuk bertanggung jawab atas kebersihan toilet tertentu setiap harinya.

![05 Penugasan Piket Toilet](docs/manual/images/05_penugasan_piket_toilet.png)

#### Cara Impor Data Siswa Piket Toilet:
1. Klik tombol **Import File** di bagian kanan atas halaman Penugasan Piket Toilet.
2. Dialog modal akan muncul:
   - Tidak perlu mengisi tanggal mulai manual; cukup siapkan berkas Excel/CSV.
   - Format baris berkas CSV (pemisah titik koma `;` atau koma `,`):
     ```text
     nis;nama;rombel;rayon;toilet mana;tugas
     ```
     *Contoh:*
     ```text
     12511074;abdul;DKV XI-3;Ciawi-5;toilet mewah no 3;tugas a
     ```
3. Klik **Unggah dan Simpan**.
4. Sistem akan otomatis memperbarui penugasan siswa terkait. Ketika siswa tersebut login ke akunnya, pengingat lokasi toilet dan tugasnya akan langsung tampil di berandanya.

---

### 3.4 Rekap & Pencatatan Absensi Siswa
Guru dapat melakukan pengecekan kehadiran siswa petugas kokurikuler harian secara cepat.

![06 Absensi Siswa](docs/manual/images/06_absensi_siswa.png)

**Langkah-langkah Pencatatan Absensi:**
1. Pilih **Tanggal** dan pilih **Rombel** yang bertugas.
2. Daftar siswa yang bertugas pada hari tersebut akan dimuat secara otomatis.
3. Klik tombol status kehadiran untuk masing-masing siswa:
   - <span style="color:#10b981;font-weight:bold;">Hadir</span>: Siswa mengikuti tugas kokurikuler.
   - <span style="color:#3b82f6;font-weight:bold;">Izin</span>: Siswa memiliki surat izin yang sah.
   - <span style="color:#f59e0b;font-weight:bold;">Sakit</span>: Siswa berhalangan hadir karena sakit.
   - <span style="color:#ef4444;font-weight:bold;">Alpa</span>: Siswa tidak hadir tanpa keterangan.
4. Kartu statistik di bagian atas halaman (*Hadir, Izin, Sakit, Alpa, Belum Dicatat*) akan otomatis terhitung secara realtime.

---

## 4. Panduan Siswa

### 4.1 Beranda Siswa & Pengingat Piket Toilet
Saat siswa masuk ke dalam sistem, halaman beranda akan langsung menampilkan ringkasan informasi dan **Pengingat Piket Toilet** jika siswa memiliki jadwal penugasan pada hari tersebut.

![08 Beranda Siswa Pengingat](docs/manual/images/08_beranda_siswa_pengingat.png)

> [!IMPORTANT]
> **Banner Pengingat Piket Toilet:**
> Banner biru/hijau di bagian atas beranda menginfokan secara spesifik:
> - **Lokasi Toilet:** Contoh: *Toilet Mewah No 3*
> - **Deskripsi Tugas:** Contoh: *Membersihkan wastafel, menguras bak air, mengepel lantai toilet (tugas a)*
> - **Waktu Pelaksanaan:** Hari dan tanggal bertugas.

Di bagian bawah pengingat, siswa dapat mengakses menu operasional sesuai peran tugasnya: **Cek Toilet Jam 12**, **Pemilahan Sampah**, **Catatan Kegiatan**, dan **Penjualan Kantin**.

---

### 4.2 Petugas Kebersihan: Denah Lantai & Pengantaran Tempat Sampah
Petugas kebersihan menggunakan menu **Denah Lantai** untuk melacak dan menandai ruangan mana saja yang tempat sampahnya sudah diangkut atau diantar kembali ke ruangannya masing-masing.

![13 Denah Lantai](docs/manual/images/13_denah_lantai.png)

**Cara Menggunakan Denah Lantai:**
1. Pilih tab **Lantai Gedung** di bagian atas halaman (misal: *Lantai 1*, *Lantai 2*, dst). Pada masing-masing tab tertera indikator progres pengantaran (contoh: `4 / 12`).
2. Klik pada kotak ruangan di area denah untuk menandai tempat sampah di ruangan tersebut **Sudah Diantar** (berubah warna menjadi hijau).
3. Klik kembali kotak ruangan jika ingin membatalkan status pengantaran.

---

### 4.3 Petugas Kebersihan: Cek & Verifikasi Toilet Jam 12
Petugas kebersihan wajib melakukan inspeksi kondisi toilet pada pukul 12:00 siang untuk memastikan toilet tetap bersih dan higienis setelah digunakan pada jam istirahat.

![09 Petugas Kebersihan Toilet Jam 12](docs/manual/images/09_petugas_kebersihan_toilet_jam12.png)

**Cara Pengisian Form Verifikasi Toilet:**
1. Pilih **Lantai Gedung** dan **Toilet** yang diperiksa.
2. Centang indikator kebersihan:
   - [x] Lantai kering dan tidak licin
   - [x] Kloset bersih dan berfungsi normal
   - [x] Wastafel & cermin bersih bebas noda
   - [x] Tempat sampah tidak meluap
   - [x] Sabun & air tersedia cukup
3. Tuliskan **Catatan Tambahan** jika ada kendala (misal: *Kran wastafel nomor 2 sedikit bocor*).
4. Klik **Simpan Laporan**.

---

### 4.4 Petugas Kebersihan: Pemilahan Sampah (Trigger Otomatis)
Siswa petugas kebersihan mencatat berat sampah harian yang telah dipilah dari ruang-ruang kelas.

![10 Pemilahan Sampah](docs/manual/images/10_pemilahan_sampah.png)

**Langkah-langkah Pencatatan:**
1. Masukkan berat sampah **Organik (kg)** (contoh: daun, sisa makanan).
2. Masukkan berat sampah **Anorganik (kg)** (contoh: botol plastik, kertas, kardus).
3. Masukkan berat sampah **Residu (kg)** (contoh: plastik kemasan yang tidak dapat didaur ulang).
4. Masukkan **Catatan Petugas** jika ada informasi tambahan.
5. Klik **Simpan Data Sampah**.

> [!NOTE]
> Sistem dilengkapi dengan **MySQL Database Trigger** (`calculate_total_waste`). Nilai **Total Berat (kg)** akan dihitung dan divalidasi secara otomatis di sisi basis data sebelum data disimpan ke disk, menjamin konsistensi angka dan integritas data 100%.

---

### 4.5 Petugas Kebersihan: Catatan Kegiatan (Activity Log)
Karena operasional kebersihan tidak memiliki transaksi penjualan, siswa mendokumentasikan pekerjaan fisik yang diselesaikan melalui Catatan Kegiatan.

![11 Catatan Kegiatan](docs/manual/images/11_catatan_kegiatan.png)

**Langkah-langkah Input Catatan Kegiatan:**
1. Masukkan **Waktu / Jam Kegiatan** (contoh: *07:15 - 08:00*).
2. Pilih **Area / Lokasi Kerja** (contoh: *Area Koridor Lantai 2 Gedung Siliwangi*).
3. Tulis **Uraian Aktivitas** (contoh: *Menyapu dan mengepel lorong, mengosongkan 6 tempat sampah ruangan, serta merapikan tempat duduk koridor*).
4. Unggah **Foto Dokumentasi Kegiatan** (opsional / jika diwajibkan oleh pembina).
5. Klik **Kirim Catatan**. Seluruh riwayat catatan hari ini akan tersusun rapi di tabel sebelah kanan.

---

### 4.6 Petugas Kebersihan: Pengumpulan Limbah (Rabu)
Menu **Pengumpulan Limbah** digunakan oleh petugas kebersihan untuk mencatat penyetoran limbah rumah tangga seperti minyak jelantah dan cangkang telur dari siswa setiap hari Rabu.

![14 Pengumpulan Limbah](docs/manual/images/14_pengumpulan_limbah.png)

**Langkah-langkah Pencatatan Setoran Limbah:**
1. Masukkan minimal 3 digit **NIS siswa penyetor** di kolom pencarian, lalu klik **Cari Siswa**.
2. Pada daftar hasil pencarian siswa, pilih jenis limbah yang disetor (**Minyak Jelantah** atau **Cangkang Telur**), masukkan jumlah/takaran, lalu klik simpan.
3. Riwayat penyetoran limbah hari ini akan tercatat langsung dan dapat diarsipkan atau diekspor melalui tombol di pojok kanan atas.

---

### 4.7 Petugas Kantin: Pencatatan Penjualan & Sisa Stok
Siswa yang bertugas di unit kantin mencatat rekapitulasi penjualan di penghujung hari operasional.

![12 Penjualan Kantin](docs/manual/images/12_penjualan_kantin.png)

**Langkah-langkah Pencatatan Penjualan:**
1. Pilih **Nama Kantin / Stand** yang dijaga.
2. Masukkan **Nama Produk / Makanan** (contoh: *Roti Bakar Coklat*).
3. Masukkan **Harga Satuan (Rp)**.
4. Masukkan **Jumlah Terjual (Qty)**. Sistem akan langsung mengalkulasi total pendapatan penjualan.
5. Masukkan **Sisa Stok Akhir Hari** sebagai bahan evaluasi persiapan esok hari.
6. Tuliskan **Catatan / Keterangan Kasir** bila ada.
7. Klik **Simpan Penjualan**. Data akan otomatis terakumulasi dalam rekap omset harian.

---

## 5. Spesifikasi Format Berkas Impor (CSV / Excel)

Untuk mempercepat pendaftaran dan penjadwalan, sistem menyediakan fasilitas unggah berkas teks / spreadsheet dengan spesifikasi berikut:

### Format A: Penugasan Siswa Rombel (Kebersihan / Kantin)
Gunakan pemisah titik koma (`;`) atau koma (`,`):
```csv
nis;nama;rombel;rayon;tugas
1251136;shofia kamilah wahyudi;PPLG X-1;Ciawi-4;kebersihan gedung siliwangi
1251137;muhammad fajar;PPLG X-1;Cisarua-2;petugas kantin sehat 1
```

### Format B: Penugasan Piket Toilet Harian
```csv
nis;nama;rombel;rayon;toilet mana;tugas
12511074;abdul;DKV XI-3;Ciawi-5;toilet mewah no 3;tugas a
12511075;bambang;DKV XI-3;Sukasari-1;toilet gedung baru lt 2;membersihkan kaca dan lantai
```

> [!TIP]
> - Baris judul (header) akan diabaikan secara otomatis oleh sistem.
> - Jika data siswa belum terdaftar di tabel pengguna (`users`), sistem akan mendaftarkan akun baru secara otomatis dengan password awal sama dengan NIS.

---

## 6. Tanya Jawab & Bantuan (FAQ)

**Q1: Mengapa dua rombel tidak bisa dijadwalkan pada hari yang sama sebelumnya?**
> Sistem versi terbaru kini telah mendukung multi-rombel harian tanpa batas kuota kaku. Guru dapat menggunakan tombol **+ Tugaskan Rombel Baru** di halaman Penugasan untuk menugaskan beberapa rombel sekaligus (misal DKV X-1 dan PPLG X-1).

**Q2: Bagaimana jika siswa lupa kata sandi akunnya?**
> Guru atau pembina dapat mereset kata sandi siswa kembali ke default (sama dengan nomor NIS siswa) melalui menu data siswa atau langsung meminta siswa menghubungi administrator sekolah.

**Q3: Kapan waktu terbaik untuk melakukan verifikasi toilet jam 12?**
> Form verifikasi toilet disarankan diisi antara pukul **11:45 hingga 12:30 WIB** setelah jam istirahat pertama berakhir agar kondisi riil toilet dapat termonitor secara akurat.

**Q4: Apakah data pemilahan sampah bisa diedit jika ada kesalahan timbangan?**
> Data yang telah tersimpan dapat diedit oleh petugas yang bersangkutan selama hari tanggal penugasan masih aktif. Setiap perubahan angka berat akan memicu pembaruan otomatis pada total berat melalui database trigger.

---
*Buku Panduan Pengguna ini disusun secara resmi untuk operasional Tim Kokurikuler SMK Wikrama Bogor.*
