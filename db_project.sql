CREATE DATABASE IF NOT EXISTS db_project;
USE db_project;

DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS jadwal;
DROP TABLE IF EXISTS kamar;
DROP TABLE IF EXISTS petugas;

CREATE TABLE kamar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nomor VARCHAR(10) NOT NULL UNIQUE,
    tipe VARCHAR(10) NOT NULL,         
    status VARCHAR(15) NOT NULL,       
    terakhir_dibersihkan DATE NOT NULL,
    tunda_minggu DATE NULL,          
    jumlah_tunda INT NOT NULL DEFAULT 0
);

CREATE TABLE petugas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL,
    hadir TINYINT NOT NULL DEFAULT 1  
);

CREATE TABLE jadwal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    kamar_id INT NOT NULL,
    petugas_id INT NOT NULL,
    skor INT NOT NULL,
    menit INT NOT NULL,
    selesai TINYINT NOT NULL DEFAULT 0,
    FOREIGN KEY (kamar_id) REFERENCES kamar(id) ON DELETE CASCADE,
    FOREIGN KEY (petugas_id) REFERENCES petugas(id) ON DELETE CASCADE
);

INSERT INTO kamar (nomor, tipe, status, terakhir_dibersihkan) VALUES
('101', 'standar', 'checkout', CURDATE() - INTERVAL 1 DAY),
('102', 'standar', 'terisi',   CURDATE() - INTERVAL 4 DAY),
('103', 'besar',   'checkout', CURDATE() - INTERVAL 2 DAY),
('104', 'standar', 'kosong',   CURDATE() - INTERVAL 8 DAY),
('201', 'besar',   'terisi',   CURDATE() - INTERVAL 3 DAY),
('202', 'standar', 'terisi',   CURDATE() - INTERVAL 1 DAY),
('203', 'standar', 'kosong',   CURDATE() - INTERVAL 2 DAY),
('204', 'besar',   'checkout', CURDATE() - INTERVAL 1 DAY);

INSERT INTO petugas (nama, hadir) VALUES ('Andi', 1), ('Sari', 1), ('Budi', 0);


CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,    
    nama VARCHAR(50) NOT NULL,
    peran VARCHAR(15) NOT NULL,         
    petugas_id INT NULL,              
    FOREIGN KEY (petugas_id) REFERENCES petugas(id) ON DELETE CASCADE
);


CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,    
    nama VARCHAR(50) NOT NULL,
    peran VARCHAR(15) NOT NULL,       
    petugas_id INT NULL,              
    FOREIGN KEY (petugas_id) REFERENCES petugas(id) ON DELETE CASCADE
);

INSERT IGNORE INTO users (username, password, nama, peran) VALUES
('admin', '$2y$10$lTwTxUibBZbS8upTK4uCm.IICupjzypIBSCx/VO4z3..wQ601bGde', 'Admin', 'admin'),
('housekeeping', '$2y$10$/SKC.R0JH8.XJTQT0a4pQ.AU9ASsFY/tLBG8tdAA8NoI6jiRgZ1rC', 'Housekeeping', 'housekeeping');

