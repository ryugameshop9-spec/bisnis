-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 28, 2025 at 08:54 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ruang_digital`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('ruang-digital-cache-356a192b7913b04c54574d18c28d46e6395428ab', 'i:1;', 1761342417),
('ruang-digital-cache-356a192b7913b04c54574d18c28d46e6395428ab:timer', 'i:1761342417;', 1761342417),
('ruang-digital-cache-livewire-rate-limiter:16d36dff9abd246c67dfac3e63b993a169af77e6', 'i:1;', 1761572724),
('ruang-digital-cache-livewire-rate-limiter:16d36dff9abd246c67dfac3e63b993a169af77e6:timer', 'i:1761572724;', 1761572724);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Streaming & Hiburan', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(2, 'Bisnis & Marketing', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(3, 'AI Tools', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(4, 'Aset Digital', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(5, 'Ebook', '2025-10-24 02:23:26', '2025-10-24 02:23:26');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_01_19_000001_create_variant_types_table', 1),
(5, '2025_01_19_000002_create_variant_options_table', 1),
(6, '2025_08_18_230909_create_categories_table', 1),
(7, '2025_08_18_231147_create_products_table', 1),
(8, '2025_08_18_231148_create_product_variants_table', 1),
(9, '2025_08_18_231342_create_vouchers_table', 1),
(10, '2025_08_18_231645_create_payment_methods_table', 1),
(11, '2025_08_18_231746_create_orders_table', 1),
(12, '2025_08_18_232022_create_settings_table', 1),
(13, '2025_08_18_232527_create_qna_sections_table', 1),
(14, '2025_08_19_000000_create_terms_conditions_table', 1),
(15, '2025_10_24_081614_create_product_benefits_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint UNSIGNED NOT NULL,
  `token` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `product_variant_id` bigint UNSIGNED NOT NULL,
  `product_variant_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_price` int NOT NULL,
  `product_discount` int NOT NULL DEFAULT '0',
  `service_fee_midtrans` int NOT NULL DEFAULT '0',
  `voucher_id` bigint UNSIGNED DEFAULT NULL,
  `voucher_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `voucher_discount` int NOT NULL DEFAULT '0',
  `total_amount` int NOT NULL,
  `customer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_type` enum('manual','midtrans') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'manual',
  `payment_proof` text COLLATE utf8mb4_unicode_ci COMMENT 'Upload bukti pembayaran untuk manual',
  `status` enum('rejected','pending_approval','approved') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending_approval',
  `payment_status` enum('unpaid','paid') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `paid_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `token`, `order_number`, `product_id`, `product_name`, `product_variant_id`, `product_variant_name`, `product_price`, `product_discount`, `service_fee_midtrans`, `voucher_id`, `voucher_code`, `voucher_discount`, `total_amount`, `customer_name`, `customer_email`, `customer_phone`, `payment_type`, `payment_proof`, `status`, `payment_status`, `paid_at`, `created_at`, `updated_at`) VALUES
(2, '331dd856-e143-4e79-96f1-f9d094c9c4d5', 'RC420932', 2, 'Spotify Premium', 4, 'Durasi: 1 Bulan | Tipe: Individu', 59000, 49000, 0, NULL, NULL, 0, 49000, 'Ferdi Rahman', 'dickyaliansyahdev@gmail.com', '+6289630728062', 'manual', 'payment-proofs/1761342360_23.10.2025_22.41.55_REC.png', 'rejected', 'unpaid', NULL, '2025-10-24 21:46:00', '2025-10-26 05:07:22'),
(3, 'c6932d80-e9c2-45f9-bd5d-c414bab292a3', 'RC263842', 3, 'Canva Pro', 8, NULL, 249000, 219000, 5000, 2, 'BELAJAR2025', 20000, 204000, 'Ferdi Rahman', 'dickyaliansyahdev@gmail.com', '+6289630728062', 'midtrans', NULL, 'approved', 'paid', '2025-10-25 05:43:15', '2025-10-24 22:43:37', '2025-10-24 22:43:37'),
(4, 'ea1f5715-9d8f-4c71-8709-4b5d91072059', 'RC769092', 4, 'ChatGPT Plus / GPT-4', 10, NULL, 250000, 229000, 5000, NULL, NULL, 0, 234000, 'Ferdi Rahman', 'dickyaliansyahdev@gmail.com', '+6289630728062', 'midtrans', NULL, 'approved', 'paid', '2025-10-25 05:56:26', '2025-10-24 22:56:44', '2025-10-24 22:56:44'),
(6, '7213f17f-0902-4c53-94c7-1912ed0e5496', 'RC607420', 3, 'Canva Pro', 8, 'Durasi: 1 Bulan | Seat: 5', 249000, 219000, 5000, NULL, NULL, 0, 224000, 'Ferdi Rahman', 'dickyaliansyahdev@gmail.com', '+6289630728062', 'midtrans', NULL, 'approved', 'paid', '2025-10-25 06:08:04', '2025-10-24 23:08:17', '2025-10-24 23:08:17');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_methods`
--

CREATE TABLE `payment_methods` (
  `id` bigint UNSIGNED NOT NULL,
  `account_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `account_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bank_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_methods`
--

INSERT INTO `payment_methods` (`id`, `account_name`, `account_number`, `bank_name`, `logo`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Ruang Digital', '108273627718282', 'BRI', 'payment-methods/01K52PBMBNGAHTF0J7NWNAE0P1.png', 1, '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(2, 'Ruang Digital', '10827362771', 'BCA', 'payment-methods/01K52PE1Y0NMQJDTNHGR8DB51V.svg', 1, '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(3, 'Ruang Digital', '1082736277183', 'BNI', 'payment-methods/01K52PFQ671TD8KGY6NE2PVR4P.svg', 1, '2025-10-24 02:23:26', '2025-10-24 02:23:26');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `is_popular` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `image`, `is_active`, `is_popular`, `created_at`, `updated_at`) VALUES
(2, 1, 'Spotify Premium', 'spotify-premium', 'Akun Spotify Premium untuk mendengarkan musik tanpa iklan, offline download, dan kualitas audio tinggi.', 'products/default-product.jpg', 1, 0, '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(3, 2, 'Canva Pro', 'canva-pro', 'Akun Canva Pro untuk kebutuhan desain profesional: brand kit, background remover, editor premium, dan stock assets.', 'products/default-product.jpg', 1, 1, '2025-10-24 02:23:26', '2025-10-28 06:36:31'),
(4, 3, 'ChatGPT Plus / GPT-4', 'chatgpt-plus-gpt-4', 'Akun akses GPT-4 untuk generasi konten, coding assistant, analisis data, dan integrasi workflow.', 'products/default-product.jpg', 1, 0, '2025-10-24 02:23:26', '2025-10-28 07:25:41'),
(5, 5, 'Ebook Sukses Bisnis Digital', 'ebook-sukses-bisnis-digital', 'Ebook komprehensif tentang strategi bisnis digital, funneling, automation, dan monetisasi konten.', 'products/default-product.jpg', 1, 1, '2025-10-24 02:23:26', '2025-10-28 07:25:44'),
(6, 4, 'Icon Pack Pro 10.000+ Asset', 'icon-pack-pro-10000-asset', 'Koleksi icon premium untuk UI/UX, mobile, dan web. Termasuk SVG, PNG, dan varian warna.', 'products/default-product.jpg', 1, 0, '2025-10-24 02:23:26', '2025-10-24 02:27:49'),
(7, 1, 'Netflix Premium 4K', 'netflix-premium-4k-1', 'Akun Netflix premium 4K UHD, tanpa iklan, siap pakai. Cocok untuk keluarga dan hiburan harian.', 'products/default-product.jpg', 1, 1, '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(13, 1, 'Disney+ Hotstar Premium', 'disney-hotstar-premium', 'Akun Disney+ Hotstar premium untuk streaming film dan series terbaru tanpa iklan.', 'products/default-product.jpg', 1, 0, '2025-10-28 07:22:25', '2025-10-28 07:23:33'),
(14, 1, 'YouTube Premium Family', 'youtube-premium-family', 'Langganan YouTube Premium Family untuk menonton tanpa iklan dan akses YouTube Music.', 'products/default-product.jpg', 1, 0, '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(15, 2, 'Microsoft 365 Family', 'microsoft-365-family', 'Lisensi Microsoft 365 Family untuk 6 user, termasuk Word, Excel, PowerPoint, OneDrive.', 'products/default-product.jpg', 1, 0, '2025-10-28 07:22:25', '2025-10-28 07:23:43'),
(16, 2, 'Adobe Creative Cloud Express', 'adobe-creative-cloud-express', 'Akun Adobe Express untuk desain cepat, social media content, dan template profesional.', 'products/default-product.jpg', 1, 0, '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(17, 3, 'Midjourney Subscription', 'midjourney-subscription', 'Akses Midjourney untuk generasi gambar AI berkualitas tinggi.', 'products/default-product.jpg', 1, 0, '2025-10-28 07:22:25', '2025-10-28 07:23:31'),
(18, 3, 'Notion AI', 'notion-ai', 'Akses Notion AI untuk membantu menulis, merangkum, dan mengelola pengetahuan.', 'products/default-product.jpg', 1, 0, '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(19, 5, 'Ebook UI Design System', 'ebook-ui-design-system', 'Panduan lengkap membangun Design System untuk produk digital.', 'products/default-product.jpg', 1, 0, '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(20, 4, 'UI Kit Web Dashboard', 'ui-kit-web-dashboard', 'UI Kit profesional untuk dashboard web, termasuk layout, tabel, grafik, dan form.', 'products/default-product.jpg', 1, 1, '2025-10-28 07:22:25', '2025-10-28 07:25:53'),
(21, 4, 'Illustration Pack Flat Style', 'illustration-pack-flat-style', 'Paket ilustrasi flat style untuk presentasi, landing page, dan sosial media.', 'products/default-product.jpg', 1, 0, '2025-10-28 07:22:25', '2025-10-28 07:22:25');

-- --------------------------------------------------------

--
-- Table structure for table `product_benefits`
--

CREATE TABLE `product_benefits` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `benefit` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_benefits`
--

INSERT INTO `product_benefits` (`id`, `product_id`, `benefit`, `created_at`, `updated_at`) VALUES
(5, 2, 'Tanpa iklan', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(6, 2, 'Download lagu untuk offline', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(7, 2, 'Kualitas audio tinggi', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(8, 3, 'Akses semua fitur Pro', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(9, 3, 'Brand Kit & Template premium', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(10, 3, 'Stock foto, video, dan audio', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(11, 4, 'Akses GPT-4', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(12, 4, 'Prioritas akses saat peak time', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(13, 4, 'Integrasi dengan plugin/tools pendukung', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(14, 5, 'Konten mendalam dan studi kasus', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(15, 5, 'Update gratis untuk revisi minor', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(16, 5, 'Bisa dibaca di multi device', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(17, 6, 'File siap pakai untuk desain', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(18, 6, 'Termasuk varian warna dan ukuran', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(19, 6, 'Dukungan format modern (SVG/PNG)', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(20, 7, 'Kualitas streaming 4K UHD', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(21, 7, 'Tanpa iklan', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(22, 7, 'Garansi login selama masa aktif', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(23, 7, 'Support multi-perangkat', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(39, 13, 'Akses konten eksklusif', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(40, 13, 'Tanpa iklan', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(41, 13, 'Kualitas HD', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(42, 14, 'Tanpa iklan', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(43, 14, 'Akses YouTube Music', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(44, 14, 'Mode background dan download', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(45, 15, 'Aplikasi Office lengkap', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(46, 15, 'Penyimpanan OneDrive', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(47, 15, 'Lisensi resmi', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(48, 16, 'Template premium', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(49, 16, 'Integrasi brand kit', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(50, 16, 'Aset siap pakai', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(51, 17, 'Hasil gambar berkualitas', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(52, 17, 'Akses prioritas', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(53, 17, 'Cocok untuk branding', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(54, 18, 'Penulisan cepat', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(55, 18, 'Auto-summarize', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(56, 18, 'Integrasi workspace', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(57, 19, 'Best practice industri', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(58, 19, 'Contoh komponen siap pakai', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(59, 19, 'Update berkala', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(60, 20, 'Komponen siap produksi', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(61, 20, 'Dokumentasi ringkas', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(62, 20, 'Mudah dikustomisasi', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(63, 21, 'Ratusan ilustrasi tematik', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(64, 21, 'Cocok untuk brand modern', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(65, 21, 'Kualitas tinggi', '2025-10-28 07:22:25', '2025-10-28 07:22:25');

-- --------------------------------------------------------

--
-- Table structure for table `product_variants`
--

CREATE TABLE `product_variants` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `variant_type1` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `variant_option1` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `variant_type2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `variant_option2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` int NOT NULL,
  `discount_price` int DEFAULT NULL,
  `download_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Link download produk digital',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `variant_type1`, `variant_option1`, `variant_type2`, `variant_option2`, `price`, `discount_price`, `download_url`, `created_at`, `updated_at`) VALUES
(4, 2, 'Durasi', '1 Bulan', 'Tipe', 'Individu', 59000, 49000, 'https://example.com/download/spotify-premium-1b-individu', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(5, 2, 'Durasi', '1 Bulan', 'Tipe', 'Family', 99000, 89000, 'https://example.com/download/spotify-premium-1b-family', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(6, 2, 'Durasi', '3 Bulan', 'Tipe', 'Individu', 159000, 139000, 'https://example.com/download/spotify-premium-3b-individu', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(7, 3, 'Akun', 'Invite', 'Durasi', '1 Bulan', 75000, 15000, 'https://example.com/download/canva-pro-1b-1s', '2025-10-24 02:23:26', '2025-10-28 04:54:21'),
(8, 3, 'Akun', 'Invite', 'Durasi', '3 Bulan', 249000, 35000, 'https://example.com/download/canva-pro-1b-5s', '2025-10-24 02:23:26', '2025-10-28 04:53:56'),
(9, 3, 'Akun', 'Invite', 'Durasi', '12 Bulan', 199000, 40000, 'https://example.com/download/canva-pro-3b-1s', '2025-10-24 02:23:26', '2025-10-28 04:53:56'),
(10, 4, 'Durasi', '1 Bulan', 'Limit', 'Standar', 250000, 229000, 'https://example.com/download/chatgpt-plus-1b-std', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(11, 4, 'Durasi', '1 Bulan', 'Limit', 'Pro', 350000, 329000, 'https://example.com/download/chatgpt-plus-1b-pro', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(12, 4, 'Durasi', '3 Bulan', 'Limit', 'Standar', 699000, 649000, 'https://example.com/download/chatgpt-plus-3b-std', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(13, 5, 'Format', 'PDF', 'Lisensi', 'Personal', 49000, 39000, 'https://example.com/download/ebook-bisnis-pdf-personal', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(14, 5, 'Format', 'EPUB', 'Lisensi', 'Personal', 59000, 45000, 'https://example.com/download/ebook-bisnis-epub-personal', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(15, 5, 'Format', 'PDF', 'Lisensi', 'Komersial', 149000, 129000, 'https://example.com/download/ebook-bisnis-pdf-komersial', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(16, 6, 'Format', 'SVG', 'Lisensi', 'Komersial', 79000, 69000, 'https://example.com/download/icon-pack-svg-personal', '2025-10-24 02:23:26', '2025-10-24 02:27:49'),
(17, 6, 'Format', 'PNG', 'Lisensi', 'Personal', 59000, 49000, 'https://example.com/download/icon-pack-png-personal', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(18, 6, 'Format', 'SVG+PNG', 'Lisensi', 'Komersial', 199000, 179000, 'https://example.com/download/icon-pack-bundle-komersial', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(19, 7, 'Durasi', '1 Bulan', 'Profil', '1', 120000, 99000, 'https://example.com/download/netflix-premium-1b-1p', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(20, 7, 'Durasi', '1 Bulan', 'Profil', '2', 180000, 149000, 'https://example.com/download/netflix-premium-1b-2p', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(21, 7, 'Durasi', '3 Bulan', 'Profil', '1', 350000, 299000, 'https://example.com/download/netflix-premium-3b-1p', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(37, 13, 'Durasi', '1 Bulan', 'Tipe', 'Individu', 49000, 45000, 'https://example.com/download/disney-hotstar-1b-individu', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(38, 13, 'Durasi', '3 Bulan', 'Tipe', 'Individu', 129000, 119000, 'https://example.com/download/disney-hotstar-3b-individu', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(39, 13, 'Durasi', '1 Bulan', 'Tipe', 'Family', 99000, 89000, 'https://example.com/download/disney-hotstar-1b-family', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(40, 14, 'Durasi', '1 Bulan', 'Seat', '1', 79000, 69000, 'https://example.com/download/youtube-premium-1b-1seat', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(41, 14, 'Durasi', '1 Bulan', 'Seat', '5', 149000, 129000, 'https://example.com/download/youtube-premium-1b-5seat', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(42, 14, 'Durasi', '3 Bulan', 'Seat', '1', 219000, 199000, 'https://example.com/download/youtube-premium-3b-1seat', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(43, 15, 'Durasi', '1 Bulan', 'Seat', '1', 99000, 89000, 'https://example.com/download/ms365-1b-1seat', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(44, 15, 'Durasi', '3 Bulan', 'Seat', '5', 279000, 249000, 'https://example.com/download/ms365-3b-5seat', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(45, 16, 'Durasi', '1 Bulan', 'Tipe', 'Individu', 99000, 89000, 'https://example.com/download/adobe-express-1b-individu', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(46, 16, 'Durasi', '3 Bulan', 'Tipe', 'Individu', 279000, 249000, 'https://example.com/download/adobe-express-3b-individu', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(47, 17, 'Durasi', '1 Bulan', 'Limit', 'Standar', 150000, 139000, 'https://example.com/download/midjourney-1b-std', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(48, 17, 'Durasi', '1 Bulan', 'Limit', 'Pro', 250000, 229000, 'https://example.com/download/midjourney-1b-pro', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(49, 18, 'Durasi', '1 Bulan', 'Tipe', 'Individu', 79000, 69000, 'https://example.com/download/notion-ai-1b-individu', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(50, 18, 'Durasi', '3 Bulan', 'Tipe', 'Individu', 219000, 199000, 'https://example.com/download/notion-ai-3b-individu', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(51, 19, 'Format', 'PDF', 'Lisensi', 'Personal', 69000, 59000, 'https://example.com/download/ebook-ui-pdf-personal', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(52, 19, 'Format', 'PDF', 'Lisensi', 'Komersial', 159000, 139000, 'https://example.com/download/ebook-ui-pdf-komersial', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(53, 20, 'Format', 'SVG', 'Lisensi', 'Personal', 149000, 129000, 'https://example.com/download/uikit-dashboard-svg-personal', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(54, 20, 'Format', 'SVG+PNG', 'Lisensi', 'Komersial', 249000, 219000, 'https://example.com/download/uikit-dashboard-bundle-komersial', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(55, 21, 'Format', 'PNG', 'Lisensi', 'Personal', 79000, 69000, 'https://example.com/download/illustration-pack-png-personal', '2025-10-28 07:22:25', '2025-10-28 07:22:25'),
(56, 21, 'Format', 'SVG', 'Lisensi', 'Komersial', 179000, 159000, 'https://example.com/download/illustration-pack-svg-komersial', '2025-10-28 07:22:25', '2025-10-28 07:22:25');

-- --------------------------------------------------------

--
-- Table structure for table `qna_sections`
--

CREATE TABLE `qna_sections` (
  `id` bigint UNSIGNED NOT NULL,
  `question` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `qna_sections`
--

INSERT INTO `qna_sections` (`id`, `question`, `answer`, `created_at`, `updated_at`) VALUES
(1, 'Bagaimana cara melakukan pembelian produk digital?', 'Untuk melakukan pembelian, pilih produk yang diinginkan, klik tombol \"Beli Sekarang\", isi data pembeli, pilih metode pembayaran, dan lakukan pembayaran. Setelah pembayaran dikonfirmasi, Anda akan mendapatkan link download melalui email.', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(2, 'Metode pembayaran apa saja yang tersedia?', 'Kami menyediakan berbagai metode pembayaran melalui Midtrans, termasuk transfer bank (BCA, BNI, BRI, Mandiri), e-wallet (GoPay, OVO, DANA), kartu kredit/debit, dan virtual account.', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(3, 'Berapa lama proses konfirmasi pembayaran?', 'Konfirmasi pembayaran biasanya dilakukan secara otomatis dalam 1-5 menit setelah pembayaran berhasil. Untuk transfer bank manual, konfirmasi dapat memakan waktu hingga 1x24 jam pada hari kerja.', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(4, 'Bagaimana cara download produk setelah pembayaran?', 'Setelah pembayaran dikonfirmasi, Anda akan menerima email yang berisi link download produk. Link download juga dapat diakses melalui halaman detail pesanan di website kami.', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(5, 'Apakah ada batas waktu untuk download produk?', 'Link download produk berlaku selamanya dan dapat diakses kapan saja. Namun, kami menyarankan untuk segera mendownload dan menyimpan produk setelah pembelian.', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(6, 'Bagaimana jika link download tidak berfungsi?', 'Jika mengalami masalah dengan link download, silakan hubungi customer service kami melalui WhatsApp atau email dengan menyertakan nomor order. Kami akan membantu mengirimkan ulang link download.', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(7, 'Apakah produk yang dibeli bisa di-refund?', 'Karena sifat produk digital yang dapat langsung digunakan setelah download, kami tidak menyediakan kebijakan refund. Pastikan untuk membaca deskripsi produk dengan teliti sebelum melakukan pembelian.', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(8, 'Apakah produk dilengkapi dengan dokumentasi?', 'Ya, sebagian besar produk kami dilengkapi dengan dokumentasi lengkap, termasuk cara instalasi, konfigurasi, dan penggunaan. Dokumentasi biasanya tersedia dalam format PDF atau file README.', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(9, 'Bagaimana cara mendapatkan support teknis?', 'Untuk support teknis, Anda dapat menghubungi kami melalui WhatsApp, email, atau live chat di website. Tim support kami siap membantu Anda dengan masalah instalasi dan konfigurasi produk.', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(10, 'Apakah ada diskon untuk pembelian dalam jumlah banyak?', 'Ya, kami menyediakan voucher diskon dan promo khusus untuk pembelian dalam jumlah tertentu. Pantau terus website dan media sosial kami untuk mendapatkan informasi promo terbaru.', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(11, 'Bagaimana cara menggunakan voucher diskon?', 'Masukkan kode voucher pada halaman checkout sebelum melakukan pembayaran. Pastikan voucher masih berlaku dan memenuhi syarat minimum pembelian yang ditentukan.', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(12, 'Apakah produk dapat digunakan untuk keperluan komersial?', 'Lisensi penggunaan produk berbeda-beda tergantung jenis produk. Silakan baca keterangan lisensi pada deskripsi produk atau hubungi kami untuk informasi lebih detail mengenai penggunaan komersial.', '2025-10-24 02:23:26', '2025-10-24 02:23:26');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('tfd5bWuJQ5wWZAHzXcwh7FnIBhWoIsnEiyhyCyGz', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'YTo4OntzOjY6Il90b2tlbiI7czo0MDoiNkJ2QjFHcENRTlJKNUdBcnpCQ3U1Nm50R2c5Nm41UG1ZYmN5VURmMiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjA6IiQyeSQxMiRPT2I5bFB0U2JrZjVPR3pIZ2taSWplQVBjNndxdFd5aVA2cTZTRHoyQzltQjRZTFdhSzNyUyI7czo0MDoiNDgwNDBlZjdmMjU0MmIzOWI5YmE5YTcyOTgzYjBkODhfZmlsdGVycyI7YTozOntzOjU6InJhbmdlIjtzOjU6InRvZGF5IjtzOjk6InN0YXJ0RGF0ZSI7TjtzOjc6ImVuZERhdGUiO047fXM6NjoidGFibGVzIjthOjc6e3M6NDA6ImFmOGRmYTQ0NjIyOWVjNWJjNDIxZDExMWI4ZjU1NmZiX2NvbHVtbnMiO2E6Njp7aTowO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEzOiJjdXN0b21lcl9uYW1lIjtzOjU6ImxhYmVsIjtzOjEzOiJJbmZvIEN1c3RvbWVyIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMjoib3JkZXJfbnVtYmVyIjtzOjU6ImxhYmVsIjtzOjEyOiJPcmRlciBOdW1iZXIiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToyO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEyOiJ0b3RhbF9hbW91bnQiO3M6NToibGFiZWwiO3M6MTI6IlRvdGFsIEFtb3VudCI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjM7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTI6InBheW1lbnRfdHlwZSI7czo1OiJsYWJlbCI7czoxMDoiUGVtYmF5YXJhbiI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjQ7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6Njoic3RhdHVzIjtzOjU6ImxhYmVsIjtzOjE0OiJTdGF0dXMgUGVzYW5hbiI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjU7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTQ6InBheW1lbnRfc3RhdHVzIjtzOjU6ImxhYmVsIjtzOjE3OiJTdGF0dXMgUGVtYmF5YXJhbiI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO319czo0MDoiZTc5M2EyNzlkNTZlNDUwNjA5NzU0MDIwZDYyN2JlZWNfY29sdW1ucyI7YToxNTp7aTowO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEzOiJjdXN0b21lcl9uYW1lIjtzOjU6ImxhYmVsIjtzOjEzOiJJbmZvIEN1c3RvbWVyIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMjoib3JkZXJfbnVtYmVyIjtzOjU6ImxhYmVsIjtzOjEyOiJPcmRlciBOdW1iZXIiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToyO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEyOiJwcm9kdWN0X25hbWUiO3M6NToibGFiZWwiO3M6MTE6Ik5hbWEgUHJvZHVrIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MzthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMzoicHJvZHVjdF9wcmljZSI7czo1OiJsYWJlbCI7czoxMjoiSGFyZ2EgUHJvZHVrIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6NDthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxNjoicHJvZHVjdF9kaXNjb3VudCI7czo1OiJsYWJlbCI7czoxMzoiRGlza29uIFByb2R1ayI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjU7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MjA6InNlcnZpY2VfZmVlX21pZHRyYW5zIjtzOjU6ImxhYmVsIjtzOjE2OiJMYXlhbmFuIE1pZHRyYW5zIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6NjthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxNjoidm91Y2hlcl9kaXNjb3VudCI7czo1OiJsYWJlbCI7czoxNDoiRGlza29uIFZvdWNoZXIiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo3O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEyOiJ0b3RhbF9hbW91bnQiO3M6NToibGFiZWwiO3M6MTI6IlRvdGFsIEFtb3VudCI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjg7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTI6InBheW1lbnRfdHlwZSI7czo1OiJsYWJlbCI7czoxMDoiUGVtYmF5YXJhbiI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjk7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6Njoic3RhdHVzIjtzOjU6ImxhYmVsIjtzOjE0OiJTdGF0dXMgUGVzYW5hbiI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjEwO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjE0OiJwYXltZW50X3N0YXR1cyI7czo1OiJsYWJlbCI7czoxNzoiU3RhdHVzIFBlbWJheWFyYW4iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToxMTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxNDoiY3VzdG9tZXJfcGhvbmUiO3M6NToibGFiZWwiO3M6MTM6Ik5vLiBIYW5kcGhvbmUiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjowO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjoxO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7YjoxO31pOjEyO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjc6InBhaWRfYXQiO3M6NToibGFiZWwiO3M6MTg6IlRhbmdnYWwgUGVtYmF5YXJhbiI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjA7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjE7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtiOjE7fWk6MTM7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTA6ImNyZWF0ZWRfYXQiO3M6NToibGFiZWwiO3M6MTU6IlRhbmdnYWwgRGlwZXNhbiI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjA7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjE7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtiOjE7fWk6MTQ7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTA6InVwZGF0ZWRfYXQiO3M6NToibGFiZWwiO3M6MTY6IlRhbmdnYWwgRGl1cGRhdGUiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjowO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjoxO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7YjoxO319czo0MDoiOGZhYzZlYjFjZWMyNjgwM2IzZjdmYjQ0MGEyNzExMWJfY29sdW1ucyI7YTo2OntpOjA7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6NToiaW1hZ2UiO3M6NToibGFiZWwiO3M6NjoiR2FtYmFyIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo0OiJuYW1lIjtzOjU6ImxhYmVsIjtzOjQ6Ik5hbWEiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToyO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjk6ImlzX2FjdGl2ZSI7czo1OiJsYWJlbCI7czo1OiJBa3RpZiI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjM7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTA6ImlzX3BvcHVsYXIiO3M6NToibGFiZWwiO3M6NzoiUG9wdWxlciI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjQ7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTA6ImNyZWF0ZWRfYXQiO3M6NToibGFiZWwiO3M6MTA6IkNyZWF0ZWQgYXQiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjowO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjoxO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7YjoxO31pOjU7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTA6InVwZGF0ZWRfYXQiO3M6NToibGFiZWwiO3M6MTA6IlVwZGF0ZWQgYXQiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjowO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjoxO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7YjoxO319czo0MDoiZDlhNGEwZDIxNjUwZjA2ZTgzM2Y1Y2I4ZDkwNmY2YTJfY29sdW1ucyI7YTo0OntpOjA7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTI6InZhcmlhbnRfbmFtZSI7czo1OiJsYWJlbCI7czo2OiJWYXJpYW4iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToxO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjU6InByaWNlIjtzOjU6ImxhYmVsIjtzOjU6IlByaWNlIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MjthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxNDoiZGlzY291bnRfcHJpY2UiO3M6NToibGFiZWwiO3M6MTQ6IkRpc2NvdW50IHByaWNlIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MzthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMDoiY3JlYXRlZF9hdCI7czo1OiJsYWJlbCI7czoxMDoiQ3JlYXRlZCBhdCI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjA7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjE7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtiOjE7fX1zOjQwOiJmZjc1Njc2MzUzOTlhZmQzOWRlNTlhOGU5NDRkNmQ3OV9jb2x1bW5zIjthOjM6e2k6MDthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo0OiJuYW1lIjtzOjU6ImxhYmVsIjtzOjQ6Ik5hbWUiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToxO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEwOiJjcmVhdGVkX2F0IjtzOjU6ImxhYmVsIjtzOjEwOiJDcmVhdGVkIGF0IjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MDtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MTtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO2I6MTt9aToyO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEwOiJ1cGRhdGVkX2F0IjtzOjU6ImxhYmVsIjtzOjEwOiJVcGRhdGVkIGF0IjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MDtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MTtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO2I6MTt9fXM6NDA6ImVkOTAzNDNmZGRiNTY1NDBhZDAwYWIxNmZhYWM4ZmYyX2NvbHVtbnMiO2E6MTp7aTowO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjQ6Im5hbWUiO3M6NToibGFiZWwiO3M6NDoiTmFtZSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO319czo0MToiOGZhYzZlYjFjZWMyNjgwM2IzZjdmYjQ0MGEyNzExMWJfcGVyX3BhZ2UiO3M6MjoiNTAiO31zOjg6ImZpbGFtZW50IjthOjA6e319', 1761640114);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint UNSIGNED NOT NULL,
  `store_logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `store_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `store_description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `store_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `store_phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `social_facebook` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `social_tiktok` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `social_instagram` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `social_youtube` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_gateway` tinyint(1) NOT NULL DEFAULT '0',
  `service_fee_midtrans` int NOT NULL DEFAULT '0',
  `whatsapp_notification` tinyint(1) NOT NULL DEFAULT '0',
  `whatsapp_number_notification` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `store_logo`, `store_name`, `store_description`, `store_email`, `store_phone`, `social_facebook`, `social_tiktok`, `social_instagram`, `social_youtube`, `payment_gateway`, `service_fee_midtrans`, `whatsapp_notification`, `whatsapp_number_notification`, `created_at`, `updated_at`) VALUES
(1, 'store-logo/01K52J34AEE3YHSZ8HRMJ75XXC.jpeg', 'Ruang Digital', 'Platform terpercaya untuk membeli produk digital berkualitas tinggi. Kami menyediakan software, e-book, template, kursus online, dan berbagai produk digital lainnya dengan harga terjangkau.', 'info@ruangdigital.com', '6281234567890', 'https://facebook.com/ruangdigital', 'https://tiktok.com/@ruangdigital', 'https://instagram.com/ruangdigital', 'https://youtube.com/ruangdigital', 1, 5000, 1, '6285761853324', '2025-10-24 02:23:26', '2025-10-24 21:19:04');

-- --------------------------------------------------------

--
-- Table structure for table `terms_conditions`
--

CREATE TABLE `terms_conditions` (
  `id` bigint UNSIGNED NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `terms_conditions`
--

INSERT INTO `terms_conditions` (`id`, `content`, `created_at`, `updated_at`) VALUES
(1, '<h2>Syarat dan Ketentuan Penggunaan</h2><p>Selamat datang di platform kami. Dengan mengakses dan menggunakan layanan kami, Anda menyetujui untuk terikat oleh syarat dan ketentuan berikut:</p><h3>1. Ketentuan Umum</h3><p>Dengan menggunakan layanan kami, Anda menyatakan bahwa Anda telah membaca, memahami, dan menyetujui untuk terikat oleh syarat dan ketentuan ini. Jika Anda tidak setuju dengan syarat dan ketentuan ini, mohon untuk tidak menggunakan layanan kami.</p><h3>2. Penggunaan Layanan</h3><p>Anda setuju untuk menggunakan layanan kami hanya untuk tujuan yang sah dan sesuai dengan syarat dan ketentuan ini. Anda tidak diperkenankan untuk:</p><ul><li><p>Melanggar hukum atau peraturan yang berlaku</p></li><li><p>Melanggar hak kekayaan intelektual pihak lain</p></li><li><p>Menyebarkan konten yang melanggar hukum atau tidak pantas</p></li><li><p>Menggunakan layanan untuk tujuan yang merugikan pihak lain</p></li></ul><h3>3. Akun Pengguna</h3><p>Untuk mengakses beberapa fitur layanan kami, Anda mungkin perlu membuat akun. Anda bertanggung jawab untuk menjaga kerahasiaan informasi akun Anda dan semua aktivitas yang terjadi di bawah akun Anda.</p><h3>4. Pembelian dan Pembayaran</h3><p>Dengan melakukan pembelian melalui platform kami, Anda menyetujui untuk:</p><ul><li><p>Memberikan informasi pembayaran yang akurat dan lengkap</p></li><li><p>Membayar semua biaya yang timbul dari akun Anda</p></li><li><p>Mematuhi syarat dan ketentuan pembayaran yang berlaku</p></li></ul><h3>5. Pengembalian Dana dan Pembatalan</h3><p>Kebijakan pengembalian dana dan pembatalan kami adalah sebagai berikut:</p><ul><li><p>Produk digital tidak dapat dikembalikan atau dibatalkan setelah diunduh</p></li><li><p>Permintaan pengembalian dana harus diajukan dalam waktu 7 hari setelah pembelian</p></li><li><p>Pengembalian dana akan diproses dalam waktu 14 hari kerja</p></li></ul><h3>6. Hak Kekayaan Intelektual</h3><p>Semua konten yang tersedia melalui layanan kami, termasuk tetapi tidak terbatas pada teks, grafik, logo, ikon, gambar, klip audio, unduhan digital, dan kompilasi data, adalah milik kami atau pemberi lisensi kami dan dilindungi oleh hukum hak cipta.</p><h3>7. Batasan Tanggung Jawab</h3><p>Kami tidak bertanggung jawab atas kerugian langsung, tidak langsung, insidental, khusus, atau konsekuensial yang timbul dari penggunaan atau ketidakmampuan untuk menggunakan layanan kami.</p><h3>8. Perubahan Syarat dan Ketentuan</h3><p>Kami berhak untuk mengubah syarat dan ketentuan ini kapan saja. Perubahan akan efektif segera setelah diposting di platform kami. Penggunaan berkelanjutan Anda atas layanan kami setelah perubahan tersebut merupakan persetujuan Anda terhadap syarat dan ketentuan yang diubah.</p><h3>9. Hukum yang Berlaku</h3><p>Syarat dan ketentuan ini diatur oleh dan ditafsirkan sesuai dengan hukum Indonesia, tanpa memperhatikan prinsip-prinsip konflik hukum.</p><h3>10. Hubungi Kami</h3><p>Jika Anda memiliki pertanyaan tentang syarat dan ketentuan ini, silakan hubungi kami melalui informasi kontak yang tersedia di platform kami.sdf</p>', '2025-10-24 02:23:26', '2025-10-25 16:17:48');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin Ruang Digital', 'admin@gmail.com', '2025-10-24 02:23:25', '$2y$12$OOb9lPtSbkf5OGzHgkZIjeAPc6wqtWyiP6q6SDz2C9mB4YLWaK3rS', 'Fzi5SMaqhQ', '2025-10-24 02:23:26', '2025-10-24 02:23:26');

-- --------------------------------------------------------

--
-- Table structure for table `variant_options`
--

CREATE TABLE `variant_options` (
  `id` bigint UNSIGNED NOT NULL,
  `variant_type_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `variant_options`
--

INSERT INTO `variant_options` (`id`, `variant_type_id`, `name`, `created_at`, `updated_at`) VALUES
(1, 1, '1 Bulan', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(2, 1, '3 Bulan', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(3, 2, 'Private', '2025-10-24 02:23:26', '2025-10-28 04:39:21'),
(4, 2, 'Sharing', '2025-10-24 02:23:26', '2025-10-28 04:39:30'),
(5, 3, 'Individu', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(6, 3, 'Family', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(7, 4, '1', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(8, 4, '5', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(9, 5, 'Standar', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(10, 5, 'Pro', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(11, 6, 'PDF', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(12, 6, 'EPUB', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(13, 6, 'SVG', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(14, 6, 'PNG', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(15, 6, 'SVG+PNG', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(16, 7, 'Personal', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(17, 7, 'Komersial', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(18, 1, '6 Bulan', '2025-10-28 04:40:08', '2025-10-28 04:40:08'),
(19, 1, '12 Bulan', '2025-10-28 04:40:15', '2025-10-28 04:40:15'),
(20, 2, 'Invite', '2025-10-28 04:41:34', '2025-10-28 04:41:34');

-- --------------------------------------------------------

--
-- Table structure for table `variant_types`
--

CREATE TABLE `variant_types` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `variant_types`
--

INSERT INTO `variant_types` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Durasi', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(2, 'Akun', '2025-10-24 02:23:26', '2025-10-28 04:41:35'),
(3, 'Tipe', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(4, 'Seat', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(5, 'Limit', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(6, 'Format', '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(7, 'Lisensi', '2025-10-24 02:23:26', '2025-10-24 02:23:26');

-- --------------------------------------------------------

--
-- Table structure for table `vouchers`
--

CREATE TABLE `vouchers` (
  `id` bigint UNSIGNED NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('fixed','percentage') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'fixed',
  `value` int NOT NULL COMMENT 'Nilai diskon (rupiah untuk fixed, persen untuk percentage)',
  `usage_limit` int DEFAULT NULL COMMENT 'Batas penggunaan total',
  `used_count` int NOT NULL DEFAULT '0',
  `valid_from` date NOT NULL,
  `valid_until` date NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vouchers`
--

INSERT INTO `vouchers` (`id`, `code`, `name`, `type`, `value`, `usage_limit`, `used_count`, `valid_from`, `valid_until`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'SUSKSES2025', 'Voucher Discount 20%', 'percentage', 20, 100, 0, '2025-10-24', '2026-01-24', 1, '2025-10-24 02:23:26', '2025-10-24 02:23:26'),
(2, 'BELAJAR2025', 'Voucher Discount Rp 20.000', 'fixed', 20000, 50, 1, '2025-10-24', '2025-12-24', 1, '2025-10-24 02:23:26', '2025-10-24 22:43:37');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_token_unique` (`token`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD KEY `orders_product_id_foreign` (`product_id`),
  ADD KEY `orders_product_variant_id_foreign` (`product_variant_id`),
  ADD KEY `orders_voucher_id_foreign` (`voucher_id`),
  ADD KEY `orders_status_payment_status_index` (`status`,`payment_status`),
  ADD KEY `orders_payment_type_status_index` (`payment_type`,`status`),
  ADD KEY `orders_created_at_index` (`created_at`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_is_active_is_popular_index` (`is_active`,`is_popular`),
  ADD KEY `products_category_id_is_active_index` (`category_id`,`is_active`);

--
-- Indexes for table `product_benefits`
--
ALTER TABLE `product_benefits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_benefits_product_id_foreign` (`product_id`);

--
-- Indexes for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_variant_combination` (`product_id`,`variant_option1`,`variant_option2`);

--
-- Indexes for table `qna_sections`
--
ALTER TABLE `qna_sections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `terms_conditions`
--
ALTER TABLE `terms_conditions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `variant_options`
--
ALTER TABLE `variant_options`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `var_opt_type_name_unique` (`variant_type_id`,`name`);

--
-- Indexes for table `variant_types`
--
ALTER TABLE `variant_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vouchers`
--
ALTER TABLE `vouchers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vouchers_code_unique` (`code`),
  ADD KEY `vouchers_valid_from_valid_until_index` (`valid_from`,`valid_until`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `payment_methods`
--
ALTER TABLE `payment_methods`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `product_benefits`
--
ALTER TABLE `product_benefits`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `qna_sections`
--
ALTER TABLE `qna_sections`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `terms_conditions`
--
ALTER TABLE `terms_conditions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `variant_options`
--
ALTER TABLE `variant_options`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `variant_types`
--
ALTER TABLE `variant_types`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `vouchers`
--
ALTER TABLE `vouchers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_product_variant_id_foreign` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_voucher_id_foreign` FOREIGN KEY (`voucher_id`) REFERENCES `vouchers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_benefits`
--
ALTER TABLE `product_benefits`
  ADD CONSTRAINT `product_benefits_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `product_variants_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `variant_options`
--
ALTER TABLE `variant_options`
  ADD CONSTRAINT `variant_options_variant_type_id_foreign` FOREIGN KEY (`variant_type_id`) REFERENCES `variant_types` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
