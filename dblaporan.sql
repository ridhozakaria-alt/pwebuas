CREATE DATABASE IF NOT EXISTS db_laporkampus;
USE db_laporkampus;

CREATE TABLE IF NOT EXISTS laporan (
    id_laporan INT AUTO_INCREMENT PRIMARY KEY,
    nama_pelapor VARCHAR(100) NOT NULL,
    nim VARCHAR(25) NOT NULL,
    mahasiswa_aktif ENUM('Ya', 'Tidak') NOT NULL DEFAULT 'Tidak',
    lokasi VARCHAR(150) NOT NULL,
    nama_fasilitas VARCHAR(100) NOT NULL,
    kategori ENUM(
        'Elektronik', 
        'Komputer dan Jaringan', 
        'Perabot', 
        'Sanitasi', 
        'Kelistrikan', 
        'Bangunan'
    ) NOT NULL,
    urgensi ENUM('Rendah', 'Sedang', 'Tinggi') NOT NULL,
    tanggal DATE NOT NULL,
    deskripsi TEXT NOT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    status ENUM('Menunggu', 'Diproses', 'Selesai', 'Ditolak') NOT NULL DEFAULT 'Menunggu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
