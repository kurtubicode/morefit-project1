# 🏋️‍♂️ Morefit+

**Morefit+** adalah sistem manajemen kebugaran berbasis web yang dirancang untuk membantu pengelolaan operasional gym secara digital.  
Aplikasi ini mempermudah proses seperti **pengelolaan member, penjadwalan kelas, koordinasi personal trainer (PT), transaksi kasir, serta komunikasi pelanggan** melalui fitur live chat.

---

## 🚀 Teknologi yang Digunakan

- **Framework:** Laravel 12 (Breeze + Blade + Alpine.js)  
- **Frontend:** Tailwind CSS (Vite)  
- **Database:** MySQL  
- **Testing:** PHPUnit / Pest  
- **Version Control:** Git & GitHub  
- **Server (Local):** Laragon  

---

## 🧩 Fitur Utama

### 👤 Pelanggan
- Dashboard berisi informasi kelas dan langganan aktif  
- Pengelolaan profil (termasuk kalkulator berat badan ideal)  
- Melihat dan mengikuti jadwal kelas  
- Pemesanan jadwal dengan personal trainer  
- Visit gym (fitur check-in)  
- Pengelolaan langganan (membership)  
- Riwayat latihan dan langganan  
- Live chat dengan personal trainer  
- Notifikasi terkait jadwal atau respon PT  

### 🏋️ Personal Trainer (PT)
- Dashboard pelatih  
- Presensi dan kehadiran  
- Kelola jadwal latihan dan ketersediaan waktu  
- Melihat daftar pelanggan yang dilatih  
- Live chat dengan pelanggan  
- Mencatat dan melihat riwayat latihan  
- Notifikasi (jadwal baru atau pesan dari pelanggan)  

### 💰 Kasir
- Dashboard dan presensi  
- Fitur POS (Point of Sale): visit gym, sewa kelas, langganan gym  
- Riwayat transaksi  
- Daftar pelanggan dan daftar PT  
- Presensi visit gym  

### 🧑‍💼 Manajer
- Dashboard ringkasan operasional  
- Kelola karyawan (kasir dan PT)  
- Laporan transaksi dan keuangan  
- Pengelolaan ulasan pelanggan  

### 🌐 Halaman Umum
- Landing page  
- Jadwal kelas (public)  
- Ulasan pelanggan  
- Fitur kalkulator berat badan ideal  

---

## 🧱 Arsitektur Sistem (MVC Laravel)

Struktur Morefit+ mengikuti pola **MVC (Model-View-Controller)** dari Laravel.

- **Model:** Menangani interaksi data dari database.  
  Contoh: `User`, `Pelanggan`, `Pt`, `Kasir`, `Manajer`, `JadwalPt`, `RiwayatLatihan`, `Presensi`, `Chat`, `Laporan`, `LogPaket`.  
- **View:** File tampilan Blade yang dikelompokkan berdasarkan peran pengguna.  
- **Controller:** Penghubung antara model dan view, menangani logika utama aplikasi.  

Struktur direktori tampilan (`resources/views`) kira-kira seperti berikut:
views/
├── pelanggan/
│ ├── dashboard.blade.php
│ ├── riwayat.blade.php
│ ├── jadwal-latihan.blade.php
│ ├── jadwal-kelas.blade.php
│ ├── sewa-ruangan.blade.php
│ └── chat.blade.php
├── kasir/
│ └── dashboard.blade.php
├── pt/
│ └── dashboard.blade.php
├── manajer/
│ └── dashboard.blade.php
├── layouts/
├── profile/
└── auth/



---

## 🧰 Panduan Instalasi

1. **Clone repository**
   ```bash
   git clone https://github.com/kurtubicode/morefit-project.git
   cd morefit-project

2. **Install Depedensi**
    ```bash
    composer install
    npm install

3. **Siapkan file environment**
    ```bash
    cp .env.example .env
    php artisan key:generate

4. **Konfigurasi database**

    Edit file .env dan sesuaikan dengan pengaturan database lokal:

5. **Jalankan migrasi dan seeder**
    ```bash
    php artisan migrate --seed

6. **Jalankan server**
    ```bash
    php artisan serve
    npm run dev

7. **Akses melalui browser:**
    http://127.0.0.1:8000


## penting!

bikin branch baru biar ga ada bentrok tiap kali mau push. nanti tinggal di merge kalau tugas yang di kerjain udah beres


## Catatan Proyek
Morefit+ dikembangkan sebagai proyek akhir mata kuliah Pemrograman Berorientasi Objek (PBO 1) pada semester 3,
Program Studi Teknologi Rekayasa Perangkat Lunak (TRPL).
Tujuan utama proyek ini adalah mengimplementasikan konsep OOP dan arsitektur MVC dalam framework Laravel.