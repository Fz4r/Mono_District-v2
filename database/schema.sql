-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for toko_baju
CREATE DATABASE IF NOT EXISTS `toko_baju` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `toko_baju`;

-- Dumping structure for table toko_baju.cart_items
CREATE TABLE IF NOT EXISTS `cart_items` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `product_id` int unsigned NOT NULL,
  `quantity` int unsigned NOT NULL DEFAULT '1',
  `size` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_cart_user` (`user_id`),
  KEY `idx_cart_product` (`product_id`),
  CONSTRAINT `fk_cart_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_cart_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toko_baju.cart_items: ~0 rows (approximately)

-- Dumping structure for table toko_baju.categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_categories_slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toko_baju.categories: ~4 rows (approximately)
INSERT INTO `categories` (`id`, `name`, `slug`) VALUES
	(1, 'Pria', 'pria'),
	(2, 'Wanita', 'wanita'),
	(3, 'Anak', 'anak'),
	(4, 'Aksesoris', 'aksesoris');

-- Dumping structure for table toko_baju.orders
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `total` decimal(12,2) NOT NULL DEFAULT '0.00',
  `status` enum('pending','paid','shipped') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `shipping_address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_orders_user` (`user_id`),
  CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toko_baju.orders: ~0 rows (approximately)

-- Dumping structure for table toko_baju.order_items
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int unsigned NOT NULL,
  `product_id` int unsigned NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `quantity` int unsigned NOT NULL DEFAULT '1',
  `size` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_oi_order` (`order_id`),
  KEY `idx_oi_product` (`product_id`),
  CONSTRAINT `fk_oi_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_oi_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toko_baju.order_items: ~0 rows (approximately)

-- Dumping structure for table toko_baju.products
CREATE TABLE IF NOT EXISTS `products` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int unsigned NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(12,2) NOT NULL DEFAULT '0.00',
  `stock` int unsigned NOT NULL DEFAULT '0',
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_products_category` (`category_id`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=84 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toko_baju.products: ~79 rows (approximately)
INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `price`, `stock`, `image`, `is_featured`, `created_at`) VALUES
	(1, 1, 'Kemeja Lapangan Eiger', 'Kemeja Eiger', 650000.00, 10, 'kemeja-eiger.jpeg', 1, '2026-11-19 00:13:04'),
	(6, 1, 'Nike Men\'s Sportswear JDI Swoosh Tee', 'Kaos pria Nike dengan desain logo swoosh. Nyaman untuk aktivitas santai sehari-hari.', 349000.00, 50, 'nike-men-s-sportswear-jdi-swoosh-tee.jpg', 0, '2026-11-27 04:06:46'),
	(7, 1, 'PUMA Essentials Small Logo Men\'s Tee', 'Kaos pria PUMA model basic dengan logo kecil di dada. Cocok untuk dipakai sehari-hari.', 199000.00, 50, 'puma-essentials-small-logo-men-s-tee.jpg', 0, '2026-11-27 04:06:46'),
	(8, 1, 'Hush Puppies Ultimate Crew Neck Tee', 'Kaos pria leher bulat (crew neck) model basic untuk pemakaian harian.', 179000.00, 50, 'hush-puppies-ultimate-crew-neck-tee.jpg', 0, '2026-11-27 04:06:46'),
	(9, 1, 'Marks & Spencer Pure Cotton Crew Neck T-Shirt', 'Kaos pria leher bulat berbahan katun, model polos untuk harian.', 199000.00, 50, 'marks-dan-spencer-pure-cotton-crew-neck-t-shirt.jpg', 0, '2026-11-27 04:06:46'),
	(10, 1, 'H&M 2-pack Long Fit T-shirts', 'Paket 2 kaos pria dengan potongan long fit. Praktis dan hemat untuk stok kaos harian.', 299900.00, 50, 'hdanm-2-pack-long-fit-t-shirts.jpg', 0, '2026-11-27 04:06:46'),
	(11, 1, 'Billabong Premium Pocket Tee', 'Kaos pria polos dengan saku di dada, gaya kasual.', 249000.00, 50, 'billabong-premium-pocket-tee.jpg', 0, '2026-11-27 04:06:46'),
	(12, 1, 'Tolliver Round Neck Basic Short Sleeve Tee', 'Kaos pria basic leher bulat lengan pendek, mudah dipadukan.', 129000.00, 50, 'tolliver-round-neck-basic-short-sleeve-tee.jpg', 0, '2026-11-27 04:06:46'),
	(13, 1, 'Hammer Man Basic Tee', 'Kaos pria basic polos untuk pemakaian sehari-hari.', 189900.00, 50, 'hammer-man-basic-tee.jpg', 0, '2026-11-27 04:06:46'),
	(14, 1, 'Cardinal Cj Cotton T-Shirt', 'Kaos katun pria lengan pendek dari brand lokal Cardinal.', 202500.00, 50, 'cardinal-cj-cotton-t-shirt.jpg', 0, '2026-11-27 04:06:46'),
	(15, 1, 'Remix Jeans Tshirt Polos Tangan Pendek E212P01', 'Kaos polos lengan pendek pria dari brand lokal Remix Jeans.', 95000.00, 50, 'remix-jeans-tshirt-polos-tangan-pendek-e212p01.jpg', 0, '2026-11-27 04:06:46'),
	(16, 1, 'Cardinal Kemeja Polos Slimfit Formal', 'Kemeja polos slim fit untuk tampilan rapi ke kantor maupun acara semi formal.', 369000.00, 50, 'cardinal-kemeja-polos-slimfit-formal.jpg', 0, '2026-11-27 04:06:46'),
	(17, 1, 'House of Cuff Kemeja Kerja Slim Fit Lengan Pendek Putih', 'Kemeja kerja lengan pendek slim fit warna putih.', 299000.00, 50, 'house-of-cuff-kemeja-kerja-slim-fit-lengan-pendek-putih.jpg', 0, '2026-11-27 04:06:46'),
	(18, 1, 'House of Cuff Kemeja Panjang Formal Slim Fit Kotak Hitam Putih', 'Kemeja lengan panjang slim fit motif kotak hitam putih.', 250000.00, 50, 'house-of-cuff-kemeja-panjang-formal-slim-fit-kotak-hitam-putih.jpg', 0, '2026-11-27 04:06:46'),
	(19, 1, 'Dzargo Kemeja Pria Lengan Panjang Pique Premium Series Putih', 'Kemeja pria putih lengan panjang bahan pique.', 199000.00, 50, 'dzargo-kemeja-pria-lengan-panjang-pique-premium-series-putih.jpg', 0, '2026-11-27 04:06:46'),
	(20, 1, 'Lorient Kemeja Motif Slimfit Axel 113 Lengan Panjang', 'Kemeja motif lengan panjang dengan potongan slim fit.', 329000.00, 50, 'lorient-kemeja-motif-slimfit-axel-113-lengan-panjang.jpg', 0, '2026-11-27 04:06:46'),
	(21, 1, 'Marks & Spencer Cotton Striped Long Sleeve Shirt', 'Kemeja formal pria lengan panjang motif garis berbahan katun.', 699000.00, 50, 'marks-dan-spencer-cotton-striped-long-sleeve-shirt.jpg', 0, '2026-11-27 04:06:46'),
	(22, 1, 'Benhill Kemeja Pria Flannel Lengan Panjang Kotak Hijau', 'Kemeja flanel lengan panjang motif kotak warna hijau, gaya kasual.', 569800.00, 50, 'benhill-kemeja-pria-flannel-lengan-panjang-kotak-hijau.jpg', 0, '2026-11-27 04:06:46'),
	(23, 1, 'MOC Kemeja Batik Psharpaka Brown', 'Kemeja batik pria warna cokelat untuk acara santai maupun semi formal.', 349900.00, 50, 'moc-kemeja-batik-psharpaka-brown.jpg', 0, '2026-11-27 04:06:46'),
	(24, 1, 'PAULMAY Celana Panjang Jeans Pria Slim Fit Snow Black', 'Celana jeans pria slim fit warna hitam.', 229500.00, 50, 'paulmay-celana-panjang-jeans-pria-slim-fit-snow-black.jpg', 0, '2026-11-27 04:06:46'),
	(25, 1, 'Emba Jeans Cisco', 'Celana jeans pria dari brand lokal Emba Jeans.', 284500.00, 50, 'emba-jeans-cisco.jpg', 0, '2026-11-27 04:06:46'),
	(26, 1, 'VENGOZ Slim Fit Jeans Jet Indigo', 'Celana jeans slim fit warna indigo gelap.', 269000.00, 50, 'vengoz-slim-fit-jeans-jet-indigo.jpg', 0, '2026-11-27 04:06:46'),
	(27, 1, 'Wrangler Long Pants Regular 13MWZ 02P23', 'Celana jeans panjang pria potongan regular dari Wrangler.', 405930.00, 50, 'wrangler-long-pants-regular-13mwz-02p23.jpg', 0, '2026-11-27 04:06:46'),
	(28, 1, 'MOC Celana Panjang Jogger Pria LERRY-Black', 'Celana jogger panjang pria warna hitam, nyaman untuk santai.', 359900.00, 50, 'moc-celana-panjang-jogger-pria-lerry-black.jpg', 0, '2026-11-27 04:06:46'),
	(29, 1, 'Erigo Sweatpants Welch Maroon', 'Celana sweatpants pria warna maroon dari brand lokal Erigo.', 450000.00, 50, 'erigo-sweatpants-welch-maroon.jpg', 0, '2026-11-27 04:06:46'),
	(30, 1, 'Carvil Jeans Pria Nobu-3A In.Blue', 'Celana jeans pria warna biru dari Carvil.', 419000.00, 50, 'carvil-jeans-pria-nobu-3a-in-blue.jpg', 0, '2026-11-27 04:06:46'),
	(31, 2, 'Beyounique Asymetry Blouse Peplum', 'Blouse wanita model peplum dengan potongan asimetris.', 259900.00, 50, 'beyounique-asymetry-blouse-peplum.jpg', 0, '2026-11-27 04:06:46'),
	(32, 2, 'Smooch The Label Hepburn Chocolate Top Blouse', 'Blouse wanita warna cokelat untuk tampilan kasual maupun kerja.', 259000.00, 50, 'smooch-the-label-hepburn-chocolate-top-blouse.jpg', 0, '2026-11-27 04:06:46'),
	(33, 2, 'Alacati Crop Zip Top Black', 'Atasan crop wanita warna hitam dengan resleting, bahan 100% katun.', 295200.00, 50, 'alacati-crop-zip-top-black.jpg', 0, '2026-11-27 04:06:46'),
	(34, 2, 'Urban Exchange Molly Blue Blouse - Atasan Blouse Wanita Lengan Panjang', 'Blouse wanita lengan panjang warna biru.', 239000.00, 50, 'urban-exchange-molly-blue-blouse-atasan-blouse-wanita-lengan-panjang.jpg', 0, '2026-11-27 04:06:46'),
	(35, 2, 'Urban Exchange Ziva Green Blouse - Atasan Blouse Puff Sleeves', 'Blouse wanita lengan puff warna hijau, bahan linen, motif solid.', 99000.00, 50, 'urban-exchange-ziva-green-blouse-atasan-blouse-puff-sleeves.jpg', 0, '2026-11-27 04:06:46'),
	(36, 2, 'Kasa Heritage Zahra Blouse - Ivory', 'Blouse wanita warna ivory.', 399000.00, 50, 'kasa-heritage-zahra-blouse-ivory.jpg', 0, '2026-11-27 04:06:46'),
	(37, 2, 'MFMW Arynnate Atasan Blouse Pink', 'Atasan blouse wanita warna pink dari brand lokal MFMW.', 165000.00, 50, 'mfmw-arynnate-atasan-blouse-pink.jpg', 0, '2026-11-27 04:06:46'),
	(38, 2, 'AZZAR Milia Blouse In Pink', 'Blouse wanita warna pink berbahan corduroy.', 197400.00, 50, 'azzar-milia-blouse-in-pink.jpg', 0, '2026-11-27 04:06:46'),
	(39, 2, 'Evernoon Blouse Atasan Wanita Short Sleeves Kerah V-neck Blue', 'Blouse lengan pendek kerah V-neck warna biru, desain simpel dan elegan.', 200000.00, 50, 'evernoon-blouse-atasan-wanita-short-sleeves-kerah-v-neck-blue.jpg', 0, '2026-11-27 04:06:46'),
	(40, 2, 'Pomelo Fashion Striped Zipper Dress - Ivory', 'Dress mini motif garis dengan resleting, warna ivory.', 349000.00, 50, 'pomelo-fashion-striped-zipper-dress-ivory.jpg', 0, '2026-11-27 04:06:46'),
	(41, 2, 'H&M Dress Blue', 'Dress wanita warna biru dari H&M.', 240000.00, 50, 'hdanm-dress-blue.jpg', 0, '2026-11-27 04:06:46'),
	(42, 2, 'Kasa Heritage Alma Dress - Ivory', 'Dress wanita berbahan lyocell warna ivory.', 949000.00, 50, 'kasa-heritage-alma-dress-ivory.jpg', 0, '2026-11-27 04:06:46'),
	(43, 2, 'LLACES Lace A-Line Dress Black', 'Dress A-line berbahan brokat warna hitam.', 399950.00, 50, 'llaces-lace-a-line-dress-black.jpg', 0, '2026-11-27 04:06:46'),
	(44, 2, 'Figure Waffle Wrap Dress Misted Yellow', 'Midi dress wanita model wrap warna kuning.', 389000.00, 50, 'figure-waffle-wrap-dress-misted-yellow.jpg', 0, '2026-11-27 04:06:46'),
	(45, 2, '9 to 12 Linen Smocked Dress', 'Midi dress wanita bahan linen dengan detail smocked.', 509000.00, 50, '9-to-12-linen-smocked-dress.jpg', 0, '2026-11-27 04:06:46'),
	(46, 2, 'COLORBOX Pleated A-Line Skirt - Off White', 'Rok A-line plisket warna putih gading, bahan katun.', 239920.00, 50, 'colorbox-pleated-a-line-skirt-off-white.jpg', 0, '2026-11-27 04:06:46'),
	(47, 2, 'Executive Pleated Mini Tennis Skirt Black', 'Rok mini tenis plisket warna hitam.', 314910.00, 50, 'executive-pleated-mini-tennis-skirt-black.jpg', 0, '2026-11-27 04:06:46'),
	(48, 2, 'Wrangler Skirt Maxi Straight SKIRT 02A25 Lt. Grey', 'Rok maxi model lurus warna abu-abu muda.', 384930.00, 50, 'wrangler-skirt-maxi-straight-skirt-02a25-lt-grey.jpg', 0, '2026-11-27 04:06:46'),
	(49, 2, 'H&M Short Satin Skirt', 'Rok pendek satin dari H&M.', 299900.00, 50, 'hdanm-short-satin-skirt.jpg', 0, '2026-11-27 04:06:46'),
	(50, 2, 'FAME Rok Span Wanita Pendek Hitam', 'Rok span pendek wanita warna hitam.', 379800.00, 50, 'fame-rok-span-wanita-pendek-hitam.jpg', 0, '2026-11-27 04:06:46'),
	(51, 2, 'Levi\'s Women\'s A-Line Mini Skirt', 'Rok mini A-line wanita dari Levi\'s.', 599900.00, 50, 'levi-s-women-s-a-line-mini-skirt.jpg', 0, '2026-11-27 04:06:46'),
	(52, 2, 'Zweckout Label Jogger Pants Wanita Training Sport Panjang', 'Celana jogger panjang wanita untuk santai maupun olahraga ringan.', 215000.00, 50, 'zweckout-label-jogger-pants-wanita-training-sport-panjang.jpg', 0, '2026-11-27 04:06:46'),
	(53, 2, 'Kimora Kei Celana Jogger Wanita Aiko Jogger Mustard', 'Celana jogger wanita warna mustard.', 218000.00, 50, 'kimora-kei-celana-jogger-wanita-aiko-jogger-mustard.jpg', 0, '2026-11-27 04:06:46'),
	(54, 3, 'Nike Dry Trophy Tee Anak Laki-laki', 'Kaos anak laki-laki Nike untuk bermain dan aktivitas harian.', 219000.00, 50, 'nike-dry-trophy-tee-anak-laki-laki.jpg', 0, '2026-11-27 04:06:46'),
	(55, 3, 'Nike Boys\' Sportswear Chromatic Futura Tee', 'Kaos anak laki-laki Nike dengan grafis Futura.', 249000.00, 50, 'nike-boys-sportswear-chromatic-futura-tee.jpg', 0, '2026-11-27 04:06:46'),
	(56, 3, 'Converse Split Chuck Patch Tee Anak', 'Kaos anak dari Converse dengan detail patch.', 199000.00, 50, 'converse-split-chuck-patch-tee-anak.jpg', 0, '2026-11-27 04:06:46'),
	(57, 3, 'Osella Tshirt Planet Kuning Anak Laki-laki', 'Kaos anak laki-laki Osella motif planet warna kuning.', 249900.00, 50, 'osella-tshirt-planet-kuning-anak-laki-laki.jpg', 0, '2026-11-27 04:06:46'),
	(58, 3, 'H&M 5-pack Cotton T-shirts Anak Laki-laki', 'Paket 5 kaos katun anak laki-laki. Praktis untuk stok harian.', 449900.00, 50, 'hdanm-5-pack-cotton-t-shirts-anak-laki-laki.jpg', 0, '2026-11-27 04:06:46'),
	(59, 3, 'PUMA Classics B Youth Tee', 'Kaos anak/remaja PUMA model klasik.', 199000.00, 50, 'puma-classics-b-youth-tee.jpg', 0, '2026-11-27 04:06:46'),
	(60, 3, 'Mooi Kaos Anak Laki-Laki Christmas Collection Jolly Christmas Graphic Tee - Ivory', 'Kaos anak laki-laki warna ivory dengan grafis Natal, untuk usia sekitar 3-7 tahun.', 99000.00, 50, 'mooi-kaos-anak-laki-laki-christmas-collection-jolly-christmas-graphic-tee-ivory.jpg', 0, '2026-11-27 04:06:46'),
	(61, 3, 'Giordano Junior Lion Embroidery Polo Shirt', 'Kaos polo anak dengan bordir singa dari Giordano Junior.', 249000.00, 50, 'giordano-junior-lion-embroidery-polo-shirt.jpg', 0, '2026-11-27 04:06:46'),
	(62, 3, 'OVS Kitten Print Polo Shirt Anak', 'Kaos polo anak dengan motif cetak kucing dari OVS.', 199000.00, 50, 'ovs-kitten-print-polo-shirt-anak.jpg', 0, '2026-11-27 04:06:46'),
	(63, 3, 'Osella Kemeja Anak Laki-laki Lengan Pendek Blue', 'Kemeja lengan pendek anak laki-laki warna biru.', 379900.00, 50, 'osella-kemeja-anak-laki-laki-lengan-pendek-blue.jpg', 0, '2026-11-27 04:06:46'),
	(64, 3, '2nd Red Kids Kemeja Lengan Pendek Chambray', 'Kemeja chambray lengan pendek untuk anak.', 239000.00, 50, '2nd-red-kids-kemeja-lengan-pendek-chambray.jpg', 0, '2026-11-27 04:06:46'),
	(65, 3, 'Rianty Kids Hem Anak Sanders', 'Kemeja anak laki-laki dari brand lokal Rianty Kids.', 229000.00, 50, 'rianty-kids-hem-anak-sanders.jpg', 0, '2026-11-27 04:06:46'),
	(66, 3, 'H&M Zip-through Hoodie Anak Laki-laki', 'Hoodie resleting untuk anak laki-laki.', 249900.00, 50, 'hdanm-zip-through-hoodie-anak-laki-laki.jpg', 0, '2026-11-27 04:06:46'),
	(67, 3, 'Osella Celana Anak Laki-laki Cargo Panjang Hitam', 'Celana cargo panjang anak laki-laki warna hitam.', 549900.00, 50, 'osella-celana-anak-laki-laki-cargo-panjang-hitam.jpg', 0, '2026-11-27 04:06:46'),
	(68, 3, 'Tshirt / Kaos Anak Perempuan Cream Daisy Be Amazing', 'Kaos anak perempuan warna krem dengan sablon bunga daisy.', 107751.00, 50, 'tshirt-kaos-anak-perempuan-cream-daisy-be-amazing.jpg', 0, '2026-11-27 04:06:46'),
	(69, 3, 'Marks & Spencer 2Pc Pure Cotton Peter Rabbit Outfit', 'Setelan 2 potong katun anak bertema Peter Rabbit.', 599900.00, 50, 'marks-dan-spencer-2pc-pure-cotton-peter-rabbit-outfit.jpg', 0, '2026-11-27 04:06:46'),
	(70, 4, 'PUMA Ess Cap', 'Topi baseball PUMA model basic untuk pemakaian harian.', 199000.00, 50, 'puma-ess-cap.jpg', 0, '2026-11-27 04:06:46'),
	(71, 4, 'Fila Ramond Cap', 'Topi baseball Fila untuk gaya kasual.', 299900.00, 50, 'fila-ramond-cap.jpg', 0, '2026-11-27 04:06:46'),
	(72, 4, 'Nike Sportswear Dri-FIT Pro Futura Hat', 'Topi Nike dengan teknologi Dri-FIT.', 369000.00, 50, 'nike-sportswear-dri-fit-pro-futura-hat.jpg', 0, '2026-11-27 04:06:46'),
	(73, 4, 'Lois Jeans Twill Baseball Cap HDM457BL Black', 'Topi baseball bahan twill warna hitam, ukuran all size.', 151600.00, 50, 'lois-jeans-twill-baseball-cap-hdm457bl-black.jpg', 0, '2026-11-27 04:06:46'),
	(74, 4, 'Urban State Frayed Baseball Cap Navy', 'Topi baseball dengan detail serat terurai (frayed) warna navy, all size.', 258700.00, 50, 'urban-state-frayed-baseball-cap-navy.jpg', 0, '2026-11-27 04:06:46'),
	(75, 4, 'ADIDAS New Logo Embroidered Baseball Cap White/Black', 'Topi baseball ADIDAS dengan logo bordir.', 300000.00, 50, 'adidas-new-logo-embroidered-baseball-cap-white-black.jpg', 0, '2026-11-27 04:06:46'),
	(76, 4, 'Jack & Jones Woven Belt', 'Ikat pinggang pria model anyaman (woven).', 399000.00, 50, 'jack-dan-jones-woven-belt.jpg', 0, '2026-11-27 04:06:46'),
	(77, 4, 'Levi\'s Reversible Core Belt', 'Ikat pinggang Levi\'s model reversible (dua sisi).', 749900.00, 50, 'levi-s-reversible-core-belt.jpg', 0, '2026-11-27 04:06:46'),
	(78, 4, 'Rip Curl Double Stitch Belt', 'Ikat pinggang Rip Curl dengan jahitan ganda.', 299000.00, 50, 'rip-curl-double-stitch-belt.jpg', 0, '2026-11-27 04:06:46'),
	(79, 4, 'Louis Andreano Casual Belt', 'Ikat pinggang pria model kasual.', 299000.00, 50, 'louis-andreano-casual-belt.jpg', 0, '2026-11-27 04:06:46'),
	(80, 4, 'Vans Mn Long Depster Web Belt', 'Ikat pinggang kanvas (web belt) dari Vans.', 349000.00, 50, 'vans-mn-long-depster-web-belt.jpg', 0, '2026-11-27 04:06:46'),
	(81, 4, 'Lois Jeans Ikat Pinggang Pria Kulit B373NBLN', 'Ikat pinggang pria berbahan kulit dari Lois Jeans.', 289500.00, 50, 'lois-jeans-ikat-pinggang-pria-kulit-b373nbln.jpg', 0, '2026-11-27 04:06:46'),
	(82, 4, 'DeFacto Faux Leather Jean Belt Black', 'Ikat pinggang kulit sintetis warna hitam, pilihan ukuran 80-100 cm.', 453300.00, 50, 'defacto-faux-leather-jean-belt-black.jpg', 0, '2026-11-27 04:06:46'),
	(83, 4, 'Mango Thin Suede Leather Belt Brown', 'Ikat pinggang tipis bahan kulit sapi suede warna cokelat.', 659000.00, 50, 'mango-thin-suede-leather-belt-brown.jpg', 0, '2026-11-27 04:06:46');

-- Dumping structure for table toko_baju.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('user','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toko_baju.users: ~2 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
	(1, 'Admin', 'app-admin@gmail.com', '$2y$10$bmGCyZFXuc6A/nbBrSLvI.QA2qFuDVhCuMIZyekp3ifr522CntSfK', 'admin', '2026-11-18 15:46:19'),
	(2, 'User-test', 'user@gmail.com', '$2y$10$F2ol9zboo7gFUQ4sCbI3ru17Fs7i5m8tn12WvOAjDAGgNq4LA81fq', 'user', '2026-11-18 15:46:19');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
