-- =====================================================================
-- Deploy: conversations.sender_seen_at / receiver_seen_at
-- ---------------------------------------------------------------------
-- Same as migration 2026_10_08_000000_add_seen_at_to_conversations_table
-- (safe to run before or after `php artisan migrate`). Idempotent.
--
-- When each side last opened a product conversation: drives the
-- WhatsApp-style sent / seen ticks on chat messages. Conversations already
-- marked viewed are treated as seen. Small table - runs instantly.
-- =====================================================================

SET @sql := IF((SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'conversations' AND COLUMN_NAME = 'sender_seen_at') = 0,
  'ALTER TABLE `conversations` ADD COLUMN `sender_seen_at` TIMESTAMP NULL DEFAULT NULL',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql := IF((SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'conversations' AND COLUMN_NAME = 'receiver_seen_at') = 0,
  'ALTER TABLE `conversations` ADD COLUMN `receiver_seen_at` TIMESTAMP NULL DEFAULT NULL',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

UPDATE `conversations` SET `sender_seen_at` = NOW() WHERE `sender_viewed` = 1 AND `sender_seen_at` IS NULL;
UPDATE `conversations` SET `receiver_seen_at` = NOW() WHERE `receiver_viewed` = 1 AND `receiver_seen_at` IS NULL;
