# BAB VI — BUKTI PROSES REKAYASA

## Catatan ruang lingkup dan validitas bukti

Bab ini disusun berdasarkan keadaan workspace PesisirCare yang diperiksa pada 18 Desember 2026. Tidak ditemukan commit Git atau dokumen BAB I–V yang dapat dipakai untuk membuktikan kronologi lengkap. Oleh karena itu, aktivitas yang tidak memiliki bukti diberi status **BELUM TERSEDIA** atau **BELUM DIUJI**. Urutan subbab rekayasa bukan klaim tanggal pengerjaan.

## 6.1 Git dan Konfigurasi

### Informasi repository

| Aspek | Kondisi |
|---|---|
| Folder proyek | `E:\laragon\www\PesisirCare` |
| Repository Git | Repository induk berada di `E:\laragon\www`; folder proyek belum memiliki `.git` sendiri. |
| Branch | `master` terdeteksi sebagai nama branch aktif, tetapi belum memiliki commit (unborn). |
| Branch lain | Tidak ditemukan. |
| Jumlah commit | 0; `HEAD` tidak tersedia. |
| File proyek terlacak | 0; 62 rekaman status file/folder PesisirCare tercatat untracked, termasuk dokumen BAB VI yang baru dibuat. |
| Remote GitHub/GitLab | Tidak ditemukan. |
| Tag/versi final | Tidak ditemukan. |

Dengan demikian, Git telah diinisialisasi pada folder induk, tetapi belum digunakan sebagai riwayat perubahan PesisirCare. Folder induk memuat proyek/arsip lain; jangan commit dari sana menggunakan `git add .`. Rekomendasi penggunaan Git secara aman terdapat pada [6.1 Git dan Konfigurasi](bab6/6.1_git_dan_konfigurasi.md).

### Teknologi dan konfigurasi

Source menunjukkan PHP Native, HTML, CSS, JavaScript, PDO/MySQL. Runtime yang diperiksa memakai Laragon PHP 8.4.27, MySQL Laragon 5.7.33 pada port 3306, dan Apache port 80. MariaDB XAMPP juga tersedia terpisah pada port 3307. Pada pemeriksaan akhir, layanan di port 80, 3306, dan 3307 merespons; halaman registrasi HTTP 200.

Konfigurasi aplikasi pada `config/database.php` menggunakan fallback lokal yang sesuai dengan instance Laragon. Jangan menyalin kredensial yang terdapat pada README atau konfigurasi lokal ke laporan maupun screenshot.

### README dan versi

[README.md](../README.md) tersedia dan menjelaskan tujuan, stack, struktur, instalasi, serta fitur. README perlu diperbarui sebelum dijadikan panduan final karena lokasi Laragon yang ditulis berbeda dari mesin audit, instruksi impor tidak memperingatkan adanya `DROP TABLE`, dan keterbatasan upload bukti tidak sesuai dengan implementasi saat ini. README juga memiliki blok akun demonstrasi; nilainya tidak direproduksi di Bab ini. `INTEGRASI_DATABASE.md` dan `TEST_CASES.md` masih memuat status pengujian sebelum uji HTTP terbaru; sinkronisasi dokumentasi itu belum dilakukan.

Tag rilis final tidak ditemukan. Dokumen BAB I–V tidak ditemukan di workspace saat audit; penyelarasan istilah dan isi antarbab masih perlu dilakukan dengan laporan pemilik proyek.

## 6.2 Manajemen Risiko

| ID Risiko | Risiko | Penyebab | Dampak | Tingkat Risiko | Mitigasi |
|---|---|---|---|---|---|
| R-01 | Koneksi ke instance/database yang salah | Beberapa service MySQL aktif pada port dan data directory berbeda. | Seluruh halaman yang memakai database gagal; kasus koneksi salah-instance tercatat dalam laporan perbaikan. | Tinggi — aplikasi inti tidak dapat dipakai. | Pastikan MySQL Laragon memakai port/data directory proyek; uji PDO dan halaman registrasi setelah restart. |
| R-02 | Kehilangan data saat impor ulang | SQL proyek mengandung `DROP TABLE IF EXISTS`. | Data pengguna, laporan, penugasan, dan riwayat dapat terhapus. Tidak ada bukti penghapusan pada pekerjaan ini. | Tinggi — dampak langsung dan sulit dipulihkan tanpa backup. | Jangan impor ulang database aktif; backup sebelum pemeliharaan dan gunakan migration non-destruktif. |
| R-03 | Regresi hak akses role | Perubahan route atau pemeriksaan otorisasi yang tidak konsisten. | Akses data/operasi role lain tanpa izin. Pengujian lintas-role yang dilakukan menghasilkan HTTP 403. | Sedang — dampak tinggi, tetapi kontrol tersedia dan perlu regresi rutin. | Pertahankan pemeriksaan role di server dan ulangi pengujian lintas-role setiap ada perubahan. |
| R-04 | Upload foto gagal atau tidak aman | Izin folder, batas ukuran/format, atau kapasitas penyimpanan. | Bukti laporan/penanganan hilang atau tidak dapat diproses. Uji upload end-to-end belum dilakukan. | Sedang — mengurangi kelengkapan laporan dan penanganan. | Uji file valid/invalid/besar, periksa izin folder dan konfigurasi file server, serta backup file unggahan. |
| R-05 | Petugas terlambat memperbarui status | Proses update memerlukan tindakan petugas; pengingat otomatis tidak ditemukan pada source yang diperiksa. | Masyarakat melihat perkembangan yang terlambat. Tidak ada bukti keterlambatan tertentu. | Sedang — mengurangi keterlacakan dan kepercayaan pengguna. | Pantau daftar tugas secara berkala dan catat status setelah tindakan; ajukan pengingat otomatis sebagai CR bila disetujui. |

Penilaian dan alasan mitigasi lebih lengkap terdapat pada [6.2 Manajemen Risiko](bab6/6.2_manajemen_risiko.md).

## 6.3 Pemeliharaan / Permintaan Perubahan

### Change Request

Tidak ditemukan tiket CR formal historis. `CR-DOC-01` adalah ID untuk pencatatan laporan ini, bukan nomor tiket lama.

| Komponen | Keterangan |
|---|---|
| ID CR | CR-DOC-01 (dibuat untuk dokumentasi; nomor formal historis BELUM TERSEDIA) |
| Nama perubahan | Pemulihan koneksi aplikasi ke instance MySQL Laragon yang benar |
| Alasan perubahan | Registrasi gagal karena aplikasi memakai port 3306 sementara instance aktif awal adalah XAMPP MariaDB pada port 3307 dengan database/data directory berbeda. |
| Bagian terdampak | MySQL Laragon, PDO, registrasi, autentikasi, dashboard, dan seluruh modul pembaca database. |
| Analisis dampak | Operasional; tidak mengubah source, struktur, atau data laporan. Service XAMPP tetap berjalan pada portnya. |
| Perubahan yang dilakukan | Menjalankan MySQL Laragon dengan konfigurasi yang menggunakan data directory proyek dan port 3306. |
| Status | Berhasil diverifikasi pada 18 Desember 2026; tidak ada commit source. |

### Pengujian regresi yang dilakukan

| ID Uji | Skenario | Hasil Diharapkan | Hasil Aktual | Status |
|---|---|---|---|---|
| RB-01 | Koneksi PDO dan pembacaan database | Delapan tabel dapat dibaca. | Koneksi sukses; delapan tabel dan sebelas foreign key ditemukan. | PASS |
| RB-02 | Buka registrasi | Form tampil tanpa error koneksi. | HTTP 200; form tampil. | PASS |
| RB-03 | Registrasi akun uji | Akun masyarakat tersimpan dan bisa login. | Berhasil; akun uji dibersihkan sesudahnya. | PASS |
| RB-04 | Email duplikat | Sistem menolak duplikat. | Pesan duplikat tampil. | PASS |
| RB-05 | Login tiap role | Masing-masing menuju dashboard sesuai role. | Masyarakat, administrator, dan petugas berhasil. | PASS |
| RB-06 | Akses role yang salah | Server mengembalikan penolakan. | HTTP 403 pada rute lintas-role yang diuji. | PASS |
| RB-07 | Field laporan wajib kosong | Validasi menolak input sebelum penyimpanan. | Pesan validasi tampil; tidak ada laporan dibuat. | PASS |
| RB-08 | Modul utama yang diuji | Halaman dapat dibuka tanpa fatal error. | Rute publik, dashboard, daftar/profil/riwayat, notifikasi, dan rekap terpilih merespons. | PASS |
| RB-09 | Logout | Sesi berakhir. | Logout ketiga role berhasil. | PASS |
| RB-10 | PHP lint | Seluruh file PHP valid secara sintaks. | 38 file lolos `php -l`. | PASS |
| RB-11 | Upload laporan dan bukti valid | File dan data tersimpan dengan relasi yang benar. | Belum dijalankan karena memerlukan data uji yang mengubah database. | BELUM DIUJI |
| RB-12 | Verifikasi/penolakan, penugasan, update status | Alur status dan relasi konsisten. | Belum dijalankan terhadap laporan/tugas yang sudah ada. | BELUM DIUJI |

Tidak ada hasil FAIL pada pengujian yang dilakukan. “Belum diuji” bukan berarti fitur gagal. Rincian lengkap terdapat pada [6.3 Change Request](bab6/6.3_change_request.md) dan [laporan perbaikan](perbaikan_dan_pengujian_pesisircare.md). File `TEST_CASES.md` belum disinkronkan dan masih menandai skenario awal NOT RUN.

## 6.4 Log Proses / Kontribusi

| No. | Tahapan | Aktivitas dan hasil yang dapat dibuktikan | Bukti |
|---:|---|---|---|
| 1 | Analisis kebutuhan | Tujuan dan fitur terlihat dari README serta modul; dokumen kebutuhan formal tidak ditemukan. | [README](../README.md), source modul |
| 2 | Perancangan sistem | Struktur peran dan komponen terlihat dari folder; diagram desain tidak ditemukan pada dokumentasi saat audit. | `admin/`, `masyarakat/`, `petugas/`, `includes/` |
| 3 | Perancangan database | Skema delapan tabel dan relasi tersedia dan dicocokkan dengan runtime. | [pesisircare_db.sql](../database/pesisircare_db.sql) |
| 4 | Implementasi antarmuka | Halaman PHP, CSS, dan JavaScript tersedia. Pengujian visual lintas perangkat belum tersedia. | `assets/`, `includes/` |
| 5 | Implementasi masyarakat | Registrasi, autentikasi, profil, laporan, riwayat, dan notifikasi ditemukan pada source. | `register.php`, `login.php`, `masyarakat/`, `notifikasi.php` |
| 6 | Implementasi administrator | Dashboard, data laporan/pengguna/petugas, kategori, penugasan, dan rekap ditemukan. | `admin/` |
| 7 | Implementasi petugas | Dashboard, daftar/detail tugas, update penanganan, profil, dan riwayat ditemukan. | `petugas/` |
| 8 | Pengujian | Sebagian koneksi, registrasi, login, otorisasi, rute, validasi, dan sintaks lulus; workflow yang memutasi laporan belum diuji. | [laporan pengujian](perbaikan_dan_pengujian_pesisircare.md) |
| 9 | Pemeliharaan | Instance database yang sesuai dijalankan dan koneksi/registrasi diverifikasi. | [laporan perbaikan](perbaikan_dan_pengujian_pesisircare.md) |
| 10 | Dokumentasi akhir | Berkas BAB VI dan daftar bukti disusun pada pekerjaan ini; screenshot aktual menunggu pengambilan manual. | Folder `bab6/` |

Tidak ada riwayat commit atau catatan kontribusi yang dapat memverifikasi tanggal dan penulis tiap bagian. README mencantumkan identitas proyek, tetapi bukti yang ada tidak cukup untuk mengatribusikan seluruh source kepada orang tertentu atau menyatakan pembagian tugas tim. Rincian batas bukti ada pada [6.4 Log Proses/Kontribusi](bab6/6.4_log_proses_kontribusi.md).

## Bukti screenshot

Folder screenshot telah disiapkan, tetapi tidak ada screenshot aktual yang dibuat pada pekerjaan ini. Nama file, tujuan, lokasi pengambilan, dan subbab pemakaian tersedia pada [daftar bukti screenshot](bab6/daftar_bukti_screenshot.md). Pengambilan screenshot, penyamaran data sensitif, dan penyimpanan gambar harus dilakukan manual.

