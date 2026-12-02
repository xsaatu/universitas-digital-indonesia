-- Database Sistem Informasi Akademik Universitas
-- Import file ini melalui phpMyAdmin (tab Import).
-- Akun admin dibuat melalui halaman setup admin yang akan disiapkan pada tahap berikutnya.

CREATE DATABASE IF NOT EXISTS db_universitas
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_universitas;

CREATE TABLE admin (
  id_admin INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE fakultas (
  id_fakultas INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode_fakultas VARCHAR(10) NOT NULL UNIQUE,
  nama_fakultas VARCHAR(120) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE program_studi (
  id_prodi INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_fakultas INT UNSIGNED NOT NULL,
  kode_prodi VARCHAR(15) NOT NULL UNIQUE,
  nama_prodi VARCHAR(120) NOT NULL,
  jenjang ENUM('D3','D4','S1','S2','S3') NOT NULL DEFAULT 'S1',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_prodi_fakultas FOREIGN KEY (id_fakultas)
    REFERENCES fakultas(id_fakultas)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE dosen (
  id_dosen INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nidn VARCHAR(20) NOT NULL UNIQUE,
  nama_dosen VARCHAR(120) NOT NULL,
  email VARCHAR(120) UNIQUE,
  no_telepon VARCHAR(25),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE mahasiswa (
  id_mahasiswa INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nim VARCHAR(25) NOT NULL UNIQUE,
  id_prodi INT UNSIGNED NOT NULL,
  nama_mahasiswa VARCHAR(120) NOT NULL,
  jenis_kelamin ENUM('L','P'),
  tanggal_lahir DATE,
  email VARCHAR(120) UNIQUE,
  angkatan YEAR NOT NULL,
  status ENUM('Aktif','Cuti','Lulus','Nonaktif') NOT NULL DEFAULT 'Aktif',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_mahasiswa_prodi FOREIGN KEY (id_prodi)
    REFERENCES program_studi(id_prodi)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE mata_kuliah (
  id_mk INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_prodi INT UNSIGNED NOT NULL,
  kode_mk VARCHAR(20) NOT NULL UNIQUE,
  nama_mk VARCHAR(120) NOT NULL,
  sks TINYINT UNSIGNED NOT NULL,
  semester TINYINT UNSIGNED NOT NULL,
  CONSTRAINT fk_mk_prodi FOREIGN KEY (id_prodi)
    REFERENCES program_studi(id_prodi)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_mk_sks CHECK (sks BETWEEN 1 AND 6),
  CONSTRAINT chk_mk_semester CHECK (semester BETWEEN 1 AND 14)
) ENGINE=InnoDB;

CREATE TABLE tahun_akademik (
  id_tahun_akademik INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  tahun VARCHAR(9) NOT NULL,
  semester ENUM('Ganjil','Genap','Pendek') NOT NULL,
  tanggal_mulai DATE,
  tanggal_selesai DATE,
  status ENUM('Aktif','Tidak Aktif') NOT NULL DEFAULT 'Tidak Aktif',
  UNIQUE KEY uq_tahun_semester (tahun, semester)
) ENGINE=InnoDB;

CREATE TABLE jadwal_kuliah (
  id_jadwal INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_mk INT UNSIGNED NOT NULL,
  id_dosen INT UNSIGNED NOT NULL,
  id_tahun_akademik INT UNSIGNED NOT NULL,
  hari ENUM('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
  jam_mulai TIME NOT NULL,
  jam_selesai TIME NOT NULL,
  ruang VARCHAR(30),
  CONSTRAINT fk_jadwal_mk FOREIGN KEY (id_mk)
    REFERENCES mata_kuliah(id_mk)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_jadwal_dosen FOREIGN KEY (id_dosen)
    REFERENCES dosen(id_dosen)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_jadwal_tahun FOREIGN KEY (id_tahun_akademik)
    REFERENCES tahun_akademik(id_tahun_akademik)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE krs (
  id_krs INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_mahasiswa INT UNSIGNED NOT NULL,
  id_tahun_akademik INT UNSIGNED NOT NULL,
  tanggal_pengisian DATE NOT NULL,
  status ENUM('Draft','Diajukan','Disetujui','Ditolak') NOT NULL DEFAULT 'Draft',
  UNIQUE KEY uq_krs_mahasiswa_periode (id_mahasiswa, id_tahun_akademik),
  CONSTRAINT fk_krs_mahasiswa FOREIGN KEY (id_mahasiswa)
    REFERENCES mahasiswa(id_mahasiswa)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_krs_tahun FOREIGN KEY (id_tahun_akademik)
    REFERENCES tahun_akademik(id_tahun_akademik)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE krs_detail (
  id_krs_detail INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_krs INT UNSIGNED NOT NULL,
  id_jadwal INT UNSIGNED NOT NULL,
  UNIQUE KEY uq_krs_jadwal (id_krs, id_jadwal),
  CONSTRAINT fk_detail_krs FOREIGN KEY (id_krs)
    REFERENCES krs(id_krs)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_detail_jadwal FOREIGN KEY (id_jadwal)
    REFERENCES jadwal_kuliah(id_jadwal)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE nilai (
  id_nilai INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_krs_detail INT UNSIGNED NOT NULL UNIQUE,
  nilai_angka DECIMAL(5,2),
  nilai_huruf ENUM('A','A-','B+','B','B-','C+','C','D','E'),
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_nilai_krs_detail FOREIGN KEY (id_krs_detail)
    REFERENCES krs_detail(id_krs_detail)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT chk_nilai_angka CHECK (nilai_angka IS NULL OR nilai_angka BETWEEN 0 AND 100)
) ENGINE=InnoDB;
