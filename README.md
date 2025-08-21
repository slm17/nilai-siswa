# 📚 Aplikasi Pengelolaan Nilai Siswa

<div align="center">

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)
[![Node.js](https://img.shields.io/badge/Node.js-20+-339933?style=for-the-badge&logo=nodedotjs&logoColor=white)](https://nodejs.org)

**Sistem manajemen nilai siswa modern berbasis Laravel dengan fitur lengkap untuk sekolah**

[Instalasi](#-instalasi) • [Fitur](#-fitur-utama) • [Penggunaan](#-penggunaan) • [Kontribusi](#-kontribusi)

</div>

---

## 🎯 Tentang Project

Aplikasi Pengelolaan Nilai Siswa adalah sistem manajemen sekolah yang dirancang untuk memudahkan administrasi akademik. Dibangun dengan teknologi modern menggunakan **Laravel 12**, **PHP 8.2+**, **MySQL 8**, dan **Vite**, aplikasi ini menyediakan solusi terintegrasi untuk pengelolaan data siswa, guru, kelas, mata pelajaran, serta pengolahan nilai dan rapor.

## ✨ Fitur Utama

### 🔐 **Autentikasi & Otorisasi**

-   **Multi-role authentication** (Admin, Guru, Siswa)
-   **Role-based access control** dengan middleware Laravel
-   **Secure password hashing** dan session management

### 📊 **Dashboard Interaktif**

-   **Admin Dashboard**: Statistik lengkap siswa, guru, nilai, dan trend akademik
-   **Guru Dashboard**: Manajemen kelas dan mata pelajaran yang diajar
-   **Siswa Dashboard**: Akses nilai pribadi dan riwayat akademik

### 🗂️ **Manajemen Data Master**

-   ✅ **CRUD Kelas** - Kelola data kelas dengan mudah
-   ✅ **CRUD Siswa** - Manajemen profil dan data siswa lengkap
-   ✅ **CRUD Guru** - Administrasi data pengajar
-   ✅ **CRUD Mata Pelajaran** - Katalog mata pelajaran sekolah
-   ✅ **CRUD Tahun Ajaran** - Pengaturan periode akademik
-   ✅ **Manajemen Pengajar** - Relasi guru, kelas, mapel, dan tahun ajaran

### 📝 **Sistem Penilaian**

-   **Input nilai multi-komponen** (Tugas, UTS, UAS)
-   **Perhitungan otomatis** nilai akhir dengan bobot terukur
-   **Validasi duplikasi** untuk mencegah nilai ganda
-   **Riwayat penilaian** yang dapat dilacak

### 📄 **Laporan & Dokumentasi**

-   **Rekap nilai** per kelas, mata pelajaran, dan tahun ajaran
-   **Export rapor siswa** dalam format PDF berkualitas tinggi
-   **Analytics dashboard** untuk monitoring performa akademik

### 👥 **User Management**

-   **Password reset** oleh administrator
-   **Force password change** pada login pertama
-   **User activity logging** untuk audit trail

---

## 🛠️ Teknologi Stack

| Kategori            | Teknologi | Versi  |
| ------------------- | --------- | ------ |
| **Backend**         | Laravel   | 12.x   |
| **Language**        | PHP       | 8.4+   |
| **Database**        | MySQL     | 8.0    |
| **Frontend Build**  | Vite      | Latest |
| **Package Manager** | Composer  | 2.x    |
| **Node Runtime**    | Node.js   | 22+    |

---

## 📋 Prasyarat

Sebelum memulai instalasi, pastikan sistem Anda memiliki:

-   ✅ [**PHP 8.2+**](https://www.php.net/downloads) dengan ekstensi yang diperlukan
-   ✅ [**Composer 2.x**](https://getcomposer.org/download/) untuk dependency management
-   ✅ [**Node.js v20+**](https://nodejs.org/) dan npm untuk frontend assets
-   ✅ [**MySQL 8**](https://dev.mysql.com/downloads/) atau Docker container
-   ✅ [**Git**](https://git-scm.com/) (opsional, untuk version control)

---

## ⚡ Instalasi

### 1️⃣ **Setup Database**

Buat database baru di MySQL:

```sql
CREATE DATABASE laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

**Atau menggunakan Docker:**

```bash
docker run -d --name mysql-container \
  -e MYSQL_ROOT_PASSWORD=Password123! \
  -e MYSQL_DATABASE=laravel \
  -p 3306:3306 \
  mysql:8
```

### 2️⃣ **Konfigurasi Environment**

```bash
# Salin dan edit file environment
cp .env.example .env
```

Edit konfigurasi database di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=Password123!
```

### 3️⃣ **Instalasi Dependencies**

```bash
# Generate application key
php artisan key:generate

# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install

# Create storage symbolic link (opsional)
php artisan storage:link
```

### 4️⃣ **Database Migration**

```bash
# Jalankan migrasi database
php artisan migrate:fresh
```

### 5️⃣ **Buat Akun Administrator**

```bash
php artisan tinker
```

Di dalam Tinker, jalankan:

```php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

User::create([
    'name' => 'Administrator',
    'email' => 'admin@sekolah.com',
    'password' => Hash::make('Password123!'),
    'role' => 'admin',
]);

exit
```

---

## 🚀 Menjalankan Aplikasi

### Development Mode

**Terminal 1** - Laravel Development Server:

```bash
npm run dev
# Akses: http://127.0.0.1:8000
```

---

## 🔑 Akses Pertama

Setelah instalasi berhasil, login dengan kredensial berikut:

```
Email: admin@sekolah.com
Password: Password123!
```

> ⚠️ **Penting**: Segera ubah password default setelah login pertama untuk keamanan.

---

## 📖 Penggunaan

### Untuk Administrator

1. **Login** ke dashboard admin
2. **Setup data master**: buat kelas, mata pelajaran, tahun ajaran
3. **Tambah guru dan siswa** ke dalam sistem
4. **Assign guru** ke kelas dan mata pelajaran
5. **Monitor aktivitas** melalui dashboard analytics

### Untuk Guru

1. **Login** dengan akun guru
2. **Lihat kelas** yang diajar di dashboard
3. **Input nilai siswa** untuk setiap mata pelajaran
4. **Generate laporan** nilai per kelas

### Untuk Siswa

1. **Login** dengan akun siswa
2. **Lihat nilai** untuk semua mata pelajaran
3. **Download rapor** dalam format PDF
4. **Track progress** akademik pribadi

---

## 📚 Cheat Sheet

### Perintah Utama

```bash
# Setup project baru
composer install && npm install
php artisan key:generate
php artisan migrate:fresh

# Development
php artisan serve         # Backend server
npm run dev              # Frontend dev server
php artisan tinker       # Laravel REPL

# Production
npm run build            # Build assets
php artisan optimize     # Optimize for production
php artisan config:cache # Cache configuration
```

### Useful Artisan Commands

```bash
php artisan make:controller ControllerName    # Buat controller
php artisan make:model ModelName -m           # Buat model + migration
php artisan make:seeder SeederName            # Buat database seeder
php artisan migrate:status                    # Cek status migrasi
php artisan route:list                        # Lihat semua routes
```

---

<div align="center">

**⭐ Jika project ini membantu, jangan lupa kasih star! ⭐**

Made with ❤️ by [Your Team Name]

</div>
