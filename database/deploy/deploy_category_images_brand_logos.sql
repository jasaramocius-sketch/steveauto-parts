-- =====================================================================
-- Deploy: category images, brand logos, home banner links, top brands
-- ---------------------------------------------------------------------
-- 1. Adds categories.banner / icon / cover_image (same as migration
--    2026_10_07_000000_add_image_columns_to_categories_table — safe to run
--    before or after `php artisan migrate`, whichever comes first wins).
-- 2. Points each top-level category's banner + cover image at a photo of
--    one of its own products (S3 path, rendered via product_asset()).
-- 3. Registers 40 brand logo files in `uploads` and attaches them to
--    43 brands (matched by brand NAME, upload matched by file_name, so it
--    does not depend on ids matching between local and live).
--    !! Copy the logo files to public/uploads/all/ on live FIRST.
-- 4. Home slider / Home Banner 1-3 click-through links.
-- 5. Homepage "Top Brands" list (resolved by brand name).
--
-- Every statement is guarded / idempotent: running it twice is a no-op.
-- After running:  php artisan cache:clear
-- =====================================================================

SET NAMES utf8mb4;

-- ---------------------------------------------------------------------
-- 1. Category image columns (works on MySQL 8 and MariaDB)
-- ---------------------------------------------------------------------
SET @sql := IF((SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'categories' AND COLUMN_NAME = 'banner') = 0,
  'ALTER TABLE `categories` ADD COLUMN `banner` VARCHAR(255) NULL DEFAULT NULL',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql := IF((SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'categories' AND COLUMN_NAME = 'icon') = 0,
  'ALTER TABLE `categories` ADD COLUMN `icon` VARCHAR(255) NULL DEFAULT NULL',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql := IF((SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'categories' AND COLUMN_NAME = 'cover_image') = 0,
  'ALTER TABLE `categories` ADD COLUMN `cover_image` VARCHAR(255) NULL DEFAULT NULL',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- ---------------------------------------------------------------------
-- 2. Top-level category images (only fills empty ones, so an image
--    uploaded on live through admin is never overwritten)
-- ---------------------------------------------------------------------
UPDATE `categories` SET `banner` = 's3://autoparts-hub/steveautoparts/images/KN-KN Air Filter/KN_RC4780_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'accessories-and-fluids' AND (`banner` IS NULL OR `banner` = '');
UPDATE `categories` SET `cover_image` = 's3://autoparts-hub/steveautoparts/images/KN-KN Air Filter/KN_RC4780_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'accessories-and-fluids' AND (`cover_image` IS NULL OR `cover_image` = '');
UPDATE `categories` SET `banner` = 's3://autoparts-hub/steveautoparts/images/5K-Skyward/5K_SK601018_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'body' AND (`banner` IS NULL OR `banner` = '');
UPDATE `categories` SET `cover_image` = 's3://autoparts-hub/steveautoparts/images/5K-Skyward/5K_SK601018_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'body' AND (`cover_image` IS NULL OR `cover_image` = '');
UPDATE `categories` SET `banner` = 's3://autoparts-hub/steveautoparts/images/0H-SHW Performance/0H_PRX39961_Bac.jpg' WHERE `parent_id` IS NULL AND `slug` = 'brake' AND (`banner` IS NULL OR `banner` = '');
UPDATE `categories` SET `cover_image` = 's3://autoparts-hub/steveautoparts/images/0H-SHW Performance/0H_PRX39961_Bac.jpg' WHERE `parent_id` IS NULL AND `slug` = 'brake' AND (`cover_image` IS NULL OR `cover_image` = '');
UPDATE `categories` SET `banner` = 's3://autoparts-hub/steveautoparts/images/C3-CSF Radiator/C3_2517_Ang.jpg' WHERE `parent_id` IS NULL AND `slug` = 'belts-and-cooling' AND (`banner` IS NULL OR `banner` = '');
UPDATE `categories` SET `cover_image` = 's3://autoparts-hub/steveautoparts/images/C3-CSF Radiator/C3_2517_Ang.jpg' WHERE `parent_id` IS NULL AND `slug` = 'belts-and-cooling' AND (`cover_image` IS NULL OR `cover_image` = '');
UPDATE `categories` SET `banner` = 's3://autoparts-hub/steveautoparts/images/4H-Holstein/4H_2ABS3371_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'driveline-and-axles' AND (`banner` IS NULL OR `banner` = '');
UPDATE `categories` SET `cover_image` = 's3://autoparts-hub/steveautoparts/images/4H-Holstein/4H_2ABS3371_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'driveline-and-axles' AND (`cover_image` IS NULL OR `cover_image` = '');
UPDATE `categories` SET `banner` = 's3://autoparts-hub/steveautoparts/images/5K-Skyward/5K_SK11049_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'electrical-charging-and-starting' AND (`banner` IS NULL OR `banner` = '');
UPDATE `categories` SET `cover_image` = 's3://autoparts-hub/steveautoparts/images/5K-Skyward/5K_SK11049_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'electrical-charging-and-starting' AND (`cover_image` IS NULL OR `cover_image` = '');
UPDATE `categories` SET `banner` = 's3://autoparts-hub/steveautoparts/images/HL-Hella Behr/HL_001149011_Con.jpg' WHERE `parent_id` IS NULL AND `slug` = 'electrical-lighting-and-body' AND (`banner` IS NULL OR `banner` = '');
UPDATE `categories` SET `cover_image` = 's3://autoparts-hub/steveautoparts/images/HL-Hella Behr/HL_001149011_Con.jpg' WHERE `parent_id` IS NULL AND `slug` = 'electrical-lighting-and-body' AND (`cover_image` IS NULL OR `cover_image` = '');
UPDATE `categories` SET `banner` = 's3://autoparts-hub/steveautoparts/images/4E-Encore/4E_OSK10003_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'emission-control' AND (`banner` IS NULL OR `banner` = '');
UPDATE `categories` SET `cover_image` = 's3://autoparts-hub/steveautoparts/images/4E-Encore/4E_OSK10003_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'emission-control' AND (`cover_image` IS NULL OR `cover_image` = '');
UPDATE `categories` SET `banner` = 's3://autoparts-hub/steveautoparts/images/0B-BBR/0B_0011017551_Ang.jpg' WHERE `parent_id` IS NULL AND `slug` = 'engine' AND (`banner` IS NULL OR `banner` = '');
UPDATE `categories` SET `cover_image` = 's3://autoparts-hub/steveautoparts/images/0B-BBR/0B_0011017551_Ang.jpg' WHERE `parent_id` IS NULL AND `slug` = 'engine' AND (`cover_image` IS NULL OR `cover_image` = '');
UPDATE `categories` SET `banner` = 's3://autoparts-hub/steveautoparts/images/AP-AP Exhaust/AP_608265_Lef.jpg' WHERE `parent_id` IS NULL AND `slug` = 'exhaust' AND (`banner` IS NULL OR `banner` = '');
UPDATE `categories` SET `cover_image` = 's3://autoparts-hub/steveautoparts/images/AP-AP Exhaust/AP_608265_Lef.jpg' WHERE `parent_id` IS NULL AND `slug` = 'exhaust' AND (`cover_image` IS NULL OR `cover_image` = '');
UPDATE `categories` SET `banner` = 's3://autoparts-hub/steveautoparts/images/2B-Brute Power Fuel Pump/2B_1010035_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'air-and-fuel-delivery' AND (`banner` IS NULL OR `banner` = '');
UPDATE `categories` SET `cover_image` = 's3://autoparts-hub/steveautoparts/images/2B-Brute Power Fuel Pump/2B_1010035_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'air-and-fuel-delivery' AND (`cover_image` IS NULL OR `cover_image` = '');
UPDATE `categories` SET `banner` = 's3://autoparts-hub/steveautoparts/images/FS-Four Seasons/FS_1038NK_Ang.jpg' WHERE `parent_id` IS NULL AND `slug` = 'hvac' AND (`banner` IS NULL OR `banner` = '');
UPDATE `categories` SET `cover_image` = 's3://autoparts-hub/steveautoparts/images/FS-Four Seasons/FS_1038NK_Ang.jpg' WHERE `parent_id` IS NULL AND `slug` = 'hvac' AND (`cover_image` IS NULL OR `cover_image` = '');
UPDATE `categories` SET `banner` = 's3://autoparts-hub/steveautoparts/images/4E-Encore/4E_ICD20004_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'ignition' AND (`banner` IS NULL OR `banner` = '');
UPDATE `categories` SET `cover_image` = 's3://autoparts-hub/steveautoparts/images/4E-Encore/4E_ICD20004_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'ignition' AND (`cover_image` IS NULL OR `cover_image` = '');
UPDATE `categories` SET `banner` = 's3://autoparts-hub/steveautoparts/images/4N-NTP/4N_SE1591WH_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'steering' AND (`banner` IS NULL OR `banner` = '');
UPDATE `categories` SET `cover_image` = 's3://autoparts-hub/steveautoparts/images/4N-NTP/4N_SE1591WH_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'steering' AND (`cover_image` IS NULL OR `cover_image` = '');
UPDATE `categories` SET `banner` = 's3://autoparts-hub/steveautoparts/images/4N-NTP/4N_SA4952L_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'suspension' AND (`banner` IS NULL OR `banner` = '');
UPDATE `categories` SET `cover_image` = 's3://autoparts-hub/steveautoparts/images/4N-NTP/4N_SA4952L_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'suspension' AND (`cover_image` IS NULL OR `cover_image` = '');
UPDATE `categories` SET `banner` = 's3://autoparts-hub/steveautoparts/images/ZO-Gates Belts/ZO_80140_Sid.jpg' WHERE `parent_id` IS NULL AND `slug` = 'tools-and-equipment' AND (`banner` IS NULL OR `banner` = '');
UPDATE `categories` SET `cover_image` = 's3://autoparts-hub/steveautoparts/images/ZO-Gates Belts/ZO_80140_Sid.jpg' WHERE `parent_id` IS NULL AND `slug` = 'tools-and-equipment' AND (`cover_image` IS NULL OR `cover_image` = '');
UPDATE `categories` SET `banner` = 's3://autoparts-hub/steveautoparts/images/5K-Skyward/5K_SK513098_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'transfer-case' AND (`banner` IS NULL OR `banner` = '');
UPDATE `categories` SET `cover_image` = 's3://autoparts-hub/steveautoparts/images/5K-Skyward/5K_SK513098_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'transfer-case' AND (`cover_image` IS NULL OR `cover_image` = '');
UPDATE `categories` SET `banner` = 's3://autoparts-hub/steveautoparts/images/5K-Skyward/5K_SKM2628_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'transmission' AND (`banner` IS NULL OR `banner` = '');
UPDATE `categories` SET `cover_image` = 's3://autoparts-hub/steveautoparts/images/5K-Skyward/5K_SKM2628_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'transmission' AND (`cover_image` IS NULL OR `cover_image` = '');
UPDATE `categories` SET `banner` = 's3://autoparts-hub/steveautoparts/images/5A-Ackoja/5A_A52070013_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'wiper-and-washer' AND (`banner` IS NULL OR `banner` = '');
UPDATE `categories` SET `cover_image` = 's3://autoparts-hub/steveautoparts/images/5A-Ackoja/5A_A52070013_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'wiper-and-washer' AND (`cover_image` IS NULL OR `cover_image` = '');
UPDATE `categories` SET `banner` = 's3://autoparts-hub/steveautoparts/images/VG-Victor Gaskets/VG_95008SG_Zz1.jpg' WHERE `parent_id` IS NULL AND `slug` = 'hardware-and-service-supplies' AND (`banner` IS NULL OR `banner` = '');
UPDATE `categories` SET `cover_image` = 's3://autoparts-hub/steveautoparts/images/VG-Victor Gaskets/VG_95008SG_Zz1.jpg' WHERE `parent_id` IS NULL AND `slug` = 'hardware-and-service-supplies' AND (`cover_image` IS NULL OR `cover_image` = '');
UPDATE `categories` SET `banner` = 's3://autoparts-hub/steveautoparts/images/RS-Raybestos Brake/RS_25118B_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'tire-and-wheel' AND (`banner` IS NULL OR `banner` = '');
UPDATE `categories` SET `cover_image` = 's3://autoparts-hub/steveautoparts/images/RS-Raybestos Brake/RS_25118B_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'tire-and-wheel' AND (`cover_image` IS NULL OR `cover_image` = '');
UPDATE `categories` SET `banner` = 's3://autoparts-hub/steveautoparts/images/5K-Skyward/5K_SK76002_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'entertainment-and-telematics' AND (`banner` IS NULL OR `banner` = '');
UPDATE `categories` SET `cover_image` = 's3://autoparts-hub/steveautoparts/images/5K-Skyward/5K_SK76002_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'entertainment-and-telematics' AND (`cover_image` IS NULL OR `cover_image` = '');
UPDATE `categories` SET `banner` = 's3://autoparts-hub/steveautoparts/images/CR-SKF/CR_40MST_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'multifunction-terms' AND (`banner` IS NULL OR `banner` = '');
UPDATE `categories` SET `cover_image` = 's3://autoparts-hub/steveautoparts/images/CR-SKF/CR_40MST_Fro.jpg' WHERE `parent_id` IS NULL AND `slug` = 'multifunction-terms' AND (`cover_image` IS NULL OR `cover_image` = '');

-- ---------------------------------------------------------------------
-- 3a. Register logo files in the media library (owner = first admin)
-- ---------------------------------------------------------------------
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'titan-fuel-tanks-logo', 'uploads/all/xLleT2GZZRtBlRa3I4M3O8NKDe96zvukJatOxErR.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 67733, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/xLleT2GZZRtBlRa3I4M3O8NKDe96zvukJatOxErR.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'autolite-logo', 'uploads/all/PmY84p5zd3uqcwOLjAokohebJnEmhakUOjxfTbTe.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 15511, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/PmY84p5zd3uqcwOLjAokohebJnEmhakUOjxfTbTe.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'cherry-bomb-logo', 'uploads/all/xlW4Y1OdEhp8ebAgpX9DpMs40usTIv4XvK414jQ9.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 17562, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/xlW4Y1OdEhp8ebAgpX9DpMs40usTIv4XvK414jQ9.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'beru-logo', 'uploads/all/tpT2BfT9lf8dKYiFSBR71dIpJ4vxYcqYqC3zhASc.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 18850, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/tpT2BfT9lf8dKYiFSBR71dIpJ4vxYcqYqC3zhASc.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'brembo-logo', 'uploads/all/kOpTO28KLutfU5AjKTjqJZBfAGZUfRWQOCvmy0IO.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 15639, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/kOpTO28KLutfU5AjKTjqJZBfAGZUfRWQOCvmy0IO.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'borgwarner-logo', 'uploads/all/T14qZEeLJKT8UviYxTTWdgQ91BD2WVW4v3QTgbGF.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 11285, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/T14qZEeLJKT8UviYxTTWdgQ91BD2WVW4v3QTgbGF.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'skf-logo', 'uploads/all/RO71Kg9oJFwueeg6kgWEoZhwSwmrelZEwd8batWM.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 4079, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/RO71Kg9oJFwueeg6kgWEoZhwSwmrelZEwd8batWM.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'duracell-logo', 'uploads/all/EbdxFB8F5HlnqFATvZ9JXNzONA2w48Dh7Rn5tVV6.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 9635, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/EbdxFB8F5HlnqFATvZ9JXNzONA2w48Dh7Rn5tVV6.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'dayco-logo', 'uploads/all/RXvBpJ8TK3fJMZKNWdotECxsIbJCH43YxfghmTC8.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 8655, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/RXvBpJ8TK3fJMZKNWdotECxsIbJCH43YxfghmTC8.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'eneos-logo', 'uploads/all/9EtfxSgXpXkApZgw4MAB3idza6by1VIfcmiYemcp.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 15461, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/9EtfxSgXpXkApZgw4MAB3idza6by1VIfcmiYemcp.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'exedy-racing-clutch-logo', 'uploads/all/OnKvAP7kylHu1ieOFStSoHvVNbESpCixKofHl42Q.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 85197, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/OnKvAP7kylHu1ieOFStSoHvVNbESpCixKofHl42Q.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'schaeffler-logo', 'uploads/all/KGPNr2ZxGzF0Nj6C773bIyof8xYAqcjKjbBonXUU.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 9823, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/KGPNr2ZxGzF0Nj6C773bIyof8xYAqcjKjbBonXUU.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'gkn-lobro-logo', 'uploads/all/agknmLxmNLyNb64WwROmnRiwt23ebWZIUAvjo2eo.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 18233, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/agknmLxmNLyNb64WwROmnRiwt23ebWZIUAvjo2eo.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'hengst-logo', 'uploads/all/6u3RMKCKtSwrTCqwgwOJZV1xRDyYV4f5ixQvSFUq.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 11126, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/6u3RMKCKtSwrTCqwgwOJZV1xRDyYV4f5ixQvSFUq.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'hella-logo', 'uploads/all/fcY2OMIBf2SzszEwZlQyF3Aj1DvY5heW0PxSfmGG.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 35977, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/fcY2OMIBf2SzszEwZlQyF3Aj1DvY5heW0PxSfmGG.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'ina-us-logo', 'uploads/all/XqcdH1ldvTA3cK0xgMIuq96Ds7qs0z5BZUiUJ3fE.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 12659, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/XqcdH1ldvTA3cK0xgMIuq96Ds7qs0z5BZUiUJ3fE.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'koni-logo', 'uploads/all/o2uSWq18mqmp6ijQH5SZ4wx9PjxvR7HkWxsLd4f5.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 4593, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/o2uSWq18mqmp6ijQH5SZ4wx9PjxvR7HkWxsLd4f5.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'koyo-logo', 'uploads/all/jxVInR4rzjzRhsVwuciDEZWMQlsUrqwqB0R2bLAC.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 38249, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/jxVInR4rzjzRhsVwuciDEZWMQlsUrqwqB0R2bLAC.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'kn-logo', 'uploads/all/vpp1e9zK1cL3a3qJ8hxx8OHviVeny3MKiDLu8kf1.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 11460, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/vpp1e9zK1cL3a3qJ8hxx8OHviVeny3MKiDLu8kf1.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'lesjofors-logo', 'uploads/all/g5bQMFhQADsCxYIeKwvTSaxMT4x9h4sg9srdza2K.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 11709, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/g5bQMFhQADsCxYIeKwvTSaxMT4x9h4sg9srdza2K.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'luk-logo', 'uploads/all/cZirIcq8nrK9mKNkwbMTBB2CM55T86lSYkMfIF4G.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 7387, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/cZirIcq8nrK9mKNkwbMTBB2CM55T86lSYkMfIF4G.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'mobil-1-logo', 'uploads/all/tzneOmc3Y6TsGSaxpZR7CChUhOeL2ZO0XY4GAVwx.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 10761, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/tzneOmc3Y6TsGSaxpZR7CChUhOeL2ZO0XY4GAVwx.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'mahle-logo', 'uploads/all/CSCxgh8cd0RmlpQ4z7RyT60Q88nLEPGzNVoqV6a5.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 1084, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/CSCxgh8cd0RmlpQ4z7RyT60Q88nLEPGzNVoqV6a5.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'mann-filter-base-logo', 'uploads/all/GsiO4Kpn6AmOeumq26UXe1YuVEYL3WYoBClwebuH.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 12983, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/GsiO4Kpn6AmOeumq26UXe1YuVEYL3WYoBClwebuH.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'nsk-logo', 'uploads/all/r6Eyl2koayFC9rbz56Qs9EqEtXI2rbt0WIyjc8yi.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 9177, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/r6Eyl2koayFC9rbz56Qs9EqEtXI2rbt0WIyjc8yi.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'mando-logo', 'uploads/all/zlxQ2s47Jod2UTIApl69wVWmKLumsgkKthBoP5ss.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 13570, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/zlxQ2s47Jod2UTIApl69wVWmKLumsgkKthBoP5ss.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'denso-auto-parts-logo', 'uploads/all/KPUZUE9z3A0lo8Hdq67yuenjUIV1sq4xyfISLcHO.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 14716, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/KPUZUE9z3A0lo8Hdq67yuenjUIV1sq4xyfISLcHO.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'osram-logo', 'uploads/all/49EQPG20IRYyYo75SeZ5DPJqrOOeCcKKeaicx6B8.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 14028, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/49EQPG20IRYyYo75SeZ5DPJqrOOeCcKKeaicx6B8.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'continental-logo', 'uploads/all/YH6og3cFUt0GYJBC72ueQbRsboSKa6eGPDb4APej.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 10744, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/YH6og3cFUt0GYJBC72ueQbRsboSKa6eGPDb4APej.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'raybestos-brakes-logo', 'uploads/all/NcDdP1jEqlyJiO3CSe1q9QUvwF9jvKCNRKod7Pth.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 11434, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/NcDdP1jEqlyJiO3CSe1q9QUvwF9jvKCNRKod7Pth.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'sachs-logo', 'uploads/all/TZKTTPLMCUI5dKJCsBPVcVpYadlJLN06DGofdv0P.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 20957, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/TZKTTPLMCUI5dKJCsBPVcVpYadlJLN06DGofdv0P.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'zf-parts-logo', 'uploads/all/BudiQote0YYlViT83yJRLm5RzJpEEplqdw22Si1C.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 24818, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/BudiQote0YYlViT83yJRLm5RzJpEEplqdw22Si1C.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'sanden-logo', 'uploads/all/HOVm0BytYuRtTK6SdMO2S9Lb2aD46ZI8ppgdLRAf.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 7349, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/HOVm0BytYuRtTK6SdMO2S9Lb2aD46ZI8ppgdLRAf.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'vdo-logo', 'uploads/all/eQofReUjaOUfoT4eJpeaubmMaPnAuuzE5sEqGfbd.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 30368, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/eQofReUjaOUfoT4eJpeaubmMaPnAuuzE5sEqGfbd.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'trw-logo', 'uploads/all/UT4K7J2gmlQTpnopqHHDy2d32EtGJvfI9V8O9XYU.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 8586, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/UT4K7J2gmlQTpnopqHHDy2d32EtGJvfI9V8O9XYU.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'vitesco-technologies-logo', 'uploads/all/7FUVd3sVVRm1lCkGreMKTRw1BjFZ8ky9m747S67p.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 22412, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/7FUVd3sVVRm1lCkGreMKTRw1BjFZ8ky9m747S67p.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'wabco-logo', 'uploads/all/KqHxh2qtgplCSXkHD4qbTyRHRkapT4QqyLTYK7WH.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 10419, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/KqHxh2qtgplCSXkHD4qbTyRHRkapT4QqyLTYK7WH.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'wahler-logo', 'uploads/all/uSC37ajgqBXPnzEVkCGgaEO1eYOCOxvt9k7G4kiP.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 53943, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/uSC37ajgqBXPnzEVkCGgaEO1eYOCOxvt9k7G4kiP.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'sonax-logo', 'uploads/all/lFpOBg81S7RjhCowVsbQVXkkQHZ1Woe8Nvh3TKZi.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 13896, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/lFpOBg81S7RjhCowVsbQVXkkQHZ1Woe8Nvh3TKZi.png');
INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'stabilus-logo', 'uploads/all/tJeeAtLC9HzReUVeFF1QR7a0q9xqY1qmCL9a1a5j.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 5809, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/tJeeAtLC9HzReUVeFF1QR7a0q9xqY1qmCL9a1a5j.png');

-- ---------------------------------------------------------------------
-- 3b. Attach logos to brands (only brands that have no logo yet)
-- ---------------------------------------------------------------------
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/tJeeAtLC9HzReUVeFF1QR7a0q9xqY1qmCL9a1a5j.png' SET b.`logo` = u.`id` WHERE b.`name` = 'Stabilus' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/YH6og3cFUt0GYJBC72ueQbRsboSKa6eGPDb4APej.png' SET b.`logo` = u.`id` WHERE b.`name` = 'Continental' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/xLleT2GZZRtBlRa3I4M3O8NKDe96zvukJatOxErR.png' SET b.`logo` = u.`id` WHERE b.`name` = 'Titan Fuel Tanks' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/PmY84p5zd3uqcwOLjAokohebJnEmhakUOjxfTbTe.png' SET b.`logo` = u.`id` WHERE b.`name` = 'Autolite' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/xlW4Y1OdEhp8ebAgpX9DpMs40usTIv4XvK414jQ9.png' SET b.`logo` = u.`id` WHERE b.`name` = 'Cherry Bomb' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/tpT2BfT9lf8dKYiFSBR71dIpJ4vxYcqYqC3zhASc.png' SET b.`logo` = u.`id` WHERE b.`name` = 'BERU' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/kOpTO28KLutfU5AjKTjqJZBfAGZUfRWQOCvmy0IO.png' SET b.`logo` = u.`id` WHERE b.`name` = 'Brembo' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/T14qZEeLJKT8UviYxTTWdgQ91BD2WVW4v3QTgbGF.png' SET b.`logo` = u.`id` WHERE b.`name` = 'BorgWarner' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/RO71Kg9oJFwueeg6kgWEoZhwSwmrelZEwd8batWM.png' SET b.`logo` = u.`id` WHERE b.`name` = 'SKF' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/EbdxFB8F5HlnqFATvZ9JXNzONA2w48Dh7Rn5tVV6.png' SET b.`logo` = u.`id` WHERE b.`name` = 'DURACELL' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/RXvBpJ8TK3fJMZKNWdotECxsIbJCH43YxfghmTC8.png' SET b.`logo` = u.`id` WHERE b.`name` = 'Dayco' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/9EtfxSgXpXkApZgw4MAB3idza6by1VIfcmiYemcp.png' SET b.`logo` = u.`id` WHERE b.`name` = 'ENEOS' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/OnKvAP7kylHu1ieOFStSoHvVNbESpCixKofHl42Q.png' SET b.`logo` = u.`id` WHERE b.`name` = 'EXEDY Racing Clutch' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/OnKvAP7kylHu1ieOFStSoHvVNbESpCixKofHl42Q.png' SET b.`logo` = u.`id` WHERE b.`name` = 'EXEDY OEM' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/KGPNr2ZxGzF0Nj6C773bIyof8xYAqcjKjbBonXUU.png' SET b.`logo` = u.`id` WHERE b.`name` = 'Schaeffler' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/agknmLxmNLyNb64WwROmnRiwt23ebWZIUAvjo2eo.png' SET b.`logo` = u.`id` WHERE b.`name` = 'GKN Löbro' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/6u3RMKCKtSwrTCqwgwOJZV1xRDyYV4f5ixQvSFUq.png' SET b.`logo` = u.`id` WHERE b.`name` = 'HENGST' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/fcY2OMIBf2SzszEwZlQyF3Aj1DvY5heW0PxSfmGG.png' SET b.`logo` = u.`id` WHERE b.`name` = 'HELLA' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/XqcdH1ldvTA3cK0xgMIuq96Ds7qs0z5BZUiUJ3fE.png' SET b.`logo` = u.`id` WHERE b.`name` = 'INA US' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/o2uSWq18mqmp6ijQH5SZ4wx9PjxvR7HkWxsLd4f5.png' SET b.`logo` = u.`id` WHERE b.`name` = 'Koni' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/jxVInR4rzjzRhsVwuciDEZWMQlsUrqwqB0R2bLAC.png' SET b.`logo` = u.`id` WHERE b.`name` = 'Koyo' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/vpp1e9zK1cL3a3qJ8hxx8OHviVeny3MKiDLu8kf1.png' SET b.`logo` = u.`id` WHERE b.`name` = 'K&N' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/g5bQMFhQADsCxYIeKwvTSaxMT4x9h4sg9srdza2K.png' SET b.`logo` = u.`id` WHERE b.`name` = 'Lesjofors' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/cZirIcq8nrK9mKNkwbMTBB2CM55T86lSYkMfIF4G.png' SET b.`logo` = u.`id` WHERE b.`name` = 'LuK' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/tzneOmc3Y6TsGSaxpZR7CChUhOeL2ZO0XY4GAVwx.png' SET b.`logo` = u.`id` WHERE b.`name` = 'Mobil 1' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/CSCxgh8cd0RmlpQ4z7RyT60Q88nLEPGzNVoqV6a5.png' SET b.`logo` = u.`id` WHERE b.`name` = 'MAHLE' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/GsiO4Kpn6AmOeumq26UXe1YuVEYL3WYoBClwebuH.png' SET b.`logo` = u.`id` WHERE b.`name` = 'MANN-FILTER BASE' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/r6Eyl2koayFC9rbz56Qs9EqEtXI2rbt0WIyjc8yi.png' SET b.`logo` = u.`id` WHERE b.`name` = 'NSK' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/zlxQ2s47Jod2UTIApl69wVWmKLumsgkKthBoP5ss.png' SET b.`logo` = u.`id` WHERE b.`name` = 'Mando' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/KPUZUE9z3A0lo8Hdq67yuenjUIV1sq4xyfISLcHO.png' SET b.`logo` = u.`id` WHERE b.`name` = 'DENSO Auto Parts' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/49EQPG20IRYyYo75SeZ5DPJqrOOeCcKKeaicx6B8.png' SET b.`logo` = u.`id` WHERE b.`name` = 'Osram' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/49EQPG20IRYyYo75SeZ5DPJqrOOeCcKKeaicx6B8.png' SET b.`logo` = u.`id` WHERE b.`name` = 'Osram Long Life' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/fcY2OMIBf2SzszEwZlQyF3Aj1DvY5heW0PxSfmGG.png' SET b.`logo` = u.`id` WHERE b.`name` = 'HELLA Brakes' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/NcDdP1jEqlyJiO3CSe1q9QUvwF9jvKCNRKod7Pth.png' SET b.`logo` = u.`id` WHERE b.`name` = 'Raybestos Brakes' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/TZKTTPLMCUI5dKJCsBPVcVpYadlJLN06DGofdv0P.png' SET b.`logo` = u.`id` WHERE b.`name` = 'Sachs' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/BudiQote0YYlViT83yJRLm5RzJpEEplqdw22Si1C.png' SET b.`logo` = u.`id` WHERE b.`name` = 'ZF Parts' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/HOVm0BytYuRtTK6SdMO2S9Lb2aD46ZI8ppgdLRAf.png' SET b.`logo` = u.`id` WHERE b.`name` = 'Sanden' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/eQofReUjaOUfoT4eJpeaubmMaPnAuuzE5sEqGfbd.png' SET b.`logo` = u.`id` WHERE b.`name` = 'VDO' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/UT4K7J2gmlQTpnopqHHDy2d32EtGJvfI9V8O9XYU.png' SET b.`logo` = u.`id` WHERE b.`name` = 'TRW' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/7FUVd3sVVRm1lCkGreMKTRw1BjFZ8ky9m747S67p.png' SET b.`logo` = u.`id` WHERE b.`name` = 'Vitesco Technologies' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/KqHxh2qtgplCSXkHD4qbTyRHRkapT4QqyLTYK7WH.png' SET b.`logo` = u.`id` WHERE b.`name` = 'Wabco' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/uSC37ajgqBXPnzEVkCGgaEO1eYOCOxvt9k7G4kiP.png' SET b.`logo` = u.`id` WHERE b.`name` = 'Wahler' AND (b.`logo` IS NULL OR b.`logo` = '');
UPDATE `brands` b JOIN `uploads` u ON u.`file_name` = 'uploads/all/lFpOBg81S7RjhCowVsbQVXkkQHZ1Woe8Nvh3TKZi.png' SET b.`logo` = u.`id` WHERE b.`name` = 'Sonax' AND (b.`logo` IS NULL OR b.`logo` = '');

-- ---------------------------------------------------------------------
-- 4. Home slider / banner links (paths are relative to the site root)
-- ---------------------------------------------------------------------
UPDATE `business_settings` SET `value` = '["/search","/category/engine","/category/engine"]' WHERE `type` = 'home_slider_links';
UPDATE `business_settings` SET `value` = '["/category/engine","/category/seats","/category/body"]' WHERE `type` = 'home_banner1_links';
UPDATE `business_settings` SET `value` = '["/search"]'            WHERE `type` = 'home_banner2_links';
UPDATE `business_settings` SET `value` = '["/category/engine"]'   WHERE `type` = 'home_banner3_links';

-- ---------------------------------------------------------------------
-- 5. Homepage Top Brands (by name, in this display order)
-- ---------------------------------------------------------------------
UPDATE `business_settings` SET `value` = (
  SELECT CONCAT('[', GROUP_CONCAT(CONCAT('"', b.`id`, '"')
           ORDER BY FIELD(b.`name`, 'MAHLE','SKF','Dayco','DENSO Auto Parts','Raybestos Brakes','Schaeffler','HELLA','Continental','Brembo','Stabilus','LuK','INA US')), ']')
  FROM `brands` b
  WHERE b.`name` IN ('MAHLE','SKF','Dayco','DENSO Auto Parts','Raybestos Brakes','Schaeffler','HELLA','Continental','Brembo','Stabilus','LuK','INA US')
) WHERE `type` = 'top_brands';
