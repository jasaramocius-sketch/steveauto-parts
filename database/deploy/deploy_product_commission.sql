-- =====================================================================
-- Deploy: per-product commission (%) added to storefront prices
-- ---------------------------------------------------------------------
-- Adds products.commission, default 10.00 for every product (same as
-- migration 2026_10_07_000001_add_commission_to_products_table — safe to
-- run before or after `php artisan migrate`).
--
-- Storefront / cart / checkout / order prices = unit_price + commission %
-- (apply_commission() in app/Http/Helpers.php). The admin product list
-- "Commission" field edits this column per product.
--
-- NOTE: on ~760k products the ALTER rebuilds the table and takes about
-- 1.5-3 minutes. Run it at a quiet time. Idempotent: a second run is a no-op.
-- After running: clear cache (the runner does this automatically).
-- =====================================================================

SET @sql := IF((SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'commission') = 0,
  'ALTER TABLE `products` ADD COLUMN `commission` DECIMAL(5,2) NOT NULL DEFAULT 10.00',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
