-- Manual fallback: use this ONLY if you cannot run `php artisan migrate` on the
-- live server (no SSH / phpMyAdmin only). If you can run artisan, run the two
-- migrations instead and skip this file entirely.
--
-- Safe to run more than once.

SET NAMES utf8mb4;

-- 1. The table that stores every contact form submission
CREATE TABLE IF NOT EXISTS `contact_enquiries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `subject` varchar(191) NOT NULL,
  `message` text NOT NULL,
  `reply_message` text DEFAULT NULL,
  `replied_at` timestamp NULL DEFAULT NULL,
  `replied_by` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `mail_sent` tinyint(1) NOT NULL DEFAULT 0,
  `viewed` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `contact_enquiries_viewed_index` (`viewed`),
  KEY `contact_enquiries_created_at_index` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Staff permissions (Super Admin already has everything implicitly)
INSERT INTO `permissions` (`name`, `section`, `guard_name`, `created_at`, `updated_at`)
SELECT 'view_contact_enquiries', 'website_setup', 'web', NOW(), NOW() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `permissions` WHERE `name` = 'view_contact_enquiries');

INSERT INTO `permissions` (`name`, `section`, `guard_name`, `created_at`, `updated_at`)
SELECT 'reply_contact_enquiry', 'website_setup', 'web', NOW(), NOW() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `permissions` WHERE `name` = 'reply_contact_enquiry');

INSERT INTO `permissions` (`name`, `section`, `guard_name`, `created_at`, `updated_at`)
SELECT 'delete_contact_enquiry', 'website_setup', 'web', NOW(), NOW() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `permissions` WHERE `name` = 'delete_contact_enquiry');

-- 3. Mark both migrations as already run, so a future `php artisan migrate`
--    does not try to create the table a second time and fail.
INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_07_29_000000_create_contact_enquiries_table', (SELECT COALESCE(MAX(`batch`), 0) + 1 FROM `migrations` m) FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `migrations` m2 WHERE m2.`migration` = '2026_07_29_000000_create_contact_enquiries_table');

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_07_29_000001_add_reply_to_contact_enquiries_table', (SELECT COALESCE(MAX(`batch`), 0) FROM `migrations` m) FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `migrations` m2 WHERE m2.`migration` = '2026_07_29_000001_add_reply_to_contact_enquiries_table');
