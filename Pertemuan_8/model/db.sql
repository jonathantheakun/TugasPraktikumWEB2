CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    penulis VARCHAR(255) NOT NULL,
    stok INT NOT NULL,
    edisi VARCHAR(100) NOT NULL,
    cover VARCHAR(255) NULL
);

INSERT INTO books (judul, penulis, stok, edisi, cover) VALUES 
('Bumi Manusia', 'Pramoedya Ananta Toer', 5, 'Edisi Revisi', NULL),
('Laskar Pelangi', 'Andrea Hirata', 10, 'Cetakan ke-5', NULL);