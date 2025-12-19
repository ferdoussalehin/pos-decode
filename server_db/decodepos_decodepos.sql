-- phpMyAdmin SQL Dump
-- version 4.9.7
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 29, 2022 at 08:40 AM
-- Server version: 10.3.37-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `decodepos_decodepos`
--

-- --------------------------------------------------------

--
-- Table structure for table `bank_accounts`
--

CREATE TABLE `bank_accounts` (
  `id` int(11) NOT NULL,
  `bank_name` varchar(255) NOT NULL,
  `serial_no` varchar(255) DEFAULT NULL,
  `uuid` varchar(255) DEFAULT NULL,
  `account_no` varchar(255) NOT NULL,
  `account_name` varchar(255) NOT NULL,
  `branch` varchar(255) DEFAULT NULL,
  `router_no` varchar(255) DEFAULT NULL,
  `active` tinyint(4) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bank_accounts`
--

INSERT INTO `bank_accounts` (`id`, `bank_name`, `serial_no`, `uuid`, `account_no`, `account_name`, `branch`, `router_no`, `active`, `created_at`, `updated_at`) VALUES
(1, 'Hand Cash', 'B-0001', NULL, '223344', 'Test', 'Test', '2233', 1, '2022-12-27 05:51:31', '2022-12-27 05:51:31'),
(2, 'City Bank', NULL, NULL, '12314', 'test234', 'test', NULL, 1, '2022-12-27 06:49:30', '2022-12-27 06:49:30'),
(1, 'Hand Cash', 'B-0001', NULL, '223344', 'Test', 'Test', '2233', 1, '2022-12-27 05:51:31', '2022-12-27 05:51:31'),
(2, 'City Bank', NULL, NULL, '12314', 'test234', 'test', NULL, 1, '2022-12-27 06:49:30', '2022-12-27 06:49:30');

-- --------------------------------------------------------

--
-- Table structure for table `before_buys`
--

CREATE TABLE `before_buys` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` varchar(255) NOT NULL,
  `product_id` varchar(255) NOT NULL,
  `buying_price` varchar(255) DEFAULT NULL,
  `stock` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `before_buys`
--

INSERT INTO `before_buys` (`id`, `employee_id`, `product_id`, `buying_price`, `stock`, `created_at`, `updated_at`) VALUES
(131, '1', '3', '10000', '16', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `before_sales`
--

CREATE TABLE `before_sales` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` varchar(255) NOT NULL,
  `product_id` varchar(255) NOT NULL,
  `salling_price` varchar(255) DEFAULT NULL,
  `stock` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `before_sales`
--

INSERT INTO `before_sales` (`id`, `employee_id`, `product_id`, `salling_price`, `stock`, `created_at`, `updated_at`) VALUES
(81, '1', '5', '12000', '30', NULL, NULL),
(82, '1', '4', '15000', '51', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `buying_bills`
--

CREATE TABLE `buying_bills` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `buying_id` varchar(255) NOT NULL,
  `product_id` varchar(255) NOT NULL,
  `buying_price` varchar(255) DEFAULT NULL,
  `stock` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `buying_bills`
--

INSERT INTO `buying_bills` (`id`, `buying_id`, `product_id`, `buying_price`, `stock`, `created_at`, `updated_at`) VALUES
(16, '18', '6', '500', '5', NULL, NULL),
(17, '18', '4', '12000', '2', NULL, NULL),
(18, '19', '3', '10000', '2', NULL, NULL),
(19, '19', '4', '12000', '4', NULL, NULL),
(20, '19', '5', '10000', '5', NULL, NULL),
(21, '23', '3', '10000', '10', NULL, NULL),
(22, '23', '5', '10000', '30', NULL, NULL),
(23, '23', '6', '500', '25', NULL, NULL),
(24, '27', '3', '10000', '2', NULL, NULL),
(25, '28', '3', '10000', '2', NULL, NULL),
(26, '30', '8', '15', '1', NULL, NULL),
(27, '30', '3', '10', '1', NULL, NULL),
(28, '31', '8', '15', '1', NULL, NULL),
(29, '31', '3', '10', '10', NULL, NULL),
(30, '32', '8', '15', '1', NULL, NULL),
(31, '32', '3', '10', '1', NULL, NULL),
(32, '33', '8', '10', '1', NULL, NULL),
(33, '34', '3', '10000', '2', NULL, NULL),
(34, '36', '8', '10', '-3', NULL, NULL),
(35, '36', '7', '10', '0', NULL, NULL),
(36, '37', '8', '10', '-1', NULL, NULL),
(37, '37', '7', '10', '2', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `buying_dues`
--

CREATE TABLE `buying_dues` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `total` varchar(255) DEFAULT NULL,
  `paid` varchar(255) DEFAULT NULL,
  `due` varchar(255) DEFAULT NULL,
  `advance` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `buying_dues`
--

INSERT INTO `buying_dues` (`id`, `user_id`, `total`, `paid`, `due`, `advance`, `created_at`, `updated_at`) VALUES
(6, '5', '3950.00', '3000', '950', NULL, '2020-09-03 03:20:06', '2022-12-22 08:54:57'),
(7, '6', '20000', '20000', '0', '100', '2022-12-13 13:23:10', '2022-12-22 04:24:50');

-- --------------------------------------------------------

--
-- Table structure for table `buying_due_histories`
--

CREATE TABLE `buying_due_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `total` varchar(255) DEFAULT NULL,
  `payment_type` varchar(255) DEFAULT NULL,
  `paid` varchar(255) DEFAULT NULL,
  `due` varchar(255) DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `check_no` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `buying_due_histories`
--

INSERT INTO `buying_due_histories` (`id`, `user_id`, `total`, `payment_type`, `paid`, `due`, `bank_name`, `check_no`, `created_at`, `updated_at`) VALUES
(14, '5', '27000', 'Cash', '20000', '7000', NULL, NULL, '2020-09-03 03:20:06', '2020-09-03 03:20:06'),
(15, '5', '27000', 'Cash', '7000', '0', NULL, NULL, '2020-09-03 03:20:38', '2020-09-03 03:20:38'),
(16, '5', '122720', 'Cash', '13000', '109720', NULL, NULL, '2020-09-14 19:55:09', '2020-09-14 19:55:09'),
(17, '5', '111970', 'Cash', '11970', '100000', NULL, NULL, '2022-12-13 13:07:30', '2022-12-13 13:07:30'),
(18, '5', NULL, 'Cash', '20000', NULL, NULL, NULL, '2022-12-13 13:19:31', '2022-12-13 13:19:31'),
(19, '6', '20000', 'Cash', '2000', '18000', NULL, NULL, '2022-12-13 13:23:10', '2022-12-13 13:23:10'),
(20, '6', '20250', 'Cash', '2000', '2250.00', NULL, NULL, '2022-12-13 14:39:33', '2022-12-13 14:39:33'),
(21, '6', '4400.00', 'Cash', '4000', '400', NULL, NULL, '2022-12-13 15:27:17', '2022-12-13 15:27:17'),
(22, '6', '2650.00', 'Cash', '3000', '0', NULL, NULL, '2022-12-14 10:08:40', '2022-12-14 10:08:40'),
(23, '6', '900.00', 'Cash', '1000', '0', NULL, NULL, '2022-12-14 10:17:17', '2022-12-14 10:17:17'),
(24, '6', '20000', 'Cash', '20000', '0', NULL, NULL, '2022-12-22 04:24:50', '2022-12-22 04:24:50'),
(25, '5', '3950.00', 'Cash', '3000', '950', NULL, NULL, '2022-12-22 08:54:57', '2022-12-22 08:54:57');

-- --------------------------------------------------------

--
-- Table structure for table `buying_histories`
--

CREATE TABLE `buying_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `buying_id` varchar(255) NOT NULL,
  `payment_type` varchar(255) NOT NULL,
  `net_payable` varchar(255) NOT NULL,
  `paid` varchar(255) NOT NULL,
  `due` varchar(255) NOT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `check_no` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `buying_histories`
--

INSERT INTO `buying_histories` (`id`, `buying_id`, `payment_type`, `net_payable`, `paid`, `due`, `bank_name`, `check_no`, `created_at`, `updated_at`) VALUES
(16, '18', 'Cash', '27000', '20000', '7000', NULL, NULL, '2020-09-03 03:20:06', NULL),
(17, '19', 'Cash', '122720', '13000', '109720', NULL, NULL, '2020-09-14 19:55:09', NULL),
(18, '23', 'Cash', '2150', '2000', '150', NULL, NULL, '2022-12-13 13:00:41', NULL),
(19, '25', 'Cash', '2150', '2000', '2150', NULL, NULL, '2022-12-13 13:01:57', NULL),
(20, '26', 'Cash', '2250.00', '11970', '100000', NULL, NULL, '2022-12-13 13:07:30', NULL),
(21, '28', 'Cash', '20000', '2000', '18000', NULL, NULL, '2022-12-13 13:23:10', NULL),
(22, '30', 'Cash', '2250.00', '2000', '2250.00', NULL, NULL, '2022-12-13 14:39:33', NULL),
(23, '31', 'Cash', '2150.00', '4000', '400', NULL, NULL, '2022-12-13 15:27:17', NULL),
(24, '32', 'Cash', '2250.00', '3000', '0', NULL, NULL, '2022-12-14 10:08:40', NULL),
(25, '33', 'Cash', '900.00', '1000', '0', NULL, NULL, '2022-12-14 10:17:17', NULL),
(26, '34', 'Cash', '20000', '20000', '0', NULL, NULL, '2022-12-22 04:24:50', NULL),
(27, '37', 'Cash', '3950.00', '3000', '950', NULL, NULL, '2022-12-22 08:54:57', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `buys`
--

CREATE TABLE `buys` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` varchar(255) DEFAULT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `payment_type` varchar(255) DEFAULT NULL,
  `delivery_type` varchar(255) DEFAULT NULL,
  `subtotal` varchar(255) DEFAULT NULL,
  `vat` varchar(255) DEFAULT NULL,
  `grand_total` varchar(255) DEFAULT NULL,
  `discount` varchar(255) DEFAULT NULL,
  `net_payable` varchar(255) DEFAULT NULL,
  `previous_due` varchar(255) DEFAULT NULL,
  `total` varchar(255) DEFAULT NULL,
  `paid` varchar(255) DEFAULT NULL,
  `due` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `buys`
--

INSERT INTO `buys` (`id`, `supplier_id`, `user_id`, `payment_type`, `delivery_type`, `subtotal`, `vat`, `grand_total`, `discount`, `net_payable`, `previous_due`, `total`, `paid`, `due`, `created_at`, `updated_at`) VALUES
(18, '5', '1', 'Cash', '1', '26500', '2', '27030', '28', '27000', '0', '27000', '20000', '7000', '2020-09-03 03:20:06', '2020-09-03 03:20:06'),
(19, '5', '1', 'Cash', '1', '118000', '4', '122720', '0', '122720', '0', '122720', '13000', '109720', '2020-09-14 19:55:09', '2020-09-14 19:55:09'),
(20, NULL, '1', 'Cash', NULL, '2250', NULL, '2250.00', NULL, '2150', NULL, '2150', '2000', '150', '2022-12-13 12:57:09', '2022-12-13 12:57:09'),
(21, NULL, '1', 'Cash', NULL, '2250', NULL, '2250.00', NULL, '2150', NULL, '2150', '2000', '150', '2022-12-13 12:58:22', '2022-12-13 12:58:22'),
(22, NULL, '1', 'Cash', NULL, '2250', NULL, '2250.00', NULL, '2150', NULL, '2150', '2000', '150', '2022-12-13 12:59:56', '2022-12-13 12:59:56'),
(23, NULL, '1', 'Cash', NULL, '2250', NULL, '2250.00', NULL, '2150', NULL, '2150', '2000', '150', '2022-12-13 13:00:41', '2022-12-13 13:00:41'),
(24, NULL, '1', 'Cash', NULL, '2250', NULL, '2250.00', NULL, '2250.00', NULL, '2250.00', NULL, '2250.00', '2022-12-13 13:01:02', '2022-12-13 13:01:02'),
(25, NULL, '1', 'Cash', NULL, '2250', NULL, '2250.00', NULL, '2150', NULL, '2150', '2000', '2150', '2022-12-13 13:01:57', '2022-12-13 13:01:57'),
(26, '5', '1', 'Cash', NULL, '2250', NULL, '2250.00', NULL, '2250.00', '109720', '111970', '11970', '100000', '2022-12-13 13:07:30', '2022-12-13 13:07:30'),
(27, '5', '1', 'Cash', NULL, '20000', '0', '20000', '0', '20000', '0', NULL, '20000', NULL, '2022-12-13 13:19:31', '2022-12-13 13:19:31'),
(28, '6', '1', 'Cash', NULL, '20000', '0', '20000', '0', '20000', '0', '20000', '2000', '18000', '2022-12-13 13:23:10', '2022-12-13 13:23:10'),
(29, '6', '1', 'Cash', NULL, '2250', NULL, '2250.00', NULL, '2250.00', '18000', '20250', '2000', '2250.00', '2022-12-13 14:38:31', '2022-12-13 14:38:31'),
(30, '6', '1', 'Cash', NULL, '2250', NULL, '2250.00', NULL, '2250.00', '18000', '20250', '2000', '2250.00', '2022-12-13 14:39:33', '2022-12-13 14:39:33'),
(31, '6', '1', 'Cash', NULL, '2250', NULL, '2250.00', NULL, '2150.00', '2250.00', '4400.00', '4000', '400', '2022-12-13 15:27:17', '2022-12-13 15:27:17'),
(32, '6', '1', 'Cash', NULL, '2250', NULL, '2250.00', NULL, '2250.00', '400', '2650.00', '3000', '0', '2022-12-14 10:08:40', '2022-12-14 10:08:40'),
(33, '6', '1', 'Cash', NULL, '900', NULL, '900.00', NULL, '900.00', '0', '900.00', '1000', '0', '2022-12-14 10:17:17', '2022-12-14 10:17:17'),
(34, '6', '1', 'Cash', '1', '20000', '0', '20000', '0', '20000', '0', '20000', '20000', '0', '2022-12-22 04:24:50', '2022-12-22 04:24:50'),
(35, '5', '1', 'Cash', NULL, '3950', NULL, '3950.00', NULL, '3950.00', NULL, '3950.00', '3000', '950', '2022-12-22 08:47:30', '2022-12-22 08:47:30'),
(36, '5', '1', 'Cash', NULL, '3950', NULL, '3950.00', NULL, '3950.00', NULL, '3950.00', '3000', '950', '2022-12-22 08:52:15', '2022-12-22 08:52:15'),
(37, '5', '1', 'Cash', NULL, '3950', NULL, '3950.00', NULL, '3950.00', NULL, '3950.00', '3000', '950', '2022-12-22 08:54:57', '2022-12-22 08:54:57');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`, `created_at`, `updated_at`) VALUES
(5, 'Mobile', NULL, NULL),
(6, 'Laptop', NULL, NULL),
(7, 'Dress', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `company_profiles`
--

CREATE TABLE `company_profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `contact` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `company_profiles`
--

INSERT INTO `company_profiles` (`id`, `name`, `image`, `email`, `contact`, `address`, `created_at`, `updated_at`) VALUES
(1, 'Buy & Sale Zone', 'company_logo/CGkNE.png', 'buysale@gmail.com', '01969885577', 'Sector 10, Road 12, Uttara-1230', NULL, '2020-12-30 17:48:18');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(24, '2014_10_12_000000_create_users_table', 1),
(25, '2014_10_12_100000_create_password_resets_table', 1),
(26, '2019_08_19_000000_create_failed_jobs_table', 1),
(27, '2019_12_26_044354_create_user_roles_table', 1),
(30, '2019_12_26_083336_create_categories_table', 2),
(31, '2019_12_26_094738_create_subcategories_table', 2),
(32, '2019_12_28_040517_create_products_table', 3),
(39, '2019_12_28_083326_create_buying_bills_table', 7),
(41, '2019_12_28_113529_create_before_buys_table', 8),
(42, '2019_12_28_082348_create_buying_histories_table', 9),
(49, '2019_12_30_085711_create_before_sales_table', 15),
(50, '2019_12_30_090334_create_saling_bills_table', 16),
(51, '2019_12_30_090542_create_saling_histories_table', 17),
(53, '2019_12_31_151906_create_company_profiles_table', 18),
(60, '2019_12_28_081447_create_buys_table', 22),
(62, '2020_01_20_132538_create_buying_dues_table', 23),
(64, '2020_01_20_132645_create_buying_due_histories_table', 24),
(65, '2020_01_21_152019_create_salling_dues_table', 25),
(66, '2020_01_21_152153_create_salling_due_histories_table', 25),
(67, '2019_12_30_090026_create_sales_table', 26);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `date` timestamp NULL DEFAULT current_timestamp(),
  `sale_id` int(11) DEFAULT NULL,
  `purchase_id` int(11) DEFAULT NULL,
  `reference_no` varchar(50) DEFAULT NULL,
  `paid_by` varchar(255) DEFAULT NULL,
  `cheque_no` varchar(20) DEFAULT NULL,
  `amount` decimal(25,4) NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `note` varchar(1000) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` varchar(255) DEFAULT NULL,
  `subcategory_id` varchar(255) DEFAULT NULL,
  `supplier_id` varchar(255) DEFAULT NULL,
  `employee_id` varchar(255) DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `product_model` varchar(255) DEFAULT NULL,
  `store_place` varchar(255) DEFAULT NULL,
  `buying_price` varchar(255) DEFAULT NULL,
  `selling_price` varchar(255) DEFAULT NULL,
  `buying_date` varchar(255) DEFAULT NULL,
  `expire_date` varchar(255) DEFAULT NULL,
  `product_image` varchar(255) DEFAULT NULL,
  `stock` varchar(255) NOT NULL DEFAULT '0',
  `bar_code` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `subcategory_id`, `supplier_id`, `employee_id`, `product_name`, `product_model`, `store_place`, `buying_price`, `selling_price`, `buying_date`, `expire_date`, `product_image`, `stock`, `bar_code`, `created_at`, `updated_at`) VALUES
(3, '5', NULL, '5', '1', 'Solid Material', 'A603', 'B-4', '10000', '20000', NULL, NULL, 'product_images/k5uRD.jpg', '11', NULL, '2019-12-28 00:03:35', '2019-12-30 00:19:18'),
(4, '6', '3', '5', '1', 'Acer Aspire', 'E6', 'B-6', '12000', '15000', NULL, NULL, 'product_images/Sx40I.jpg', '51', 'wesdfg98465132h', '2019-12-28 01:18:25', '2020-01-20 07:22:53'),
(5, '5', '5', '5', '1', 'HTC One M8 Eye', 'M8 Eye', 'C-9', '10000', '12000', NULL, NULL, 'product_images/ZErvy.jpg', '30', '9874653', '2019-12-28 03:51:34', '2020-01-01 03:46:02'),
(6, '7', '7', '5', '1', 'Full Sleve Shirt', 'B253', 'D1', '500', '800', NULL, NULL, 'product_images/AWgLs.png', '25', '986132', '2020-01-02 04:16:54', NULL),
(7, '5', NULL, NULL, '1', 'Test', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '4', NULL, '2022-12-08 09:37:23', NULL),
(8, '5', NULL, NULL, '1', 'Test33', NULL, NULL, NULL, NULL, NULL, NULL, 'product_images/okLg4.jpg', '1', NULL, '2022-12-09 03:34:26', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

CREATE TABLE `purchases` (
  `id` int(11) NOT NULL,
  `reference_no` varchar(55) DEFAULT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `supplier_id` varchar(55) DEFAULT NULL,
  `warehouse_id` int(11) DEFAULT NULL,
  `note` varchar(1000) DEFAULT NULL,
  `total` decimal(25,4) DEFAULT NULL,
  `order_discount` decimal(25,4) DEFAULT NULL,
  `grand_total` decimal(25,4) DEFAULT NULL,
  `paid` decimal(25,4) NOT NULL DEFAULT 0.0000,
  `status` varchar(55) DEFAULT '',
  `payment_status` varchar(20) DEFAULT 'pending',
  `created_by` int(11) DEFAULT NULL,
  `attachment` varchar(55) DEFAULT NULL,
  `purchase_id` int(11) DEFAULT NULL,
  `created_at` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `purchases`
--

INSERT INTO `purchases` (`id`, `reference_no`, `date`, `supplier_id`, `warehouse_id`, `note`, `total`, `order_discount`, `grand_total`, `paid`, `status`, `payment_status`, `created_by`, `attachment`, `purchase_id`, `created_at`) VALUES
(1, NULL, '2022-12-12 09:58:03', NULL, NULL, NULL, NULL, NULL, NULL, '0.0000', 'received', 'pending', NULL, NULL, NULL, NULL),
(2, NULL, '2022-12-12 10:00:28', NULL, NULL, NULL, NULL, NULL, NULL, '0.0000', 'received', 'pending', NULL, NULL, NULL, NULL),
(3, NULL, '2022-12-12 10:00:57', NULL, NULL, NULL, NULL, NULL, NULL, '0.0000', 'received', 'pending', NULL, NULL, NULL, NULL),
(4, NULL, '2022-12-12 10:02:14', NULL, NULL, NULL, '24.0000', NULL, '24.0000', '0.0000', 'received', 'pending', NULL, NULL, NULL, NULL),
(5, NULL, '2022-12-12 10:25:03', '5', NULL, NULL, '24.0000', NULL, '24.0000', '0.0000', 'received', 'pending', NULL, NULL, NULL, NULL),
(6, NULL, '2022-12-12 10:25:44', NULL, NULL, NULL, '24.0000', NULL, '24.0000', '0.0000', 'received', 'pending', NULL, NULL, NULL, NULL),
(7, NULL, '2022-12-12 10:26:10', NULL, NULL, NULL, '24.0000', NULL, '24.0000', '0.0000', 'received', 'pending', NULL, NULL, NULL, NULL),
(8, NULL, '2022-12-12 10:30:21', '5', NULL, NULL, '24.0000', NULL, '24.0000', '0.0000', 'received', 'pending', NULL, NULL, NULL, NULL),
(9, NULL, '2022-12-12 10:34:40', NULL, NULL, NULL, '48.0000', NULL, '48.0000', '0.0000', 'received', 'pending', NULL, NULL, NULL, NULL),
(10, NULL, '2022-12-12 13:01:17', NULL, NULL, NULL, '40.0000', NULL, '40.0000', '0.0000', 'received', 'pending', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `purchase_items`
--

CREATE TABLE `purchase_items` (
  `id` int(11) NOT NULL,
  `purchase_id` int(11) DEFAULT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `quantity` decimal(15,4) NOT NULL,
  `unit_cost` decimal(15,4) NOT NULL,
  `warehouse_id` int(11) DEFAULT NULL,
  `item_discount` decimal(25,4) DEFAULT NULL,
  `subtotal` decimal(25,4) NOT NULL,
  `date` date DEFAULT NULL,
  `created_at` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `purchase_items`
--

INSERT INTO `purchase_items` (`id`, `purchase_id`, `product_id`, `product_name`, `quantity`, `unit_cost`, `warehouse_id`, `item_discount`, `subtotal`, `date`, `created_at`) VALUES
(1, 4, 8, 'Test33', '2.0000', '12.0000', NULL, NULL, '24.0000', '1970-01-01', NULL),
(2, 5, 8, 'Test33', '2.0000', '12.0000', NULL, NULL, '24.0000', '1970-01-01', NULL),
(3, 6, 8, 'Test33', '2.0000', '12.0000', NULL, NULL, '24.0000', '1970-01-01', NULL),
(4, 7, 8, 'Test33', '2.0000', '12.0000', NULL, NULL, '24.0000', '1970-01-01', NULL),
(5, 8, 8, 'Test33', '2.0000', '12.0000', NULL, NULL, '24.0000', '1970-01-01', NULL),
(6, 9, 8, 'Test33', '2.0000', '12.0000', NULL, NULL, '24.0000', '1970-01-01', NULL),
(7, 9, 7, 'Test', '2.0000', '12.0000', NULL, NULL, '24.0000', '1970-01-01', NULL),
(8, 10, 8, 'Test33', '2.0000', '15.0000', NULL, NULL, '30.0000', '1970-01-01', NULL),
(9, 10, 7, 'Test', '1.0000', '10.0000', NULL, NULL, '10.0000', '1970-01-01', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` varchar(255) DEFAULT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `payment_type` varchar(255) DEFAULT NULL,
  `delivery_type` varchar(255) DEFAULT NULL,
  `subtotal` varchar(255) DEFAULT NULL,
  `vat` varchar(255) DEFAULT NULL,
  `grand_total` varchar(255) DEFAULT NULL,
  `discount` varchar(255) DEFAULT NULL,
  `net_payable` varchar(255) DEFAULT NULL,
  `previous_due` varchar(255) DEFAULT NULL,
  `advance` varchar(255) DEFAULT NULL,
  `total` varchar(255) DEFAULT NULL,
  `paid` varchar(255) DEFAULT NULL,
  `due` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `supplier_id`, `user_id`, `payment_type`, `delivery_type`, `subtotal`, `vat`, `grand_total`, `discount`, `net_payable`, `previous_due`, `advance`, `total`, `paid`, `due`, `created_at`, `updated_at`) VALUES
(4, NULL, '1', 'Cash', NULL, '2700', NULL, '2700.00', NULL, '2700.00', '0', NULL, '0', NULL, '0', '2022-12-22 06:42:19', '2022-12-22 06:42:19'),
(5, '7', '1', 'Cash', NULL, '2700', NULL, '2700.00', NULL, '2700.00', '0', NULL, '0', NULL, '0', '2022-12-22 06:43:59', '2022-12-22 06:43:59'),
(6, '7', '1', 'Cash', NULL, '2700', NULL, '2700.00', NULL, '2700.00', '0', '2500', '0', '2500', '0', '2022-12-22 06:46:35', '2022-12-22 06:46:35'),
(7, '7', '1', 'Cash', NULL, '1800', NULL, '1800.00', NULL, '1800.00', '0', NULL, '1800.00', '1000', '800', '2022-12-22 07:15:19', '2022-12-22 07:15:19');

-- --------------------------------------------------------

--
-- Table structure for table `saling_bills`
--

CREATE TABLE `saling_bills` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `salling_id` varchar(255) NOT NULL,
  `product_id` varchar(255) NOT NULL,
  `salling_price` varchar(255) DEFAULT NULL,
  `stock` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `saling_bills`
--

INSERT INTO `saling_bills` (`id`, `salling_id`, `product_id`, `salling_price`, `stock`, `created_at`, `updated_at`) VALUES
(14, '4', '8', '10', '0', NULL, NULL),
(15, '4', '3', '20', '16', NULL, NULL),
(16, '5', '8', '10', '-1', NULL, NULL),
(17, '5', '3', '20', '15', NULL, NULL),
(18, '6', '8', '10', '-2', NULL, NULL),
(19, '6', '3', '20', '14', NULL, NULL),
(20, '7', '3', '10', '13', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `saling_histories`
--

CREATE TABLE `saling_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `salling_id` varchar(255) NOT NULL,
  `payment_type` varchar(255) NOT NULL,
  `net_payable` varchar(255) NOT NULL,
  `paid` varchar(255) NOT NULL,
  `due` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `saling_histories`
--

INSERT INTO `saling_histories` (`id`, `salling_id`, `payment_type`, `net_payable`, `paid`, `due`, `created_at`, `updated_at`) VALUES
(4, '5', 'Cash', '8100.00', '10000', '800', '2022-12-28 08:05:33', NULL),
(5, '6', 'Cash', '800.00', '800', '1600.00', '2022-12-28 10:28:58', NULL),
(14, '6', 'Cash', '2700.00', '2500', '0', '2022-12-22 06:46:35', NULL),
(15, '7', 'Cash', '1800.00', '1000', '800', '2022-12-22 07:15:19', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `salling_dues`
--

CREATE TABLE `salling_dues` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `total` varchar(255) DEFAULT NULL,
  `paid` varchar(255) DEFAULT NULL,
  `due` varchar(255) DEFAULT NULL,
  `advance` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `salling_dues`
--

INSERT INTO `salling_dues` (`id`, `user_id`, `total`, `paid`, `due`, `advance`, `created_at`, `updated_at`) VALUES
(1, '7', '1600.00', '800', '1600.00', NULL, '2022-12-28 04:23:36', '2022-12-28 10:28:58'),
(8, '7', '1800.00', '1000', '800', NULL, '2022-12-22 06:43:59', '2022-12-22 07:15:19');

-- --------------------------------------------------------

--
-- Table structure for table `salling_due_histories`
--

CREATE TABLE `salling_due_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `total` varchar(255) DEFAULT NULL,
  `payment_type` varchar(255) DEFAULT NULL,
  `paid` varchar(255) DEFAULT NULL,
  `due` varchar(255) DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `check_no` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `salling_due_histories`
--

INSERT INTO `salling_due_histories` (`id`, `user_id`, `total`, `payment_type`, `paid`, `due`, `bank_name`, `check_no`, `created_at`, `updated_at`) VALUES
(11, '7', '0', 'Cash', NULL, '0', NULL, NULL, '2022-12-22 06:43:59', '2022-12-22 06:43:59'),
(12, '7', '0', 'Cash', '2500', '0', NULL, NULL, '2022-12-22 06:46:35', '2022-12-22 06:46:35'),
(13, '7', '1800.00', 'Cash', '1000', '800', NULL, NULL, '2022-12-22 07:15:19', '2022-12-22 07:15:19');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `dollar_rate` decimal(15,4) DEFAULT NULL,
  `air_cost` decimal(15,4) DEFAULT NULL,
  `ship_cost` decimal(15,4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `dollar_rate`, `air_cost`, `ship_cost`) VALUES
(1, '90.0000', '200.0000', '100.0000');

-- --------------------------------------------------------

--
-- Table structure for table `subcategories`
--

CREATE TABLE `subcategories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` varchar(255) NOT NULL,
  `subcategory_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subcategories`
--

INSERT INTO `subcategories` (`id`, `category_id`, `subcategory_name`, `created_at`, `updated_at`) VALUES
(3, '6', 'Acer', NULL, NULL),
(4, '6', 'HP', NULL, NULL),
(5, '5', 'HTC', NULL, NULL),
(6, '5', 'Xiaomi', NULL, NULL),
(7, '7', 'Shirt', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `contact` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `user_role` varchar(255) DEFAULT NULL,
  `is_active` varchar(255) NOT NULL DEFAULT '0',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `contact`, `email_verified_at`, `password`, `user_role`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Decode Lab', 'info@decode-lab.com', '01914862630', NULL, '$2y$10$.oyNaKNxobXUYw6HoZHHlODF1.aXlXz2cUAtgEZetBrfNeoaz3CsK', 'admin', '1', NULL, '2019-12-26 00:29:24', '2019-12-26 00:29:24'),
(5, 'Asjad Hasan Jim', 'asjad@gnail.com', '01969887744', NULL, '$2y$10$k5bPUeqqtS19Nt95F2s9K.a1xGjAwK9ycMwNYwpiiWKyjj3hIxT.i', 'supplier', '0', NULL, '2019-12-27 21:58:25', '2020-12-28 19:46:45'),
(6, 'Dipto', 'dipto@gmail.com', '01727663150', NULL, '$2y$10$isLyoug7wUPpMXa6ncBcZ.UBI1IlROTz9sBl/yaSjEQsfz5TQ1uwK', 'supplier', '1', NULL, NULL, '2022-12-14 01:41:51'),
(7, 'Asif Ahmed', 'asif@gmail.com', '01969558877', NULL, '$2y$10$VLPGPZs2Zd.LSAVylmFNleFYoxcGMhvXb5Xr90t8gaORITlQkxVqy', 'customer', '0', NULL, '2019-12-30 03:13:15', '2020-12-28 19:46:33'),
(30, 'Prodeep Vai', NULL, '01969000000', NULL, '$2y$10$kvvEHzbpOnE21fsddRxnyelsBGSldtxf9X4Rbr8O8O5boxCr1xII.', 'customer', '1', NULL, NULL, '2020-09-03 03:29:11'),
(33, 'Ashadul Mridha', 'office.ashadulmridha@gmail.com', '01613503047', NULL, '$2y$10$yu.lzwn3yEOir5xlH/hTRempFpN3je8qL0PI/wxH/tSzdAUczC08C', 'customer', '0', NULL, '2021-03-16 13:29:41', '2021-03-16 13:29:41'),
(34, 'sh utshob', 'shutshob6@gmail.com', '01623949074', NULL, '$2y$10$jjuji1vqXzAz/zwldYhFZ.S2mAnK6k79VouBdV3qh3bWkP7uRFS0G', 'customer', '1', NULL, '2021-03-16 13:48:09', '2021-06-30 23:00:47'),
(35, 'sohag', 'sohag@gmail.com', '01732329239', NULL, '$2y$10$Rx1OFgbyM5aHlivHFr797uoI0p07JJlZPG/CLE0oHS5LQhavifITm', 'customer', '0', NULL, '2021-10-07 18:30:49', '2021-10-07 18:30:49'),
(37, 'sohag', 'sohag11@gmail.com', '01914862630', NULL, '$2y$10$.oyNaKNxobXUYw6HoZHHlODF1.aXlXz2cUAtgEZetBrfNeoaz3CsK', 'customer', '0', NULL, '2022-02-05 19:50:19', '2022-02-05 19:50:19'),
(39, 'Fer', 'ferdoussalehin', '01746', NULL, NULL, 'supplier', '1', NULL, NULL, NULL),
(40, 'Test', 'testted', '01746', NULL, NULL, 'supplier', '1', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_roles`
--

CREATE TABLE `user_roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_roles`
--

INSERT INTO `user_roles` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'customer', NULL, NULL),
(2, 'supplier', NULL, NULL),
(3, 'employee', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `before_buys`
--
ALTER TABLE `before_buys`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `before_sales`
--
ALTER TABLE `before_sales`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `buying_bills`
--
ALTER TABLE `buying_bills`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `buying_dues`
--
ALTER TABLE `buying_dues`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `buying_due_histories`
--
ALTER TABLE `buying_due_histories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `buying_histories`
--
ALTER TABLE `buying_histories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `buys`
--
ALTER TABLE `buys`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `company_profiles`
--
ALTER TABLE `company_profiles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `purchase_items`
--
ALTER TABLE `purchase_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `purchase_id` (`purchase_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `saling_bills`
--
ALTER TABLE `saling_bills`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `saling_histories`
--
ALTER TABLE `saling_histories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `salling_dues`
--
ALTER TABLE `salling_dues`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `salling_due_histories`
--
ALTER TABLE `salling_due_histories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `email` (`email`,`contact`);

--
-- Indexes for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `before_buys`
--
ALTER TABLE `before_buys`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=132;

--
-- AUTO_INCREMENT for table `before_sales`
--
ALTER TABLE `before_sales`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT for table `buying_bills`
--
ALTER TABLE `buying_bills`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `buying_dues`
--
ALTER TABLE `buying_dues`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `buying_due_histories`
--
ALTER TABLE `buying_due_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `buying_histories`
--
ALTER TABLE `buying_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `buys`
--
ALTER TABLE `buys`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `company_profiles`
--
ALTER TABLE `company_profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `purchases`
--
ALTER TABLE `purchases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `purchase_items`
--
ALTER TABLE `purchase_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `saling_bills`
--
ALTER TABLE `saling_bills`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `saling_histories`
--
ALTER TABLE `saling_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `salling_dues`
--
ALTER TABLE `salling_dues`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `salling_due_histories`
--
ALTER TABLE `salling_due_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `subcategories`
--
ALTER TABLE `subcategories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `user_roles`
--
ALTER TABLE `user_roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
