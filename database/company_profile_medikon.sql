-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 11 Des 2026 pada 14.12
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `company_profile_medikon`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `articles`
--

CREATE TABLE `articles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category` varchar(50) NOT NULL,
  `author` varchar(100) NOT NULL,
  `excerpt` varchar(300) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `published_at` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `articles`
--

INSERT INTO `articles` (`id`, `created_at`, `updated_at`, `title`, `slug`, `category`, `author`, `excerpt`, `content`, `image`, `status`, `published_at`) VALUES
(2, '2026-12-02 07:40:25', '2026-12-02 07:40:25', 'test', 'test-cekac', 'testing', 'Rona fitriyani', 'testing menambahkan artikel', 'testing', 'uploads/artikel/1796222425_6b102dd954713.jpg', 'published', '2026-12-02');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `company_profiles`
--

CREATE TABLE `company_profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `section` varchar(50) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `galleries`
--

CREATE TABLE `galleries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `category` varchar(50) NOT NULL,
  `description` varchar(300) NOT NULL,
  `location` varchar(100) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `taken_at` date DEFAULT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `galleries`
--

INSERT INTO `galleries` (`id`, `created_at`, `updated_at`, `title`, `category`, `description`, `location`, `image`, `taken_at`, `sort_order`, `is_active`) VALUES
(1, '2026-12-02 07:38:54', '2026-12-02 07:38:54', 'test', 'testing', 'testing menambahkan foto', 'tangerang', 'uploads/galeri/1796222334_6b102d7e62b3c.png', '2026-12-02', 1, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nim` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `prodi` varchar(255) NOT NULL,
  `kampus` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_10_06_153440_create_mahasiswa_table', 1),
(5, '2026_10_10_100537_create_produks_table', 1),
(6, '2026_12_02_122843_create_articles_table', 2),
(7, '2026_12_02_122905_create_galleries_table', 2),
(8, '2026_12_02_122919_create_company_profiles_table', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `produks`
--

CREATE TABLE `produks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_produk` varchar(255) NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `kemasan` varchar(255) NOT NULL,
  `harga` int(11) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `produks`
--

INSERT INTO `produks` (`id`, `kode_produk`, `nama_produk`, `kategori`, `deskripsi`, `kemasan`, `harga`, `gambar`, `created_at`, `updated_at`) VALUES
(1, 'PRD-001', 'Ambeven', 'Obat Tradisional', 'Membantu mengobati gejala ambeien / wasir.', 'Blister 10 kapsul', 34000, 'images/produk/PRD-001.jpeg', '2026-10-15 05:38:00', '2026-10-15 05:38:00'),
(2, 'PRD-002', 'Glucosamine 500 mg', 'Suplemen', 'Membantu memelihara kesehatan fungsi persendian.', 'Blister 10 kapsul', 25000, 'images/produk/PRD-002.jpeg', '2026-10-15 05:38:00', '2026-10-15 05:38:00'),
(3, 'PRD-003', 'Zoralin Cream', 'Obat Terapeutik', 'Mengatasi dan meredakan infeksi jamur', 'Tube 10 gram', 27000, 'images/produk/PRD-003.jpeg', '2026-10-15 05:38:00', '2026-10-15 05:38:00'),
(4, 'PRD-004', 'Mucotussan Syrup', 'Obat Tradisional', 'Meredakan batuk berdahak dan batuk kering.', 'Botol 100 ml', 68000, 'images/produk/PRD-004.jpeg', '2026-10-15 05:38:00', '2026-10-15 05:38:00'),
(5, 'PRD-005', 'Prostakur', 'Obat Tradisional', 'Membantu memelihara kesehatan prostat.', 'Strip 6 kapsul', 45000, 'images/produk/PRD-005.jpeg', '2026-10-15 05:38:00', '2026-10-15 05:38:00'),
(6, 'PRD-006', 'Starvit', 'Obat Tradisional', 'Minuman herbal temulawak untuk membantu menjaga stamina.', 'Sachet 10 gram', 4000, 'images/produk/PRD-006.jpeg', '2026-10-15 05:38:00', '2026-10-15 05:38:00'),
(7, 'PRD-007', 'Vital Ear Oil', 'Obat Terapeutik', 'Membantu merawat kesehatan dan mencengah masalah telinga.', 'Botol 10 ml', 32000, 'images/produk/PRD-007.jpeg', '2026-10-15 05:38:00', '2026-10-15 05:38:00'),
(8, 'PRD-008', 'White-neng', 'Kosmetik', 'Membantu mengurangi kusam pada kulit wajah dan menyamarkan noda-noda hitam.', 'Tube 10 gram', 59000, 'images/produk/PRD-008.jpeg', '2026-10-15 05:38:00', '2026-10-15 05:38:00'),
(9, 'PRD-009', 'Verile Acne Gel', 'Kosmetik', 'Membantu merawat bagian kulit yang berjerawat', 'Tube 10 gram', 25000, 'images/produk/PRD-009.jpeg', '2026-10-15 05:38:00', '2026-10-15 05:38:00'),
(10, 'PRD-010', 'Verile Acne Blemish Cream', 'Kosmetik', 'Membantu menyamarkan bekas jerawat yang kemerahan.', 'Tube 10 gram', 28000, 'images/produk/PRD-010.jpeg', '2026-10-15 05:38:00', '2026-10-15 05:38:00'),
(11, 'PRD-011', 'Amlodipine', 'Obat Terapeutik', 'Membantu menurunkan dan menjaga tekanan darah', 'Strip 10 Tablet', 30000, 'images/produk/PRD-011.jpeg', '2026-10-15 05:38:00', '2026-10-15 05:38:00'),
(12, 'PRD-012', 'Astaxanthin Natural', 'Suplemen', 'Membantu merawat kesehatan kulit', 'Strip 6 kapsul', 58000, 'images/produk/PRD-012.jpeg', '2026-10-15 05:38:00', '2026-10-15 05:38:00'),
(13, 'PRD-013', 'Zoralin tablet', 'Obat Terapeutik', 'Mengatasi infeksi jamur berat yang menyerang organ dalam tubuh', 'Strip 10 tablet', 33000, 'images/produk/PRD-013.jpeg', '2026-10-15 05:38:00', '2026-10-15 05:38:00'),
(14, 'PRD-014', 'Cindala Gel', 'Kosmetik', 'Mengatasi jerawat yang meradang', ' Tube 10 gram', 36000, 'images/produk/PRD-014.jpeg', '2026-10-15 05:38:00', '2026-10-15 05:38:00'),
(15, 'PRD-015', 'Polacel syrup', 'Obat Terapeutik', 'Meredakan gejala alergi berat yang disertai peradangan pada saluran pernafasan', 'Botol 100 ml', 38000, 'images/produk/PRD-015.jpeg', '2026-10-15 05:38:00', '2026-10-15 05:38:00'),
(16, 'PRD-016', 'Bio formula', 'Suplemen', 'Membantu menjaga daya tahan tubuh dan memenuhi nutrisi setiap hari', 'Strip 4 kapsul', 9000, 'images/produk/PRD-016.jpeg', '2026-10-15 05:38:00', '2026-10-15 05:38:00'),
(17, 'PRD-017', 'Fenofibrate', 'Obat Terapeutik', 'Membantu menurunkan kadar lemak darah dan kolestrol pada jantung', 'Blister 10 kapsul', 29000, 'images/produk/PRD-017.jpeg', '2026-10-15 05:38:00', '2026-10-15 05:38:00'),
(18, 'PRD-018', 'Azovir Cream', 'Obat Terapeutik', 'Mengatasi luka yang disebabkan oleh infeksi virus herpes', 'Tube 5 gram', 27000, 'images/produk/PRD-018.jpeg', '2026-10-15 05:38:00', '2026-10-15 05:38:00'),
(19, 'PRD-019', 'Citicoline 500 mg', 'Suplemen', 'Membantu mengurangi penurunan kognitif pada pasien pasca stroke', 'Strip 10 tablet', 93000, 'images/produk/PRD-019.jpeg', '2026-10-15 05:38:00', '2026-10-15 05:38:00'),
(20, 'PRD-020', 'Echinacea MPL 500 mg', 'Suplemen', 'Membantu memelihara daya tahan tubuh', 'Strip 6 Tablet', 25000, 'images/produk/PRD-020.jpeg', '2026-10-15 05:38:00', '2026-10-15 05:38:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('1AYkaKZlFeuzvtQstzHBYEQyyjh8vy6rAYeZjCtc', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'eyJfdG9rZW4iOiJtQ1ZISFRKM29IeTNhSTROV1Rmb2F0aHh4SDVOV1dKZkRSc0ZoYm03IiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==', 1796469155),
('7pUYptAtRjeMeR0MyYKU1Wk06089P07gSvZenG6c', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'eyJfdG9rZW4iOiJmYnFMT2NneXVOUWd6aWxHRkM2M3VDczloVm5GNUJIV2U5VncxOGhPIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1796214295),
('8fL8yip0ZA2bpR5aAEK5huEKXezPhCFgFccGatfJ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'eyJfdG9rZW4iOiJpMkNwTTNpMkZlV2tFaGRaR1NaOTk4S0MzczRlTGZYSjE2dTlxTXNxIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJhZG1pbl9pZCI6MSwiYWRtaW5fbmFtZSI6IkFkbWluaXN0cmF0b3IifQ==', 1796215220),
('BP20wt0pWRu1xQZxaFxNeUOgMWN8iLFTDdJ2DUSO', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'eyJfdG9rZW4iOiJNaUtoODloanIwczRGNHRZQU90TkNOdHlHeXVZb3ZQRjZ0WFhXV3VEIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluIiwicm91dGUiOiJhZG1pbi5kYXNoYm9hcmQifSwiYWRtaW5faWQiOjEsImFkbWluX25hbWUiOiJBZG1pbmlzdHJhdG9yIn0=', 1796222463),
('I0kcXdRLVIlPrMrXNa5vbc4skWUoWkh0gNYew8Ci', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'eyJfdG9rZW4iOiJWUW9mY1NkNThZM0xaNjNmVVVBdEl0V09hZ05qcnhwVGJmWVB2NVRUIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==', 1796220816),
('LJrnncmZLEl1PHpsfMP5446zdnIduWi8rOslnWGh', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'eyJfdG9rZW4iOiJlWkdNRTFsZ0lJT0Q2c1NJbVhCbGpWNnd1MklCaWNPUTVKUmY0ellhIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluXC9wcm9kdWsiLCJyb3V0ZSI6ImFkbWluLnByb2R1ay5pbmRleCJ9LCJhZG1pbl9pZCI6MSwiYWRtaW5fbmFtZSI6IkFkbWluaXN0cmF0b3IifQ==', 1796469237),
('S6yvQyP2mzJaCfGihG5fAtJMSHaF8QqUnP0RVN4C', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'eyJfdG9rZW4iOiJTYjZyR2JCNGwyMVNNSlJ4M25nVTJrRHFFNXhGVUJaRVF0UnhjN2tzIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluXC9hcnRpa2VsIiwicm91dGUiOiJhZG1pbi5hcnRpa2VsLmluZGV4In0sImFkbWluX2lkIjoxLCJhZG1pbl9uYW1lIjoiQWRtaW5pc3RyYXRvciJ9', 1796435317),
('tgO5ofg17Pl421fNb7RX40HriP3nF0eaoFjENzzJ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'eyJfdG9rZW4iOiIzbzBSV3RveTJBSGhiSnJ1dGc4cmdwN2lYQ09JU3JaRWhvckVzTlV4IiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==', 1796215399),
('xoUBrRP436Y3pdxXtBmiDOptRR6c1aanSryHeYea', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'eyJfdG9rZW4iOiJ4SllvbkFwdjVvZFB5MlVQclprZmZPWW1mNlZQck5sd2UwbVpKbmNBIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==', 1796435292);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@medikon.test', NULL, '$2y$12$.g3ESUrh1nz6MXN9wQN53e79yIKaPqftVYhiqUKTbF1G3C4I8GyPq', NULL, '2026-12-02 05:06:44', '2026-12-02 05:06:44');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `articles_slug_unique` (`slug`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `company_profiles`
--
ALTER TABLE `company_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `company_profiles_slug_unique` (`slug`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indeks untuk tabel `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mahasiswa_nim_unique` (`nim`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `produks`
--
ALTER TABLE `produks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `produks_kode_produk_unique` (`kode_produk`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `articles`
--
ALTER TABLE `articles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `company_profiles`
--
ALTER TABLE `company_profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `mahasiswa`
--
ALTER TABLE `mahasiswa`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `produks`
--
ALTER TABLE `produks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
