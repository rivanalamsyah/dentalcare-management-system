# 🦷 Dental Clinic Management Software

![Laravel](https://img.shields.io/badge/Laravel-12.0-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Livewire](https://img.shields.io/badge/Livewire-4.0-4E56A6?style=for-the-badge&logo=livewire&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/TailwindCSS-4.0-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![Alpine.js](https://img.shields.io/badge/Alpine.js-3.x-8BC0D0?style=for-the-badge&logo=alpine.js&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)

Selamat datang di **Dental Clinic Management Software**, sebuah solusi komprehensif, modern, dan profesional yang dirancang khusus untuk memenuhi kebutuhan operasional klinik gigi masa kini. Sistem ini dikembangkan untuk mengoptimalkan efisiensi manajemen klinik, mulai dari pendaftaran pasien, penjadwalan dokter, rekam medis digital, hingga manajemen keuangan dan inventaris.

Dibangun menggunakan teknologi web terkini seperti **Laravel 12** dan **Livewire 4**, aplikasi ini menawarkan pengalaman pengguna yang responsif (*Single Page Application feel*), cepat, dan aman.

---

## 🚀 Fitur Unggulan

Sistem ini mencakup berbagai modul yang saling terintegrasi untuk memastikan kelancaran operasional klinik:

### 1. 👥 Manajemen Pengguna & Peran (RBAC)
*   **Multi-Role System**: Dukungan untuk berbagai peran pengguna seperti Administrator, Dokter, Resepsionis, dan Pasien.
*   **Authentication & Security**: Menggunakan Laravel Breeze untuk sistem login yang aman.

### 2. 🏥 Manajemen Pasien (Electronic Health Records)
*   **Database Terpusat**: Penyimpanan data pasien yang lengkap dan mudah diakses.
*   **Riwayat Medis Digital**: Pencatatan riwayat pengobatan, alergi, dan diagnosis secara detail.
*   **Informasi Asuransi**: Manajemen data asuransi pasien untuk kemudahan klaim.

### 3. 📅 Penjadwalan & Perjanjian (Smart Appointment)
*   **Sistem Booking Real-time**: Memudahkan staf mengatur jadwal konsultasi dan tindakan.
*   **Manajemen Slot Waktu**: Pengaturan slot waktu dokter yang fleksibel (`TimeSlot`).
*   **Dashboard Dokter**: Tampilan khusus untuk dokter melihat jadwal harian mereka.

### 4. 💰 Keuangan & Penagihan (Billing System)
*   **Invoice Otomatis**: Pembuatan tagihan tindakan dan obat secara otomatis.
*   **Manajemen Pembayaran**: Pelacakan status pembayaran (Lunas, Belum Lunas, Cicilan).
*   **Integrasi Layanan**: Tagihan terhubung langsung dengan layanan (`Service`) yang diberikan.

### 5. 📦 Inventaris & Logistik
*   **Manajemen Stok**: Pelacakan stok bahan dan alat kedokteran gigi (`DentalSupply`).
*   **Audit Stok**: Riwayat pergerakan barang (`StockMovement`) untuk mencegah kehilangan atau kekurangan stok.

### 6. 📊 Laporan & Analitik
*   Monitor performa klinik dengan data yang akurat.
*   Riwayat audit (`Audit Logs`) untuk keamanan dan transparansi aktivitas sistem.

---

## 🛠️ Teknologi yang Digunakan

Proyek ini dibangun di atas fondasi teknologi yang kuat, skalabel, dan modern:

*   **Backend Framework**: [Laravel 12.x](https://laravel.com) - Framework PHP terpopuler dengan fitur keamanan dan performa tinggi.
*   **Full-Stack Framework**: [Livewire 4.x](https://livewire.laravel.com) - Membuat antarmuka dinamis tanpa meninggalkan kenyamanan Blade.
*   **Styling**: [Tailwind CSS](https://tailwindcss.com) - Framework *utility-first* untuk desain antarmuka yang modern, responsif, dan *customizable*.
*   **Interactivity**: [Alpine.js](https://alpinejs.dev) - Framework JavaScript ringan untuk interaktivitas frontend.
*   **Database**: MySQL - Penyimpanan data relasional yang handal.
*   **Build Tool**: [Vite](https://vitejs.dev) - *Build tool* generasi baru untuk frontend yang sangat cepat.
*   **Testing**: [Pest PHP](https://pestphp.com) - Framework testing yang elegan.

---

## ⚙️ Panduan Instalasi (Lokal)

Ikuti langkah-langkah berikut untuk menjalankan proyek ini di komputer lokal Anda:

1.  **Clone Repository**
    ```bash
    git clone https://github.com/rivanalamsyah/dental-clinic-management-software.git
    cd dental-clinic-management-software
    ```

2.  **Instal Dependensi PHP**
    ```bash
    composer install
    ```

3.  **Instal Dependensi Frontend**
    ```bash
    npm install
    ```

4.  **Konfigurasi Environment**
    Salin file `.env.example` ke `.env` dan sesuaikan koneksi database Anda:
    ```bash
    cp .env.example .env
    ```
    Buka file `.env` dan atur `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` sesuai konfigurasi sistem Anda.

5.  **Generate Application Key**
    ```bash
    php artisan key:generate
    ```

6.  **Migrasi & Seeding Database**
    Jalankan migrasi untuk membuat tabel dan seeder untuk data awal:
    ```bash
    php artisan migrate --seed
    ```

7.  **Jalankan Aplikasi**
    Untuk menjalankan server lokal dan *asset watcher* secara bersamaan (jika menggunakan skrip `composer dev` yang tersedia):
    ```bash
    composer dev
    ```
    Atau secara manual di dua terminal berbeda:
    ```bash
    # Terminal 1
    php artisan serve

    # Terminal 2
    npm run dev
    ```

8.  **Akses Aplikasi**
    Buka browser dan kunjungi `http://localhost:8000`.

---

## 👨‍💻 Informasi Developer

Proyek ini dikembangkan dan dipelihara dengan dedikasi tinggi terhadap kualitas kode dan kepuasan pengguna. Untuk kerjasama, pertanyaan bisnis, atau dukungan teknis, silakan hubungi:

<div align="left">

| Kontak | Detail |
| :--- | :--- |
| **Nama** | **Rivan Alamsyah** |
| **GitHub** | [@rivanalamsyah](https://github.com/rivanalamsyah) |
| **Email** | [alamsyahrivan14@gmail.com](mailto:alamsyahrivan14@gmail.com) |
| **WhatsApp** | [05591142923](https://wa.me/625591142923) |

</div>

---

© 2026 Dental Clinic Management Software oleh Rivan Alamsyah.
