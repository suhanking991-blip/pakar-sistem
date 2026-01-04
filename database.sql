-- Database Name: db_sistempakar_kulit

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
-- Default password is 'admin' (hashed)
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- --------------------------------------------------------

--
-- Table structure for table `penyakit`
--

CREATE TABLE `penyakit` (
  `id` int(11) NOT NULL,
  `kode_penyakit` varchar(10) NOT NULL,
  `nama_penyakit` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `solusi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `penyakit`
--

INSERT INTO `penyakit` (`id`, `kode_penyakit`, `nama_penyakit`, `deskripsi`, `solusi`, `gambar`) VALUES
(1, 'P01', 'Jerawat (Acne Vulgaris)', 'Kondisi kulit yang terjadi ketika folikel rambut tersumbat oleh minyak dan sel kulit mati.', 'Rutin membersihkan wajah, gunakan obat jerawat yang mengandung benzoil peroksida atau asam salisilat.', 'acne.jpg'),
(2, 'P02', 'Eksim (Dermatitis Atopik)', 'Kondisi yang membuat kulit merah dan gatal.', 'Gunakan pelembab secara rutin, hindari pemicu iritasi, gunakan krim kortikosteroid sesuai anjuran dokter.', 'eksim.jpg'),
(3, 'P03', 'Rosacea', 'Kondisi kulit umum yang menyebabkan kemerahan dan pembuluh darah terlihat di wajah.', 'Hindari pemicu seperti makanan pedas, gunakan tabir surya, dan obat resep dokter.', 'rosacea.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `gejala`
--

CREATE TABLE `gejala` (
  `id` int(11) NOT NULL,
  `kode_gejala` varchar(10) NOT NULL,
  `nama_gejala` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `gejala`
--

INSERT INTO `gejala` (`id`, `kode_gejala`, `nama_gejala`) VALUES
(1, 'G01', 'Benjolan kemerahan pada wajah'),
(2, 'G02', 'Benjolan berisi nanah (pustula)'),
(3, 'G03', 'Kulit berminyak berlebih'),
(4, 'G04', 'Komedo hitam atau putih'),
(5, 'G05', 'Kulit kering dan pecah-pecah'),
(6, 'G06', 'Rasa gatal yang hebat terutama saat malam'),
(7, 'G07', 'Bercak merah atau kecoklatan'),
(8, 'G08', 'Kemerahan di area pipi, hidung, dagu, dahi'),
(9, 'G09', 'Pembuluh darah terlihat jelas'),
(10, 'G10', 'Sensasi terbakar atau menyengat');

-- --------------------------------------------------------

--
-- Table structure for table `aturan`
--

CREATE TABLE `aturan` (
  `id` int(11) NOT NULL,
  `id_penyakit` int(11) NOT NULL,
  `id_gejala` int(11) NOT NULL,
  `mb` double NOT NULL,
  `md` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `aturan`
--

INSERT INTO `aturan` (`id`, `id_penyakit`, `id_gejala`, `mb`, `md`) VALUES
(1, 1, 1, 0.8, 0.2),
(2, 1, 2, 0.9, 0.1),
(3, 1, 3, 0.7, 0.3),
(4, 1, 4, 0.8, 0.1),
(5, 2, 5, 0.9, 0.1),
(6, 2, 6, 0.8, 0.2),
(7, 2, 7, 0.7, 0.2),
(8, 3, 8, 0.9, 0.1),
(9, 3, 9, 0.8, 0.1),
(10, 3, 10, 0.6, 0.2);

-- --------------------------------------------------------

--
-- Table structure for table `riwayat`
--

CREATE TABLE `riwayat` (
  `id` int(11) NOT NULL,
  `nama_pengunjung` varchar(100) NOT NULL,
  `tanggal` datetime DEFAULT current_timestamp(),
  `hasil_json` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Indexes for dumped tables
--

ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

ALTER TABLE `penyakit`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_penyakit` (`kode_penyakit`);

ALTER TABLE `gejala`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_gejala` (`kode_gejala`);

ALTER TABLE `aturan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_penyakit` (`id_penyakit`),
  ADD KEY `id_gejala` (`id_gejala`);

ALTER TABLE `riwayat`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE `penyakit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `gejala`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

ALTER TABLE `aturan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

ALTER TABLE `riwayat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

ALTER TABLE `aturan`
  ADD CONSTRAINT `aturan_ibfk_1` FOREIGN KEY (`id_penyakit`) REFERENCES `penyakit` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `aturan_ibfk_2` FOREIGN KEY (`id_gejala`) REFERENCES `gejala` (`id`) ON DELETE CASCADE;

COMMIT;
