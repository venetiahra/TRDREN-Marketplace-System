-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 26, 2026 at 06:57 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `trdren_market_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `customer_profiles`
--

CREATE TABLE `customer_profiles` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `display_name` varchar(150) DEFAULT '',
  `email` varchar(150) DEFAULT '',
  `phone` varchar(50) DEFAULT '',
  `address` text DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT 'default-avatar.svg',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customer_profiles`
--

INSERT INTO `customer_profiles` (`id`, `customer_id`, `display_name`, `email`, `phone`, `address`, `bio`, `profile_image`, `created_at`, `updated_at`) VALUES
(1, 3, 'Zachariah', 'ferrerbep@students.nu-laspinas.edu.ph', '09100000048', '', '', 'customer_3_1779770348_d2a7266f.jpg', '2026-05-26 04:39:08', '2026-05-26 13:03:21');

-- --------------------------------------------------------

--
-- Table structure for table `customer_wishlist`
--

CREATE TABLE `customer_wishlist` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `order_id` int(11) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `product_id`, `order_id`, `message`, `is_read`, `created_at`) VALUES
(1, 1, 3, NULL, 1, 'Order #1: Your order status has been updated to \"Preparing\".', 1, '2026-05-26 03:57:17'),
(2, 1, 3, NULL, 1, 'Order #1: Your order status has been updated to \"Preparing\".', 1, '2026-05-26 03:57:20'),
(3, 1, 3, NULL, 2, 'Order #2: Your order status has been updated to \"Pending\".', 1, '2026-05-26 13:05:03'),
(4, 1, 3, NULL, 2, 'Order #2: Your order status has been updated to \"Preparing\".', 1, '2026-05-26 13:06:01'),
(5, 1, 3, NULL, 2, 'Order #2: Your order status has been updated to \"Completed\".', 1, '2026-05-26 13:14:06'),
(6, 1, 3, NULL, 2, 'Order #2: Your order status has been updated to \"Cancelled\".', 1, '2026-05-26 13:14:10'),
(7, 1, 3, NULL, 2, 'Order #2: Your order status has been updated to \"Preparing\".', 1, '2026-05-26 13:14:11'),
(8, 1, 3, NULL, 2, 'Order #2: Your order status has been updated to \"Preparing\".', 1, '2026-05-26 13:20:53'),
(9, 1, 3, NULL, 2, 'Order #2: Your order status has been updated to \"Preparing\".', 1, '2026-05-26 13:34:46'),
(10, 1, 3, NULL, 1, 'Order #1: Your order status has been updated to \"Ready for Pickup/Delivery\".', 1, '2026-05-26 13:35:01');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` varchar(50) NOT NULL DEFAULT 'system',
  `title` varchar(180) NOT NULL,
  `message` text NOT NULL,
  `link` varchar(255) DEFAULT '',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `type`, `title`, `message`, `link`, `is_read`, `created_at`) VALUES
(1, 2, 'seller_approval', 'Seller Account Pending', 'Your seller account is pending review.', 'http://localhost/trdren-market/public/index.php?url=dashboard', 1, '2026-05-24 06:54:10'),
(2, 2, 'seller_approval', 'Seller Account Approved', 'Your seller account has been approved. You can now login and start selling products.', 'http://localhost/trdren-market/public/index.php?url=dashboard', 1, '2026-05-24 06:54:12'),
(3, 3, 'order', 'Order placed', 'Your order #1 was placed successfully.', 'http://localhost/trdren-market/public/index.php?url=shop', 1, '2026-05-26 03:50:51'),
(4, 1, 'order', 'New order placed', 'Order #1 was placed by a customer.', 'http://localhost/trdren-market/public/index.php?url=admin/orders', 1, '2026-05-26 03:50:51'),
(5, 2, 'order', 'New product order', 'A customer ordered your product(s). Seller total: ₱427.00', 'http://localhost/trdren-market/public/index.php?url=seller/orders', 0, '2026-05-26 03:50:51'),
(6, 3, 'order', 'Order Update', 'Order #1: Preparing.', 'http://localhost/trdren-market/public/index.php?url=orders', 1, '2026-05-26 03:57:17'),
(7, 2, 'order', 'Order Status Updated by Admin', 'Admin updated Order #1 to \"Preparing\".', 'http://localhost/trdren-market/public/index.php?url=seller/orders', 0, '2026-05-26 03:57:17'),
(8, 3, 'order', 'Order Update', 'Order #1: Preparing.', 'http://localhost/trdren-market/public/index.php?url=orders', 1, '2026-05-26 03:57:20'),
(9, 2, 'order', 'Order Status Updated by Admin', 'Admin updated Order #1 to \"Preparing\".', 'http://localhost/trdren-market/public/index.php?url=seller/orders', 0, '2026-05-26 03:57:20'),
(10, 3, 'order', 'Order placed', 'Your order #2 was placed successfully.', 'http://localhost/trdren-market/public/index.php?url=shop', 0, '2026-05-26 03:59:01'),
(11, 1, 'order', 'New order placed', 'Order #2 was placed by a customer.', 'http://localhost/trdren-market/public/index.php?url=admin/orders', 0, '2026-05-26 03:59:01'),
(12, 2, 'order', 'New product order', 'A customer ordered your product(s). Seller total: ₱19,417.00', 'http://localhost/trdren-market/public/index.php?url=seller/orders', 1, '2026-05-26 03:59:01'),
(13, 1, 'withdrawal', 'New withdrawal request', 'Mamang\'s Merch requested ₱2,500.00.', 'http://localhost/trdren-market/public/index.php?url=admin/withdrawals', 1, '2026-05-26 04:02:31'),
(14, 2, 'withdrawal', 'Withdrawal Approved', 'Your withdrawal request of ₱2,500.00 is now Approved.', 'http://localhost/trdren-market/public/index.php?url=seller/withdrawals', 1, '2026-05-26 04:02:53'),
(15, 2, 'withdrawal', 'Withdrawal Paid', 'Your withdrawal request of ₱2,500.00 is now Paid.', 'http://localhost/trdren-market/public/index.php?url=seller/withdrawals', 0, '2026-05-26 04:21:16'),
(16, 3, 'order', 'Order Update', 'Order #2: Pending.', 'http://localhost/trdren-market/public/index.php?url=orders', 0, '2026-05-26 13:05:03'),
(17, 2, 'order', 'Order Status Updated by Admin', 'Admin updated Order #2 to \"Pending\".', 'http://localhost/trdren-market/public/index.php?url=seller/orders', 0, '2026-05-26 13:05:04'),
(18, 3, 'order', 'Order Update', 'Order #2: Preparing.', 'http://localhost/trdren-market/public/index.php?url=orders', 1, '2026-05-26 13:06:01'),
(19, 2, 'order', 'Order Status Updated by Admin', 'Admin updated Order #2 to \"Preparing\".', 'http://localhost/trdren-market/public/index.php?url=seller/orders', 0, '2026-05-26 13:06:01'),
(20, 3, 'order', 'Order Update', 'Order #2: Completed.', 'http://localhost/trdren-market/public/index.php?url=orders', 0, '2026-05-26 13:14:06'),
(21, 2, 'order', 'Order Status Updated by Admin', 'Admin updated Order #2 to \"Completed\".', 'http://localhost/trdren-market/public/index.php?url=seller/orders', 0, '2026-05-26 13:14:06'),
(22, 3, 'order', 'Order Update', 'Order #2: Cancelled.', 'http://localhost/trdren-market/public/index.php?url=orders', 0, '2026-05-26 13:14:10'),
(23, 2, 'order', 'Order Status Updated by Admin', 'Admin updated Order #2 to \"Cancelled\".', 'http://localhost/trdren-market/public/index.php?url=seller/orders', 0, '2026-05-26 13:14:10'),
(24, 3, 'order', 'Order Update', 'Order #2: Preparing.', 'http://localhost/trdren-market/public/index.php?url=orders', 0, '2026-05-26 13:14:11'),
(25, 2, 'order', 'Order Status Updated by Admin', 'Admin updated Order #2 to \"Preparing\".', 'http://localhost/trdren-market/public/index.php?url=seller/orders', 0, '2026-05-26 13:14:11'),
(26, 3, 'order', 'Order Update', 'Order #2: Preparing.', 'http://localhost/trdren-market/public/index.php?url=orders', 0, '2026-05-26 13:20:53'),
(27, 2, 'order', 'Order Status Updated by Admin', 'Admin updated Order #2 to \"Preparing\".', 'http://localhost/trdren-market/public/index.php?url=seller/orders', 0, '2026-05-26 13:20:53'),
(28, 3, 'order', 'Order Update', 'Order #2: Preparing.', 'http://localhost/trdren-market/public/index.php?url=orders', 0, '2026-05-26 13:34:46'),
(29, 2, 'order', 'Order Status Updated by Admin', 'Admin updated Order #2 to \"Preparing\".', 'http://localhost/trdren-market/public/index.php?url=seller/orders', 0, '2026-05-26 13:34:46'),
(30, 3, 'order', 'Order Update', 'Order #1: Ready for Pickup/Delivery.', 'http://localhost/trdren-market/public/index.php?url=orders', 0, '2026-05-26 13:35:01'),
(31, 2, 'order', 'Order Status Updated by Admin', 'Admin updated Order #1 to \"Ready for Pickup/Delivery\".', 'http://localhost/trdren-market/public/index.php?url=seller/orders', 0, '2026-05-26 13:35:01'),
(32, 1, 'withdrawal', 'New withdrawal request', 'mamangs requested ₱4,500.00.', 'http://localhost/trdren-market/public/index.php?url=admin/withdrawals', 1, '2026-05-26 16:33:52'),
(33, 2, 'withdrawal', 'Withdrawal Approved', 'Your withdrawal request of ₱4,500.00 is now Approved.', 'http://localhost/trdren-market/public/index.php?url=seller/withdrawals', 0, '2026-05-26 16:34:09');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('Order Received','Preparing','Packed','Ready for Pickup/Delivery','Completed','Cancelled') NOT NULL DEFAULT 'Order Received',
  `address` varchar(500) NOT NULL DEFAULT '',
  `payment_method` varchar(20) NOT NULL DEFAULT 'cod',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `status`, `address`, `payment_method`, `created_at`) VALUES
(1, 3, 427.00, 'Ready for Pickup/Delivery', '', 'cod', '2026-05-26 03:50:51'),
(2, 3, 19417.00, 'Preparing', 'Bacoor', 'card', '2026-05-26 03:59:01');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 8, 1, 79.00),
(2, 1, 9, 1, 149.00),
(3, 1, 15, 1, 199.00),
(4, 2, 15, 1, 199.00),
(5, 2, 11, 1, 18990.00),
(6, 2, 8, 1, 79.00),
(7, 2, 9, 1, 149.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `stock` int(11) NOT NULL DEFAULT 0,
  `status` varchar(30) NOT NULL DEFAULT 'Active',
  `image` varchar(255) DEFAULT 'default-product.svg',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `category` varchar(100) DEFAULT 'Uncategorized'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `seller_id`, `name`, `description`, `price`, `stock`, `status`, `image`, `created_at`, `category`) VALUES
(1, 2, 'TRDREN Tote Bag', 'Durable everyday tote bag for school and errands.', 249.00, 10, 'Active', 'product_2_1779688499_37b3b3b5.png', '2026-05-23 05:03:12', 'Bags'),
(2, 2, 'TRDREN Notebook Set', 'Minimal notebook set for organized notes.', 159.00, 10, 'Active', 'product_1_1779686745_73df12c3.png', '2026-05-23 05:03:12', 'Stationery'),
(3, 2, 'TRDREN Desk Organizer', 'Clean desk organizer for study and work setups.', 399.00, 0, 'Out of Stock', 'product_1_1779686785_434903da.png', '2026-05-23 05:03:12', 'Accessories'),
(7, 2, 'TRDREN Sticky Notes Pack', 'Colorful sticky notes pack for reminders, bookmarks, and organizing tasks.', 89.00, 10, 'Active', 'product_1_1779686701_bb8af0bb.png', '2026-05-25 04:19:47', 'Stationery'),
(8, 2, 'TRDREN Keychain Charm', 'Cute and durable keychain charm for bags, keys, and pouches.', 79.00, 8, 'Active', 'product_1_1779686764_5f36517d.png', '2026-05-25 04:19:47', 'Accessories'),
(9, 2, 'TRDREN Phone Stand', 'Portable phone stand for study, work, and hands-free viewing.', 149.00, 8, 'Active', 'product_1_1779686775_6484e461.png', '2026-05-25 04:19:47', 'Accessories'),
(10, 2, 'iPhone 13', 'Apple iPhone 13 with fast performance, quality camera, and sleek design.', 29990.00, 10, 'Active', 'product_2_1779762729_9bcaba1b.png', '2026-05-25 04:19:47', 'Gadgets'),
(11, 2, 'Smart LED TV 43-inch', '43-inch Smart LED TV with clear display, built-in apps, and modern design.', 18990.00, 9, 'Active', 'product_2_1779762881_a9ab7ae1.png', '2026-05-25 04:19:47', 'Gadgets'),
(12, 2, 'TRDREN Oversized T-Shirt', 'Comfy oversized shirt for daily wear.', 299.00, 10, 'Active', 'product_2_1779688688_a3bc7b81.png', '2026-05-25 04:42:32', 'Clothing'),
(14, 2, 'TRDREN Lip Tint', 'Long-lasting lip tint with natural finish.', 129.00, 10, 'Active', 'product_2_1779688709_21cb1db2.png', '2026-05-25 04:42:41', 'Beauty'),
(15, 2, 'TRDREN Face Powder', 'Lightweight powder for smooth skin.', 199.00, 8, 'Active', 'product_2_1779688717_2d3a724f.png', '2026-05-25 04:42:41', 'Beauty'),
(16, 2, 'TRDREN Candle Set', 'Scented candles for relaxing ambiance.', 249.00, 10, 'Active', 'product_2_1779687036_9bb94e69.png', '2026-05-25 04:42:46', 'Home');

-- --------------------------------------------------------

--
-- Table structure for table `product_reviews`
--

CREATE TABLE `product_reviews` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `seller_profiles`
--

CREATE TABLE `seller_profiles` (
  `id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `store_name` varchar(150) DEFAULT '',
  `display_name` varchar(150) DEFAULT '',
  `email` varchar(150) DEFAULT '',
  `phone` varchar(50) DEFAULT '',
  `address` text DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT 'default-avatar.svg',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `seller_profiles`
--

INSERT INTO `seller_profiles` (`id`, `seller_id`, `store_name`, `display_name`, `email`, `phone`, `address`, `bio`, `profile_image`, `created_at`, `updated_at`) VALUES
(1, 2, 'Mamang\'s Assorted Shop', 'Mamangs', 'prsrlphs@gmail.com', '09100000048', '', '', 'seller_2_1779770440_e5a495b5.png', '2026-05-23 17:51:56', '2026-05-26 04:40:40');

-- --------------------------------------------------------

--
-- Table structure for table `seller_withdrawals`
--

CREATE TABLE `seller_withdrawals` (
  `id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `method` varchar(80) NOT NULL DEFAULT 'GCash',
  `account_name` varchar(150) NOT NULL,
  `account_number` varchar(120) NOT NULL,
  `notes` text DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Pending',
  `admin_note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `seller_withdrawals`
--

INSERT INTO `seller_withdrawals` (`id`, `seller_id`, `amount`, `method`, `account_name`, `account_number`, `notes`, `status`, `admin_note`, `created_at`, `updated_at`) VALUES
(1, 2, 2500.00, 'GCash', 'Trixie Maclin', '09272890600', '', 'Paid', '', '2026-05-26 04:02:31', '2026-05-26 04:21:16'),
(2, 2, 4500.00, 'Cash Pickup', 'Trixie Maclin', '09272890600', '', 'Approved', '', '2026-05-26 16:33:52', '2026-05-26 16:34:09');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(190) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','seller','customer') NOT NULL DEFAULT 'customer',
  `profile_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `approval_status` varchar(30) NOT NULL DEFAULT 'approved'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `profile_image`, `created_at`, `approval_status`) VALUES
(1, 'admin', NULL, '$2y$10$FcLAvUPeuv85S.MR1DNTM.li85tiz8TB.rvX2GZMG4suC/gABlXrC', 'admin', 'admin_1_1779814510_c1d0d29f.jpg', '2026-05-23 05:03:12', 'approved'),
(2, 'mamangs', 'prsrlphs@gmail.com', '$2b$12$1ZVx8ARZl1bfaNlJzn2qoOCNny9CEiPnOAmdqgVAIsUsg91Rno19q', 'seller', NULL, '2026-05-23 05:03:12', 'approved'),
(3, 'customer', 'ferrerbep@students.nu-laspinas.edu.ph', '$2y$10$gjhTfWgcW6a8sWAJRXot9ekGSYlp0R7MCIVcZCBVh8V97lwT7AkAK', 'customer', NULL, '2026-05-23 05:03:12', 'approved');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customer_profiles`
--
ALTER TABLE `customer_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customer_id` (`customer_id`);

--
-- Indexes for table `customer_wishlist`
--
ALTER TABLE `customer_wishlist`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_customer_product` (`customer_id`,`product_id`),
  ADD KEY `fk_wishlist_product` (`product_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_messages_product` (`product_id`),
  ADD KEY `fk_messages_order` (`order_id`),
  ADD KEY `idx_messages_sender_receiver` (`sender_id`,`receiver_id`),
  ADD KEY `idx_messages_receiver_read` (`receiver_id`,`is_read`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_notifications_user_read` (`user_id`,`is_read`),
  ADD KEY `idx_notifications_created` (`created_at`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_orders_user` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_items_order` (`order_id`),
  ADD KEY `fk_items_product` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_products_seller` (`seller_id`);

--
-- Indexes for table `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_review_per_order_product` (`customer_id`,`product_id`,`order_id`),
  ADD KEY `fk_review_product` (`product_id`),
  ADD KEY `fk_review_order` (`order_id`);

--
-- Indexes for table `seller_profiles`
--
ALTER TABLE `seller_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `seller_id` (`seller_id`);

--
-- Indexes for table `seller_withdrawals`
--
ALTER TABLE `seller_withdrawals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_withdrawals_seller_status` (`seller_id`,`status`),
  ADD KEY `idx_withdrawals_status_created` (`status`,`created_at`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `unique_users_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customer_profiles`
--
ALTER TABLE `customer_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customer_wishlist`
--
ALTER TABLE `customer_wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `product_reviews`
--
ALTER TABLE `product_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `seller_profiles`
--
ALTER TABLE `seller_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `seller_withdrawals`
--
ALTER TABLE `seller_withdrawals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `customer_profiles`
--
ALTER TABLE `customer_profiles`
  ADD CONSTRAINT `fk_customer_profiles_user` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `customer_wishlist`
--
ALTER TABLE `customer_wishlist`
  ADD CONSTRAINT `fk_wishlist_customer` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_wishlist_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `fk_messages_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_messages_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_messages_receiver` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_messages_sender` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_seller` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD CONSTRAINT `fk_review_customer` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_review_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_review_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `seller_profiles`
--
ALTER TABLE `seller_profiles`
  ADD CONSTRAINT `fk_seller_profiles_user` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `seller_withdrawals`
--
ALTER TABLE `seller_withdrawals`
  ADD CONSTRAINT `fk_seller_withdrawals_seller` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
