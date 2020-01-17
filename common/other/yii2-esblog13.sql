-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Oct 31, 2019 at 02:40 PM
-- Server version: 10.3.16-MariaDB
-- PHP Version: 7.3.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `yii2-esblog13`
--

-- --------------------------------------------------------

--
-- Table structure for table `tx_album`
--

CREATE TABLE `tx_album` (
  `id` int(11) NOT NULL,
  `album_type` int(11) DEFAULT NULL,
  `cover` varchar(500) DEFAULT NULL,
  `title` varchar(200) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `tx_archive`
--

CREATE TABLE `tx_archive` (
  `id` int(11) NOT NULL,
  `title` varchar(200) DEFAULT NULL,
  `file_name` varchar(200) DEFAULT NULL,
  `archive_url` varchar(500) DEFAULT NULL,
  `size` int(11) DEFAULT NULL,
  `mime_type` varchar(100) DEFAULT NULL,
  `download_counter` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `tx_area`
--

CREATE TABLE `tx_area` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tx_author`
--

CREATE TABLE `tx_author` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `phone_number` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `google_plus` varchar(100) DEFAULT NULL,
  `instagram` varchar(100) DEFAULT NULL,
  `facebook` varchar(100) DEFAULT NULL,
  `twitter` varchar(100) DEFAULT NULL,
  `file_name` varchar(100) DEFAULT NULL,
  `address` tinytext DEFAULT NULL,
  `description` text DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tx_author`
--

INSERT INTO `tx_author` (`id`, `user_id`, `title`, `phone_number`, `email`, `google_plus`, `instagram`, `facebook`, `twitter`, `file_name`, `address`, `description`, `create_time`, `update_time`, `create_by`, `update_by`, `verlock`) VALUES
(1, NULL, 'Admin', '081804292926', 'ombakrinai@gmail.com', '', '', '', '', '-cpvB7eHeweHmgkI0RiOdqiWfu2K1Yyr.png', '-', '<p>-</p>\r\n', 1551601145, 1551601145, 1, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tx_auth_assignment`
--

CREATE TABLE `tx_auth_assignment` (
  `item_name` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  `user_id` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  `created_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `tx_auth_assignment`
--

INSERT INTO `tx_auth_assignment` (`item_name`, `user_id`, `created_at`) VALUES
('admin', '1', 1525160867),
('reguler', '4', 1551370567);

-- --------------------------------------------------------

--
-- Table structure for table `tx_auth_item`
--

CREATE TABLE `tx_auth_item` (
  `name` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  `type` smallint(6) NOT NULL,
  `description` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `rule_name` varchar(64) COLLATE utf8_unicode_ci DEFAULT NULL,
  `data` blob DEFAULT NULL,
  `created_at` int(11) DEFAULT NULL,
  `updated_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `tx_auth_item`
--

INSERT INTO `tx_auth_item` (`name`, `type`, `description`, `rule_name`, `data`, `created_at`, `updated_at`) VALUES
('admin', 1, 'Admin', NULL, NULL, 1512398979, 1546191619),
('create-academic-year', 2, 'Create Academic Year', NULL, NULL, 1546180222, 1546180222),
('create-album', 2, 'Create Album', NULL, NULL, 1525157509, 1525157509),
('create-applicant', 2, 'Create Applicant', NULL, NULL, 1546180495, 1546180495),
('create-archive', 2, 'Create Archive', NULL, NULL, 1525157675, 1525157675),
('create-author', 2, 'Create Author', NULL, NULL, 1525157796, 1525157796),
('create-blog', 2, 'Create Blog', NULL, NULL, 1525157867, 1525157867),
('create-category', 2, 'Create Category', NULL, NULL, 1525157955, 1525157955),
('create-citizenship', 2, 'Create Citizenship', NULL, NULL, 1546187097, 1546187097),
('create-comment', 2, 'Create Comment', NULL, NULL, 1525158012, 1525158012),
('create-content', 2, 'Create Content', NULL, NULL, 1525158072, 1525158072),
('create-course', 2, 'Create Course', NULL, NULL, 1546187162, 1546187162),
('create-document', 2, 'Create Document', NULL, NULL, 1551191603, 1551191603),
('create-educational-stage', 2, 'Create Educational Stage', NULL, NULL, 1546187233, 1546187233),
('create-employment', 2, 'Create Employment', NULL, NULL, 1525158127, 1525158127),
('create-event', 2, 'Create Event', NULL, NULL, 1525158262, 1525158262),
('create-feature', 2, 'Create Feature', NULL, NULL, 1546187309, 1546187309),
('create-income', 2, 'Create Income', NULL, NULL, 1546187391, 1546187391),
('create-lookup', 2, 'Create Lookup', NULL, NULL, 1525158317, 1525158317),
('create-master', 2, 'Create Master', NULL, NULL, 1525157380, 1551191887),
('create-measure', 2, 'Create Measure', NULL, NULL, 1546187463, 1546187463),
('create-occupation', 2, 'Create Occupation', NULL, NULL, 1546187540, 1546187540),
('create-office', 2, 'Create Office', NULL, NULL, 1525158381, 1525158381),
('create-page', 2, 'Create Page', NULL, NULL, 1525158462, 1525158462),
('create-page-type', 2, 'Create Page Type', NULL, NULL, 1525158549, 1525158549),
('create-photo', 2, 'Create Photo', NULL, NULL, 1525158617, 1525158617),
('create-pricing', 2, 'Create Pricing', NULL, NULL, 1546187710, 1546187710),
('create-product', 2, 'Create Product', NULL, NULL, 1546187013, 1546187013),
('create-product-type', 2, 'Create Product Type', NULL, NULL, 1546191477, 1546191477),
('create-profile', 2, 'Create Profile', NULL, NULL, 1525158723, 1525158723),
('create-quote', 2, 'Create Quote', NULL, NULL, 1525158789, 1525158789),
('create-religion', 2, 'Create Religion', NULL, NULL, 1546188986, 1546188986),
('create-residence', 2, 'Create Residence', NULL, NULL, 1546189079, 1546189079),
('create-semester', 2, 'Create Semester', NULL, NULL, 1551191714, 1551191714),
('create-staff', 2, 'Create Staff', NULL, NULL, 1525158861, 1525158861),
('create-subscriber', 2, 'Create Subscriber', NULL, NULL, 1525159056, 1525159056),
('create-theme', 2, 'Create Theme', NULL, NULL, 1525159126, 1525159126),
('create-transaction', 2, 'Create Transaction', NULL, NULL, 1525157439, 1525160284),
('create-transportation', 2, 'Create Transportation', NULL, NULL, 1546189149, 1546189822),
('delete-academic-year', 2, 'Delete Academic Year', NULL, NULL, 1546180306, 1546180306),
('delete-album', 2, 'Delete Album', NULL, NULL, 1525157549, 1525157549),
('delete-applicant', 2, 'Delete Applicant', NULL, NULL, 1546180531, 1546180531),
('delete-archive', 2, 'Delete Archive', NULL, NULL, 1525157720, 1525157720),
('delete-author', 2, 'Delete Author', NULL, NULL, 1525157843, 1525157843),
('delete-blog', 2, 'Delete Blog', NULL, NULL, 1525157896, 1525157896),
('delete-category', 2, 'Delete Category', NULL, NULL, 1525157992, 1525157992),
('delete-citizenship', 2, 'Delete Citizenship', NULL, NULL, 1546187124, 1546187124),
('delete-comment', 2, 'Delete Comment', NULL, NULL, 1525158049, 1525158049),
('delete-content', 2, 'Delete Content', NULL, NULL, 1525158100, 1525158100),
('delete-course', 2, 'Delete Course', NULL, NULL, 1546187189, 1546187189),
('delete-document', 2, 'Delete Document', NULL, NULL, 1551191642, 1551191642),
('delete-educational-stage', 2, 'Delete Educational Stage', NULL, NULL, 1546187265, 1546187265),
('delete-employment', 2, 'Delete Employment', NULL, NULL, 1525158168, 1525158168),
('delete-event', 2, 'Delete Event', NULL, NULL, 1525158293, 1525158293),
('delete-feature', 2, 'Delete Feature', NULL, NULL, 1546187338, 1546187338),
('delete-income', 2, 'Delete Income', NULL, NULL, 1546187425, 1546187425),
('delete-lookup', 2, 'Delete Lookup', NULL, NULL, 1525158353, 1525158353),
('delete-master', 2, 'Delete Master', NULL, NULL, 1525157409, 1551191865),
('delete-measure', 2, 'Delete Measure', NULL, NULL, 1546187502, 1546187502),
('delete-occupation', 2, 'Delete Occupation', NULL, NULL, 1546187574, 1546187574),
('delete-office', 2, 'Delete Office', NULL, NULL, 1525158430, 1525158430),
('delete-page', 2, 'Delete Page', NULL, NULL, 1525158528, 1525158528),
('delete-page-type', 2, 'Delete Page Type', NULL, NULL, 1525158589, 1525158589),
('delete-photo', 2, 'Delete Photo', NULL, NULL, 1525158698, 1525158698),
('delete-pricing', 2, 'Delete Pricing', NULL, NULL, 1546187739, 1546187739),
('delete-product', 2, 'Delete Product', NULL, NULL, 1546187051, 1546187051),
('delete-product-type', 2, 'Delete Product Type', NULL, NULL, 1546191506, 1546191506),
('delete-profile', 2, 'Delete Profile', NULL, NULL, 1525158764, 1525158764),
('delete-quote', 2, 'Delete Quote', NULL, NULL, 1525158841, 1525158841),
('delete-religion', 2, 'Delete Religion', NULL, NULL, 1546189028, 1546189028),
('delete-residence', 2, 'Delete Residence', NULL, NULL, 1546189108, 1546189108),
('delete-semester', 2, 'Delete Semester', NULL, NULL, 1551191743, 1551191743),
('delete-staff', 2, 'Delete Staff', NULL, NULL, 1525158966, 1525158966),
('delete-subscriber', 2, 'Delete Subscriber', NULL, NULL, 1525159103, 1525159103),
('delete-theme', 2, 'Delete Theme', NULL, NULL, 1525159181, 1525159181),
('delete-transaction', 2, 'Delete Transaction', NULL, NULL, 1525157483, 1525160303),
('delete-transportation', 2, 'Delete Transportation', NULL, NULL, 1546189176, 1546189733),
('guest', 1, 'Guest', NULL, NULL, 1525156986, 1525156986),
('index-academic-year', 2, 'Index Academic Year', NULL, NULL, 1546180280, 1546180280),
('index-album', 2, 'Index Album', NULL, NULL, 1525157526, 1525157526),
('index-applicant', 2, 'Index Applicant', NULL, NULL, 1546180506, 1546180506),
('index-archive', 2, 'Index Archive', NULL, NULL, 1525157695, 1525157695),
('index-author', 2, 'Index Author', NULL, NULL, 1525157816, 1525157816),
('index-blog', 2, 'Index Blog', NULL, NULL, 1525157881, 1525157881),
('index-category', 2, 'Index Category', NULL, NULL, 1525157975, 1525157975),
('index-citizenship', 2, 'Index Citizenship', NULL, NULL, 1546187133, 1546187133),
('index-comment', 2, 'Index Comment', NULL, NULL, 1525158032, 1525158032),
('index-content', 2, 'Index Content', NULL, NULL, 1525158085, 1525158085),
('index-course', 2, 'Index Course', NULL, NULL, 1546187197, 1546187197),
('index-document', 2, 'Index Document', NULL, NULL, 1551191625, 1551191625),
('index-educational-stage', 2, 'Index Educational Stage', NULL, NULL, 1546187277, 1546187277),
('index-employment', 2, 'Index Employment', NULL, NULL, 1525158150, 1525158150),
('index-event', 2, 'Index Event', NULL, NULL, 1525158276, 1525158276),
('index-feature', 2, 'Index Feature', NULL, NULL, 1546187347, 1546187347),
('index-income', 2, 'Index Income', NULL, NULL, 1546187436, 1546187436),
('index-lookup', 2, 'Index Lookup', NULL, NULL, 1525158333, 1525158333),
('index-master', 2, 'Index Master', NULL, NULL, 1525157393, 1551191960),
('index-measure', 2, 'Index Measure', NULL, NULL, 1546187510, 1546187510),
('index-occupation', 2, 'Index Occupation', NULL, NULL, 1546187585, 1546187585),
('index-office', 2, 'Index Office', NULL, NULL, 1525158405, 1525158405),
('index-page', 2, 'Index Page', NULL, NULL, 1525158477, 1525158477),
('index-page-type', 2, 'Index Page Type', NULL, NULL, 1525158570, 1525158570),
('index-photo', 2, 'Index Photo', NULL, NULL, 1525158641, 1525158641),
('index-pricing', 2, 'Index Pricing', NULL, NULL, 1546187759, 1546187759),
('index-product', 2, 'Index Product', NULL, NULL, 1546187042, 1546187042),
('index-product-type', 2, 'Index Product Type', NULL, NULL, 1546191517, 1546191517),
('index-profile', 2, 'Index Profile', NULL, NULL, 1525158743, 1525158743),
('index-quote', 2, 'Index Quote', NULL, NULL, 1525158812, 1525158812),
('index-religion', 2, 'Index Religion', NULL, NULL, 1546189050, 1546189050),
('index-residence', 2, 'Index Residence', NULL, NULL, 1546189117, 1546189117),
('index-semester', 2, 'Index Semester', NULL, NULL, 1551191723, 1551191723),
('index-staff', 2, 'Index Staff', NULL, NULL, 1525158877, 1525158877),
('index-subscriber', 2, 'Index Subscriber', NULL, NULL, 1525159080, 1525159080),
('index-theme', 2, 'Index Theme', NULL, NULL, 1525159151, 1525159151),
('index-transaction', 2, 'Index Transaction', NULL, NULL, 1525157460, 1525160347),
('index-transportation', 2, 'Index Transportation', NULL, NULL, 1546189188, 1546189827),
('reguler', 1, 'Reguler', NULL, NULL, 1514393890, 1546190217),
('update-academic-year', 2, 'Update Academic Year', NULL, NULL, 1546180333, 1546180333),
('update-album', 2, 'Update Album', NULL, NULL, 1525157518, 1525157518),
('update-applicant', 2, 'Update Applicant', NULL, NULL, 1546180541, 1546180541),
('update-archive', 2, 'Update Archive', NULL, NULL, 1525157684, 1525157684),
('update-author', 2, 'Update Author', NULL, NULL, 1525157804, 1525157804),
('update-blog', 2, 'Update Blog', NULL, NULL, 1525157875, 1525157875),
('update-category', 2, 'Update Category', NULL, NULL, 1525157964, 1525157964),
('update-citizenship', 2, 'Update Citizenship', NULL, NULL, 1546187107, 1546187107),
('update-comment', 2, 'Update Comment', NULL, NULL, 1525158019, 1525158019),
('update-content', 2, 'Update Content', NULL, NULL, 1525158079, 1525158079),
('update-course', 2, 'Update Course', NULL, NULL, 1546187173, 1546187173),
('update-document', 2, 'Update Document', NULL, NULL, 1551191652, 1551191652),
('update-educational-stage', 2, 'Update Educational Stage', NULL, NULL, 1546187243, 1546187243),
('update-employment', 2, 'Update Employment', NULL, NULL, 1525158139, 1525158139),
('update-event', 2, 'Update Event', NULL, NULL, 1525158269, 1525158269),
('update-feature', 2, 'Update Feature', NULL, NULL, 1546187317, 1546187317),
('update-income', 2, 'Update Income', NULL, NULL, 1546187400, 1546187400),
('update-lookup', 2, 'Update Lookup', NULL, NULL, 1525158323, 1525158323),
('update-master', 2, 'Update Master', NULL, NULL, 1525157385, 1551191976),
('update-measure', 2, 'Update Mesure', NULL, NULL, 1546187481, 1546187481),
('update-occupation', 2, 'Update Occupation', NULL, NULL, 1546187552, 1546187552),
('update-office', 2, 'Update Office', NULL, NULL, 1525158392, 1525158392),
('update-page', 2, 'Update Page', NULL, NULL, 1525158469, 1525158469),
('update-page-type', 2, 'Update Page Type', NULL, NULL, 1525158557, 1525158557),
('update-photo', 2, 'Update Photo', NULL, NULL, 1525158625, 1525158625),
('update-pricing', 2, 'Update Pricing', NULL, NULL, 1546187719, 1546187719),
('update-product', 2, 'Update Product', NULL, NULL, 1546187023, 1546187023),
('update-product-type', 2, 'Update Product Type', NULL, NULL, 1546191486, 1546191486),
('update-profile', 2, 'Update Profile', NULL, NULL, 1525158735, 1525158735),
('update-quote', 2, 'Update Quote', NULL, NULL, 1525158802, 1525158802),
('update-religion', 2, 'Update Religion', NULL, NULL, 1546188996, 1546188996),
('update-residence', 2, 'Update Residence', NULL, NULL, 1546189089, 1546189089),
('update-semester', 2, 'Update Semester', NULL, NULL, 1551191776, 1551191776),
('update-staff', 2, 'Update Staff', NULL, NULL, 1525158867, 1525158867),
('update-subscriber', 2, 'Update Subscriber', NULL, NULL, 1525159068, 1525159068),
('update-theme', 2, 'Update Theme', NULL, NULL, 1525159142, 1525159142),
('update-transaction', 2, 'Update Transaction', NULL, NULL, 1525157449, 1525160372),
('update-transportation', 2, 'Update Transportation', NULL, NULL, 1546189158, 1546189829),
('view-academic-year', 2, 'View Academic Year', NULL, NULL, 1546180264, 1546180264),
('view-album', 2, 'View Album', NULL, NULL, 1525157535, 1525157535),
('view-applicant', 2, 'View Applicant', NULL, NULL, 1546180518, 1546180518),
('view-archive', 2, 'View Archive', NULL, NULL, 1525157709, 1525157709),
('view-author', 2, 'View Author', NULL, NULL, 1525157824, 1525157824),
('view-blog', 2, 'View Blog', NULL, NULL, 1525157889, 1525157889),
('view-category', 2, 'View Category', NULL, NULL, 1525157984, 1525157984),
('view-citizenship', 2, 'View Citizenship', NULL, NULL, 1546187115, 1546187115),
('view-comment', 2, 'View Comment', NULL, NULL, 1525158040, 1525158040),
('view-content', 2, 'View Content', NULL, NULL, 1525158092, 1525158092),
('view-course', 2, 'View Course', NULL, NULL, 1546187182, 1546187182),
('view-document', 2, 'View Document', NULL, NULL, 1551191634, 1551191634),
('view-educational-stage', 2, 'View Educational Stage', NULL, NULL, 1546187253, 1546187253),
('view-employment', 2, 'View Employment', NULL, NULL, 1525158158, 1525158158),
('view-event', 2, 'View Event', NULL, NULL, 1525158284, 1525158284),
('view-feature', 2, 'View Feature', NULL, NULL, 1546187329, 1546187329),
('view-income', 2, 'View Income', NULL, NULL, 1546187416, 1546187416),
('view-lookup', 2, 'View Lookup', NULL, NULL, 1525158343, 1525158343),
('view-master', 2, 'View Master', NULL, NULL, 1525157402, 1551192249),
('view-measure', 2, 'View Measure', NULL, NULL, 1546187493, 1546187493),
('view-occupation', 2, 'View Occupation', NULL, NULL, 1546187563, 1546187563),
('view-office', 2, 'View Office', NULL, NULL, 1525158416, 1525158416),
('view-page', 2, 'View Page', NULL, NULL, 1525158499, 1525158499),
('view-page-type', 2, 'View Page Type', NULL, NULL, 1525158580, 1525158580),
('view-photo', 2, 'View Photo', NULL, NULL, 1525158689, 1525158689),
('view-pricing', 2, 'View Pricing', NULL, NULL, 1546187728, 1546187728),
('view-product', 2, 'View Product', NULL, NULL, 1546187033, 1546187033),
('view-product-type', 2, 'View Product Type', NULL, NULL, 1546191494, 1546191494),
('view-profile', 2, 'View Profile', NULL, NULL, 1525158752, 1525158752),
('view-quote', 2, 'View Quote', NULL, NULL, 1525158823, 1525158823),
('view-religion', 2, 'View Religion', NULL, NULL, 1546189021, 1546189021),
('view-residence', 2, 'View Residence', NULL, NULL, 1546189099, 1546189099),
('view-semester', 2, 'View Semester', NULL, NULL, 1551191733, 1551191733),
('view-staff', 2, 'View Staff', NULL, NULL, 1525158885, 1525158885),
('view-subscriber', 2, 'View Subscriber', NULL, NULL, 1525159091, 1525159091),
('view-theme', 2, 'View Theme', NULL, NULL, 1525159172, 1525159172),
('view-transaction', 2, 'View Transaction', NULL, NULL, 1525157471, 1525160397),
('view-transportation', 2, 'View Transportation', NULL, NULL, 1546189167, 1546189838);

-- --------------------------------------------------------

--
-- Table structure for table `tx_auth_item_child`
--

CREATE TABLE `tx_auth_item_child` (
  `parent` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  `child` varchar(64) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `tx_auth_item_child`
--

INSERT INTO `tx_auth_item_child` (`parent`, `child`) VALUES
('admin', 'create-academic-year'),
('admin', 'create-album'),
('admin', 'create-applicant'),
('admin', 'create-archive'),
('admin', 'create-author'),
('admin', 'create-blog'),
('admin', 'create-category'),
('admin', 'create-citizenship'),
('admin', 'create-comment'),
('admin', 'create-content'),
('admin', 'create-course'),
('admin', 'create-educational-stage'),
('admin', 'create-employment'),
('admin', 'create-event'),
('admin', 'create-feature'),
('admin', 'create-income'),
('admin', 'create-lookup'),
('admin', 'create-master'),
('admin', 'create-measure'),
('admin', 'create-occupation'),
('admin', 'create-office'),
('admin', 'create-page'),
('admin', 'create-page-type'),
('admin', 'create-photo'),
('admin', 'create-pricing'),
('admin', 'create-product'),
('admin', 'create-product-type'),
('admin', 'create-profile'),
('admin', 'create-quote'),
('admin', 'create-religion'),
('admin', 'create-residence'),
('admin', 'create-staff'),
('admin', 'create-subscriber'),
('admin', 'create-theme'),
('admin', 'create-transaction'),
('admin', 'create-transportation'),
('admin', 'delete-academic-year'),
('admin', 'delete-album'),
('admin', 'delete-applicant'),
('admin', 'delete-archive'),
('admin', 'delete-author'),
('admin', 'delete-blog'),
('admin', 'delete-category'),
('admin', 'delete-citizenship'),
('admin', 'delete-comment'),
('admin', 'delete-content'),
('admin', 'delete-course'),
('admin', 'delete-educational-stage'),
('admin', 'delete-employment'),
('admin', 'delete-event'),
('admin', 'delete-feature'),
('admin', 'delete-income'),
('admin', 'delete-lookup'),
('admin', 'delete-master'),
('admin', 'delete-measure'),
('admin', 'delete-occupation'),
('admin', 'delete-office'),
('admin', 'delete-page'),
('admin', 'delete-page-type'),
('admin', 'delete-photo'),
('admin', 'delete-pricing'),
('admin', 'delete-product'),
('admin', 'delete-product-type'),
('admin', 'delete-profile'),
('admin', 'delete-quote'),
('admin', 'delete-religion'),
('admin', 'delete-residence'),
('admin', 'delete-staff'),
('admin', 'delete-subscriber'),
('admin', 'delete-theme'),
('admin', 'delete-transaction'),
('admin', 'delete-transportation'),
('admin', 'guest'),
('admin', 'index-academic-year'),
('admin', 'index-album'),
('admin', 'index-applicant'),
('admin', 'index-archive'),
('admin', 'index-author'),
('admin', 'index-blog'),
('admin', 'index-category'),
('admin', 'index-citizenship'),
('admin', 'index-comment'),
('admin', 'index-content'),
('admin', 'index-course'),
('admin', 'index-educational-stage'),
('admin', 'index-employment'),
('admin', 'index-event'),
('admin', 'index-feature'),
('admin', 'index-income'),
('admin', 'index-lookup'),
('admin', 'index-master'),
('admin', 'index-measure'),
('admin', 'index-occupation'),
('admin', 'index-office'),
('admin', 'index-page'),
('admin', 'index-page-type'),
('admin', 'index-photo'),
('admin', 'index-pricing'),
('admin', 'index-product'),
('admin', 'index-product-type'),
('admin', 'index-profile'),
('admin', 'index-quote'),
('admin', 'index-religion'),
('admin', 'index-residence'),
('admin', 'index-staff'),
('admin', 'index-subscriber'),
('admin', 'index-theme'),
('admin', 'index-transaction'),
('admin', 'index-transportation'),
('admin', 'reguler'),
('admin', 'update-academic-year'),
('admin', 'update-album'),
('admin', 'update-applicant'),
('admin', 'update-archive'),
('admin', 'update-author'),
('admin', 'update-blog'),
('admin', 'update-category'),
('admin', 'update-citizenship'),
('admin', 'update-comment'),
('admin', 'update-content'),
('admin', 'update-course'),
('admin', 'update-educational-stage'),
('admin', 'update-employment'),
('admin', 'update-event'),
('admin', 'update-feature'),
('admin', 'update-income'),
('admin', 'update-lookup'),
('admin', 'update-master'),
('admin', 'update-measure'),
('admin', 'update-occupation'),
('admin', 'update-office'),
('admin', 'update-page'),
('admin', 'update-page-type'),
('admin', 'update-photo'),
('admin', 'update-pricing'),
('admin', 'update-product'),
('admin', 'update-product-type'),
('admin', 'update-profile'),
('admin', 'update-quote'),
('admin', 'update-religion'),
('admin', 'update-residence'),
('admin', 'update-staff'),
('admin', 'update-subscriber'),
('admin', 'update-theme'),
('admin', 'update-transaction'),
('admin', 'update-transportation'),
('admin', 'view-academic-year'),
('admin', 'view-album'),
('admin', 'view-applicant'),
('admin', 'view-archive'),
('admin', 'view-author'),
('admin', 'view-blog'),
('admin', 'view-category'),
('admin', 'view-citizenship'),
('admin', 'view-comment'),
('admin', 'view-content'),
('admin', 'view-course'),
('admin', 'view-educational-stage'),
('admin', 'view-employment'),
('admin', 'view-event'),
('admin', 'view-feature'),
('admin', 'view-income'),
('admin', 'view-lookup'),
('admin', 'view-master'),
('admin', 'view-measure'),
('admin', 'view-occupation'),
('admin', 'view-office'),
('admin', 'view-page'),
('admin', 'view-page-type'),
('admin', 'view-photo'),
('admin', 'view-pricing'),
('admin', 'view-product'),
('admin', 'view-product-type'),
('admin', 'view-profile'),
('admin', 'view-quote'),
('admin', 'view-religion'),
('admin', 'view-residence'),
('admin', 'view-staff'),
('admin', 'view-subscriber'),
('admin', 'view-theme'),
('admin', 'view-transaction'),
('admin', 'view-transportation'),
('create-master', 'create-academic-year'),
('create-master', 'create-album'),
('create-master', 'create-archive'),
('create-master', 'create-author'),
('create-master', 'create-category'),
('create-master', 'create-citizenship'),
('create-master', 'create-course'),
('create-master', 'create-document'),
('create-master', 'create-educational-stage'),
('create-master', 'create-employment'),
('create-master', 'create-event'),
('create-master', 'create-feature'),
('create-master', 'create-income'),
('create-master', 'create-measure'),
('create-master', 'create-occupation'),
('create-master', 'create-page'),
('create-master', 'create-page-type'),
('create-master', 'create-product-type'),
('create-master', 'create-quote'),
('create-master', 'create-religion'),
('create-master', 'create-residence'),
('create-master', 'create-semester'),
('create-master', 'create-staff'),
('create-master', 'create-transportation'),
('create-transaction', 'create-blog'),
('create-transaction', 'create-photo'),
('delete-master', 'delete-academic-year'),
('delete-master', 'delete-album'),
('delete-master', 'delete-archive'),
('delete-master', 'delete-author'),
('delete-master', 'delete-category'),
('delete-master', 'delete-citizenship'),
('delete-master', 'delete-content'),
('delete-master', 'delete-course'),
('delete-master', 'delete-document'),
('delete-master', 'delete-educational-stage'),
('delete-master', 'delete-employment'),
('delete-master', 'delete-event'),
('delete-master', 'delete-feature'),
('delete-master', 'delete-income'),
('delete-master', 'delete-measure'),
('delete-master', 'delete-occupation'),
('delete-master', 'delete-page'),
('delete-master', 'delete-page-type'),
('delete-master', 'delete-product-type'),
('delete-master', 'delete-quote'),
('delete-master', 'delete-religion'),
('delete-master', 'delete-residence'),
('delete-master', 'delete-semester'),
('delete-master', 'delete-staff'),
('delete-master', 'delete-subscriber'),
('delete-master', 'delete-transportation'),
('delete-transaction', 'delete-blog'),
('delete-transaction', 'delete-photo'),
('index-master', 'index-academic-year'),
('index-master', 'index-album'),
('index-master', 'index-archive'),
('index-master', 'index-author'),
('index-master', 'index-category'),
('index-master', 'index-citizenship'),
('index-master', 'index-content'),
('index-master', 'index-course'),
('index-master', 'index-document'),
('index-master', 'index-educational-stage'),
('index-master', 'index-employment'),
('index-master', 'index-event'),
('index-master', 'index-feature'),
('index-master', 'index-income'),
('index-master', 'index-lookup'),
('index-master', 'index-measure'),
('index-master', 'index-occupation'),
('index-master', 'index-page'),
('index-master', 'index-page-type'),
('index-master', 'index-photo'),
('index-master', 'index-product-type'),
('index-master', 'index-quote'),
('index-master', 'index-religion'),
('index-master', 'index-residence'),
('index-master', 'index-semester'),
('index-master', 'index-staff'),
('index-master', 'index-subscriber'),
('index-master', 'index-theme'),
('index-master', 'index-transportation'),
('index-transaction', 'index-blog'),
('index-transaction', 'index-photo'),
('reguler', 'create-applicant'),
('reguler', 'delete-applicant'),
('reguler', 'index-applicant'),
('reguler', 'update-applicant'),
('reguler', 'view-applicant'),
('update-master', 'update-academic-year'),
('update-master', 'update-album'),
('update-master', 'update-archive'),
('update-master', 'update-author'),
('update-master', 'update-category'),
('update-master', 'update-citizenship'),
('update-master', 'update-course'),
('update-master', 'update-document'),
('update-master', 'update-educational-stage'),
('update-master', 'update-employment'),
('update-master', 'update-event'),
('update-master', 'update-feature'),
('update-master', 'update-income'),
('update-master', 'update-measure'),
('update-master', 'update-occupation'),
('update-master', 'update-office'),
('update-master', 'update-page'),
('update-master', 'update-page-type'),
('update-master', 'update-product-type'),
('update-master', 'update-profile'),
('update-master', 'update-quote'),
('update-master', 'update-religion'),
('update-master', 'update-residence'),
('update-master', 'update-semester'),
('update-master', 'update-staff'),
('update-master', 'update-transportation'),
('update-transaction', 'update-blog'),
('update-transaction', 'update-photo'),
('view-master', 'view-academic-year'),
('view-master', 'view-album'),
('view-master', 'view-archive'),
('view-master', 'view-author'),
('view-master', 'view-category'),
('view-master', 'view-citizenship'),
('view-master', 'view-content'),
('view-master', 'view-course'),
('view-master', 'view-document'),
('view-master', 'view-educational-stage'),
('view-master', 'view-employment'),
('view-master', 'view-event'),
('view-master', 'view-feature'),
('view-master', 'view-income'),
('view-master', 'view-measure'),
('view-master', 'view-occupation'),
('view-master', 'view-office'),
('view-master', 'view-page'),
('view-master', 'view-product-type'),
('view-master', 'view-profile'),
('view-master', 'view-quote'),
('view-master', 'view-religion'),
('view-master', 'view-residence'),
('view-master', 'view-semester'),
('view-master', 'view-staff'),
('view-master', 'view-theme'),
('view-master', 'view-transportation'),
('view-transaction', 'view-blog'),
('view-transaction', 'view-photo');

-- --------------------------------------------------------

--
-- Table structure for table `tx_auth_rule`
--

CREATE TABLE `tx_auth_rule` (
  `name` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  `data` blob DEFAULT NULL,
  `created_at` int(11) DEFAULT NULL,
  `updated_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tx_blog`
--

CREATE TABLE `tx_blog` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `author_id` int(11) DEFAULT NULL,
  `title` varchar(150) NOT NULL,
  `cover` varchar(300) DEFAULT NULL,
  `url` varchar(300) DEFAULT NULL,
  `content` longtext NOT NULL,
  `description` longtext DEFAULT NULL,
  `tags` text DEFAULT NULL,
  `month_period` varchar(6) DEFAULT NULL,
  `publish_status` int(11) NOT NULL,
  `pinned_status` int(11) DEFAULT NULL,
  `view_counter` int(11) DEFAULT NULL,
  `rating` float DEFAULT NULL,
  `date_issued` int(11) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tx_blog`
--

INSERT INTO `tx_blog` (`id`, `category_id`, `author_id`, `title`, `cover`, `url`, `content`, `description`, `tags`, `month_period`, `publish_status`, `pinned_status`, `view_counter`, `rating`, `date_issued`, `create_time`, `update_time`, `create_by`, `update_by`, `verlock`) VALUES
(1, 1, 1, 'PSB 2019-2020', NULL, NULL, '<ol>\r\n	<li><strong>SYARAT-SYARAT PENDAFTARAN</strong></li>\r\n</ol>\r\n\r\n<p>1. Beragama Islam</p>\r\n\r\n<p>2. Nilai Raport SMP/MTs (Pelajaran Agama, Bahasa Indonesia, Bahasa Inggris, Matematika dan IPA) dari semester 3, 4 dan 5 rata-rata minimal 72,00</p>\r\n\r\n<p>3. Foto copy Buku Raport SMP/MTs semester 3, 4 dan 5.</p>\r\n\r\n<p>4. Bagi siswa yang juara I , II dan III Olimpiade sains, tingkat Kab/Kota, Provinsi atau Nasional dibebaskan Tes Tulis dengan memperlihatkan sertifikat juaranya (asli dan foto Copy)</p>\r\n\r\n<p>5. Bagi siswa yang juara I Olimpiade sains tingkat Provinsi akan mendapatkan diskon dana Komite 100%, dan siswa yang juara I tingkat Kab/Kota akan mendapatkan diskon dana Komite 50%.</p>\r\n\r\n<p>6. Siswa yang Ranking I kelas, Juara MTQ kab/kota/Provinsi, Tahfiz 10 juz diberikan BEBAS Tes Tulis (sertakan sertifikat)</p>\r\n\r\n<p>7. Mengisi formulir pendaftaran secara online</p>\r\n\r\n<p>8. Mampu membaca Al- Quran dengan baik dan benar</p>\r\n\r\n<p>9. Memiliki kemampuan dasar berbahasa Inggris</p>\r\n\r\n<p>10. Berbadan sehat, tidak cacat fisik yang dapat mengganggu proses belajar</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<ol start=\"2\">\r\n	<li><strong>WAKTU DAN TEMPAT PENDAFTARAN</strong></li>\r\n</ol>\r\n\r\n<p>1. Pendaftaran mulai tanggal 1 s.d 9 Maret 2019 dengan mengisi fomulir pendaftaran secara online melalui website<a href=\"https://psb.smanmba.sch.id/\" rel=\"nofollow\">https://psb.smanmba.sch.id</a>&nbsp;dan dapat juga pendaftaran di Kampus SMA Negeri Modal Bangsa Arun. Jln.Bontang Komplek Perumahan PT. PAG, Batuphat, Lhokseumawe ( pukul 08.30 s.d 16.00 WIB ).</p>\r\n\r\n<p>2. Tes Tahap I ( Ujian Tulis /Akademik ) dilaksanakan pada hari Minggu tanggal 10 Maret 2019, peserta tes wajib menggunakan seragam sekolah asal.</p>\r\n\r\n<p>3. Pengumuman Tes Tahap I akan diinformasikan saat Tes Tahap I.</p>\r\n\r\n<p>4. Tes Tahap II ( Wawancara dan Kesehatan ) akan diinformasikan saat Tes Tahap I</p>\r\n\r\n<p>5. Pengumuman Tes Tahap-II akan diinformasikan saat Tes Tahap II</p>\r\n\r\n<p>6. Pendaftaran ulang dan Tes Psikotes akan diinformasikan pada saat Pengumuman hasil Tes Tahap II (Pengumuman Kelulusan).</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<ol start=\"3\">\r\n	<li><strong>ADM PENGAMBILAN KARTU PESERTA PPDB</strong></li>\r\n</ol>\r\n\r\n<p>1. Mengisi Formulir Pendaftaran secara online (<a href=\"https://psb.smanmba.sch.id/\" rel=\"nofollow\">https://psb.smanmba.sch.id</a>)</p>\r\n\r\n<p>2. Memperlihatkan rapor asli SMP/MTs atau yang sederajat.</p>\r\n\r\n<p>3. Surat keterangan dari Kepala Sekolah yang menyatakan pendaftar sebagai calon peserta UN 2019 dilengkapi dengan Nomor Peserta UN dan NISN.</p>\r\n\r\n<p>4. Foto copy Sertifikat Juara I,II &amp; III Olimpiade tingkat kota, provinsi atau nasional.</p>\r\n\r\n<p>5. Pasfoto Warna ukuran 3 x 4 cm, 2 lembar (latar merah)</p>\r\n\r\n<p>6. Bahan yang tersebut pada poin c, d, e dimasukkan dalam Map Merah (laki-laki) dan Map Kuning (perempuan).</p>\r\n\r\n<p>7. Berkas yang sudah diserahkan ke panitia menjadi milik Panitia Penerima Peserta Didik Baru SMA Negeri Modal Bangsa Arun dan tidak dapat dikembalikan.</p>\r\n\r\n<p>8. Ketentuan lainnya dapat ditanyakan pada waktu pendaftaran.</p>\r\n', 'PSB 2019-2020', 'psb', '032019', 7, 2, 2, NULL, 1551589200, 1551601251, 1564897188, 1, NULL, 3);

-- --------------------------------------------------------

--
-- Table structure for table `tx_category`
--

CREATE TABLE `tx_category` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `label` varchar(20) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `time_line` int(11) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tx_category`
--

INSERT INTO `tx_category` (`id`, `title`, `label`, `sequence`, `description`, `time_line`, `create_time`, `update_time`, `create_by`, `update_by`, `verlock`) VALUES
(1, 'Informasi', NULL, 1, '-', 2, 1527784489, 1551601193, 1, 1, 5);

-- --------------------------------------------------------

--
-- Table structure for table `tx_comment`
--

CREATE TABLE `tx_comment` (
  `id` int(11) NOT NULL,
  `blog_id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL COMMENT 'author',
  `email` varchar(100) DEFAULT NULL,
  `url` varchar(100) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `category_status` int(11) NOT NULL,
  `publish_status` int(11) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `tx_counter`
--

CREATE TABLE `tx_counter` (
  `id` varchar(8) NOT NULL,
  `counter` int(11) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tx_counter`
--

INSERT INTO `tx_counter` (`id`, `counter`, `create_time`, `update_time`, `create_by`, `update_by`, `verlock`) VALUES
('19', 2, 1551321689, 1551370567, NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tx_course`
--

CREATE TABLE `tx_course` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tx_course`
--

INSERT INTO `tx_course` (`id`, `title`, `sequence`, `description`, `create_time`, `update_time`, `create_by`, `update_by`, `verlock`) VALUES
(1, 'Pendidikan Agama', 1, '', 1546140159, 1546140159, 1, 1, 0),
(2, 'Bahasa Indonesia', 2, '', 1546140247, 1546140247, 1, 1, 0),
(3, 'Bahasa Inggris', 3, '', 1546140260, 1546140260, 1, 1, 0),
(4, 'Matematika', 4, '', 1546140276, 1546140276, 1, 1, 0),
(5, 'IPA', 5, 'Mapel SMP, untuk penerimaan siswa di SMA', 1546140302, 1546140302, 1, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tx_customer`
--

CREATE TABLE `tx_customer` (
  `id` int(11) NOT NULL,
  `area_id` int(11) DEFAULT NULL,
  `village_id` int(11) DEFAULT NULL,
  `customer_number` varchar(10) DEFAULT NULL,
  `identity_number` varchar(50) DEFAULT NULL,
  `title` varchar(50) DEFAULT NULL,
  `gender_status` int(11) DEFAULT NULL,
  `address` tinytext DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `date_issued` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tx_dashblock`
--

CREATE TABLE `tx_dashblock` (
  `id` int(11) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL DEFAULT '',
  `actions` text DEFAULT NULL,
  `weight` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `status` tinyint(4) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `tx_employment`
--

CREATE TABLE `tx_employment` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `sequence` tinyint(4) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tx_employment`
--

INSERT INTO `tx_employment` (`id`, `title`, `description`, `sequence`, `create_time`, `update_time`, `create_by`, `update_by`, `verlock`) VALUES
(2, 'Administrasi', '-', NULL, 1441114705, 1441114705, 1, NULL, 0),
(3, 'Guru', '-', NULL, 1441114738, 1441114738, 1, NULL, 0),
(4, 'Siswa', '-', NULL, 1441638718, 1441638718, 1, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tx_event`
--

CREATE TABLE `tx_event` (
  `id` int(11) NOT NULL,
  `title` varchar(200) DEFAULT NULL,
  `date_start` int(11) DEFAULT NULL,
  `date_end` int(11) DEFAULT NULL,
  `location` tinytext DEFAULT NULL,
  `description` text DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `tx_feature`
--

CREATE TABLE `tx_feature` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `label` varchar(100) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tx_feature`
--

INSERT INTO `tx_feature` (`id`, `title`, `icon`, `label`, `content`, `description`, `create_time`, `update_time`, `create_by`, `update_by`, `verlock`) VALUES
(1, 'Free customisation', '<i class=\"fa fa-gift\"></i>', '', '', 'At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium', 1542433717, 1544972074, 1, 1, 3),
(2, '24 hour support', '<i class=\"fa fa-inbox\"></i>', '', '', 'Umum', 1542897527, 1544972115, 1, 1, 1),
(3, '10 GB Disckspace', '<i class=\"fa fa-globe\"></i>', NULL, NULL, 'Umum', 1544972511, 1544972511, 1, 1, 0),
(4, 'Cloud Storage', '<i class=\"fa fa-cloud-upload\"></i>', NULL, NULL, '-', 1544972537, 1544972537, 1, 1, 0),
(5, 'Online Protection', '<i class=\"fa fa-umbrella\"></i>', NULL, NULL, '-', 1544972560, 1544972560, 1, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tx_import_attribute`
--

CREATE TABLE `tx_import_attribute` (
  `id` int(11) NOT NULL,
  `import_data_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL COMMENT 'column title',
  `column_index` int(11) DEFAULT NULL,
  `conversion` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tx_import_attribute`
--

INSERT INTO `tx_import_attribute` (`id`, `import_data_id`, `title`, `column_index`, `conversion`, `description`, `create_time`, `update_time`, `create_by`, `update_by`, `verlock`) VALUES
(1, 1, 'id', 0, 1, '', 1523769614, 1528653903, 1, 1, 7),
(2, 1, 'category_id', 2, 1, '', 1523769614, 1528653903, 1, 1, 7),
(3, 1, 'author_id', 1, 1, '', 1523769614, 1528653903, 1, 1, 7),
(4, 1, 'title', 3, 1, '', 1523769614, 1528653903, 1, 1, 7),
(5, 1, 'cover', 4, 1, '', 1523769614, 1528653903, 1, 1, 7),
(6, 1, 'url', 5, 1, '', 1523769614, 1528653903, 1, 1, 7),
(7, 1, 'content', 6, 14, '', 1523769614, 1528653903, 1, 1, 7),
(8, 1, 'description', 7, 14, '', 1523769614, 1528653903, 1, 1, 7),
(9, 1, 'tags', 8, 1, '', 1523769614, 1528653903, 1, 1, 7),
(10, 1, 'publish_status', 9, 4, '', 1523769614, 1528653903, 1, 1, 7),
(11, 1, 'pinned_status', 11, 4, '', 1523769614, 1528653903, 1, 1, 7),
(12, 1, 'view_counter', 12, 1, '', 1523769614, 1528653903, 1, 1, 7),
(13, 1, 'rating', 13, 1, '', 1523769614, 1528653903, 1, 1, 7),
(14, 1, 'date_issued', 14, 1, '', 1523769614, 1528653903, 1, 1, 7),
(15, 1, 'create_time', 14, 1, '', 1523769614, 1528653903, 1, 1, 7),
(16, 1, 'update_time', 15, 1, '', 1523769614, 1528653903, 1, 1, 7),
(17, 1, 'create_by', 16, 1, '', 1523769614, 1528653903, 1, 1, 7),
(18, 1, 'update_by', 17, 1, '', 1523769614, 1528653903, 1, 1, 7);

-- --------------------------------------------------------

--
-- Table structure for table `tx_import_data`
--

CREATE TABLE `tx_import_data` (
  `id` int(11) NOT NULL,
  `modul_type` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `row_start` int(11) DEFAULT NULL,
  `row_end` int(11) DEFAULT NULL,
  `file_name` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tx_import_data`
--

INSERT INTO `tx_import_data` (`id`, `modul_type`, `title`, `row_start`, `row_end`, `file_name`, `description`, `create_time`, `update_time`, `create_by`, `update_by`, `verlock`) VALUES
(1, 17, 'blog.xlsx', 1, 100, 'SCcCrBw2APTWedwO6VJNZO4Hv8HXXTUf.xlsx', '-', 1523769614, 1528654029, 1, 1, 21);

-- --------------------------------------------------------

--
-- Table structure for table `tx_lookup`
--

CREATE TABLE `tx_lookup` (
  `id` int(11) NOT NULL,
  `title` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `token` varchar(5) COLLATE utf8_unicode_ci DEFAULT NULL,
  `category` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `editable` tinyint(4) DEFAULT NULL,
  `description` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `tx_lookup`
--

INSERT INTO `tx_lookup` (`id`, `title`, `token`, `category`, `sequence`, `editable`, `description`, `create_time`, `update_time`, `create_by`, `update_by`, `verlock`) VALUES
(1, 'NA', 'XNA', 'NA', 0, 0, 'Not Available', NULL, NULL, NULL, NULL, 0),
(2, 'No', 'XNO', 'YesNo', 0, 0, '-', NULL, NULL, NULL, NULL, 0),
(3, 'Yes', 'YES', 'YesNo', 1, 0, '', NULL, NULL, NULL, NULL, 0),
(4, 'Private', 'PRI', 'PrivatePublic', 0, 0, '-', NULL, NULL, NULL, NULL, 0),
(5, 'Public', 'PBC', 'PrivatePublic', 1, 0, '-', NULL, NULL, NULL, NULL, 0),
(6, 'Draft', 'DRF', 'DraftPublish', 0, 0, '-', NULL, NULL, NULL, NULL, 0),
(7, 'Publish', 'PBH', 'DraftPublish', 1, 0, '-', NULL, NULL, NULL, NULL, 0),
(8, 'Approved', 'APR', 'Approval', 0, 0, '-', NULL, NULL, NULL, NULL, 0),
(9, 'Rejected', 'REJ', 'Approval', 1, 0, '-', NULL, NULL, NULL, NULL, 0),
(10, 'Pending', 'PEN', 'Approval', 2, 0, '-', NULL, NULL, NULL, NULL, 0),
(11, 'Male', 'MLE', 'Gender', 0, 0, '-', NULL, NULL, NULL, NULL, 0),
(12, 'Female', 'FML', 'Gender', 1, 0, '-', NULL, NULL, NULL, NULL, 0),
(13, 'Blog', 'BLG', 'CommentCategory', 0, 0, '-', 1513358918, 1513358918, 1, 1, 0),
(14, 'Picture', 'PCT', 'CommentCategory', 1, 0, '-', 1513359156, 1513359156, 1, 1, 0),
(15, 'Kandung', 'CBL', 'ChildStatus', 0, 0, 'Biological Children', 1546698954, 1546698954, 1, 1, 0),
(16, 'Anak Tiri', 'STE', 'ChildStatus', 1, 0, '-', 1546699109, 1546699109, 1, 1, 0),
(17, 'Anak Angkat', 'ADP', 'ChildStatus', 2, 0, '-', 1546699143, 1546699143, 1, 1, 0),
(18, 'Darah A', 'BTA', 'BloodType', 0, 0, '', 1546699178, 1546700958, 1, 1, 1),
(19, 'Darah B', 'BTB', 'BloodType', 1, 0, '', 1546699201, 1546699201, 1, 1, 0),
(20, 'Darah AB', 'BTX', 'BloodType', 3, 0, '-', 1546700989, 1546700989, 1, 1, 0),
(21, 'Darah O', 'BTO', 'BloodType', 3, 0, '', 1546701060, 1546701060, 1, 1, 0),
(22, 'Ayah', 'TPF', 'TuitionPayer', 0, 0, '', 1546704275, 1546704275, 1, 1, 0),
(23, 'Ibu', 'TPM', 'TuitionPayer', 1, 0, '', 1546704291, 1546704291, 1, 1, 0),
(24, 'Wali', 'TPW', 'TuitionPayer', 2, 0, '', 1546704307, 1546704307, 1, 1, 0),
(25, 'Mandiri', 'TPD', 'TuitionPayer', 3, 0, '', 1546704325, 1546704325, 1, 1, 0),
(26, 'Negeri', 'SNT', 'SchoolStatus', 0, 0, '', 1546705966, 1546705966, 1, 1, 0),
(27, 'Swasta', 'SST', 'SchoolStatus', 1, 0, '', 1546705976, 1546705976, 1, 1, 0),
(28, 'Ayah', 'FFA', 'FamilyType', 0, 0, '', 1547820999, 1547820999, 1, 1, 0),
(29, 'Ibu', 'FMO', 'FamilyType', 1, 0, '', 1547821018, 1547821018, 1, 1, 0),
(30, 'Wali', 'FGU', 'FamilyType', 2, 0, '', 1547821089, 1547821089, 1, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tx_measure`
--

CREATE TABLE `tx_measure` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tx_measure`
--

INSERT INTO `tx_measure` (`id`, `title`, `description`, `create_time`, `update_time`, `create_by`, `update_by`, `verlock`) VALUES
(1, 'Per Tahun', '-', 1541603176, 1544973329, 1, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tx_migration`
--

CREATE TABLE `tx_migration` (
  `version` varchar(180) NOT NULL,
  `apply_time` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tx_migration`
--

INSERT INTO `tx_migration` (`version`, `apply_time`) VALUES
('Da\\User\\Migration\\m000000_000001_create_user_table', 1507740966),
('Da\\User\\Migration\\m000000_000002_create_profile_table', 1507740968),
('Da\\User\\Migration\\m000000_000003_create_social_account_table', 1507740970),
('Da\\User\\Migration\\m000000_000004_create_token_table', 1507740972),
('Da\\User\\Migration\\m000000_000005_add_last_login_at', 1507740973),
('Da\\User\\Migration\\m000000_000006_add_two_factor_fields', 1514392155),
('m140506_102106_rbac_init', 1507741269),
('m170907_052038_rbac_add_index_on_auth_assignment_user_id', 1514392156);

-- --------------------------------------------------------

--
-- Table structure for table `tx_note`
--

CREATE TABLE `tx_note` (
  `id` int(11) NOT NULL,
  `note_type_id` int(11) DEFAULT NULL,
  `staff_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `date_issued` int(11) DEFAULT NULL,
  `date_due` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tx_note_type`
--

CREATE TABLE `tx_note_type` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tx_notification`
--

CREATE TABLE `tx_notification` (
  `id` bigint(11) NOT NULL,
  `notification_type` int(11) DEFAULT NULL,
  `reference` int(11) DEFAULT NULL,
  `url` varchar(200) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `notify_from` varchar(100) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `approval_status` int(11) DEFAULT NULL,
  `read_status` tinyint(4) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `tx_office`
--

CREATE TABLE `tx_office` (
  `id` int(11) NOT NULL,
  `token` varchar(5) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `phone_number` varchar(100) DEFAULT NULL,
  `fax_number` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `web` varchar(100) DEFAULT NULL,
  `address` varchar(100) DEFAULT NULL,
  `latitude` varchar(100) DEFAULT NULL,
  `longitude` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tx_office`
--

INSERT INTO `tx_office` (`id`, `token`, `title`, `phone_number`, `fax_number`, `email`, `web`, `address`, `latitude`, `longitude`, `description`, `create_time`, `update_time`, `create_by`, `update_by`, `verlock`) VALUES
(1, '007', 'SMAN Modal Bangsa Arun', '0645 65 3247,3248,3249', '0645 65 3342 ', 'tatausaha@modalbangsaarun.sch.id', 'www.modalbangsaarun.sch.id', 'Jl Bontang Komplek Perumahan PT. Perta Arun Gas', '5.210698', '97.056603', 'Suspendisse mollis neque augue, vitae malesuada mi dictum quis. Ut mollis purus vel orci aliquam sagittis. Aliquam erat volutpat. ', 1430536627, 1523106090, 1, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tx_page`
--

CREATE TABLE `tx_page` (
  `id` int(11) NOT NULL,
  `page_type_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `content` text DEFAULT NULL,
  `view_counter` int(11) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tx_page`
--

INSERT INTO `tx_page` (`id`, `page_type_id`, `title`, `sequence`, `description`, `content`, `view_counter`, `create_time`, `update_time`, `create_by`, `update_by`, `verlock`) VALUES
(1, 1, 'Pramuka', 0, '-', '<p><strong>Materi Pramuka</strong>&nbsp;kali ini sangat sederhana sekali, karena sahabat-sahabat pramuka di seluruh Nusantara pasti secara umum telah mengetahuinya, sehingga postingan kali ini hanya berfungsi sebagai feedback (umpan balik) dari ilmu-ilmu pramuka yang telah diketahui, khusus para pembina mungkin saja dapat memberikan masukkan sebagai penambahan relevansi yang lebih baik.</p>\r\n\r\n<p>Berikut Beberapa Kegiatan Pramuka yang ada berdasarkan golongan keanggotaan.</p>\r\n\r\n<p><img alt=\"\" src=\"/application/yii2-esblog13/backend/web/uploads/page/sBtOJi5RBka4Q40J.jpg\" style=\"height:265px; width:420px\" /></p>\r\n', 38, 1515915714, 1528646596, 1, 1, 39);

-- --------------------------------------------------------

--
-- Table structure for table `tx_page_type`
--

CREATE TABLE `tx_page_type` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tx_page_type`
--

INSERT INTO `tx_page_type` (`id`, `title`, `sequence`, `description`, `create_time`, `update_time`, `create_by`, `update_by`, `verlock`) VALUES
(1, 'Umum', 0, '-', 1515915159, 1515915159, 1, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tx_photo`
--

CREATE TABLE `tx_photo` (
  `id` int(11) NOT NULL,
  `album_id` int(11) NOT NULL,
  `title` varchar(200) DEFAULT NULL,
  `file_name` varchar(200) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `url` varchar(500) DEFAULT NULL,
  `thumb` varchar(500) DEFAULT NULL,
  `size` int(11) DEFAULT NULL,
  `mime_type` varchar(20) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `tx_pricing`
--

CREATE TABLE `tx_pricing` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `price` decimal(18,2) DEFAULT NULL,
  `quantity` decimal(18,2) DEFAULT NULL,
  `measure_id` int(11) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `total` decimal(18,2) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tx_pricing_detail`
--

CREATE TABLE `tx_pricing_detail` (
  `id` int(11) NOT NULL,
  `pricing_id` int(11) DEFAULT NULL,
  `feature_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `available_status` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tx_product`
--

CREATE TABLE `tx_product` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `product_type_id` int(11) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `cover` varchar(300) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tx_product_feature`
--

CREATE TABLE `tx_product_feature` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `feature_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tx_product_feature`
--

INSERT INTO `tx_product_feature` (`id`, `product_id`, `feature_id`, `title`, `sequence`, `description`, `create_time`, `update_time`, `create_by`, `update_by`, `verlock`) VALUES
(1, NULL, 1, 'Free customisation', 1, 'At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium', 1545841156, 1545841156, 1, 1, 0),
(2, NULL, 2, '24 hour support', 2, 'Umum', 1545841156, 1545841156, 1, 1, 0),
(3, NULL, 3, '10 GB Disckspace', 3, 'Umum', 1545841156, 1545841156, 1, 1, 0),
(4, NULL, 4, 'Cloud Storage', 4, '-', 1545841156, 1545841156, 1, 1, 0),
(5, NULL, 5, 'Online Protection', 5, '-', 1545841156, 1545841156, 1, 1, 0),
(6, NULL, 1, 'Free customisation', 1, 'At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium', 1545841390, 1545841390, 1, 1, 0),
(7, NULL, 2, '24 hour support', 2, 'Umum', 1545841390, 1545841390, 1, 1, 0),
(8, NULL, 3, '10 GB Disckspace', 3, 'Umum', 1545841390, 1545841390, 1, 1, 0),
(9, NULL, 4, 'Cloud Storage', 4, '-', 1545841390, 1545841390, 1, 1, 0),
(10, NULL, 5, 'Online Protection', 5, '-', 1545841390, 1545841390, 1, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tx_product_image`
--

CREATE TABLE `tx_product_image` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `file_name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tx_product_type`
--

CREATE TABLE `tx_product_type` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tx_product_type`
--

INSERT INTO `tx_product_type` (`id`, `title`, `description`, `create_time`, `update_time`, `create_by`, `update_by`, `verlock`) VALUES
(3, 'Profile', '-', 1541603308, 1542895956, 1, 1, 1),
(4, 'Landing Page', '', 1542895974, 1542895974, 1, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tx_profile`
--

CREATE TABLE `tx_profile` (
  `user_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `public_email` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `gravatar_email` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `gravatar_id` varchar(32) COLLATE utf8_unicode_ci DEFAULT NULL,
  `location` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `website` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `timezone` varchar(40) COLLATE utf8_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `file_name` varchar(200) COLLATE utf8_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `tx_profile`
--

INSERT INTO `tx_profile` (`user_id`, `name`, `public_email`, `gravatar_email`, `gravatar_id`, `location`, `website`, `timezone`, `bio`, `file_name`) VALUES
(1, 'Nanta Es', 'ombakrinai@gmail.com', '', 'd41d8cd98f00b204e9800998ecf8427e', 'Lhokseumawe', 'https://escyber.com/', NULL, '-', 'DBv6ptTbTKuTM6QtftkuLlQrikiL-3l9.JPG'),
(4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tx_quote`
--

CREATE TABLE `tx_quote` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `source` varchar(100) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `tx_ranking`
--

CREATE TABLE `tx_ranking` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `minimum` int(11) DEFAULT NULL COMMENT 'minimum post',
  `label` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `file_name` varchar(100) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tx_ranking`
--

INSERT INTO `tx_ranking` (`id`, `title`, `sequence`, `minimum`, `label`, `description`, `file_name`, `create_time`, `update_time`, `create_by`, `update_by`, `verlock`) VALUES
(1, 'VIP', 1, 1, NULL, 'Reserved', NULL, 1532260395, 1532260395, 1, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tx_religion`
--

CREATE TABLE `tx_religion` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tx_religion`
--

INSERT INTO `tx_religion` (`id`, `title`, `description`, `create_time`, `update_time`, `create_by`, `update_by`, `verlock`) VALUES
(1, 'Islam', '-', 1551289232, 1551289232, 1, 1, 0),
(2, 'Kristen Protestan', '-', 1551289249, 1551289249, 1, 1, 0),
(3, 'Kristen Katolik', '-', 1551289256, 1551289256, 1, 1, 0),
(4, 'Hindu', '-', 1551289265, 1551289265, 1, 1, 0),
(5, 'Budha', '-', 1551289271, 1551289271, 1, 1, 0),
(6, 'Konghucu', '', 1551289305, 1551289305, 1, 1, 0),
(7, 'Lainnya', '', 1551289340, 1551289340, 1, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tx_residence`
--

CREATE TABLE `tx_residence` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tx_residence`
--

INSERT INTO `tx_residence` (`id`, `title`, `description`, `create_time`, `update_time`, `create_by`, `update_by`, `verlock`) VALUES
(1, 'Bersama Orang Tua', '-', 1551289378, 1551289378, 1, 1, 0),
(2, 'Bersama Wali', '-', 1551289383, 1551289383, 1, 1, 0),
(3, 'Kos', '-', 1551289389, 1551289389, 1, 1, 0),
(4, 'Asrama', '-', 1551289392, 1551289392, 1, 1, 0),
(5, 'Panti Asuhan', '', 1551289410, 1551289410, 1, 1, 0),
(6, 'Lainnya', '', 1551289415, 1551289415, 1, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tx_semester`
--

CREATE TABLE `tx_semester` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tx_semester`
--

INSERT INTO `tx_semester` (`id`, `title`, `description`, `create_time`, `update_time`, `create_by`, `update_by`, `verlock`) VALUES
(1, 'Semester III', '', 1548081285, 1548081285, 1, 1, 0),
(2, 'Semester IV', '', 1548081380, 1548081380, 1, 1, 0),
(3, 'Semester V', '', 1548081392, 1548081392, 1, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tx_session`
--

CREATE TABLE `tx_session` (
  `id` char(32) NOT NULL,
  `expire` int(11) DEFAULT NULL,
  `data` longblob DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `tx_social_account`
--

CREATE TABLE `tx_social_account` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `provider` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `client_id` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `code` varchar(32) COLLATE utf8_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `username` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `data` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tx_staff`
--

CREATE TABLE `tx_staff` (
  `id` int(11) NOT NULL,
  `employment_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `identity_number` varchar(100) DEFAULT NULL,
  `phone_number` varchar(50) DEFAULT NULL,
  `gender_lookup` int(11) DEFAULT NULL,
  `address` tinytext DEFAULT NULL,
  `file_name` varchar(200) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `google_plus` varchar(100) DEFAULT NULL,
  `instagram` varchar(100) DEFAULT NULL,
  `facebook` varchar(100) DEFAULT NULL,
  `twitter` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tx_staff`
--

INSERT INTO `tx_staff` (`id`, `employment_id`, `title`, `identity_number`, `phone_number`, `gender_lookup`, `address`, `file_name`, `email`, `google_plus`, `instagram`, `facebook`, `twitter`, `description`, `create_time`, `update_time`, `create_by`, `update_by`, `verlock`) VALUES
(1, 3, 'Mikel Andrews', '1234567890', '081 888 990077', 11, 'Donec non dignissim eros. Mauris faucibus turpis volutpat sagittis rhoncus. Pellentesque et rhoncus sapien, sed ullamcorper justo.', 'N7YtH-CW-N6jM_KfA7MkD0xjdkc-ih75.jpg', 'mike@andrew.com', 'http://localhost/application/yii2-esblog13/web', 'http://localhost/application/yii2-esblog13/web', '', '', 'Kepala Sekolah', 1511799015, 1528212677, 1, 1, 4),
(2, 3, 'Natasha Kolnikova', '0987654321', '081 888 123456', 12, 'Donec non dignissim eros. Mauris faucibus turpis volutpat sagittis rhoncus. Pellentesque et rhoncus sapien, sed ullamcorper justo.', 'Q1_Irm4HnrUfUpTOqBy3fFTVs53PheWC.jpg', 'natasha@kolnikova', '', 'http://localhost/application/yii2-esblog13/web', 'http://localhost/application/yii2-esblog13/web', '', 'Guru Bahasa Indonesia', 1511799269, 1528212684, 1, 1, 1),
(3, 2, 'Sasha Elli', '1234509876', '081 222 44 5673', 12, 'Donec non dignissim eros. Mauris faucibus turpis volutpat sagittis rhoncus. Pellentesque et rhoncus sapien, sed ullamcorper justo.\r\n\r\n', 'scAZiivNNRAX10qPJ2SKlp-j0Mj2cxjm.jpg', 'sasha@eli', '', '', 'http://localhost/application/yii2-esblog13/web', 'http://localhost/application/yii2-esblog13/web', 'Staff Tata Usaha\r\n', 1511799388, 1528212692, 1, 1, 1),
(4, 3, 'Mariah Syifa Salsabila', '', '', 12, '', 'S4E9kdOToKDBpOEu48WuVy30FAHtEAFu.jpg', '', '', '', '', '', 'MBA 16', 1528136205, 1528212705, 1, 1, 2),
(5, 4, 'Nadia Alvya Djaelani', '', '', 12, '', 'W_kwgD0egzTWi9p3eUBmQJ1FzjoC5p3p.jpg', '', '', '', '', '', 'MBA 16', 1528136224, 1528212711, 1, 1, 2),
(6, 3, 'Mariah Syifa Salsabila', '', '', 12, '', 'WJ7oJTzE73ZUPq84gKeY1uVAvXWdrX5-.jpg', '', '', '', '', '', '', 1528284554, 1528284554, 1, 1, 0),
(7, 4, 'Nadia Alvya Djaelani', '', '', 12, '', 'J_fLwzZqUx55Bu0pQwI7kC2c4zb9sWej.jpg', '', '', '', '', '', '', 1528284575, 1528284575, 1, 1, 0),
(8, 2, 'Nadia Alvya Djaelani', '', '', 12, '', 'gDzMxRbgqp1tIM_k7vMaqq4vS4C32A7k.jpg', '', '', '', '', '', '', 1528284593, 1528284593, 1, 1, 0),
(9, 3, 'Nadia Alvya Djaelani', '', '', 12, '', '0R8GiqO77fW8M9uvVLY-aZQgDQyuFWPb.jpg', '', '', '', '', '', '', 1528284611, 1528284611, 1, 1, 0),
(10, 4, 'Nadia Alvya Djaelani', '', '', 12, '', 'A_hdpW-_RlRynqaaVyXBaN_1rQF3T2eP.jpg', '', '', '', '', '', '', 1528284633, 1528284633, 1, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tx_subscriber`
--

CREATE TABLE `tx_subscriber` (
  `id` int(11) NOT NULL,
  `title` varchar(30) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `active_status` int(11) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tx_tag`
--

CREATE TABLE `tx_tag` (
  `id` int(11) NOT NULL,
  `tag_name` varchar(150) NOT NULL,
  `frequency` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tx_tag`
--

INSERT INTO `tx_tag` (`id`, `tag_name`, `frequency`) VALUES
(1, 'psb', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tx_theme`
--

CREATE TABLE `tx_theme` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tx_theme`
--

INSERT INTO `tx_theme` (`id`, `title`, `description`, `create_time`, `update_time`, `create_by`, `update_by`, `verlock`) VALUES
(1, 'Global', 'Dipakai di semua halaman', 1512226913, 1512226962, 1, 1, 0),
(2, 'home14', 'Style : Unify Home14\r\nStart Code : 100', 1512226913, 1512226962, 1, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tx_theme_detail`
--

CREATE TABLE `tx_theme_detail` (
  `id` int(11) NOT NULL,
  `theme_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `token` varchar(5) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tx_theme_detail`
--

INSERT INTO `tx_theme_detail` (`id`, `theme_id`, `title`, `token`, `content`, `description`, `create_time`, `update_time`, `create_by`, `update_by`, `verlock`) VALUES
(1, 1, 'Logo 1', '001', '7WfUrNduqLG48CjTXYi1K8TsZP6_tXg9.png', 'Logo 1 - Bagian Atas Kiri', 1515422835, 2147483647, 1, 1, 1),
(2, 1, 'Logo 2', '002', 'q8Z7e_TqQrBwU8URdcZ4I7t62u3-EHCm.png', 'Logo 2 - Bagian Bawah Kiri', 1515422835, 1515422835, 1, 1, 0),
(3, 1, 'SEO Description', '011', NULL, 'SEO Description', 1515422835, 1515422835, 1, 1, 0),
(4, 1, 'SEO Keyword', '012', NULL, 'SEO Keyword', 1515422835, 1515422835, 1, 1, 0),
(5, 1, 'Profile', '005', '/uploads/web/img5985a8c7b0133.jpg', '0', 1515422835, 1515422835, 1, 1, 0),
(6, 1, 'Deskripsi Bawah', '006', '', '-', 1515422835, 1515422835, 1, 1, 0),
(7, 1, 'Footer Links', '007', '<ul>\r\n	<li><a href=\"http://www.escyber.com\">www.escyber.com</a></li>\r\n</ul>\r\n', NULL, 1515422835, 1515422835, 1, 1, 0),
(8, 1, 'Sosmed', '021', '', 'Facebook', 1515422835, 2147483647, 1, 1, 1),
(9, 1, 'Sosmed', '022', '', 'Skype', 1515422835, 2147483647, 1, 1, 2),
(10, 1, 'Sosmed', '023', '', 'Google Plus', 1515422835, 2147483647, 1, 1, 2),
(11, 1, 'Sosmed', '024', '', 'Linkedin', 1515422835, 2147483647, 1, 1, 2),
(12, 1, 'Sosmed', '025', '', 'Pintarest', 1515422835, 2147483647, 1, 1, 2),
(13, 1, 'Sosmed', '026', '', 'Twitter', 1515422835, 2147483647, 1, 1, 2),
(14, 1, 'Sosmed', '027', '<p>&lt;i class=&quot;fa fa-dribbble&quot;&gt;&lt;/i&gt;</p>\r\n', 'Dribbble', 1515422835, 2147483647, 1, 1, 28),
(15, 2, 'Home', '101', '<p>8oXiQRu-lysY1p7JLNvewrI38auUdyJ-.jpg</p>\r\n', 'Image', 2147483647, 2147483647, 1, 1, 8),
(16, 2, 'Home', '102', '<p>PROJECTS</p>\r\n', 'Header', 2147483647, 2147483647, 1, 1, 2),
(17, 2, 'Home', '103', '<p>The force of nature felt in waves crashing.</p>\r\n', 'Caption', 2147483647, 2147483647, 1, 1, 0),
(18, 2, 'Home', '104', '6OGcg5OUzsKpY1okWf_X4WbPzA4ABdlt.jpg', 'Image', 2147483647, 2147483647, 1, 1, 0),
(19, 2, 'Home', '105', '<p>PROJECTS</p>\r\n', 'Header', 2147483647, 2147483647, 1, 1, 0),
(20, 2, 'Home', '106', '<p>The force of nature felt in waves crashing.</p>\r\n', 'Caption', 2147483647, 2147483647, 1, 1, 1),
(21, 2, 'Icon Block 1', '110', 'icon-communication-081 u-line-icon-pro\r\n', 'Icon Block 1 - Icon', 2147483647, 2147483647, 1, 1, 8),
(22, 2, 'Icon Block 1', '111', '<p>Unify&nbsp;<strong>creative</strong>&nbsp;technology company providing key digital services. Focused on helping our clients to build a&nbsp;<strong>successful</strong>business on web and mobile.</p>\r\n\r\n<p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don&#39;t look even slightly believable.</p>\r\n', 'Icon Block 1 - Header', 2147483647, 2147483647, 1, 1, 2),
(23, 2, 'Icon Block 1', '112', '<p>4kJjACBtW0twMUSAirmRBSTeYBTW340C.png</p>\r\n', 'Icon Block 1 - Caption', 2147483647, 2147483647, 1, 1, 2),
(24, 2, 'Icon Block 2', '113', '<p>&lt;i class=&quot;icon-finance-086 u-line-icon-pro&quot;&gt;&lt;/i&gt;</p>\r\n', 'Icon Block 2 - Icon', 2147483647, 2147483647, 1, 1, 3),
(25, 2, 'Icon Block 2', '114', '<p>UNIQUE FEATURES</p>\r\n', 'Icon Block 2 - Header', 2147483647, 2147483647, 1, 1, 0),
(26, 2, 'Icon Block 2', '115', '<p>We strive to embrace and drive change in our industry which allows us to keep our clients relevant.</p>\r\n', 'Icon Block 2 - Caption', 2147483647, 2147483647, 1, 1, 0),
(27, 2, 'Icon Block 3', '116', '<p>icon-communication-057 u-line-icon-pro</p>\r\n', 'Icon', 2147483647, 2147483647, 1, 1, 4),
(28, 2, 'Icon Block 3', '117', '<h3>RELIABLE SUPPORT</h3>\r\n', 'Header', 2147483647, 2147483647, 1, 1, 0),
(29, 2, 'Icon Block 3', '118', '<p>We strive to embrace and drive change in our industry which allows us to keep our clients relevant.</p>\r\n', 'Caption', 2147483647, 2147483647, 1, 1, 0),
(30, 2, 'Our Company', '120', '<h2>WELCOME TO</h2>\r\n\r\n<h2>UNIFY TEMPLATE</h2>\r\n', 'Header', 2147483647, 2147483647, 1, 1, 0),
(31, 2, 'Our Company', '121', '<p>As creatives, it&#39;s important that we strive to do work outside of obligation. This lets us stay ahead of the curve for our clients and internal projects. We strive to embrace and drive change in our industry which allows us to keep our clients relevant and ready to adapt.</p>\r\n\r\n<p>Working together on the daily requires each individual to let the greater good of the team&#39;s work surface above their own ego.</p>\r\n', 'Caption', 2147483647, 2147483647, 1, 1, 0),
(32, 2, 'Our Company', '122', 'BtMhJYgNGqrIQdod-C5VS83FVRdV65IO.png', 'Image', 2147483647, 2147483647, 1, 1, 0),
(33, 2, 'Recent Project', '126', '<p>OUR RECENT PROJECTS</p>\r\n', 'Header', 2147483647, 2147483647, 1, 1, 0),
(34, 2, 'Recent Project', '127', '<p>Included Over 2000+ UI Components tvero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas moles.</p>\r\n', 'Caption', 2147483647, 2147483647, 1, 1, 0),
(35, 2, 'Latest News', '128', '<p>OUR LATEST NEWS</p>\r\n', 'Header', 2147483647, 2147483647, 1, 1, 1),
(36, 2, 'Latest News', '129', '<p>Unify creative technology company providing key digital services. Keep in touch with our support team to get the latest updates from us.</p>\r\n', 'Caption', 2147483647, 2147483647, 1, 1, 0),
(37, 2, 'Call To Action', '131', '<p>We offer best in class service for your needs</p>\r\n', 'Caption', 2147483647, 2147483647, 1, 1, 0),
(38, 2, 'Call To Action', '132', '<p>Purchase</p>\r\n', 'Button Text', 2147483647, 2147483647, 1, 1, 0),
(39, 2, 'Call To Action', '133', '<p>https://google.com</p>\r\n', 'Button Links', 2147483647, 2147483647, 1, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tx_token`
--

CREATE TABLE `tx_token` (
  `user_id` int(11) DEFAULT NULL,
  `code` varchar(32) COLLATE utf8_unicode_ci NOT NULL,
  `type` smallint(6) NOT NULL,
  `created_at` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `tx_token`
--

INSERT INTO `tx_token` (`user_id`, `code`, `type`, `created_at`) VALUES
(1, 'XxnfcSJhSl93g2OskP24qV-XBKvNS9bj', 0, 1507741399),
(4, 'fDXjktiOBRTZfVe9aNrVvsU-h8wV-AD1', 0, 1551370568);

-- --------------------------------------------------------

--
-- Table structure for table `tx_transportation`
--

CREATE TABLE `tx_transportation` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tx_transportation`
--

INSERT INTO `tx_transportation` (`id`, `title`, `description`, `create_time`, `update_time`, `create_by`, `update_by`, `verlock`) VALUES
(1, 'Jalan Kaki', '', 1551289447, 1551289447, 1, 1, 0),
(2, 'Kendaraan Pribadi', '', 1551289453, 1551289453, 1, 1, 0),
(3, 'Kendaraan Umum', '', 1551289458, 1551289458, 1, 1, 0),
(4, 'Jemputan Sekolah', '', 1551289469, 1551289469, 1, 1, 0),
(5, 'Kereta Api', '', 1551289474, 1551289474, 1, 1, 0),
(6, 'Ojek', '', 1551289491, 1551289491, 1, 1, 0),
(7, 'Andong', '', 1551289503, 1551289503, 1, 1, 0),
(8, 'Perahu', '', 1551289508, 1551289508, 1, 1, 0),
(9, 'Lainnya', '', 1551289510, 1551289510, 1, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tx_user`
--

CREATE TABLE `tx_user` (
  `id` int(11) NOT NULL,
  `username` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `password_hash` varchar(60) COLLATE utf8_unicode_ci NOT NULL,
  `auth_key` varchar(32) COLLATE utf8_unicode_ci NOT NULL,
  `unconfirmed_email` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `registration_ip` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
  `flags` int(11) NOT NULL DEFAULT 0,
  `confirmed_at` int(11) DEFAULT NULL,
  `blocked_at` int(11) DEFAULT NULL,
  `updated_at` int(11) NOT NULL,
  `created_at` int(11) NOT NULL,
  `last_login_at` int(11) DEFAULT NULL,
  `auth_tf_key` varchar(16) COLLATE utf8_unicode_ci DEFAULT NULL,
  `auth_tf_enabled` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `tx_user`
--

INSERT INTO `tx_user` (`id`, `username`, `email`, `password_hash`, `auth_key`, `unconfirmed_email`, `registration_ip`, `flags`, `confirmed_at`, `blocked_at`, `updated_at`, `created_at`, `last_login_at`, `auth_tf_key`, `auth_tf_enabled`) VALUES
(1, 'admin', 'ombakrinai@gmail.com', '$2y$12$tq.V50AsQDHDCKVwi3i/E.E6V83r35NKLTFdBBBf2jcjWLhHvnuji', 'e0ee8dwDplLVaGlKGZteMSqPp1ikJFQm', NULL, '::1', 0, 1525156961, NULL, 1527960555, 1507741399, 1564897256, NULL, 0),
(4, 'test@oke.com', 'test@oke.com', '$2y$12$YKUWn6imQB0CjQougTuQMe7Y/Rc7TQbkd3AJWvBY6rCnL7hDA2J.S', 'Khr76CyfLgAqA8F8VLHohXOQvNdyOdyA', NULL, '::1', 0, 1551370594, NULL, 1551370567, 1551370567, 1551623092, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tx_village`
--

CREATE TABLE `tx_village` (
  `id` int(11) NOT NULL,
  `area_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tx_album`
--
ALTER TABLE `tx_album`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `album_name_UNIQUE` (`title`),
  ADD KEY `FK_tx_album_type` (`album_type`);

--
-- Indexes for table `tx_archive`
--
ALTER TABLE `tx_archive`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tx_area`
--
ALTER TABLE `tx_area`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tx_author`
--
ALTER TABLE `tx_author`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_tx_author_user` (`user_id`);

--
-- Indexes for table `tx_auth_assignment`
--
ALTER TABLE `tx_auth_assignment`
  ADD PRIMARY KEY (`item_name`,`user_id`),
  ADD KEY `auth_assignment_user_id_idx` (`user_id`);

--
-- Indexes for table `tx_auth_item`
--
ALTER TABLE `tx_auth_item`
  ADD PRIMARY KEY (`name`),
  ADD KEY `rule_name` (`rule_name`),
  ADD KEY `idx-auth_item-type` (`type`);

--
-- Indexes for table `tx_auth_item_child`
--
ALTER TABLE `tx_auth_item_child`
  ADD PRIMARY KEY (`parent`,`child`),
  ADD KEY `child` (`child`);

--
-- Indexes for table `tx_auth_rule`
--
ALTER TABLE `tx_auth_rule`
  ADD PRIMARY KEY (`name`);

--
-- Indexes for table `tx_blog`
--
ALTER TABLE `tx_blog`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_tx_blog_author` (`author_id`),
  ADD KEY `FK_tx_blog_category` (`category_id`),
  ADD KEY `FK_tx_blog_publish` (`publish_status`),
  ADD KEY `FK_tx_blog_pinned` (`pinned_status`);

--
-- Indexes for table `tx_category`
--
ALTER TABLE `tx_category`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `category_name_UNIQUE` (`title`),
  ADD KEY `FK_tx_category_time_line` (`time_line`);

--
-- Indexes for table `tx_comment`
--
ALTER TABLE `tx_comment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_tx_comment_content` (`blog_id`),
  ADD KEY `FK_tx_comment_lookup` (`publish_status`),
  ADD KEY `FK_tx_comment_category` (`category_status`);

--
-- Indexes for table `tx_counter`
--
ALTER TABLE `tx_counter`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tx_course`
--
ALTER TABLE `tx_course`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tx_customer`
--
ALTER TABLE `tx_customer`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customer_number_UNIQUE` (`customer_number`),
  ADD KEY `FK_tx_customer_area` (`area_id`),
  ADD KEY `FK_tx_customer_village` (`village_id`),
  ADD KEY `FK_tx_customer_gender_lookup` (`gender_status`);

--
-- Indexes for table `tx_dashblock`
--
ALTER TABLE `tx_dashblock`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tx_employment`
--
ALTER TABLE `tx_employment`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `job_title_name_UNIQUE` (`title`);

--
-- Indexes for table `tx_event`
--
ALTER TABLE `tx_event`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tx_feature`
--
ALTER TABLE `tx_feature`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_tx_product_feature_index` (`id`);

--
-- Indexes for table `tx_import_attribute`
--
ALTER TABLE `tx_import_attribute`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_tx_import_attribute_import` (`import_data_id`);

--
-- Indexes for table `tx_import_data`
--
ALTER TABLE `tx_import_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tx_lookup`
--
ALTER TABLE `tx_lookup`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token_UNIQUE` (`token`);

--
-- Indexes for table `tx_measure`
--
ALTER TABLE `tx_measure`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tx_migration`
--
ALTER TABLE `tx_migration`
  ADD PRIMARY KEY (`version`);

--
-- Indexes for table `tx_note`
--
ALTER TABLE `tx_note`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_tx_note_note_type` (`note_type_id`),
  ADD KEY `FK_tx_note_staff` (`staff_id`);

--
-- Indexes for table `tx_note_type`
--
ALTER TABLE `tx_note_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tx_notification`
--
ALTER TABLE `tx_notification`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_tx_notification_given_by` (`notify_from`),
  ADD KEY `FK_tx_notification_lookup` (`notification_type`),
  ADD KEY `FK_tx_notification_given_to` (`user_id`),
  ADD KEY `FK_tx_notification_approval` (`approval_status`);

--
-- Indexes for table `tx_office`
--
ALTER TABLE `tx_office`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tx_page`
--
ALTER TABLE `tx_page`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_tx_page_page_type` (`page_type_id`);

--
-- Indexes for table `tx_page_type`
--
ALTER TABLE `tx_page_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tx_photo`
--
ALTER TABLE `tx_photo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_tx_photo_album` (`album_id`);

--
-- Indexes for table `tx_pricing`
--
ALTER TABLE `tx_pricing`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_tx_pricing_product` (`product_id`),
  ADD KEY `FK_tx_pricing_measure` (`measure_id`);

--
-- Indexes for table `tx_pricing_detail`
--
ALTER TABLE `tx_pricing_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_tx_pricing_detail_pricing` (`pricing_id`),
  ADD KEY `FK_tx_pricing_detail_feature` (`feature_id`),
  ADD KEY `FK_tx_pricing_detail_lookup` (`available_status`);

--
-- Indexes for table `tx_product`
--
ALTER TABLE `tx_product`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_tx_product_type` (`product_type_id`);

--
-- Indexes for table `tx_product_feature`
--
ALTER TABLE `tx_product_feature`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_tx_product_feature_feature` (`feature_id`),
  ADD KEY `FK_tx_product_feature_product` (`product_id`);

--
-- Indexes for table `tx_product_image`
--
ALTER TABLE `tx_product_image`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_tx_product_image_product` (`product_id`);

--
-- Indexes for table `tx_product_type`
--
ALTER TABLE `tx_product_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tx_profile`
--
ALTER TABLE `tx_profile`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `tx_quote`
--
ALTER TABLE `tx_quote`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tx_ranking`
--
ALTER TABLE `tx_ranking`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tx_religion`
--
ALTER TABLE `tx_religion`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tx_residence`
--
ALTER TABLE `tx_residence`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tx_semester`
--
ALTER TABLE `tx_semester`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tx_session`
--
ALTER TABLE `tx_session`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tx_social_account`
--
ALTER TABLE `tx_social_account`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_social_account_provider_client_id` (`provider`,`client_id`),
  ADD UNIQUE KEY `idx_social_account_code` (`code`),
  ADD KEY `fk_social_account_user` (`user_id`);

--
-- Indexes for table `tx_staff`
--
ALTER TABLE `tx_staff`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_tx_staff_gender` (`gender_lookup`),
  ADD KEY `FK_tx_staff_role` (`employment_id`);

--
-- Indexes for table `tx_subscriber`
--
ALTER TABLE `tx_subscriber`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_tx_subscriber_lookup` (`active_status`);

--
-- Indexes for table `tx_tag`
--
ALTER TABLE `tx_tag`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tx_theme`
--
ALTER TABLE `tx_theme`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `title_UNIQUE` (`title`);

--
-- Indexes for table `tx_theme_detail`
--
ALTER TABLE `tx_theme_detail`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `layout_code_UNIQUE` (`token`),
  ADD KEY `FK_tx_content_theme` (`theme_id`);

--
-- Indexes for table `tx_token`
--
ALTER TABLE `tx_token`
  ADD UNIQUE KEY `idx_token_user_id_code_type` (`user_id`,`code`,`type`);

--
-- Indexes for table `tx_transportation`
--
ALTER TABLE `tx_transportation`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tx_user`
--
ALTER TABLE `tx_user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_user_username` (`username`),
  ADD UNIQUE KEY `idx_user_email` (`email`);

--
-- Indexes for table `tx_village`
--
ALTER TABLE `tx_village`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_tx_village_area` (`area_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tx_album`
--
ALTER TABLE `tx_album`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tx_archive`
--
ALTER TABLE `tx_archive`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tx_area`
--
ALTER TABLE `tx_area`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tx_author`
--
ALTER TABLE `tx_author`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tx_blog`
--
ALTER TABLE `tx_blog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tx_category`
--
ALTER TABLE `tx_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tx_comment`
--
ALTER TABLE `tx_comment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tx_course`
--
ALTER TABLE `tx_course`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tx_customer`
--
ALTER TABLE `tx_customer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tx_dashblock`
--
ALTER TABLE `tx_dashblock`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tx_employment`
--
ALTER TABLE `tx_employment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tx_event`
--
ALTER TABLE `tx_event`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tx_feature`
--
ALTER TABLE `tx_feature`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tx_import_attribute`
--
ALTER TABLE `tx_import_attribute`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tx_import_data`
--
ALTER TABLE `tx_import_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tx_lookup`
--
ALTER TABLE `tx_lookup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `tx_measure`
--
ALTER TABLE `tx_measure`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tx_note`
--
ALTER TABLE `tx_note`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tx_note_type`
--
ALTER TABLE `tx_note_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tx_notification`
--
ALTER TABLE `tx_notification`
  MODIFY `id` bigint(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tx_office`
--
ALTER TABLE `tx_office`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tx_page`
--
ALTER TABLE `tx_page`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tx_page_type`
--
ALTER TABLE `tx_page_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tx_photo`
--
ALTER TABLE `tx_photo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tx_pricing`
--
ALTER TABLE `tx_pricing`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tx_pricing_detail`
--
ALTER TABLE `tx_pricing_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tx_product`
--
ALTER TABLE `tx_product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tx_product_feature`
--
ALTER TABLE `tx_product_feature`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tx_product_image`
--
ALTER TABLE `tx_product_image`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tx_product_type`
--
ALTER TABLE `tx_product_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tx_profile`
--
ALTER TABLE `tx_profile`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tx_quote`
--
ALTER TABLE `tx_quote`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tx_ranking`
--
ALTER TABLE `tx_ranking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tx_religion`
--
ALTER TABLE `tx_religion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tx_residence`
--
ALTER TABLE `tx_residence`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tx_semester`
--
ALTER TABLE `tx_semester`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tx_social_account`
--
ALTER TABLE `tx_social_account`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tx_staff`
--
ALTER TABLE `tx_staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tx_subscriber`
--
ALTER TABLE `tx_subscriber`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tx_tag`
--
ALTER TABLE `tx_tag`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tx_theme`
--
ALTER TABLE `tx_theme`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tx_theme_detail`
--
ALTER TABLE `tx_theme_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `tx_transportation`
--
ALTER TABLE `tx_transportation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tx_user`
--
ALTER TABLE `tx_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tx_village`
--
ALTER TABLE `tx_village`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tx_album`
--
ALTER TABLE `tx_album`
  ADD CONSTRAINT `FK_tx_album_type` FOREIGN KEY (`album_type`) REFERENCES `tx_lookup` (`id`);

--
-- Constraints for table `tx_author`
--
ALTER TABLE `tx_author`
  ADD CONSTRAINT `FK_tx_author_user` FOREIGN KEY (`user_id`) REFERENCES `tx_user` (`id`);

--
-- Constraints for table `tx_auth_assignment`
--
ALTER TABLE `tx_auth_assignment`
  ADD CONSTRAINT `tx_auth_assignment_ibfk_1` FOREIGN KEY (`item_name`) REFERENCES `tx_auth_item` (`name`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tx_auth_item`
--
ALTER TABLE `tx_auth_item`
  ADD CONSTRAINT `tx_auth_item_ibfk_1` FOREIGN KEY (`rule_name`) REFERENCES `tx_auth_rule` (`name`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `tx_auth_item_child`
--
ALTER TABLE `tx_auth_item_child`
  ADD CONSTRAINT `tx_auth_item_child_ibfk_1` FOREIGN KEY (`parent`) REFERENCES `tx_auth_item` (`name`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tx_auth_item_child_ibfk_2` FOREIGN KEY (`child`) REFERENCES `tx_auth_item` (`name`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tx_blog`
--
ALTER TABLE `tx_blog`
  ADD CONSTRAINT `FK_tx_blog_author` FOREIGN KEY (`author_id`) REFERENCES `tx_author` (`id`),
  ADD CONSTRAINT `FK_tx_blog_category` FOREIGN KEY (`category_id`) REFERENCES `tx_category` (`id`),
  ADD CONSTRAINT `FK_tx_blog_pinned` FOREIGN KEY (`pinned_status`) REFERENCES `tx_lookup` (`id`),
  ADD CONSTRAINT `FK_tx_blog_publish` FOREIGN KEY (`publish_status`) REFERENCES `tx_lookup` (`id`);

--
-- Constraints for table `tx_category`
--
ALTER TABLE `tx_category`
  ADD CONSTRAINT `FK_tx_category_time_line` FOREIGN KEY (`time_line`) REFERENCES `tx_lookup` (`id`);

--
-- Constraints for table `tx_comment`
--
ALTER TABLE `tx_comment`
  ADD CONSTRAINT `FK_tx_comment_blog` FOREIGN KEY (`blog_id`) REFERENCES `tx_blog` (`id`),
  ADD CONSTRAINT `FK_tx_comment_category` FOREIGN KEY (`category_status`) REFERENCES `tx_lookup` (`id`),
  ADD CONSTRAINT `FK_tx_comment_publish` FOREIGN KEY (`publish_status`) REFERENCES `tx_lookup` (`id`);

--
-- Constraints for table `tx_customer`
--
ALTER TABLE `tx_customer`
  ADD CONSTRAINT `FK_tx_customer_area` FOREIGN KEY (`area_id`) REFERENCES `tx_area` (`id`),
  ADD CONSTRAINT `FK_tx_customer_gender` FOREIGN KEY (`gender_status`) REFERENCES `tx_lookup` (`id`),
  ADD CONSTRAINT `FK_tx_customer_village` FOREIGN KEY (`village_id`) REFERENCES `tx_village` (`id`);

--
-- Constraints for table `tx_import_attribute`
--
ALTER TABLE `tx_import_attribute`
  ADD CONSTRAINT `FK_tx_import_attribute_import` FOREIGN KEY (`import_data_id`) REFERENCES `tx_import_data` (`id`);

--
-- Constraints for table `tx_note`
--
ALTER TABLE `tx_note`
  ADD CONSTRAINT `FK_tx_note_staff` FOREIGN KEY (`staff_id`) REFERENCES `tx_staff` (`id`);

--
-- Constraints for table `tx_page`
--
ALTER TABLE `tx_page`
  ADD CONSTRAINT `FK_tx_page_page_type` FOREIGN KEY (`page_type_id`) REFERENCES `tx_page_type` (`id`);

--
-- Constraints for table `tx_photo`
--
ALTER TABLE `tx_photo`
  ADD CONSTRAINT `FK_tx_photo_album` FOREIGN KEY (`album_id`) REFERENCES `tx_album` (`id`);

--
-- Constraints for table `tx_pricing`
--
ALTER TABLE `tx_pricing`
  ADD CONSTRAINT `FK_tx_pricing_measure` FOREIGN KEY (`measure_id`) REFERENCES `tx_measure` (`id`),
  ADD CONSTRAINT `FK_tx_pricing_product` FOREIGN KEY (`product_id`) REFERENCES `tx_product` (`id`);

--
-- Constraints for table `tx_pricing_detail`
--
ALTER TABLE `tx_pricing_detail`
  ADD CONSTRAINT `FK_tx_pricing_detail_feature` FOREIGN KEY (`feature_id`) REFERENCES `tx_feature` (`id`),
  ADD CONSTRAINT `FK_tx_pricing_detail_lookup` FOREIGN KEY (`available_status`) REFERENCES `tx_lookup` (`id`),
  ADD CONSTRAINT `FK_tx_pricing_detail_pricing` FOREIGN KEY (`pricing_id`) REFERENCES `tx_pricing` (`id`);

--
-- Constraints for table `tx_product`
--
ALTER TABLE `tx_product`
  ADD CONSTRAINT `FK_tx_product_type` FOREIGN KEY (`product_type_id`) REFERENCES `tx_product_type` (`id`);

--
-- Constraints for table `tx_product_feature`
--
ALTER TABLE `tx_product_feature`
  ADD CONSTRAINT `FK_tx_product_feature_feature` FOREIGN KEY (`feature_id`) REFERENCES `tx_feature` (`id`),
  ADD CONSTRAINT `FK_tx_product_feature_product` FOREIGN KEY (`product_id`) REFERENCES `tx_product` (`id`);

--
-- Constraints for table `tx_product_image`
--
ALTER TABLE `tx_product_image`
  ADD CONSTRAINT `FK_tx_product_image_product` FOREIGN KEY (`product_id`) REFERENCES `tx_product` (`id`);

--
-- Constraints for table `tx_profile`
--
ALTER TABLE `tx_profile`
  ADD CONSTRAINT `fk_profile_user` FOREIGN KEY (`user_id`) REFERENCES `tx_user` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tx_social_account`
--
ALTER TABLE `tx_social_account`
  ADD CONSTRAINT `fk_social_account_user` FOREIGN KEY (`user_id`) REFERENCES `tx_user` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tx_staff`
--
ALTER TABLE `tx_staff`
  ADD CONSTRAINT `FK_tx_staff_employment` FOREIGN KEY (`employment_id`) REFERENCES `tx_employment` (`id`),
  ADD CONSTRAINT `FK_tx_staff_gender` FOREIGN KEY (`gender_lookup`) REFERENCES `tx_lookup` (`id`);

--
-- Constraints for table `tx_subscriber`
--
ALTER TABLE `tx_subscriber`
  ADD CONSTRAINT `FK_tx_subscriber_lookup` FOREIGN KEY (`active_status`) REFERENCES `tx_lookup` (`id`);

--
-- Constraints for table `tx_theme_detail`
--
ALTER TABLE `tx_theme_detail`
  ADD CONSTRAINT `FK_tx_theme_detail_theme` FOREIGN KEY (`theme_id`) REFERENCES `tx_theme` (`id`);

--
-- Constraints for table `tx_token`
--
ALTER TABLE `tx_token`
  ADD CONSTRAINT `fk_token_user` FOREIGN KEY (`user_id`) REFERENCES `tx_user` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tx_village`
--
ALTER TABLE `tx_village`
  ADD CONSTRAINT `FK_tx_village_area` FOREIGN KEY (`area_id`) REFERENCES `tx_area` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
