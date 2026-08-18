-- --------------------------------------------------------
-- Tabel Pesanan (Order) Misih Batik
-- Jalankan file ini pada database `misihbatik` (phpMyAdmin / Laragon)
-- --------------------------------------------------------

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- --------------------------------------------------------
--
-- Struktur dari tabel `orders`
-- status : 0 = Menunggu Konfirmasi, 1 = Diproses, 2 = Selesai, 3 = Batal
--

CREATE TABLE IF NOT EXISTS `orders` (
  `idorder` int(11) NOT NULL AUTO_INCREMENT,
  `no_invoice` varchar(30) NOT NULL,
  `idcustomer` int(11) DEFAULT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `nohp` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `total` int(11) DEFAULT 0,
  `status` int(11) DEFAULT 0,
  `create_at` datetime DEFAULT NULL,
  `update_at` datetime DEFAULT NULL,
  PRIMARY KEY (`idorder`),
  UNIQUE KEY `no_invoice` (`no_invoice`),
  KEY `idcustomer` (`idcustomer`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------
--
-- Struktur dari tabel `order_detail`
-- harga & nama disimpan sebagai snapshot saat order dibuat
--

CREATE TABLE IF NOT EXISTS `order_detail` (
  `iddetail` int(11) NOT NULL AUTO_INCREMENT,
  `idorder` int(11) DEFAULT NULL,
  `idproduct` int(11) DEFAULT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `harga` int(11) DEFAULT 0,
  `jumlah` int(11) DEFAULT 0,
  `subtotal` int(11) DEFAULT 0,
  `keterangan` text DEFAULT NULL,
  PRIMARY KEY (`iddetail`),
  KEY `idorder` (`idorder`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
