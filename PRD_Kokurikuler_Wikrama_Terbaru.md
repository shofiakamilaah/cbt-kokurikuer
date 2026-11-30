# Product Requirements Document (PRD) Terbaru
# Aplikasi Manajemen Kokurikuler SMK Wikrama Bogor

| Atribut | Keterangan |
| --- | --- |
| **Nama Produk** | Sistem Manajemen Kokurikuler SMK Wikrama Bogor (CBT Kokurikuler) |
| **Pemilik Proyek** | Shofia Kamilah Wahyudi (PPLG XI-3) |
| **Institusi** | SMK Wikrama Bogor |
| **Teknologi Utama** | Laravel 13, PHP 8.3+, Blade Template Engine, Tailwind CSS, MySQL (Port 3308) |
| **Bahasa Antarmuka** | Bahasa Indonesia |
| **Standar Basis Data** | MySQL Trigger (ACID), Database Transaction (`DB::transaction`), Relasi Eager Loading |
| **Versi Dokumen** | 2.0 (Edisi Fitur & Alur Kerja Terbaru) |

---

## 1. Ringkasan Eksekutif & Latar Belakang

Siswa kelas 10 di SMK Wikrama Bogor menjalankan program kokurikuler harian secara bergilir untuk menumbuhkan karakter peduli lingkungan, disiplin, dan etos kerja prima. Setiap hari, **1 hingga beberapa rombel** ditugaskan menjalankan berbagai pos kegiatan:
1. **Piket Kebersihan Lingkungan**: Penjemputan tempat sampah ruang/lantai, pemilahan sampah organik/anorganik/residu, pengumpulan limbah Rabu (minyak jelantah & cangkang telur), serta pencatatan log kegiatan harian.
2. **Piket Toilet Jam 12:00 WIB**: Petugas kebersihan memverifikasi siswa-siswi yang telah membersihkan toilet sesuai jadwal.
3. **Pelayanan & Kasir Kantin Sehat**: Rekapitulasi penjualan makanan/minuman sehat di akhir hari (stok awal, terjual, sisa, dan omzet).
4. **Piket Toilet Siswa (Lintas Tingkat/Senior)**: Siswa kelas 10 maupun kelas 11/12 yang dijadwalkan secara spesifik untuk membersihkan toilet tertentu (misal: "Toilet Mewah No 3") dengan tugas khusus ("Tugas A").

Aplikasi ini menggantikan seluruh pencatatan manual berbasis kertas menjadi sistem digital terintegrasi yang responsif, dilengkapi sistem pengingat otomatis di dashboard siswa, serta arsip data yang dapat diekspor ke Excel/PDF.

---

## 2. Aktor & Matriks Hak Akses (Authorization)

Otentikasi menggunakan multi-role dengan hak akses dinamis berdasarkan penugasan hari berjalan:

| Aktor | Penentuan Akses | Fitur & Wewenang Utama |
| --- | --- | --- |
| **Tamu (Guest)** | Belum login | Melihat Landing Page, statistik dampak kumulatif, informasi program, dan footer lengkap. |
| **Guru (Teacher)** | `role = 'teacher'` | • **Dashboard Guru**: Monitoring kehadiran & rekap aktivitas.<br>• **Absensi Siswa**: Monitoring & verifikasi absensi seluruh petugas.<br>• **Penugasan Rombel**: Penjadwalan rombel bertugas, tambah rombel bareng, input siswa manual, unggah Excel (format 5 kolom), hapus rombel/siswa.<br>• **Penugasan Piket Toilet**: Import Excel penugasan toilet (6 kolom), tambah manual, hapus penugasan.<br>• **Export Laporan**: Ekspor Excel & arsip data. |
| **Petugas Kebersihan (Cleaning Officer)** | Siswa dengan tugas `cleaning` pada hari ini | • **Dashboard Tugas**: Ringkasan pos kerja hari ini.<br>• **Denah Lantai**: Ceklis penjemputan sampah per ruangan.<br>• **Pemilahan Sampah**: Input berat sampah organik, anorganik, residu (otomatis memicu MySQL Trigger ke Catatan Kegiatan).<br>• **Catatan Kegiatan**: Dokumentasi aktivitas dan foto kegiatan.<br>• **Pengumpulan Limbah**: Pencatatan minyak jelantah & cangkang telur.<br>• **Piket Toilet (Jam 12)**: Verifikasi siapa saja siswa yang sudah membersihkan toilet pada jam 12. |
| **Petugas Kantin (Canteen Officer)** | Siswa dengan tugas `canteen` pada hari ini | • **Dashboard Tugas**: Akses ringkasan kantin.<br>• **Pencatatan Penjualan**: Rekapitulasi menu, harga satuan, stok awal, jumlah terjual, sisa stok otomatis, dan total omzet hari ini. |
| **Siswa Terjadwal Piket Toilet** | Siswa dengan tugas `toilet_duty` (termasuk Kelas 11 & 12) | • **Pengingat Dashboard**: Banner notifikasi cerdas di beranda siswa yang menampilkan lokasi toilet ("toilet mana") dan detail tugas yang harus dikerjakan. |

---

## 3. Fitur Utama & Alur Kerja Terbaru

### 3.1. Penugasan Rombel & Siswa oleh Guru (`/admin/assignments`)
1. **Penugasan Rombel Fleksibel**:
   - Mendukung penugasan **lebih dari 1 rombel sekaligus** pada hari yang sama (contoh: `PPLG X-1` dan `DKV X-1` bertugas bersamaan).
   - Tombol **`+ Tugaskan Rombel Baru`** di bagian atas untuk memilih rombel kelas 10, tanggal mulai, dan model penjadwalan (*Rutin per 2 minggu* atau *Hari ini saja*).
2. **Manajemen Siswa per Kartu Rombel**:
   - Tombol **`+ Siswa`**: Modal cepat untuk mendaftarkan siswa baru ke rombel secara manual tanpa excel.
   - Tombol **`Hapus Siswa`**: Menghapus siswa dengan pembersihan relasi aman (*foreign key safe*).
3. **Impor Excel Penugasan Rombel (Format 5 Kolom)**:
   - Format: `NIS;Nama;Rombel;Rayon;Tugas`
   - Contoh: `1251136;shofia kamilah wahyudi;PPLG X-1;Ciawi-4;kebersihan gedung siliwangi`
   - Sistem otomatis membuat akun siswa jika belum ada dan memperbarui data rombel/rayon.
4. **Tata Letak Bersih**:
   - Tombol **`Arsip hari ini`** dan **`Export Excel`** berada di sebelah kanan, sejajar rapi dengan dropdown filter **`Semester`**.

### 3.2. Penugasan Piket Toilet oleh Guru (`/admin/toilet-assignments`)
1. **Halaman & Menu Navbar Khusus Guru**:
   - Menu tersendiri di navbar: **Penugasan Piket Toilet**.
   - Dilengkapi filter tanggal, filter rombel, kolom pencarian cepat, serta statistik (*Total Ditugaskan, Sudah Selesai Jam 12, Belum Melaksanakan*).
2. **Impor Excel / CSV Penugasan Toilet (Format 6 Kolom)**:
   - Format: `NIS;Nama;Rombel;Rayon;Toilet Mana;Tugas`
   - Contoh: `12511074;abdul;DKV XI-3;Ciawi-5;toilet mewah no 3;tugas a`
   - Modal impor dibuat sangat ringkas (hanya memilih berkas CSV/Excel, tanggal otomatis mengikuti halaman).
   - Pemrosesan berkas tahan error (*robust*): otomatis melewati baris header, membersihkan karakter BOM, dan mendeteksi delimiter (`;`, `,`, tab).
3. **Pengingat Otomatis di Dashboard Siswa (Reminder)**:
   - Ketika siswa yang ditugaskan (contoh: **Abdul**, NIS `12511074`) login, di beranda langsung muncul kartu pengingat:
     > *"Piket Toilet (tugas a) di toilet mewah no 3 pada [Hari, Tanggal]"*

### 3.3. Pencatatan Kebersihan Toilet Jam 12 (`/duty/toilet`)
* Dikelola oleh **Petugas Kebersihan**.
* Berfungsi murni untuk **memverifikasi siswa yang sudah melaksanakan tugas bersih-bersih toilet jam 12**.
* Tersedia tombol aksi cepat satu-klik: **`✓ Tandai Selesai`** dan **`Batal`**.
* Form pencatatan NIS untuk menandai siswa yang sudah selesai (baik yang terjadwal maupun pengganti) tanpa ada penolakan duplikasi tugas pokok.

### 3.4. Transaksi & Trigger Basis Data (Syarat Kriteria Penilaian UKK/LSP)
* **Kombinasi 2 Tabel**: `sorted_wastes` (Tabel 1) dan `activity_logs` (Tabel 2).
* **MySQL Trigger Murni**:
  - `tr_after_sorted_waste_insert`: Setiap kali ada input pemilahan sampah, MySQL secara otomatis memasukkan riwayat kegiatan ke `activity_logs` (*"Telah memilah sampah: Organik X kg, Anorganik Y kg, Residu Z kg"*).
  - `tr_after_sorted_waste_update`: Otomatis memperbarui keterangan di `activity_logs` jika ada revisi bobot timbangan.
  - `tr_after_sorted_waste_delete`: Otomatis menghapus catatan kegiatan jika data sampah dihapus.
* **Database Transaction (`DB::transaction`)**:
  - Pada `SortedWasteController::store`, proses dibungkus dalam transaksi dengan `lockForUpdate()` untuk menjamin integritas data (ACID).

### 3.5. Rekapitulasi Penjualan Kantin (`/duty/sales`)
* Model pencatatan di akhir hari:
  - Input nama makanan, harga satuan, stok awal, dan jumlah terjual.
  - Model Eloquent menghitung otomatis **sisa stok** (`initial_stock - quantity`) dan **total omzet** (`quantity * price`).
  - Menampilkan ringkasan total pemasukan dan akumulasi porsi terjual hari ini.

### 3.6. Landing Page & Desain Antarmuka Modern
* **Landing Page (`/`)**:
  - Hero banner dinamis dengan kalender hari ini dan rombel yang bertugas.
  - Kartu "Tugas Saya" dan banner pengingat tugas harian.
  - Statistik dampak lingkungan hidup (liter minyak jelantah, kg sampah terpilah, total catatan kegiatan).
  - **Footer Lengkap & Modern**: Menampilkan profil Kokurikuler SMK Wikrama, badge Adiwiyata, daftar program, navigasi cepat, kontak resmi sekolah, dan tautan *"Kembali ke Atas"*.
* **Edit Profil (`/profile/edit`)**:
  - Form berada di tengah layar (`mx-auto max-w-2xl`).
  - Fitur unggah foto profil (maks 2 MB).
  - Fitur ubah kata sandi dengan verifikasi kata sandi lama dan konfirmasi kata sandi baru.

---

## 4. Struktur Data Master & Rombel

### Kelas 10 (Tingkat X) - Pelaksana Kokurikuler Harian
* **PPLG**: `PPLG X-1` s.d. `PPLG X-4`
* **DKV**: `DKV X-1` s.d. `DKV X-3`
* **TJKT**: `TJKT X-1` s.d. `TJKT X-4`
* **PMN**: `PMN X-1` s.d. `PMN X-2`
* **MPLB**: `MPLB X-1`
* **KLN**: `KLN X-1` s.d. `KLN X-2`
* **HTL**: `HTL X-1` s.d. `HTL X-2`

### Kelas 11 (Tingkat XI) - Peserta Piket Toilet & Penugasan Khusus
* **PPLG**: `PPLG XI-1` s.d. `PPLG XI-5`
* **DKV**: `DKV XI-1` s.d. `DKV XI-3`
* **TJKT / TKJ**: `TJKT XI-1` s.d. `TJKT XI-3` dan `TKJ XI-1` s.d. `TKJ XI-3`
* **PMN**: `PMN XI-1` s.d. `PMN XI-2`
* **MPLB**: `MPLB XI-1`
* **KLN**: `KLN XI-1` s.d. `KLN XI-2`
* **HTL**: `HTL XI-1` s.d. `HTL XI-2`

---

## 5. Ringkasan Skema Basis Data Utama

1. **`users`**: `id`, `name`, `nis`, `role` (`teacher`/`student`), `classroom_id`, `rayon`, `email`, `password`, `profile_photo_path`.
2. **`classrooms`**: `id`, `name`, `grade_level` (10 / 11), timestamps.
3. **`semesters`**: `id`, `year`, `semester_number`, `start_date`, `end_date`, `is_active`.
4. **`duty_schedules`**: `id`, `classroom_id`, `semester_id`, `duty_date` (Unique: `[classroom_id, duty_date]`).
5. **`assignments`**: `id`, `student_id`, `semester_id`, `assignment_type` (`cleaning`/`canteen`), `created_by`.
6. **`duty_assignments`**: `id`, `user_id`, `assignment_date`, `task_type` (`cleaning`/`canteen`/`toilet_duty`), `floor_id`, `canteen_id`, `toilet_location`, `task_detail`, `created_by` (Unique: `[user_id, assignment_date, task_type]`).
7. **`attendances`**: `id`, `duty_assignment_id`, `status` (`present`/`absent`/`late`), `note`, `recorded_by`.
8. **`sorted_wastes`**: `id`, `classroom_id`, `user_id`, `sorted_date`, `organic_weight`, `inorganic_weight`, `residue_weight`.
9. **`activity_logs`**: `id`, `user_id`, `floor_id`, `activity_date`, `activity_type`, `description`, `photo`.
10. **`wednesday_collections`**: `id`, `user_id`, `contributor_id`, `collection_date`, `waste_type` (`cooking_oil`/`eggshell`), `amount`.
11. **`canteen_sales`**: `id`, `user_id`, `canteen_id`, `sale_date`, `item_name`, `price`, `initial_stock`, `quantity`.

---

## 6. Pemenuhan Standar Kriteria Ujian / Penilaian

| Poin Kriteria | Implementasi di Proyek |
| --- | --- |
| **Minimal 6 Tabel Relasi** | Terdapat 11 tabel aktif yang saling berelasi erat. |
| **Blade & CSS** | Menggunakan Blade components, layouts (`app` & `panel`), Tailwind CSS responsif mobile 360px. |
| **Authentication & Authorization** | Multi-role (`teacher` & `student`), middleware dinamis harian (`IsTeacher`, `IsCleaningOfficer`, `IsCanteenOfficer`). |
| **Seeder Data Dummy** | Seeder otomatis untuk rombel kelas 10 & 11, data demo penugasan, dan contoh siswa (`abdul` DKV XI-3). |
| **CRUD & ORM** | Implementasi Eloquent ORM lengkap dengan pencegahan *N+1 problem* via *eager loading* (`with`). |
| **Transaksi & Trigger** | Transaksi ACID (`DB::transaction`) dan 3 MySQL Trigger aktif pada aksi pemilahan sampah ke catatan kegiatan. |
| **Export Data** | Fitur export arsip ke format Excel dan PDF terintegrasi. |
