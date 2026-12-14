CREATE DATABASE IF NOT EXISTS crud_buku
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE crud_buku;

CREATE TABLE IF NOT EXISTS buku (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    judul VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    tahun INT NOT NULL,
    stok INT NOT NULL,
    PRIMARY KEY (id)
);

INSERT INTO buku (judul, penulis, tahun, stok) VALUES
('Laskar Pelangi', 'Andrea Hirata', 2005, 5),
('Bumi Manusia', 'Pramoedya A. Toer', 1980, 3),
('Filosofi Teras', 'Henry Manampiring', 2018, 4);
