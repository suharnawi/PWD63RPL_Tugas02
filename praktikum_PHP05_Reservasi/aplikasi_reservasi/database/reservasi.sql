
CREATE DATABASE db_pwd_reservasi;
USE db_pwd_reservasi;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','client') DEFAULT 'client',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE reservasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    kode_reservasi VARCHAR(30) NOT NULL UNIQUE,
    nama_tamu VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    tanggal DATE NOT NULL,
    jam TIME NOT NULL,
    jumlah_orang INT NOT NULL,
    keperluan VARCHAR(255) NOT NULL,
    catatan TEXT,
    status ENUM(
        'Menunggu',
        'Dikonfirmasi',
        'Ditolak',
        'Selesai'
    ) DEFAULT 'Menunggu',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
    REFERENCES users(id)
    ON DELETE CASCADE
);


UPDATE users
SET role = 'admin'
WHERE username = 'admin';