# Laporan Perbaikan dan Pengujian PesisirCare

Tanggal pemeriksaan: 18 Desember 2026

## Ringkasan

Halaman registrasi gagal bukan karena kredensial atau implementasi PDO. Apache berjalan, tetapi aplikasi mencoba terhubung ke MySQL pada port `3306`, sedangkan satu-satunya server MySQL yang semula aktif adalah MariaDB XAMPP pada port `3307` dengan direktori data berbeda. Database `pesisircare_db` tidak tersedia pada instance XAMPP tersebut.

Instance MySQL Laragon yang sesuai dengan konfigurasi dan data PesisirCare dijalankan pada port `3306`. Setelah itu koneksi PDO dan halaman registrasi berhasil. Tidak ada source code aplikasi, skema, atau data laporan yang diubah. Akun masyarakat sementara yang dipakai untuk menguji registrasi berhasil dibuat dan kemudian dihapus secara spesifik setelah pengujian.

## Diagnosis dan bukti

| Pemeriksaan | Hasil aktual |
|---|---|
| Apache | Aktif pada port 80; halaman PHP dapat dilayani. |
| Runtime PHP Apache | PHP 8.4.27 dari Laragon, dengan konfigurasi modul PDO MySQL tersedia. |
| Variabel `DB_*` | Tidak disetel; fallback pada `config/database.php` digunakan. |
| Konfigurasi aplikasi | Host `127.0.0.1`, port default `3306`, database `pesisircare_db`, user `root`, password kosong. Nilai ini tidak diubah. |
| Instance MySQL yang semula aktif | Service Windows `mysql` milik XAMPP, MariaDB 10.4.32 pada port `3307`, data directory `C:\xampp\mysql\data`. Database `pesisircare_db` tidak terdaftar pada instance ini. |
| Instance Laragon | MySQL 5.7.33; `my.ini` menunjuk port `3306` dan data directory `E:\laragon\data\mysql`. Berkas tabel `pesisircare_db` sudah ada pada direktori tersebut. |
| Penyebab HTTP 500 | Koneksi aplikasi menuju port/database yang tidak tersedia pada instance MySQL yang sedang aktif; exception ditangkap dan aplikasi menampilkan pesan koneksi generik. |

### Penyebab utama

Laragon MySQL untuk data PesisirCare tidak berjalan. Server XAMPP di port `3307` tidak menggunakan data directory Laragon, sehingga tidak dapat menyediakan database aplikasi. Konfigurasi aplikasi sendiri sudah sesuai dengan konfigurasi MySQL Laragon (`3306`).

## Perbaikan yang dilakukan

- Menjalankan binary MySQL 5.7.33 Laragon dengan `my.ini` proyek, sehingga menggunakan `E:\laragon\data\mysql` dan port `3306`.
- Tidak menghentikan atau mengubah service XAMPP di port `3307`.
- Tidak mengubah file PHP, konfigurasi proyek, SQL, tabel, constraint, atau data laporan.
- Tidak mengimpor ulang `database/pesisircare_db.sql`. Berkas tersebut berisi `DROP TABLE IF EXISTS`; mengimpornya kembali berisiko menghapus tabel dan data yang sudah ada.
- Membuat dokumentasi hasil ini sebagai satu-satunya file proyek yang ditambahkan untuk pekerjaan perbaikan ini.

Pada startup, MySQL mencatat bahwa server sebelumnya tidak dimatikan secara normal dan menjalankan crash recovery InnoDB. Server kemudian melaporkan siap menerima koneksi dan pengujian baca berhasil. Ada pula peringatan Windows EventLog karena proses tidak berjalan dengan hak administratif; peringatan tersebut tidak menghalangi layanan. Konfigurasi `secure-file-priv` yang kosong juga menghasilkan peringatan keamanan MySQL dan perlu ditinjau sebelum database dipakai di luar lingkungan lokal.

## Pemeriksaan database

Koneksi langsung melalui PDO ke `pesisircare_db` di port `3306` berhasil. Database aktif memiliki delapan tabel berikut dan sebelas foreign key:

- `users`
- `categories`
- `reports`
- `assignments`
- `status_history`
- `handling_evidence`
- `notifications`
- `app_counters`

Introspeksi runtime juga mencocokkan nama kolom, tipe data, nullability, default, primary/unique/index keys, serta target seluruh foreign key dengan SQL proyek; tidak ditemukan ketidaksesuaian. Tidak diperlukan perubahan atau migrasi database. Tidak dilakukan `DROP`, `TRUNCATE`, impor SQL, atau penghapusan data yang sudah ada.

## Hasil pengujian

Status **PASS** hanya digunakan untuk pengujian yang benar-benar dijalankan. Pengujian yang memerlukan perubahan pada laporan/tugas lama atau interaksi visual manual ditandai **BELUM DIUJI**.

| No. | Skenario | Hasil |
|---:|---|---|
| 1 | Koneksi database melalui PDO | **PASS** — database `pesisircare_db` tersambung; delapan tabel terbaca. |
| 2 | Buka halaman `register.php` | **PASS** — HTTP 200, form tampil, pesan koneksi gagal tidak muncul. |
| 3 | Registrasi masyarakat valid | **PASS** — akun uji berhasil dibuat dan kemudian dibersihkan. |
| 4 | Registrasi dengan email duplikat | **PASS** — aplikasi menampilkan pesan bahwa email sudah terdaftar. |
| 5 | Login masyarakat | **PASS** — diarahkan ke dashboard masyarakat. |
| 6 | Login administrator | **PASS** — diarahkan ke dashboard administrator. |
| 7 | Login petugas | **PASS** — diarahkan ke dashboard petugas. |
| 8 | Pengiriman laporan valid beserta foto | **BELUM DIUJI** — tidak membuat laporan uji permanen atau mengubah data laporan. |
| 9 | Validasi laporan dengan field wajib kosong | **PASS** — input ditolak dengan pesan validasi; tidak membuat laporan. |
| 10 | Riwayat dan detail laporan masyarakat | Riwayat **PASS**; detail **BELUM DIUJI** melalui browser. |
| 11 | Verifikasi atau penolakan laporan administrator | **BELUM DIUJI** — tindakan akan mengubah laporan yang sudah ada. |
| 12 | Penugasan laporan kepada petugas | **BELUM DIUJI** — tidak mengubah penugasan yang sudah ada. |
| 13 | Daftar tugas petugas | **PASS** — halaman dapat dibuka oleh petugas yang login. |
| 14 | Perubahan status/catatan penanganan | **BELUM DIUJI** — tidak mengubah status tugas yang sudah ada. |
| 15 | Upload foto bukti penanganan | **BELUM DIUJI** — tidak mengubah tugas atau berkas bukti yang sudah ada. |
| 16 | Halaman notifikasi | **PASS** — halaman dapat dibuka oleh masyarakat yang login. |
| 17 | Pembatasan akses role | **PASS** — akses role yang tidak sesuai mengembalikan HTTP 403 untuk tiap role yang diuji. |
| 18 | Logout | **PASS** — logout berhasil untuk masyarakat, administrator, dan petugas. |
| 19 | Dashboard dan rekap | **PASS** — halaman dashboard administrator, petugas, masyarakat, ringkasan publik, dan rekap administrator merespons tanpa error PHP yang terlihat. |
| 20 | Navigasi/tombol dan tampilan visual seluruh halaman | Rute utama yang diuji melalui HTTP **PASS**; klik tombol dan pemeriksaan visual browser **BELUM DIUJI**. |

Pemeriksaan tambahan: 38 berkas PHP lolos `php -l`. Halaman publik beranda, statistik, tentang, alur pelaporan, login, registrasi masyarakat, dan registrasi petugas merespons HTTP 200.

### Fitur yang lulus

- Koneksi PDO ke MySQL Laragon.
- Penayangan halaman publik dan form registrasi.
- Registrasi masyarakat valid, penolakan email duplikat, dan login akun hasil registrasi.
- Login serta logout untuk ketiga role.
- Akses halaman dashboard dan modul daftar/profil/riwayat yang diuji.
- Penolakan akses lintas-role.
- Validasi laporan saat field wajib kosong.
- Pembacaan database dan seluruh tabel yang terdaftar.
- Sintaks seluruh berkas PHP.

### Fitur yang belum lulus uji end-to-end

Tidak ada hasil **FAIL** yang teramati dalam pengujian yang dijalankan. Alur berikut **belum diuji**, bukan dinyatakan gagal: unggah foto laporan yang valid, verifikasi/penolakan laporan, penugasan, pembaruan status penanganan, unggah bukti, dan interaksi visual semua tombol. Tindakan tersebut sengaja tidak dijalankan terhadap data yang sudah ada untuk menghindari perubahan tanpa fixture terisolasi.

## Langkah manual setelah pemeriksaan

1. Untuk penggunaan berikutnya, mulai **MySQL Laragon** dari Laragon dan pastikan port `3306` menggunakan `E:\laragon\data\mysql`. Instance yang dijalankan saat pemeriksaan memakai binary Laragon dan merespons pada port tersebut.
2. Service XAMPP pada port `3307` dibiarkan aktif dan tidak disentuh. Jika tidak diperlukan, hentikan hanya melalui XAMPP Control Panel; jangan mengubah port atau data directory secara acak.
3. Jangan impor ulang berkas SQL proyek ke database yang sudah berisi data karena skrip tersebut menghapus tabel sebelum membuatnya kembali.
4. Jalankan pengujian manual dengan foto uji dan fixture khusus untuk memvalidasi alur laporan → verifikasi → penugasan → penanganan. Bersihkan hanya fixture dan file uji yang dibuat untuk pengujian.
5. Tinjau peringatan `secure-file-priv` sebelum penggunaan selain lokal. Peringatan tersebut tidak menjadi penyebab kegagalan koneksi.

