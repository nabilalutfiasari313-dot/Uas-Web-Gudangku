-- Buat database 'uas_web' lalu import file ini
CREATE TABLE users (id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(50) NOT NULL,
  username VARCHAR(30) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL, role ENUM('admin','user') NOT NULL);
CREATE TABLE barang (id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL,
  kategori VARCHAR(50) NOT NULL, harga INT UNSIGNED NOT NULL, stok INT UNSIGNED NOT NULL);
INSERT INTO users (nama, username, password, role) VALUES
('Administrator','admin','$6$I95wiZYpTvH8H0xh$I/ovRPAW3qGdJlIroA1yE/M81oMPh2p2zNzg9koO6GfPKwD20wNJAMzpkIbyTIsydaCfqirQI44jd2qZIrMo1/','admin'),
('Pengguna','user','$6$ZSBZAAlqg6oJiVfY$pv9piocEeUCG8YKRqPlw6T9TeSoiuAgYc98Yq00kpRgyLm67l.gUOPGtj5W2Rbk7LyrLvuJ2n4JRJMyENNq1r1','user');
INSERT INTO barang (nama, kategori, harga, stok) VALUES
('Laptop 14 inci','Elektronik',6500000,8),('Mouse wireless','Aksesoris',85000,30),
('Keyboard mekanik','Aksesoris',350000,4),('Monitor 24 inci','Elektronik',1600000,10),
('Flashdisk 64GB','Penyimpanan',90000,50),('SSD 512GB','Penyimpanan',620000,3),('Webcam HD','Aksesoris',210000,12);
