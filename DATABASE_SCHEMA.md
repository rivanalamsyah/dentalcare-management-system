# Database Schema Diagram

Dokumen ini berisi struktur tabel database untuk sistem **Dental Clinic Management Software** yang digambarkan menggunakan diagram Mermaid.

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string email
        string password
        string role
        string phone
        string profile_photo_path
        timestamps created_at
    }

    patients {
        bigint id PK
        foreign_id user_id FK
        string name
        string email
        string phone
        date date_of_birth
        string gender
        text address
        string blood_type
        text allergies
        text medical_history
        string insurance
        timestamps created_at
    }

    doctors {
        bigint id PK
        foreign_id user_id FK
        string specialization
        string license_number
        text bio
        integer experience_years
        boolean is_active
        json availability_schedule
        timestamps created_at
    }

    services {
        bigint id PK
        string name
        text description
        decimal price
        integer duration_minutes
        boolean is_active
        timestamps created_at
    }

    appointments {
        bigint id PK
        foreign_id patient_id FK
        foreign_id doctor_id FK
        foreign_id service_id FK
        datetime scheduled_at
        datetime start_time
        datetime end_time
        string status
        text notes
        text cancellation_reason
        timestamps created_at
    }

    medical_records {
        bigint id PK
        foreign_id patient_id FK
        foreign_id doctor_id FK
        foreign_id appointment_id FK
        date visit_date
        text chief_complaint
        text diagnosis
        text treatment_plan
        text prescription
        text notes
        json attachments
        timestamps created_at
    }

    prescriptions {
        bigint id PK
        foreign_id patient_id FK
        foreign_id doctor_id FK
        text medicines
        text notes
        date date
        string status
        timestamps created_at
    }

    invoices {
        bigint id PK
        foreign_id patient_id FK
        foreign_id appointment_id FK
        string invoice_number
        decimal amount
        decimal paid_amount
        string status
        date due_date
        date paid_at
        timestamps created_at
    }

    payments {
        bigint id PK
        foreign_id invoice_id FK
        decimal amount
        string method
        string transaction_id
        timestamps created_at
    }

    dental_supplies {
        bigint id PK
        string name
        string sku
        string category
        integer quantity
        string unit
        integer reorder_level
        decimal unit_price
        date expiry_date
        string batch_number
        timestamps created_at
    }

    stock_movements {
        bigint id PK
        foreign_id dental_supply_id FK
        foreign_id user_id FK
        string type
        integer quantity
        text reason
        timestamps created_at
    }

    time_slots {
        bigint id PK
        foreign_id doctor_id FK
        datetime start_time
        datetime end_time
        boolean is_available
        timestamps created_at
    }

    users ||--o| patients : "has profil"
    users ||--o| doctors : "is a"
    patients ||--o{ appointments : "books"
    doctors ||--o{ appointments : "manages"
    services ||--o{ appointments : "is provided in"
    patients ||--o{ medical_records : "has history in"
    doctors ||--o{ medical_records : "creates"
    appointments ||--o| medical_records : "results in"
    patients ||--o{ prescriptions : "receives"
    doctors ||--o{ prescriptions : "writes"
    patients ||--o{ invoices : "billed to"
    appointments ||--o| invoices : "billed for"
    invoices ||--o{ payments : "has payments"
    doctors ||--o{ time_slots : "defines"
    dental_supplies ||--o{ stock_movements : "tracked via"
    users ||--o{ stock_movements : "recorded by"
```

## Deskripsi Singkat Tabel:

1.  **users**: Tabel induk untuk semua akun pengguna (Admin, Dokter, Pasien).
2.  **patients**: Data detail pasien yang terhubung ke tabel `users`.
3.  **doctors**: Data profesional dokter yang terhubung ke tabel `users`.
4.  **services**: Katalog layanan medis yang ditawarkan oleh klinik (misal: Cabut Gigi, Scaling).
5.  **appointments**: Tabel reservasi yang menghubungkan pasien, dokter, dan layanan.
6.  **medical_records**: Rekam medis pasien yang mencatat hasil konsultasi dan diagnosis.
7.  **prescriptions**: Resep obat digital untuk pasien.
8.  **invoices**: Tagihan untuk setiap kunjungan atau layanan.
9.  **payments**: Catatan transaksi pembayaran untuk invoice tertentu.
10. **dental_supplies**: Manajemen stok barang/alat dental.
11. **stock_movements**: Riwayat keluar-masuk (log) stok barang.
12. **time_slots**: Penjadwalan ketersediaan waktu untuk dokter.
