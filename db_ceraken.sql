-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 24 Bulan Mei 2026 pada 03.22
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
-- Database: `db_ceraken`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `budaya_details`
--

CREATE TABLE `budaya_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `individu_id` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `budaya_details`
--

INSERT INTO `budaya_details` (`id`, `individu_id`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'Aci_Sanghyang_Grodog', 'Ceraken Kebudayaan Bali\r\nRagam Objek Disbud Bali\r\n \r\nDokumen Aci Sanghyang Grodog\r\nAci Sanghyang Grodog\r\nJumat, 25 April 2025 Objek Ritus  Lembongan Kondisi Baik Tidak Berwujud\r\nSejarah panjang telah mengawali catatan awal adanya nama Nusa Lembongan Menurut Jro Mangku Ketut Leser (maestro/Guru Budaya) Sejarah panjang telah mengawali catatan awal adanya nama Nusa Lembongan. Ini tidak lepas dari sejarah besar Nusa Penida sebagai cikal bakal munculnya nama Nusa Lembongan. Berdasarkan cerita epik dan catatan Babad Nusa Penida, asal mula dari sejarah Nusa Lembongan berawal dari kisah atau legenda I Renggan yang merupakan anak dari Aji Dalem Sawang yang juga merupakan cucu dari Dukuh Jumpungan. Beliau adalah seorang undagi (arsitek) yang juga ahli di bidang kemaritiman serta sangat sakti mandraguna. Dukuh Jumpungan merupakan penjelmaan dari Dewa Siwa yang turun ke bumi bersama sakti-Nya yaitu Dewi Uma.\r\n\r\nDewa Siwa turun ke bumi di Puncak Mundi menjelma menjadi seorang pendeta (manusia pendeta) dengan gelar Dukuh Jumpungan, sedangkan Dewi Uma menjelma menjadi seorang perempuan bernama Ni Puri yang kemudian dalam penjelmaan keduanya menjadi sepasang suami istri. Dari penjelmaan manusia pendeta inilah lama kelamaan menjadi Nusa Penida. Dukuh Jumpungan yang dikenal sangat sakti mandraguna, dengan kekuatan adnyana (bathin), beliau menciptakan sebuah perahu besar. Mengingat pulau Nusa Penida dikelilingi lautan maka perlu armada sebuah perahu besar untuk mengarungi lautan sambil menikmati keindahannya. Maka terciptalah perahu besar yang sangat indah yang kemudian diturunkan dari Puncak Mundi dibawa kearah utara menuju laut melalui', '2026-05-09 18:37:03', '2026-05-11 16:15:16'),
(2, 'Aji_Janantaka', '', '2026-05-09 18:42:30', '2026-05-09 18:42:30'),
(3, 'ritus', '', '2026-05-09 18:46:25', '2026-05-09 18:46:25'),
(4, 'haiii', 'adalah sebuah tes hai', '2026-05-09 18:50:25', '2026-05-09 18:50:38'),
(5, 'ddd', 'tes', '2026-05-09 18:57:54', '2026-05-11 04:09:48'),
(6, 'Gebug_Ende', 'Gebug Ende adalah sebuah ritual permainan perang tanding khas Karangasem, Bali untuk pemanggilan hujan sekaligus permainan rakyat pada masyarakat Desa Seraya, Kabupaten Karangasem. Ritual ini dilakukan dalam bentuk permainan oleh laki-laki dewasa maupun anak-anak saat musim kemarau dan setelah berladang. Permainannya menggunakan alat yang disebut gebug dan ende', '2026-05-11 04:02:39', '2026-05-11 04:03:35'),
(7, 'puspanjali', 'puspanjali adalah', '2026-05-11 06:17:34', '2026-05-11 06:17:52'),
(8, 'Joged_Nini', 'Joged Nini atau Rejang Nini adalah kesenian atau tari pengiring upacara yang dilakukan masyarakat agraris di Desa Adat Buruan, Kecamatan Penebel, Kabupaten Tabanan, Provinsi Bali. Tari Joged Nini dipentaskan dalam upacara Mantenin Padi di Jineng, Ngusaba Nini, dan Ngusaba Desa. Sehubungan dengan fungsinya sebagai pengiring upacara, kemungkinan kesenian ini telah ada sejak masyarakat Desa Buruan melaksanakan pola bercocok tanam padi. Menurut penuturan masyarakat setempat, yaitu Bapak I Gede Arum Gunawan, S.Ag., M.Ag. selaku narasumber kesenian Joged Nini, menyatakan bahwa kesenian ini sudah ada sejak dulu kala dan sudah berkembang secara turun-temurun sampai saat ini. Bapak Arum Gunawan, merupakan cucu dari mendiang salah satu tetua adat yang mengetahui kesenian ini. Beliau seorang budayawan dan rohaniawan di Desa Adat Buruan menuturkan bahwa pada masa kekuasaan Raja Tabanan, masa kolonial Belanda, dan masa-masa awal Kemerdekaan RI, tari Joged Nini ini masih berkembang dan dilaksanakan secara rutin oleh masyarakat Desa Buruan. Seiring dengan perkembangan politik dan pergeseran profesi masyarakat, intensitas pementasan kesenian ini semakin menurun. Bahkan, dalam dua puluh tahun terakhir ini kesenian Joged Nini dapat dikatakan hampir punah. Masyarakat mulai meninggalkan profesi sebagai petani, dan mulai menekuni profesi lainnya, menjadi salah satu faktor penyebab mulai ditinggalkannya kesenian ini oleh masyarakat.', '2026-05-11 16:17:00', '2026-05-11 16:17:27'),
(9, 'cendrawasih', 'Salah satu kekayaannya ialah seni tari. Kali ini sindunesia akan membahas tentang tari cendrawasih. Berikut penjelasannya. Tari cenderawasih adalah tari yang berasal dari Bali. Tari ini kerap ditampilkan oleh dua orang penari perempuan yang memerankan sepasang burung cendrawasih jantan dan betina yang mengilustrasikan ritual perkawinan. Burung cendrawasih merupakan ikon khas Papua. Burung yang mempunyai bulu-bulu panjang yang indah dan beraneka ragam warnanya, dengan kicauan yang sangat merdu bagaikan seorang pujangga bernyanyi untuk pujaan hatinya. Semua usaha yang di lakukan burung cendrawasih jantan semata-mata untuk menarik perhatian betina agar mau menjadi pasangan sejatinya.', '2026-05-11 16:18:34', '2026-05-11 16:19:53'),
(10, 'condong', 'Tari condong berasal dari istana di Bali pada pertengahan abad ke-19. Penciptanya tidak diketahui,tetapi sejarah rakyat mengacu bahwa ada pangeran dari Sukawati sakit parah mendapat penglihatan dua gadis cantik menari dengan anggun ditemani musik gamelan; setelah sehat kembali, pangeran ini mereka ulang tarian yang dia pernah lihat.Tarian ini awalnya menceritakan kisah dua bidadari bernama Supraba dan Wilotama. Semenjak dekade 1930-an, cerita diubah menjadi seorang raja atau ratu. Pada pertunjukan modern, penari condong memainkan peran subjek. Koreografer Ni Ketut Arini menggambarkan penari condong sebagai potret seorang pelayan istana yang melayani raja, serta kagum akan kuasanya dan kecantikan putri sang raja.Banyak gerakan yang merupakan versi sderhana dari tari legong yang beraneka ragam; dan memang condong dimasukkan ke dalam tari Bali dasar, juga dipelajari oleh anak-anak.', '2026-05-11 16:20:28', '2026-05-11 16:21:59'),
(11, 'gopala', '', '2026-05-11 16:22:42', '2026-05-11 16:22:42'),
(12, 'Karya_Pemijilan_Ida_Bhatara_Sakti_Ngerta_Gumi', '', '2026-05-22 03:17:53', '2026-05-22 03:17:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `budaya_galleries`
--

CREATE TABLE `budaya_galleries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `individu_id` varchar(255) NOT NULL,
  `foto_path` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `budaya_galleries`
--

INSERT INTO `budaya_galleries` (`id`, `individu_id`, `foto_path`, `created_at`, `updated_at`) VALUES
(2, 'Aci_Sanghyang_Grodog', 'galeri_budaya/w4y9X6j8dJIYMftoxlmOiuga6oIVsDG112Py6dru.jpg', '2026-05-09 18:49:08', '2026-05-09 18:49:08'),
(3, 'haiii', 'galeri_budaya/609pi3hQA2XHve4T3zARnxsQS3WjZxzYsRgvnJ5G.jpg', '2026-05-09 18:50:38', '2026-05-09 18:50:38'),
(4, 'Gebug_Ende', 'galeri_budaya/UVrNrF8mKdSpzPae5tt4OvoVofhkmRsA8DgIdPqp.jpg', '2026-05-11 04:03:35', '2026-05-11 04:03:35'),
(5, 'Gebug_Ende', 'galeri_budaya/Sh8MOShYXOCEZubm2DyxJ7JBbpt4MfJUBnYISiaL.jpg', '2026-05-11 04:03:35', '2026-05-11 04:03:35'),
(6, 'Gebug_Ende', 'galeri_budaya/ooD1ctxavEbuERpKZ5ZE1RZkfOf2o5SlQRGEli58.jpg', '2026-05-11 04:03:35', '2026-05-11 04:03:35'),
(7, 'Gebug_Ende', 'galeri_budaya/gWL6vvNB06SCZu32Op2W6rDkp6KuWdcFXbMIh1hI.jpg', '2026-05-11 04:03:35', '2026-05-11 04:03:35'),
(8, 'Gebug_Ende', 'galeri_budaya/lrQYyezouSFQkHEbNplkoCiGRidkUBioZse18JFD.jpg', '2026-05-11 04:04:41', '2026-05-11 04:04:41'),
(9, 'ddd', 'galeri_budaya/66q5dszQ7ew8J1zZH8wITIzDQqcJdRUPZeOiGOpj.jpg', '2026-05-11 04:09:48', '2026-05-11 04:09:48'),
(10, 'puspanjali', 'galeri_budaya/yOJ0ZedMpfxsFHFFJEjmVlvx7hks2E6jC4GsD27l.jpg', '2026-05-11 06:17:52', '2026-05-11 06:17:52'),
(11, 'Joged_Nini', 'galeri_budaya/kGp065zJ8z996hb9SbfSMHcKRhuA2c0VRuFBwqcw.jpg', '2026-05-11 16:17:27', '2026-05-11 16:17:27'),
(12, 'cendrawasih', 'galeri_budaya/HplcdcNp6M0vgxEJhCJ4A8h1G7e3lTwmc3tRWbGp.jpg', '2026-05-11 16:19:53', '2026-05-11 16:19:53'),
(13, 'cendrawasih', 'galeri_budaya/DkREdT0QVfOLMW29TOrs8aiSA3rpezkPxp31j8bP.jpg', '2026-05-11 16:19:53', '2026-05-11 16:19:53'),
(14, 'condong', 'galeri_budaya/voanJvEJkcZr0ZZtyOSErizg2LgWHfyYAjzdlw5P.jpg', '2026-05-11 16:21:59', '2026-05-11 16:21:59'),
(15, 'condong', 'galeri_budaya/m7Sqoo1Vx97BVhQ7xKrRYxpBmIck8Mkmjo9lOfTG.jpg', '2026-05-11 16:21:59', '2026-05-11 16:21:59');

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
(4, '2026_05_10_020007_create_budaya_details_table', 1),
(5, '2026_05_10_020017_create_budaya_galleries_table', 1);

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
('kq1cm6zKCng8XJ9mHELTLCjM19ovv10zG1UECPBj', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiZzNrUUNvMWVvYXRpNnN6M2oxQU9xMFNXSXh5djhwbjgzRXN0QnNteCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zZWFyY2g/cXVlcnk9dGFyaSI7czo1OiJyb3V0ZSI7czoxNzoia2VidWRheWFhbi5zZWFyY2giO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1779453246);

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
(1, 'admin', 'admin@gmail.com', NULL, '$2y$12$0BzF4RqKS9.7GFlRRlFevueJquNlb8fGdeL48OquUgj3w8CM32.8e', NULL, '2026-05-09 18:31:29', '2026-05-09 18:31:29');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `budaya_details`
--
ALTER TABLE `budaya_details`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `budaya_details_individu_id_unique` (`individu_id`);

--
-- Indeks untuk tabel `budaya_galleries`
--
ALTER TABLE `budaya_galleries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `budaya_galleries_individu_id_foreign` (`individu_id`);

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
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- AUTO_INCREMENT untuk tabel `budaya_details`
--
ALTER TABLE `budaya_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `budaya_galleries`
--
ALTER TABLE `budaya_galleries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `budaya_galleries`
--
ALTER TABLE `budaya_galleries`
  ADD CONSTRAINT `budaya_galleries_individu_id_foreign` FOREIGN KEY (`individu_id`) REFERENCES `budaya_details` (`individu_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
