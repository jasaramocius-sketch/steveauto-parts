-- Global SEO settings + policy page contact cleanup.
--
-- Run AFTER deploy_contact_us.sql and after the contact_enquiries migrations.
-- Safe to run more than once - every statement is written to be a no-op on a
-- second pass.
--
-- NOT covered here: the login / registration side panels. Those JPGs live in
-- public/uploads, which is gitignored, so upload them through
-- Admin > Website Setup > Appearance instead.

SET NAMES utf8mb4;

-- ---------------------------------------------------------------------------
-- 1. Global SEO (Admin > Website Setup > Appearance > Global SEO)
-- ---------------------------------------------------------------------------
UPDATE `business_settings`
SET `value` = 'Auto Parts for Every Make & Model | SteveAutoPartsInc.'
WHERE `type` = 'meta_title' ORDER BY `id` LIMIT 1;

UPDATE `business_settings`
SET `value` = 'Shop 33,000+ genuine and aftermarket auto parts. Find brake, engine, suspension and cooling parts by year, make and model, with fast delivery and easy returns.'
WHERE `type` = 'meta_description' ORDER BY `id` LIMIT 1;

UPDATE `business_settings`
SET `value` = 'auto parts, car parts, spare parts, replacement parts, brake pads, brake rotors, engine parts, suspension parts, radiator, water pump, filters, car parts by make and model, auto parts online, SteveAutoParts'
WHERE `type` = 'meta_keywords' ORDER BY `id` LIMIT 1;

-- ---------------------------------------------------------------------------
-- 2. Meta image -> the logo shipped in public/assets/img (deploys with git)
-- ---------------------------------------------------------------------------
INSERT INTO `uploads` (`file_original_name`, `file_name`, `user_id`, `file_size`, `extension`, `type`, `created_at`, `updated_at`)
SELECT 'steve_autoparts_logo', 'assets/img/steve_autoparts_logo.jpg', NULL, 110803, 'jpg', 'image', NOW(), NOW() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `uploads` u WHERE u.`file_name` = 'assets/img/steve_autoparts_logo.jpg');

UPDATE `business_settings`
SET `value` = (SELECT `id` FROM `uploads` WHERE `file_name` = 'assets/img/steve_autoparts_logo.jpg' LIMIT 1)
WHERE `type` = 'meta_image' ORDER BY `id` LIMIT 1;

-- ---------------------------------------------------------------------------
-- 3. Policy pages: drop the placeholder Phone / Address lines
--    Applied to `pages` and `page_translations` - the frontend reads the
--    translated copy, so missing one leaves the old text visible.
-- ---------------------------------------------------------------------------
UPDATE `pages` SET `content` = REPLACE(`content`, '<li class="mb-2">Phone: (XXX) XXX-XXXX</li>', ''), `updated_at` = NOW()
WHERE `slug` IN ('terms', 'privacy-policy', 'return-policy', 'support-policy');

UPDATE `page_translations` t JOIN `pages` p ON p.`id` = t.`page_id`
SET t.`content` = REPLACE(t.`content`, '<li class="mb-2">Phone: (XXX) XXX-XXXX</li>', ''), t.`updated_at` = NOW()
WHERE p.`slug` IN ('terms', 'privacy-policy', 'return-policy', 'support-policy');

UPDATE `pages` SET `content` = REPLACE(`content`, '<li class="mb-2">Address: [Your Address]</li>', ''), `updated_at` = NOW()
WHERE `slug` IN ('terms', 'privacy-policy');

UPDATE `page_translations` t JOIN `pages` p ON p.`id` = t.`page_id`
SET t.`content` = REPLACE(t.`content`, '<li class="mb-2">Address: [Your Address]</li>', ''), t.`updated_at` = NOW()
WHERE p.`slug` IN ('terms', 'privacy-policy');

-- Return policy repeats the placeholder inline, mid-sentence
UPDATE `pages` SET `content` = REPLACE(`content`,
    'Email support@steveautoparts.com or call (XXX) XXX-XXXX with your order number and the reason for return.',
    'Email support@steveautoparts.com with your order number and the reason for return.'), `updated_at` = NOW()
WHERE `slug` = 'return-policy';

UPDATE `page_translations` t JOIN `pages` p ON p.`id` = t.`page_id`
SET t.`content` = REPLACE(t.`content`,
    'Email support@steveautoparts.com or call (XXX) XXX-XXXX with your order number and the reason for return.',
    'Email support@steveautoparts.com with your order number and the reason for return.'), t.`updated_at` = NOW()
WHERE p.`slug` = 'return-policy';

-- Support policy lists Phone as a support channel; swap it for the form so the
-- list keeps its meaning instead of dropping to a single entry
UPDATE `pages` SET `content` = REPLACE(`content`,
    '<li class="mb-2"><strong>Phone:</strong> (XXX) XXX-XXXX — best for urgent issues, fitment questions before purchase, and account problems</li>',
    '<li class="mb-2"><strong>Contact form:</strong> our <a href="contact-us" class="fw-600">online contact form</a> — best for fitment questions before purchase and account problems</li>'), `updated_at` = NOW()
WHERE `slug` = 'support-policy';

UPDATE `page_translations` t JOIN `pages` p ON p.`id` = t.`page_id`
SET t.`content` = REPLACE(t.`content`,
    '<li class="mb-2"><strong>Phone:</strong> (XXX) XXX-XXXX — best for urgent issues, fitment questions before purchase, and account problems</li>',
    '<li class="mb-2"><strong>Contact form:</strong> our <a href="contact-us" class="fw-600">online contact form</a> — best for fitment questions before purchase and account problems</li>'), t.`updated_at` = NOW()
WHERE p.`slug` = 'support-policy';

-- ---------------------------------------------------------------------------
-- 4. Point every policy page at the contact form (appended once)
--    Relative href on purpose: the store runs under a subdirectory locally and
--    at the domain root live, so "/contact-us" would only work in one of them.
-- ---------------------------------------------------------------------------
UPDATE `pages`
SET `content` = CONCAT(`content`, '<p class="mb-3">Prefer to write to us? Use our <a href="contact-us" class="fw-600">contact form</a> and we will reply within one business day.</p>'),
    `updated_at` = NOW()
WHERE `slug` IN ('terms', 'privacy-policy', 'return-policy', 'support-policy')
  AND `content` NOT LIKE '%Prefer to write to us?%';

UPDATE `page_translations` t JOIN `pages` p ON p.`id` = t.`page_id`
SET t.`content` = CONCAT(t.`content`, '<p class="mb-3">Prefer to write to us? Use our <a href="contact-us" class="fw-600">contact form</a> and we will reply within one business day.</p>'),
    t.`updated_at` = NOW()
WHERE p.`slug` IN ('terms', 'privacy-policy', 'return-policy', 'support-policy')
  AND t.`content` NOT LIKE '%Prefer to write to us?%';

-- ---------------------------------------------------------------------------
-- 5. About Us: absolute -> relative contact link, same subdirectory reason
-- ---------------------------------------------------------------------------
UPDATE `pages` SET `content` = REPLACE(`content`, 'href="/contact-us"', 'href="contact-us"'), `updated_at` = NOW()
WHERE `slug` = 'about-us';

UPDATE `page_translations` t JOIN `pages` p ON p.`id` = t.`page_id`
SET t.`content` = REPLACE(t.`content`, 'href="/contact-us"', 'href="contact-us"'), t.`updated_at` = NOW()
WHERE p.`slug` = 'about-us';
