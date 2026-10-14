CREATE DATABASE IF NOT EXISTS rental_mobil

USE rental_mobil;

CREATE TABLE IF NOT EXISTS armada (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    unit       VARCHAR(100) NOT NULL,
    gambar     VARCHAR(255) NOT NULL,
    plat       VARCHAR(15)  NOT NULL,
    merk       VARCHAR(30)  NOT NULL,
    tipe       VARCHAR(20)  NOT NULL,
    tahun      YEAR         NOT NULL,
    transmisi  VARCHAR(20)  NOT NULL,
    harga      INT UNSIGNED NOT NULL DEFAULT 0,
    status     ENUM('Tersedia','Disewa') NOT NULL DEFAULT 'Tersedia',
    catatan    TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_plat (plat)
);

-- Data awal (sesuai katalog di daftar_armada.php lama)
INSERT INTO armada (unit, gambar, plat, merk, tipe, tahun, transmisi, harga, status, catatan) VALUES
('Avanza Veloz 1.5',    'mobil1.jpeg', 'D 1234 AAA', 'Toyota',     'MPV',       2022, 'Otomatis (AT)', 350000, 'Tersedia', 'Warna hitam, kondisi prima, interior bersih'),
('HR-V SE 1.5',         'mobil2.png',  'D 2345 BBB', 'Honda',      'SUV',       2023, 'Otomatis (AT)', 550000, 'Tersedia', 'Warna putih, sunroof, kondisi sangat baik'),
('Xpander Ultimate',    'mobil3.png',  'D 3456 CCC', 'Mitsubishi', 'MPV',       2022, 'Otomatis (AT)', 400000, 'Disewa',   'Warna silver, 7 seater'),
('Brio RS 1.2',         'mobil4.jpeg', 'D 4567 DDD', 'Honda',      'Hatchback', 2021, 'Manual (MT)',   250000, 'Tersedia', 'Warna putih, irit BBM'),
('Innova Zenix Hybrid', 'mobil5.png',  'D 5678 EEE', 'Toyota',     'MPV',       2024, 'Otomatis (AT)', 700000, 'Disewa',   'Warna silver, hybrid, kabin luas');

-- Cek hasil
SELECT * FROM armada;
