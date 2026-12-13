CREATE DATABASE StudentDB;
GO

USE StudentDB;
GO

CREATE TABLE Students
(
    Id      INT IDENTITY(1,1) PRIMARY KEY,
    NIM     VARCHAR(20)  NOT NULL,
    Nama    VARCHAR(100) NOT NULL,
    Jurusan VARCHAR(100) NOT NULL,
    Gender  VARCHAR(20)  NOT NULL,
    Email   VARCHAR(100) NULL
);
GO

INSERT INTO Students (NIM, Nama, Jurusan, Gender, Email)
VALUES
('23081', 'Dewi Lestari',  'Informatika',      'Perempuan', 'dewi.lestari@student.ac.id'),
('23082', 'Fajar Nugroho', 'Sistem Informasi', 'Laki-laki', 'fajar.nugroho@student.ac.id'),
('23083', 'Bagas Pratama', 'Informatika',      'Laki-laki', 'bagas.pratama@student.ac.id'),
('23084', 'Kirana Ayu',    'Sistem Informasi', 'Perempuan', 'kirana.ayu@student.ac.id');
GO
