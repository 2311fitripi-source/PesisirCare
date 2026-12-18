# Laporan Integrasi Database PesisirCare

## Struktur aktual yang diperiksa

Kedelapan tabel berikut tersedia pada database `pesisircare_db`:
`users`, `categories`, `reports`, `assignments`, `status_history`, `handling_evidence`, `notifications`, dan `app_counters`.

Nama kolom dan relasi utama sesuai query aplikasi. Tidak ada tabel atau data PesisirCare yang dihapus dan tidak ada database proyek lain yang disentuh.

## Perubahan implementasi

- `config/database.php` menggunakan PDO/MySQL, utf8mb4, environment variable dengan fallback Laragon, prepared statement options, dan pesan kesalahan yang tidak membocorkan detail.
- Query fitur sudah menggunakan tabel dan kolom aktual.
- Penugasan, verifikasi/penolakan, pembaruan status, bukti penanganan, dan laporan status memiliki penulisan transaksional pada tempat yang relevan.
- Notifikasi ditulis ke tabel `notifications` untuk pelapor, petugas, dan admin alur relevan; halaman `notifikasi.php` menampilkan notifikasi pengguna.
- Bukti penanganan petugas mendukung upload JPG/PNG/WEBP maksimum 2 MB saat menyelesaikan tugas.
- Pemeriksaan role dan batas kepemilikan laporan/tugas dipertahankan pada halaman PHP.

## Pengujian aktual

- Koneksi PDO berhasil; database `pesisircare_db` terdeteksi dan jumlah tabel 8.
- Password demonstrasi pada tabel `users` terverifikasi untuk password `password` pada ketiga akun demonstrasi.
- Seluruh file PHP lolos `php -l`.
- Pengujian HTTP end-to-end belum dapat dijalankan karena Apache Laragon saat pemeriksaan tidak menyajikan virtual host PesisirCare pada URL yang diuji dan mengarahkan host uji ke konfigurasi situs lain.

## Fitur belum diuji browser

Login setiap role, registrasi, pembuatan/unggah laporan, verifikasi, penugasan, perubahan status, upload bukti, riwayat, dan rekap harus diuji manual setelah virtual host Apache dipastikan aktif.

## Menjalankan di Laragon

1. Pastikan Apache dan MySQL aktif.
2. Pastikan virtual host PesisirCare memuat folder `E:\laragon\www\PesisirCare`.
3. Tambahkan `PesisirCare.test` ke hosts jika Laragon Menu > Apache > Restart tidak menambahkan otomatis.
4. Pastikan folder PesisirCare aktif pada Apache/DocumentRoot atau pindahkan akses melalui virtual host.
5. Buka `http://PesisirCare.test/` dan login menggunakan akun demonstrasi README.

Tidak diperlukan migration SQL karena struktur aktual sudah sesuai dengan query yang digunakan.
