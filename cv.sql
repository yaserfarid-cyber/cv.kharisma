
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

-- Dumping data for table rental_mobil.akses_menus: ~1rental_mobilrental_mobilsyssysrental_mobilrental_mobil7 rows (approximately)
INSERT INTO `akses_menus` (`id`, `kode_menu`, `nama_menu`, `route_name`, `icon`, `group_menu`, `urutan`, `status`, `created_at`, `updated_at`) VALUES
	(1, 'dashboard', 'Dashboard', 'dashboard', '🏠', 'Menu Utama', 1, 'aktif', '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(2, 'mobil', 'Manajemen Mobil', 'mobil.index', '🚗', 'Menu Utama', 2, 'aktif', '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(3, 'pelanggan', 'Data Pelanggan', 'pelanggan.index', '👥', 'Menu Utama', 3, 'aktif', '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(4, 'paket', 'Paket Rental', 'paket.index', '📦', 'Menu Utama', 4, 'aktif', '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(5, 'transaksi', 'Transaksi Rental', 'transaksi.index', '🧾', 'Operasional', 5, 'aktif', '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(6, 'pembayaran', 'Pembayaran', 'pembayaran.index', '💳', 'Operasional', 6, 'aktif', '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(7, 'pengembalian', 'Pengembalian', 'pengembalian.index', '↩️', 'Operasional', 7, 'aktif', '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(8, 'denda', 'Denda & Kerusakan', 'denda.index', '⚠️', 'Operasional', 8, 'aktif', '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(9, 'servis', 'Servis Kendaraan', 'servis.index', '🛠️', 'Operasional', 9, 'aktif', '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(10, 'invoice', 'Invoice', 'invoice.index', '📄', 'Dokumen & Laporan', 10, 'aktif', '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(11, 'laporan_rental', 'Laporan Rental', 'laporan.index', '📊', 'Dokumen & Laporan', 11, 'aktif', '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(12, 'laporan_keuangan', 'Laporan Keuangan', 'laporan.keuangan', '📈', 'Dokumen & Laporan', 12, 'aktif', '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(13, 'manajemen_user', 'Manajemen User', 'user.index', '👤', 'Sistem', 13, 'aktif', '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(14, 'pengaturan', 'Pengaturan', 'pengaturan.index', '⚙️', 'Sistem', 14, 'aktif', '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(15, 'customer_booking', 'Booking Mobil', 'customer.booking', '🚘', 'Customer', 15, 'aktif', '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(16, 'customer_riwayat', 'Riwayat Rental Saya', 'customer.riwayat', '🕘', 'Customer', 16, 'aktif', '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(17, 'customer_invoice', 'Invoice Saya', 'customer.invoice', '📄', 'Customer', 17, 'aktif', '2026-05-10 17:34:28', '2026-05-10 17:34:28');

-- Dumping data for table rental_mobil.dendas: ~1 rows (approximately)
INSERT INTO `dendas` (`id`, `pelanggan_id`, `tanggal_denda`, `jenis_kerusakan`, `deskripsi_kerusakan`, `biaya_denda`, `status_denda`, `catatan`, `created_at`, `updated_at`) VALUES
	(1, 5, '2026-05-13', 'rusak', 'iuvu', 20000000.00, 'belum dibayar', 'ougvip', '2026-05-13 08:27:58', '2026-05-13 08:27:58');

-- Dumping data for table rental_mobil.detail_transaksis: ~2 rows (approximately)
INSERT INTO `detail_transaksis` (`id`, `transaksi_id`, `mobil_id`, `paket_id`, `keterangan`, `harga_satuan`, `qty`, `bln`, `diskon`, `denda`, `status`, `created_at`, `updated_at`) VALUES
	(3, 3, 4, 4, 'Sewa Mobil Toyota Innova Bulanan', 12000000.00, 1, 1, 0.00, 0.00, 'belum bayar', '2026-05-10 15:19:16', '2026-05-10 15:19:16'),
	(4, 4, 5, 5, 'Sewa Mobil Mitsubishi Pajero Bulanan', 18000000.00, 1, 1, 500000.00, 0.00, 'selesai', '2026-05-10 15:19:16', '2026-05-10 10:23:33');

-- Dumping data for table rental_mobil.invoices: ~0 rows (approximately)

-- Dumping data for table rental_mobil.mobils: ~4 rows (approximately)
INSERT INTO `mobils` (`id`, `kode_mobil`, `nama_mobil`, `merk`, `no_polisi`, `tahun`, `warna`, `harga_sewa`, `status`, `created_at`, `updated_at`) VALUES
	(2, 'MBL002', 'Xenia', 'Daihatsu', 'D 5678 XYZ', '2020', 'Putih', 320000.00, 'tersedia', '2026-05-10 15:19:16', '2026-05-10 10:23:58'),
	(3, 'MBL003', 'Brio', 'Honda', 'F 9988 BCA', '2022', 'Merah', 300000.00, 'servis', '2026-05-10 15:19:16', '2026-05-13 08:43:10'),
	(4, 'MBL004', 'Innova Reborn', 'Toyota', 'B 7788 KLM', '2021', 'Silver', 550000.00, 'disewa', '2026-05-10 15:19:16', '2026-05-10 15:19:16'),
	(5, 'MBL005', 'Pajero Sport', 'Mitsubishi', 'B 9090 PJR', '2022', 'Hitam', 850000.00, 'tersedia', '2026-05-10 15:19:16', '2026-05-10 10:23:33');

-- Dumping data for table rental_mobil.pakets: ~5 rows (approximately)
INSERT INTO `pakets` (`id`, `kode_paket`, `nama_paket`, `keterangan`, `harga_satuan`, `durasi_bulan`, `status`, `created_at`, `updated_at`) VALUES
	(1, 'PKT-001', 'Paket Rental Bulanan Avanza', 'Sewa mobil Avanza selama 1 bulan', 7500000.00, 1, 'aktif', '2026-05-10 15:19:16', '2026-05-10 15:19:16'),
	(2, 'PKT-002', 'Paket Rental Bulanan Xenia', 'Sewa mobil Xenia selama 1 bulan', 7000000.00, 1, 'aktif', '2026-05-10 15:19:16', '2026-05-10 15:19:16'),
	(3, 'PKT-003', 'Paket Rental Bulanan Brio', 'Sewa mobil Brio selama 1 bulan', 6800000.00, 1, 'aktif', '2026-05-10 15:19:16', '2026-05-10 15:19:16'),
	(4, 'PKT-004', 'Paket Rental Bulanan Innova', 'Sewa mobil Innova selama 1 bulan', 12000000.00, 1, 'aktif', '2026-05-10 15:19:16', '2026-05-10 15:19:16'),
	(5, 'PKT-005', 'Paket Rental Bulanan Pajero', 'Sewa mobil Pajero Sport selama 1 bulan', 18000000.00, 1, 'aktif', '2026-05-10 15:19:16', '2026-05-10 15:19:16');

-- Dumping data for table rental_mobil.pelanggans: ~5 rows (approximately)
INSERT INTO `pelanggans` (`id`, `user_id`, `keterangan`, `no_polisi`, `kode_paket`, `harga_satuan`, `qty`, `bln`, `jumlah`, `total`, `status_pelanggan`, `created_at`, `updated_at`) VALUES
	(1, 7, NULL, '-', '-', 0.00, 1, 1, 0.00, 0.00, 'aktif', '2026-05-10 15:19:16', '2026-05-13 13:58:28'),
	(2, NULL, NULL, '-', '-', 0.00, 1, 1, 0.00, 0.00, 'aktif', '2026-05-10 15:19:16', '2026-05-13 13:58:28'),
	(3, NULL, NULL, '-', '-', 0.00, 1, 1, 0.00, 0.00, 'aktif', '2026-05-10 15:19:16', '2026-05-13 13:58:28'),
	(4, NULL, NULL, '-', '-', 0.00, 1, 1, 0.00, 0.00, 'aktif', '2026-05-10 15:19:16', '2026-05-13 13:58:28'),
	(5, NULL, 'SEKRETARIAT DAERAH KAB BANDUNG', 'F/002/RENT/EXT-DIR/1/2025', 'SRM-P2412-11324250', 1000000.00, 1, 12, 12000000.00, 12000000.00, 'aktif', '2026-05-13 07:29:38', '2026-05-13 07:29:38');

-- Dumping data for table rental_mobil.pembayarans: ~1 rows (approximately)
INSERT INTO `pembayarans` (`id`, `pelanggan_id`, `tanggal_bayar`, `metode_bayar`, `jumlah_bayar`, `status_bayar`, `catatan`, `created_at`, `updated_at`) VALUES
	(1, 5, '2026-05-13', 'cash', 5000000.00, 'dp', NULL, '2026-05-13 08:07:57', '2026-05-13 08:07:57');

-- Dumping data for table rental_mobil.pengembalians: ~2 rows (approximately)
INSERT INTO `pengembalians` (`id`, `pelanggan_id`, `tanggal_kembali`, `kondisi_mobil`, `denda`, `status_pengembalian`, `catatan`, `created_at`, `updated_at`) VALUES
	(1, 5, '2026-05-13', 'baik', 1000000.00, 'belum dikembalikan', NULL, '2026-05-13 08:14:45', '2026-05-13 08:14:45'),
	(2, 5, '2026-05-13', 'rusak ringan', 4000000.00, 'belum dikembalikan', NULL, '2026-05-13 08:15:04', '2026-05-13 08:15:04');

-- Dumping data for table rental_mobil.role_akses_menus: ~36 rows (approximately)
INSERT INTO `role_akses_menus` (`id`, `role`, `akses_menu_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES
	(1, 'admin', 1, 1, 1, 1, 1, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(2, 'admin', 8, 1, 1, 1, 1, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(3, 'admin', 10, 1, 1, 1, 1, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(4, 'admin', 12, 1, 1, 1, 1, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(5, 'admin', 11, 1, 1, 1, 1, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(6, 'admin', 13, 1, 1, 1, 1, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(7, 'admin', 2, 1, 1, 1, 1, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(8, 'admin', 4, 1, 1, 1, 1, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(9, 'admin', 3, 1, 1, 1, 1, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(10, 'admin', 6, 1, 1, 1, 1, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(11, 'admin', 14, 1, 1, 1, 1, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(12, 'admin', 7, 1, 1, 1, 1, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(13, 'admin', 9, 1, 1, 1, 1, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(14, 'admin', 5, 1, 1, 1, 1, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(16, 'karyawan', 1, 1, 1, 1, 0, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(17, 'karyawan', 8, 1, 1, 1, 0, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(18, 'karyawan', 10, 1, 1, 1, 0, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(19, 'karyawan', 2, 1, 1, 1, 0, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(20, 'karyawan', 4, 1, 1, 1, 0, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(21, 'karyawan', 3, 1, 1, 1, 0, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(22, 'karyawan', 6, 1, 1, 1, 0, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(23, 'karyawan', 7, 1, 1, 1, 0, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(24, 'karyawan', 5, 1, 1, 1, 0, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(31, 'owner', 1, 1, 0, 0, 0, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(32, 'owner', 10, 1, 0, 0, 0, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(33, 'owner', 12, 1, 0, 0, 0, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(34, 'owner', 11, 1, 0, 0, 0, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(35, 'owner', 2, 1, 0, 0, 0, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(36, 'owner', 3, 1, 0, 0, 0, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(37, 'owner', 6, 1, 0, 0, 0, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(38, 'owner', 7, 1, 0, 0, 0, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(39, 'owner', 5, 1, 0, 0, 0, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(46, 'customer', 15, 1, 0, 0, 0, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(47, 'customer', 17, 1, 0, 0, 0, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(48, 'customer', 16, 1, 0, 0, 0, '2026-05-10 17:34:28', '2026-05-10 17:34:28'),
	(49, 'customer', 1, 1, 0, 0, 0, '2026-05-10 17:34:28', '2026-05-10 17:34:28');

-- Dumping data for table rental_mobil.servis_kendaraans: ~1 rows (approximately)
INSERT INTO `servis_kendaraans` (`id`, `mobil_id`, `tanggal_servis`, `jenis_servis`, `bengkel`, `biaya_servis`, `status_servis`, `catatan`, `created_at`, `updated_at`) VALUES
	(1, 3, '2026-05-13', 'servis', NULL, 0.00, 'proses', NULL, '2026-05-13 08:43:10', '2026-05-13 08:43:10');

-- Dumping data for table rental_mobil.transaksis: ~3 rows (approximately)
INSERT INTO `transaksis` (`id`, `kode_transaksi`, `pelanggan_id`, `tanggal_transaksi`, `tanggal_mulai`, `tanggal_selesai`, `status_transaksi`, `catatan`, `created_at`, `updated_at`) VALUES
	(1, 'TRX-001', 1, '2026-05-10', '2026-05-10', '2026-06-10', 'selesai', 'Rental mobil bulanan', '2026-05-10 15:19:16', '2026-05-10 15:19:16'),
	(3, 'TRX-003', 3, '2026-05-12', '2026-05-12', '2026-06-12', 'berjalan', 'Rental mobil bulanan', '2026-05-10 15:19:16', '2026-05-10 15:19:16'),
	(4, 'TRX-004', 4, '2026-05-13', '2026-05-13', '2026-06-13', 'selesai', 'Rental mobil bulanan', '2026-05-10 15:19:16', '2026-05-10 10:23:33');

-- Dumping data for table rental_mobil.users: ~7 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `no_hp`, `foto`, `password`, `remember_token`, `last_login_at`, `role`, `status`, `email_verified_at`, `created_at`, `updated_at`) VALUES
	(1, 'Admin Rental', 'admin@gmail.com', NULL, NULL, 'password', NULL, NULL, 'admin', 'aktif', NULL, '2026-05-10 15:19:16', '2026-05-10 15:19:16'),
	(2, 'Karyawan Rental', 'karyawan@gmail.com', NULL, NULL, 'password', NULL, NULL, 'karyawan', 'aktif', NULL, '2026-05-10 15:19:16', '2026-05-10 15:19:16'),
	(3, 'Owner Rental', 'owner@gmail.com', NULL, NULL, 'password', NULL, NULL, 'owner', 'aktif', NULL, '2026-05-10 15:19:16', '2026-05-10 15:19:16'),
	(4, 'Administrator CV. Kharisma Jaya', 'admin@kharismajaya.com', '081111111111', NULL, '$2y$12$Q1/fRQiG6CQ0jpgW6omkoOPx0/Oa.0J/azRW7rYI7li3Y8rke/e0W', NULL, NULL, 'admin', 'aktif', NULL, '2026-05-10 17:34:28', '2026-05-10 17:38:26'),
	(5, 'Karyawan Operasional', 'karyawan@kharismajaya.com', '082222222222', NULL, '$2y$12$Q1/fRQiG6CQ0jpgW6omkoOPx0/Oa.0J/azRW7rYI7li3Y8rke/e0W', NULL, NULL, 'karyawan', 'aktif', NULL, '2026-05-10 17:34:28', '2026-05-10 17:38:26'),
	(6, 'Owner CV. Kharisma Jaya', 'owner@kharismajaya.com', '083333333333', NULL, '$2y$12$Q1/fRQiG6CQ0jpgW6omkoOPx0/Oa.0J/azRW7rYI7li3Y8rke/e0W', NULL, NULL, 'owner', 'aktif', NULL, '2026-05-10 17:34:28', '2026-05-10 17:38:26'),
	(7, 'Customer Rental', 'customer@kharismajaya.com', '084444444444', NULL, '$2y$12$Q1/fRQiG6CQ0jpgW6omkoOPx0/Oa.0J/azRW7rYI7li3Y8rke/e0W', NULL, NULL, 'customer', 'aktif', NULL, '2026-05-10 17:34:28', '2026-05-10 17:38:26');

-- Dumping data for table rental_mobil.user_activities: ~0 rows (approximately)

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
=======
USE rental_mobil;

CREATE TABLE IF NOT EXISTS servis_kendaraans (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    mobil_id BIGINT UNSIGNED NULL,
    tanggal_servis DATE NOT NULL,
    jenis_servis VARCHAR(100) NOT NULL,
    bengkel VARCHAR(150) NULL,
    biaya_servis DECIMAL(15,2) NOT NULL DEFAULT 0,
    status_servis ENUM('proses', 'selesai', 'dibatalkan') NOT NULL DEFAULT 'proses',
    catatan TEXT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_servis_mobil_id (mobil_id),

    CONSTRAINT fk_servis_mobil_id
        FOREIGN KEY (mobil_id) REFERENCES mobils(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
);rental_mobilinformation_schemainformation_schemarental_mobil
>>>>>>> b5f53bc857b4b3bd93a3347a185752fdb8da528a
rental_mobil