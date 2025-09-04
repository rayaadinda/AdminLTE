CREATE DATABASE IF NOT EXISTS pasienDB;
USE pasienDB;

CREATE TABLE IF NOT EXISTS data_pasien (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_depan VARCHAR(100) NOT NULL,
    nama_belakang VARCHAR(100) NOT NULL,
    gender ENUM('laki-laki', 'perempuan') NOT NULL,
    birth_date DATE NOT NULL,
    phone_number VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);


INSERT INTO data_pasien (nama_depan, nama_belakang, gender, birth_date, phone_number, address) VALUES
('John', 'Doe', 'laki-laki', '1985-05-15', '08123456789', 'Cibubur1'),
('Jane', 'Smith', 'perempuan', '1990-10-20', '08987654321', 'Cibubur2'),
('Michael', 'Johnson', 'laki-laki', '1978-03-25', '08567891234', 'Cibubur3');
