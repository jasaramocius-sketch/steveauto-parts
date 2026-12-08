-- =====================================================================
-- Deploy: image for top-level category "Household, Shop and Office Products"
-- ---------------------------------------------------------------------
-- The category has no products, so it has no product photo to use. This
-- registers a drawn first-aid-kit image (its sub-categories are First-Aid
-- Kit / Disposable Gloves / Face Mask) and sets it as banner + cover image.
--   !! Upload public/uploads/all/category-household-first-aid-kit.png to live FIRST.
-- Idempotent; only fills an empty image. After running: clear cache.
-- =====================================================================

INSERT INTO `uploads` (`file_original_name`,`file_name`,`user_id`,`file_size`,`extension`,`type`,`created_at`,`updated_at`)
SELECT 'category-household-first-aid-kit', 'uploads/all/category-household-first-aid-kit.png', (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1), 15815, 'png', 'image', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `uploads` WHERE `file_name` = 'uploads/all/category-household-first-aid-kit.png');

UPDATE `categories` c JOIN `uploads` u ON u.`file_name` = 'uploads/all/category-household-first-aid-kit.png'
SET c.`banner` = u.`id`
WHERE c.`parent_id` IS NULL AND c.`slug` = 'household-shop-and-office-products' AND (c.`banner` IS NULL OR c.`banner` = '');

UPDATE `categories` c JOIN `uploads` u ON u.`file_name` = 'uploads/all/category-household-first-aid-kit.png'
SET c.`cover_image` = u.`id`
WHERE c.`parent_id` IS NULL AND c.`slug` = 'household-shop-and-office-products' AND (c.`cover_image` IS NULL OR c.`cover_image` = '');
