-- Database for Sistem Peminjaman Alat Pertanian
-- Import ke phpMyAdmin: Buat DB 'alat_tani', pilih file ini, import.
-- Asumsi: localhost, user root, no password (XAMPP default)

CREATE DATABASE IF NOT EXISTS alat_tani CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE alat_tani;

-- Tabel Users: admin & penyewa (user)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Kategori Alat
CREATE TABLE kategori (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL
);

-- Tabel Alat Pertanian
CREATE TABLE alat (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    kategori_id INT,
    foto VARCHAR(255), -- path seperti 'uploads/foto1.jpg'
    stok INT DEFAULT 0,
    harga_sewa_per_hari DECIMAL(10,2) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE SET NULL
);

-- Tabel Peminjaman/Sewa
CREATE TABLE peminjaman (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    alat_id INT NOT NULL,
    tgl_mulai DATE NOT NULL,
    tgl_selesai DATE NOT NULL,
    tgl_kembali_actual DATE NULL, -- diisi saat dikembalikan
    total_hari INT NOT NULL, -- calculated: DATEDIFF(tgl_selesai, tgl_mulai) + 1
    total_biaya DECIMAL(10,2) NOT NULL, -- total_hari * harga_sewa_per_hari
    denda DECIMAL(10,2) DEFAULT 0, -- auto-calc jika telat: (days_late * harga * 0.1)
    status ENUM('booking', 'dipinjam', 'dikembalikan') DEFAULT 'booking',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (alat_id) REFERENCES alat(id) ON DELETE CASCADE
);

-- Insert default admin (password: admin123 hashed)
INSERT INTO users (username, password, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'); -- password_hash('admin123', PASSWORD_DEFAULT)

-- Sample data
INSERT INTO kategori (nama) VALUES ('Traktor'), ('Cultivator'), ('Pompa Air');

INSERT INTO alat (nama, kategori_id, foto, stok, harga_sewa_per_hari, deskripsi) VALUES 
('Traktor Mini', 1, NULL, 5, 50000.00, 'Traktor untuk lahan kecil'),
('Cultivator Listrik', 2, NULL, 3, 25000.00, 'Alat pengaduk tanah'),
('Pompa Air Diesel', 3, NULL, 2, 30000.00, 'Pompa air bertenaga diesel');

-- Indexes untuk performa
CREATE INDEX idx_user_role ON users(role);
CREATE INDEX idx_alat_stok ON alat(stok);
CREATE INDEX idx_peminjaman_status ON peminjaman(status);
CREATE INDEX idx_peminjaman_user ON peminjaman(user_id);

-- Update for ACC system: Add 'rejected' status
ALTER TABLE peminjaman MODIFY COLUMN status ENUM('booking', 'dipinjam', 'dikembalikan', 'rejected') DEFAULT 'booking';

-- End of script
-- Setelah import: Jalankan XAMPP Apache + MySQL, akses localhost/phpmyadmin, login root.

