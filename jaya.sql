-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping data for table rental_mobil.akses_menus: ~3 rows (approximately)
INSERT INTO `akses_menus` (`id`, `kode_menu`, `nama_menu`, `route_name`, `icon`, `group_menu`, `urutan`, `status`, `created_at`, `updated_at`) VALUES
	(1, 'dashboard', 'Dashboard', 'dashboard', '🏠', 'Menu Utama', 1, 'aktif', '2026-06-07 13:11:21', '2026-06-07 13:11:21'),
	(2, 'mobil', 'Manajemen Mobil', 'mobil.index', '🚗', 'Menu Utama', 2, 'aktif', '2026-06-07 13:11:21', '2026-06-07 13:11:21'),
	(3, 'pelanggan', 'Data Pelanggan', 'pelanggan.index', '👥', 'Menu Utama', 3, 'aktif', '2026-06-07 13:11:21', '2026-06-07 13:11:21');

-- Dumping data for table rental_mobil.dendas: ~0 rows (approximately)

-- Dumping data for table rental_mobil.detail_transaksis: ~2 rows (approximately)
INSERT INTO `detail_transaksis` (`id`, `transaksi_id`, `mobil_id`, `paket_id`, `keterangan`, `harga_satuan`, `qty`, `bln`, `diskon`, `denda`, `status`, `created_at`, `updated_at`) VALUES
	(3, 5, 100, NULL, 'Sewa New Triton GLS MT Double Cab 4x4', 12550000.00, 1, 1, 0.00, 0.00, 'selesai', '2026-06-08 05:29:12', '2026-06-08 06:00:16'),
	(4, 6, 97, NULL, 'Sewa New Triton GLS Double Cab 4x4', 14000000.00, 1, 1, 0.00, 0.00, 'belum bayar', '2026-06-08 05:29:48', '2026-06-08 05:29:48');

-- Dumping data for table rental_mobil.mobils: ~68 rows (approximately)
INSERT INTO `mobils` (`id`, `kode_mobil`, `nama_mobil`, `merk`, `no_polisi`, `tahun`, `warna`, `harga_sewa`, `status`, `created_at`, `updated_at`) VALUES
	(1, 'MBL001', 'Avanza', 'Toyota', 'B1234XYZ', '2022', 'Hitam', 300000.00, 'tersedia', '2026-06-07 13:11:21', '2026-06-07 13:11:21'),
	(2, 'MBL002', 'Xenia', 'Daihatsu', 'D5678XYZ', '2020', 'Putih', 320000.00, 'tersedia', '2026-06-07 13:11:21', '2026-06-07 13:11:21'),
	(37, 'MBL003', 'Kijang Innova Zenix 2.0 V CVT', 'Toyota', '-', '2024', 'Hitam', 13950000.00, 'tersedia', '2026-06-08 11:39:43', '2026-06-08 11:39:43'),
	(38, 'MBL004', 'Toyota Avanza Veloz 2022', 'Toyota', '-', '2022', 'Hitam', 13945000.00, 'tersedia', '2026-06-08 11:39:43', '2026-06-08 11:39:43'),
	(39, 'MBL005', 'Suzuki Carry Pick Up 2020', 'Suzuki', '-', '2020', 'Putih', 5390000.00, 'tersedia', '2026-06-08 11:39:43', '2026-06-08 11:39:43'),
	(40, 'MBL006', 'Triton Double Cabin 2021', 'Mitsubishi', '-', '2021', 'Hitam', 13950000.00, 'tersedia', '2026-06-08 11:39:43', '2026-06-08 11:39:43'),
	(41, 'MBL007', 'Avanza G 2024', 'Toyota', '-', '2024', 'Hitam', 5670000.00, 'tersedia', '2026-06-08 11:39:43', '2026-06-08 11:39:43'),
	(42, 'MBL008', 'Toyota Rush 1.5 GR Sport 2022', 'Toyota', '-', '2022', 'Hitam', 5670000.00, 'tersedia', '2026-06-08 11:39:43', '2026-06-08 11:39:43'),
	(43, 'MBL009', 'Toyota Avanza 2.0 V CVT 2024', 'Toyota', '-', '2024', 'Hitam', 5670000.00, 'tersedia', '2026-06-08 11:39:43', '2026-06-08 11:39:43'),
	(44, 'MBL010', 'Toyota Avanza 1.5 G M/T', 'Toyota', '-', '2024', 'Hitam', 5670000.00, 'tersedia', '2026-06-08 11:39:43', '2026-06-08 11:39:43'),
	(45, 'MBL011', 'Toyota Kijang Innova Zenix 2.0 V CVT 2024', 'Toyota', '-', '2024', 'Hitam', 13950000.00, 'tersedia', '2026-06-08 11:39:43', '2026-06-08 11:39:43'),
	(46, 'MBL012', 'Toyota Veloz 1.5 A/T', 'Toyota', '-', '2024', 'Putih', 5670000.00, 'tersedia', '2026-06-08 11:39:43', '2026-06-08 11:39:43'),
	(47, 'MBL003', 'Kijang Innova Zenix 2.0 V CVT', 'Toyota', '-', '2024', 'Hitam', 13950000.00, 'tersedia', '2026-06-08 11:39:45', '2026-06-08 11:39:45'),
	(48, 'MBL004', 'Toyota Avanza Veloz 2022', 'Toyota', '-', '2022', 'Hitam', 13945000.00, 'tersedia', '2026-06-08 11:39:45', '2026-06-08 11:39:45'),
	(49, 'MBL005', 'Suzuki Carry Pick Up 2020', 'Suzuki', '-', '2020', 'Putih', 5390000.00, 'tersedia', '2026-06-08 11:39:45', '2026-06-08 11:39:45'),
	(50, 'MBL006', 'Triton Double Cabin 2021', 'Mitsubishi', '-', '2021', 'Hitam', 13950000.00, 'tersedia', '2026-06-08 11:39:45', '2026-06-08 11:39:45'),
	(51, 'MBL007', 'Avanza G 2024', 'Toyota', '-', '2024', 'Hitam', 5670000.00, 'tersedia', '2026-06-08 11:39:45', '2026-06-08 11:39:45'),
	(52, 'MBL008', 'Toyota Rush 1.5 GR Sport 2022', 'Toyota', '-', '2022', 'Hitam', 5670000.00, 'tersedia', '2026-06-08 11:39:45', '2026-06-08 11:39:45'),
	(53, 'MBL009', 'Toyota Avanza 2.0 V CVT 2024', 'Toyota', '-', '2024', 'Hitam', 5670000.00, 'tersedia', '2026-06-08 11:39:45', '2026-06-08 11:39:45'),
	(54, 'MBL010', 'Toyota Avanza 1.5 G M/T', 'Toyota', '-', '2024', 'Hitam', 5670000.00, 'tersedia', '2026-06-08 11:39:45', '2026-06-08 11:39:45'),
	(55, 'MBL011', 'Toyota Kijang Innova Zenix 2.0 V CVT 2024', 'Toyota', '-', '2024', 'Hitam', 13950000.00, 'tersedia', '2026-06-08 11:39:45', '2026-06-08 11:39:45'),
	(56, 'MBL012', 'Toyota Veloz 1.5 A/T', 'Toyota', '-', '2024', 'Putih', 5670000.00, 'tersedia', '2026-06-08 11:39:45', '2026-06-08 11:39:45'),
	(57, 'MBL003', 'Kijang Innova Zenix 2.0 V CVT', 'Toyota', '-', '2024', 'Hitam', 13950000.00, 'tersedia', '2026-06-08 11:41:39', '2026-06-08 11:41:39'),
	(58, 'MBL004', 'Kijang Innova Zenix 2.0 V CVT', 'Toyota', '-', '2024', 'Hitam', 13945000.00, 'tersedia', '2026-06-08 11:41:39', '2026-06-08 11:41:39'),
	(59, 'MBL005', 'Toyota Avanza Veloz 2022', 'Toyota', '-', '2022', 'Hitam', 5665000.00, 'tersedia', '2026-06-08 11:41:39', '2026-06-08 11:41:39'),
	(60, 'MBL006', 'Suzuki Carry Pick Up 2020', 'Suzuki', '-', '2020', 'Putih', 5390000.00, 'tersedia', '2026-06-08 11:41:39', '2026-06-08 11:41:39'),
	(61, 'MBL007', 'Triton Double Cabin 2021', 'Mitsubishi', '-', '2021', 'Hitam', 13950000.00, 'tersedia', '2026-06-08 11:41:39', '2026-06-08 11:41:39'),
	(62, 'MBL008', 'Avanza G 2024', 'Toyota', '-', '2024', 'Hitam', 5670000.00, 'tersedia', '2026-06-08 11:41:39', '2026-06-08 11:41:39'),
	(63, 'MBL009', 'Toyota Rush 1.5 GR Sport 2022', 'Toyota', '-', '2022', 'Hitam', 5670000.00, 'tersedia', '2026-06-08 11:41:39', '2026-06-08 11:41:39'),
	(64, 'MBL010', 'Toyota Avanza 2.0 V CVT 2024', 'Toyota', '-', '2024', 'Hitam', 5670000.00, 'tersedia', '2026-06-08 11:41:39', '2026-06-08 11:41:39'),
	(65, 'MBL011', 'Toyota Avanza 1.5 G M/T', 'Toyota', '-', '2024', 'Hitam', 5670000.00, 'tersedia', '2026-06-08 11:41:39', '2026-06-08 11:41:39'),
	(66, 'MBL012', 'Toyota Kijang Innova Zenix 2.0 V CVT 2024', 'Toyota', '-', '2024', 'Hitam', 13950000.00, 'tersedia', '2026-06-08 11:41:39', '2026-06-08 11:41:39'),
	(67, 'MBL013', 'Toyota Veloz 1.5 A/T', 'Toyota', '-', '2024', 'Hitam', 5670000.00, 'tersedia', '2026-06-08 11:41:39', '2026-06-08 11:41:39'),
	(68, 'MBL014', 'Xpander Cross 1.5L 4x2 A/T 2021', 'Mitsubishi', 'D.1124.YCK', '2021', 'Hitam', 5670000.00, 'tersedia', '2026-06-08 11:41:39', '2026-06-08 11:41:39'),
	(69, 'MBL015', 'Toyota Kijang Innova Zenix 2.0 V CVT', 'Toyota', 'D.1425.YCO', '2024', 'Hitam', 13950000.00, 'tersedia', '2026-06-08 11:41:39', '2026-06-08 11:41:39'),
	(70, 'MBL016', 'Toyota Avanza Veloz', 'Toyota', '-', '2024', 'Hitam', 5670000.00, 'tersedia', '2026-06-08 11:41:39', '2026-06-08 11:41:39'),
	(71, 'MBL017', 'Toyota Avanza Veloz 2022', 'Toyota', '-', '2022', 'Hitam', 5670000.00, 'tersedia', '2026-06-08 11:41:39', '2026-06-08 11:41:39'),
	(72, 'MBL018', 'Kijang Innova Zenix 2.0 V CVT 2024', 'Toyota', '-', '2024', 'Hitam', 13950000.00, 'tersedia', '2026-06-08 11:41:39', '2026-06-08 11:41:39'),
	(73, 'MBL019', 'Toyota Avanza G', 'Toyota', '-', '2024', 'Hitam', 5670000.00, 'tersedia', '2026-06-08 11:41:39', '2026-06-08 11:41:39'),
	(74, 'MBL020', 'Pajero Sport Dakar 2023', 'Mitsubishi', '-', '2023', 'Hitam', 13950000.00, 'tersedia', '2026-06-08 11:41:39', '2026-06-08 11:41:39'),
	(75, 'MBL021', 'New Triton GLS Double Cab 4x4', 'Mitsubishi', '-', '2024', 'Hitam', 14000000.00, 'tersedia', '2026-06-08 11:41:39', '2026-06-08 11:41:39'),
	(76, 'MBL022', 'Toyota Kijang Innova Zenix 2.0 V CVT 2024', 'Toyota', '-', '2024', 'Hitam', 13950000.00, 'tersedia', '2026-06-08 11:41:39', '2026-06-08 11:41:39'),
	(77, 'MBL023', 'Toyota Innova Venturer 2021', 'Toyota', '-', '2021', 'Hitam', 13450000.00, 'tersedia', '2026-06-08 11:41:39', '2026-06-08 11:41:39'),
	(78, 'MBL024', 'New Triton GLS MT Double Cab 4x4', 'Mitsubishi', '-', '2024', 'Hitam', 12550000.00, 'tersedia', '2026-06-08 11:41:39', '2026-06-08 11:41:39'),
	(79, 'MBL003', 'Kijang Innova Zenix 2.0 V CVT', 'Toyota', '-', '2024', 'Hitam', 13950000.00, 'tersedia', '2026-06-08 11:41:40', '2026-06-08 11:41:40'),
	(80, 'MBL004', 'Kijang Innova Zenix 2.0 V CVT', 'Toyota', '-', '2024', 'Hitam', 13945000.00, 'tersedia', '2026-06-08 11:41:40', '2026-06-08 11:41:40'),
	(81, 'MBL005', 'Toyota Avanza Veloz 2022', 'Toyota', '-', '2022', 'Hitam', 5665000.00, 'tersedia', '2026-06-08 11:41:40', '2026-06-08 11:41:40'),
	(82, 'MBL006', 'Suzuki Carry Pick Up 2020', 'Suzuki', '-', '2020', 'Putih', 5390000.00, 'tersedia', '2026-06-08 11:41:40', '2026-06-08 11:41:40'),
	(83, 'MBL007', 'Triton Double Cabin 2021', 'Mitsubishi', '-', '2021', 'Hitam', 13950000.00, 'tersedia', '2026-06-08 11:41:40', '2026-06-08 11:41:40'),
	(84, 'MBL008', 'Avanza G 2024', 'Toyota', '-', '2024', 'Hitam', 5670000.00, 'tersedia', '2026-06-08 11:41:40', '2026-06-08 11:41:40'),
	(85, 'MBL009', 'Toyota Rush 1.5 GR Sport 2022', 'Toyota', '-', '2022', 'Hitam', 5670000.00, 'tersedia', '2026-06-08 11:41:40', '2026-06-08 11:41:40'),
	(86, 'MBL010', 'Toyota Avanza 2.0 V CVT 2024', 'Toyota', '-', '2024', 'Hitam', 5670000.00, 'tersedia', '2026-06-08 11:41:40', '2026-06-08 11:41:40'),
	(87, 'MBL011', 'Toyota Avanza 1.5 G M/T', 'Toyota', '-', '2024', 'Hitam', 5670000.00, 'tersedia', '2026-06-08 11:41:40', '2026-06-08 11:41:40'),
	(88, 'MBL012', 'Toyota Kijang Innova Zenix 2.0 V CVT 2024', 'Toyota', '-', '2024', 'Hitam', 13950000.00, 'tersedia', '2026-06-08 11:41:40', '2026-06-08 11:41:40'),
	(89, 'MBL013', 'Toyota Veloz 1.5 A/T', 'Toyota', '-', '2024', 'Hitam', 5670000.00, 'tersedia', '2026-06-08 11:41:40', '2026-06-08 11:41:40'),
	(90, 'MBL014', 'Xpander Cross 1.5L 4x2 A/T 2021', 'Mitsubishi', 'D.1124.YCK', '2021', 'Hitam', 5670000.00, 'tersedia', '2026-06-08 11:41:40', '2026-06-08 11:41:40'),
	(91, 'MBL015', 'Toyota Kijang Innova Zenix 2.0 V CVT', 'Toyota', 'D.1425.YCO', '2024', 'Hitam', 13950000.00, 'tersedia', '2026-06-08 11:41:40', '2026-06-08 11:41:40'),
	(92, 'MBL016', 'Toyota Avanza Veloz', 'Toyota', '-', '2024', 'Hitam', 5670000.00, 'tersedia', '2026-06-08 11:41:40', '2026-06-08 11:41:40'),
	(93, 'MBL017', 'Toyota Avanza Veloz 2022', 'Toyota', '-', '2022', 'Hitam', 5670000.00, 'tersedia', '2026-06-08 11:41:40', '2026-06-08 11:41:40'),
	(94, 'MBL018', 'Kijang Innova Zenix 2.0 V CVT 2024', 'Toyota', '-', '2024', 'Hitam', 13950000.00, 'tersedia', '2026-06-08 11:41:40', '2026-06-08 11:41:40'),
	(95, 'MBL019', 'Toyota Avanza G', 'Toyota', '-', '2024', 'Hitam', 5670000.00, 'tersedia', '2026-06-08 11:41:40', '2026-06-08 11:41:40'),
	(96, 'MBL020', 'Pajero Sport Dakar 2023', 'Mitsubishi', '-', '2023', 'Hitam', 13950000.00, 'tersedia', '2026-06-08 11:41:40', '2026-06-08 11:41:40'),
	(97, 'MBL021', 'New Triton GLS Double Cab 4x4', 'Mitsubishi', '-', '2024', 'Hitam', 14000000.00, 'disewa', '2026-06-08 11:41:40', '2026-06-08 05:29:48'),
	(98, 'MBL022', 'Toyota Kijang Innova Zenix 2.0 V CVT 2024', 'Toyota', '-', '2024', 'Hitam', 13950000.00, 'tersedia', '2026-06-08 11:41:40', '2026-06-08 11:41:40'),
	(99, 'MBL023', 'Toyota Innova Venturer 2021', 'Toyota', '-', '2021', 'Hitam', 13450000.00, 'tersedia', '2026-06-08 11:41:40', '2026-06-08 05:59:41'),
	(100, 'MBL024', 'New Triton GLS MT Double Cab 4x4', 'Mitsubishi', '-', '2024', 'Hitam', 12550000.00, 'tersedia', '2026-06-08 11:41:40', '2026-06-08 06:00:16'),
	(101, 'MBL005', 'Pajero Sport', 'Mitsubishi', 'B 2354 LPQ', '2024', 'Putih', 14000000.00, 'tersedia', '2026-06-08 05:58:09', '2026-06-08 05:58:09'),
	(102, 'MBL028', 'Pajero Sport', 'toyota', 'A 1234 test', '2244', 'hitam', 15000000.00, 'tersedia', '2026-06-08 06:24:48', '2026-06-08 06:24:48');

-- Dumping data for table rental_mobil.pakets: ~0 rows (approximately)

-- Dumping data for table rental_mobil.pelanggans: ~4 rows (approximately)
INSERT INTO `pelanggans` (`id`, `user_id`, `keterangan`, `created_at`, `updated_at`, `no_polisi`, `kode_paket`, `harga_satuan`, `qty`, `bln`, `jumlah`, `total`, `status_pelanggan`) VALUES
	(1, 4, 'Customer aktif', '2026-06-07 13:11:21', '2026-06-07 13:11:21', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(5, 4, 'Customer Rental', '2026-06-08 04:55:53', '2026-06-08 04:55:53', '-', 'PKT001', 7000000.00, 1, 1, 7000000.00, 7000000.00, 'aktif'),
	(7, 4, 'Customer Rental', '2026-06-08 05:29:12', '2026-06-08 05:29:12', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(8, 4, 'Customer Rental', '2026-06-08 05:29:48', '2026-06-08 05:29:48', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- Dumping data for table rental_mobil.pembayarans: ~4 rows (approximately)
INSERT INTO `pembayarans` (`id`, `pelanggan_id`, `tanggal_bayar`, `metode_bayar`, `jumlah_bayar`, `status_bayar`, `catatan`, `created_at`, `updated_at`) VALUES
	(1, 5, NULL, 'Belum Dipilih', 0.00, 'belum dibayar', 'Pembayaran otomatis dibuat dari transaksi TRX-20260608115553', '2026-06-08 04:55:53', '2026-06-08 04:55:53'),
	(2, 7, '2026-06-08', 'Belum Dipilih', 0.00, 'belum dibayar', 'Tagihan otomatis dibuat dari transaksi TRX-20260608122912. Total sewa: Rp 12.550.000', '2026-06-08 05:29:12', '2026-06-08 05:29:12'),
	(3, 8, '2026-06-08', 'Belum Dipilih', 0.00, 'belum dibayar', 'Tagihan otomatis dibuat dari transaksi TRX-20260608122948. Total sewa: Rp 14.000.000', '2026-06-08 05:29:48', '2026-06-08 05:29:48'),
	(4, 8, '2026-06-08', 'cash', 50000000.00, 'lunas', NULL, '2026-06-08 06:01:11', '2026-06-08 06:01:11');

-- Dumping data for table rental_mobil.pengembalians: ~0 rows (approximately)

-- Dumping data for table rental_mobil.role_akses_menus: ~3 rows (approximately)
INSERT INTO `role_akses_menus` (`id`, `role`, `akses_menu_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES
	(1, 'admin', 1, 1, 1, 1, 1, '2026-06-07 13:11:21', '2026-06-07 13:11:21'),
	(2, 'admin', 2, 1, 1, 1, 1, '2026-06-07 13:11:21', '2026-06-07 13:11:21'),
	(3, 'admin', 3, 1, 1, 1, 1, '2026-06-07 13:11:21', '2026-06-07 13:11:21');

-- Dumping data for table rental_mobil.servis_kendaraans: ~0 rows (approximately)

-- Dumping data for table rental_mobil.transaksis: ~3 rows (approximately)
INSERT INTO `transaksis` (`id`, `kode_transaksi`, `pelanggan_id`, `tanggal_transaksi`, `status_transaksi`, `created_at`, `updated_at`, `tanggal_mulai`, `tanggal_selesai`, `catatan`) VALUES
	(1, 'TRX001', 1, '2026-06-07', 'selesai', '2026-06-07 13:11:21', '2026-06-07 13:11:21', NULL, NULL, NULL),
	(5, 'TRX-20260608122912', 7, '2026-06-08', 'selesai', '2026-06-08 05:29:12', '2026-06-08 06:00:16', '2026-06-08', '2026-07-08', NULL),
	(6, 'TRX-20260608122948', 8, '2026-06-08', 'berjalan', '2026-06-08 05:29:48', '2026-06-08 05:29:48', '2026-06-08', '2026-07-08', NULL);

-- Dumping data for table rental_mobil.users: ~5 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `no_hp`, `foto`, `password`, `remember_token`, `last_login_at`, `role`, `status`, `email_verified_at`, `created_at`, `updated_at`) VALUES
	(1, 'Admin Rental', 'admin@gmail.com', NULL, NULL, '$2y$12$Q1/fRQiG6CQ0jpgW6omkoOPx0/Oa.0J/azRW7rYI7li3Y8rke/e0W', NULL, NULL, 'admin', 'aktif', NULL, '2026-06-07 13:11:21', '2026-06-08 00:54:41'),
	(2, 'Karyawan Rental', 'karyawan@gmail.com', NULL, NULL, '$2y$12$HSKc2khPGE6ZUS7DLEkqb.6X3kEzbTaAeF58URv4.h8tsmx4vFosi', NULL, NULL, 'karyawan', 'aktif', NULL, '2026-06-07 13:11:21', '2026-06-08 01:04:20'),
	(3, 'Owner Rental', 'owner@gmail.com', NULL, NULL, '$2y$12$Q1/fRQiG6CQ0jpgW6omkoOPx0/Oa.0J/azRW7rYI7li3Y8rke/e0W', NULL, NULL, 'owner', 'aktif', NULL, '2026-06-07 13:11:21', '2026-06-07 13:11:21'),
	(4, 'Customer Rental', 'customer@gmail.com', NULL, NULL, '$2y$12$DIyMohLwTjcD9yaK.RkQpu9pG8f1IYegn4C6/dB5wTWNqckpsd5t.', NULL, NULL, 'customer', 'aktif', NULL, '2026-06-07 13:11:21', '2026-06-07 13:11:21'),
	(5, 'acell', 'cel@gmail.com', NULL, NULL, '$2y$12$KLXv2Csbh53TrQ2bDAuQaOynVAbpxpDF3X0YYYv/KhByeSE7lHh6m', NULL, NULL, 'admin', 'aktif\r\n', NULL, '2026-06-07 11:00:25', '2026-06-07 11:00:25');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
