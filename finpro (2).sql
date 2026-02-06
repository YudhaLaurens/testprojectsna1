-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 18 Des 2025 pada 14.37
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
-- Database: `finpro`
--

DELIMITER $$
--
-- Prosedur
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `calculate_overdue_fines` ()   BEGIN
    INSERT INTO fines (loan_id, member_id, fine_amount, fine_reason, overdue_days, payment_status)
    SELECT 
        l.loan_id,
        l.member_id,
        DATEDIFF(CURDATE(), l.due_date) * 500 AS fine_amount,
        'Keterlambatan pengembalian' AS fine_reason,
        DATEDIFF(CURDATE(), l.due_date) AS overdue_days,
        'Unpaid' AS payment_status
    FROM loans l
    WHERE l.status = 'Overdue'
      AND l.return_date IS NULL
      AND NOT EXISTS (
          SELECT 1 FROM fines f WHERE f.loan_id = l.loan_id
      );
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `activity_logs`
--

CREATE TABLE `activity_logs` (
  `log_id` int(11) NOT NULL,
  `staff_id` int(11) DEFAULT NULL,
  `activity_type` varchar(50) NOT NULL,
  `record_id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `authors`
--

CREATE TABLE `authors` (
  `author_id` int(11) NOT NULL,
  `author_name` varchar(150) NOT NULL,
  `biography` text DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `nationality` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `authors`
--

INSERT INTO `authors` (`author_id`, `author_name`, `biography`, `birth_date`, `nationality`, `created_at`) VALUES
(1, 'Andrea Hirata', 'Penulis Indonesia terkenal dengan novel Laskar Pelangi', NULL, 'Indonesia', '2025-12-03 04:40:03'),
(2, 'Tere Liye', 'Penulis produktif Indonesia', NULL, 'Indonesia', '2025-12-03 04:40:03'),
(3, 'Pramoedya Ananta Toer', 'Sastrawan Indonesia legendaris', NULL, 'Indonesia', '2025-12-03 04:40:03'),
(4, 'Dee Lestari', 'Penulis dan musisi Indonesia', NULL, 'Indonesia', '2025-12-03 04:40:03'),
(5, 'Raditya Dika', 'Penulis dan komedian Indonesia', NULL, 'Indonesia', '2025-12-03 04:40:03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `books`
--

CREATE TABLE `books` (
  `book_id` int(11) NOT NULL,
  `isbn` varchar(20) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `publisher_id` int(11) DEFAULT NULL,
  `publication_year` year(4) DEFAULT NULL,
  `pages` int(11) DEFAULT NULL,
  `language` varchar(50) DEFAULT 'Indonesian',
  `description` text DEFAULT NULL,
  `stock_total` int(11) DEFAULT 0,
  `stock_available` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `books`
--

INSERT INTO `books` (`book_id`, `isbn`, `title`, `category_id`, `publisher_id`, `publication_year`, `pages`, `language`, `description`, `stock_total`, `stock_available`, `created_at`) VALUES
(1, '978-602-03-0000-1', 'Laskar Pelangi', 1, 1, '2005', 529, 'Indonesian', NULL, 15, 14, '2025-12-03 04:40:03'),
(2, '978-602-03-0000-2', 'Sang Pemimpi', 1, 1, '2006', 400, 'Indonesian', NULL, 3, 3, '2025-12-03 04:40:03'),
(3, '978-602-03-0000-3', 'Bumi', 1, 1, '2014', 440, 'Indonesian', NULL, 4, 4, '2025-12-03 04:40:03'),
(4, '978-602-03-0000-4', 'Bulan', 1, 1, '2015', 400, 'Indonesian', NULL, 4, 4, '2025-12-03 04:40:03'),
(5, '978-602-03-0000-5', 'Bintang', 1, 1, '2017', 450, 'Indonesian', NULL, 3, 3, '2025-12-03 04:40:03'),
(6, '978-602-03-0000-6', 'Perahu Kertas', 1, 2, '2009', 444, 'Indonesian', NULL, 5, 5, '2025-12-03 04:40:03'),
(7, '978-602-03-0000-7', 'Rectoverso', 1, 2, '2008', 328, 'Indonesian', NULL, 3, 3, '2025-12-03 04:40:03'),
(8, '978-602-03-0000-8', 'Bumi Manusia', 1, 4, '1980', 535, 'Indonesian', NULL, 4, 5, '2025-12-03 04:40:03'),
(9, '978-602-03-0000-9', 'Anak Semua Bangsa', 1, 4, '1980', 400, 'Indonesian', NULL, 3, 3, '2025-12-03 04:40:03'),
(10, '978-602-03-0000-0', 'Koala Kumal', 1, 1, '2015', 232, 'Indonesian', NULL, 5, 6, '2025-12-03 04:40:03'),
(11, '978-602-03-1111-1', 'Pemrograman Database', 3, 3, '2024', 500, 'Indonesian', NULL, 10, 10, '2025-12-03 04:40:03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `book_authors`
--

CREATE TABLE `book_authors` (
  `book_id` int(11) NOT NULL,
  `author_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `book_authors`
--

INSERT INTO `book_authors` (`book_id`, `author_id`) VALUES
(1, 1),
(2, 1),
(3, 2),
(4, 2),
(5, 2),
(6, 4),
(7, 4),
(8, 3),
(9, 3),
(10, 5);

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `description`, `created_at`) VALUES
(1, 'Fiction', 'Novel dan karya fiksi', '2025-12-03 04:40:03'),
(2, 'Non-Fiction', 'Buku faktual dan ilmiah', '2025-12-03 04:40:03'),
(3, 'Technology', 'Buku tentang teknologi dan komputer', '2025-12-03 04:40:03'),
(4, 'History', 'Buku sejarah', '2025-12-03 04:40:03'),
(5, 'Biography', 'Biografi tokoh terkenal', '2025-12-03 04:40:03'),
(6, 'Science', 'Buku sains dan penelitian', '2025-12-03 04:40:03'),
(7, 'Religion', 'Buku keagamaan', '2025-12-03 04:40:03'),
(8, 'Children', 'Buku anak-anak', '2025-12-03 04:40:03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `fines`
--

CREATE TABLE `fines` (
  `fine_id` int(11) NOT NULL,
  `loan_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `fine_amount` decimal(10,2) NOT NULL,
  `fine_reason` varchar(255) DEFAULT NULL,
  `overdue_days` int(11) DEFAULT NULL,
  `payment_status` enum('Unpaid','Paid','Waived') DEFAULT 'Unpaid',
  `payment_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `fines`
--

INSERT INTO `fines` (`fine_id`, `loan_id`, `member_id`, `fine_amount`, `fine_reason`, `overdue_days`, `payment_status`, `payment_date`, `created_at`) VALUES
(1, 5, 5, 17000.00, 'Keterlambatan pengembalian', 34, 'Paid', '2025-12-03', '2025-12-03 04:40:03'),
(2, 4, 4, 179500.00, 'Keterlambatan pengembalian', 359, 'Paid', '2025-12-03', '2025-12-03 14:31:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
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
-- Struktur dari tabel `loans`
--

CREATE TABLE `loans` (
  `loan_id` int(11) NOT NULL,
  `loan_code` varchar(30) NOT NULL,
  `member_id` int(11) NOT NULL,
  `staff_id` int(11) DEFAULT NULL,
  `loan_date` date NOT NULL,
  `due_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `status` enum('Borrowed','Returned','Overdue') DEFAULT 'Borrowed',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `loans`
--

INSERT INTO `loans` (`loan_id`, `loan_code`, `member_id`, `staff_id`, `loan_date`, `due_date`, `return_date`, `status`, `notes`, `created_at`) VALUES
(1, 'LN-2024-001', 1, 1, '2024-11-01', '2024-11-15', NULL, 'Returned', NULL, '2025-12-03 04:40:03'),
(2, 'LN-2024-002', 2, 1, '2024-11-10', '2024-11-24', NULL, 'Returned', NULL, '2025-12-03 04:40:03'),
(3, 'LN-2024-003', 3, 2, '2024-11-20', '2024-12-04', '2025-12-03', 'Returned', NULL, '2025-12-03 04:40:03'),
(4, 'LN-2024-004', 4, 1, '2024-11-25', '2024-12-09', NULL, 'Overdue', NULL, '2025-12-03 04:40:03'),
(5, 'LN-2024-005', 5, 2, '2024-10-15', '2024-10-29', NULL, 'Overdue', NULL, '2025-12-03 04:40:03'),
(6, 'LN-2024-006', 1, 1, '2025-12-03', '2025-12-17', NULL, 'Borrowed', NULL, '2025-12-03 04:40:03'),
(7, 'LN-2025-007', 6, 2, '2025-12-04', '2025-12-14', NULL, 'Borrowed', NULL, '2025-12-04 06:42:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `loan_details`
--

CREATE TABLE `loan_details` (
  `loan_detail_id` int(11) NOT NULL,
  `loan_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `condition_borrowed` enum('Good','Fair','Poor') DEFAULT 'Good',
  `condition_returned` enum('Good','Fair','Poor') DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `loan_details`
--

INSERT INTO `loan_details` (`loan_detail_id`, `loan_id`, `book_id`, `condition_borrowed`, `condition_returned`, `notes`) VALUES
(1, 1, 1, 'Good', 'Good', NULL),
(2, 1, 3, 'Good', 'Good', NULL),
(3, 2, 6, 'Good', 'Fair', NULL),
(4, 3, 8, 'Good', 'Good', NULL),
(5, 3, 10, 'Good', 'Good', NULL),
(6, 4, 5, 'Good', NULL, NULL),
(7, 5, 2, 'Good', NULL, NULL),
(8, 6, 1, 'Good', NULL, NULL),
(9, 7, 1, 'Good', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `members`
--

CREATE TABLE `members` (
  `member_id` int(11) NOT NULL,
  `member_code` varchar(20) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('L','P') NOT NULL,
  `member_type` enum('Student','Teacher','Public') DEFAULT 'Student',
  `join_date` date NOT NULL,
  `expired_date` date DEFAULT NULL,
  `status` enum('Active','Inactive','Suspended') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `members`
--

INSERT INTO `members` (`member_id`, `member_code`, `full_name`, `email`, `phone`, `address`, `date_of_birth`, `gender`, `member_type`, `join_date`, `expired_date`, `status`, `created_at`) VALUES
(1, 'M001', 'Budi Santoso', 'budi@email.com', '081234567899', 'Jl. Baru No. 100, Jakarta', '2000-05-15', 'L', 'Student', '2024-01-15', '2025-01-15', 'Active', '2025-12-03 04:40:03'),
(2, 'M002', 'Siti Nurhaliza', 'siti@email.com', '081234567891', 'Jl. Sudirman No. 20, Bandung', '1998-08-20', 'P', 'Teacher', '2024-02-01', '2025-02-01', 'Active', '2025-12-03 04:40:03'),
(3, 'M003', 'Ahmad Fauzi', 'ahmad@email.com', '081234567892', 'Jl. Gatot Subroto No. 5, Surabaya', '2002-03-10', 'L', 'Student', '2024-03-10', '2025-03-10', 'Active', '2025-12-03 04:40:03'),
(4, 'M004', 'Rina Wati', 'rina@email.com', '081234567893', 'Jl. Diponegoro No. 15, Yogyakarta', '1995-12-05', 'P', 'Public', '2024-04-05', '2025-04-05', 'Active', '2025-12-03 04:40:03'),
(5, 'M005', 'Joko Widodo', 'joko@email.com', '081234567894', 'Jl. Pemuda No. 25, Semarang', '2001-07-25', 'L', 'Student', '2024-05-20', '2025-05-20', 'Inactive', '2025-12-03 04:40:03'),
(6, 'M006', 'Andi Pratama', 'andi@email.com', '081234567895', 'Jl. Ahmad Yani No. 30, Malang', '2003-06-15', 'L', 'Student', '2025-12-03', '2026-12-03', 'Active', '2025-12-03 04:40:03');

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
(4, '2025_12_03_134143_fix_database_views_only_full_group_by', 2),
(5, '2025_12_03_134258_fix_database_views_only_full_group_by', 2);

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
-- Struktur dari tabel `publishers`
--

CREATE TABLE `publishers` (
  `publisher_id` int(11) NOT NULL,
  `publisher_name` varchar(150) NOT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `publishers`
--

INSERT INTO `publishers` (`publisher_id`, `publisher_name`, `address`, `phone`, `email`, `created_at`) VALUES
(1, 'Gramedia Pustaka Utama', 'Jakarta', '021-5300011', 'info@gramedia.com', '2025-12-03 04:40:03'),
(2, 'Mizan', 'Bandung', '022-5200000', 'mizan@mizan.com', '2025-12-03 04:40:03'),
(3, 'Erlangga', 'Jakarta', '021-4000000', 'info@erlangga.co.id', '2025-12-03 04:40:03'),
(4, 'Bentang Pustaka', 'Yogyakarta', '0274-000000', 'bentang@bentang.com', '2025-12-03 04:40:03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `reservations`
--

CREATE TABLE `reservations` (
  `reservation_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `reservation_date` date NOT NULL,
  `expiry_date` date NOT NULL,
  `status` enum('Pending','Ready','Collected','Cancelled','Expired') DEFAULT 'Pending',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `reservations`
--

INSERT INTO `reservations` (`reservation_id`, `member_id`, `book_id`, `reservation_date`, `expiry_date`, `status`, `notes`, `created_at`) VALUES
(1, 1, 8, '2024-11-28', '2024-12-05', 'Ready', NULL, '2025-12-03 04:40:03'),
(3, 2, 3, '2025-12-03', '2025-12-10', 'Pending', NULL, '2025-12-03 04:40:04');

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
('0OR4hOo0oEYt8JAh9mz6OPR5UO8yWodnCSlnxF5N', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVm1PalZ0T3VPTWkxSzMwNVBaWTJodVpYeE1oMVNHTFZZRW1Qa2c2MyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9ib29rcy9jcmVhdGUiO3M6NToicm91dGUiO3M6MTI6ImJvb2tzLmNyZWF0ZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1765553875),
('caicdakvhoZAaKvuosE7fZk0wtQKssOzhOMvuOJT', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOGpRemVNOFFxMjZQNFRSZHNXSWp6UHBqZ0lFV3J3OHhZRjlGZHFHWCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo5OiJkYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1764930676),
('czIQjyxstqQdVXauSFhf2SYT9Ix0JaUO1uep4ZM4', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTzZUNE4ya3ZlNE85Q2JwckNSdVJBZHV0N2JqQkpremJKcnhiYmZFQSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo5OiJkYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1764781571),
('Elt3TqhXbZh287QUyrPubQtyWLntwfm397RUxATW', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUXRZbzExSnlramtkSjcyTEY2STFEcGcyWkhXZkxPck5yQndEQ1daNCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zdGFmZiI7czo1OiJyb3V0ZSI7czoxMToic3RhZmYuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1764832694),
('kqVwmcr8D8XMdnzACsjYVwO9BoDmuxq999QHHjyg', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiU2VVOFZndlI0aVV6cXd6VTlYWkh2NnFBd2JXWENQZzRpb2FBZ2RVYSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo5OiJkYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1765876569),
('QpprlhLHZGTB1UYPgviv91RPWnoVbsB4IDzSlUh8', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUG9HUzRXWU43SEp4Z09QMmRZVzlvS0VTckpydnNIOUdVQjdEbTVQdiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo5OiJkYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1765192725),
('vfPQ1A8LgP0nJDxFllToLVWGmpgytlqNlcZiJRuQ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUjN3NXVYZVRSVnVwVlRnTUZTbzR4QmF4bXZRbkdLR2ZpWkk3TDVPWSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo5OiJkYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1765266283);

-- --------------------------------------------------------

--
-- Struktur dari tabel `staff`
--

CREATE TABLE `staff` (
  `staff_id` int(11) NOT NULL,
  `staff_code` varchar(20) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `position` varchar(50) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `staff`
--

INSERT INTO `staff` (`staff_id`, `staff_code`, `full_name`, `email`, `phone`, `position`, `username`, `password`, `status`, `created_at`) VALUES
(1, 'S001', 'Dewi Lestari', 'dewi@library.com', '081234560001', 'Librarian', 'dewi.lestari', 'hashed_password_1', 'Active', '2025-12-03 04:40:03'),
(2, 'S002', 'Agus Setiawan', 'agus@library.com', '081234560002', 'Admin', 'agus.setiawan', 'hashed_password_2', 'Active', '2025-12-03 04:40:03'),
(3, 'S003', 'Maya Sari', 'maya@library.com', '081234560003', 'Assistant', 'maya.sari', 'hashed_password_3', 'Active', '2025-12-03 04:40:03');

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

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_active_loans`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `v_active_loans` (
`loan_id` int(11)
,`loan_code` varchar(30)
,`member_code` varchar(20)
,`member_name` varchar(150)
,`loan_date` date
,`due_date` date
,`days_overdue` int(7)
,`status` enum('Borrowed','Returned','Overdue')
,`total_books` bigint(21)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_books_complete`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `v_books_complete` (
`book_id` int(11)
,`isbn` varchar(20)
,`title` varchar(255)
,`category_name` varchar(100)
,`publisher_name` varchar(150)
,`authors` mediumtext
,`publication_year` year(4)
,`stock_total` int(11)
,`stock_available` int(11)
,`language` varchar(50)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_member_statistics`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `v_member_statistics` (
`member_id` int(11)
,`member_code` varchar(20)
,`full_name` varchar(150)
,`member_type` enum('Student','Teacher','Public')
,`total_loans` bigint(21)
,`total_fines` decimal(32,2)
,`unpaid_fines` decimal(32,2)
);

-- --------------------------------------------------------

--
-- Struktur untuk view `v_active_loans`
--
DROP TABLE IF EXISTS `v_active_loans`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_active_loans`  AS SELECT `l`.`loan_id` AS `loan_id`, `l`.`loan_code` AS `loan_code`, `m`.`member_code` AS `member_code`, `m`.`full_name` AS `member_name`, `l`.`loan_date` AS `loan_date`, `l`.`due_date` AS `due_date`, to_days(curdate()) - to_days(`l`.`due_date`) AS `days_overdue`, `l`.`status` AS `status`, count(`ld`.`book_id`) AS `total_books` FROM ((`loans` `l` join `members` `m` on(`l`.`member_id` = `m`.`member_id`)) join `loan_details` `ld` on(`l`.`loan_id` = `ld`.`loan_id`)) WHERE `l`.`status` in ('Borrowed','Overdue') GROUP BY `l`.`loan_id`, `l`.`loan_code`, `m`.`member_code`, `m`.`full_name`, `l`.`loan_date`, `l`.`due_date`, `l`.`status` ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_books_complete`
--
DROP TABLE IF EXISTS `v_books_complete`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_books_complete`  AS SELECT `b`.`book_id` AS `book_id`, `b`.`isbn` AS `isbn`, `b`.`title` AS `title`, `c`.`category_name` AS `category_name`, `p`.`publisher_name` AS `publisher_name`, group_concat(`a`.`author_name` separator ', ') AS `authors`, `b`.`publication_year` AS `publication_year`, `b`.`stock_total` AS `stock_total`, `b`.`stock_available` AS `stock_available`, `b`.`language` AS `language` FROM ((((`books` `b` left join `categories` `c` on(`b`.`category_id` = `c`.`category_id`)) left join `publishers` `p` on(`b`.`publisher_id` = `p`.`publisher_id`)) left join `book_authors` `ba` on(`b`.`book_id` = `ba`.`book_id`)) left join `authors` `a` on(`ba`.`author_id` = `a`.`author_id`)) GROUP BY `b`.`book_id`, `b`.`isbn`, `b`.`title`, `c`.`category_name`, `p`.`publisher_name`, `b`.`publication_year`, `b`.`stock_total`, `b`.`stock_available`, `b`.`language` ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_member_statistics`
--
DROP TABLE IF EXISTS `v_member_statistics`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_member_statistics`  AS SELECT `m`.`member_id` AS `member_id`, `m`.`member_code` AS `member_code`, `m`.`full_name` AS `full_name`, `m`.`member_type` AS `member_type`, count(distinct `l`.`loan_id`) AS `total_loans`, coalesce(sum(`f`.`fine_amount`),0) AS `total_fines`, coalesce(sum(case when `f`.`payment_status` = 'Unpaid' then `f`.`fine_amount` else 0 end),0) AS `unpaid_fines` FROM ((`members` `m` left join `loans` `l` on(`m`.`member_id` = `l`.`member_id`)) left join `fines` `f` on(`m`.`member_id` = `f`.`member_id`)) GROUP BY `m`.`member_id`, `m`.`member_code`, `m`.`full_name`, `m`.`member_type` ;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `staff_id` (`staff_id`);

--
-- Indeks untuk tabel `authors`
--
ALTER TABLE `authors`
  ADD PRIMARY KEY (`author_id`);

--
-- Indeks untuk tabel `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`book_id`),
  ADD UNIQUE KEY `isbn` (`isbn`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `publisher_id` (`publisher_id`),
  ADD KEY `idx_books_title` (`title`),
  ADD KEY `idx_books_isbn` (`isbn`);

--
-- Indeks untuk tabel `book_authors`
--
ALTER TABLE `book_authors`
  ADD PRIMARY KEY (`book_id`,`author_id`),
  ADD KEY `author_id` (`author_id`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `fines`
--
ALTER TABLE `fines`
  ADD PRIMARY KEY (`fine_id`),
  ADD KEY `loan_id` (`loan_id`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `idx_fines_status` (`payment_status`);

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
-- Indeks untuk tabel `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`loan_id`),
  ADD UNIQUE KEY `loan_code` (`loan_code`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `staff_id` (`staff_id`),
  ADD KEY `idx_loans_status` (`status`),
  ADD KEY `idx_loans_dates` (`loan_date`,`due_date`);

--
-- Indeks untuk tabel `loan_details`
--
ALTER TABLE `loan_details`
  ADD PRIMARY KEY (`loan_detail_id`),
  ADD KEY `loan_id` (`loan_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indeks untuk tabel `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`member_id`),
  ADD UNIQUE KEY `member_code` (`member_code`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_members_code` (`member_code`),
  ADD KEY `idx_members_status` (`status`);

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
-- Indeks untuk tabel `publishers`
--
ALTER TABLE `publishers`
  ADD PRIMARY KEY (`publisher_id`);

--
-- Indeks untuk tabel `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`reservation_id`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `book_id` (`book_id`),
  ADD KEY `idx_reservations_status` (`status`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`staff_id`),
  ADD UNIQUE KEY `staff_code` (`staff_code`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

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
-- AUTO_INCREMENT untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `authors`
--
ALTER TABLE `authors`
  MODIFY `author_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `books`
--
ALTER TABLE `books`
  MODIFY `book_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `fines`
--
ALTER TABLE `fines`
  MODIFY `fine_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `loans`
--
ALTER TABLE `loans`
  MODIFY `loan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `loan_details`
--
ALTER TABLE `loan_details`
  MODIFY `loan_detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `members`
--
ALTER TABLE `members`
  MODIFY `member_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `publishers`
--
ALTER TABLE `publishers`
  MODIFY `publisher_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `reservations`
--
ALTER TABLE `reservations`
  MODIFY `reservation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `staff`
--
ALTER TABLE `staff`
  MODIFY `staff_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`staff_id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `books_ibfk_2` FOREIGN KEY (`publisher_id`) REFERENCES `publishers` (`publisher_id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `book_authors`
--
ALTER TABLE `book_authors`
  ADD CONSTRAINT `book_authors_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `book_authors_ibfk_2` FOREIGN KEY (`author_id`) REFERENCES `authors` (`author_id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `fines`
--
ALTER TABLE `fines`
  ADD CONSTRAINT `fines_ibfk_1` FOREIGN KEY (`loan_id`) REFERENCES `loans` (`loan_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fines_ibfk_2` FOREIGN KEY (`member_id`) REFERENCES `members` (`member_id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `loans`
--
ALTER TABLE `loans`
  ADD CONSTRAINT `loans_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`member_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `loans_ibfk_2` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`staff_id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `loan_details`
--
ALTER TABLE `loan_details`
  ADD CONSTRAINT `loan_details_ibfk_1` FOREIGN KEY (`loan_id`) REFERENCES `loans` (`loan_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `loan_details_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`member_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
