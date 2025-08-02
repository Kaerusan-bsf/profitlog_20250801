-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- ホスト: localhost
-- 生成日時: 2025 年 8 月 02 日 09:44
-- サーバのバージョン： 10.4.28-MariaDB
-- PHP のバージョン: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- データベース: `profit_log`
--

-- --------------------------------------------------------

--
-- テーブルの構造 `sales_purchase_table`
--

CREATE TABLE `sales_purchase_table` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `feed_type` varchar(50) NOT NULL,
  `feed_purchase_weight` decimal(8,3) NOT NULL,
  `feed_purchase_price` decimal(10,2) NOT NULL,
  `fish_sales_weight` decimal(8,3) DEFAULT NULL,
  `fish_sales_price` decimal(10,2) DEFAULT NULL,
  `number_of_baby_fish_purchased` mediumint(8) UNSIGNED DEFAULT NULL,
  `baby_fish_price` decimal(10,2) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- テーブルのデータのダンプ `sales_purchase_table`
--

INSERT INTO `sales_purchase_table` (`id`, `user_id`, `date`, `feed_type`, `feed_purchase_weight`, `feed_purchase_price`, `fish_sales_weight`, `fish_sales_price`, `number_of_baby_fish_purchased`, `baby_fish_price`, `created_at`, `updated_at`) VALUES
(1, 1, '2025-08-02', 'CommercialFeed', 10.000, 12.00, 0.000, 0.00, 2000, 100.00, '2025-08-02 05:47:07', '2025-08-02 05:47:07'),
(3, 1, '2025-08-16', 'CommercialFeed', 100.000, 60.00, 0.000, 0.00, 0, 0.00, '2025-08-02 06:10:16', '2025-08-02 06:10:16'),
(4, 1, '2025-08-30', 'CommercialFeed', 100.000, 60.00, 0.000, 0.00, 0, 0.00, '2025-08-02 06:11:02', '2025-08-02 06:11:02'),
(5, 1, '2025-09-06', 'BSF', 25.000, 50.00, 0.000, 0.00, 0, 0.00, '2025-08-02 06:12:13', '2025-08-02 06:12:13'),
(6, 1, '2025-09-20', 'CommercialFeed', 100.000, 60.00, 0.000, 0.00, 0, 0.00, '2025-08-02 06:14:56', '2025-08-02 06:14:56'),
(7, 1, '2025-09-20', 'CommercialFeed', 200.000, 120.00, 0.000, 0.00, 0, 0.00, '2025-08-02 06:16:28', '2025-08-02 06:16:28'),
(8, 1, '2025-09-27', '0', 0.000, 0.00, 100.000, 150.00, 0, 0.00, '2025-08-02 06:18:08', '2025-08-02 06:18:49'),
(9, 2, '2025-08-02', 'CommercialFeed', 100.000, 60.00, 0.000, 0.00, 2000, 100.00, '2025-08-02 06:42:28', '2025-08-02 06:42:28'),
(10, 1, '2025-09-30', '0', 0.000, 0.00, 233.000, 350.00, 0, 0.00, '2025-08-02 08:28:00', '2025-08-02 08:28:00');

-- --------------------------------------------------------

--
-- テーブルの構造 `users_table`
--

CREATE TABLE `users_table` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `is_admin` tinyint(1) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- テーブルのデータのダンプ `users_table`
--

INSERT INTO `users_table` (`id`, `username`, `password`, `is_admin`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'testuser01', '111111', 0, '2025-08-02 03:47:17', '2025-08-02 03:47:17', NULL),
(2, 'testuser02', '222222', 0, '2025-08-02 03:48:07', '2025-08-02 03:48:07', NULL),
(3, 'testuser03', '333333', 0, '2025-08-02 03:48:19', '2025-08-02 03:48:19', NULL),
(4, 'testuser04', '444444', 0, '2025-08-02 03:48:29', '2025-08-02 03:48:29', NULL);

--
-- ダンプしたテーブルのインデックス
--

--
-- テーブルのインデックス `sales_purchase_table`
--
ALTER TABLE `sales_purchase_table`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_date` (`user_id`,`date`);

--
-- テーブルのインデックス `users_table`
--
ALTER TABLE `users_table`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- ダンプしたテーブルの AUTO_INCREMENT
--

--
-- テーブルの AUTO_INCREMENT `sales_purchase_table`
--
ALTER TABLE `sales_purchase_table`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- テーブルの AUTO_INCREMENT `users_table`
--
ALTER TABLE `users_table`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
