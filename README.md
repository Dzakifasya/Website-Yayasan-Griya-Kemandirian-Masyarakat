# Website Yayasan Griya Kemandirian Masyarakat

<p align="center">
  <strong>Website Resmi Yayasan Griya Kemandirian Masyarakat (GKM)</strong>
  <br>
  Platform informasi digital untuk memperkenalkan yayasan, program pemberdayaan, publikasi kegiatan, dan membuka peluang kemitraan.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/Database-MySQL%2FMariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="Database">
  <img src="https://img.shields.io/badge/Status-Development-blue?style=for-the-badge" alt="Development">
</p>

---

## Tentang Project

**Website Yayasan Griya Kemandirian Masyarakat (GKM)** merupakan aplikasi berbasis web yang dikembangkan untuk menyediakan pusat informasi digital mengenai profil, program, kegiatan, dan aktivitas yayasan.

Website ini dirancang agar masyarakat dapat memperoleh informasi dengan mudah, mengenal program-program yayasan, membaca publikasi kegiatan, serta mengakses informasi kemitraan dan kontak.

Selain halaman publik, website ini dilengkapi dengan halaman pengelola yang memungkinkan administrator mengelola konten website melalui dashboard.

## Fitur Utama

### 🌐 Halaman Publik

| Fitur | Deskripsi |
|---|---|
| Beranda | Menampilkan informasi utama dan pengenalan yayasan. |
| Profil Yayasan | Menyajikan informasi mengenai profil dan identitas yayasan. |
| Program | Menampilkan katalog program dan detail program yayasan. |
| Publikasi | Menampilkan berita, artikel, dan informasi kegiatan yayasan. |
| Kemitraan | Menyediakan informasi dan formulir pengajuan kerja sama. |
| Kontak | Menampilkan informasi kontak yayasan. |

### 🔐 Dashboard Pengelola

| Fitur | Deskripsi |
|---|---|
| Login Pengelola | Autentikasi untuk mengakses halaman pengelolaan. |
| Dashboard | Halaman utama pengelola website. |
| Manajemen Konten | Menambahkan, melihat, mengedit, dan menghapus konten website. |
| Logout | Mengakhiri sesi pengelola. |

## Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP 8.3+ | Bahasa pemrograman backend. |
| Laravel 13 | Framework pengembangan aplikasi web. |
| MySQL / MariaDB | Sistem manajemen basis data. |
| Blade | Template engine Laravel. |
| HTML5 | Struktur halaman website. |
| CSS3 | Styling dan tampilan antarmuka. |
| JavaScript | Interaktivitas halaman website. |
| Composer | Dependency management PHP. |
| Git & GitHub | Version control dan penyimpanan source code. |

## Persyaratan Sistem

Sebelum menjalankan project, pastikan perangkat telah memiliki:

- PHP versi 8.3 atau lebih baru yang kompatibel dengan Laravel 13.
- Composer.
- MySQL atau MariaDB.
- Web browser.
- Git (opsional, untuk version control).

Ekstensi PHP yang diperlukan antara lain:

- OpenSSL
- PDO
- PDO MySQL
- Mbstring
- Ctype
- Fileinfo
- JSON
- XML
- Curl
- GD
- ZIP

## Instalasi dan Menjalankan Project

### 1. Clone Repository

```bash
git clone https://github.com/Dzakifasya/Website-Yayasan-Griya-Kemandirian-Masyarakat.git
```

### 2. Masuk ke Direktori Project

```bash
cd Website-Yayasan-Griya-Kemandirian-Masyarakat
```

### 3. Install Dependency

```bash
composer install
```

### 4. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Linux / macOS:

```bash
cp .env.example .env
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Konfigurasi Database

Buat database dengan nama:

```sql
CREATE DATABASE yayasan_gkm;
```

Sesuaikan konfigurasi database pada file `.env`:

```env
APP_NAME="Yayasan GKM"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=yayasan_gkm
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password database dengan konfigurasi perangkat masing-masing.

Jika file database `database/yayasan_gkm.sql` tersedia di repository, import file tersebut ke database `yayasan_gkm` sebelum menjalankan aplikasi.

### 7. Buat Storage Link

```bash
php artisan storage:link
```

Perintah ini menghubungkan direktori penyimpanan publik Laravel ke direktori `public/storage`, sehingga file gambar dapat diakses melalui website.

### 8. Jalankan Aplikasi

```bash
php artisan serve
```

Buka website melalui browser:

```text
http://127.0.0.1:8000
```

Halaman login pengelola:

```text
http://127.0.0.1:8000/pengelola/login
```

> **Catatan:** Pastikan database telah dikonfigurasi dan data akun pengelola tersedia sebelum mencoba login.

## Struktur Direktori

```text
yayasan-gkm/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
│
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   └── yayasan_gkm.sql
│
├── public/
│   └── storage/
│
├── resources/
│   └── views/
│       ├── auth/
│       ├── kemitraan/
│       ├── kontak/
│       ├── pengelola/
│       ├── profil/
│       └── ...
│
├── routes/
│   └── web.php
│
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
└── README.md
```

*Struktur di atas merupakan gambaran direktori utama project.*

## Keamanan

Beberapa hal yang perlu diperhatikan ketika menggunakan atau mengembangkan project ini:

- Jangan mengunggah file `.env` ke repository publik.
- Jangan menyimpan password database atau kredensial administrator di dalam source code.
- Gunakan `.env.example` sebagai contoh konfigurasi environment.
- Jangan mengunggah file backup database yang berisi data sensitif.
- Pastikan autentikasi diterapkan pada halaman pengelola.

## Pengembangan

Project ini dikembangkan sebagai bagian dari kegiatan pengembangan perangkat lunak pada bidang Rekayasa Perangkat Lunak.

Pengembangan dilakukan menggunakan framework Laravel dengan pendekatan aplikasi web yang memisahkan halaman publik dan halaman pengelolaan konten.

## Kontributor
Dzaki Fasyа
Dedi Kurnia Siregar
Nabila F Andina Lubis
Muhammad Rizky Ardiansyah
Salma Haniya Rahma
Labibah Nurrahmah
Nicha Amelia Srg

**Project:** Website Yayasan Griya Kemandirian Masyarakat (GKM)

---

<p align="center">
  <strong>Yayasan Griya Kemandirian Masyarakat</strong>
  <br>
  <sub>Membangun kemandirian dan memberikan manfaat bagi masyarakat.</sub>
</p>