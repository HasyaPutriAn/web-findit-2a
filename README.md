
# FindIt - Sistem Informasi Barang Hilang dan Ditemukan

**FindIt** merupakan sistem informasi berbasis web yang dirancang untuk membantu mahasiswa dan civitas akademika Universitas Nusantara PGRI Kediri dalam melaporkan, mencari, dan mengelola informasi barang hilang maupun ditemukan di lingkungan kampus.

## 1. Latar Belakang

Informasi mengenai barang hilang dan ditemukan di lingkungan kampus sering kali disampaikan melalui grup WhatsApp atau komunikasi secara langsung. Cara tersebut belum sepenuhnya efektif karena informasi mudah tertumpuk, sulit ditelusuri, dan belum memiliki proses verifikasi yang terstruktur.

FindIt dikembangkan sebagai solusi melalui platform terpusat yang memungkinkan pengguna membuat laporan, mencari informasi barang, serta mengajukan klaim kepemilikan dengan proses verifikasi oleh admin.

## 2. Identifikasi Masalah

Beberapa permasalahan yang menjadi dasar pengembangan FindIt:

- Informasi barang hilang dan ditemukan masih tersebar.
- Belum tersedia platform khusus untuk mengelola laporan barang.
- Informasi yang beredar belum tentu terverifikasi.
- Proses klaim kepemilikan belum terdokumentasi dengan baik.
- Belum tersedia pencatatan serah terima barang secara terstruktur.

## 3. Tujuan Sistem

FindIt dikembangkan untuk:

- Memusatkan informasi barang hilang dan ditemukan.
- Mempermudah proses pelaporan dan pencarian barang.
- Membantu admin melakukan verifikasi laporan.
- Mengelola pengajuan klaim kepemilikan.
- Mendokumentasikan proses pengembalian barang.

## 4. Keterkaitan dengan SDGs

FindIt mengacu pada **Sustainable Development Goals (SDGs) ke-16: Peace, Justice and Strong Institutions**.

Keterkaitan tersebut berfokus pada:

- Target 16.6: Mendukung pengelolaan informasi dan pelayanan yang lebih efektif, transparan, serta akuntabel.
- Target 16.7: Mendukung pelayanan yang responsif dan melibatkan pengguna.

Kontribusi FindIt terhadap SDG 16 bersifat tidak langsung melalui penerapan sistem informasi yang lebih terstruktur di lingkungan kampus.

## 5. Pengguna Sistem

FindIt memiliki dua jenis pengguna:

| Pengguna | Hak Akses |
|---|---|
| Mahasiswa dan Civitas Akademika | Registrasi, login, membuat laporan, mencari barang, mengajukan klaim, dan melihat status laporan |
| Admin | Memverifikasi laporan, memeriksa klaim, mengelola data, dan mencatat serah terima barang |

## 6. Alur Kerja Sistem

1. Pengguna melakukan registrasi dan login menggunakan identitas kampus.
2. Pengguna membuat laporan barang hilang atau ditemukan.
3. Admin memeriksa dan memverifikasi laporan.
4. Laporan yang disetujui ditampilkan dalam katalog FindIt.
5. Pengguna yang merasa memiliki barang dapat mengajukan klaim dengan bukti pendukung.
6. Admin memeriksa pengajuan klaim.
7. Jika klaim disetujui, proses serah terima barang dicatat oleh admin.

## 7. Fitur Utama

| Fitur | Keterangan |
|---|---|
| Autentikasi | Registrasi dan login pengguna |
| Pelaporan Barang | Membuat laporan kehilangan atau penemuan |
| Katalog Barang | Melihat informasi barang yang telah diverifikasi |
| Pencarian Barang | Mencari barang berdasarkan nama atau kategori |
| Pengajuan Klaim | Mengajukan kepemilikan barang dengan bukti |
| Verifikasi Admin | Memeriksa laporan dan klaim |
| Riwayat Status | Memantau perkembangan laporan dan klaim |
| Serah Terima | Mencatat proses pengembalian barang |

## 8. Rancangan Basis Data

FindIt menggunakan lima tabel utama:

| Tabel | Fungsi |
|---|---|
| users | Menyimpan data akun pengguna dan admin |
| items | Menyimpan informasi barang |
| reports | Menyimpan laporan kehilangan dan penemuan |
| claims | Menyimpan pengajuan klaim kepemilikan |
| handover_records | Menyimpan catatan serah terima barang |

Pemisahan tabel dilakukan agar setiap proses memiliki struktur data dan tanggung jawab yang jelas.

## 9. Teknologi yang Digunakan

- PHP
- Laravel
- MySQL
- XAMPP
- HTML
- CSS
- JavaScript
- Bootstrap 5
- Git dan GitHub
- Visual Studio Code

## 10. Pembagian Tugas Tim

| Anggota | Tanggung Jawab |
|---|---|
| Hasya | Modul Items, integrasi sistem, dan koordinasi tim |
| Dhea | Modul Reports |
| Kisi | Modul Claims |
| Seva | Modul Handover Records |

Pengembangan dilakukan secara kolaboratif menggunakan Git dan GitHub agar setiap anggota dapat mengerjakan modul masing-masing dalam satu repository.

## 11. Keamanan Sistem

Beberapa aspek keamanan yang diperhatikan:

- Kata sandi disimpan menggunakan metode hashing.
- Hak akses admin dan pengguna dibedakan.
- Laporan harus melalui proses verifikasi.
- Bukti klaim tidak ditampilkan secara publik.
- Serah terima hanya dicatat setelah klaim disetujui.

## 12. Cara Instalasi dan Menjalankan Project

### Persyaratan

- PHP
- Composer
- MySQL
- Git

### Langkah Instalasi

1. Clone repository:

   ```bash
   git clone URL_REPOSITORY
   ```

2. Masuk ke folder project:

   ```bash
   cd findit-kampus
   ```

3. Instal dependency:

   ```bash
   composer install
   ```

4. Salin file `.env.example` menjadi `.env`.

5. Buat application key:

   ```bash
   php artisan key:generate
   ```

6. Buat database MySQL dengan nama `findit_kampus`.

7. Atur konfigurasi database pada file `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=findit_kampus
   DB_USERNAME=root
   DB_PASSWORD=
   ```

8. Jalankan migration:

   ```bash
   php artisan migrate
   ```

9. Buat akun demo agar dapat mencoba login menggunakan NIM:

   ```bash
   php artisan db:seed
   ```

   Gunakan NIM `20260000` dan password `password`.

10. Buat tautan agar foto yang diunggah dapat diakses dari browser:

   ```bash
   php artisan storage:link
   ```

11. Jalankan server Laravel:

   ```bash
   php artisan serve
   ```

12. Buka browser dan akses:

   ```text
   http://127.0.0.1:8000
   ```

## 13. Status Pengembangan

**Status: Dalam Tahap Pengembangan**

Pengembangan FindIt dilakukan secara bertahap, mulai dari perancangan basis data, pembuatan modul, integrasi sistem, hingga pengujian aplikasi.

Fitur dinyatakan selesai setelah berhasil diimplementasikan dan diuji.

## 14. Penutup

FindIt dirancang bukan sekadar sebagai media pengumuman barang hilang, tetapi sebagai sistem informasi yang membantu mengelola proses pelaporan hingga pengembalian barang secara lebih terstruktur.

Melalui pengembangan ini, kami menerapkan konsep analisis sistem, perancangan basis data, pemrograman web, serta kolaborasi pengembangan perangkat lunak untuk menjawab permasalahan nyata di lingkungan kampus.

---

**FindIt - Temukan Informasi, Kembalikan Kepemilikan.**
