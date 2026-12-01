# BERSERI USER MANUAL
**BERSERI (Bersih, Sehat, Asri) — Sistem Informasi Manajemen Kokurikuler & Pembiasaan SMK Wikrama Bogor**

---

## KATA PENGANTAR

Puji dan syukur kehadirat Allah SWT atas segala rahmat, karunia, serta hidayah-Nya sehingga **Buku Panduan Pengguna (User Manual) BERSERI (Bersih, Sehat, Asri) – Sistem Informasi Manajemen Kokurikuler SMK Wikrama Bogor** ini dapat diselesaikan dengan baik.

**BERSERI** merupakan sistem informasi berbasis web yang dikembangkan untuk mendukung kebutuhan warga SMK Wikrama Bogor dalam pengelolaan, pemantauan, dan pendokumentasian kegiatan kokurikuler siswa kelas X, XI, dan XII secara efektif, terstruktur, dan terdokumentasi. Sistem ini hadir sebagai solusi digitalisasi operasional sekolah yang sebelumnya dilakukan secara manual, mencakup penugasan harian siswa, absensi petugas, piket kebersihan gedung dan denah pengantaran tempat sampah, verifikasi piket toilet jam 12:00 WIB, penimbangan pemilahan sampah, pengumpulan limbah Rabu (minyak jelantah dan cangkang telur), hingga pencatatan penjualan unit kantin sekolah.

Melalui **BERSERI**, guru dan pembina dapat menjadwalkan rombel bertugas s epanjang semester, mengatur siswa petugas kebersihan, kantin, maupun piket toilet, serta merekap absensi dan mengekspor laporan dalam format Excel/CSV. Di sisi lain, sistem secara otomatis mengatur hak akses (middleware) berdasarkan jadwal harian: siswa hanya mendapatkan menu tugas pada hari kerja sesuai jadwalnya, sedangkan pada hari di luar jadwal maupun akhir pekan (Sabtu & Minggu), peran siswa otomatis kembali normal.

Buku Panduan Pengguna ini disusun sebagai acuan resmi bagi seluruh pengguna—baik Guru/Pembina maupun Siswa—dalam mengoperasikan aplikasi **BERSERI**. Setiap bagian dilengkapi dengan penjelasan terstruktur, diagram alur program (*flowchart*), serta tangkapan layar (*screenshot*) terbaru lengkap dengan penanda bernomor dan tampilan jendela modal untuk memudahkan pemahaman pengguna.

Akhir kata, semoga Buku Panduan Pengguna **BERSERI** ini dapat memberikan manfaat optimal bagi kelancaran program Sekolah Adiwiyata dan pembiasaan karakter peduli lingkungan di SMK Wikrama Bogor.

---

## Daftar Isi

1. [Aplikasi BERSERI (Bersih, Sehat, Asri)](#aplikasi-berseri-bersih-sehat-asri)
2. [User / Pengguna Aplikasi](#user--pengguna-aplikasi)
3. [Alur Program](#alur-program)
4. [Interface Aplikasi](#interface-aplikasi)
   - [1. Halaman Depan (Landing Page)](#1-halaman-depan-landing-page)
   - [2. Register User](#2-register-user)
   - [3. Login User](#3-login-user)
   - [4. Logout Sistem](#4-logout-sistem)
   - [5. User Guru / Pembina (Admin)](#5-user-guru--pembina-admin)
     - [a. Penugasan Siswa & Rombel](#a-penugasan-siswa--rombel)
     - [b. Penugasan Piket Toilet](#b-penugasan-piket-toilet)
     - [c. Absensi Siswa Kokurikuler](#c-absensi-siswa-kokurikuler)
     - [d. Profil, Arsip Harian & Edit Profil](#d-profil-arsip-harian--edit-profil)
   - [6. User Siswa (Students)](#6-user-siswa-students)
     - [a. Beranda Siswa & Pengingat Piket Toilet](#a-beranda-siswa--pengingat-piket-toilet)
     - [b. Panel Tugas Hari Ini](#b-panel-tugas-hari-ini)
     - [c. Petugas Kebersihan: Denah Lantai & Tempat Sampah](#c-petugas-kebersihan-denah-lantai--tempat-sampah)
     - [d. Petugas Kebersihan: Pencatatan Piket Toilet Jam 12](#d-petugas-kebersihan-pencatatan-piket-toilet-jam-12)
     - [e. Petugas Kebersihan: Pemilahan Sampah](#e-petugas-kebersihan-pemilahan-sampah)
     - [f. Petugas Kebersihan: Catatan Kegiatan](#f-petugas-kebersihan-catatan-kegiatan)
     - [g. Petugas Kebersihan: Pengumpulan Limbah (Rabu)](#g-petugas-kebersihan-pengumpulan-limbah-rabu)
     - [h. Petugas Kantin: Pencatatan Penjualan (Arsip Pribadi)](#h-petugas-kantin-pencatatan-penjualan-arsip-pribadi)
     - [i. Contoh Hasil Export Excel (.csv)](#i-contoh-hasil-export-excel-csv)
5. [Spesifikasi Berkas Impor & Arsitektur Database (ERD)](#spesifikasi-berkas-impor--arsitektur-database-erd)

---

## Aplikasi BERSERI (Bersih, Sehat, Asri)

**BERSERI (Bersih, Sehat, Asri)** adalah aplikasi web manajemen kokurikuler yang membantu proses pengelolaan, penjadwalan, pengawasan, dan pelaporan aktivitas kebersihan serta kantin sekolah secara terintegrasi di lingkungan SMK Wikrama Bogor.

Keunggulan dan mekanisme utama **BERSERI**:
- **Penjadwalan & Rotasi Harian Otomatis**: Guru menugaskan rombel kelas X beserta daftar petugas kebersihan/kantin per semester. Siswa hanya berstatus sebagai petugas pada tanggal yang telah dijadwalkan; di hari kerja lain atau di hari libur akhir pekan (Sabtu & Minggu), menu petugas otomatis dinonaktifkan.
- **Manajemen Piket Toilet Jam 12**: Mendukung penugasan siswa kelas X, XI, maupun XII untuk piket toilet spesifik, disertai pengingat otomatis di beranda siswa dan verifikasi penyelesaian pukul 12:00 WIB oleh petugas kebersihan.
- **Pemetaan Denah Lantai & Pemilahan Sampah**: Pencatatan pengantaran tempat sampah per ruangan pada 4 lantai gedung serta pencatatan berat sampah organik, non-organik, dan residu yang dilengkapi transaksi basis data.
- **Pencatatan Penjualan Kantin Berbasis Arsip Pribadi**: Petugas memilih bagian kantin, menginput stok awal dan **sisa stok akhir**, sehingga sistem otomatis menghitung jumlah terjual (`Stok Awal - Sisa Stok`) dan omset tanpa bentrok data antar petugas.
- **Ekspor Laporan Excel/CSV**: Tersedia di 7 modul utama (Penugasan, Absensi Siswa, Piket Toilet, Pemilahan Sampah, Catatan Kegiatan, Pengumpulan Limbah, dan Penjualan Kantin).

---

## User / Pengguna Aplikasi

Aplikasi **BERSERI** memiliki tingkatan hak akses pengguna (*Role & Middleware*) sebagai berikut:

1. **User Guru / Pembina (`teacher`)**
   - Mengelola penugasan semester rombel kelas X (membuat jadwal, menambah rombel baru, menambah/mengedit/menghapus siswa, serta mengimpor daftar petugas kebersihan dan kantin via Excel/CSV).
   - Mengelola penugasan piket toilet siswa (impor Excel/CSV atau input manual).
   - Mencatat dan memantau absensi kehadiran siswa petugas setiap hari (`Hadir`, `Izin`, `Sakit`, `Alpa`).
   - Melihat arsip seluruh rombel dan mengekspor laporan Excel/CSV.
2. **User Siswa (`student`)**
   - **Siswa Petugas Kebersihan (`cleaning.officer`)**: Muncul otomatis pada hari tugasnya; mengakses *Tugas Hari Ini*, *Denah Lantai*, *Piket Toilet Jam 12*, *Pemilahan Sampah*, *Catatan Kegiatan*, dan *Pengumpulan Limbah*.
   - **Siswa Petugas Kantin (`canteen.officer`)**: Muncul otomatis pada hari tugasnya; mengakses *Tugas Hari Ini* dan *Pencatatan Penjualan Kantin*.
   - **Siswa Non-Petugas / Akhir Pekan**: Apabila siswa belum ditugaskan, sedang di luar hari tugasnya, atau sedang hari Sabtu/Minggu, siswa hanya melihat Beranda informasi umum, jadwal pengingat piket toilet (jika ada), dan profil pribadinya.

---

## Alur Program

Alur program / *Flowchart* kerja sistem pada aplikasi **BERSERI** adalah sebagai berikut:

```mermaid
flowchart TD
    A([Mulai / Akses Website BERSERI]) --> B{Sudah Punya Akun?}
    B -- Belum --> C[Halaman Register Siswa]
    C --> D[Login User]
    B -- Sudah --> D[Login User]
    D --> E{Cek Role Pengguna}
    E -- Guru / Pembina --> F[Penugasan Rombel & Siswa]
    F --> F1[Penugasan Piket Toilet]
    F --> F2[Absensi Siswa Harian]
    F2 --> G[Arsip & Export Excel]
    E -- Siswa --> H{Cek Jadwal Hari Ini & Bukan Sabtu/Minggu?}
    H -- Tidak Ada Jadwal / Libur --> I[Beranda Siswa & Pengingat Piket Toilet]
    H -- Tugas Kebersihan --> J[Navbar Petugas Kebersihan]
    J --> J1[Denah Lantai, Piket Toilet, Pemilahan Sampah, Catatan Kegiatan, Limbah Rabu]
    H -- Tugas Kantin --> K[Navbar Petugas Kantin]
    K --> K1[Pencatatan Penjualan: Pilih Kantin, Stok Awal - Sisa = Terjual]
    J1 --> G
    K1 --> G
    G --> L([Logout Sistem])
    I --> L
```

---

## Interface Aplikasi

### 1. Halaman Depan (Landing Page)

Halaman depan menampilkan ringkasan program kokurikuler **BERSERI**, daftar rombel yang sedang bertugas pada hari ini, serta statistik dampak kegiatan lingkungan secara publik.

![01 Landing Page](docs/manual/images/01_landing_page.png)

- Buka web browser (disarankan Google Chrome atau Microsoft Edge) dan akses alamat aplikasi **BERSERI**.
- Klik tombol **Masuk (1)** di pojok kanan atas atau tombol **Masuk ke akun (2)** di banner utama untuk masuk ke akun yang sudah terdaftar.
- Bagi siswa baru yang belum memiliki akun, klik tombol **Daftar sebagai siswa (3)** untuk menuju halaman pendaftaran.
- Pada sisi kanan banner terdapat kartu **Rombel bertugas hari ini (4)** yang menampilkan rombel yang dijadwalkan aktif pada hari tersebut.

---

### 2. Register User

Register User digunakan oleh siswa untuk membuat akun baru agar dapat mengakses sistem **BERSERI**.

![02 Register Page](docs/manual/images/02_register_page.png)

Proses pendaftaran akun siswa dilakukan dengan langkah sebagai berikut:
- Buka halaman **Daftar sebagai siswa**.
- Masukkan **Nama lengkap (1)** sesuai data sekolah.
- Masukkan **NIS (2)** siswa dengan benar.
- Pilih **Rombel (3)** kelas siswa saat ini.
- Masukkan alamat **Email (4)** aktif.
- Masukkan **Kata sandi (5)** minimal 8 karakter dan ulangi pada kolom **Ulangi kata sandi (6)**.
- Klik tombol **Daftar (7)** untuk menyelesaikan pembuatan akun.

---

### 3. Login User

Login User digunakan untuk masuk ke dalam sistem sesuai hak akses masing-masing (Guru/Pembina maupun Siswa).

![03 Login Page](docs/manual/images/03_login_page.png)

Proses masuk sistem dilakukan dengan langkah sebagai berikut:
- Masukkan **Email (1)** yang terdaftar.
- Masukkan **Kata sandi (2)**.
- Klik tombol **Masuk (3)**.
- Guru akan diarahkan langsung ke halaman **Penugasan Siswa**, sedangkan siswa akan diarahkan ke panel **Tugas Hari Ini** (jika sedang bertugas) atau **Beranda** (jika tidak bertugas hari ini).

---

### 4. Logout Sistem

Untuk mengakses profil atau keluar dari akun aplikasi **BERSERI**, gunakan area akun pada bilah navigasi kanan atas.

![04 Logout Navbar](docs/manual/images/04_logout_navbar.png)

- Klik ikon **Profil Pengguna (1)** di pojok kanan atas untuk membuka halaman Profil & Arsip Pribadi.
- Klik tombol **Keluar (2)** untuk melakukan *logout* dan mengakhiri sesi dengan aman.

---

### 5. User Guru / Pembina (Admin)

Halaman User Guru digunakan untuk mengelola seluruh penugasan kokurikuler siswa, piket toilet, dan absensi kehadiran.

#### a. Penugasan Siswa & Rombel

Halaman Penugasan digunakan untuk mengatur rombel yang bertugas per semester, mengelola daftar siswa di dalam rombel, mengunggah petugas kebersihan/kantin, serta membuat jadwal harian rombel.

![05 Guru Penugasan](docs/manual/images/05_guru_penugasan.png)

Pada halaman ini tersedia berbagai fitur:
- Pilih **Semester (1)** aktif untuk melihat daftar rombel yang bertugas pada semester tersebut.
- Klik **+ Tugaskan Rombel Baru (2)** untuk menjadwalkan rombel tambahan (mendukung lebih dari satu rombel bertugas di hari yang sama).
- Pada masing-masing kartu rombel terdapat aksi **+ Siswa (3)** untuk menambah siswa manual, **Ekspor Excel (4)** untuk mengunduh data siswa rombel, **Unggah Kebersihan (5)** untuk mengimpor petugas kebersihan, dan **Unggah Petugas Kantin (6)** untuk mengimpor petugas kantin.
- Buka *Detail siswa* lalu klik **Edit Siswa (7)** (atau *Hapus Siswa*) untuk memperbarui data siswa dan jenis tugasnya.
- Gunakan form **Buat Jadwal (8)** di bagian bawah untuk menjadwalkan rombel kelas 10 lainnya.

##### Modal: Tugaskan Rombel Baru
Setelah menekan tombol **+ Tugaskan Rombel Baru**, jendela modal akan muncul:

![06 Modal Tugaskan Rombel](docs/manual/images/06_modal_tugaskan_rombel.png)

1. Pilih **Rombel Kelas 10 (1)** yang akan dijadwalkan.
2. Tentukan **Tanggal Mulai Bertugas (2)** (sistem otomatis menolak tanggal akhir pekan Sabtu/Minggu).
3. Pilih **Model Penjadwalan (3)** (*Jadwalkan Rutin Sepanjang Semester Per 2 Minggu* atau *Jadwalkan Hari Ini Saja*).
4. Klik tombol **Tugaskan Rombel Ini (4)** untuk menyimpan jadwal.

##### Modal: Tambah Data Siswa Manual (+ Siswa)
Setelah menekan tombol **+ Siswa** pada kartu rombel, modal tambah siswa akan tampil:

![07 Modal Tambah Siswa](docs/manual/images/07_modal_tambah_siswa.png)

1. Masukkan **Nama Lengkap Siswa (1)**.
2. Masukkan **NIS Siswa (2)** dan **Rayon (3)**.
3. Masukkan **Email (4)** (jika dikosongkan otomatis menjadi `[nis]@smkwikrama.sch.id`).
4. Pilih **Tugas Semester Ini (5)** (*Kebersihan*, *Kantin*, atau *Belum ditentukan*).
5. Klik **Simpan Siswa (6)** untuk menambahkan siswa ke rombel tersebut.

##### Modal: Edit Data Siswa
Setelah menekan tombol **Edit Siswa** pada baris tabel detail siswa, modal ubah data akan muncul:

![08 Modal Edit Siswa](docs/manual/images/08_modal_edit_siswa.png)

1. Ubah **Nama Lengkap Siswa (1)** atau **NIS Siswa (2)** apabila ada perbaikan.
2. Ubah pilihan **Penugasan Semester Ini (3)** antara *Kebersihan* atau *Kantin*.
3. Klik **Simpan Perubahan (4)**.

##### Halaman Unggah Petugas Kebersihan / Petugas Kantin (CSV / Excel)
Setelah menekan **Unggah Kebersihan** atau **Unggah Petugas Kantin**, halaman unggah akan terbuka:

![09 Guru Unggah CSV](docs/manual/images/09_guru_unggah_csv.png)

1. Klik **Unduh template Excel (.xlsx) (1)** untuk mendapatkan format kolom baku (`NIS, Nama, Rombel, Rayon, Tugas`).
2. Pilih file yang telah diisi pada kolom **Berkas Excel atau CSV (2)**.
3. Klik **Unggah dan Pratinjau (3)** untuk memeriksa data sebelum dikonfirmasi simpan.

---

#### b. Penugasan Piket Toilet

Halaman Penugasan Piket Toilet digunakan oleh guru untuk menjadwalkan siswa yang bertugas membersihkan toilet tertentu pada hari tersebut.

![10 Guru Piket Toilet](docs/manual/images/10_guru_piket_toilet.png)

1. Klik **Unduh Template Excel (.xlsx) (1)** untuk menyiapkan daftar siswa piket toilet.
2. Klik **Import dari Excel / CSV (2)** untuk mengunggah penugasan toilet secara massal.
3. Klik **+ Tambah Manual (3)** untuk menugaskan satu siswa secara langsung melalui form.
4. Gunakan area **Filter Tanggal, Rombel & Pencarian (4)** untuk menyaring daftar berdasarkan tanggal, rombel, nama, atau lokasi toilet.
5. Lihat status pelaksanaan jam 12 (*Sudah Membersihkan* / *Belum Melaksanakan*) dan tombol aksi hapus pada **Tabel Daftar Penugasan Piket Toilet (5)**.

##### Modal: Import Penugasan Piket Toilet
Setelah klik **Import dari Excel / CSV**, modal unggah berkas akan terbuka:

![11 Modal Import Toilet](docs/manual/images/11_modal_import_toilet.png)

1. Pilih file Excel/CSV/TXT melalui input **Berkas Excel / CSV (1)**.
2. Klik **Unggah dan Simpan (2)** untuk memproses data penugasan piket toilet.

##### Modal: Tambah Penugasan Piket Toilet Manual
Setelah klik **+ Tambah Manual**, modal input satuan akan muncul:

![12 Modal Manual Toilet](docs/manual/images/12_modal_manual_toilet.png)

1. Tentukan **Tanggal (1)** penugasan dan masukkan **NIS Siswa (2)**.
2. Lengkapi **Nama Siswa (3)** (beserta rombel & rayon bila perlu).
3. Isi **Toilet Mana (4)** (contoh: *Toilet Mewah No 3*) serta keterangan **Tugas (5)**.
4. Klik **Simpan Penugasan (6)**.

---

#### c. Absensi Siswa Kokurikuler

Halaman Absensi Siswa digunakan guru untuk mencatat kehadiran siswa yang bertugas pada hari tertentu per rombel.

![13 Guru Absensi](docs/manual/images/13_guru_absensi.png)

1. Pilih rombel dan tanggal pada panel **Filter Rombel / Kelas & Tanggal (1)**, lalu klik **Tampilkan Rombel (5)**.
2. Klik **Export Excel (2)** (atau *Arsip hari ini*) untuk mengunduh rekap kehadiran siswa sesuai filter rombel dan tanggal yang sedang dibuka.
3. Gunakan tombol pintas **✓ Set Semua Hadir (3)** untuk menandai seluruh siswa hadir secara cepat.
4. Sesuaikan **Status Kehadiran (4)** tiap siswa (*Hadir*, *Izin*, *Sakit*, *Alpa*) dan kolom keterangan bila diperlukan, lalu klik **Simpan Absensi Rombel**.

---

#### d. Profil, Arsip Harian & Edit Profil

Setiap pengguna dapat melihat arsip pencatatan harian serta memperbarui data akun pada halaman Profil.

![14 Profil dan Arsip](docs/manual/images/14_profil_dan_arsip.png)

1. Klik **Edit Profil (1)** untuk mengubah nama, email, foto profil, atau kata sandi.
2. Pada bagian Arsip Harian, pilih **Jenis pencatatan, Semester, Rombel, dan Tanggal (2)** lalu klik *Tampilkan Arsip*.
3. Klik **Export Excel (3)** untuk mengunduh data yang sedang ditampilkan ke file Excel/CSV.
4. Data catatan akan tampil terstruktur pada **Tabel Arsip Harian (4)**.

##### Halaman Edit Profil & Ganti Kata Sandi

![15 Edit Profil](docs/manual/images/15_edit_profil.png)

1. Unggah gambar baru pada **Foto profil (1)** (maksimal 2 MB).
2. Perbarui **Nama (2)** atau **Email (3)** jika diperlukan.
3. Untuk mengganti kata sandi, isi **Kata Sandi Saat Ini (4)** dan masukkan **Kata Sandi Baru (5)** beserta konfirmasinya.
4. Klik **Simpan Perubahan (6)**.

---

### 6. User Siswa (Students)

#### a. Beranda Siswa & Pengingat Piket Toilet

Ketika siswa masuk ke aplikasi pada halaman beranda, sistem akan menampilkan banner pengingat apabila siswa memiliki jadwal piket toilet hari ini atau jadwal tugas kokurikuler terdekat.

![16 Siswa Beranda Pengingat](docs/manual/images/16_siswa_beranda_pengingat.png)

1. **Banner Pengingat Tugas Kokurikuler (1)** menampilkan jenis tugas, lokasi spesifik (misal: *Padjajaran 1 - Lantai 1*), dan hari pelaksanaannya.
2. **Banner Utama BERSERI (2)** menampilkan tanggal berjalan dan daftar rombel yang bertugas hari ini.
3. Bagian **Tugas Saya (3)** merinci daftar penugasan yang dimiliki siswa bersangkutan. Siswa yang tidak dijadwalkan bertugas pada hari tersebut tidak akan memunculkan navbar petugas.

---

#### b. Panel Tugas Hari Ini

Siswa yang dijadwalkan bertugas pada hari ini (bukan Sabtu/Minggu) dapat mengakses panel **Tugas Hari Ini**.

![17 Siswa Tugas Hari Ini](docs/manual/images/17_siswa_tugas_hari_ini.png)

1. **Navigasi Panel Petugas (1)** menyesuaikan secara otomatis dengan middleware tugas siswa hari ini (menu petugas kebersihan hanya muncul bagi petugas kebersihan; menu penjualan kantin hanya muncul bagi petugas kantin).
2. **Kartu Hero Tugas Hari Ini (2)** menampilkan peran dan area tugas aktif.
3. Kartu pintas **Denah Lantai (3)** dan **Piket Toilet (4)** (beserta kartu modul lainnya) memudahkan akses cepat ke halaman operasional.

---

#### c. Petugas Kebersihan: Denah Lantai & Tempat Sampah

Halaman Denah Lantai digunakan petugas kebersihan untuk menandai status pengantaran tempat sampah ke setiap ruangan pada masing-masing lantai gedung. Halaman ini berfokus murni pada checklist interaktif tanpa tombol export.

![18 Kebersihan Denah Lantai](docs/manual/images/18_kebersihan_denah_lantai.png)

1. Pilih tab **Lantai Gedung (1)** (*Lantai 1* s.d. *Lantai 4*) yang dilengkapi indikator progres jumlah ruangan selesai.
2. Klik pada **Kotak Ruangan (2)** di area denah untuk mengubah statusnya menjadi *Selesai* (hijau). Klik kembali ruangan yang sama jika ingin membatalkan status pengantaran.

---

#### d. Petugas Kebersihan: Pencatatan Piket Toilet Jam 12

Petugas kebersihan memverifikasi siswa yang telah menyelesaikan piket toilet pada jam 12:00 WIB melalui halaman ini.

![19 Kebersihan Piket Toilet](docs/manual/images/19_kebersihan_piket_toilet.png)

1. Pilih lokasi lantai pada dropdown **Pilih Lokasi / Lantai Toilet (1)**.
2. Gunakan tombol **Export Excel (2)** di kanan atas untuk mengunduh laporan piket toilet hari ini.
3. Untuk mencatat siswa (termasuk siswa pengganti), ketik **NIS Siswa (3)** — nama, rombel, dan rayon akan terisi otomatis — lalu klik **✓ Catat Sudah Selesai (4)**.
4. Pada **Tabel Daftar Pelaksanaan Piket (5)** di bawahnya, klik langsung tombol *Tandai Selesai* (atau *Batal*) pada baris siswa yang dijadwalkan.

---

#### e. Petugas Kebersihan: Pemilahan Sampah

Halaman Pemilahan Sampah digunakan petugas kebersihan untuk mencatat berat sampah harian rombel dalam satuan kilogram (kg). Sistem menggunakan *Database Transaction* dan *Trigger* otomatis untuk menjaga akurasi data.

![20 Kebersihan Pemilahan Sampah](docs/manual/images/20_kebersihan_pemilahan_sampah.png)

1. Klik **Export Excel (1)** untuk mengekspor rekap timbangan sampah rombel.
2. Masukkan berat **Sampah Organik (kg) (2)** (sisa makanan, daun).
3. Masukkan berat **Sampah Non-organik (kg) (3)** (plastik, kertas, botol).
4. Masukkan berat **Sampah Residu (kg) (4)** (tisu kotor, styrofoam).
5. Klik **Simpan Berat Sampah Hari Ini (5)**. Jika sudah tercatat, petugas masih dapat mengedit dan menyimpannya kembali pada hari yang sama.

---

#### f. Petugas Kebersihan: Catatan Kegiatan

Halaman Catatan Kegiatan berfungsi untuk mendokumentasikan aktivitas fisik kokurikuler rombel beserta foto bukti kegiatan.

![21 Kebersihan Catatan Kegiatan](docs/manual/images/21_kebersihan_catatan_kegiatan.png)

1. Klik **Export Excel (1)** untuk mengunduh rekap catatan kegiatan.
2. Pilih **Jenis Kegiatan (2)** (*Kebersihan*, *Penanaman*, *Piket Toilet*, *Pemilahan*).
3. Pilih **Lokasi Lantai (3)** (opsional).
4. Isi **Deskripsi / Keterangan Kegiatan (4)** secara singkat.
5. Unggah **Foto Dokumentasi (5)** melalui pemilih file (maks 4 MB).
6. Klik **+ Simpan Catatan Kegiatan (6)**; catatan yang tersimpan langsung tampil pada kartu di bawah formulir.

---

#### g. Petugas Kebersihan: Pengumpulan Limbah (Rabu)

Halaman Pengumpulan Limbah digunakan untuk mencatat setoran minyak jelantah dan cangkang telur dari siswa.

![22 Kebersihan Pengumpulan Limbah](docs/manual/images/22_kebersihan_pengumpulan_limbah.png)

1. Klik **Export Excel (1)** untuk mengekspor data penyetor limbah.
2. Ketik minimal 3 digit NIS pada kolom **Nomor Induk Siswa (NIS) (2)** lalu klik **Cari Siswa (3)**.
3. Pada kartu hasil pencarian siswa, isi jumlah liter **Minyak Jelantah** dan/atau centang **Setor Cangkang Telur** di dalam **Form Setoran Siswa (4)**, lalu klik *Simpan Setoran Siswa Ini*.
4. Entri yang telah dicatat tampil pada tabel di bawah; klik tombol **Edit (5)** atau *Hapus* pada data yang Anda catat untuk memperbaikinya.

##### Modal: Edit Data Pengumpulan Limbah
Setelah menekan tombol **Edit** pada tabel pengumpulan limbah, jendela modal edit akan terbuka:

![23 Modal Edit Limbah](docs/manual/images/23_modal_edit_limbah.png)

1. Ubah takaran **Minyak Jelantah (liter) (1)** jika perlu.
2. Centang atau hapus centang **Setor Cangkang Telur (2)**.
3. Klik **Simpan Perubahan (3)**.

---

#### h. Petugas Kantin: Pencatatan Penjualan (Arsip Pribadi)

Halaman Pencatatan Penjualan Kantin menggunakan logika terbalik berbasis **Stok Awal dikurangi Sisa Stok Akhir** untuk menghitung jumlah produk terjual, serta menyimpan catatan sebagai **Arsip Pribadi per petugas** agar tidak terjadi tabrakan data antar siswa.

![24 Kantin Penjualan](docs/manual/images/24_kantin_penjualan.png)

1. **Navbar Petugas Kantin (1)** hanya menampilkan menu *Tugas Hari Ini* dan *Pencatatan Penjualan*.
2. Klik **Export Excel (2)** untuk mengunduh catatan penjualan pribadi petugas hari ini.
3. Pilih **Kantin Bagian Mana (3)** tempat bertugas (*Kantin Utama*, *IDS*, *Cafe Hotel*, atau *BDP*).
4. Masukkan **Nama Makanan yang Dijual (4)**, Harga Satuan (Rp), **Stok Awal (5)**, dan **Sisa Stok Akhir (6)**. Sistem akan otomatis menghitung: `Terjual = Stok Awal - Sisa Stok Akhir`.
5. Klik **+ Simpan Data Penjualan Makanan (7)** untuk menambahkan catatan ke tabel *Hasil Penjualan Hari Ini (Arsip Pribadi)*.
6. Pada tabel riwayat, klik **Edit (8)** atau *Hapus* untuk memperbaiki catatan penjualan milik Anda sendiri.

##### Modal: Edit Harga dan Stok Kantin
Setelah menekan tombol **Edit** pada baris tabel penjualan kantin, jendela modal berikut akan terbuka:

![25 Modal Edit Kantin](docs/manual/images/25_modal_edit_kantin.png)

1. Ubah **Harga Satuan (Rp) (1)** bila terjadi kesalahan input.
2. Perbarui **Stok Awal (2)**.
3. Perbarui **Sisa Stok (3)** (jumlah terjual otomatis dihitung ulang oleh sistem).
4. Klik **Simpan Perubahan (4)**.

---

#### i. Contoh Hasil Export Excel (.csv)

Saat tombol **Export Excel** ditekan pada salah satu modul (Penugasan, Absensi Siswa, Piket Toilet, Pemilahan Sampah, Catatan Kegiatan, Pengumpulan Limbah, atau Penjualan Kantin), sistem mengunduh file `.csv` berformat UTF-8 BOM berisi data riil dari tabel tersebut. Berikut contoh hasil tampilannya saat dibuka di Excel:

![26 Contoh Export Excel](docs/manual/images/26_contoh_export_excel.png)

---

## Spesifikasi Berkas Impor & Arsitektur Database (ERD)

### Format Berkas Impor Excel / CSV
- **Penugasan Siswa Rombel (Kebersihan / Kantin)**:
  ```csv
  nis;nama;rombel;rayon;tugas
  1251136;shofia kamilah wahyudi;PPLG X-1;Ciawi-4;kebersihan gedung siliwangi
  1250005;anisa;PPLG X-4;ciawi 1;petugas kantin utama
  ```
- **Penugasan Piket Toilet**:
  ```csv
  nis;nama;rombel;rayon;toilet mana;tugas
  12511074;abdul;DKV XI-3;Ciawi-5;toilet mewah no 3;tugas a
  ```

### Entity Relationship Diagram (ERD) Database BERSERI
Diagram relasi dari 15 tabel basis data yang menggerakkan sistem **BERSERI**:

![27 ERD Diagram](docs/manual/images/27_erd_diagram.png)

---
*Manual Book Website BERSERI (Bersih, Sehat, Asri) – Tim IT SMK Wikrama Bogor 2026*
