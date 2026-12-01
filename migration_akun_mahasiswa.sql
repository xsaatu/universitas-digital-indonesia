-- Jalankan satu kali melalui phpMyAdmin pada database db_universitas.
CREATE TABLE IF NOT EXISTS akun_mahasiswa (
  id_akun INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_mahasiswa INT UNSIGNED NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  status ENUM('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_akun_mahasiswa_mahasiswa FOREIGN KEY (id_mahasiswa)
    REFERENCES mahasiswa(id_mahasiswa) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;
