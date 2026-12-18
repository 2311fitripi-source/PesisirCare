CREATE DATABASE IF NOT EXISTS pesisircare_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pesisircare_db;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS notifications,status_history,handling_evidence,assignments,reports,categories,users,app_counters;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nama VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL UNIQUE,
 telepon VARCHAR(30) NULL,
 alamat TEXT NULL,
 password VARCHAR(255) NOT NULL,
 role ENUM('masyarakat','petugas','administrator') NOT NULL,
 status_akun ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX idx_users_role(role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE categories (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nama_kategori VARCHAR(100) NOT NULL,pesisircare_db
 deskripsi TEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE reports (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nomor_laporan VARCHAR(30) NOT NULL UNIQUE,
 user_id INT UNSIGNED NOT NULL,
 category_id INT UNSIGNED NOT NULL,
 judul VARCHAR(150) NOT NULL,
 lokasi VARCHAR(255) NOT NULL,
 deskripsi_lokasi TEXT NULL,
 deskripsi TEXT NOT NULL,
 foto VARCHAR(255) NULL,
 status VARCHAR(40) NOT NULL,
 alasan_penolakan TEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id),
 FOREIGN KEY (category_id) REFERENCES categories(id),
 INDEX idx_reports_status(status),
 INDEX idx_reports_user(user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE assignments (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 report_id INT UNSIGNED NOT NULL,
 petugas_id INT UNSIGNED NOT NULL,
 admin_id INT UNSIGNED NOT NULL,
 tanggal_penugasan DATE NULL,
 catatan TEXT NULL,
 status_penugasan VARCHAR(30) NOT NULL DEFAULT 'Aktif',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (report_id) REFERENCES reports(id),
 FOREIGN KEY (petugas_id) REFERENCES users(id),
 FOREIGN KEY (admin_id) REFERENCES users(id),
 UNIQUE KEY uq_report_assignment(report_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE status_history (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 report_id INT UNSIGNED NOT NULL,
 user_id INT UNSIGNED NOT NULL,
 status_sebelumnya VARCHAR(40) NULL,
 status_baru VARCHAR(40) NOT NULL,
 catatan TEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (report_id) REFERENCES reports(id),
 FOREIGN KEY (user_id) REFERENCES users(id),
 INDEX idx_history_report(report_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE handling_evidence (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 report_id INT UNSIGNED NOT NULL,
 petugas_id INT UNSIGNED NOT NULL,
 foto_bukti VARCHAR(255) NULL,
 catatan_penanganan TEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (report_id) REFERENCES reports(id),
 FOREIGN KEY (petugas_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE notifications (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NOT NULL,
 report_id INT UNSIGNED NULL,
 judul VARCHAR(150) NOT NULL,
 pesan TEXT NOT NULL,
 is_read TINYINT(1) NOT NULL DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id),
 FOREIGN KEY (report_id) REFERENCES reports(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE app_counters (
 name VARCHAR(30) PRIMARY KEY,
 last_number INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO categories(nama_kategori,deskripsi) VALUES
('Plastik','Sampah plastik'),('Organik','Sampah organik'),('Anorganik','Sampah anorganik'),('Campuran','Sampah campuran'),('Lainnya','Kategori lainnya');

INSERT INTO app_counters(name,last_number) VALUES('report',0);

