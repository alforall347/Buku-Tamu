CREATE DATABASE IF NOT EXISTS app_bukutamu CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE app_bukutamu;

CREATE TABLE IF NOT EXISTS buku_tamu (
  id_tamu varchar(5) NOT NULL,
  tanggal date NOT NULL,
  nama_tamu varchar(255) NOT NULL,
  alamat text NOT NULL,
  no_hp varchar(13) NOT NULL,
  bertemu varchar(255) NOT NULL,
  kepentingan varchar(255) NOT NULL,
  gambar varchar(255) NOT NULL,
  PRIMARY KEY (id_tamu)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS users (
  id_user varchar(5) NOT NULL,
  username varchar(255) NOT NULL,
  password varchar(255) NOT NULL,
  role varchar(20) NOT NULL,
  PRIMARY KEY (id_user)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Akun awal: username = admin, password = admin
INSERT INTO users (id_user, username, password, role) VALUES
('U0001', 'admin', '$2y$12$gmKVRlT3F257OXdu/oS4BeteWVOmbW88Vr.sQRajE2c7SNv7neMCC', 'admin');
