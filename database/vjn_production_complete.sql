-- ============================================================================
-- Vision Jeunesse Nouvelle - Production Database Dump
-- Generated: 2026-10-16 15:58:13
-- Compatibility: MySQL 5.7+ / MariaDB 10.3+ / MySQL 8.0+
-- ============================================================================

SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';
SET time_zone = '+00:00';

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- ----------------------------------------------------------------------------
-- Table structure for table `activity_logs`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `activity_logs`;
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` varchar(36) DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `entity_type` varchar(100) DEFAULT NULL,
  `entity` varchar(100) DEFAULT NULL,
  `entity_id` int(10) unsigned DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_action` (`action`),
  KEY `idx_entity` (`entity`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_entity_type` (`entity_type`),
  CONSTRAINT `fk_activity_logs_profile` FOREIGN KEY (`user_id`) REFERENCES `profiles` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=183 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `activity_logs` (175 rows)
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `entity_type`, `entity`, `entity_id`, `description`, `ip_address`, `created_at`) VALUES
(7, NULL, 'login_failed', 'auth', NULL, NULL, 'Failed login attempt: admin@vjn.org', '::1', '2026-08-26 18:42:02'),
(8, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-26 18:42:02'),
(9, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-26 19:57:13'),
(10, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-26 19:57:35'),
(11, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-26 19:58:25'),
(12, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-26 20:02:37'),
(13, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-26 20:04:16'),
(14, NULL, 'contact_message', 'contact', NULL, 2, 'New contact message from Jean Baptiste (general)', '::1', '2026-08-28 08:45:59'),
(15, NULL, 'contact_message', 'contact', NULL, 3, 'New contact message from Marie Claire (partnership)', '::1', '2026-08-28 08:53:19'),
(16, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-28 09:00:05'),
(17, NULL, 'contact_message', 'contact', NULL, 4, 'New contact message from Alice Uwase (feedback)', '::1', '2026-08-28 09:01:55'),
(18, NULL, 'login_failed', 'auth', NULL, NULL, 'Failed login attempt: admin@vjn.org.rw', '::1', '2026-08-28 10:08:16'),
(19, NULL, 'login_failed', 'auth', NULL, NULL, 'Failed login attempt: admin@vjn.rw', '::1', '2026-08-28 10:08:30'),
(20, NULL, 'login_failed', 'auth', NULL, NULL, 'Failed login attempt: admin@vjn.org.rw', '::1', '2026-08-28 10:08:42'),
(21, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-28 10:10:01'),
(22, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-28 10:52:15'),
(23, 'admin-001', 'create', 'department', NULL, 11, 'Created department: QA Test Department', '::1', '2026-08-28 10:52:45'),
(24, 'admin-001', 'delete', 'department', NULL, 11, 'Deleted department #11', '::1', '2026-08-28 10:52:45'),
(25, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-28 11:00:25'),
(26, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-28 11:07:10'),
(27, 'admin-001', 'create', 'staff', NULL, 53, 'Created staff record: Jane QATester', '::1', '2026-08-28 11:07:11'),
(28, 'admin-001', 'update', 'staff', NULL, 53, 'Updated staff record: Jane QATester', '::1', '2026-08-28 11:08:19'),
(29, 'admin-001', 'update', 'staff', NULL, 53, 'Updated staff record: Jane QATester', '::1', '2026-08-28 11:10:11'),
(30, 'admin-001', 'logout', NULL, NULL, NULL, 'User logged out', '::1', '2026-08-28 11:37:16'),
(31, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-28 11:39:37'),
(32, 'admin-001', 'create', 'staff', NULL, 54, 'Created staff record: Lifecycle Test', '::1', '2026-08-28 11:41:49'),
(33, 'admin-001', 'delete', 'staff', NULL, NULL, 'Deleted staff #54', '::1', '2026-08-28 11:41:50'),
(34, 'admin-001', 'logout', NULL, NULL, NULL, 'User logged out', '::1', '2026-08-28 11:46:29'),
(35, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-28 11:46:52'),
(36, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-28 11:48:59'),
(37, 'admin-001', 'update', 'staff', NULL, 14, 'Updated staff record: Abdoulah UWIMANA', '::1', '2026-08-28 11:51:14'),
(38, NULL, 'create', 'backup', NULL, NULL, 'Created database backup: vjn_backup_2026-08-28_121050_dc997f97.sql (242.83 KB)', NULL, '2026-08-28 12:10:50'),
(39, NULL, 'clear', 'cache', NULL, NULL, 'System and application cache cleared', NULL, '2026-08-28 12:10:50'),
(40, NULL, 'delete', 'backup', NULL, NULL, 'Deleted database backup: vjn_backup_2026-08-28_121050_dc997f97.sql', NULL, '2026-08-28 12:11:14'),
(41, 'admin-001', 'logout', NULL, NULL, NULL, 'User logged out', '::1', '2026-08-28 12:31:39'),
(42, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-28 12:31:55'),
(43, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-28 12:38:35'),
(44, 'admin-001', 'logout', NULL, NULL, NULL, 'User logged out', '::1', '2026-08-28 13:02:07'),
(45, 'admin-001', 'logout', NULL, NULL, NULL, 'User logged out', '::1', '2026-08-28 13:11:54'),
(46, NULL, 'login_failed', 'auth', NULL, NULL, 'Failed login attempt: admin@vjn.org', '::1', '2026-08-28 13:52:26'),
(47, NULL, 'login_failed', 'auth', NULL, NULL, 'Failed login attempt: admin@vjn.org', '::1', '2026-08-28 13:52:52'),
(48, NULL, 'login_failed', 'auth', NULL, NULL, 'Failed login attempt: admin@vjn.org', '::1', '2026-08-28 13:58:40'),
(49, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-28 13:58:58'),
(50, 'admin-001', 'logout', NULL, NULL, NULL, 'User logged out', '::1', '2026-08-28 14:31:48'),
(51, NULL, 'import', 'x_social_posts', NULL, NULL, 'Manually imported X post #1892837482910001 (@visionjeunesse2)', NULL, '2026-08-28 14:49:41'),
(52, NULL, 'import', 'x_social_posts', NULL, NULL, 'Manually imported X post #1892837482910002 (@visionjeunesse2)', NULL, '2026-08-28 14:49:41'),
(53, NULL, 'create', 'news', NULL, NULL, 'Created news draft #17 from X post #1892837482910001', NULL, '2026-08-28 14:49:41'),
(54, NULL, 'import', 'x_social_posts', NULL, NULL, 'Manually imported X post #1892837482910003 (@visionjeunesse2)', NULL, '2026-08-28 14:49:48'),
(55, NULL, 'import', 'x_social_posts', NULL, NULL, 'Manually imported X post #1892837482910004 (@visionjeunesse2)', NULL, '2026-08-28 14:49:48'),
(56, NULL, 'import', 'x_social_posts', NULL, NULL, 'Manually imported X post #1892837482910005 (@visionjeunesse2)', NULL, '2026-08-28 14:49:48'),
(57, NULL, 'login_failed', 'auth', NULL, NULL, 'Failed login attempt: admin@vjn.org', '::1', '2026-08-28 14:50:14'),
(58, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-28 14:51:08'),
(59, 'admin-001', 'create', 'news', NULL, NULL, 'Created news draft #18 from X post #1892837482910003', '::1', '2026-08-28 15:04:08'),
(60, 'admin-001', 'update', 'settings', NULL, NULL, 'Updated Social settings', '::1', '2026-08-28 15:18:19'),
(61, 'admin-001', 'update', 'social_links', NULL, NULL, 'Updated social media channels and X discovery configuration', '::1', '2026-08-28 15:18:19'),
(62, 'admin-001', 'logout', NULL, NULL, NULL, 'User logged out', '::1', '2026-08-28 15:32:54'),
(63, NULL, 'login_failed', 'auth', NULL, NULL, 'Failed login attempt: admin@vjn.org', '::1', '2026-08-28 15:32:58'),
(64, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-28 15:33:11'),
(65, NULL, 'upload', 'media', NULL, NULL, 'Uploaded media asset #249 (unit_test_banner.png)', NULL, '2026-08-28 15:37:38'),
(66, NULL, 'upload', 'media', NULL, NULL, 'Uploaded media asset #250 (clean_icon.svg)', NULL, '2026-08-28 15:38:25'),
(67, NULL, 'upload', 'media', NULL, NULL, 'Uploaded media asset #251 (unit_test_banner_1787924359.png)', NULL, '2026-08-28 15:39:19'),
(68, NULL, 'upload', 'media', NULL, NULL, 'Uploaded media asset #252 (clean_icon_1787924359.svg)', NULL, '2026-08-28 15:39:19'),
(69, NULL, 'permanent_delete', 'media', NULL, NULL, 'Permanently deleted media asset #252 (clean_icon_1787924359.svg)', NULL, '2026-08-28 15:39:19'),
(70, NULL, 'delete', 'media', NULL, NULL, 'Moved media asset #251 to Trash', NULL, '2026-08-28 15:39:19'),
(71, NULL, 'restore', 'media', NULL, NULL, 'Restored media asset #251 from Trash', NULL, '2026-08-28 15:39:19'),
(72, NULL, 'permanent_delete', 'media', NULL, NULL, 'Permanently deleted media asset #251 (unit_test_banner_1787924359.png)', NULL, '2026-08-28 15:39:19'),
(73, NULL, 'upload', 'media', NULL, NULL, 'Uploaded media asset #253 (unit_test_banner_1787924379.png)', NULL, '2026-08-28 15:39:39'),
(74, NULL, 'upload', 'media', NULL, NULL, 'Uploaded media asset #254 (clean_icon_1787924379.svg)', NULL, '2026-08-28 15:39:39'),
(75, NULL, 'permanent_delete', 'media', NULL, NULL, 'Permanently deleted media asset #254 (clean_icon_1787924379.svg)', NULL, '2026-08-28 15:39:39'),
(76, NULL, 'delete', 'media', NULL, NULL, 'Moved media asset #253 to Trash', NULL, '2026-08-28 15:39:39'),
(77, NULL, 'restore', 'media', NULL, NULL, 'Restored media asset #253 from Trash', NULL, '2026-08-28 15:39:39'),
(78, NULL, 'permanent_delete', 'media', NULL, NULL, 'Permanently deleted media asset #253 (unit_test_banner_1787924379.png)', NULL, '2026-08-28 15:39:39'),
(79, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-28 15:49:19'),
(80, 'admin-001', 'logout', NULL, NULL, NULL, 'User logged out', '::1', '2026-08-28 16:20:10'),
(81, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-28 16:22:10'),
(82, 'admin-001', 'update', 'settings', NULL, NULL, 'Updated Branding settings', '::1', '2026-08-28 16:35:14'),
(83, 'admin-001', 'update', 'settings', NULL, NULL, 'Updated Contact settings', '::1', '2026-08-28 16:36:14'),
(84, 'admin-001', 'update', 'settings', NULL, NULL, 'Updated Email settings', '::1', '2026-08-28 16:37:55'),
(85, 'admin-001', 'update', 'settings', NULL, NULL, 'Updated Content settings', '::1', '2026-08-28 16:38:47'),
(86, 'admin-001', 'create', 'backup', NULL, NULL, 'Created database backup: vjn_backup_2026-08-28_163932_8162cf5f.sql (509.5 KB)', '::1', '2026-08-28 16:39:32'),
(87, 'admin-001', 'download', 'backup', NULL, NULL, 'Downloaded database backup: vjn_backup_2026-08-28_163932_8162cf5f.sql', '::1', '2026-08-28 16:39:44'),
(88, 'admin-001', 'update', 'settings', NULL, NULL, 'Updated Maintenance settings', '::1', '2026-08-28 16:40:22'),
(89, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-28 16:41:39'),
(90, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-28 20:08:24'),
(91, '9e3f5767-ce98-47a1-8533-32fe73625c67', 'login', 'auth', NULL, NULL, 'User logged in: editor@vjn.org', '::1', '2026-08-28 20:16:33'),
(92, 'admin-001', 'logout', NULL, NULL, NULL, 'User logged out', '::1', '2026-08-28 20:19:00'),
(93, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-28 20:19:03'),
(94, 'admin-001', 'logout', NULL, NULL, NULL, 'User logged out', '::1', '2026-08-28 20:21:33'),
(95, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-28 20:23:23'),
(96, 'admin-001', 'update', 'settings', NULL, NULL, 'Updated Maintenance settings', '::1', '2026-08-28 20:23:29'),
(97, 'admin-001', 'logout', NULL, NULL, NULL, 'User logged out', '::1', '2026-08-28 21:43:02'),
(98, NULL, 'create', 'gallery', NULL, NULL, 'Created gallery album #10 (Test Automated Verification Album 1788000040)', NULL, '2026-08-29 12:40:40'),
(99, NULL, 'update', 'gallery', NULL, NULL, 'Set cover photo for album #10 to media #1', NULL, '2026-08-29 12:40:40'),
(100, NULL, 'update', 'gallery', NULL, NULL, 'Added 3 photos to album #10', NULL, '2026-08-29 12:40:40'),
(101, NULL, 'update', 'gallery', NULL, NULL, 'Set cover photo for album #10 to media #2', NULL, '2026-08-29 12:40:40'),
(102, NULL, 'update', 'gallery', NULL, NULL, 'Removed photo #3 from album #10', NULL, '2026-08-29 12:40:40'),
(103, NULL, 'delete', 'gallery', NULL, NULL, 'Deleted gallery album #10 (Test Automated Verification Album 1788000040)', NULL, '2026-08-29 12:40:40'),
(104, NULL, 'create', 'gallery', NULL, NULL, 'Created gallery album #11 (Test Automated Verification Album 1788000072)', NULL, '2026-08-29 12:41:12'),
(105, NULL, 'update', 'gallery', NULL, NULL, 'Set cover photo for album #11 to media #1', NULL, '2026-08-29 12:41:12'),
(106, NULL, 'update', 'gallery', NULL, NULL, 'Added 3 photos to album #11', NULL, '2026-08-29 12:41:12');
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `entity_type`, `entity`, `entity_id`, `description`, `ip_address`, `created_at`) VALUES
(107, NULL, 'update', 'gallery', NULL, NULL, 'Set cover photo for album #11 to media #2', NULL, '2026-08-29 12:41:12'),
(108, NULL, 'update', 'gallery', NULL, NULL, 'Removed photo #3 from album #11', NULL, '2026-08-29 12:41:12'),
(109, NULL, 'delete', 'gallery', NULL, NULL, 'Deleted gallery album #11 (Test Automated Verification Album 1788000072)', NULL, '2026-08-29 12:41:12'),
(110, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-29 13:05:54'),
(111, NULL, 'login_failed', 'auth', NULL, NULL, 'Failed login attempt: admin@vjn.org', '::1', '2026-08-29 13:21:03'),
(112, NULL, 'login_failed', 'auth', NULL, NULL, 'Failed login attempt: admin@example.com', '::1', '2026-08-29 13:24:47'),
(113, NULL, 'login_failed', 'auth', NULL, NULL, 'Failed login attempt: visionjeunesse2050@gmail.com', '::1', '2026-08-29 13:31:10'),
(114, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-29 13:31:28'),
(115, 'admin-001', 'logout', NULL, NULL, NULL, 'User logged out', '::1', '2026-08-29 13:51:25'),
(116, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-29 13:52:56'),
(117, 'admin-001', 'upload', 'media', NULL, NULL, 'Uploaded media asset #255 (mceclip1.jpg)', '::1', '2026-08-29 14:01:40'),
(118, 'admin-001', 'upload', 'media', NULL, NULL, 'Uploaded media asset #256 (DSC03825.JPG)', '::1', '2026-08-29 14:03:00'),
(119, 'admin-001', 'logout', NULL, NULL, NULL, 'User logged out', '::1', '2026-08-29 14:29:44'),
(120, 'admin-001', 'logout', NULL, NULL, NULL, 'User logged out', '::1', '2026-08-29 14:29:44'),
(121, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-29 14:46:58'),
(122, 'admin-001', 'logout', NULL, NULL, NULL, 'User logged out', '::1', '2026-08-29 18:53:40'),
(123, 'admin-001', 'logout', NULL, NULL, NULL, 'User logged out', '::1', '2026-08-29 19:03:16'),
(124, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-08-29 19:49:47'),
(125, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-09-02 14:01:05'),
(126, NULL, 'volunteer_application', 'volunteer', NULL, NULL, 'New volunteer application from Aline Mukamana (aline.muka@example.com)', '::1', '2026-09-02 15:34:48'),
(127, 'admin-001', 'logout', NULL, NULL, NULL, 'User logged out', '::1', '2026-09-02 16:20:29'),
(128, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-09-27 11:42:11'),
(129, 'admin-001', 'upload', 'media', NULL, NULL, 'Uploaded media asset #257 (1O0A9895.JPG)', '::1', '2026-09-27 11:56:12'),
(130, 'admin-001', 'create', 'hero_slide', NULL, 6, 'Created hero slide: Youth equiped with skills to make clothes', '::1', '2026-09-27 11:59:02'),
(131, 'admin-001', 'update', 'hero_slide', NULL, 6, 'Hero slide #6 set to published', '::1', '2026-09-27 12:00:31'),
(132, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-09-27 13:03:29'),
(133, 'admin-001', 'update', 'page', NULL, 2, 'Updated section \'cta\' on page #2', '::1', '2026-09-27 13:04:04'),
(134, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-09-27 13:10:39'),
(135, 'admin-001', 'update', 'page', NULL, 2, 'Updated section \'cta\' on page #2', '::1', '2026-09-27 13:10:39'),
(136, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-09-27 13:11:37'),
(137, 'admin-001', 'update', 'page', NULL, 2, 'Updated section \'introduction\' on page #2', '::1', '2026-09-27 13:11:37'),
(138, 'admin-001', 'update', 'page', NULL, 2, 'Published page #2', '::1', '2026-09-27 13:11:37'),
(139, 'admin-001', 'update', 'page', NULL, 2, 'Updated section \'values\' on page #2', '::1', '2026-09-27 13:11:37'),
(140, 'admin-001', 'update', 'page', NULL, 2, 'Restored page #2 to revision v1', '::1', '2026-09-27 13:11:37'),
(141, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-09-27 13:16:23'),
(142, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-09-27 13:27:12'),
(143, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-09-27 13:29:10'),
(144, 'admin-001', 'logout', NULL, NULL, NULL, 'User logged out', '::1', '2026-09-27 13:41:26'),
(145, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-09-27 13:41:35'),
(146, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-09-27 14:15:28'),
(147, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-09-27 14:17:19'),
(148, 'admin-001', 'update', 'page', NULL, 8, 'Updated section \'stats\' on page #8', '::1', '2026-09-27 14:17:19'),
(149, 'admin-001', 'logout', NULL, NULL, NULL, 'User logged out', '::1', '2026-09-27 14:45:53'),
(150, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-09-27 15:03:40'),
(151, 'admin-001', 'create', 'menu_item', NULL, 25, 'Added navigation item: TEST VTC', '::1', '2026-09-27 15:03:41'),
(152, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-09-27 15:04:15'),
(153, 'admin-001', 'create', 'menu_item', NULL, 26, 'Added navigation item: ZTEST Item', '::1', '2026-09-27 15:04:15'),
(154, 'admin-001', 'update', 'menu_item', NULL, 26, 'Updated navigation item: ZTEST Renamed', '::1', '2026-09-27 15:04:15'),
(155, 'admin-001', 'delete', 'menu_item', NULL, 26, 'Deleted navigation item: ZTEST Renamed', '::1', '2026-09-27 15:04:16'),
(156, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-09-27 15:10:04'),
(157, 'admin-001', 'create', 'page', NULL, 12, 'Created page: Our Test Custom Page', '::1', '2026-09-27 15:10:04'),
(158, 'admin-001', 'create', 'page', NULL, 12, 'Added section to page #12', '::1', '2026-09-27 15:10:04'),
(159, 'admin-001', 'create', 'page', NULL, 12, 'Added section to page #12', '::1', '2026-09-27 15:10:05'),
(160, 'admin-001', 'create', 'page', NULL, 12, 'Added section to page #12', '::1', '2026-09-27 15:10:05'),
(161, 'admin-001', 'create', 'page', NULL, 12, 'Added section to page #12', '::1', '2026-09-27 15:10:05'),
(162, 'admin-001', 'create', 'page', NULL, 12, 'Added section to page #12', '::1', '2026-09-27 15:10:05'),
(163, 'admin-001', 'create', 'page', NULL, 12, 'Added section to page #12', '::1', '2026-09-27 15:10:05'),
(164, 'admin-001', 'update', 'page', NULL, 12, 'Updated section \'test-hero-fb298\' on page #12', '::1', '2026-09-27 15:10:05'),
(165, 'admin-001', 'update', 'page', NULL, 12, 'Updated section \'test-text-9274e\' on page #12', '::1', '2026-09-27 15:10:05'),
(166, 'admin-001', 'update', 'page', NULL, 12, 'Updated section \'test-stats-9856b\' on page #12', '::1', '2026-09-27 15:10:05'),
(167, 'admin-001', 'update', 'page', NULL, 12, 'Updated section \'test-text-image-f2757\' on page #12', '::1', '2026-09-27 15:10:06'),
(168, 'admin-001', 'update', 'page', NULL, 12, 'Updated section \'test-cta-98ef8\' on page #12', '::1', '2026-09-27 15:10:06'),
(169, 'admin-001', 'update', 'page', NULL, 12, 'Updated section \'test-quote-c509a\' on page #12', '::1', '2026-09-27 15:10:06'),
(170, 'admin-001', 'update', 'page', NULL, 12, 'Published page #12', '::1', '2026-09-27 15:10:06'),
(171, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-09-27 15:33:26'),
(172, 'admin-001', 'create', 'page', NULL, 13, 'Created page: Draft Preview Test Page', '::1', '2026-09-27 15:33:26'),
(173, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-09-27 18:43:25'),
(174, 'admin-001', 'login', 'auth', NULL, NULL, 'User logged in: admin@vjn.org', '::1', '2026-09-27 18:46:20'),
(175, NULL, 'create', 'page', NULL, 15, 'Duplicated page #14 to new page #15 (Test Automated Page 1790528344 Copy)', NULL, '2026-09-27 18:59:04'),
(176, NULL, 'create', 'page', NULL, 17, 'Duplicated page #16 to new page #17 (Test Automated Page 1790528463 Copy)', NULL, '2026-09-27 19:01:03'),
(177, NULL, 'create', 'page', NULL, 19, 'Duplicated page #18 to new page #19 (Test Automated Page 1790528501 Copy)', NULL, '2026-09-27 19:01:41'),
(178, NULL, 'create', 'page', NULL, 21, 'Duplicated page #20 to new page #21 (Test Automated Page 1790528551 Copy)', NULL, '2026-09-27 19:02:31'),
(179, NULL, 'create', 'page', NULL, 23, 'Duplicated page #22 to new page #23 (Test Automated Page 1790528569 Copy)', NULL, '2026-09-27 19:02:49'),
(181, 'admin-001', 'update', 'page', NULL, 2, 'Updated section \'hero\' on page #2', NULL, '2026-09-27 19:13:31'),
(182, NULL, 'create', 'page', NULL, 25, 'Duplicated page #24 to new page #25 (Test Automated Page 1790529215 Copy)', NULL, '2026-09-27 19:13:35');

-- ----------------------------------------------------------------------------
-- Table structure for table `blogs`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `blogs`;
CREATE TABLE IF NOT EXISTS `blogs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(500) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext NOT NULL,
  `excerpt` text DEFAULT NULL,
  `image_url` varchar(500) DEFAULT NULL,
  `author` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `tags` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`tags`)),
  `status` enum('draft','scheduled','published','archived') NOT NULL DEFAULT 'draft',
  `language` varchar(5) NOT NULL DEFAULT 'en',
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_description` text DEFAULT NULL,
  `meta_keywords` varchar(500) DEFAULT NULL,
  `publish_date` timestamp NULL DEFAULT NULL,
  `view_count` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_slug` (`slug`),
  KEY `idx_status` (`status`),
  KEY `idx_category` (`category`),
  KEY `idx_publish_date` (`publish_date`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `blogs` (2 rows)
INSERT INTO `blogs` (`id`, `title`, `subtitle`, `slug`, `content`, `excerpt`, `image_url`, `author`, `category`, `tags`, `status`, `language`, `seo_title`, `seo_description`, `meta_keywords`, `publish_date`, `view_count`, `created_at`, `updated_at`) VALUES
(1, 'Breaking Barriers: 100 Scholarships Awarded', 'VJN announces scholarship awards', 'breaking-barriers-100-scholarships', 'Vision Jeunesse Nouvelle is thrilled to announce the award of 100 scholarships...', 'VJN announces the award of 100 scholarships to deserving students across Rwanda.', '/assets/images/news-1.jpg', 'John Doe', 'Education', '[\"education\",\"scholarships\",\"youth\"]', 'published', 'en', NULL, NULL, NULL, '2026-02-15 00:00:00', 0, '2026-08-25 15:24:29', '2026-08-25 15:24:29'),
(2, 'Youth Entrepreneurship Program Launches in Gisenyi', 'New initiative to support young entrepreneurs', 'youth-entrepreneurship-gisenyi', 'VJN launches an exciting new entrepreneurship program in Gisenyi...', 'A new initiative to support young entrepreneurs with training and startup capital.', '/assets/images/news-2.jpg', 'Jane Smith', 'Economic', '[\"entrepreneurship\",\"economic\",\"youth\"]', 'published', 'en', NULL, NULL, NULL, '2026-02-10 00:00:00', 0, '2026-08-25 15:24:29', '2026-08-25 15:24:29');

-- ----------------------------------------------------------------------------
-- Table structure for table `contact_messages`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` longtext NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `status` enum('new','read','replied','archived') DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_email` (`email`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table structure for table `contact_submissions`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `contact_submissions`;
CREATE TABLE IF NOT EXISTS `contact_submissions` (
  `id` varchar(36) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` longtext NOT NULL,
  `status` enum('new','read','responded') NOT NULL DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_email` (`email`),
  KEY `idx_status` (`status`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table structure for table `courses`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `courses`;
CREATE TABLE IF NOT EXISTS `courses` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` longtext DEFAULT NULL,
  `duration_months` int(11) DEFAULT NULL,
  `capacity` int(11) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `display_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `courses` (4 rows)
INSERT INTO `courses` (`id`, `name`, `slug`, `description`, `duration_months`, `capacity`, `is_active`, `display_order`, `created_at`, `updated_at`) VALUES
(1, 'Automobile Mechanics', 'automobile-mechanics', NULL, 6, 20, 1, 0, '2026-08-22 23:52:55', '2026-08-22 23:52:55'),
(2, 'Welding', 'welding', NULL, 6, 15, 1, 0, '2026-08-22 23:52:55', '2026-08-22 23:52:55'),
(3, 'Hairdressing', 'hairdressing', NULL, 6, 25, 1, 0, '2026-08-22 23:52:55', '2026-08-22 23:52:55'),
(4, 'Tailoring', 'tailoring', NULL, 6, 25, 1, 0, '2026-08-22 23:52:55', '2026-08-22 23:52:55');

-- ----------------------------------------------------------------------------
-- Table structure for table `departments`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `departments`;
CREATE TABLE IF NOT EXISTS `departments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `slug` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `head_staff_id` int(11) DEFAULT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `status` enum('active','archived') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_status` (`status`),
  KEY `fk_department_head` (`head_staff_id`),
  CONSTRAINT `fk_department_head` FOREIGN KEY (`head_staff_id`) REFERENCES `staff` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `departments` (10 rows)
INSERT INTO `departments` (`id`, `name`, `slug`, `description`, `head_staff_id`, `display_order`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Administration', 'administration', NULL, NULL, 10, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(2, 'Communication and Visibility Officer', 'communication-and-visibility-officer', NULL, NULL, 20, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(3, 'Economic Empowerment', 'economic-empowerment', NULL, NULL, 30, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(4, 'Education', 'education', NULL, NULL, 40, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(5, 'Finance and Administration Assistant', 'finance-and-administration-assistant', NULL, NULL, 50, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(6, 'General service', 'general-service', NULL, NULL, 60, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(7, 'Health', 'health', NULL, NULL, 70, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(8, 'Lamennais Ltd', 'lamennais-ltd', NULL, NULL, 80, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(9, 'Peace building', 'peace-building', NULL, NULL, 90, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(10, 'Sport culture and arts', 'sport-culture-and-arts', NULL, NULL, 100, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48');

-- ----------------------------------------------------------------------------
-- Table structure for table `documents`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `documents`;
CREATE TABLE IF NOT EXISTS `documents` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_size` int(11) DEFAULT NULL,
  `file_type` varchar(50) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `is_public` tinyint(1) DEFAULT 1,
  `is_active` tinyint(1) DEFAULT 1,
  `download_count` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_category` (`category`),
  KEY `idx_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table structure for table `donations`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `donations`;
CREATE TABLE IF NOT EXISTS `donations` (
  `id` varchar(36) NOT NULL,
  `donor_name` varchar(255) NOT NULL,
  `donor_email` varchar(255) NOT NULL,
  `donor_phone` varchar(20) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'USD',
  `type` enum('one_time','monthly','annual') NOT NULL DEFAULT 'one_time',
  `designation` varchar(100) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `status` enum('pending','completed','failed','refunded') NOT NULL DEFAULT 'pending',
  `transaction_id` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `transaction_id` (`transaction_id`),
  KEY `idx_email` (`donor_email`),
  KEY `idx_status` (`status`),
  KEY `idx_transaction` (`transaction_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `donations` (5 rows)
INSERT INTO `donations` (`id`, `donor_name`, `donor_email`, `donor_phone`, `amount`, `currency`, `type`, `designation`, `payment_method`, `status`, `transaction_id`, `message`, `created_at`, `updated_at`) VALUES
('', 'Bosco NIYITEGEKA', 'niyitegek@gmail.com ', +250785726750, 150.00, 'USD', 'one_time', 'general', 'paypal', 'completed', 'PP-TXN-001', NULL, '2026-08-25 15:24:29', '2026-08-28 10:16:15'),
('20864232-8052-4915-9e79-ee6e36c5e239', 'Marie Jeanne', 'mjeanne@gmail.com', '0788998877', 65000.00, 'RWF', 'monthly', 'education', 'mtn_momo', 'failed', 'VJN-20260825-MOMO-5EAC29', '', '2026-08-25 20:42:07', '2026-08-28 20:20:35'),
('264b4e31-4965-4237-9652-219219b847f8', 'Alice Umutoni', 'alice@gmail.com', '0788123456', 25000.00, 'RWF', 'one_time', 'health', 'mtn_momo', 'pending', 'VJN-20260825-MOMO-1C1911', '', '2026-08-25 20:38:50', '2026-08-25 20:38:50'),
('3b600389-b7ac-4dcb-886a-f2eb22fb4c09', 'John Smith', 'john.smith@example.com', +250784847220, 50.00, 'USD', 'one_time', 'education', 'mtn_momo', 'completed', 'MTN-TXN-001', NULL, '2026-08-25 15:25:11', '2026-08-25 15:25:11'),
('865a5282-6b3f-4758-97d7-3dbf6c2a856c', 'John Doe', 'john@example.com', '', 100.00, 'USD', 'one_time', 'education', 'paypal', 'pending', 'VJN-20260825-PAYPAL-B83798', '', '2026-08-25 20:38:37', '2026-08-25 20:38:37');

-- ----------------------------------------------------------------------------
-- Table structure for table `events`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `events`;
CREATE TABLE IF NOT EXISTS `events` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `program_id` int(10) unsigned DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` longtext DEFAULT NULL,
  `event_date` date NOT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `venue` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `registration_info` text DEFAULT NULL,
  `status` enum('upcoming','past','cancelled') DEFAULT 'upcoming',
  `lang` char(2) DEFAULT 'en',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  UNIQUE KEY `unique_slug_lang` (`slug`,`lang`),
  KEY `program_id` (`program_id`),
  KEY `idx_event_date` (`event_date`),
  KEY `idx_status` (`status`),
  CONSTRAINT `events_ibfk_1` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `events` (4 rows)
INSERT INTO `events` (`id`, `program_id`, `title`, `slug`, `description`, `event_date`, `start_time`, `end_time`, `venue`, `location`, `featured_image`, `registration_info`, `status`, `lang`, `created_at`, `updated_at`) VALUES
(1, 1, 'VJN FC Exhibition Match', 'vjn-fc-exhibition-match', 'DEMO CONTENT — A sample sporting event. Replace with upcoming VJN events.', '2026-09-21', '15:00:00', NULL, 'VJN Sports Complex', 'Gisenyi, Rubavu', 'event-gathering.jpg', NULL, 'upcoming', 'en', '2026-08-22 23:52:55', '2026-08-25 20:21:56'),
(2, NULL, 'Youth Leadership Summit 2026', 'youth-leadership-summit-2026', 'Join 500+ youth leaders for a transformative summit...', '2026-03-15', '09:00:00', '17:00:00', 'Kigali Convention Center', 'Kigali, Rwanda', 'summit.jpg', NULL, 'upcoming', 'en', '2026-08-25 15:26:05', '2026-08-25 20:21:56'),
(3, NULL, 'Skills Training Workshop', 'skills-training-workshop', 'Learn digital marketing, coding, and business skills...', '2026-03-20', '10:00:00', '16:00:00', 'Gisenyi Training Center', 'Gisenyi, Rubavu', 'workshop.jpg', NULL, 'upcoming', 'en', '2026-08-25 15:26:05', '2026-08-25 20:21:56'),
(4, NULL, 'Annual Youth Peace Marathon 2025', 'annual-youth-peace-marathon-2025', 'Over 1,200 youth participated in our annual peace and reconciliation community run across Rubavu district.', '2025-11-10', '07:00:00', '12:00:00', 'Rubavu District Stadium', 'Rubavu, Western Province', 'health-campaign.jpg', NULL, 'past', 'en', '2026-08-25 20:21:56', '2026-08-25 20:21:56');

-- ----------------------------------------------------------------------------
-- Table structure for table `gallery_album_media`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `gallery_album_media`;
CREATE TABLE IF NOT EXISTS `gallery_album_media` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `album_id` int(10) unsigned NOT NULL,
  `media_id` int(10) unsigned NOT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `caption` text DEFAULT NULL,
  `is_cover` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_album_media` (`album_id`,`media_id`),
  KEY `idx_gam_album_order` (`album_id`,`display_order`),
  KEY `idx_gam_media` (`media_id`),
  CONSTRAINT `fk_gam_album` FOREIGN KEY (`album_id`) REFERENCES `gallery_albums` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_gam_media` FOREIGN KEY (`media_id`) REFERENCES `media` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=86 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `gallery_album_media` (76 rows)
INSERT INTO `gallery_album_media` (`id`, `album_id`, `media_id`, `display_order`, `caption`, `is_cover`, `created_at`) VALUES
(3, 4, 3, 3, NULL, 0, '2026-08-29 12:32:03'),
(4, 4, 4, 4, NULL, 0, '2026-08-29 12:32:03'),
(5, 4, 5, 5, NULL, 0, '2026-08-29 12:32:03'),
(6, 4, 6, 6, NULL, 0, '2026-08-29 12:32:03'),
(8, 4, 8, 8, NULL, 0, '2026-08-29 12:32:03'),
(9, 4, 9, 9, NULL, 0, '2026-08-29 12:32:03'),
(10, 4, 10, 10, NULL, 0, '2026-08-29 12:32:03'),
(11, 4, 11, 11, NULL, 0, '2026-08-29 12:32:03'),
(12, 4, 12, 12, NULL, 0, '2026-08-29 12:32:03'),
(13, 4, 13, 13, NULL, 0, '2026-08-29 12:32:03'),
(14, 4, 14, 14, NULL, 0, '2026-08-29 12:32:03'),
(15, 4, 15, 15, NULL, 0, '2026-08-29 12:32:03'),
(16, 4, 16, 16, NULL, 0, '2026-08-29 12:32:03'),
(17, 5, 17, 1, NULL, 1, '2026-08-29 12:32:03'),
(18, 5, 18, 2, NULL, 0, '2026-08-29 12:32:03'),
(19, 5, 19, 3, NULL, 0, '2026-08-29 12:32:03'),
(20, 5, 20, 4, NULL, 0, '2026-08-29 12:32:03'),
(21, 5, 21, 5, NULL, 0, '2026-08-29 12:32:03'),
(22, 5, 22, 6, NULL, 0, '2026-08-29 12:32:03'),
(23, 5, 23, 7, NULL, 0, '2026-08-29 12:32:03'),
(24, 5, 24, 8, NULL, 0, '2026-08-29 12:32:03'),
(25, 5, 25, 9, NULL, 0, '2026-08-29 12:32:03'),
(26, 5, 26, 10, NULL, 0, '2026-08-29 12:32:03'),
(27, 5, 27, 11, NULL, 0, '2026-08-29 12:32:03'),
(28, 5, 28, 12, NULL, 0, '2026-08-29 12:32:03'),
(29, 5, 29, 13, NULL, 0, '2026-08-29 12:32:03'),
(30, 5, 30, 14, NULL, 0, '2026-08-29 12:32:03'),
(31, 6, 31, 1, NULL, 1, '2026-08-29 12:32:03'),
(32, 6, 32, 2, NULL, 0, '2026-08-29 12:32:03'),
(33, 6, 33, 3, NULL, 0, '2026-08-29 12:32:03'),
(34, 6, 34, 4, NULL, 0, '2026-08-29 12:32:03'),
(35, 6, 35, 5, NULL, 0, '2026-08-29 12:32:03'),
(36, 6, 36, 6, NULL, 0, '2026-08-29 12:32:03'),
(37, 6, 37, 7, NULL, 0, '2026-08-29 12:32:03'),
(38, 6, 38, 8, NULL, 0, '2026-08-29 12:32:03'),
(39, 6, 39, 9, NULL, 0, '2026-08-29 12:32:03'),
(40, 6, 40, 10, NULL, 0, '2026-08-29 12:32:03'),
(41, 6, 41, 11, NULL, 0, '2026-08-29 12:32:03'),
(42, 6, 42, 12, NULL, 0, '2026-08-29 12:32:03'),
(43, 6, 43, 13, NULL, 0, '2026-08-29 12:32:03'),
(44, 6, 44, 14, NULL, 0, '2026-08-29 12:32:03'),
(45, 6, 45, 15, NULL, 0, '2026-08-29 12:32:03'),
(46, 7, 46, 1, NULL, 1, '2026-08-29 12:32:03'),
(47, 7, 47, 2, NULL, 0, '2026-08-29 12:32:03'),
(48, 7, 48, 3, NULL, 0, '2026-08-29 12:32:03'),
(49, 7, 49, 4, NULL, 0, '2026-08-29 12:32:03'),
(50, 7, 50, 5, NULL, 0, '2026-08-29 12:32:03'),
(51, 7, 51, 6, NULL, 0, '2026-08-29 12:32:03'),
(52, 7, 52, 7, NULL, 0, '2026-08-29 12:32:03'),
(53, 7, 53, 8, NULL, 0, '2026-08-29 12:32:03'),
(54, 7, 54, 9, NULL, 0, '2026-08-29 12:32:03'),
(55, 7, 55, 10, NULL, 0, '2026-08-29 12:32:03'),
(56, 7, 56, 11, NULL, 0, '2026-08-29 12:32:03'),
(57, 7, 57, 12, NULL, 0, '2026-08-29 12:32:03'),
(58, 8, 6, 1, NULL, 1, '2026-08-29 12:32:03'),
(59, 8, 7, 2, NULL, 0, '2026-08-29 12:32:03'),
(60, 8, 8, 3, NULL, 0, '2026-08-29 12:32:03'),
(61, 8, 9, 4, NULL, 0, '2026-08-29 12:32:03'),
(62, 8, 10, 5, NULL, 0, '2026-08-29 12:32:03'),
(63, 8, 11, 6, NULL, 0, '2026-08-29 12:32:03'),
(64, 8, 12, 7, NULL, 0, '2026-08-29 12:32:03'),
(65, 8, 13, 8, NULL, 0, '2026-08-29 12:32:03'),
(66, 8, 14, 9, NULL, 0, '2026-08-29 12:32:03'),
(67, 8, 15, 10, NULL, 0, '2026-08-29 12:32:03'),
(68, 8, 16, 11, NULL, 0, '2026-08-29 12:32:03'),
(69, 8, 17, 12, NULL, 0, '2026-08-29 12:32:03'),
(70, 9, 19, 1, NULL, 1, '2026-08-29 12:32:03'),
(71, 9, 20, 2, NULL, 0, '2026-08-29 12:32:03'),
(72, 9, 21, 3, NULL, 0, '2026-08-29 12:32:03'),
(73, 9, 22, 4, NULL, 0, '2026-08-29 12:32:03'),
(74, 9, 23, 5, NULL, 0, '2026-08-29 12:32:03'),
(75, 9, 24, 6, NULL, 0, '2026-08-29 12:32:03'),
(76, 9, 25, 7, NULL, 0, '2026-08-29 12:32:03'),
(77, 9, 26, 8, NULL, 0, '2026-08-29 12:32:03'),
(78, 9, 27, 9, NULL, 0, '2026-08-29 12:32:03'),
(79, 9, 28, 10, NULL, 0, '2026-08-29 12:32:03');

-- ----------------------------------------------------------------------------
-- Table structure for table `gallery_albums`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `gallery_albums`;
CREATE TABLE IF NOT EXISTS `gallery_albums` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(36) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `cover_media_id` int(10) unsigned DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `program_id` int(10) unsigned DEFAULT NULL,
  `project_id` int(10) unsigned DEFAULT NULL,
  `event_id` int(10) unsigned DEFAULT NULL,
  `album_date` date DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `photographer` varchar(255) DEFAULT NULL,
  `status` enum('draft','published','archived') NOT NULL DEFAULT 'published',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `display_order` int(11) DEFAULT 0,
  `views` int(11) NOT NULL DEFAULT 0,
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_description` text DEFAULT NULL,
  `created_by` varchar(36) DEFAULT NULL,
  `updated_by` varchar(36) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  UNIQUE KEY `uk_gal_uuid` (`uuid`),
  KEY `idx_active` (`is_active`),
  KEY `fk_gal_cover_media` (`cover_media_id`),
  KEY `fk_gal_program` (`program_id`),
  KEY `fk_gal_project` (`project_id`),
  KEY `fk_gal_event` (`event_id`),
  CONSTRAINT `fk_gal_cover_media` FOREIGN KEY (`cover_media_id`) REFERENCES `media` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_gal_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_gal_program` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_gal_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `gallery_albums` (6 rows)
INSERT INTO `gallery_albums` (`id`, `uuid`, `title`, `slug`, `description`, `cover_media_id`, `cover_image`, `category`, `program_id`, `project_id`, `event_id`, `album_date`, `location`, `photographer`, `status`, `is_featured`, `display_order`, `views`, `seo_title`, `seo_description`, `created_by`, `updated_by`, `is_active`, `created_at`, `updated_at`) VALUES
(4, 'e18140fc-ee56-41e2-af07-15c0b51c553d', 'Youth Development & Community Action 2026', 'youth-development-community-action-2026', 'A visual journey through Vision Jeunesse Nouvelle\'s community initiatives across Rubavu and Musanze districts, capturing leadership forums, youth mentorship, and collaborative fieldwork.', 8, NULL, 'Youth', 1, 1, 2, '2026-08-15', 'Rubavu & Musanze Districts, Rwanda', 'VJN Communications Team', 'published', 1, 1, 3, 'Youth Development & Community Action 2026 | Vision Jeunesse Nouvelle Photo Gallery', 'A visual journey through Vision Jeunesse Nouvelle\'s community initiatives across Rubavu and Musanze districts, capturing leadership forums, youth mentorship, and collaborative fieldwork.', NULL, NULL, 1, '2026-08-29 12:32:03', '2026-10-16 15:50:58'),
(5, 'd4304e23-964a-4695-92b6-f99719604a75', 'VJN Vocational Training Center (VTC) Practical Workshops', 'vjn-vtc-practical-workshops', 'Students at VJN VTC mastering automotive mechanics, modern culinary arts, professional tailoring, and welding with state-of-the-art tools and experienced trainers.', 17, NULL, 'Education', 2, 6, 3, '2026-07-22', 'VTC Gisenyi Campus, Rubavu', 'Jean-Pierre Habimana', 'published', 0, 2, 0, 'VJN Vocational Training Center (VTC) Practical Workshops | Vision Jeunesse Nouvelle Photo Gallery', 'Students at VJN VTC mastering automotive mechanics, modern culinary arts, professional tailoring, and welding with state-of-the-art tools and experienced trainers.', NULL, NULL, 1, '2026-08-29 12:32:03', '2026-08-29 12:32:03'),
(6, '2f8ee1bc-0b7f-48ef-bf46-38177b08e642', 'VJN FC Academy & Regional Sports Championship', 'vjn-fc-academy-regional-championship', 'Highlights from the annual youth soccer championship, celebrating teamwork, discipline, fair play, and sports excellence among young boys and girls.', 31, NULL, 'Sports & Culture', 1, 7, 1, '2026-06-18', 'Umuganda Stadium, Rubavu', 'Aimé Uwimana', 'published', 0, 3, 1, 'VJN FC Academy & Regional Sports Championship | Vision Jeunesse Nouvelle Photo Gallery', 'Highlights from the annual youth soccer championship, celebrating teamwork, discipline, fair play, and sports excellence among young boys and girls.', NULL, NULL, 1, '2026-08-29 12:32:03', '2026-08-29 12:40:56'),
(7, '90c0ac84-2f3f-4fd8-805b-c6c86050f14e', 'Inter-Community Peacebuilding & Cross-Border Dialogue', 'inter-community-peacebuilding-dialogue', 'Young peace ambassadors uniting across borders for conflict resolution workshops, cultural exchange, and collaborative community resilience.', 46, NULL, 'Peace Building', 3, 8, 4, '2026-05-10', 'Peace Center, Western Province', 'Clarisse Mukamana', 'published', 0, 4, 2, 'Inter-Community Peacebuilding & Cross-Border Dialogue | Vision Jeunesse Nouvelle Photo Gallery', 'Young peace ambassadors uniting across borders for conflict resolution workshops, cultural exchange, and collaborative community resilience.', NULL, NULL, 1, '2026-08-29 12:32:03', '2026-08-29 12:48:45'),
(8, 'f7eb17cb-2dab-4aae-9a63-3446f27acc87', 'Youth Entrepreneurship & Micro-Enterprise Seed Grants', 'youth-entrepreneurship-seed-grants', 'Celebration of youth startup founders, cooperatives, and teen mothers receiving vocational starter toolkits and micro-grant certificates.', 6, NULL, 'Economic Empowerment', 4, 1, NULL, '2026-04-05', 'VJN Innovation Hub, Rubavu', 'VJN Media Office', 'published', 0, 5, 0, 'Youth Entrepreneurship & Micro-Enterprise Seed Grants | Vision Jeunesse Nouvelle Photo Gallery', 'Celebration of youth startup founders, cooperatives, and teen mothers receiving vocational starter toolkits and micro-grant certificates.', NULL, NULL, 1, '2026-08-29 12:32:03', '2026-08-29 12:32:03'),
(9, 'e93b9d50-ce7f-4338-8c05-3caf602cb92d', 'Adolescent Health, Nutrition & Wellness Outreach', 'adolescent-health-wellness-outreach', 'Community wellness campaigns, reproductive health sensitization, and pediatric checkups for young mothers and children across rural sectors.', 19, NULL, 'Health', 5, 9, NULL, '2026-03-12', 'Nyamyumba Sector, Rubavu', 'Dr. Eric Ndayisaba', 'published', 0, 6, 0, 'Adolescent Health, Nutrition & Wellness Outreach | Vision Jeunesse Nouvelle Photo Gallery', 'Community wellness campaigns, reproductive health sensitization, and pediatric checkups for young mothers and children across rural sectors.', NULL, NULL, 1, '2026-08-29 12:32:03', '2026-08-29 12:32:03');

-- ----------------------------------------------------------------------------
-- Table structure for table `gallery_items`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `gallery_items`;
CREATE TABLE IF NOT EXISTS `gallery_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `album_id` int(10) unsigned DEFAULT NULL,
  `type` enum('image','video','youtube') DEFAULT 'image',
  `file_path` varchar(255) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `youtube_url` varchar(255) DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `caption` text DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_album` (`album_id`),
  KEY `idx_type` (`type`),
  CONSTRAINT `gallery_items_ibfk_1` FOREIGN KEY (`album_id`) REFERENCES `gallery_albums` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table structure for table `hero_slides`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `hero_slides`;
CREATE TABLE IF NOT EXISTS `hero_slides` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `eyebrow` varchar(120) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` varchar(500) DEFAULT NULL,
  `eyebrow_fr` varchar(120) DEFAULT NULL,
  `title_fr` varchar(255) DEFAULT NULL,
  `description_fr` varchar(500) DEFAULT NULL,
  `desktop_image` varchar(500) DEFAULT NULL,
  `mobile_image` varchar(500) DEFAULT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `focal_x` tinyint(3) unsigned NOT NULL DEFAULT 50,
  `focal_y` tinyint(3) unsigned NOT NULL DEFAULT 50,
  `text_align` enum('left','right') NOT NULL DEFAULT 'left',
  `overlay_strength` tinyint(3) unsigned NOT NULL DEFAULT 70,
  `primary_cta_text` varchar(80) DEFAULT NULL,
  `primary_cta_url` varchar(500) DEFAULT NULL,
  `primary_cta_text_fr` varchar(80) DEFAULT NULL,
  `secondary_cta_text` varchar(80) DEFAULT NULL,
  `secondary_cta_url` varchar(500) DEFAULT NULL,
  `secondary_cta_text_fr` varchar(80) DEFAULT NULL,
  `badge` varchar(80) DEFAULT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `status` enum('published','draft','archived') NOT NULL DEFAULT 'draft',
  `start_at` datetime DEFAULT NULL,
  `end_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_display_order` (`display_order`),
  KEY `idx_window` (`start_at`,`end_at`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `hero_slides` (6 rows)
INSERT INTO `hero_slides` (`id`, `eyebrow`, `title`, `description`, `eyebrow_fr`, `title_fr`, `description_fr`, `desktop_image`, `mobile_image`, `alt_text`, `focal_x`, `focal_y`, `text_align`, `overlay_strength`, `primary_cta_text`, `primary_cta_url`, `primary_cta_text_fr`, `secondary_cta_text`, `secondary_cta_url`, `secondary_cta_text_fr`, `badge`, `display_order`, `status`, `start_at`, `end_at`, `created_at`, `updated_at`) VALUES
(1, 'YOUTH DEVELOPMENT', 'Empowering Young People.\nBuilding a Better Future.', 'Vision Jeunesse Nouvelle works alongside young Rwandans to develop their talents, capacities and opportunities for sustainable and inclusive development.', 'DÉVELOPPEMENT DES JEUNES', 'Autonomiser les Jeunes.\nBâtir un Avenir Meilleur.', 'Vision Jeunesse Nouvelle accompagne les jeunes Rwandais dans le développement de leurs talents, de leurs capacités et de leurs opportunités.', 'assets/images/hero/youth-2560.jpg', 'assets/images/hero/youth-m-900.jpg', 'Young people at a Vision Jeunesse Nouvelle gathering cheering with their hands raised', 58, 40, 'left', 72, 'Explore Our Programs', 'programs', 'Découvrir Nos Programmes', 'Discover Vision Jeunesse Nouvelle', 'about', 'À Propos de Vision Jeunesse Nouvelle', 'SINCE 2002', 1, 'published', NULL, NULL, '2026-08-26 19:36:02', '2026-08-28 21:14:14'),
(2, 'SKILLS & EDUCATION', 'Skills That Open Doors.\nOpportunities That Change Lives.', 'Through the VJN Vocational Training Centre, young people gain market-driven trades, certified technical qualifications and the business acumen to put them to work.', 'COMPÉTENCES & ÉDUCATION', 'Des Compétences Qui Ouvrent des Portes.\nDes Opportunités Qui Changent des Vies.', 'Au Centre de Formation Professionnelle de VJN, les jeunes acquièrent des métiers porteurs, des qualifications techniques certifiées et le sens des affaires.', 'assets/images/hero/skills-2560.jpg', 'assets/images/hero/skills-m-900.jpg', 'Vocational training students in workwear observing an automotive repair session at the VJN training centre', 62, 50, 'left', 70, 'Explore Education', 'programs/education', 'Découvrir l\'Éducation', 'Download Brochure', 'programs/education/brochure', 'Télécharger la Brochure', NULL, 2, 'published', NULL, NULL, '2026-08-26 19:36:05', '2026-08-28 21:14:23'),
(3, 'SPORTS • CULTURE • ARTS', 'Talent Needs a Place to Grow.', 'From football, karate and swimming to traditional dance, theatre and the creative arts, Vision Jeunesse Nouvelle builds the spaces where young people discover and share their talent.', 'SPORT • CULTURE • ARTS', 'Le Talent a Besoin d\'un Espace pour Grandir.', 'Du football au karaté et à la natation, en passant par la danse traditionnelle, le théâtre et les arts créatifs, Vision Jeunesse Nouvelle crée les espaces où les jeunes révèlent leur talent.', 'assets/images/hero/talent-2560.jpg', 'assets/images/hero/talent-m-900.jpg', 'Young martial arts students in uniform performing a karate demonstration at a Vision Jeunesse Nouvelle event', 70, 45, 'left', 76, 'Explore the Program', 'programs/sports-culture-arts', 'Découvrir le Programme', 'All Programs', 'programs', 'Tous les Programmes', NULL, 3, 'published', NULL, NULL, '2026-08-26 19:36:08', '2026-08-28 21:14:32'),
(4, 'ECONOMIC EMPOWERMENT', 'From Skills to Opportunity.', 'Village savings groups, start-up toolkits and cooperative business support help young people turn training into a livelihood they own.', 'AUTONOMISATION ÉCONOMIQUE', 'De la Compétence à l\'Opportunité.', 'Groupes d\'épargne villageois, kits de démarrage et appui aux coopératives : les jeunes transforment leur formation en un métier qui leur appartient.', 'assets/images/hero/livelihoods-2560.jpg', 'assets/images/hero/livelihoods-m-900.jpg', 'A young woman working at a sewing machine in her tailoring workshop supported by Vision Jeunesse Nouvelle', 66, 50, 'left', 74, 'Explore Economic Empowerment', 'programs/economic-empowerment', 'Autonomisation Économique', 'All Programs', 'programs', 'Tous les Programmes', NULL, 4, 'published', NULL, NULL, '2026-08-26 19:36:11', '2026-08-28 21:14:39'),
(5, 'OUR IMPACT', 'Together, We Turn Potential Into Possibility.', 'Across five integrated programmes, Vision Jeunesse Nouvelle works with young people and communities in Rubavu to create opportunities for growth and participation.', 'NOTRE IMPACT', 'Ensemble, Transformons le Potentiel en Possibilité.', 'À travers cinq programmes intégrés, Vision Jeunesse Nouvelle travaille avec les jeunes et les communautés de Rubavu pour créer des opportunités.', 'assets/images/hero/impact-2560.jpg', 'assets/images/hero/impact-m-900.jpg', 'Young graduates holding their certificates after completing a Vision Jeunesse Nouvelle training programme', 60, 40, 'left', 72, 'Discover Our Impact', 'about', 'Découvrir Notre Impact', 'Publications', 'publications', 'Publications', 'RUBAVU DISTRICT • RWANDA', 6, 'published', NULL, NULL, '2026-08-26 19:36:15', '2026-09-27 12:00:21'),
(6, 'Education TVET', 'Youth equiped with skills to make clothes', 'Training for girls - Young Mothers for self relience.', '', '', '', 'uploads/media/2026/09/media_db9db91c_20260927_115610.jpg', NULL, '', 50, 50, 'left', 70, 'View more', 'education', '', '', 'about', '', 'training', 5, 'published', NULL, NULL, '2026-09-27 11:59:02', '2026-09-27 12:00:31');

-- ----------------------------------------------------------------------------
-- Table structure for table `impact_stats`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `impact_stats`;
CREATE TABLE IF NOT EXISTS `impact_stats` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `section_id` int(10) unsigned DEFAULT NULL,
  `number` varchar(50) DEFAULT NULL,
  `label` varchar(255) DEFAULT NULL,
  `label_fr` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `description_fr` text DEFAULT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_active` (`is_active`),
  KEY `idx_section` (`section_id`),
  CONSTRAINT `fk_impact_stats_section` FOREIGN KEY (`section_id`) REFERENCES `page_sections` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=84 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `impact_stats` (14 rows)
INSERT INTO `impact_stats` (`id`, `section_id`, `number`, `label`, `label_fr`, `description`, `description_fr`, `icon`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, NULL, '23+', 'Years of Experience', NULL, 'Since 2002', NULL, 'bi-calendar-heart', 1, 0, '2026-08-22 23:52:55', '2026-08-22 23:52:55'),
(2, NULL, '2,500+', 'Youth Trained', NULL, 'In vocational and skills programs', NULL, 'bi-people', 2, 0, '2026-08-22 23:52:55', '2026-08-22 23:52:55'),
(3, NULL, '50,000+', 'Young People Reached', NULL, 'Through various programs', NULL, 'bi-hand-thumbs-up', 3, 0, '2026-08-22 23:52:55', '2026-08-22 23:52:55'),
(4, NULL, 5, 'Core Programs', NULL, 'Sports, Education, Peace, Empowerment, Health', NULL, 'bi-layers', 4, 0, '2026-08-22 23:52:55', '2026-08-22 23:52:55'),
(73, 13, '15,000+', 'Youth Empowered', 'Jeunes Autonomisés', NULL, NULL, NULL, 0, 1, '2026-09-27 14:29:21', '2026-09-27 14:29:21'),
(74, 13, '85%+', 'Employment / Enterprise Rate', 'Taux d\'Emploi Post-Formation', NULL, NULL, NULL, 1, 1, '2026-09-27 14:29:21', '2026-09-27 14:29:21'),
(75, 13, '45+', 'Staff & Field Instructors', 'Éducateurs & Formateurs', NULL, NULL, NULL, 2, 1, '2026-09-27 14:29:21', '2026-09-27 14:29:21'),
(76, 13, '20+', 'Years of Trust & Service', 'Ans d\'Excellence', NULL, NULL, NULL, 3, 1, '2026-09-27 14:29:21', '2026-09-27 14:29:21'),
(77, 30, '5+', 'Core Focus Programs', 'Piliers d\'Intervention', NULL, NULL, NULL, 0, 1, '2026-09-27 14:29:21', '2026-09-27 14:29:21'),
(78, 30, '45+', 'Staff & Trainers', 'Personnel & Formateurs', NULL, NULL, NULL, 1, 1, '2026-09-27 14:29:21', '2026-09-27 14:29:21'),
(79, 30, '17+', 'Partner Institutions', 'Partenaires & Bailleurs', NULL, NULL, NULL, 2, 1, '2026-09-27 14:29:21', '2026-09-27 14:29:21'),
(80, 30, '20+', 'Years of Community Service', 'Années d\'Impact', NULL, NULL, NULL, 3, 1, '2026-09-27 14:29:21', '2026-09-27 14:29:21'),
(81, 44, '1,250+', 'Youth Empowered', 'Bénéficiaires Soutenus', NULL, NULL, NULL, 0, 1, '2026-09-27 14:29:21', '2026-09-27 14:29:21'),
(82, 44, '100%', 'Direct Impact', 'Affectation Directe', NULL, NULL, NULL, 1, 1, '2026-09-27 14:29:21', '2026-09-27 14:29:21');

-- ----------------------------------------------------------------------------
-- Table structure for table `media`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `media`;
CREATE TABLE IF NOT EXISTS `media` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(36) NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `stored_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_url` varchar(500) NOT NULL,
  `thumbnail_url` varchar(500) DEFAULT NULL,
  `mime_type` varchar(100) NOT NULL,
  `file_type` enum('image','document','video','audio','other') NOT NULL DEFAULT 'image',
  `file_size` bigint(20) unsigned NOT NULL DEFAULT 0,
  `extension` varchar(20) NOT NULL,
  `width` int(10) unsigned DEFAULT NULL,
  `height` int(10) unsigned DEFAULT NULL,
  `file_hash` varchar(64) DEFAULT NULL,
  `alt_text` varchar(500) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `caption` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `folder_id` int(10) unsigned DEFAULT NULL,
  `is_public` tinyint(1) NOT NULL DEFAULT 1,
  `uploaded_by` varchar(36) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` varchar(36) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uuid` (`uuid`),
  KEY `idx_media_uuid` (`uuid`),
  KEY `idx_media_type` (`file_type`),
  KEY `idx_media_mime` (`mime_type`),
  KEY `idx_media_folder` (`folder_id`),
  KEY `idx_media_hash` (`file_hash`),
  KEY `idx_media_deleted` (`deleted_at`),
  KEY `idx_media_uploaded_by` (`uploaded_by`),
  KEY `idx_media_created` (`created_at`),
  CONSTRAINT `fk_media_folder` FOREIGN KEY (`folder_id`) REFERENCES `media_folders` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=258 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `media` (248 rows)
INSERT INTO `media` (`id`, `uuid`, `original_name`, `stored_name`, `file_path`, `file_url`, `thumbnail_url`, `mime_type`, `file_type`, `file_size`, `extension`, `width`, `height`, `file_hash`, `alt_text`, `title`, `caption`, `description`, `folder_id`, `is_public`, `uploaded_by`, `deleted_at`, `deleted_by`, `created_at`, `updated_at`) VALUES
(1, '0ab80af4-42b6-453f-a24a-684bdf3eb992', 'VJN_LOGO.jpg', 'VJN_LOGO.jpg', 'public/assets/images/VJN_LOGO.jpg', 'assets/images/VJN_LOGO.jpg', 'assets/images/thumbs/thumb_VJN_LOGO.jpg', 'image/jpeg', 'image', 32070, 'jpg', 336, 336, '72fbe6f15746b4803abd1ac98c9ac43b0efa0ccfa0ca65cdcb1168f1ca1ddab0', 'VJN LOGO', 'VJN LOGO', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:27:21', '2026-10-16 15:50:58'),
(2, '350e9a24-378c-45e6-a2ad-d20899d5fdcf', 'apple-touch-icon.png', 'apple-touch-icon.png', 'public/assets/images/apple-touch-icon.png', 'assets/images/apple-touch-icon.png', 'assets/images/thumbs/thumb_apple-touch-icon.png', 'image/png', 'image', 34160, 'png', 180, 180, '241b5cf8595a9b07a8c43cce404124410db61f4590036f82803762ea6467cc67', 'Apple Touch Icon', 'Apple Touch Icon', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(3, '8caf06bb-cac6-42cf-8ac7-d5528c637a1f', 'event-gathering.jpg', 'event-gathering.jpg', 'public/assets/images/events/event-gathering.jpg', 'assets/images/events/event-gathering.jpg', 'assets/images/thumbs/thumb_event-gathering.jpg', 'image/jpeg', 'image', 355625, 'jpg', 1620, 1080, '697014cca144bfafbb24e9dad14a6dcd19d1504b2ccdc786170bc71172d2cba1', 'Event Gathering', 'Event Gathering', NULL, NULL, 5, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(4, '267e4a85-bc74-488a-aa3e-2acc94c3c6b8', 'health-campaign.jpg', 'health-campaign.jpg', 'public/assets/images/events/health-campaign.jpg', 'assets/images/events/health-campaign.jpg', 'assets/images/thumbs/thumb_health-campaign.jpg', 'image/jpeg', 'image', 52519, 'jpg', 448, 299, '2c8cd1370d49f7d0f9f27f082c221aafb45b3ee6ac56f98d954e4be0429ecb79', 'Health Campaign', 'Health Campaign', NULL, NULL, 5, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(5, '15db8174-cc41-485d-93f7-a1a7ce3dcc56', 'summit.jpg', 'summit.jpg', 'public/assets/images/events/summit.jpg', 'assets/images/events/summit.jpg', 'assets/images/thumbs/thumb_summit.jpg', 'image/jpeg', 'image', 388918, 'jpg', 1620, 1080, '981f782a43d3c2256e457fd12a108c7d731e01d34e39b1e451fa06d26c948ea0', 'Summit', 'Summit', NULL, NULL, 5, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(6, 'f71d2aa6-b37a-4729-ab11-bd7e6256f2d9', 'workshop.jpg', 'workshop.jpg', 'public/assets/images/events/workshop.jpg', 'assets/images/events/workshop.jpg', 'assets/images/thumbs/thumb_workshop.jpg', 'image/jpeg', 'image', 35768, 'jpg', 448, 299, '71da5e302a0afa496e729dc0a2a72bd758a144419857abf5cef3f112d4a08405', 'Workshop', 'Workshop', NULL, NULL, 5, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(7, '47e6e72f-cf46-4ed5-a8d2-d7c897367668', 'favicon.png', 'favicon.png', 'public/assets/images/favicon.png', 'assets/images/favicon.png', 'assets/images/thumbs/thumb_favicon.png', 'image/png', 'image', 3129, 'png', 32, 32, '6c33b39218cbfdb7aaee477878cc48b4bd16f255eeec3e8920d7d9797e48930a', 'Favicon', 'Favicon', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(8, '746a8469-0e06-4523-b6b2-aced9ee55ddb', 'impact-1280.jpg', 'impact-1280.jpg', 'public/assets/images/hero/impact-1280.jpg', 'assets/images/hero/impact-1280.jpg', 'assets/images/thumbs/thumb_impact-1280.jpg', 'image/jpeg', 'image', 150098, 'jpg', 1280, 720, '94847ad12564d26a57f78540305717c3e91058b46b110b730afa054c9a481050', 'Impact 1280', 'Impact 1280', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(9, '6f976d62-5750-461d-85dc-2f1cfe021783', 'impact-1280.webp', 'impact-1280.webp', 'public/assets/images/hero/impact-1280.webp', 'assets/images/hero/impact-1280.webp', 'assets/images/thumbs/thumb_impact-1280.webp', 'image/webp', 'image', 89898, 'webp', 1280, 720, 'be9b0bb2ab1a19d9c1bf4853dfd3d4a82a985a848cbfa76de010042900631a57', 'Impact 1280', 'Impact 1280', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(10, '25514f48-189c-4e9d-8e4a-eab55da6e24a', 'impact-1920.jpg', 'impact-1920.jpg', 'public/assets/images/hero/impact-1920.jpg', 'assets/images/hero/impact-1920.jpg', 'assets/images/thumbs/thumb_impact-1920.jpg', 'image/jpeg', 'image', 290954, 'jpg', 1920, 1080, '6b23c10ebdc828fdc7883eaec43e69991412ed28e362ca863dc0019637661541', 'Impact 1920', 'Impact 1920', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(11, 'ecbebd42-2299-4a2c-ab05-70ee2ccc65a1', 'impact-1920.webp', 'impact-1920.webp', 'public/assets/images/hero/impact-1920.webp', 'assets/images/hero/impact-1920.webp', 'assets/images/thumbs/thumb_impact-1920.webp', 'image/webp', 'image', 157770, 'webp', 1920, 1080, 'c74a70b4f25eebc4328b1af9f53d56aea56321c2afbf1a7616f5fa9743ebffdb', 'Impact 1920', 'Impact 1920', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(12, '6281f777-3466-41ce-8451-e8a809e29537', 'impact-2560.jpg', 'impact-2560.jpg', 'public/assets/images/hero/impact-2560.jpg', 'assets/images/hero/impact-2560.jpg', 'assets/images/thumbs/thumb_impact-2560.jpg', 'image/jpeg', 'image', 298000, 'jpg', 1920, 1080, 'dfa56d2e73a3f6db5c6a0d3fb5bc84045b30bef431cd7e45bb4aff23a6753e63', 'Impact 2560', 'Impact 2560', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(13, 'd243f3a0-eac7-420d-b7fe-b8410f4f22ef', 'impact-2560.webp', 'impact-2560.webp', 'public/assets/images/hero/impact-2560.webp', 'assets/images/hero/impact-2560.webp', 'assets/images/thumbs/thumb_impact-2560.webp', 'image/webp', 'image', 158328, 'webp', 1920, 1080, 'c1f1d1a7e8c162976c497a477be96ff65697f56662c768bae544922e77bc8dbe', 'Impact 2560', 'Impact 2560', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(14, 'ddd100f4-ce18-44b7-a8f4-326c67fb166d', 'impact-m-640.jpg', 'impact-m-640.jpg', 'public/assets/images/hero/impact-m-640.jpg', 'assets/images/hero/impact-m-640.jpg', 'assets/images/thumbs/thumb_impact-m-640.jpg', 'image/jpeg', 'image', 87587, 'jpg', 640, 853, 'e1b2b5a28c3b6430b91c2c28cce0e10150eef6837991c3dda9949ee9c6d5d98a', 'Impact M 640', 'Impact M 640', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(15, 'fe7a730c-16ce-4a3a-9c6c-14d3d807635f', 'impact-m-640.webp', 'impact-m-640.webp', 'public/assets/images/hero/impact-m-640.webp', 'assets/images/hero/impact-m-640.webp', 'assets/images/thumbs/thumb_impact-m-640.webp', 'image/webp', 'image', 50784, 'webp', 640, 853, '919999bef96eeabde3ca97eeda42b203d732619926d8817280023e1480585086', 'Impact M 640', 'Impact M 640', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(16, '0d12af46-fd6c-40f0-93a4-4e85a65c49dc', 'impact-m-900.jpg', 'impact-m-900.jpg', 'public/assets/images/hero/impact-m-900.jpg', 'assets/images/hero/impact-m-900.jpg', 'assets/images/thumbs/thumb_impact-m-900.jpg', 'image/jpeg', 'image', 127522, 'jpg', 810, 1080, '63fe0a6acba3456976684ade40bc90cfbb03de478bcef01e96e688a0489d2e19', 'Impact M 900', 'Impact M 900', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(17, 'a8abc54c-f1c9-4295-b474-c2a5122cf344', 'impact-m-900.webp', 'impact-m-900.webp', 'public/assets/images/hero/impact-m-900.webp', 'assets/images/hero/impact-m-900.webp', 'assets/images/thumbs/thumb_impact-m-900.webp', 'image/webp', 'image', 69290, 'webp', 810, 1080, '54358ba39883bca40c8dd2429ceee43b607798dcaf247a44ede23268fff18a0c', 'Impact M 900', 'Impact M 900', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(18, 'ef7e2ca0-a9da-42ac-8cc2-453da1bd99ab', 'livelihoods-1280.jpg', 'livelihoods-1280.jpg', 'public/assets/images/hero/livelihoods-1280.jpg', 'assets/images/hero/livelihoods-1280.jpg', 'assets/images/thumbs/thumb_livelihoods-1280.jpg', 'image/jpeg', 'image', 190547, 'jpg', 1280, 720, '7627df1da16a05442227982c356067c160efdf4061988585453b49514f488ecd', 'Livelihoods 1280', 'Livelihoods 1280', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(19, '8c6a8f59-fc8f-4f07-be8c-12a54fa38135', 'livelihoods-1280.webp', 'livelihoods-1280.webp', 'public/assets/images/hero/livelihoods-1280.webp', 'assets/images/hero/livelihoods-1280.webp', 'assets/images/thumbs/thumb_livelihoods-1280.webp', 'image/webp', 'image', 141728, 'webp', 1280, 720, '0f83de6b4b04ed393b34496362eaac9b74d9e518bcd8328cb078b8b41bb0daed', 'Livelihoods 1280', 'Livelihoods 1280', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(20, '65637032-6cbc-4bc5-a119-85943e260d95', 'livelihoods-1920.jpg', 'livelihoods-1920.jpg', 'public/assets/images/hero/livelihoods-1920.jpg', 'assets/images/hero/livelihoods-1920.jpg', 'assets/images/thumbs/thumb_livelihoods-1920.jpg', 'image/jpeg', 'image', 396506, 'jpg', 1920, 1080, '6493e04c423efc9d01bd7cfae561b59aaa9768302e1fdf4b8abf8c6023f2c55e', 'Livelihoods 1920', 'Livelihoods 1920', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(21, 'f0e1e26b-4471-4ce8-bc72-438132569053', 'livelihoods-1920.webp', 'livelihoods-1920.webp', 'public/assets/images/hero/livelihoods-1920.webp', 'assets/images/hero/livelihoods-1920.webp', 'assets/images/thumbs/thumb_livelihoods-1920.webp', 'image/webp', 'image', 285446, 'webp', 1920, 1080, '3b04ccbb7a1372e2867ca43e409f6ca9fcb9e8f26adce589e334bc561c0ed38e', 'Livelihoods 1920', 'Livelihoods 1920', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(22, '54d7a8ff-2099-4f7e-a0b5-16565e77f482', 'livelihoods-2560.jpg', 'livelihoods-2560.jpg', 'public/assets/images/hero/livelihoods-2560.jpg', 'assets/images/hero/livelihoods-2560.jpg', 'assets/images/thumbs/thumb_livelihoods-2560.jpg', 'image/jpeg', 'image', 387804, 'jpg', 1920, 1080, '7b377e5e9d05dab2bc9eb1ea20a9556e8fe1890a57d2f799160c5e9ba51e950f', 'Livelihoods 2560', 'Livelihoods 2560', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(23, '8900fcec-8e9e-42e2-888b-3b3f76cc9bd9', 'livelihoods-2560.webp', 'livelihoods-2560.webp', 'public/assets/images/hero/livelihoods-2560.webp', 'assets/images/hero/livelihoods-2560.webp', 'assets/images/thumbs/thumb_livelihoods-2560.webp', 'image/webp', 'image', 274076, 'webp', 1920, 1080, '83e03fd0ba5760fbef09672cc1567c4b9576e261b12769bac001f38ae1432843', 'Livelihoods 2560', 'Livelihoods 2560', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(24, '331f9563-339f-46ac-ae38-718f7426d613', 'livelihoods-m-640.jpg', 'livelihoods-m-640.jpg', 'public/assets/images/hero/livelihoods-m-640.jpg', 'assets/images/hero/livelihoods-m-640.jpg', 'assets/images/thumbs/thumb_livelihoods-m-640.jpg', 'image/jpeg', 'image', 124238, 'jpg', 640, 853, '3bca1359db71d9699791e7baa08598420a27955cda78c3fbce37565dab0779c7', 'Livelihoods M 640', 'Livelihoods M 640', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(25, '2c6d63d1-6f98-47f7-8172-2d5fec5e59ee', 'livelihoods-m-640.webp', 'livelihoods-m-640.webp', 'public/assets/images/hero/livelihoods-m-640.webp', 'assets/images/hero/livelihoods-m-640.webp', 'assets/images/thumbs/thumb_livelihoods-m-640.webp', 'image/webp', 'image', 94442, 'webp', 640, 853, '1f0a9129db43b752eb8f28dad75454c65aafda839810c9ad055291217253ceb2', 'Livelihoods M 640', 'Livelihoods M 640', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(26, '1d5e62d3-5270-4995-9c2d-501c38933376', 'livelihoods-m-900.jpg', 'livelihoods-m-900.jpg', 'public/assets/images/hero/livelihoods-m-900.jpg', 'assets/images/hero/livelihoods-m-900.jpg', 'assets/images/thumbs/thumb_livelihoods-m-900.jpg', 'image/jpeg', 'image', 176947, 'jpg', 810, 1080, 'bbdab22fa67f1f2e04cc828d894b9b24c0bf01b81601fa7ccd1bb3d3e1a24ff0', 'Livelihoods M 900', 'Livelihoods M 900', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(27, '39b36a7b-5a53-4d7d-8cf7-62cb82986544', 'livelihoods-m-900.webp', 'livelihoods-m-900.webp', 'public/assets/images/hero/livelihoods-m-900.webp', 'assets/images/hero/livelihoods-m-900.webp', 'assets/images/thumbs/thumb_livelihoods-m-900.webp', 'image/webp', 'image', 133974, 'webp', 810, 1080, '1427a46cf3680c652cceb1172cfdaea6c35c8d367c7aa1f07b16c508df3c81f3', 'Livelihoods M 900', 'Livelihoods M 900', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(28, '2d19d9e7-05ac-4c9c-95b2-28861554938b', 'skills-1280.jpg', 'skills-1280.jpg', 'public/assets/images/hero/skills-1280.jpg', 'assets/images/hero/skills-1280.jpg', 'assets/images/thumbs/thumb_skills-1280.jpg', 'image/jpeg', 'image', 185636, 'jpg', 1280, 720, 'a5f496a1e27598ed418e9237c900af6fd3054aad5dad96af88804a148326e455', 'Skills 1280', 'Skills 1280', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(29, '7e6e53a2-e415-48c0-b9b4-7cd0e2f19b53', 'skills-1280.webp', 'skills-1280.webp', 'public/assets/images/hero/skills-1280.webp', 'assets/images/hero/skills-1280.webp', 'assets/images/thumbs/thumb_skills-1280.webp', 'image/webp', 'image', 126630, 'webp', 1280, 720, 'bc30009b5510123b1a107760bcf104f39546f2407ad4b4c7c1017acaed7676a7', 'Skills 1280', 'Skills 1280', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(30, 'abe986aa-d41b-4aae-b1fc-951f3ceda890', 'skills-1920.jpg', 'skills-1920.jpg', 'public/assets/images/hero/skills-1920.jpg', 'assets/images/hero/skills-1920.jpg', 'assets/images/thumbs/thumb_skills-1920.jpg', 'image/jpeg', 'image', 369747, 'jpg', 1920, 1080, 'e1e776eb434fba1fae0b1145a3db87c1a3162a9c1a8d070db2d60ffda4cab88c', 'Skills 1920', 'Skills 1920', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(31, 'dc692fc8-3675-473d-bd61-ebbc8f73f0b2', 'skills-1920.webp', 'skills-1920.webp', 'public/assets/images/hero/skills-1920.webp', 'assets/images/hero/skills-1920.webp', 'assets/images/thumbs/thumb_skills-1920.webp', 'image/webp', 'image', 248504, 'webp', 1920, 1080, 'c83c18e5399414e78ef8518e2411dd23ee44226a39b260a17e49d8550b2375f2', 'Skills 1920', 'Skills 1920', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(32, 'c2a0e867-6386-4eee-ac17-f7c7f3255c23', 'skills-2560.jpg', 'skills-2560.jpg', 'public/assets/images/hero/skills-2560.jpg', 'assets/images/hero/skills-2560.jpg', 'assets/images/thumbs/thumb_skills-2560.jpg', 'image/jpeg', 'image', 364977, 'jpg', 1920, 1080, '5961e058653ae1a12f2c6e98873b8bbf660898c5a0413d327c3e0c4ddc937e51', 'Skills 2560', 'Skills 2560', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(33, '70e8e2de-7e5f-4ba7-8263-5d9f15882d5b', 'skills-2560.webp', 'skills-2560.webp', 'public/assets/images/hero/skills-2560.webp', 'assets/images/hero/skills-2560.webp', 'assets/images/thumbs/thumb_skills-2560.webp', 'image/webp', 'image', 235888, 'webp', 1920, 1080, '2832e7e0f10b247f3d012648d7c10a164c08839bbbf95b98193fe83d4ee53acf', 'Skills 2560', 'Skills 2560', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(34, '45a79c99-e016-4033-9880-d23ce828fbaf', 'skills-m-640.jpg', 'skills-m-640.jpg', 'public/assets/images/hero/skills-m-640.jpg', 'assets/images/hero/skills-m-640.jpg', 'assets/images/thumbs/thumb_skills-m-640.jpg', 'image/jpeg', 'image', 110093, 'jpg', 640, 853, '6218608b5b2eb64446aea275b58b6e2885b56bed36f8d795051a10eda0a94023', 'Skills M 640', 'Skills M 640', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(35, 'd723a678-784e-431e-8602-b702dc330636', 'skills-m-640.webp', 'skills-m-640.webp', 'public/assets/images/hero/skills-m-640.webp', 'assets/images/hero/skills-m-640.webp', 'assets/images/thumbs/thumb_skills-m-640.webp', 'image/webp', 'image', 76260, 'webp', 640, 853, '0404d71b71b500d440f7e25bbf195af7aa2cbf6e97d3ac68158b457a999636f3', 'Skills M 640', 'Skills M 640', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(36, '959372a5-cb1c-46d5-a90b-957f20445f54', 'skills-m-900.jpg', 'skills-m-900.jpg', 'public/assets/images/hero/skills-m-900.jpg', 'assets/images/hero/skills-m-900.jpg', 'assets/images/thumbs/thumb_skills-m-900.jpg', 'image/jpeg', 'image', 156735, 'jpg', 810, 1080, '4eb43d842540de9e12fa6b9fd9ae56e8d0366bb9807669d1e56fcb9ba14cad88', 'Skills M 900', 'Skills M 900', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(37, '1832eb69-2670-4581-b9ad-a103a701e574', 'skills-m-900.webp', 'skills-m-900.webp', 'public/assets/images/hero/skills-m-900.webp', 'assets/images/hero/skills-m-900.webp', 'assets/images/thumbs/thumb_skills-m-900.webp', 'image/webp', 'image', 103140, 'webp', 810, 1080, 'fd0eda34c5032c68aa1cb6d3c8668a066b610e82e00317a6031bb3a892eb571e', 'Skills M 900', 'Skills M 900', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(38, '912bd87b-ef31-4a38-83a4-df7c85daf2e2', 'talent-1280.jpg', 'talent-1280.jpg', 'public/assets/images/hero/talent-1280.jpg', 'assets/images/hero/talent-1280.jpg', 'assets/images/thumbs/thumb_talent-1280.jpg', 'image/jpeg', 'image', 141953, 'jpg', 1280, 720, 'a231e599bcf3b4b651513499cbd09c7ea6415c908a4b27861635c33c7eb5aa4b', 'Talent 1280', 'Talent 1280', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(39, '10715301-c2c6-4b91-ac2d-d0aaef098a06', 'talent-1280.webp', 'talent-1280.webp', 'public/assets/images/hero/talent-1280.webp', 'assets/images/hero/talent-1280.webp', 'assets/images/thumbs/thumb_talent-1280.webp', 'image/webp', 'image', 83912, 'webp', 1280, 720, '88d123a927115f173112692e232804fe96bdca522bcee82f211975a1ab20e55c', 'Talent 1280', 'Talent 1280', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(40, '5b94320c-9d99-478e-8c90-59d1fd03d282', 'talent-1920.jpg', 'talent-1920.jpg', 'public/assets/images/hero/talent-1920.jpg', 'assets/images/hero/talent-1920.jpg', 'assets/images/thumbs/thumb_talent-1920.jpg', 'image/jpeg', 'image', 254617, 'jpg', 1920, 1080, 'a4a5658ef5d66ac9dbde5313a7adc2c94c9612121ff78f1893b411417918817e', 'Talent 1920', 'Talent 1920', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(41, '6dc68d78-e41a-487d-a537-89cce0135b27', 'talent-1920.webp', 'talent-1920.webp', 'public/assets/images/hero/talent-1920.webp', 'assets/images/hero/talent-1920.webp', 'assets/images/thumbs/thumb_talent-1920.webp', 'image/webp', 'image', 137432, 'webp', 1920, 1080, '8f17be611e42a696e94ea644a71dd9a9aac63f16f15fdf81736dfba04f8e2fa6', 'Talent 1920', 'Talent 1920', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(42, '09632ba0-9691-474f-bbc3-33820c9212a8', 'talent-2560.jpg', 'talent-2560.jpg', 'public/assets/images/hero/talent-2560.jpg', 'assets/images/hero/talent-2560.jpg', 'assets/images/thumbs/thumb_talent-2560.jpg', 'image/jpeg', 'image', 262570, 'jpg', 1920, 1080, 'd9f56b457712c20d5e24f1652ec94c7812c4021ef1dc194af23334c82562966f', 'Talent 2560', 'Talent 2560', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(43, '34d4af51-56eb-4fd0-9a28-d4b9b68f9e61', 'talent-2560.webp', 'talent-2560.webp', 'public/assets/images/hero/talent-2560.webp', 'assets/images/hero/talent-2560.webp', 'assets/images/thumbs/thumb_talent-2560.webp', 'image/webp', 'image', 146580, 'webp', 1920, 1080, '3f3b7eba683794035cb13ad210c8f7baa9e570ef37bff8f4c0f900ed834baa20', 'Talent 2560', 'Talent 2560', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(44, '1a9738d4-4250-430e-8420-ee41e0abd7e7', 'talent-m-640.jpg', 'talent-m-640.jpg', 'public/assets/images/hero/talent-m-640.jpg', 'assets/images/hero/talent-m-640.jpg', 'assets/images/thumbs/thumb_talent-m-640.jpg', 'image/jpeg', 'image', 88564, 'jpg', 640, 853, 'f7673592542e5877a2f5bccdf97ccfa4c0faa0580939b8bfb42e3b8946b2edd6', 'Talent M 640', 'Talent M 640', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(45, '0f3d2d75-935e-4be3-80fc-a6dbffbce1d8', 'talent-m-640.webp', 'talent-m-640.webp', 'public/assets/images/hero/talent-m-640.webp', 'assets/images/hero/talent-m-640.webp', 'assets/images/thumbs/thumb_talent-m-640.webp', 'image/webp', 'image', 53610, 'webp', 640, 853, 'dbfc62e4e6690ef39b17490bf04a574ea316015417e39402971dd3b40d618f35', 'Talent M 640', 'Talent M 640', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(46, '5ff4c163-b773-4736-9659-ef50375dff4f', 'talent-m-900.jpg', 'talent-m-900.jpg', 'public/assets/images/hero/talent-m-900.jpg', 'assets/images/hero/talent-m-900.jpg', 'assets/images/thumbs/thumb_talent-m-900.jpg', 'image/jpeg', 'image', 124665, 'jpg', 810, 1080, '4bae779af1b1a02ffdfa631acf07f1a92f83d3f5c79d90f27cdfd0e61cf3baa5', 'Talent M 900', 'Talent M 900', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(47, '9e7a5d9f-4037-4de0-830f-6e47c75d9599', 'talent-m-900.webp', 'talent-m-900.webp', 'public/assets/images/hero/talent-m-900.webp', 'assets/images/hero/talent-m-900.webp', 'assets/images/thumbs/thumb_talent-m-900.webp', 'image/webp', 'image', 72942, 'webp', 810, 1080, '8498ee85c3b1260d1db516b1e71dcf54e57cab83b1b1d22f1093bda67ad6b15a', 'Talent M 900', 'Talent M 900', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(48, 'a4642b9b-7528-4402-a9fe-777ec94dd56d', 'youth-1280.jpg', 'youth-1280.jpg', 'public/assets/images/hero/youth-1280.jpg', 'assets/images/hero/youth-1280.jpg', 'assets/images/thumbs/thumb_youth-1280.jpg', 'image/jpeg', 'image', 215359, 'jpg', 1280, 720, '41ba30b750a168f4a8e0653aa24928da0a2686e98fd5d0799bd1eb9e415f7681', 'Youth 1280', 'Youth 1280', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(49, 'e6495f11-fae5-4a36-a436-51202c152eab', 'youth-1280.webp', 'youth-1280.webp', 'public/assets/images/hero/youth-1280.webp', 'assets/images/hero/youth-1280.webp', 'assets/images/thumbs/thumb_youth-1280.webp', 'image/webp', 'image', 146664, 'webp', 1280, 720, '0918304c3217e1b26e889b75e71550a5f5b4fde28a759df2f126c1c432d368bc', 'Youth 1280', 'Youth 1280', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(50, 'b47251d7-c666-4380-8fbe-7f6f9242ba1b', 'youth-1920.jpg', 'youth-1920.jpg', 'public/assets/images/hero/youth-1920.jpg', 'assets/images/hero/youth-1920.jpg', 'assets/images/thumbs/thumb_youth-1920.jpg', 'image/jpeg', 'image', 390840, 'jpg', 1920, 1080, 'bc677411a8494d572d34f252ddb6d34400c444983f0fa220e5b07778c5640c0c', 'Youth 1920', 'Youth 1920', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(51, 'e6984539-08cd-49f0-8b83-4cb145b4b8aa', 'youth-1920.webp', 'youth-1920.webp', 'public/assets/images/hero/youth-1920.webp', 'assets/images/hero/youth-1920.webp', 'assets/images/thumbs/thumb_youth-1920.webp', 'image/webp', 'image', 246772, 'webp', 1920, 1080, '6d70902f2eaff990ef29ea04168576886bc4ad2acc5290a1b6d3baf5ff5fedc4', 'Youth 1920', 'Youth 1920', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(52, 'fe8776a1-96f6-4451-bd41-f37c032aa069', 'youth-2560.jpg', 'youth-2560.jpg', 'public/assets/images/hero/youth-2560.jpg', 'assets/images/hero/youth-2560.jpg', 'assets/images/thumbs/thumb_youth-2560.jpg', 'image/jpeg', 'image', 386640, 'jpg', 1920, 1080, '1c1514ab0c095758553704f7cdd77cf632a7d12e7254ece6c08969b963727bb8', 'Youth 2560', 'Youth 2560', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(53, '51828489-9c38-4ed0-8721-9409f589f134', 'youth-2560.webp', 'youth-2560.webp', 'public/assets/images/hero/youth-2560.webp', 'assets/images/hero/youth-2560.webp', 'assets/images/thumbs/thumb_youth-2560.webp', 'image/webp', 'image', 265200, 'webp', 1920, 1080, '0fadf4503249894814855b152f6405363a2981f4b467d8f9bf0de0a46dbc521d', 'Youth 2560', 'Youth 2560', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(54, '052e1c08-f7ff-4d83-bb44-d0bcd767e7d0', 'youth-m-640.jpg', 'youth-m-640.jpg', 'public/assets/images/hero/youth-m-640.jpg', 'assets/images/hero/youth-m-640.jpg', 'assets/images/thumbs/thumb_youth-m-640.jpg', 'image/jpeg', 'image', 131582, 'jpg', 640, 853, 'bc6667a9070249ff214d96a671d48bc85aa839acb02295847a165c912f4b47fd', 'Youth M 640', 'Youth M 640', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(55, 'ea47ab0c-3651-4c8a-a1b5-03ef0c486145', 'youth-m-640.webp', 'youth-m-640.webp', 'public/assets/images/hero/youth-m-640.webp', 'assets/images/hero/youth-m-640.webp', 'assets/images/thumbs/thumb_youth-m-640.webp', 'image/webp', 'image', 89826, 'webp', 640, 853, 'd00c12f18c4257c12912a82f544c750e6cc2d9f361b8dcd4397646fdb1edfe13', 'Youth M 640', 'Youth M 640', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(56, '09ba7281-b83e-41ed-a265-19d937e3e1c1', 'youth-m-900.jpg', 'youth-m-900.jpg', 'public/assets/images/hero/youth-m-900.jpg', 'assets/images/hero/youth-m-900.jpg', 'assets/images/thumbs/thumb_youth-m-900.jpg', 'image/jpeg', 'image', 177050, 'jpg', 810, 1080, '195d98a151f7feb60f4eb3138b1a872c9cfcaef140c6c35e04046809ba14ee19', 'Youth M 900', 'Youth M 900', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(57, '01c5a90e-698c-4ecf-9ddd-8a89c6e06f7d', 'youth-m-900.webp', 'youth-m-900.webp', 'public/assets/images/hero/youth-m-900.webp', 'assets/images/hero/youth-m-900.webp', 'assets/images/thumbs/thumb_youth-m-900.webp', 'image/webp', 'image', 123822, 'webp', 810, 1080, '4c9a76571707f1ac1b0f4b3952caddb6a83815912c1266360c3675540371e9f8', 'Youth M 900', 'Youth M 900', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(58, '8200373f-7aee-41cc-a06d-aed538541311', 'IMG_0852.jpg', 'IMG_0852.jpg', 'public/assets/images/home/IMG_0852.jpg', 'assets/images/home/IMG_0852.jpg', 'assets/images/home/IMG_0852.jpg', 'image/jpeg', 'image', 371031, 'jpg', 1619, 1080, '5f63cd571a29046e827f1f2b455dcb92d2e7f5e8e85df10175f3617c962c6a47', 'IMG 0852', 'IMG 0852', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(59, '9fad1855-c6ed-48b9-9996-a810e8b27c63', 'IMG_0854.jpg', 'IMG_0854.jpg', 'public/assets/images/home/IMG_0854.jpg', 'assets/images/home/IMG_0854.jpg', 'assets/images/home/IMG_0854.jpg', 'image/jpeg', 'image', 315183, 'jpg', 1619, 1080, '15ec24a19476df673a7869b0879e26c1ac10be6a1deecde06e17b83ec016733f', 'IMG 0854', 'IMG 0854', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(60, '6f54fd3d-a58c-483d-b77c-003c708d6e97', 'VJN VTC-SDF (4).JPG', 'VJN VTC-SDF (4).JPG', 'public/assets/images/home/VJN VTC-SDF (4).JPG', 'assets/images/home/VJN VTC-SDF (4).JPG', 'assets/images/home/VJN VTC-SDF (4).JPG', 'image/jpeg', 'image', 361446, 'jpg', 1620, 1080, 'ec3c71bbb175e9f332821b0240a5b5000f64d51f26937354f42401d7c0a9badb', 'VJN VTC SDF (4)', 'VJN VTC SDF (4)', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(61, '6c54980d-e34b-433b-b143-67386c28d20e', 'certified.jpg', 'certified.jpg', 'public/assets/images/home/certified.jpg', 'assets/images/home/certified.jpg', 'assets/images/home/certified.jpg', 'image/jpeg', 'image', 265006, 'jpg', 1619, 1080, '62367cb554f6732bd1bef7220b322f06e27ecc5d107334e6f84c25f149ca632d', 'Certified', 'Certified', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(62, 'ce34ca1f-326e-4a2c-be37-c5aed9d9d2d1', 'graduation.jpg', 'graduation.jpg', 'public/assets/images/home/graduation.jpg', 'assets/images/home/graduation.jpg', 'assets/images/home/graduation.jpg', 'image/jpeg', 'image', 125429, 'jpg', 870, 580, '3e4551475686d40d30e4da8c9099a67ebd33022a8c48f09d7e11c149211657bd', 'Graduation ceremony celebrating youth completing certified vocational training courses at VJN VTC', 'Graduation', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(63, '78e17027-8abb-4890-8ecb-2a2ff20b6a97', 'kids-swimmer.jpg', 'kids-swimmer.jpg', 'public/assets/images/home/kids-swimmer.jpg', 'assets/images/home/kids-swimmer.jpg', 'assets/images/home/kids-swimmer.jpg', 'image/jpeg', 'image', 309075, 'jpg', 1618, 1080, '3d8060de75b23be60bd847f2865c3109e1cce0a5490c2fde3ac83df9bccc8aed', 'Youth swimmers practicing strokes in a swimming and water safety lesson at Lake Kivu in Rubavu', 'Kids Swimmer', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(64, '062f08c0-b7db-41be-9a9b-0d19fe903054', 'kids.JPG', 'kids.JPG', 'public/assets/images/home/kids.JPG', 'assets/images/home/kids.JPG', 'assets/images/home/kids.JPG', 'image/jpeg', 'image', 284950, 'jpg', 1620, 1080, '2cff0a8421bf0a5a9b841b1882b6568c4d6c671d70263c0e2100964fb4e59018', 'Kids', 'Kids', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(65, '64b425d4-ca9c-4905-8dcb-03205c885400', 'literacy.jpg', 'literacy.jpg', 'public/assets/images/home/literacy.jpg', 'assets/images/home/literacy.jpg', 'assets/images/home/literacy.jpg', 'image/jpeg', 'image', 111583, 'jpg', 1008, 756, 'bc89d97beee59aa4c0fffddd80c7c80811ca56f13665903d126095cef667b038', 'Literacy', 'Literacy', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(66, '39f468be-1400-4126-ac13-8253ff742d7d', 'mechanics.JPG', 'mechanics.JPG', 'public/assets/images/home/mechanics.JPG', 'assets/images/home/mechanics.JPG', 'assets/images/home/mechanics.JPG', 'image/jpeg', 'image', 382925, 'jpg', 1920, 1080, '22eaac753aaa53fb91570b6bfd7ef690c687a26e33e0a52646210bbbdf70c810', 'Students in automobile mechanics workshop diagnosing an engine at VJN Vocational Training Centre', 'Mechanics', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(67, 'ac1b7bdd-b57c-434e-bac1-6a56c07b1ee1', 'teenmothers.jpg', 'teenmothers.jpg', 'public/assets/images/home/teenmothers.jpg', 'assets/images/home/teenmothers.jpg', 'assets/images/home/teenmothers.jpg', 'image/jpeg', 'image', 243269, 'jpg', 1620, 1080, 'cd2c1dcfb269cb9b329d75c22bd176d27b6516943304755945310a592b92a2f8', 'Teenmothers', 'Teenmothers', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(68, 'e45836a8-f21e-4f5d-8d36-23b7c6bcedf2', 'watermarked_1O0A2694.jpeg', 'watermarked_1O0A2694.jpeg', 'public/assets/images/home/watermarked_1O0A2694.jpeg', 'assets/images/home/watermarked_1O0A2694.jpeg', 'assets/images/home/watermarked_1O0A2694.jpeg', 'image/jpeg', 'image', 309872, 'jpeg', 1618, 1080, 'de8a0993f669f6a153585edb3d79b12fc6ada91c0da2042ad07b68c66a2e0e3e', 'Watermarked 1O0A2694', 'Watermarked 1O0A2694', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:05', '2026-10-16 15:50:58'),
(69, '758256d0-7732-4187-b230-2dcd0669caf7', 'watermarked_1O0A6750.JPG', 'watermarked_1O0A6750.JPG', 'public/assets/images/home/watermarked_1O0A6750.JPG', 'assets/images/home/watermarked_1O0A6750.JPG', 'assets/images/home/watermarked_1O0A6750.JPG', 'image/png', 'image', 2820771, 'jpg', 1620, 1080, 'bcaa96018461f8ec9a1abab9d2afe16fd17b27eb672c954e9249e7e7e078b3d1', 'Watermarked 1O0A6750', 'Watermarked 1O0A6750', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(70, 'f408c5bc-fe34-4eeb-8588-42135dfd93a3', 'F52DR88W0AAeDFw.jpeg', 'F52DR88W0AAeDFw.jpeg', 'public/assets/images/home-slider/F52DR88W0AAeDFw.jpeg', 'assets/images/home-slider/F52DR88W0AAeDFw.jpeg', 'assets/images/home-slider/F52DR88W0AAeDFw.jpeg', 'image/jpeg', 'image', 213252, 'jpeg', 1280, 960, '4b145a9a5f73e9187c750bb4d2afb85923decb1bbb36ff5587c0fbcdce25350a', 'F52DR88W0AAeDFw', 'F52DR88W0AAeDFw', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(71, '7cb9d3cc-d139-4ab4-8e0d-3bd8b46b9229', 'F52DR8zWMAAiBdJ.jpeg', 'F52DR8zWMAAiBdJ.jpeg', 'public/assets/images/home-slider/F52DR8zWMAAiBdJ.jpeg', 'assets/images/home-slider/F52DR8zWMAAiBdJ.jpeg', 'assets/images/home-slider/F52DR8zWMAAiBdJ.jpeg', 'image/jpeg', 'image', 193691, 'jpeg', 1280, 960, '53e038f49935616a610d44e2179dfa206fbe333b997a4826e117f17be1ded272', 'F52DR8zWMAAiBdJ', 'F52DR8zWMAAiBdJ', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(72, '18e01853-2a08-4159-a1a0-3d95ddea6e4a', 'F6ivb8aXEAAg0jc.jpeg', 'F6ivb8aXEAAg0jc.jpeg', 'public/assets/images/home-slider/F6ivb8aXEAAg0jc.jpeg', 'assets/images/home-slider/F6ivb8aXEAAg0jc.jpeg', 'assets/images/home-slider/F6ivb8aXEAAg0jc.jpeg', 'image/jpeg', 'image', 454311, 'jpeg', 1620, 1080, '22777e17707c30cbdd2ae6a138164de1fc386a75a7aed232ca8a0c31f132f438', 'F6ivb8aXEAAg0jc', 'F6ivb8aXEAAg0jc', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(73, '84eb7aea-feff-4ab4-8cc3-4a5d9e48edfd', 'F6j72WcWoAA-I_s.jpeg', 'F6j72WcWoAA-I_s.jpeg', 'public/assets/images/home-slider/F6j72WcWoAA-I_s.jpeg', 'assets/images/home-slider/F6j72WcWoAA-I_s.jpeg', 'assets/images/home-slider/F6j72WcWoAA-I_s.jpeg', 'image/jpeg', 'image', 393290, 'jpeg', 1620, 1080, '3ffb8cfb57335ddcf3bb8ac12440330acfdf1979877b42267091d85af7e01597', 'F6j72WcWoAA I S', 'F6j72WcWoAA I S', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(74, 'aed771ef-ba9e-447b-a170-b96b312f80be', 'F6kwZHaWgAA__mA.jpeg', 'F6kwZHaWgAA__mA.jpeg', 'public/assets/images/home-slider/F6kwZHaWgAA__mA.jpeg', 'assets/images/home-slider/F6kwZHaWgAA__mA.jpeg', 'assets/images/home-slider/F6kwZHaWgAA__mA.jpeg', 'image/jpeg', 'image', 115949, 'jpeg', 960, 540, 'c37d31540f6fb9e20620d9dba1769e769c36ee0457617facf81dcdf34385966e', 'F6kwZHaWgAA MA', 'F6kwZHaWgAA MA', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(75, '04999dc8-42c9-4d3c-9dc4-d1798e975e07', 'F7CCQrkXIAAqApT.jpeg', 'F7CCQrkXIAAqApT.jpeg', 'public/assets/images/home-slider/F7CCQrkXIAAqApT.jpeg', 'assets/images/home-slider/F7CCQrkXIAAqApT.jpeg', 'assets/images/home-slider/F7CCQrkXIAAqApT.jpeg', 'image/jpeg', 'image', 216028, 'jpeg', 1280, 958, '988d31378abbb62853a2396b0526ac1ced7e5fb81d410fef363febf9bc310de7', 'F7CCQrkXIAAqApT', 'F7CCQrkXIAAqApT', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(76, '28a63a9c-8245-4323-a216-713783805794', 'FXod6NKUsAAKSLx.jpeg', 'FXod6NKUsAAKSLx.jpeg', 'public/assets/images/home-slider/FXod6NKUsAAKSLx.jpeg', 'assets/images/home-slider/FXod6NKUsAAKSLx.jpeg', 'assets/images/home-slider/FXod6NKUsAAKSLx.jpeg', 'image/jpeg', 'image', 69572, 'jpeg', 960, 432, '0d73c3a5f2b44ba2b9838149a437f44ac129aa7a6f7be276aa5b408f7d26c7c0', 'FXod6NKUsAAKSLx', 'FXod6NKUsAAKSLx', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(77, '0d2d2694-4982-4936-98a6-9824c2eb3f21', 'FYSTNICXoAEbvYb.jpeg', 'FYSTNICXoAEbvYb.jpeg', 'public/assets/images/home-slider/FYSTNICXoAEbvYb.jpeg', 'assets/images/home-slider/FYSTNICXoAEbvYb.jpeg', 'assets/images/home-slider/FYSTNICXoAEbvYb.jpeg', 'image/jpeg', 'image', 93455, 'jpeg', 840, 560, 'd4775fd28f45a715cd45def6bfdefd700b526301e594c0f1835429bd5d29faf4', 'FYSTNICXoAEbvYb', 'FYSTNICXoAEbvYb', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(78, 'f746a229-1cf6-4b73-ad7a-80350d1366f9', 'FdK_Lr9akAEYpKM.jpeg', 'FdK_Lr9akAEYpKM.jpeg', 'public/assets/images/home-slider/FdK_Lr9akAEYpKM.jpeg', 'assets/images/home-slider/FdK_Lr9akAEYpKM.jpeg', 'assets/images/home-slider/FdK_Lr9akAEYpKM.jpeg', 'image/jpeg', 'image', 152099, 'jpeg', 1024, 768, '309c422c0c431394537f73cfe6223b62391e6c130175a6615d974191a6db5000', 'FdK Lr9akAEYpKM', 'FdK Lr9akAEYpKM', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(79, '4df1936f-d497-42cd-8ca2-1b285cf9a9b5', 'FnUiJelWIAIk26g.jpeg', 'FnUiJelWIAIk26g.jpeg', 'public/assets/images/home-slider/FnUiJelWIAIk26g.jpeg', 'assets/images/home-slider/FnUiJelWIAIk26g.jpeg', 'assets/images/home-slider/FnUiJelWIAIk26g.jpeg', 'image/jpeg', 'image', 279178, 'jpeg', 1620, 1080, 'f3bebb700fac847b15aec9b3279190de960819b59d6733a52ab122732d65f8b9', 'FnUiJelWIAIk26g', 'FnUiJelWIAIk26g', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(80, '43635c16-6bf2-4af4-86cb-40deb9fa1cad', 'FrLp7bNWIAEhxTe.jpeg', 'FrLp7bNWIAEhxTe.jpeg', 'public/assets/images/home-slider/FrLp7bNWIAEhxTe.jpeg', 'assets/images/home-slider/FrLp7bNWIAEhxTe.jpeg', 'assets/images/home-slider/FrLp7bNWIAEhxTe.jpeg', 'image/jpeg', 'image', 418252, 'jpeg', 1620, 1080, '2b25aa2826f5104997f993a900634bb64e853763cf84f0c0ce9281a1f16345e2', 'FrLp7bNWIAEhxTe', 'FrLp7bNWIAEhxTe', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(81, '413d39ca-039c-4318-bcab-4554c9b6c6c4', 'GNuh5e4WEAAwI-R.jpeg', 'GNuh5e4WEAAwI-R.jpeg', 'public/assets/images/home-slider/GNuh5e4WEAAwI-R.jpeg', 'assets/images/home-slider/GNuh5e4WEAAwI-R.jpeg', 'assets/images/home-slider/GNuh5e4WEAAwI-R.jpeg', 'image/jpeg', 'image', 103814, 'jpeg', 1008, 756, '1ac8772ec0aec3c6fc79e5e31dcf8c8f3149b7116281d1e150197bdc23f43b70', 'GNuh5e4WEAAwI R', 'GNuh5e4WEAAwI R', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(82, 'f9f1f764-4382-485c-b0c8-8e325e5ebe4e', 'WhatsApp-Image-2022-12-25-at-16.28.10-pztsom970op3rjzrxu46klx8gxbkacqq6zp74ot6r4.jpeg', 'WhatsApp-Image-2022-12-25-at-16.28.10-pztsom970op3rjzrxu46klx8gxbkacqq6zp74ot6r4.jpeg', 'public/assets/images/home-slider/WhatsApp-Image-2022-12-25-at-16.28.10-pztsom970op3rjzrxu46klx8gxbkacqq6zp74ot6r4.jpeg', 'assets/images/home-slider/WhatsApp-Image-2022-12-25-at-16.28.10-pztsom970op3rjzrxu46klx8gxbkacqq6zp74ot6r4.jpeg', 'assets/images/home-slider/WhatsApp-Image-2022-12-25-at-16.28.10-pztsom970op3rjzrxu46klx8gxbkacqq6zp74ot6r4.jpeg', 'image/jpeg', 'image', 103376, 'jpeg', 800, 600, '6e40824daa30a08b3c7ef53326c13af824796506489bd560ab8fd5390f733569', 'WhatsApp Image 2022 12 25 At 16.28.10 Pztsom970op3rjzrxu46klx8gxbkacqq6zp74ot6r4', 'WhatsApp Image 2022 12 25 At 16.28.10 Pztsom970op3rjzrxu46klx8gxbkacqq6zp74ot6r4', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(83, '88fd911b-3cba-40e2-ac05-57fa3284a91e', 'economic.jpg', 'economic.jpg', 'public/assets/images/home-slider/economic.jpg', 'assets/images/home-slider/economic.jpg', 'assets/images/home-slider/economic.jpg', 'image/jpeg', 'image', 328939, 'jpg', 1440, 1080, '244a005a2db181dc28428ff816bc3021a96de12841cdf068604e7c1af4643890', 'Economic', 'Economic', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(84, 'a4690d5c-10d3-4ef0-a902-74fc62aee941', 'educ.JPG', 'educ.JPG', 'public/assets/images/home-slider/educ.JPG', 'assets/images/home-slider/educ.JPG', 'assets/images/home-slider/educ.JPG', 'image/jpeg', 'image', 252165, 'jpg', 1620, 1080, '2f07db5adb84ef147d811306271ef45e92b93d3904b67883757673f118aef80b', 'Educ', 'Educ', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(85, '62093261-681b-4280-9ea2-f9a2e550a921', 'educ2.jpg', 'educ2.jpg', 'public/assets/images/home-slider/educ2.jpg', 'assets/images/home-slider/educ2.jpg', 'assets/images/home-slider/educ2.jpg', 'image/jpeg', 'image', 259068, 'jpg', 1620, 1080, 'ce216b7010966b9a8003f4239d9f3211b446ce995d358c36ed96dac98544fb1d', 'Educ2', 'Educ2', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(86, '37db068a-dd47-4a38-9f07-1e184d23dc31', 'karate.JPG', 'karate.JPG', 'public/assets/images/home-slider/karate.JPG', 'assets/images/home-slider/karate.JPG', 'assets/images/home-slider/karate.JPG', 'image/jpeg', 'image', 247733, 'jpg', 1618, 1080, '88291e1b197226d117b5d26664ee19a8a2e55c4910bd6b316be7597721d9853c', 'Karate', 'Karate', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(87, '8d52123d-d9e5-4b89-a3c3-12f894a4acf7', 'meet.JPG', 'meet.JPG', 'public/assets/images/home-slider/meet.JPG', 'assets/images/home-slider/meet.JPG', 'assets/images/home-slider/meet.JPG', 'image/jpeg', 'image', 241999, 'jpg', 1620, 1080, 'ef5a2544d5cb0e47d6d39ef2bbb66a6f2f7d900d2afaf6cf962cb7f0d2020cc5', 'Meet', 'Meet', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(88, '3c6d3dfe-410e-4874-baff-a7ef073ccf85', 'minister.JPG', 'minister.JPG', 'public/assets/images/home-slider/minister.JPG', 'assets/images/home-slider/minister.JPG', 'assets/images/home-slider/minister.JPG', 'image/jpeg', 'image', 208862, 'jpg', 1620, 1080, '4fe6a520b62b58d379a1699ac7105113a80f56d4023724affceaf8227e5ddc59', 'Minister', 'Minister', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(89, '0eab1e21-0d6d-4c65-acd0-e31ed8a7d2cd', 'peace.jpg', 'peace.jpg', 'public/assets/images/home-slider/peace.jpg', 'assets/images/home-slider/peace.jpg', 'assets/images/home-slider/peace.jpg', 'image/jpeg', 'image', 312502, 'jpg', 1620, 1080, '2bea2851c653233f26672a49e47b59112b579cfadf068927eb1c51d6da559528', 'Peace', 'Peace', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(90, 'df01251c-7faf-46db-bb00-5d893f59a12d', 'peace2.jpg', 'peace2.jpg', 'public/assets/images/home-slider/peace2.jpg', 'assets/images/home-slider/peace2.jpg', 'assets/images/home-slider/peace2.jpg', 'image/jpeg', 'image', 278005, 'jpg', 1620, 1080, '1c45357d21c39f6d76d48888d7293fa5fe648e3e12ec59d4b12502834bfd979e', 'Peace2', 'Peace2', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(91, 'f3915f61-69b4-416c-9ebd-864e0ab7948a', 'peace3.jpg', 'peace3.jpg', 'public/assets/images/home-slider/peace3.jpg', 'assets/images/home-slider/peace3.jpg', 'assets/images/home-slider/peace3.jpg', 'image/jpeg', 'image', 211403, 'jpg', 1620, 1080, '990fb0036c53c4fd885f21e2866a00483f8bfa9910132868c0a57b4fb6503c02', 'Peace3', 'Peace3', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(92, 'ef049bef-4401-41e6-98dd-a5efb49c8ed9', 'peace4.jpg', 'peace4.jpg', 'public/assets/images/home-slider/peace4.jpg', 'assets/images/home-slider/peace4.jpg', 'assets/images/home-slider/peace4.jpg', 'image/jpeg', 'image', 465278, 'jpg', 1620, 1080, '2bf752f5225c2c2f08f5903612b8f7f3d8a4880a0087fae405fad6966c01acc5', 'Peace4', 'Peace4', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(93, '6a1fbbc2-3f08-4947-9238-3b09f2457065', 'players.JPG', 'players.JPG', 'public/assets/images/home-slider/players.JPG', 'assets/images/home-slider/players.JPG', 'assets/images/home-slider/players.JPG', 'image/jpeg', 'image', 350606, 'jpg', 1620, 1080, 'e03d5fba962357c6f8f8f54191e426b11ed39fad42e74e9785a78f9aa8fde2cb', 'Players', 'Players', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(94, '70fd25c3-03b5-496d-a686-c86dd0f0c6d3', 'psp.jpg', 'psp.jpg', 'public/assets/images/home-slider/psp.jpg', 'assets/images/home-slider/psp.jpg', 'assets/images/home-slider/psp.jpg', 'image/jpeg', 'image', 166607, 'jpg', 1080, 810, '0a5c4b083085f362efb738a574c0bc8663ba81a259564169c9d03194702d9d19', 'Psp', 'Psp', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(95, 'cda59167-b1ae-409a-8afd-e11a9ccacc07', 'slider4.JPG', 'slider4.JPG', 'public/assets/images/home-slider/slider4.JPG', 'assets/images/home-slider/slider4.JPG', 'assets/images/home-slider/slider4.JPG', 'image/jpeg', 'image', 388442, 'jpg', 1618, 1080, '6c3781531d002f22c6a17bd6db90b89f2d8274376508f58a78d683b0e51a16a9', 'Slider4', 'Slider4', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(96, 'fb0f3195-9c9e-48ec-a5dd-342ad21b55f7', 'trophy.JPG', 'trophy.JPG', 'public/assets/images/home-slider/trophy.JPG', 'assets/images/home-slider/trophy.JPG', 'assets/images/home-slider/trophy.JPG', 'image/jpeg', 'image', 217457, 'jpg', 1620, 1080, 'ee2795c4a30a10ee68da91e3cbb2d4209933792cae02a6a4597b66174385cc66', 'Trophy', 'Trophy', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(97, 'f72c20a5-47b5-4344-b170-72df3b7fbf04', 'youth.JPG', 'youth.JPG', 'public/assets/images/home-slider/youth.JPG', 'assets/images/home-slider/youth.JPG', 'assets/images/home-slider/youth.JPG', 'image/jpeg', 'image', 366614, 'jpg', 1620, 1080, '75c0c2843255cb4d9c9d1d878449d47defee5459cca50792e7fdbae2a5b8219c', 'Youth', 'Youth', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(98, '8ca179bf-8aba-41b3-ad0c-852c195602ed', 'youth2.JPG', 'youth2.JPG', 'public/assets/images/home-slider/youth2.JPG', 'assets/images/home-slider/youth2.JPG', 'assets/images/home-slider/youth2.JPG', 'image/jpeg', 'image', 264799, 'jpg', 1620, 1080, 'fc3ed140f8df44e7e188884996daf3fc7803b77d2107e00096a395d6da99a904', 'Youth2', 'Youth2', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(99, 'f6e992d1-1bc2-49cb-9bc4-89fc5b0056aa', 'youth3.jpg', 'youth3.jpg', 'public/assets/images/home-slider/youth3.jpg', 'assets/images/home-slider/youth3.jpg', 'assets/images/home-slider/youth3.jpg', 'image/jpeg', 'image', 265147, 'jpg', 1080, 720, 'cf61f7b3ed336509e260d90b06816731bff92cfb67b05540d448928a4a17b2bc', 'Youth3', 'Youth3', NULL, NULL, 8, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(100, '8b40a5ec-de57-4e84-8bae-beac2f1cafda', 'logo-white.png', 'logo-white.png', 'public/assets/images/logo-white.png', 'assets/images/logo-white.png', 'assets/images/logo-white.png', 'image/png', 'image', 227232, 'png', 512, 512, '079aa6d677fa0df5678481d947dd17d3d369317a1231841dd42361cf2577adac', 'Logo White', 'Logo White', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58');
INSERT INTO `media` (`id`, `uuid`, `original_name`, `stored_name`, `file_path`, `file_url`, `thumbnail_url`, `mime_type`, `file_type`, `file_size`, `extension`, `width`, `height`, `file_hash`, `alt_text`, `title`, `caption`, `description`, `folder_id`, `is_public`, `uploaded_by`, `deleted_at`, `deleted_by`, `created_at`, `updated_at`) VALUES
(101, '4b3d111f-03eb-4570-a57c-1ed3d9d5e6fc', 'logo.png', 'logo.png', 'public/assets/images/logo.png', 'assets/images/logo.png', 'assets/images/logo.png', 'image/png', 'image', 266455, 'png', 512, 512, 'c678302708c8995d859f78a0a3826abb1d379b6577ebbe6d57eb3301a5ab8673', 'Logo', 'Logo', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(102, 'f60133bb-ac8a-47c8-9f9e-0bdbab65cc14', 'og-image.png', 'og-image.png', 'public/assets/images/og-image.png', 'assets/images/og-image.png', 'assets/images/og-image.png', 'image/png', 'image', 137842, 'png', 1200, 630, '1cbb2b72e5ec36be820a57e036c12b8daeb561f5bb8a156469be77da2e5c8da7', 'Og Image', 'Og Image', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(103, '09339caa-428b-42cf-9029-3e557fea79e7', 'AFRICA NEW LIFE.jpg', 'AFRICA NEW LIFE.jpg', 'public/assets/images/partners/AFRICA NEW LIFE.jpg', 'assets/images/partners/AFRICA NEW LIFE.jpg', 'assets/images/partners/AFRICA NEW LIFE.jpg', 'image/jpeg', 'image', 14373, 'jpg', 448, 140, '51906032229596873aef7ee910482a9652c23ea15d384a7ca1fb17a45d4126f3', 'AFRICA NEW LIFE', 'AFRICA NEW LIFE', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(104, 'e2b9874d-5a53-4a57-9c56-3fb72a5d0a70', 'EDC.jpg', 'EDC.jpg', 'public/assets/images/partners/EDC.jpg', 'assets/images/partners/EDC.jpg', 'assets/images/partners/EDC.jpg', 'image/jpeg', 'image', 12454, 'jpg', 240, 210, 'bf9bcb31ed544a467771abf7323f27adf79c268a2bd41e5d77bc56b4139cab07', 'EDC', 'EDC', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(105, 'fc978262-82ba-43d0-9ff3-59551c482c4d', 'FERWABA.jpg', 'FERWABA.jpg', 'public/assets/images/partners/FERWABA.jpg', 'assets/images/partners/FERWABA.jpg', 'assets/images/partners/FERWABA.jpg', 'image/jpeg', 'image', 7845, 'jpg', 225, 225, '2fbba9d604dafa8b782440d6fee0f615bb189167d8d7c4ee474964dc3401c5a5', 'FERWABA', 'FERWABA', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(106, '28a0dc37-5a6e-4a71-97e0-bae6f95b9336', 'FERWAGY.jpg', 'FERWAGY.jpg', 'public/assets/images/partners/FERWAGY.jpg', 'assets/images/partners/FERWAGY.jpg', 'assets/images/partners/FERWAGY.jpg', 'image/jpeg', 'image', 11390, 'jpg', 225, 225, 'f2e327545dca45c0b3e84bb60def23455e8d8fd79a66bd6b41429673f5c1ab40', 'FERWAGY', 'FERWAGY', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(107, '00f35969-b41b-4b28-a560-4e99ce4d805b', 'GOPA.jpg', 'GOPA.jpg', 'public/assets/images/partners/GOPA.jpg', 'assets/images/partners/GOPA.jpg', 'assets/images/partners/GOPA.jpg', 'image/jpeg', 'image', 6368, 'jpg', 200, 200, 'e11f216c5411f03ce4c8a7b4fc59237a2ad4d964fd5977cb35cc872b904fb90f', 'GOPA', 'GOPA', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(108, '7d7dee86-f367-44b7-b8fa-a38c0d6ebd7d', 'LA MENNAIS.jpg', 'LA MENNAIS.jpg', 'public/assets/images/partners/LA MENNAIS.jpg', 'assets/images/partners/LA MENNAIS.jpg', 'assets/images/partners/LA MENNAIS.jpg', 'image/jpeg', 'image', 20044, 'jpg', 390, 283, 'f583b84b072b6f9b51ed29d8685d7380dc3fa690cb274dd23a1af7dff3dfcb86', 'LA MENNAIS', 'LA MENNAIS', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(109, '7adca224-407e-4b70-9654-826ddc596f35', 'MINISTRY OF SPORTS.jpg', 'MINISTRY OF SPORTS.jpg', 'public/assets/images/partners/MINISTRY OF SPORTS.jpg', 'assets/images/partners/MINISTRY OF SPORTS.jpg', 'assets/images/partners/MINISTRY OF SPORTS.jpg', 'image/jpeg', 'image', 23718, 'jpg', 448, 271, '6a40e792b0beb4f1a954299f63024e88633e259581b7a06f4cfe3fd2cfbe720b', 'MINISTRY OF SPORTS', 'MINISTRY OF SPORTS', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(110, 'eff7b2d7-df71-46ad-b088-851cac8019e2', 'MINIYOUTH.jpg', 'MINIYOUTH.jpg', 'public/assets/images/partners/MINIYOUTH.jpg', 'assets/images/partners/MINIYOUTH.jpg', 'assets/images/partners/MINIYOUTH.jpg', 'image/jpeg', 'image', 30310, 'jpg', 448, 196, '3c3c2fb1725f48ffc64204124d2eccc329170fcdf939be48b8e552d916a35950', 'MINIYOUTH', 'MINIYOUTH', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(111, '7c7da505-a7b7-49af-8fe3-5abd1594076e', 'MISEREOR.jpg', 'MISEREOR.jpg', 'public/assets/images/partners/MISEREOR.jpg', 'assets/images/partners/MISEREOR.jpg', 'assets/images/partners/MISEREOR.jpg', 'image/jpeg', 'image', 14194, 'jpg', 448, 137, '5e22a472ba1d9d3ad970c4c727cfd11686f7f37c7f73ee6ecd096e1a50a5f41b', 'MISEREOR', 'MISEREOR', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(112, '8a00394b-7544-49e3-8c48-a6286bfbe51e', 'MISEREOR.png', 'MISEREOR.png', 'public/assets/images/partners/MISEREOR.png', 'assets/images/partners/MISEREOR.png', 'assets/images/partners/MISEREOR.png', 'image/png', 'image', 48517, 'png', 1134, 347, '8a9d8586ae494d3bd6655ea26895bf891e1a69163f5d35c10e703abf4d43d64d', 'MISEREOR', 'MISEREOR', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(113, '23547275-0553-4798-ab2b-4e835ffc4791', 'NESA.jpg', 'NESA.jpg', 'public/assets/images/partners/NESA.jpg', 'assets/images/partners/NESA.jpg', 'assets/images/partners/NESA.jpg', 'image/jpeg', 'image', 13972, 'jpg', 336, 336, '0a499cd85ed57099e5cefe83f24a57b32a2fe2ab3231c8c14079f9fc0a828466', 'NESA', 'NESA', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(114, 'ec8301b0-b906-44ce-b05c-8b4565263df1', 'NYUNDO DIOCESE.jpg', 'NYUNDO DIOCESE.jpg', 'public/assets/images/partners/NYUNDO DIOCESE.jpg', 'assets/images/partners/NYUNDO DIOCESE.jpg', 'assets/images/partners/NYUNDO DIOCESE.jpg', 'image/jpeg', 'image', 20570, 'jpg', 225, 225, '78e90f83f2763b32d5a06bac78e1f918897070d94408bb63750e8657d7fb7714', 'NYUNDO DIOCESE', 'NYUNDO DIOCESE', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(115, '4e7d7d97-a8f2-4d03-a8fe-ac357fe22f85', 'RIGHT TO PLAY.jpg', 'RIGHT TO PLAY.jpg', 'public/assets/images/partners/RIGHT TO PLAY.jpg', 'assets/images/partners/RIGHT TO PLAY.jpg', 'assets/images/partners/RIGHT TO PLAY.jpg', 'image/jpeg', 'image', 22727, 'jpg', 448, 251, 'bf386b3cd559556e47b23dacd608c84c5a47e6ebbd9433a98b4868a667837a6f', 'RIGHT TO PLAY', 'RIGHT TO PLAY', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(116, '8467a4e8-134f-4c18-95c9-056ce2cc27a4', 'RWANDA KARATE.jpg', 'RWANDA KARATE.jpg', 'public/assets/images/partners/RWANDA KARATE.jpg', 'assets/images/partners/RWANDA KARATE.jpg', 'assets/images/partners/RWANDA KARATE.jpg', 'image/jpeg', 'image', 16313, 'jpg', 225, 225, '3267c453c47c1b67949ebcf67014aaa6889be9631d0dc7e797414b5ba90df419', 'RWANDA KARATE', 'RWANDA KARATE', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(117, '6527e382-f6b6-4d0c-8693-aaf4bf4cc05a', 'RWANDA TVET BOARD.jpg', 'RWANDA TVET BOARD.jpg', 'public/assets/images/partners/RWANDA TVET BOARD.jpg', 'assets/images/partners/RWANDA TVET BOARD.jpg', 'assets/images/partners/RWANDA TVET BOARD.jpg', 'image/jpeg', 'image', 20568, 'jpg', 448, 284, '467a05544fad8e4bd0f6f15802a377f69583b478af309e34ae830d2bc6069b98', 'RWANDA TVET BOARD', 'RWANDA TVET BOARD', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(118, '7ba04985-2d4c-479b-ad76-db4f853b8f5a', 'TERRE SANS FRONTIERE.jpg', 'TERRE SANS FRONTIERE.jpg', 'public/assets/images/partners/TERRE SANS FRONTIERE.jpg', 'assets/images/partners/TERRE SANS FRONTIERE.jpg', 'assets/images/partners/TERRE SANS FRONTIERE.jpg', 'image/jpeg', 'image', 20509, 'jpg', 448, 252, '02654f1bbe4c1036bff3f8583dad2adc2af881d2b16138604d457ec516ffe04c', 'TERRE SANS FRONTIERE', 'TERRE SANS FRONTIERE', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(119, 'f8873fe0-91bc-482b-b477-24e903251c56', 'UNHCR.jpg', 'UNHCR.jpg', 'public/assets/images/partners/UNHCR.jpg', 'assets/images/partners/UNHCR.jpg', 'assets/images/partners/UNHCR.jpg', 'image/jpeg', 'image', 28570, 'jpg', 336, 358, '8f094be03714f5318e15ad3ed8dc0b2663bf6ba25b0f9764ca7d5430a98fb9f6', 'UNHCR', 'UNHCR', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(120, '8e92a3f3-c99d-472f-a45a-e949b4a5517f', 'UNICEF.jpg', 'UNICEF.jpg', 'public/assets/images/partners/UNICEF.jpg', 'assets/images/partners/UNICEF.jpg', 'assets/images/partners/UNICEF.jpg', 'image/jpeg', 'image', 18140, 'jpg', 448, 108, 'adf932f9dbb2643d049f9f7ec5c47b99b48294aeb2096a2e35a23c70c9becf8d', 'UNICEF', 'UNICEF', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(121, '264253e6-28c2-41d3-97f7-4e626610f53d', 'UNPD.jpg', 'UNPD.jpg', 'public/assets/images/partners/UNPD.jpg', 'assets/images/partners/UNPD.jpg', 'assets/images/partners/UNPD.jpg', 'image/jpeg', 'image', 20207, 'jpg', 320, 157, 'ecc5b0c20d0c104bb788e4e06fb523a4e308e451fa91072eecd2c3667fa404cc', 'UNPD', 'UNPD', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(122, 'ab0d40cd-4faf-4ef9-93f4-400746ec72df', 'USAID.jpg', 'USAID.jpg', 'public/assets/images/partners/USAID.jpg', 'assets/images/partners/USAID.jpg', 'assets/images/partners/USAID.jpg', 'image/jpeg', 'image', 20352, 'jpg', 336, 336, 'cd71a42e2d774033df8d6560bd5db78061c77b82927a1b0d78e50f4d6db96450', 'USAID', 'USAID', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(123, '37ccad11-6738-40c6-b6fc-2582003c75ef', 'VJN_LOGO.png', 'VJN_LOGO.png', 'public/assets/images/partners/VJN_LOGO.png', 'assets/images/partners/VJN_LOGO.png', 'assets/images/partners/VJN_LOGO.png', 'image/png', 'image', 234764, 'png', 500, 500, '2f4662e6c8275344c7b733855c6344d962c451c16a188dd6b7098ab5f6bcaec5', 'VJN LOGO', 'VJN LOGO', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(124, '59add166-f32a-472a-bc27-52f84a3b4257', 'athletism.jpg', 'athletism.jpg', 'public/assets/images/partners/athletism.jpg', 'assets/images/partners/athletism.jpg', 'assets/images/partners/athletism.jpg', 'image/jpeg', 'image', 15275, 'jpg', 428, 149, '0533d2a5f5652faee2541d3e2adb41e0fe6e141efa89bc63a2f99c76e7894da4', 'Athletism', 'Athletism', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(125, '61d3b7e9-b1d1-4b13-a76d-1ebcd6db50e5', 'burera district.jpg', 'burera district.jpg', 'public/assets/images/partners/burera district.jpg', 'assets/images/partners/burera district.jpg', 'assets/images/partners/burera district.jpg', 'image/jpeg', 'image', 29308, 'jpg', 336, 336, '89d9406bbe9a6e873c4d82ac49dab4f3723b53ec9a3101267c66e2431180a468', 'Burera District', 'Burera District', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(126, '756b1c36-67d1-41d2-b3cc-0be0d8709861', 'care.jpg', 'care.jpg', 'public/assets/images/partners/care.jpg', 'assets/images/partners/care.jpg', 'assets/images/partners/care.jpg', 'image/jpeg', 'image', 18557, 'jpg', 448, 235, '4ded88913397cc956631b18c714438ddaff133dd37604d539a0fb14504cef544', 'Care', 'Care', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(127, 'bf6f329b-67c0-41bd-abf9-f19af14941fb', 'caritas.jpg', 'caritas.jpg', 'public/assets/images/partners/caritas.jpg', 'assets/images/partners/caritas.jpg', 'assets/images/partners/caritas.jpg', 'image/jpeg', 'image', 11522, 'jpg', 290, 124, 'a552ef644df47038cd6803ab74597c3e3ab6a7637ef0ef053a1ff01040bd5fd2', 'Caritas', 'Caritas', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(128, 'e125b9f7-64ca-43ed-abd7-e337ee4e87ad', 'crs.jpg', 'crs.jpg', 'public/assets/images/partners/crs.jpg', 'assets/images/partners/crs.jpg', 'assets/images/partners/crs.jpg', 'image/jpeg', 'image', 26830, 'jpg', 448, 293, 'bc66b11da25bf908fbc391591d52a38068f909e3c77c0ed971afbaef89cec0ed', 'Crs', 'Crs', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(129, '025b7812-fe57-49b9-a7dc-3c79b4e82798', 'eu.jpg', 'eu.jpg', 'public/assets/images/partners/eu.jpg', 'assets/images/partners/eu.jpg', 'assets/images/partners/eu.jpg', 'image/jpeg', 'image', 13302, 'jpg', 448, 299, 'ff99897b9bce2dc324c4b494ea861872f1aa07c112878f1684d1a3a45ae1f11f', 'Eu', 'Eu', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(130, '285ec417-7ada-4ec6-910a-231491d23d5d', 'ferwafa.jpg', 'ferwafa.jpg', 'public/assets/images/partners/ferwafa.jpg', 'assets/images/partners/ferwafa.jpg', 'assets/images/partners/ferwafa.jpg', 'image/jpeg', 'image', 21970, 'jpg', 336, 336, '54ee1926807753b16c83289060533e4121d41d12a792fd54d3e6e44d762f4676', 'Ferwafa', 'Ferwafa', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(131, '837fbd7d-f8f7-4563-9a0d-fc4811edce70', 'ferwahand.jpg', 'ferwahand.jpg', 'public/assets/images/partners/ferwahand.jpg', 'assets/images/partners/ferwahand.jpg', 'assets/images/partners/ferwahand.jpg', 'image/jpeg', 'image', 15035, 'jpg', 328, 154, '93b451c8e2dd5ae7d3a4561260602d157dca6f28df30e5e54bd15479d4bb6c57', 'Ferwahand', 'Ferwahand', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(132, 'b439fc3a-3470-4229-9563-f8e397dfd930', 'fhi.jpg', 'fhi.jpg', 'public/assets/images/partners/fhi.jpg', 'assets/images/partners/fhi.jpg', 'assets/images/partners/fhi.jpg', 'image/jpeg', 'image', 24285, 'jpg', 448, 331, '97b658468ca3de1fddb5fc594ee14b9ef33388c7943cd05ce1d1fb2a8ff98e60', 'Fhi', 'Fhi', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(133, 'a40e9d04-0a5c-4887-a944-b46838deb79e', 'fic.jpg', 'fic.jpg', 'public/assets/images/partners/fic.jpg', 'assets/images/partners/fic.jpg', 'assets/images/partners/fic.jpg', 'image/jpeg', 'image', 67529, 'jpg', 326, 448, 'a8c0b0a40fc3bb1a73117c00794e61ce3d564bf8d8260fa4ddff71bdfeccb428', 'Fic', 'Fic', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(134, 'db7886d6-1eea-4852-9f83-b4bddcdf976f', 'giz.jpg', 'giz.jpg', 'public/assets/images/partners/giz.jpg', 'assets/images/partners/giz.jpg', 'assets/images/partners/giz.jpg', 'image/jpeg', 'image', 16951, 'jpg', 428, 118, '69adbbd82063cf1323378fc3ebc8df4ea873be85f02d1fa5b6d831ab272d5ee6', 'Giz', 'Giz', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(135, '1c2094c9-60c2-4732-85e2-8e3cb1a87585', 'gold-youth.jpg', 'gold-youth.jpg', 'public/assets/images/partners/gold-youth.jpg', 'assets/images/partners/gold-youth.jpg', 'assets/images/partners/gold-youth.jpg', 'image/jpeg', 'image', 23341, 'jpg', 448, 317, '8605d86141459f79318acae77718b8431b249015d02fc1beb18990b68dae6fc0', 'Gold Youth', 'Gold Youth', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(136, '9438762d-d825-479a-acf2-fc4db576f743', 'govrw.jpg', 'govrw.jpg', 'public/assets/images/partners/govrw.jpg', 'assets/images/partners/govrw.jpg', 'assets/images/partners/govrw.jpg', 'image/jpeg', 'image', 44070, 'jpg', 336, 367, '8c9f5b3d275671c78b042e145787212153c34d48120bde4bdd47cbc02d82bced', 'Govrw', 'Govrw', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(137, '34189b1d-f236-4fcb-b44f-27e504aff712', 'imbuto.jpg', 'imbuto.jpg', 'public/assets/images/partners/imbuto.jpg', 'assets/images/partners/imbuto.jpg', 'assets/images/partners/imbuto.jpg', 'image/jpeg', 'image', 14608, 'jpg', 336, 336, 'bf7690573a9c194d5ea7e014dadd6b46d5a988a84b580babbda18d174f887115', 'Imbuto', 'Imbuto', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(138, '3bf51b49-40b1-4828-8537-0bb8edac1818', 'interpeace.jpg', 'interpeace.jpg', 'public/assets/images/partners/interpeace.jpg', 'assets/images/partners/interpeace.jpg', 'assets/images/partners/interpeace.jpg', 'image/jpeg', 'image', 22636, 'jpg', 411, 336, '1846984842dbbb6f383d859ad72c0f2ed7caf85e8d4243ad0d644adaa0dae3a9', 'Interpeace', 'Interpeace', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(139, '46989b54-c4e8-450c-a66c-3b4de1917304', 'kirehe district.jpg', 'kirehe district.jpg', 'public/assets/images/partners/kirehe district.jpg', 'assets/images/partners/kirehe district.jpg', 'assets/images/partners/kirehe district.jpg', 'image/jpeg', 'image', 28338, 'jpg', 336, 336, '5c7f4bda3718b87f9de5803132d0d295f2e51936151770ef5f8ba97babcf9b3b', 'Kirehe District', 'Kirehe District', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(140, '01a7be2b-37a8-42e4-ba4a-0c5983a9e9f8', 'pfr.jpg', 'pfr.jpg', 'public/assets/images/partners/pfr.jpg', 'assets/images/partners/pfr.jpg', 'assets/images/partners/pfr.jpg', 'image/jpeg', 'image', 11758, 'jpg', 429, 117, '7d1e63e660129b73679b0de146b7668c82d79acf06c45a4095f02fada6bb6b7d', 'Pfr', 'Pfr', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(141, '8be5f78c-f462-4c18-8d33-a8c9982cf4cd', 'pfr.png', 'pfr.png', 'public/assets/images/partners/pfr.png', 'assets/images/partners/pfr.png', 'assets/images/partners/pfr.png', 'image/png', 'image', 15579, 'png', 429, 117, 'fab59c890e11d52fb6a0734cfb0ae88bce641e4a8269e7d14026266100fc9a00', 'Pfr', 'Pfr', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(142, 'ba84af6b-d8a2-4a95-bc1f-345dc88929b3', 'rtb.jpg', 'rtb.jpg', 'public/assets/images/partners/rtb.jpg', 'assets/images/partners/rtb.jpg', 'assets/images/partners/rtb.jpg', 'image/jpeg', 'image', 21201, 'jpg', 448, 284, 'db9696abb44cfe1ed826232e46ee2a011b8c0e9f0c8ec50b3c1eb6dd44bbb975', 'Rtb', 'Rtb', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(143, '7ca152b0-2963-4b1f-b6fa-6208a07428d8', 'rwanda book mobile.jpg', 'rwanda book mobile.jpg', 'public/assets/images/partners/rwanda book mobile.jpg', 'assets/images/partners/rwanda book mobile.jpg', 'assets/images/partners/rwanda book mobile.jpg', 'image/jpeg', 'image', 8432, 'jpg', 190, 190, 'bd5a1bf214f10159f636200fbc9bd8df17fdfab180e5d47651b5daa7307347ac', 'Rwanda Book Mobile', 'Rwanda Book Mobile', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(144, '899040f0-3abc-45ca-9e4a-eff1c62a9696', 'vtc.jpg', 'vtc.jpg', 'public/assets/images/partners/vtc.jpg', 'assets/images/partners/vtc.jpg', 'assets/images/partners/vtc.jpg', 'image/jpeg', 'image', 36176, 'jpg', 343, 336, '49e4106c1c76c2f9476c0e7f8f539c435b7284e49df98d3701513e490f2de890', 'Vtc', 'Vtc', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(145, 'deacc10f-3500-4359-849f-8c0e6dbe5667', 'placeholder.svg', 'placeholder.svg', 'public/assets/images/placeholder.svg', 'assets/images/placeholder.svg', 'assets/images/placeholder.svg', 'image/svg+xml', 'image', 341, 'svg', NULL, NULL, '1868ef846b77a2b245813a53847014bd424657c4580da94b8b502df609f8a473', 'Placeholder', 'Placeholder', NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(146, 'e6bce3d0-2438-4d84-9b4d-943ed26893f4', '1O0A0313.JPG', '1O0A0313.JPG', 'public/assets/images/programs/culture/1O0A0313.JPG', 'assets/images/programs/culture/1O0A0313.JPG', 'assets/images/programs/culture/1O0A0313.JPG', 'image/jpeg', 'image', 59630, 'jpg', 448, 299, 'ab9da0f1e0dd7a946cc301579420e6a1c64b3f59bfc4368e27c9b7537762d526', '1O0A0313', '1O0A0313', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(147, '08d3da08-281e-449d-8ef4-3ce8a43635e6', 'Gh-i0JOWMAEZ4vb.jpg', 'Gh-i0JOWMAEZ4vb.jpg', 'public/assets/images/programs/culture/Gh-i0JOWMAEZ4vb.jpg', 'assets/images/programs/culture/Gh-i0JOWMAEZ4vb.jpg', 'assets/images/programs/culture/Gh-i0JOWMAEZ4vb.jpg', 'image/jpeg', 'image', 49906, 'jpg', 448, 297, '502de87020f44356b6cfd0ae469e1b90c86befaf6f7b5dacdb9490e416a9ccd8', 'Gh I0JOWMAEZ4vb', 'Gh I0JOWMAEZ4vb', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(148, '8bfc0fa7-9577-4b83-a82a-cb065f10f3a3', 'Glid0MGXcAAw53H.jpg', 'Glid0MGXcAAw53H.jpg', 'public/assets/images/programs/culture/Glid0MGXcAAw53H.jpg', 'assets/images/programs/culture/Glid0MGXcAAw53H.jpg', 'assets/images/programs/culture/Glid0MGXcAAw53H.jpg', 'image/jpeg', 'image', 29843, 'jpg', 448, 202, '14862510a16b1c73218a3c156c6ded9290f573e27a8a69ee4cd74a9b853d7ff2', 'Glid0MGXcAAw53H', 'Glid0MGXcAAw53H', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(149, 'fab69b8d-3f3e-4e62-be83-03b820137087', 'GpTA0d9XQAE0C1G.jpg', 'GpTA0d9XQAE0C1G.jpg', 'public/assets/images/programs/culture/GpTA0d9XQAE0C1G.jpg', 'assets/images/programs/culture/GpTA0d9XQAE0C1G.jpg', 'assets/images/programs/culture/GpTA0d9XQAE0C1G.jpg', 'image/jpeg', 'image', 35077, 'jpg', 336, 336, 'e3f12d85d729421ecbd206774f29f31b952ea5c979ac2308aff4b44ecddbcdad', 'GpTA0d9XQAE0C1G', 'GpTA0d9XQAE0C1G', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(150, '3d502d6a-2470-4d28-89a4-eba37a99fd0a', 'Gh-xLWqWAAAmBDa.jpg', 'Gh-xLWqWAAAmBDa.jpg', 'public/assets/images/programs/economic/Gh-xLWqWAAAmBDa.jpg', 'assets/images/programs/economic/Gh-xLWqWAAAmBDa.jpg', 'assets/images/programs/economic/Gh-xLWqWAAAmBDa.jpg', 'image/jpeg', 'image', 45902, 'jpg', 448, 299, 'e2cfb7eae13c40ad02ccc62ba59285985e8989bf81717b38e7e60b0ec4b61556', 'Gh XLWqWAAAmBDa', 'Gh XLWqWAAAmBDa', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(151, '34aa1e04-aac2-44b2-ae62-c2a0421b815c', 'Gh-xYUVXoAAsibq.jpg', 'Gh-xYUVXoAAsibq.jpg', 'public/assets/images/programs/economic/Gh-xYUVXoAAsibq.jpg', 'assets/images/programs/economic/Gh-xYUVXoAAsibq.jpg', 'assets/images/programs/economic/Gh-xYUVXoAAsibq.jpg', 'image/jpeg', 'image', 37809, 'jpg', 448, 299, 'd600edb72d37ddfc01204b28e1b25284d50ba881d3a277478e54fb985491b37d', 'Gh XYUVXoAAsibq', 'Gh XYUVXoAAsibq', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(152, '6ac1514f-f7f6-4d26-9fb9-e959037263aa', 'GnDauSwXsAAZvWa.jpg', 'GnDauSwXsAAZvWa.jpg', 'public/assets/images/programs/education/GnDauSwXsAAZvWa.jpg', 'assets/images/programs/education/GnDauSwXsAAZvWa.jpg', 'assets/images/programs/education/GnDauSwXsAAZvWa.jpg', 'image/jpeg', 'image', 42061, 'jpg', 448, 299, '21b46d95b5f2c9a7bdcc89b5178591a90f030db58ac3a2c94dfd185758e7d869', 'GnDauSwXsAAZvWa', 'GnDauSwXsAAZvWa', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(153, 'ebcfe8d6-4fcf-4ad7-9d47-ef30a4c80e12', 'Gnh0FaRXQAALOH1.jpg', 'Gnh0FaRXQAALOH1.jpg', 'public/assets/images/programs/education/Gnh0FaRXQAALOH1.jpg', 'assets/images/programs/education/Gnh0FaRXQAALOH1.jpg', 'assets/images/programs/education/Gnh0FaRXQAALOH1.jpg', 'image/jpeg', 'image', 41041, 'jpg', 448, 299, '82cbba4dccc8355f41c424adceac569a51602f65a18cdf64921d80ebf4e711be', 'Gnh0FaRXQAALOH1', 'Gnh0FaRXQAALOH1', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(154, '51acc7b7-0ae8-4b48-aa1a-8adde9fc4728', 'Gnh0KBQXoAAbPOP.jpg', 'Gnh0KBQXoAAbPOP.jpg', 'public/assets/images/programs/education/Gnh0KBQXoAAbPOP.jpg', 'assets/images/programs/education/Gnh0KBQXoAAbPOP.jpg', 'assets/images/programs/education/Gnh0KBQXoAAbPOP.jpg', 'image/jpeg', 'image', 34126, 'jpg', 448, 299, '07de18b0ab200f8d1bc2f83e609b97a19d3ebbd0bd3584bc7a3eb40681d13d92', 'Gnh0KBQXoAAbPOP', 'Gnh0KBQXoAAbPOP', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(155, '0b139eaf-23af-4ecb-9747-2a26c81ba6f2', 'Gnh0bXIXMAA_qFx.jpg', 'Gnh0bXIXMAA_qFx.jpg', 'public/assets/images/programs/education/Gnh0bXIXMAA_qFx.jpg', 'assets/images/programs/education/Gnh0bXIXMAA_qFx.jpg', 'assets/images/programs/education/Gnh0bXIXMAA_qFx.jpg', 'image/jpeg', 'image', 34230, 'jpg', 448, 299, '92037bd105745fdb2440e492dc2817552529be666d63b59bc66c1efa38b8d52e', 'Gnh0bXIXMAA QFx', 'Gnh0bXIXMAA QFx', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(156, 'ff7a4c48-6a5f-4573-8990-039238d38e27', 'Gnh0g6MXgAAT-b4.jpg', 'Gnh0g6MXgAAT-b4.jpg', 'public/assets/images/programs/education/Gnh0g6MXgAAT-b4.jpg', 'assets/images/programs/education/Gnh0g6MXgAAT-b4.jpg', 'assets/images/programs/education/Gnh0g6MXgAAT-b4.jpg', 'image/jpeg', 'image', 31906, 'jpg', 448, 299, 'ccc82f6b4425c5e7f7c21d99e163b9b5fd5421e79acf4f26fbd9fa1b9023820a', 'Gnh0g6MXgAAT B4', 'Gnh0g6MXgAAT B4', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(157, '63afa6fd-73cf-40f6-8ece-070228429c97', 'IMG_9352.JPG', 'IMG_9352.JPG', 'public/assets/images/programs/education/IMG_9352.JPG', 'assets/images/programs/education/IMG_9352.JPG', 'assets/images/programs/education/IMG_9352.JPG', 'image/jpeg', 'image', 53163, 'jpg', 448, 299, '168f8ef0d66c5303ad6ae5bcfe744b726f70e882e3d91e9b2f9f067ee8113ba9', 'IMG 9352', 'IMG 9352', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(163, '238f08bd-e94f-40bd-b51d-ac685110f888', 'IMG_9524.JPG', 'IMG_9524.JPG', 'public/assets/images/programs/education/IMG_9524.JPG', 'assets/images/programs/education/IMG_9524.JPG', 'assets/images/programs/education/IMG_9524.JPG', 'image/jpeg', 'image', 54081, 'jpg', 448, 299, 'e2ab646eee205b053a02ba387060b056de7b2b73c44ebcd57c20835ed8083bff', 'IMG 9524', 'IMG 9524', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(164, 'ef49c41a-bd81-42a3-bef4-838aa528775a', 'IMG_9525.JPG', 'IMG_9525.JPG', 'public/assets/images/programs/education/IMG_9525.JPG', 'assets/images/programs/education/IMG_9525.JPG', 'assets/images/programs/education/IMG_9525.JPG', 'image/jpeg', 'image', 55588, 'jpg', 448, 299, 'ee50d072a6a3f00d4280b810a1b6122b32c7aceb79bfec12553c9c567b4ea348', 'IMG 9525', 'IMG 9525', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(165, '03946d1a-8e8d-4de4-8887-a26090d0b3ce', 'Ge_d2rJWIAEA3f5.jpg', 'Ge_d2rJWIAEA3f5.jpg', 'public/assets/images/programs/health/Ge_d2rJWIAEA3f5.jpg', 'assets/images/programs/health/Ge_d2rJWIAEA3f5.jpg', 'assets/images/programs/health/Ge_d2rJWIAEA3f5.jpg', 'image/jpeg', 'image', 40899, 'jpg', 448, 299, 'e09754135441242b84a024d822fde7cb13a8388f4f7a945ae111ab9e16cf67ef', 'Ge D2rJWIAEA3f5', 'Ge D2rJWIAEA3f5', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(166, 'ea2e3d11-0250-49ab-a353-278e2538bee2', 'GmeYhoTWUAA5Okb.jpg', 'GmeYhoTWUAA5Okb.jpg', 'public/assets/images/programs/health/GmeYhoTWUAA5Okb.jpg', 'assets/images/programs/health/GmeYhoTWUAA5Okb.jpg', 'assets/images/programs/health/GmeYhoTWUAA5Okb.jpg', 'image/jpeg', 'image', 33940, 'jpg', 448, 299, 'e49fe0f04f180f75c88f7938ae5cc79d108e2a556b43798bb2075eb67fca5e67', 'GmeYhoTWUAA5Okb', 'GmeYhoTWUAA5Okb', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(167, '4e05a42a-01da-4ae9-9a1c-bcf37fb828f7', 'Gq_e_iDXgAAX6xa.jpg', 'Gq_e_iDXgAAX6xa.jpg', 'public/assets/images/programs/health/Gq_e_iDXgAAX6xa.jpg', 'assets/images/programs/health/Gq_e_iDXgAAX6xa.jpg', 'assets/images/programs/health/Gq_e_iDXgAAX6xa.jpg', 'image/jpeg', 'image', 58085, 'jpg', 448, 299, 'f3f57aedc3c56268f56223f2e1d8720c6014e8d5fe43800669d0b1e1baabb251', 'Gq E IDXgAAX6xa', 'Gq E IDXgAAX6xa', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(168, 'de81a102-0222-45cc-9c69-a23db853122f', 'Gq_e_owXEAENemn.jpg', 'Gq_e_owXEAENemn.jpg', 'public/assets/images/programs/health/Gq_e_owXEAENemn.jpg', 'assets/images/programs/health/Gq_e_owXEAENemn.jpg', 'assets/images/programs/health/Gq_e_owXEAENemn.jpg', 'image/jpeg', 'image', 41645, 'jpg', 414, 336, '52150cba0151e382d2f99e76e4c468244069eea41e6b2bdd93ece391052dd350', 'Gq E OwXEAENemn', 'Gq E OwXEAENemn', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(169, '00440f37-ee82-44f5-9d2f-61053862eb85', '1O0A6653.JPG', '1O0A6653.JPG', 'public/assets/images/programs/peace/1O0A6653.JPG', 'assets/images/programs/peace/1O0A6653.JPG', 'assets/images/programs/peace/1O0A6653.JPG', 'image/jpeg', 'image', 51346, 'jpg', 448, 299, '7fa8d567a0861c71080e59b18cc7466920401f4b75762efe5fad6484d9211e30', '1O0A6653', '1O0A6653', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(170, '598fcb61-0e75-41e6-981f-b123e36d5193', 'Gh-i0xUXEAYDus1.jpg', 'Gh-i0xUXEAYDus1.jpg', 'public/assets/images/programs/peace/Gh-i0xUXEAYDus1.jpg', 'assets/images/programs/peace/Gh-i0xUXEAYDus1.jpg', 'assets/images/programs/peace/Gh-i0xUXEAYDus1.jpg', 'image/jpeg', 'image', 18570, 'jpg', 448, 212, '6cd153b0673d64ccd1622361c23b8576d04bc95818957fca1f81ed77720cc53c', 'Gh I0xUXEAYDus1', 'Gh I0xUXEAYDus1', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(171, '2110cc2d-6f44-4fdf-9106-070a8ec70727', 'IMG_9084.JPG', 'IMG_9084.JPG', 'public/assets/images/programs/peace/IMG_9084.JPG', 'assets/images/programs/peace/IMG_9084.JPG', 'assets/images/programs/peace/IMG_9084.JPG', 'image/jpeg', 'image', 52646, 'jpg', 448, 299, '8c0b5f041ae77096bc35e7eb51615f4998a3f3a939196ca661893c562e517e74', 'IMG 9084', 'IMG 9084', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(172, 'ed275133-9b36-4565-b0f9-a8bd5e7571e4', 'IMG_9336.JPG', 'IMG_9336.JPG', 'public/assets/images/programs/peace/IMG_9336.JPG', 'assets/images/programs/peace/IMG_9336.JPG', 'assets/images/programs/peace/IMG_9336.JPG', 'image/jpeg', 'image', 45819, 'jpg', 448, 299, '0332d5756a7847a4a5a429afecff9d0b3152dd6530b8760c1bf757e405cb5e92', 'IMG 9336', 'IMG 9336', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(173, '32b36506-bc3c-436a-9af4-78bf233f9137', '1O0A0322.JPG', '1O0A0322.JPG', 'public/assets/images/programs/sport/1O0A0322.JPG', 'assets/images/programs/sport/1O0A0322.JPG', 'assets/images/programs/sport/1O0A0322.JPG', 'image/jpeg', 'image', 54463, 'jpg', 448, 299, 'bab53f270cddcac51eafc54da63b8bd869eed5b49afa597706074d3ab9c42265', '1O0A0322', '1O0A0322', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(174, '0aff8ca0-ad07-460e-83c9-70f55d7065d4', 'GkjHL0GWoAAVjfN.jpg', 'GkjHL0GWoAAVjfN.jpg', 'public/assets/images/programs/sport/GkjHL0GWoAAVjfN.jpg', 'assets/images/programs/sport/GkjHL0GWoAAVjfN.jpg', 'assets/images/programs/sport/GkjHL0GWoAAVjfN.jpg', 'image/jpeg', 'image', 36316, 'jpg', 448, 299, 'e0761bc279dbd940efe526b681e63c4b9b3892b48980f1fbbcedffbad08b4ebd', 'GkjHL0GWoAAVjfN', 'GkjHL0GWoAAVjfN', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(175, 'f9b791a4-654d-46ab-ae51-95ff1a7e2d73', 'GkjHLzpXoAANHgn.jpg', 'GkjHLzpXoAANHgn.jpg', 'public/assets/images/programs/sport/GkjHLzpXoAANHgn.jpg', 'assets/images/programs/sport/GkjHLzpXoAANHgn.jpg', 'assets/images/programs/sport/GkjHLzpXoAANHgn.jpg', 'image/jpeg', 'image', 38573, 'jpg', 448, 299, '04489c6d25c6f2fbbe0c5de8c69352db45938572f9e3ce4bd29e3834bfb29a1f', 'GkjHLzpXoAANHgn', 'GkjHLzpXoAANHgn', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(176, 'ed8ac163-10f6-489f-ac8d-2f8ca342ac2e', 'GkjHLzrXAAAZlR8.jpg', 'GkjHLzrXAAAZlR8.jpg', 'public/assets/images/programs/sport/GkjHLzrXAAAZlR8.jpg', 'assets/images/programs/sport/GkjHLzrXAAAZlR8.jpg', 'assets/images/programs/sport/GkjHLzrXAAAZlR8.jpg', 'image/jpeg', 'image', 35347, 'jpg', 448, 299, 'd3206f5ac34b2d1dba45b46e1c2d4082dc51dc6afb9cfbf9cb92515c184a9311', 'GkjHLzrXAAAZlR8', 'GkjHLzrXAAAZlR8', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(177, '478fd537-d851-406b-bba5-61f22bd821ec', 'GqE-RSwWkAEVncq.jpg', 'GqE-RSwWkAEVncq.jpg', 'public/assets/images/programs/sport/GqE-RSwWkAEVncq.jpg', 'assets/images/programs/sport/GqE-RSwWkAEVncq.jpg', 'assets/images/programs/sport/GqE-RSwWkAEVncq.jpg', 'image/jpeg', 'image', 47626, 'jpg', 448, 297, '23571d77f67c6dad2668d9fc5d5116651af56c3e98995b74fcb038da6acbfa59', 'GqE RSwWkAEVncq', 'GqE RSwWkAEVncq', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(178, 'ba2844e9-2b48-4011-a533-8c220284e640', 'GqE-RSxWEAEUqod.jpg', 'GqE-RSxWEAEUqod.jpg', 'public/assets/images/programs/sport/GqE-RSxWEAEUqod.jpg', 'assets/images/programs/sport/GqE-RSxWEAEUqod.jpg', 'assets/images/programs/sport/GqE-RSxWEAEUqod.jpg', 'image/jpeg', 'image', 36988, 'jpg', 448, 297, '3d50789094729ec3f8ca7b19d58f3ada0fa335b6e0ddd91667ef595a2df9fecd', 'GqE RSxWEAEUqod', 'GqE RSxWEAEUqod', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(179, '4cb3bd41-ade0-4db0-862f-3126705986cb', 'GqE-RSyXsAAmZAY.jpg', 'GqE-RSyXsAAmZAY.jpg', 'public/assets/images/programs/sport/GqE-RSyXsAAmZAY.jpg', 'assets/images/programs/sport/GqE-RSyXsAAmZAY.jpg', 'assets/images/programs/sport/GqE-RSyXsAAmZAY.jpg', 'image/jpeg', 'image', 48747, 'jpg', 448, 297, '981dadd676eb68f9069fc080aeeb1623fff86e6cc60bc45730b784808376c164', 'GqE RSyXsAAmZAY', 'GqE RSyXsAAmZAY', NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(180, '21ee502b-0fbd-4fd9-a67e-993c5fce238d', 'Adia AKABIBI.JPG', 'Adia AKABIBI.JPG', 'public/assets/images/staff/Adia AKABIBI.JPG', 'assets/images/staff/Adia AKABIBI.JPG', 'assets/images/staff/Adia AKABIBI.JPG', 'image/jpeg', 'image', 76118, 'jpg', 681, 800, '1a3cfdf99ea5bca52735e53d1128c2a7b697fc2462e1888eb58e81486c357485', 'Adia AKABIBI', 'Adia AKABIBI', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(181, 'e4b6b094-ccd1-433b-8d60-1882321f49ad', 'BR HASHAKIMANA ADRIEN.JPG', 'BR HASHAKIMANA ADRIEN.JPG', 'public/assets/images/staff/BR HASHAKIMANA ADRIEN.JPG', 'assets/images/staff/BR HASHAKIMANA ADRIEN.JPG', 'assets/images/staff/BR HASHAKIMANA ADRIEN.JPG', 'image/jpeg', 'image', 29934, 'jpg', 714, 800, '5afea1f6fa23a540c3f966fff1c8baba6b3d1511a41ea054cba8ad47008685ac', 'BR HASHAKIMANA ADRIEN', 'BR HASHAKIMANA ADRIEN', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(182, 'c159bcaa-2128-4f8d-bb81-525b9d670b9d', 'Br. Adrien HASHAKIMANA.png', 'Br. Adrien HASHAKIMANA.png', 'public/assets/images/staff/Br. Adrien HASHAKIMANA.png', 'assets/images/staff/Br. Adrien HASHAKIMANA.png', 'assets/images/staff/Br. Adrien HASHAKIMANA.png', 'image/png', 'image', 8644, 'png', 66, 85, '83f3f1a2e9aebdf5a332de802c0ff3daba44c47e9643aa6b3b3f4f99aa9c8f46', 'Br. Adrien HASHAKIMANA', 'Br. Adrien HASHAKIMANA', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(183, 'b40f1016-c8c2-4670-b8e3-bcbb064eb18f', 'Br._HAGENIMANA_Jean_De_Dieu.png', 'Br._HAGENIMANA_Jean_De_Dieu.png', 'public/assets/images/staff/Br._HAGENIMANA_Jean_De_Dieu.png', 'assets/images/staff/Br._HAGENIMANA_Jean_De_Dieu.png', 'assets/images/staff/Br._HAGENIMANA_Jean_De_Dieu.png', 'image/png', 'image', 89888, 'png', 261, 292, 'a449670847cd5defa6f1f1568085319569592adc05677898fc372e357151b646', 'Br. HAGENIMANA Jean De Dieu', 'Br. HAGENIMANA Jean De Dieu', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(184, 'e6213557-4239-47a5-99e0-f65e0c930d73', 'DUSENGIMANA_Theogene.png', 'DUSENGIMANA_Theogene.png', 'public/assets/images/staff/DUSENGIMANA_Theogene.png', 'assets/images/staff/DUSENGIMANA_Theogene.png', 'assets/images/staff/DUSENGIMANA_Theogene.png', 'image/png', 'image', 89469, 'png', 278, 292, '0324dc576592a4129b5f563cfb9566a4bfb9c634d95b514a972ac2a510cb1b06', 'DUSENGIMANA Theogene', 'DUSENGIMANA Theogene', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(185, 'e58cf5ae-2654-4f66-a1e9-322ad633a4d4', 'Delphine VUGUZIGA.png', 'Delphine VUGUZIGA.png', 'public/assets/images/staff/Delphine VUGUZIGA.png', 'assets/images/staff/Delphine VUGUZIGA.png', 'assets/images/staff/Delphine VUGUZIGA.png', 'image/png', 'image', 544293, 'png', 680, 800, '06bb800aeaa439d56beacb7670bb79f3bae9e4e31c8ccff1d8792dbdab5d68ad', 'Delphine VUGUZIGA', 'Delphine VUGUZIGA', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(186, '1847235a-bc73-4775-b841-170907e78d37', 'Diane IRADUKUNDA.png', 'Diane IRADUKUNDA.png', 'public/assets/images/staff/Diane IRADUKUNDA.png', 'assets/images/staff/Diane IRADUKUNDA.png', 'assets/images/staff/Diane IRADUKUNDA.png', 'image/png', 'image', 591210, 'png', 635, 800, 'f9dd4dd6a496c26efc1d40f4158f39ecf637ba7e5968b93c4ad6f9b2b10b74a9', 'Diane IRADUKUNDA', 'Diane IRADUKUNDA', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(187, 'b9130c49-9610-4149-87bc-6bba40d3d11e', 'Executive Director.JPG', 'Executive Director.JPG', 'public/assets/images/staff/Executive Director.JPG', 'assets/images/staff/Executive Director.JPG', 'assets/images/staff/Executive Director.JPG', 'image/jpeg', 'image', 63673, 'jpg', 725, 800, 'fa03ae832e44b713397d8b6b0dc56e27471243d678d480a91e4fcadca86641bc', 'Executive Director', 'Executive Director', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(188, 'bb6ff84f-6239-4916-9e1a-54b267f0d42a', 'Faustin-QuatreMoteurs.png', 'Faustin-QuatreMoteurs.png', 'public/assets/images/staff/Faustin-QuatreMoteurs.png', 'assets/images/staff/Faustin-QuatreMoteurs.png', 'assets/images/staff/Faustin-QuatreMoteurs.png', 'image/png', 'image', 141022, 'png', 326, 343, '47faf159822b36468c356bc68e4a1442e99ae54f2698e178811d3e0101df6608', 'Faustin QuatreMoteurs', 'Faustin QuatreMoteurs', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(189, 'b949d79d-a449-493f-9f24-e438e9a3eacc', 'HABIYAREMYE_Callixte.png', 'HABIYAREMYE_Callixte.png', 'public/assets/images/staff/HABIYAREMYE_Callixte.png', 'assets/images/staff/HABIYAREMYE_Callixte.png', 'assets/images/staff/HABIYAREMYE_Callixte.png', 'image/png', 'image', 133278, 'png', 335, 364, 'b1f6a4b7c2a82dbc7f0e9519d18cb2a54f6421622951c6837addd61d08185000', 'HABIYAREMYE Callixte', 'HABIYAREMYE Callixte', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(190, 'd345c135-2840-40c9-9c68-bb7c079bd04c', 'ICYITEGETSE Victoire.png', 'ICYITEGETSE Victoire.png', 'public/assets/images/staff/ICYITEGETSE Victoire.png', 'assets/images/staff/ICYITEGETSE Victoire.png', 'assets/images/staff/ICYITEGETSE Victoire.png', 'image/png', 'image', 472013, 'png', 639, 800, '7adeb60bb6ea01b8008abf4c742bc172a1adc4d16ce8f365f10ce21d56ff64c4', 'ICYITEGETSE Victoire', 'ICYITEGETSE Victoire', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(191, 'a0ed810a-cedb-40f3-b836-5df7a4a63c48', 'IGIRANEZA Valentine.jpeg', 'IGIRANEZA Valentine.jpeg', 'public/assets/images/staff/IGIRANEZA Valentine.jpeg', 'assets/images/staff/IGIRANEZA Valentine.jpeg', 'assets/images/staff/IGIRANEZA Valentine.jpeg', 'image/jpeg', 'image', 39622, 'jpeg', 709, 800, 'a81cddebfecf153e6adbb4a69d6a02d20f066667a96e55a943a97e845343b802', 'IGIRANEZA Valentine', 'IGIRANEZA Valentine', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(192, 'c41b5ace-d215-4536-8927-f3aaa71b3f57', 'IMANANTIRENGANYA Venant.jpg', 'IMANANTIRENGANYA Venant.jpg', 'public/assets/images/staff/IMANANTIRENGANYA Venant.jpg', 'assets/images/staff/IMANANTIRENGANYA Venant.jpg', 'assets/images/staff/IMANANTIRENGANYA Venant.jpg', 'image/jpeg', 'image', 47855, 'jpg', 637, 800, 'de4e88ae7730d542a71596f75546c64d97f16e12aa76810a0840941353f8a531', 'IMANANTIRENGANYA Venant', 'IMANANTIRENGANYA Venant', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(193, '577462dd-3fbe-4089-a5a2-c3a665118c5a', 'IRADUKUNDA Diane.jpg', 'IRADUKUNDA Diane.jpg', 'public/assets/images/staff/IRADUKUNDA Diane.jpg', 'assets/images/staff/IRADUKUNDA Diane.jpg', 'assets/images/staff/IRADUKUNDA Diane.jpg', 'image/jpeg', 'image', 52078, 'jpg', 574, 685, '23e82af688049761edf2b6e7bf9860487c78d07d705484268cc6920e02edcac3', 'IRADUKUNDA Diane', 'IRADUKUNDA Diane', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(194, 'b08d3354-fd33-4e49-8838-c02e15a782f2', 'IRADUKUNDA_Emmanuel.png', 'IRADUKUNDA_Emmanuel.png', 'public/assets/images/staff/IRADUKUNDA_Emmanuel.png', 'assets/images/staff/IRADUKUNDA_Emmanuel.png', 'assets/images/staff/IRADUKUNDA_Emmanuel.png', 'image/png', 'image', 104542, 'png', 305, 342, 'e164fc5f38f02d4020350509354ccb61b3de76e42c4998411f8ed3b6b6474608', 'IRADUKUNDA Emmanuel', 'IRADUKUNDA Emmanuel', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(195, '04905f3b-dfa5-4d71-a458-6254bf163514', 'ISHIMWE Gisele.jpeg', 'ISHIMWE Gisele.jpeg', 'public/assets/images/staff/ISHIMWE Gisele.jpeg', 'assets/images/staff/ISHIMWE Gisele.jpeg', 'assets/images/staff/ISHIMWE Gisele.jpeg', 'image/jpeg', 'image', 23894, 'jpeg', 582, 550, '0f286c12e2e019b3f91d0d1527fc540099e7a8f6b1bc618d4b642e5ec3ed98da', 'ISHIMWE Gisele', 'ISHIMWE Gisele', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:06', '2026-10-16 15:50:58'),
(196, '4b41ffd8-dce2-4e72-8926-6e05165673fb', 'ISHIMWE Gisele.png', 'ISHIMWE Gisele.png', 'public/assets/images/staff/ISHIMWE Gisele.png', 'assets/images/staff/ISHIMWE Gisele.png', 'assets/images/staff/ISHIMWE Gisele.png', 'image/png', 'image', 534728, 'png', 800, 800, '7d667c2e51f36f343e8365f343602b1cb54d08edde87444d577779b06902a28d', 'ISHIMWE Gisele', 'ISHIMWE Gisele', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(197, 'acd54c0f-52bb-41ef-80da-684325409d13', 'IZERE_Thierry.png', 'IZERE_Thierry.png', 'public/assets/images/staff/IZERE_Thierry.png', 'assets/images/staff/IZERE_Thierry.png', 'assets/images/staff/IZERE_Thierry.png', 'image/png', 'image', 163770, 'png', 388, 408, 'c990919c1740d420123195e39d24faa594a0853c69e0e10942cda12c7fe0cbf5', 'IZERE Thierry', 'IZERE Thierry', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(198, 'f87b34ca-120f-4978-ba60-470a606d71b3', 'MANIRAKIZA_Amiel.png', 'MANIRAKIZA_Amiel.png', 'public/assets/images/staff/MANIRAKIZA_Amiel.png', 'assets/images/staff/MANIRAKIZA_Amiel.png', 'assets/images/staff/MANIRAKIZA_Amiel.png', 'image/png', 'image', 130164, 'png', 612, 408, 'a5da06fa1513f2d0dea34d140ff86cc98322d1282ba9d6a3e1d975dc8d86a1a5', 'MANIRAKIZA Amiel', 'MANIRAKIZA Amiel', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(199, 'f4d37639-bb68-4124-aec2-0e6f8e8a01c5', 'MPAWENIMANA Ismael.JPG', 'MPAWENIMANA Ismael.JPG', 'public/assets/images/staff/MPAWENIMANA Ismael.JPG', 'assets/images/staff/MPAWENIMANA Ismael.JPG', 'assets/images/staff/MPAWENIMANA Ismael.JPG', 'image/jpeg', 'image', 48852, 'jpg', 648, 800, '4f53b4e590f9a1eac5298c764c63f49c0380d6b2777849528a96cba1dcdfa250', 'MPAWENIMANA Ismael', 'MPAWENIMANA Ismael', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(200, '71e15a58-c38d-4227-934f-c428ac86bca8', 'MUHAWENIMANA Marie.jpg', 'MUHAWENIMANA Marie.jpg', 'public/assets/images/staff/MUHAWENIMANA Marie.jpg', 'assets/images/staff/MUHAWENIMANA Marie.jpg', 'assets/images/staff/MUHAWENIMANA Marie.jpg', 'image/jpeg', 'image', 55746, 'jpg', 800, 533, '2071dee880a8ef163973318e08c89cb0eb31e067ea3bf188738033e6e6d0e6e9', 'MUHAWENIMANA Marie', 'MUHAWENIMANA Marie', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(201, '1dfab275-fb17-4023-8a62-00d1416ae642', 'MUHIRE deborah.png', 'MUHIRE deborah.png', 'public/assets/images/staff/MUHIRE deborah.png', 'assets/images/staff/MUHIRE deborah.png', 'assets/images/staff/MUHIRE deborah.png', 'image/png', 'image', 423656, 'png', 663, 800, '53f0233f35bff7794d478f3dcc5fc7ec48d9e9130afdc066245d1800f44ca038', 'MUHIRE Deborah', 'MUHIRE Deborah', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(202, '49e1a6c3-2293-49e5-8ddd-1dd7e3d2266f', 'MUKAREMEZO_Mediatrice.png', 'MUKAREMEZO_Mediatrice.png', 'public/assets/images/staff/MUKAREMEZO_Mediatrice.png', 'assets/images/staff/MUKAREMEZO_Mediatrice.png', 'assets/images/staff/MUKAREMEZO_Mediatrice.png', 'image/png', 'image', 97678, 'png', 301, 358, '51afaa68bcbc5269d3df99071e2e2c7658d0fa3db3b28f5bc2d4b2bae5526c56', 'MUKAREMEZO Mediatrice', 'MUKAREMEZO Mediatrice', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(203, 'baf0c50c-6675-4a27-8972-fe86dcffd609', 'MVUNABANDI_Abdulkalim.png', 'MVUNABANDI_Abdulkalim.png', 'public/assets/images/staff/MVUNABANDI_Abdulkalim.png', 'assets/images/staff/MVUNABANDI_Abdulkalim.png', 'assets/images/staff/MVUNABANDI_Abdulkalim.png', 'image/png', 'image', 126843, 'png', 374, 405, '6cec638312f83ffeba20365fc8bb62595e26dd9eb99f1db7c1cf0d327221e6e0', 'MVUNABANDI Abdulkalim', 'MVUNABANDI Abdulkalim', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(204, '5716e384-dab6-4de5-a742-6c21c1c4e967', 'NISINGIZWE RUGWIRO VANESSA.png', 'NISINGIZWE RUGWIRO VANESSA.png', 'public/assets/images/staff/NISINGIZWE RUGWIRO VANESSA.png', 'assets/images/staff/NISINGIZWE RUGWIRO VANESSA.png', 'assets/images/staff/NISINGIZWE RUGWIRO VANESSA.png', 'image/png', 'image', 335840, 'png', 457, 546, 'de4eaf5db3fa787a33e703db4c5ff0dfbc5986f6dc3ffd80082567e1933f87d6', 'NISINGIZWE RUGWIRO VANESSA', 'NISINGIZWE RUGWIRO VANESSA', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(205, '006a3c76-4d6f-401f-a9ff-6fbe29293d60', 'NIYIGENA Marie Odile.jpg', 'NIYIGENA Marie Odile.jpg', 'public/assets/images/staff/NIYIGENA Marie Odile.jpg', 'assets/images/staff/NIYIGENA Marie Odile.jpg', 'assets/images/staff/NIYIGENA Marie Odile.jpg', 'image/jpeg', 'image', 50513, 'jpg', 700, 800, 'a51df341b1f1f695044cb39fbd56995e8ed54242fec7fbd236da7576c7d43c38', 'NIYIGENA Marie Odile', 'NIYIGENA Marie Odile', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58');
INSERT INTO `media` (`id`, `uuid`, `original_name`, `stored_name`, `file_path`, `file_url`, `thumbnail_url`, `mime_type`, `file_type`, `file_size`, `extension`, `width`, `height`, `file_hash`, `alt_text`, `title`, `caption`, `description`, `folder_id`, `is_public`, `uploaded_by`, `deleted_at`, `deleted_by`, `created_at`, `updated_at`) VALUES
(206, '252aeb87-d290-43a1-8f28-28984c4564cf', 'NIYITEGEKA M Jean Bosco.JPG', 'NIYITEGEKA M Jean Bosco.JPG', 'public/assets/images/staff/NIYITEGEKA M Jean Bosco.JPG', 'assets/images/staff/NIYITEGEKA M Jean Bosco.JPG', 'assets/images/staff/NIYITEGEKA M Jean Bosco.JPG', 'image/jpeg', 'image', 78110, 'jpg', 669, 800, 'a7aeff6532ec158288439cc6fabb9c64fff92605e67516c951f3efe5e59bf3f4', 'NIYITEGEKA M Jean Bosco', 'NIYITEGEKA M Jean Bosco', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(207, '7edb90b3-b348-499f-803e-f27348c1b5e6', 'NIYITEGEKA Mbonyurugo Jean Bosco.jpg', 'NIYITEGEKA Mbonyurugo Jean Bosco.jpg', 'public/assets/images/staff/NIYITEGEKA Mbonyurugo Jean Bosco.jpg', 'assets/images/staff/NIYITEGEKA Mbonyurugo Jean Bosco.jpg', 'assets/images/staff/NIYITEGEKA Mbonyurugo Jean Bosco.jpg', 'image/jpeg', 'image', 71485, 'jpg', 669, 800, 'aeb013bd91a09602e36d111bc5277385beef9d34910c6118c5e5901ed3afc94e', 'NIYITEGEKA Mbonyurugo Jean Bosco', 'NIYITEGEKA Mbonyurugo Jean Bosco', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(208, 'e2346d71-5f22-4087-9df8-e89028781c96', 'NIYITEGEKA_Vedaste.png', 'NIYITEGEKA_Vedaste.png', 'public/assets/images/staff/NIYITEGEKA_Vedaste.png', 'assets/images/staff/NIYITEGEKA_Vedaste.png', 'assets/images/staff/NIYITEGEKA_Vedaste.png', 'image/png', 'image', 86314, 'png', 249, 259, '3d8ecd94bc701e834d64b55963639a55bd1ffb5ae7425720738089bae5c426da', 'NIYITEGEKA Vedaste', 'NIYITEGEKA Vedaste', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(209, '172da6cf-dec1-44b3-bb4d-d1f9a6f41be4', 'NKUBITO JEAN BAPTSITE.jpg', 'NKUBITO JEAN BAPTSITE.jpg', 'public/assets/images/staff/NKUBITO JEAN BAPTSITE.jpg', 'assets/images/staff/NKUBITO JEAN BAPTSITE.jpg', 'assets/images/staff/NKUBITO JEAN BAPTSITE.jpg', 'image/jpeg', 'image', 78733, 'jpg', 718, 800, '71c7af24260bba4c48161aacea263336c969e08d299f0ce7b1c5892967535b0e', 'NKUBITO JEAN BAPTSITE', 'NKUBITO JEAN BAPTSITE', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(210, 'c8ae7851-2496-4a7e-8fde-9e135630e2b6', 'NTAWUSENYURWE Patrick.jpg', 'NTAWUSENYURWE Patrick.jpg', 'public/assets/images/staff/NTAWUSENYURWE Patrick.jpg', 'assets/images/staff/NTAWUSENYURWE Patrick.jpg', 'assets/images/staff/NTAWUSENYURWE Patrick.jpg', 'image/jpeg', 'image', 46039, 'jpg', 800, 800, 'b8bc87a33db98f5b00314621696fa4e9e62dcaecbb1dccdd7975f9cc99112fdf', 'NTAWUSENYURWE Patrick', 'NTAWUSENYURWE Patrick', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(211, '1fa4d826-ddc9-4079-9ee8-283c731dce4d', 'NYIRAMANA Clemence.jpg', 'NYIRAMANA Clemence.jpg', 'public/assets/images/staff/NYIRAMANA Clemence.jpg', 'assets/images/staff/NYIRAMANA Clemence.jpg', 'assets/images/staff/NYIRAMANA Clemence.jpg', 'image/jpeg', 'image', 57219, 'jpg', 718, 800, '42aab028c6441612b76c4b782e9374bd96956070ae3514186adab35b44270b47', 'NYIRAMANA Clemence', 'NYIRAMANA Clemence', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(212, '5a7a5c1c-b21d-4650-8b02-6f653fb5207d', 'NYIRASHYEREZO Viviane.jpg', 'NYIRASHYEREZO Viviane.jpg', 'public/assets/images/staff/NYIRASHYEREZO Viviane.jpg', 'assets/images/staff/NYIRASHYEREZO Viviane.jpg', 'assets/images/staff/NYIRASHYEREZO Viviane.jpg', 'image/jpeg', 'image', 56990, 'jpg', 434, 521, 'a3d5955b4e1fa2e7e3a9a10e4a739eb3f0802ef43457d995408b7a9fcbd44c58', 'NYIRASHYEREZO Viviane', 'NYIRASHYEREZO Viviane', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(213, 'f8cf63c3-3b73-4c50-b8e2-96c9de9bf83c', 'RUGWIRO Vanessa.png', 'RUGWIRO Vanessa.png', 'public/assets/images/staff/RUGWIRO Vanessa.png', 'assets/images/staff/RUGWIRO Vanessa.png', 'assets/images/staff/RUGWIRO Vanessa.png', 'image/png', 'image', 171820, 'png', 350, 418, '729a5d08c772fa42d4227e1dbb627d99ffe4fa2b388a19fcd7a9e7b658fdc7aa', 'RUGWIRO Vanessa', 'RUGWIRO Vanessa', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(214, '3bd74260-43a0-4818-8310-8de64a71e714', 'RURIHOSE Jean Damascène.JPG', 'RURIHOSE Jean Damascène.JPG', 'public/assets/images/staff/RURIHOSE Jean Damascène.JPG', 'assets/images/staff/RURIHOSE Jean Damascène.JPG', 'assets/images/staff/RURIHOSE Jean Damascène.JPG', 'image/jpeg', 'image', 60354, 'jpg', 712, 800, '1eeb44c940f3713dc4604a32e45b438dc39c95e5155cdb4c41d1c339e5d6023f', 'RURIHOSE Jean Damascène', 'RURIHOSE Jean Damascène', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(215, '86f8d9dd-bc9e-4045-a287-6bca4c6d8333', 'RWANGO Ally Mustapha.JPG', 'RWANGO Ally Mustapha.JPG', 'public/assets/images/staff/RWANGO Ally Mustapha.JPG', 'assets/images/staff/RWANGO Ally Mustapha.JPG', 'assets/images/staff/RWANGO Ally Mustapha.JPG', 'image/jpeg', 'image', 66499, 'jpg', 710, 800, '2e7f388c22269ec434dd395fbfae8a9915a5640656b54da4f790cba6a07bd377', 'RWANGO Ally Mustapha', 'RWANGO Ally Mustapha', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(216, 'be900c9d-1e6b-4813-8d84-d31012af683d', 'SEGIKWIYE Venuste.JPG', 'SEGIKWIYE Venuste.JPG', 'public/assets/images/staff/SEGIKWIYE Venuste.JPG', 'assets/images/staff/SEGIKWIYE Venuste.JPG', 'assets/images/staff/SEGIKWIYE Venuste.JPG', 'image/jpeg', 'image', 64862, 'jpg', 713, 800, 'bc1443acd4a9e2590cbdfaad9ef1b4f93d18ef0e50d672ca4e996631455f2ad1', 'SEGIKWIYE Venuste', 'SEGIKWIYE Venuste', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(217, '159df1b6-af8a-4a9c-a4ee-cc52528362ce', 'SEGIKWIYE Venuste.png', 'SEGIKWIYE Venuste.png', 'public/assets/images/staff/SEGIKWIYE Venuste.png', 'assets/images/staff/SEGIKWIYE Venuste.png', 'assets/images/staff/SEGIKWIYE Venuste.png', 'image/png', 'image', 30290, 'png', 150, 150, '4e3756e9e31d2908b475484bb958fb98b658a7757ed479b0066cac9ca08ce335', 'SEGIKWIYE Venuste', 'SEGIKWIYE Venuste', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(218, '539ef525-0a17-4815-9f91-86b8c27cbb57', 'THIERRY BG.png', 'THIERRY BG.png', 'public/assets/images/staff/THIERRY BG.png', 'assets/images/staff/THIERRY BG.png', 'assets/images/staff/THIERRY BG.png', 'image/png', 'image', 657299, 'png', 750, 800, '04a503b5a106925010ff6176d05b0cc2b044335c4bf4af6f7a1b474b6864ae38', 'THIERRY BG', 'THIERRY BG', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(219, 'a18e7b14-6662-4dec-a94a-b24f673c4821', 'Theophile dusengimana.jpeg', 'Theophile dusengimana.jpeg', 'public/assets/images/staff/Theophile dusengimana.jpeg', 'assets/images/staff/Theophile dusengimana.jpeg', 'assets/images/staff/Theophile dusengimana.jpeg', 'image/jpeg', 'image', 44480, 'jpeg', 800, 800, '27710826bbabbd2acb21e73ec2bb915d43b5beecf695672ecc56fd343a06a88d', 'Theophile Dusengimana', 'Theophile Dusengimana', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(220, '898dc3f8-0082-4921-9cc5-c344c34aa6a3', 'UMURERWA Divine.JPG', 'UMURERWA Divine.JPG', 'public/assets/images/staff/UMURERWA Divine.JPG', 'assets/images/staff/UMURERWA Divine.JPG', 'assets/images/staff/UMURERWA Divine.JPG', 'image/jpeg', 'image', 51462, 'jpg', 633, 800, 'a27950caf86a5fbea4016824b624abbf06fb4a16f9a46a012408f57a19d4de55', 'UMURERWA Divine', 'UMURERWA Divine', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(221, '077c75a4-aef7-477f-a4b0-241b8d3d1cf2', 'UMUTONI Redempta.png', 'UMUTONI Redempta.png', 'public/assets/images/staff/UMUTONI Redempta.png', 'assets/images/staff/UMUTONI Redempta.png', 'assets/images/staff/UMUTONI Redempta.png', 'image/png', 'image', 106561, 'png', 248, 287, 'a17fa939729eb8e0f5d79fd4ac85b617807b0d961c5d5ee655dae06004c72be3', 'UMUTONI Redempta', 'UMUTONI Redempta', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(222, 'eb43637b-2c10-433f-8a0f-2723873f025a', 'UWANKANA Marie.JPG', 'UWANKANA Marie.JPG', 'public/assets/images/staff/UWANKANA Marie.JPG', 'assets/images/staff/UWANKANA Marie.JPG', 'assets/images/staff/UWANKANA Marie.JPG', 'image/jpeg', 'image', 104387, 'jpg', 749, 800, '2b5c67efbeb8611324ea7d18baca6ba2f9dcf0698fbd7622fb26e609bd462cb0', 'UWANKANA Marie', 'UWANKANA Marie', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(223, '94e85240-996c-4869-96d9-720124dd31f0', 'UWIMANA_Abdoulah.png', 'UWIMANA_Abdoulah.png', 'public/assets/images/staff/UWIMANA_Abdoulah.png', 'assets/images/staff/UWIMANA_Abdoulah.png', 'assets/images/staff/UWIMANA_Abdoulah.png', 'image/png', 'image', 133031, 'png', 347, 408, 'd53ec86d6381762eb85706f00779755d86f8e11ee83713b983b85cb84f016196', 'UWIMANA Abdoulah', 'UWIMANA Abdoulah', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(224, '09406cd2-70d6-45fa-8a1a-90c8c7237ce3', 'VEDASTE NIYITEGEKA.jpg', 'VEDASTE NIYITEGEKA.jpg', 'public/assets/images/staff/VEDASTE NIYITEGEKA.jpg', 'assets/images/staff/VEDASTE NIYITEGEKA.jpg', 'assets/images/staff/VEDASTE NIYITEGEKA.jpg', 'image/jpeg', 'image', 59402, 'jpg', 616, 800, '3f4875f9469168aece8da86a28dec976590c681c1d87ea6a2118c4fa768c09b1', 'VEDASTE NIYITEGEKA', 'VEDASTE NIYITEGEKA', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(225, 'd22c7704-7e90-4fd8-bbb0-9b9534b3cfba', 'VEDASTE NIYITEGEKA.png', 'VEDASTE NIYITEGEKA.png', 'public/assets/images/staff/VEDASTE NIYITEGEKA.png', 'assets/images/staff/VEDASTE NIYITEGEKA.png', 'assets/images/staff/VEDASTE NIYITEGEKA.png', 'image/png', 'image', 511471, 'png', 616, 800, '897d87e0d7c1888d449a4cb13d1f4b0f060ccc705e02cd40d4927fe9ced4055c', 'VEDASTE NIYITEGEKA', 'VEDASTE NIYITEGEKA', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(226, 'be7e2eb3-792e-4f10-bf7e-97e23d80d248', 'VJN_Employees Staff Cards.xlsx', 'VJN_Employees Staff Cards.xlsx', 'public/assets/images/staff/VJN_Employees Staff Cards.xlsx', 'assets/images/staff/VJN_Employees Staff Cards.xlsx', 'assets/images/staff/VJN_Employees Staff Cards.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'document', 22847, 'xlsx', NULL, NULL, '3fc7a253ea975e9f59e50aea68669e35d0a386604310c559da74be253e3b253f', 'VJN Employees Staff Cards', 'VJN Employees Staff Cards', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(227, '9ef7de7a-1625-4749-9f03-7ae18dca449f', 'Vicentia NYIRANTEZIRIZAZA.jpg', 'Vicentia NYIRANTEZIRIZAZA.jpg', 'public/assets/images/staff/Vicentia NYIRANTEZIRIZAZA.jpg', 'assets/images/staff/Vicentia NYIRANTEZIRIZAZA.jpg', 'assets/images/staff/Vicentia NYIRANTEZIRIZAZA.jpg', 'image/jpeg', 'image', 52149, 'jpg', 679, 800, '13f3df423e139dfc44f03a8a9f7a2e93843147252cfc15088c844f62bfabfc12', 'Vicentia NYIRANTEZIRIZAZA', 'Vicentia NYIRANTEZIRIZAZA', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(228, '87f4a0b9-7019-48dd-ba39-b3c2cc6e489a', 'avatar.png', 'avatar.png', 'public/assets/images/staff/avatar.png', 'assets/images/staff/avatar.png', 'assets/images/staff/avatar.png', 'image/png', 'image', 2613, 'png', 256, 256, '908c8220f26c9749336272a6a92caa76e7b4a7a01ed2a86824998ddc04d8fa06', 'Avatar', 'Avatar', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(229, 'ec76e311-4754-4550-a4f3-994ed44bfdf6', 'br. Vital.jpg', 'br. Vital.jpg', 'public/assets/images/staff/br. Vital.jpg', 'assets/images/staff/br. Vital.jpg', 'assets/images/staff/br. Vital.jpg', 'image/jpeg', 'image', 56647, 'jpg', 800, 800, '1aa2b1639d41296f27d1e09550b7ada7fc60b567db329b23020965d71df51638', 'Br. Vital', 'Br. Vital', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(230, '1b71f54e-dffa-4bdb-a922-352bcd2c769c', 'dusabimana patrick.JPG', 'dusabimana patrick.JPG', 'public/assets/images/staff/dusabimana patrick.JPG', 'assets/images/staff/dusabimana patrick.JPG', 'assets/images/staff/dusabimana patrick.JPG', 'image/jpeg', 'image', 60365, 'jpg', 690, 800, '3bee9ba7a76cd5334d66063c8588ada96164c7ae5a7909d99e62e21eeaadad97', 'Dusabimana Patrick', 'Dusabimana Patrick', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(231, '14803635-d30b-4197-9a02-85380cfd14a4', 'epimaque.JPG', 'epimaque.JPG', 'public/assets/images/staff/epimaque.JPG', 'assets/images/staff/epimaque.JPG', 'assets/images/staff/epimaque.JPG', 'image/jpeg', 'image', 69937, 'jpg', 649, 800, '1701b6e8cd2fef5bba503baa9bcac3fb00cd5e8a0edebab024f5d04468380f84', 'Epimaque', 'Epimaque', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(232, '2665b9e2-f278-4928-a539-20440208286f', 'gabriel.JPG', 'gabriel.JPG', 'public/assets/images/staff/gabriel.JPG', 'assets/images/staff/gabriel.JPG', 'assets/images/staff/gabriel.JPG', 'image/jpeg', 'image', 58234, 'jpg', 779, 800, '59d485fbfafcfe8de9874f6eb9950a9338cae4cc97579e4276dfdd667800c3a7', 'Gabriel', 'Gabriel', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(233, '8d583760-c052-4a93-9798-85e9c96ba755', 'lionel.png', 'lionel.png', 'public/assets/images/staff/lionel.png', 'assets/images/staff/lionel.png', 'assets/images/staff/lionel.png', 'image/png', 'image', 159996, 'png', 350, 432, '68a279ab189fdca2f53f6e0b1f164c5c0b5ee8431cd47e04887df963388b5b2b', 'Lionel', 'Lionel', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(234, 'ba3e12af-0c44-49d8-9dc0-445efc68bf8e', 'moise.png', 'moise.png', 'public/assets/images/staff/moise.png', 'assets/images/staff/moise.png', 'assets/images/staff/moise.png', 'image/png', 'image', 138224, 'png', 350, 418, '095dacae2eb1156028125046512c367c96c1c790996e3f512dc7779ecc393b96', 'Moise', 'Moise', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(235, 'd9b86ab3-6e77-41ea-8f2c-223bad03321d', 'oscar.jpg', 'oscar.jpg', 'public/assets/images/staff/oscar.jpg', 'assets/images/staff/oscar.jpg', 'assets/images/staff/oscar.jpg', 'image/jpeg', 'image', 32667, 'jpg', 350, 419, 'dc157fd95801b8e3f61414f5aad902160127f6496f0e398611c597798324dcfb', 'Oscar', 'Oscar', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(236, '30abd253-107d-4973-a3eb-79262e91a8f0', 'patrick-nkusi.png', 'patrick-nkusi.png', 'public/assets/images/staff/patrick-nkusi.png', 'assets/images/staff/patrick-nkusi.png', 'assets/images/staff/patrick-nkusi.png', 'image/png', 'image', 455286, 'png', 740, 785, '1643742e73025b0896b834ead68f86ef185f69ba055bc962c61c0fee1ed99bb5', 'Patrick Nkusi', 'Patrick Nkusi', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(237, 'c70560b8-d9bc-4d2f-ba82-4f93fa9df2be', 'philmin.jpg', 'philmin.jpg', 'public/assets/images/staff/philmin.jpg', 'assets/images/staff/philmin.jpg', 'assets/images/staff/philmin.jpg', 'image/jpeg', 'image', 30949, 'jpg', 350, 414, '3feb151d73c989aeb369bb85378a98232f71b38b05383da0c92993ffe10f9a6b', 'Philmin', 'Philmin', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(238, 'b4ece7d3-206a-4ec2-8de0-56fe8c3a1a42', 'raphael-izerimana.png', 'raphael-izerimana.png', 'public/assets/images/staff/raphael-izerimana.png', 'assets/images/staff/raphael-izerimana.png', 'assets/images/staff/raphael-izerimana.png', 'image/png', 'image', 432431, 'png', 740, 789, '5811704023d02fa3655606928fb752194b0dd402dae7f1ff058cb8294c5c938c', 'Raphael Izerimana', 'Raphael Izerimana', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(239, 'aef6ec3d-21a4-44d3-8124-a1b73a464800', 'redempta.png', 'redempta.png', 'public/assets/images/staff/redempta.png', 'assets/images/staff/redempta.png', 'assets/images/staff/redempta.png', 'image/png', 'image', 137533, 'png', 350, 405, '864a1ec6de09648977a1c37381bf88c3aee3a8049df4a54c1dec472bc4c208d8', 'Redempta', 'Redempta', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(240, '96f04055-7258-4f15-b806-f13000ec9c06', 'theogene.JPG', 'theogene.JPG', 'public/assets/images/staff/theogene.JPG', 'assets/images/staff/theogene.JPG', 'assets/images/staff/theogene.JPG', 'image/jpeg', 'image', 68675, 'jpg', 622, 800, '650e8c52127b284857db2f80f9585fe2ceedf450f4b30f8268ca9388623a3854', 'Theogene', 'Theogene', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(241, '3266d084-ceb1-496a-af51-9bad652a0993', 'vital.png', 'vital.png', 'public/assets/images/staff/vital.png', 'assets/images/staff/vital.png', 'assets/images/staff/vital.png', 'image/png', 'image', 88949, 'png', 259, 319, 'a4dd03fdb31ba7fae53cca3f90d6f3258f8282a07d5b8aab6c65381376aff8f5', 'Vital', 'Vital', NULL, NULL, 7, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(242, 'f1d4e8d9-e331-40f9-9b6d-b1fb2fea7ea7', 'Education.pdf', 'Education.pdf', 'public/assets/brochures/Education.pdf', 'assets/brochures/Education.pdf', 'assets/brochures/Education.pdf', 'application/pdf', 'document', 1058399, 'pdf', NULL, NULL, '432893eb9be2a4e331d05fef4552b4181cedf6ce838bb7a99b9a6669db7da137', 'Education', 'Education', NULL, NULL, 10, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(243, 'dbbfed58-2f64-4ad6-a265-bacdffa5d34b', 'Education.txt', 'Education.txt', 'public/assets/brochures/Education.txt', 'assets/brochures/Education.txt', 'assets/brochures/Education.txt', 'text/plain', 'document', 129419, 'txt', NULL, NULL, 'c0097709113a17a169844c90e25045054397cacc24ed22377406db09bd5b9ea7', 'Education', 'Education', NULL, NULL, 10, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(244, '106e9734-c34f-47fa-9a23-2475ea414171', 'Health.pdf', 'Health.pdf', 'public/assets/brochures/Health.pdf', 'assets/brochures/Health.pdf', 'assets/brochures/Health.pdf', 'application/pdf', 'document', 535269, 'pdf', NULL, NULL, 'cefe40fe9fd15709cb8c1001029cb8d88880e5c09e0d9c7d47d73ff0eca14705', 'Health', 'Health', NULL, NULL, 10, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(245, '6f154ce6-8a58-40eb-a001-63b855199f7f', 'Sports_culture_arts.pdf', 'Sports_culture_arts.pdf', 'public/assets/brochures/Sports_culture_arts.pdf', 'assets/brochures/Sports_culture_arts.pdf', 'assets/brochures/Sports_culture_arts.pdf', 'application/pdf', 'document', 503243, 'pdf', NULL, NULL, 'd8f2dedc0c46640f1a6360d0e734df2e07d2c91026c89bc5464e2ea25dc4e780', 'Sports Culture Arts', 'Sports Culture Arts', NULL, NULL, 10, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(246, '0766323c-fdd8-4354-85e9-001cff3925d7', 'economic_empowerment.pdf', 'economic_empowerment.pdf', 'public/assets/brochures/economic_empowerment.pdf', 'assets/brochures/economic_empowerment.pdf', 'assets/brochures/economic_empowerment.pdf', 'application/pdf', 'document', 670590, 'pdf', NULL, NULL, '0df439ae42fcfc3a9048d5b9fbdf7223f0971639935fe6f2ac3d129db22a8e3d', 'Economic Empowerment', 'Economic Empowerment', NULL, NULL, 10, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(247, '93b8ac3f-fb92-43d7-a1c4-0f6fe4c94490', 'peacebuilding.pdf', 'peacebuilding.pdf', 'public/assets/brochures/peacebuilding.pdf', 'assets/brochures/peacebuilding.pdf', 'assets/brochures/peacebuilding.pdf', 'application/pdf', 'document', 533471, 'pdf', NULL, NULL, 'fbc7583331ff2c9c0592efbd200269be444cc7a5c653a7b7ef30fa7c7a20492e', 'Peacebuilding', 'Peacebuilding', NULL, NULL, 10, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(248, '5b704776-35c3-439e-9120-44e089187de2', 'unity_of_production.pdf', 'unity_of_production.pdf', 'public/assets/brochures/unity_of_production.pdf', 'assets/brochures/unity_of_production.pdf', 'assets/brochures/unity_of_production.pdf', 'application/pdf', 'document', 193700, 'pdf', NULL, NULL, '74c00dea22823b60013c325e76c7f0dc71defc9be450c8daa55091608bfd880f', 'Unity Of Production', 'Unity Of Production', NULL, NULL, 10, 1, NULL, NULL, NULL, '2026-08-28 15:28:07', '2026-10-16 15:50:58'),
(249, '48b0902a-4f54-403a-a541-4852540fa7b9', 'unit_test_banner.png', 'media_fd2d050e_20260828_153738.png', 'uploads/media/2026/08/media_fd2d050e_20260828_153738.png', 'uploads/media/2026/08/media_fd2d050e_20260828_153738.png', 'uploads/media/2026/08/thumb_media_fd2d050e_20260828_153738.png', 'image/png', 'image', 1610, 'png', 600, 400, '26e8bd3b8f54e0846ac8215bc49459b5c755e682569ac5d0c351835d9ad20acf', 'Unit Test Banner', 'Unit Test Banner', NULL, NULL, 2, 1, 1, NULL, NULL, '2026-08-28 15:37:38', '2026-10-16 15:50:58'),
(250, 'ecb86c91-9ba9-429b-a665-57c281cae805', 'clean_icon.svg', 'media_43ef7986_20260828_153825.svg', 'uploads/media/2026/08/media_43ef7986_20260828_153825.svg', 'uploads/media/2026/08/media_43ef7986_20260828_153825.svg', 'uploads/media/2026/08/media_43ef7986_20260828_153825.svg', 'image/svg+xml', 'image', 113, 'svg', NULL, NULL, '390d9d1b52c905877541c12de16973a36320004724594da5d34a0fbc20e39ddb', 'Clean Icon', 'Clean Icon', NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-08-28 15:38:25', '2026-10-16 15:50:58'),
(255, '90104763-3a67-46ab-886f-4cb1c514ea4f', 'mceclip1.jpg', 'media_ce1e33bf_20260829_140140.jpg', 'uploads/media/2026/08/media_ce1e33bf_20260829_140140.jpg', 'uploads/media/2026/08/media_ce1e33bf_20260829_140140.jpg', 'uploads/media/2026/08/thumb_media_ce1e33bf_20260829_140140.jpg', 'image/jpeg', 'image', 352953, 'jpg', 1620, 1080, '40af22a6ff74233277cae22430d92afed451010962b773921fedd5f2383d0d23', 'Mceclip1', 'Mceclip1', NULL, NULL, NULL, 1, 'admin-001', NULL, NULL, '2026-08-29 14:01:40', '2026-10-16 15:50:58'),
(256, 'f0f3b7b7-2f2c-41b2-a43d-e8b2c7266d9c', 'DSC03825.JPG', 'media_537bdc0c_20260829_140258.jpg', 'uploads/media/2026/08/media_537bdc0c_20260829_140258.jpg', 'uploads/media/2026/08/media_537bdc0c_20260829_140258.jpg', 'uploads/media/2026/08/thumb_media_537bdc0c_20260829_140258.jpg', 'image/jpeg', 'image', 333840, 'jpg', 1620, 1080, '5f0426dd583d42ead448901770ca600d5142bd86ceefb7a772e720fe8e56abbf', 'DSC03825', 'DSC03825', NULL, NULL, NULL, 1, 'admin-001', NULL, NULL, '2026-08-29 14:03:00', '2026-10-16 15:50:58'),
(257, '4eab4ca2-bbd8-4796-b13c-6eb9556b2b39', '1O0A9895.JPG', 'media_db9db91c_20260927_115610.jpg', 'uploads/media/2026/09/media_db9db91c_20260927_115610.jpg', 'uploads/media/2026/09/media_db9db91c_20260927_115610.jpg', 'uploads/media/2026/09/thumb_media_db9db91c_20260927_115610.jpg', 'image/jpeg', 'image', 195060, 'jpg', 1620, 1080, 'f5bb541151ecbf0c1ec709bc4725357e64cc91b3c82d1675487e3af5f4b53c30', '1O0A9895', '1O0A9895', NULL, NULL, NULL, 1, 'admin-001', NULL, NULL, '2026-09-27 11:56:12', '2026-10-16 15:50:58');

-- ----------------------------------------------------------------------------
-- Table structure for table `media_folders`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `media_folders`;
CREATE TABLE IF NOT EXISTS `media_folders` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `color` varchar(20) DEFAULT '#0d47a1',
  `parent_id` int(10) unsigned DEFAULT NULL,
  `created_by` varchar(36) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_folder_slug` (`slug`),
  KEY `idx_folder_parent` (`parent_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `media_folders` (10 rows)
INSERT INTO `media_folders` (`id`, `name`, `slug`, `color`, `parent_id`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'General', 'general', '#475569', NULL, NULL, '2026-08-28 15:26:07', '2026-08-28 15:26:07'),
(2, 'News & Articles', 'news', '#0284c7', NULL, NULL, '2026-08-28 15:26:07', '2026-08-28 15:26:07'),
(3, 'Programs & Pillars', 'programs', '#16a34a', NULL, NULL, '2026-08-28 15:26:07', '2026-08-28 15:26:07'),
(4, 'Projects & Grants', 'projects', '#0d9488', NULL, NULL, '2026-08-28 15:26:07', '2026-08-28 15:26:07'),
(5, 'Events & Activities', 'events', '#f59e0b', NULL, NULL, '2026-08-28 15:26:07', '2026-08-28 15:26:07'),
(6, 'Publications & Reports', 'publications', '#7c3aed', NULL, NULL, '2026-08-28 15:26:07', '2026-08-28 15:26:07'),
(7, 'Staff & Leadership', 'staff', '#4f46e5', NULL, NULL, '2026-08-28 15:26:07', '2026-08-28 15:26:07'),
(8, 'Hero Slider', 'hero-slider', '#ea580c', NULL, NULL, '2026-08-28 15:26:07', '2026-08-28 15:26:07'),
(9, 'Gallery & Photo Albums', 'gallery', '#db2777', NULL, NULL, '2026-08-28 15:26:07', '2026-08-28 15:26:07'),
(10, 'Documents & Brochures', 'documents', '#64748b', NULL, NULL, '2026-08-28 15:26:07', '2026-08-28 15:26:07');

-- ----------------------------------------------------------------------------
-- Table structure for table `menu_items`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `menu_items`;
CREATE TABLE IF NOT EXISTS `menu_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `menu_id` int(10) unsigned NOT NULL,
  `parent_id` int(10) unsigned DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `title_fr` varchar(255) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `target` enum('_self','_blank') DEFAULT '_self',
  `icon` varchar(100) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_menu` (`menu_id`),
  KEY `idx_parent` (`parent_id`),
  KEY `idx_active` (`is_active`),
  CONSTRAINT `menu_items_ibfk_1` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON DELETE CASCADE,
  CONSTRAINT `menu_items_ibfk_2` FOREIGN KEY (`parent_id`) REFERENCES `menu_items` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `menu_items` (12 rows)
INSERT INTO `menu_items` (`id`, `menu_id`, `parent_id`, `title`, `title_fr`, `url`, `target`, `icon`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES
(13, 1, NULL, 'Home', 'Accueil', '', '_self', 'bi-house-door', 1, 1, '2026-09-27 14:30:41', '2026-09-27 14:30:41'),
(14, 1, NULL, 'About Us', 'À Propos', 'about', '_self', 'bi-info-circle', 2, 1, '2026-09-27 14:30:41', '2026-09-27 14:30:41'),
(15, 1, 14, 'About Vision Jeunesse Nouvelle', 'À Propos de Vision Jeunesse Nouvelle', 'about', '_self', 'bi-info-circle', 1, 1, '2026-09-27 14:30:41', '2026-09-27 14:30:41'),
(16, 1, 14, 'Our Team & Staff', 'Notre Équipe & Personnel', 'staff', '_self', 'bi-people', 2, 1, '2026-09-27 14:30:41', '2026-09-27 14:30:41'),
(17, 1, 14, 'Our Partners & Donors', 'Nos Partenaires', 'partners', '_self', 'bi-buildings-fill', 3, 1, '2026-09-27 14:30:41', '2026-09-27 14:30:41'),
(18, 1, 14, 'Volunteer With Us', 'Devenir Bénévole', 'volunteer', '_self', 'bi-heart', 4, 1, '2026-09-27 14:30:41', '2026-09-27 14:30:41'),
(19, 1, NULL, 'Programs', 'Programmes', 'programs', '_self', 'bi-layers', 3, 1, '2026-09-27 14:30:41', '2026-09-27 14:30:41'),
(20, 1, NULL, 'Events', 'Événements', 'events', '_self', 'bi-calendar-event', 4, 1, '2026-09-27 14:30:41', '2026-09-27 14:30:41'),
(21, 1, NULL, 'News', 'Actualités', 'news', '_self', 'bi-newspaper', 5, 1, '2026-09-27 14:30:41', '2026-09-27 14:30:41'),
(22, 1, NULL, 'Publications', 'Publications', 'publications', '_self', 'bi-file-pdf', 6, 1, '2026-09-27 14:30:41', '2026-09-27 14:30:41'),
(23, 1, NULL, 'Gallery', 'Galerie', 'gallery', '_self', 'bi-camera-fill', 7, 1, '2026-09-27 14:30:41', '2026-09-27 14:30:41'),
(24, 1, NULL, 'Contact', 'Contact', 'contact', '_self', 'bi-envelope', 8, 1, '2026-09-27 14:30:41', '2026-09-27 14:30:41');

-- ----------------------------------------------------------------------------
-- Table structure for table `menus`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `menus`;
CREATE TABLE IF NOT EXISTS `menus` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `menus` (1 rows)
INSERT INTO `menus` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`) VALUES
(1, 'Main Header Navigation', 'main-menu', 'Primary top navigation bar links for VJN website', 1, '2026-08-28 12:07:03');

-- ----------------------------------------------------------------------------
-- Table structure for table `news`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `news`;
CREATE TABLE IF NOT EXISTS `news` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int(10) unsigned DEFAULT NULL,
  `program_id` int(10) unsigned DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `content` longtext NOT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `author` varchar(255) DEFAULT NULL,
  `publication_date` datetime NOT NULL,
  `status` enum('draft','published','archived') DEFAULT 'published',
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_description` varchar(255) DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `views` int(11) DEFAULT 0,
  `lang` char(2) DEFAULT 'en',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `image_alt` varchar(255) DEFAULT NULL,
  `image_caption` text DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `scheduled_at` timestamp NULL DEFAULT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `author_id` varchar(36) DEFAULT NULL,
  `seo_keywords` varchar(500) DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `reading_time` int(11) DEFAULT NULL,
  `word_count` int(11) DEFAULT NULL,
  `created_by` varchar(36) DEFAULT NULL,
  `updated_by` varchar(36) DEFAULT NULL,
  `source_type` varchar(50) DEFAULT NULL,
  `source_url` varchar(500) DEFAULT NULL,
  `source_post_id` varchar(100) DEFAULT NULL,
  `x_post_text` text DEFAULT NULL,
  `ai_assisted` tinyint(1) DEFAULT 0,
  `sync_batch_id` varchar(100) DEFAULT NULL,
  `visibility` enum('public','private','scheduled') DEFAULT 'public',
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  UNIQUE KEY `unique_slug_lang` (`slug`,`lang`),
  KEY `idx_status` (`status`),
  KEY `idx_publication_date` (`publication_date`),
  KEY `idx_category` (`category_id`),
  KEY `idx_featured` (`is_featured`),
  KEY `idx_scheduled` (`scheduled_at`),
  KEY `idx_published` (`published_at`),
  KEY `idx_visibility` (`visibility`),
  KEY `idx_author` (`author_id`),
  KEY `idx_news_program_id` (`program_id`),
  KEY `idx_news_source` (`source_type`,`source_post_id`),
  CONSTRAINT `news_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `news_categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `news` (12 rows)
INSERT INTO `news` (`id`, `category_id`, `program_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `author`, `publication_date`, `status`, `seo_title`, `seo_description`, `og_image`, `views`, `lang`, `created_at`, `updated_at`, `image_alt`, `image_caption`, `is_featured`, `scheduled_at`, `published_at`, `author_id`, `seo_keywords`, `og_title`, `og_description`, `reading_time`, `word_count`, `created_by`, `updated_by`, `source_type`, `source_url`, `source_post_id`, `x_post_text`, `ai_assisted`, `sync_batch_id`, `visibility`) VALUES
(10, NULL, NULL, 'From Classroom to Career: Tailoring Students Begin Internships at Our Rubavu VTC', 'from-classroom-to-career-tailoring-students-begin-internships-at-our-rubavu-vtc', 'Through our partnership with the Rwanda TVET Board (RTB) under the Skills Development Fund (SDF) program, 20 students at our Vocational Training Center (VTC) in Rubavu District have successfully completed 3 months of classroom learning in tailoring. They are now stepping into the next phase of their training: a 3-month internship designed to sharpen their skills and prepare them to confidently enter the job market.', '<h2 dir=\"ltr\">Three Months of Building the Foundation</h2>\r\n<p dir=\"ltr\">Over the past three months, these 20 students dedicated themselves to mastering the fundamentals of tailoring in the classroom  building the technical knowledge and hands-on skills that form the foundation of a career in the trade. This classroom phase gave them the theory, practice, and confidence needed to move on to real-world application.</p>\r\n<h2 dir=\"ltr\">Now: Learning by Doing</h2>\r\n<p dir=\"ltr\">With classroom learning complete, students are now beginning their <strong>3-month internship placements</strong>, where they will apply what they\'ve learned in real working environments. This hands-on phase is where skills are truly sharpened students will refine their techniques, gain practical work experience, and build the professional habits needed to succeed in the tailoring industry.</p>\r\n<p dir=\"ltr\">By the end of the internship, these young trainees will be ready to confidently step into the job market  whether through employment, self-employment, or launching their own tailoring ventures.</p>\r\n<h2 dir=\"ltr\">A Partnership That Delivers Results</h2>\r\n<p dir=\"ltr\">This achievement is made possible through our ongoing partnership with <strong>RTB Rwanda</strong> under the <strong>SDF program</strong>, which supports technical and vocational skills development for young people across Rwanda. Together, we are working to ensure that young people in Rubavu District have access to quality, practical training that translates directly into employment and income-generating opportunities.</p>\r\n<p dir=\"ltr\"> </p>\r\n<h2 dir=\"ltr\">Looking <img src=\"http://localhost/vjn-php/uploads/media/2026/08/media_ce1e33bf_20260829_140140.jpg\">Ahead</h2>\r\n<p dir=\"ltr\">As these 20 students begin their internships, we look forward to seeing them grow in skill and confidence over the coming months  and to celebrating their transition into the job market as skilled, work-ready tailors.</p>\r\n<p dir=\"ltr\">We remain committed, alongside RTB Rwanda, to equipping young people with the practical skills they need to build sustainable careers and brighter futures.</p>\r\n<hr>\r\n<p dir=\"ltr\"><em>Vision Jeunesse Nouvelle\'s Vocational Training Center in Rubavu District, in partnership with RTB Rwanda under the SDF program, is preparing 20 tailoring students for the job market through classroom training and hands-on internships.</em></p>\r\n<p dir=\"ltr\"><em><img src=\"http://localhost/vjn-php/uploads/media/2026/08/media_537bdc0c_20260829_140258.jpg\" alt=\"\" width=\"6000\" height=\"4000\"></em></p>', 'assets/images/news/news-10-48268c.jpg', 'Administrator', '0000-00-00 00:00:00', 'published', 'Vocational Training Academy Equips 140 Youth | Vision Jeunesse Nouvelle', '', '', 5, 'en', '2026-08-28 13:10:07', '2026-10-16 15:49:44', '', '', 0, NULL, '2026-08-27 10:00:00', 'admin-001', NULL, '', '', 2, 294, NULL, NULL, '', '', '', '', 0, NULL, 'public'),
(11, 8, NULL, 'Turning Talent Into Opportunity: Youth Talent Development Camp Kicks Off in Rubavu', 'turning-talent-into-opportunity-youth-talent-development-camp-kicks-off-in-rubavu', 'Rubavu District | Rubavu Music Awards & Talent Detection Edition II\r\n\r\nToday marked the official launch of the 2-day Youth Talent Development Camp, bringing together the district-level winners of Talent Detection Edition 2 in Rubavu District for an intensive experience designed to help them turn raw talent into real opportunity.', '<h2 dir=\"ltr\">Why the Camp Matters</h2>\r\n<p dir=\"ltr\">Talent alone rarely builds a career — it takes skills, confidence, and know-how to present that talent to the world. The Youth Talent Development Camp was designed precisely for that purpose: to equip young talents with the practical skills and knowledge they need to transform their talents into sustainable sources of income and real opportunities.</p>\r\n<p dir=\"ltr\">For two days, participants — all winners at the district level — are taking part in a program built to prepare them not just as performers, but as young professionals ready to manage and grow their own talent-based careers.</p>\r\n<h2 dir=\"ltr\">What Participants Are Learning</h2>\r\n<p dir=\"ltr\">The camp\'s sessions are hands-on and practical, covering the essentials of building a career from talent:</p>\r\n<ul dir=\"ltr\">\r\n<li><strong>Understanding Talent as an Opportunity and How to Turn Talent into Income</strong> — helping participants see their talent not just as a passion, but as a viable path to economic opportunity</li>\r\n<li><strong>Personal Branding &amp; Marketing for Artists</strong> — teaching young talents how to build a distinct identity and market themselves effectively</li>\r\n<li><strong>Professional Presentation Skills and Stage Performance Techniques</strong> — sharpening the skills needed to perform and present with confidence in front of an audience</li>\r\n</ul>\r\n<p dir=\"ltr\">Alongside these sessions, participants are also preparing the presentations and performances they will showcase at the upcoming <strong>Rubavu Music Awards &amp; Talent Detection Edition II</strong>, taking place on <strong>June 13, 2026, at Kivu Intare Arena</strong>.</p>\r\n<h2 dir=\"ltr\">Building Confidence, Building Futures</h2>\r\n<p dir=\"ltr\">Watching these young people grow over the course of the camp — gaining not only new skills but visible confidence — is a reminder of what\'s possible when talent is met with the right support and structure.</p>\r\n<p dir=\"ltr\">For many participants, this camp represents an important step: the moment their talent stops being just a personal passion and starts becoming the foundation of a real career.</p>\r\n<h2 dir=\"ltr\">Looking Ahead</h2>\r\n<p dir=\"ltr\">As participants put the finishing touches on their performances and presentations, all eyes are now turning to June 13 at Kivu Intare Arena, where they will take the stage for the Rubavu Music Awards &amp; Talent Detection Edition II — a moment to showcase everything they\'ve built over these two days, and beyond.</p>\r\n<p dir=\"ltr\">We are proud to be part of this journey and excited to see these talented young people continue to grow, gain confidence, and take important steps toward building successful careers through their talents.</p>\r\n<p dir=\"ltr\"><strong>#RMATD2 #RMATD</strong></p>\r\n<hr>\r\n<p dir=\"ltr\"><em>The Youth Talent Development Camp brought together district-level winners of Talent Detection Edition 2 in Rubavu District, ahead of the Rubavu Music Awards &amp; Talent Detection Edition II on June 13, 2026, at Kivu Intare Arena.</em></p>', 'assets/images/news/news-11-78194b.jpg', 'Eric Habimana', '0000-00-00 00:00:00', 'published', 'Youth Dialogue Forums Expand Across Western Province | Vision Jeunesse Nouvelle', 'The Youth Talent Development Camp brought together district-level winners of Talent Detection Edition 2 in Rubavu District, ahead of the Rubavu Music Awards & T', '', 1, 'en', '2026-08-28 13:10:07', '2026-10-16 15:49:49', '', '', 1, NULL, '2026-08-25 14:30:00', 'admin-001', NULL, '', '', 3, 407, NULL, NULL, '', '', '', '', 0, NULL, 'public'),
(12, 8, NULL, 'VJN Youth Cultural Troupe Captivates Audiences at National Arts Festival', 'vjn-youth-cultural-troupe-national-arts-festival', 'Combining traditional Rwandan dance rhythms with contemporary social theater, Vision Jeunesse Nouvelle artists showcase cultural preservation and youth expression on the national stage.', '<p class=\"lead\">The acclaimed Vision Jeunesse Nouvelle Cultural Troupe delivered a show-stopping performance at the National Youth Arts Festival in Kigali, celebrating authentic Rwandan heritage through choreography and drum ensembles.</p>\n    <p>The cultural arts program provides an inclusive platform for more than 200 talented young performers who train weekly at the VJN Cultural Center. Through expressive arts, participants explore cultural identity, self-worth, and leadership.</p>\n    <h2>Culture as a Catalyst for Social Inclusion and Tourism Enterprise</h2>\n    <p>Beyond festival showcases, the troupe organizes community workshops and cultural exchanges with international youth groups visiting Lake Kivu.</p>\n    <p>The troupe is preparing for a regional tour across the Great Lakes region, demonstrating how cultural expression unites communities across borders.</p>', 'assets/images/home-slider/FrLp7bNWIAEhxTe.jpeg', 'Aline Umutoni', '0000-00-00 00:00:00', 'published', 'VJN Cultural Troupe Performs at National Arts Festival | Vision Jeunesse Nouvelle', 'Young Rwandan dancers and musicians from Vision Jeunesse Nouvelle deliver an acclaimed performance celebrating cultural heritage and youth expression.', NULL, 2, 'en', '2026-08-28 13:10:07', '2026-08-29 14:08:31', 'VJN Cultural Troupe performing traditional Rwandan dance', NULL, 0, NULL, '2026-08-22 09:15:00', NULL, NULL, NULL, NULL, 3, 380, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 'public'),
(13, 9, NULL, 'Youth Agri-Business Cooperative Launches Cold-Storage Facility in Gisenyi', 'youth-agri-business-cooperative-cold-storage-hub', 'Supported by Vision Jeunesse Nouvelle’s Economic Empowerment grants, 45 young agricultural entrepreneurs establish a post-harvest preservation hub to reduce fruit and vegetable spoilage.', '<p class=\"lead\">A modern, solar-powered agricultural cold-storage facility initiated by the VJN Youth Agri-Cooperative was officially inaugurated in Rubavu District.</p>\n    <p>The facility enables 45 young smallholder farmers to store high-value horticulture produce including tomatoes, peppers, and avocados, extending shelf life from three days to over three weeks and significantly boosting market bargaining power.</p>\n    <h2>Economic Sovereignty Through Sustainable Cooperative Enterprise</h2>\n    <p>Through business incubation at Vision Jeunesse Nouvelle, cooperative members received business mentorship, micro-credit access, and digital market-linking training.</p>\n    <p>The cooperative has already established direct supply contracts with hospitality businesses across Gisenyi and Kigali, guaranteeing stable prices throughout harvest cycles.</p>', 'assets/images/home-slider/economic.jpg', 'Emmanuel Ndayisaba', '0000-00-00 00:00:00', 'published', 'Youth Agri-Business Cooperative Launches Cold Storage | Vision Jeunesse Nouvelle', 'Solar-powered cold storage facility boosts market access and incomes for 45 young horticultural entrepreneurs supported by Vision Jeunesse Nouvelle.', NULL, 0, 'en', '2026-08-28 13:10:07', '2026-08-28 21:19:32', 'Young farmers examining fresh produce at the new cooperative storage facility', NULL, 0, NULL, '2026-08-19 16:45:00', NULL, NULL, NULL, NULL, 4, 440, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 'public'),
(14, 11, NULL, 'Adolescent Health and Wellness Outreach Reaches 2,400 Students in Rubavu Schools', 'adolescent-health-wellness-outreach-rubavu-schools', 'Peer health educators conduct interactive workshops covering reproductive health, mental wellness, hygiene, and substance abuse prevention.', '<p class=\"lead\">Vision Jeunesse Nouvelle’s mobile health outreach team completed a comprehensive four-week wellness campaign across 12 secondary schools in Rubavu District.</p>\n    <p>By employing peer-led participatory methods, the campaign creates safe, non-judgmental environments where adolescents access scientifically grounded health information, counseling, and guidance.</p>\n    <h2>Empowering Youth with Knowledge and Compassionate Support</h2>\n    <p>The health program has trained 60 peer educators who maintain ongoing youth-friendly help desks within participating schools.</p>\n    <p>In addition to school sessions, the team provides confidential counseling and referrals in partnership with local community health clinics.</p>', 'assets/images/home-slider/youth.JPG', 'Dr. Claudine Ingabire', '0000-00-00 00:00:00', 'published', 'Adolescent Health and Wellness Outreach Reaches 2,400 Students | Vision Jeunesse Nouvelle', 'Vision Jeunesse Nouvelle peer health educators deliver vital health literacy, mental wellness, and counseling sessions to secondary students in Rubavu.', NULL, 0, 'en', '2026-08-28 13:10:07', '2026-08-28 21:19:32', 'Adolescents participating in interactive peer health education workshop', NULL, 0, NULL, '2026-08-15 11:00:00', NULL, NULL, NULL, NULL, 3, 390, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 'public'),
(15, 7, NULL, 'Annual Inter-School Sports Tournament Brings Together 800 Young Athletes', 'annual-inter-school-sports-tournament-800-athletes', 'Football, basketball, and volleyball championships foster sportsmanship, discipline, and talent scouting for national youth leagues.', '<p class=\"lead\">The 2026 Vision Jeunesse Nouvelle Inter-School Sports Tournament concluded this weekend with thrilling championship matches at the VJN Sports Complex in Gisenyi.</p>\n    <p>Over 800 boys and girls representing 24 primary and secondary schools competed across football, volleyball, basketball, and track events over three intensive weeks of tournament play.</p>\n    <h2>Building Character, Fitness, and Leadership on the Playing Field</h2>\n    <p>Sports programs at Vision Jeunesse Nouvelle serve as a powerful vehicle for promoting teamwork, healthy habits, and social inclusion among vulnerable youth.</p>\n    <p>Scouts from national sports federations attended the finals, identifying 18 promising young players for advanced athletic scholarship opportunities.</p>', 'assets/images/home-slider/players.JPG', 'Coach Patrick Bizimana', '0000-00-00 00:00:00', 'published', 'Annual Inter-School Sports Tournament Concludes | Vision Jeunesse Nouvelle', 'Over 800 young athletes compete in football, basketball, and volleyball tournaments promoting sportsmanship and talent scouting.', NULL, 0, 'en', '2026-08-28 13:10:07', '2026-08-28 21:19:32', 'Youth football teams competing in the VJN Inter-School Championship finals', NULL, 0, NULL, '2026-08-10 17:30:00', NULL, NULL, NULL, NULL, 4, 410, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 'public'),
(16, 3, NULL, 'Stories of Change: How a Micro-Grant Sparked Grace’s Sustainable Fashion Enterprise', 'stories-of-change-grace-fashion-enterprise-journey', 'From an unemployed secondary graduate to employing five apprentices, Grace Uwase’s inspiring journey illustrates the transformative impact of Vision Jeunesse Nouvelle’s incubation.', '<p class=\"lead\">Three years ago, 21-year-old Grace Uwase was unsure of her future. Today, her tailoring brand, Atelier Grace Rubavu, supplies custom apparel to schools, businesses, and tourists along Lake Kivu.</p>\n    <p>After graduating from Vision Jeunesse Nouvelle’s tailoring program at the top of her class, Grace received a seed micro-grant and six months of intensive business coaching from Vision Jeunesse Nouvelle mentors.</p>\n    <h2>Mentorship, Dedication, and Community Impact</h2>\n    <p>\"The hardest part was starting without credit history,\" Grace reflects. \"VJN provided the initial sewing machines and connected me with our first institutional contracts. Now, I am proud to train four young women from my own neighborhood.\"</p>\n    <p>Her story exemplifies how targeted vocational training paired with ongoing enterprise mentorship creates sustainable generational change.</p>', 'assets/images/home-slider/educ2.jpg', 'Vision Jeunesse Nouvelle Editorial Team', '0000-00-00 00:00:00', 'published', 'Stories of Change: Grace’s Fashion Enterprise | Vision Jeunesse Nouvelle', 'Inspiring success story of how Vision Jeunesse Nouvelle vocational training and micro-grants enabled a young Rwandan entrepreneur to build a thriving business.', NULL, 2, 'en', '2026-08-28 13:10:07', '2026-08-28 21:38:38', 'Grace Uwase working with young tailoring apprentices in her workshop', NULL, 0, NULL, '2026-08-05 08:30:00', NULL, NULL, NULL, NULL, 5, 520, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 'public'),
(19, 7, NULL, 'Inter-Camp Tournament 2026: A Week of Sports, Talent, and Friendship in Mahama', '2430-august-2026-mahama-refugee-camp-kirehe-district-from-august-24-to-30-mahama-refugee-camp-came-alive-with-energy-teamwork-and-celebration-as-the-4th-edition-of-the-inter-camp-tournament-brought-together-725-young-athletes-from-46-teams-representing-8-', '24–30 August 2026 | Mahama Refugee Camp, Kirehe District\r\n\r\nFrom August 24 to 30, Mahama Refugee Camp came alive with energy, teamwork, and celebration as the 4th edition of the Inter-Camp Tournament brought together 725 young athletes from 46 teams, representing 8 communities across Rwanda, to compete in 6 disciplines.\r\n\r\nAs one of the partners supporting this year\'s edition, Vision Jeunesse Nouvelle (VJN) was proud to be part of a week filled with sports, fun, talent, and friendship.', '<p dir=\"ltr\"><strong>24–30 August 2026 | Mahama Refugee Camp, Kirehe District</strong></p>\r\n<p dir=\"ltr\">From August 24 to 30, Mahama Refugee Camp came alive with energy, teamwork, and celebration as the 4th edition of the Inter-Camp Tournament brought together <strong>725 young athletes</strong> from <strong>46 teams</strong>, representing <strong>8 communities</strong> across Rwanda, to compete in <strong>6 disciplines</strong>.</p>\r\n<p dir=\"ltr\">As one of the partners supporting this year\'s edition, Vision Jeunesse Nouvelle (VJN) was proud to be part of a week filled with sports, fun, talent, and friendship.</p>\r\n<h2 dir=\"ltr\">A Tournament Rooted in Community</h2>\r\n<p dir=\"ltr\">The Inter-Camp Tournament is organized by the Ministry in charge of Emergency Management (MINEMA), in collaboration with the UNHCR Rwanda and partners. Now in its 4th edition, the tournament has grown into one of the most anticipated events on the calendar for refugee children and youth across the country.</p>\r\n<p dir=\"ltr\">This year\'s edition brought together teams from:</p>\r\n<ul dir=\"ltr\">\r\n<li><strong>Mahama Refugee Camp</strong> (Kirehe District) — host community</li>\r\n<li><strong>Nyabiheke Refugee Camp</strong> (Gatsibo District)</li>\r\n<li><strong>Mugombwa Refugee Camp</strong> (Gisagara District)</li>\r\n<li><strong>Kiziba Refugee Camp</strong> (Karongi District)</li>\r\n<li><strong>Kigeme Refugee Camp</strong> (Nyamagabe District)</li>\r\n<li><strong>Nkamira Transit Center</strong> (Rubavu District)</li>\r\n<li><strong>ETM Gashora</strong> (Bugesera District)</li>\r\n<li><strong>Urban Refugees</strong> (City of Kigali)</li>\r\n</ul>\r\n<p dir=\"ltr\">Together, these 8 communities fielded 46 teams and 725 participants, competing across six disciplines: <strong>Football, Basketball, Volleyball, Seat ball, Karate, and Taekwondo.</strong></p>\r\n<h2 dir=\"ltr\">More Than a Game</h2>\r\n<p dir=\"ltr\">For the refugee children and youth who took part, the tournament offered far more than competition. Held during the school holidays, it provided a safe, constructive, and engaging space — helping young people stay away from harmful activities while nurturing a genuine passion for sports.</p>\r\n<p dir=\"ltr\">Beyond the games themselves, the tournament served as a platform for:</p>\r\n<ul dir=\"ltr\">\r\n<li><strong>Community awareness</strong>, bringing camps and host districts together around a shared celebration</li>\r\n<li><strong>Talent development</strong>, giving young athletes a stage to discover and showcase their abilities</li>\r\n<li><strong>Confidence building</strong>, through fair competition, teamwork, and healthy rivalry</li>\r\n<li><strong>Connection and friendship</strong>, as young people from different camps and backgrounds met, competed, and bonded</li>\r\n</ul>\r\n<h2 dir=\"ltr\">VJN\'s Role: Beyond the Games</h2>\r\n<p dir=\"ltr\">At Vision Jeunesse Nouvelle, our involvement in the Inter-Camp Tournament reflects a belief we hold at the core of our work: that young people thrive when they are given spaces to discover, nurture, and develop their talents.</p>\r\n<p dir=\"ltr\">Through our participation, we aim to help create environments where young athletes don\'t just compete — they also build confidence, explore future career opportunities, and form meaningful connections that extend beyond the tournament itself.</p>\r\n<p dir=\"ltr\">Events like this one are a powerful reminder of what\'s possible when government institutions, humanitarian partners, and community organizations come together around the wellbeing and potential of young people.</p>\r\n<h2 dir=\"ltr\">Looking Ahead</h2>\r\n<p dir=\"ltr\">As the 4th edition of the Inter-Camp Tournament comes to a close, we celebrate not just the winners on the scoreboard, but every young athlete who showed up, competed with heart, and walked away with new friendships and renewed confidence.</p>\r\n<p dir=\"ltr\">Vision Jeunesse Nouvelle remains committed to supporting initiatives that empower refugee children and youth across Rwanda, and we look forward to being part of many more editions to come.</p>\r\n<hr>\r\n<p dir=\"ltr\"><em>Vision Jeunesse Nouvelle (VJN) was proud to partner in the 4th Inter-Camp Tournament, organized by MINEMA in collaboration with UNHCR Rwanda and partners</em></p>', 'assets/images/news/news-19-29258c.jpg', 'Administrator', '0000-00-00 00:00:00', 'published', '', '', 'https://pbs.twimg.com/media/HQgmfXQW8AA8lI7?format=jpg&name=4096x4096', 1, 'en', '2026-08-28 16:18:47', '2026-10-16 15:49:55', '', '', 1, NULL, '2026-08-28 16:18:47', 'admin-001', NULL, '', '', 3, 496, NULL, NULL, '', '', '', '', 0, NULL, 'public'),
(20, NULL, NULL, 'Standing Together Against Hate Speech: Validating Rwanda\'s National Action Plan', 'standing-together-against-hate-speech-validating-rwandas-national-action-plan', 'International Day for Countering Hate Speech | Kigali Genocide Memorial\r\n\r\nOn this International Day for Countering Hate Speech, Vision Jeunesse Nouvelle joined partners at the Kigali Genocide Memorial for a landmark event: the validation of the Draft National Action Plan to Prevent and Combat Hate Speech in Rwanda.', '<p dir=\"ltr\">The event was convened in partnership with the <strong>National Unity and Reconciliation Commission (NURC/CNUR)</strong>, <strong>UNDP Rwanda</strong>, and <strong>UNESCO Rwanda</strong>, bringing together a wide range of stakeholders committed to building a safer, more cohesive Rwanda.</p>\r\n<h2 dir=\"ltr\">Why This Matters</h2>\r\n<p dir=\"ltr\">Hate speech remains one of the most corrosive forces undermining peace, unity, and social cohesion — not only in Rwanda, but around the world. Left unaddressed, it can erode trust between communities, fuel division, and, as Rwanda\'s own history has shown, create the conditions for far greater harm.</p>\r\n<p dir=\"ltr\">Marking the International Day for Countering Hate Speech at the Kigali Genocide Memorial was a powerful and deliberate choice of venue — a place that stands as a permanent reminder of where unchecked hate speech can lead, and why coordinated, sustained action to prevent it is so essential.</p>\r\n<h2 dir=\"ltr\">A Coordinated, Inclusive Approach</h2>\r\n<p dir=\"ltr\">The validation event brought together a broad coalition of voices, including:</p>\r\n<ul dir=\"ltr\">\r\n<li><strong>Government institutions</strong>, providing policy leadership and coordination</li>\r\n<li><strong>Development partners</strong>, offering technical and financial support</li>\r\n<li><strong>Civil society organizations</strong>, grounding the plan in community realities</li>\r\n<li><strong>Youth representatives</strong>, ensuring the voices of young people — often both targets and agents of change in this space — are heard</li>\r\n<li><strong>Other key stakeholders</strong> from across Rwandan society</li>\r\n</ul>\r\n<p dir=\"ltr\">Together, participants reviewed and validated the Draft National Action Plan, contributing insights and recommendations to strengthen its approach to:</p>\r\n<ul dir=\"ltr\">\r\n<li><strong>Preventing hate speech</strong> before it spreads and causes harm</li>\r\n<li><strong>Promoting responsible communication</strong>, both online and offline</li>\r\n<li><strong>Strengthening social cohesion</strong>, so that Rwanda\'s diverse communities continue to build trust and unity together</li>\r\n</ul>\r\n<h2 dir=\"ltr\">VJN\'s Commitment</h2>\r\n<p dir=\"ltr\">As an organization working closely with young people across Rwanda, Vision Jeunesse Nouvelle recognizes the critical role youth play in shaping the information environment they live in — as both consumers and creators of the messages that circulate in their communities.</p>\r\n<p dir=\"ltr\">Being part of this validation process reflects our ongoing commitment to supporting initiatives that protect young people from harm, equip them with the tools for responsible communication, and empower them as agents of peace and unity rather than division.</p>\r\n<h2 dir=\"ltr\">Looking Ahead</h2>\r\n<p dir=\"ltr\">The validation of this Draft National Action Plan marks an important step toward a coordinated national response to hate speech — one that unites government, partners, civil society, and youth around a shared goal: a Rwanda where dialogue replaces division, and where every community can thrive free from hate.</p>\r\n<p dir=\"ltr\">Vision Jeunesse Nouvelle remains committed to walking this journey alongside our partners, and to continuing the work of building a more united, resilient, and inclusive Rwanda.</p>\r\n<p dir=\"ltr\"><strong>#NoToHate</strong></p>\r\n<hr>\r\n<p dir=\"ltr\"><em>Vision Jeunesse Nouvelle joined the National Unity and Reconciliation Commission, UNDP Rwanda, and UNESCO Rwanda in convening stakeholders at the Kigali Genocide Memorial for the validation of the Draft National Action Plan to Prevent and Combat Hate Speech in Rwanda.</em></p>', 'assets/images/news/news-20-a74ec4.jpg', 'Administrator', '0000-00-00 00:00:00', 'published', '', '', '', 0, 'en', '2026-08-28 16:31:25', '2026-10-16 15:49:57', '', '', 1, NULL, '2026-06-18 16:31:00', 'admin-001', NULL, '', '', 3, 445, NULL, NULL, '', '', '', '', 0, NULL, 'public'),
(21, 13, NULL, 'Colonie de Vacances 2026: A Month of Joy, Growth, and New Friendships', 'colonie-de-vacances-2026-a-month-of-joy-growth-and-new-friendships', 'On August 20, Vision Jeunesse Nouvelle wrapped up Colonie de Vacances 2026 at the sites bringing together children from the Nyundo, Rugerero, and Kanama sectors of Rubavu District  marking the end of a full month of holiday programming built around safety, joy, and inspiration.', '<p dir=\"ltr\">On August 20, Vision Jeunesse Nouvelle wrapped up <strong>Colonie de Vacances 2026</strong> at the sites bringing together children from the <strong>Nyundo, Rugerero, and Kanama sectors</strong> of Rubavu District — marking the end of a full month of holiday programming built around safety, joy, and inspiration.</p>\r\n<h2 dir=\"ltr\">A Month of Discovery</h2>\r\n<p dir=\"ltr\">For an entire month, children from these three sectors came together in a safe, joyful, and inspiring environment designed to help them grow in every sense. Throughout the program, they had the opportunity to:</p>\r\n<ul dir=\"ltr\">\r\n<li><strong>Discover and nurture their talents</strong></li>\r\n<li><strong>Make new friends</strong> across communities and sectors</li>\r\n<li><strong>Learn new things</strong>, expanding their knowledge and skills</li>\r\n<li><strong>Play sports</strong>, staying active and engaged</li>\r\n<li><strong>Grow in confidence</strong>, building belief in themselves and their abilities</li>\r\n</ul>\r\n<h2 dir=\"ltr\">More Than a Holiday Activity</h2>\r\n<p dir=\"ltr\">For Vision Jeunesse Nouvelle, Colonie de Vacances has always been about more than simply keeping children occupied during the school holidays. It is an opportunity to help children discover what they are capable of, build their confidence, develop their talents, and create positive memories in a space where they feel safe and supported.</p>\r\n<p dir=\"ltr\">Watching the growth over the course of the month — the talents discovered and nurtured, the friendships formed, and the confidence built — was a powerful reminder of why this program matters so much to the children and communities it serves.</p>\r\n<h2 dir=\"ltr\">A Community Effort</h2>\r\n<p dir=\"ltr\">None of this would have been possible without the collective effort of many hands. A heartfelt thank you goes out to:</p>\r\n<ul dir=\"ltr\">\r\n<li>The <strong>children</strong> who brought energy and enthusiasm to every activity</li>\r\n<li>Their <strong>parents</strong>, who trusted and supported the program throughout</li>\r\n<li>The <strong>facilitators and volunteers</strong>, who guided and nurtured the children each day</li>\r\n<li>Our <strong>partners</strong>, including <strong>Misereor</strong>, whose support made this year\'s edition possible</li>\r\n<li>Everyone else who contributed to making this year\'s Colonie de Vacances a success and a joy</li>\r\n</ul>\r\n<h2 dir=\"ltr\">Looking Ahead</h2>\r\n<p dir=\"ltr\">While the sites in Nyundo, Rugerero, and Kanama have now wrapped up, the remaining sites are set to close tomorrow, marking the official end of this year\'s edition of Colonie de Vacances.</p>\r\n<p dir=\"ltr\">As we close this chapter, we carry forward the memories, friendships, and confidence built by every child who took part — and we look forward to continuing this journey next year.</p>\r\n<p dir=\"ltr\"><video style=\"width: 674px; height: 337px;\" controls=\"controls\" width=\"674\" height=\"337\"> <source src=\"https://x.com/visionjeunesse2/status/2090472850175963318/video/1\"></video></p>\r\n<p dir=\"ltr\"><strong>#ColonieDeVacances2026 #VJNEmpowers</strong></p>\r\n<hr>\r\n<p dir=\"ltr\"><em>Colonie de Vacances 2026 brought together children from across Rubavu District for a month-long holiday program focused on talent development, friendship, and confidence-building, supported by Misereor and other partners.</em></p>', 'assets/images/news/news-21-460502.jpg', 'Administrator', '0000-00-00 00:00:00', 'published', '', '', '', 0, 'en', '2026-08-29 13:11:54', '2026-10-16 15:50:01', '', '', 1, NULL, '2026-08-29 13:11:54', 'admin-001', NULL, '', '', 2, 389, NULL, NULL, '', '', '', '', 0, NULL, 'public'),
(22, 11, NULL, 'Kirehe Students Trained to Lead the Fight Against Gender-Based Violence in Schools', 'kirehe-students-trained-to-lead-the-fight-against-gender-based-violence-in-schools', 'With the support of the Imbuto Foundation, Vision Jeunesse Nouvelle conducted a 2-day training in Kirehe District for students and school discipline leaders, equipping them to establish Gender-Based Violence (GBV) clubs and lead awareness efforts within their own school communities.\r\n\r\nEmpowering Peer Leaders\r\n\r\nRather than relying solely on adults to drive awareness, this training placed the responsibility — and the tools — directly in the hands of students and discipline leaders who are already trusted voices within their schools. Over the course of two days, participants gained the knowledge and skills needed to:\r\n\r\nEstablish GBV clubs within their schools, creating structured, ongoing spaces for awareness and support\r\nShare awareness messages with their peers, using language and approaches that resonate with fellow students\r\nRecognize and respond appropriately to issues related to gender-based violence within their school environment\r\nWhy Peer-Led Awareness Matters\r\n\r\nStudents often listen most closely to their peers. By training discipline leaders and student representatives directly, this initiative builds a sustainable, peer-driven model for awareness — one that continues long after the training itself ends, as newly equipped leaders carry these messages into their daily interactions with classmates.\r\n\r\nThis approach contributes directly to safer and more informed school communities, where students feel empowered to speak up, support one another, and challenge harmful behaviors and attitudes.\r\n\r\nA Partnership for Safer Schools\r\n\r\nThis training was made possible through the continued support of the Imbuto Foundation, whose partnership with Vision Jeunesse Nouvelle reflects a shared commitment to protecting young people and building safer, healthier school environments across Rwanda.\r\n\r\nLooking Ahead\r\n\r\nAs the newly trained student leaders return to their schools to establish GBV clubs and begin sharing awareness messages with their peers, we look forward to seeing these clubs grow into lasting platforms for dialogue, support, and protection within their school communities.\r\n\r\nVision Jeunesse Nouvelle remains committed to working alongside partners like the Imbuto Foundation to build a safer, more informed generation of young people across Kirehe District and beyond.\r\n\r\nVision Jeunesse Nouvelle, with support from the Imbuto Foundation, trained students and school discipline leaders in Kirehe District to establish GBV clubs and lead peer awareness efforts in their schools.', '<p dir=\"ltr\">With the support of the <strong>Imbuto Foundation</strong>, Vision Jeunesse Nouvelle conducted a <strong>2-day training</strong> in Kirehe District for <strong>students and school discipline leaders</strong>, equipping them to establish <strong>Gender-Based Violence (GBV) clubs</strong> and lead awareness efforts within their own school communities.</p>\r\n<h2 dir=\"ltr\">Empowering Peer Leaders</h2>\r\n<p dir=\"ltr\">Rather than relying solely on adults to drive awareness, this training placed the responsibility — and the tools — directly in the hands of students and discipline leaders who are already trusted voices within their schools. Over the course of two days, participants gained the knowledge and skills needed to:</p>\r\n<ul dir=\"ltr\">\r\n<li><strong>Establish GBV clubs</strong> within their schools, creating structured, ongoing spaces for awareness and support</li>\r\n<li><strong>Share awareness messages with their peers</strong>, using language and approaches that resonate with fellow students</li>\r\n<li><strong>Recognize and respond appropriately</strong> to issues related to gender-based violence within their school environment<img src=\"https://pbs.twimg.com/media/HDmG7B1WEAEHhX8?format=jpg&amp;name=medium\" alt=\"\"></li>\r\n</ul>\r\n<h2 dir=\"ltr\">Why Peer-Led Awareness Matters</h2>\r\n<p dir=\"ltr\">Students often listen most closely to their peers. By training discipline leaders and student representatives directly, this initiative builds a sustainable, peer-driven model for awareness — one that continues long after the training itself ends, as newly equipped leaders carry these messages into their daily interactions with classmates.</p>\r\n<p dir=\"ltr\">This approach contributes directly to <strong>safer and more informed school communities</strong>, where students feel empowered to speak up, support one another, and challenge harmful behaviors and attitudes.</p>\r\n<h2 dir=\"ltr\">A Partnership for Safer Schools</h2>\r\n<p dir=\"ltr\">This training was made possible through the continued support of the <strong>Imbuto Foundation</strong>, whose partnership with Vision Jeunesse Nouvelle reflects a shared commitment to protecting young people and building safer, healthier school environments across Rwanda.</p>\r\n<h2 dir=\"ltr\">Looking Ahead</h2>\r\n<p dir=\"ltr\">As the newly trained student leaders return to their schools to establish GBV clubs and begin sharing awareness messages with their peers, we look forward to seeing these clubs grow into lasting platforms for dialogue, support, and protection within their school communities.</p>\r\n<p dir=\"ltr\">Vision Jeunesse Nouvelle remains committed to working alongside partners like the Imbuto Foundation to build a safer, more informed generation of young people across Kirehe District and beyond.</p>\r\n<hr>\r\n<p dir=\"ltr\"><em>Vision Jeunesse Nouvelle, with support from the Imbuto Foundation, trained students and school discipline leaders in Kirehe District to establish GBV clubs and lead peer awareness efforts in their schools.</em></p>', 'assets/images/news/news-22-0da102.jpg', 'Administrator', '0000-00-00 00:00:00', 'published', '', '', '', 0, 'en', '2026-08-29 14:50:23', '2026-10-16 15:50:05', '', '', 1, NULL, '2026-03-17 01:20:00', 'admin-001', NULL, '', '', 2, 354, NULL, NULL, '', '', '', '', 0, NULL, 'public'),
(23, 3, NULL, 'Parents Pledge to Help Their Children Nurture the Talents They Discovered', 'parents-pledge-to-help-their-children-nurture-the-talents-they-discovered', 'Parents in Rubavu District say they are ready to play their part in helping their children develop the talents they have discovered. This was announced at the closing of the Colonie de Vacances program, organized by Vision Jeunesse Nouvelle, which this year brought together more than 700 children during the long school holidays.', '<p dir=\"ltr\">For 20 days, children from different parts of Rubavu District came together under the <em>Colonie de Vacances</em> program, designed to keep them constructively engaged during the holidays. Alongside values-based lessons, the program also helped children discover the talents they carry within them.</p>\r\n<p dir=\"ltr\">Parents came to see for themselves how their children were showcasing their talents. Several admitted that when they first sent their children to the program, they didn\'t fully understand what their children stood to gain from it  but now, they say, they appreciate the results.</p>\r\n<p dir=\"ltr\">Mujawumana Ziada said: \"They told me that here at Vision Jeunesse Nouvelle, children come with different talents. At first I was hesitant, but once I looked closely at what they do, I found it to be good it protects them from bad habits and from idleness, so I let them go.\"</p>\r\n<h2 dir=\"ltr\">Children Showed Off Their Skills in Traditional Dance</h2>\r\n<p dir=\"ltr\">Ntirivamunda Pascal, whose child discovered a talent for traditional dance, said: \"What I see is that this has helped children during this holiday period and kept them from wandering aimlessly. I went and watched for myself, and I found it to be a good thing. This program was put in place, and I truly appreciate it I even saw games they played that impressed me.\"</p>\r\n<p dir=\"ltr\">Parents went on to say that they too intend to play an active role, so that the talents their children have shown can continue to grow talents that, they noted, could even become a source of income in the future.</p>\r\n<blockquote>\r\n<p dir=\"ltr\">Ziada added: \"We are ready to help by giving them the freedom to come and take part in these activities during the holidays, and even when they\'re home from school  if they have free time and tell me they\'re going to their activity, I\'ll give them that freedom, and I\'ll give them the chance for those talents to keep developing.\"</p>\r\n</blockquote>\r\n<h2 dir=\"ltr\">Sports Talents Were Also Nurtured</h2>\r\n<p dir=\"ltr\">Pascal also shared: \"He used to tell me he was going to dance, and I didn\'t even know he could dance. But I found out he\'s a champion among champions  it really impressed me. I don\'t know if I\'ll find something to reward him with, but I have to help him keep going with this, because I\'ve seen he\'s not looking back.\"</p>\r\n<p dir=\"ltr\">The coordinator of the National Youth Council in Rubavu District, Ngoga Kalisa Deo, noted that supporting children during the holidays is valuable  particularly because, as a border district, it helps protect young people from crossing into neighboring countries through irregular means.</p>\r\n<blockquote>\r\n<p dir=\"ltr\">He said: \"Especially in a border district like this one, young people can often end up using irregular routes, or engaging in inappropriate activities, and sometimes this shows up in aimless, idle behavior. Having partners who play a role in supporting national and district leadership to look after this youth is truly valuable.\"</p>\r\n</blockquote>\r\n<p dir=\"ltr\">He also spoke about the importance of identifying young people\'s talents early: \"When it comes to youth talent, as far as we know, there is no one without a talent. But a person\'s talent only truly benefits them once they are helped to find direction, understand their talent, and start putting it to use while they are still young.\"</p>\r\n<h2 dir=\"ltr\">Everyone Was Helped to Discover Their Talent — Some Found Theirs in the Arts</h2>\r\n<p dir=\"ltr\">The Director of Vision Jeunesse Nouvelle, Brother Vital Ringuyeneza, asked the children who completed <em>Colonie de Vacances</em> to carry good conduct with them as they return to school, and to continue developing the talents they have discovered.</p>\r\n<p dir=\"ltr\">He said: \"When you get to school, will you put to good use the talents you\'ve discovered? Yes? Secondly, we ask you to continue showing good conduct. Everyone has these talents  go to school and you\'ll find some who dance, some who play football, some who do karate. Keep practicing, and it will sustain you.\"</p>\r\n<p dir=\"ltr\">He assured the children and young people that Vision Jeunesse Nouvelle will continue to support them throughout every holiday period. \"As Vision Jeunesse Nouvelle, whenever you are on holiday, come and join us here, and we will continue to support you.\"</p>\r\n<p dir=\"ltr\"><em>Colonie de Vacances</em> takes place every year during the holidays that mark the end of the school year, helping participants discover their talents across a range of categories including football, basketball, arts and crafts, traditional and modern dance, poetry and theater, physical exercise, and martial arts and combat sports. In Rubavu District alone, more than 700 children took part this year.</p>', 'https://izubaradiotv.rw/uploads/images/202608/image_870x_6a8dbe1f65b7c.jpg', 'Administrator', '0000-00-00 00:00:00', 'published', '', '', '', 0, 'en', '2026-08-29 15:09:40', '2026-08-29 15:09:40', '', '', 1, NULL, '2026-08-29 15:09:40', 'admin-001', NULL, '', '', 4, 736, NULL, NULL, '', '', '', '', 0, NULL, 'public');

-- ----------------------------------------------------------------------------
-- Table structure for table `news_article_tags`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `news_article_tags`;
CREATE TABLE IF NOT EXISTS `news_article_tags` (
  `article_id` int(10) unsigned NOT NULL,
  `tag_id` int(10) unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`article_id`,`tag_id`),
  KEY `idx_tag` (`tag_id`),
  CONSTRAINT `news_article_tags_ibfk_1` FOREIGN KEY (`article_id`) REFERENCES `news` (`id`) ON DELETE CASCADE,
  CONSTRAINT `news_article_tags_ibfk_2` FOREIGN KEY (`tag_id`) REFERENCES `news_tags` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `news_article_tags` (5 rows)
INSERT INTO `news_article_tags` (`article_id`, `tag_id`, `created_at`) VALUES
(11, 3, '2026-08-28 20:47:18'),
(19, 3, '2026-08-28 16:18:47'),
(21, 3, '2026-08-29 13:11:54'),
(22, 3, '2026-08-29 14:50:30'),
(23, 3, '2026-08-29 15:09:40');

-- ----------------------------------------------------------------------------
-- Table structure for table `news_categories`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `news_categories`;
CREATE TABLE IF NOT EXISTS `news_categories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `icon` varchar(50) DEFAULT NULL,
  `color` varchar(7) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `news_categories` (14 rows)
INSERT INTO `news_categories` (`id`, `name`, `slug`, `description`, `display_order`, `is_active`, `created_at`, `icon`, `color`, `updated_at`) VALUES
(1, 'Updates', 'updates', NULL, 0, 1, '2026-08-22 23:52:55', NULL, NULL, '2026-08-26 10:57:56'),
(2, 'Events', 'events', NULL, 0, 1, '2026-08-22 23:52:55', NULL, NULL, '2026-08-26 10:57:56'),
(3, 'Success Stories', 'success-stories', NULL, 0, 1, '2026-08-22 23:52:55', 'bi-stars', '#f59e0b', '2026-08-28 13:10:07'),
(4, 'Announcements', 'announcements', NULL, 0, 1, '2026-08-22 23:52:55', 'bi-megaphone-fill', '#64748b', '2026-08-28 13:10:07'),
(5, 'Youth', 'youth', NULL, 1, 1, '2026-08-26 10:57:56', 'bi-people-fill', '#2563eb', '2026-08-28 13:10:07'),
(6, 'Education', 'education', NULL, 2, 1, '2026-08-26 10:57:56', 'bi-book-fill', '#0284c7', '2026-08-28 13:10:07'),
(7, 'Sports', 'sports', NULL, 3, 1, '2026-08-26 10:57:56', 'bi-trophy-fill', '#e11d48', '2026-08-28 13:10:07'),
(8, 'Culture & Arts', 'culture', NULL, 4, 1, '2026-08-26 10:57:56', 'bi-palette-fill', '#9333ea', '2026-08-28 13:10:07'),
(9, 'Economic Empowerment', 'economic', NULL, 5, 1, '2026-08-26 10:57:56', 'bi-briefcase-fill', '#d97706', '2026-08-28 13:10:07'),
(10, 'Peacebuilding', 'peace', NULL, 6, 1, '2026-08-26 10:57:56', 'bi-peace-fill', '#0d9488', '2026-08-28 13:10:07'),
(11, 'Health', 'health', NULL, 7, 1, '2026-08-26 10:57:56', 'bi-heart-pulse-fill', '#16a34a', '2026-08-28 13:10:07'),
(12, 'VTC', 'vtc', NULL, 8, 1, '2026-08-26 10:57:56', 'bi-tools', '#6b7280', '2026-08-26 10:57:56'),
(13, 'Community', 'community', NULL, 9, 1, '2026-08-26 10:57:56', 'bi-building', '#14b8a6', '2026-08-26 10:57:56'),
(14, 'Organizational News', 'org-news', NULL, 11, 1, '2026-08-26 10:57:56', 'bi-newspaper', '#6366f1', '2026-08-26 10:57:56');

-- ----------------------------------------------------------------------------
-- Table structure for table `news_revisions`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `news_revisions`;
CREATE TABLE IF NOT EXISTS `news_revisions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `article_id` int(10) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` longtext NOT NULL,
  `excerpt` text DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `created_by` varchar(36) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_article` (`article_id`),
  KEY `idx_created` (`created_at`),
  CONSTRAINT `news_revisions_ibfk_1` FOREIGN KEY (`article_id`) REFERENCES `news` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `news_revisions` (6 rows)
INSERT INTO `news_revisions` (`id`, `article_id`, `title`, `content`, `excerpt`, `status`, `created_by`, `created_at`) VALUES
(2, 10, 'Vocational Training Academy Equips 140 Young Artisans with Certified Market Skills', '<p class=\"lead\">At the Vision Jeunesse Nouvelle Technical and Vocational Training Center in Gisenyi, 140 young women and men celebrated their graduation after completing rigorous nine-month accredited vocational apprenticeships.</p>\n    <p>The curriculum, developed in partnership with national vocational authorities and regional master craftspeople, combines direct technical training with financial literacy, cooperative management, and workplace safety standards.</p>\n    <h2>Transforming Raw Ambition into Sustainable Livelihoods</h2>\n    <p>Equipping young people who previously lacked formal educational opportunities with certified, market-aligned trades has immediate cascading benefits for local household resilience. Over 82% of graduates from previous cohorts secured gainful self-employment or joined registered artisan cooperatives within six months of completion.</p>\n    <blockquote>\"The training gave me not only technical mastery in industrial garment construction, but also the confidence to open my own workshop and employ two apprentice assistants.\" &mdash; Marie Claire Mukamisha, 2026 Graduate</blockquote>\n    <p>Each graduate received an initial starter toolset funded by international development partners, enabling immediate transition into commercial production.</p>', 'Through hands-on apprenticeships in tailoring, culinary arts, electrical installation, and carpentry, VJN graduates gain internationally accredited certification and enterprise toolkits.', 'published', 'admin-001', '2026-08-28 20:30:40'),
(3, 10, 'Vocational Training Academy Equips 140 Young Artisans with Certified Market Skills', '<p>Test content preserved for date-edit smoke test.</p>', '', 'published', 'admin-001', '2026-08-28 20:35:17'),
(4, 20, 'Standing Together Against Hate Speech: Validating Rwanda\'s National Action Plan', '<p dir=\"ltr\">The event was convened in partnership with the <strong>National Unity and Reconciliation Commission (NURC/CNUR)</strong>, <strong>UNDP Rwanda</strong>, and <strong>UNESCO Rwanda</strong>, bringing together a wide range of stakeholders committed to building a safer, more cohesive Rwanda.</p>\r\n<h2 dir=\"ltr\">Why This Matters</h2>\r\n<p dir=\"ltr\">Hate speech remains one of the most corrosive forces undermining peace, unity, and social cohesion — not only in Rwanda, but around the world. Left unaddressed, it can erode trust between communities, fuel division, and, as Rwanda\'s own history has shown, create the conditions for far greater harm.</p>\r\n<p dir=\"ltr\">Marking the International Day for Countering Hate Speech at the Kigali Genocide Memorial was a powerful and deliberate choice of venue — a place that stands as a permanent reminder of where unchecked hate speech can lead, and why coordinated, sustained action to prevent it is so essential.</p>\r\n<h2 dir=\"ltr\">A Coordinated, Inclusive Approach</h2>\r\n<p dir=\"ltr\">The validation event brought together a broad coalition of voices, including:</p>\r\n<ul dir=\"ltr\">\r\n<li><strong>Government institutions</strong>, providing policy leadership and coordination</li>\r\n<li><strong>Development partners</strong>, offering technical and financial support</li>\r\n<li><strong>Civil society organizations</strong>, grounding the plan in community realities</li>\r\n<li><strong>Youth representatives</strong>, ensuring the voices of young people — often both targets and agents of change in this space — are heard</li>\r\n<li><strong>Other key stakeholders</strong> from across Rwandan society</li>\r\n</ul>\r\n<p dir=\"ltr\">Together, participants reviewed and validated the Draft National Action Plan, contributing insights and recommendations to strengthen its approach to:</p>\r\n<ul dir=\"ltr\">\r\n<li><strong>Preventing hate speech</strong> before it spreads and causes harm</li>\r\n<li><strong>Promoting responsible communication</strong>, both online and offline</li>\r\n<li><strong>Strengthening social cohesion</strong>, so that Rwanda\'s diverse communities continue to build trust and unity together</li>\r\n</ul>\r\n<h2 dir=\"ltr\">VJN\'s Commitment</h2>\r\n<p dir=\"ltr\">As an organization working closely with young people across Rwanda, Vision Jeunesse Nouvelle recognizes the critical role youth play in shaping the information environment they live in — as both consumers and creators of the messages that circulate in their communities.</p>\r\n<p dir=\"ltr\">Being part of this validation process reflects our ongoing commitment to supporting initiatives that protect young people from harm, equip them with the tools for responsible communication, and empower them as agents of peace and unity rather than division.</p>\r\n<h2 dir=\"ltr\">Looking Ahead</h2>\r\n<p dir=\"ltr\">The validation of this Draft National Action Plan marks an important step toward a coordinated national response to hate speech — one that unites government, partners, civil society, and youth around a shared goal: a Rwanda where dialogue replaces division, and where every community can thrive free from hate.</p>\r\n<p dir=\"ltr\">Vision Jeunesse Nouvelle remains committed to walking this journey alongside our partners, and to continuing the work of building a more united, resilient, and inclusive Rwanda.</p>\r\n<p dir=\"ltr\"><strong>#NoToHate</strong></p>\r\n<hr>\r\n<p dir=\"ltr\"><em>Vision Jeunesse Nouvelle joined the National Unity and Reconciliation Commission, UNDP Rwanda, and UNESCO Rwanda in convening stakeholders at the Kigali Genocide Memorial for the validation of the Draft National Action Plan to Prevent and Combat Hate Speech in Rwanda.</em></p>', 'International Day for Countering Hate Speech | Kigali Genocide Memorial\r\n\r\nOn this International Day for Countering Hate Speech, Vision Jeunesse Nouvelle joined partners at the Kigali Genocide Memorial for a landmark event: the validation of the Draft National Action Plan to Prevent and Combat Hate Speech in Rwanda.', 'published', 'admin-001', '2026-08-28 20:37:14'),
(5, 11, 'Inter-District Youth Dialogue Forums Expand Across Western Province Communities', '<p class=\"lead\">Over 650 youth peace champions gathered for the semi-annual Western Province Youth Peace Conference organized by Vision Jeunesse Nouvelle’s Peace Building pillar.</p>\n    <p>The dialogue initiative bridges generational perspectives through participatory theater, mediation workshops, and community-led problem solving. By establishing peer mediation clubs in secondary schools and village clusters, the program resolves grassroots disputes while fostering enduring civic solidarity.</p>\n    <h2>Strengthening Community Resilience Through Constructive Dialogue</h2>\n    <p>Facilitated by certified youth trainers, the program trains participants in non-violent communication, emotional intelligence, and collaborative community governance.</p>\n    <p>Local administrative leaders commended the initiative for substantially reducing neighborhood tensions and creating safe spaces where young people articulate their aspirations constructively.</p>', 'Community peace ambassadors lead weekly inter-generational dialogues, promoting conflict resolution, trauma healing, and social harmony across Rubavu, Rutsiro, and Nyabihu.', 'published', 'admin-001', '2026-08-28 20:47:18'),
(6, 10, 'Vocational Training Academy Equips 140 Young Artisans with Certified Market Skills', '<p>with csrf test</p>', 'Through hands-on apprenticeships in tailoring, culinary arts, electrical installation, and carpentry, Vision Jeunesse Nouvelle graduates gain internationally accredited certification and enterprise toolkits.', 'published', 'admin-001', '2026-08-29 14:03:11'),
(7, 22, 'Kirehe Students Trained to Lead the Fight Against Gender-Based Violence in Schools', '<p dir=\"ltr\">With the support of the <strong>Imbuto Foundation</strong>, Vision Jeunesse Nouvelle conducted a <strong>2-day training</strong> in Kirehe District for <strong>students and school discipline leaders</strong>, equipping them to establish <strong>Gender-Based Violence (GBV) clubs</strong> and lead awareness efforts within their own school communities.</p>\r\n<h2 dir=\"ltr\">Empowering Peer Leaders</h2>\r\n<p dir=\"ltr\">Rather than relying solely on adults to drive awareness, this training placed the responsibility — and the tools — directly in the hands of students and discipline leaders who are already trusted voices within their schools. Over the course of two days, participants gained the knowledge and skills needed to:</p>\r\n<ul dir=\"ltr\">\r\n<li><strong>Establish GBV clubs</strong> within their schools, creating structured, ongoing spaces for awareness and support</li>\r\n<li><strong>Share awareness messages with their peers</strong>, using language and approaches that resonate with fellow students</li>\r\n<li><strong>Recognize and respond appropriately</strong> to issues related to gender-based violence within their school environment<img src=\"https://pbs.twimg.com/media/HDmG7B1WEAEHhX8?format=jpg&amp;name=medium\" alt=\"\"></li>\r\n</ul>\r\n<h2 dir=\"ltr\">Why Peer-Led Awareness Matters</h2>\r\n<p dir=\"ltr\">Students often listen most closely to their peers. By training discipline leaders and student representatives directly, this initiative builds a sustainable, peer-driven model for awareness — one that continues long after the training itself ends, as newly equipped leaders carry these messages into their daily interactions with classmates.</p>\r\n<p dir=\"ltr\">This approach contributes directly to <strong>safer and more informed school communities</strong>, where students feel empowered to speak up, support one another, and challenge harmful behaviors and attitudes.</p>\r\n<h2 dir=\"ltr\">A Partnership for Safer Schools</h2>\r\n<p dir=\"ltr\">This training was made possible through the continued support of the <strong>Imbuto Foundation</strong>, whose partnership with Vision Jeunesse Nouvelle reflects a shared commitment to protecting young people and building safer, healthier school environments across Rwanda.</p>\r\n<h2 dir=\"ltr\">Looking Ahead</h2>\r\n<p dir=\"ltr\">As the newly trained student leaders return to their schools to establish GBV clubs and begin sharing awareness messages with their peers, we look forward to seeing these clubs grow into lasting platforms for dialogue, support, and protection within their school communities.</p>\r\n<p dir=\"ltr\">Vision Jeunesse Nouvelle remains committed to working alongside partners like the Imbuto Foundation to build a safer, more informed generation of young people across Kirehe District and beyond.</p>\r\n<hr>\r\n<p dir=\"ltr\"><em>Vision Jeunesse Nouvelle, with support from the Imbuto Foundation, trained students and school discipline leaders in Kirehe District to establish GBV clubs and lead peer awareness efforts in their schools.</em></p>', 'With the support of the Imbuto Foundation, Vision Jeunesse Nouvelle conducted a 2-day training in Kirehe District for students and school discipline leaders, equipping them to establish Gender-Based Violence (GBV) clubs and lead awareness efforts within their own school communities.\r\n\r\nEmpowering Peer Leaders\r\n\r\nRather than relying solely on adults to drive awareness, this training placed the responsibility — and the tools — directly in the hands of students and discipline leaders who are already trusted voices within their schools. Over the course of two days, participants gained the knowledge and skills needed to:\r\n\r\nEstablish GBV clubs within their schools, creating structured, ongoing spaces for awareness and support\r\nShare awareness messages with their peers, using language and approaches that resonate with fellow students\r\nRecognize and respond appropriately to issues related to gender-based violence within their school environment\r\nWhy Peer-Led Awareness Matters\r\n\r\nStudents often listen most closely to their peers. By training discipline leaders and student representatives directly, this initiative builds a sustainable, peer-driven model for awareness — one that continues long after the training itself ends, as newly equipped leaders carry these messages into their daily interactions with classmates.\r\n\r\nThis approach contributes directly to safer and more informed school communities, where students feel empowered to speak up, support one another, and challenge harmful behaviors and attitudes.\r\n\r\nA Partnership for Safer Schools\r\n\r\nThis training was made possible through the continued support of the Imbuto Foundation, whose partnership with Vision Jeunesse Nouvelle reflects a shared commitment to protecting young people and building safer, healthier school environments across Rwanda.\r\n\r\nLooking Ahead\r\n\r\nAs the newly trained student leaders return to their schools to establish GBV clubs and begin sharing awareness messages with their peers, we look forward to seeing these clubs grow into lasting platforms for dialogue, support, and protection within their school communities.\r\n\r\nVision Jeunesse Nouvelle remains committed to working alongside partners like the Imbuto Foundation to build a safer, more informed generation of young people across Kirehe District and beyond.\r\n\r\nVision Jeunesse Nouvelle, with support from the Imbuto Foundation, trained students and school discipline leaders in Kirehe District to establish GBV clubs and lead peer awareness efforts in their schools.', 'published', 'admin-001', '2026-08-29 14:50:30');

-- ----------------------------------------------------------------------------
-- Table structure for table `news_tag_relations`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `news_tag_relations`;
CREATE TABLE IF NOT EXISTS `news_tag_relations` (
  `news_id` int(10) unsigned NOT NULL,
  `tag_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`news_id`,`tag_id`),
  KEY `tag_id` (`tag_id`),
  CONSTRAINT `news_tag_relations_ibfk_1` FOREIGN KEY (`news_id`) REFERENCES `news` (`id`) ON DELETE CASCADE,
  CONSTRAINT `news_tag_relations_ibfk_2` FOREIGN KEY (`tag_id`) REFERENCES `news_tags` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table structure for table `news_tags`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `news_tags`;
CREATE TABLE IF NOT EXISTS `news_tags` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `description` text DEFAULT NULL,
  `color` varchar(7) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `news_tags` (5 rows)
INSERT INTO `news_tags` (`id`, `name`, `slug`, `created_at`, `description`, `color`, `updated_at`) VALUES
(1, 'Vocational Training', 'vocational-training', '2026-08-28 14:19:42', NULL, NULL, '2026-08-28 14:19:42'),
(2, 'Education', 'education', '2026-08-28 14:19:42', NULL, NULL, '2026-08-28 14:19:42'),
(3, 'Youth Empowerment', 'youth-empowerment', '2026-08-28 14:19:42', NULL, NULL, '2026-08-28 14:19:42'),
(4, 'Rubavu', 'rubavu', '2026-08-28 14:19:42', NULL, NULL, '2026-08-28 14:19:42'),
(5, 'Peacebuilding', 'peacebuilding', '2026-08-28 14:19:42', NULL, NULL, '2026-08-28 14:19:42');

-- ----------------------------------------------------------------------------
-- Table structure for table `page_revisions`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `page_revisions`;
CREATE TABLE IF NOT EXISTS `page_revisions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `page_id` int(10) unsigned NOT NULL,
  `version` int(10) unsigned NOT NULL,
  `content_snapshot` longtext NOT NULL COMMENT 'JSON: {sections:[...], seo:{...}}',
  `created_by` varchar(36) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_page_version` (`page_id`,`version`),
  CONSTRAINT `fk_page_revisions_page` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `page_revisions` (3 rows)
INSERT INTO `page_revisions` (`id`, `page_id`, `version`, `content_snapshot`, `created_by`, `created_at`) VALUES
(1, 2, 1, '{\"sections\":[{\"id\":3,\"page_id\":2,\"section_key\":\"hero\",\"section_type\":\"hero\",\"title\":\"Hero\",\"content_json\":\"{\\\"eyebrow\\\":\\\"Official Registered Youth NGO (RGB)\\\",\\\"eyebrow_fr\\\":\\\"ONG Enregistrée au Rwanda (RGB)\\\",\\\"heading\\\":\\\"Igniting the Power & Potential of Rwandan Youth\\\",\\\"heading_fr\\\":\\\"Donner des Ailes à la Jeunesse Rwandaise\\\",\\\"description\\\":\\\"For over two decades, Vision Jeunesse Nouvelle (VJN) has pioneered transformative youth empowerment in Rwanda through technical skills training, peacebuilding, reproductive healthcare, athletics, and social entrepreneurship.\\\",\\\"description_fr\\\":\\\"Depuis plus de deux décennies, Vision Jeunesse Nouvelle (VJN) façonne un avenir prometteur pour des milliers de jeunes à travers la formation professionnelle, la paix, la santé intégrale, le sport et l\'entrepreneuriat.\\\",\\\"primary_text\\\":\\\"Explore Our Story\\\",\\\"primary_text_fr\\\":\\\"Découvrir Notre Histoire\\\",\\\"primary_url\\\":\\\"#our-story\\\",\\\"secondary_text\\\":\\\"Our 5 Focus Areas\\\",\\\"secondary_text_fr\\\":\\\"Nos 5 Programmes\\\",\\\"secondary_url\\\":\\\"programs\\\"}\",\"display_order\":0,\"is_visible\":1,\"created_at\":\"2026-09-27 12:40:26\",\"updated_at\":\"2026-09-27 13:11:37\",\"content\":{\"eyebrow\":\"Official Registered Youth NGO (RGB)\",\"eyebrow_fr\":\"ONG Enregistrée au Rwanda (RGB)\",\"heading\":\"Igniting the Power & Potential of Rwandan Youth\",\"heading_fr\":\"Donner des Ailes à la Jeunesse Rwandaise\",\"description\":\"For over two decades, Vision Jeunesse Nouvelle (VJN) has pioneered transformative youth empowerment in Rwanda through technical skills training, peacebuilding, reproductive healthcare, athletics, and social entrepreneurship.\",\"description_fr\":\"Depuis plus de deux décennies, Vision Jeunesse Nouvelle (VJN) façonne un avenir prometteur pour des milliers de jeunes à travers la formation professionnelle, la paix, la santé intégrale, le sport et l\'entrepreneuriat.\",\"primary_text\":\"Explore Our Story\",\"primary_text_fr\":\"Découvrir Notre Histoire\",\"primary_url\":\"#our-story\",\"secondary_text\":\"Our 5 Focus Areas\",\"secondary_text_fr\":\"Nos 5 Programmes\",\"secondary_url\":\"programs\"}},{\"id\":4,\"page_id\":2,\"section_key\":\"stats\",\"section_type\":\"stats\",\"title\":\"Key Impact Stats\",\"content_json\":\"{\\\"heading\\\":\\\"\\\",\\\"heading_fr\\\":\\\"\\\"}\",\"display_order\":1,\"is_visible\":1,\"created_at\":\"2026-09-27 12:40:26\",\"updated_at\":\"2026-09-27 13:11:37\",\"content\":{\"heading\":\"\",\"heading_fr\":\"\"},\"stats\":[{\"id\":21,\"section_id\":4,\"number\":\"15,000+\",\"label\":\"Youth Empowered\",\"label_fr\":\"Jeunes Autonomisés\",\"description\":null,\"description_fr\":null,\"icon\":null,\"display_order\":0,\"is_active\":1,\"created_at\":\"2026-09-27 13:11:37\",\"updated_at\":\"2026-09-27 13:11:37\"},{\"id\":22,\"section_id\":4,\"number\":\"85%+\",\"label\":\"Employment / Enterprise Rate\",\"label_fr\":\"Taux d\'Emploi Post-Formation\",\"description\":null,\"description_fr\":null,\"icon\":null,\"display_order\":1,\"is_active\":1,\"created_at\":\"2026-09-27 13:11:37\",\"updated_at\":\"2026-09-27 13:11:37\"},{\"id\":23,\"section_id\":4,\"number\":\"45+\",\"label\":\"Staff & Field Instructors\",\"label_fr\":\"Éducateurs & Formateurs\",\"description\":null,\"description_fr\":null,\"icon\":null,\"display_order\":2,\"is_active\":1,\"created_at\":\"2026-09-27 13:11:37\",\"updated_at\":\"2026-09-27 13:11:37\"},{\"id\":24,\"section_id\":4,\"number\":\"20+\",\"label\":\"Years of Trust & Service\",\"label_fr\":\"Ans d\'Excellence\",\"description\":null,\"description_fr\":null,\"icon\":null,\"display_order\":3,\"is_active\":1,\"created_at\":\"2026-09-27 13:11:37\",\"updated_at\":\"2026-09-27 13:11:37\"}]},{\"id\":5,\"page_id\":2,\"section_key\":\"introduction\",\"section_type\":\"text\",\"title\":\"Our Story introduction\",\"content_json\":\"{\\\"eyebrow\\\":\\\"Our Roots & Heritage\\\",\\\"eyebrow_fr\\\":\\\"Notre Parcours & Origine\\\",\\\"heading\\\":\\\"A Purpose-Driven Response to Youth Vulnerability in Rwanda\\\",\\\"heading_fr\\\":\\\"Une Réponse Concrète aux Défis de la Jeunesse au Rwanda\\\",\\\"body_html\\\":\\\"<p>Vision Jeunesse Nouvelle was established to rebuild social fabric, create job-ready skills, and provide vulnerable youth with dignity, hope, and marketable livelihoods.</p><p>Initiated through the visionary leadership of the Brothers of Christian Instruction (FIC) alongside grassroots and international partners, Vision Jeunesse Nouvelle began with modest carpentry and literacy workshops in Rubavu. Today, it has grown into an accredited institution celebrated by the Rwanda Governance Board (RGB), TVET authorities, and international development agencies.</p><p>Our 360-degree holistic approach blends market-driven vocational certifications with adolescent health, psychosocial healing, sportsmanship, and micro-savings cooperatives (VSLAs) ensuring lifelong self-reliance.</p>\\\",\\\"body_html_fr\\\":\\\"<p>Vision Jeunesse Nouvelle a été créée au lendemain des bouleversements socio-économiques pour offrir aux jeunes un refuge d\'apprentissage, de paix et d\'autonomie.</p><p>Initiée par la congrégation des Frères de l\'Instruction Chrétienne (FIC) avec les partenaires locaux et internationaux, Vision Jeunesse Nouvelle a débuté avec des ateliers modestes d\'alphabétisation et d\'apprentissage manuel à Rubavu. Aujourd\'hui, notre organisation est devenue une référence nationale reconnue par le Rwanda Governance Board (RGB) et le Ministère de l\'Éducation.</p><p>Notre approche holistique 360° intègre simultanément le savoir-faire technique, la santé mentale et reproductive, l\'expression artistique, la cohésion communautaire et l\'accès aux micro-financements coopératifs.</p>\\\"}\",\"display_order\":2,\"is_visible\":1,\"created_at\":\"2026-09-27 12:40:26\",\"updated_at\":\"2026-09-27 13:11:37\",\"content\":{\"eyebrow\":\"Our Roots & Heritage\",\"eyebrow_fr\":\"Notre Parcours & Origine\",\"heading\":\"A Purpose-Driven Response to Youth Vulnerability in Rwanda\",\"heading_fr\":\"Une Réponse Concrète aux Défis de la Jeunesse au Rwanda\",\"body_html\":\"<p>Vision Jeunesse Nouvelle was established to rebuild social fabric, create job-ready skills, and provide vulnerable youth with dignity, hope, and marketable livelihoods.</p><p>Initiated through the visionary leadership of the Brothers of Christian Instruction (FIC) alongside grassroots and international partners, Vision Jeunesse Nouvelle began with modest carpentry and literacy workshops in Rubavu. Today, it has grown into an accredited institution celebrated by the Rwanda Governance Board (RGB), TVET authorities, and international development agencies.</p><p>Our 360-degree holistic approach blends market-driven vocational certifications with adolescent health, psychosocial healing, sportsmanship, and micro-savings cooperatives (VSLAs) ensuring lifelong self-reliance.</p>\",\"body_html_fr\":\"<p>Vision Jeunesse Nouvelle a été créée au lendemain des bouleversements socio-économiques pour offrir aux jeunes un refuge d\'apprentissage, de paix et d\'autonomie.</p><p>Initiée par la congrégation des Frères de l\'Instruction Chrétienne (FIC) avec les partenaires locaux et internationaux, Vision Jeunesse Nouvelle a débuté avec des ateliers modestes d\'alphabétisation et d\'apprentissage manuel à Rubavu. Aujourd\'hui, notre organisation est devenue une référence nationale reconnue par le Rwanda Governance Board (RGB) et le Ministère de l\'Éducation.</p><p>Notre approche holistique 360° intègre simultanément le savoir-faire technique, la santé mentale et reproductive, l\'expression artistique, la cohésion communautaire et l\'accès aux micro-financements coopératifs.</p>\"}},{\"id\":6,\"page_id\":2,\"section_key\":\"mission_vision\",\"section_type\":\"text\",\"title\":\"Mission & Vision\",\"content_json\":\"{\\\"eyebrow\\\":\\\"Our Guiding Principles\\\",\\\"eyebrow_fr\\\":\\\"Notre Boussole\\\",\\\"heading\\\":\\\"Mission, Vision & Core Values\\\",\\\"heading_fr\\\":\\\"Mission, Vision & Valeurs Fondamentales\\\",\\\"vision_heading\\\":\\\"Our Vision\\\",\\\"vision_heading_fr\\\":\\\"Notre Vision\\\",\\\"vision_body\\\":\\\"<p>Rwandan youth are physically, morally, spiritually renewed and are productive and dynamic for a better future.</p>\\\",\\\"vision_body_fr\\\":\\\"<p>La jeunesse rwandaise est renouvelée physiquement, moralement et spirituellement, et est productive et dynamique pour un avenir meilleur.</p>\\\",\\\"mission_heading\\\":\\\"Our Mission\\\",\\\"mission_heading_fr\\\":\\\"Notre Mission\\\",\\\"mission_body\\\":\\\"<p>The mission of Vision Jeunesse Nouvelle is to develop the talents and capacities of young people while promoting positive and spiritual values for their active involvement in sustainable socio-economic development.</p>\\\",\\\"mission_body_fr\\\":\\\"<p>La mission de Vision Jeunesse Nouvelle est de développer les talents et les capacités des jeunes tout en promouvant des valeurs positives et spirituelles pour leur implication active dans le développement socio-économique durable.</p>\\\"}\",\"display_order\":3,\"is_visible\":1,\"created_at\":\"2026-09-27 12:40:26\",\"updated_at\":\"2026-09-27 13:11:37\",\"content\":{\"eyebrow\":\"Our Guiding Principles\",\"eyebrow_fr\":\"Notre Boussole\",\"heading\":\"Mission, Vision & Core Values\",\"heading_fr\":\"Mission, Vision & Valeurs Fondamentales\",\"vision_heading\":\"Our Vision\",\"vision_heading_fr\":\"Notre Vision\",\"vision_body\":\"<p>Rwandan youth are physically, morally, spiritually renewed and are productive and dynamic for a better future.</p>\",\"vision_body_fr\":\"<p>La jeunesse rwandaise est renouvelée physiquement, moralement et spirituellement, et est productive et dynamique pour un avenir meilleur.</p>\",\"mission_heading\":\"Our Mission\",\"mission_heading_fr\":\"Notre Mission\",\"mission_body\":\"<p>The mission of Vision Jeunesse Nouvelle is to develop the talents and capacities of young people while promoting positive and spiritual values for their active involvement in sustainable socio-economic development.</p>\",\"mission_body_fr\":\"<p>La mission de Vision Jeunesse Nouvelle est de développer les talents et les capacités des jeunes tout en promouvant des valeurs positives et spirituelles pour leur implication active dans le développement socio-économique durable.</p>\"}},{\"id\":7,\"page_id\":2,\"section_key\":\"values\",\"section_type\":\"text\",\"title\":\"Core Values heading\",\"content_json\":\"{\\\"heading\\\":\\\"Our 5 Core Values\\\",\\\"heading_fr\\\":\\\"Nos 5 Valeurs Fondamentales\\\"}\",\"display_order\":4,\"is_visible\":1,\"created_at\":\"2026-09-27 12:40:26\",\"updated_at\":\"2026-09-27 13:11:37\",\"content\":{\"heading\":\"Our 5 Core Values\",\"heading_fr\":\"Nos 5 Valeurs Fondamentales\"}},{\"id\":8,\"page_id\":2,\"section_key\":\"approach\",\"section_type\":\"text\",\"title\":\"Program Pillars introduction\",\"content_json\":\"{\\\"eyebrow\\\":\\\"Strategic Focus Areas\\\",\\\"eyebrow_fr\\\":\\\"Piliers Stratégiques\\\",\\\"heading\\\":\\\"Our 5 Integrated Program Pillars\\\",\\\"heading_fr\\\":\\\"Notre Écosystème d\'Intervention\\\",\\\"body_html\\\":\\\"<p>A multi-dimensional methodology addressing skills, health, peace, athletics, and enterprise.</p>\\\",\\\"body_html_fr\\\":\\\"<p>Une synergie d\'actions ciblées pour accompagner le jeune dans toutes les dimensions de sa vie.</p>\\\",\\\"button_text\\\":\\\"Explore Detailed Programs\\\",\\\"button_text_fr\\\":\\\"Voir Tous les Programmes\\\",\\\"button_url\\\":\\\"programs\\\"}\",\"display_order\":5,\"is_visible\":1,\"created_at\":\"2026-09-27 12:40:26\",\"updated_at\":\"2026-09-27 13:11:37\",\"content\":{\"eyebrow\":\"Strategic Focus Areas\",\"eyebrow_fr\":\"Piliers Stratégiques\",\"heading\":\"Our 5 Integrated Program Pillars\",\"heading_fr\":\"Notre Écosystème d\'Intervention\",\"body_html\":\"<p>A multi-dimensional methodology addressing skills, health, peace, athletics, and enterprise.</p>\",\"body_html_fr\":\"<p>Une synergie d\'actions ciblées pour accompagner le jeune dans toutes les dimensions de sa vie.</p>\",\"button_text\":\"Explore Detailed Programs\",\"button_text_fr\":\"Voir Tous les Programmes\",\"button_url\":\"programs\"}},{\"id\":9,\"page_id\":2,\"section_key\":\"partners_cta\",\"section_type\":\"text\",\"title\":\"Partners callout\",\"content_json\":\"{\\\"eyebrow\\\":\\\"Strategic Alliances\\\",\\\"eyebrow_fr\\\":\\\"Nos Alliés\\\",\\\"heading\\\":\\\"Supported by Leading Partners & Donors\\\",\\\"heading_fr\\\":\\\"Ils Nous Font Confiance\\\",\\\"body_html\\\":\\\"<p>Institutional donors, international NGOs, and governmental bodies.</p>\\\",\\\"body_html_fr\\\":\\\"<p>Partenaires institutionnels, fondations et agences de développement.</p>\\\",\\\"button_text\\\":\\\"View All Partner Organizations\\\",\\\"button_text_fr\\\":\\\"Voir Tous Nos Partenaires\\\",\\\"button_url\\\":\\\"partners\\\"}\",\"display_order\":6,\"is_visible\":1,\"created_at\":\"2026-09-27 12:40:26\",\"updated_at\":\"2026-09-27 13:11:37\",\"content\":{\"eyebrow\":\"Strategic Alliances\",\"eyebrow_fr\":\"Nos Alliés\",\"heading\":\"Supported by Leading Partners & Donors\",\"heading_fr\":\"Ils Nous Font Confiance\",\"body_html\":\"<p>Institutional donors, international NGOs, and governmental bodies.</p>\",\"body_html_fr\":\"<p>Partenaires institutionnels, fondations et agences de développement.</p>\",\"button_text\":\"View All Partner Organizations\",\"button_text_fr\":\"Voir Tous Nos Partenaires\",\"button_url\":\"partners\"}},{\"id\":10,\"page_id\":2,\"section_key\":\"location\",\"section_type\":\"text_image\",\"title\":\"Campus location\",\"content_json\":\"{\\\"eyebrow\\\":\\\"Visit Our Center\\\",\\\"eyebrow_fr\\\":\\\"Venez Nous Rendre Visite\\\",\\\"heading\\\":\\\"Main Youth Hub in Rubavu\\\",\\\"heading_fr\\\":\\\"Campus Principal de Rubavu\\\",\\\"body_html\\\":\\\"<p>Our doors are always open to youth, community members, researchers, and volunteers eager to see our workshops in action.</p>\\\",\\\"body_html_fr\\\":\\\"<p>Nos portes sont ouvertes aux jeunes, aux parents, aux chercheurs et à tous les visiteurs désireux de découvrir nos ateliers en direct.</p>\\\",\\\"button_text\\\":\\\"Schedule a Campus Visit\\\",\\\"button_text_fr\\\":\\\"Planifier une Visite\\\",\\\"button_url\\\":\\\"contact\\\"}\",\"display_order\":7,\"is_visible\":1,\"created_at\":\"2026-09-27 12:40:26\",\"updated_at\":\"2026-09-27 13:11:37\",\"content\":{\"eyebrow\":\"Visit Our Center\",\"eyebrow_fr\":\"Venez Nous Rendre Visite\",\"heading\":\"Main Youth Hub in Rubavu\",\"heading_fr\":\"Campus Principal de Rubavu\",\"body_html\":\"<p>Our doors are always open to youth, community members, researchers, and volunteers eager to see our workshops in action.</p>\",\"body_html_fr\":\"<p>Nos portes sont ouvertes aux jeunes, aux parents, aux chercheurs et à tous les visiteurs désireux de découvrir nos ateliers en direct.</p>\",\"button_text\":\"Schedule a Campus Visit\",\"button_text_fr\":\"Planifier une Visite\",\"button_url\":\"contact\"}},{\"id\":11,\"page_id\":2,\"section_key\":\"cta\",\"section_type\":\"cta\",\"title\":\"Final call to action\",\"content_json\":\"{\\\"label\\\":\\\"Make an Impact Today\\\",\\\"label_fr\\\":\\\"Participez au Changement\\\",\\\"heading\\\":\\\"Together, Let\'s Build a Future of Hope & Opportunity\\\",\\\"heading_fr\\\":\\\"Ensemble, Offrons un Avenir Digne à Chaque Jeune\\\",\\\"description\\\":\\\"Your support funds vocational toolkits, health checkups, and peace workshops for vulnerable young people striving for a better tomorrow.\\\",\\\"description_fr\\\":\\\"Chaque don, chaque partenariat et chaque engagement contribue directement à former un jeune, soigner un adolescent et bâtir une communauté pacifique.\\\",\\\"primary_text\\\":\\\"Donate Now\\\",\\\"primary_text_fr\\\":\\\"Faire un Don\\\",\\\"primary_url\\\":\\\"donate\\\",\\\"secondary_text\\\":\\\"Volunteer With Us\\\",\\\"secondary_text_fr\\\":\\\"Devenir Bénévole\\\",\\\"secondary_url\\\":\\\"volunteer\\\"}\",\"display_order\":8,\"is_visible\":1,\"created_at\":\"2026-09-27 12:40:26\",\"updated_at\":\"2026-09-27 13:11:37\",\"content\":{\"label\":\"Make an Impact Today\",\"label_fr\":\"Participez au Changement\",\"heading\":\"Together, Let\'s Build a Future of Hope & Opportunity\",\"heading_fr\":\"Ensemble, Offrons un Avenir Digne à Chaque Jeune\",\"description\":\"Your support funds vocational toolkits, health checkups, and peace workshops for vulnerable young people striving for a better tomorrow.\",\"description_fr\":\"Chaque don, chaque partenariat et chaque engagement contribue directement à former un jeune, soigner un adolescent et bâtir une communauté pacifique.\",\"primary_text\":\"Donate Now\",\"primary_text_fr\":\"Faire un Don\",\"primary_url\":\"donate\",\"secondary_text\":\"Volunteer With Us\",\"secondary_text_fr\":\"Devenir Bénévole\",\"secondary_url\":\"volunteer\"}}],\"seo\":{\"id\":2,\"page_slug\":\"about\",\"meta_title\":\"About Us - Vision Jeunesse Nouvelle | 20+ Years of Youth Impact in Rwanda\",\"meta_description\":\"Discover the story, mission, vision, core values, strategic pillars, and leadership team of Vision Jeunesse Nouvelle (VJN) empowering youth in Rubavu, Rwanda.\",\"keywords\":null,\"canonical_url\":null,\"og_title\":null,\"og_description\":null,\"og_image\":null,\"robots\":\"index, follow\",\"updated_at\":\"2026-09-27 12:40:26\"}}', 'admin-001', '2026-09-27 13:11:37'),
(2, 2, 2, '{\"sections\":[{\"id\":12,\"page_id\":2,\"section_key\":\"hero\",\"section_type\":\"hero\",\"title\":\"Hero\",\"content_json\":\"{\\\"eyebrow\\\":\\\"Official Registered Youth NGO (RGB)\\\",\\\"eyebrow_fr\\\":\\\"ONG Enregistrée au Rwanda (RGB)\\\",\\\"heading\\\":\\\"Igniting the Power & Potential of Rwandan Youth\\\",\\\"heading_fr\\\":\\\"Donner des Ailes à la Jeunesse Rwandaise\\\",\\\"description\\\":\\\"For over two decades, Vision Jeunesse Nouvelle (VJN) has pioneered transformative youth empowerment in Rwanda through technical skills training, peacebuilding, reproductive healthcare, athletics, and social entrepreneurship.\\\",\\\"description_fr\\\":\\\"Depuis plus de deux décennies, Vision Jeunesse Nouvelle (VJN) façonne un avenir prometteur pour des milliers de jeunes à travers la formation professionnelle, la paix, la santé intégrale, le sport et l\'entrepreneuriat.\\\",\\\"primary_text\\\":\\\"Explore Our Story\\\",\\\"primary_text_fr\\\":\\\"Découvrir Notre Histoire\\\",\\\"primary_url\\\":\\\"#our-story\\\",\\\"secondary_text\\\":\\\"Our 5 Focus Areas\\\",\\\"secondary_text_fr\\\":\\\"Nos 5 Programmes\\\",\\\"secondary_url\\\":\\\"programs\\\"}\",\"display_order\":0,\"is_visible\":1,\"created_at\":\"2026-09-27 13:11:37\",\"updated_at\":\"2026-09-27 13:11:37\",\"content\":{\"eyebrow\":\"Official Registered Youth NGO (RGB)\",\"eyebrow_fr\":\"ONG Enregistrée au Rwanda (RGB)\",\"heading\":\"Igniting the Power & Potential of Rwandan Youth\",\"heading_fr\":\"Donner des Ailes à la Jeunesse Rwandaise\",\"description\":\"For over two decades, Vision Jeunesse Nouvelle (VJN) has pioneered transformative youth empowerment in Rwanda through technical skills training, peacebuilding, reproductive healthcare, athletics, and social entrepreneurship.\",\"description_fr\":\"Depuis plus de deux décennies, Vision Jeunesse Nouvelle (VJN) façonne un avenir prometteur pour des milliers de jeunes à travers la formation professionnelle, la paix, la santé intégrale, le sport et l\'entrepreneuriat.\",\"primary_text\":\"Explore Our Story\",\"primary_text_fr\":\"Découvrir Notre Histoire\",\"primary_url\":\"#our-story\",\"secondary_text\":\"Our 5 Focus Areas\",\"secondary_text_fr\":\"Nos 5 Programmes\",\"secondary_url\":\"programs\"}},{\"id\":13,\"page_id\":2,\"section_key\":\"stats\",\"section_type\":\"stats\",\"title\":\"Key Impact Stats\",\"content_json\":\"{\\\"heading\\\":\\\"\\\",\\\"heading_fr\\\":\\\"\\\"}\",\"display_order\":1,\"is_visible\":1,\"created_at\":\"2026-09-27 13:11:37\",\"updated_at\":\"2026-09-27 13:11:37\",\"content\":{\"heading\":\"\",\"heading_fr\":\"\"},\"stats\":[{\"id\":25,\"section_id\":13,\"number\":\"15,000+\",\"label\":\"Youth Empowered\",\"label_fr\":\"Jeunes Autonomisés\",\"description\":null,\"description_fr\":null,\"icon\":null,\"display_order\":0,\"is_active\":1,\"created_at\":\"2026-09-27 13:11:37\",\"updated_at\":\"2026-09-27 13:11:37\"},{\"id\":26,\"section_id\":13,\"number\":\"85%+\",\"label\":\"Employment / Enterprise Rate\",\"label_fr\":\"Taux d\'Emploi Post-Formation\",\"description\":null,\"description_fr\":null,\"icon\":null,\"display_order\":1,\"is_active\":1,\"created_at\":\"2026-09-27 13:11:37\",\"updated_at\":\"2026-09-27 13:11:37\"},{\"id\":27,\"section_id\":13,\"number\":\"45+\",\"label\":\"Staff & Field Instructors\",\"label_fr\":\"Éducateurs & Formateurs\",\"description\":null,\"description_fr\":null,\"icon\":null,\"display_order\":2,\"is_active\":1,\"created_at\":\"2026-09-27 13:11:37\",\"updated_at\":\"2026-09-27 13:11:37\"},{\"id\":28,\"section_id\":13,\"number\":\"20+\",\"label\":\"Years of Trust & Service\",\"label_fr\":\"Ans d\'Excellence\",\"description\":null,\"description_fr\":null,\"icon\":null,\"display_order\":3,\"is_active\":1,\"created_at\":\"2026-09-27 13:11:37\",\"updated_at\":\"2026-09-27 13:11:37\"}]},{\"id\":14,\"page_id\":2,\"section_key\":\"introduction\",\"section_type\":\"text\",\"title\":\"Our Story introduction\",\"content_json\":\"{\\\"eyebrow\\\":\\\"Our Roots & Heritage\\\",\\\"eyebrow_fr\\\":\\\"Notre Parcours & Origine\\\",\\\"heading\\\":\\\"A Purpose-Driven Response to Youth Vulnerability in Rwanda\\\",\\\"heading_fr\\\":\\\"Une Réponse Concrète aux Défis de la Jeunesse au Rwanda\\\",\\\"body_html\\\":\\\"<p>Vision Jeunesse Nouvelle was established to rebuild social fabric, create job-ready skills, and provide vulnerable youth with dignity, hope, and marketable livelihoods.</p><p>Initiated through the visionary leadership of the Brothers of Christian Instruction (FIC) alongside grassroots and international partners, Vision Jeunesse Nouvelle began with modest carpentry and literacy workshops in Rubavu. Today, it has grown into an accredited institution celebrated by the Rwanda Governance Board (RGB), TVET authorities, and international development agencies.</p><p>Our 360-degree holistic approach blends market-driven vocational certifications with adolescent health, psychosocial healing, sportsmanship, and micro-savings cooperatives (VSLAs) ensuring lifelong self-reliance.</p>\\\",\\\"body_html_fr\\\":\\\"<p>Vision Jeunesse Nouvelle a été créée au lendemain des bouleversements socio-économiques pour offrir aux jeunes un refuge d\'apprentissage, de paix et d\'autonomie.</p><p>Initiée par la congrégation des Frères de l\'Instruction Chrétienne (FIC) avec les partenaires locaux et internationaux, Vision Jeunesse Nouvelle a débuté avec des ateliers modestes d\'alphabétisation et d\'apprentissage manuel à Rubavu. Aujourd\'hui, notre organisation est devenue une référence nationale reconnue par le Rwanda Governance Board (RGB) et le Ministère de l\'Éducation.</p><p>Notre approche holistique 360° intègre simultanément le savoir-faire technique, la santé mentale et reproductive, l\'expression artistique, la cohésion communautaire et l\'accès aux micro-financements coopératifs.</p>\\\"}\",\"display_order\":2,\"is_visible\":1,\"created_at\":\"2026-09-27 13:11:37\",\"updated_at\":\"2026-09-27 13:11:37\",\"content\":{\"eyebrow\":\"Our Roots & Heritage\",\"eyebrow_fr\":\"Notre Parcours & Origine\",\"heading\":\"A Purpose-Driven Response to Youth Vulnerability in Rwanda\",\"heading_fr\":\"Une Réponse Concrète aux Défis de la Jeunesse au Rwanda\",\"body_html\":\"<p>Vision Jeunesse Nouvelle was established to rebuild social fabric, create job-ready skills, and provide vulnerable youth with dignity, hope, and marketable livelihoods.</p><p>Initiated through the visionary leadership of the Brothers of Christian Instruction (FIC) alongside grassroots and international partners, Vision Jeunesse Nouvelle began with modest carpentry and literacy workshops in Rubavu. Today, it has grown into an accredited institution celebrated by the Rwanda Governance Board (RGB), TVET authorities, and international development agencies.</p><p>Our 360-degree holistic approach blends market-driven vocational certifications with adolescent health, psychosocial healing, sportsmanship, and micro-savings cooperatives (VSLAs) ensuring lifelong self-reliance.</p>\",\"body_html_fr\":\"<p>Vision Jeunesse Nouvelle a été créée au lendemain des bouleversements socio-économiques pour offrir aux jeunes un refuge d\'apprentissage, de paix et d\'autonomie.</p><p>Initiée par la congrégation des Frères de l\'Instruction Chrétienne (FIC) avec les partenaires locaux et internationaux, Vision Jeunesse Nouvelle a débuté avec des ateliers modestes d\'alphabétisation et d\'apprentissage manuel à Rubavu. Aujourd\'hui, notre organisation est devenue une référence nationale reconnue par le Rwanda Governance Board (RGB) et le Ministère de l\'Éducation.</p><p>Notre approche holistique 360° intègre simultanément le savoir-faire technique, la santé mentale et reproductive, l\'expression artistique, la cohésion communautaire et l\'accès aux micro-financements coopératifs.</p>\"}},{\"id\":15,\"page_id\":2,\"section_key\":\"mission_vision\",\"section_type\":\"text\",\"title\":\"Mission & Vision\",\"content_json\":\"{\\\"eyebrow\\\":\\\"Our Guiding Principles\\\",\\\"eyebrow_fr\\\":\\\"Notre Boussole\\\",\\\"heading\\\":\\\"Mission, Vision & Core Values\\\",\\\"heading_fr\\\":\\\"Mission, Vision & Valeurs Fondamentales\\\",\\\"vision_heading\\\":\\\"Our Vision\\\",\\\"vision_heading_fr\\\":\\\"Notre Vision\\\",\\\"vision_body\\\":\\\"<p>Rwandan youth are physically, morally, spiritually renewed and are productive and dynamic for a better future.</p>\\\",\\\"vision_body_fr\\\":\\\"<p>La jeunesse rwandaise est renouvelée physiquement, moralement et spirituellement, et est productive et dynamique pour un avenir meilleur.</p>\\\",\\\"mission_heading\\\":\\\"Our Mission\\\",\\\"mission_heading_fr\\\":\\\"Notre Mission\\\",\\\"mission_body\\\":\\\"<p>The mission of Vision Jeunesse Nouvelle is to develop the talents and capacities of young people while promoting positive and spiritual values for their active involvement in sustainable socio-economic development.</p>\\\",\\\"mission_body_fr\\\":\\\"<p>La mission de Vision Jeunesse Nouvelle est de développer les talents et les capacités des jeunes tout en promouvant des valeurs positives et spirituelles pour leur implication active dans le développement socio-économique durable.</p>\\\"}\",\"display_order\":3,\"is_visible\":1,\"created_at\":\"2026-09-27 13:11:37\",\"updated_at\":\"2026-09-27 13:11:37\",\"content\":{\"eyebrow\":\"Our Guiding Principles\",\"eyebrow_fr\":\"Notre Boussole\",\"heading\":\"Mission, Vision & Core Values\",\"heading_fr\":\"Mission, Vision & Valeurs Fondamentales\",\"vision_heading\":\"Our Vision\",\"vision_heading_fr\":\"Notre Vision\",\"vision_body\":\"<p>Rwandan youth are physically, morally, spiritually renewed and are productive and dynamic for a better future.</p>\",\"vision_body_fr\":\"<p>La jeunesse rwandaise est renouvelée physiquement, moralement et spirituellement, et est productive et dynamique pour un avenir meilleur.</p>\",\"mission_heading\":\"Our Mission\",\"mission_heading_fr\":\"Notre Mission\",\"mission_body\":\"<p>The mission of Vision Jeunesse Nouvelle is to develop the talents and capacities of young people while promoting positive and spiritual values for their active involvement in sustainable socio-economic development.</p>\",\"mission_body_fr\":\"<p>La mission de Vision Jeunesse Nouvelle est de développer les talents et les capacités des jeunes tout en promouvant des valeurs positives et spirituelles pour leur implication active dans le développement socio-économique durable.</p>\"}},{\"id\":16,\"page_id\":2,\"section_key\":\"values\",\"section_type\":\"text\",\"title\":\"Core Values heading\",\"content_json\":\"{\\\"heading\\\":\\\"Our 5 Core Values\\\",\\\"heading_fr\\\":\\\"Nos 5 Valeurs Fondamentales\\\"}\",\"display_order\":4,\"is_visible\":1,\"created_at\":\"2026-09-27 13:11:37\",\"updated_at\":\"2026-09-27 13:11:37\",\"content\":{\"heading\":\"Our 5 Core Values\",\"heading_fr\":\"Nos 5 Valeurs Fondamentales\"}},{\"id\":17,\"page_id\":2,\"section_key\":\"approach\",\"section_type\":\"text\",\"title\":\"Program Pillars introduction\",\"content_json\":\"{\\\"eyebrow\\\":\\\"Strategic Focus Areas\\\",\\\"eyebrow_fr\\\":\\\"Piliers Stratégiques\\\",\\\"heading\\\":\\\"Our 5 Integrated Program Pillars\\\",\\\"heading_fr\\\":\\\"Notre Écosystème d\'Intervention\\\",\\\"body_html\\\":\\\"<p>A multi-dimensional methodology addressing skills, health, peace, athletics, and enterprise.</p>\\\",\\\"body_html_fr\\\":\\\"<p>Une synergie d\'actions ciblées pour accompagner le jeune dans toutes les dimensions de sa vie.</p>\\\",\\\"button_text\\\":\\\"Explore Detailed Programs\\\",\\\"button_text_fr\\\":\\\"Voir Tous les Programmes\\\",\\\"button_url\\\":\\\"programs\\\"}\",\"display_order\":5,\"is_visible\":1,\"created_at\":\"2026-09-27 13:11:37\",\"updated_at\":\"2026-09-27 13:11:37\",\"content\":{\"eyebrow\":\"Strategic Focus Areas\",\"eyebrow_fr\":\"Piliers Stratégiques\",\"heading\":\"Our 5 Integrated Program Pillars\",\"heading_fr\":\"Notre Écosystème d\'Intervention\",\"body_html\":\"<p>A multi-dimensional methodology addressing skills, health, peace, athletics, and enterprise.</p>\",\"body_html_fr\":\"<p>Une synergie d\'actions ciblées pour accompagner le jeune dans toutes les dimensions de sa vie.</p>\",\"button_text\":\"Explore Detailed Programs\",\"button_text_fr\":\"Voir Tous les Programmes\",\"button_url\":\"programs\"}},{\"id\":18,\"page_id\":2,\"section_key\":\"partners_cta\",\"section_type\":\"text\",\"title\":\"Partners callout\",\"content_json\":\"{\\\"eyebrow\\\":\\\"Strategic Alliances\\\",\\\"eyebrow_fr\\\":\\\"Nos Alliés\\\",\\\"heading\\\":\\\"Supported by Leading Partners & Donors\\\",\\\"heading_fr\\\":\\\"Ils Nous Font Confiance\\\",\\\"body_html\\\":\\\"<p>Institutional donors, international NGOs, and governmental bodies.</p>\\\",\\\"body_html_fr\\\":\\\"<p>Partenaires institutionnels, fondations et agences de développement.</p>\\\",\\\"button_text\\\":\\\"View All Partner Organizations\\\",\\\"button_text_fr\\\":\\\"Voir Tous Nos Partenaires\\\",\\\"button_url\\\":\\\"partners\\\"}\",\"display_order\":6,\"is_visible\":1,\"created_at\":\"2026-09-27 13:11:37\",\"updated_at\":\"2026-09-27 13:11:37\",\"content\":{\"eyebrow\":\"Strategic Alliances\",\"eyebrow_fr\":\"Nos Alliés\",\"heading\":\"Supported by Leading Partners & Donors\",\"heading_fr\":\"Ils Nous Font Confiance\",\"body_html\":\"<p>Institutional donors, international NGOs, and governmental bodies.</p>\",\"body_html_fr\":\"<p>Partenaires institutionnels, fondations et agences de développement.</p>\",\"button_text\":\"View All Partner Organizations\",\"button_text_fr\":\"Voir Tous Nos Partenaires\",\"button_url\":\"partners\"}},{\"id\":19,\"page_id\":2,\"section_key\":\"location\",\"section_type\":\"text_image\",\"title\":\"Campus location\",\"content_json\":\"{\\\"eyebrow\\\":\\\"Visit Our Center\\\",\\\"eyebrow_fr\\\":\\\"Venez Nous Rendre Visite\\\",\\\"heading\\\":\\\"Main Youth Hub in Rubavu\\\",\\\"heading_fr\\\":\\\"Campus Principal de Rubavu\\\",\\\"body_html\\\":\\\"<p>Our doors are always open to youth, community members, researchers, and volunteers eager to see our workshops in action.</p>\\\",\\\"body_html_fr\\\":\\\"<p>Nos portes sont ouvertes aux jeunes, aux parents, aux chercheurs et à tous les visiteurs désireux de découvrir nos ateliers en direct.</p>\\\",\\\"button_text\\\":\\\"Schedule a Campus Visit\\\",\\\"button_text_fr\\\":\\\"Planifier une Visite\\\",\\\"button_url\\\":\\\"contact\\\"}\",\"display_order\":7,\"is_visible\":1,\"created_at\":\"2026-09-27 13:11:37\",\"updated_at\":\"2026-09-27 13:11:37\",\"content\":{\"eyebrow\":\"Visit Our Center\",\"eyebrow_fr\":\"Venez Nous Rendre Visite\",\"heading\":\"Main Youth Hub in Rubavu\",\"heading_fr\":\"Campus Principal de Rubavu\",\"body_html\":\"<p>Our doors are always open to youth, community members, researchers, and volunteers eager to see our workshops in action.</p>\",\"body_html_fr\":\"<p>Nos portes sont ouvertes aux jeunes, aux parents, aux chercheurs et à tous les visiteurs désireux de découvrir nos ateliers en direct.</p>\",\"button_text\":\"Schedule a Campus Visit\",\"button_text_fr\":\"Planifier une Visite\",\"button_url\":\"contact\"}},{\"id\":20,\"page_id\":2,\"section_key\":\"cta\",\"section_type\":\"cta\",\"title\":\"Final call to action\",\"content_json\":\"{\\\"label\\\":\\\"Make an Impact Today\\\",\\\"label_fr\\\":\\\"Participez au Changement\\\",\\\"heading\\\":\\\"Together, Let\'s Build a Future of Hope & Opportunity\\\",\\\"heading_fr\\\":\\\"Ensemble, Offrons un Avenir Digne à Chaque Jeune\\\",\\\"description\\\":\\\"Your support funds vocational toolkits, health checkups, and peace workshops for vulnerable young people striving for a better tomorrow.\\\",\\\"description_fr\\\":\\\"Chaque don, chaque partenariat et chaque engagement contribue directement à former un jeune, soigner un adolescent et bâtir une communauté pacifique.\\\",\\\"primary_text\\\":\\\"Donate Now\\\",\\\"primary_text_fr\\\":\\\"Faire un Don\\\",\\\"primary_url\\\":\\\"donate\\\",\\\"secondary_text\\\":\\\"Volunteer With Us\\\",\\\"secondary_text_fr\\\":\\\"Devenir Bénévole\\\",\\\"secondary_url\\\":\\\"volunteer\\\"}\",\"display_order\":8,\"is_visible\":1,\"created_at\":\"2026-09-27 13:11:37\",\"updated_at\":\"2026-09-27 13:11:37\",\"content\":{\"label\":\"Make an Impact Today\",\"label_fr\":\"Participez au Changement\",\"heading\":\"Together, Let\'s Build a Future of Hope & Opportunity\",\"heading_fr\":\"Ensemble, Offrons un Avenir Digne à Chaque Jeune\",\"description\":\"Your support funds vocational toolkits, health checkups, and peace workshops for vulnerable young people striving for a better tomorrow.\",\"description_fr\":\"Chaque don, chaque partenariat et chaque engagement contribue directement à former un jeune, soigner un adolescent et bâtir une communauté pacifique.\",\"primary_text\":\"Donate Now\",\"primary_text_fr\":\"Faire un Don\",\"primary_url\":\"donate\",\"secondary_text\":\"Volunteer With Us\",\"secondary_text_fr\":\"Devenir Bénévole\",\"secondary_url\":\"volunteer\"}}],\"seo\":{\"id\":2,\"page_slug\":\"about\",\"meta_title\":\"About Us - Vision Jeunesse Nouvelle | 20+ Years of Youth Impact in Rwanda\",\"meta_description\":\"Discover the story, mission, vision, core values, strategic pillars, and leadership team of Vision Jeunesse Nouvelle (VJN) empowering youth in Rubavu, Rwanda.\",\"keywords\":null,\"canonical_url\":null,\"og_title\":null,\"og_description\":null,\"og_image\":null,\"robots\":\"index, follow\",\"updated_at\":\"2026-09-27 12:40:26\"}}', 'admin-001', '2026-09-27 13:11:37'),
(4, 14, 1, '{\"sections\":[{\"id\":52,\"page_id\":14,\"section_key\":\"custom-intro\",\"section_type\":\"text\",\"title\":\"Custom Intro\",\"content_json\":\"{\\\"heading\\\":\\\"Welcome to Automated Page\\\",\\\"body_html\\\":\\\"<p>This is dynamic content.</p>\\\"}\",\"display_order\":0,\"is_visible\":1,\"created_at\":\"2026-09-27 18:59:04\",\"updated_at\":\"2026-09-27 18:59:04\",\"content\":{\"heading\":\"Welcome to Automated Page\",\"body_html\":\"<p>This is dynamic content.</p>\"}}],\"seo\":{\"id\":14,\"page_slug\":\"test-automated-page-1790528344\",\"meta_title\":\"Vision Jeunesse Nouvelle | Empowering Young People in Rwanda\",\"meta_description\":\"Vision Jeunesse Nouvelle empowers young Rwandans through sports, vocational training, arts & culture, peace building, and health initiatives.\",\"keywords\":null,\"canonical_url\":null,\"og_title\":\"Vision Jeunesse Nouvelle - Empowering Rwandan Youth\",\"og_description\":\"Transforming untapped potential into marketable vocational mastery, athletic excellence, and civic dialogue.\",\"og_image\":\"assets/images/og-image.png\",\"robots\":\"index, follow\",\"updated_at\":\"2026-09-27 18:59:04\"}}', 'test-user', '2026-09-27 18:59:04');

-- ----------------------------------------------------------------------------
-- Table structure for table `page_sections`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `page_sections`;
CREATE TABLE IF NOT EXISTS `page_sections` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `page_id` int(10) unsigned NOT NULL,
  `section_key` varchar(60) NOT NULL,
  `section_type` varchar(30) NOT NULL,
  `title` varchar(150) DEFAULT NULL COMMENT 'Internal admin-facing label, e.g. "Mission & Vision"',
  `content_json` longtext DEFAULT NULL COMMENT 'Field shape depends on section_type; bilingual via _fr-suffixed keys',
  `display_order` int(11) NOT NULL DEFAULT 0,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_page_section_key` (`page_id`,`section_key`),
  KEY `idx_page_order` (`page_id`,`display_order`),
  CONSTRAINT `fk_page_sections_page` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=64 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `page_sections` (38 rows)
INSERT INTO `page_sections` (`id`, `page_id`, `section_key`, `section_type`, `title`, `content_json`, `display_order`, `is_visible`, `created_at`, `updated_at`) VALUES
(1, 1, 'hero', 'hero', 'Hero', '{\"eyebrow\":\"Let\'s Talk\",\"eyebrow_fr\":\"Parlons-en\",\"heading\":\"Contact Us\",\"heading_fr\":\"Nous Contacter\",\"description\":\"A question, a partnership idea, or just a word of encouragement — we\'d love to hear from you.\",\"description_fr\":\"Une question, une idée de partenariat, ou simplement envie de nous encourager — nous aimerions avoir de vos nouvelles.\"}', 0, 1, '2026-09-27 12:40:26', '2026-09-27 14:29:21'),
(2, 1, 'map_heading', 'text', 'Map section heading', '{\"eyebrow\":\"Find Us\",\"eyebrow_fr\":\"Nous Trouver\",\"heading\":\"Our Location\",\"heading_fr\":\"Notre Localisation\"}', 1, 1, '2026-09-27 12:40:26', '2026-09-27 14:29:21'),
(12, 2, 'hero', 'hero', 'Hero', '{\"eyebrow\":\"Official Registered Youth NGO (RGB)\",\"eyebrow_fr\":\"ONG Enregistrée au Rwanda (RGB)\",\"heading\":\"Igniting the Power & Potential of Rwandan Youth\",\"heading_fr\":\"Donner des Ailes à la Jeunesse Rwandaise\",\"description\":\"For over two decades, Vision Jeunesse Nouvelle (VJN) has pioneered transformative youth empowerment in Rwanda through technical skills training, peacebuilding, reproductive healthcare, athletics, and social entrepreneurship.\",\"description_fr\":\"Depuis plus de deux décennies, Vision Jeunesse Nouvelle (VJN) façonne un avenir prometteur pour des milliers de jeunes à travers la formation professionnelle, la paix, la santé intégrale, le sport et l\'entrepreneuriat.\",\"primary_text\":\"Explore Our Story\",\"primary_text_fr\":\"Découvrir Notre Histoire\",\"primary_url\":\"#our-story\",\"secondary_text\":\"Our 5 Focus Areas\",\"secondary_text_fr\":\"Nos 5 Programmes\",\"secondary_url\":\"programs\"}', 0, 1, '2026-09-27 13:11:37', '2026-09-27 19:13:31'),
(13, 2, 'stats', 'stats', 'Key Impact Stats', '{\"heading\":\"\",\"heading_fr\":\"\"}', 1, 1, '2026-09-27 13:11:37', '2026-09-27 14:29:21'),
(14, 2, 'introduction', 'text', 'Our Story introduction', '{\"eyebrow\":\"Our Roots & Heritage\",\"eyebrow_fr\":\"Notre Parcours & Origine\",\"heading\":\"A Purpose-Driven Response to Youth Vulnerability in Rwanda\",\"heading_fr\":\"Une Réponse Concrète aux Défis de la Jeunesse au Rwanda\",\"body_html\":\"<p>Vision Jeunesse Nouvelle was established to rebuild social fabric, create job-ready skills, and provide vulnerable youth with dignity, hope, and marketable livelihoods.</p><p>Initiated through the visionary leadership of the Brothers of Christian Instruction (FIC) alongside grassroots and international partners, Vision Jeunesse Nouvelle began with modest carpentry and literacy workshops in Rubavu. Today, it has grown into an accredited institution celebrated by the Rwanda Governance Board (RGB), TVET authorities, and international development agencies.</p><p>Our 360-degree holistic approach blends market-driven vocational certifications with adolescent health, psychosocial healing, sportsmanship, and micro-savings cooperatives (VSLAs) ensuring lifelong self-reliance.</p>\",\"body_html_fr\":\"<p>Vision Jeunesse Nouvelle a été créée au lendemain des bouleversements socio-économiques pour offrir aux jeunes un refuge d\'apprentissage, de paix et d\'autonomie.</p><p>Initiée par la congrégation des Frères de l\'Instruction Chrétienne (FIC) avec les partenaires locaux et internationaux, Vision Jeunesse Nouvelle a débuté avec des ateliers modestes d\'alphabétisation et d\'apprentissage manuel à Rubavu. Aujourd\'hui, notre organisation est devenue une référence nationale reconnue par le Rwanda Governance Board (RGB) et le Ministère de l\'Éducation.</p><p>Notre approche holistique 360° intègre simultanément le savoir-faire technique, la santé mentale et reproductive, l\'expression artistique, la cohésion communautaire et l\'accès aux micro-financements coopératifs.</p>\"}', 2, 1, '2026-09-27 13:11:37', '2026-09-27 14:29:21'),
(15, 2, 'mission_vision', 'text', 'Mission & Vision', '{\"eyebrow\":\"Our Guiding Principles\",\"eyebrow_fr\":\"Notre Boussole\",\"heading\":\"Mission, Vision & Core Values\",\"heading_fr\":\"Mission, Vision & Valeurs Fondamentales\",\"vision_heading\":\"Our Vision\",\"vision_heading_fr\":\"Notre Vision\",\"vision_body\":\"<p>Rwandan youth are physically, morally, spiritually renewed and are productive and dynamic for a better future.</p>\",\"vision_body_fr\":\"<p>La jeunesse rwandaise est renouvelée physiquement, moralement et spirituellement, et est productive et dynamique pour un avenir meilleur.</p>\",\"mission_heading\":\"Our Mission\",\"mission_heading_fr\":\"Notre Mission\",\"mission_body\":\"<p>The mission of Vision Jeunesse Nouvelle is to develop the talents and capacities of young people while promoting positive and spiritual values for their active involvement in sustainable socio-economic development.</p>\",\"mission_body_fr\":\"<p>La mission de Vision Jeunesse Nouvelle est de développer les talents et les capacités des jeunes tout en promouvant des valeurs positives et spirituelles pour leur implication active dans le développement socio-économique durable.</p>\"}', 3, 1, '2026-09-27 13:11:37', '2026-09-27 14:29:21'),
(16, 2, 'values', 'text', 'Core Values heading', '{\"heading\":\"Our 5 Core Values\",\"heading_fr\":\"Nos 5 Valeurs Fondamentales\"}', 4, 1, '2026-09-27 13:11:37', '2026-09-27 14:29:21'),
(17, 2, 'approach', 'text', 'Program Pillars introduction', '{\"eyebrow\":\"Strategic Focus Areas\",\"eyebrow_fr\":\"Piliers Stratégiques\",\"heading\":\"Our 5 Integrated Program Pillars\",\"heading_fr\":\"Notre Écosystème d\'Intervention\",\"body_html\":\"<p>A multi-dimensional methodology addressing skills, health, peace, athletics, and enterprise.</p>\",\"body_html_fr\":\"<p>Une synergie d\'actions ciblées pour accompagner le jeune dans toutes les dimensions de sa vie.</p>\",\"button_text\":\"Explore Detailed Programs\",\"button_text_fr\":\"Voir Tous les Programmes\",\"button_url\":\"programs\"}', 5, 1, '2026-09-27 13:11:37', '2026-09-27 14:29:21'),
(18, 2, 'partners_cta', 'text', 'Partners callout', '{\"eyebrow\":\"Strategic Alliances\",\"eyebrow_fr\":\"Nos Alliés\",\"heading\":\"Supported by Leading Partners & Donors\",\"heading_fr\":\"Ils Nous Font Confiance\",\"body_html\":\"<p>Institutional donors, international NGOs, and governmental bodies.</p>\",\"body_html_fr\":\"<p>Partenaires institutionnels, fondations et agences de développement.</p>\",\"button_text\":\"View All Partner Organizations\",\"button_text_fr\":\"Voir Tous Nos Partenaires\",\"button_url\":\"partners\"}', 6, 1, '2026-09-27 13:11:37', '2026-09-27 14:29:21'),
(19, 2, 'location', 'text_image', 'Campus location', '{\"eyebrow\":\"Visit Our Center\",\"eyebrow_fr\":\"Venez Nous Rendre Visite\",\"heading\":\"Main Youth Hub in Rubavu\",\"heading_fr\":\"Campus Principal de Rubavu\",\"body_html\":\"<p>Our doors are always open to youth, community members, researchers, and volunteers eager to see our workshops in action.</p>\",\"body_html_fr\":\"<p>Nos portes sont ouvertes aux jeunes, aux parents, aux chercheurs et à tous les visiteurs désireux de découvrir nos ateliers en direct.</p>\",\"button_text\":\"Schedule a Campus Visit\",\"button_text_fr\":\"Planifier une Visite\",\"button_url\":\"contact\"}', 7, 1, '2026-09-27 13:11:37', '2026-09-27 14:29:21'),
(20, 2, 'cta', 'cta', 'Final call to action', '{\"label\":\"Make an Impact Today\",\"label_fr\":\"Participez au Changement\",\"heading\":\"Together, Let\'s Build a Future of Hope & Opportunity\",\"heading_fr\":\"Ensemble, Offrons un Avenir Digne à Chaque Jeune\",\"description\":\"Your support funds vocational toolkits, health checkups, and peace workshops for vulnerable young people striving for a better tomorrow.\",\"description_fr\":\"Chaque don, chaque partenariat et chaque engagement contribue directement à former un jeune, soigner un adolescent et bâtir une communauté pacifique.\",\"primary_text\":\"Donate Now\",\"primary_text_fr\":\"Faire un Don\",\"primary_url\":\"donate\",\"secondary_text\":\"Volunteer With Us\",\"secondary_text_fr\":\"Devenir Bénévole\",\"secondary_url\":\"volunteer\"}', 8, 1, '2026-09-27 13:11:37', '2026-09-27 14:29:21'),
(21, 3, 'hero', 'hero', 'Hero', '{\"eyebrow\":\"5 Comprehensive Focus Pillars\",\"eyebrow_fr\":\"Cadre d\'Intervention Holistique\",\"heading\":\"Our Strategic Programs\",\"heading_fr\":\"Nos Programmes d\'Autonomisation\",\"description\":\"Vision Jeunesse Nouvelle empowers young Rwandans through five integrated pillars—transforming untapped potential into marketable vocational mastery, athletic excellence, civic dialogue, cooperative enterprise, and healthy living.\",\"description_fr\":\"À travers nos cinq programmes majeurs, Vision Jeunesse Nouvelle développe les talents, les capacités techniques, les valeurs civiques et les opportunités économiques des jeunes rwandais pour bâtir une société autonome et pacifique.\",\"primary_text\":\"Explore All 5 Programs\",\"primary_text_fr\":\"Explorer les 5 Programmes\",\"primary_url\":\"#all-programs\",\"secondary_text\":\"Document Library\",\"secondary_text_fr\":\"Bibliothèque de Documents\",\"secondary_url\":\"publications\"}', 0, 1, '2026-09-27 13:37:30', '2026-09-27 14:29:21'),
(22, 3, 'introduction', 'text', 'Program list introduction', '{\"eyebrow\":\"Core Areas of Intervention\",\"eyebrow_fr\":\"Nos Domaines d\'Action\",\"heading\":\"Explore Our 5 Signature Programs\",\"heading_fr\":\"Découvrez Nos 5 Programmes d\'Impact\",\"body_html\":\"<p>Each program is custom-tailored to equip Rwandan youth with dignity, resilience, and lifelong self-reliance.</p>\",\"body_html_fr\":\"<p>Chaque programme répond aux besoins spécifiques de la jeunesse rwandaise avec des activités concrètes et des résultats mesurables.</p>\"}', 1, 1, '2026-09-27 13:37:30', '2026-09-27 14:29:21'),
(23, 3, 'cta', 'cta', 'Final call to action', '{\"label\":\"Partner with Our Programs\",\"label_fr\":\"Partenariats & Soutien\",\"heading\":\"Invest in the Future of Rwanda\'s Youth\",\"heading_fr\":\"Investissez dans l\'Avenir de la Jeunesse au Rwanda\",\"description\":\"Support vocational scholarships, sports gear, health checkups, and peace camps that directly empower vulnerable adolescents.\",\"description_fr\":\"Chaque contribution finance directement des kits d\'outils professionnels, des ateliers de consolidation de la paix et des soins de santé essentiels pour les jeunes vulnérables.\",\"primary_text\":\"Donate Now\",\"primary_text_fr\":\"Faire un Don\",\"primary_url\":\"donate\",\"secondary_text\":\"Partner With Us\",\"secondary_text_fr\":\"Devenir Partenaire\",\"secondary_url\":\"contact\"}', 2, 1, '2026-09-27 13:37:30', '2026-09-27 14:29:21'),
(24, 4, 'hero', 'hero', 'Hero', '{\"heading\":\"Publications & Resources\",\"heading_fr\":\"Publications & Ressources\",\"description\":\"Reports, policies, strategic plans and official guidelines from Vision Jeunesse Nouvelle — ready to view or download.\",\"description_fr\":\"Rapports, politiques, plans stratégiques et directives officielles — prêts à consulter ou télécharger.\"}', 0, 1, '2026-09-27 13:37:30', '2026-09-27 14:29:21'),
(25, 5, 'hero', 'hero', 'Hero', '{\"heading\":\"Meet Our Team\",\"heading_fr\":\"Rencontrez Notre Équipe\",\"description\":\"Behind Vision Jeunesse Nouvelle is a team of committed people working alongside young people and communities to create opportunities, develop talents and contribute to sustainable development.\",\"description_fr\":\"Derrière Vision Jeunesse Nouvelle se trouve une équipe engagée qui travaille aux côtés des jeunes et des communautés pour créer des opportunités, développer des talents et contribuer au développement durable.\"}', 0, 1, '2026-09-27 13:37:30', '2026-09-27 14:29:21'),
(26, 5, 'cta', 'cta', 'Join our team callout', '{\"heading\":\"Want to join our mission?\",\"heading_fr\":\"Vous souhaitez rejoindre notre mission ?\",\"description\":\"Explore volunteer opportunities at Vision Jeunesse Nouvelle.\",\"description_fr\":\"Découvrez nos opportunités de bénévolat.\",\"primary_text\":\"Volunteer With Us\",\"primary_text_fr\":\"Devenir Bénévole\",\"primary_url\":\"volunteer\",\"secondary_text\":\"Contact Us\",\"secondary_text_fr\":\"Nous Contacter\",\"secondary_url\":\"contact\"}', 1, 1, '2026-09-27 13:37:30', '2026-09-27 14:29:21'),
(27, 6, 'hero', 'hero', 'Hero', '{\"eyebrow\":\"Strategic Partnerships\",\"eyebrow_fr\":\"Partenariats Stratégiques\",\"heading\":\"Our Partners & Donors\",\"heading_fr\":\"Nos Partenaires & Bailleurs\",\"description\":\"Collaborating with government agencies, international organizations, and community partners to transform youth development in Rwanda.\",\"description_fr\":\"Nous collaborons avec des institutions gouvernementales, des ONG internationales et des donateurs engagés pour maximiser l\'impact auprès des jeunes.\"}', 0, 1, '2026-09-27 13:37:30', '2026-09-27 14:29:21'),
(28, 6, 'cta', 'cta', 'Partnership callout', '{\"label\":\"Partner With Us\",\"label_fr\":\"Collaborez avec nous\",\"heading\":\"Become a Partner with Vision Jeunesse Nouvelle\",\"heading_fr\":\"Devenez Partenaire de Vision Jeunesse Nouvelle\",\"description\":\"Join our growing network of donors, technical partners, and community leaders working together to build a brighter future for the youth.\",\"description_fr\":\"Ensemble, créons des opportunités durables d\'éducation, d\'emploi et de paix pour la jeunesse rwandaise.\",\"primary_text\":\"Inquire About Partnership\",\"primary_text_fr\":\"Initier un Partenariat\",\"primary_url\":\"contact\",\"secondary_text\":\"Support Our Programs\",\"secondary_text_fr\":\"Faire un Don\",\"secondary_url\":\"donate\"}', 1, 1, '2026-09-27 13:37:30', '2026-09-27 14:29:21'),
(29, 7, 'hero', 'hero', 'Hero', '{\"eyebrow\":\"Events Calendar\",\"eyebrow_fr\":\"Calendrier des Événements\",\"heading\":\"Events & Activities\",\"heading_fr\":\"Événements & Activités\",\"description\":\"Join us for empowering workshops, youth leadership summits, sports tournaments, and community gatherings.\",\"description_fr\":\"Rejoignez-nous pour des ateliers stimulants, des sommets de leadership et des célébrations communautaires.\"}', 0, 1, '2026-09-27 13:37:30', '2026-09-27 14:29:21'),
(30, 8, 'stats', 'stats', 'Impact Stats Bar', '[]', 0, 1, '2026-09-27 13:57:33', '2026-09-27 14:29:21'),
(31, 8, 'programs_intro', 'text', 'Featured Programs introduction', '{\"eyebrow\":\"Core Programs\",\"eyebrow_fr\":\"Champs d\'Action\",\"heading\":\"What We Do\",\"heading_fr\":\"Nos Domaines d\'Intervention\",\"body_html\":\"<p>Integrated initiatives tackling education, health, economic opportunity, peace, and culture.</p>\",\"body_html_fr\":\"<p>Des programmes intégrés conçus pour répondre aux défis multidimensionnels des jeunes.</p>\"}', 1, 1, '2026-09-27 13:57:33', '2026-09-27 14:29:21'),
(32, 8, 'events_intro', 'text', 'Upcoming Events introduction', '{\"eyebrow\":\"Event Calendar\",\"eyebrow_fr\":\"Agenda\",\"heading\":\"Upcoming Events & Workshops\",\"heading_fr\":\"Événements à Venir\",\"body_html\":\"<p>Join our latest community seminars, vocational workshops, and youth leadership events.</p>\",\"body_html_fr\":\"<p>Participez à nos prochains sommets, ateliers de formation et célébrations.</p>\"}', 2, 1, '2026-09-27 13:57:33', '2026-09-27 14:29:21'),
(33, 8, 'news_intro', 'text', 'Latest News introduction', '{\"eyebrow\":\"Latest Updates\",\"eyebrow_fr\":\"Nouvelles\",\"heading\":\"News & Impact Stories\",\"heading_fr\":\"Actualités & Histoires d\'Impact\",\"body_html\":\"<p>Read about our latest milestones, student graduation success, and community stories.</p>\",\"body_html_fr\":\"<p>Découvrez les histoires inspirantes de nos jeunes diplômés et bénéficiaires.</p>\"}', 3, 1, '2026-09-27 13:57:33', '2026-09-27 14:29:21'),
(34, 8, 'gallery_intro', 'text', 'Gallery highlight introduction', '{\"eyebrow\":\"Stories in Pictures\",\"eyebrow_fr\":\"Récits en Images\",\"heading\":\"Moments from Our Field Initiatives\",\"heading_fr\":\"Moments d\'Impact sur le Terrain\",\"body_html\":\"<p>Explore photographic journeys of young people mastering skills, creating peace, and building futures.</p>\",\"body_html_fr\":\"<p>Découvrez en images la transformation des jeunes et de nos communautés à travers le Rwanda.</p>\"}', 4, 1, '2026-09-27 13:57:33', '2026-09-27 14:29:21'),
(35, 8, 'partners_intro', 'text', 'Partners introduction', '{\"eyebrow\":\"Our Institutional Partners\",\"eyebrow_fr\":\"Nos Bailleurs & Partenaires\",\"heading\":\"Supported by Leading Organizations\",\"heading_fr\":\"Ils Nous Font Confiance\",\"body_html\":\"<p>We collaborate with national and global partners committed to sustainable youth development.</p>\",\"body_html_fr\":\"<p>Nous travaillons avec des partenaires nationaux et internationaux pour un impact pérenne.</p>\"}', 5, 1, '2026-09-27 13:57:33', '2026-09-27 14:29:21'),
(36, 8, 'staff_intro', 'text', 'Featured Staff introduction', '{\"eyebrow\":\"Meet Our Team\",\"eyebrow_fr\":\"Notre Équipe\",\"heading\":\"The People Behind Vision Jeunesse Nouvelle\",\"heading_fr\":\"Les Personnes Derrière Vision Jeunesse Nouvelle\",\"body_html\":\"<p>A committed team working alongside young people and communities.</p>\",\"body_html_fr\":\"<p>Une équipe engagée au service des jeunes et des communautés.</p>\"}', 6, 1, '2026-09-27 13:57:33', '2026-09-27 14:29:21'),
(37, 8, 'cta', 'cta', 'Final call to action', '{\"heading\":\"Support Rwandan Youth Today\",\"heading_fr\":\"Soutenez la Jeunesse Rwandaise\",\"description\":\"Your donation directly funds vocational scholarships, starter toolkits for graduates, and youth healthcare.\",\"description_fr\":\"Votre générosité finance des bourses d\'études, des trousses d\'outils professionnels et des soins de santé.\",\"primary_text\":\"Make a Donation\",\"primary_text_fr\":\"Faire un Don\",\"primary_url\":\"donate\"}', 7, 1, '2026-09-27 13:57:33', '2026-09-27 14:29:21'),
(38, 9, 'masthead', 'text', 'Masthead edition label & tagline', '{\"eyebrow\":\"The Official Youth Gazette & Newsroom\",\"eyebrow_fr\":\"La Tribune Officielle de la Jeunesse\",\"heading\":\"Education • Vocational Skills • Social Cohesion • Sports & Arts • Impact Stories\",\"heading_fr\":\"Éducation • Métiers • Cohésion Sociale • Sports & Culture • Récits de Transformation\"}', 0, 1, '2026-09-27 14:04:41', '2026-09-27 14:29:21'),
(39, 9, 'trending_heading', 'text', 'Trending section heading', '{\"eyebrow\":\"Trending Now\",\"eyebrow_fr\":\"À la Une\",\"heading\":\"Editor\'s Essential Picks\",\"heading_fr\":\"Les Incontournables de la Rédaction\"}', 1, 1, '2026-09-27 14:04:41', '2026-09-27 14:29:21'),
(40, 9, 'photo_dispatches', 'text', 'Photo dispatches intro', '{\"eyebrow\":\"Field Dispatches\",\"eyebrow_fr\":\"Galerie Reportage\",\"heading\":\"Moments in the Field\",\"heading_fr\":\"Moments Forts en Images\",\"body_html\":\"<p>Authentic captures from our vocational classrooms, sports tournaments, and holiday camp programs in Rubavu.</p>\",\"body_html_fr\":\"<p>Immersion au cœur des ateliers d\'apprentissage, tournois sportifs et activités de la Colonie de Vacances à Rubavu.</p>\"}', 2, 1, '2026-09-27 14:04:41', '2026-09-27 14:29:21'),
(41, 9, 'newsletter', 'text', 'Newsletter box heading', '{\"eyebrow\":\"VJN Dispatch\",\"eyebrow_fr\":\"Abonnement Gazette\",\"heading\":\"Stay Informed with the Youth Dispatch\",\"heading_fr\":\"Recevez le Magazine dans votre Boîte Mail\",\"body_html\":\"<p>Subscribe to our monthly editorial briefing for inspiring stories, research publications, and upcoming community initiatives.</p>\",\"body_html_fr\":\"<p>Inscrivez-vous à notre synthèse mensuelle pour découvrir nos réussites, nos publications de recherche et les opportunités pour les jeunes.</p>\"}', 3, 1, '2026-09-27 14:04:41', '2026-09-27 14:29:21'),
(42, 10, 'hero', 'hero', 'Hero', '{\"eyebrow\":\"Stories in Pictures\",\"eyebrow_fr\":\"Récits en Images\",\"heading\":\"Our Visual Stories\",\"heading_fr\":\"Notre Galerie Visuelle\",\"description\":\"Explore moments from Vision Jeunesse Nouvelle\'s impactful work empowering young people, families, and communities across Rwanda.\",\"description_fr\":\"Explorez en images les moments forts, les réussites et le travail quotidien de Vision Jeunesse Nouvelle auprès des jeunes et des communautés au Rwanda.\"}', 0, 1, '2026-09-27 14:13:43', '2026-09-27 14:29:21'),
(43, 11, 'hero', 'hero', 'Hero', '{\"eyebrow\":\"Every Gift Changes Lives\",\"eyebrow_fr\":\"Chaque Don Compte\",\"heading\":\"Invest in the Future of Rwandan Youth\",\"heading_fr\":\"Investissez dans l\'Avenir de la Jeunesse\",\"description\":\"Your generous contribution provides vocational scholarships, healthcare, and starter toolkits to help vulnerable youth transition from poverty to financial independence.\",\"description_fr\":\"Votre contribution offre des bourses d\'études techniques, des soins médicaux et des kits d\'outils professionnels pour aider les jeunes vulnérables à devenir autonomes.\"}', 0, 1, '2026-09-27 14:13:43', '2026-09-27 14:29:21'),
(44, 11, 'hero_stats', 'stats', 'Hero impact stats', '[]', 1, 1, '2026-09-27 14:13:43', '2026-09-27 14:29:21'),
(45, 11, 'tiers_intro', 'text', 'Impact tiers introduction', '{\"eyebrow\":\"Your Impact in Action\",\"eyebrow_fr\":\"Transparence & Impact\",\"heading\":\"How Your Gift Makes a Concrete Difference\",\"heading_fr\":\"Ce Que Permet Votre Don\",\"body_html\":\"<p>Every dollar and Rwandan Franc directly fuels on-the-ground youth transformation.</p>\",\"body_html_fr\":\"<p>Chaque dollar et franc rwandais contribue directement aux programmes de terrain.</p>\"}', 2, 1, '2026-09-27 14:13:43', '2026-09-27 14:29:21'),
(52, 14, 'custom-intro', 'text', 'Custom Intro', '{\"heading\":\"Welcome to Automated Page\",\"body_html\":\"<p>This is dynamic content.</p>\"}', 0, 1, '2026-09-27 18:59:04', '2026-09-27 18:59:04'),
(53, 15, 'custom-intro', 'text', 'Custom Intro', '{\"heading\":\"Welcome to Automated Page\",\"body_html\":\"<p>This is dynamic content.</p>\"}', 0, 1, '2026-09-27 18:59:04', '2026-09-27 18:59:04');

-- ----------------------------------------------------------------------------
-- Table structure for table `pages`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `pages`;
CREATE TABLE IF NOT EXISTS `pages` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `template` varchar(50) NOT NULL DEFAULT 'default',
  `content` longtext DEFAULT NULL,
  `status` enum('draft','published','archived') DEFAULT 'draft',
  `published_at` datetime DEFAULT NULL,
  `created_by` varchar(36) DEFAULT NULL,
  `updated_by` varchar(36) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `pages` (13 rows)
INSERT INTO `pages` (`id`, `title`, `slug`, `template`, `content`, `status`, `published_at`, `created_by`, `updated_by`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES
(1, 'Contact Us', 'contact', 'contact', NULL, 'published', '2026-09-27 12:40:26', NULL, NULL, NULL, NULL, NULL, '2026-09-27 12:40:26', '2026-09-27 12:40:26'),
(2, 'About Vision Jeunesse Nouvelle', 'about', 'about', NULL, 'published', '2026-09-27 13:12:26', NULL, 'admin-001', NULL, NULL, NULL, '2026-09-27 12:40:26', '2026-09-27 13:12:26'),
(3, 'Our Programs', 'programs', 'programs', NULL, 'published', '2026-09-27 13:37:30', NULL, NULL, NULL, NULL, NULL, '2026-09-27 13:37:30', '2026-09-27 13:37:30'),
(4, 'Publications & Resources', 'publications', 'publications', NULL, 'published', '2026-09-27 13:37:30', NULL, NULL, NULL, NULL, NULL, '2026-09-27 13:37:30', '2026-09-27 13:37:30'),
(5, 'Meet Our Team', 'staff', 'staff', NULL, 'published', '2026-09-27 13:37:30', NULL, NULL, NULL, NULL, NULL, '2026-09-27 13:37:30', '2026-09-27 13:37:30'),
(6, 'Our Partners & Donors', 'partners', 'partners', NULL, 'published', '2026-09-27 13:37:30', NULL, NULL, NULL, NULL, NULL, '2026-09-27 13:37:30', '2026-09-27 13:37:30'),
(7, 'Events & Activities', 'events', 'events', NULL, 'published', '2026-09-27 13:37:30', NULL, NULL, NULL, NULL, NULL, '2026-09-27 13:37:30', '2026-09-27 13:37:30'),
(8, 'Homepage', 'home', 'home', NULL, 'published', '2026-09-27 13:57:33', NULL, NULL, NULL, NULL, NULL, '2026-09-27 13:57:33', '2026-09-27 13:57:33'),
(9, 'Newsroom & Magazine', 'news', 'news', NULL, 'published', '2026-09-27 14:04:41', NULL, NULL, NULL, NULL, NULL, '2026-09-27 14:04:41', '2026-09-27 14:04:41'),
(10, 'Photo Gallery & Visual Stories', 'gallery', 'gallery', NULL, 'published', '2026-09-27 14:13:43', NULL, NULL, NULL, NULL, NULL, '2026-09-27 14:13:43', '2026-09-27 14:13:43'),
(11, 'Make a Donation', 'donate', 'donate', NULL, 'published', '2026-09-27 14:13:43', NULL, NULL, NULL, NULL, NULL, '2026-09-27 14:13:43', '2026-09-27 14:13:43'),
(14, 'Test Automated Page 1790528344', 'test-automated-page-1790528344', 'default', NULL, 'published', '2026-09-27 18:59:04', NULL, NULL, NULL, NULL, NULL, '2026-09-27 18:59:04', '2026-09-27 18:59:04'),
(15, 'Test Automated Page 1790528344 Copy', 'test-automated-page-1790528344-copy', 'default', NULL, 'draft', NULL, 'test-user', 'test-user', NULL, NULL, NULL, '2026-09-27 18:59:04', '2026-09-27 18:59:04');

-- ----------------------------------------------------------------------------
-- Table structure for table `partners`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `partners`;
CREATE TABLE IF NOT EXISTS `partners` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `display_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_active` (`is_active`),
  KEY `idx_category` (`category`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `partners` (17 rows)
INSERT INTO `partners` (`id`, `name`, `slug`, `logo`, `description`, `website`, `category`, `is_active`, `display_order`, `created_at`, `updated_at`) VALUES
(1, 'Imbuto Foundation', 'imbuto-foundation', 'imbuto.jpg', 'Imbuto Foundation is a Rwandan NGO committed to empowering youth through education, skills development, and community-driven initiatives that create sustainable pathways out of poverty.', 'https://www.imbuto.org.rw', 'NGO', 1, 0, '2026-08-22 23:52:55', '2026-08-25 20:21:56'),
(2, 'GIZ/GOPA', 'giz-gopa', 'giz.jpg', 'GIZ/GOPA supports vocational training and youth employment programs across Rwanda, strengthening technical education systems and workforce readiness.', 'https://www.giz.de', 'Government', 1, 0, '2026-08-22 23:52:55', '2026-08-25 20:21:56'),
(3, 'Interpeace', 'interpeace', 'interpeace.jpg', 'Interpeace partners with VJN on community-based peacebuilding programs that engage youth as agents of positive change in post-conflict communities.', 'https://www.interpeace.org', 'Peacebuilding', 1, 0, '2026-08-22 23:52:55', '2026-08-25 20:21:56'),
(4, 'Rwanda TVET Board', 'rwanda-tvet-board', 'rtb.jpg', 'The Rwanda TVET Board regulates technical and vocational education nationwide, supporting quality standards and curriculum development in vocational training centers.', 'https://www.rtb.gov.rw', 'Government', 1, 0, '2026-08-22 23:52:55', '2026-08-25 20:21:56'),
(5, 'European Union', 'european-union', 'eu.jpg', 'European Union is a proud supporting partner of Vision Jeunesse Nouvelle initiatives in Rwanda.', 'https://european-union.europa.eu', 'International', 1, 0, '2026-08-25 20:21:56', '2026-08-25 20:21:56'),
(6, 'UNICEF', 'unicef', 'UNICEF.jpg', 'UNICEF is a proud supporting partner of Vision Jeunesse Nouvelle initiatives in Rwanda.', 'https://www.unicef.org/rwanda', 'International', 1, 0, '2026-08-25 20:21:56', '2026-08-25 20:21:56'),
(7, 'UNHCR', 'unhcr', 'UNHCR.jpg', 'UNHCR is a proud supporting partner of Vision Jeunesse Nouvelle initiatives in Rwanda.', 'https://www.unhcr.org', 'International', 1, 0, '2026-08-25 20:21:56', '2026-08-25 20:21:56'),
(8, 'USAID', 'usaid', 'USAID.jpg', 'USAID is a proud supporting partner of Vision Jeunesse Nouvelle initiatives in Rwanda.', 'https://www.usaid.gov/rwanda', 'International', 1, 0, '2026-08-25 20:21:56', '2026-08-25 20:21:56'),
(9, 'MISEREOR', 'misereor', 'MISEREOR.jpg', 'MISEREOR is a proud supporting partner of Vision Jeunesse Nouvelle initiatives in Rwanda.', 'https://www.misereor.org', 'International', 1, 0, '2026-08-25 20:21:56', '2026-08-25 20:21:56'),
(10, 'CARE International', 'care-international', 'care.jpg', 'CARE International is a proud supporting partner of Vision Jeunesse Nouvelle initiatives in Rwanda.', 'https://www.care.org', 'NGO', 1, 0, '2026-08-25 20:21:56', '2026-08-25 20:21:56'),
(11, 'Caritas Rwanda', 'caritas-rwanda', 'caritas.jpg', 'Caritas Rwanda is a proud supporting partner of Vision Jeunesse Nouvelle initiatives in Rwanda.', 'https://www.caritasrwanda.org', 'Faith-Based', 1, 0, '2026-08-25 20:21:56', '2026-08-25 20:21:56'),
(12, 'Catholic Relief Services', 'catholic-relief-services', 'crs.jpg', 'Catholic Relief Services is a proud supporting partner of Vision Jeunesse Nouvelle initiatives in Rwanda.', 'https://www.crs.org', 'Faith-Based', 1, 0, '2026-08-25 20:21:56', '2026-08-25 20:21:56'),
(13, 'Ministry of Sports (MINISPORTS)', 'ministry-of-sports-minisports', 'MINISTRY OF SPORTS.jpg', 'Ministry of Sports (MINISPORTS) is a proud supporting partner of Vision Jeunesse Nouvelle initiatives in Rwanda.', 'https://www.minisports.gov.rw', 'Government', 1, 0, '2026-08-25 20:21:56', '2026-08-25 20:21:56'),
(14, 'Ministry of Youth (MINIYOUTH)', 'ministry-of-youth-miniyouth', 'MINIYOUTH.jpg', 'Ministry of Youth (MINIYOUTH) is a proud supporting partner of Vision Jeunesse Nouvelle initiatives in Rwanda.', 'https://www.miniyouth.gov.rw', 'Government', 1, 0, '2026-08-25 20:21:56', '2026-08-25 20:21:56'),
(15, 'FERWAFA', 'ferwafa', 'ferwafa.jpg', 'FERWAFA is a proud supporting partner of Vision Jeunesse Nouvelle initiatives in Rwanda.', 'https://www.ferwafa.rw', 'Sports', 1, 0, '2026-08-25 20:21:56', '2026-08-25 20:21:56'),
(16, 'FERWABA', 'ferwaba', 'FERWABA.jpg', 'FERWABA is a proud supporting partner of Vision Jeunesse Nouvelle initiatives in Rwanda.', 'https://www.ferwaba.rw', 'Sports', 1, 0, '2026-08-25 20:21:56', '2026-08-25 20:21:56'),
(17, 'Right To Play', 'right-to-play', 'RIGHT TO PLAY.jpg', 'Right To Play is a proud supporting partner of Vision Jeunesse Nouvelle initiatives in Rwanda.', 'https://www.righttoplay.com', 'NGO', 1, 0, '2026-08-25 20:21:56', '2026-08-25 20:21:56');

-- ----------------------------------------------------------------------------
-- Table structure for table `password_reset_tokens`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `id` varchar(36) NOT NULL,
  `user_id` varchar(36) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`),
  KEY `idx_token` (`token`),
  KEY `idx_user` (`user_id`),
  KEY `idx_expires` (`expires_at`),
  CONSTRAINT `password_reset_tokens_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `profiles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table structure for table `profiles`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `profiles`;
CREATE TABLE IF NOT EXISTS `profiles` (
  `id` varchar(36) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `avatar_url` varchar(500) DEFAULT NULL,
  `role` enum('admin','editor','viewer') NOT NULL DEFAULT 'viewer',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_email` (`email`),
  KEY `idx_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `profiles` (3 rows)
INSERT INTO `profiles` (`id`, `email`, `password_hash`, `name`, `avatar_url`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
('14b62310-a1bd-4e38-a4df-84bc90ee4907', 'viewer@vjn.org', '$2y$10$n/kJmayDfFiI6FlegzAuK.b1pfkErZQDjGbWjy7EyKRPXheLDShkm', 'Viewer User', NULL, 'viewer', 1, '2026-08-25 15:25:11', '2026-08-26 17:44:44'),
('9e3f5767-ce98-47a1-8533-32fe73625c67', 'editor@vjn.org', '$2y$10$T8GooYYCQ7epln0989MHV.pu4uR7GAXiP44.iuk5jdbNugWW6uaw2', 'Editor User', NULL, 'editor', 1, '2026-08-25 15:25:11', '2026-08-25 15:25:11'),
('admin-001', 'admin@vjn.org', '$2y$10$zIjPsqRn21qSMd2iop3uq.CgyXV4pujTlF928AJGG8ionOis9C44S', 'Administrator', NULL, 'admin', 1, '2026-08-25 15:24:29', '2026-08-26 09:59:19');

-- ----------------------------------------------------------------------------
-- Table structure for table `program_activities`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `program_activities`;
CREATE TABLE IF NOT EXISTS `program_activities` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `program_id` int(10) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `short_description` text DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `image` varchar(500) DEFAULT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_act_program` (`program_id`),
  KEY `idx_act_active` (`is_active`),
  KEY `idx_act_order` (`display_order`),
  CONSTRAINT `program_activities_ibfk_1` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `program_activities` (19 rows)
INSERT INTO `program_activities` (`id`, `program_id`, `title`, `slug`, `short_description`, `description`, `image`, `icon`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Football Academy & VJN FC', 'football-academy', 'Competitive football training for boys and girls with league participation.', 'VJN Football Club runs grassroots training from U-15 to senior divisions, instilling tactical skill, discipline, and healthy sportsmanship.', 'assets/images/programs/sport/1O0A0322.JPG', 'bi-trophy', 1, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(2, 1, 'Karate & Martial Arts Dojo', 'karate-martial-arts', 'Certified martial arts training building focus, self-defense, and inner discipline.', 'Our championship karate team trains children and youth in belt-certified kata and kumite under licensed national federation instructors.', 'assets/images/programs/sport/GkjHL0GWoAAVjfN.jpg', 'bi-award', 2, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(3, 1, 'Swimming & Aquatic Training', 'swimming-aquatic-training', 'Water safety, stroke mechanics, and competitive swimming on Lake Kivu.', 'Utilizing accessible aquatic training facilities in Rubavu to teach water safety and develop regional swimming talent.', 'assets/images/programs/sport/GkjHLzrXAAAZlR8.jpg', 'bi-water', 3, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(4, 1, 'Traditional Dance Troupe (IYIZIRE)', 'traditional-dance-iyizire', 'Preserving Rwandan cultural heritage through authentic Intore and Amaraba dance.', 'IYIZIRE performs at official festivals, national celebrations, and cultural exchanges, connecting youth with their ancestral traditions.', 'assets/images/programs/culture/1O0A0313.JPG', 'bi-flower1', 4, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(5, 1, 'Community Theatre (IMBONI)', 'theatre-imboni', 'Participatory drama addressing social issues, peacebuilding, and youth civic themes.', 'The IMBONI theatre troupe creates engaging community performances that spark open discussion on health, education, and human dignity.', 'assets/images/programs/culture/Gh-i0JOWMAEZ4vb.jpg', 'bi-masks-theater', 5, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(6, 1, 'Music & Creative Arts', 'music-creative-arts', 'Vocal training, modern music production, and fine art workshops.', 'Providing access to musical instruments, choir mentorship, and creative arts exhibitions for emerging youth artists.', 'assets/images/programs/culture/GpTA0d9XQAE0C1G.jpg', 'bi-music-note-beamed', 6, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(7, 2, 'VJN Vocational Training Center (VTC)', 'vjn-vtc-campus', 'Accredited technical workshops delivering official RTB certificates.', 'Our flagship campus in Rubavu hosts fully equipped workshops in mechanics, tailoring, welding, electricity, and hospitality.', 'assets/images/programs/education/hero-group-photo.jpg', 'bi-building-gear', 1, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(8, 2, 'Automobile Mechanics & Maintenance', 'automobile-mechanics', 'Diagnostic engine repair, auto-electrical systems, and vehicle servicing.', 'Hands-on practical training on real engines and chassis with mandatory corporate garage internships.', 'assets/images/programs/education/IMG_9508.JPG', 'bi-wrench-adjustable', 2, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(9, 2, 'Tailoring, Fashion & Design', 'tailoring-fashion-design', 'Pattern cutting, modern garment assembly, embroidery, and fashion styling.', 'Preparing creative tailors for the vibrant textile industry, boutique fashion studios, and uniform production.', 'assets/images/programs/education/IMG_9521.JPG', 'bi-scissors', 3, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(10, 2, 'ICT & Digital Literacy Lab', 'ict-digital-literacy', 'Computer operations, digital productivity tools, web basics, and solar electronics.', 'Equipping technical trainees with essential computer skills, digital bookkeeping, and clean energy fundamentals.', 'assets/images/programs/education/IMG_9352.JPG', 'bi-laptop', 4, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(11, 3, 'Youth Peace Clubs & Circles', 'youth-peace-clubs', 'Weekly peer-led dialogue forums across schools and neighborhood sectors.', 'Creating safe spaces for youth to unpack conflict dynamics, practice active listening, and cultivate mutual respect.', 'assets/images/programs/peace/1O0A6653.JPG', 'bi-people', 1, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(12, 3, 'Trauma Healing & Mediation', 'trauma-healing-mediation', 'Psychosocial accompaniment and inter-generational restorative dialogue.', 'Facilitating guided group therapy and reconciliation workshops to heal historical trauma and foster social harmony.', 'assets/images/programs/peace/IMG_9084.JPG', 'bi-heart-half', 2, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(13, 3, 'Community Solidarity Action', 'community-solidarity-action', 'Joint volunteer projects uniting youth from diverse backgrounds.', 'Organizing community work (Umuganda), shelter repair for vulnerable families, and tree-planting for ecological peace.', 'assets/images/programs/peace/IMG_9336.JPG', 'bi-handshake', 3, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(14, 4, 'Village Savings & Loan Associations (VSLA)', 'vsla-savings-groups', 'Community-based micro-savings, internal credit, and solidarity insurance.', 'Mobilizing youth cohorts into self-managed savings groups with financial literacy and bookkeeping mentorship.', 'assets/images/programs/economic/Gh-xLWqWAAAmBDa.jpg', 'bi-piggy-bank', 1, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(15, 4, 'Starter Toolkits & Grants', 'starter-toolkits-grants', 'Providing certified vocational graduates with professional work toolkits.', 'Graduates receive essential equipment kits (sewing machines, mechanic tool sets, welding gear) to launch their trades.', 'assets/images/programs/economic/Gh-xYUVXoAAsibq.jpg', 'bi-box-seam', 2, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(16, 4, 'Youth Cooperative Incubation', 'youth-cooperative-incubation', 'Business plan coaching, legal registration, and market link assistance.', 'Guiding informal youth groups to form legally registered, commercially viable producer and service cooperatives.', 'assets/images/home/mechanics.JPG', 'bi-buildings', 3, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(17, 5, 'Adolescent Reproductive Health Clinic', 'asrh-youth-clinic', 'Confidential youth-friendly counseling, family planning, and HIV prevention.', 'Providing stigma-free health education, peer educator outreach, and clinical referrals in a welcoming environment.', 'assets/images/programs/health/IMG_5140.JPG', 'bi-hospital', 1, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(18, 5, 'Teen Mothers Holistic Care Package', 'teen-mothers-care', 'Prenatal support, maternal nutrition, infant daycare, and vocational access.', 'Helping adolescent mothers rebuild their lives with clinical care, child safety, and skills training for self-reliance.', 'assets/images/programs/health/Gq_e_iDXgAAX6xa.jpg', 'bi-person-heart', 2, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(19, 5, 'GBV Prevention & Psychosocial Support', 'gbv-prevention-support', 'Legal guidance, emergency psychosocial aid, and community awareness campaigns.', 'Combating gender-based violence through community dialogues and survivor-centered psychosocial accompaniment.', 'assets/images/programs/health/Ge_d2rJWIAEA3f5.jpg', 'bi-shield-check', 3, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22');

-- ----------------------------------------------------------------------------
-- Table structure for table `program_impacts`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `program_impacts`;
CREATE TABLE IF NOT EXISTS `program_impacts` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `program_id` int(10) unsigned NOT NULL,
  `number` varchar(50) NOT NULL,
  `label` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_imp_program` (`program_id`),
  KEY `idx_imp_active` (`is_active`),
  KEY `idx_imp_order` (`display_order`),
  CONSTRAINT `program_impacts_ibfk_1` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `program_impacts` (12 rows)
INSERT INTO `program_impacts` (`id`, `program_id`, `number`, `label`, `description`, `icon`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, '1,200+', 'Active Sports Participants', 'Youth engaged in weekly football, karate, and swimming leagues.', 'bi-trophy', 1, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(2, 1, '45+', 'Championship Trophies & Medals', 'Awards won across regional and national karate & football tournaments.', 'bi-award', 2, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(3, 1, 6, 'Cultural & Athletic Disciplines', 'Structured talent academies operating year-round in Rubavu.', 'bi-palette', 3, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(4, 2, '15,000+', 'Vocational Graduates', 'Certified TVET graduates since the establishment of VJN VTC.', 'bi-mortarboard', 1, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(5, 2, '85%+', 'Employment & Enterprise Rate', 'Graduates securing wage employment or launching personal workshops within 6 months.', 'bi-briefcase', 2, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(6, 2, 6, 'Accredited Trade Programs', 'State-certified TVET curricula certified by national authorities.', 'bi-patch-check', 3, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(7, 3, '5,000+', 'Youth in Peace Clubs', 'Active members participating in weekly inter-community reconciliation forums.', 'bi-people', 1, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(8, 3, '20+', 'Community Dialogue Circles', 'Neighborhood mediation and trauma healing initiatives across Rubavu.', 'bi-chat-heart', 2, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(9, 4, '120+', 'Youth Micro-Cooperatives', 'Self-managed VSLA groups and cooperative enterprises formed and supported.', 'bi-cash-stack', 1, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(10, 4, '850+', 'Starter Toolkits Distributed', 'Professional tool sets provided to enable immediate self-employment.', 'bi-tools', 2, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(11, 5, 2023, 'Program Inception Year', 'Officially launched to address pressing adolescent reproductive healthcare needs.', 'bi-calendar-check', 1, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(12, 5, '350+', 'Teen Mothers Supported', 'Young mothers receiving integrated maternal healthcare and vocational training.', 'bi-heart-pulse', 2, 1, '2026-08-26 14:02:22', '2026-08-26 14:02:22');

-- ----------------------------------------------------------------------------
-- Table structure for table `programs`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `programs`;
CREATE TABLE IF NOT EXISTS `programs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `short_description` text DEFAULT NULL,
  `full_description` longtext DEFAULT NULL,
  `areas_of_work` text DEFAULT NULL,
  `who_we_serve` text DEFAULT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `hero_image` varchar(500) DEFAULT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `official_brochure_id` int(10) unsigned DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_featured` tinyint(1) DEFAULT 0,
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_description` text DEFAULT NULL,
  `seo_keywords` varchar(500) DEFAULT NULL,
  `og_image` varchar(500) DEFAULT NULL,
  `status` enum('draft','published','archived') DEFAULT 'published',
  `lang` char(2) DEFAULT 'en',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  UNIQUE KEY `unique_slug_lang` (`slug`,`lang`),
  KEY `idx_status` (`status`),
  KEY `idx_lang` (`lang`),
  KEY `idx_program_slug` (`slug`),
  KEY `idx_program_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `programs` (8 rows)
INSERT INTO `programs` (`id`, `title`, `subtitle`, `slug`, `short_description`, `full_description`, `areas_of_work`, `who_we_serve`, `featured_image`, `hero_image`, `icon`, `official_brochure_id`, `display_order`, `is_featured`, `seo_title`, `seo_description`, `seo_keywords`, `og_image`, `status`, `lang`, `created_at`, `updated_at`) VALUES
(1, 'Sports, Culture & Arts', 'Nurturing athletic, creative, and cultural potential for youth discipline, social cohesion, and talent development.', 'sports-culture-arts', 'Vision Jeunesse Nouvelle unleashes youth talent through competitive football, karate, swimming, traditional cultural dance, theatre, and creative arts.', '<p>The Sports, Culture & Arts Program at Vision Jeunesse Nouvelle is dedicated to empowering young people through creative expression, physical discipline, and cultural heritage. We believe that athletics and the arts are powerful catalysts for personal development, community building, and social integration.</p><p>Through our academy teams and cultural troupes, young Rwandans gain teamwork skills, leadership capacity, and platforms to showcase their talents on regional and national stages. By integrating peace education and life skills into all athletic and cultural training, we nurture well-rounded youth who champion unity and excellence.</p>', '[\"Football Academy & VJN FC\", \"Karate & Martial Arts\", \"Swimming & Water Sports\", \"Handball & Team Sports\", \"Traditional Cultural Dance (IYIZIRE)\", \"Modern Dance & Acrobatics\", \"Community Theatre (IMBONI)\", \"Music & Creative Arts\"]', '[\"Young athletes and sports enthusiasts\", \"Talented youth artists, dancers, and performers\", \"Schoolchildren and out-of-school adolescents\", \"Community youth seeking creative and constructive recreation\"]', 'assets/images/programs/sport/1O0A0322.JPG', 'assets/images/programs/culture/1O0A0313.JPG', 'bi-trophy', 101, 1, 1, 'Sports, Culture & Arts Program | Vision Jeunesse Nouvelle', 'Discover VJN Sports, Culture & Arts programs in Rwanda: VJN FC Football Academy, Karate, traditional IYIZIRE dance, and IMBONI community theatre.', NULL, NULL, 'published', 'en', '2026-08-22 23:52:55', '2026-08-26 14:02:22'),
(2, 'Education', 'Practical technical skills, vocational training, and entrepreneurship education for sustainable youth employability.', 'education', 'Equipping young people with market-driven vocational trades, certified technical qualifications, and business acumen through the VJN Vocational Training Center (VTC).', '<p>VJN’s Education Program bridges the gap between youth potential and market demand through quality vocational and technical training. Centered around the accredited VJN Vocational Training Center (VTC) in Rubavu, we provide hands-on, practical education that prepares graduates for immediate employment or self-initiated enterprise.</p><p>Our curriculum emphasizes technical competence, entrepreneurship, workplace ethics, and digital literacy. Working hand-in-hand with private sector employers and national TVET authorities, we ensure our graduates receive state-recognized certifications and real-world internship placements.</p>', '[\"Vocational & Technical Training (TVET)\", \"VJN Vocational Training Center (VTC)\", \"Automotive Mechanics & Electricity\", \"Tailoring, Fashion & Design\", \"Welding & Metal Fabrication\", \"ICT & Computer Literacy\", \"Culinary Arts & Hospitality\", \"Job Placement & Apprenticeships\"]', '[\"Out-of-school and disadvantaged youth\", \"Secondary school leavers seeking technical trades\", \"Aspiring young entrepreneurs and artisans\", \"Vulnerable adolescents seeking marketable skills\"]', 'assets/images/programs/education/hero-group-photo.jpg', 'assets/images/programs/education/IMG_9352.JPG', 'bi-mortarboard', 102, 2, 1, 'Education & Vocational Training Program (VTC) | Vision Jeunesse Nouvelle', 'Explore VJN Education and TVET Vocational Training Center in Rubavu, Rwanda. Certified trades in mechanics, tailoring, welding, and ICT.', NULL, NULL, 'published', 'en', '2026-08-22 23:52:55', '2026-08-26 14:02:22'),
(3, 'Peace Building', 'Fostering inter-community dialogue, reconciliation, active non-violence, and youth leadership for lasting social cohesion.', 'peace-building', 'Empowering young peace ambassadors through civic dialogue, trauma healing, active non-violence, and collaborative community development initiatives.', '<p>The Peace Building Program at Vision Jeunesse Nouvelle promotes reconciliation, peaceful coexistence, and civic responsibility among youth. Recognizing that sustainable development is impossible without peace, we provide safe spaces for young people to engage in constructive dialogue, overcome historical prejudices, and build lasting friendships across community divides.</p><p>Through participatory workshops, peace clubs, and community solidarity actions, young participants learn conflict transformation skills, human rights principles, and leadership values that make them active ambassadors of harmony in their families and neighborhoods.</p>', '[\"Youth Inter-Community Peace Clubs\", \"Conflict Transformation & Non-Violence\", \"Trauma Healing & Psychosocial Support\", \"Civic Education & Democratic Participation\", \"Cross-Border & Regional Peace Dialogues\", \"Community Solidarity Initiatives\"]', '[\"Youth in high-density and border communities\", \"Young community leaders and peer educators\", \"Adolescents from diverse socio-cultural backgrounds\", \"Community elders and local mediation actors\"]', 'assets/images/programs/peace/1O0A6653.JPG', 'assets/images/programs/peace/IMG_9084.JPG', 'bi-peace', 103, 3, 0, 'Peace Building & Social Cohesion Program | Vision Jeunesse Nouvelle', 'Learn about VJN Peace Building initiatives in Rwanda: youth peace clubs, conflict resolution, dialogue, and community reconciliation.', NULL, NULL, 'published', 'en', '2026-08-22 23:52:55', '2026-08-26 14:02:22'),
(4, 'Economic Empowerment', 'Catalyzing youth entrepreneurship, cooperative incubation, financial inclusion, and sustainable livelihoods.', 'economic-empowerment', 'Facilitating financial independence for young people through Village Savings and Loan Associations (VSLA), start-up toolkits, and cooperative business support.', '<p>VJN’s Economic Empowerment Program directly tackles youth poverty and underemployment by creating pathways to sustainable income generation. We support young entrepreneurs through business mentorship, financial literacy training, and access to capital via Village Savings and Loan Associations (VSLA).</p><p>Our dedicated project portfolio—including initiatives like Youth for Youth, Co-live, Bahoneza, ECOREF, and HUGUKA DUKORE—has enabled hundreds of youth cohorts to launch thriving cooperative enterprises, access micro-finance, and build resilience against economic shocks.</p>', '[\"Village Savings & Loan Associations (VSLA)\", \"Youth Cooperative Business Incubation\", \"Start-Up Toolkits & Equipment Grants\", \"Financial Literacy & Business Mentorship\", \"Green Economy & Climate-Smart Livelihoods\", \"Market Linkages & Value-Chain Integration\"]', '[\"Unemployed young women and men\", \"Graduates of vocational training programs\", \"Informal sector youth workers\", \"Youth-led agricultural and artisan cooperatives\"]', 'assets/images/programs/economic/Gh-xLWqWAAAmBDa.jpg', 'assets/images/programs/economic/Gh-xYUVXoAAsibq.jpg', 'bi-briefcase', 104, 4, 0, 'Economic Empowerment Program | Vision Jeunesse Nouvelle', 'Discover VJN Economic Empowerment projects in Rwanda: Youth for Youth, Co-live, Bahoneza, ECOREF, VSLA micro-finance, and cooperative incubation.', NULL, NULL, 'published', 'en', '2026-08-22 23:52:55', '2026-08-26 14:02:22'),
(5, 'Health', 'Comprehensive adolescent sexual and reproductive health, maternal care for teen mothers, and community wellness.', 'health', 'Providing youth-friendly health education, confidential counseling, GBV prevention, and comprehensive maternal support for adolescent mothers.', '<p>Launched in 2023 to address urgent adolescent wellness needs, VJN’s Health Program delivers youth-friendly healthcare services and reproductive health education. We provide a stigma-free, confidential environment where young people can access accurate medical guidance, HIV prevention services, and mental health counseling.</p><p>A core pillar of our health intervention is the comprehensive support package for adolescent mothers, combining prenatal/postnatal healthcare, nutrition support, gender-based violence (GBV) rehabilitation, and child daycare assistance so young mothers can continue their education with dignity.</p>', '[\"Adolescent Sexual & Reproductive Health (ASRH)\", \"Teen Mothers Care & Maternal Nutrition\", \"Gender-Based Violence (GBV) Prevention & Support\", \"HIV/AIDS Testing & Prevention Counseling\", \"Mental Health & Psychosocial Counseling\", \"Mobile Clinic & Community Health Outreaches\"]', '[\"Adolescents and young people aged 10–24\", \"Teen mothers and young single parents\", \"Survivors of Gender-Based Violence (GBV)\", \"Vulnerable young women in informal settlements\"]', 'assets/images/programs/health/IMG_5140.JPG', 'assets/images/programs/health/Gq_e_iDXgAAX6xa.jpg', 'bi-heart-pulse', 105, 5, 0, 'Youth Health & Adolescent Wellness Program | Vision Jeunesse Nouvelle', 'Explore VJN Health Program in Rwanda (est. 2023): Adolescent reproductive health, teen mothers support, GBV prevention, and community health.', NULL, NULL, 'published', 'en', '2026-08-22 23:52:55', '2026-08-26 14:02:22'),
(6, 'API Test Program', NULL, 'api-test-program', 'Test program for automated testing', 'Test program for automated testing', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, 'draft', 'en', '2026-08-23 01:31:01', '2026-08-26 14:02:56'),
(8, 'TestProgram1787442212', NULL, 'testprogram1787442212', 'Test program for automated testing', 'Test program for automated testing', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, 'draft', 'en', '2026-08-23 01:43:32', '2026-08-26 14:02:56'),
(9, 'TestFix', NULL, 'testfix', 'Test program for automated testing', 'Test program for automated testing', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, 'draft', 'en', '2026-08-23 02:19:34', '2026-08-26 14:02:56');

-- ----------------------------------------------------------------------------
-- Table structure for table `project_partners`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `project_partners`;
CREATE TABLE IF NOT EXISTS `project_partners` (
  `project_id` int(10) unsigned NOT NULL,
  `partner_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`project_id`,`partner_id`),
  KEY `partner_id` (`partner_id`),
  CONSTRAINT `project_partners_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `project_partners_ibfk_2` FOREIGN KEY (`partner_id`) REFERENCES `partners` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table structure for table `projects`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `projects`;
CREATE TABLE IF NOT EXISTS `projects` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `program_id` int(10) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` longtext DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `target_beneficiaries` text DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` enum('planned','active','completed','archived') DEFAULT 'active',
  `donor_partner_text` varchar(255) DEFAULT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `lang` char(2) DEFAULT 'en',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  UNIQUE KEY `unique_slug_lang` (`slug`,`lang`),
  KEY `idx_program` (`program_id`),
  KEY `idx_status` (`status`),
  CONSTRAINT `projects_ibfk_1` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `projects` (9 rows)
INSERT INTO `projects` (`id`, `program_id`, `name`, `slug`, `description`, `location`, `target_beneficiaries`, `start_date`, `end_date`, `status`, `donor_partner_text`, `featured_image`, `lang`, `created_at`, `updated_at`) VALUES
(1, 4, 'Youth for Youth', 'youth-for-youth', 'Comprehensive economic empowerment initiative fostering youth entrepreneurship, peer-to-peer business mentoring, and micro-savings cooperatives.', 'Rubavu & Western Province', 'Vulnerable out-of-school youth', NULL, NULL, 'active', 'MISEREOR & VJN', 'assets/images/programs/economic/Gh-xLWqWAAAmBDa.jpg', 'en', '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(2, 4, 'Co-live Project', 'co-live', 'Promoting sustainable community livelihoods through cooperative farming, artisan crafts, and market value-chain integration.', 'Rubavu District', 'Youth cooperatives and smallholder farmers', NULL, NULL, 'active', 'International Partners', 'assets/images/programs/economic/Gh-xYUVXoAAsibq.jpg', 'en', '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(3, 4, 'Bahoneza Project', 'bahoneza', 'Targeted economic recovery and social rehabilitation for adolescent mothers and vulnerable young women through TVET and business toolkits.', 'Western Province', 'Teen mothers and vulnerable young women', NULL, NULL, 'active', 'UNHCR & Partner Agencies', 'assets/images/home/teenmothers.jpg', 'en', '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(4, 4, 'ECOREF Project', 'ecoref', 'Economic integration and skills training for refugee youth and host community members in the Rubavu border corridor.', 'Rubavu & Kijote', 'Refugee and host community youth', NULL, NULL, 'active', 'UNHCR', 'assets/images/home-slider/meet.JPG', 'en', '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(5, 4, 'HUGUKA DUKORE / Akazi Kanoze', 'huguka-dukore', 'Nationwide youth employability partnership delivering work readiness, financial capability, and job placement to Rwandan youth.', 'Western Province', 'Youth job seekers and interns', NULL, NULL, 'completed', 'USAID & EDC', 'assets/images/home/graduation.jpg', 'en', '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(6, 2, 'VJN Vocational Training Center (VJN VTC)', 'vjn-vtc-program-project', 'Center of excellence for TVET education in Rubavu offering certified courses in Mechanics, Tailoring, Welding, and ICT.', 'Rubavu, Gisenyi', 'Annual cohort of 400+ vocational trainees', NULL, NULL, 'active', 'RTB & Ministry of Education', 'assets/images/programs/education/hero-group-photo.jpg', 'en', '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(7, 1, 'VJN Football Academy & Community League', 'vjn-fc-academy-project', 'Grassroots youth football league nurturing regional athletic talent, health discipline, and social integration.', 'Rubavu Stadium & VJN Fields', 'Over 600 young football players', NULL, NULL, 'active', 'Rwanda Football Federation & VJN', 'assets/images/programs/sport/1O0A0322.JPG', 'en', '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(8, 3, 'Inter-Community Peace Hub', 'inter-community-peace-hub', 'Youth-led dialogue and peace education network operating throughout border communities in Western Rwanda.', 'Rubavu District', 'Youth leaders and community elders', NULL, NULL, 'active', 'Peace Partners', 'assets/images/programs/peace/1O0A6653.JPG', 'en', '2026-08-26 14:02:22', '2026-08-26 14:02:22'),
(9, 5, 'Adolescent Care & Teen Mothers Clinic', 'adolescent-care-clinic-project', 'Integrated health support center providing confidential reproductive care, maternal nutrition, and mental health counseling.', 'VJN Health Center, Rubavu', 'Adolescent girls and teen mothers', NULL, NULL, 'active', 'Health Partners & VJN', 'assets/images/programs/health/IMG_5140.JPG', 'en', '2026-08-26 14:02:22', '2026-08-26 14:02:22');

-- ----------------------------------------------------------------------------
-- Table structure for table `publication_downloads`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `publication_downloads`;
CREATE TABLE IF NOT EXISTS `publication_downloads` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `publication_id` int(10) unsigned NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `downloaded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_publication` (`publication_id`),
  KEY `idx_date` (`downloaded_at`),
  KEY `idx_user` (`ip_address`),
  CONSTRAINT `publication_downloads_ibfk_1` FOREIGN KEY (`publication_id`) REFERENCES `publications` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `publication_downloads` (14 rows)
INSERT INTO `publication_downloads` (`id`, `publication_id`, `ip_address`, `user_agent`, `downloaded_at`) VALUES
(1, 101, '::1', 'curl/8.21.0', '2026-08-26 17:37:57'),
(2, 102, '::1', 'curl/8.21.0', '2026-08-26 17:37:57'),
(3, 103, '::1', 'curl/8.21.0', '2026-08-26 17:37:57'),
(4, 104, '::1', 'curl/8.21.0', '2026-08-26 17:37:57'),
(5, 105, '::1', 'curl/8.21.0', '2026-08-26 17:37:57'),
(6, 105, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-26 18:04:53'),
(7, 101, '::1', 'curl/8.21.0', '2026-08-26 18:42:14'),
(8, 102, '::1', 'curl/8.21.0', '2026-08-26 18:42:14'),
(9, 103, '::1', 'curl/8.21.0', '2026-08-26 18:42:14'),
(10, 104, '::1', 'curl/8.21.0', '2026-08-26 18:42:14'),
(11, 105, '::1', 'curl/8.21.0', '2026-08-26 18:42:15'),
(12, 105, '::1', 'curl/8.21.0', '2026-08-26 20:08:17'),
(13, 101, '::1', 'curl/8.21.0', '2026-08-27 08:05:32'),
(14, 102, '::1', 'curl/8.21.0', '2026-08-27 08:43:29');

-- ----------------------------------------------------------------------------
-- Table structure for table `publication_tag_relations`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `publication_tag_relations`;
CREATE TABLE IF NOT EXISTS `publication_tag_relations` (
  `publication_id` int(10) unsigned NOT NULL,
  `tag_id` int(10) unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`publication_id`,`tag_id`),
  KEY `idx_tag` (`tag_id`),
  CONSTRAINT `publication_tag_relations_ibfk_1` FOREIGN KEY (`publication_id`) REFERENCES `publications` (`id`) ON DELETE CASCADE,
  CONSTRAINT `publication_tag_relations_ibfk_2` FOREIGN KEY (`tag_id`) REFERENCES `publication_tags` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table structure for table `publication_tags`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `publication_tags`;
CREATE TABLE IF NOT EXISTS `publication_tags` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table structure for table `publication_types`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `publication_types`;
CREATE TABLE IF NOT EXISTS `publication_types` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_slug` (`slug`),
  KEY `idx_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `publication_types` (22 rows)
INSERT INTO `publication_types` (`id`, `name`, `slug`, `description`, `icon`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Annual Report', 'annual-report', NULL, 'bi-book', 1, 1, '2026-08-26 12:33:34', '2026-08-26 12:33:34'),
(2, 'Project Report', 'project-report', NULL, 'bi-clipboard-data', 2, 1, '2026-08-26 12:33:34', '2026-08-26 12:33:34'),
(3, 'Research', 'research', NULL, 'bi-search', 3, 1, '2026-08-26 12:33:34', '2026-08-26 12:33:34'),
(4, 'Policy', 'policy', NULL, 'bi-file-text', 4, 1, '2026-08-26 12:33:34', '2026-08-26 12:33:34'),
(5, 'Strategy', 'strategy', NULL, 'bi-diagram-3', 5, 1, '2026-08-26 12:33:34', '2026-08-26 12:33:34'),
(6, 'Manual', 'manual', NULL, 'bi-book-half', 6, 1, '2026-08-26 12:33:34', '2026-08-26 12:33:34'),
(7, 'Guideline', 'guideline', NULL, 'bi-signpost-2', 7, 1, '2026-08-26 12:33:34', '2026-08-26 12:33:34'),
(8, 'Training Material', 'training-material', NULL, 'bi-journal-text', 8, 1, '2026-08-26 12:33:34', '2026-08-26 12:33:34'),
(9, 'Study', 'study', NULL, 'bi-file-earmark-pdf', 9, 1, '2026-08-26 12:33:34', '2026-08-26 12:33:34'),
(10, 'Assessment', 'assessment', NULL, 'bi-clipboard-check', 10, 1, '2026-08-26 12:33:34', '2026-08-26 12:33:34'),
(11, 'Evaluation', 'evaluation', NULL, 'bi-bar-chart', 11, 1, '2026-08-26 12:33:34', '2026-08-26 12:33:34'),
(12, 'Press Release', 'press-release', NULL, 'bi-megaphone', 12, 1, '2026-08-26 12:33:34', '2026-08-26 12:33:34'),
(13, 'Announcement', 'announcement', NULL, 'bi-loudspeaker', 13, 1, '2026-08-26 12:33:34', '2026-08-26 12:33:34'),
(14, 'Call for Applications', 'call-for-applications', NULL, 'bi-envelope-open', 14, 1, '2026-08-26 12:33:34', '2026-08-26 12:33:34'),
(15, 'Call for Proposals', 'call-for-proposals', NULL, 'bi-envelope-exclamation', 15, 1, '2026-08-26 12:33:34', '2026-08-26 12:33:34'),
(16, 'Procurement Notice', 'procurement-notice', NULL, 'bi-tag', 16, 1, '2026-08-26 12:33:34', '2026-08-26 12:33:34'),
(17, 'Newsletter', 'newsletter', NULL, 'bi-newspaper', 17, 1, '2026-08-26 12:33:34', '2026-08-26 12:33:34'),
(18, 'Brochure', 'brochure', NULL, 'bi-file-image', 18, 1, '2026-08-26 12:33:34', '2026-08-26 12:33:34'),
(19, 'Factsheet', 'factsheet', NULL, 'bi-file-text', 19, 1, '2026-08-26 12:33:34', '2026-08-26 12:33:34'),
(20, 'Event Document', 'event-document', NULL, 'bi-calendar-event', 20, 1, '2026-08-26 12:33:34', '2026-08-26 12:33:34'),
(21, 'Other', 'other', NULL, 'bi-file-earmark', 21, 1, '2026-08-26 12:33:34', '2026-08-26 12:33:34'),
(22, 'Program Brochure', 'program-brochure', NULL, 'bi-file-earmark-pdf', 0, 1, '2026-08-26 14:02:21', '2026-08-26 14:02:21');

-- ----------------------------------------------------------------------------
-- Table structure for table `publications`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `publications`;
CREATE TABLE IF NOT EXISTS `publications` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `short_description` text DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `publication_type_id` int(10) unsigned NOT NULL,
  `program_id` int(10) unsigned DEFAULT NULL,
  `program` varchar(100) DEFAULT NULL,
  `project` varchar(100) DEFAULT NULL,
  `author` varchar(255) DEFAULT NULL,
  `publication_date` date NOT NULL,
  `year` year(4) DEFAULT NULL,
  `language` varchar(5) NOT NULL DEFAULT 'en',
  `version` varchar(20) DEFAULT '1.0',
  `reference_number` varchar(100) DEFAULT NULL,
  `featured_image` varchar(500) DEFAULT NULL,
  `document_file` varchar(500) DEFAULT NULL,
  `document_name` varchar(255) DEFAULT NULL,
  `document_size` int(11) DEFAULT NULL,
  `document_mime_type` varchar(100) DEFAULT NULL,
  `status` enum('draft','published','scheduled','archived') DEFAULT 'draft',
  `visibility` enum('public','private','authenticated') DEFAULT 'public',
  `published_at` timestamp NULL DEFAULT NULL,
  `scheduled_at` timestamp NULL DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `download_count` int(11) DEFAULT 0,
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_description` text DEFAULT NULL,
  `seo_keywords` varchar(500) DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `og_image` varchar(500) DEFAULT NULL,
  `created_by` varchar(36) DEFAULT NULL,
  `updated_by` varchar(36) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_slug` (`slug`),
  KEY `idx_status` (`status`),
  KEY `idx_type` (`publication_type_id`),
  KEY `idx_published` (`published_at`),
  KEY `idx_featured` (`is_featured`),
  KEY `idx_visibility` (`visibility`),
  KEY `idx_year` (`year`),
  KEY `idx_program` (`program`),
  KEY `idx_created` (`created_at`),
  KEY `idx_author` (`author`),
  KEY `idx_pub_program_id` (`program_id`),
  CONSTRAINT `publications_ibfk_1` FOREIGN KEY (`publication_type_id`) REFERENCES `publication_types` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=108 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `publications` (6 rows)
INSERT INTO `publications` (`id`, `title`, `slug`, `short_description`, `description`, `publication_type_id`, `program_id`, `program`, `project`, `author`, `publication_date`, `year`, `language`, `version`, `reference_number`, `featured_image`, `document_file`, `document_name`, `document_size`, `document_mime_type`, `status`, `visibility`, `published_at`, `scheduled_at`, `is_featured`, `download_count`, `seo_title`, `seo_description`, `seo_keywords`, `og_title`, `og_description`, `og_image`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(101, 'Sports, Culture & Arts Official Program Brochure', 'sports-culture-arts-program-brochure', 'Official institutional overview brochure detailing VJN athletic academies, cultural troupes, and creative arts programs.', 'Comprehensive overview of Vision Jeunesse Nouvelle\'s Sports, Culture & Arts Program. Includes curriculum details, tournament achievements, IYIZIRE dance troupe, and community theatre initiatives.', 22, 1, 'Sports, Culture & Arts', NULL, 'Vision Jeunesse Nouvelle', '2024-01-15', 2024, 'en', 2024.1, 'VJN-BRO-SCA-01', 'assets/images/programs/sport/1O0A0322.JPG', 'assets/brochures/Sports_culture_arts.pdf', 'VJN_Sports_Culture_Arts_Brochure.pdf', 503243, 'application/pdf', 'published', 'public', '2026-08-26 14:02:22', NULL, 0, 6, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-08-26 14:02:22', '2026-08-27 08:41:14'),
(102, 'Education & TVET Official Program Brochure', 'education-program-brochure', 'Official institutional brochure covering the VJN Vocational Training Center (VTC), trades, certifications, and employer partnerships.', 'Detailed guide to the Education Program at Vision Jeunesse Nouvelle. Explores accredited TVET training in automotive mechanics, tailoring, welding, culinary arts, and ICT.', 22, 2, 'Education', NULL, 'Vision Jeunesse Nouvelle', '2024-01-15', 2024, 'en', 2024.1, 'VJN-BRO-EDU-02', 'assets/images/programs/education/hero-group-photo.jpg', 'assets/brochures/Education.pdf', 'VJN_Education_TVET_Brochure.pdf', 1058399, 'application/pdf', 'published', 'public', '2026-08-26 14:02:22', NULL, 0, 5, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-08-26 14:02:22', '2026-08-27 08:43:29'),
(103, 'Peace Building Official Program Brochure', 'peace-building-program-brochure', 'Official brochure detailing VJN youth peace clubs, conflict mediation, and community reconciliation methodology.', 'Overview of the Peace Building Program at Vision Jeunesse Nouvelle. Explains our community-based peace architecture, dialogue circles, and civic leadership training.', 22, 3, 'Peace Building', NULL, 'Vision Jeunesse Nouvelle', '2024-01-15', 2024, 'en', 2024.1, 'VJN-BRO-PB-03', 'assets/images/programs/peace/1O0A6653.JPG', 'assets/brochures/peacebuilding.pdf', 'VJN_Peace_Building_Brochure.pdf', 533471, 'application/pdf', 'published', 'public', '2026-08-26 14:02:22', NULL, 0, 4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-08-26 14:02:22', '2026-08-27 08:41:14'),
(104, 'Economic Empowerment Official Program Brochure', 'economic-empowerment-program-brochure', 'Official brochure covering VJN VSLA micro-finance, youth cooperative incubation, and flagship livelihoods projects.', 'Institutional overview of the Economic Empowerment Program. Highlights youth entrepreneurship development, Village Savings and Loan Associations, and projects like Youth for Youth, Co-live, Bahoneza, and ECOREF.', 22, 4, 'Economic Empowerment', NULL, 'Vision Jeunesse Nouvelle', '2024-01-15', 2024, 'en', 2024.1, 'VJN-BRO-EE-04', 'assets/images/programs/economic/Gh-xLWqWAAAmBDa.jpg', 'assets/brochures/economic_empowerment.pdf', 'VJN_Economic_Empowerment_Brochure.pdf', 670590, 'application/pdf', 'published', 'public', '2026-08-26 14:02:22', NULL, 0, 4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-08-26 14:02:22', '2026-08-27 08:41:14'),
(105, 'Health & Adolescent Wellness Official Program Brochure', 'health-program-brochure', 'Official overview brochure for VJN adolescent sexual reproductive health, teen mothers care package, and GBV prevention.', 'Official overview of the Health Program established in 2023 at Vision Jeunesse Nouvelle. Details clinical services, maternal care for teen mothers, GBV prevention, and peer health education.', 22, 5, 'Health', NULL, 'Vision Jeunesse Nouvelle', '2024-01-15', 2024, 'en', 2024.1, 'VJN-BRO-HLT-05', 'assets/images/programs/health/IMG_5140.JPG', 'assets/brochures/Health.pdf', 'VJN_Health_Program_Brochure.pdf', 535269, 'application/pdf', 'published', 'public', '2026-08-26 14:02:22', NULL, 0, 6, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-08-26 14:02:22', '2026-08-27 08:41:14'),
(107, 'annual report', 'annual-report', 'rtyu89i0o-p', 'rtyuiopiugi', 1, NULL, '', '', 'Administrator', '2026-08-29', 2060, 'en', 1.0, '', '', 'publications/new-Bookings-Report-2026-04-01-to-2026-12-31-1788025852.pdf', 'Bookings_Report_2026-04-01_to_2026-12-31.pdf', 52187, 'application/pdf', 'published', 'public', '2026-08-29 19:50:52', NULL, 0, 0, '', '', NULL, NULL, NULL, NULL, NULL, NULL, '2026-08-29 19:50:52', '2026-08-29 19:50:52');

-- ----------------------------------------------------------------------------
-- Table structure for table `roles`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `roles` (4 rows)
INSERT INTO `roles` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'super_admin', 'Full system access', '2026-08-22 23:52:55'),
(2, 'administrator', 'Manage website content, not system settings', '2026-08-22 23:52:55'),
(3, 'editor', 'Manage news, events, stories, gallery', '2026-08-22 23:52:55'),
(4, 'viewer', 'Read-only dashboard access', '2026-08-22 23:52:55');

-- ----------------------------------------------------------------------------
-- Table structure for table `seo_settings`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `seo_settings`;
CREATE TABLE IF NOT EXISTS `seo_settings` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `page_slug` varchar(255) NOT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `keywords` varchar(255) DEFAULT NULL,
  `canonical_url` varchar(255) DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` varchar(255) DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `robots` varchar(50) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `page_slug` (`page_slug`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `seo_settings` (15 rows)
INSERT INTO `seo_settings` (`id`, `page_slug`, `meta_title`, `meta_description`, `keywords`, `canonical_url`, `og_title`, `og_description`, `og_image`, `robots`, `updated_at`) VALUES
(1, 'contact', 'Contact Us - Vision Jeunesse Nouvelle', 'Get in touch with Vision Jeunesse Nouvelle for any question, partnership or feedback. We would love to hear from you.', NULL, NULL, NULL, NULL, NULL, 'index, follow', '2026-09-27 12:40:26'),
(2, 'about', 'About Vision Jeunesse Nouvelle - Youth NGO Rwanda', 'Learn about Vision Jeunesse Nouvelle (VJN), an official RGB-registered Rwandan youth NGO empowering youth since 2002.', NULL, NULL, NULL, NULL, NULL, 'index, follow', '2026-09-27 19:13:31'),
(3, 'programs', 'Our Programs - Vision Jeunesse Nouvelle | 5 Pillars of Youth Empowerment', 'Explore Vision Jeunesse Nouvelle\'s five core programs: Sports, Culture & Arts, Education & TVET, Peace Building, Economic Empowerment, and Youth Health in Rwanda.', NULL, NULL, NULL, NULL, NULL, 'index, follow', '2026-09-27 13:37:30'),
(4, 'publications', 'Publications & Resources - Vision Jeunesse Nouvelle', 'Reports, policies, strategic plans, guidelines and official documents from Vision Jeunesse Nouvelle — ready to view or download.', NULL, NULL, NULL, NULL, NULL, 'index, follow', '2026-09-27 13:37:30'),
(5, 'staff', 'Meet Our Team - Vision Jeunesse Nouvelle', 'Behind Vision Jeunesse Nouvelle is a team of committed people working alongside young people and communities.', NULL, NULL, NULL, NULL, NULL, 'index, follow', '2026-09-27 13:37:30'),
(6, 'partners', 'Our Partners & Donors - Vision Jeunesse Nouvelle', 'Discover the institutional partners, NGOs, and donors supporting Vision Jeunesse Nouvelle in Rwanda.', NULL, NULL, NULL, NULL, NULL, 'index, follow', '2026-09-27 13:37:30'),
(7, 'events', 'Events & Activities - Vision Jeunesse Nouvelle', 'Discover upcoming and past youth summits, vocational workshops, sports events, and community activities at Vision Jeunesse Nouvelle.', NULL, NULL, NULL, NULL, NULL, 'index, follow', '2026-09-27 13:37:30'),
(8, 'home', 'Vision Jeunesse Nouvelle - Empowering Youth for a Better Future in Rwanda', 'Empowering youth for a better future in Rwanda.', NULL, NULL, NULL, NULL, NULL, 'index, follow', '2026-09-27 14:29:21'),
(9, 'news', 'Newsroom & Youth Magazine | Vision Jeunesse Nouvelle', 'Explore the official Vision Jeunesse Nouvelle magazine: breaking news, youth success stories, community initiatives, and field reports from Rubavu, Rwanda.', NULL, NULL, NULL, NULL, NULL, 'index, follow', '2026-09-27 14:04:41'),
(10, 'gallery', 'Photo Gallery & Visual Stories | Vision Jeunesse Nouvelle', 'Explore moments and visual stories from Vision Jeunesse Nouvelle\'s transformative work empowering youth and communities across Rwanda.', NULL, NULL, NULL, NULL, NULL, 'index, follow', '2026-09-27 14:13:43'),
(11, 'donate', 'Make a Donation | Empower Rwandan Youth', 'Make a secure online donation via MTN Mobile Money, Airtel Money, PayPal, or Bank Transfer to support Vision Jeunesse Nouvelle youth programs in Rwanda.', NULL, NULL, NULL, NULL, NULL, 'index, follow', '2026-09-27 14:13:43'),
(12, 'our-test-custom-page', 'Vision Jeunesse Nouvelle | Empowering Young People in Rwanda', 'Vision Jeunesse Nouvelle empowers young Rwandans through sports, vocational training, arts & culture, peace building, and health initiatives.', NULL, NULL, 'Vision Jeunesse Nouvelle - Empowering Rwandan Youth', 'Transforming untapped potential into marketable vocational mastery, athletic excellence, and civic dialogue.', 'assets/images/og-image.png', 'index, follow', '2026-09-27 15:10:04'),
(13, 'draft-preview-test-page', 'Vision Jeunesse Nouvelle | Empowering Young People in Rwanda', 'Vision Jeunesse Nouvelle empowers young Rwandans through sports, vocational training, arts & culture, peace building, and health initiatives.', NULL, NULL, 'Vision Jeunesse Nouvelle - Empowering Rwandan Youth', 'Transforming untapped potential into marketable vocational mastery, athletic excellence, and civic dialogue.', 'assets/images/og-image.png', 'index, follow', '2026-09-27 15:33:26'),
(14, 'test-automated-page-1790528344', 'Vision Jeunesse Nouvelle | Empowering Young People in Rwanda', 'Vision Jeunesse Nouvelle empowers young Rwandans through sports, vocational training, arts & culture, peace building, and health initiatives.', NULL, NULL, 'Vision Jeunesse Nouvelle - Empowering Rwandan Youth', 'Transforming untapped potential into marketable vocational mastery, athletic excellence, and civic dialogue.', 'assets/images/og-image.png', 'index, follow', '2026-09-27 18:59:04'),
(15, 'test-automated-page-1790528344-copy', 'Vision Jeunesse Nouvelle | Empowering Young People in Rwanda', 'Vision Jeunesse Nouvelle empowers young Rwandans through sports, vocational training, arts & culture, peace building, and health initiatives.', NULL, NULL, 'Vision Jeunesse Nouvelle - Empowering Rwandan Youth', 'Transforming untapped potential into marketable vocational mastery, athletic excellence, and civic dialogue.', 'assets/images/og-image.png', 'index, follow', '2026-09-27 18:59:04');

-- ----------------------------------------------------------------------------
-- Table structure for table `settings`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `settings`;
CREATE TABLE IF NOT EXISTS `settings` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` longtext DEFAULT NULL,
  `setting_type` varchar(30) NOT NULL DEFAULT 'string',
  `setting_group` varchar(50) NOT NULL DEFAULT 'general',
  `is_public` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` varchar(36) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`),
  KEY `idx_group` (`setting_group`),
  KEY `idx_public` (`is_public`),
  KEY `idx_key` (`setting_key`)
) ENGINE=InnoDB AUTO_INCREMENT=149 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `settings` (148 rows)
INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `setting_group`, `is_public`, `created_at`, `updated_at`, `updated_by`) VALUES
(1, 'organization_name', 'Vision Jeunesse Nouvelle', 'string', 'general', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(2, 'organization_short_name', 'VJN', 'string', 'general', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(3, 'organization_tagline', 'Empowering Youth for a Better Future', 'string', 'general', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(4, 'organization_tagline_fr', 'Autonomiser les Jeunes pour un Avenir Meilleur', 'string', 'general', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(5, 'organization_description', 'Vision Jeunesse Nouvelle is a non-governmental organization in Rwanda empowering vulnerable youth through vocational training, sports, culture, peace building, and economic initiatives.', 'text', 'general', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(6, 'organization_description_fr', 'Vision Jeunesse Nouvelle est une organisation non gouvernementale au Rwanda qui autonomise les jeunes vulnérables grâce à la formation professionnelle, au sport, à la culture, à la consolidation de la paix et aux initiatives économiques.', 'text', 'general', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(7, 'organization_founded_year', 2002, 'string', 'general', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(8, 'site_url', 'http://localhost/vjn-php', 'url', 'general', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(9, 'timezone', 'Africa/Kigali', 'string', 'general', 0, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(10, 'default_language', 'en', 'string', 'general', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(11, 'date_format', 'M d, Y', 'string', 'general', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(12, 'time_format', 'H:i', 'string', 'general', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(13, 'primary_logo', 'assets/images/VJN_LOGO.jpg', 'string', 'branding', 1, '2026-08-28 12:07:03', '2026-08-28 16:35:14', 'admin-001'),
(14, 'light_logo', 'assets/images/logo-white.png', 'string', 'branding', 1, '2026-08-28 12:07:03', '2026-08-28 16:35:14', 'admin-001'),
(15, 'footer_logo', 'assets/images/logo-white.png', 'string', 'branding', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(16, 'favicon', 'assets/images/favicon.png', 'string', 'branding', 1, '2026-08-28 12:07:03', '2026-08-28 16:35:14', 'admin-001'),
(17, 'apple_touch_icon', 'assets/images/apple-touch-icon.png', 'string', 'branding', 1, '2026-08-28 12:07:03', '2026-08-28 16:35:14', 'admin-001'),
(18, 'default_og_image', 'assets/images/og-image.png', 'string', 'branding', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(19, 'default_placeholder_image', 'assets/images/placeholder.svg', 'string', 'branding', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(20, 'brand_primary_color', '#0d47a1', 'color', 'branding', 1, '2026-08-28 12:07:03', '2026-08-28 16:35:14', 'admin-001'),
(21, 'brand_secondary_color', '#00695c', 'color', 'branding', 1, '2026-08-28 12:07:03', '2026-08-28 16:35:14', 'admin-001'),
(22, 'brand_accent_color', '#24b611', 'color', 'branding', 1, '2026-08-28 12:07:03', '2026-08-28 16:35:14', 'admin-001'),
(23, 'brand_text_color', '#1e293b', 'color', 'branding', 1, '2026-08-28 12:07:03', '2026-08-28 16:35:14', 'admin-001'),
(24, 'brand_heading_color', '#0f172a', 'color', 'branding', 1, '2026-08-28 12:07:03', '2026-08-28 16:35:14', 'admin-001'),
(25, 'brand_bg_color', '#ffffff', 'color', 'branding', 1, '2026-08-28 12:07:03', '2026-08-28 16:35:14', 'admin-001'),
(26, 'font_heading', 'Poppins', 'string', 'branding', 1, '2026-08-28 12:07:03', '2026-08-28 16:35:14', 'admin-001'),
(27, 'font_body', 'Inter', 'string', 'branding', 1, '2026-08-28 12:07:03', '2026-08-28 16:35:14', 'admin-001'),
(28, 'contact_address', 'Gisenyi, Rubavu District, Western Province, Rwanda', 'string', 'contact', 1, '2026-08-28 12:07:03', '2026-08-28 16:36:14', 'admin-001'),
(29, 'contact_city', 'Gisenyi', 'string', 'contact', 1, '2026-08-28 12:07:03', '2026-08-28 16:36:14', 'admin-001'),
(30, 'contact_district', 'Rubavu', 'string', 'contact', 1, '2026-08-28 12:07:03', '2026-08-28 16:36:14', 'admin-001'),
(31, 'contact_province', 'Western Province', 'string', 'contact', 1, '2026-08-28 12:07:03', '2026-08-28 16:36:14', 'admin-001'),
(32, 'contact_country', 'Rwanda', 'string', 'contact', 1, '2026-08-28 12:07:03', '2026-08-28 16:36:14', 'admin-001'),
(33, 'contact_phone', '+250 784 847 218', 'string', 'contact', 1, '2026-08-28 12:07:03', '2026-08-28 16:36:14', 'admin-001'),
(34, 'contact_phone_secondary', '+250 788 123 456', 'string', 'contact', 1, '2026-08-28 12:07:03', '2026-08-28 16:36:14', 'admin-001'),
(35, 'contact_email', 'visionjeunesse2050@gmail.com', 'email', 'contact', 1, '2026-08-28 12:07:03', '2026-08-28 16:36:14', 'admin-001'),
(36, 'contact_email_general', 'visionjeunesse2050@gmail.com', 'email', 'contact', 1, '2026-08-28 12:07:03', '2026-08-28 16:36:14', 'admin-001'),
(37, 'contact_email_inquiries', '', 'email', 'contact', 1, '2026-08-28 12:07:03', '2026-08-28 16:36:14', 'admin-001'),
(38, 'contact_email_donations', 'donations@vjn.org', 'email', 'contact', 1, '2026-08-28 12:07:03', '2026-08-28 16:36:14', 'admin-001'),
(39, 'contact_map_url', 'https://maps.google.com/?q=Rubavu,Rwanda', 'url', 'contact', 1, '2026-08-28 12:07:03', '2026-08-28 16:36:14', 'admin-001'),
(40, 'contact_latitude', -1.6975, 'string', 'contact', 1, '2026-08-28 12:07:03', '2026-08-28 16:36:14', 'admin-001'),
(41, 'contact_longitude', 29.2564, 'string', 'contact', 1, '2026-08-28 12:07:03', '2026-08-28 16:36:14', 'admin-001'),
(42, 'social_facebook', 'https://facebook.com/visionjeunesse', 'url', 'social', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(43, 'social_twitter', 'https://x.com/visionjeunesse2', 'url', 'social', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(44, 'social_instagram', 'https://instagram.com/visionjeunesse2', 'url', 'social', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(45, 'social_youtube', 'https://youtube.com/@visionjeunesse', 'url', 'social', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(46, 'social_linkedin', 'https://linkedin.com/company/visionjeunesse', 'url', 'social', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(47, 'social_whatsapp', +250784847218, 'string', 'social', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(48, 'social_tiktok', '', 'url', 'social', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(49, 'social_telegram', '', 'url', 'social', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(50, 'seo_site_title', 'Vision Jeunesse Nouvelle | Empowering Young People in Rwanda', 'string', 'seo', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(51, 'seo_default_description', 'Vision Jeunesse Nouvelle empowers young Rwandans through sports, vocational training, arts & culture, peace building, and health initiatives.', 'text', 'seo', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(52, 'seo_default_keywords', 'youth empowerment, Rwanda, TVET, vocational training, sports, culture, peace building, Rubavu, Gisenyi', 'string', 'seo', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(53, 'seo_og_title', 'Vision Jeunesse Nouvelle - Empowering Rwandan Youth', 'string', 'seo', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(54, 'seo_og_description', 'Transforming untapped potential into marketable vocational mastery, athletic excellence, and civic dialogue.', 'text', 'seo', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(55, 'seo_og_image', 'assets/images/og-image.png', 'string', 'seo', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(56, 'seo_canonical_base_url', '', 'url', 'seo', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(57, 'seo_robots', 'index, follow', 'string', 'seo', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(58, 'analytics_google_id', '', 'string', 'seo', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(59, 'analytics_gtm_id', '', 'string', 'seo', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(60, 'search_console_google_verification', '', 'string', 'seo', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(61, 'search_console_bing_verification', '', 'string', 'seo', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(62, 'homepage_hero_enabled', 1, 'boolean', 'homepage', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(63, 'homepage_stats_enabled', 1, 'boolean', 'homepage', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(64, 'homepage_partners_enabled', 1, 'boolean', 'homepage', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(65, 'homepage_events_enabled', 1, 'boolean', 'homepage', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(66, 'homepage_news_enabled', 1, 'boolean', 'homepage', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(67, 'homepage_programs_count', 5, 'integer', 'homepage', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(68, 'homepage_news_count', 3, 'integer', 'homepage', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(69, 'homepage_events_count', 3, 'integer', 'homepage', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(70, 'homepage_staff_count', 6, 'integer', 'homepage', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(71, 'homepage_partners_count', 10, 'integer', 'homepage', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(72, 'hero_autoplay', 1, 'boolean', 'homepage', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(73, 'hero_slide_duration', 6000, 'integer', 'homepage', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(74, 'hero_show_navigation', 1, 'boolean', 'homepage', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(75, 'hero_show_progress', 1, 'boolean', 'homepage', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(76, 'hero_show_cta', 1, 'boolean', 'homepage', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(77, 'hero_animation_style', 'fade', 'string', 'homepage', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(78, 'nav_sticky', 1, 'boolean', 'navigation', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(79, 'nav_show_donate_btn', 1, 'boolean', 'navigation', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(80, 'nav_show_language_switcher', 1, 'boolean', 'navigation', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(81, 'footer_tagline', 'Empowering young Rwandans through sport, education, peace building, enterprise and health.', 'text', 'footer', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(82, 'footer_tagline_fr', 'Autonomiser les jeunes rwandais par le sport, l’éducation, la paix, l’entrepreneuriat et la santé.', 'text', 'footer', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(83, 'footer_since_text', 'Serving Rwandan youth since 2002', 'string', 'footer', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(84, 'footer_since_text_fr', 'Au service de la jeunesse depuis 2002', 'string', 'footer', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(85, 'footer_copyright_template', '© {year} Vision Jeunesse Nouvelle. All rights reserved.', 'string', 'footer', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(86, 'footer_copyright_template_fr', '© {year} Vision Jeunesse Nouvelle. Tous droits réservés.', 'string', 'footer', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(87, 'footer_show_programs', 1, 'boolean', 'footer', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(88, 'footer_show_quick_links', 1, 'boolean', 'footer', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(89, 'footer_show_contact', 1, 'boolean', 'footer', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(90, 'footer_show_social', 1, 'boolean', 'footer', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(91, 'footer_show_back_to_top', 1, 'boolean', 'footer', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(92, 'news_per_page', 9, 'integer', 'content', 1, '2026-08-28 12:07:03', '2026-08-28 16:38:47', 'admin-001'),
(93, 'news_show_author', 1, 'boolean', 'content', 1, '2026-08-28 12:07:03', '2026-08-28 16:38:47', 'admin-001'),
(94, 'news_show_date', 0, 'boolean', 'content', 1, '2026-08-28 12:07:03', '2026-08-28 16:38:47', 'admin-001'),
(95, 'news_show_reading_time', 1, 'boolean', 'content', 1, '2026-08-28 12:07:03', '2026-08-28 16:38:47', 'admin-001'),
(96, 'news_show_related', 1, 'boolean', 'content', 1, '2026-08-28 12:07:03', '2026-08-28 16:38:47', 'admin-001'),
(97, 'news_show_social_share', 1, 'boolean', 'content', 1, '2026-08-28 12:07:03', '2026-08-28 16:38:47', 'admin-001'),
(98, 'news_enable_comments', 0, 'boolean', 'content', 1, '2026-08-28 12:07:03', '2026-08-28 16:38:47', 'admin-001'),
(99, 'publications_per_page', 12, 'integer', 'content', 1, '2026-08-28 12:07:03', '2026-08-28 16:38:47', 'admin-001'),
(100, 'publications_show_downloads', 1, 'boolean', 'content', 1, '2026-08-28 12:07:03', '2026-08-28 16:38:47', 'admin-001');
INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `setting_group`, `is_public`, `created_at`, `updated_at`, `updated_by`) VALUES
(101, 'publications_show_filesize', 0, 'boolean', 'content', 1, '2026-08-28 12:07:03', '2026-08-28 16:38:47', 'admin-001'),
(102, 'publications_show_type_filter', 1, 'boolean', 'content', 1, '2026-08-28 12:07:03', '2026-08-28 16:38:47', 'admin-001'),
(103, 'programs_per_page', 10, 'integer', 'content', 1, '2026-08-28 12:07:03', '2026-08-28 16:38:47', 'admin-001'),
(104, 'programs_show_brochure_cta', 1, 'boolean', 'content', 1, '2026-08-28 12:07:03', '2026-08-28 16:38:47', 'admin-001'),
(105, 'programs_show_areas', 1, 'boolean', 'content', 1, '2026-08-28 12:07:03', '2026-08-28 16:38:47', 'admin-001'),
(106, 'staff_per_page', 12, 'integer', 'content', 1, '2026-08-28 12:07:03', '2026-08-28 16:38:47', 'admin-001'),
(107, 'staff_show_departments', 1, 'boolean', 'content', 1, '2026-08-28 12:07:03', '2026-08-28 16:38:47', 'admin-001'),
(108, 'staff_show_positions', 0, 'boolean', 'content', 1, '2026-08-28 12:07:03', '2026-08-28 16:38:47', 'admin-001'),
(109, 'staff_show_leadership', 1, 'boolean', 'content', 1, '2026-08-28 12:07:03', '2026-08-28 16:38:47', 'admin-001'),
(110, 'donations_momo_code', '*182*8*1*123456# (Code: 123456)', 'string', 'content', 1, '2026-08-28 12:07:03', '2026-08-28 16:38:47', 'admin-001'),
(111, 'donations_airtel_code', '*182*8*1*654321# (Code: 654321)', 'string', 'content', 1, '2026-08-28 12:07:03', '2026-08-28 16:38:47', 'admin-001'),
(112, 'donations_paypal_email', 'donations@vjn.org.rw', 'email', 'content', 1, '2026-08-28 12:07:03', '2026-08-28 16:38:47', 'admin-001'),
(113, 'donations_bank_details', 'Bank of Kigali: 000123-456789-01 (Vision Jeunesse Nouvelle)', 'string', 'content', 1, '2026-08-28 12:07:03', '2026-08-28 16:38:47', 'admin-001'),
(114, 'media_max_image_size_mb', 5, 'integer', 'media', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(115, 'media_max_document_size_mb', 20, 'integer', 'media', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(116, 'media_allowed_image_types', 'jpg,jpeg,png,webp,gif', 'string', 'media', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(117, 'media_allowed_doc_types', 'pdf,doc,docx,xls,xlsx', 'string', 'media', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(118, 'media_image_quality', 85, 'integer', 'media', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(119, 'media_generate_webp', 1, 'boolean', 'media', 1, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(120, 'mail_from_name', 'Vision Jeunesse Nouvelle', 'string', 'email', 0, '2026-08-28 12:07:03', '2026-08-28 16:37:55', 'admin-001'),
(121, 'mail_from_email', 'noreply@vjn.org.rw', 'email', 'email', 0, '2026-08-28 12:07:03', '2026-08-28 16:37:55', 'admin-001'),
(122, 'mail_reply_to', 'info@vjn.org.rw', 'email', 'email', 0, '2026-08-28 12:07:03', '2026-08-28 16:37:55', 'admin-001'),
(123, 'smtp_host', 'localhost', 'string', 'email', 0, '2026-08-28 12:07:03', '2026-08-28 16:37:55', 'admin-001'),
(124, 'smtp_port', 587, 'integer', 'email', 0, '2026-08-28 12:07:03', '2026-08-28 16:37:55', 'admin-001'),
(125, 'smtp_encryption', 'tls', 'string', 'email', 0, '2026-08-28 12:07:03', '2026-08-28 16:37:55', 'admin-001'),
(126, 'smtp_username', '', 'string', 'email', 0, '2026-08-28 12:07:03', '2026-08-28 16:37:55', 'admin-001'),
(127, 'smtp_password', '', 'string', 'email', 0, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(128, 'contact_form_recipient', 'contact@vjn.org.rw', 'email', 'email', 0, '2026-08-28 12:07:03', '2026-08-28 16:37:55', 'admin-001'),
(129, 'contact_form_auto_reply', 1, 'boolean', 'email', 0, '2026-08-28 12:07:03', '2026-08-28 16:37:55', 'admin-001'),
(130, 'contact_form_auto_reply_subject', 'Thank you for contacting Vision Jeunesse Nouvelle', 'string', 'email', 0, '2026-08-28 12:07:03', '2026-08-28 16:37:55', 'admin-001'),
(131, 'contact_form_success_message', '', 'text', 'email', 1, '2026-08-28 12:07:03', '2026-08-28 16:37:55', 'admin-001'),
(132, 'session_lifetime_minutes', 120, 'integer', 'security', 0, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(133, 'login_max_attempts', 5, 'integer', 'security', 0, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(134, 'login_lockout_minutes', 15, 'integer', 'security', 0, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(135, 'password_min_length', 8, 'integer', 'security', 0, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(136, 'password_require_special', 0, 'boolean', 'security', 0, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(137, 'security_csrf_enabled', 1, 'boolean', 'security', 0, '2026-08-28 12:07:03', '2026-08-28 12:07:03', NULL),
(138, 'maintenance_mode', 0, 'boolean', 'maintenance', 1, '2026-08-28 12:07:03', '2026-08-28 20:23:29', 'admin-001'),
(139, 'maintenance_title', 'Website Under Maintenance', 'string', 'maintenance', 1, '2026-08-28 12:07:03', '2026-08-28 20:23:29', 'admin-001'),
(140, 'maintenance_title_fr', 'Site Web en Maintenance', 'string', 'maintenance', 1, '2026-08-28 12:07:03', '2026-08-28 20:23:29', 'admin-001'),
(141, 'maintenance_message', 'Vision Jeunesse Nouvelle is currently undergoing scheduled system maintenance to serve you better. We will be back online shortly.', 'text', 'maintenance', 1, '2026-08-28 12:07:03', '2026-08-28 20:23:29', 'admin-001'),
(142, 'maintenance_message_fr', 'Vision Jeunesse Nouvelle effectue actuellement une maintenance système programmée pour mieux vous servir. Nous serons de retour très bientôt.', 'text', 'maintenance', 1, '2026-08-28 12:07:03', '2026-08-28 20:23:29', 'admin-001'),
(143, 'maintenance_estimated_return', '', 'string', 'maintenance', 1, '2026-08-28 12:07:03', '2026-08-28 20:23:29', 'admin-001'),
(144, 'social_x_url', 'https://x.com/visionjeunesse2', 'string', 'social', 1, '2026-08-28 14:46:33', '2026-08-28 15:18:19', 'admin-001'),
(145, 'social_x_handle', 'visionjeunesse2', 'string', 'social', 1, '2026-08-28 14:46:33', '2026-08-28 15:18:19', 'admin-001'),
(146, 'x_fetch_count', 20, 'string', 'social', 0, '2026-08-28 14:46:33', '2026-08-28 15:18:19', 'admin-001'),
(147, 'x_sync_interval', 60, 'string', 'social', 0, '2026-08-28 14:46:33', '2026-08-28 15:18:19', 'admin-001'),
(148, 'x_bearer_token', '1775939069567975425visionjeune', 'string', 'social', 0, '2026-08-28 14:46:33', '2026-08-28 15:18:19', 'admin-001');

-- ----------------------------------------------------------------------------
-- Table structure for table `site_settings`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `site_settings`;
CREATE TABLE IF NOT EXISTS `site_settings` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(255) NOT NULL,
  `setting_value` longtext DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `site_settings` (10 rows)
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `type`, `updated_at`) VALUES
(1, 'site_name', 'Vision Jeunesse Nouvelle', 'string', '2026-08-22 23:52:55'),
(2, 'site_tagline', 'Empowering Youth for a Better Future', 'string', '2026-08-22 23:52:55'),
(3, 'organization_email', 'contact@visionjeunessenouvelle.org.rw', 'string', '2026-08-22 23:52:55'),
(4, 'organization_phone', '+250 XXX XXX XXX', 'string', '2026-08-22 23:52:55'),
(5, 'organization_location', 'Rubavu District, Western Province, Rwanda', 'string', '2026-08-22 23:52:55'),
(6, 'organization_founded', 2002, 'string', '2026-08-22 23:52:55'),
(7, 'google_analytics_id', '', 'string', '2026-08-22 23:52:55'),
(8, 'items_per_page', 20, 'integer', '2026-08-22 23:52:55'),
(9, 'enable_comments', 0, 'boolean', '2026-08-22 23:52:55'),
(10, 'maintenance_mode', 0, 'boolean', '2026-08-22 23:52:55');

-- ----------------------------------------------------------------------------
-- Table structure for table `social_links`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `social_links`;
CREATE TABLE IF NOT EXISTS `social_links` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `platform` varchar(50) NOT NULL,
  `url` varchar(255) DEFAULT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `platform` (`platform`),
  KEY `idx_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `social_links` (8 rows)
INSERT INTO `social_links` (`id`, `platform`, `url`, `icon`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Facebook', 'https://facebook.com/visionjeunesse', 'bi-facebook', 0, 1, '2026-08-22 23:52:55', '2026-08-28 15:18:19'),
(2, 'Instagram', 'https://instagram.com/visionjeunesse2', 'bi-instagram', 0, 1, '2026-08-22 23:52:55', '2026-08-28 15:18:19'),
(3, 'Twitter', 'https://twitter.com/visionjeunesse2', 'bi-twitter', 0, 1, '2026-08-22 23:52:55', '2026-08-28 15:18:19'),
(4, 'YouTube', 'https://youtube.com/@visionjeunesse', 'bi-youtube', 0, 1, '2026-08-22 23:52:55', '2026-08-28 15:18:19'),
(5, 'LinkedIn', 'https://linkedin.com/company/visionjeunesse', 'bi-linkedin', 0, 1, '2026-08-22 23:52:55', '2026-08-28 15:18:19'),
(6, 'WhatsApp', 'https://wa.me/250784847218', 'bi-whatsapp', 5, 1, '2026-08-28 12:07:13', '2026-08-28 15:18:19'),
(7, 'TikTok', 'https://tiktok.com/@visionjeunesse', 'bi-tiktok', 6, 0, '2026-08-28 12:07:13', '2026-08-28 15:18:19'),
(8, 'Telegram', 'https://t.me/visionjeunesse', 'bi-telegram', 7, 0, '2026-08-28 12:07:13', '2026-08-28 15:18:19');

-- ----------------------------------------------------------------------------
-- Table structure for table `staff`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `staff`;
CREATE TABLE IF NOT EXISTS `staff` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `position` varchar(255) NOT NULL,
  `position_id` int(10) unsigned DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `department_id` int(10) unsigned DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `show_phone_publicly` tinyint(1) NOT NULL DEFAULT 0,
  `linkedin_url` varchar(500) DEFAULT NULL,
  `website_url` varchar(500) DEFAULT NULL,
  `employment_status` enum('full_time','part_time','contract','intern','volunteer','former') NOT NULL DEFAULT 'full_time',
  `photo` varchar(500) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `short_bio` varchar(300) DEFAULT NULL,
  `biography` longtext DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_senior_management` tinyint(1) DEFAULT 0,
  `is_leadership` tinyint(1) NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_public` tinyint(1) NOT NULL DEFAULT 1,
  `status` enum('active','inactive','on_leave','former','archived') NOT NULL DEFAULT 'active',
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_description` varchar(500) DEFAULT NULL,
  `og_image` varchar(500) DEFAULT NULL,
  `created_by` varchar(36) DEFAULT NULL,
  `updated_by` varchar(36) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_department` (`department`),
  KEY `idx_is_active` (`is_active`),
  KEY `idx_position_id` (`position_id`),
  KEY `idx_department_id` (`department_id`),
  KEY `idx_status_new` (`status`),
  CONSTRAINT `fk_staff_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_staff_position` FOREIGN KEY (`position_id`) REFERENCES `staff_positions` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `staff` (52 rows)
INSERT INTO `staff` (`id`, `name`, `first_name`, `middle_name`, `last_name`, `full_name`, `slug`, `position`, `position_id`, `department`, `department_id`, `email`, `phone`, `show_phone_publicly`, `linkedin_url`, `website_url`, `employment_status`, `photo`, `bio`, `short_bio`, `biography`, `display_order`, `is_senior_management`, `is_leadership`, `is_featured`, `is_public`, `status`, `seo_title`, `seo_description`, `og_image`, `created_by`, `updated_by`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Patrick NTAWUSENYURWE', NULL, NULL, NULL, 'Patrick NTAWUSENYURWE', 'patrick-ntawusenyurwe', 'Studio Producer', 30, 'Lamennais Ltd', 8, 'p.ntawusenyurwe@visionjeunessenouvelle.org.rw', '0782040506', 0, NULL, NULL, 'full_time', 'NTAWUSENYURWE Patrick.jpg', NULL, NULL, NULL, 0, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(2, 'IRADUKUNDA  Diane', NULL, NULL, NULL, 'IRADUKUNDA  Diane', 'iradukunda-diane', 'Nurse', 21, 'Health', 7, 'd.iradukunda@visionjeunessenouvelle.org.rw', '0781911131', 0, NULL, NULL, 'full_time', 'Diane IRADUKUNDA.png', NULL, NULL, NULL, 10, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(3, 'Gisele ISHIMWE', NULL, NULL, NULL, 'Gisele ISHIMWE', 'gisele-ishimwe', 'Receptionist at VJN HQ and FI', 25, 'Education', 4, 'g.ishimwe@visionjeunessenouvelle.org.rw', '0791861007', 0, NULL, NULL, 'full_time', 'ISHIMWE Gisele.jpeg', NULL, NULL, NULL, 20, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(4, 'Jean de Dieu HAGENIMANA', NULL, NULL, NULL, 'Jean de Dieu HAGENIMANA', 'jean-de-dieu-hagenimana', 'Accountant', 1, 'Finance and Administration Assistant', 5, 'd.hagenimana@visionjeunessenouvelle.org.rw', 786924457, 0, NULL, NULL, 'full_time', 'Br._HAGENIMANA_Jean_De_Dieu.png', NULL, NULL, NULL, 30, 1, 1, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(5, 'Br. Callixte HABIYAREMYE', NULL, NULL, NULL, 'Br. Callixte HABIYAREMYE', 'br-callixte-habiyaremye', 'Managing Director of Lamennais Ltd', 19, 'Lamennais Ltd', 8, 'c.habiyaremye@visionjeunessenouvelle.org.rw', '0790378308', 0, NULL, NULL, 'full_time', 'HABIYAREMYE_Callixte.png', NULL, NULL, NULL, 40, 1, 1, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 11:32:31'),
(6, 'Patrick DUSABIMANA', NULL, NULL, NULL, 'Patrick DUSABIMANA', 'patrick-dusabimana', 'Technical director of VJN FC', 36, 'Sport culture and arts', 10, 'p.dusabimana@visionjeunessenouvelle.org.rw', 788532800, 0, NULL, NULL, 'full_time', 'dusabimana patrick.JPG', NULL, NULL, NULL, 50, 1, 1, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 11:32:31'),
(7, 'Amiel MANIRAKIZA', NULL, NULL, NULL, 'Amiel MANIRAKIZA', 'amiel-manirakiza', 'Assistant Librarian and FI', 3, 'Education', 4, 'a.manirakiza@visionjeunessenouvelle.org.rw', 798905285, 0, NULL, NULL, 'full_time', 'MANIRAKIZA_Amiel.png', NULL, NULL, NULL, 60, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(8, 'Vedaste NIYITEGEKA', NULL, NULL, NULL, 'Vedaste NIYITEGEKA', 'vedaste-niyitegeka', 'Receptionist at VTC and FI', 26, 'Education', 4, 'v.niyitegeka@visionjeunessenouvelle.org.rw', 790801938, 0, NULL, NULL, 'full_time', 'NIYITEGEKA_Vedaste.png', NULL, NULL, NULL, 70, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(9, 'Marie Odile NIYIGENA', NULL, NULL, NULL, 'Marie Odile NIYIGENA', 'marie-odile-niyigena', 'In charge of art and FI', 15, 'Education', 4, 'o.niyigena@visionjeunessenouvelle.org.rw', 787344573, 0, NULL, NULL, 'full_time', 'NIYIGENA Marie Odile.jpg', NULL, NULL, NULL, 80, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(10, 'Jean Baptiste NKUBITO', NULL, NULL, NULL, 'Jean Baptiste NKUBITO', 'jean-baptiste-nkubito', 'Teacher of Children with disabilities', 35, 'Education', 4, 'j.nkubito@visionjeunessenouvelle.org.rw', 785129479, 0, NULL, NULL, 'full_time', 'NKUBITO JEAN BAPTSITE.jpg', NULL, NULL, NULL, 90, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(11, 'Delphine VUGUZIGA', NULL, NULL, NULL, 'Delphine VUGUZIGA', 'delphine-vuguziga', 'Cleaner', 5, 'General service', 6, 'info15@visionjeunessenouvelle.com', 781356044, 0, NULL, NULL, 'full_time', 'Delphine VUGUZIGA.png', NULL, NULL, NULL, 100, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(12, 'Kezia UWIZURU', NULL, NULL, NULL, 'Kezia UWIZURU', 'kezia-uwizuru', 'Teacher in tailoring', 33, 'Education', 4, 'k.uwizuru@visionjeunessenouvelle.org.rw', 789906517, 0, NULL, NULL, 'full_time', NULL, NULL, NULL, NULL, 110, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(13, 'Christine UWIZERIMANA', NULL, NULL, NULL, 'Christine UWIZERIMANA', 'christine-uwizerimana', 'Teacher in tailoring', 33, 'Education', 4, 'c.uwizerimana@visionjeunessenouvelle.org.rw', 785303237, 0, NULL, NULL, 'full_time', NULL, NULL, NULL, NULL, 120, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(14, 'Abdoulah UWIMANA', NULL, NULL, NULL, 'Abdoulah UWIMANA', 'abdoulah-uwimana', 'Facilitator Intern', 10, 'Education', 4, 'a.uwimana@visionjeunessenouvelle.org.rw', '0783655514', 0, NULL, NULL, 'full_time', 'UWIMANA_Abdoulah.png', NULL, NULL, '', 130, 0, 0, 0, 1, 'former', NULL, NULL, NULL, NULL, 'admin-001', 1, '2026-08-25 20:21:56', '2026-08-28 11:51:14'),
(15, 'Marie UWANKANA', NULL, NULL, NULL, 'Marie UWANKANA', 'marie-uwankana', 'Accountant', 1, 'Finance and Administration Assistant', 5, 'm.uwankana@visionjeunessenouvelle.org.rw', 785003420, 0, NULL, NULL, 'full_time', 'UWANKANA Marie.JPG', NULL, NULL, NULL, 140, 1, 1, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(16, 'Redempta UMUTONI', NULL, NULL, NULL, 'Redempta UMUTONI', 'redempta-umutoni', 'Marketing Officer', 20, 'Peace building', 9, 'r.umutoni@visionjeunessenouvelle.org.rw', 781716169, 0, NULL, NULL, 'full_time', 'UMUTONI Redempta.png', NULL, NULL, NULL, 150, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(17, 'Divine UMURERWA', NULL, NULL, NULL, 'Divine UMURERWA', 'divine-umurerwa', 'YDTO', 37, 'Economic Empowerment', 3, 'd.umurerwa@visionjeunessenouvelle.org.rw', 785730257, 0, NULL, NULL, 'full_time', 'UMURERWA Divine.JPG', NULL, NULL, NULL, 160, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(18, 'Venuste SEGIKWIYE', NULL, NULL, NULL, 'Venuste SEGIKWIYE', 'venuste-segikwiye', 'Local Peace Advisor', 16, 'Peace building', 9, 'v.segikwiye@visionjeunessenouvelle.org.rw', 783362661, 0, NULL, NULL, 'full_time', 'SEGIKWIYE Venuste.JPG', NULL, NULL, NULL, 170, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(19, 'Ally Mustapha RWANGO', NULL, NULL, NULL, 'Ally Mustapha RWANGO', 'ally-mustapha-rwango', 'Field Officer and Driver', 12, 'Economic Empowerment', 3, 'a.mustapha@visionjeunessenouvelle.org.rw', 788545870, 0, NULL, NULL, 'full_time', 'RWANGO Ally Mustapha.JPG', NULL, NULL, NULL, 180, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(20, 'Jean Damasc?ne RURIHOSE', NULL, NULL, NULL, 'Jean Damasc?ne RURIHOSE', 'jean-damascne-rurihose', 'Cleaner', 5, 'General service', 6, 'jd.rurihose@visionjeunessenouvelle.com', 784869398, 0, NULL, NULL, 'full_time', 'RURIHOSE Jean Damascène.JPG', NULL, NULL, NULL, 190, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(21, 'Vital RINGUYENEZA', NULL, NULL, NULL, 'Vital RINGUYENEZA', 'vital-ringuyeneza', 'Managing Director', 18, 'Administration', 1, 'vitalri@yahoo.fr', 785403435, 0, NULL, NULL, 'full_time', 'vital.png', NULL, NULL, NULL, 200, 1, 1, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 11:32:31'),
(22, 'Lionel NZITUKUZE', NULL, NULL, NULL, 'Lionel NZITUKUZE', 'lionel-nzitukuze', 'Project Officer', 23, 'Health', 7, 'n.lionel@visionjeunessenouvelle.org.rw', 783170531, 0, NULL, NULL, 'full_time', 'lionel.png', NULL, NULL, NULL, 210, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(23, 'Frodouard NZAMURAMBAHO', NULL, NULL, NULL, 'Frodouard NZAMURAMBAHO', 'frodouard-nzamurambaho', 'Driver', 8, 'Finance and Administration Assistant', 5, 'f.nzamurambaho@visionjeunessenouvelle.org.rw', 783043072, 0, NULL, NULL, 'full_time', NULL, NULL, NULL, NULL, 220, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(24, 'Viviane NYIRASHYEREZO', NULL, NULL, NULL, 'Viviane NYIRASHYEREZO', 'viviane-nyirashyerezo', 'Store Keeperer', 29, 'General service', 6, 'v.nyirashyerezo@visionjeunessenouvelle.org.rw', 786774424, 0, NULL, NULL, 'full_time', 'NYIRASHYEREZO Viviane.jpg', NULL, NULL, NULL, 230, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(25, 'Vicentie NYIRANTEZIRIZAZA', NULL, NULL, NULL, 'Vicentie NYIRANTEZIRIZAZA', 'vicentie-nyirantezirizaza', 'Cleaner', 5, 'General service', 6, 'v.nyirantezirizaza@visionjeunessenouvelle.com', 781789783, 0, NULL, NULL, 'full_time', 'Vicentia NYIRANTEZIRIZAZA.jpg', NULL, NULL, NULL, 240, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(26, 'Clemence NYIRAMANA', NULL, NULL, NULL, 'Clemence NYIRAMANA', 'clemence-nyiramana', 'Field Officer', 11, 'Peace building', 9, 'c.nyiramana@visionjeunessenouvelle.org.rw', 788936883, 0, NULL, NULL, 'full_time', 'NYIRAMANA Clemence.jpg', NULL, NULL, NULL, 250, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(27, 'Celestin NSHIMIYIMANA', NULL, NULL, NULL, 'Celestin NSHIMIYIMANA', 'celestin-nshimiyimana', 'Teacher in Automobile', 31, 'Education', 4, 'c.nshimiyimana@visionjeunessenouvelle.org.rw', 785531756, 0, NULL, NULL, 'full_time', NULL, NULL, NULL, NULL, 260, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(28, 'Oscar NSHIMIYIMANA', NULL, NULL, NULL, 'Oscar NSHIMIYIMANA', 'oscar-nshimiyimana', 'Field Officer', 11, 'Sport culture and arts', 10, 'o.nshimiyimana@visionjeunessenouvelle.org.rw', 785233878, 0, NULL, NULL, 'full_time', 'oscar.jpg', NULL, NULL, NULL, 270, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(29, 'Quatremoteurs Faustin NSENGIYAREMYE', NULL, NULL, NULL, 'Quatremoteurs Faustin NSENGIYAREMYE', 'quatremoteurs-faustin-nsengiyaremye', 'Field Officer', 11, 'Education', 4, 'q.nsengiyaremye@visionjeunessenouvelle.org.rw', 789130099, 0, NULL, NULL, 'full_time', 'Faustin-QuatreMoteurs.png', NULL, NULL, NULL, 280, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(30, 'Philimin NSANZUBUHORO', NULL, NULL, NULL, 'Philimin NSANZUBUHORO', 'philimin-nsanzubuhoro', 'Field Officer', 11, 'Sport culture and arts', 10, 'p.nsanzubuhoro@visionjeunessenouvelle.org.rw', 788875852, 0, NULL, NULL, 'full_time', 'philmin.jpg', NULL, NULL, NULL, 290, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(31, 'Patrick NKUSI', NULL, NULL, NULL, 'Patrick NKUSI', 'patrick-nkusi', 'Local Peace Advisor', 16, 'Peace building', 9, 'p.nkusi@visionjeunessenouvelle.org.rw', 788602862, 0, NULL, NULL, 'full_time', 'patrick-nkusi.png', NULL, NULL, NULL, 300, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(32, 'Jean Bosco NIYITEGEKA MBONYURUGO', NULL, NULL, NULL, 'Jean Bosco NIYITEGEKA MBONYURUGO', 'jean-bosco-niyitegeka-mbonyurugo', 'admin', 2, 'Communication and Visibility Officer', 2, 'b.niyitegeka@visionjeunessenouvelle.org.rw', '0785726750', 0, NULL, NULL, 'full_time', 'NIYITEGEKA Mbonyurugo Jean Bosco.jpg', NULL, NULL, NULL, 310, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 11:32:31'),
(33, 'Vanessa NISINGIZWE RUGWIRO', NULL, NULL, NULL, 'Vanessa NISINGIZWE RUGWIRO', 'vanessa-nisingizwe-rugwiro', 'Human Resources Officer and Logistician', 14, 'Administration', 1, 'v.rugwiro@visionjeunessenouvelle.org.rw', 787721636, 0, NULL, NULL, 'full_time', 'NISINGIZWE RUGWIRO VANESSA.png', NULL, NULL, NULL, 320, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(34, 'Mo?se NDAKENGERWA', NULL, NULL, NULL, 'Mo?se NDAKENGERWA', 'mose-ndakengerwa', 'Project Coordinator', 22, 'Peace building', 9, 'm.ndakengerwa@visionjeunessenouvelle.org.rw', 788511989, 0, NULL, NULL, 'full_time', 'moise.png', NULL, NULL, NULL, 330, 1, 1, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(35, 'Patrick NDACYAYISENGA', NULL, NULL, NULL, 'Patrick NDACYAYISENGA', 'patrick-ndacyayisenga', 'Teacher in welding', 34, 'Education', 4, 'p.ndacyayisenga@visionjeunessenouvelle.org.rw', 789264478, 0, NULL, NULL, 'full_time', NULL, NULL, NULL, NULL, 340, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(36, 'Abdulkalim MVUNABANDI', NULL, NULL, NULL, 'Abdulkalim MVUNABANDI', 'abdulkalim-mvunabandi', 'Assistant Technician', 4, 'Sport culture and arts', 10, 'a.mvunabandi@visionjeunessenouvelle.org.rw', 785084310, 0, NULL, NULL, 'full_time', 'MVUNABANDI_Abdulkalim.png', NULL, NULL, NULL, 350, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(37, 'Mediatrice MUKAREMEZO', NULL, NULL, NULL, 'Mediatrice MUKAREMEZO', 'mediatrice-mukaremezo', 'District Coordinator', 7, 'Administration', 1, 'm.mukaremezo@visionjeunessenouvelle.org.rw', 788892826, 0, NULL, NULL, 'full_time', 'MUKAREMEZO_Mediatrice.png', NULL, NULL, NULL, 360, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(38, 'Deborah MUHIRE', NULL, NULL, NULL, 'Deborah MUHIRE', 'deborah-muhire', 'Teacher in beauty and Hair dressing', 32, 'Education', 4, 'd.muhire@visionjeunessenouvelle.org.rw', 787960496, 0, NULL, NULL, 'full_time', 'MUHIRE deborah.png', NULL, NULL, NULL, 370, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(39, 'Marie MUHAWENIMANA', NULL, NULL, NULL, 'Marie MUHAWENIMANA', 'marie-muhawenimana', 'Cleaner', 5, 'General service', 6, 'info4@visionjeunessenouvelle.com', 785604842, 0, NULL, NULL, 'full_time', 'MUHAWENIMANA Marie.jpg', NULL, NULL, NULL, 380, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(40, 'Ismael MPAWENIMANA', NULL, NULL, NULL, 'Ismael MPAWENIMANA', 'ismael-mpawenimana', 'Field Officer', 11, 'Economic Empowerment', 3, 'i.mpawenimana@visionjeunessenouvelle.org.rw', '0788746925', 0, NULL, NULL, 'full_time', 'MPAWENIMANA Ismael.JPG', NULL, NULL, NULL, 390, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(41, 'Raphael IZERIMANA', NULL, NULL, NULL, 'Raphael IZERIMANA', 'raphael-izerimana', 'Field Officer', 11, 'Sport culture and arts', 10, 'r.izerimana@visionjeunessenouvelle.org.rw', 784459707, 0, NULL, NULL, 'full_time', 'raphael-izerimana.png', NULL, NULL, NULL, 400, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(42, 'IZERE Thierry', NULL, NULL, NULL, 'IZERE Thierry', 'izere-thierry', 'Field Officer', 11, 'Education', 4, 't.izere@visionjeunessenouvelle.org.rw', '0787792400', 0, NULL, NULL, 'full_time', 'IZERE_Thierry.png', NULL, NULL, NULL, 410, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(43, 'Pascal IRAGENA', NULL, NULL, NULL, 'Pascal IRAGENA', 'pascal-iragena', 'Maintenance Officer', 17, 'Administration', 1, 'p.iragena@visionjeunessenouvelle.org.rw', 788645072, 0, NULL, NULL, 'full_time', NULL, NULL, NULL, NULL, 420, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(44, 'Emmanuel IRADUKUNDA', NULL, NULL, NULL, 'Emmanuel IRADUKUNDA', 'emmanuel-iradukunda', 'Receptionist and Technician', 24, 'General service', 6, 'e.iradukunda@visionjeunessenouvelle.org.rw', 783932360, 0, NULL, NULL, 'full_time', 'IRADUKUNDA_Emmanuel.png', NULL, NULL, NULL, 430, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(45, 'V?nant IMANANTIRENGANYA', NULL, NULL, NULL, 'V?nant IMANANTIRENGANYA', 'vnant-imanantirenganya', 'Cleaner', 5, 'General service', 6, 'info2@visionjeunessenouvelle.com', 784902053, 0, NULL, NULL, 'full_time', 'IMANANTIRENGANYA Venant.jpg', NULL, NULL, NULL, 440, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(46, 'Valentine IGIRANEZA', NULL, NULL, NULL, 'Valentine IGIRANEZA', 'valentine-igiraneza', 'Cleaner', 5, 'General service', 6, 'info1@visionjeunessenouvelle.com', 781663891, 0, NULL, NULL, 'full_time', 'IGIRANEZA Valentine.jpeg', NULL, NULL, NULL, 450, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(47, 'Victoire ICYITEGETSE', NULL, NULL, NULL, 'Victoire ICYITEGETSE', 'victoire-icyitegetse', 'Executive Assistant', 9, 'Administration', 1, 'v.icyitegetse@visionjeunessenouvelle.org.rw', 782098444, 0, NULL, NULL, 'full_time', 'ICYITEGETSE Victoire.png', NULL, NULL, NULL, 460, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(48, 'Adrien HASHAKIMANA', NULL, NULL, NULL, 'Adrien HASHAKIMANA', 'adrien-hashakimana', 'School Director', 28, 'Education', 4, 'a.hashakimana@visionjeunessenouvelle.org.rw', 781042068, 0, NULL, NULL, 'full_time', 'BR HASHAKIMANA ADRIEN.JPG', NULL, NULL, NULL, 470, 1, 1, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 11:32:31'),
(49, 'Th?og?ne DUSENGIMANA', NULL, NULL, NULL, 'Th?og?ne DUSENGIMANA', 'thogne-dusengimana', 'Researcher', 27, 'Peace building', 9, 't.dusengimana@visionjeunessenouvelle.org.rw', '0784847218', 0, NULL, NULL, 'full_time', 'DUSENGIMANA_Theogene.png', NULL, NULL, NULL, 480, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(50, 'Th?ophile DUSENGIMANA', NULL, NULL, NULL, 'Th?ophile DUSENGIMANA', 'thophile-dusengimana', 'Finance and Administration Assistant', 13, 'Finance and Administration Assistant', 5, 't1.dusengimana@visionjeunessenouvelle.org.rw', 782178744, 0, NULL, NULL, 'full_time', 'DUSENGIMANA_Theogene.png', NULL, NULL, NULL, 490, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(51, 'Julienne BAMURANGE', NULL, NULL, NULL, 'Julienne BAMURANGE', 'julienne-bamurange', 'Field Officer', 11, 'Peace building', 9, 'j.bamurange@visionjeunessenouvelle.org.rw', '0787416640', 0, NULL, NULL, 'full_time', NULL, NULL, NULL, NULL, 500, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 10:40:48'),
(52, 'Adia AKABIBI', NULL, NULL, NULL, 'Adia AKABIBI', 'adia-akabibi', 'Communication and Visibility Officer', 6, 'Administration', 1, 'a.akabibi@visionjeunessenouvelle.org.rw', '0783999243', 0, NULL, NULL, 'full_time', 'Adia AKABIBI.JPG', NULL, NULL, NULL, 510, 0, 0, 0, 1, 'active', NULL, NULL, NULL, NULL, NULL, 1, '2026-08-25 20:21:56', '2026-08-28 11:32:31');

-- ----------------------------------------------------------------------------
-- Table structure for table `staff_positions`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `staff_positions`;
CREATE TABLE IF NOT EXISTS `staff_positions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `slug` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `status` enum('active','archived') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `staff_positions` (37 rows)
INSERT INTO `staff_positions` (`id`, `title`, `slug`, `description`, `display_order`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Accountant', 'accountant', NULL, 10, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(2, 'admin', 'admin', NULL, 20, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(3, 'Assistant Librarian and FI', 'assistant-librarian-and-fi', NULL, 30, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(4, 'Assistant Technician', 'assistant-technician', NULL, 40, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(5, 'Cleaner', 'cleaner', NULL, 50, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(6, 'Communication and Visibility Officer', 'communication-and-visibility-officer', NULL, 60, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(7, 'District Coordinator', 'district-coordinator', NULL, 70, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(8, 'Driver', 'driver', NULL, 80, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(9, 'Executive Assistant', 'executive-assistant', NULL, 90, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(10, 'Facilitator Intern', 'facilitator-intern', NULL, 100, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(11, 'Field Officer', 'field-officer', NULL, 110, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(12, 'Field Officer and Driver', 'field-officer-and-driver', NULL, 120, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(13, 'Finance and Administration Assistant', 'finance-and-administration-assistant', NULL, 130, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(14, 'Human Resources Officer and Logistician', 'human-resources-officer-and-logistician', NULL, 140, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(15, 'In charge of art and FI', 'in-charge-of-art-and-fi', NULL, 150, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(16, 'Local Peace Advisor', 'local-peace-advisor', NULL, 160, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(17, 'Maintenance Officer', 'maintenance-officer', NULL, 170, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(18, 'Managing Director', 'managing-director', NULL, 180, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(19, 'Managing Director of Lamennais Ltd', 'managing-director-of-lamennais-ltd', NULL, 190, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(20, 'Marketing Officer', 'marketing-officer', NULL, 200, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(21, 'Nurse', 'nurse', NULL, 210, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(22, 'Project Coordinator', 'project-coordinator', NULL, 220, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(23, 'Project Officer', 'project-officer', NULL, 230, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(24, 'Receptionist and Technician', 'receptionist-and-technician', NULL, 240, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(25, 'Receptionist at VJN HQ and FI', 'receptionist-at-vjn-hq-and-fi', NULL, 250, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(26, 'Receptionist at VTC and FI', 'receptionist-at-vtc-and-fi', NULL, 260, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(27, 'Researcher', 'researcher', NULL, 270, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(28, 'School Director', 'school-director', NULL, 280, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(29, 'Store Keeperer', 'store-keeperer', NULL, 290, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(30, 'Studio Producer', 'studio-producer', NULL, 300, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(31, 'Teacher in Automobile', 'teacher-in-automobile', NULL, 310, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(32, 'Teacher in beauty and Hair dressing', 'teacher-in-beauty-and-hair-dressing', NULL, 320, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(33, 'Teacher in tailoring', 'teacher-in-tailoring', NULL, 330, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(34, 'Teacher in welding', 'teacher-in-welding', NULL, 340, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(35, 'Teacher of Children with disabilities', 'teacher-of-children-with-disabilities', NULL, 350, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(36, 'Technical director of VJN FC', 'technical-director-of-vjn-fc', NULL, 360, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48'),
(37, 'YDTO', 'ydto', NULL, 370, 'active', '2026-08-28 10:40:48', '2026-08-28 10:40:48');

-- ----------------------------------------------------------------------------
-- Table structure for table `staff_programs`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `staff_programs`;
CREATE TABLE IF NOT EXISTS `staff_programs` (
  `staff_id` int(11) NOT NULL,
  `program_id` int(10) unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`staff_id`,`program_id`),
  KEY `idx_program` (`program_id`),
  CONSTRAINT `fk_staffprog_program` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_staffprog_staff` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table structure for table `staff_projects`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `staff_projects`;
CREATE TABLE IF NOT EXISTS `staff_projects` (
  `staff_id` int(11) NOT NULL,
  `project_id` int(10) unsigned NOT NULL,
  `role` varchar(150) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`staff_id`,`project_id`),
  KEY `idx_project` (`project_id`),
  CONSTRAINT `fk_staffproj_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_staffproj_staff` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table structure for table `stories`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `stories`;
CREATE TABLE IF NOT EXISTS `stories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `program_id` int(10) unsigned DEFAULT NULL,
  `person_name` varchar(255) NOT NULL,
  `story_title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `biography` text DEFAULT NULL,
  `story` longtext DEFAULT NULL,
  `quote` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `status` enum('draft','published','archived') DEFAULT 'published',
  `lang` char(2) DEFAULT 'en',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  UNIQUE KEY `unique_slug_lang` (`slug`,`lang`),
  KEY `program_id` (`program_id`),
  KEY `idx_status` (`status`),
  CONSTRAINT `stories_ibfk_1` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `stories` (1 rows)
INSERT INTO `stories` (`id`, `program_id`, `person_name`, `story_title`, `slug`, `biography`, `story`, `quote`, `photo`, `location`, `status`, `lang`, `created_at`, `updated_at`) VALUES
(1, 2, 'Esperance Mukakibibi', 'From Student to Skilled Technician', 'demo-student-skilled-technician', 'Esperance, 24, joined VJN after completing primary school. Through our vocational training program, she gained certification in automotive repair and now works full-time at a local garage in Rubavu.', 'When Esperance joined Vision Jeunesse Nouvelle\'s vocational training center, she had never touched a wrench. Three years later, she is one of only two female mechanics in Rubavu District. The instructors believed in me when no one else did. Now I earn enough to support my younger siblings and send them to school. Esperance completed VJN\'s automotive repair program in 2023 and was hired by a local garage the month after graduation. She has since trained two other women from her neighborhood, paying forward the opportunity she received.', 'The instructors believed in me when no one else did. Now I earn enough to support my younger siblings.', NULL, 'Rubavu District, Rwanda', 'published', 'en', '2026-08-22 23:52:55', '2026-08-26 18:20:04');

-- ----------------------------------------------------------------------------
-- Table structure for table `temp_code`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `temp_code`;
CREATE TABLE IF NOT EXISTS `temp_code` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `path` varchar(255) DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `temp_code` (1 rows)
INSERT INTO `temp_code` (`id`, `path`, `content`) VALUES
(1, 'index.php', '<?php\n/**\n * Main Application Entry Point Wrapper\n */\nrequire_once __DIR__ . \"/public/index.php\";\n\r\n');

-- ----------------------------------------------------------------------------
-- Table structure for table `trainers`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `trainers`;
CREATE TABLE IF NOT EXISTS `trainers` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `specialization` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table structure for table `users`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `role_id` int(10) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `last_login_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `role_id` (`role_id`),
  KEY `idx_email` (`email`),
  KEY `idx_status` (`status`),
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `users` (1 rows)
INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `password_hash`, `status`, `last_login_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'VJN Administrator', 'admin@vjn.local', '$2y$10$ZlVX6plG1UwRVkKMy/4ZQ.lCTNlE1dunGk30hOzX7kxnz6RYygatW', 'active', '2026-08-23 02:24:56', '2026-08-22 23:52:55', '2026-08-23 02:24:56');

-- ----------------------------------------------------------------------------
-- Table structure for table `volunteer_applications`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `volunteer_applications`;
CREATE TABLE IF NOT EXISTS `volunteer_applications` (
  `id` varchar(36) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `interests` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`interests`)),
  `availability` varchar(255) DEFAULT NULL,
  `bio` longtext DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_email` (`email`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `volunteer_applications` (2 rows)
INSERT INTO `volunteer_applications` (`id`, `name`, `email`, `phone`, `interests`, `availability`, `bio`, `status`, `created_at`, `updated_at`) VALUES
('9db75712-d5e2-4f15-a70c-dfa1498f2929', 'Aline Mukamana', 'aline.muka@example.com', +250788998877, '[\"education\",\"health\"]', 'Full-Time (5-10 hours)', 'I am passionate about empowering Rwandan youth through education and community health initiatives. With my background in tutoring and mentoring, I hope to contribute to VJN\'s mission.\n\n\n--- Additional Applicant Information ---\nLocation / City: Rubavu, Rwanda\nWeekly Hours: 5-10 hours\nLanguages: Kinyarwanda, English, French\nKey Skills & Superpowers: English tutoring, Youth leadership\nLinkedIn / Portfolio / CV: https://linkedin.com/in/aline-mukamana', 'pending', '2026-09-02 15:34:48', '2026-09-02 15:34:48'),
('f338a3ac-ab6e-42d0-9da3-cc16a3a6e278', 'Test Volunteer Applicant', 'volunteer.test@example.com', +250788123456, '[\"education\",\"media_tech\"]', 'Weekends (5-10 hours)', 'I am a passionate educator wanting to teach coding and digital literacy to youth in Rubavu.', 'approved', '2026-09-02 14:33:59', '2026-09-02 14:33:59');

-- ----------------------------------------------------------------------------
-- Table structure for table `vtc_cohorts`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `vtc_cohorts`;
CREATE TABLE IF NOT EXISTS `vtc_cohorts` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `course_id` int(10) unsigned NOT NULL,
  `trainer_id` int(10) unsigned DEFAULT NULL,
  `cohort_number` varchar(50) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `student_count` int(11) DEFAULT 0,
  `status` enum('planned','active','completed') DEFAULT 'planned',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `trainer_id` (`trainer_id`),
  KEY `idx_course` (`course_id`),
  KEY `idx_status` (`status`),
  CONSTRAINT `vtc_cohorts_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `vtc_cohorts_ibfk_2` FOREIGN KEY (`trainer_id`) REFERENCES `trainers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table structure for table `x_social_posts`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `x_social_posts`;
CREATE TABLE IF NOT EXISTS `x_social_posts` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `platform` varchar(50) NOT NULL DEFAULT 'x',
  `account_handle` varchar(100) NOT NULL,
  `external_post_id` varchar(100) NOT NULL,
  `post_url` varchar(500) NOT NULL,
  `post_text` text NOT NULL,
  `published_at` datetime DEFAULT NULL,
  `author_name` varchar(150) DEFAULT 'Vision Jeunesse Nouvelle',
  `author_username` varchar(100) DEFAULT 'visionjeunesse2',
  `media_data` longtext DEFAULT NULL COMMENT 'JSON array of media objects with urls and types',
  `metrics_data` text DEFAULT NULL COMMENT 'JSON object with reposts, likes, replies, quotes',
  `status` enum('new','reviewed','draft_created','ignored','imported') NOT NULL DEFAULT 'new',
  `article_id` int(10) unsigned DEFAULT NULL,
  `suggested_category_id` int(10) unsigned DEFAULT NULL,
  `suggested_category_name` varchar(100) DEFAULT NULL,
  `suggested_program_id` int(10) unsigned DEFAULT NULL,
  `is_manual_import` tinyint(1) DEFAULT 0,
  `raw_data` longtext DEFAULT NULL COMMENT 'Sanitized raw response excluding sensitive tokens',
  `first_seen_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_seen_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_platform_post` (`platform`,`external_post_id`),
  KEY `idx_x_status` (`status`),
  KEY `idx_x_published` (`published_at`),
  KEY `idx_x_account` (`account_handle`),
  KEY `idx_x_article` (`article_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `x_social_posts` (5 rows)
INSERT INTO `x_social_posts` (`id`, `platform`, `account_handle`, `external_post_id`, `post_url`, `post_text`, `published_at`, `author_name`, `author_username`, `media_data`, `metrics_data`, `status`, `article_id`, `suggested_category_id`, `suggested_category_name`, `suggested_program_id`, `is_manual_import`, `raw_data`, `first_seen_at`, `last_seen_at`, `created_at`, `updated_at`) VALUES
(1, 'x', 'visionjeunesse2', 1892837482910001, 'https://x.com/visionjeunesse2/status/1892837482910001', 'Exciting day in Rubavu! 45 young entrepreneurs from the VJN Agri-Cooperative received their seed grants and cold-storage management toolkits today. Boosting youth livelihoods through sustainable agriculture. #Rwanda #YouthInAgri', '2026-08-28 14:49:41', 'Vision Jeunesse Nouvelle', 'visionjeunesse2', NULL, NULL, 'draft_created', 17, 9, 'Economic Empowerment', 4, 1, NULL, '2026-08-28 14:49:41', '2026-08-28 14:49:41', '2026-08-28 14:49:41', '2026-08-28 14:49:41'),
(2, 'x', 'visionjeunesse2', 1892837482910002, 'https://x.com/visionjeunesse2/status/1892837482910002', 'Over 300 community youth gathered at VJN Cultural Center for our inter-generational peace dialogue forum. Building bridges, resolving conflicts peacefully, and strengthening social cohesion across Western Province.', '2026-08-28 14:49:41', 'Vision Jeunesse Nouvelle', 'visionjeunesse2', NULL, NULL, 'new', NULL, 10, 'Peacebuilding', 3, 1, NULL, '2026-08-28 14:49:41', '2026-08-28 14:49:41', '2026-08-28 14:49:41', '2026-08-28 14:49:41'),
(3, 'x', 'visionjeunesse2', 1892837482910003, 'https://x.com/visionjeunesse2/status/1892837482910003', 'Proud moment today as 140 young trainees graduated from the VJN Vocational Center in tailoring, electrical systems, and culinary arts. Ready to transform their communities with certified market skills! #TVET #YouthSkills #Rwanda', '2026-08-28 14:49:48', 'Vision Jeunesse Nouvelle', 'visionjeunesse2', NULL, NULL, 'draft_created', 18, 6, 'Education', 2, 1, NULL, '2026-08-28 14:49:48', '2026-08-28 15:04:08', '2026-08-28 14:49:48', '2026-08-28 15:04:08'),
(4, 'x', 'visionjeunesse2', 1892837482910004, 'https://x.com/visionjeunesse2/status/1892837482910004', 'Over 800 young athletes from 24 schools across Rubavu District competed in the 2026 VJN Inter-School Football and Volleyball Cup finals this weekend. Sportsmanship, health, and teamwork at their finest! #VJNSports #YouthAthletics', '2026-08-28 14:49:48', 'Vision Jeunesse Nouvelle', 'visionjeunesse2', NULL, NULL, 'new', NULL, 7, 'Sports', 1, 1, NULL, '2026-08-28 14:49:48', '2026-08-28 14:49:48', '2026-08-28 14:49:48', '2026-08-28 14:49:48'),
(5, 'x', 'visionjeunesse2', 1892837482910005, 'https://x.com/visionjeunesse2/status/1892837482910005', 'Our VJN Youth Cultural Troupe delivered a captivating performance at the National Youth Arts Festival, celebrating Rwandan heritage through traditional dance and drum rhythms. #Culture #YouthInArts', '2026-08-28 14:49:48', 'Vision Jeunesse Nouvelle', 'visionjeunesse2', NULL, NULL, 'new', NULL, 8, 'Culture & Arts', 1, 1, NULL, '2026-08-28 14:49:48', '2026-08-28 14:49:48', '2026-08-28 14:49:48', '2026-08-28 14:49:48');

-- ----------------------------------------------------------------------------
-- Table structure for table `x_sync_logs`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `x_sync_logs`;
CREATE TABLE IF NOT EXISTS `x_sync_logs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `account_handle` varchar(100) NOT NULL,
  `sync_type` enum('api_check','manual_import','scheduled_cron') NOT NULL DEFAULT 'api_check',
  `status` enum('success','failed','rate_limited','unconfigured','no_change') NOT NULL,
  `posts_fetched` int(11) DEFAULT 0,
  `new_posts` int(11) DEFAULT 0,
  `error_message` text DEFAULT NULL,
  `executed_by` varchar(36) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_sync_created` (`created_at`),
  KEY `idx_sync_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `x_sync_logs` (5 rows)
INSERT INTO `x_sync_logs` (`id`, `account_handle`, `sync_type`, `status`, `posts_fetched`, `new_posts`, `error_message`, `executed_by`, `created_at`) VALUES
(1, 'visionjeunesse2', 'manual_import', 'success', 1, 1, NULL, 'test-admin-id', '2026-08-28 14:49:41'),
(2, 'visionjeunesse2', 'manual_import', 'success', 1, 1, NULL, 'test-admin-id', '2026-08-28 14:49:41'),
(3, 'visionjeunesse2', 'manual_import', 'success', 1, 1, NULL, 'test-admin-id', '2026-08-28 14:49:48'),
(4, 'visionjeunesse2', 'manual_import', 'success', 1, 1, NULL, 'test-admin-id', '2026-08-28 14:49:48'),
(5, 'visionjeunesse2', 'manual_import', 'success', 1, 1, NULL, 'test-admin-id', '2026-08-28 14:49:48');

SET FOREIGN_KEY_CHECKS = 1;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
