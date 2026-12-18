# PesisirCare

Sistem Pelaporan Sampah di Kawasan Pesisir.

## Identitas
Proyek PAS Rekayasa Perangkat Lunak — Fitri, NPM 2440304027, Teknik Komputer, Universitas Borneo Tarakan.

## Deskripsi dan tujuan
Aplikasi PHP Native/MySQL untuk pelaporan sampah pesisir, verifikasi administrator, penugasan petugas, pembaruan status, dan rekapan.

## Teknologi
PHP Native, MySQL/MariaDB, HTML5, CSS3, JavaScript, PDO.

## Instalasi Laragon
1. Letakkan folder `PesisirCare` di `C:\laragon\www`.
2. Jalankan Apache dan MySQL.
3. Impor `database/pesisircare_db.sql` melalui phpMyAdmin atau MySQL CLI.
4. Akses `http://localhost/PesisirCare/`.

## Struktur utama
Folder `masyarakat`, `petugas`, dan `admin` dipisahkan berdasarkan role. Komponen bersama ada di `includes/`, konfigurasi di `config/`, aset di `assets/`, dan berkas SQL di `database/`.

## Fitur
Registrasi/login, role, pembuatan dan riwayat laporan, upload foto, verifikasi, penolakan, penugasan, pembaruan status, riwayat status, kategori, data pengguna, dan rekap.

## Test case
Dokumentasi aktual berada di `TEST_CASES.md`. Belum ada klaim keberhasilan sampai dijalankan pada lingkungan Laragon.

## Keterbatasan
Bukti petugas pada implementasi saat ini masih menyimpan catatan bukti; integrasi upload bukti, grafik Chart.js lengkap, pencetakan, pencarian/pagination lanjutan, dan semua halaman CRUD admin dapat dikembangkan dari fondasi ini.

## Redesign UI
UI menggunakan palet hijau environmental, komponen card/panel reusable, navigasi publik responsif, drawer sidebar dashboard, form responsif, dan pratinjau foto laporan. Keberhasilan visual pada resolusi desktop/tablet/HP belum dapat diklaim sampai pengujian browser resolusi dilakukan.
