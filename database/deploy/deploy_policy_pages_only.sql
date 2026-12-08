-- Policy pages only: Terms & Conditions, Privacy Policy, Return Policy,
-- Support Policy.
--
-- Removes the placeholder Phone / Address lines and points each page at the
-- contact form. Touches nothing else - no settings, no About Us, no tables
-- other than `pages` and `page_translations`.
--
-- Safe to run more than once; a second pass changes nothing.
--
-- Both tables are updated on purpose: the storefront renders the translated
-- copy, so updating only `pages` would leave the old text on screen.

SET NAMES utf8mb4;

-- ---------------------------------------------------------------------------
-- 1. Drop the placeholder "Phone: (XXX) XXX-XXXX" line
-- ---------------------------------------------------------------------------
UPDATE `pages`
SET `content` = REPLACE(`content`, '<li class="mb-2">Phone: (XXX) XXX-XXXX</li>', ''),
    `updated_at` = NOW()
WHERE `slug` IN ('terms', 'privacy-policy', 'return-policy', 'support-policy');

UPDATE `page_translations` t JOIN `pages` p ON p.`id` = t.`page_id`
SET t.`content` = REPLACE(t.`content`, '<li class="mb-2">Phone: (XXX) XXX-XXXX</li>', ''),
    t.`updated_at` = NOW()
WHERE p.`slug` IN ('terms', 'privacy-policy', 'return-policy', 'support-policy');

-- ---------------------------------------------------------------------------
-- 2. Drop the placeholder "Address: [Your Address]" line
--    (only Terms and Privacy carry this one)
-- ---------------------------------------------------------------------------
UPDATE `pages`
SET `content` = REPLACE(`content`, '<li class="mb-2">Address: [Your Address]</li>', ''),
    `updated_at` = NOW()
WHERE `slug` IN ('terms', 'privacy-policy');

UPDATE `page_translations` t JOIN `pages` p ON p.`id` = t.`page_id`
SET t.`content` = REPLACE(t.`content`, '<li class="mb-2">Address: [Your Address]</li>', ''),
    t.`updated_at` = NOW()
WHERE p.`slug` IN ('terms', 'privacy-policy');

-- ---------------------------------------------------------------------------
-- 3. Return Policy repeats the placeholder inline, mid-sentence
-- ---------------------------------------------------------------------------
UPDATE `pages`
SET `content` = REPLACE(`content`,
        'Email support@steveautoparts.com or call (XXX) XXX-XXXX with your order number and the reason for return.',
        'Email support@steveautoparts.com with your order number and the reason for return.'),
    `updated_at` = NOW()
WHERE `slug` = 'return-policy';

UPDATE `page_translations` t JOIN `pages` p ON p.`id` = t.`page_id`
SET t.`content` = REPLACE(t.`content`,
        'Email support@steveautoparts.com or call (XXX) XXX-XXXX with your order number and the reason for return.',
        'Email support@steveautoparts.com with your order number and the reason for return.'),
    t.`updated_at` = NOW()
WHERE p.`slug` = 'return-policy';

-- ---------------------------------------------------------------------------
-- 4. Support Policy lists Phone as a support channel. Swapped for the contact
--    form so the "How to Reach Us" list keeps two entries instead of one.
-- ---------------------------------------------------------------------------
UPDATE `pages`
SET `content` = REPLACE(`content`,
        '<li class="mb-2"><strong>Phone:</strong> (XXX) XXX-XXXX — best for urgent issues, fitment questions before purchase, and account problems</li>',
        '<li class="mb-2"><strong>Contact form:</strong> our <a href="contact-us" class="fw-600">online contact form</a> — best for fitment questions before purchase and account problems</li>'),
    `updated_at` = NOW()
WHERE `slug` = 'support-policy';

UPDATE `page_translations` t JOIN `pages` p ON p.`id` = t.`page_id`
SET t.`content` = REPLACE(t.`content`,
        '<li class="mb-2"><strong>Phone:</strong> (XXX) XXX-XXXX — best for urgent issues, fitment questions before purchase, and account problems</li>',
        '<li class="mb-2"><strong>Contact form:</strong> our <a href="contact-us" class="fw-600">online contact form</a> — best for fitment questions before purchase and account problems</li>'),
    t.`updated_at` = NOW()
WHERE p.`slug` = 'support-policy';

-- ---------------------------------------------------------------------------
-- 5. Strip the hardcoded dev host out of internal links.
--    The Terms page links to the Return Policy as
--    http://192.168.130.37/autoparts/return-policy - the dev box - so on the
--    live site that link sends visitors to an unreachable private address.
--    Removing the prefix leaves a relative href, which resolves correctly both
--    under the local /autoparts subdirectory and at the live domain root.
-- ---------------------------------------------------------------------------
UPDATE `pages`
SET `content` = REPLACE(REPLACE(`content`,
        'http://192.168.130.37/autoparts/', ''),
        'https://192.168.130.37/autoparts/', ''),
    `updated_at` = NOW()
WHERE `slug` IN ('terms', 'privacy-policy', 'return-policy', 'support-policy');

UPDATE `page_translations` t JOIN `pages` p ON p.`id` = t.`page_id`
SET t.`content` = REPLACE(REPLACE(t.`content`,
        'http://192.168.130.37/autoparts/', ''),
        'https://192.168.130.37/autoparts/', ''),
    t.`updated_at` = NOW()
WHERE p.`slug` IN ('terms', 'privacy-policy', 'return-policy', 'support-policy');

-- ---------------------------------------------------------------------------
-- 6. Closing line on each page pointing at the contact form.
--    Relative href on purpose: the store runs under a subdirectory locally and
--    at the domain root live, so "/contact-us" would only work in one of them.
--    Guarded on the sentence itself so re-running never appends twice.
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
