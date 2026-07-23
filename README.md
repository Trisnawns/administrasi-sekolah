Sistem Administrasi & Presensi Sekolah Terpadu

Sebuah aplikasi berbasis web komprehensif yang dirancang untuk mendigitalisasi dan mengotomatisasi proses administrasi sekolah. Sistem ini mencakup manajemen data master, penjadwalan pelajaran, absensi (termasuk fitur selfie check-in), serta sistem persetujuan izin berjenjang yang melibatkan berbagai role pengguna (Super Admin, Admin, Guru, dan Murid).

---

Fitur Utama
1. Multi-Role Authentication & Authorization (RBAC)
Sistem ini menggunakan Role-Based Access Control (Spati Laravel Permission) yang aman dan terstruktur:
- Super Admin: Akses penuh ke seluruh konfigurasi sistem, data sekolah, dan hak akses.
- Admin: Mengelola data operasional harian (Murid, Guru, Mata Pelajaran, Jadwal Kelas, dan Laporan).
- Guru: 
  - Melakukan presensi mandiri (Check-in Selfie).
  - Melakukan absensi murid di kelas yang diajarnya.
  - Memproses (Menyetujui/Menolak) pengajuan izin murid.
  - Mengajukan cuti / tugas luar / izin ke Admin.
- Murid: 
  - Melihat jadwal pelajaran harian.
  - Mengajukan izin ketidakhadiran dengan melampirkan foto bukti (Surat Dokter, dll).

2. Manajemen Jadwal & Absensi Dinamis
- Jadwal Pelajaran: Pemetaan jadwal dinamis berdasarkan hari, jam mulai-selesai, mata pelajaran, guru pengajar, dan kelas.
- Presensi Selfie Guru: Fitur presensi guru yang dilengkapi dengan integrasi webcam. Guru hanya bisa absen untuk mata pelajaran yang sedang aktif pada hari itu.
- Absensi Murid Otomatis: Daftar absensi murid disesuaikan secara real-time. Jika murid berstatus "Lulus/Keluar", data otomatis disembunyikan.

3. Sistem Approval Izin Cerdas
- Integrasi Penuh: Jika murid mengajukan izin untuk hari ini, izin tersebut otomatis diteruskan ke seluruh Guru Mata Pelajaran yang mengajar di kelas murid tersebut pada hari ini.
- Persetujuan Satu Pintu (Smart Approval): Apabila salah satu Guru Mata Pelajaran (atau Wali Kelas) telah memproses/menyetujui izin murid tersebut, maka status izin untuk seluruh mata pelajaran di hari yang sama akan otomatis disetujui tanpa perlu persetujuan berulang.
- Tipe Izin Lengkap: Mendukung Sakit, Izin, Cuti, dan Tugas Luar (khusus Guru) dengan lampiran bukti.

4. Pelaporan & Export (PDF)
- Generate rekapitulasi data kehadiran bulanan dan harian secara akurat.
- Export langsung ke dalam format PDF untuk keperluan arsip administrasi.

---

Tech Stack & Requirements
- Framework: Laravel 10.x (PHP 8.1+)
- Database: MySQL 8+ / MariaDB
- Frontend: HTML5, CSS3, Bootstrap 5, JavaScript Vanilla (Webcam API untuk Selfie)
- Library: spatie/laravel-permission (untuk RBAC), barryvdh/laravel-dompdf (untuk export PDF).

---
Dokumentasi Tampilan Projek

1. Foto Cover/Dashboard
<img width="1919" height="1014" alt="image" src="https://github.com/user-attachments/assets/5982e106-037f-4600-a6d4-b8aac7865c01" />

2. Dashboard Guru terdapat fitur "Webcam Selfie"
<img width="1916" height="1006" alt="image" src="https://github.com/user-attachments/assets/fac06c71-830b-4455-93e7-9ace4dd6622e" />

3. Foto Approval perizinan
<img width="1915" height="1000" alt="image" src="https://github.com/user-attachments/assets/5422497d-6f4a-4672-8fee-a2350fdc6744" />

4. Foto Hasil Export PDF
<img width="1919" height="1013" alt="image" src="https://github.com/user-attachments/assets/4ef3f6dd-ff98-41f0-8a8b-e951fec72fcb" />
<img width="1904" height="852" alt="image" src="https://github.com/user-attachments/assets/48a38857-b15a-4c92-a8cd-8991c2d7842c" />

---

Akun Demo (Testing Credentials)

Gunakan akun berikut untuk menguji coba fitur berdasarkan role (Password untuk semua akun: password):
- Super Admin: superadmin@gmail.com. Memiliki akses penuh ke sistem.
- Guru (Wali Kelas): budi@gmail.com. Memiliki akses fitur absensi selfie & setujui izin murid. 
- Murid: ahmda@gail.com. Memiliki tes fitur pengajuan izin ketidakhadiran.

