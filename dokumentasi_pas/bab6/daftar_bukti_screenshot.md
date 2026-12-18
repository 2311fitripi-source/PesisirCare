# Daftar Bukti Screenshot BAB VI

Folder `bukti/` disiapkan untuk menyimpan screenshot yang diambil langsung oleh pemilik proyek. Belum ada screenshot yang dibuat atau dimasukkan; tidak ada gambar ilustrasi yang diklaim sebagai bukti aktual.

| Nama file yang disarankan | Tujuan bukti | Lokasi pengambilan | Subbab |
|---|---|---|---|
| `01_struktur_folder.png` | Menunjukkan struktur proyek PesisirCare, termasuk config, database, assets, includes, dan modul role. | VS Code Explorer; fokuskan hanya folder proyek. | 6.1, 6.4 |
| `02_git_branch.png` | Membuktikan kondisi branch saat ini. Tampilkan `master` sebagai branch unborn/no commit, bukan branch dengan riwayat. | Terminal VS Code pada folder proyek; jalankan `git -C E:\laragon\www branch --show-current`. | 6.1 |
| `03_git_log.png` | Membuktikan belum ada riwayat commit untuk repository induk. | Terminal VS Code; jalankan `git -C E:\laragon\www log --oneline` dan tangkap pesan no commits. | 6.1 |
| `04_git_status.png` | Menunjukkan status untracked proyek tanpa memasukkan daftar file saudara yang tidak relevan. | Terminal; jalankan `git -C E:\laragon\www status --short --untracked-files=all -- PesisirCare`. | 6.1 |
| `05_readme.png` | Menunjukkan ringkasan tujuan, teknologi, struktur, dan petunjuk instalasi. | Editor VS Code membuka `README.md`; jangan tampilkan blok akun demo/kredensial. | 6.1, 6.4 |
| `06_skema_database.png` | Menunjukkan nama tabel dan struktur skema aktual, bukan isi data pengguna. | phpMyAdmin/HeidiSQL pada tab struktur database `pesisircare_db`; sembunyikan kredensial dan isi baris data. | 6.1, 6.4 |
| `07_bukti_cr_koneksi.png` | Membuktikan konfigurasi port/data directory dan catatan pemulihan koneksi. | VS Code membuka konfigurasi non-rahasia serta laporan perbaikan; crop/blur nilai kredensial jika tampak. | 6.3 |
| `08_register_http.png` | Membuktikan halaman registrasi dapat dibuka setelah service yang benar aktif. | Browser pada `http://localhost/PesisirCare/register.php`; pastikan tidak ada akun/email pribadi di layar. | 6.3 |
| `09_regresi_registrasi.png` | Membuktikan registrasi uji dan penolakan email duplikat yang dilakukan pada sesi pengujian. | Ambil saat mengulang uji manual dengan akun uji sementara; samarkan alamat email dan hapus fixture setelahnya. Jangan gunakan screenshot lama/reka ulang seolah sesi baru. | 6.3 |
| `10_regresi_role.png` | Menunjukkan dashboard dan pembatasan akses role. | Browser setelah login akun uji yang aman; jangan tampilkan data pribadi/laporan nyata. | 6.3 |
| `11_regresi_validasi_laporan.png` | Membuktikan formulir menolak field wajib kosong. | Browser setelah mengirim form uji tanpa data; pastikan tidak ada laporan yang tersimpan. | 6.3 |
| `12_laragon_services.png` | Menunjukkan Apache dan MySQL Laragon aktif dan port yang dipakai. | Laragon Control Panel setelah service dijalankan melalui Laragon; bedakan instance XAMPP jika juga aktif. | 6.1, 6.3 |
| `13_upload_test.png` | Bukti uji foto laporan/bukti bila pengujian end-to-end dilakukan kemudian. | Browser pada fixture uji khusus; jangan gunakan laporan atau foto pengguna nyata. Saat ini pengujian tersebut BELUM DILAKUKAN. | 6.3 |

Simpan screenshot aktual di `dokumentasi_pas/bab6/bukti/`. Tanggal, akun uji, dan langkah pengambilan perlu dicatat pada caption laporan. Screenshot Git saat ini harus menunjukkan keadaan sebenarnya: belum ada commit dan file proyek belum terlacak.

