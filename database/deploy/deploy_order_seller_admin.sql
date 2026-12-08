-- =====================================================================
-- Deploy: orders without a seller -> the store admin
-- ---------------------------------------------------------------------
-- Catalog products have no owner, so orders placed since the catalog
-- import were saved with seller_id NULL. The admin order details page then
-- hid the Payment Status / Delivery Status controls. OrderController now
-- assigns new orders to the admin; this fixes the existing ones.
-- Idempotent: only touches rows where seller_id IS NULL.
-- =====================================================================

UPDATE `orders`
SET `seller_id` = (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1)
WHERE `seller_id` IS NULL;

UPDATE `order_details`
SET `seller_id` = (SELECT `id` FROM `users` WHERE `user_type` = 'admin' ORDER BY `id` LIMIT 1)
WHERE `seller_id` IS NULL;
