CREATE DATABASE IF NOT EXISTS db_lapangan;
USE db_lapangan;

-- =======================
-- TABLE ADMIN 
-- =======================
CREATE TABLE tadmin (
    id_admin INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    -- Password harus di-hash (sangat penting untuk admin)
    password VARCHAR(255) NOT NULL, 
    nama_lengkap VARCHAR(255)
);

-- =======================1
-- TABLE MEMBER
-- =======================
CREATE TABLE tmember (
    id_member INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- =======================
-- TABLE LAPANGAN
-- =======================
CREATE TABLE tlapangan (
    kdLapangan VARCHAR(10) PRIMARY KEY,
    namaLapangan VARCHAR(100) NOT NULL,
    jenis VARCHAR(50) NOT NULL,
    harga INT NOT NULL
);

-- Contoh data lapangan
INSERT INTO tlapangan (kdLapangan, namaLapangan, jenis, harga) VALUES
('BAS-001','Baset A','Lantai Vinyl',70000),
('BAS-002','Basket B','Lantai Vinil',70000);

-- =======================
-- TABLE BOOKING
-- =======================
CREATE TABLE tbooking (
    id_booking INT AUTO_INCREMENT PRIMARY KEY,
    noInvoice VARCHAR(20) NOT NULL,
    id_member INT NOT NULL,
    kdLapangan VARCHAR(10) NOT NULL,
    tanggal_boking DATE NOT NULL,
    kdJam VARCHAR(10) NOT NULL,
    jumlahJam INT NOT NULL,
    totalBayar INT NOT NULL,
    statusBayar VARCHAR(20) NOT NULL DEFAULT 'Belum Bayar',
    
    CONSTRAINT fk_member FOREIGN KEY (id_member) REFERENCES tmember(id_member),
    CONSTRAINT fk_lapangan FOREIGN KEY (kdLapangan) REFERENCES tlapangan(kdLapangan)
);