-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 20, 2025 at 04:47 AM
-- Server version: 11.4.4-MariaDB-log
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cv_iman`
--

-- --------------------------------------------------------

--
-- Table structure for table `biodata`
--

CREATE TABLE `biodata` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `profesi` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `github_url` varchar(255) DEFAULT NULL,
  `linkedin_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `biodata`
--

INSERT INTO `biodata` (`id`, `nama`, `profesi`, `deskripsi`, `email`, `telepon`, `alamat`, `foto`, `github_url`, `linkedin_url`, `created_at`, `updated_at`) VALUES
(1, 'Iman Sapardy Lumban Gaol', 'Frontend Developer', 'Mahasiswa Teknik Informatika Universitas Muhammadiyah Sukabumi yang fokus di pengembangan web terutama dalam bidang Front End Development.', 'imansapardy@email.com', '+62 812-3456-7890', 'Sukabumi, Jawa Barat', NULL, 'https://github.com/imansapardy', 'https://linkedin.com/in/imansapardy', '2025-11-16 09:52:55', '2025-11-16 09:52:55'),
(2, 'Iman Sapardy Lumban Gaol', 'Frontend Developer', 'Mahasiswa Teknik Informatika Universitas Muhammadiyah Sukabumi yang fokus di pengembangan web terutama dalam bidang Front End Development.', 'imansapardy@email.com', '+62 812-3456-7890', 'Sukabumi, Jawa Barat', NULL, 'https://github.com/imansapardy', 'https://linkedin.com/in/imansapardy', '2025-11-16 10:15:09', '2025-11-16 10:15:09'),
(3, 'Iman Sapardy Lumban Gaol', 'Frontend Developer', 'Mahasiswa Teknik Informatika Universitas Muhammadiyah Sukabumi yang fokus di pengembangan web terutama dalam bidang Front End Development.', 'imansapardy@email.com', '+62 812-3456-7890', 'Sukabumi, Jawa Barat', NULL, 'https://github.com/imansapardy', 'https://linkedin.com/in/imansapardy', '2025-11-16 10:21:48', '2025-11-16 10:21:48'),
(4, 'Iman Sapardy Lumban Gaol', 'Frontend Developer', 'Mahasiswa Teknik Informatika Universitas Muhammadiyah Sukabumi yang fokus di pengembangan web terutama dalam bidang Front End Development.', 'imansapardy@email.com', '+62 812-3456-7890', 'Sukabumi, Jawa Barat', NULL, 'https://github.com/imansapardy', 'https://linkedin.com/in/imansapardy', '2025-11-16 03:46:25', '2025-11-16 03:46:25');

-- --------------------------------------------------------

--
-- Table structure for table `keahlian`
--

CREATE TABLE `keahlian` (
  `id` int(11) NOT NULL,
  `biodata_id` int(11) DEFAULT NULL,
  `nama_keahlian` varchar(100) NOT NULL,
  `tingkat` enum('Pemula','Menengah','Lanjutan','Expert') DEFAULT 'Menengah',
  `kategori` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `keahlian`
--

INSERT INTO `keahlian` (`id`, `biodata_id`, `nama_keahlian`, `tingkat`, `kategori`, `created_at`, `updated_at`) VALUES
(1, 1, 'HTML', 'Lanjutan', 'Frontend', '2025-11-16 10:22:30', '2025-11-16 10:22:30'),
(2, 1, 'CSS', 'Lanjutan', 'Frontend', '2025-11-16 10:22:30', '2025-11-16 10:22:30'),
(3, 1, 'JavaScript', 'Menengah', 'Frontend', '2025-11-16 10:22:30', '2025-11-16 10:22:30'),
(4, 1, 'Laravel', 'Menengah', 'Backend', '2025-11-16 10:22:30', '2025-11-16 10:22:30'),
(5, 1, 'CodeIgniter', 'Menengah', 'Backend', '2025-11-16 10:22:30', '2025-11-16 10:22:30'),
(6, 1, 'MySQL', 'Menengah', 'Database', '2025-11-16 10:22:30', '2025-11-16 10:22:30'),
(7, 4, 'HTML', 'Lanjutan', 'Frontend', '2025-11-16 03:46:25', '2025-11-16 03:46:25'),
(8, 4, 'CSS', 'Lanjutan', 'Frontend', '2025-11-16 03:46:25', '2025-11-16 03:46:25'),
(9, 4, 'JavaScript', 'Menengah', 'Frontend', '2025-11-16 03:46:25', '2025-11-16 03:46:25'),
(10, 4, 'Laravel', 'Menengah', 'Backend', '2025-11-16 03:46:25', '2025-11-16 03:46:25'),
(11, 4, 'CodeIgniter', 'Menengah', 'Backend', '2025-11-16 03:46:25', '2025-11-16 03:46:25'),
(12, 4, 'MySQL', 'Menengah', 'Database', '2025-11-16 03:46:25', '2025-11-16 03:46:25');

-- --------------------------------------------------------

--
-- Table structure for table `pendidikan`
--

CREATE TABLE `pendidikan` (
  `id` int(11) NOT NULL,
  `biodata_id` int(11) DEFAULT NULL,
  `institusi` varchar(100) NOT NULL,
  `jenjang` varchar(50) NOT NULL,
  `jurusan` varchar(100) DEFAULT NULL,
  `tahun_mulai` year(4) DEFAULT NULL,
  `tahun_selesai` year(4) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `pendidikan`
--

INSERT INTO `pendidikan` (`id`, `biodata_id`, `institusi`, `jenjang`, `jurusan`, `tahun_mulai`, `tahun_selesai`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 1, 'Sekolah Menengah Pertama 2 Cibadak', 'SMP', '-', 2018, 2021, 'Menyelesaikan pendidikan menengah pertama', '2025-11-16 10:22:09', '2025-11-16 10:22:09'),
(2, 1, 'Sekolah Menengah Atas 1 Nagrak', 'SMA', 'IPA', 2021, 2023, 'Menyelesaikan pendidikan menengah atas dengan jurusan IPA', '2025-11-16 10:22:09', '2025-11-16 10:22:09'),
(3, 1, 'Universitas Muhammadiyah Sukabumi', 'S1', 'Teknik Informatika', 2023, NULL, 'Mahasiswa aktif Program Studi Teknik Informatika', '2025-11-16 10:22:09', '2025-11-16 10:22:09'),
(4, 4, 'Sekolah Menengah Pertama 2 Cibadak', 'SMP', NULL, 2018, 2021, 'Menyelesaikan pendidikan menengah pertama', '2025-11-16 03:46:25', '2025-11-16 03:46:25'),
(5, 4, 'Sekolah Menengah Atas 1 Nagrak', 'SMA', 'IPA', 2021, 2023, 'Menyelesaikan pendidikan menengah atas dengan jurusan IPA', '2025-11-16 03:46:25', '2025-11-16 03:46:25'),
(6, 4, 'Universitas Muhammadiyah Sukabumi', 'S1', 'Teknik Informatika', 2023, NULL, 'Mahasiswa aktif Program Studi Teknik Informatika', '2025-11-16 03:46:25', '2025-11-16 03:46:25');

-- --------------------------------------------------------

--
-- Table structure for table `pengalaman`
--

CREATE TABLE `pengalaman` (
  `id` int(11) NOT NULL,
  `biodata_id` int(11) DEFAULT NULL,
  `posisi` varchar(100) NOT NULL,
  `perusahaan` varchar(100) NOT NULL,
  `tahun_mulai` year(4) DEFAULT NULL,
  `tahun_selesai` year(4) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `pengalaman`
--

INSERT INTO `pengalaman` (`id`, `biodata_id`, `posisi`, `perusahaan`, `tahun_mulai`, `tahun_selesai`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 1, 'Anggota', 'Himpunan SAINTEK', 2023, NULL, 'Berpartisipasi aktif dalam organisasi himpunan mahasiswa sains dan teknologi', '2025-11-16 10:22:20', '2025-11-16 10:22:20'),
(2, 4, 'Anggota', 'Himpunan SAINTEK', 2023, NULL, 'Berpartisipasi aktif dalam organisasi himpunan mahasiswa sains dan teknologi', '2025-11-16 03:46:25', '2025-11-16 03:46:25');

-- --------------------------------------------------------

--
-- Table structure for table `portofolio`
--

CREATE TABLE `portofolio` (
  `id` int(11) NOT NULL,
  `biodata_id` int(11) DEFAULT NULL,
  `judul` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `teknologi` varchar(255) DEFAULT NULL,
  `link_demo` varchar(255) DEFAULT NULL,
  `link_github` varchar(255) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `portofolio`
--

INSERT INTO `portofolio` (`id`, `biodata_id`, `judul`, `deskripsi`, `teknologi`, `link_demo`, `link_github`, `gambar`, `created_at`, `updated_at`) VALUES
(1, 1, 'Web Perpustakaan SMAN 1 Nagrak', 'Sistem manajemen perpustakaan digital untuk SMA Negeri 1 Nagrak', 'HTML, CSS, JavaScript, PHP, MySQL', '#', 'https://github.com/imansapardy/perpustakaan-sman1nagrak', 'portfolio1.jpg', '2025-11-16 10:22:41', '2025-11-16 10:22:41'),
(2, 1, 'MOOVERS Studio Website', 'Website company profile untuk studio kreatif MOOVERS', 'HTML, CSS, JavaScript, Bootstrap', '#', 'https://github.com/imansapardy/moovers-studio', 'portfolio2.jpg', '2025-11-16 10:22:41', '2025-11-16 10:22:41'),
(3, 4, 'Web Perpustakaan SMAN 1 Nagrak', 'Sistem manajemen perpustakaan digital untuk SMA Negeri 1 Nagrak dengan fitur peminjaman buku online, katalog digital, dan laporan otomatis.', 'HTML, CSS, JavaScript, PHP, MySQL', '#', 'https://github.com/imansapardy/perpustakaan-sman1nagrak', NULL, '2025-11-16 03:46:25', '2025-11-16 03:46:25'),
(4, 4, 'MOOVERS Studio Website', 'Website company profile untuk studio kreatif MOOVERS dengan desain modern dan responsive, menampilkan portfolio dan layanan yang ditawarkan.', 'HTML, CSS, JavaScript, Bootstrap', '#', 'https://github.com/imansapardy/moovers-studio', NULL, '2025-11-16 03:46:25', '2025-11-16 03:46:25');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `biodata`
--
ALTER TABLE `biodata`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `keahlian`
--
ALTER TABLE `keahlian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `biodata_id` (`biodata_id`);

--
-- Indexes for table `pendidikan`
--
ALTER TABLE `pendidikan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `biodata_id` (`biodata_id`);

--
-- Indexes for table `pengalaman`
--
ALTER TABLE `pengalaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `biodata_id` (`biodata_id`);

--
-- Indexes for table `portofolio`
--
ALTER TABLE `portofolio`
  ADD PRIMARY KEY (`id`),
  ADD KEY `biodata_id` (`biodata_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `biodata`
--
ALTER TABLE `biodata`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `keahlian`
--
ALTER TABLE `keahlian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `pendidikan`
--
ALTER TABLE `pendidikan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `pengalaman`
--
ALTER TABLE `pengalaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `portofolio`
--
ALTER TABLE `portofolio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `keahlian`
--
ALTER TABLE `keahlian`
  ADD CONSTRAINT `keahlian_ibfk_1` FOREIGN KEY (`biodata_id`) REFERENCES `biodata` (`id`);

--
-- Constraints for table `pendidikan`
--
ALTER TABLE `pendidikan`
  ADD CONSTRAINT `pendidikan_ibfk_1` FOREIGN KEY (`biodata_id`) REFERENCES `biodata` (`id`);

--
-- Constraints for table `pengalaman`
--
ALTER TABLE `pengalaman`
  ADD CONSTRAINT `pengalaman_ibfk_1` FOREIGN KEY (`biodata_id`) REFERENCES `biodata` (`id`);

--
-- Constraints for table `portofolio`
--
ALTER TABLE `portofolio`
  ADD CONSTRAINT `portofolio_ibfk_1` FOREIGN KEY (`biodata_id`) REFERENCES `biodata` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
