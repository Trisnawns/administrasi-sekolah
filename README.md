# 🏫 Sistem Administrasi & Presensi Sekolah Terpadu

Sebuah aplikasi berbasis web komprehensif yang dirancang untuk mendigitalisasi dan mengotomatisasi proses administrasi sekolah. Sistem ini mencakup manajemen data master, penjadwalan pelajaran, absensi (termasuk fitur *selfie check-in*), serta sistem persetujuan izin berjenjang yang melibatkan berbagai role pengguna (Super Admin, Admin, Guru, dan Murid).

---

## ✨ Fitur Utama

### 🔐 1. Multi-Role Authentication & Authorization (RBAC)
Sistem ini menggunakan *Role-Based Access Control* (Spati Laravel Permission) yang aman dan terstruktur:
- **Super Admin**: Akses penuh ke seluruh konfigurasi sistem, data sekolah, dan hak akses.
- **Admin**: Mengelola data operasional harian (Murid, Guru, Mata Pelajaran, Jadwal Kelas, dan Laporan).
- **Guru**: 
  - Melakukan presensi mandiri (Check-in Selfie).
  - Melakukan absensi murid di kelas yang diajarnya.
  - Memproses (Menyetujui/Menolak) pengajuan izin murid.
  - Mengajukan cuti / tugas luar / izin ke Admin.
- **Murid**: 
  - Melihat jadwal pelajaran harian.
  - Mengajukan izin ketidakhadiran dengan melampirkan foto bukti (Surat Dokter, dll).

### 📅 2. Manajemen Jadwal & Absensi Dinamis
- **Jadwal Pelajaran**: Pemetaan jadwal dinamis berdasarkan hari, jam mulai-selesai, mata pelajaran, guru pengajar, dan kelas.
- **Presensi Selfie Guru**: Fitur presensi guru yang dilengkapi dengan integrasi webcam. Guru hanya bisa absen untuk mata pelajaran yang sedang aktif pada hari itu.
- **Absensi Murid Otomatis**: Daftar absensi murid disesuaikan secara real-time. Jika murid berstatus "Lulus/Keluar", data otomatis disembunyikan.

### 📝 3. Sistem Approval Izin Cerdas
- **Integrasi Penuh**: Jika murid mengajukan izin untuk hari ini, izin tersebut otomatis diteruskan ke **seluruh Guru Mata Pelajaran** yang mengajar di kelas murid tersebut pada hari ini.
- **Persetujuan Satu Pintu (*Smart Approval*)**: Apabila salah satu Guru Mata Pelajaran (atau Wali Kelas) telah memproses/menyetujui izin murid tersebut, maka status izin untuk seluruh mata pelajaran di hari yang sama akan otomatis disetujui tanpa perlu persetujuan berulang.
- **Tipe Izin Lengkap**: Mendukung Sakit, Izin, Cuti, dan Tugas Luar (khusus Guru) dengan lampiran bukti.

### 📊 4. Pelaporan & Export (PDF)
- Generate rekapitulasi data kehadiran bulanan dan harian secara akurat.
- Export langsung ke dalam format PDF untuk keperluan arsip administrasi.

---

## 🛠️ Tech Stack & Requirements
- **Framework**: Laravel 10.x (PHP 8.1+)
- **Database**: MySQL 8+ / MariaDB
- **Frontend**: HTML5, CSS3, Bootstrap 5, JavaScript Vanilla (Webcam API untuk Selfie)
- **Library**: `spatie/laravel-permission` (untuk RBAC), `barryvdh/laravel-dompdf` (untuk export PDF).

---

## 🚀 Panduan Instalasi (Installation Guide)

Ikuti langkah-langkah berikut untuk menjalankan aplikasi ini di komputer lokal Anda:

1. **Clone Repository**
   ```bash
   git clone https://github.com/username-anda/administrasi-sekolah.git
   cd administrasi-sekolah
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   npm run build
   ```

3. **Konfigurasi Environment**
   Duplikat file `.env.example` dan ubah namanya menjadi `.env`, lalu sesuaikan kredensial database Anda.
   ```bash
   cp .env.example .env
   ```
   Buka file `.env` dan atur koneksi database:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=administrasi_sekolah
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate App Key & Link Storage**
   ```bash
   php artisan key:generate
   php artisan storage:link
   ```

5. **Jalankan Migrasi & Seeder Database**
   Perintah ini akan membuat struktur tabel beserta data default (termasuk akun pengguna untuk testing).
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Jalankan Local Development Server**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui browser di: `http://localhost:8000`

---

## 🔑 Akun Demo (Testing Credentials)

Gunakan akun berikut untuk menguji coba fitur berdasarkan *role* (Password untuk semua akun: `password`):

| Role | Email | Deskripsi |
|------|-------|-----------|
| **Super Admin** | `superadmin@sekolah.com` | Akses penuh ke sistem. |
| **Admin** | `admin@sekolah.com` | Manajemen data master. |
| **Guru (Wali Kelas)** | `guru1@sekolah.com` | Tes fitur absensi selfie & setujui izin murid. |
| **Murid** | `murid1@sekolah.com` | Tes fitur pengajuan izin ketidakhadiran. |

---

## 📸 Dokumentasi Visual (Screenshots)
*(Opsional: Anda bisa menambahkan folder `/docs` dan memasukkan screenshot aplikasi di sini)*
- `[Screenshot Dashboard Admin]`
- `[Screenshot Form Absen Selfie Guru]`
- `[Screenshot Halaman Approval Izin Murid]`

---

Dibuat dengan ❤️ untuk kemudahan administrasi institusi pendidikan.
