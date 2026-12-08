-- =====================================================================
-- Deploy: cache.value -> LONGTEXT
-- ---------------------------------------------------------------------
-- Same as migration 2026_10_01_000000_widen_cache_value_to_longtext.
-- Cached category data (21k+ categories) serializes to 30+ MB, past
-- MEDIUMTEXT's 16 MB limit: MySQL truncates the write and the category /
-- product pages then fail to read it back. Re-running is harmless.
-- Also needs max_allowed_packet >= 64M on the MySQL server.
-- =====================================================================

ALTER TABLE `cache` MODIFY `value` LONGTEXT NOT NULL;
