CREATE DATABASE IF NOT EXISTS luxora CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE luxora;
DROP TABLE IF EXISTS survei, properti, admin;
CREATE TABLE admin (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE properti (
    id_properti INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    tipe VARCHAR(150) NOT NULL,
    lokasi VARCHAR(150) NOT NULL,
    harga BIGINT NOT NULL,
    luas INT NOT NULL,
    deskripsi TEXT NOT NULL,
    foto VARCHAR(255) NOT NULL DEFAULT 'assets/images/hero.webp',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE survei (
    id_survei INT AUTO_INCREMENT PRIMARY KEY,
    id_properti INT NOT NULL,
    nama VARCHAR(100) NOT NULL,
    telepon VARCHAR(25) NOT NULL,
    email VARCHAR(100) NOT NULL,
    tanggal_survei DATE NOT NULL,
    pesan TEXT NOT NULL,
    status ENUM('baru','dikonfirmasi','selesai','batal') NOT NULL DEFAULT 'baru',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_survei_email (id_properti,email),
    CONSTRAINT fk_survei_properti FOREIGN KEY (id_properti) REFERENCES properti(id_properti) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO properti(judul,tipe,lokasi,harga,luas,foto,deskripsi) VALUES
('Rumah Taman Karawang','Rumah','Karawang Barat',650000000,120,'assets/images/images.jpg','Hunian keluarga dengan taman depan dan ruang tamu lapang.'),
('Ruko Niaga Cikampek','Ruko','Cikampek',950000000,180,'assets/images/desain-ruko-minimalis-22.webp','Ruko dua lantai di koridor niaga dengan akses jalan utama.'),
('Tanah Citra Asri','Tanah','Telukjambe',320000000,200,'assets/images/istockphoto-629729398-612x612.jpg','Lahan siap bangun di lingkungan yang berkembang.'),
('Rumah Griya Klari','Rumah','Klari',480000000,90,'assets/images/k.webp','Rumah kompak yang efisien untuk pasangan muda.'),
('Ruko Sentra Galuh Mas','Ruko','Karawang',1250000000,150,'assets/images/hanafi.jpg','Ruko sudut di kawasan komersial yang ramai.'),
('Tanah Kavling Purwasari','Tanah','Purwasari',275000000,160,'assets/images/land-plot-aerial-view-gps-260nw-2029823255.webp','Kavling rata untuk rumah tinggal atau investasi.');
INSERT INTO survei(id_properti,nama,telepon,email,tanggal_survei,pesan) VALUES
(1,'Andi Contoh','081200000001','andi@example.com','2027-01-04',''),
(2,'Budi Contoh','081200000002','budi@example.com','2027-01-05','Cek akses parkir'),
(3,'Citra Contoh','081200000003','citra@example.com','2027-01-06',''),
(4,'Dewi Contoh','081200000004','dewi@example.com','2027-01-07',''),
(5,'Eko Contoh','081200000005','eko@example.com','2027-01-08','');
INSERT INTO admin(username,password_hash) VALUES ('admin','$2y$12$nnXra7Dy49Eq9tgcyHtvuOeefdOVzvHro4WQp4gHxQ/sbmTdKzKxe');
