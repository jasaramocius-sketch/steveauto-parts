<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PolicyContentSeeder extends Seeder
{
    public function run()
    {
        $today = '2026-06-16';
        $brand = 'SteveAutoParts Inc.';
        $site  = 'SteveAutoParts.com';
        $email = 'support@steveautoparts.com';
        $phone = '(XXX) XXX-XXXX';
        $address = '[Your Address]';
        $state = 'Delaware';

        // Bake full URLs at seed time so inline policy links work regardless of subdirectory deployment.
        $urls = [
            'terms'   => url('/terms'),
            'privacy' => url('/privacy-policy'),
            'return'  => url('/return-policy'),
            'support' => url('/support-policy'),
        ];

        $policies = [
            'terms_conditions_page' => [
                'title'   => 'Terms & Conditions',
                'slug'    => 'terms',
                'content' => $this->termsContent($brand, $site, $email, $phone, $address, $state, $today, $urls),
            ],
            'privacy_policy_page' => [
                'title'   => 'Privacy Policy',
                'slug'    => 'privacy-policy',
                'content' => $this->privacyContent($brand, $site, $email, $phone, $address, $today, $urls),
            ],
            'return_policy_page' => [
                'title'   => 'Return Policy',
                'slug'    => 'return-policy',
                'content' => $this->returnContent($brand, $site, $email, $phone, $today, $urls),
            ],
            'support_policy_page' => [
                'title'   => 'Support Policy',
                'slug'    => 'support-policy',
                'content' => $this->supportContent($brand, $email, $phone, $today, $urls),
            ],
        ];

        foreach ($policies as $type => $data) {
            $page = DB::table('pages')->where('type', $type)->first();

            if ($page) {
                DB::table('pages')->where('id', $page->id)->update([
                    'title'      => $data['title'],
                    'slug'       => $data['slug'],
                    'content'    => $data['content'],
                    'updated_at' => now(),
                ]);
            } else {
                DB::table('pages')->insert([
                    'type'       => $type,
                    'title'      => $data['title'],
                    'slug'       => $data['slug'],
                    'content'    => $data['content'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $page = DB::table('pages')->where('type', $type)->first();
            }

            $translation = DB::table('page_translations')
                ->where('page_id', $page->id)
                ->where('lang', 'en')
                ->first();

            if ($translation) {
                DB::table('page_translations')->where('id', $translation->id)->update([
                    'title'      => $data['title'],
                    'content'    => $data['content'],
                    'updated_at' => now(),
                ]);
            } else {
                DB::table('page_translations')->insert([
                    'page_id'    => $page->id,
                    'title'      => $data['title'],
                    'content'    => $data['content'],
                    'lang'       => 'en',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $this->upsertSetting('widget_two', 'Customer Service', 'en');
        $this->upsertSetting('widget_two_labels', json_encode([
            'Terms & Conditions',
            'Privacy Policy',
            'Return Policy',
            'Support Policy',
        ]), 'en');
        $this->upsertSetting('widget_two_links', json_encode([
            '/terms',
            '/privacy-policy',
            '/return-policy',
            '/support-policy',
        ]), null);
        $this->upsertSetting('show_footer_widget_two', 'on', null);

        \Illuminate\Support\Facades\Artisan::call('cache:clear');
    }

    private function upsertSetting($type, $value, $lang)
    {
        $query = DB::table('business_settings')->where('type', $type);
        if ($lang !== null) {
            $query->where('lang', $lang);
        } else {
            $query->whereNull('lang');
        }
        $existing = $query->first();

        if ($existing) {
            DB::table('business_settings')->where('id', $existing->id)->update([
                'value'      => $value,
                'updated_at' => now(),
            ]);
        } else {
            DB::table('business_settings')->insert([
                'type'       => $type,
                'value'      => $value,
                'lang'       => $lang,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    // ---- Shared style helpers --------------------------------------------------
    private function h2($text)
    {
        return '<h2 class="fs-18 fw-700 mt-4 mb-3 text-dark border-bottom pb-2">' . $text . '</h2>';
    }
    private function p($text)
    {
        return '<p class="mb-3">' . $text . '</p>';
    }
    private function lead($text)
    {
        return '<p class="fs-15 text-secondary mb-4">' . $text . '</p>';
    }
    private function meta($text)
    {
        return '<p class="text-secondary fs-13 mb-4"><em>' . $text . '</em></p>';
    }
    private function ul($items)
    {
        $lis = '';
        foreach ($items as $i) { $lis .= '<li class="mb-2">' . $i . '</li>'; }
        return '<ul class="mb-3 pl-4">' . $lis . '</ul>';
    }
    private function ol($items)
    {
        $lis = '';
        foreach ($items as $i) { $lis .= '<li class="mb-2">' . $i . '</li>'; }
        return '<ol class="mb-3 pl-4">' . $lis . '</ol>';
    }
    private function link($url, $label)
    {
        return '<a href="' . $url . '" class="text-primary fw-600">' . $label . '</a>';
    }
    private function contactBlock($brand, $email, $phone, $address = null, $extra = null)
    {
        $items = ['<strong>' . $brand . '</strong>' . ($extra ? ' — ' . $extra : '')];
        $items[] = 'Email: ' . $email;
        $items[] = 'Phone: ' . $phone;
        if ($address) { $items[] = 'Address: ' . $address; }
        return $this->ul($items);
    }

    // ---- Policy contents -------------------------------------------------------
    private function termsContent($brand, $site, $email, $phone, $address, $state, $today, $urls)
    {
        $returnLink = $this->link($urls['return'], 'Return Policy');

        $html  = $this->lead('Welcome to ' . $site . '. These Terms &amp; Conditions ("Terms") govern your access to and use of the ' . $site . ' website and the purchase of automotive parts and related products from ' . $brand . ' By accessing the site, creating an account, or placing an order, you agree to be bound by these Terms. If you do not agree, please do not use the site.');

        $html .= $this->h2('1. Eligibility');
        $html .= $this->p('You must be at least 18 years of age and a legal resident of the United States to place an order on ' . $site . '. By using the site, you represent and warrant that you meet these requirements and that all information you provide is accurate and complete.');

        $html .= $this->h2('2. Account Registration');
        $html .= $this->p('Some features require you to create an account. You are responsible for maintaining the confidentiality of your account credentials and for all activity that occurs under your account. Notify us immediately at ' . $email . ' if you suspect any unauthorized use of your account.');

        $html .= $this->h2('3. Product Information &amp; Pricing');
        $html .= $this->p('We work hard to display accurate product information, images, and pricing. However, errors can occur. We reserve the right to correct any errors and to refuse or cancel any order placed for a product listed at an incorrect price, even after the order has been confirmed. If your payment has already been processed for an incorrect-price item and we cancel the order, we will refund you in full.');

        $html .= $this->h2('4. Fitment Disclaimer (Important)');
        $html .= $this->p('Auto parts must be matched to the correct year, make, model, engine, and trim of your vehicle. Although we provide fitment information as a guide, <strong>you are responsible for verifying that the part fits your vehicle before installation</strong>. Once a part has been installed, it is generally no longer eligible for return (see our ' . $returnLink . '). When in doubt, consult a qualified mechanic or contact us at ' . $email . ' before installing.');

        $html .= $this->h2('5. Orders, Payment &amp; Cancellation');
        $html .= $this->ul([
            'All orders are subject to acceptance by ' . $brand . '. Receipt of an order confirmation email does not constitute acceptance.',
            'We accept major credit/debit cards and other payment methods listed at checkout. You authorize us to charge the payment method you provide for the full order amount, including taxes and shipping.',
            'You may request cancellation of an order before it has shipped by contacting ' . $email . '. Once an order has shipped, it must be handled through our Return Policy.',
            'We reserve the right to refuse or cancel any order for any reason, including suspected fraud or violation of these Terms.',
        ]);

        $html .= $this->h2('6. Shipping &amp; Delivery');
        $html .= $this->p('We ship to addresses within the contiguous United States. Estimated delivery times are provided at checkout and are not guaranteed. Title and risk of loss pass to you upon delivery to the carrier. If a package arrives damaged, contact us within 48 hours so we can file a carrier claim on your behalf.');

        $html .= $this->h2('7. Returns &amp; Refunds');
        $html .= $this->p('Returns are handled under our ' . $returnLink . ', which is incorporated into these Terms by reference. Please review it before placing an order.');

        $html .= $this->h2('8. Warranties');
        $html .= $this->p('Products sold on ' . $site . ' are covered by the manufacturer\'s warranty, if any. Except as expressly stated, ' . $brand . ' disclaims all other warranties, express or implied, including without limitation any implied warranty of merchantability or fitness for a particular purpose, to the fullest extent permitted by law.');

        $html .= $this->h2('9. Prohibited Uses');
        $html .= $this->p('You agree not to use the site to: (a) violate any law or regulation; (b) infringe the rights of others; (c) submit false, misleading, or fraudulent information; (d) attempt to gain unauthorized access to any part of the site; or (e) use any automated means (bots, scrapers, etc.) to access the site without our prior written consent.');

        $html .= $this->h2('10. Intellectual Property');
        $html .= $this->p('All content on ' . $site . ', including text, graphics, logos, images, and software, is the property of ' . $brand . ' or its licensors and is protected by U.S. and international copyright, trademark, and other intellectual property laws. You may not reproduce, distribute, modify, or create derivative works without our prior written consent.');

        $html .= $this->h2('11. Third-Party Links');
        $html .= $this->p('Our site may contain links to third-party websites. We are not responsible for the content, privacy practices, or accuracy of any third-party site. Linking to a third-party site is at your own risk.');

        $html .= $this->h2('12. Limitation of Liability');
        $html .= $this->p('To the fullest extent permitted by law, ' . $brand . ' and its officers, employees, and agents shall not be liable for any indirect, incidental, special, consequential, or punitive damages — including lost profits, lost data, or damage to your vehicle resulting from improper installation — arising out of or related to your use of the site or any product purchased from us. Our total liability for any claim shall not exceed the amount you paid for the product giving rise to the claim.');

        $html .= $this->h2('13. Indemnification');
        $html .= $this->p('You agree to indemnify and hold harmless ' . $brand . ' from any claim, damage, loss, liability, or expense (including reasonable attorneys\' fees) arising out of your violation of these Terms or your misuse of any product purchased from us.');

        $html .= $this->h2('14. Governing Law');
        $html .= $this->p('These Terms are governed by the laws of the State of ' . $state . ', without regard to its conflict-of-laws principles. Any dispute arising under these Terms shall be brought exclusively in the state or federal courts located in ' . $state . ', and you consent to the jurisdiction of those courts.');

        $html .= $this->h2('15. Changes to These Terms');
        $html .= $this->p('We may update these Terms from time to time. Your continued use of the site after changes are posted constitutes your acceptance of the updated Terms.');

        $html .= $this->h2('16. Contact Us');
        $html .= $this->p('If you have questions about these Terms, please contact us:');
        $html .= $this->contactBlock($brand, $email, $phone, $address);

        return $html;
    }

    private function privacyContent($brand, $site, $email, $phone, $address, $today, $urls)
    {
        $html  = $this->lead($brand . ' respects your privacy. This Privacy Policy explains what personal information we collect when you use ' . $site . ', how we use it, when we share it, and the choices and rights you have. By using the site, you agree to the practices described below.');

        $html .= $this->h2('1. Information We Collect');
        $html .= $this->p('We collect the following categories of information:');
        $html .= $this->ul([
            '<strong>Information you give us directly</strong> — name, shipping and billing address, email address, phone number, vehicle information (year/make/model), order history, and customer support communications.',
            '<strong>Payment information</strong> — credit/debit card numbers and billing details. Card numbers are processed by our PCI-compliant payment processor and are not stored on our servers.',
            '<strong>Information collected automatically</strong> — IP address, device type, browser, operating system, referring URL, pages viewed, time spent, and clickstream data.',
            '<strong>Cookies &amp; tracking</strong> — see Section 4 below.',
        ]);

        $html .= $this->h2('2. How We Use Your Information');
        $html .= $this->ul([
            'To process and fulfill your orders (including shipping, payment, and customer service)',
            'To create and manage your account',
            'To send order confirmations, shipping notifications, and other transactional emails',
            'To provide customer support and respond to your inquiries',
            'To send marketing emails (you can opt out at any time)',
            'To detect and prevent fraud, unauthorized access, and other illegal activity',
            'To improve our website, products, and services',
            'To comply with legal obligations',
        ]);

        $html .= $this->h2('3. How We Share Your Information');
        $html .= $this->p('We share personal information only as described below — we do not sell your personal information for profit.');
        $html .= $this->ul([
            '<strong>Service providers</strong> — payment processors, shipping carriers (UPS, FedEx, USPS), email delivery providers, analytics providers, and IT/hosting providers, all under contractual obligations to protect your information.',
            '<strong>Legal compliance</strong> — when required by law, subpoena, court order, or to protect our rights, property, or safety.',
            '<strong>Business transfers</strong> — in the event of a merger, acquisition, or sale of assets, your information may be transferred as part of that transaction.',
        ]);

        $html .= $this->h2('4. Cookies &amp; Tracking Technologies');
        $html .= $this->p('We use cookies and similar technologies for essential site functionality (shopping cart, login session), preferences, analytics, and marketing. We use <strong>Google Analytics</strong> to understand how visitors use our site. You can opt out of Google Analytics by installing the <a href="https://tools.google.com/dlpage/gaoptout" class="text-primary fw-600" target="_blank" rel="noopener">Google Analytics Opt-Out Browser Add-on</a>. Most browsers also allow you to refuse cookies or alert you when cookies are being sent — refer to your browser\'s help section for instructions.');

        $html .= $this->h2('5. Your California Privacy Rights (CCPA / CPRA)');
        $html .= $this->p('If you are a California resident, the California Consumer Privacy Act and California Privacy Rights Act give you the following rights:');
        $html .= $this->ul([
            '<strong>Right to know</strong> — request disclosure of the personal information we have collected about you in the last 12 months.',
            '<strong>Right to delete</strong> — request deletion of your personal information, subject to certain exceptions.',
            '<strong>Right to correct</strong> — request correction of inaccurate personal information.',
            '<strong>Right to opt out of "sale" or "sharing"</strong> — we do not sell personal information, but you may exercise this right by contacting us.',
            '<strong>Right to non-discrimination</strong> — we will not discriminate against you for exercising any of these rights.',
        ]);
        $html .= $this->p('To exercise these rights, email us at ' . $email . ' with "California Privacy Request" in the subject line. We will verify your identity before responding.');

        $html .= $this->h2('6. Children\'s Privacy (COPPA)');
        $html .= $this->p('Our site is not directed to children under the age of 13, and we do not knowingly collect personal information from children under 13. If we learn that we have collected information from a child under 13, we will delete it promptly. Parents who believe their child has provided personal information may contact us at ' . $email . '.');

        $html .= $this->h2('7. Data Security');
        $html .= $this->p('We use industry-standard security measures — including SSL/TLS encryption in transit, restricted access to personal information, and regular security reviews — to protect your information. However, no method of transmission over the internet or electronic storage is 100% secure, and we cannot guarantee absolute security.');

        $html .= $this->h2('8. Data Retention');
        $html .= $this->p('We retain your personal information for as long as needed to provide our services, comply with legal obligations, resolve disputes, and enforce our agreements. When information is no longer needed, we delete or anonymize it.');

        $html .= $this->h2('9. Marketing Opt-Out');
        $html .= $this->p('You may unsubscribe from marketing emails at any time by clicking the "unsubscribe" link in any marketing email we send, or by emailing us at ' . $email . '. Transactional emails (order confirmations, shipping notices, etc.) will continue regardless of marketing preferences.');

        $html .= $this->h2('10. Changes to This Policy');
        $html .= $this->p('We may update this Privacy Policy from time to time. Material changes may also be communicated by email or a prominent notice on the site.');

        $html .= $this->h2('11. Contact Us');
        $html .= $this->p('Questions or requests about this Privacy Policy? Reach us at:');
        $html .= $this->contactBlock($brand, $email, $phone, $address, 'Attn: Privacy Officer');

        return $html;
    }

    private function returnContent($brand, $site, $email, $phone, $today, $urls)
    {
        $html  = $this->lead('We want you to be satisfied with every order from ' . $site . '. If a product isn\'t right for you, you may return most items within <strong>30 days</strong> of delivery, subject to the conditions below. Please read carefully — automotive parts have special return rules.');

        $html .= $this->h2('1. Return Window');
        $html .= $this->p('You have <strong>30 days from the delivery date</strong> to request a return. Requests submitted after 30 days will not be accepted, except for defective items covered by a manufacturer warranty (see Section 5).');

        $html .= $this->h2('2. Condition Requirements');
        $html .= $this->p('To be eligible for a return, the item must be:');
        $html .= $this->ul([
            'Unused and uninstalled',
            'In its original packaging with all included hardware, manuals, and accessories',
            'Free of scratches, paint, fluids, dirt, or any signs of installation attempt',
            'Accompanied by a Return Merchandise Authorization (RMA) number (see Section 7)',
        ]);
        $html .= $this->p('Items returned that do not meet these conditions may be refused or subject to a higher restocking fee.');

        $html .= $this->h2('3. Non-Returnable Items');
        $html .= $this->p('The following items <strong>cannot be returned</strong> under any circumstances except manufacturer defect:');
        $html .= $this->ul([
            'Electrical parts — sensors, relays, switches, ECUs, ignition modules, alternators (once installed)',
            'Special-order or made-to-order parts',
            'Items marked "Final Sale" or "Non-Returnable" on the product page',
            'Gaskets, seals, or fluids once the package has been opened',
            'Installed parts, even if installed incorrectly',
            'Parts with broken security tags or removed labels',
        ]);

        $html .= $this->h2('4. Core Charges &amp; Core Returns');
        $html .= $this->p('Certain rebuilt or remanufactured parts (alternators, starters, brake calipers, master cylinders, etc.) carry a <strong>core charge</strong> — a refundable deposit included at purchase to encourage you to return the old part for remanufacturing.');
        $html .= $this->ul([
            'Return the old core within <strong>30 days of delivery</strong> in the original packaging that the new part came in.',
            'The core must be the same part number, complete (no missing components), and rebuildable (not cracked, burned, or beyond repair).',
            'Core refunds are issued to your original payment method once we receive and inspect the core.',
        ]);

        $html .= $this->h2('5. Defective Items &amp; Warranty Claims');
        $html .= $this->p('If an item arrives defective or fails within the manufacturer\'s warranty period:');
        $html .= $this->ul([
            'Contact us at ' . $email . ' within 48 hours of discovering the defect.',
            'Provide your order number, photos of the issue, and a brief description of the problem.',
            'We will help you process the manufacturer\'s warranty claim and arrange a replacement or refund.',
            'Defective items are not subject to restocking fees, and we cover return shipping.',
        ]);

        $html .= $this->h2('6. Restocking Fee');
        $html .= $this->p('A <strong>15% restocking fee</strong> applies to all non-defective returns. This fee covers inspection, repackaging, and reshelving costs. The restocking fee is waived if the return is due to our error (wrong item shipped, item damaged in transit reported within 48 hours, etc.).');

        $html .= $this->h2('7. How to Return an Item');
        $html .= $this->ol([
            'Email ' . $email . ' or call ' . $phone . ' with your order number and the reason for return.',
            'We will issue a Return Merchandise Authorization (RMA) number and provide return shipping instructions.',
            'Pack the item securely in its original packaging. Write the RMA number clearly on the outside of the package — packages without an RMA number may be refused.',
            'Ship the package using a trackable carrier. We recommend insurance for valuable items.',
        ]);
        $html .= $this->p('<strong>Do not return items without an RMA.</strong> Unauthorized returns may be refused or significantly delayed.');

        $html .= $this->h2('8. Return Shipping Costs');
        $html .= $this->p('You are responsible for return shipping costs unless the return is the result of our error (wrong item, defective, or damaged in transit). Original shipping charges are non-refundable.');

        $html .= $this->h2('9. Refund Processing');
        $html .= $this->p('Once we receive and inspect the returned item, refunds are processed to your original payment method within <strong>5–10 business days</strong>. Your bank or card issuer may take an additional 2–5 business days to post the refund.');

        $html .= $this->h2('10. Exchanges');
        $html .= $this->p('We do not process direct exchanges. To exchange an item, return the original (under the rules above) and place a new order for the correct part. This ensures the fastest delivery of your replacement.');

        $html .= $this->h2('11. Contact Us');
        $html .= $this->p('Questions about a return? We\'re happy to help:');
        $html .= $this->contactBlock($brand, $email, $phone, null, 'Returns Department');

        return $html;
    }

    private function supportContent($brand, $email, $phone, $today, $urls)
    {
        $html  = $this->lead('At ' . $brand . ', customer support is a core part of what we do. This policy explains how to reach us, when we\'re available, how long we take to respond, and what kinds of issues we can help with.');

        $html .= $this->h2('1. How to Reach Us');
        $html .= $this->ul([
            '<strong>Email:</strong> ' . $email . ' — best for non-urgent questions, order status, returns, and warranty claims',
            '<strong>Phone:</strong> ' . $phone . ' — best for urgent issues, fitment questions before purchase, and account problems',
            '<strong>Contact form:</strong> available on our website',
        ]);

        $html .= $this->h2('2. Business Hours');
        $html .= $this->p('Our support team is available:');
        $html .= $this->ul([
            '<strong>Monday – Friday:</strong> 9:00 AM – 6:00 PM Eastern Time (ET)',
            '<strong>Saturday – Sunday:</strong> Closed',
            '<strong>U.S. Federal Holidays:</strong> Closed — including New Year\'s Day, Martin Luther King Jr. Day, Presidents\' Day, Memorial Day, Juneteenth, Independence Day, Labor Day, Columbus Day, Veterans Day, Thanksgiving Day (and the Friday after), and Christmas Day',
        ]);
        $html .= $this->p('Messages received outside business hours will be addressed on the next business day.');

        $html .= $this->h2('3. Response Times');
        $html .= $this->p('We aim to respond to all inquiries within the following targets, measured in business hours (not calendar hours):');
        $html .= $this->ul([
            '<strong>Phone calls during business hours:</strong> answered immediately or returned same day',
            '<strong>Email inquiries:</strong> within 24 business hours',
            '<strong>Return / warranty requests:</strong> within 48 business hours',
            '<strong>Complex fitment or technical questions:</strong> up to 3 business days (we may consult the manufacturer)',
        ]);

        $html .= $this->h2('4. What We Can Help With');
        $html .= $this->ul([
            'Order status, tracking, and shipping questions',
            'Order changes or cancellations (before the item has shipped)',
            'Product fitment verification using your vehicle\'s year/make/model/engine/trim',
            'Product specifications and compatibility',
            'Returns, refunds, and warranty claims',
            'Core charges and core returns',
            'Account and payment issues',
            'Billing questions',
        ]);

        $html .= $this->h2('5. What We Cannot Help With');
        $html .= $this->p('Our team consists of parts specialists, not certified mechanics. For your safety, we do not provide:');
        $html .= $this->ul([
            '<strong>Installation guidance</strong> — please consult a qualified ASE-certified mechanic or your vehicle\'s service manual',
            '<strong>Mechanical diagnosis</strong> — we cannot diagnose what is wrong with your vehicle over the phone',
            '<strong>Repair recommendations</strong> — your local repair shop is best equipped to assess your vehicle',
            '<strong>Labor / installation pricing</strong> — varies by region and shop',
        ]);
        $html .= $this->p('If you are unsure whether a part is right for your vehicle, contact us <em>before</em> placing the order. We\'re happy to verify fitment.');

        $html .= $this->h2('6. Escalation');
        $html .= $this->p('If your issue isn\'t resolved to your satisfaction at the first level, please reply to your existing support thread and ask for escalation. A senior support representative will review your case and respond within 2 business days.');

        $html .= $this->h2('7. Documentation We May Need');
        $html .= $this->p('To resolve certain issues quickly, please be ready to provide:');
        $html .= $this->ul([
            'Your order number (begins with #)',
            'Vehicle year, make, model, engine size, and trim',
            'Photos of the part in question (for damage, defects, or wrong-item claims)',
            'VIN (Vehicle Identification Number) for accurate fitment lookup',
        ]);

        $html .= $this->h2('8. Feedback');
        $html .= $this->p('We\'re always working to improve. If you\'ve had a great (or not-so-great) support experience, let us know at ' . $email . '. Your feedback helps us serve you better.');

        $html .= $this->h2('9. Contact Us');
        $html .= $this->ul([
            '<strong>' . $brand . '</strong> — Customer Support',
            'Email: ' . $email,
            'Phone: ' . $phone,
            'Hours: Monday – Friday, 9:00 AM – 6:00 PM ET',
        ]);

        return $html;
    }
}
