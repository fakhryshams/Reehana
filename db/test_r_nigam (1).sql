-- phpMyAdmin SQL Dump
-- version 4.8.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Aug 20, 2021 at 03:22 PM
-- Server version: 10.1.31-MariaDB
-- PHP Version: 7.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `test_r_nigam`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_reset_token` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_picture` longtext COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `username`, `email`, `email_verified_at`, `password`, `password_reset_token`, `remember_token`, `profile_picture`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Master Super Admin', 'mastersuperadmin', 'mastersuperadmin@salmamusab.com', NULL, '$2y$10$h2u6FnSBqagPgsnI0Tb.l.S2bNKw7S.knoUaQlMJ9cYox1TOf/Rl2', NULL, NULL, NULL, 1, '2021-02-24 00:23:37', '2021-03-09 16:58:23', NULL, NULL, NULL, NULL),
(2, 'Admin', 'admin', 'admin@salmamusab.com', NULL, '$2y$10$jgtwZhUuc8yW2gL/qzy95OTxyXcyDynjL75To3OsMs6IkaHjjExEW', NULL, NULL, NULL, 1, '2021-02-24 00:23:37', '2021-03-22 19:38:37', NULL, NULL, NULL, NULL),
(3, 'Manager', 'manager', 'info@salmamusab.com', NULL, '$2y$10$MJpgIxLYXkWo/IUbVttmGe5fmrAIRZZk1NSjeX3cODlbGED36KUHG', NULL, NULL, NULL, 1, '2021-02-24 00:23:37', '2021-02-24 00:23:37', NULL, NULL, NULL, NULL),
(4, 'Super Admin', 'superadmin', 'superadmin@salmamusab.com', NULL, '$2y$10$eInP6BLCL0K.oNtIwNooAeIpMnfFjPOxiEWnoNiRsC0EARsVDonOC', NULL, NULL, 'public/profile/oCe618EtXPNI260iGRjmz4yFsRdXbuXi6M9g9spX.png', 1, NULL, '2021-04-06 18:06:41', NULL, NULL, NULL, NULL),
(5, 'aalessa', 'aalessa', 'aalessa@gmail.com', NULL, '$2y$10$F3sfBakZQXtemc8.zTwbN.IF4FHnzJGJqcULiQGn5pHrCJR/gtS5m', NULL, NULL, NULL, 1, '2021-04-12 17:03:27', '2021-04-12 17:03:27', NULL, NULL, NULL, NULL),
(6, 'jhishmat', 'jhishmat', 'jhishmat@soorcapital.com', NULL, '$2y$10$Cp6tjs/gnrS0Kql.PU86duhddCi2YHUhjmcdcIUiZllUvdUYj6HWq', NULL, NULL, NULL, 1, '2021-04-12 17:05:41', '2021-04-12 17:05:41', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_about_us_page`
--

CREATE TABLE `admin_about_us_page` (
  `id` int(10) UNSIGNED NOT NULL,
  `image_url_1` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_url_2` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_url_3` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_url_4` text COLLATE utf8mb4_unicode_ci,
  `button_link` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_about_us_page`
--

INSERT INTO `admin_about_us_page` (`id`, `image_url_1`, `image_url_2`, `image_url_3`, `image_url_4`, `button_link`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'public/about-us/about-01.jpg', 'public/about-us/about-02.jpg', 'public/about-us/about-03.jpg', 'public/about-us/about-04.jpg', 'http://www.salmamusab.com/', 1, '2021-02-28 20:43:55', '2021-04-08 02:57:18', NULL, 2, 2, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_about_us_page_description`
--

CREATE TABLE `admin_about_us_page_description` (
  `id` int(10) UNSIGNED NOT NULL,
  `admin_about_us_id` int(11) NOT NULL COMMENT 'FK = admin_about_us',
  `language_id` int(11) NOT NULL COMMENT 'FK = admin_languages',
  `note` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `note_2` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_about_us_page_description`
--

INSERT INTO `admin_about_us_page_description` (`id`, `admin_about_us_id`, `language_id`, `note`, `note_2`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, 1, '<p>One of the best gifting company on the market, is sustainably focused, creates quality, unique gifts for all the occasions and needs. This is Photoshop&#39;s version of Lorem Ipsum.</p>\r\n\r\n<p>Proin gravida nibh vel velit auctor aliquet. unique gifts for all the occasions and needs. This is Photoshop&#39;s version of Lorem Ipsum. Proin gravida nibh vel velit auctor aliquet.</p>', '', 1, '2021-02-28 20:43:55', '2021-07-29 00:24:08', NULL, 2, 4, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_alert_settings`
--

CREATE TABLE `admin_alert_settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `setting_key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `setting_val` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `can_edit` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_alert_settings`
--

INSERT INTO `admin_alert_settings` (`id`, `setting_key`, `setting_val`, `description`, `is_active`, `can_edit`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Order Email', '1', 'Sent an email to Customer on New Order', 1, 1, '2021-02-24 00:25:18', '2021-02-24 00:25:18', NULL, NULL, NULL, NULL),
(2, 'Order Status Email', '1', 'Send an email to customer on change of Order Status', 1, 1, '2021-02-24 00:25:18', '2021-02-24 00:25:18', NULL, NULL, NULL, NULL),
(3, 'Forgot Password (Email)', '1', 'Send an email to customer to recover Forgotton Password', 1, 1, '2021-02-24 00:25:18', '2021-02-24 00:25:18', NULL, NULL, NULL, NULL),
(4, 'Contact Us (Email)', '1', 'Send an email to customer for Contact Us', 1, 1, '2021-02-24 00:25:18', '2021-02-24 00:25:18', NULL, NULL, NULL, NULL),
(5, 'Wishlist (Email)', '1', 'Send an email to customer for remind about wishlist', 1, 1, '2021-02-24 00:25:18', '2021-02-24 00:25:18', NULL, NULL, NULL, NULL),
(6, 'Custom Form (Email)', '1', 'Customized Form Email', 1, 1, '2021-02-24 00:25:18', '2021-02-24 00:25:18', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_banner_management`
--

CREATE TABLE `admin_banner_management` (
  `id` int(10) UNSIGNED NOT NULL,
  `sorting` int(11) DEFAULT NULL,
  `button_link` text COLLATE utf8mb4_unicode_ci,
  `banner_image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_banner_management`
--

INSERT INTO `admin_banner_management` (`id`, `sorting`, `button_link`, `banner_image`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, 'https://salmamusab.com/by-category/clothing', 'public/general-setting/home-slider/slide-01.jpg', 1, '2021-02-25 00:01:52', '2021-04-07 22:54:38', NULL, 2, 4, NULL),
(2, 2, 'https://salmamusab.com/by-category/clothing', 'public/general-setting/home-slider/zslide-02.jpg', 1, '2021-02-25 00:02:32', '2021-04-07 22:54:53', NULL, 2, 4, NULL),
(3, 3, 'https://salmamusab.com/product/dresses', 'public/general-setting/home-slider/slide-02.jpg', 1, '2021-03-10 13:22:59', '2021-04-07 23:37:11', NULL, 4, 4, NULL),
(4, 4, 'https://salmamusab.com/by-category/clothing', 'public/general-setting/home-slider/slide-02.jpg', 1, '2021-04-07 16:42:09', '2021-04-07 23:39:45', NULL, 4, 4, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_banner_management_description`
--

CREATE TABLE `admin_banner_management_description` (
  `id` int(10) UNSIGNED NOT NULL,
  `banner_management_id` int(11) NOT NULL DEFAULT '0' COMMENT 'FK = admin_banner_management',
  `language_id` int(11) NOT NULL COMMENT 'FK = admin_languages',
  `button_title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `banner_header` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `banner_header2` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `banner_description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_banner_management_description`
--

INSERT INTO `admin_banner_management_description` (`id`, `banner_management_id`, `language_id`, `button_title`, `banner_header`, `banner_header2`, `banner_description`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, 1, 'SHOP NOW', 'RAMADAN', 'COLLECTION', NULL, 1, '2021-02-25 00:01:52', '2021-04-07 16:37:38', NULL, 2, 4, NULL),
(2, 2, 1, 'SHOP NOW', 'SPRING SUMMER', 'COLLECTION', NULL, 1, '2021-02-25 00:02:32', '2021-04-07 16:39:52', NULL, 2, 4, NULL),
(3, 3, 1, 'SHOP NOW', 'SUMMER', 'DRESSES', NULL, 1, '2021-03-10 13:22:59', '2021-04-07 16:40:54', NULL, 4, 4, NULL),
(4, 4, 1, 'SHOP NOW', 'COTTON SETS', 'COLLECTION', NULL, 1, '2021-04-07 16:42:09', '2021-04-07 16:42:09', NULL, 4, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_brand`
--

CREATE TABLE `admin_brand` (
  `id` int(10) UNSIGNED NOT NULL,
  `sorting` int(11) NOT NULL,
  `brand_image` longtext COLLATE utf8mb4_unicode_ci,
  `brand_url` longtext COLLATE utf8mb4_unicode_ci,
  `brand_slug` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_brand`
--

INSERT INTO `admin_brand` (`id`, `sorting`, `brand_image`, `brand_url`, `brand_slug`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, NULL, NULL, NULL, 1, '2021-02-13 04:11:57', '2021-02-13 04:11:57', NULL, 2, NULL, NULL),
(2, 2, NULL, NULL, NULL, 1, '2021-02-13 04:54:19', '2021-02-13 04:54:19', NULL, 2, NULL, NULL),
(3, 3, NULL, NULL, NULL, 1, '2021-02-13 04:54:28', '2021-02-13 04:54:28', NULL, 2, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_brand_description`
--

CREATE TABLE `admin_brand_description` (
  `id` int(10) UNSIGNED NOT NULL,
  `brand_id` int(11) NOT NULL COMMENT 'FK = admin_brand',
  `language_id` int(11) NOT NULL COMMENT 'FK = admin_languages',
  `brand_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_brand_description`
--

INSERT INTO `admin_brand_description` (`id`, `brand_id`, `language_id`, `brand_name`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, 1, 'Goldie', 1, '2021-02-13 04:11:57', '2021-02-13 04:11:57', NULL, 2, NULL, NULL),
(2, 2, 1, 'Stripen', 1, '2021-02-13 04:54:19', '2021-02-13 04:54:19', NULL, 2, NULL, NULL),
(3, 3, 1, 'Glamor', 1, '2021-02-13 04:54:28', '2021-02-13 04:54:28', NULL, 2, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_categories`
--

CREATE TABLE `admin_categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `categories_image` text COLLATE utf8mb4_unicode_ci,
  `categories_icon` text COLLATE utf8mb4_unicode_ci,
  `parent_id` int(11) NOT NULL DEFAULT '0',
  `categories_slug` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `show_in` enum('clothing','accessories') COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'A=Accessories,C=Clothing',
  `show_on_homepage` tinyint(1) NOT NULL DEFAULT '0',
  `min_order_quantity` int(11) NOT NULL,
  `max_order_quantity` int(11) NOT NULL,
  `sorting` int(11) DEFAULT NULL,
  `have_price_variant` tinyint(1) NOT NULL DEFAULT '0',
  `show_in_menu` tinyint(1) NOT NULL DEFAULT '1',
  `show_customized_form` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_categories`
--

INSERT INTO `admin_categories` (`id`, `categories_image`, `categories_icon`, `parent_id`, `categories_slug`, `show_in`, `show_on_homepage`, `min_order_quantity`, `max_order_quantity`, `sorting`, `have_price_variant`, `show_in_menu`, `show_customized_form`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'public/category/collection-01.jpg', NULL, 0, 'bed', 'accessories', 1, 1, 10, 1, 0, 0, 0, 1, '2021-02-24 00:25:18', '2021-07-27 03:39:12', NULL, 2, 4, NULL),
(2, 'public/category/collection-02.jpg', NULL, 0, 'bath', 'clothing', 1, 1, 10, 2, 0, 0, 0, 1, '2021-02-24 00:25:18', '2021-07-27 03:39:12', NULL, 2, 4, NULL),
(3, 'public/category/collection-03.jpg', NULL, 0, 'gift', 'clothing', 1, 1, 10, 3, 0, 0, 0, 0, '2021-02-24 00:25:18', '2021-08-17 00:47:25', NULL, 2, 4, NULL),
(11, 'public/category/collection-03.jpg', NULL, 1, 'bath-towels', 'clothing', 1, 1, 10, 3, 0, 0, 0, 1, '2021-02-24 00:25:18', '2021-03-20 00:09:42', NULL, 2, 2, NULL),
(12, NULL, NULL, 0, 'category-test-3', NULL, 0, 0, 0, 4, 1, 1, 0, 1, '2021-07-27 03:38:49', '2021-07-27 03:40:34', '2021-07-27 03:40:34', 4, 4, 4),
(13, NULL, NULL, 2, 'bath-bath-towels', NULL, 0, 0, 0, 4, 0, 1, 0, 1, '2021-08-16 11:17:08', '2021-08-16 11:17:50', NULL, 4, 4, NULL),
(14, NULL, NULL, 2, 'bath-beach-towels', NULL, 0, 0, 0, 5, 0, 1, 0, 1, '2021-08-16 11:18:11', '2021-08-16 11:18:11', NULL, 4, 4, NULL),
(15, NULL, NULL, 2, 'bath-bath-rugs', NULL, 0, 0, 0, 6, 0, 1, 0, 1, '2021-08-16 11:18:32', '2021-08-16 11:18:32', NULL, 4, 4, NULL),
(16, NULL, NULL, 1, 'bed-sheet-pillow-cases', NULL, 0, 0, 0, 7, 0, 1, 0, 1, '2021-08-16 11:19:08', '2021-08-16 11:19:08', NULL, 4, 4, NULL),
(17, NULL, NULL, 1, 'bed-quilts-coverlets', NULL, 0, 0, 0, 8, 0, 1, 0, 1, '2021-08-16 11:19:34', '2021-08-16 11:19:34', NULL, 4, 4, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_categories_description`
--

CREATE TABLE `admin_categories_description` (
  `id` int(10) UNSIGNED NOT NULL,
  `categories_id` int(11) NOT NULL DEFAULT '0' COMMENT 'FK = admin_categories',
  `language_id` int(11) NOT NULL COMMENT 'FK = admin_languages',
  `categories_name` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `categories_description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_categories_description`
--

INSERT INTO `admin_categories_description` (`id`, `categories_id`, `language_id`, `categories_name`, `categories_description`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, 1, 'Bed', 'A design from Schumacher’s archive becomes an Ikat-style print of colorful pattern..', 1, '2020-11-05 07:42:56', '2021-04-06 05:32:21', NULL, 2, 2, NULL),
(2, 2, 1, 'Bath', 'A design from Schumacher’s archive becomes an Ikat-style print of colorful pattern..', 1, '2020-11-05 07:42:56', '2021-03-15 21:19:24', NULL, 2, 2, NULL),
(3, 3, 1, 'Gift', 'A design from Schumacher’s archive becomes an Ikat-style print of colorful pattern..', 1, '2020-11-05 07:43:21', '2021-03-15 21:19:49', NULL, 2, 2, NULL),
(11, 11, 1, 'Duvet Covers', '', 1, '2020-11-05 07:43:21', '2021-03-15 21:19:49', NULL, 2, 2, NULL),
(12, 12, 1, 'Category Test 3', NULL, 1, '2021-07-27 03:38:49', '2021-07-27 03:40:34', '2021-07-27 03:40:34', 4, 4, 4),
(13, 13, 1, 'Bath Towels', NULL, 1, '2021-08-16 11:17:08', '2021-08-16 11:17:08', NULL, 4, NULL, NULL),
(14, 14, 1, 'Beach Towels', NULL, 1, '2021-08-16 11:18:11', '2021-08-16 11:18:11', NULL, 4, NULL, NULL),
(15, 15, 1, 'Bath Rugs', NULL, 1, '2021-08-16 11:18:32', '2021-08-16 11:18:32', NULL, 4, NULL, NULL),
(16, 16, 1, 'Sheet & Pillow cases', NULL, 1, '2021-08-16 11:19:08', '2021-08-16 11:19:08', NULL, 4, NULL, NULL),
(17, 17, 1, 'Quilts & Coverlets', NULL, 1, '2021-08-16 11:19:34', '2021-08-16 11:19:34', NULL, 4, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_city`
--

CREATE TABLE `admin_city` (
  `id` int(10) UNSIGNED NOT NULL,
  `sorting` int(11) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL COMMENT 'FK = admin_country',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_city`
--

INSERT INTO `admin_city` (`id`, `sorting`, `country_id`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 2, 2, 1, '2021-03-15 10:46:55', '2021-04-01 03:26:41', NULL, 2, 2, 2),
(2, 1, 2, 1, '2021-03-15 10:47:09', '2021-07-12 22:38:16', NULL, 2, 2, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_city_description`
--

CREATE TABLE `admin_city_description` (
  `id` int(10) UNSIGNED NOT NULL,
  `city_id` int(11) NOT NULL DEFAULT '0' COMMENT 'FK = admin_city',
  `language_id` int(11) NOT NULL COMMENT 'FK = admin_languages',
  `city_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_city_description`
--

INSERT INTO `admin_city_description` (`id`, `city_id`, `language_id`, `city_name`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, 1, 'Riyadh', 1, '2021-03-15 10:46:55', '2021-04-01 03:26:41', NULL, 2, 2, 2),
(2, 2, 1, 'Jeddah', 1, '2021-03-15 10:47:09', '2021-03-15 10:47:09', NULL, 2, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_color`
--

CREATE TABLE `admin_color` (
  `id` int(10) UNSIGNED NOT NULL,
  `sorting` int(11) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_color`
--

INSERT INTO `admin_color` (`id`, `sorting`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 2, 1, '2021-02-24 00:25:14', '2021-08-13 05:29:11', NULL, NULL, 4, NULL),
(2, 3, 1, '2021-02-24 00:25:14', '2021-08-16 11:41:29', NULL, NULL, 4, NULL),
(3, 4, 1, '2021-03-11 14:17:33', '2021-08-16 11:41:29', NULL, 2, 4, NULL),
(4, 4, 1, '2021-03-15 14:32:25', '2021-08-16 11:42:14', '2021-08-16 11:42:14', 4, 4, 4),
(5, 1, 1, '2021-03-15 21:50:53', '2021-08-13 05:29:11', NULL, 2, 4, NULL),
(6, 5, 1, '2021-03-15 21:51:12', '2021-08-16 11:42:10', '2021-08-16 11:42:10', 2, 4, 4),
(7, 5, 1, '2021-03-15 21:51:26', '2021-08-16 11:42:14', NULL, 2, 4, NULL),
(8, 5, 1, '2021-03-15 21:51:38', '2021-08-16 11:42:24', '2021-08-16 11:42:24', 2, 4, 4),
(9, 8, 1, '2021-03-15 23:37:26', '2021-08-16 11:41:16', '2021-08-16 11:41:16', 2, 4, 4),
(10, 8, 1, '2021-04-01 01:20:32', '2021-08-16 11:41:22', '2021-08-16 11:41:22', 2, 4, 4),
(11, 6, 1, '2021-04-06 00:21:16', '2021-08-16 11:42:24', NULL, 2, 4, NULL),
(12, 7, 1, '2021-04-08 05:25:40', '2021-08-16 11:42:24', NULL, 2, 4, NULL),
(13, 11, 1, '2021-04-08 05:25:56', '2021-08-16 11:42:05', '2021-08-16 11:42:05', 2, 4, 4),
(14, 12, 1, '2021-04-08 05:26:17', '2021-08-16 11:41:58', '2021-08-16 11:41:58', 2, 4, 4),
(15, 13, 1, '2021-07-11 01:14:47', '2021-08-16 11:41:51', '2021-08-16 11:41:51', 2, 4, 4),
(16, 14, 1, '2021-07-11 01:15:26', '2021-08-16 11:41:42', '2021-08-16 11:41:42', 2, 4, 4),
(17, 8, 1, '2021-08-16 11:42:33', '2021-08-16 11:42:33', NULL, 4, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_color_description`
--

CREATE TABLE `admin_color_description` (
  `id` int(10) UNSIGNED NOT NULL,
  `color_id` int(11) NOT NULL COMMENT 'FK = admin_color',
  `language_id` int(11) NOT NULL COMMENT 'FK = admin_languages',
  `color_title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_color_description`
--

INSERT INTO `admin_color_description` (`id`, `color_id`, `language_id`, `color_title`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, 1, 'Black', 1, '2021-02-24 00:25:14', '2021-02-24 00:25:14', NULL, NULL, NULL, NULL),
(2, 1, 2, 'أسود', 1, '2021-02-24 00:25:14', '2021-02-24 00:25:14', NULL, NULL, NULL, NULL),
(3, 2, 1, 'White', 1, '2021-02-24 00:25:14', '2021-02-24 00:25:14', NULL, NULL, NULL, NULL),
(4, 2, 2, 'أبيض', 1, '2021-02-24 00:25:14', '2021-02-24 00:25:14', NULL, NULL, NULL, NULL),
(5, 3, 1, 'Blue', 1, '2021-03-11 14:17:33', '2021-03-11 14:17:33', NULL, 2, NULL, NULL),
(6, 4, 1, 'Baby Blue', 1, '2021-03-15 14:32:25', '2021-08-16 11:42:14', '2021-08-16 11:42:14', 4, 4, 4),
(7, 5, 1, 'Purple', 1, '2021-03-15 21:50:53', '2021-03-15 21:50:53', NULL, 2, NULL, NULL),
(8, 6, 1, 'Floral', 1, '2021-03-15 21:51:12', '2021-08-16 11:42:10', '2021-08-16 11:42:10', 2, 4, 4),
(9, 7, 1, 'Yellow', 1, '2021-03-15 21:51:26', '2021-03-15 21:51:26', NULL, 2, NULL, NULL),
(10, 8, 1, 'Pink', 1, '2021-03-15 21:51:38', '2021-08-16 11:42:24', '2021-08-16 11:42:24', 2, 4, 4),
(11, 9, 1, 'Multi', 1, '2021-03-15 23:37:26', '2021-08-16 11:41:16', '2021-08-16 11:41:16', 2, 4, 4),
(12, 10, 1, 'Beige', 1, '2021-04-01 01:20:32', '2021-08-16 11:41:22', '2021-08-16 11:41:22', 2, 4, 4),
(13, 11, 1, 'Orange', 1, '2021-04-06 00:21:16', '2021-04-06 00:21:16', NULL, 2, NULL, NULL),
(14, 12, 1, 'Green', 1, '2021-04-08 05:25:40', '2021-04-08 05:25:40', NULL, 2, NULL, NULL),
(15, 13, 1, 'Army Green', 1, '2021-04-08 05:25:56', '2021-08-16 11:42:05', '2021-08-16 11:42:05', 2, 4, 4),
(16, 14, 1, 'Plaid', 1, '2021-04-08 05:26:17', '2021-08-16 11:41:58', '2021-08-16 11:41:58', 2, 4, 4),
(17, 15, 1, 'Dark beige', 1, '2021-07-11 01:14:47', '2021-08-16 11:41:51', '2021-08-16 11:41:51', 2, 4, 4),
(18, 16, 1, 'Camel', 1, '2021-07-11 01:15:26', '2021-08-16 11:41:42', '2021-08-16 11:41:42', 2, 4, 4),
(19, 17, 1, 'Red', 1, '2021-08-16 11:42:33', '2021-08-16 11:42:33', NULL, 4, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_contact_us`
--

CREATE TABLE `admin_contact_us` (
  `id` int(10) UNSIGNED NOT NULL,
  `first_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobile` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` longtext COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_contact_us`
--

INSERT INTO `admin_contact_us` (`id`, `first_name`, `last_name`, `email`, `mobile`, `subject`, `message`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Anisa', 'Chief', 'uditprajapati9791@gmail.com', '9924762200', NULL, 'test message', 1, '2021-07-29 00:42:13', '2021-07-29 00:42:13', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_contact_us_page`
--

CREATE TABLE `admin_contact_us_page` (
  `id` int(10) UNSIGNED NOT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `whatsapp_url` text COLLATE utf8mb4_unicode_ci,
  `instagram_url` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_contact_us_page`
--

INSERT INTO `admin_contact_us_page` (`id`, `phone`, `whatsapp_url`, `instagram_url`, `email`, `address`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(2, '+965 0007-0007, +965 0007-0007', 'https://www.whatsapp.com', 'https://www.instagram.com/', 'info@badel.com', 'ABC Luxury Center, Ground Floor, Kuwait City, Kuwait', 1, '2021-05-24 01:24:40', '2021-07-27 01:56:47', NULL, 4, 4, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_contact_us_page_description`
--

CREATE TABLE `admin_contact_us_page_description` (
  `id` int(10) UNSIGNED NOT NULL,
  `admin_contact_us_id` int(11) NOT NULL COMMENT 'FK = admin_contact_us',
  `language_id` int(11) NOT NULL COMMENT 'FK = admin_languages',
  `title` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone_text` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `instagram_text1` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `instagram_text2` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `emai_text` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address_text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_contact_us_page_description`
--

INSERT INTO `admin_contact_us_page_description` (`id`, `admin_contact_us_id`, `language_id`, `title`, `phone_text`, `instagram_text1`, `instagram_text2`, `emai_text`, `address_text`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(3, 2, 1, 'Contact Us', 'Phone', 'Find Your Products', 'Follow Us on Instagram', '', 'Venue', 1, '2021-05-24 01:24:40', '2021-07-27 01:47:39', NULL, 4, 4, NULL),
(4, 2, 2, 'Get In Touch with Us', 'اتصل بنا عبر الهاتف', 'Find Your Products', 'Follow Us on Instagram', 'Write to us a message', 'Our Office Location', 1, '2021-05-24 01:24:40', '2021-06-29 21:42:12', NULL, 4, 2, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_country`
--

CREATE TABLE `admin_country` (
  `id` int(10) UNSIGNED NOT NULL,
  `sorting` int(11) DEFAULT NULL,
  `shipping_charge` text COLLATE utf8mb4_unicode_ci,
  `is_default` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `country_code` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `currency_code` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `currency_rate` double DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_country`
--

INSERT INTO `admin_country` (`id`, `sorting`, `shipping_charge`, `is_default`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`, `country_code`, `currency_code`, `currency_rate`) VALUES
(1, 1, '10', '0', 0, '2021-02-25 03:31:36', '2021-04-01 01:44:44', '2021-04-01 01:44:44', 2, 4, 4, NULL, NULL, NULL),
(2, 1, '2.5', '1', 1, '2021-03-11 14:33:58', '2021-07-23 10:00:11', NULL, 4, 4, NULL, NULL, 'KWD', 1),
(3, 8, '10', '0', 1, '2021-03-15 10:46:20', '2021-07-23 10:00:11', NULL, 2, 4, NULL, NULL, 'SAR', 12.48),
(4, 2, '10', '0', 1, '2021-03-15 10:47:30', '2021-07-13 10:00:12', NULL, 2, 4, NULL, NULL, 'QAR', 12.11),
(5, 3, '10', '0', 1, '2021-03-15 14:35:26', '2021-05-08 21:48:08', NULL, 4, 4, NULL, NULL, 'OMR', 1.28),
(6, 4, '10', '0', 1, '2021-03-15 21:58:22', '2021-05-12 10:00:11', NULL, 2, 4, NULL, NULL, 'BHD', 1.25),
(7, 5, '10', '0', 1, '2021-03-15 22:07:06', '2021-07-23 10:00:11', NULL, 2, 4, NULL, NULL, 'AED', 12.22),
(8, 8, '20', '0', 1, '2021-04-01 01:49:38', '2021-04-01 01:50:06', '2021-04-01 01:50:06', 4, 2, 2, NULL, NULL, NULL),
(9, 6, '20', '0', 1, '2021-04-01 01:49:40', '2021-07-20 10:00:14', NULL, 2, 4, NULL, NULL, 'USD', 3.33),
(10, 7, '18', '0', 1, '2021-04-01 01:51:50', '2021-07-22 10:00:13', NULL, 2, 4, NULL, NULL, 'GBP', 2.42);

-- --------------------------------------------------------

--
-- Table structure for table `admin_country_description`
--

CREATE TABLE `admin_country_description` (
  `id` int(10) UNSIGNED NOT NULL,
  `country_id` int(11) NOT NULL DEFAULT '0' COMMENT 'FK = admin_country',
  `language_id` int(11) NOT NULL COMMENT 'FK = admin_languages',
  `country_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_time` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_country_description`
--

INSERT INTO `admin_country_description` (`id`, `country_id`, `language_id`, `country_name`, `delivery_time`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, 1, 'India', '12-15 Days', 1, '2021-02-25 03:31:36', '2021-04-01 01:44:44', '2021-04-01 01:44:44', 2, 4, 4),
(2, 2, 1, 'Kuwait', '1-3', 1, '2021-03-11 14:33:58', '2021-03-11 14:33:58', NULL, 4, NULL, NULL),
(3, 3, 1, 'Saudi Arabia', '4-7', 1, '2021-03-15 10:46:20', '2021-04-10 05:26:18', NULL, 2, 2, NULL),
(4, 4, 1, 'Qatar', '4-7', 1, '2021-03-15 10:47:30', '2021-04-10 05:25:41', NULL, 2, 2, NULL),
(5, 5, 1, 'Oman', '5-7', 1, '2021-03-15 14:35:26', '2021-03-15 14:35:26', NULL, 4, NULL, NULL),
(6, 6, 1, 'Bahrain', '5-7', 1, '2021-03-15 21:58:22', '2021-03-15 21:58:22', NULL, 2, NULL, NULL),
(7, 7, 1, 'UAE', '5-7', 1, '2021-03-15 22:07:06', '2021-03-15 22:07:06', NULL, 2, NULL, NULL),
(8, 8, 1, 'USA', '5-7 Days', 1, '2021-04-01 01:49:38', '2021-04-01 01:50:06', '2021-04-01 01:50:06', 4, 2, 2),
(9, 9, 1, 'United States', '7-14', 1, '2021-04-01 01:49:40', '2021-04-01 01:49:40', NULL, 2, NULL, NULL),
(10, 10, 1, 'United Kingdom', '7-12', 1, '2021-04-01 01:51:50', '2021-04-01 01:51:50', NULL, 2, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_coupon`
--

CREATE TABLE `admin_coupon` (
  `id` int(10) UNSIGNED NOT NULL,
  `coupon_code` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `coupon_description` longtext COLLATE utf8mb4_unicode_ci,
  `coupon_discount_in` enum('P','F') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'P' COMMENT 'P=Percentage,F=Flat',
  `coupon_discount` double(10,2) NOT NULL,
  `from_date` date NOT NULL,
  `to_date` date NOT NULL,
  `allow_multiple` tinyint(1) NOT NULL DEFAULT '0',
  `allow_all` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_coupon`
--

INSERT INTO `admin_coupon` (`id`, `coupon_code`, `coupon_description`, `coupon_discount_in`, `coupon_discount`, `from_date`, `to_date`, `allow_multiple`, `allow_all`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'test10', NULL, 'P', 10.00, '2021-08-05', '2021-08-31', 1, 0, 1, '2021-08-04 23:45:40', '2021-08-06 07:33:02', NULL, 4, 4, NULL),
(2, 'test20', NULL, 'P', 20.00, '2021-08-06', '2021-08-31', 1, 1, 1, '2021-08-06 07:43:49', '2021-08-06 07:45:26', NULL, 4, 4, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_coupon_code`
--

CREATE TABLE `admin_coupon_code` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `coupon_id` int(10) UNSIGNED DEFAULT NULL,
  `coupon_code` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `coupon_discount_in` enum('P','F') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'P' COMMENT 'P=Percentage,F=Flat',
  `coupon_discount` double(10,3) NOT NULL,
  `coupon_description` longtext COLLATE utf8mb4_unicode_ci,
  `from_date` date NOT NULL,
  `to_date` date NOT NULL,
  `allow_multiple` tinyint(1) NOT NULL DEFAULT '0',
  `allow_all` tinyint(1) NOT NULL DEFAULT '0',
  `is_applied` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_coupon_code`
--

INSERT INTO `admin_coupon_code` (`id`, `user_id`, `email`, `coupon_id`, `coupon_code`, `coupon_discount_in`, `coupon_discount`, `coupon_description`, `from_date`, `to_date`, `allow_multiple`, `allow_all`, `is_applied`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, 'uditprajapati9791@gmail.com', 1, 'test10', 'P', 10.000, 'Test10', '2021-08-05', '2021-08-31', 1, 0, 0, 1, '2021-08-04 23:46:19', '2021-08-06 07:34:19', NULL, 1, 4, NULL),
(2, 1, 'uditprajapati9791@gmail.com', 1, 'test10', 'P', 10.000, 'Allow All', '2021-08-05', '2021-08-05', 1, 1, 0, 1, '2021-08-05 00:02:50', '2021-08-05 00:02:50', NULL, 1, NULL, NULL),
(3, NULL, NULL, 2, 'test20', 'P', 20.000, 'Allow All', '2021-08-06', '2021-08-31', 1, 1, 0, 1, '2021-08-06 07:53:36', '2021-08-06 07:53:36', NULL, NULL, NULL, NULL),
(4, NULL, NULL, 2, 'test20', 'P', 20.000, 'Allow All', '2021-08-06', '2021-08-31', 1, 1, 0, 1, '2021-08-06 07:57:24', '2021-08-06 07:57:24', NULL, NULL, NULL, NULL),
(5, NULL, NULL, 2, 'test20', 'P', 20.000, 'Allow All', '2021-08-06', '2021-08-31', 1, 1, 0, 1, '2021-08-06 07:59:37', '2021-08-06 07:59:37', NULL, NULL, NULL, NULL),
(6, NULL, NULL, 2, 'test20', 'P', 20.000, 'Allow All', '2021-08-06', '2021-08-31', 1, 1, 0, 1, '2021-08-06 07:59:58', '2021-08-06 07:59:58', NULL, NULL, NULL, NULL),
(7, NULL, NULL, 2, 'test20', 'P', 20.000, 'Allow All', '2021-08-06', '2021-08-31', 1, 1, 0, 1, '2021-08-06 08:00:59', '2021-08-06 08:00:59', NULL, NULL, NULL, NULL),
(8, NULL, NULL, 2, 'test20', 'P', 20.000, 'Allow All', '2021-08-06', '2021-08-31', 1, 1, 0, 1, '2021-08-06 08:07:17', '2021-08-06 08:07:17', NULL, NULL, NULL, NULL),
(9, NULL, NULL, 2, 'test20', 'P', 20.000, 'Allow All', '2021-08-06', '2021-08-31', 1, 1, 0, 1, '2021-08-06 08:07:34', '2021-08-06 08:07:34', NULL, NULL, NULL, NULL),
(10, NULL, NULL, 2, 'test20', 'P', 20.000, 'Allow All', '2021-08-06', '2021-08-31', 1, 1, 0, 1, '2021-08-06 08:07:53', '2021-08-06 08:07:53', NULL, NULL, NULL, NULL),
(11, NULL, NULL, 2, 'test20', 'P', 20.000, 'Allow All', '2021-08-06', '2021-08-31', 1, 1, 0, 1, '2021-08-06 08:08:17', '2021-08-06 08:08:17', NULL, NULL, NULL, NULL),
(12, NULL, NULL, 2, 'test20', 'P', 20.000, 'Allow All', '2021-08-06', '2021-08-31', 1, 1, 0, 1, '2021-08-06 08:08:34', '2021-08-06 08:08:34', NULL, NULL, NULL, NULL),
(13, NULL, NULL, 2, 'test20', 'P', 20.000, 'Allow All', '2021-08-06', '2021-08-31', 1, 1, 0, 1, '2021-08-06 08:09:35', '2021-08-06 08:09:35', NULL, NULL, NULL, NULL),
(14, NULL, NULL, 2, 'test20', 'P', 20.000, 'Allow All', '2021-08-06', '2021-08-31', 1, 1, 0, 1, '2021-08-06 08:09:46', '2021-08-06 08:09:46', NULL, NULL, NULL, NULL),
(15, NULL, NULL, 2, 'test20', 'P', 20.000, 'Allow All', '2021-08-06', '2021-08-31', 1, 1, 0, 1, '2021-08-06 08:11:24', '2021-08-06 08:11:24', NULL, NULL, NULL, NULL),
(16, NULL, NULL, 2, 'test20', 'P', 20.000, 'Allow All', '2021-08-06', '2021-08-31', 1, 1, 0, 1, '2021-08-06 08:11:36', '2021-08-06 08:11:36', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_courier_company`
--

CREATE TABLE `admin_courier_company` (
  `id` int(10) UNSIGNED NOT NULL,
  `company_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `link` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_courier_company`
--

INSERT INTO `admin_courier_company` (`id`, `company_name`, `link`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'DHL', 'https://www.dhl.com/in-en/home/tracking.html', 1, '2021-02-28 18:41:23', '2021-02-28 18:41:23', NULL, 2, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_currencies`
--

CREATE TABLE `admin_currencies` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `symbol_left` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `symbol_right` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_id` int(10) UNSIGNED DEFAULT NULL COMMENT 'FK = sadmin_countries',
  `position` varchar(12) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Left/Right/Left with Space/Right with Space',
  `decimal_point` char(1) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `thousands_seperator` char(1) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `decimal_seperator` char(1) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `value` double(13,8) DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `is_current` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_currencies`
--

INSERT INTO `admin_currencies` (`id`, `title`, `code`, `symbol_left`, `symbol_right`, `country_id`, `position`, `decimal_point`, `thousands_seperator`, `decimal_seperator`, `value`, `is_default`, `is_current`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'KD', 'KD', NULL, 'KD', NULL, 'Right', '1', NULL, '1', 1.00000000, 1, 1, 1, '2021-02-24 00:25:19', '2021-02-24 00:25:19', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_home_category`
--

CREATE TABLE `admin_home_category` (
  `id` int(10) UNSIGNED NOT NULL,
  `sorting` int(11) NOT NULL,
  `type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `setting_key` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `setting_val` longtext COLLATE utf8mb4_unicode_ci,
  `img_height` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `img_width` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `img_size` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_multi_lang` tinyint(1) NOT NULL DEFAULT '0',
  `is_require` tinyint(1) NOT NULL DEFAULT '0',
  `can_edit` tinyint(1) NOT NULL DEFAULT '1',
  `validation` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_home_category`
--

INSERT INTO `admin_home_category` (`id`, `sorting`, `type`, `setting_key`, `setting_val`, `img_height`, `img_width`, `img_size`, `description`, `is_multi_lang`, `is_require`, `can_edit`, `validation`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, 'text', 'Title 1', 'Dresses', '', '', '', 'To change text on position of \"Dara\"', 0, 1, 1, '', 1, '2021-02-24 00:25:19', '2021-04-07 16:50:23', NULL, NULL, 4, NULL),
(2, 2, 'file', 'Image 1', 'public/home/category/iT1KeMVMg3CymaBA6qYcwztKy4Tv3uroHDPW94wH.jpg', '310', '350', '', 'Image to show below Title 1 (Dara)', 0, 0, 1, '', 1, '2021-02-24 00:25:19', '2021-04-08 14:18:19', NULL, NULL, 4, NULL),
(3, 3, 'text', 'URL 1', 'https://salmamusab.com/product/dresses', '', '', '', 'URL for Image 1 (Ex: http://localhost/salma-musab)', 0, 1, 1, 'url', 1, '2021-02-24 00:25:19', '2021-04-07 16:50:23', NULL, NULL, 4, NULL),
(4, 4, 'text', 'Title 2', 'Tops', '', '', '', 'To change text on position of \"Abaya\"', 0, 1, 1, '', 1, '2021-02-24 00:25:19', '2021-04-07 16:50:23', NULL, NULL, 4, NULL),
(5, 5, 'file', 'Image 2', 'public/home/category/NF1UvdcUeQYdyQEKObXMOp6viQNVg0UiRTLqT6BU.jpg', '350', '350', '', 'Image to show below Title 2 (Abaya)', 0, 0, 1, '', 1, '2021-02-24 00:25:19', '2021-04-07 17:43:56', NULL, NULL, 4, NULL),
(6, 6, 'text', 'URL 2', 'https://salmamusab.com/product/tops', '', '', '', 'URL for Image 2 (Ex: http://localhost/salma-musab)', 0, 1, 1, 'url', 1, '2021-02-24 00:25:19', '2021-04-07 16:50:23', NULL, NULL, 4, NULL),
(7, 7, 'text', 'Title 3', 'Kaftans', '', '', '', 'To change text on position of \"Bisht\"', 0, 1, 1, '', 1, '2021-02-24 00:25:19', '2021-04-07 22:53:09', NULL, NULL, 4, NULL),
(8, 8, 'file', 'Image 3', 'public/home/category/HxClRvtvGZyu0NPJXydDoEhi8tu5nqINPXghKJug.jpg', '737', '350', '', 'Image to show below Title 3 (Bisht)', 0, 0, 1, '', 1, '2021-02-24 00:25:19', '2021-04-07 16:50:23', NULL, NULL, 4, NULL),
(9, 9, 'text', 'URL 3', 'https://salmamusab.com/product/kaftans', '', '', '', 'URL for Image 3 (Ex: http://localhost/salma-musab)', 0, 1, 1, 'url', 1, '2021-02-24 00:25:19', '2021-04-07 16:50:23', NULL, NULL, 4, NULL),
(10, 10, 'text', 'Title 4', 'Sets', '', '', '', 'To change text on position of \"Dress\"', 0, 1, 1, '', 1, '2021-02-24 00:25:19', '2021-04-07 16:56:14', NULL, NULL, 4, NULL),
(11, 11, 'file', 'Image 4', 'public/home/category/ZckFrLPNXBZzxIQCYpPCUzAa6Sa4un2Z5fJPfeKu.jpg', '437', '350', '', 'Image to show below Title 4 (Dress)', 0, 0, 1, '', 1, '2021-02-24 00:25:19', '2021-04-07 16:56:14', NULL, NULL, 4, NULL),
(12, 12, 'text', 'URL 4', 'https://salmamusab.com/product/sets', '', '', '', 'URL for Image 4 (Ex: http://localhost/salma-musab)', 0, 1, 1, 'url', 1, '2021-02-24 00:25:19', '2021-04-07 16:56:14', NULL, NULL, 4, NULL),
(13, 13, 'text', 'Title 5', 'Bisht', '', '', '', 'To change text on position of \"Kaftan\"', 0, 1, 1, '', 1, '2021-02-24 00:25:19', '2021-04-07 16:56:14', NULL, NULL, 4, NULL),
(14, 14, 'file', 'Image 5', 'public/home/category/n8XGbq7dT5KZwOZW2usjuwt1lpZ2pn3CcIqXWjnX.jpg', '1030', '1080', '', 'Image to show below Title 6 (Kaftan)', 0, 0, 1, '', 1, '2021-02-24 00:25:19', '2021-04-07 16:56:14', NULL, NULL, 4, NULL),
(15, 15, 'text', 'URL 5', 'https://salmamusab.com/product/coverups-bishts', '', '', '', 'URL for Image 5 (Ex: http://localhost/salma-musab)', 0, 1, 1, 'url', 1, '2021-02-24 00:25:19', '2021-04-07 16:56:14', NULL, NULL, 4, NULL),
(16, 16, 'text', 'Title 6', 'Coverups', '', '', '', 'To change text on position of \"Tops\"', 0, 1, 1, '', 1, '2021-02-24 00:25:19', '2021-04-07 17:56:06', NULL, NULL, 4, NULL),
(17, 17, 'file', 'Image 6', 'public/home/category/2I5GvMvJVnfIqnTg2vyj5QP2KIVBTdshMVxioHS1.jpg', '419', '350', '', 'Image to show below Title 6 (Tops)', 0, 0, 1, '', 1, '2021-02-24 00:25:19', '2021-04-07 17:55:04', NULL, NULL, 4, NULL),
(18, 18, 'text', 'URL 6', 'https://salmamusab.com/product/coverups-bishts', '', '', '', 'URL for Image 4 (Ex: http://localhost/salma-musab)', 0, 1, 1, 'url', 1, '2021-02-24 00:25:19', '2021-04-07 17:55:03', NULL, NULL, 4, NULL),
(19, 19, 'text', 'Title 7', 'Accessories', '', '', '', 'To change text on position of \"Skirts\"', 0, 1, 1, '', 1, '2021-02-24 00:25:19', '2021-04-07 17:43:56', NULL, NULL, 4, NULL),
(20, 20, 'file', 'Image 7', 'public/home/category/73M5pFwBOxdftcs2yh3auD1Oe4D9JrmAH3SJ9AyE.jpg', '350', '350', '', 'Image to show below Title 7 (Skirts)', 0, 0, 1, '', 1, '2021-02-24 00:25:19', '2021-04-07 17:43:56', NULL, NULL, 4, NULL),
(21, 21, 'text', 'URL 7', 'https://salmamusab.com/product/kuwait-brooches', '', '', '', 'URL for Image 7 (Ex: http://localhost/salma-musab)', 0, 1, 1, 'url', 1, '2021-02-24 00:25:19', '2021-04-13 12:13:07', NULL, NULL, 4, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_home_latest_collection`
--

CREATE TABLE `admin_home_latest_collection` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` int(11) DEFAULT NULL COMMENT 'admin_category',
  `sub_category_id` int(11) DEFAULT NULL COMMENT 'admin_sub_category',
  `product_id` int(11) DEFAULT NULL COMMENT 'admin_product',
  `image` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_center` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin_languages`
--

CREATE TABLE `admin_languages` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` char(6) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` text COLLATE utf8mb4_unicode_ci,
  `direction` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'LTR / RTL',
  `is_default` tinyint(1) DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_languages`
--

INSERT INTO `admin_languages` (`id`, `name`, `code`, `image`, `direction`, `is_default`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'English', 'en', NULL, 'LTR', 1, 1, '2021-02-24 00:25:14', '2021-02-24 00:25:14', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_manufacturers`
--

CREATE TABLE `admin_manufacturers` (
  `id` int(10) UNSIGNED NOT NULL,
  `manufacturer_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `manufacturer_image` longtext COLLATE utf8mb4_unicode_ci,
  `manufacturer_url` longtext COLLATE utf8mb4_unicode_ci,
  `manufacturer_slug` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin_media`
--

CREATE TABLE `admin_media` (
  `id` int(10) UNSIGNED NOT NULL,
  `sorting` int(11) NOT NULL,
  `text` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_url` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `link_url` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_media`
--

INSERT INTO `admin_media` (`id`, `sorting`, `text`, `title`, `image_url`, `link_url`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 2, 'Issue 33 May/June 18', 'Khaleejesque', 'public/media/qt6WNTCGZacpRqnMTSuUnhFrsIAyneQTCuOzr4AT.jpg', 'https://salmamusab.com/media-pdf/SM-khaleejesque.pdf', 1, '2021-02-24 01:09:23', '2021-04-08 12:31:20', NULL, 2, 4, NULL),
(2, 3, 'Prion gravida nibh v', 'ALEF', 'public/media/qZoJTgKbzd6gsHF2aG14ppNoiIvBYbxkiIIHtDW9.jpg', 'http://localhost/salma-musab', 0, '2021-02-24 01:09:59', '2021-04-08 11:39:07', NULL, 2, 4, NULL),
(3, 4, 'Prion gravida nibh v', 'ALEF', 'public/media/TFiQKi3b0l52nnxyAezuXfkC0nBpPAlQd1pJpDgi.jpg', 'http://localhost/salma-musab', 0, '2021-02-24 01:11:00', '2021-04-08 11:39:03', NULL, 2, 4, NULL),
(4, 1, 'Issue 1639 Vol.55', 'Osrati Magazine', 'public/media/9harqWFc7KJggrW9pM89MPzSVl9tfcBVTQFlZBEv.jpg', 'https://salmamusab.com/media-pdf/SM-Osrati-Magazine-copy.pdf', 1, '2021-02-24 01:12:10', '2021-04-08 12:27:41', NULL, 2, 4, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_monogram_color`
--

CREATE TABLE `admin_monogram_color` (
  `id` int(10) UNSIGNED NOT NULL,
  `color_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Color Title',
  `color_hash` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sorting` int(11) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_monogram_color`
--

INSERT INTO `admin_monogram_color` (`id`, `color_name`, `color_hash`, `sorting`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Red', '#C81616', 0, 1, '2021-08-03 06:42:15', '2021-08-03 06:51:31', '2021-08-03 06:51:31', 4, 4, 4),
(2, 'Blue', '#1937B2', 1, 1, '2021-08-03 06:47:16', '2021-08-03 06:54:05', NULL, 4, 4, NULL),
(3, 'Green', '#15CC38', 2, 1, '2021-08-03 06:51:46', '2021-08-03 06:54:06', NULL, 4, 4, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_monogram_font_style`
--

CREATE TABLE `admin_monogram_font_style` (
  `id` int(10) UNSIGNED NOT NULL,
  `sorting` int(11) DEFAULT NULL,
  `style_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Folder Name',
  `style_slug` text COLLATE utf8mb4_unicode_ci,
  `style_image` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `has_border` tinyint(1) NOT NULL DEFAULT '0',
  `has_varient` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_monogram_font_style`
--

INSERT INTO `admin_monogram_font_style` (`id`, `sorting`, `style_name`, `style_slug`, `style_image`, `has_border`, `has_varient`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(13, 1, 'Rounded', 'rounded', 'public/monogram/font01_1628596298.png', 0, 1, 1, '2021-08-10 06:21:38', '2021-08-10 06:21:38', NULL, 4, 4, NULL),
(14, 2, 'Rounded2', 'rounded2', 'public/monogram/font03_1628658768.png', 0, 1, 1, '2021-08-10 23:42:48', '2021-08-10 23:42:48', NULL, 4, 4, NULL),
(15, 3, 'TEst2', 'test2', 'public/monogram/font02_1628664404.png', 0, 1, 1, '2021-08-11 01:16:44', '2021-08-11 01:16:44', NULL, 4, 4, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_monogram_image`
--

CREATE TABLE `admin_monogram_image` (
  `id` int(10) UNSIGNED NOT NULL,
  `font_style_id` int(10) UNSIGNED NOT NULL COMMENT 'FK=admin_monogram_font_style',
  `letter` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'A-Z',
  `left_image` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `center_image` text COLLATE utf8mb4_unicode_ci,
  `right_image` text COLLATE utf8mb4_unicode_ci,
  `single_image` text COLLATE utf8mb4_unicode_ci,
  `sorting` int(11) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_monogram_image`
--

INSERT INTO `admin_monogram_image` (`id`, `font_style_id`, `letter`, `left_image`, `center_image`, `right_image`, `single_image`, `sorting`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(17, 13, 'A', 'public/monogram/rounded/Left_A.svg', 'public/monogram/rounded/Center_A.svg', 'public/monogram/rounded/Right_A.svg', NULL, NULL, 1, '2021-08-10 06:21:38', '2021-08-10 06:21:38', NULL, 4, 4, NULL),
(18, 13, 'B', 'public/monogram/rounded/Left_B.svg', 'public/monogram/rounded/Center_B.svg', 'public/monogram/rounded/Right_B.svg', NULL, NULL, 1, '2021-08-10 06:21:38', '2021-08-10 06:21:38', NULL, 4, 4, NULL),
(19, 14, 'A', 'public/monogram/rounded2/Left_A.svg', 'public/monogram/rounded2/Center_A.svg', 'public/monogram/rounded2/Right_A.svg', NULL, NULL, 1, '2021-08-10 23:42:48', '2021-08-10 23:42:48', NULL, 4, 4, NULL),
(20, 14, 'B', 'public/monogram/rounded2/Left_B.svg', 'public/monogram/rounded2/Center_B.svg', 'public/monogram/rounded2/Right_B.svg', NULL, NULL, 1, '2021-08-10 23:42:48', '2021-08-10 23:42:48', NULL, 4, 4, NULL),
(21, 15, 'A', '', 'public/monogram/test2/Center_A.svg', NULL, NULL, NULL, 1, '2021-08-11 01:16:44', '2021-08-11 01:16:44', NULL, 4, NULL, NULL),
(22, 15, 'B', '', 'public/monogram/test2/Center_B.svg', NULL, NULL, NULL, 1, '2021-08-11 01:16:44', '2021-08-11 01:16:44', NULL, 4, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_monogram_letter_count`
--

CREATE TABLE `admin_monogram_letter_count` (
  `id` int(10) UNSIGNED NOT NULL,
  `letter_count_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_monogram_letter_count`
--

INSERT INTO `admin_monogram_letter_count` (`id`, `letter_count_name`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Single Letter', '2021-08-03 02:13:01', '2021-08-03 02:13:01', NULL, NULL, NULL, NULL),
(2, 'Two Letter', '2021-08-03 02:13:01', '2021-08-03 02:13:01', NULL, NULL, NULL, NULL),
(3, 'Three Letter', '2021-08-03 02:13:01', '2021-08-03 02:13:01', NULL, NULL, NULL, NULL),
(4, 'More than three', '2021-08-03 02:13:01', '2021-08-03 02:13:01', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_monogram_master`
--

CREATE TABLE `admin_monogram_master` (
  `id` int(10) UNSIGNED NOT NULL,
  `font_style_id` int(11) DEFAULT NULL COMMENT 'FK=admin_monogram_font_style',
  `type` enum('initials','color','placement') COLLATE utf8mb4_unicode_ci NOT NULL,
  `value1` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `value2` text COLLATE utf8mb4_unicode_ci,
  `sorting` int(11) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_monogram_master`
--

INSERT INTO `admin_monogram_master` (`id`, `font_style_id`, `type`, `value1`, `value2`, `sorting`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(65, 13, 'initials', '1', NULL, NULL, 1, '2021-08-10 06:21:38', '2021-08-10 06:21:38', NULL, 4, NULL, NULL),
(66, 13, 'initials', '2', NULL, NULL, 1, '2021-08-10 06:21:38', '2021-08-10 06:21:38', NULL, 4, NULL, NULL),
(67, 130, 'initials', '3', NULL, NULL, 1, '2021-08-10 06:21:38', '2021-08-10 06:21:38', NULL, 4, NULL, NULL),
(68, 13, 'placement', '1', NULL, NULL, 1, '2021-08-10 06:21:38', '2021-08-10 06:21:38', NULL, 4, NULL, NULL),
(69, 13, 'placement', '3', NULL, NULL, 1, '2021-08-10 06:21:38', '2021-08-10 06:21:38', NULL, 4, NULL, NULL),
(70, 13, 'placement', '2', NULL, NULL, 1, '2021-08-10 06:21:38', '2021-08-10 06:21:38', NULL, 4, NULL, NULL),
(71, 13, 'color', '2', NULL, NULL, 1, '2021-08-10 06:21:38', '2021-08-10 06:21:38', NULL, 4, NULL, NULL),
(72, 13, 'color', '3', NULL, NULL, 1, '2021-08-10 06:21:38', '2021-08-10 06:21:38', NULL, 4, NULL, NULL),
(73, 14, 'initials', '1', NULL, NULL, 1, '2021-08-10 23:42:48', '2021-08-11 00:32:59', '2021-08-11 00:32:59', 4, NULL, NULL),
(74, 14, 'initials', '2', NULL, NULL, 1, '2021-08-10 23:42:48', '2021-08-11 00:32:59', '2021-08-11 00:32:59', 4, NULL, NULL),
(75, 14, 'initials', '3', NULL, NULL, 1, '2021-08-10 23:42:48', '2021-08-11 00:32:59', '2021-08-11 00:32:59', 4, NULL, NULL),
(76, 14, 'placement', '1', NULL, NULL, 1, '2021-08-10 23:42:48', '2021-08-11 00:32:59', '2021-08-11 00:32:59', 4, NULL, NULL),
(77, 14, 'placement', '3', NULL, NULL, 1, '2021-08-10 23:42:48', '2021-08-11 00:32:59', '2021-08-11 00:32:59', 4, NULL, NULL),
(79, 14, 'color', '2', NULL, NULL, 1, '2021-08-10 23:42:48', '2021-08-11 00:32:59', '2021-08-11 00:32:59', 4, NULL, NULL),
(81, 14, 'initials', '1', NULL, NULL, 1, '2021-08-11 00:32:59', '2021-08-11 00:33:12', '2021-08-11 00:33:12', 4, NULL, NULL),
(82, 14, 'initials', '2', NULL, NULL, 1, '2021-08-11 00:32:59', '2021-08-11 00:33:12', '2021-08-11 00:33:12', 4, NULL, NULL),
(83, 14, 'initials', '3', NULL, NULL, 1, '2021-08-11 00:32:59', '2021-08-11 00:33:12', '2021-08-11 00:33:12', 4, NULL, NULL),
(84, 14, 'placement', '1', NULL, NULL, 1, '2021-08-11 00:32:59', '2021-08-11 00:33:12', '2021-08-11 00:33:12', 4, NULL, NULL),
(85, 14, 'placement', '3', NULL, NULL, 1, '2021-08-11 00:32:59', '2021-08-11 00:33:12', '2021-08-11 00:33:12', 4, NULL, NULL),
(86, 14, 'color', '2', NULL, NULL, 1, '2021-08-11 00:32:59', '2021-08-11 00:33:12', '2021-08-11 00:33:12', 4, NULL, NULL),
(87, 14, 'initials', '1', NULL, NULL, 1, '2021-08-11 00:33:12', '2021-08-11 00:36:43', '2021-08-11 00:36:43', 4, NULL, NULL),
(88, 14, 'initials', '2', NULL, NULL, 1, '2021-08-11 00:33:12', '2021-08-11 00:36:43', '2021-08-11 00:36:43', 4, NULL, NULL),
(89, 14, 'initials', '3', NULL, NULL, 1, '2021-08-11 00:33:12', '2021-08-11 00:36:43', '2021-08-11 00:36:43', 4, NULL, NULL),
(90, 14, 'placement', '1', NULL, NULL, 1, '2021-08-11 00:33:12', '2021-08-11 00:36:43', '2021-08-11 00:36:43', 4, NULL, NULL),
(91, 14, 'placement', '3', NULL, NULL, 1, '2021-08-11 00:33:12', '2021-08-11 00:36:43', '2021-08-11 00:36:43', 4, NULL, NULL),
(92, 14, 'color', '2', NULL, NULL, 1, '2021-08-11 00:33:12', '2021-08-11 00:36:43', '2021-08-11 00:36:43', 4, NULL, NULL),
(93, 14, 'initials', '1', NULL, NULL, 1, '2021-08-11 00:36:43', '2021-08-11 00:37:22', '2021-08-11 00:37:22', 4, NULL, NULL),
(94, 14, 'initials', '2', NULL, NULL, 1, '2021-08-11 00:36:43', '2021-08-11 00:37:22', '2021-08-11 00:37:22', 4, NULL, NULL),
(95, 14, 'initials', '3', NULL, NULL, 1, '2021-08-11 00:36:43', '2021-08-11 00:37:22', '2021-08-11 00:37:22', 4, NULL, NULL),
(96, 14, 'placement', '1', NULL, NULL, 1, '2021-08-11 00:36:43', '2021-08-11 00:37:22', '2021-08-11 00:37:22', 4, NULL, NULL),
(97, 14, 'placement', '3', NULL, NULL, 1, '2021-08-11 00:36:43', '2021-08-11 00:37:22', '2021-08-11 00:37:22', 4, NULL, NULL),
(98, 14, 'color', '2', NULL, NULL, 1, '2021-08-11 00:36:43', '2021-08-11 00:37:22', '2021-08-11 00:37:22', 4, NULL, NULL),
(99, 14, 'initials', '1', NULL, NULL, 1, '2021-08-11 00:37:22', '2021-08-11 00:37:35', '2021-08-11 00:37:35', 4, NULL, NULL),
(100, 14, 'initials', '2', NULL, NULL, 1, '2021-08-11 00:37:22', '2021-08-11 00:37:35', '2021-08-11 00:37:35', 4, NULL, NULL),
(101, 14, 'initials', '3', NULL, NULL, 1, '2021-08-11 00:37:22', '2021-08-11 00:37:35', '2021-08-11 00:37:35', 4, NULL, NULL),
(102, 14, 'placement', '1', NULL, NULL, 1, '2021-08-11 00:37:22', '2021-08-11 00:37:35', '2021-08-11 00:37:35', 4, NULL, NULL),
(103, 14, 'placement', '3', NULL, NULL, 1, '2021-08-11 00:37:22', '2021-08-11 00:37:35', '2021-08-11 00:37:35', 4, NULL, NULL),
(104, 14, 'color', '2', NULL, NULL, 1, '2021-08-11 00:37:22', '2021-08-11 00:37:35', '2021-08-11 00:37:35', 4, NULL, NULL),
(105, 14, 'initials', '1', NULL, NULL, 1, '2021-08-11 00:37:35', '2021-08-11 00:37:52', '2021-08-11 00:37:52', 4, NULL, NULL),
(106, 14, 'initials', '2', NULL, NULL, 1, '2021-08-11 00:37:35', '2021-08-11 00:37:52', '2021-08-11 00:37:52', 4, NULL, NULL),
(107, 14, 'initials', '3', NULL, NULL, 1, '2021-08-11 00:37:35', '2021-08-11 00:37:52', '2021-08-11 00:37:52', 4, NULL, NULL),
(108, 14, 'placement', '1', NULL, NULL, 1, '2021-08-11 00:37:35', '2021-08-11 00:37:52', '2021-08-11 00:37:52', 4, NULL, NULL),
(109, 14, 'placement', '3', NULL, NULL, 1, '2021-08-11 00:37:35', '2021-08-11 00:37:52', '2021-08-11 00:37:52', 4, NULL, NULL),
(110, 14, 'color', '2', NULL, NULL, 1, '2021-08-11 00:37:35', '2021-08-11 00:37:52', '2021-08-11 00:37:52', 4, NULL, NULL),
(111, 14, 'initials', '1', NULL, NULL, 1, '2021-08-11 00:37:52', '2021-08-11 01:16:01', '2021-08-11 01:16:01', 4, NULL, NULL),
(112, 14, 'initials', '2', NULL, NULL, 1, '2021-08-11 00:37:52', '2021-08-11 01:16:01', '2021-08-11 01:16:01', 4, NULL, NULL),
(113, 14, 'initials', '3', NULL, NULL, 1, '2021-08-11 00:37:52', '2021-08-11 01:16:01', '2021-08-11 01:16:01', 4, NULL, NULL),
(114, 14, 'placement', '1', NULL, NULL, 1, '2021-08-11 00:37:52', '2021-08-11 01:16:01', '2021-08-11 01:16:01', 4, NULL, NULL),
(115, 14, 'placement', '3', NULL, NULL, 1, '2021-08-11 00:37:52', '2021-08-11 01:16:01', '2021-08-11 01:16:01', 4, NULL, NULL),
(116, 14, 'color', '2', NULL, NULL, 1, '2021-08-11 00:37:52', '2021-08-11 01:16:01', '2021-08-11 01:16:01', 4, NULL, NULL),
(117, 14, 'initials', '1', NULL, NULL, 1, '2021-08-11 01:16:01', '2021-08-11 01:16:01', NULL, 4, NULL, NULL),
(118, 14, 'initials', '2', NULL, NULL, 1, '2021-08-11 01:16:01', '2021-08-11 01:16:01', NULL, 4, NULL, NULL),
(119, 14, 'placement', '1', NULL, NULL, 1, '2021-08-11 01:16:01', '2021-08-11 01:16:01', NULL, 4, NULL, NULL),
(120, 14, 'placement', '3', NULL, NULL, 1, '2021-08-11 01:16:01', '2021-08-11 01:16:01', NULL, 4, NULL, NULL),
(121, 14, 'color', '2', NULL, NULL, 1, '2021-08-11 01:16:01', '2021-08-11 01:16:01', NULL, 4, NULL, NULL),
(122, 15, 'initials', '1', NULL, NULL, 1, '2021-08-11 01:16:44', '2021-08-11 01:16:44', NULL, 4, NULL, NULL),
(123, 15, 'placement', '1', NULL, NULL, 1, '2021-08-11 01:16:44', '2021-08-11 01:16:44', NULL, 4, NULL, NULL),
(124, 15, 'placement', '3', NULL, NULL, 1, '2021-08-11 01:16:44', '2021-08-11 01:16:44', NULL, 4, NULL, NULL),
(125, 15, 'placement', '2', NULL, NULL, 1, '2021-08-11 01:16:44', '2021-08-11 01:16:44', NULL, 4, NULL, NULL),
(126, 15, 'color', '2', NULL, NULL, 1, '2021-08-11 01:16:44', '2021-08-11 01:16:44', NULL, 4, NULL, NULL),
(127, 15, 'color', '3', NULL, NULL, 1, '2021-08-11 01:16:44', '2021-08-11 01:16:44', NULL, 4, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_monogram_placement`
--

CREATE TABLE `admin_monogram_placement` (
  `id` int(10) UNSIGNED NOT NULL,
  `placement_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `placement_desc` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `placement_image` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `placement_price` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sorting` int(11) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_monogram_placement`
--

INSERT INTO `admin_monogram_placement` (`id`, `placement_name`, `placement_desc`, `placement_image`, `placement_price`, `sorting`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Monogram Size : 3\"', 'Left', 'public/monogram/placement1_1628062859.png', '0', 1, 1, '2021-08-04 02:11:00', '2021-08-04 05:37:15', NULL, 4, 4, NULL),
(2, 'Monogram Size : 8\"', 'Center', 'public/monogram/placement2_1628063116.png', '0', 3, 1, '2021-08-04 02:15:16', '2021-08-04 05:37:15', NULL, 4, 4, NULL),
(3, 'Monogram Size : 6\"', 'Right', 'public/monogram/placement3_1628063133.png', '0', 2, 1, '2021-08-04 02:15:33', '2021-08-04 05:37:15', NULL, 4, 4, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_orders_status`
--

CREATE TABLE `admin_orders_status` (
  `id` int(10) UNSIGNED NOT NULL,
  `sorting` int(11) DEFAULT '0',
  `order_status` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `show_in_list` tinyint(1) NOT NULL DEFAULT '1',
  `show_on_cancel_return` tinyint(1) NOT NULL DEFAULT '0',
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_orders_status`
--

INSERT INTO `admin_orders_status` (`id`, `sorting`, `order_status`, `show_in_list`, `show_on_cancel_return`, `is_default`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, 'Process', 1, 0, 1, 1, '2021-02-24 00:25:19', '2021-02-24 00:25:19', NULL, NULL, NULL, NULL),
(2, 2, 'Ready to Ship', 1, 0, 0, 1, '2021-02-24 00:25:19', '2021-02-24 00:25:19', NULL, NULL, NULL, NULL),
(3, 3, 'Shipped', 1, 0, 0, 1, '2021-02-24 00:25:19', '2021-02-24 00:25:19', NULL, NULL, NULL, NULL),
(4, 4, 'Delivered', 1, 0, 0, 1, '2021-02-24 00:25:19', '2021-02-24 00:25:19', NULL, NULL, NULL, NULL),
(5, 5, 'Cancel', 1, 1, 0, 1, '2021-02-24 00:25:19', '2021-02-24 00:25:19', NULL, NULL, NULL, NULL),
(6, 6, 'Return', 1, 1, 0, 1, '2021-02-24 00:25:19', '2021-02-24 00:25:19', NULL, NULL, NULL, NULL),
(7, 7, 'Pending', 0, 0, 0, 1, '2021-02-24 00:25:19', '2021-02-24 00:25:19', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_order_status_history`
--

CREATE TABLE `admin_order_status_history` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(11) NOT NULL COMMENT 'FK = orders',
  `order_status_id` int(11) NOT NULL COMMENT 'FK = admin_order',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_order_status_history`
--

INSERT INTO `admin_order_status_history` (`id`, `order_id`, `order_status_id`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 24, 4, 1, '2021-08-06 07:33:47', '2021-08-06 07:33:47', NULL, 4, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_products`
--

CREATE TABLE `admin_products` (
  `id` int(10) UNSIGNED NOT NULL,
  `sorting` int(11) DEFAULT NULL,
  `category_type` text COLLATE utf8mb4_unicode_ci,
  `category_id` int(255) DEFAULT NULL,
  `products_slug` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_sku` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_regular_price` double(10,3) NOT NULL,
  `product_sale_price` double(10,3) DEFAULT NULL,
  `is_product_sale_price_null` tinyint(1) NOT NULL DEFAULT '0',
  `product_weight` double(10,2) DEFAULT NULL,
  `brand_id` int(10) UNSIGNED DEFAULT NULL COMMENT 'admin_brand',
  `have_price_variant` tinyint(1) NOT NULL DEFAULT '0',
  `have_size` tinyint(1) DEFAULT '0',
  `have_color` tinyint(1) DEFAULT '0',
  `discount_in` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `discount` float(10,3) DEFAULT NULL,
  `unit_id` int(10) UNSIGNED DEFAULT NULL COMMENT 'admin_unit',
  `color_id` int(10) UNSIGNED DEFAULT NULL COMMENT 'admin_color',
  `product_quantity` int(11) DEFAULT NULL,
  `product_size` tinyint(1) NOT NULL DEFAULT '0',
  `is_new_arrival` tinyint(1) NOT NULL DEFAULT '0',
  `product_seo` tinyint(1) NOT NULL DEFAULT '0',
  `product_seo_title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_seo_description` longtext COLLATE utf8mb4_unicode_ci,
  `product_seo_url` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_seo_keyword` longtext COLLATE utf8mb4_unicode_ci,
  `intl_shipping` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'International Shipping',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_products`
--

INSERT INTO `admin_products` (`id`, `sorting`, `category_type`, `category_id`, `products_slug`, `product_sku`, `product_regular_price`, `product_sale_price`, `is_product_sale_price_null`, `product_weight`, `brand_id`, `have_price_variant`, `have_size`, `have_color`, `discount_in`, `discount`, `unit_id`, `color_id`, `product_quantity`, `product_size`, `is_new_arrival`, `product_seo`, `product_seo_title`, `product_seo_description`, `product_seo_url`, `product_seo_keyword`, `intl_shipping`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 0, NULL, 1, 'product-1', 'Product 1', 15.000, NULL, 1, NULL, 1, 1, NULL, NULL, 'P', 10.000, NULL, NULL, 109, 0, 1, 1, 'Product 1', 'Product 1', NULL, NULL, 1, 1, '2021-07-29 06:06:35', '2021-08-13 04:09:37', '2021-08-13 04:09:37', 4, 4, 4),
(2, 0, NULL, 1, 'test-r', 'fff', 160.000, 140.800, 0, NULL, 2, 0, NULL, NULL, 'P', 12.000, NULL, NULL, 79, 0, 1, 0, NULL, NULL, NULL, NULL, 1, 1, '2021-07-30 04:11:59', '2021-08-13 04:09:40', '2021-08-13 04:09:40', 4, 4, 4),
(3, 0, NULL, 1, 'test-product-2', 'fff', 20.000, 20.000, 1, NULL, 2, 1, NULL, NULL, 'P', 12.000, NULL, NULL, 30, 0, 1, 0, NULL, NULL, NULL, NULL, 0, 1, '2021-08-05 05:34:29', '2021-08-13 04:09:43', '2021-08-13 04:09:43', 4, 4, 4),
(4, 0, NULL, 1, 'test-12-08', 'TEST-12-08', 100.000, 80.000, 0, 17.00, 1, 1, 1, 1, 'P', 1.000, NULL, NULL, 640, 0, 0, 0, NULL, NULL, NULL, NULL, 1, 1, '2021-08-12 06:05:16', '2021-08-13 04:09:47', '2021-08-13 04:09:47', 4, 4, 4),
(5, 0, NULL, 1, 'large-bed-sheet', 'etst', 100.000, 90.000, 0, 0.50, 2, 1, 1, 1, 'P', 10.000, NULL, NULL, 190, 0, 1, 0, NULL, NULL, NULL, NULL, 0, 1, '2021-08-13 02:02:49', '2021-08-13 04:09:50', '2021-08-13 04:09:50', 4, 4, 4),
(6, 1, NULL, 1, 'small-bed-sheet', 'bed sheet', 500.000, 450.000, 0, 1.00, 1, 1, 0, 0, 'P', 10.000, NULL, NULL, 20, 0, 0, 0, NULL, NULL, NULL, NULL, 1, 1, '2021-08-13 03:33:57', '2021-08-13 04:09:53', '2021-08-13 04:09:53', 4, 4, 4),
(7, 1, NULL, 1, 'alexandra-flat-sheet', '24234', 160.000, 126.400, 0, 150.00, 1, 1, 1, 1, 'P', 10.000, NULL, NULL, 3600, 0, 1, 0, NULL, NULL, NULL, NULL, 0, 1, '2021-08-13 04:12:07', '2021-08-16 11:22:33', '2021-08-16 11:22:33', 4, 4, 4),
(8, 2, NULL, 1, 'golden-stripes', '24234', 160.000, 160.000, 1, 150.00, 1, 1, 1, 1, 'P', 20.000, NULL, NULL, 600, 0, 1, 0, NULL, NULL, NULL, NULL, 0, 1, '2021-08-13 04:17:40', '2021-08-16 11:22:28', '2021-08-16 11:22:28', 4, 4, 4),
(9, 3, NULL, 1, 'large-bed-sheet', 'Large Bed Sheet', 123.000, NULL, 0, 1.00, 1, 1, 1, 1, 'P', 1.000, NULL, NULL, 211, 0, 0, 0, NULL, NULL, NULL, NULL, 0, 1, '2021-08-13 05:19:24', '2021-08-16 11:22:22', '2021-08-16 11:22:22', 4, 4, 4),
(10, 1, NULL, 1, 'new-cotton-bed-sheet-001', 'P101', 0.100, 0.100, 1, 1.00, 1, 0, 0, 0, 'P', NULL, NULL, NULL, 100, 0, 1, 0, NULL, NULL, NULL, NULL, 0, 1, '2021-08-16 11:25:10', '2021-08-19 07:15:58', NULL, 4, 4, NULL),
(11, 2, NULL, 1, 'large-cotton-bed-sheet', '10001', 100.000, 90.000, 0, 1.00, 1, 1, 0, 1, 'P', 10.000, NULL, NULL, 200, 0, 1, 0, NULL, NULL, NULL, NULL, 0, 1, '2021-08-16 11:27:48', '2021-08-19 01:15:35', NULL, 4, 4, NULL),
(12, 3, NULL, 1, 'double-bedsheets-with-full-size', '1002', 10.000, 10.000, 1, 2.50, 2, 1, 1, 1, 'P', NULL, NULL, NULL, 30, 0, 1, 0, NULL, NULL, NULL, NULL, 0, 1, '2021-08-16 11:35:52', '2021-08-19 01:15:38', NULL, 4, 4, NULL),
(13, 4, NULL, 1, 'cotton-double-bedsheet-with-2-pillow-covers', '1004', 50.000, 50.000, 1, 1.20, 1, 1, 1, 1, 'P', 0.000, NULL, NULL, 20, 0, 1, 0, NULL, NULL, NULL, NULL, 0, 1, '2021-08-16 11:39:20', '2021-08-19 01:15:39', NULL, 4, 4, NULL),
(14, 5, NULL, 1, '100-cotton-bedsheets-for-double-bed-with-2-pillow-covers', '10002', 100.000, 50.000, 0, 0.50, 3, 1, 0, 1, 'P', 50.000, NULL, NULL, 600, 0, 1, 0, NULL, NULL, NULL, NULL, 0, 1, '2021-08-16 11:44:17', '2021-08-16 23:10:01', NULL, 4, 4, NULL),
(15, 6, NULL, 2, 'haber-premium-light-weight-100-cotton-bath-towel', '20001', 100.000, 90.000, 0, 0.50, 3, 1, 0, 1, 'P', 10.000, NULL, NULL, 30, 0, 1, 0, NULL, NULL, NULL, NULL, 0, 1, '2021-08-16 11:48:45', '2021-08-19 01:15:42', NULL, 4, 4, NULL),
(16, 7, NULL, 2, 'luxury-bath-turkish-towels', '30001', 100.000, 90.000, 0, 1.50, 1, 1, 0, 1, 'P', 10.000, NULL, NULL, 200, 0, 1, 0, NULL, NULL, NULL, NULL, 0, 1, '2021-08-16 23:04:38', '2021-08-19 01:15:44', NULL, 4, 4, NULL),
(17, 8, NULL, 1, 'super-soft-thin-bath-towels', '30002', 19.990, 19.990, 1, 0.50, 2, 0, 0, 0, 'P', NULL, NULL, NULL, 10, 0, 0, 0, NULL, NULL, NULL, NULL, 0, 1, '2021-08-16 23:07:03', '2021-08-19 06:40:30', NULL, 4, 4, NULL),
(18, 9, NULL, 2, 'banana-yarn-super-soft-face-towels', '30003', 30.000, 30.000, 1, 1.50, 2, 0, 0, 0, 'P', NULL, NULL, NULL, 30, 0, 0, 0, NULL, NULL, NULL, NULL, 0, 1, '2021-08-16 23:09:36', '2021-08-16 23:09:37', NULL, 4, 4, NULL),
(19, 10, NULL, 2, 'bamboo-yarn-luxury-bath-turkish-towels', '30004', 10.000, 10.000, 1, 0.50, 3, 1, 0, 1, 'P', NULL, NULL, NULL, 20, 0, 0, 0, NULL, NULL, NULL, NULL, 0, 1, '2021-08-16 23:11:15', '2021-08-16 23:11:50', NULL, 4, 4, NULL),
(20, 11, NULL, 1, 'duvet-cover-king-size-premium-cotton', '40001', 10.000, 10.000, 1, 0.50, 2, 1, 0, 1, 'P', NULL, NULL, NULL, 20, 0, 0, 0, NULL, NULL, NULL, NULL, 0, 1, '2021-08-16 23:19:21', '2021-08-16 23:20:36', NULL, 4, 4, NULL),
(21, 12, NULL, 1, 'ultra-luxury-bath-towels', '40002', 10.000, 10.000, 1, 0.50, 3, 0, 0, 0, 'P', NULL, NULL, NULL, 10, 0, 0, 0, NULL, NULL, NULL, NULL, 0, 1, '2021-08-16 23:23:18', '2021-08-16 23:23:31', NULL, 4, 4, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_products_attributes`
--

CREATE TABLE `admin_products_attributes` (
  `id` int(10) UNSIGNED NOT NULL,
  `products_id` int(10) UNSIGNED NOT NULL COMMENT 'FK = admin_products',
  `weight` float(10,3) DEFAULT NULL,
  `color_id` int(255) DEFAULT NULL,
  `size_id` int(10) UNSIGNED DEFAULT NULL COMMENT 'FK = admin_size',
  `quantity` int(11) DEFAULT NULL,
  `product_regular_price` float(10,3) DEFAULT NULL,
  `product_sale_price` float(10,3) DEFAULT NULL,
  `is_product_sale_price_null` tinyint(1) NOT NULL DEFAULT '0',
  `discount_in` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `discount` float(10,3) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_products_attributes`
--

INSERT INTO `admin_products_attributes` (`id`, `products_id`, `weight`, `color_id`, `size_id`, `quantity`, `product_regular_price`, `product_sale_price`, `is_product_sale_price_null`, `discount_in`, `discount`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 4, 1.000, 1, 1, 160, 100.000, 80.000, 0, 'P', 20.000, 1, '2021-08-13 01:04:06', '2021-08-13 01:54:06', NULL, 4, 4, NULL),
(2, 4, 2.000, 1, 2, 160, 200.000, 150.000, 0, 'P', 25.000, 1, '2021-08-13 01:04:06', '2021-08-13 01:54:06', NULL, 4, 4, NULL),
(3, 4, 3.000, 3, 1, 160, 300.000, 210.000, 0, 'P', 30.000, 1, '2021-08-13 01:04:06', '2021-08-13 01:54:06', NULL, 4, 4, NULL),
(4, 4, 4.000, 3, 2, 160, 400.000, 240.000, 0, 'P', 40.000, 1, '2021-08-13 01:04:06', '2021-08-13 01:54:06', NULL, 4, 4, NULL),
(5, 4, 1.000, 1, NULL, 160, 100.000, 50.000, 0, 'P', 50.000, 1, '2021-08-13 01:04:56', '2021-08-13 01:53:27', NULL, 4, 4, NULL),
(6, 4, 3.000, 3, NULL, 160, 200.000, 180.000, 0, 'P', 10.000, 1, '2021-08-13 01:04:56', '2021-08-13 01:53:27', NULL, 4, 4, NULL),
(7, 4, 5.000, NULL, 1, 10, 50.000, 40.000, 0, 'P', 20.000, 1, '2021-08-13 01:05:42', '2021-08-13 01:53:58', NULL, 4, 4, NULL),
(8, 4, 6.000, NULL, 2, 11, 200.000, 190.000, 0, 'P', 5.000, 1, '2021-08-13 01:05:42', '2021-08-13 01:53:58', NULL, 4, 4, NULL),
(9, 5, 0.500, 1, 1, 10, 100.000, 90.000, 0, 'P', 10.000, 1, '2021-08-13 02:08:38', '2021-08-13 02:14:58', NULL, 4, 4, NULL),
(10, 5, 1.050, 3, 1, 10, 100.000, 95.000, 0, 'P', 5.000, 1, '2021-08-13 02:08:39', '2021-08-13 02:18:00', NULL, 4, 4, NULL),
(11, 5, 0.500, 1, 2, 40, 100.000, 90.000, 0, 'P', 10.000, 1, '2021-08-13 02:13:15', '2021-08-13 02:14:58', NULL, 4, 4, NULL),
(12, 5, 2.600, 3, 2, 20, 220.000, 198.000, 0, 'P', 10.000, 1, '2021-08-13 02:13:15', '2021-08-13 02:18:00', NULL, 4, 4, NULL),
(13, 5, 0.500, 4, 1, 80, 100.000, 90.000, 0, 'P', 10.000, 1, '2021-08-13 02:18:00', '2021-08-13 02:18:00', NULL, 4, NULL, NULL),
(14, 5, 0.500, 4, 2, 80, 100.000, 90.000, 0, 'P', 10.000, 1, '2021-08-13 02:18:00', '2021-08-13 02:18:00', NULL, 4, NULL, NULL),
(15, 7, 150.000, 3, 1, 100, 160.000, 144.000, 0, 'P', 10.000, 1, '2021-08-13 04:14:26', '2021-08-16 06:13:50', NULL, 4, 4, NULL),
(16, 7, 150.000, 3, 2, 100, 160.000, 134.400, 0, 'P', 16.000, 1, '2021-08-13 04:14:26', '2021-08-16 06:13:50', NULL, 4, 4, NULL),
(17, 7, 150.000, 3, 3, 100, 160.000, 132.800, 0, 'P', 17.000, 1, '2021-08-13 04:14:26', '2021-08-16 06:13:50', NULL, 4, 4, NULL),
(18, 7, 150.000, 7, 1, 100, 160.000, 140.800, 0, 'P', 12.000, 1, '2021-08-13 04:14:26', '2021-08-16 06:13:50', NULL, 4, 4, NULL),
(19, 7, 150.000, 7, 2, 100, 160.000, 131.200, 0, 'P', 18.000, 1, '2021-08-13 04:14:26', '2021-08-16 06:13:50', NULL, 4, 4, NULL),
(20, 7, 150.000, 7, 3, 100, 160.000, 129.600, 0, 'P', 19.000, 1, '2021-08-13 04:14:26', '2021-08-16 06:13:50', NULL, 4, 4, NULL),
(21, 7, 150.000, 12, 1, 100, 160.000, 139.200, 0, 'P', 13.000, 1, '2021-08-13 04:14:26', '2021-08-16 06:13:50', NULL, 4, 4, NULL),
(22, 7, 150.000, 12, 2, 100, 160.000, 128.000, 0, 'P', 20.000, 1, '2021-08-13 04:14:26', '2021-08-16 06:13:50', NULL, 4, 4, NULL),
(23, 7, 150.000, 12, 3, 100, 160.000, 126.400, 0, 'P', 21.000, 1, '2021-08-13 04:14:26', '2021-08-16 06:13:50', NULL, 4, 4, NULL),
(24, 8, 150.000, 1, 1, 100, 160.000, 160.000, 1, 'P', 20.000, 1, '2021-08-13 05:18:14', '2021-08-13 05:18:14', NULL, 4, NULL, NULL),
(25, 8, 150.000, 1, 2, 100, 160.000, 160.000, 1, 'P', 20.000, 1, '2021-08-13 05:18:14', '2021-08-13 05:18:14', NULL, 4, NULL, NULL),
(26, 8, 150.000, 3, 1, 100, 160.000, 160.000, 1, 'P', 20.000, 1, '2021-08-13 05:18:14', '2021-08-13 05:18:14', NULL, 4, NULL, NULL),
(27, 8, 150.000, 3, 2, 100, 160.000, 160.000, 1, 'P', 20.000, 1, '2021-08-13 05:18:14', '2021-08-13 05:18:14', NULL, 4, NULL, NULL),
(28, 8, 150.000, 2, 1, 100, 160.000, 160.000, 1, 'P', 20.000, 1, '2021-08-13 05:18:14', '2021-08-13 05:18:14', NULL, 4, NULL, NULL),
(29, 8, 150.000, 2, 2, 100, 160.000, 160.000, 1, 'P', 20.000, 1, '2021-08-13 05:18:14', '2021-08-13 05:18:14', NULL, 4, NULL, NULL),
(30, 7, 150.000, 1, 1, 900, 160.000, 142.400, 0, 'P', 11.000, 1, '2021-08-13 05:22:44', '2021-08-16 06:13:50', NULL, 4, 4, NULL),
(31, 7, 150.000, 1, 2, 900, 160.000, 137.600, 0, 'P', 14.000, 1, '2021-08-13 05:22:44', '2021-08-16 06:13:50', NULL, 4, 4, NULL),
(32, 7, 150.000, 1, 3, 900, 160.000, 136.000, 0, 'P', 15.000, 1, '2021-08-13 05:22:44', '2021-08-16 06:13:50', NULL, 4, 4, NULL),
(33, 9, 1.000, 1, 1, 0, 123.000, 121.770, 0, 'P', 1.000, 1, '2021-08-13 05:23:40', '2021-08-13 05:28:26', NULL, 4, 4, NULL),
(34, 9, 1.000, 1, 2, 0, 123.000, 121.770, 0, 'P', 1.000, 1, '2021-08-13 05:23:40', '2021-08-13 05:28:26', NULL, 4, 4, NULL),
(35, 9, 1.000, 2, 1, 11, 123.000, 121.770, 0, 'P', 1.000, 1, '2021-08-13 05:23:40', '2021-08-13 05:28:26', NULL, 4, 4, NULL),
(36, 9, 1.000, 2, 2, 200, 123.000, 121.770, 0, 'P', 1.000, 1, '2021-08-13 05:23:40', '2021-08-13 05:28:26', NULL, 4, 4, NULL),
(37, 11, 1.000, 7, NULL, 100, 100.000, 90.000, 0, 'P', 10.000, 1, '2021-08-16 11:28:58', '2021-08-16 11:28:58', NULL, 4, NULL, NULL),
(38, 11, 0.500, 12, NULL, 100, 100.000, 90.000, 0, 'P', 10.000, 1, '2021-08-16 11:28:58', '2021-08-16 11:28:58', NULL, 4, NULL, NULL),
(39, 12, 2.500, 3, 1, 10, 10.000, 10.000, 1, 'P', NULL, 1, '2021-08-16 11:37:02', '2021-08-16 11:37:02', NULL, 4, NULL, NULL),
(40, 12, 2.700, 3, 2, 10, 15.000, 15.000, 1, 'P', NULL, 1, '2021-08-16 11:37:02', '2021-08-16 11:37:02', NULL, 4, NULL, NULL),
(41, 12, 3.000, 3, 3, 10, 20.000, 20.000, 1, 'P', NULL, 1, '2021-08-16 11:37:02', '2021-08-16 11:37:02', NULL, 4, NULL, NULL),
(42, 13, 1.200, 3, 3, 10, 50.000, 50.000, 1, 'P', 0.000, 1, '2021-08-16 11:40:22', '2021-08-16 11:40:22', NULL, 4, NULL, NULL),
(43, 13, 1.200, 7, 3, 10, 50.000, 50.000, 1, 'P', 0.000, 1, '2021-08-16 11:40:22', '2021-08-16 11:40:22', NULL, 4, NULL, NULL),
(44, 14, 0.500, 7, NULL, 200, 100.000, 50.000, 0, 'P', 50.000, 1, '2021-08-16 11:45:06', '2021-08-16 11:45:06', NULL, 4, NULL, NULL),
(45, 14, 0.500, 12, NULL, 200, 100.000, 50.000, 0, 'P', 50.000, 1, '2021-08-16 11:45:06', '2021-08-16 11:45:06', NULL, 4, NULL, NULL),
(46, 14, 0.500, 17, NULL, 200, 100.000, 50.000, 0, 'P', 50.000, 1, '2021-08-16 11:45:06', '2021-08-16 11:45:06', NULL, 4, NULL, NULL),
(47, 15, 0.500, 3, NULL, 10, 100.000, 90.000, 0, 'P', 10.000, 1, '2021-08-16 11:49:48', '2021-08-16 11:49:48', NULL, 4, NULL, NULL),
(48, 15, 0.500, 17, NULL, 20, 100.000, 90.000, 0, 'P', 10.000, 1, '2021-08-16 11:49:48', '2021-08-16 11:49:48', NULL, 4, NULL, NULL),
(49, 16, 1.500, 12, NULL, 100, 100.000, 90.000, 0, 'P', 10.000, 1, '2021-08-16 23:05:24', '2021-08-16 23:05:24', NULL, 4, NULL, NULL),
(50, 16, 1.500, 17, NULL, 100, 100.000, 90.000, 0, 'P', 10.000, 1, '2021-08-16 23:05:24', '2021-08-16 23:05:24', NULL, 4, NULL, NULL),
(51, 19, 0.500, 2, NULL, 10, 10.000, 10.000, 1, 'P', NULL, 1, '2021-08-16 23:11:50', '2021-08-16 23:11:50', NULL, 4, NULL, NULL),
(52, 19, 0.500, 3, NULL, 10, 10.000, 10.000, 1, 'P', NULL, 1, '2021-08-16 23:11:50', '2021-08-16 23:11:50', NULL, 4, NULL, NULL),
(53, 20, 0.500, 2, NULL, 10, 10.000, 10.000, 1, 'P', NULL, 1, '2021-08-16 23:20:36', '2021-08-16 23:20:36', NULL, 4, NULL, NULL),
(54, 20, 0.500, 7, NULL, 10, 10.000, 10.000, 1, 'P', NULL, 1, '2021-08-16 23:20:36', '2021-08-16 23:20:36', NULL, 4, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_products_categories`
--

CREATE TABLE `admin_products_categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `products_id` int(10) UNSIGNED NOT NULL COMMENT 'FK = admin_products',
  `categories_id` int(10) UNSIGNED NOT NULL COMMENT 'FK = admin_categories',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_products_categories`
--

INSERT INTO `admin_products_categories` (`id`, `products_id`, `categories_id`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(2, 1, 11, 1, '2021-07-29 06:06:35', '2021-07-29 06:51:28', '2021-07-29 06:51:28', 4, NULL, NULL),
(3, 1, 11, 1, '2021-07-29 06:51:28', '2021-07-29 06:51:36', '2021-07-29 06:51:36', 4, NULL, NULL),
(4, 1, 11, 1, '2021-07-29 06:51:36', '2021-08-06 01:06:12', '2021-08-06 01:06:12', 4, NULL, NULL),
(5, 2, 11, 1, '2021-07-30 04:11:59', '2021-07-30 04:12:36', '2021-07-30 04:12:36', 4, NULL, NULL),
(6, 2, 11, 1, '2021-07-30 04:12:36', '2021-08-13 04:09:40', '2021-08-13 04:09:40', 4, 4, 4),
(7, 3, 11, 1, '2021-08-05 05:34:29', '2021-08-13 04:09:43', '2021-08-13 04:09:43', 4, 4, 4),
(8, 1, 11, 1, '2021-08-06 01:06:12', '2021-08-06 01:08:55', '2021-08-06 01:08:55', 4, NULL, NULL),
(9, 1, 11, 1, '2021-08-06 01:08:55', '2021-08-13 04:09:37', '2021-08-13 04:09:37', 4, 4, 4),
(10, 4, 11, 1, '2021-08-12 06:05:16', '2021-08-13 04:09:47', '2021-08-13 04:09:47', 4, 4, 4),
(11, 5, 11, 1, '2021-08-13 02:02:49', '2021-08-13 04:09:50', '2021-08-13 04:09:50', 4, 4, 4),
(12, 6, 11, 1, '2021-08-13 03:33:57', '2021-08-13 04:09:53', '2021-08-13 04:09:53', 4, 4, 4),
(13, 7, 11, 1, '2021-08-13 04:12:07', '2021-08-13 04:20:27', '2021-08-13 04:20:27', 4, NULL, NULL),
(14, 8, 11, 1, '2021-08-13 04:17:40', '2021-08-13 04:18:16', '2021-08-13 04:18:16', 4, NULL, NULL),
(15, 8, 11, 1, '2021-08-13 04:18:16', '2021-08-13 04:20:01', '2021-08-13 04:20:01', 4, NULL, NULL),
(16, 8, 11, 1, '2021-08-13 04:20:01', '2021-08-16 11:22:28', '2021-08-16 11:22:28', 4, 4, 4),
(17, 7, 11, 1, '2021-08-13 04:20:27', '2021-08-16 11:22:33', '2021-08-16 11:22:33', 4, 4, 4),
(18, 9, 11, 1, '2021-08-13 05:19:24', '2021-08-13 06:07:26', '2021-08-13 06:07:26', 4, NULL, NULL),
(19, 9, 11, 1, '2021-08-13 06:07:26', '2021-08-13 06:08:20', '2021-08-13 06:08:20', 4, NULL, NULL),
(20, 9, 11, 1, '2021-08-13 06:08:20', '2021-08-13 06:10:18', '2021-08-13 06:10:18', 4, NULL, NULL),
(21, 9, 11, 1, '2021-08-13 06:10:18', '2021-08-13 06:11:23', '2021-08-13 06:11:23', 4, NULL, NULL),
(22, 9, 11, 1, '2021-08-13 06:11:23', '2021-08-13 06:12:29', '2021-08-13 06:12:29', 4, NULL, NULL),
(23, 9, 11, 1, '2021-08-13 06:12:29', '2021-08-13 06:13:08', '2021-08-13 06:13:08', 4, NULL, NULL),
(24, 9, 11, 1, '2021-08-13 06:13:08', '2021-08-13 06:15:03', '2021-08-13 06:15:03', 4, NULL, NULL),
(25, 9, 11, 1, '2021-08-13 06:15:03', '2021-08-13 06:15:33', '2021-08-13 06:15:33', 4, NULL, NULL),
(26, 9, 11, 1, '2021-08-13 06:15:33', '2021-08-13 06:16:01', '2021-08-13 06:16:01', 4, NULL, NULL),
(27, 9, 11, 1, '2021-08-13 06:16:01', '2021-08-13 06:30:10', '2021-08-13 06:30:10', 4, NULL, NULL),
(28, 9, 11, 1, '2021-08-13 06:30:10', '2021-08-13 07:16:53', '2021-08-13 07:16:53', 4, NULL, NULL),
(29, 9, 11, 1, '2021-08-13 07:16:53', '2021-08-13 07:17:36', '2021-08-13 07:17:36', 4, NULL, NULL),
(30, 9, 11, 1, '2021-08-13 07:17:36', '2021-08-13 07:19:08', '2021-08-13 07:19:08', 4, NULL, NULL),
(31, 9, 11, 1, '2021-08-13 07:19:08', '2021-08-16 11:22:22', '2021-08-16 11:22:22', 4, 4, 4),
(32, 10, 16, 1, '2021-08-16 11:25:10', '2021-08-19 06:12:34', '2021-08-19 06:12:34', 4, NULL, NULL),
(33, 11, 16, 1, '2021-08-16 11:27:48', '2021-08-16 11:27:48', NULL, 4, NULL, NULL),
(34, 12, 16, 1, '2021-08-16 11:35:52', '2021-08-16 11:35:52', NULL, 4, NULL, NULL),
(35, 13, 16, 1, '2021-08-16 11:39:20', '2021-08-16 11:39:20', NULL, 4, NULL, NULL),
(36, 14, 16, 1, '2021-08-16 11:44:17', '2021-08-16 11:44:17', NULL, 4, NULL, NULL),
(37, 15, 13, 1, '2021-08-16 11:48:45', '2021-08-16 11:48:45', NULL, 4, NULL, NULL),
(38, 15, 14, 1, '2021-08-16 11:48:45', '2021-08-16 11:48:45', NULL, 4, NULL, NULL),
(39, 16, 13, 1, '2021-08-16 23:04:38', '2021-08-16 23:04:38', NULL, 4, NULL, NULL),
(40, 17, 13, 1, '2021-08-16 23:07:03', '2021-08-19 06:40:30', '2021-08-19 06:40:30', 4, NULL, NULL),
(41, 18, 13, 1, '2021-08-16 23:09:36', '2021-08-16 23:09:36', NULL, 4, NULL, NULL),
(42, 19, 13, 1, '2021-08-16 23:11:15', '2021-08-16 23:11:15', NULL, 4, NULL, NULL),
(43, 19, 14, 1, '2021-08-16 23:11:15', '2021-08-16 23:11:15', NULL, 4, NULL, NULL),
(44, 20, 11, 1, '2021-08-16 23:19:21', '2021-08-16 23:19:21', NULL, 4, NULL, NULL),
(45, 21, 11, 1, '2021-08-16 23:23:18', '2021-08-16 23:23:31', '2021-08-16 23:23:31', 4, NULL, NULL),
(46, 21, 17, 1, '2021-08-16 23:23:18', '2021-08-16 23:23:31', '2021-08-16 23:23:31', 4, NULL, NULL),
(47, 21, 11, 1, '2021-08-16 23:23:31', '2021-08-16 23:23:31', NULL, 4, NULL, NULL),
(48, 21, 17, 1, '2021-08-16 23:23:31', '2021-08-16 23:23:31', NULL, 4, NULL, NULL),
(49, 10, 16, 1, '2021-08-19 06:12:34', '2021-08-19 06:17:06', '2021-08-19 06:17:06', 4, NULL, NULL),
(50, 10, 16, 1, '2021-08-19 06:17:06', '2021-08-19 06:17:15', '2021-08-19 06:17:15', 4, NULL, NULL),
(51, 10, 16, 1, '2021-08-19 06:17:15', '2021-08-19 06:17:52', '2021-08-19 06:17:52', 4, NULL, NULL),
(52, 10, 16, 1, '2021-08-19 06:17:52', '2021-08-19 06:18:24', '2021-08-19 06:18:24', 4, NULL, NULL),
(53, 10, 16, 1, '2021-08-19 06:18:24', '2021-08-19 06:19:21', '2021-08-19 06:19:21', 4, NULL, NULL),
(54, 10, 16, 1, '2021-08-19 06:19:21', '2021-08-19 06:19:33', '2021-08-19 06:19:33', 4, NULL, NULL),
(55, 10, 16, 1, '2021-08-19 06:19:33', '2021-08-19 06:19:53', '2021-08-19 06:19:53', 4, NULL, NULL),
(56, 10, 16, 1, '2021-08-19 06:19:53', '2021-08-19 07:09:46', '2021-08-19 07:09:46', 4, NULL, NULL),
(57, 17, 11, 1, '2021-08-19 06:40:30', '2021-08-19 07:16:12', '2021-08-19 07:16:12', 4, NULL, NULL),
(58, 17, 16, 1, '2021-08-19 06:40:30', '2021-08-19 07:16:12', '2021-08-19 07:16:12', 4, NULL, NULL),
(59, 10, 16, 1, '2021-08-19 07:09:46', '2021-08-19 07:15:48', '2021-08-19 07:15:48', 4, NULL, NULL),
(60, 10, 16, 1, '2021-08-19 07:15:48', '2021-08-19 07:15:58', '2021-08-19 07:15:58', 4, NULL, NULL),
(61, 10, 16, 1, '2021-08-19 07:15:58', '2021-08-19 07:15:58', NULL, 4, NULL, NULL),
(62, 17, 11, 1, '2021-08-19 07:16:13', '2021-08-19 07:16:13', NULL, 4, NULL, NULL),
(63, 17, 16, 1, '2021-08-19 07:16:13', '2021-08-19 07:16:13', NULL, 4, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_products_description`
--

CREATE TABLE `admin_products_description` (
  `id` int(10) UNSIGNED NOT NULL,
  `products_id` int(10) UNSIGNED NOT NULL COMMENT 'FK = admin_products',
  `language_id` int(11) NOT NULL COMMENT 'FK = admin_languages',
  `products_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `products_description` longtext COLLATE utf8mb4_unicode_ci,
  `product_return_exchange_policy` longtext COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_products_description`
--

INSERT INTO `admin_products_description` (`id`, `products_id`, `language_id`, `products_name`, `products_description`, `product_return_exchange_policy`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, 1, 'Product 1', 'Product 1', 'Return', 1, '2021-07-29 06:06:35', '2021-08-13 04:09:37', '2021-08-13 04:09:37', 4, 4, 4),
(2, 2, 1, 'test r', 'rd', NULL, 1, '2021-07-30 04:11:59', '2021-08-13 04:09:40', '2021-08-13 04:09:40', 4, 4, 4),
(3, 3, 1, 'test product 2', 'test product 2 &nbsp;&nbsp;', NULL, 1, '2021-08-05 05:34:30', '2021-08-13 04:09:43', '2021-08-13 04:09:43', 4, 4, 4),
(4, 4, 1, 'TEST-12-08', 'TEST-12-08', NULL, 1, '2021-08-12 06:05:17', '2021-08-13 04:09:47', '2021-08-13 04:09:47', 4, 4, 4),
(5, 5, 1, 'Large Bed Sheet', 'jgdkjfgkjn', NULL, 1, '2021-08-13 02:02:49', '2021-08-13 04:09:50', '2021-08-13 04:09:50', 4, 4, 4),
(6, 6, 1, 'Small Bed Sheet', 'Small Bed Sheet', 'This is a test product', 1, '2021-08-13 03:33:57', '2021-08-13 04:09:53', '2021-08-13 04:09:53', 4, 4, 4),
(7, 7, 1, 'Alexandra Flat Sheet', '<p>Onesie/ tshirt with name &amp; a brief definition of what it means</p>\r\n\r\n<p>Names with Allah are written only in English.</p>\r\n\r\n<p>Note: we write the meaning based on what we find, or something general about the child if we can&#39;t find a nice meaning. If you want something specific written for the meaning please write it in the comment below after you write the correct spelling of the name (maximum 2 short sentences). Please make sure the size &amp; name spelling is correct because after ordering it will not be exchanged or returned, thank you.</p>\r\n\r\n<p>This is some text about the detail of the product. This is some text about the detail of the product. This is some text about the detail of the product. This is some text about the detail of the product.</p>', '<p>This is some text about the detail of the product. This is some text about the detail of the product. This is some text about the detail of the product. This is some text about the detail of the product.</p>\r\n\r\n<p>This is some text about the detail of the product. This is some text about the detail of the product. This is some text about the detail of the product. This is some text about the detail of the product.</p>', 1, '2021-08-13 04:12:07', '2021-08-16 11:22:33', '2021-08-16 11:22:33', 4, 4, 4),
(8, 8, 1, 'Golden Stripes', 'test desc', NULL, 1, '2021-08-13 04:17:40', '2021-08-16 11:22:28', '2021-08-16 11:22:28', 4, 4, 4),
(9, 9, 1, 'Large Bed Sheet', 'Large Bed Sheet', NULL, 1, '2021-08-13 05:19:24', '2021-08-16 11:22:22', '2021-08-16 11:22:22', 4, 4, 4),
(10, 10, 1, 'New Cotton Bed Sheet 001', '<p>Onesie/ tshirt with name &amp; a brief definition of what it means</p>\r\n\r\n<p>Names with Allah are written only in English.</p>\r\n\r\n<p>Note: we write the meaning based on what we find, or something general about the child if we can&#39;t find a nice meaning. If you want something specific written for the meaning please write it in the comment below after you write the correct spelling of the name (maximum 2 short sentences). Please make sure the size &amp; name spelling is correct because after ordering it will not be exchanged or returned, thank you.</p>\r\n\r\n<p>This is some text about the detail of the product. This is some text about the detail of the product. This is some text about the detail of the product. This is some text about the detail of the product.</p>', NULL, 1, '2021-08-16 11:25:10', '2021-08-16 11:25:10', NULL, 4, NULL, NULL),
(11, 11, 1, 'Large Cotton Bed Sheet', 'New Cotton Bed Sheet 001', NULL, 1, '2021-08-16 11:27:49', '2021-08-16 11:27:49', NULL, 4, NULL, NULL),
(12, 12, 1, 'Double Bedsheets with full size', 'New Cotton Bed Sheet 001', NULL, 1, '2021-08-16 11:35:52', '2021-08-16 11:35:52', NULL, 4, NULL, NULL),
(13, 13, 1, 'Cotton Double Bedsheet with 2 Pillow Covers', 'Cotton Double Bedsheet with 2 Pillow Covers&nbsp;', NULL, 1, '2021-08-16 11:39:21', '2021-08-16 11:39:21', NULL, 4, NULL, NULL),
(14, 14, 1, '100% Cotton Bedsheets for Double Bed with 2 Pillow Covers', '100% Cotton Bedsheets for Double Bed with 2 Pillow Covers', NULL, 1, '2021-08-16 11:44:18', '2021-08-16 11:44:18', NULL, 4, NULL, NULL),
(15, 15, 1, 'Haber Premium Light Weight 100% Cotton Bath Towel', 'with Unique Micro Waffle Texture for Active Feel,&nbsp;', NULL, 1, '2021-08-16 11:48:45', '2021-08-16 11:48:45', NULL, 4, NULL, NULL),
(16, 16, 1, 'Luxury Bath Turkish Towels', 'Luxury Bath Turkish Towels', NULL, 1, '2021-08-16 23:04:39', '2021-08-16 23:04:39', NULL, 4, NULL, NULL),
(17, 17, 1, 'Super Soft Thin Bath Towels', 'Super Soft Thin Bath Towels', NULL, 1, '2021-08-16 23:07:03', '2021-08-16 23:07:03', NULL, 4, NULL, NULL),
(18, 18, 1, 'Banana Yarn - Super Soft Face Towels', 'Banana Yarn - Super Soft Face Towels', NULL, 1, '2021-08-16 23:09:37', '2021-08-16 23:09:37', NULL, 4, NULL, NULL),
(19, 19, 1, 'Bamboo Yarn - Luxury Bath Turkish Towels', 'Bamboo Yarn - Luxury Bath Turkish Towels', NULL, 1, '2021-08-16 23:11:16', '2021-08-16 23:11:16', NULL, 4, NULL, NULL),
(20, 20, 1, 'Duvet Cover  King Size - Premium Cotton', 'Duvet Cover &nbsp;King Size - Premium Cotton', NULL, 1, '2021-08-16 23:19:22', '2021-08-16 23:19:22', NULL, 4, NULL, NULL),
(21, 21, 1, 'Ultra-Luxury Bath Towels', 'Ultra-Luxury Bath Towels', NULL, 1, '2021-08-16 23:23:18', '2021-08-16 23:23:18', NULL, 4, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_products_images`
--

CREATE TABLE `admin_products_images` (
  `id` int(10) UNSIGNED NOT NULL,
  `products_id` int(10) UNSIGNED NOT NULL COMMENT 'FK = admin_products',
  `color_id` int(255) DEFAULT NULL,
  `image_url` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_thumb_url` longtext COLLATE utf8mb4_unicode_ci,
  `image_cart_url` longtext COLLATE utf8mb4_unicode_ci,
  `is_video` tinyint(1) NOT NULL DEFAULT '0',
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_products_images`
--

INSERT INTO `admin_products_images` (`id`, `products_id`, `color_id`, `image_url`, `image_thumb_url`, `image_cart_url`, `is_video`, `is_default`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, NULL, 'public/product/image/detail03red_1628231935.jpg', 'public/product/image/thumb/detail03red_1628231935.jpg', 'public/product/image/cart/detail03red_1628231935.jpg', 0, 1, 1, '2021-07-29 06:06:35', '2021-08-13 04:09:37', '2021-08-13 04:09:37', 4, 4, 4),
(2, 1, NULL, 'public/product/image/detail01_1627558595.jpg', 'public/product/image/thumb/detail01_1627558595.jpg', 'public/product/image/cart/detail01_1627558595.jpg', 0, 0, 1, '2021-07-29 06:06:35', '2021-08-06 01:08:47', '2021-08-06 01:08:47', 4, 4, 4),
(9, 2, NULL, 'public/product/image/detail01_1627638119.jpg', 'public/product/image/thumb/detail01_1627638119.jpg', 'public/product/image/cart/detail01_1627638119.jpg', 0, 1, 1, '2021-07-30 04:11:59', '2021-08-13 04:09:40', '2021-08-13 04:09:40', 4, 4, 4),
(10, 3, NULL, 'public/product/image/detail01_1628161469.jpg', 'public/product/image/thumb/detail01_1628161469.jpg', 'public/product/image/cart/detail01_1628161469.jpg', 0, 1, 1, '2021-08-05 05:34:29', '2021-08-13 04:09:43', '2021-08-13 04:09:43', 4, 4, 4),
(11, 1, 1, 'public/product/image/detail04violet_1628230781.jpg', 'public/product/image/thumb/detail04violet_1628230781.jpg', 'public/product/image/cart/detail04violet_1628230781.jpg', 0, 0, 1, '2021-08-06 00:49:41', '2021-08-13 04:09:37', '2021-08-13 04:09:37', 4, 4, 4),
(12, 1, 3, 'public/product/image/detail03blue_1628230781.jpg', 'public/product/image/thumb/detail03blue_1628230781.jpg', 'public/product/image/cart/detail03blue_1628230781.jpg', 0, 0, 1, '2021-08-06 00:49:42', '2021-08-13 04:09:37', '2021-08-13 04:09:37', 4, 4, 4),
(13, 1, 1, 'public/product/image/detail06violet_1628230782.jpg', 'public/product/image/thumb/detail06violet_1628230782.jpg', 'public/product/image/cart/detail06violet_1628230782.jpg', 0, 0, 1, '2021-08-06 00:49:42', '2021-08-13 04:09:37', '2021-08-13 04:09:37', 4, 4, 4),
(14, 1, 3, 'public/product/image/detail06blue_1628230782.jpg', 'public/product/image/thumb/detail06blue_1628230782.jpg', 'public/product/image/cart/detail06blue_1628230782.jpg', 0, 0, 1, '2021-08-06 00:49:42', '2021-08-13 04:09:37', '2021-08-13 04:09:37', 4, 4, 4),
(15, 1, 1, 'public/product/image/detail03violet_1628230782.jpg', 'public/product/image/thumb/detail03violet_1628230782.jpg', 'public/product/image/cart/detail03violet_1628230782.jpg', 0, 0, 1, '2021-08-06 00:49:42', '2021-08-13 04:09:37', '2021-08-13 04:09:37', 4, 4, 4),
(16, 1, 3, 'public/product/image/detail02blue_1628230782.jpg', 'public/product/image/thumb/detail02blue_1628230782.jpg', 'public/product/image/cart/detail02blue_1628230782.jpg', 0, 0, 1, '2021-08-06 00:49:43', '2021-08-13 04:09:37', '2021-08-13 04:09:37', 4, 4, 4),
(17, 1, NULL, 'public/product/image/detail02violet_1628231772.jpg', 'public/product/image/thumb/detail02violet_1628231772.jpg', 'public/product/image/cart/detail02violet_1628231772.jpg', 0, 0, 1, '2021-08-06 01:06:12', '2021-08-13 04:09:37', '2021-08-13 04:09:37', 4, 4, 4),
(18, 4, NULL, 'public/product/image/detail02_1628768116.jpg', 'public/product/image/thumb/detail02_1628768116.jpg', 'public/product/image/cart/detail02_1628768116.jpg', 0, 1, 1, '2021-08-12 06:05:17', '2021-08-13 04:09:47', '2021-08-13 04:09:47', 4, 4, 4),
(19, 4, 1, 'public/product/image/detail02_1628833616.jpg', 'public/product/image/thumb/detail02_1628833616.jpg', 'public/product/image/cart/detail02_1628833616.jpg', 0, 0, 1, '2021-08-13 00:16:57', '2021-08-13 04:09:47', '2021-08-13 04:09:47', 4, 4, 4),
(20, 4, 3, 'public/product/image/detail04_1628833617.jpg', 'public/product/image/thumb/detail04_1628833617.jpg', 'public/product/image/cart/detail04_1628833617.jpg', 0, 0, 1, '2021-08-13 00:16:57', '2021-08-13 04:09:47', '2021-08-13 04:09:47', 4, 4, 4),
(21, 4, 1, 'public/product/image/detail03_1628833617.jpg', 'public/product/image/thumb/detail03_1628833617.jpg', 'public/product/image/cart/detail03_1628833617.jpg', 0, 0, 1, '2021-08-13 00:16:57', '2021-08-13 04:09:47', '2021-08-13 04:09:47', 4, 4, 4),
(22, 4, 3, 'public/product/image/detail04_1628833617.jpg', 'public/product/image/thumb/detail04_1628833617.jpg', 'public/product/image/cart/detail04_1628833617.jpg', 0, 0, 1, '2021-08-13 00:16:57', '2021-08-13 04:09:47', '2021-08-13 04:09:47', 4, 4, 4),
(23, 4, 1, 'public/product/image/detail02_1628833617.jpg', 'public/product/image/thumb/detail02_1628833617.jpg', 'public/product/image/cart/detail02_1628833617.jpg', 0, 0, 1, '2021-08-13 00:16:57', '2021-08-13 04:09:47', '2021-08-13 04:09:47', 4, 4, 4),
(24, 4, 3, 'public/product/image/detail05_1628833617.jpg', 'public/product/image/thumb/detail05_1628833617.jpg', 'public/product/image/cart/detail05_1628833617.jpg', 0, 0, 1, '2021-08-13 00:16:58', '2021-08-13 04:09:47', '2021-08-13 04:09:47', 4, 4, 4),
(25, 5, NULL, 'public/product/image/detail02_1628839969.jpg', 'public/product/image/thumb/detail02_1628839969.jpg', 'public/product/image/cart/detail02_1628839969.jpg', 0, 1, 1, '2021-08-13 02:02:49', '2021-08-13 04:09:50', '2021-08-13 04:09:50', 4, 4, 4),
(26, 5, NULL, 'public/product/image/detail03_1628839969.jpg', 'public/product/image/thumb/detail03_1628839969.jpg', 'public/product/image/cart/detail03_1628839969.jpg', 0, 0, 1, '2021-08-13 02:02:49', '2021-08-13 04:09:50', '2021-08-13 04:09:50', 4, 4, 4),
(27, 5, 1, 'public/product/image/detail02_1628840536.jpg', 'public/product/image/thumb/detail02_1628840536.jpg', 'public/product/image/cart/detail02_1628840536.jpg', 0, 0, 1, '2021-08-13 02:12:16', '2021-08-13 04:09:50', '2021-08-13 04:09:50', 4, 4, 4),
(28, 5, 3, 'public/product/image/detail04_1628840536.jpg', 'public/product/image/thumb/detail04_1628840536.jpg', 'public/product/image/cart/detail04_1628840536.jpg', 0, 0, 1, '2021-08-13 02:12:16', '2021-08-13 04:09:50', '2021-08-13 04:09:50', 4, 4, 4),
(29, 5, 3, 'public/product/image/detail09_1628840698.jpg', 'public/product/image/thumb/detail09_1628840698.jpg', 'public/product/image/cart/detail09_1628840698.jpg', 0, 0, 1, '2021-08-13 02:14:58', '2021-08-13 04:09:50', '2021-08-13 04:09:50', 4, 4, 4),
(30, 6, NULL, 'public/product/image/detail02_1628845437.jpg', 'public/product/image/thumb/detail02_1628845437.jpg', 'public/product/image/cart/detail02_1628845437.jpg', 0, 1, 1, '2021-08-13 03:33:57', '2021-08-13 04:09:53', '2021-08-13 04:09:53', 4, 4, 4),
(31, 6, NULL, 'public/product/image/detail03_1628845437.jpg', 'public/product/image/thumb/detail03_1628845437.jpg', 'public/product/image/cart/detail03_1628845437.jpg', 0, 0, 1, '2021-08-13 03:33:57', '2021-08-13 04:09:53', '2021-08-13 04:09:53', 4, 4, 4),
(32, 7, NULL, 'public/product/image/detail02violet_1628847727.jpg', 'public/product/image/thumb/detail02violet_1628847727.jpg', 'public/product/image/cart/detail02violet_1628847727.jpg', 0, 1, 1, '2021-08-13 04:12:07', '2021-08-16 11:22:33', '2021-08-16 11:22:33', 4, 4, 4),
(33, 7, 3, 'public/product/image/detail05blue_1628847866.jpg', 'public/product/image/thumb/detail05blue_1628847866.jpg', 'public/product/image/cart/detail05blue_1628847866.jpg', 0, 0, 1, '2021-08-13 04:14:26', '2021-08-16 11:22:33', '2021-08-16 11:22:33', 4, 4, 4),
(34, 7, 7, 'public/product/image/detail05yellow_1628847866.jpg', 'public/product/image/thumb/detail05yellow_1628847866.jpg', 'public/product/image/cart/detail05yellow_1628847866.jpg', 0, 0, 1, '2021-08-13 04:14:26', '2021-08-16 11:22:33', '2021-08-16 11:22:33', 4, 4, 4),
(35, 7, 12, 'public/product/image/detail05green_1628847866.jpg', 'public/product/image/thumb/detail05green_1628847866.jpg', 'public/product/image/cart/detail05green_1628847866.jpg', 0, 0, 1, '2021-08-13 04:14:27', '2021-08-16 11:22:33', '2021-08-16 11:22:33', 4, 4, 4),
(36, 7, 3, 'public/product/image/detail02blue_1628847867.jpg', 'public/product/image/thumb/detail02blue_1628847867.jpg', 'public/product/image/cart/detail02blue_1628847867.jpg', 0, 0, 1, '2021-08-13 04:14:27', '2021-08-16 11:22:33', '2021-08-16 11:22:33', 4, 4, 4),
(37, 7, 7, 'public/product/image/detail02yellow_1628847867.jpg', 'public/product/image/thumb/detail02yellow_1628847867.jpg', 'public/product/image/cart/detail02yellow_1628847867.jpg', 0, 0, 1, '2021-08-13 04:14:27', '2021-08-16 11:22:33', '2021-08-16 11:22:33', 4, 4, 4),
(38, 7, 12, 'public/product/image/detail02green_1628847867.jpg', 'public/product/image/thumb/detail02green_1628847867.jpg', 'public/product/image/cart/detail02green_1628847867.jpg', 0, 0, 1, '2021-08-13 04:14:27', '2021-08-16 11:22:33', '2021-08-16 11:22:33', 4, 4, 4),
(39, 7, 3, 'public/product/image/detail02blue_1628847867.jpg', 'public/product/image/thumb/detail02blue_1628847867.jpg', 'public/product/image/cart/detail02blue_1628847867.jpg', 0, 0, 1, '2021-08-13 04:14:27', '2021-08-16 11:22:33', '2021-08-16 11:22:33', 4, 4, 4),
(40, 8, NULL, 'public/product/image/detail06red_1628848060.jpg', 'public/product/image/thumb/detail06red_1628848060.jpg', 'public/product/image/cart/detail06red_1628848060.jpg', 0, 1, 1, '2021-08-13 04:17:40', '2021-08-16 11:22:28', '2021-08-16 11:22:28', 4, 4, 4),
(41, 8, NULL, 'public/product/image/detail03_1628848096.jpg', 'public/product/image/thumb/detail03_1628848096.jpg', 'public/product/image/cart/detail03_1628848096.jpg', 0, 0, 1, '2021-08-13 04:18:16', '2021-08-13 04:19:58', '2021-08-13 04:19:58', 4, 4, 4),
(42, 9, NULL, 'public/product/image/detail05_1628858813.jpg', 'public/product/image/thumb/detail05_1628858813.jpg', 'public/product/image/cart/detail04_1628856010.jpg', 0, 1, 1, '2021-08-13 05:19:24', '2021-08-16 11:22:22', '2021-08-16 11:22:22', 4, 4, 4),
(43, 9, NULL, 'public/product/image/detail05_1628858856.jpg', '', NULL, 0, 0, 1, '2021-08-13 07:17:36', '2021-08-13 07:18:52', '2021-08-13 07:18:52', 4, 4, 4),
(44, 9, NULL, 'public/product/image/detail07_1628858948.jpg', 'public/product/image/detail07_1628858948.jpg', NULL, 0, 0, 1, '2021-08-13 07:19:08', '2021-08-16 11:22:22', '2021-08-16 11:22:22', 4, 4, 4),
(45, 10, NULL, 'public/product/image/detail02_1629132910.jpg', 'public/product/image/thumb/detail02_1629132910.jpg', NULL, 0, 1, 1, '2021-08-16 11:25:10', '2021-08-16 11:25:10', NULL, 4, NULL, NULL),
(46, 11, NULL, 'public/product/image/detail03green_1629133068.jpg', 'public/product/image/thumb/detail03green_1629133068.jpg', NULL, 0, 1, 1, '2021-08-16 11:27:49', '2021-08-16 11:27:49', NULL, 4, NULL, NULL),
(47, 11, 7, 'public/product/image/detail03yellow_1629133138.jpg', 'public/product/image/detail03yellow_1629133138.jpg', NULL, 0, 0, 1, '2021-08-16 11:28:58', '2021-08-16 11:28:58', NULL, 4, NULL, NULL),
(48, 11, 12, 'public/product/image/detail03green_1629133138.jpg', 'public/product/image/detail03green_1629133138.jpg', NULL, 0, 0, 1, '2021-08-16 11:28:58', '2021-08-16 11:28:58', NULL, 4, NULL, NULL),
(49, 12, NULL, 'public/product/image/detail02_1629133552.jpg', 'public/product/image/thumb/detail02_1629133552.jpg', NULL, 0, 1, 1, '2021-08-16 11:35:52', '2021-08-16 11:35:52', NULL, 4, NULL, NULL),
(50, 12, NULL, 'public/product/image/detail03red_1629133552.jpg', 'public/product/image/detail03red_1629133552.jpg', NULL, 0, 0, 1, '2021-08-16 11:35:52', '2021-08-16 11:35:52', NULL, 4, NULL, NULL),
(51, 12, 3, 'public/product/image/detail02blue_1629133622.jpg', 'public/product/image/detail02blue_1629133622.jpg', NULL, 0, 0, 1, '2021-08-16 11:37:02', '2021-08-16 11:37:02', NULL, 4, NULL, NULL),
(52, 13, NULL, 'public/product/image/detail06_1629133760.jpg', 'public/product/image/thumb/detail06_1629133760.jpg', NULL, 0, 1, 1, '2021-08-16 11:39:21', '2021-08-16 11:39:21', NULL, 4, NULL, NULL),
(53, 13, 3, 'public/product/image/detail04yellow_1629133822.jpg', 'public/product/image/detail04yellow_1629133822.jpg', NULL, 0, 0, 1, '2021-08-16 11:40:22', '2021-08-16 11:40:22', NULL, 4, NULL, NULL),
(54, 13, 7, 'public/product/image/detail03yellow_1629133822.jpg', 'public/product/image/detail03yellow_1629133822.jpg', NULL, 0, 0, 1, '2021-08-16 11:40:22', '2021-08-16 11:40:22', NULL, 4, NULL, NULL),
(55, 13, 7, 'public/product/image/detail02yellow_1629133822.jpg', 'public/product/image/detail02yellow_1629133822.jpg', NULL, 0, 0, 1, '2021-08-16 11:40:22', '2021-08-16 11:40:22', NULL, 4, NULL, NULL),
(56, 14, NULL, 'public/product/image/detail06_1629134057.jpg', 'public/product/image/thumb/detail06_1629134057.jpg', NULL, 0, 1, 1, '2021-08-16 11:44:18', '2021-08-16 11:44:18', NULL, 4, NULL, NULL),
(57, 14, 7, 'public/product/image/detail02yellow_1629134106.jpg', 'public/product/image/detail02yellow_1629134106.jpg', NULL, 0, 0, 1, '2021-08-16 11:45:06', '2021-08-16 11:45:06', NULL, 4, NULL, NULL),
(58, 14, 12, 'public/product/image/detail02green_1629134106.jpg', 'public/product/image/detail02green_1629134106.jpg', NULL, 0, 0, 1, '2021-08-16 11:45:06', '2021-08-16 11:45:06', NULL, 4, NULL, NULL),
(59, 14, 17, 'public/product/image/detail02red_1629134106.jpg', 'public/product/image/detail02red_1629134106.jpg', NULL, 0, 0, 1, '2021-08-16 11:45:06', '2021-08-16 11:45:06', NULL, 4, NULL, NULL),
(60, 15, NULL, 'public/product/image/detail03_1629134325.jpg', 'public/product/image/thumb/detail03_1629134325.jpg', NULL, 0, 1, 1, '2021-08-16 11:48:45', '2021-08-16 11:48:45', NULL, 4, NULL, NULL),
(61, 15, 3, 'public/product/image/detail04blue_1629134388.jpg', 'public/product/image/detail04blue_1629134388.jpg', NULL, 0, 0, 1, '2021-08-16 11:49:48', '2021-08-16 11:49:48', NULL, 4, NULL, NULL),
(62, 15, 17, 'public/product/image/detail05red_1629134388.jpg', 'public/product/image/detail05red_1629134388.jpg', NULL, 0, 0, 1, '2021-08-16 11:49:48', '2021-08-16 11:49:48', NULL, 4, NULL, NULL),
(63, 16, NULL, 'public/product/image/BathStyleHeroAman_1629174878.jpg', 'public/product/image/thumb/BathStyleHeroAman_1629174878.jpg', NULL, 0, 1, 1, '2021-08-16 23:04:39', '2021-08-16 23:04:39', NULL, 4, NULL, NULL),
(64, 16, 12, 'public/product/image/BathStyleHeroGalleryAman_1629174924.jpg', 'public/product/image/BathStyleHeroGalleryAman_1629174924.jpg', NULL, 0, 0, 1, '2021-08-16 23:05:24', '2021-08-16 23:05:24', NULL, 4, NULL, NULL),
(65, 16, 17, 'public/product/image/BathStyleHeroGalleryAman3_1629174924.jpg', 'public/product/image/BathStyleHeroGalleryAman3_1629174924.jpg', NULL, 0, 0, 1, '2021-08-16 23:05:24', '2021-08-16 23:05:24', NULL, 4, NULL, NULL),
(66, 17, NULL, 'public/product/image/BathStyleHeroGalleryAman_1629175023.jpg', 'public/product/image/thumb/BathStyleHeroGalleryAman_1629175023.jpg', NULL, 0, 1, 1, '2021-08-16 23:07:03', '2021-08-16 23:07:03', NULL, 4, NULL, NULL),
(67, 18, NULL, 'public/product/image/BathStyleHeroGalleryCairo3_1629175176.jpg', 'public/product/image/thumb/BathStyleHeroGalleryCairo3_1629175176.jpg', NULL, 0, 1, 1, '2021-08-16 23:09:37', '2021-08-16 23:09:37', NULL, 4, NULL, NULL),
(68, 18, NULL, 'public/product/image/BathStyleHeroGalleryCairo_1629175177.jpg', 'public/product/image/BathStyleHeroGalleryCairo_1629175177.jpg', NULL, 0, 0, 1, '2021-08-16 23:09:37', '2021-08-16 23:09:37', NULL, 4, NULL, NULL),
(69, 19, NULL, 'public/product/image/BathStyleHeroGalleryAman_1629175275.jpg', 'public/product/image/thumb/BathStyleHeroGalleryAman_1629175275.jpg', NULL, 0, 1, 1, '2021-08-16 23:11:16', '2021-08-16 23:11:16', NULL, 4, NULL, NULL),
(70, 19, 2, 'public/product/image/BathStyleHeroGalleryCairo3_1629175310.jpg', 'public/product/image/BathStyleHeroGalleryCairo3_1629175310.jpg', NULL, 0, 0, 1, '2021-08-16 23:11:50', '2021-08-16 23:11:50', NULL, 4, NULL, NULL),
(71, 19, 3, 'public/product/image/BathStyleHeroGalleryAman3_1629175310.jpg', 'public/product/image/BathStyleHeroGalleryAman3_1629175310.jpg', NULL, 0, 0, 1, '2021-08-16 23:11:50', '2021-08-16 23:11:50', NULL, 4, NULL, NULL),
(72, 20, NULL, 'public/product/image/BeddingStyleHeroAlexandra2_1629175761.jpg', 'public/product/image/thumb/BeddingStyleHeroAlexandra2_1629175761.jpg', NULL, 0, 1, 1, '2021-08-16 23:19:22', '2021-08-16 23:19:22', NULL, 4, NULL, NULL),
(73, 20, 2, 'public/product/image/BeddingStyleHeroGalleryAries_1629175836.jpg', 'public/product/image/BeddingStyleHeroGalleryAries_1629175836.jpg', NULL, 0, 0, 1, '2021-08-16 23:20:36', '2021-08-16 23:20:36', NULL, 4, NULL, NULL),
(74, 20, 7, 'public/product/image/detail03yellow_1629175836.jpg', 'public/product/image/detail03yellow_1629175836.jpg', NULL, 0, 0, 1, '2021-08-16 23:20:36', '2021-08-16 23:20:36', NULL, 4, NULL, NULL),
(75, 21, NULL, 'public/product/image/detail04violet_1629175998.jpg', 'public/product/image/thumb/detail04violet_1629175998.jpg', NULL, 0, 1, 1, '2021-08-16 23:23:18', '2021-08-16 23:23:18', NULL, 4, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_return_policy`
--

CREATE TABLE `admin_return_policy` (
  `id` int(10) UNSIGNED NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_return_policy`
--

INSERT INTO `admin_return_policy` (`id`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, '2021-03-01 13:25:17', '2021-03-01 13:25:17', NULL, 2, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_return_policy_description`
--

CREATE TABLE `admin_return_policy_description` (
  `id` int(10) UNSIGNED NOT NULL,
  `return_policy_id` int(11) NOT NULL COMMENT 'Return Policy',
  `return_policy` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `language_id` int(11) NOT NULL COMMENT 'FK = admin_languages',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_return_policy_description`
--

INSERT INTO `admin_return_policy_description` (`id`, `return_policy_id`, `return_policy`, `language_id`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, '<p>REturn</p>', 1, 1, '2021-03-01 13:25:17', '2021-07-23 07:20:48', NULL, 2, 4, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_settings`
--

CREATE TABLE `admin_settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `sorting` int(11) NOT NULL,
  `setting_key` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `setting_val` longtext COLLATE utf8mb4_unicode_ci,
  `description` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_multi_lang` tinyint(1) NOT NULL DEFAULT '0',
  `is_require` tinyint(1) NOT NULL DEFAULT '0',
  `can_edit` tinyint(1) NOT NULL DEFAULT '1',
  `type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_settings`
--

INSERT INTO `admin_settings` (`id`, `sorting`, `setting_key`, `setting_val`, `description`, `is_multi_lang`, `is_require`, `can_edit`, `type`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, 'Website Name', 'Reehana', 'Website name', 0, 1, 0, 'text', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(2, 2, 'Website Logo', 'logo/logo.png', 'Website Logo (Size 1800x1800 pixels)', 0, 0, 0, 'file', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(3, 3, 'FavIcon', 'favicon/logo.ico', 'Website FavIcon (Size 20x20 pixels)', 0, 0, 0, 'file', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(4, 4, 'Facebook URL', '', 'Website Facebook URL', 0, 0, 0, 'text', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(5, 5, 'Outlook URL', '', 'Website Outlook URL', 0, 0, 0, 'text', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(6, 6, 'Instagram URL', 'instagram.com', 'Website Instagram URL', 0, 0, 1, 'text', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:55', NULL, NULL, NULL, NULL),
(7, 7, 'Whatsapp URL', 'whatsapp.com', 'Website Whatsapp URL', 0, 0, 1, 'text', 1, '2021-07-27 02:01:28', '2021-07-27 02:02:03', NULL, NULL, NULL, NULL),
(8, 9, 'Top Name', 'Stay Home and Be Safe! We Ship Worldwide! Shop now!', 'Text which will display at top of site', 0, 0, 0, 'text', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(9, 10, 'Tax(%)', '0', 'Tax in percentage(%)', 0, 0, 0, 'text', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(10, 20, 'Footer Text', '&copy; Reehana / <span>Website by <a href=\"http://www.uno-digital.com/\" target=\"_blank\">UNO Digital</a></span>', 'Footer Text (It will display on Footer of your Site, Example  : &copy; 2020 Your Site Name)', 0, 0, 0, 'textarea', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(11, 19, 'Google Analytics', '', 'Google Analytics Script <a target=\'_blank\' href=\'https://developers.google.com/analytics/devguides/collection/analyticsjs\'>Click here for Refence</a></script>\n )', 0, 0, 1, 'text', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(12, 11, 'Contact Us : Phone 1', '+965 0007-0007', 'Contact Us : Phone 1, Ex : +965 0007-0007', 0, 0, 0, 'text', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(13, 12, 'Contact Us : Phone 2', '+965 0008-0008', 'Contact Us : Phone 2, Ex : +965 0008-0008', 0, 0, 0, 'text', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(14, 13, 'Contact Us : Email', 'info@reehana.com', 'Contact Us : Email , Ex : info@reehana.com', 0, 0, 0, 'text', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(15, 14, 'Contact Us : Working Day & Hour', 'Saturday - Friday 10:00 a.m. - 10:00 p.m.', 'Contact Us : Working Day & Hour , Ex : Saturday - Friday 10:00 a.m. - 10:00 p.m.', 0, 0, 0, 'text', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(16, 15, 'Contact Us : Venue', 'ABC Luxury Center, Ground Floor, Kuwait City, Kuwait', 'Contact Us : Venue , Ex : ABC Luxury Center, Ground Floor, Kuwait City, Kuwait', 0, 0, 0, 'textarea', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(17, 16, 'COD Allow ?', '0', 'Want to allow Cash on Delivery?', 0, 0, 0, 'radio', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(18, 17, 'Admin Email', 'info@reehana.com', 'All orders will be received on this Email ID', 0, 1, 1, 'text', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(19, 18, 'Mail From (Sender Email)', 'info@reehana.com', 'Communication Email for order, All Email will sent from this Email ID', 0, 1, 1, 'text', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(20, 8, 'Twitter URL', '', 'Website Twitter URL', 0, 0, 0, 'text', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(21, 21, 'Footer Text', '&copy; Reehana', 'Footer Text (It will display on footer of your website, Example  : &copy; 2020 Your Site Name)', 0, 0, 0, 'textarea', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(22, 22, 'Footer Company Name', 'Designed by <a href=\"http://www.uno-digital.com/\" target=\"_blank\">UNO Digital</a>', 'Footer Company Name (It will display on footer of your website, Example  : &copy; 2020 Your Site Name)', 0, 0, 0, 'textarea', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(23, 23, 'Web Page Description', 'Reehana | The WOMENS Fashion Store!', 'Web Page Description (Default page description of your website, It will set in content of meta description)', 0, 0, 0, 'textarea', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(24, 24, 'Contact Us Page - Image', '', 'Contact Us Page - Image (Image to set on Contact Us Page), (Size 492x365 pixels)', 0, 0, 0, 'file', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(25, 3, 'Website Logo (For Email and Print Page in PNG Format)', 'logo/logo.png', 'Logo to show in Mail and Print (Size 200x100 pixels, Allowed Format : PNG)', 0, 0, 0, 'file', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(26, 25, 'Payment Gateway Environment Test Mode?', '1', 'Test or Live <b>(Yes = Test, No = Live)</b>', 0, 0, 0, 'radio', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(27, 26, 'Payment Gateway URL', 'https://apitest.myfatoorah.com', 'Test : https://apitest.myfatoorah.com, Live : https://api.myfatoorah.com', 0, 0, 0, 'text', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(28, 27, 'Payment Gateway Token', 'rLtt6JWvbUHDDhsZnfpAhpYk4dxYDQkbcPTyGaKp2TYqQgG7FGZ5Th_WD53Oq8Ebz6A53njUoo1w3pjU1D4vs_ZMqFiz_j0urb_BH9Oq9VZoKFoJEDAbRZepGcQanImyYrry7Kt6MnMdgfG5jn4HngWoRdKduNNyP4kzcp3mRv7x00ahkm9LAK7ZRieg7k1PDAnBIOG3EyVSJ5kK4WLMvYr7sCwHbHcu4A5WwelxYK0GMJy37bNAarSJDFQsJ2ZvJjvMDmfWwDVFEVe_5tOomfVNt6bOg9mexbGjMrnHBnKnZR1vQbBtQieDlQepzTZMuQrSuKn-t5XZM7V6fCW7oP-uXGX-sMOajeX65JOf6XVpk29DP6ro8WTAflCDANC193yof8-f5_EYY-3hXhJj7RBXmizDpneEQDSaSz5sFk0sV5qPcARJ9zGG73vuGFyenjPPmtDtXtpx35A-BVcOSBYVIWe9kndG3nclfefjKEuZ3m4jL9Gg1h2JBvmXSMYiZtp9MR5I6pvbvylU_PP5xJFSjVTIz7IQSjcVGO41npnwIxRXNRxFOdIUHn0tjQ-7LwvEcTXyPsHXcMD8WtgBh-wxR8aKX7WPSsT1O8d8reb2aR7K3rkV3K82K_0OgawImEpwSvp9MNKynEAJQS6ZHe_J_l77652xwPNxMRTMASk1ZsJL', 'PAYMENT_TOKEN', 0, 0, 0, 'text', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(29, 28, 'Customer Care Email', 'info@reehana.com', 'Customer Care Email ID, It will pass in all Emails (Orders, Wishlist etc.)', 0, 1, 1, 'text', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(30, 29, 'Return & Exchange Policy', 'Return &amp; Exchange Policy', 'Web site Return & Exchange Policy', 0, 1, 1, 'textarea', 1, '2021-07-27 02:01:28', '2021-07-27 02:02:42', NULL, NULL, NULL, NULL),
(31, 31, 'Coupon Code - Template', '', 'Coupon code Template (Please do not change #variable)', 0, 1, 1, 'textarea', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(32, 32, 'Gift Wrap', '1', 'Gift wrap ', 0, 1, 1, 'radio', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL),
(33, 33, 'Gift Wrap Amount', '10', 'Gift Wrap Amount', 0, 1, 1, 'text', 1, '2021-07-27 02:01:28', '2021-07-27 02:01:28', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_settings_description`
--

CREATE TABLE `admin_settings_description` (
  `id` int(10) UNSIGNED NOT NULL,
  `settings_id` int(11) NOT NULL COMMENT 'FK = admin_settings',
  `language_id` int(11) NOT NULL COMMENT 'FK = admin_languages',
  `setting_key` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `setting_val` longtext COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_settings_description`
--

INSERT INTO `admin_settings_description` (`id`, `settings_id`, `language_id`, `setting_key`, `setting_val`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 10, 1, 'Footer Text', NULL, 1, '2021-02-24 00:51:06', '2021-02-24 00:51:06', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_shipping_methods`
--

CREATE TABLE `admin_shipping_methods` (
  `id` int(10) UNSIGNED NOT NULL,
  `price` double(10,2) DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin_shipping_methods_description`
--

CREATE TABLE `admin_shipping_methods_description` (
  `id` int(10) UNSIGNED NOT NULL,
  `shipping_methods_id` int(11) NOT NULL DEFAULT '0' COMMENT 'FK = admin_shipping_methods',
  `language_id` int(11) NOT NULL COMMENT 'FK = admin_languages',
  `shipping_name` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin_shipping_policy`
--

CREATE TABLE `admin_shipping_policy` (
  `id` int(10) UNSIGNED NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_shipping_policy`
--

INSERT INTO `admin_shipping_policy` (`id`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, '2021-03-01 13:24:21', '2021-03-01 13:24:21', NULL, 2, NULL, NULL),
(2, 1, '2021-03-01 13:23:42', '2021-03-01 13:23:42', NULL, 2, NULL, NULL),
(3, 1, NULL, NULL, NULL, 2, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_shipping_policy_descriptions`
--

CREATE TABLE `admin_shipping_policy_descriptions` (
  `id` int(10) UNSIGNED NOT NULL,
  `shipping_policy_id` int(11) NOT NULL COMMENT 'Shipping Policy',
  `shipping_policy` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `language_id` int(11) NOT NULL COMMENT 'FK = admin_languages',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_shipping_policy_descriptions`
--

INSERT INTO `admin_shipping_policy_descriptions` (`id`, `shipping_policy_id`, `shipping_policy`, `language_id`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, 'TEST Shipping', 1, 1, '2021-03-01 13:23:42', '2021-07-23 07:05:01', NULL, 2, 4, NULL),
(2, 2, '<div class=\"two-columns\">\r\n<p>We are committed to protecting the privacy of all our customers. Maison Chic will not give out your telephone number, e-mail address or any other personal information, except when we need to deliver or ship your order. Any information we collect is to ensure that we are able to fulfill your requirements and deliver?a personalized and hassle free shopping experience. However, we must cooperate fully, should a situation arise, where we are required by law or statutory obligation or legal process to provide information about a customer.</p>\r\n\r\n<h4>REGISTRATION</h4>\r\n\r\n<p>You may register as a customer of the Website and as part of the registration process you will need to select a password which is in accordance with our password policy. You are solely responsible for the security of your password and account. You agree to notify us immediately if you suspect any unauthorised use of your account or access to your password. We would be storing your information to be able to make your experience with our brand better.</p>\r\n\r\n<h4>CONTRACT</h4>\r\n\r\n<p>When you purchase and place an order from our website you will automatically receive an email confirming payment and details of your order. Our acceptance of this offer to purchase will be at the time we dispatch your order to you. It is agreed at the time you place an order it is your intention to enter into a contract with Maison Chic.</p>\r\n\r\n<h4>PRICING &amp; AVAILABILITY</h4>\r\n\r\n<p>Prices are shown in Kuwaiti Dinars (KWD) and will be charged in KWD, even if the currency converter tool is applied to show the conversion rate in an alternate currency.</p>\r\n\r\n<p>Not all items listed online are available in store. If an item is not in stock at the time you place your order, we will notify you and refund you the total amount of your order, using the original method of payment. The products listed on our website and our delivery costs may be changed at any time.</p>\r\n\r\n<h4>CONSENT</h4>\r\n\r\n<p>REEHANA assumes all sales are made to persons who are over the age of 18. If you are under 18, you need to have the involvement of a parent or guardian.</p>\r\n\r\n<h4>PAYMENT</h4>\r\n\r\n<p>We only accept payments made through credit or debit cards as shown on the checkout page. We are unable to process any other payment form. Purchases made by KNET are subject up to 2% and credit cards are subject to 3.5% from total amount, as transaction fees apply.</p>\r\n</div>', 1, 1, '2021-03-01 13:24:21', '2021-07-29 00:01:10', NULL, 2, 4, NULL),
(3, 3, '<div class=\"two-columns\">\r\n<p>We are committed to protecting the privacy of all our customers. Maison Chic will not give out your telephone number, e-mail address or any other personal information, except when we need to deliver or ship your order. Any information we collect is to ensure that we are able to fulfill your requirements and deliver?a personalized and hassle free shopping experience. However, we must cooperate fully, should a situation arise, where we are required by law or statutory obligation or legal process to provide information about a customer.</p>\r\n\r\n<h4>REGISTRATION</h4>\r\n\r\n<p>You may register as a customer of the Website and as part of the registration process you will need to select a password which is in accordance with our password policy. You are solely responsible for the security of your password and account. You agree to notify us immediately if you suspect any unauthorised use of your account or access to your password. We would be storing your information to be able to make your experience with our brand better.</p>\r\n\r\n<h4>CONTRACT</h4>\r\n\r\n<p>When you purchase and place an order from our website you will automatically receive an email confirming payment and details of your order. Our acceptance of this offer to purchase will be at the time we dispatch your order to you. It is agreed at the time you place an order it is your intention to enter into a contract with Maison Chic.</p>\r\n\r\n<h4>PRICING &amp; AVAILABILITY</h4>\r\n\r\n<p>Prices are shown in Kuwaiti Dinars (KWD) and will be charged in KWD, even if the currency converter tool is applied to show the conversion rate in an alternate currency.</p>\r\n\r\n<p>Not all items listed online are available in store. If an item is not in stock at the time you place your order, we will notify you and refund you the total amount of your order, using the original method of payment. The products listed on our website and our delivery costs may be changed at any time.</p>\r\n\r\n<h4>CONSENT</h4>\r\n\r\n<p>REEHANA assumes all sales are made to persons who are over the age of 18. If you are under 18, you need to have the involvement of a parent or guardian.</p>\r\n\r\n<h4>PAYMENT</h4>\r\n\r\n<p>We only accept payments made through credit or debit cards as shown on the checkout page. We are unable to process any other payment form. Purchases made by KNET are subject up to 2% and credit cards are subject to 3.5% from total amount, as transaction fees apply.</p>\r\n</div>', 1, 1, '2021-03-01 13:24:21', '2021-07-29 03:36:59', NULL, 2, 4, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_size`
--

CREATE TABLE `admin_size` (
  `id` int(10) UNSIGNED NOT NULL,
  `sorting` int(11) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_size`
--

INSERT INTO `admin_size` (`id`, `sorting`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, 1, '2021-02-25 00:10:21', '2021-02-25 00:10:21', NULL, 2, NULL, NULL),
(2, 2, 1, '2021-02-25 00:10:40', '2021-02-25 00:10:40', NULL, 2, NULL, NULL),
(3, 3, 1, '2021-02-25 00:10:47', '2021-07-28 06:51:07', NULL, 2, 4, NULL),
(4, 4, 0, '2021-02-25 00:10:51', '2021-07-28 06:50:53', NULL, 2, 4, NULL),
(5, 5, 0, '2021-03-15 14:32:45', '2021-07-28 06:50:54', NULL, 4, 4, NULL),
(6, 6, 0, '2021-03-15 23:06:15', '2021-07-28 06:50:56', NULL, 2, 4, NULL),
(7, 7, 0, '2021-03-15 23:06:41', '2021-07-28 06:50:57', NULL, 2, 4, NULL),
(8, 8, 0, '2021-04-08 05:41:19', '2021-07-28 06:51:00', NULL, 2, 4, NULL),
(9, 9, 0, '2021-04-08 05:41:35', '2021-07-28 06:51:02', NULL, 2, 4, NULL),
(10, 10, 0, '2021-06-27 23:27:23', '2021-07-28 06:51:04', NULL, 2, 4, NULL),
(11, 11, 0, '2021-07-27 03:43:08', '2021-07-28 06:51:11', NULL, 4, 4, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_size_category`
--

CREATE TABLE `admin_size_category` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL COMMENT 'FK = admin_categories',
  `size_id` int(10) UNSIGNED NOT NULL COMMENT 'FK = admin_size',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_size_category`
--

INSERT INTO `admin_size_category` (`id`, `category_id`, `size_id`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 2, 1, 1, '2021-02-23 12:03:50', '2021-03-04 00:25:06', '2021-03-04 00:25:06', 2, NULL, NULL),
(2, 2, 2, 1, '2021-02-23 12:03:59', '2021-03-09 20:55:14', '2021-03-09 20:55:14', 2, NULL, NULL),
(3, 2, 3, 1, '2021-02-23 12:04:06', '2021-03-04 00:32:28', '2021-03-04 00:32:28', 2, NULL, NULL),
(4, 2, 4, 1, '2021-02-23 12:04:15', '2021-03-04 00:25:29', '2021-03-04 00:25:29', 2, NULL, NULL),
(5, 1, 5, 1, '2021-02-23 12:04:25', '2021-03-07 22:27:58', '2021-03-07 22:27:58', 2, NULL, NULL),
(6, 1, 6, 1, '2021-02-23 12:06:38', '2021-03-02 23:11:52', '2021-03-02 23:11:52', 2, NULL, NULL),
(7, 1, 7, 1, '2021-02-23 12:06:52', '2021-03-04 00:24:30', '2021-03-04 00:24:30', 2, NULL, NULL),
(8, 15, 8, 1, '2021-02-23 18:39:31', '2021-02-24 14:27:19', '2021-02-24 14:27:19', 2, NULL, NULL),
(9, 1, 8, 1, '2021-02-24 14:27:19', '2021-02-24 14:27:36', '2021-02-24 14:27:36', 2, NULL, NULL),
(10, 1, 8, 1, '2021-02-24 14:27:36', '2021-03-04 00:33:18', '2021-03-04 00:33:18', 2, NULL, NULL),
(11, 1, 9, 1, '2021-02-24 15:58:03', '2021-03-04 00:32:13', '2021-03-04 00:32:13', 2, NULL, NULL),
(12, 1, 10, 1, '2021-03-02 23:08:34', '2021-03-07 22:27:45', '2021-03-07 22:27:45', 2, NULL, NULL),
(13, 1, 6, 1, '2021-03-02 23:11:52', '2021-03-04 00:26:06', '2021-03-04 00:26:06', 2, NULL, NULL),
(14, 18, 11, 1, '2021-03-02 23:22:28', '2021-03-07 22:31:04', '2021-03-07 22:31:04', 2, NULL, NULL),
(15, 18, 12, 1, '2021-03-02 23:22:50', '2021-03-04 00:34:08', '2021-03-04 00:34:08', 2, NULL, NULL),
(16, 1, 7, 1, '2021-03-04 00:24:30', '2021-03-04 00:24:46', '2021-03-04 00:24:46', 2, NULL, NULL),
(17, 1, 7, 1, '2021-03-04 00:24:46', '2021-03-09 21:32:23', '2021-03-09 21:32:23', 2, NULL, NULL),
(18, 2, 4, 1, '2021-03-04 00:25:30', '2021-03-09 20:57:27', '2021-03-09 20:57:27', 2, NULL, NULL),
(19, 1, 6, 1, '2021-03-04 00:26:06', '2021-03-07 22:27:30', '2021-03-07 22:27:30', 2, NULL, NULL),
(20, 1, 9, 1, '2021-03-04 00:32:13', '2021-03-07 22:26:57', '2021-03-07 22:26:57', 2, NULL, NULL),
(21, 1, 8, 1, '2021-03-04 00:33:18', '2021-03-07 22:27:12', '2021-03-07 22:27:12', 2, NULL, NULL),
(22, 1, 12, 1, '2021-03-04 00:34:08', '2021-03-04 00:45:27', '2021-03-04 00:45:27', 2, NULL, NULL),
(23, 1, 12, 1, '2021-03-04 00:45:27', '2021-03-07 22:13:49', '2021-03-07 22:13:49', 2, NULL, NULL),
(24, 1, 12, 1, '2021-03-07 22:13:49', '2021-03-07 22:26:38', '2021-03-07 22:26:38', 2, NULL, NULL),
(25, 22, 12, 1, '2021-03-07 22:26:38', '2021-03-07 22:30:35', '2021-03-07 22:30:35', 2, NULL, NULL),
(26, 22, 9, 1, '2021-03-07 22:26:57', '2021-03-07 22:30:51', '2021-03-07 22:30:51', 2, NULL, NULL),
(27, 22, 8, 1, '2021-03-07 22:27:12', '2021-03-07 22:32:13', '2021-03-07 22:32:13', 2, NULL, NULL),
(28, 22, 6, 1, '2021-03-07 22:27:30', '2021-03-07 22:31:16', '2021-03-07 22:31:16', 2, NULL, NULL),
(29, 22, 10, 1, '2021-03-07 22:27:45', '2021-03-07 22:31:30', '2021-03-07 22:31:30', 2, NULL, NULL),
(30, 22, 5, 1, '2021-03-07 22:27:58', '2021-03-07 22:31:52', '2021-03-07 22:31:52', 2, NULL, NULL),
(31, 1, 12, 1, '2021-03-07 22:30:35', '2021-03-09 21:27:30', '2021-03-09 21:27:30', 2, NULL, NULL),
(32, 1, 9, 1, '2021-03-07 22:30:51', '2021-03-09 21:33:05', '2021-03-09 21:33:05', 2, NULL, NULL),
(33, 1, 6, 1, '2021-03-07 22:31:16', '2021-03-09 21:31:56', '2021-03-09 21:31:56', 2, NULL, NULL),
(34, 1, 10, 1, '2021-03-07 22:31:30', '2021-03-09 21:31:39', '2021-03-09 21:31:39', 2, NULL, NULL),
(35, 1, 5, 1, '2021-03-07 22:31:52', '2021-03-09 21:31:19', '2021-03-09 21:31:19', 2, NULL, NULL),
(36, 1, 8, 1, '2021-03-07 22:32:13', '2021-03-09 21:32:44', '2021-03-09 21:32:44', 2, NULL, NULL),
(37, 2, 2, 1, '2021-03-09 20:55:14', '2021-03-09 20:58:22', '2021-03-09 20:58:22', 2, NULL, NULL),
(38, 2, 4, 1, '2021-03-09 20:57:27', '2021-03-09 20:57:27', NULL, 2, NULL, NULL),
(39, 2, 2, 1, '2021-03-09 20:58:22', '2021-07-27 03:43:28', '2021-07-27 03:43:28', 2, NULL, NULL),
(40, 23, 12, 1, '2021-03-09 21:27:30', '2021-03-09 21:27:30', NULL, 2, NULL, NULL),
(41, 23, 5, 1, '2021-03-09 21:31:19', '2021-03-09 21:31:19', NULL, 2, NULL, NULL),
(42, 23, 10, 1, '2021-03-09 21:31:39', '2021-03-09 21:31:39', NULL, 2, NULL, NULL),
(43, 23, 6, 1, '2021-03-09 21:31:56', '2021-03-09 21:31:56', NULL, 2, NULL, NULL),
(44, 1, 7, 1, '2021-03-09 21:32:23', '2021-03-09 21:32:23', NULL, 2, NULL, NULL),
(45, 23, 8, 1, '2021-03-09 21:32:44', '2021-03-09 21:32:44', NULL, 2, NULL, NULL),
(46, 23, 9, 1, '2021-03-09 21:33:05', '2021-03-09 21:33:05', NULL, 2, NULL, NULL),
(47, 1, 13, 1, '2021-03-09 21:34:05', '2021-03-09 21:34:05', NULL, 2, NULL, NULL),
(48, 1, 11, 1, '2021-07-27 03:43:08', '2021-07-27 03:43:08', NULL, 4, NULL, NULL),
(49, 2, 11, 1, '2021-07-27 03:43:08', '2021-07-27 03:43:08', NULL, 4, NULL, NULL),
(50, 3, 11, 1, '2021-07-27 03:43:08', '2021-07-27 03:43:08', NULL, 4, NULL, NULL),
(51, 1, 2, 1, '2021-07-27 03:43:28', '2021-07-27 03:43:28', NULL, 4, NULL, NULL),
(52, 2, 2, 1, '2021-07-27 03:43:28', '2021-07-27 03:43:28', NULL, 4, NULL, NULL),
(53, 2, 1, 1, '2021-07-27 03:43:34', '2021-07-29 00:30:24', '2021-07-29 00:30:24', 4, NULL, NULL),
(54, 1, 1, 1, '2021-07-29 00:30:24', '2021-07-29 00:30:24', NULL, 4, NULL, NULL),
(55, 2, 1, 1, '2021-07-29 00:30:24', '2021-07-29 00:30:24', NULL, 4, NULL, NULL),
(56, 1, 3, 1, '2021-07-29 00:30:30', '2021-07-29 00:30:30', NULL, 4, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_size_description`
--

CREATE TABLE `admin_size_description` (
  `id` int(10) UNSIGNED NOT NULL,
  `size_id` int(11) NOT NULL DEFAULT '0' COMMENT 'FK = admin_size',
  `language_id` int(11) NOT NULL COMMENT 'FK = admin_languages',
  `size_title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_size_description`
--

INSERT INTO `admin_size_description` (`id`, `size_id`, `language_id`, `size_title`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, 1, 'S', 1, '2021-02-25 00:10:21', '2021-02-25 00:10:21', NULL, 2, NULL, NULL),
(2, 2, 1, 'M', 1, '2021-02-25 00:10:40', '2021-02-25 00:10:40', NULL, 2, NULL, NULL),
(3, 3, 1, 'L', 1, '2021-02-25 00:10:47', '2021-02-25 00:10:47', NULL, 2, NULL, NULL),
(4, 4, 1, 'XL', 1, '2021-02-25 00:10:51', '2021-02-25 00:10:51', NULL, 2, NULL, NULL),
(5, 5, 1, 'Free Size', 1, '2021-03-15 14:32:45', '2021-03-15 14:32:45', NULL, 4, NULL, NULL),
(6, 6, 1, 'Free size 52 inches', 1, '2021-03-15 23:06:15', '2021-03-15 23:06:15', NULL, 2, NULL, NULL),
(7, 7, 1, 'Free size 58 inches', 1, '2021-03-15 23:06:41', '2021-03-15 23:06:41', NULL, 2, NULL, NULL),
(8, 8, 1, 'Shorts', 1, '2021-04-08 05:41:19', '2021-04-08 05:41:19', NULL, 2, NULL, NULL),
(9, 9, 1, 'Pant', 1, '2021-04-08 05:41:35', '2021-04-08 05:41:35', NULL, 2, NULL, NULL),
(10, 10, 1, '85x85 cm', 1, '2021-06-27 23:27:23', '2021-06-27 23:27:23', NULL, 2, NULL, NULL),
(11, 11, 1, 'XXL', 1, '2021-07-27 03:43:08', '2021-07-27 03:43:08', NULL, 4, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_units`
--

CREATE TABLE `admin_units` (
  `id` int(10) UNSIGNED NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_units`
--

INSERT INTO `admin_units` (`id`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, '2021-02-24 00:25:15', '2021-02-24 00:25:15', NULL, NULL, NULL, NULL),
(2, 1, '2021-02-24 00:25:15', '2021-02-24 00:25:15', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_units_description`
--

CREATE TABLE `admin_units_description` (
  `id` int(10) UNSIGNED NOT NULL,
  `units_id` int(11) NOT NULL DEFAULT '0' COMMENT 'FK = admin_units',
  `language_id` int(11) NOT NULL COMMENT 'FK = admin_languages',
  `unit_name` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_units_description`
--

INSERT INTO `admin_units_description` (`id`, `units_id`, `language_id`, `unit_name`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, 1, 'Gram', 1, '2021-02-24 00:25:15', '2021-02-24 00:25:15', NULL, NULL, NULL, NULL),
(2, 1, 2, 'غرام', 1, '2021-02-24 00:25:15', '2021-02-24 00:25:15', NULL, NULL, NULL, NULL),
(3, 2, 1, 'Kilo Gram', 1, '2021-02-24 00:25:15', '2021-02-24 00:25:15', NULL, NULL, NULL, NULL),
(4, 2, 2, 'كيلو جرام', 1, '2021-02-24 00:25:15', '2021-02-24 00:25:15', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `customized_form`
--

CREATE TABLE `customized_form` (
  `id` int(10) UNSIGNED NOT NULL,
  `gift_type` enum('gift','giveaways') COLLATE utf8mb4_unicode_ci NOT NULL,
  `sender_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `receiver_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gift_occasion` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `number_of_guests` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gift_options` longtext COLLATE utf8mb4_unicode_ci,
  `name_on_card` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gift_budget` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `wrapping_budget` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `preferred_delivery_date` date NOT NULL,
  `message` longtext COLLATE utf8mb4_unicode_ci,
  `photo_reference` longtext COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `filter`
--

CREATE TABLE `filter` (
  `id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL COMMENT 'FK=admin_products',
  `category_id` int(10) UNSIGNED DEFAULT NULL COMMENT 'FK=admin_categories',
  `sub_category_id` int(10) UNSIGNED DEFAULT NULL COMMENT 'FK=admin_categories',
  `color_id` int(10) UNSIGNED DEFAULT NULL COMMENT 'FK=admin_color',
  `size_id` int(10) UNSIGNED DEFAULT NULL COMMENT 'FK=admin_size',
  `brand_id` int(10) UNSIGNED DEFAULT NULL COMMENT 'FK=admin_brand',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menu_level_1`
--

CREATE TABLE `menu_level_1` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menu_level_1`
--

INSERT INTO `menu_level_1` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', '2021-08-03 02:28:20', '2021-08-03 02:28:20'),
(2, 'Admin', '2021-08-03 02:28:28', '2021-08-03 02:28:28');

-- --------------------------------------------------------

--
-- Table structure for table `menu_level_2`
--

CREATE TABLE `menu_level_2` (
  `id` int(10) UNSIGNED NOT NULL,
  `menu_level_1_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menu_level_2`
--

INSERT INTO `menu_level_2` (`id`, `menu_level_1_id`, `name`, `created_at`, `updated_at`) VALUES
(1, 1, 'Role', '2021-08-03 02:28:21', '2021-08-03 02:28:21'),
(2, 1, 'Permission', '2021-08-03 02:28:22', '2021-08-03 02:28:22'),
(3, 1, 'Role - Permission', '2021-08-03 02:28:24', '2021-08-03 02:28:24'),
(4, 1, 'User - Role', '2021-08-03 02:28:26', '2021-08-03 02:28:26'),
(5, 2, 'Dashboard', '2021-08-03 02:28:31', '2021-08-03 02:28:31'),
(6, 2, 'Profile', '2021-08-03 02:28:32', '2021-08-03 02:28:32'),
(7, 2, 'Order', '2021-08-03 02:28:34', '2021-08-03 02:28:34'),
(8, 2, 'Product', '2021-08-03 02:28:43', '2021-08-03 02:28:43'),
(9, 2, 'Master', '2021-08-03 02:28:50', '2021-08-03 02:28:50'),
(10, 2, 'General Setting', '2021-08-03 02:29:05', '2021-08-03 02:29:05'),
(11, 2, 'Customers', '2021-08-03 02:29:12', '2021-08-03 02:29:12'),
(12, 2, 'Reports', '2021-08-03 02:29:14', '2021-08-03 02:29:14'),
(13, 2, 'Contact Us', '2021-08-03 02:29:29', '2021-08-03 02:29:29'),
(14, 2, 'Pages', '2021-08-03 02:29:31', '2021-08-03 02:29:31'),
(16, 2, 'Monogram', '2021-08-03 02:29:50', '2021-08-03 02:29:50');

-- --------------------------------------------------------

--
-- Table structure for table `menu_level_3`
--

CREATE TABLE `menu_level_3` (
  `id` int(10) UNSIGNED NOT NULL,
  `menu_level_2_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menu_level_3`
--

INSERT INTO `menu_level_3` (`id`, `menu_level_2_id`, `name`, `created_at`, `updated_at`) VALUES
(1, 7, 'Order', '2021-08-03 02:28:39', '2021-08-03 02:28:39'),
(3, 7, 'Wish List', '2021-08-03 02:28:41', '2021-08-03 02:28:41'),
(4, 8, 'Product', '2021-08-03 02:28:45', '2021-08-03 02:28:45'),
(5, 8, 'Category', '2021-08-03 02:28:47', '2021-08-03 02:28:47'),
(6, 8, 'Sub Category', '2021-08-03 02:28:49', '2021-08-03 02:28:49'),
(7, 9, 'Color', '2021-08-03 02:28:52', '2021-08-03 02:28:52'),
(8, 9, 'Unit', '2021-08-03 02:28:53', '2021-08-03 02:28:53'),
(9, 9, 'Countries', '2021-08-03 02:28:55', '2021-08-03 02:28:55'),
(10, 9, 'City', '2021-08-03 02:28:56', '2021-08-03 02:28:56'),
(11, 14, 'Home Slider', '2021-08-03 02:29:33', '2021-08-03 02:29:33'),
(12, 10, 'Settings', '2021-08-03 02:29:06', '2021-08-03 02:29:06'),
(13, 14, 'About Us', '2021-08-03 02:29:35', '2021-08-03 02:29:35'),
(14, 14, 'Shipping Policy', '2021-08-03 02:29:37', '2021-08-03 02:29:37'),
(16, 12, 'Sales - Customerwise', '2021-08-03 02:29:15', '2021-08-03 02:29:15'),
(17, 12, 'Product Liked', '2021-08-03 02:29:18', '2021-08-03 02:29:18'),
(18, 12, 'Sales - Datewise', '2021-08-03 02:29:20', '2021-08-03 02:29:20'),
(19, 12, 'Sales - Monthwise', '2021-08-03 02:29:21', '2021-08-03 02:29:21'),
(20, 12, 'Sales - Yearwise', '2021-08-03 02:29:24', '2021-08-03 02:29:24'),
(21, 12, 'Top Selling Products', '2021-08-03 02:29:26', '2021-08-03 02:29:26'),
(23, 14, 'Return Policy', '2021-08-03 02:29:39', '2021-08-03 02:29:39'),
(24, 14, 'Privacy Policy', '2021-08-03 02:29:43', '2021-08-03 02:29:43'),
(25, 9, 'Size', '2021-08-03 02:28:58', '2021-08-03 02:28:58'),
(26, 9, 'Courier Company', '2021-08-03 02:29:00', '2021-08-03 02:29:00'),
(28, 14, 'Terms & Condition', '2021-08-03 02:29:45', '2021-08-03 02:29:45'),
(29, 10, 'Payment Method', '2021-08-03 02:29:10', '2021-08-03 02:29:10'),
(30, 9, 'Coupon', '2021-08-03 02:29:02', '2021-08-03 02:29:02'),
(31, 12, 'Coupon Code Report', '2021-08-03 02:29:27', '2021-08-03 02:29:27'),
(32, 14, 'Contact Us', '2021-08-03 02:29:48', '2021-08-03 02:29:48'),
(33, 16, 'Font Style', '2021-08-03 02:29:51', '2021-08-03 02:29:51'),
(34, 16, 'Letter Count', '2021-08-03 02:29:53', '2021-08-03 02:29:53'),
(35, 16, 'Monogram Color', '2021-08-03 02:29:55', '2021-08-03 02:29:55'),
(36, 16, 'Monogram Placement', '2021-08-03 02:29:57', '2021-08-03 02:29:57'),
(37, 16, 'Monogram Master', '2021-08-03 02:29:59', '2021-08-03 02:29:59'),
(38, 16, 'Monogram Image', '2021-08-03 02:30:00', '2021-08-03 02:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2020_07_27_110140_create_permission_tables', 1),
(5, '2020_07_29_121510_create_menu_level', 1),
(6, '2020_09_28_064943_create_admin_settings_table', 1),
(7, '2020_09_30_060117_create_admin_languages_table', 1),
(8, '2020_09_30_061425_create_admin_currencies_table', 1),
(9, '2020_10_05_100956_create_admin_categories_table', 1),
(10, '2020_10_05_101239_create_admin_categories_description_table', 1),
(11, '2020_10_07_071858_create_admin_orders_status_table', 1),
(12, '2020_10_07_085146_create_admin_products_table', 1),
(13, '2020_10_07_085225_create_admin_products_description_table', 1),
(14, '2020_10_07_085239_create_admin_products_images_table', 1),
(15, '2020_10_07_105534_create_admin_manufacturers_table', 1),
(16, '2020_10_08_090748_create_admin_units_table', 1),
(17, '2020_10_08_090923_create_admin_units_description_table', 1),
(18, '2020_10_08_122337_create_admin_shipping_methods_table', 1),
(19, '2020_10_08_122344_create_admin_shipping_methods_description_table', 1),
(20, '2020_10_12_071133_create_sadmin_template_description_table', 1),
(21, '2020_10_15_074128_create_admin_products_categories_table', 1),
(22, '2020_10_28_090433_create_admin_contact_us_table', 1),
(23, '2020_11_02_122627_create_admin_banner_management_table', 1),
(24, '2020_11_02_122638_create_admin_banner_management_description_table', 1),
(25, '2020_11_04_053319_create_admins_table', 1),
(26, '2020_11_04_192903_create_user_address_table', 1),
(27, '2020_11_06_054646_create_admin_color_table', 1),
(28, '2020_11_06_054701_create_admin_color_description_table', 1),
(29, '2020_11_08_172713_create_wishlist_table', 1),
(30, '2020_11_09_055902_create_admin_country_table', 1),
(31, '2020_11_09_055921_create_admin_country_description_table', 1),
(32, '2020_11_09_142252_create_admin_city_table', 1),
(33, '2020_11_09_142344_create_admin_city_description_table', 1),
(34, '2020_11_11_094007_create_shopping_cart_table', 1),
(35, '2020_11_11_095159_create_shopping_cart_detail_table', 1),
(36, '2020_11_20_061628_create_orders_table', 1),
(37, '2020_11_20_062218_create_orders_detail_table', 1),
(38, '2020_11_23_111804_create_admin_settings_description_table', 1),
(39, '2020_11_26_090827_create_admin_order_status_history_table', 1),
(40, '2020_11_26_123354_create_admin_about_us_page_table', 1),
(41, '2020_11_26_123617_create_admin_about_us_page_description_table', 1),
(42, '2020_11_29_081749_create_customized_form_table', 1),
(43, '2020_11_29_111559_create_admin_shipping_policy_table', 1),
(44, '2020_11_29_115453_create_admin_shipping_policy_descriptions_table', 1),
(45, '2020_11_30_181021_create_admin_alert_settings_table', 1),
(46, '2020_12_10_062208_create_admin_return_policy_table', 1),
(47, '2020_12_10_062416_create_admin_return_policy_description_table', 1),
(48, '2020_12_12_084735_create_payment_method_table', 1),
(49, '2020_12_15_051438_create_admin_size_table', 1),
(50, '2020_12_15_051636_create_admin_size_description_table', 1),
(51, '2020_12_18_094132_create_admin_home_latest_collection_table', 1),
(52, '2020_12_24_124030_create_admin_products_attributes_table', 1),
(53, '2021_01_20_072022_create_payment_method_description_table', 1),
(54, '2021_01_26_152551_create_admin_courier_company_table', 1),
(55, '2021_02_01_064509_create_admin_home_category_table', 1),
(56, '2021_02_20_120059_create_admin_media_table', 1),
(57, '2021_01_17_174203_create_admin_coupon_table', 2),
(58, '2021_04_10_065102_create_admin_coupon_code_table', 3),
(59, '2021_08_03_071833_create_admin_monogram_letter_count_table', 3),
(60, '2021_08_03_072726_create_admin_monogram_font_style_table', 3),
(61, '2021_08_03_072746_create_admin_monogram_color_table', 3),
(62, '2021_08_03_072820_create_admin_monogram_placement_table', 3),
(63, '2021_08_03_072834_create_admin_monogram_master_table', 3),
(64, '2021_08_03_072847_create_admin_monogram_image_table', 3),
(65, '2021_08_16_054829_create_filter_table', 4);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Admin', 1),
(2, 'App\\Admin', 2),
(2, 'App\\Admin', 4),
(2, 'App\\Admin', 5),
(2, 'App\\Admin', 6),
(3, 'App\\Admin', 3),
(4, 'App\\User', 1),
(4, 'App\\User', 2),
(4, 'App\\User', 3),
(4, 'App\\User', 4),
(4, 'App\\User', 5),
(4, 'App\\User', 6),
(4, 'App\\User', 7),
(4, 'App\\User', 8),
(4, 'App\\User', 9),
(4, 'App\\User', 10),
(4, 'App\\User', 11),
(4, 'App\\User', 12),
(4, 'App\\User', 13),
(4, 'App\\User', 14),
(4, 'App\\User', 15),
(4, 'App\\User', 16),
(4, 'App\\User', 17),
(4, 'App\\User', 18),
(4, 'App\\User', 19),
(4, 'App\\User', 20),
(4, 'App\\User', 21),
(4, 'App\\User', 22),
(4, 'App\\User', 23),
(4, 'App\\User', 24),
(4, 'App\\User', 25),
(4, 'App\\User', 26),
(4, 'App\\User', 27),
(4, 'App\\User', 28),
(4, 'App\\User', 29),
(4, 'App\\User', 30),
(4, 'App\\User', 31),
(4, 'App\\User', 32),
(4, 'App\\User', 33),
(4, 'App\\User', 34),
(4, 'App\\User', 35),
(4, 'App\\User', 36),
(4, 'App\\User', 37),
(4, 'App\\User', 38),
(4, 'App\\User', 39),
(4, 'App\\User', 40),
(4, 'App\\User', 41),
(4, 'App\\User', 42),
(4, 'App\\User', 43),
(4, 'App\\User', 44),
(4, 'App\\User', 45),
(4, 'App\\User', 46),
(4, 'App\\User', 47),
(4, 'App\\User', 48),
(4, 'App\\User', 49),
(4, 'App\\User', 50),
(4, 'App\\User', 51),
(4, 'App\\User', 52),
(4, 'App\\User', 53),
(4, 'App\\User', 54),
(4, 'App\\User', 55),
(4, 'App\\User', 56),
(4, 'App\\User', 57),
(4, 'App\\User', 58),
(4, 'App\\User', 59),
(4, 'App\\User', 60),
(4, 'App\\User', 61),
(4, 'App\\User', 62),
(4, 'App\\User', 63),
(4, 'App\\User', 64),
(4, 'App\\User', 65),
(4, 'App\\User', 66),
(4, 'App\\User', 67),
(4, 'App\\User', 68),
(4, 'App\\User', 69),
(4, 'App\\User', 70),
(4, 'App\\User', 71),
(4, 'App\\User', 72),
(4, 'App\\User', 73),
(4, 'App\\User', 74),
(4, 'App\\User', 75),
(4, 'App\\User', 76),
(4, 'App\\User', 77),
(4, 'App\\User', 78),
(4, 'App\\User', 79),
(4, 'App\\User', 80),
(4, 'App\\User', 81),
(4, 'App\\User', 82),
(4, 'App\\User', 83),
(4, 'App\\User', 84),
(4, 'App\\User', 85),
(4, 'App\\User', 86),
(4, 'App\\User', 87),
(4, 'App\\User', 88),
(4, 'App\\User', 89),
(4, 'App\\User', 90),
(4, 'App\\User', 91),
(4, 'App\\User', 92),
(4, 'App\\User', 93),
(4, 'App\\User', 94),
(4, 'App\\User', 95),
(4, 'App\\User', 96),
(4, 'App\\User', 97),
(4, 'App\\User', 98),
(4, 'App\\User', 99),
(4, 'App\\User', 100),
(4, 'App\\User', 101),
(4, 'App\\User', 102),
(4, 'App\\User', 103),
(4, 'App\\User', 104),
(4, 'App\\User', 105),
(4, 'App\\User', 106),
(4, 'App\\User', 107),
(4, 'App\\User', 108),
(4, 'App\\User', 109),
(4, 'App\\User', 110),
(4, 'App\\User', 111),
(4, 'App\\User', 112),
(4, 'App\\User', 113),
(4, 'App\\User', 114),
(4, 'App\\User', 115),
(4, 'App\\User', 116),
(4, 'App\\User', 117),
(4, 'App\\User', 118),
(4, 'App\\User', 119),
(4, 'App\\User', 120),
(4, 'App\\User', 121),
(4, 'App\\User', 122),
(4, 'App\\User', 123),
(4, 'App\\User', 124),
(4, 'App\\User', 125),
(4, 'App\\User', 126),
(4, 'App\\User', 127),
(4, 'App\\User', 128),
(4, 'App\\User', 129),
(4, 'App\\User', 130),
(4, 'App\\User', 131),
(4, 'App\\User', 132),
(4, 'App\\User', 133),
(4, 'App\\User', 134),
(4, 'App\\User', 135),
(4, 'App\\User', 136),
(4, 'App\\User', 137),
(4, 'App\\User', 138),
(4, 'App\\User', 139),
(4, 'App\\User', 140),
(4, 'App\\User', 141),
(4, 'App\\User', 142),
(4, 'App\\User', 143),
(4, 'App\\User', 144),
(4, 'App\\User', 145),
(4, 'App\\User', 146),
(4, 'App\\User', 147),
(4, 'App\\User', 148),
(4, 'App\\User', 149),
(4, 'App\\User', 150),
(4, 'App\\User', 151),
(4, 'App\\User', 152),
(4, 'App\\User', 153),
(4, 'App\\User', 154),
(4, 'App\\User', 155),
(4, 'App\\User', 156),
(4, 'App\\User', 157),
(4, 'App\\User', 158),
(4, 'App\\User', 159),
(4, 'App\\User', 160),
(4, 'App\\User', 161),
(4, 'App\\User', 162),
(4, 'App\\User', 163),
(4, 'App\\User', 164),
(4, 'App\\User', 165),
(4, 'App\\User', 166),
(4, 'App\\User', 167),
(4, 'App\\User', 168),
(4, 'App\\User', 169),
(4, 'App\\User', 170),
(4, 'App\\User', 171),
(4, 'App\\User', 172),
(4, 'App\\User', 173),
(4, 'App\\User', 174),
(4, 'App\\User', 175),
(4, 'App\\User', 176),
(4, 'App\\User', 177),
(4, 'App\\User', 178),
(4, 'App\\User', 179),
(4, 'App\\User', 180),
(4, 'App\\User', 181),
(4, 'App\\User', 182),
(4, 'App\\User', 183),
(4, 'App\\User', 184),
(4, 'App\\User', 185),
(4, 'App\\User', 186),
(4, 'App\\User', 187),
(4, 'App\\User', 188),
(4, 'App\\User', 189),
(4, 'App\\User', 190),
(4, 'App\\User', 191),
(4, 'App\\User', 192),
(4, 'App\\User', 193),
(4, 'App\\User', 194),
(4, 'App\\User', 195),
(4, 'App\\User', 196),
(4, 'App\\User', 197),
(4, 'App\\User', 198),
(4, 'App\\User', 199),
(4, 'App\\User', 200),
(4, 'App\\User', 201),
(4, 'App\\User', 202),
(4, 'App\\User', 203),
(4, 'App\\User', 204),
(4, 'App\\User', 205),
(4, 'App\\User', 206),
(4, 'App\\User', 207),
(4, 'App\\User', 208),
(4, 'App\\User', 209),
(4, 'App\\User', 210),
(4, 'App\\User', 211),
(4, 'App\\User', 212),
(4, 'App\\User', 213),
(4, 'App\\User', 214),
(4, 'App\\User', 215),
(4, 'App\\User', 216),
(4, 'App\\User', 217),
(4, 'App\\User', 218),
(4, 'App\\User', 219),
(4, 'App\\User', 220),
(4, 'App\\User', 221),
(4, 'App\\User', 222),
(4, 'App\\User', 223),
(4, 'App\\User', 224),
(4, 'App\\User', 225),
(4, 'App\\User', 226),
(4, 'App\\User', 227),
(4, 'App\\User', 228),
(4, 'App\\User', 229),
(4, 'App\\User', 230),
(4, 'App\\User', 231),
(4, 'App\\User', 232),
(4, 'App\\User', 233),
(4, 'App\\User', 234),
(4, 'App\\User', 235),
(4, 'App\\User', 236),
(4, 'App\\User', 237),
(4, 'App\\User', 238),
(4, 'App\\User', 239),
(4, 'App\\User', 240),
(4, 'App\\User', 241),
(4, 'App\\User', 242),
(4, 'App\\User', 243),
(4, 'App\\User', 244),
(4, 'App\\User', 245),
(4, 'App\\User', 246),
(4, 'App\\User', 247),
(4, 'App\\User', 248),
(4, 'App\\User', 249),
(4, 'App\\User', 250),
(4, 'App\\User', 251),
(4, 'App\\User', 252),
(4, 'App\\User', 253),
(4, 'App\\User', 254),
(4, 'App\\User', 255),
(4, 'App\\User', 256);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL COMMENT 'FK = users',
  `user_agent_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_address_id` int(11) DEFAULT NULL COMMENT 'FK = user_address',
  `billing_address_id` int(11) DEFAULT NULL COMMENT 'FK = user_address',
  `payment_method_id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'FK = payment_method',
  `payment_method` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaction_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `courier_id` int(255) DEFAULT NULL,
  `cancel_return_flag` tinyint(1) NOT NULL DEFAULT '0',
  `transaction_status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tracking_number` longtext COLLATE utf8mb4_unicode_ci,
  `order_status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_price` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `delivery_price` double(10,2) NOT NULL,
  `tax` double(10,2) NOT NULL,
  `discount` float(10,3) DEFAULT NULL,
  `discount_per` float(10,3) DEFAULT NULL,
  `coupon_id` int(11) DEFAULT NULL COMMENT 'FK=admin_coupon_code',
  `coupon_code` text COLLATE utf8mb4_unicode_ci,
  `coupon_discount_in` enum('P','F') COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'P=Percentage,F=Flat',
  `coupon_discount` float(10,3) DEFAULT NULL,
  `coupon_discount_amount` float(10,3) DEFAULT NULL,
  `currency_code` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `currency_rate` double DEFAULT NULL,
  `gift_wrap` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_total` double(10,2) NOT NULL,
  `payment_response` longtext COLLATE utf8mb4_unicode_ci,
  `gift_title` text COLLATE utf8mb4_unicode_ci,
  `gift_message` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `user_agent_name`, `shipping_address_id`, `billing_address_id`, `payment_method_id`, `payment_method`, `transaction_id`, `courier_id`, `cancel_return_flag`, `transaction_status`, `tracking_number`, `order_status`, `order_price`, `delivery_price`, `tax`, `discount`, `discount_per`, `coupon_id`, `coupon_code`, `coupon_discount_in`, `coupon_discount`, `coupon_discount_amount`, `currency_code`, `currency_rate`, `gift_wrap`, `order_total`, `payment_response`, `gift_title`, `gift_message`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, 'Web Linux - Google Chrome', 1, 1, '', '3', '', NULL, 0, '', NULL, '1', '140.8', 2.50, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'KWD', 1, NULL, 143.30, NULL, NULL, NULL, 1, '2021-08-03 04:44:07', '2021-08-03 04:44:07', NULL, 1, NULL, NULL),
(2, 1, 'Web Linux - Google Chrome', 1, 1, '', '1', '', NULL, 0, '', NULL, '7', '422.4', 2.50, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'KWD', 1, NULL, 424.90, NULL, NULL, NULL, 1, '2021-08-04 02:16:47', '2021-08-04 02:16:47', NULL, 1, NULL, NULL),
(3, 1, 'Web Linux - Google Chrome', 1, 1, '', '1', '', NULL, 0, '', NULL, '7', '281.6', 2.50, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'KWD', 1, NULL, 284.10, NULL, NULL, NULL, 1, '2021-08-04 02:16:48', '2021-08-04 02:16:48', NULL, 1, NULL, NULL),
(4, 1, 'Web Linux - Google Chrome', 1, 1, '', '1', '', NULL, 0, '', NULL, '7', '281.6', 2.50, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'KWD', 1, NULL, 284.10, NULL, NULL, NULL, 1, '2021-08-04 07:12:58', '2021-08-04 07:12:58', NULL, 1, NULL, NULL),
(5, 1, 'Web Linux - Google Chrome', 1, 1, '', '1', '', NULL, 0, '', NULL, '7', '281.6', 2.50, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'KWD', 1, NULL, 284.10, NULL, NULL, NULL, 1, '2021-08-04 07:16:39', '2021-08-04 07:16:39', NULL, 1, NULL, NULL),
(6, 1, 'Web Linux - Google Chrome', 1, 1, '', '3', '', NULL, 0, '', NULL, '1', '281.6', 2.50, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'KWD', 1, '10', 294.10, NULL, 'sdfdsfs', 'sdfsdf', 1, '2021-08-04 07:37:01', '2021-08-04 07:37:01', NULL, 1, NULL, NULL),
(7, 1, 'Web Linux - Google Chrome', 1, 1, '', '3', '', NULL, 0, '', NULL, '1', '281.6', 2.50, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'KWD', 1, '10', 294.10, NULL, 'sdfdsfs', 'sdfsdf', 1, '2021-08-04 07:38:02', '2021-08-04 07:38:02', NULL, 1, NULL, NULL),
(8, 1, 'Web Linux - Google Chrome', 1, 1, '', '3', '', NULL, 0, '', NULL, '1', '281.6', 2.50, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'KWD', 1, '10', 294.10, NULL, 'sdfdsfs', 'sdfsdf', 1, '2021-08-04 07:38:59', '2021-08-04 07:38:59', NULL, 1, NULL, NULL),
(9, 1, 'Web Linux - Google Chrome', 1, 1, '', '3', '', NULL, 0, '', NULL, '1', '140.8', 2.50, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'KWD', 1, '10', 153.30, NULL, 'sdfdsfs', 'sdfsdf', 1, '2021-08-04 08:04:17', '2021-08-04 08:04:17', NULL, 1, NULL, NULL),
(10, 1, 'Web Linux - Google Chrome', 1, 1, '', '3', '', NULL, 0, '', NULL, '1', '140.8', 2.50, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'KWD', 1, '10', 153.30, NULL, 'sdfdsfs', 'sdfsdf', 1, '2021-08-04 08:13:57', '2021-08-04 08:13:57', NULL, 1, NULL, NULL),
(11, 1, 'Web Linux - Google Chrome', 1, 1, '', '3', '', NULL, 0, '', NULL, '1', '140.8', 2.50, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'KWD', 1, '10', 153.30, NULL, 'sdfdsfs', 'sdfsdf', 1, '2021-08-04 08:15:37', '2021-08-04 08:15:37', NULL, 1, NULL, NULL),
(12, 1, 'Web Linux - Google Chrome', 1, 1, '', '3', '', NULL, 0, '', NULL, '1', '140.8', 2.50, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'KWD', 1, '10', 153.30, NULL, 'sdfdsfs', 'sdfsdf', 1, '2021-08-04 08:16:24', '2021-08-04 08:16:24', NULL, 1, NULL, NULL),
(13, 1, 'Web Linux - Google Chrome', 1, 1, '', '3', '', NULL, 0, '', NULL, '1', '140.8', 2.50, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'KWD', 1, '10', 153.30, NULL, 'sdfdsfs', 'sdfsdf', 1, '2021-08-04 08:19:59', '2021-08-04 08:19:59', NULL, 1, NULL, NULL),
(14, 1, 'Web Linux - Google Chrome', 1, 1, '', '3', '', NULL, 0, '', NULL, '1', '140.8', 2.50, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'KWD', 1, '10', 153.30, NULL, 'sdfdsfs', 'sdfsdf', 1, '2021-08-04 08:20:35', '2021-08-04 08:20:35', NULL, 1, NULL, NULL),
(15, 1, 'Web Linux - Google Chrome', 1, 1, '', '3', '', NULL, 0, '', NULL, '1', '140.8', 2.50, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'KWD', 1, '10', 153.30, NULL, 'sdfdsfs', 'sdfsdf', 1, '2021-08-04 08:20:59', '2021-08-04 08:20:59', NULL, 1, NULL, NULL),
(16, 1, 'Web Linux - Google Chrome', 1, 1, '', '1', '', NULL, 0, '', NULL, '7', '140.8', 2.50, 0.00, 0.000, 0.000, 1, 'test10', 'P', 10.000, 14.080, 'KWD', 1, '10', 139.22, NULL, NULL, NULL, 1, '2021-08-05 01:09:58', '2021-08-05 01:09:58', NULL, 1, NULL, NULL),
(17, 1, 'Web Linux - Google Chrome', 1, 1, '', '3', '', NULL, 0, '', NULL, '1', '140.8', 2.50, 0.00, 0.000, 0.000, 1, 'test10', 'P', 10.000, 14.080, 'KWD', 1, '10', 139.22, NULL, NULL, NULL, 1, '2021-08-05 01:10:05', '2021-08-05 01:10:05', NULL, 1, NULL, NULL),
(18, 1, 'Web Linux - Google Chrome', 1, 1, '', '3', '', NULL, 0, '', NULL, '1', '140.8', 2.50, 0.00, 0.000, 0.000, 1, 'test10', 'P', 10.000, 14.080, 'KWD', 1, '10', 139.22, NULL, NULL, NULL, 1, '2021-08-05 01:11:22', '2021-08-05 01:11:22', NULL, 1, NULL, NULL),
(19, 1, 'Web Linux - Google Chrome', 1, 1, '', '3', '', NULL, 0, '', NULL, '1', '140.8', 2.50, 0.00, 0.000, 0.000, NULL, NULL, NULL, NULL, NULL, 'KWD', 1, '10', 153.30, NULL, NULL, NULL, 1, '2021-08-05 01:13:41', '2021-08-05 01:13:41', NULL, 1, NULL, NULL),
(20, 1, 'Web Linux - Google Chrome', 1, 1, '', '3', '', NULL, 0, '', NULL, '1', '140.8', 2.50, 0.00, 0.000, 0.000, NULL, NULL, NULL, NULL, NULL, 'KWD', 1, '10', 153.30, NULL, NULL, NULL, 1, '2021-08-05 01:14:32', '2021-08-05 01:14:32', NULL, 1, NULL, NULL),
(21, 1, 'Web Linux - Google Chrome', 1, 1, '', '3', '', NULL, 0, '', NULL, '1', '140.8', 2.50, 0.00, 0.000, 0.000, NULL, NULL, NULL, NULL, NULL, 'KWD', 1, '10', 153.30, NULL, NULL, NULL, 1, '2021-08-05 01:15:55', '2021-08-05 01:15:55', NULL, 1, NULL, NULL),
(22, 1, 'Web Linux - Google Chrome', 1, 1, '', '1', '', NULL, 0, '', NULL, '7', '140.8', 2.50, 0.00, 0.000, 0.000, NULL, NULL, NULL, NULL, NULL, 'KWD', 1, NULL, 143.30, NULL, '', '', 1, '2021-08-05 01:22:14', '2021-08-05 01:22:14', NULL, 1, NULL, NULL),
(23, 1, 'Web Linux - Google Chrome', 1, 1, '', '3', '', NULL, 0, '', NULL, '1', '140.8', 2.50, 0.00, 0.000, 0.000, NULL, NULL, NULL, NULL, NULL, 'KWD', 1, NULL, 143.30, NULL, '', '', 1, '2021-08-05 01:22:25', '2021-08-05 01:22:25', NULL, 1, NULL, NULL),
(24, 1, 'Web Linux - Google Chrome', 1, 1, '', '3', '', NULL, 0, '', NULL, '4', '140.8', 2.50, 0.00, 0.000, 0.000, 1, 'test10', 'P', 10.000, 14.080, 'KWD', 1, NULL, 129.22, NULL, '', '', 1, '2021-08-05 01:29:34', '2021-08-06 07:33:47', NULL, 1, 4, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `orders_detail`
--

CREATE TABLE `orders_detail` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(11) DEFAULT NULL COMMENT 'FK = orders',
  `product_id` int(11) DEFAULT NULL COMMENT 'FK = admin_products',
  `product_price` double(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `size_id` int(11) DEFAULT NULL,
  `total_price` double(10,2) NOT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `order_status` int(10) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders_detail`
--

INSERT INTO `orders_detail` (`id`, `order_id`, `product_id`, `product_price`, `quantity`, `size_id`, `total_price`, `note`, `order_status`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, 2, 140.80, 1, NULL, 140.80, NULL, NULL, 1, '2021-08-03 04:44:07', '2021-08-03 04:44:07', NULL, 1, NULL, NULL),
(2, 2, 2, 140.80, 3, NULL, 422.40, NULL, NULL, 1, '2021-08-04 02:16:47', '2021-08-04 02:16:47', NULL, 1, NULL, NULL),
(3, 3, 2, 140.80, 2, NULL, 281.60, NULL, NULL, 1, '2021-08-04 02:16:48', '2021-08-04 02:16:48', NULL, 1, NULL, NULL),
(4, 4, 2, 140.80, 2, NULL, 281.60, NULL, NULL, 1, '2021-08-04 07:12:58', '2021-08-04 07:12:58', NULL, 1, NULL, NULL),
(5, 5, 2, 140.80, 2, NULL, 281.60, NULL, NULL, 1, '2021-08-04 07:16:39', '2021-08-04 07:16:39', NULL, 1, NULL, NULL),
(6, 6, 2, 140.80, 2, NULL, 281.60, NULL, NULL, 1, '2021-08-04 07:37:01', '2021-08-04 07:37:01', NULL, 1, NULL, NULL),
(7, 7, 2, 140.80, 2, NULL, 281.60, NULL, NULL, 1, '2021-08-04 07:38:02', '2021-08-04 07:38:02', NULL, 1, NULL, NULL),
(8, 8, 2, 140.80, 2, NULL, 281.60, NULL, NULL, 1, '2021-08-04 07:38:59', '2021-08-04 07:38:59', NULL, 1, NULL, NULL),
(9, 9, 2, 140.80, 1, NULL, 140.80, NULL, NULL, 1, '2021-08-04 08:04:17', '2021-08-04 08:04:17', NULL, 1, NULL, NULL),
(10, 10, 2, 140.80, 1, NULL, 140.80, NULL, NULL, 1, '2021-08-04 08:13:58', '2021-08-04 08:13:58', NULL, 1, NULL, NULL),
(11, 11, 2, 140.80, 1, NULL, 140.80, NULL, NULL, 1, '2021-08-04 08:15:37', '2021-08-04 08:15:37', NULL, 1, NULL, NULL),
(12, 12, 2, 140.80, 1, NULL, 140.80, NULL, NULL, 1, '2021-08-04 08:16:24', '2021-08-04 08:16:24', NULL, 1, NULL, NULL),
(13, 13, 2, 140.80, 1, NULL, 140.80, NULL, NULL, 1, '2021-08-04 08:19:59', '2021-08-04 08:19:59', NULL, 1, NULL, NULL),
(14, 14, 2, 140.80, 1, NULL, 140.80, NULL, NULL, 1, '2021-08-04 08:20:35', '2021-08-04 08:20:35', NULL, 1, NULL, NULL),
(15, 15, 2, 140.80, 1, NULL, 140.80, NULL, NULL, 1, '2021-08-04 08:20:59', '2021-08-04 08:20:59', NULL, 1, NULL, NULL),
(16, 16, 2, 140.80, 1, NULL, 140.80, NULL, NULL, 1, '2021-08-05 01:09:58', '2021-08-05 01:09:58', NULL, 1, NULL, NULL),
(17, 17, 2, 140.80, 1, NULL, 140.80, NULL, NULL, 1, '2021-08-05 01:10:05', '2021-08-05 01:10:05', NULL, 1, NULL, NULL),
(18, 18, 2, 140.80, 1, NULL, 140.80, NULL, NULL, 1, '2021-08-05 01:11:22', '2021-08-05 01:11:22', NULL, 1, NULL, NULL),
(19, 19, 2, 140.80, 1, NULL, 140.80, NULL, NULL, 1, '2021-08-05 01:13:41', '2021-08-05 01:13:41', NULL, 1, NULL, NULL),
(20, 20, 2, 140.80, 1, NULL, 140.80, NULL, NULL, 1, '2021-08-05 01:14:32', '2021-08-05 01:14:32', NULL, 1, NULL, NULL),
(21, 21, 2, 140.80, 1, NULL, 140.80, NULL, NULL, 1, '2021-08-05 01:15:55', '2021-08-05 01:15:55', NULL, 1, NULL, NULL),
(22, 22, 2, 140.80, 1, NULL, 140.80, NULL, NULL, 1, '2021-08-05 01:22:14', '2021-08-05 01:22:14', NULL, 1, NULL, NULL),
(23, 23, 2, 140.80, 1, NULL, 140.80, NULL, NULL, 1, '2021-08-05 01:22:25', '2021-08-05 01:22:25', NULL, 1, NULL, NULL),
(24, 24, 2, 140.80, 1, NULL, 140.80, NULL, NULL, 1, '2021-08-05 01:29:34', '2021-08-05 01:29:34', NULL, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_method`
--

CREATE TABLE `payment_method` (
  `id` int(10) UNSIGNED NOT NULL,
  `sorting` int(11) DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `image1` text COLLATE utf8mb4_unicode_ci,
  `image2` text COLLATE utf8mb4_unicode_ci,
  `can_edit` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_method`
--

INSERT INTO `payment_method` (`id`, `sorting`, `is_default`, `image1`, `image2`, `can_edit`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, 1, 'public/payment/image/cc-knet.png', NULL, 0, 1, '2021-02-24 00:25:19', '2021-02-24 00:25:19', NULL, NULL, NULL, NULL),
(2, 2, 0, 'public/payment/image/cc-visa.png', 'public/payment/image/cc-master-card.png', 0, 1, '2021-02-24 00:25:19', '2021-02-24 00:25:19', NULL, NULL, NULL, NULL),
(3, 3, 0, NULL, NULL, 1, 1, '2021-02-24 00:25:19', '2021-07-27 02:03:07', NULL, NULL, 4, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `payment_method_description`
--

CREATE TABLE `payment_method_description` (
  `id` int(10) UNSIGNED NOT NULL,
  `payment_method_id` int(11) NOT NULL COMMENT 'FK = payment_method',
  `language_id` int(11) NOT NULL COMMENT 'FK = admin_languages',
  `payment_method_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_method_description`
--

INSERT INTO `payment_method_description` (`id`, `payment_method_id`, `language_id`, `payment_method_name`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, 1, 'Pay with Knet', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(2, 2, 1, 'Pay with VISA / Master', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(3, 3, 1, 'Cash On Delivery', 1, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `menu_level_1_id` int(10) UNSIGNED DEFAULT NULL,
  `menu_level_2_id` int(10) UNSIGNED DEFAULT NULL,
  `menu_level_3_id` int(10) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `description`, `menu_level_1_id`, `menu_level_2_id`, `menu_level_3_id`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'View_1', 'admin', 'View-Super Admin', 1, NULL, NULL, 1, '2021-08-03 02:28:20', '2021-08-03 02:28:20', NULL, NULL, NULL, NULL),
(2, 'Create_1', 'admin', 'Create-Super Admin', 1, NULL, NULL, 1, '2021-08-03 02:28:20', '2021-08-03 02:28:20', NULL, NULL, NULL, NULL),
(3, 'Edit_1', 'admin', 'Edit-Super Admin', 1, NULL, NULL, 1, '2021-08-03 02:28:20', '2021-08-03 02:28:20', NULL, NULL, NULL, NULL),
(4, 'Delete_1', 'admin', 'Delete-Super Admin', 1, NULL, NULL, 1, '2021-08-03 02:28:20', '2021-08-03 02:28:20', NULL, NULL, NULL, NULL),
(5, 'View_1_1', 'admin', 'View-Super Admin-Role', 1, 1, NULL, 1, '2021-08-03 02:28:21', '2021-08-03 02:28:21', NULL, NULL, NULL, NULL),
(6, 'Create_1_1', 'admin', 'Create-Super Admin-Role', 1, 1, NULL, 1, '2021-08-03 02:28:21', '2021-08-03 02:28:21', NULL, NULL, NULL, NULL),
(7, 'Edit_1_1', 'admin', 'Edit-Super Admin-Role', 1, 1, NULL, 1, '2021-08-03 02:28:22', '2021-08-03 02:28:22', NULL, NULL, NULL, NULL),
(8, 'Delete_1_1', 'admin', 'Delete-Super Admin-Role', 1, 1, NULL, 1, '2021-08-03 02:28:22', '2021-08-03 02:28:22', NULL, NULL, NULL, NULL),
(9, 'View_1_2', 'admin', 'View-Super Admin-Permission', 1, 2, NULL, 1, '2021-08-03 02:28:23', '2021-08-03 02:28:23', NULL, NULL, NULL, NULL),
(10, 'Create_1_2', 'admin', 'Create-Super Admin-Permission', 1, 2, NULL, 1, '2021-08-03 02:28:23', '2021-08-03 02:28:23', NULL, NULL, NULL, NULL),
(11, 'Edit_1_2', 'admin', 'Edit-Super Admin-Permission', 1, 2, NULL, 1, '2021-08-03 02:28:23', '2021-08-03 02:28:23', NULL, NULL, NULL, NULL),
(12, 'Delete_1_2', 'admin', 'Delete-Super Admin-Permission', 1, 2, NULL, 1, '2021-08-03 02:28:24', '2021-08-03 02:28:24', NULL, NULL, NULL, NULL),
(13, 'View_1_3', 'admin', 'View-Super Admin-Role - Permission', 1, 3, NULL, 1, '2021-08-03 02:28:24', '2021-08-03 02:28:24', NULL, NULL, NULL, NULL),
(14, 'Create_1_3', 'admin', 'Create-Super Admin-Role - Permission', 1, 3, NULL, 1, '2021-08-03 02:28:25', '2021-08-03 02:28:25', NULL, NULL, NULL, NULL),
(15, 'Edit_1_3', 'admin', 'Edit-Super Admin-Role - Permission', 1, 3, NULL, 1, '2021-08-03 02:28:25', '2021-08-03 02:28:25', NULL, NULL, NULL, NULL),
(16, 'Delete_1_3', 'admin', 'Delete-Super Admin-Role - Permission', 1, 3, NULL, 1, '2021-08-03 02:28:26', '2021-08-03 02:28:26', NULL, NULL, NULL, NULL),
(17, 'View_1_4', 'admin', 'View-Super Admin-User - Role', 1, 4, NULL, 1, '2021-08-03 02:28:26', '2021-08-03 02:28:26', NULL, NULL, NULL, NULL),
(18, 'Create_1_4', 'admin', 'Create-Super Admin-User - Role', 1, 4, NULL, 1, '2021-08-03 02:28:27', '2021-08-03 02:28:27', NULL, NULL, NULL, NULL),
(19, 'Edit_1_4', 'admin', 'Edit-Super Admin-User - Role', 1, 4, NULL, 1, '2021-08-03 02:28:27', '2021-08-03 02:28:27', NULL, NULL, NULL, NULL),
(20, 'Delete_1_4', 'admin', 'Delete-Super Admin-User - Role', 1, 4, NULL, 1, '2021-08-03 02:28:27', '2021-08-03 02:28:27', NULL, NULL, NULL, NULL),
(21, 'View_2', 'admin', 'View-Admin', 2, NULL, NULL, 1, '2021-08-03 02:28:28', '2021-08-03 02:28:28', NULL, NULL, NULL, NULL),
(22, 'Create_2', 'admin', 'Create-Admin', 2, NULL, NULL, 1, '2021-08-03 02:28:28', '2021-08-03 02:28:28', NULL, NULL, NULL, NULL),
(23, 'Edit_2', 'admin', 'Edit-Admin', 2, NULL, NULL, 1, '2021-08-03 02:28:29', '2021-08-03 02:28:29', NULL, NULL, NULL, NULL),
(24, 'Delete_2', 'admin', 'Delete-Admin', 2, NULL, NULL, 1, '2021-08-03 02:28:29', '2021-08-03 02:28:29', NULL, NULL, NULL, NULL),
(25, 'View_2_5', 'admin', 'View-Admin-Dashboard', 2, 5, NULL, 1, '2021-08-03 02:28:31', '2021-08-03 02:28:31', NULL, NULL, NULL, NULL),
(26, 'Create_2_5', 'admin', 'Create-Admin-Dashboard', 2, 5, NULL, 1, '2021-08-03 02:28:31', '2021-08-03 02:28:31', NULL, NULL, NULL, NULL),
(27, 'Edit_2_5', 'admin', 'Edit-Admin-Dashboard', 2, 5, NULL, 1, '2021-08-03 02:28:32', '2021-08-03 02:28:32', NULL, NULL, NULL, NULL),
(28, 'Delete_2_5', 'admin', 'Delete-Admin-Dashboard', 2, 5, NULL, 1, '2021-08-03 02:28:32', '2021-08-03 02:28:32', NULL, NULL, NULL, NULL),
(29, 'View_2_6', 'admin', 'View-Admin-Profile', 2, 6, NULL, 1, '2021-08-03 02:28:32', '2021-08-03 02:28:32', NULL, NULL, NULL, NULL),
(30, 'Create_2_6', 'admin', 'Create-Admin-Profile', 2, 6, NULL, 1, '2021-08-03 02:28:33', '2021-08-03 02:28:33', NULL, NULL, NULL, NULL),
(31, 'Edit_2_6', 'admin', 'Edit-Admin-Profile', 2, 6, NULL, 1, '2021-08-03 02:28:33', '2021-08-03 02:28:33', NULL, NULL, NULL, NULL),
(32, 'Delete_2_6', 'admin', 'Delete-Admin-Profile', 2, 6, NULL, 1, '2021-08-03 02:28:34', '2021-08-03 02:28:34', NULL, NULL, NULL, NULL),
(33, 'View_2_7', 'admin', 'View-Admin-Order', 2, 7, NULL, 1, '2021-08-03 02:28:34', '2021-08-03 02:28:34', NULL, NULL, NULL, NULL),
(34, 'Create_2_7', 'admin', 'Create-Admin-Order', 2, 7, NULL, 1, '2021-08-03 02:28:34', '2021-08-03 02:28:34', NULL, NULL, NULL, NULL),
(35, 'Edit_2_7', 'admin', 'Edit-Admin-Order', 2, 7, NULL, 1, '2021-08-03 02:28:35', '2021-08-03 02:28:35', NULL, NULL, NULL, NULL),
(36, 'Delete_2_7', 'admin', 'Delete-Admin-Order', 2, 7, NULL, 1, '2021-08-03 02:28:35', '2021-08-03 02:28:35', NULL, NULL, NULL, NULL),
(37, 'View_2_7_1', 'admin', 'View-Admin-Order-Order', 2, 7, 7, 1, '2021-08-03 02:28:39', '2021-08-03 02:28:39', NULL, NULL, NULL, NULL),
(38, 'Create_2_7_1', 'admin', 'Create-Admin-Order-Order', 2, 7, 7, 1, '2021-08-03 02:28:40', '2021-08-03 02:28:40', NULL, NULL, NULL, NULL),
(39, 'Edit_2_7_1', 'admin', 'Edit-Admin-Order-Order', 2, 7, 7, 1, '2021-08-03 02:28:40', '2021-08-03 02:28:40', NULL, NULL, NULL, NULL),
(40, 'Delete_2_7_1', 'admin', 'Delete-Admin-Order-Order', 2, 7, 7, 1, '2021-08-03 02:28:41', '2021-08-03 02:28:41', NULL, NULL, NULL, NULL),
(41, 'View_2_7_3', 'admin', 'View-Admin-Order-Wish List', 2, 7, 7, 1, '2021-08-03 02:28:41', '2021-08-03 02:28:41', NULL, NULL, NULL, NULL),
(42, 'Create_2_7_3', 'admin', 'Create-Admin-Order-Wish List', 2, 7, 7, 1, '2021-08-03 02:28:42', '2021-08-03 02:28:42', NULL, NULL, NULL, NULL),
(43, 'Edit_2_7_3', 'admin', 'Edit-Admin-Order-Wish List', 2, 7, 7, 1, '2021-08-03 02:28:43', '2021-08-03 02:28:43', NULL, NULL, NULL, NULL),
(44, 'Delete_2_7_3', 'admin', 'Delete-Admin-Order-Wish List', 2, 7, 7, 1, '2021-08-03 02:28:43', '2021-08-03 02:28:43', NULL, NULL, NULL, NULL),
(45, 'View_2_8', 'admin', 'View-Admin-Product', 2, 8, NULL, 1, '2021-08-03 02:28:44', '2021-08-03 02:28:44', NULL, NULL, NULL, NULL),
(46, 'Create_2_8', 'admin', 'Create-Admin-Product', 2, 8, NULL, 1, '2021-08-03 02:28:44', '2021-08-03 02:28:44', NULL, NULL, NULL, NULL),
(47, 'Edit_2_8', 'admin', 'Edit-Admin-Product', 2, 8, NULL, 1, '2021-08-03 02:28:45', '2021-08-03 02:28:45', NULL, NULL, NULL, NULL),
(48, 'Delete_2_8', 'admin', 'Delete-Admin-Product', 2, 8, NULL, 1, '2021-08-03 02:28:45', '2021-08-03 02:28:45', NULL, NULL, NULL, NULL),
(49, 'View_2_8_4', 'admin', 'View-Admin-Product-Product', 2, 8, 8, 1, '2021-08-03 02:28:45', '2021-08-03 02:28:45', NULL, NULL, NULL, NULL),
(50, 'Create_2_8_4', 'admin', 'Create-Admin-Product-Product', 2, 8, 8, 1, '2021-08-03 02:28:46', '2021-08-03 02:28:46', NULL, NULL, NULL, NULL),
(51, 'Edit_2_8_4', 'admin', 'Edit-Admin-Product-Product', 2, 8, 8, 1, '2021-08-03 02:28:46', '2021-08-03 02:28:46', NULL, NULL, NULL, NULL),
(52, 'Delete_2_8_4', 'admin', 'Delete-Admin-Product-Product', 2, 8, 8, 1, '2021-08-03 02:28:47', '2021-08-03 02:28:47', NULL, NULL, NULL, NULL),
(53, 'View_2_8_5', 'admin', 'View-Admin-Product-Category', 2, 8, 8, 1, '2021-08-03 02:28:47', '2021-08-03 02:28:47', NULL, NULL, NULL, NULL),
(54, 'Create_2_8_5', 'admin', 'Create-Admin-Product-Category', 2, 8, 8, 1, '2021-08-03 02:28:47', '2021-08-03 02:28:47', NULL, NULL, NULL, NULL),
(55, 'Edit_2_8_5', 'admin', 'Edit-Admin-Product-Category', 2, 8, 8, 1, '2021-08-03 02:28:48', '2021-08-03 02:28:48', NULL, NULL, NULL, NULL),
(56, 'Delete_2_8_5', 'admin', 'Delete-Admin-Product-Category', 2, 8, 8, 1, '2021-08-03 02:28:48', '2021-08-03 02:28:48', NULL, NULL, NULL, NULL),
(57, 'View_2_8_6', 'admin', 'View-Admin-Product-Sub Category', 2, 8, 8, 1, '2021-08-03 02:28:49', '2021-08-03 02:28:49', NULL, NULL, NULL, NULL),
(58, 'Create_2_8_6', 'admin', 'Create-Admin-Product-Sub Category', 2, 8, 8, 1, '2021-08-03 02:28:49', '2021-08-03 02:28:49', NULL, NULL, NULL, NULL),
(59, 'Edit_2_8_6', 'admin', 'Edit-Admin-Product-Sub Category', 2, 8, 8, 1, '2021-08-03 02:28:50', '2021-08-03 02:28:50', NULL, NULL, NULL, NULL),
(60, 'Delete_2_8_6', 'admin', 'Delete-Admin-Product-Sub Category', 2, 8, 8, 1, '2021-08-03 02:28:50', '2021-08-03 02:28:50', NULL, NULL, NULL, NULL),
(61, 'View_2_9', 'admin', 'View-Admin-Master', 2, 9, NULL, 1, '2021-08-03 02:28:50', '2021-08-03 02:28:50', NULL, NULL, NULL, NULL),
(62, 'Create_2_9', 'admin', 'Create-Admin-Master', 2, 9, NULL, 1, '2021-08-03 02:28:51', '2021-08-03 02:28:51', NULL, NULL, NULL, NULL),
(63, 'Edit_2_9', 'admin', 'Edit-Admin-Master', 2, 9, NULL, 1, '2021-08-03 02:28:51', '2021-08-03 02:28:51', NULL, NULL, NULL, NULL),
(64, 'Delete_2_9', 'admin', 'Delete-Admin-Master', 2, 9, NULL, 1, '2021-08-03 02:28:51', '2021-08-03 02:28:51', NULL, NULL, NULL, NULL),
(65, 'View_2_9_7', 'admin', 'View-Admin-Master-Color', 2, 9, 9, 1, '2021-08-03 02:28:52', '2021-08-03 02:28:52', NULL, NULL, NULL, NULL),
(66, 'Create_2_9_7', 'admin', 'Create-Admin-Master-Color', 2, 9, 9, 1, '2021-08-03 02:28:52', '2021-08-03 02:28:52', NULL, NULL, NULL, NULL),
(67, 'Edit_2_9_7', 'admin', 'Edit-Admin-Master-Color', 2, 9, 9, 1, '2021-08-03 02:28:53', '2021-08-03 02:28:53', NULL, NULL, NULL, NULL),
(68, 'Delete_2_9_7', 'admin', 'Delete-Admin-Master-Color', 2, 9, 9, 1, '2021-08-03 02:28:53', '2021-08-03 02:28:53', NULL, NULL, NULL, NULL),
(69, 'View_2_9_8', 'admin', 'View-Admin-Master-Unit', 2, 9, 9, 1, '2021-08-03 02:28:54', '2021-08-03 02:28:54', NULL, NULL, NULL, NULL),
(70, 'Create_2_9_8', 'admin', 'Create-Admin-Master-Unit', 2, 9, 9, 1, '2021-08-03 02:28:54', '2021-08-03 02:28:54', NULL, NULL, NULL, NULL),
(71, 'Edit_2_9_8', 'admin', 'Edit-Admin-Master-Unit', 2, 9, 9, 1, '2021-08-03 02:28:54', '2021-08-03 02:28:54', NULL, NULL, NULL, NULL),
(72, 'Delete_2_9_8', 'admin', 'Delete-Admin-Master-Unit', 2, 9, 9, 1, '2021-08-03 02:28:54', '2021-08-03 02:28:54', NULL, NULL, NULL, NULL),
(73, 'View_2_9_9', 'admin', 'View-Admin-Master-Countries', 2, 9, 9, 1, '2021-08-03 02:28:55', '2021-08-03 02:28:55', NULL, NULL, NULL, NULL),
(74, 'Create_2_9_9', 'admin', 'Create-Admin-Master-Countries', 2, 9, 9, 1, '2021-08-03 02:28:55', '2021-08-03 02:28:55', NULL, NULL, NULL, NULL),
(75, 'Edit_2_9_9', 'admin', 'Edit-Admin-Master-Countries', 2, 9, 9, 1, '2021-08-03 02:28:56', '2021-08-03 02:28:56', NULL, NULL, NULL, NULL),
(76, 'Delete_2_9_9', 'admin', 'Delete-Admin-Master-Countries', 2, 9, 9, 1, '2021-08-03 02:28:56', '2021-08-03 02:28:56', NULL, NULL, NULL, NULL),
(77, 'View_2_9_10', 'admin', 'View-Admin-Master-City', 2, 9, 9, 1, '2021-08-03 02:28:56', '2021-08-03 02:28:56', NULL, NULL, NULL, NULL),
(78, 'Create_2_9_10', 'admin', 'Create-Admin-Master-City', 2, 9, 9, 1, '2021-08-03 02:28:57', '2021-08-03 02:28:57', NULL, NULL, NULL, NULL),
(79, 'Edit_2_9_10', 'admin', 'Edit-Admin-Master-City', 2, 9, 9, 1, '2021-08-03 02:28:57', '2021-08-03 02:28:57', NULL, NULL, NULL, NULL),
(80, 'Delete_2_9_10', 'admin', 'Delete-Admin-Master-City', 2, 9, 9, 1, '2021-08-03 02:28:58', '2021-08-03 02:28:58', NULL, NULL, NULL, NULL),
(81, 'View_2_9_25', 'admin', 'View-Admin-Master-Size', 2, 9, 9, 1, '2021-08-03 02:28:58', '2021-08-03 02:28:58', NULL, NULL, NULL, NULL),
(82, 'Create_2_9_25', 'admin', 'Create-Admin-Master-Size', 2, 9, 9, 1, '2021-08-03 02:28:58', '2021-08-03 02:28:58', NULL, NULL, NULL, NULL),
(83, 'Edit_2_9_25', 'admin', 'Edit-Admin-Master-Size', 2, 9, 9, 1, '2021-08-03 02:28:59', '2021-08-03 02:28:59', NULL, NULL, NULL, NULL),
(84, 'Delete_2_9_25', 'admin', 'Delete-Admin-Master-Size', 2, 9, 9, 1, '2021-08-03 02:28:59', '2021-08-03 02:28:59', NULL, NULL, NULL, NULL),
(85, 'View_2_9_26', 'admin', 'View-Admin-Master-Courier Company', 2, 9, 9, 1, '2021-08-03 02:29:00', '2021-08-03 02:29:00', NULL, NULL, NULL, NULL),
(86, 'Create_2_9_26', 'admin', 'Create-Admin-Master-Courier Company', 2, 9, 9, 1, '2021-08-03 02:29:01', '2021-08-03 02:29:01', NULL, NULL, NULL, NULL),
(87, 'Edit_2_9_26', 'admin', 'Edit-Admin-Master-Courier Company', 2, 9, 9, 1, '2021-08-03 02:29:01', '2021-08-03 02:29:01', NULL, NULL, NULL, NULL),
(88, 'Delete_2_9_26', 'admin', 'Delete-Admin-Master-Courier Company', 2, 9, 9, 1, '2021-08-03 02:29:02', '2021-08-03 02:29:02', NULL, NULL, NULL, NULL),
(89, 'View_2_9_30', 'admin', 'View-Admin-Master-Coupon', 2, 9, 9, 1, '2021-08-03 02:29:02', '2021-08-03 02:29:02', NULL, NULL, NULL, NULL),
(90, 'Create_2_9_30', 'admin', 'Create-Admin-Master-Coupon', 2, 9, 9, 1, '2021-08-03 02:29:03', '2021-08-03 02:29:03', NULL, NULL, NULL, NULL),
(91, 'Edit_2_9_30', 'admin', 'Edit-Admin-Master-Coupon', 2, 9, 9, 1, '2021-08-03 02:29:03', '2021-08-03 02:29:03', NULL, NULL, NULL, NULL),
(92, 'Delete_2_9_30', 'admin', 'Delete-Admin-Master-Coupon', 2, 9, 9, 1, '2021-08-03 02:29:04', '2021-08-03 02:29:04', NULL, NULL, NULL, NULL),
(93, 'View_2_10', 'admin', 'View-Admin-General Setting', 2, 10, NULL, 1, '2021-08-03 02:29:05', '2021-08-03 02:29:05', NULL, NULL, NULL, NULL),
(94, 'Create_2_10', 'admin', 'Create-Admin-General Setting', 2, 10, NULL, 1, '2021-08-03 02:29:05', '2021-08-03 02:29:05', NULL, NULL, NULL, NULL),
(95, 'Edit_2_10', 'admin', 'Edit-Admin-General Setting', 2, 10, NULL, 1, '2021-08-03 02:29:06', '2021-08-03 02:29:06', NULL, NULL, NULL, NULL),
(96, 'Delete_2_10', 'admin', 'Delete-Admin-General Setting', 2, 10, NULL, 1, '2021-08-03 02:29:06', '2021-08-03 02:29:06', NULL, NULL, NULL, NULL),
(97, 'View_2_10_12', 'admin', 'View-Admin-General Setting-Settings', 2, 10, 10, 1, '2021-08-03 02:29:06', '2021-08-03 02:29:06', NULL, NULL, NULL, NULL),
(98, 'Create_2_10_12', 'admin', 'Create-Admin-General Setting-Settings', 2, 10, 10, 1, '2021-08-03 02:29:07', '2021-08-03 02:29:07', NULL, NULL, NULL, NULL),
(99, 'Edit_2_10_12', 'admin', 'Edit-Admin-General Setting-Settings', 2, 10, 10, 1, '2021-08-03 02:29:07', '2021-08-03 02:29:07', NULL, NULL, NULL, NULL),
(100, 'Delete_2_10_12', 'admin', 'Delete-Admin-General Setting-Settings', 2, 10, 10, 1, '2021-08-03 02:29:08', '2021-08-03 02:29:08', NULL, NULL, NULL, NULL),
(101, 'View_2_10_29', 'admin', 'View-Admin-General Setting-Payment Method', 2, 10, 10, 1, '2021-08-03 02:29:10', '2021-08-03 02:29:10', NULL, NULL, NULL, NULL),
(102, 'Create_2_10_29', 'admin', 'Create-Admin-General Setting-Payment Method', 2, 10, 10, 1, '2021-08-03 02:29:11', '2021-08-03 02:29:11', NULL, NULL, NULL, NULL),
(103, 'Edit_2_10_29', 'admin', 'Edit-Admin-General Setting-Payment Method', 2, 10, 10, 1, '2021-08-03 02:29:11', '2021-08-03 02:29:11', NULL, NULL, NULL, NULL),
(104, 'Delete_2_10_29', 'admin', 'Delete-Admin-General Setting-Payment Method', 2, 10, 10, 1, '2021-08-03 02:29:11', '2021-08-03 02:29:11', NULL, NULL, NULL, NULL),
(105, 'View_2_11', 'admin', 'View-Admin-Customers', 2, 11, NULL, 1, '2021-08-03 02:29:12', '2021-08-03 02:29:12', NULL, NULL, NULL, NULL),
(106, 'Create_2_11', 'admin', 'Create-Admin-Customers', 2, 11, NULL, 1, '2021-08-03 02:29:12', '2021-08-03 02:29:12', NULL, NULL, NULL, NULL),
(107, 'Edit_2_11', 'admin', 'Edit-Admin-Customers', 2, 11, NULL, 1, '2021-08-03 02:29:13', '2021-08-03 02:29:13', NULL, NULL, NULL, NULL),
(108, 'Delete_2_11', 'admin', 'Delete-Admin-Customers', 2, 11, NULL, 1, '2021-08-03 02:29:13', '2021-08-03 02:29:13', NULL, NULL, NULL, NULL),
(109, 'View_2_12', 'admin', 'View-Admin-Reports', 2, 12, NULL, 1, '2021-08-03 02:29:14', '2021-08-03 02:29:14', NULL, NULL, NULL, NULL),
(110, 'Create_2_12', 'admin', 'Create-Admin-Reports', 2, 12, NULL, 1, '2021-08-03 02:29:14', '2021-08-03 02:29:14', NULL, NULL, NULL, NULL),
(111, 'Edit_2_12', 'admin', 'Edit-Admin-Reports', 2, 12, NULL, 1, '2021-08-03 02:29:15', '2021-08-03 02:29:15', NULL, NULL, NULL, NULL),
(112, 'Delete_2_12', 'admin', 'Delete-Admin-Reports', 2, 12, NULL, 1, '2021-08-03 02:29:15', '2021-08-03 02:29:15', NULL, NULL, NULL, NULL),
(113, 'View_2_12_16', 'admin', 'View-Admin-Reports-Sales - Customerwise', 2, 12, 12, 1, '2021-08-03 02:29:16', '2021-08-03 02:29:16', NULL, NULL, NULL, NULL),
(114, 'Create_2_12_16', 'admin', 'Create-Admin-Reports-Sales - Customerwise', 2, 12, 12, 1, '2021-08-03 02:29:16', '2021-08-03 02:29:16', NULL, NULL, NULL, NULL),
(115, 'Edit_2_12_16', 'admin', 'Edit-Admin-Reports-Sales - Customerwise', 2, 12, 12, 1, '2021-08-03 02:29:17', '2021-08-03 02:29:17', NULL, NULL, NULL, NULL),
(116, 'Delete_2_12_16', 'admin', 'Delete-Admin-Reports-Sales - Customerwise', 2, 12, 12, 1, '2021-08-03 02:29:17', '2021-08-03 02:29:17', NULL, NULL, NULL, NULL),
(117, 'View_2_12_17', 'admin', 'View-Admin-Reports-Product Liked', 2, 12, 12, 1, '2021-08-03 02:29:18', '2021-08-03 02:29:18', NULL, NULL, NULL, NULL),
(118, 'Create_2_12_17', 'admin', 'Create-Admin-Reports-Product Liked', 2, 12, 12, 1, '2021-08-03 02:29:18', '2021-08-03 02:29:18', NULL, NULL, NULL, NULL),
(119, 'Edit_2_12_17', 'admin', 'Edit-Admin-Reports-Product Liked', 2, 12, 12, 1, '2021-08-03 02:29:19', '2021-08-03 02:29:19', NULL, NULL, NULL, NULL),
(120, 'Delete_2_12_17', 'admin', 'Delete-Admin-Reports-Product Liked', 2, 12, 12, 1, '2021-08-03 02:29:19', '2021-08-03 02:29:19', NULL, NULL, NULL, NULL),
(121, 'View_2_12_18', 'admin', 'View-Admin-Reports-Sales - Datewise', 2, 12, 12, 1, '2021-08-03 02:29:20', '2021-08-03 02:29:20', NULL, NULL, NULL, NULL),
(122, 'Create_2_12_18', 'admin', 'Create-Admin-Reports-Sales - Datewise', 2, 12, 12, 1, '2021-08-03 02:29:20', '2021-08-03 02:29:20', NULL, NULL, NULL, NULL),
(123, 'Edit_2_12_18', 'admin', 'Edit-Admin-Reports-Sales - Datewise', 2, 12, 12, 1, '2021-08-03 02:29:21', '2021-08-03 02:29:21', NULL, NULL, NULL, NULL),
(124, 'Delete_2_12_18', 'admin', 'Delete-Admin-Reports-Sales - Datewise', 2, 12, 12, 1, '2021-08-03 02:29:21', '2021-08-03 02:29:21', NULL, NULL, NULL, NULL),
(125, 'View_2_12_19', 'admin', 'View-Admin-Reports-Sales - Monthwise', 2, 12, 12, 1, '2021-08-03 02:29:21', '2021-08-03 02:29:21', NULL, NULL, NULL, NULL),
(126, 'Create_2_12_19', 'admin', 'Create-Admin-Reports-Sales - Monthwise', 2, 12, 12, 1, '2021-08-03 02:29:22', '2021-08-03 02:29:22', NULL, NULL, NULL, NULL),
(127, 'Edit_2_12_19', 'admin', 'Edit-Admin-Reports-Sales - Monthwise', 2, 12, 12, 1, '2021-08-03 02:29:22', '2021-08-03 02:29:22', NULL, NULL, NULL, NULL),
(128, 'Delete_2_12_19', 'admin', 'Delete-Admin-Reports-Sales - Monthwise', 2, 12, 12, 1, '2021-08-03 02:29:23', '2021-08-03 02:29:23', NULL, NULL, NULL, NULL),
(129, 'View_2_12_20', 'admin', 'View-Admin-Reports-Sales - Yearwise', 2, 12, 12, 1, '2021-08-03 02:29:24', '2021-08-03 02:29:24', NULL, NULL, NULL, NULL),
(130, 'Create_2_12_20', 'admin', 'Create-Admin-Reports-Sales - Yearwise', 2, 12, 12, 1, '2021-08-03 02:29:24', '2021-08-03 02:29:24', NULL, NULL, NULL, NULL),
(131, 'Edit_2_12_20', 'admin', 'Edit-Admin-Reports-Sales - Yearwise', 2, 12, 12, 1, '2021-08-03 02:29:25', '2021-08-03 02:29:25', NULL, NULL, NULL, NULL),
(132, 'Delete_2_12_20', 'admin', 'Delete-Admin-Reports-Sales - Yearwise', 2, 12, 12, 1, '2021-08-03 02:29:25', '2021-08-03 02:29:25', NULL, NULL, NULL, NULL),
(133, 'View_2_12_21', 'admin', 'View-Admin-Reports-Top Selling Products', 2, 12, 12, 1, '2021-08-03 02:29:26', '2021-08-03 02:29:26', NULL, NULL, NULL, NULL),
(134, 'Create_2_12_21', 'admin', 'Create-Admin-Reports-Top Selling Products', 2, 12, 12, 1, '2021-08-03 02:29:26', '2021-08-03 02:29:26', NULL, NULL, NULL, NULL),
(135, 'Edit_2_12_21', 'admin', 'Edit-Admin-Reports-Top Selling Products', 2, 12, 12, 1, '2021-08-03 02:29:27', '2021-08-03 02:29:27', NULL, NULL, NULL, NULL),
(136, 'Delete_2_12_21', 'admin', 'Delete-Admin-Reports-Top Selling Products', 2, 12, 12, 1, '2021-08-03 02:29:27', '2021-08-03 02:29:27', NULL, NULL, NULL, NULL),
(137, 'View_2_12_31', 'admin', 'View-Admin-Reports-Coupon Code Report', 2, 12, 12, 1, '2021-08-03 02:29:28', '2021-08-03 02:29:28', NULL, NULL, NULL, NULL),
(138, 'Create_2_12_31', 'admin', 'Create-Admin-Reports-Coupon Code Report', 2, 12, 12, 1, '2021-08-03 02:29:28', '2021-08-03 02:29:28', NULL, NULL, NULL, NULL),
(139, 'Edit_2_12_31', 'admin', 'Edit-Admin-Reports-Coupon Code Report', 2, 12, 12, 1, '2021-08-03 02:29:28', '2021-08-03 02:29:28', NULL, NULL, NULL, NULL),
(140, 'Delete_2_12_31', 'admin', 'Delete-Admin-Reports-Coupon Code Report', 2, 12, 12, 1, '2021-08-03 02:29:29', '2021-08-03 02:29:29', NULL, NULL, NULL, NULL),
(141, 'View_2_13', 'admin', 'View-Admin-Contact Us', 2, 13, NULL, 1, '2021-08-03 02:29:30', '2021-08-03 02:29:30', NULL, NULL, NULL, NULL),
(142, 'Create_2_13', 'admin', 'Create-Admin-Contact Us', 2, 13, NULL, 1, '2021-08-03 02:29:30', '2021-08-03 02:29:30', NULL, NULL, NULL, NULL),
(143, 'Edit_2_13', 'admin', 'Edit-Admin-Contact Us', 2, 13, NULL, 1, '2021-08-03 02:29:30', '2021-08-03 02:29:30', NULL, NULL, NULL, NULL),
(144, 'Delete_2_13', 'admin', 'Delete-Admin-Contact Us', 2, 13, NULL, 1, '2021-08-03 02:29:31', '2021-08-03 02:29:31', NULL, NULL, NULL, NULL),
(145, 'View_2_14', 'admin', 'View-Admin-Pages', 2, 14, NULL, 1, '2021-08-03 02:29:31', '2021-08-03 02:29:31', NULL, NULL, NULL, NULL),
(146, 'Create_2_14', 'admin', 'Create-Admin-Pages', 2, 14, NULL, 1, '2021-08-03 02:29:32', '2021-08-03 02:29:32', NULL, NULL, NULL, NULL),
(147, 'Edit_2_14', 'admin', 'Edit-Admin-Pages', 2, 14, NULL, 1, '2021-08-03 02:29:32', '2021-08-03 02:29:32', NULL, NULL, NULL, NULL),
(148, 'Delete_2_14', 'admin', 'Delete-Admin-Pages', 2, 14, NULL, 1, '2021-08-03 02:29:33', '2021-08-03 02:29:33', NULL, NULL, NULL, NULL),
(149, 'View_2_14_11', 'admin', 'View-Admin-Pages-Home Slider', 2, 14, 14, 1, '2021-08-03 02:29:33', '2021-08-03 02:29:33', NULL, NULL, NULL, NULL),
(150, 'Create_2_14_11', 'admin', 'Create-Admin-Pages-Home Slider', 2, 14, 14, 1, '2021-08-03 02:29:34', '2021-08-03 02:29:34', NULL, NULL, NULL, NULL),
(151, 'Edit_2_14_11', 'admin', 'Edit-Admin-Pages-Home Slider', 2, 14, 14, 1, '2021-08-03 02:29:34', '2021-08-03 02:29:34', NULL, NULL, NULL, NULL),
(152, 'Delete_2_14_11', 'admin', 'Delete-Admin-Pages-Home Slider', 2, 14, 14, 1, '2021-08-03 02:29:34', '2021-08-03 02:29:34', NULL, NULL, NULL, NULL),
(153, 'View_2_14_13', 'admin', 'View-Admin-Pages-About Us', 2, 14, 14, 1, '2021-08-03 02:29:35', '2021-08-03 02:29:35', NULL, NULL, NULL, NULL),
(154, 'Create_2_14_13', 'admin', 'Create-Admin-Pages-About Us', 2, 14, 14, 1, '2021-08-03 02:29:35', '2021-08-03 02:29:35', NULL, NULL, NULL, NULL),
(155, 'Edit_2_14_13', 'admin', 'Edit-Admin-Pages-About Us', 2, 14, 14, 1, '2021-08-03 02:29:36', '2021-08-03 02:29:36', NULL, NULL, NULL, NULL),
(156, 'Delete_2_14_13', 'admin', 'Delete-Admin-Pages-About Us', 2, 14, 14, 1, '2021-08-03 02:29:36', '2021-08-03 02:29:36', NULL, NULL, NULL, NULL),
(157, 'View_2_14_14', 'admin', 'View-Admin-Pages-Shipping Policy', 2, 14, 14, 1, '2021-08-03 02:29:37', '2021-08-03 02:29:37', NULL, NULL, NULL, NULL),
(158, 'Create_2_14_14', 'admin', 'Create-Admin-Pages-Shipping Policy', 2, 14, 14, 1, '2021-08-03 02:29:37', '2021-08-03 02:29:37', NULL, NULL, NULL, NULL),
(159, 'Edit_2_14_14', 'admin', 'Edit-Admin-Pages-Shipping Policy', 2, 14, 14, 1, '2021-08-03 02:29:38', '2021-08-03 02:29:38', NULL, NULL, NULL, NULL),
(160, 'Delete_2_14_14', 'admin', 'Delete-Admin-Pages-Shipping Policy', 2, 14, 14, 1, '2021-08-03 02:29:38', '2021-08-03 02:29:38', NULL, NULL, NULL, NULL),
(161, 'View_2_14_23', 'admin', 'View-Admin-Pages-Return Policy', 2, 14, 14, 1, '2021-08-03 02:29:39', '2021-08-03 02:29:39', NULL, NULL, NULL, NULL),
(162, 'Create_2_14_23', 'admin', 'Create-Admin-Pages-Return Policy', 2, 14, 14, 1, '2021-08-03 02:29:42', '2021-08-03 02:29:42', NULL, NULL, NULL, NULL),
(163, 'Edit_2_14_23', 'admin', 'Edit-Admin-Pages-Return Policy', 2, 14, 14, 1, '2021-08-03 02:29:42', '2021-08-03 02:29:42', NULL, NULL, NULL, NULL),
(164, 'Delete_2_14_23', 'admin', 'Delete-Admin-Pages-Return Policy', 2, 14, 14, 1, '2021-08-03 02:29:43', '2021-08-03 02:29:43', NULL, NULL, NULL, NULL),
(165, 'View_2_14_24', 'admin', 'View-Admin-Pages-Privacy Policy', 2, 14, 14, 1, '2021-08-03 02:29:43', '2021-08-03 02:29:43', NULL, NULL, NULL, NULL),
(166, 'Create_2_14_24', 'admin', 'Create-Admin-Pages-Privacy Policy', 2, 14, 14, 1, '2021-08-03 02:29:44', '2021-08-03 02:29:44', NULL, NULL, NULL, NULL),
(167, 'Edit_2_14_24', 'admin', 'Edit-Admin-Pages-Privacy Policy', 2, 14, 14, 1, '2021-08-03 02:29:44', '2021-08-03 02:29:44', NULL, NULL, NULL, NULL),
(168, 'Delete_2_14_24', 'admin', 'Delete-Admin-Pages-Privacy Policy', 2, 14, 14, 1, '2021-08-03 02:29:44', '2021-08-03 02:29:44', NULL, NULL, NULL, NULL),
(169, 'View_2_14_28', 'admin', 'View-Admin-Pages-Terms & Condition', 2, 14, 14, 1, '2021-08-03 02:29:45', '2021-08-03 02:29:45', NULL, NULL, NULL, NULL),
(170, 'Create_2_14_28', 'admin', 'Create-Admin-Pages-Terms & Condition', 2, 14, 14, 1, '2021-08-03 02:29:46', '2021-08-03 02:29:46', NULL, NULL, NULL, NULL),
(171, 'Edit_2_14_28', 'admin', 'Edit-Admin-Pages-Terms & Condition', 2, 14, 14, 1, '2021-08-03 02:29:46', '2021-08-03 02:29:46', NULL, NULL, NULL, NULL),
(172, 'Delete_2_14_28', 'admin', 'Delete-Admin-Pages-Terms & Condition', 2, 14, 14, 1, '2021-08-03 02:29:47', '2021-08-03 02:29:47', NULL, NULL, NULL, NULL),
(173, 'View_2_14_32', 'admin', 'View-Admin-Pages-Contact Us', 2, 14, 14, 1, '2021-08-03 02:29:48', '2021-08-03 02:29:48', NULL, NULL, NULL, NULL),
(174, 'Create_2_14_32', 'admin', 'Create-Admin-Pages-Contact Us', 2, 14, 14, 1, '2021-08-03 02:29:48', '2021-08-03 02:29:48', NULL, NULL, NULL, NULL),
(175, 'Edit_2_14_32', 'admin', 'Edit-Admin-Pages-Contact Us', 2, 14, 14, 1, '2021-08-03 02:29:49', '2021-08-03 02:29:49', NULL, NULL, NULL, NULL),
(176, 'Delete_2_14_32', 'admin', 'Delete-Admin-Pages-Contact Us', 2, 14, 14, 1, '2021-08-03 02:29:49', '2021-08-03 02:29:49', NULL, NULL, NULL, NULL),
(177, 'View_2_16', 'admin', 'View-Admin-Monogram', 2, 16, NULL, 1, '2021-08-03 02:29:50', '2021-08-03 02:29:50', NULL, NULL, NULL, NULL),
(178, 'Create_2_16', 'admin', 'Create-Admin-Monogram', 2, 16, NULL, 1, '2021-08-03 02:29:50', '2021-08-03 02:29:50', NULL, NULL, NULL, NULL),
(179, 'Edit_2_16', 'admin', 'Edit-Admin-Monogram', 2, 16, NULL, 1, '2021-08-03 02:29:51', '2021-08-03 02:29:51', NULL, NULL, NULL, NULL),
(180, 'Delete_2_16', 'admin', 'Delete-Admin-Monogram', 2, 16, NULL, 1, '2021-08-03 02:29:51', '2021-08-03 02:29:51', NULL, NULL, NULL, NULL),
(181, 'View_2_16_33', 'admin', 'View-Admin-Monogram-Font Style', 2, 16, 16, 1, '2021-08-03 02:29:51', '2021-08-03 02:29:51', NULL, NULL, NULL, NULL),
(182, 'Create_2_16_33', 'admin', 'Create-Admin-Monogram-Font Style', 2, 16, 16, 1, '2021-08-03 02:29:52', '2021-08-03 02:29:52', NULL, NULL, NULL, NULL),
(183, 'Edit_2_16_33', 'admin', 'Edit-Admin-Monogram-Font Style', 2, 16, 16, 1, '2021-08-03 02:29:52', '2021-08-03 02:29:52', NULL, NULL, NULL, NULL),
(184, 'Delete_2_16_33', 'admin', 'Delete-Admin-Monogram-Font Style', 2, 16, 16, 1, '2021-08-03 02:29:53', '2021-08-03 02:29:53', NULL, NULL, NULL, NULL),
(185, 'View_2_16_34', 'admin', 'View-Admin-Monogram-Letter Count', 2, 16, 16, 1, '2021-08-03 02:29:53', '2021-08-03 02:29:53', NULL, NULL, NULL, NULL),
(186, 'Create_2_16_34', 'admin', 'Create-Admin-Monogram-Letter Count', 2, 16, 16, 1, '2021-08-03 02:29:54', '2021-08-03 02:29:54', NULL, NULL, NULL, NULL),
(187, 'Edit_2_16_34', 'admin', 'Edit-Admin-Monogram-Letter Count', 2, 16, 16, 1, '2021-08-03 02:29:54', '2021-08-03 02:29:54', NULL, NULL, NULL, NULL),
(188, 'Delete_2_16_34', 'admin', 'Delete-Admin-Monogram-Letter Count', 2, 16, 16, 1, '2021-08-03 02:29:55', '2021-08-03 02:29:55', NULL, NULL, NULL, NULL),
(189, 'View_2_16_35', 'admin', 'View-Admin-Monogram-Monogram Color', 2, 16, 16, 1, '2021-08-03 02:29:55', '2021-08-03 02:29:55', NULL, NULL, NULL, NULL),
(190, 'Create_2_16_35', 'admin', 'Create-Admin-Monogram-Monogram Color', 2, 16, 16, 1, '2021-08-03 02:29:56', '2021-08-03 02:29:56', NULL, NULL, NULL, NULL),
(191, 'Edit_2_16_35', 'admin', 'Edit-Admin-Monogram-Monogram Color', 2, 16, 16, 1, '2021-08-03 02:29:56', '2021-08-03 02:29:56', NULL, NULL, NULL, NULL),
(192, 'Delete_2_16_35', 'admin', 'Delete-Admin-Monogram-Monogram Color', 2, 16, 16, 1, '2021-08-03 02:29:57', '2021-08-03 02:29:57', NULL, NULL, NULL, NULL),
(193, 'View_2_16_36', 'admin', 'View-Admin-Monogram-Monogram Placement', 2, 16, 16, 1, '2021-08-03 02:29:57', '2021-08-03 02:29:57', NULL, NULL, NULL, NULL),
(194, 'Create_2_16_36', 'admin', 'Create-Admin-Monogram-Monogram Placement', 2, 16, 16, 1, '2021-08-03 02:29:57', '2021-08-03 02:29:57', NULL, NULL, NULL, NULL),
(195, 'Edit_2_16_36', 'admin', 'Edit-Admin-Monogram-Monogram Placement', 2, 16, 16, 1, '2021-08-03 02:29:58', '2021-08-03 02:29:58', NULL, NULL, NULL, NULL),
(196, 'Delete_2_16_36', 'admin', 'Delete-Admin-Monogram-Monogram Placement', 2, 16, 16, 1, '2021-08-03 02:29:58', '2021-08-03 02:29:58', NULL, NULL, NULL, NULL),
(197, 'View_2_16_37', 'admin', 'View-Admin-Monogram-Monogram Master', 2, 16, 16, 1, '2021-08-03 02:29:59', '2021-08-03 02:29:59', NULL, NULL, NULL, NULL),
(198, 'Create_2_16_37', 'admin', 'Create-Admin-Monogram-Monogram Master', 2, 16, 16, 1, '2021-08-03 02:29:59', '2021-08-03 02:29:59', NULL, NULL, NULL, NULL),
(199, 'Edit_2_16_37', 'admin', 'Edit-Admin-Monogram-Monogram Master', 2, 16, 16, 1, '2021-08-03 02:30:00', '2021-08-03 02:30:00', NULL, NULL, NULL, NULL),
(200, 'Delete_2_16_37', 'admin', 'Delete-Admin-Monogram-Monogram Master', 2, 16, 16, 1, '2021-08-03 02:30:00', '2021-08-03 02:30:00', NULL, NULL, NULL, NULL),
(201, 'View_2_16_38', 'admin', 'View-Admin-Monogram-Monogram Image', 2, 16, 16, 1, '2021-08-03 02:30:00', '2021-08-03 02:30:00', NULL, NULL, NULL, NULL),
(202, 'Create_2_16_38', 'admin', 'Create-Admin-Monogram-Monogram Image', 2, 16, 16, 1, '2021-08-03 02:30:01', '2021-08-03 02:30:01', NULL, NULL, NULL, NULL),
(203, 'Edit_2_16_38', 'admin', 'Edit-Admin-Monogram-Monogram Image', 2, 16, 16, 1, '2021-08-03 02:30:02', '2021-08-03 02:30:02', NULL, NULL, NULL, NULL),
(204, 'Delete_2_16_38', 'admin', 'Delete-Admin-Monogram-Monogram Image', 2, 16, 16, 1, '2021-08-03 02:30:02', '2021-08-03 02:30:02', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'super-admin', 'admin', 1, '2021-02-24 00:23:38', '2021-02-24 00:23:38', NULL, NULL, NULL, NULL),
(2, 'admin', 'admin', 1, '2021-02-24 00:23:38', '2021-02-24 00:23:38', NULL, NULL, NULL, NULL),
(3, 'manager', 'admin', 1, '2021-02-24 00:23:38', '2021-02-24 00:23:38', NULL, NULL, NULL, NULL),
(4, 'user', 'web', 1, '2021-02-24 00:23:38', '2021-02-24 00:23:38', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(5, 2),
(5, 3),
(6, 1),
(6, 2),
(6, 3),
(7, 1),
(7, 2),
(7, 3),
(8, 1),
(8, 2),
(8, 3),
(9, 1),
(9, 2),
(9, 3),
(10, 1),
(10, 2),
(10, 3),
(11, 1),
(11, 2),
(11, 3),
(12, 1),
(12, 2),
(12, 3),
(13, 1),
(13, 2),
(13, 3),
(14, 1),
(14, 2),
(14, 3),
(15, 1),
(15, 2),
(15, 3),
(16, 1),
(16, 2),
(16, 3),
(17, 1),
(17, 2),
(17, 3),
(18, 1),
(18, 2),
(18, 3),
(19, 1),
(19, 2),
(19, 3),
(20, 1),
(20, 2),
(20, 3),
(21, 1),
(21, 2),
(21, 3),
(22, 1),
(22, 2),
(22, 3),
(23, 1),
(23, 2),
(23, 3),
(24, 1),
(24, 2),
(24, 3),
(25, 1),
(25, 2),
(25, 3),
(26, 1),
(26, 2),
(26, 3),
(27, 1),
(27, 2),
(27, 3),
(28, 1),
(28, 2),
(28, 3),
(29, 1),
(29, 2),
(29, 3),
(30, 1),
(30, 2),
(30, 3),
(31, 1),
(31, 2),
(31, 3),
(32, 1),
(32, 2),
(32, 3),
(33, 1),
(33, 2),
(33, 3),
(34, 1),
(34, 2),
(34, 3),
(35, 1),
(35, 2),
(35, 3),
(36, 1),
(36, 2),
(36, 3),
(37, 1),
(37, 2),
(37, 3),
(38, 1),
(38, 2),
(38, 3),
(39, 1),
(39, 2),
(39, 3),
(40, 1),
(40, 2),
(40, 3),
(41, 1),
(41, 2),
(41, 3),
(42, 1),
(42, 2),
(42, 3),
(43, 1),
(43, 2),
(43, 3),
(44, 1),
(44, 2),
(44, 3),
(45, 1),
(45, 2),
(45, 3),
(46, 1),
(46, 2),
(46, 3),
(47, 1),
(47, 2),
(47, 3),
(48, 1),
(48, 2),
(48, 3),
(49, 1),
(49, 2),
(49, 3),
(50, 1),
(50, 2),
(50, 3),
(51, 1),
(51, 2),
(51, 3),
(52, 1),
(52, 2),
(52, 3),
(53, 1),
(53, 2),
(53, 3),
(54, 1),
(54, 2),
(54, 3),
(55, 1),
(55, 2),
(55, 3),
(56, 1),
(56, 2),
(56, 3),
(57, 1),
(57, 2),
(57, 3),
(58, 1),
(58, 2),
(58, 3),
(59, 1),
(59, 2),
(59, 3),
(60, 1),
(60, 2),
(60, 3),
(61, 1),
(61, 2),
(61, 3),
(62, 1),
(62, 2),
(62, 3),
(63, 1),
(63, 2),
(63, 3),
(64, 1),
(64, 2),
(64, 3),
(65, 1),
(65, 2),
(65, 3),
(66, 1),
(66, 2),
(66, 3),
(67, 1),
(67, 2),
(67, 3),
(68, 1),
(68, 2),
(68, 3),
(69, 1),
(69, 2),
(69, 3),
(70, 1),
(70, 2),
(70, 3),
(71, 1),
(71, 2),
(71, 3),
(72, 1),
(72, 2),
(72, 3),
(73, 1),
(73, 2),
(73, 3),
(74, 1),
(74, 2),
(74, 3),
(75, 1),
(75, 2),
(75, 3),
(76, 1),
(76, 2),
(76, 3),
(77, 1),
(77, 2),
(77, 3),
(78, 1),
(78, 2),
(78, 3),
(79, 1),
(79, 2),
(79, 3),
(80, 1),
(80, 2),
(80, 3),
(81, 1),
(81, 2),
(81, 3),
(82, 1),
(82, 2),
(82, 3),
(83, 1),
(83, 2),
(83, 3),
(84, 1),
(84, 2),
(84, 3),
(85, 1),
(85, 2),
(85, 3),
(86, 1),
(86, 2),
(86, 3),
(87, 1),
(87, 2),
(87, 3),
(88, 1),
(88, 2),
(88, 3),
(89, 1),
(89, 2),
(89, 3),
(90, 1),
(90, 2),
(90, 3),
(91, 1),
(91, 2),
(91, 3),
(92, 1),
(92, 2),
(92, 3),
(93, 1),
(93, 2),
(93, 3),
(94, 1),
(94, 2),
(94, 3),
(95, 1),
(95, 2),
(95, 3),
(96, 1),
(96, 2),
(96, 3),
(97, 1),
(97, 2),
(97, 3),
(98, 1),
(98, 2),
(98, 3),
(99, 1),
(99, 2),
(99, 3),
(100, 1),
(100, 2),
(100, 3),
(101, 1),
(101, 2),
(101, 3),
(102, 1),
(102, 2),
(102, 3),
(103, 1),
(103, 2),
(103, 3),
(104, 1),
(104, 2),
(104, 3),
(105, 1),
(105, 2),
(105, 3),
(106, 1),
(106, 2),
(106, 3),
(107, 1),
(107, 2),
(107, 3),
(108, 1),
(108, 2),
(108, 3),
(109, 1),
(109, 2),
(109, 3),
(110, 1),
(110, 2),
(110, 3),
(111, 1),
(111, 2),
(111, 3),
(112, 1),
(112, 2),
(112, 3),
(113, 1),
(113, 2),
(113, 3),
(114, 1),
(114, 2),
(114, 3),
(115, 1),
(115, 2),
(115, 3),
(116, 1),
(116, 2),
(116, 3),
(117, 1),
(117, 2),
(117, 3),
(118, 1),
(118, 2),
(118, 3),
(119, 1),
(119, 2),
(119, 3),
(120, 1),
(120, 2),
(120, 3),
(121, 1),
(121, 2),
(121, 3),
(122, 1),
(122, 2),
(122, 3),
(123, 1),
(123, 2),
(123, 3),
(124, 1),
(124, 2),
(124, 3),
(125, 1),
(125, 2),
(125, 3),
(126, 1),
(126, 2),
(126, 3),
(127, 1),
(127, 2),
(127, 3),
(128, 1),
(128, 2),
(128, 3),
(129, 1),
(129, 2),
(129, 3),
(130, 1),
(130, 2),
(130, 3),
(131, 1),
(131, 2),
(131, 3),
(132, 1),
(132, 2),
(132, 3),
(133, 1),
(133, 2),
(133, 3),
(134, 1),
(134, 2),
(134, 3),
(135, 1),
(135, 2),
(135, 3),
(136, 1),
(136, 2),
(136, 3),
(137, 1),
(137, 2),
(137, 3),
(138, 1),
(138, 2),
(138, 3),
(139, 1),
(139, 2),
(139, 3),
(140, 1),
(140, 2),
(140, 3),
(141, 1),
(141, 2),
(141, 3),
(142, 1),
(142, 2),
(142, 3),
(143, 1),
(143, 2),
(143, 3),
(144, 1),
(144, 2),
(144, 3),
(145, 1),
(145, 2),
(145, 3),
(146, 1),
(146, 2),
(146, 3),
(147, 1),
(147, 2),
(147, 3),
(148, 1),
(148, 2),
(148, 3),
(149, 1),
(149, 2),
(149, 3),
(150, 1),
(150, 2),
(150, 3),
(151, 1),
(151, 2),
(151, 3),
(152, 1),
(152, 2),
(152, 3),
(153, 1),
(153, 2),
(153, 3),
(154, 1),
(154, 2),
(154, 3),
(155, 1),
(155, 2),
(155, 3),
(156, 1),
(156, 2),
(156, 3),
(157, 1),
(157, 2),
(157, 3),
(158, 1),
(158, 2),
(158, 3),
(159, 1),
(159, 2),
(159, 3),
(160, 1),
(160, 2),
(160, 3),
(161, 1),
(161, 2),
(161, 3),
(162, 1),
(162, 2),
(162, 3),
(163, 1),
(163, 2),
(163, 3),
(164, 1),
(164, 2),
(164, 3),
(165, 1),
(165, 2),
(165, 3),
(166, 1),
(166, 2),
(166, 3),
(167, 1),
(167, 2),
(167, 3),
(168, 1),
(168, 2),
(168, 3),
(169, 1),
(169, 2),
(169, 3),
(170, 1),
(170, 2),
(170, 3),
(171, 1),
(171, 2),
(171, 3),
(172, 1),
(172, 2),
(172, 3),
(173, 1),
(173, 2),
(173, 3),
(174, 1),
(174, 2),
(174, 3),
(175, 1),
(175, 2),
(175, 3),
(176, 1),
(176, 2),
(176, 3),
(177, 1),
(177, 2),
(177, 3),
(178, 1),
(178, 2),
(178, 3),
(179, 1),
(179, 2),
(179, 3),
(180, 1),
(180, 2),
(180, 3),
(181, 1),
(181, 2),
(181, 3),
(182, 1),
(182, 2),
(182, 3),
(183, 1),
(183, 2),
(183, 3),
(184, 1),
(184, 2),
(184, 3),
(185, 1),
(185, 2),
(185, 3),
(186, 1),
(186, 2),
(186, 3),
(187, 1),
(187, 2),
(187, 3),
(188, 1),
(188, 2),
(188, 3),
(189, 1),
(189, 2),
(189, 3),
(190, 1),
(190, 2),
(190, 3),
(191, 1),
(191, 2),
(191, 3),
(192, 1),
(192, 2),
(192, 3),
(193, 1),
(193, 2),
(193, 3),
(194, 1),
(194, 2),
(194, 3),
(195, 1),
(195, 2),
(195, 3),
(196, 1),
(196, 2),
(196, 3),
(197, 1),
(197, 2),
(197, 3),
(198, 1),
(198, 2),
(198, 3),
(199, 1),
(199, 2),
(199, 3),
(200, 1),
(200, 2),
(200, 3),
(201, 1),
(201, 2),
(201, 3),
(202, 1),
(202, 2),
(202, 3),
(203, 1),
(203, 2),
(203, 3),
(204, 1),
(204, 2),
(204, 3);

-- --------------------------------------------------------

--
-- Table structure for table `sadmin_template_description`
--

CREATE TABLE `sadmin_template_description` (
  `id` int(10) UNSIGNED NOT NULL,
  `template_id` int(11) NOT NULL DEFAULT '0' COMMENT 'FK = sadmin_template',
  `language_id` int(11) NOT NULL COMMENT 'FK = admin_languages',
  `template_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `template_data` longtext COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `shopping_cart`
--

CREATE TABLE `shopping_cart` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL COMMENT 'FK = users',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shopping_cart`
--

INSERT INTO `shopping_cart` (`id`, `user_id`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(12, 1, 1, '2021-08-06 07:41:31', '2021-08-06 07:41:31', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `shopping_cart_detail`
--

CREATE TABLE `shopping_cart_detail` (
  `id` int(10) UNSIGNED NOT NULL,
  `shopping_cart_id` int(11) DEFAULT NULL COMMENT 'FK = shopping_cart',
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `size_id` int(11) DEFAULT NULL,
  `color_id` int(255) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `is_monogram` tinyint(1) NOT NULL DEFAULT '0',
  `font` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `initials_count` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `left_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `center_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `right_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `text4` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `monogram_color` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `placement` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `monogram_note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shopping_cart_detail`
--

INSERT INTO `shopping_cart_detail` (`id`, `shopping_cart_id`, `user_id`, `product_id`, `size_id`, `color_id`, `quantity`, `note`, `is_monogram`, `font`, `initials_count`, `left_text`, `center_text`, `right_text`, `text4`, `monogram_color`, `placement`, `monogram_note`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(14, 12, 1, 1, 2, NULL, 1, '', 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2021-08-06 07:41:31', '2021-08-06 07:41:31', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `first_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `social_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `login_type` enum('website','google','facebook','guest') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'website',
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `birth_date` date DEFAULT NULL,
  `country` int(11) DEFAULT NULL,
  `password_reset_token` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_picture` longtext COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `last_login` datetime DEFAULT NULL,
  `locale` int(11) DEFAULT NULL COMMENT 'User selected language ID',
  `coupon_mail_sent_date` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `title`, `first_name`, `last_name`, `username`, `social_id`, `login_type`, `email`, `email_verified_at`, `password`, `mobile`, `birth_date`, `country`, `password_reset_token`, `remember_token`, `profile_picture`, `is_active`, `last_login`, `locale`, `coupon_mail_sent_date`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, NULL, 'Anisa', 'Chief', 'uditprajapati9791@gmail.com', NULL, 'guest', 'uditprajapati9791@gmail.com', NULL, '$2y$10$zNiIP4iNrGMB2WLqzLlCy.qPzIeoF8uMlTDsP6PANiXo21s19KiHK', '9924762200', '1991-03-01', 5, '35897', NULL, NULL, 1, '2021-08-06 13:11:31', 1, '2021-08-06 13:04:23', '2021-07-23 08:00:47', '2021-08-06 07:41:31', NULL, NULL, 4, NULL),
(2, NULL, 'udit', 'prajapati', 'udit@gmail.com', NULL, 'website', 'udit@gmail.com', NULL, '$2y$10$se507jL9WvGIdMrb5tyPm.btLQUIMkM3vFsAfEPFpmck8ULoe3y3m', '123456789', NULL, NULL, NULL, NULL, NULL, 1, NULL, 1, NULL, '2021-08-03 06:22:00', '2021-08-03 06:22:00', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_address`
--

CREATE TABLE `user_address` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL COMMENT 'FK = users',
  `address_title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `first_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country_id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `area` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `block` text COLLATE utf8mb4_unicode_ci,
  `street` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `house_number` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `floor` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `appartment` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_detail` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pin_code` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_billing_address` tinyint(1) NOT NULL DEFAULT '0',
  `billing_first_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `billing_last_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `billing_country_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `billing_city_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `billing_city` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `billing_area` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `billing_block` text COLLATE utf8mb4_unicode_ci,
  `billing_street` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `billing_house_number` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `billing_floor` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `billing_appartment` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `billing_phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `billing_address_detail` text COLLATE utf8mb4_unicode_ci,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_address`
--

INSERT INTO `user_address` (`id`, `user_id`, `address_title`, `first_name`, `last_name`, `email`, `country_id`, `city_id`, `city`, `area`, `block`, `street`, `house_number`, `floor`, `appartment`, `address_detail`, `phone`, `pin_code`, `is_billing_address`, `billing_first_name`, `billing_last_name`, `billing_country_id`, `billing_city_id`, `billing_city`, `billing_area`, `billing_block`, `billing_street`, `billing_house_number`, `billing_floor`, `billing_appartment`, `billing_phone`, `billing_address_detail`, `is_default`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, 'home', 'udit', 'prajapati', 'uditprajapati9791@gmail.com', '2', '2', NULL, NULL, '33', '123', '243234', '22', NULL, 'tes addresss', '9924762200', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, '2021-07-29 02:03:57', '2021-07-29 02:03:57', NULL, 1, NULL, NULL),
(2, 1, 'office', 'Anisa', 'Chief', 'uditprajapati9791@gmail.com', '4', NULL, 'parramatta', NULL, 'test', '123', '243234', '22', NULL, 'test 2', '24762200', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 1, '2021-07-29 03:21:58', '2021-07-29 03:21:58', NULL, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL COMMENT 'FK = admin_products',
  `user_id` int(10) UNSIGNED NOT NULL COMMENT 'FK = users',
  `mail_sent_date` datetime DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`);

--
-- Indexes for table `admin_about_us_page`
--
ALTER TABLE `admin_about_us_page`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_about_us_page_description`
--
ALTER TABLE `admin_about_us_page_description`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_alert_settings`
--
ALTER TABLE `admin_alert_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_banner_management`
--
ALTER TABLE `admin_banner_management`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_banner_management_description`
--
ALTER TABLE `admin_banner_management_description`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_brand`
--
ALTER TABLE `admin_brand`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_brand_description`
--
ALTER TABLE `admin_brand_description`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_categories`
--
ALTER TABLE `admin_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_categories_parent_id` (`parent_id`);

--
-- Indexes for table `admin_categories_description`
--
ALTER TABLE `admin_categories_description`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_categories_name` (`categories_name`);

--
-- Indexes for table `admin_city`
--
ALTER TABLE `admin_city`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_city_description`
--
ALTER TABLE `admin_city_description`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_color`
--
ALTER TABLE `admin_color`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_color_description`
--
ALTER TABLE `admin_color_description`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_contact_us`
--
ALTER TABLE `admin_contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_contact_us_page`
--
ALTER TABLE `admin_contact_us_page`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_contact_us_page_description`
--
ALTER TABLE `admin_contact_us_page_description`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_country`
--
ALTER TABLE `admin_country`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_country_description`
--
ALTER TABLE `admin_country_description`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_coupon`
--
ALTER TABLE `admin_coupon`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_coupon_code`
--
ALTER TABLE `admin_coupon_code`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_courier_company`
--
ALTER TABLE `admin_courier_company`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_currencies`
--
ALTER TABLE `admin_currencies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_home_category`
--
ALTER TABLE `admin_home_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_home_latest_collection`
--
ALTER TABLE `admin_home_latest_collection`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_languages`
--
ALTER TABLE `admin_languages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_LANGUAGES_NAME` (`name`);

--
-- Indexes for table `admin_manufacturers`
--
ALTER TABLE `admin_manufacturers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_media`
--
ALTER TABLE `admin_media`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_monogram_color`
--
ALTER TABLE `admin_monogram_color`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_monogram_font_style`
--
ALTER TABLE `admin_monogram_font_style`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_monogram_image`
--
ALTER TABLE `admin_monogram_image`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_monogram_letter_count`
--
ALTER TABLE `admin_monogram_letter_count`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_monogram_master`
--
ALTER TABLE `admin_monogram_master`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_monogram_placement`
--
ALTER TABLE `admin_monogram_placement`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_orders_status`
--
ALTER TABLE `admin_orders_status`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_order_status_history`
--
ALTER TABLE `admin_order_status_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_products`
--
ALTER TABLE `admin_products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_products_attributes`
--
ALTER TABLE `admin_products_attributes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_products_categories`
--
ALTER TABLE `admin_products_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_products_description`
--
ALTER TABLE `admin_products_description`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_products_name` (`products_name`(191));

--
-- Indexes for table `admin_products_images`
--
ALTER TABLE `admin_products_images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_return_policy`
--
ALTER TABLE `admin_return_policy`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_return_policy_description`
--
ALTER TABLE `admin_return_policy_description`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_settings`
--
ALTER TABLE `admin_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_settings_description`
--
ALTER TABLE `admin_settings_description`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_shipping_methods`
--
ALTER TABLE `admin_shipping_methods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_shipping_methods_description`
--
ALTER TABLE `admin_shipping_methods_description`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_shipping_name` (`shipping_name`);

--
-- Indexes for table `admin_shipping_policy`
--
ALTER TABLE `admin_shipping_policy`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_shipping_policy_descriptions`
--
ALTER TABLE `admin_shipping_policy_descriptions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_size`
--
ALTER TABLE `admin_size`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_size_category`
--
ALTER TABLE `admin_size_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_size_description`
--
ALTER TABLE `admin_size_description`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_units`
--
ALTER TABLE `admin_units`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_units_description`
--
ALTER TABLE `admin_units_description`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_unit_name` (`unit_name`);

--
-- Indexes for table `customized_form`
--
ALTER TABLE `customized_form`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `filter`
--
ALTER TABLE `filter`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu_level_1`
--
ALTER TABLE `menu_level_1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu_level_2`
--
ALTER TABLE `menu_level_2`
  ADD PRIMARY KEY (`id`),
  ADD KEY `menu_level_2_menu_level_1_id_foreign` (`menu_level_1_id`);

--
-- Indexes for table `menu_level_3`
--
ALTER TABLE `menu_level_3`
  ADD PRIMARY KEY (`id`),
  ADD KEY `menu_level_3_menu_level_2_id_foreign` (`menu_level_2_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders_detail`
--
ALTER TABLE `orders_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `payment_method`
--
ALTER TABLE `payment_method`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment_method_description`
--
ALTER TABLE `payment_method_description`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sadmin_template_description`
--
ALTER TABLE `sadmin_template_description`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_template_name` (`template_name`);

--
-- Indexes for table `shopping_cart`
--
ALTER TABLE `shopping_cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `shopping_cart_detail`
--
ALTER TABLE `shopping_cart_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_address`
--
ALTER TABLE `user_address`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `admin_about_us_page`
--
ALTER TABLE `admin_about_us_page`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_about_us_page_description`
--
ALTER TABLE `admin_about_us_page_description`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_alert_settings`
--
ALTER TABLE `admin_alert_settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `admin_banner_management`
--
ALTER TABLE `admin_banner_management`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `admin_banner_management_description`
--
ALTER TABLE `admin_banner_management_description`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `admin_brand`
--
ALTER TABLE `admin_brand`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `admin_brand_description`
--
ALTER TABLE `admin_brand_description`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `admin_categories`
--
ALTER TABLE `admin_categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `admin_categories_description`
--
ALTER TABLE `admin_categories_description`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `admin_city`
--
ALTER TABLE `admin_city`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `admin_city_description`
--
ALTER TABLE `admin_city_description`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `admin_color`
--
ALTER TABLE `admin_color`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `admin_color_description`
--
ALTER TABLE `admin_color_description`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `admin_contact_us`
--
ALTER TABLE `admin_contact_us`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_contact_us_page`
--
ALTER TABLE `admin_contact_us_page`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `admin_contact_us_page_description`
--
ALTER TABLE `admin_contact_us_page_description`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `admin_country`
--
ALTER TABLE `admin_country`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `admin_country_description`
--
ALTER TABLE `admin_country_description`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `admin_coupon`
--
ALTER TABLE `admin_coupon`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `admin_coupon_code`
--
ALTER TABLE `admin_coupon_code`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `admin_courier_company`
--
ALTER TABLE `admin_courier_company`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_currencies`
--
ALTER TABLE `admin_currencies`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_home_category`
--
ALTER TABLE `admin_home_category`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `admin_home_latest_collection`
--
ALTER TABLE `admin_home_latest_collection`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admin_languages`
--
ALTER TABLE `admin_languages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_manufacturers`
--
ALTER TABLE `admin_manufacturers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admin_media`
--
ALTER TABLE `admin_media`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `admin_monogram_color`
--
ALTER TABLE `admin_monogram_color`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `admin_monogram_font_style`
--
ALTER TABLE `admin_monogram_font_style`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `admin_monogram_image`
--
ALTER TABLE `admin_monogram_image`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `admin_monogram_letter_count`
--
ALTER TABLE `admin_monogram_letter_count`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `admin_monogram_master`
--
ALTER TABLE `admin_monogram_master`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=128;

--
-- AUTO_INCREMENT for table `admin_monogram_placement`
--
ALTER TABLE `admin_monogram_placement`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `admin_orders_status`
--
ALTER TABLE `admin_orders_status`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `admin_order_status_history`
--
ALTER TABLE `admin_order_status_history`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_products`
--
ALTER TABLE `admin_products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `admin_products_attributes`
--
ALTER TABLE `admin_products_attributes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `admin_products_categories`
--
ALTER TABLE `admin_products_categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `admin_products_description`
--
ALTER TABLE `admin_products_description`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `admin_products_images`
--
ALTER TABLE `admin_products_images`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT for table `admin_return_policy`
--
ALTER TABLE `admin_return_policy`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_return_policy_description`
--
ALTER TABLE `admin_return_policy_description`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_settings`
--
ALTER TABLE `admin_settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `admin_settings_description`
--
ALTER TABLE `admin_settings_description`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_shipping_methods`
--
ALTER TABLE `admin_shipping_methods`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admin_shipping_methods_description`
--
ALTER TABLE `admin_shipping_methods_description`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admin_shipping_policy`
--
ALTER TABLE `admin_shipping_policy`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `admin_shipping_policy_descriptions`
--
ALTER TABLE `admin_shipping_policy_descriptions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `admin_size`
--
ALTER TABLE `admin_size`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `admin_size_category`
--
ALTER TABLE `admin_size_category`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `admin_size_description`
--
ALTER TABLE `admin_size_description`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `admin_units`
--
ALTER TABLE `admin_units`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `admin_units_description`
--
ALTER TABLE `admin_units_description`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `customized_form`
--
ALTER TABLE `customized_form`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `filter`
--
ALTER TABLE `filter`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menu_level_1`
--
ALTER TABLE `menu_level_1`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `menu_level_2`
--
ALTER TABLE `menu_level_2`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `menu_level_3`
--
ALTER TABLE `menu_level_3`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `orders_detail`
--
ALTER TABLE `orders_detail`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `payment_method`
--
ALTER TABLE `payment_method`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `payment_method_description`
--
ALTER TABLE `payment_method_description`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=205;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sadmin_template_description`
--
ALTER TABLE `sadmin_template_description`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `shopping_cart`
--
ALTER TABLE `shopping_cart`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `shopping_cart_detail`
--
ALTER TABLE `shopping_cart_detail`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_address`
--
ALTER TABLE `user_address`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `menu_level_2`
--
ALTER TABLE `menu_level_2`
  ADD CONSTRAINT `menu_level_2_menu_level_1_id_foreign` FOREIGN KEY (`menu_level_1_id`) REFERENCES `menu_level_1` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `menu_level_3`
--
ALTER TABLE `menu_level_3`
  ADD CONSTRAINT `menu_level_3_menu_level_2_id_foreign` FOREIGN KEY (`menu_level_2_id`) REFERENCES `menu_level_2` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
