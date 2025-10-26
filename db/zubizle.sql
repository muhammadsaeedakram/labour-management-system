-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 23, 2023 at 05:51 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `zubizle`
--

-- --------------------------------------------------------

--
-- Table structure for table `areas`
--

CREATE TABLE `areas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `city_id` varchar(255) NOT NULL,
  `state_id` varchar(255) NOT NULL,
  `country_id` varchar(255) NOT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_keyword` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `meta_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `areas`
--

INSERT INTO `areas` (`id`, `name`, `city_id`, `state_id`, `country_id`, `meta_title`, `meta_keyword`, `meta_description`, `meta_image`, `created_at`, `updated_at`) VALUES
(1, 'Garden town', '1', '1', '5', 'Social Media, Self-image and Self-identity', 'Social Media, Self-image and Self-identity', 'Social Media, Self-image and Self-identity', '550618972.jpg', '2023-05-23 10:08:43', '2023-05-23 10:08:43'),
(2, 'Master City', '1', '1', '5', 'new blog', 'new blog', 'new blog', '1499073961.jpg', '2023-05-23 10:10:03', '2023-05-23 10:10:03');

-- --------------------------------------------------------

--
-- Table structure for table `attributes`
--

CREATE TABLE `attributes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `attribute_label` varchar(255) NOT NULL,
  `attribute_type` varchar(255) NOT NULL,
  `category_id` varchar(255) NOT NULL,
  `add_user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attributes`
--

INSERT INTO `attributes` (`id`, `attribute_label`, `attribute_type`, `category_id`, `add_user_id`, `created_at`, `updated_at`) VALUES
(3, 'Enter Size', 'select', '35', 1, '2023-05-18 08:42:21', '2023-05-18 09:01:01'),
(4, 'Enter Color', 'checkbox', '35', 1, '2023-05-18 09:10:36', '2023-05-18 09:41:05'),
(6, 'Enter number', 'text', '34', 1, '2023-05-18 09:24:55', '2023-05-18 09:24:55');

-- --------------------------------------------------------

--
-- Table structure for table `blogcategories`
--

CREATE TABLE `blogcategories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `status` enum('Published','Deactivate','Trash') NOT NULL,
  `add_user_id` bigint(20) UNSIGNED NOT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_keyword` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `meta_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `category_id` varchar(255) NOT NULL,
  `content` longtext NOT NULL,
  `status` enum('Published','Deactivate') NOT NULL,
  `image` text DEFAULT NULL,
  `add_user_id` bigint(20) UNSIGNED NOT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_keyword` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `meta_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `child_of` varchar(255) DEFAULT NULL,
  `description` varchar(255) NOT NULL,
  `icon` text DEFAULT NULL,
  `image` text DEFAULT NULL,
  `banner_image` text DEFAULT NULL,
  `status` enum('Published','Deactivate','Trash') NOT NULL,
  `add_user_id` bigint(20) UNSIGNED NOT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_keyword` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `meta_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `url`, `type`, `child_of`, `description`, `icon`, `image`, `banner_image`, `status`, `add_user_id`, `meta_title`, `meta_keyword`, `meta_description`, `meta_image`, `created_at`, `updated_at`) VALUES
(34, 'Motors', 'motors', '3', NULL, 'desc', '864025697.jpg', '48648923.jpg', '8176379.jpg', 'Published', 1, NULL, NULL, NULL, NULL, '2023-05-18 02:14:13', '2023-05-18 02:33:58'),
(35, 'Furniture', 'furniture', '3', NULL, 'des', '1372853482.jpg', '327756746.jpg', '339181426.jpg', 'Published', 1, NULL, NULL, NULL, NULL, '2023-05-18 02:14:41', '2023-05-18 02:33:49'),
(36, 'Toyota', 'toyota', '3', '34', 'desc', '1365607748.jpg', '1504666713.jpg', '311790945.jpg', 'Published', 1, NULL, NULL, NULL, NULL, '2023-05-18 02:15:16', '2023-05-18 02:25:34'),
(37, 'Corollla', 'corollla', '3', '34', 'desc', '1968784222.jpg', '63088223.jpg', '1962503975.jpg', 'Published', 1, NULL, NULL, NULL, NULL, '2023-05-18 02:17:13', '2023-05-18 02:33:26'),
(38, 'Bed', 'bed', '3', '35', 'desc', '442186096.jpg', '1018923588.jpg', '931465082.jpg', 'Published', 1, NULL, NULL, NULL, NULL, '2023-05-18 02:26:49', '2023-05-18 02:33:19'),
(39, 'Sofa Set', 'sofa-set', '3', '35', 'desc', '768137886.jpg', '1699160333.jpg', '1935774441.jpg', 'Published', 1, NULL, NULL, NULL, NULL, '2023-05-18 02:28:26', '2023-05-18 02:33:05');

-- --------------------------------------------------------

--
-- Table structure for table `child_attributes`
--

CREATE TABLE `child_attributes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `attribute_id` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `child_attributes`
--

INSERT INTO `child_attributes` (`id`, `name`, `attribute_id`, `created_at`, `updated_at`) VALUES
(12, 'Small', '3', '2023-05-19 05:44:53', '2023-05-19 05:44:53'),
(13, 'Medium', '3', '2023-05-19 05:44:53', '2023-05-19 05:44:53'),
(15, 'Large', '3', '2023-05-19 06:00:55', '2023-05-19 06:00:55'),
(16, 'Extra Large', '3', '2023-05-23 03:05:08', '2023-05-23 08:46:35');

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `state_id` varchar(255) NOT NULL,
  `country_id` varchar(255) NOT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_keyword` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `meta_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `name`, `state_id`, `country_id`, `meta_title`, `meta_keyword`, `meta_description`, `meta_image`, `created_at`, `updated_at`) VALUES
(1, 'Gujranwala', '1', '5', NULL, NULL, NULL, NULL, '2023-05-23 09:27:46', '2023-05-23 09:27:46'),
(2, 'Karachi', '2', '5', 'new blog', 'new blog', 'new blog', '332928205.jpg', '2023-05-23 09:28:15', '2023-05-23 09:28:15'),
(3, 'Lahore', '1', '5', NULL, NULL, NULL, NULL, '2023-05-23 09:38:17', '2023-05-23 09:38:17');

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

CREATE TABLE `countries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `flag` varchar(255) DEFAULT NULL,
  `country_banner` varchar(255) DEFAULT NULL,
  `add_user_id` bigint(20) UNSIGNED NOT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_keyword` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `meta_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`id`, `name`, `flag`, `country_banner`, `add_user_id`, `meta_title`, `meta_keyword`, `meta_description`, `meta_image`, `created_at`, `updated_at`) VALUES
(5, 'Pakistan', '2952083.jpg', '2116950046.jpg', 1, NULL, NULL, NULL, NULL, '2023-05-23 02:19:15', '2023-05-23 02:19:15'),
(6, 'Cyprus', '115658653.jpg', '809432234.jpg', 1, NULL, NULL, NULL, NULL, '2023-05-23 02:19:28', '2023-05-23 02:19:28'),
(7, 'Nepal', NULL, NULL, 1, NULL, NULL, NULL, NULL, '2023-05-23 10:48:31', '2023-05-23 10:48:31');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2023_05_10_140430_create_categories_table', 2),
(7, '2023_05_11_141934_create_blogcategories_table', 3),
(8, '2023_05_15_125115_create_blogs_table', 4),
(9, '2023_05_18_125415_create_attributes_table', 5),
(10, '2023_05_18_150611_create_child_attributes_table', 6),
(11, '2023_05_19_142409_create_countries_table', 7),
(12, '2023_05_23_072249_create_states_table', 8),
(13, '2023_05_23_141325_create_cities_table', 9),
(14, '2023_05_23_150242_create_areas_table', 10);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `states`
--

CREATE TABLE `states` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `country_id` varchar(255) NOT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_keyword` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `meta_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `states`
--

INSERT INTO `states` (`id`, `name`, `country_id`, `meta_title`, `meta_keyword`, `meta_description`, `meta_image`, `created_at`, `updated_at`) VALUES
(1, 'Punjab', '5', 'new blog', 'new blog', 'new blog', '1028208717.jpg', '2023-05-23 02:40:20', '2023-05-23 02:40:20'),
(2, 'Sindh', '5', NULL, NULL, NULL, NULL, '2023-05-23 02:44:01', '2023-05-23 02:44:01');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `aboutme` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `user_type` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `aboutme`, `image`, `email_verified_at`, `password`, `user_type`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Sayyam', 'buttsayyam630@gmail.com', 'about me', '1947241504.jpg', NULL, '$2y$10$J3Y7KPsozgSSnGBxmO3xpOLCGXeRCNTU4sMya.2eroaEFgNK/YTOG', 'admin', NULL, '2023-05-08 02:05:06', '2023-05-17 02:15:56'),
(2, 'Saad', 'saadkhawaja045@gmail.com', NULL, NULL, NULL, '$2y$10$OaQmB2slOPUemq63PLAi/eBgXsXjFJBb5xWJzDT5XZLPUfa6LNeUa', 'customer', NULL, '2023-05-18 04:06:25', '2023-05-18 04:06:25');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `areas`
--
ALTER TABLE `areas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attributes`
--
ALTER TABLE `attributes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attributes_add_user_id_foreign` (`add_user_id`);

--
-- Indexes for table `blogcategories`
--
ALTER TABLE `blogcategories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blogcategories_add_user_id_foreign` (`add_user_id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blogs_add_user_id_foreign` (`add_user_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categories_add_user_id_foreign` (`add_user_id`);

--
-- Indexes for table `child_attributes`
--
ALTER TABLE `child_attributes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `countries_add_user_id_foreign` (`add_user_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `states`
--
ALTER TABLE `states`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `areas`
--
ALTER TABLE `areas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `attributes`
--
ALTER TABLE `attributes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `blogcategories`
--
ALTER TABLE `blogcategories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `child_attributes`
--
ALTER TABLE `child_attributes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `states`
--
ALTER TABLE `states`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attributes`
--
ALTER TABLE `attributes`
  ADD CONSTRAINT `attributes_add_user_id_foreign` FOREIGN KEY (`add_user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `blogcategories`
--
ALTER TABLE `blogcategories`
  ADD CONSTRAINT `blogcategories_add_user_id_foreign` FOREIGN KEY (`add_user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `blogs`
--
ALTER TABLE `blogs`
  ADD CONSTRAINT `blogs_add_user_id_foreign` FOREIGN KEY (`add_user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_add_user_id_foreign` FOREIGN KEY (`add_user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `countries`
--
ALTER TABLE `countries`
  ADD CONSTRAINT `countries_add_user_id_foreign` FOREIGN KEY (`add_user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
