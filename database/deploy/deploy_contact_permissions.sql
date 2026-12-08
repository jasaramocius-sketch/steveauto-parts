-- Grants the three contact-enquiry permissions to every role that can already
-- manage Website Setup (i.e. any role holding 'footer_setup').
--
-- Only needed when the admin user is NOT a "Super Admin" - Super Admin bypasses
-- permission checks entirely via Gate::before and needs nothing here.
--
-- Safe to run more than once.
--
-- IMPORTANT: after running this, clear the cache (admin "Clear Cache" button, or
-- `php artisan optimize:clear`). Spatie caches the permission registry, so the
-- new rows are ignored until that cache is flushed.

SET NAMES utf8mb4;

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`)
SELECT np.id, tgt.role_id
FROM `permissions` np
CROSS JOIN (
    SELECT DISTINCT rp.role_id
    FROM `role_has_permissions` rp
    JOIN `permissions` p ON p.id = rp.permission_id
    WHERE p.name = 'footer_setup'
) AS tgt
WHERE np.name IN ('view_contact_enquiries', 'reply_contact_enquiry', 'delete_contact_enquiry')
  AND NOT EXISTS (
      SELECT 1
      FROM (SELECT `permission_id`, `role_id` FROM `role_has_permissions`) x
      WHERE x.permission_id = np.id
        AND x.role_id = tgt.role_id
  );
