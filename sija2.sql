-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 30 Nov 2026 pada 15.44
-- Versi server: 10.4.21-MariaDB
-- Versi PHP: 7.3.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `datadepin`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `sija2`
--

CREATE TABLE `sija2` (
  `NO` int(11) NOT NULL,
  `NAMA` varchar(100) NOT NULL,
  `EMAIL` varchar(100) NOT NULL,
  `WEBSITE` varchar(255) NOT NULL,
  `COMMENT` text NOT NULL,
  `GENDER` varchar(20) NOT NULL,
  `GAMBAR` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `sija2`
--

INSERT INTO `sija2` (`NO`, `NAMA`, `EMAIL`, `WEBSITE`, `COMMENT`, `GENDER`, `GAMBAR`) VALUES
(2, 'Devin Hardi', 'devinhardi27@gmail.com', 'https://tankbatle.netlify.app/', 'z', 'Male', '1796047589_6b0d82e56af52.jpg'),
(3, 'pikrul', 'devinhardi27@gmail.com', 'https://tankbatle.netlify.app/', 'nm', 'Male', '1796047727_6b0d836f272ca.png');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `sija2`
--
ALTER TABLE `sija2`
  ADD PRIMARY KEY (`NO`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `sija2`
--
ALTER TABLE `sija2`
  MODIFY `NO` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
