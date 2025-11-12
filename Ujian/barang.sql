
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


CREATE TABLE `barang` (
  `kode_barang` varchar(10) NOT NULL,
  `nama_barang` varchar(30) DEFAULT NULL,
  `jml_barang` int(11) DEFAULT NULL,
  `deskripsi_barang` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `barang` (`kode_barang`, `nama_barang`, `jml_barang`, `deskripsi_barang`) VALUES
('BRG001', 'Pulpen', 50, 'Pulpen tinta hitam merk Pilot'),
('BRG002', 'Buku', 100, 'Buku berkualitas merk Bintang Obor'),
('BRG003', 'Pensil', 400, 'Pensil Kayu merk FabelCastel');


ALTER TABLE `barang`
  ADD PRIMARY KEY (`kode_barang`);
COMMIT;
