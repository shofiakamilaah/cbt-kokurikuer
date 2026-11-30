# Entity Relationship Diagram (ERD)
## Sistem Informasi Manajemen Kegiatan Kokurikuler & Pembiasaan - SMK Wikrama Bogor

Dokumen ini berisi struktur tabel database, relasi antarentitas, dan diagram ERD untuk sistem CBT / Kokurikuler SMK Wikrama.

---

### 1. Diagram Relasi Entitas (Mermaid ERD)

```mermaid
erDiagram
    CLASSROOMS ||--o{ USERS : "memiliki siswa/wali"
    CLASSROOMS ||--o{ DUTY_SCHEDULES : "dijadwalkan pada"
    CLASSROOMS ||--o{ SORTED_WASTES : "menimbang sampah"

    SEMESTERS ||--o{ ASSIGNMENTS : "berlaku pada"
    SEMESTERS ||--o{ DUTY_SCHEDULES : "periode jadwal"

    FLOORS ||--o{ ROOMS : "memiliki ruangan"
    FLOORS ||--o{ DUTY_ASSIGNMENTS : "lokasi lantai"
    FLOORS ||--o{ ACTIVITY_LOGS : "lokasi kegiatan"

    ROOMS ||--o{ WASTE_DELIVERIES : "tujuan antar"

    CANTEENS ||--o{ DUTY_ASSIGNMENTS : "lokasi kantin"
    CANTEENS ||--o{ CANTEEN_SALES : "lokasi penjualan"

    USERS ||--o{ ASSIGNMENTS : "menerima tugas semester"
    USERS ||--o{ DUTY_ASSIGNMENTS : "bertugas harian"
    USERS ||--o{ WASTE_DELIVERIES : "mengantar ke"
    USERS ||--o{ ACTIVITY_LOGS : "mencatat kegiatan"
    USERS ||--o{ SORTED_WASTES : "petugas timbang"
    USERS ||--o{ WEDNESDAY_COLLECTIONS : "menyetor/mencatat"
    USERS ||--o{ CANTEEN_SALES : "mencatat penjualan"

    DUTY_ASSIGNMENTS ||--o| ATTENDANCES : "diverifikasi absensi"

    USERS {
        bigint id PK
        string name
        string email
        string role "teacher, student"
        string nis UK "nullable"
        string rayon "nullable"
        bigint classroom_id FK "nullable"
        string profile_photo_path "nullable"
    }

    CLASSROOMS {
        bigint id PK
        string name UK
        tinyint grade_level "10, 11, 12"
    }

    SEMESTERS {
        bigint id PK
        string academic_year
        tinyint semester_number
        date start_date
        date end_date
    }

    FLOORS {
        bigint id PK
        string name
        tinyint level
    }

    ROOMS {
        bigint id PK
        bigint floor_id FK
        string name
        tinyint pos_x
        tinyint pos_y
        tinyint width
        tinyint height
    }

    CANTEENS {
        bigint id PK
        string name UK
    }

    ASSIGNMENTS {
        bigint id PK
        bigint student_id FK
        bigint semester_id FK
        string assignment_type "cleaning, canteen"
        bigint created_by FK
    }

    DUTY_SCHEDULES {
        bigint id PK
        bigint classroom_id FK
        bigint semester_id FK
        date duty_date
    }

    DUTY_ASSIGNMENTS {
        bigint id PK
        bigint user_id FK
        date assignment_date
        string task_type "cleaning, canteen, toilet_duty, toilet_officer"
        bigint floor_id FK "nullable"
        bigint canteen_id FK "nullable"
        bigint created_by FK
    }

    ATTENDANCES {
        bigint id PK
        bigint duty_assignment_id FK,UK
        string status "present, sick, permit, absent"
        string note "nullable"
        bigint recorded_by FK
    }

    WASTE_DELIVERIES {
        bigint id PK
        bigint room_id FK
        bigint user_id FK
        date delivery_date
    }

    ACTIVITY_LOGS {
        bigint id PK
        bigint user_id FK
        bigint floor_id FK "nullable"
        date activity_date
        string activity_type
        text description "nullable"
        string photo "nullable"
    }

    SORTED_WASTES {
        bigint id PK
        bigint classroom_id FK
        bigint user_id FK
        date sorted_date
        decimal organic_weight
        decimal inorganic_weight
        decimal residue_weight
    }

    WEDNESDAY_COLLECTIONS {
        bigint id PK
        bigint contributor_id FK
        bigint user_id FK
        date collection_date
        string waste_type "cooking_oil, eggshell"
        decimal amount "nullable"
    }

    CANTEEN_SALES {
        bigint id PK
        bigint user_id FK
        bigint canteen_id FK
        date sale_date
        string item_name
        int price
        int initial_stock
        int quantity "terjual"
    }
```

---

### 2. Rincian Entitas dan Hubungan Relasi

| Nama Tabel | Deskripsi | Foreign Keys (FK) | Relasi Kardinalitas |
| :--- | :--- | :--- | :--- |
| **`users`** | Akun pengguna (guru, siswa) | `classroom_id` $\rightarrow$ `classrooms.id` | $N:1$ ke classrooms |
| **`classrooms`** | Rombongan belajar / kelas | - | $1:N$ ke users, sorted_wastes, duty_schedules |
| **`semesters`** | Periode akademik semester | - | $1:N$ ke assignments, duty_schedules |
| **`floors`** | Lantai gedung sekolah | - | $1:N$ ke rooms, duty_assignments, activity_logs |
| **`rooms`** | Ruangan pada tiap lantai | `floor_id` $\rightarrow$ `floors.id` | $N:1$ ke floors, $1:N$ ke waste_deliveries |
| **`canteens`** | Lokasi kantin sekolah | - | $1:N$ ke duty_assignments, canteen_sales |
| **`assignments`** | Penugasan semester siswa | `student_id` $\rightarrow$ `users.id`, `semester_id` $\rightarrow$ `semesters.id` | $N:1$ ke users & semesters |
| **`duty_schedules`** | Jadwal giliran rombel | `classroom_id` $\rightarrow$ `classrooms.id`, `semester_id` $\rightarrow$ `semesters.id` | $N:1$ ke classrooms & semesters |
| **`duty_assignments`**| Penugasan harian operasional | `user_id` $\rightarrow$ `users.id`, `floor_id` $\rightarrow$ `floors.id`, `canteen_id` $\rightarrow$ `canteens.id` | $N:1$ ke users, floors, canteens |
| **`attendances`** | Absensi pelaksanaan tugas | `duty_assignment_id` $\rightarrow$ `duty_assignments.id` | $1:1$ ke duty_assignments |
| **`waste_deliveries`**| Status antar tempat sampah | `room_id` $\rightarrow$ `rooms.id`, `user_id` $\rightarrow$ `users.id` | $N:1$ ke rooms & users |
| **`activity_logs`** | Catatan kegiatan harian | `user_id` $\rightarrow$ `users.id`, `floor_id` $\rightarrow$ `floors.id` | $N:1$ ke users & floors |
| **`sorted_wastes`** | Timbangan sampah per rombel| `classroom_id` $\rightarrow$ `classrooms.id`, `user_id` $\rightarrow$ `users.id` | $N:1$ ke classrooms & users |
| **`wednesday_collections`**| Setoran limbah (minyak/telur)| `contributor_id` $\rightarrow$ `users.id`, `user_id` $\rightarrow$ `users.id` | $N:1$ ke users |
| **`canteen_sales`** | Penjualan kantin harian | `user_id` $\rightarrow$ `users.id`, `canteen_id` $\rightarrow$ `canteens.id` | $N:1$ ke users & canteens |
