CREATE DATABASE direktori_makanan;
USE direktori_makanan;


CREATE TABLE kategori (
id_kategori INT AUTO_INCREMENT PRIMARY KEY,
nama_kategori VARCHAR(100)
);


CREATE TABLE produk (
id_produk INT AUTO_INCREMENT PRIMARY KEY,
nama_produk VARCHAR(150),
id_kategori INT,
harga DECIMAL(10,2),
deskripsi TEXT,
komposisi TEXT,
gambar VARCHAR(255),
FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
);


CREATE TABLE admin (
id_admin INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(50),
password VARCHAR(255)
);