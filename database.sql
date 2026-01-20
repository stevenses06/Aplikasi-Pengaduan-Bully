-- Database untuk Aplikasi Pengaduan Bully
CREATE DATABASE IF NOT EXISTS aplikasi_pengaduan;
USE aplikasi_pengaduan;

-- Tabel Users untuk menyimpan data semua pengguna
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    role ENUM('admin', 'guru', 'siswa', 'kesiswaan') NOT NULL,
    kelas VARCHAR(20) NULL, -- Untuk siswa
    nip VARCHAR(20) NULL, -- Untuk guru
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Pengaduan
CREATE TABLE pengaduan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_siswa INT NOT NULL,
    judul VARCHAR(200) NOT NULL,
    deskripsi TEXT NOT NULL,
    kategori ENUM('bullying_fisik', 'bullying_verbal', 'bullying_sosial', 'cyberbullying', 'lainnya') NOT NULL,
    status ENUM('menunggu', 'diproses', 'selesai') DEFAULT 'menunggu',
    tanggal_pengaduan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    tanggal_selesai TIMESTAMP NULL,
    FOREIGN KEY (id_siswa) REFERENCES users(id) ON DELETE CASCADE
);

-- Tabel Chat untuk komunikasi privasi antara kesiswaan dan siswa
CREATE TABLE chat (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_pengaduan INT NOT NULL,
    id_pengirim INT NOT NULL,
    id_penerima INT NOT NULL,
    pesan TEXT NOT NULL,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pengaduan) REFERENCES pengaduan(id) ON DELETE CASCADE,
    FOREIGN KEY (id_pengirim) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (id_penerima) REFERENCES users(id) ON DELETE CASCADE
);

-- Tabel Laporan untuk statistik
CREATE TABLE laporan_bulanan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    bulan INT NOT NULL,
    tahun INT NOT NULL,
    total_pengaduan INT DEFAULT 0,
    pengaduan_selesai INT DEFAULT 0,
    pengaduan_diproses INT DEFAULT 0,
    pengaduan_menunggu INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_bulan_tahun (bulan, tahun)
);

-- Insert data admin default
INSERT INTO users (username, password, nama_lengkap, email, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@sekolah.sch.id', 'admin');

-- Insert data contoh
INSERT INTO users (username, password, nama_lengkap, email, role, kelas) VALUES 
('siswa1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ahmad Rizki', 'ahmad@sekolah.sch.id', 'siswa', 'X-1'),
('siswa2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Siti Nurhaliza', 'siti@sekolah.sch.id', 'siswa', 'X-2');

INSERT INTO users (username, password, nama_lengkap, email, role, nip) VALUES 
('guru1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Budi Santoso, S.Pd', 'budi@sekolah.sch.id', 'guru', '198001012005011001'),
('kesiswaan1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dewi Lestari, S.Pd', 'dewi@sekolah.sch.id', 'kesiswaan', '198502012010022001');
