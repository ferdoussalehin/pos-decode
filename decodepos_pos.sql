-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 07, 2023 at 06:06 AM
-- Server version: 10.1.32-MariaDB
-- PHP Version: 7.4.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `decodepos_pos`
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
  `active` tinyint(4) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_sync` tinyint(2) NOT NULL DEFAULT '0',
  `local_id` int(11) DEFAULT NULL,
  `online_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `bank_accounts`
--

INSERT INTO `bank_accounts` (`id`, `bank_name`, `serial_no`, `uuid`, `account_no`, `account_name`, `branch`, `router_no`, `active`, `created_at`, `updated_at`, `is_sync`, `local_id`, `online_id`) VALUES
(1, 'Hand Cash', 'B-0001', NULL, '223344', 'Test', 'Test', '2233', 1, '2022-12-27 05:51:31', '2022-12-27 05:51:31', 1, NULL, NULL),
(2, 'City Bank', NULL, NULL, '12314', 'test234', 'test', NULL, 1, '2022-12-27 06:49:30', '2022-12-27 06:49:30', 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `before_buys`
--

CREATE TABLE `before_buys` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `product_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `buying_price` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stock` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
  `employee_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `product_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `salling_price` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stock` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
  `buying_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `product_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `buying_price` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `real_unit_cost` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stock` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `buying_bills`
--

INSERT INTO `buying_bills` (`id`, `buying_id`, `product_id`, `buying_price`, `real_unit_cost`, `stock`, `created_at`, `updated_at`) VALUES
(1, '1', '7', '20', '1820.00', '17', NULL, NULL),
(2, '1', '3', '10', '910.00', '7', NULL, NULL),
(3, '2', '3', '10', '1100.00', '16', NULL, NULL),
(4, '3', '4', '10', '920.00', '51', NULL, NULL),
(5, '4', '21', '12', '1090.00', '0', NULL, NULL),
(6, '4', '20', '10', '910.00', '0', NULL, NULL),
(7, '4', '19', '15', '1370.00', '0', NULL, NULL),
(8, '4', '18', '10', '920.00', '0', NULL, NULL),
(9, '5', '22', '12', '1100.00', '0', NULL, NULL),
(10, '5', '21', '15', '1370.00', '1', NULL, NULL),
(11, '5', '20', '10', '920.00', '1', NULL, NULL),
(12, '6', '23', '10', '900.00', '0', NULL, NULL),
(13, '7', '23', '10', '920.00', '10', NULL, NULL),
(14, '8', '23', '10', '920.00', '20', NULL, NULL),
(15, '9', '23', '10', '900.00', '21', NULL, NULL),
(16, '10', '27', '10', '920.00', '10', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `buying_dues`
--

CREATE TABLE `buying_dues` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paid` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `due` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `advance` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `buying_dues`
--

INSERT INTO `buying_dues` (`id`, `user_id`, `total`, `paid`, `due`, `advance`, `created_at`, `updated_at`) VALUES
(1, '5', '18200.00', '18000', '200', NULL, '2023-01-08 10:28:03', '2023-01-08 10:28:03'),
(2, '6', '9200.00', '9000', '200', NULL, '2023-03-07 05:13:39', '2023-03-07 05:32:22');

-- --------------------------------------------------------

--
-- Table structure for table `buying_due_histories`
--

CREATE TABLE `buying_due_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `buying_id` int(11) NOT NULL,
  `total` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paid` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `due` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `check_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `buying_due_histories`
--

INSERT INTO `buying_due_histories` (`id`, `user_id`, `buying_id`, `total`, `payment_type`, `paid`, `due`, `bank_name`, `check_no`, `created_at`, `updated_at`) VALUES
(1, '5', 0, '18200.00', NULL, '18000', '200', NULL, NULL, '2023-01-08 10:28:03', '2023-01-08 10:28:03'),
(2, '6', 8, '920.00', NULL, '920', '0', NULL, NULL, '2023-03-07 05:13:39', '2023-03-07 05:13:39'),
(3, '6', 9, '9000.00', NULL, '9000', '0', NULL, NULL, '2023-03-07 05:25:51', '2023-03-07 05:25:51'),
(4, '6', 10, '9200.00', NULL, '9000', '200', NULL, NULL, '2023-03-07 05:32:22', '2023-03-07 05:32:22');

-- --------------------------------------------------------

--
-- Table structure for table `buying_histories`
--

CREATE TABLE `buying_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `buying_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `net_payable` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `paid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `due` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bank_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `check_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `buying_histories`
--

INSERT INTO `buying_histories` (`id`, `buying_id`, `payment_type`, `net_payable`, `paid`, `due`, `bank_name`, `check_no`, `created_at`, `updated_at`) VALUES
(1, '1', 'Cash', '18200.00', '18000', '200', NULL, NULL, '2023-01-08 10:28:03', NULL),
(2, '2', 'Cash', '11000.00', '11000', '0', NULL, NULL, '2023-02-28 02:30:01', NULL),
(3, '3', 'Cash', '9200.00', '9200', '0', NULL, NULL, '2023-02-28 02:30:44', NULL),
(4, '4', 'Cash', '24900.00', '24900', '0', NULL, NULL, '2023-03-01 13:37:34', NULL),
(5, '5', 'Cash', '33900.00', '33900', '0', NULL, NULL, '2023-03-01 13:45:23', NULL),
(6, '6', 'Cash', '9000.00', '9000', '0', NULL, NULL, '2023-03-07 05:08:43', NULL),
(7, '7', 'Cash', '9200.00', '9200', '0', NULL, NULL, '2023-03-07 05:11:16', NULL),
(8, '8', 'Cash', '920.00', '920', '0', NULL, NULL, '2023-03-07 05:13:39', NULL),
(9, '9', 'Cash', '9000.00', '9000', '0', NULL, NULL, '2023-03-07 05:25:51', NULL),
(10, '10', 'Cash', '9200.00', '9000', '200', NULL, NULL, '2023-03-07 05:32:22', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `buys`
--

CREATE TABLE `buys` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `date` date DEFAULT NULL,
  `supplier_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subtotal` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `grand_total` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `discount` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `net_payable` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `previous_due` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paid` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `due` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `check_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_sync` tinyint(2) DEFAULT '0',
  `local_id` tinyint(2) DEFAULT NULL,
  `online_id` tinyint(2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `buys`
--

INSERT INTO `buys` (`id`, `date`, `supplier_id`, `user_id`, `payment_type`, `delivery_type`, `subtotal`, `vat`, `grand_total`, `discount`, `net_payable`, `previous_due`, `total`, `paid`, `due`, `bank_name`, `check_no`, `created_at`, `updated_at`, `is_sync`, `local_id`, `online_id`) VALUES
(10, '2023-03-07', '6', '1', NULL, NULL, '9200', NULL, '9200.00', NULL, '9200.00', NULL, '9200.00', '9000', '200', NULL, NULL, '2023-03-07 05:32:22', '2023-03-07 05:32:22', 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_sync` tinyint(2) NOT NULL DEFAULT '0',
  `local_id` int(50) DEFAULT NULL,
  `online_id` int(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`, `created_at`, `updated_at`, `is_sync`, `local_id`, `online_id`) VALUES
(5, 'Mobile', NULL, NULL, 1, NULL, NULL),
(6, 'Laptop', NULL, NULL, 1, NULL, NULL),
(7, 'Dress', NULL, NULL, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `company_profiles`
--

CREATE TABLE `company_profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `company_profiles`
--

INSERT INTO `company_profiles` (`id`, `name`, `image`, `email`, `contact`, `address`, `created_at`, `updated_at`) VALUES
(1, 'Decode Lab', 'company_logo/AJA9P.png', 'info@decode-lab.com', '01551817257', '16, Dilkusha', NULL, '2023-02-28 04:19:12');

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` int(11) NOT NULL,
  `date` date NOT NULL,
  `ref_no` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `amount` decimal(15,2) NOT NULL,
  `bank_account_id` int(11) DEFAULT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `note` text COLLATE utf8_unicode_ci,
  `expense_category` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `is_sync` tinyint(2) NOT NULL DEFAULT '0',
  `local_id` int(11) DEFAULT NULL,
  `online_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `date`, `ref_no`, `amount`, `bank_account_id`, `employee_id`, `note`, `expense_category`, `updated_at`, `created_at`, `is_sync`, `local_id`, `online_id`) VALUES
(2, '2023-01-03', '1234', '599.00', 1, 40, 'Employee Salary', 'Employee Salary', '2023-01-03 10:58:06', '2023-01-03 10:58:06', 1, NULL, NULL),
(3, '2023-01-04', '6', '12562025.00', 1, 41, NULL, 'Employee Salary', '2023-01-04 19:04:02', '2023-01-04 19:04:02', 1, NULL, NULL),
(4, '2023-01-04', '6', '12565325.00', 1, 41, NULL, 'Employee Salary', '2023-01-04 19:06:35', '2023-01-04 19:06:35', 1, NULL, NULL),
(5, '2023-01-05', 'e', '1527.00', 1, NULL, NULL, 'Employee Salary', '2023-01-05 19:10:35', '2023-01-05 19:10:35', 1, NULL, NULL);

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
-- Table structure for table `incomes`
--

CREATE TABLE `incomes` (
  `id` int(11) NOT NULL,
  `date` date NOT NULL,
  `ref_no` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `amount` decimal(15,2) NOT NULL,
  `bank_account_id` int(11) DEFAULT NULL,
  `note` text COLLATE utf8_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `is_sync` tinyint(2) NOT NULL DEFAULT '0',
  `local_id` int(11) DEFAULT NULL,
  `online_id` int(11) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `incomes`
--

INSERT INTO `incomes` (`id`, `date`, `ref_no`, `amount`, `bank_account_id`, `note`, `created_at`, `is_sync`, `local_id`, `online_id`, `updated_at`) VALUES
(2, '2023-01-03', '1234', '499.00', 1, 'Income', '2023-01-03 10:59:45', 1, NULL, NULL, '2023-01-03 10:59:45'),
(3, '2023-01-04', '6', '12565325.00', 1, NULL, '2023-01-04 19:07:08', 1, NULL, NULL, '2023-01-04 19:07:08'),
(4, '2023-01-04', '6', '12565325.00', 1, NULL, '2023-01-04 19:09:18', 1, NULL, NULL, '2023-01-04 19:09:18'),
(5, '2023-01-05', '1234', '1000.00', 1, 'Income', '2023-01-05 09:53:57', 1, NULL, NULL, '2023-01-05 09:53:57'),
(6, '2023-01-05', '6', '3054.00', 1, NULL, '2023-01-05 19:11:11', 1, NULL, NULL, '2023-01-05 19:11:11');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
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
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `sale_id` int(11) DEFAULT NULL,
  `purchase_id` int(11) DEFAULT NULL,
  `reference_no` varchar(50) DEFAULT NULL,
  `paid_by` varchar(255) DEFAULT NULL,
  `cheque_no` varchar(20) DEFAULT NULL,
  `amount` decimal(25,4) NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `note` varchar(1000) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `perm_id` bigint(20) NOT NULL,
  `perm_mod` varchar(5) NOT NULL,
  `perm_desc` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`perm_id`, `perm_mod`, `perm_desc`) VALUES
(1, 'USR', 'Product'),
(2, 'USR', 'Buy'),
(3, 'USR', 'Sale');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subcategory_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supplier_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employee_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_model` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `store_place` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `buying_price` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `selling_price` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `buying_date` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expire_date` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stock` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `bar_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_sync` tinyint(2) DEFAULT '0',
  `local_id` tinyint(2) DEFAULT NULL,
  `online_id` tinyint(2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `subcategory_id`, `supplier_id`, `employee_id`, `product_name`, `product_model`, `store_place`, `buying_price`, `selling_price`, `buying_date`, `expire_date`, `product_image`, `stock`, `bar_code`, `created_at`, `updated_at`, `is_sync`, `local_id`, `online_id`) VALUES
(27, '6', NULL, 'Test66', NULL, 'Product 66', 'Test66', 'B55', NULL, '12', NULL, NULL, NULL, '10', NULL, NULL, NULL, 1, NULL, 69);

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

CREATE TABLE `purchases` (
  `id` int(11) NOT NULL,
  `reference_no` varchar(55) DEFAULT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `supplier_id` varchar(55) DEFAULT NULL,
  `warehouse_id` int(11) DEFAULT NULL,
  `note` varchar(1000) DEFAULT NULL,
  `total` decimal(25,4) DEFAULT NULL,
  `order_discount` decimal(25,4) DEFAULT NULL,
  `grand_total` decimal(25,4) DEFAULT NULL,
  `paid` decimal(25,4) NOT NULL DEFAULT '0.0000',
  `status` varchar(55) DEFAULT '',
  `payment_status` varchar(20) DEFAULT 'pending',
  `created_by` int(11) DEFAULT NULL,
  `attachment` varchar(55) DEFAULT NULL,
  `purchase_id` int(11) DEFAULT NULL,
  `created_at` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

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
-- Table structure for table `roles_permissions`
--

CREATE TABLE `roles_permissions` (
  `role_id` bigint(20) NOT NULL,
  `perm_id` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `roles_permissions`
--

INSERT INTO `roles_permissions` (`role_id`, `perm_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(2, 1),
(7, 1),
(7, 3);

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `date` date DEFAULT NULL,
  `reference_no` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supplier_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `return_id` int(11) DEFAULT NULL,
  `payment_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subtotal` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `grand_total` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `discount` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `net_payable` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `previous_due` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `advance` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `given` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `changes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paid` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `due` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `check_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_sync` tinyint(2) DEFAULT '0',
  `local_id` tinyint(2) DEFAULT NULL,
  `online_id` tinyint(2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `date`, `reference_no`, `supplier_id`, `user_id`, `return_id`, `payment_type`, `delivery_type`, `subtotal`, `vat`, `grand_total`, `discount`, `net_payable`, `previous_due`, `advance`, `given`, `changes`, `total`, `paid`, `due`, `bank_name`, `check_no`, `status`, `created_at`, `updated_at`, `is_sync`, `local_id`, `online_id`) VALUES
(1, '2023-07-17', 'SALE/0001', '50', '1', NULL, 'Cash', NULL, '24', NULL, '24.00', NULL, '24.00', '0', NULL, '24', '0', '24.00', '24', '0', NULL, NULL, 'completed', '2023-07-17 05:11:23', '2023-07-17 05:11:23', 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `saling_bills`
--

CREATE TABLE `saling_bills` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `salling_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `product_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `salling_price` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stock` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL,
  `currency_rate` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `saling_bills`
--

INSERT INTO `saling_bills` (`id`, `salling_id`, `product_id`, `salling_price`, `stock`, `created_at`, `updated_at`, `quantity`, `subtotal`, `currency_rate`) VALUES
(1, '1', '27', '12', '12', NULL, NULL, 2, '24.00', '90.00');

-- --------------------------------------------------------

--
-- Table structure for table `saling_histories`
--

CREATE TABLE `saling_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `salling_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `net_payable` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `paid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `due` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `saling_histories`
--

INSERT INTO `saling_histories` (`id`, `salling_id`, `payment_type`, `net_payable`, `paid`, `due`, `created_at`, `updated_at`) VALUES
(1, '1', 'Cash', '24.00', '24', '0', '2023-07-17 05:11:23', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `salling_advance`
--

CREATE TABLE `salling_advance` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `note` text COLLATE utf16_unicode_ci,
  `created_by` int(11) DEFAULT NULL,
  `created_at` varchar(255) COLLATE utf16_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf16 COLLATE=utf16_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `salling_dues`
--

CREATE TABLE `salling_dues` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paid` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `due` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `advance` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `salling_dues`
--

INSERT INTO `salling_dues` (`id`, `user_id`, `total`, `paid`, `due`, `advance`, `created_at`, `updated_at`) VALUES
(1, '50', '24.00', '24', '0', NULL, '2023-07-17 05:11:23', '2023-07-17 05:11:23');

-- --------------------------------------------------------

--
-- Table structure for table `salling_due_histories`
--

CREATE TABLE `salling_due_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sale_id` int(11) DEFAULT NULL,
  `buy_id` int(11) DEFAULT NULL,
  `total` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paid` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `due` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `check_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `salling_due_histories`
--

INSERT INTO `salling_due_histories` (`id`, `user_id`, `sale_id`, `buy_id`, `total`, `payment_type`, `paid`, `due`, `bank_name`, `check_no`, `created_at`, `updated_at`) VALUES
(1, '50', 1, NULL, '24.00', 'Cash', '24', '0', NULL, NULL, '2023-07-17 05:11:23', '2023-07-17 05:11:23');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `currency_rate` decimal(15,4) DEFAULT NULL,
  `air_cost` decimal(15,4) DEFAULT NULL,
  `ship_cost` decimal(15,4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `currency_rate`, `air_cost`, `ship_cost`) VALUES
(1, '90.0000', '20.0000', '10.0000');

-- --------------------------------------------------------

--
-- Table structure for table `subcategories`
--

CREATE TABLE `subcategories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subcategory_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_sync` tinyint(2) NOT NULL DEFAULT '0',
  `local_id` int(50) DEFAULT NULL,
  `online_id` int(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subcategories`
--

INSERT INTO `subcategories` (`id`, `category_id`, `subcategory_name`, `created_at`, `updated_at`, `is_sync`, `local_id`, `online_id`) VALUES
(3, '6', 'Acer', NULL, NULL, 1, NULL, NULL),
(4, '6', 'HP', NULL, NULL, 1, NULL, NULL),
(5, '5', 'HTC', NULL, NULL, 1, NULL, NULL),
(6, '5', 'Xiaomi', NULL, NULL, 1, NULL, NULL),
(7, '7', 'Shirt', NULL, NULL, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `serial_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `transaction_type` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` bigint(20) NOT NULL DEFAULT '0',
  `customer_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_account_id` int(11) DEFAULT NULL,
  `bank_transaction_id` int(11) DEFAULT NULL,
  `delivery_id` int(11) DEFAULT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_sync` tinyint(2) NOT NULL DEFAULT '0',
  `local_id` int(11) DEFAULT NULL,
  `online_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `date`, `serial_no`, `note`, `transaction_type`, `amount`, `customer_id`, `bank_account_id`, `bank_transaction_id`, `delivery_id`, `supplier_id`, `created_at`, `updated_at`, `is_sync`, `local_id`, `online_id`) VALUES
(1, '2022-12-28', 'SALE-1', 'Sales Purpose', 'Cr', 1800, '7', 1, NULL, NULL, NULL, '2022-12-28 04:23:36', '2022-12-28 04:23:36', 1, NULL, NULL),
(2, '2022-12-28', 'BUY-39', 'Buy Purpose', 'Dr', 3100, '5', 1, NULL, NULL, NULL, '2022-12-28 05:27:47', '2022-12-28 05:27:47', 1, NULL, NULL),
(3, '2022-12-28', 'BUY-40', 'Buy Purpose', 'Dr', 4800, '5', 1, NULL, NULL, NULL, '2022-12-28 06:52:01', '2022-12-28 06:52:01', 1, NULL, NULL),
(4, '2022-12-28', 'SALE-3', 'Sales Purpose', 'Cr', 1800, '7', 1, NULL, NULL, NULL, '2022-12-28 07:02:57', '2022-12-28 07:02:57', 1, NULL, NULL),
(5, '2022-12-29', 'SALE-4', 'Sales Purpose', 'Cr', 2700, '7', 1, NULL, NULL, NULL, '2022-12-28 07:07:56', '2022-12-28 07:07:56', 1, NULL, NULL),
(6, '2022-12-28', 'SALE-5', 'Sales Purpose', 'Cr', 10000, '7', 1, NULL, NULL, NULL, '2022-12-28 08:05:33', '2022-12-28 08:05:33', 1, NULL, NULL),
(7, '2022-12-28', 'SALE-6', 'Sales Purpose', 'Cr', 800, '7', 1, NULL, NULL, NULL, '2022-12-28 10:28:58', '2022-12-28 10:28:58', 1, NULL, NULL),
(8, '2022-12-28', '2342', 'Test', 'Cr', 500, NULL, 1, NULL, NULL, NULL, '2022-12-28 14:08:08', '2022-12-28 14:08:08', 1, NULL, NULL),
(9, '2022-12-29', 'BUY-41', 'Buy Purpose', 'Dr', 13000, '5', 1, NULL, NULL, NULL, '2022-12-29 19:04:52', '2022-12-29 19:04:52', 1, NULL, NULL),
(10, '2023-01-04', 'EX-3', 'Expense', 'Dr', 12562025, NULL, 1, NULL, NULL, NULL, '2023-01-04 19:04:02', '2023-01-04 19:04:02', 1, NULL, NULL),
(11, '2023-01-04', 'EX-4', 'Expense', 'Dr', 12565325, NULL, 1, NULL, NULL, NULL, '2023-01-04 19:06:35', '2023-01-04 19:06:35', 1, NULL, NULL),
(12, '2023-01-04', 'IN-3', 'Income', 'Cr', 12565325, NULL, 1, NULL, NULL, NULL, '2023-01-04 19:07:08', '2023-01-04 19:07:08', 1, NULL, NULL),
(13, '2023-01-04', 'IN-4', 'Income', 'Cr', 12565325, NULL, 1, NULL, NULL, NULL, '2023-01-04 19:09:18', '2023-01-04 19:09:18', 1, NULL, NULL),
(14, '2023-01-04', 'SALE-7', 'Sales Purpose', 'Cr', 20, '35', 1, NULL, NULL, NULL, '2023-01-04 19:14:59', '2023-01-04 19:14:59', 1, NULL, NULL),
(15, '2023-01-04', 'BUY-42', 'Buy Purpose', 'Dr', 2522, '5', 1, NULL, NULL, NULL, '2023-01-04 19:15:48', '2023-01-04 19:15:48', 1, NULL, NULL),
(16, '2023-01-04', 'BUY-43', 'Buy Purpose', 'Dr', 25, NULL, 1, NULL, NULL, NULL, '2023-01-04 19:18:12', '2023-01-04 19:18:12', 1, NULL, NULL),
(17, '2023-01-05', 'IN-5', 'Income', 'Cr', 1000, NULL, 1, NULL, NULL, NULL, '2023-01-05 09:53:57', '2023-01-05 09:53:57', 1, NULL, NULL),
(18, '2023-01-05', 'EX-5', 'Expense', 'Dr', 1527, NULL, 1, NULL, NULL, NULL, '2023-01-05 19:10:35', '2023-01-05 19:10:35', 1, NULL, NULL),
(19, '2023-01-05', 'IN-6', 'Income', 'Cr', 3054, NULL, 1, NULL, NULL, NULL, '2023-01-05 19:11:11', '2023-01-05 19:11:11', 1, NULL, NULL),
(20, '2023-01-07', 'SALE-1', 'Sales Purpose', 'Cr', 3200, '7', 1, NULL, NULL, NULL, '2023-01-07 12:20:02', '2023-01-07 12:20:02', 1, NULL, NULL),
(21, '2023-01-07', 'SALE-2', 'Sales Purpose', 'Cr', 3200, '7', 1, NULL, NULL, NULL, '2023-01-07 12:31:55', '2023-01-07 12:31:55', 1, NULL, NULL),
(22, '2023-01-08', 'BUY-1', 'Buy Purpose', 'Dr', 18000, '5', 1, NULL, NULL, NULL, '2023-01-08 10:28:03', '2023-01-08 10:28:03', 1, NULL, NULL),
(23, '2023-01-08', 'SALE-3', 'Sales Purpose', 'Cr', 800, '7', 1, NULL, NULL, NULL, '2023-01-08 10:34:21', '2023-01-08 10:34:21', 1, NULL, NULL),
(24, '2023-02-28', 'BUY-2', 'Buy Purpose', 'Dr', 11000, NULL, 1, NULL, NULL, NULL, '2023-02-28 02:30:01', '2023-02-28 02:30:01', 1, NULL, NULL),
(25, '2023-02-28', 'BUY-3', 'Buy Purpose', 'Dr', 9200, NULL, 1, NULL, NULL, NULL, '2023-02-28 02:30:44', '2023-02-28 02:30:44', 1, NULL, NULL),
(26, '2023-02-28', 'SALE-5', 'Sales Purpose', 'Cr', 1400, '7', 1, NULL, NULL, NULL, '2023-02-28 03:00:02', '2023-02-28 03:00:02', 1, NULL, NULL),
(27, '2023-03-01', 'SALE-6', 'Sales Purpose', 'Cr', 25800, '7', 1, NULL, NULL, NULL, '2023-03-01 07:04:51', '2023-03-01 07:04:51', 1, NULL, NULL),
(28, '2023-03-01', 'BUY-4', 'Buy Purpose', 'Dr', 24900, NULL, 1, NULL, NULL, NULL, '2023-03-01 13:37:34', '2023-03-01 13:37:34', 1, NULL, NULL),
(29, '2023-03-01', 'BUY-5', 'Buy Purpose', 'Dr', 33900, NULL, 1, NULL, NULL, NULL, '2023-03-01 13:45:23', '2023-03-01 13:45:23', 1, NULL, NULL),
(30, '2023-03-01', 'SALE-7', 'Sales Purpose', 'Cr', 54800, '33', 1, NULL, NULL, NULL, '2023-03-01 13:46:54', '2023-03-01 13:46:54', 1, NULL, NULL),
(31, '2023-03-01', 'SALE-8', 'Sales Purpose', 'Cr', 15000, '37', 1, NULL, NULL, NULL, '2023-03-01 13:55:57', '2023-03-01 13:55:57', 1, NULL, NULL),
(32, '2023-03-02', 'SALE-9', 'Sales Purpose', 'Cr', 27000, '7', 1, NULL, NULL, NULL, '2023-03-02 07:01:21', '2023-03-02 07:01:21', 1, NULL, NULL),
(33, '2023-03-02', 'SALE-11', 'Sales Purpose', 'Cr', 6400, '7', 1, NULL, NULL, NULL, '2023-03-02 09:17:16', '2023-03-02 09:17:16', 1, NULL, NULL),
(34, '2023-03-02', 'SALE-12', 'Sales Purpose', 'Cr', 6400, '7', 1, NULL, NULL, NULL, '2023-03-02 09:20:01', '2023-03-02 09:20:01', 1, NULL, NULL),
(35, '2023-02-03', 'RET-13', 'Return Sales', 'Dr', 6400, '7', 1, NULL, NULL, NULL, '2023-03-02 09:37:47', '2023-03-02 09:37:47', 1, NULL, NULL),
(36, '2023-02-03', 'RET-14', 'Return Sales', 'Dr', 1200, '7', 1, NULL, NULL, NULL, '2023-03-02 09:45:56', '2023-03-02 09:45:56', 1, NULL, NULL),
(37, '2023-03-02', 'SALE-15', 'Sales Purpose', 'Cr', 4400, '7', 1, NULL, NULL, NULL, '2023-03-02 10:16:01', '2023-03-02 10:16:01', 1, NULL, NULL),
(38, '2023-03-02', 'SALE-16', 'Sales Purpose', 'Cr', 6000, '33', 1, NULL, NULL, NULL, '2023-03-02 10:20:35', '2023-03-02 10:20:35', 1, NULL, NULL),
(39, '2023-02-03', 'RET-17', 'Return Sales', 'Dr', 1000, '33', 1, NULL, NULL, NULL, '2023-03-02 10:34:26', '2023-03-02 10:34:26', 1, NULL, NULL),
(40, '2023-03-02', 'SALE-18', 'Sales Purpose', 'Cr', 4400, '7', 1, NULL, NULL, NULL, '2023-03-02 10:36:08', '2023-03-02 10:36:08', 1, NULL, NULL),
(41, '2023-02-03', 'RET-19', 'Return Sales', 'Dr', 1200, '7', 1, NULL, NULL, NULL, '2023-03-02 10:37:14', '2023-03-02 10:37:14', 1, NULL, NULL),
(42, '2023-03-03', 'SALE-20', 'Sales Purpose', 'Cr', 2400, '7', 1, NULL, NULL, NULL, '2023-03-03 03:37:25', '2023-03-03 03:37:25', 1, NULL, NULL),
(43, '2023-03-03', 'SALE-21', 'Sales Purpose', 'Cr', 3400, '7', 1, NULL, NULL, NULL, '2023-03-03 04:55:27', '2023-03-03 04:55:27', 1, NULL, NULL),
(44, '2023-03-07', 'BUY-6', 'Buy Purpose', 'Dr', 9000, NULL, 1, NULL, NULL, NULL, '2023-03-07 05:08:43', '2023-03-07 05:08:43', 1, NULL, NULL),
(45, '2023-03-07', 'BUY-7', 'Buy Purpose', 'Dr', 9200, NULL, 1, NULL, NULL, NULL, '2023-03-07 05:11:16', '2023-03-07 05:11:16', 1, NULL, NULL),
(46, '2023-03-07', 'BUY-8', 'Buy Purpose', 'Dr', 920, '6', 1, NULL, NULL, NULL, '2023-03-07 05:13:39', '2023-03-07 05:13:39', 1, NULL, NULL),
(47, '2023-03-07', 'BUY-9', 'Buy Purpose', 'Dr', 9000, '6', 1, NULL, NULL, NULL, '2023-03-07 05:25:51', '2023-03-07 05:25:51', 1, NULL, NULL),
(48, '2023-03-07', 'BUY-10', 'Buy Purpose', 'Dr', 9000, '6', 1, NULL, NULL, NULL, '2023-03-07 05:32:22', '2023-03-07 05:32:22', 1, NULL, NULL),
(49, '2023-03-15', 'SALE-22', 'Sales Purpose', 'Cr', 2000, '7', 1, NULL, NULL, NULL, '2023-03-15 11:21:12', '2023-03-15 11:21:12', 1, NULL, NULL),
(50, '2023-03-15', 'SALE-1', 'Sales Purpose', 'Cr', 2000, '7', 1, NULL, NULL, NULL, '2023-03-15 11:48:17', '2023-03-15 11:48:17', 1, NULL, NULL),
(51, '2023-07-17', 'SALE-1', 'Sales Purpose', 'Cr', 24, '50', 1, NULL, NULL, NULL, '2023-07-17 05:11:23', '2023-07-17 05:11:23', 1, NULL, NULL),
(52, '2023-08-06', '124', 'Test', 'Cr', 1000, NULL, 1, NULL, NULL, NULL, '2023-08-06 05:53:10', '2023-08-06 05:53:10', 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `transaction_log`
--

CREATE TABLE `transaction_log` (
  `id` int(11) NOT NULL,
  `taka` double DEFAULT NULL,
  `t_date` varchar(111) DEFAULT NULL,
  `note` varchar(256) DEFAULT NULL,
  `t_type` varchar(256) DEFAULT NULL,
  `table_name` varchar(245) DEFAULT NULL,
  `table_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL,
  `delete_status` varchar(111) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `transaction_log`
--

INSERT INTO `transaction_log` (`id`, `taka`, `t_date`, `note`, `t_type`, `table_name`, `table_id`, `created_by`, `deleted_by`, `created_at`, `deleted_at`, `delete_status`) VALUES
(1, 1000, '2023-03-14', 'Advance Payment:7', 'Receive', 'salling_dues', 1, 1, NULL, '2023-03-14 16:30:21', NULL, '0'),
(2, 1000, '2023-03-14', 'Advance Payment:7', 'Receive', 'salling_dues', 1, 1, NULL, '2023-03-14 16:31:18', NULL, '0'),
(3, 1000, '2023-03-14', 'Advance Payment:7', 'Receive', 'salling_dues', 1, 1, NULL, '2023-03-14 16:32:45', NULL, '0'),
(4, 1000, '2023-03-14', 'Advance Payment:7', 'Receive', 'salling_dues', 1, 1, NULL, '2023-03-14 16:35:44', NULL, '0'),
(5, 1000, '2023-03-15', 'Advance Payment:7', 'Receive', 'salling_dues', 1, 1, NULL, '2023-03-15 19:11:32', NULL, '0'),
(6, 1000, '2023-03-15', 'Advance Payment:7', 'Receive', 'salling_dues', 1, 1, NULL, '2023-03-15 19:11:32', NULL, '0');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_role` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `category` tinyint(1) DEFAULT NULL,
  `product` tinyint(2) DEFAULT NULL,
  `buy` tinyint(2) DEFAULT NULL,
  `sale` tinyint(2) DEFAULT NULL,
  `customer` tinyint(2) DEFAULT NULL,
  `user` tinyint(2) DEFAULT NULL,
  `account` tinyint(2) DEFAULT NULL,
  `settings` tinyint(2) DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_sync` tinyint(2) NOT NULL DEFAULT '0',
  `local_id` int(11) DEFAULT NULL,
  `online_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `contact`, `address`, `email_verified_at`, `password`, `user_role`, `is_active`, `category`, `product`, `buy`, `sale`, `customer`, `user`, `account`, `settings`, `remember_token`, `created_at`, `updated_at`, `is_sync`, `local_id`, `online_id`) VALUES
(1, 'Decode Lab', 'info@decode-lab.com', '01914862630', NULL, NULL, '$2y$10$.oyNaKNxobXUYw6HoZHHlODF1.aXlXz2cUAtgEZetBrfNeoaz3CsK', 'admin', '1', 1, 1, 1, 1, 1, 1, 1, 1, NULL, '2019-12-26 00:29:24', '2019-12-26 00:29:24', 1, NULL, NULL),
(5, 'Asjad Hasan Jim', 'asjad@gnail.com', '01969887744', NULL, NULL, '$2y$10$k5bPUeqqtS19Nt95F2s9K.a1xGjAwK9ycMwNYwpiiWKyjj3hIxT.i', 'supplier', '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2019-12-27 21:58:25', '2023-03-07 04:51:54', 1, NULL, NULL),
(6, 'Dipto', 'dipto@gmail.com', '01727663150', 'dhaka', NULL, '$2y$10$isLyoug7wUPpMXa6ncBcZ.UBI1IlROTz9sBl/yaSjEQsfz5TQ1uwK', 'supplier', '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-03-06 12:53:56', 1, NULL, NULL),
(7, 'Asif Ahmed', 'asif@gmail.com', '01969558877', NULL, NULL, '$2y$10$VLPGPZs2Zd.LSAVylmFNleFYoxcGMhvXb5Xr90t8gaORITlQkxVqy', 'customer', '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2019-12-30 03:13:15', '2022-12-29 15:08:44', 1, NULL, NULL),
(30, 'Prodeep Vai', NULL, '01969000000', NULL, NULL, '$2y$10$kvvEHzbpOnE21fsddRxnyelsBGSldtxf9X4Rbr8O8O5boxCr1xII.', 'customer', '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-09-03 03:29:11', 1, NULL, NULL),
(33, 'Ashadul Mridha', 'office.ashadulmridha@gmail.com', '01613503047', NULL, NULL, '$2y$10$yu.lzwn3yEOir5xlH/hTRempFpN3je8qL0PI/wxH/tSzdAUczC08C', 'customer', '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-03-16 13:29:41', '2021-03-16 13:29:41', 1, NULL, NULL),
(34, 'sh utshob', 'shutshob6@gmail.com', '01623949074', NULL, NULL, '$2y$10$jjuji1vqXzAz/zwldYhFZ.S2mAnK6k79VouBdV3qh3bWkP7uRFS0G', 'customer', '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-03-16 13:48:09', '2021-06-30 23:00:47', 1, NULL, NULL),
(35, 'sohag2', 'sohag@gmail.com', '01732329239', NULL, NULL, '$2y$10$Rx1OFgbyM5aHlivHFr797uoI0p07JJlZPG/CLE0oHS5LQhavifITm', 'customer', '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-10-07 18:30:49', '2022-12-23 13:06:36', 1, NULL, NULL),
(37, 'sohag', 'sohag11@gmail.com', '01914862630', NULL, NULL, '$2y$10$.oyNaKNxobXUYw6HoZHHlODF1.aXlXz2cUAtgEZetBrfNeoaz3CsK', 'customer', '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-02-05 19:50:19', '2022-12-23 13:06:28', 1, NULL, NULL),
(39, 'Fer', 'ferdoussalehin', '01746', 'dhaka', NULL, NULL, NULL, '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-03-06 12:51:42', 1, NULL, NULL),
(40, 'Test', 'testted', '01746', 'dhaka2', NULL, NULL, NULL, '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-03-06 12:48:25', 1, NULL, NULL),
(41, 'M.A. SAKUR', 'parag.ict53@gmail.com', '+880 1681-285453', NULL, NULL, NULL, 'employee', '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL),
(42, 'Test', 'admintest@admin.com', '01761413', NULL, NULL, NULL, 'Test', '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL),
(43, 'TestStaff', 'admin44@example.com', '01761413403', NULL, NULL, '$2y$10$7EwwoGLlZwxz64JHPNepeuT9KfXV8YFQVhSL9Ybb722zxMTPWs.qy', 'employee', '1', 1, 1, 1, 1, NULL, 0, 0, NULL, NULL, NULL, '2023-03-04 07:43:41', 1, NULL, NULL),
(45, 'Test55', 'admin@example55.com', '01558930842', 'dhaka', NULL, '$2y$10$kDt6NzOGpJhtOAF3A9oadeYsE/M5XhLnMeHE4xyL.jJu/jPehTHV2', NULL, '1', 0, 0, 0, 0, NULL, 1, 1, NULL, NULL, NULL, '2023-03-06 12:50:28', 1, NULL, NULL),
(46, 'test2233', 'admin2233@example.com', '01558930842', 'Test2233ed', NULL, '$2y$10$j87IJk6n8Y9S0WBIdL1/IOiWqt0PCgnQwvn6O0K4JW8EqR7K0DGeW', NULL, '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-03-06 12:49:23', 1, NULL, NULL),
(47, 'Test3', 'admin45@gmail.com', '01914862630', 'Dhaka', NULL, '$2y$10$ubmy2R7RzkraphITI6qRiOp6SzZRpQsn.jwbzdZ0tQwCEp0h42Ffe', NULL, '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-03-06 12:47:26', 1, NULL, NULL),
(48, 'supp', 'test@test', '01746', NULL, NULL, NULL, 'supplier', '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL),
(49, 'SuppRa', 'supp.rana@gmail.com', '01233', 'Test', NULL, NULL, 'supplier', '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL),
(50, 'CusSo', 'cus.soh@gmail.com', '0123', 'Test', NULL, NULL, 'customer', '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_roles`
--

CREATE TABLE `user_roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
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
-- Indexes for table `bank_accounts`
--
ALTER TABLE `bank_accounts`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `incomes`
--
ALTER TABLE `incomes`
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
  ADD KEY `password_resets_email_index` (`email`(191));

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`perm_id`),
  ADD KEY `perm_mod` (`perm_mod`);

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
-- Indexes for table `roles_permissions`
--
ALTER TABLE `roles_permissions`
  ADD PRIMARY KEY (`role_id`,`perm_id`);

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
-- Indexes for table `salling_advance`
--
ALTER TABLE `salling_advance`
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
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaction_log`
--
ALTER TABLE `transaction_log`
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
-- AUTO_INCREMENT for table `bank_accounts`
--
ALTER TABLE `bank_accounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `before_buys`
--
ALTER TABLE `before_buys`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=132;

--
-- AUTO_INCREMENT for table `before_sales`
--
ALTER TABLE `before_sales`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT for table `buying_bills`
--
ALTER TABLE `buying_bills`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `buying_dues`
--
ALTER TABLE `buying_dues`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `buying_due_histories`
--
ALTER TABLE `buying_due_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `buying_histories`
--
ALTER TABLE `buying_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `buys`
--
ALTER TABLE `buys`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `company_profiles`
--
ALTER TABLE `company_profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `incomes`
--
ALTER TABLE `incomes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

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
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `perm_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `saling_bills`
--
ALTER TABLE `saling_bills`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `saling_histories`
--
ALTER TABLE `saling_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `salling_advance`
--
ALTER TABLE `salling_advance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `salling_dues`
--
ALTER TABLE `salling_dues`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `salling_due_histories`
--
ALTER TABLE `salling_due_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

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
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `transaction_log`
--
ALTER TABLE `transaction_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `user_roles`
--
ALTER TABLE `user_roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
