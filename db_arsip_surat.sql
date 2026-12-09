
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `disposisi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `disposisi` (
  `id_disposisi` int(11) NOT NULL AUTO_INCREMENT,
  `id_surat` int(11) NOT NULL,
  `instruksi` text NOT NULL,
  `id_user` int(11) NOT NULL,
  `tenggat` date DEFAULT NULL,
  `tanggal_disposisi` date NOT NULL,
  `status` enum('Menunggu','Diproses','Selesai') NOT NULL DEFAULT 'Menunggu',
  `hasil` text DEFAULT NULL,
  PRIMARY KEY (`id_disposisi`),
  KEY `id_surat` (`id_surat`),
  KEY `id_user` (`id_user`),
  CONSTRAINT `disposisi_ibfk_1` FOREIGN KEY (`id_surat`) REFERENCES `surat_masuk` (`id_surat`),
  CONSTRAINT `disposisi_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `disposisi` WRITE;
/*!40000 ALTER TABLE `disposisi` DISABLE KEYS */;
INSERT INTO `disposisi` VALUES (1,1,'Hadiri undangan dan siapkan bahan paparan program kerja bagian.',5,'2026-10-27','2026-10-22','Selesai','Undangan dihadiri, bahan paparan sudah disampaikan dan diterima panitia.'),(2,2,'Telaah dokumen permohonan dan siapkan draf surat jawaban.',5,'2026-11-10','2026-11-02','Diproses',NULL),(3,3,'Siapkan data arsip yang diminta untuk kegiatan pembinaan kearsipan.',5,'2026-11-25','2026-11-05','Menunggu',NULL);
/*!40000 ALTER TABLE `disposisi` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `kategori`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) NOT NULL,
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `kategori` WRITE;
/*!40000 ALTER TABLE `kategori` DISABLE KEYS */;
INSERT INTO `kategori` VALUES (1,'Surat Undangan'),(2,'Surat Permohonan'),(3,'Surat Pemberitahuan'),(4,'Surat Tugas'),(5,'Surat Rahasia');
/*!40000 ALTER TABLE `kategori` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `notifikasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notifikasi` (
  `id_notifikasi` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `pesan` text NOT NULL,
  `tautan` varchar(255) DEFAULT NULL,
  `dibaca` tinyint(1) NOT NULL DEFAULT 0,
  `waktu` datetime NOT NULL,
  PRIMARY KEY (`id_notifikasi`),
  KEY `id_user` (`id_user`),
  CONSTRAINT `notifikasi_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `notifikasi` WRITE;
/*!40000 ALTER TABLE `notifikasi` DISABLE KEYS */;
INSERT INTO `notifikasi` VALUES (1,5,'Anda mendapat disposisi baru untuk surat nomor 042/2026.','http://localhost/arsip_surat/index.php/disposisi/detail/2',1,'2026-11-02 08:40:00'),(2,5,'Anda mendapat disposisi baru untuk surat nomor 043/2026.','http://localhost/arsip_surat/index.php/disposisi/detail/3',0,'2026-11-05 13:05:00'),(3,5,'Pengingat: tindak lanjut disposisi surat 042/2026 mendekati tenggat 10 November 2026.','http://localhost/arsip_surat/index.php/monitoring',0,'2026-11-07 08:00:00'),(4,4,'Tindak lanjut disposisi surat 041/2026 telah selesai.','http://localhost/arsip_surat/index.php/monitoring',1,'2026-10-27 15:30:00'),(5,5,'PERINGATAN: tindak lanjut disposisi surat 042/2026 melewati tenggat 10 November 2026.','http://localhost/arsip_surat/index.php/monitoring',0,'2026-11-11 08:05:00');
/*!40000 ALTER TABLE `notifikasi` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `riwayat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `riwayat` (
  `id_riwayat` int(11) NOT NULL AUTO_INCREMENT,
  `id_disposisi` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `aksi` varchar(100) NOT NULL,
  `catatan` text DEFAULT NULL,
  `waktu` datetime NOT NULL,
  PRIMARY KEY (`id_riwayat`),
  KEY `id_disposisi` (`id_disposisi`),
  KEY `id_user` (`id_user`),
  CONSTRAINT `riwayat_ibfk_1` FOREIGN KEY (`id_disposisi`) REFERENCES `disposisi` (`id_disposisi`) ON DELETE CASCADE,
  CONSTRAINT `riwayat_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `riwayat` WRITE;
/*!40000 ALTER TABLE `riwayat` DISABLE KEYS */;
INSERT INTO `riwayat` VALUES (1,1,4,'Disposisi dibuat','Diteruskan kepada staf untuk ditindaklanjuti.','2026-10-22 09:14:00'),(2,1,5,'Status diubah menjadi Diproses',NULL,'2026-10-22 10:02:00'),(3,1,5,'Status diubah menjadi Selesai','Undangan dihadiri, bahan paparan sudah disampaikan.','2026-10-27 15:30:00'),(4,2,4,'Disposisi dibuat','Diteruskan kepada staf untuk ditindaklanjuti.','2026-11-02 08:40:00'),(5,2,5,'Status diubah menjadi Diproses','Dokumen sedang ditelaah.','2026-11-03 09:12:00'),(6,3,4,'Disposisi dibuat','Diteruskan kepada staf untuk ditindaklanjuti.','2026-11-05 13:05:00');
/*!40000 ALTER TABLE `riwayat` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `riwayat_surat_keluar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `riwayat_surat_keluar` (
  `id_riwayat` int(11) NOT NULL AUTO_INCREMENT,
  `id_surat_keluar` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `aksi` varchar(100) NOT NULL,
  `catatan` text DEFAULT NULL,
  `waktu` datetime NOT NULL,
  PRIMARY KEY (`id_riwayat`),
  KEY `id_surat_keluar` (`id_surat_keluar`),
  KEY `id_user` (`id_user`),
  CONSTRAINT `rsk_ibfk_1` FOREIGN KEY (`id_surat_keluar`) REFERENCES `surat_keluar` (`id_surat_keluar`) ON DELETE CASCADE,
  CONSTRAINT `rsk_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `riwayat_surat_keluar` WRITE;
/*!40000 ALTER TABLE `riwayat_surat_keluar` DISABLE KEYS */;
INSERT INTO `riwayat_surat_keluar` VALUES (1,1,1,'Surat keluar dibuat',NULL,'2026-11-02 08:15:00'),(2,1,1,'Status diubah menjadi Terkirim','Dikirim melalui pos tercatat, resi 0012345678.','2026-11-03 10:20:00'),(3,2,1,'Surat keluar dibuat',NULL,'2026-11-06 09:05:00'),(4,3,1,'Surat keluar dibuat',NULL,'2026-11-11 13:40:00'),(5,4,1,'Surat keluar dibuat',NULL,'2026-11-14 08:30:00');
/*!40000 ALTER TABLE `riwayat_surat_keluar` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `surat_keluar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `surat_keluar` (
  `id_surat_keluar` int(11) NOT NULL AUTO_INCREMENT,
  `no_surat` varchar(50) NOT NULL,
  `tanggal_keluar` date NOT NULL,
  `tujuan` varchar(100) NOT NULL,
  `perihal` mediumtext NOT NULL,
  `status` enum('Disiapkan','Siap Dikirim','Terkirim') NOT NULL DEFAULT 'Disiapkan',
  `keterangan` text DEFAULT NULL,
  `file_scan` varchar(255) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  PRIMARY KEY (`id_surat_keluar`),
  KEY `id_kategori` (`id_kategori`),
  CONSTRAINT `surat_keluar_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `surat_keluar` WRITE;
/*!40000 ALTER TABLE `surat_keluar` DISABLE KEYS */;
INSERT INTO `surat_keluar` VALUES (1,'120/2026','2026-11-02','Dinas Pendidikan Kota Contoh','Jawaban Undangan Musyawarah Perencanaan Pembangunan','Terkirim','Dikirim melalui pos tercatat, nomor resi 0012345678.','224350a22f4a6ae6f47379e1985376fa.pdf',3),(2,'121/2026','2026-11-06','PT Media Indonusa','Jawaban Permohonan Kerja Sama Pengelolaan Arsip Digital','Siap Dikirim','Menunggu tanda tangan pimpinan sebelum dikirim.','7c6f032fe07153bbcbbace0d8e404f59.pdf',3),(3,'122/2026','2026-11-11','Inspektorat Daerah','Penyampaian Data Dukung Pemeriksaan Reguler','Disiapkan','Data dukung sedang direkap oleh bagian umum.','665ec06d5dba2aae7da7c9b75bec2db8.pdf',2),(4,'123/2026','2026-11-14','Seluruh Bagian','Nota Dinas Evaluasi Kinerja Bulan Oktober','Disiapkan','Draf nota dinas sudah disusun, menunggu penomoran.','1c32b2a973d03ef66fe73483d41de553.pdf',3);
/*!40000 ALTER TABLE `surat_keluar` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `surat_masuk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `surat_masuk` (
  `id_surat` int(11) NOT NULL AUTO_INCREMENT,
  `no_surat` varchar(50) NOT NULL,
  `tanggal_surat` date DEFAULT NULL,
  `tanggal_terima` date NOT NULL,
  `pengirim` varchar(100) NOT NULL,
  `perihal` text NOT NULL,
  `status` enum('Baru','Diproses','Selesai') NOT NULL DEFAULT 'Baru',
  `ringkasan` text DEFAULT NULL,
  `file_scan` varchar(255) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  PRIMARY KEY (`id_surat`),
  KEY `id_kategori` (`id_kategori`),
  CONSTRAINT `surat_masuk_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `surat_masuk` WRITE;
/*!40000 ALTER TABLE `surat_masuk` DISABLE KEYS */;
INSERT INTO `surat_masuk` VALUES (1,'041/2026','2026-10-20','2026-10-21','Kecamatan Sukamaju','Undangan Musyawarah Perencanaan Pembangunan Kecamatan','Selesai','Undangan menghadiri musrenbang tingkat kecamatan pada 28 Oktober 2026 pukul 09.00 di Aula Kantor Kecamatan Sukamaju.','a4675cb96ac1b19cf2cca6ac18cfd480.pdf',1),(2,'042/2026','2026-10-27','2026-10-28','PT Media Indonusa','Permohonan Kerja Sama Pengelolaan Arsip Digital','Diproses','Permohonan kerja sama pengelolaan arsip digital, disertai lampiran profil perusahaan dan daftar pekerjaan yang pernah ditangani.','4de9d64165ff95c3b5f922e2d6a6a1c8.pdf',2),(3,'043/2026','2026-11-03','2026-11-04','Dinas Kearsipan Provinsi','Pemberitahuan Jadwal Pembinaan Kearsipan','Diproses','Pemberitahuan pembinaan kearsipan bulan November sampai Desember 2026; instansi diminta menyiapkan arsip aktif dan inaktif.','17713f72f76db6c9799c2cb3e55e7066.pdf',3),(4,'044/2026','2026-11-05','2026-11-06','Badan Kepegawaian Daerah','Permohonan Data Dukung Kepegawaian','Baru','Permintaan rekapitulasi pegawai dan riwayat jabatan untuk laporan kepegawaian semester ini, batas waktu 20 November 2026.','c0d2e7b002be91b013822ea302339201.pdf',2),(5,'045/2026','2026-11-09','2026-11-10','Inspektorat Daerah','Surat Tugas Pemeriksaan Reguler','Baru','Pemeriksaan reguler selama tiga hari kerja mulai 24 November 2026; dokumen pendukung diminta disiapkan sebelum pemeriksaan.','37fb7968379cef1a02266e498f9c886e.pdf',4),(6,'046/2026','2026-11-12','2026-11-13','Sekretariat Daerah','Evaluasi Kinerja Triwulan III','Baru','Permintaan laporan capaian kegiatan dan kendala periode Juli sampai September 2026, disampaikan paling lambat 25 November 2026.','279aa7236c0dc63a31986e3d52a154c8.pdf',5);
/*!40000 ALTER TABLE `surat_masuk` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Pimpinan','Admin','Staf') NOT NULL,
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin','$2y$10$Cv2x9hywSkokTpgiuY6QTOeSH7y1MceiH/7fq2GZ7GvzNw8CeuhGG','Admin'),(4,'pimpinan','$2y$10$q2mikb1V/bwCrA1gnc.FAuHuKIBnClI5YOGC601LBHtE8HgcVAuxC','Pimpinan'),(5,'staff','$2y$10$QP9Qimikhns6ApSgTIvXleOQzsisTbn7j77iwwuJx0PKF3xTpZyeG','Staf');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

