-- =====================================================================
-- Deploy: products.featured + products.todays_deal flags
-- ---------------------------------------------------------------------
-- Same as migration 2026_10_07_000002_add_featured_todays_deal_to_products_table
-- (safe to run before or after `php artisan migrate`). Idempotent: a second
-- run is a no-op.
--
-- Used by the admin product list toggles (Featured / Today's Deal), the
-- product create/edit checkboxes, the storefront "Featured Products" section
-- and the Today's Deal strip + /todays-deal page. Every product starts at 0.
-- NOTE: on ~760k products the ALTERs + indexes take about 3 minutes. Run it
-- at a quiet time.
-- After running: clear cache (the runner does this automatically).
-- =====================================================================

SET @sql := IF((SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'featured') = 0,
  'ALTER TABLE `products` ADD COLUMN `featured` TINYINT NOT NULL DEFAULT 0',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql := IF((SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'todays_deal') = 0,
  'ALTER TABLE `products` ADD COLUMN `todays_deal` TINYINT NOT NULL DEFAULT 0',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql := IF((SELECT COUNT(*) FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND INDEX_NAME = 'idx_products_featured') = 0,
  'ALTER TABLE `products` ADD INDEX `idx_products_featured` (`featured`)',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql := IF((SELECT COUNT(*) FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND INDEX_NAME = 'idx_products_todays_deal') = 0,
  'ALTER TABLE `products` ADD INDEX `idx_products_todays_deal` (`todays_deal`)',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
