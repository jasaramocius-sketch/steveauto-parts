-- Contact Us + About Us deployment script
-- Safe to run more than once.

SET NAMES utf8mb4;

-- 1. Footer INFORMATION menu (labels are per-language, links are not)
UPDATE business_settings SET value = 'Information' WHERE type = 'widget_one' AND lang = 'en';
UPDATE business_settings SET value = '["About Us","Flash Sale","Blogs","Contact Us"]' WHERE type = 'widget_one_labels' AND lang = 'en';
UPDATE business_settings SET value = '["\\/about-us","\\/flash-deals","\\/blog","\\/contact-us"]' WHERE type = 'widget_one_links' ORDER BY id LIMIT 1;

-- 2. Contact email (edit later in Admin > Website Setup > Footer)
UPDATE business_settings SET value = 'support@steveautoparts.com' WHERE type = 'contact_email' ORDER BY id LIMIT 1;

-- 3. About Us page - skipped if the slug already exists
SET @content = '<p class=\"fs-15 text-secondary mb-4\">SteveAutoParts is an online store for replacement and performance auto parts. We help drivers, DIY mechanics and independent workshops find the exact part that fits their vehicle — without guesswork and without overpaying.</p><h2 class=\"fs-18 fw-700 mt-4 mb-3 text-dark border-bottom pb-2\">What We Do</h2><p class=\"mb-3\">We stock parts across every major system of the vehicle — engine and cooling, brakes and suspension, electrical and sensors, filters and fluids, body and lighting, and interior accessories. Our catalogue covers a wide range of makes and models, and our vehicle finder lets you narrow the catalogue down to parts that fit your exact year, make and model.</p><h2 class=\"fs-18 fw-700 mt-4 mb-3 text-dark border-bottom pb-2\">Why Shop With Us</h2><ul class=\"mb-3 pl-4\"><li class=\"mb-2\"><strong>Fitment first.</strong> Use the vehicle finder to filter the catalogue to parts that match your car, so you order the right part the first time.</li><li class=\"mb-2\"><strong>Genuine and quality-tested parts.</strong> We source from established OE and aftermarket manufacturers.</li><li class=\"mb-2\"><strong>Clear pricing.</strong> The price you see on the product page is the price you pay — core charges and shipping are shown before checkout.</li><li class=\"mb-2\"><strong>Straightforward returns.</strong> Most items can be returned within 30 days. See our Return Policy for the full details.</li><li class=\"mb-2\"><strong>Real support.</strong> If you are not sure which part you need, contact us and we will help you identify it.</li></ul><h2 class=\"fs-18 fw-700 mt-4 mb-3 text-dark border-bottom pb-2\">How Ordering Works</h2><ol class=\"mb-3 pl-4\"><li class=\"mb-2\">Search by part name or part number, or use the vehicle finder to filter by your make and model.</li><li class=\"mb-2\">Check the fitment notes and specifications on the product page.</li><li class=\"mb-2\">Add to cart and check out securely.</li><li class=\"mb-2\">Track your order from your account, or from the Track Order page using your order code.</li></ol><h2 class=\"fs-18 fw-700 mt-4 mb-3 text-dark border-bottom pb-2\">Talk To Us</h2><p class=\"mb-3\">Questions about a part, an order, or a return? Our team is here to help. Visit our <a href=\"/contact-us\">Contact Us</a> page and send us a message — we reply within one business day.</p>';

INSERT INTO pages (type, title, slug, content, meta_title, meta_description, created_at, updated_at)
SELECT 'custom_page', 'About Us', 'about-us', @content, 'About Us | SteveAutoParts', 'Learn about SteveAutoParts - an online store for replacement and performance auto parts, with fitment-checked listings and straightforward returns.', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM pages WHERE slug = 'about-us');

INSERT INTO page_translations (page_id, title, content, lang, created_at, updated_at)
SELECT p.id, 'About Us', @content, 'en', NOW(), NOW() FROM pages p
WHERE p.slug = 'about-us'
  AND NOT EXISTS (SELECT 1 FROM page_translations t WHERE t.page_id = p.id AND t.lang = 'en');
