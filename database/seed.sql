USE cakeouflage;

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE admin_action_logs;
TRUNCATE TABLE queue_jobs;
TRUNCATE TABLE reminders;
TRUNCATE TABLE automation_rules;
TRUNCATE TABLE communication_logs;
TRUNCATE TABLE communication_queue;
TRUNCATE TABLE whatsapp_template_mappings;
TRUNCATE TABLE whatsapp_template_approval_logs;
TRUNCATE TABLE whatsapp_template_sync_logs;
TRUNCATE TABLE whatsapp_template_buttons;
TRUNCATE TABLE whatsapp_template_variables;
TRUNCATE TABLE whatsapp_template_versions;
TRUNCATE TABLE whatsapp_templates;
TRUNCATE TABLE communication_templates;
TRUNCATE TABLE whatsapp_settings;
TRUNCATE TABLE smtp_settings;
TRUNCATE TABLE password_reset_tokens;
TRUNCATE TABLE auth_rate_limits;
TRUNCATE TABLE customer_tag_map;
TRUNCATE TABLE customer_tags;
TRUNCATE TABLE payment_status_history;
TRUNCATE TABLE payment_proofs;
TRUNCATE TABLE payments;
TRUNCATE TABLE invoice_items;
TRUNCATE TABLE invoices;
TRUNCATE TABLE customer_profiles;
TRUNCATE TABLE b2b_documents;
TRUNCATE TABLE b2b_order_items;
TRUNCATE TABLE b2b_orders;
TRUNCATE TABLE b2b_quote_items;
TRUNCATE TABLE b2b_quotes;
TRUNCATE TABLE b2b_price_lists;
TRUNCATE TABLE b2b_addresses;
TRUNCATE TABLE b2b_accounts;
TRUNCATE TABLE course_batches;
TRUNCATE TABLE courses;
TRUNCATE TABLE inquiries;
TRUNCATE TABLE pages;
TRUNCATE TABLE banners;
TRUNCATE TABLE reviews;
TRUNCATE TABLE order_items;
TRUNCATE TABLE orders;
TRUNCATE TABLE wishlist_items;
TRUNCATE TABLE wishlists;
TRUNCATE TABLE cart_items;
TRUNCATE TABLE carts;
TRUNCATE TABLE product_variants;
TRUNCATE TABLE product_images;
TRUNCATE TABLE products;
TRUNCATE TABLE categories;
TRUNCATE TABLE delivery_distance_slabs;
TRUNCATE TABLE delivery_pincodes;
TRUNCATE TABLE delivery_time_slots;
TRUNCATE TABLE coupons;
TRUNCATE TABLE user_addresses;
TRUNCATE TABLE admins;
TRUNCATE TABLE users;
TRUNCATE TABLE settings;
SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO admins (full_name, email, password_hash, role) VALUES
('Cakeouflage Super Admin', 'admin@cakeouflage.com', '$2b$10$hQhPzdlxQYQjmb0SHiwI6e2WcSWxVnM6rW6EuU0x3n4k7woQbkt7m', 'super_admin'),
('Cakeouflage Sales Manager', 'sales@cakeouflage.com', '$2b$10$hQhPzdlxQYQjmb0SHiwI6e2WcSWxVnM6rW6EuU0x3n4k7woQbkt7m', 'sales_manager');

INSERT INTO users (full_name, email, phone, password_hash, role) VALUES
('Retail User Demo', 'customer@cakeouflage.com', '9999990001', '$2b$10$hQhPzdlxQYQjmb0SHiwI6e2WcSWxVnM6rW6EuU0x3n4k7woQbkt7m', 'customer'),
('B2B User Demo', 'b2b@cakeouflage.com', '9999990002', '$2b$10$hQhPzdlxQYQjmb0SHiwI6e2WcSWxVnM6rW6EuU0x3n4k7woQbkt7m', 'b2b_user');

INSERT INTO customer_profiles (user_id, date_of_birth, anniversary_date, celebration_date, internal_note)
VALUES
((SELECT id FROM users WHERE email = 'customer@cakeouflage.com'), '1994-09-10', '2020-11-17', '2018-05-20', 'Prefers eggless options for family occasions.'),
((SELECT id FROM users WHERE email = 'b2b@cakeouflage.com'), '1989-02-24', NULL, NULL, 'Business contact for monthly gifting requirements.');

INSERT INTO customer_tags (tag_name, tag_slug) VALUES
('VIP', 'vip'),
('Corporate', 'corporate'),
('Reseller', 'reseller'),
('Birthday Lead', 'birthday-lead');

INSERT INTO customer_tag_map (user_id, tag_id)
VALUES
((SELECT id FROM users WHERE email = 'customer@cakeouflage.com'), (SELECT id FROM customer_tags WHERE tag_slug = 'birthday-lead')),
((SELECT id FROM users WHERE email = 'b2b@cakeouflage.com'), (SELECT id FROM customer_tags WHERE tag_slug = 'corporate'));

INSERT INTO categories (parent_id, category_type, name, slug, description, sort_order) VALUES
(NULL, 'core', 'Classic Cakes', 'classic-cakes', 'Classic celebration cakes', 1),
(NULL, 'core', 'Cheesecakes', 'cheesecakes', 'Creamy baked cheesecakes', 2),
(NULL, 'core', 'Dessert Cakes', 'dessert-cakes', 'Opera, mousse and dessert-led cakes', 3),
(NULL, 'core', 'Tart Cakes', 'tart-cakes', 'Modern tart-format cakes', 4),
(NULL, 'core', 'Tea Cakes / Travel Cakes', 'tea-travel-cakes', 'Travel-safe tea and loaf cakes', 5),
(NULL, 'occasion', 'Birthday Cakes', 'birthday-cakes', 'Birthday cake collection', 6),
(NULL, 'occasion', 'Anniversary Cakes', 'anniversary-cakes', 'Anniversary collection', 7),
(NULL, 'occasion', 'Baby Shower Cakes', 'baby-shower-cakes', 'Baby shower collection', 8),
(NULL, 'occasion', 'Engagement / Wedding Cakes', 'engagement-wedding-cakes', 'Wedding and engagement collection', 9),
(NULL, 'occasion', 'Pinata / Smash / Themed Cakes', 'pinata-smash-themed-cakes', 'Pinata, cake smash and themed cakes', 10),
(NULL, 'small_bakes', 'Brownies & Cookies', 'brownies-cookies', 'Brownies, cookies, mini bakes', 11),
(NULL, 'gifting', 'Gifting Hampers', 'gifting-hampers', 'Premium gifting hampers', 12),
(NULL, 'course', 'Cake Courses', 'cake-courses', 'Cake workshop offers', 13),
(NULL, 'b2b', 'B2B Bulk Catalog', 'b2b-bulk-catalog', 'Business and wholesale products', 14),
((SELECT id FROM categories WHERE slug = 'classic-cakes'), 'core', 'Chocolate', 'classic-chocolate', 'Chocolate classic cakes', 101),
((SELECT id FROM categories WHERE slug = 'classic-cakes'), 'core', 'Non Chocolate', 'classic-non-chocolate', 'Non chocolate classic cakes', 102),
((SELECT id FROM categories WHERE slug = 'cheesecakes'), 'core', 'Chocolate', 'cheesecake-chocolate', 'Chocolate cheesecakes', 103),
((SELECT id FROM categories WHERE slug = 'cheesecakes'), 'core', 'Non Chocolate', 'cheesecake-non-chocolate', 'Non chocolate cheesecakes', 104),
((SELECT id FROM categories WHERE slug = 'birthday-cakes'), 'occasion', 'Themed Cakes', 'birthday-themed', 'Themed birthday cakes', 105),
((SELECT id FROM categories WHERE slug = 'engagement-wedding-cakes'), 'occasion', 'Classic Tiered', 'wedding-classic-tiered', 'Classic tier wedding cakes', 106);

INSERT INTO delivery_distance_slabs (slab_label, min_km, max_km, delivery_fee, is_available) VALUES
('0-5 km', 0, 5, 60, 1),
('5-10 km', 5, 10, 90, 1),
('10-20 km', 10, 20, 150, 1),
('20-30 km', 20, 30, 240, 1),
('Above 30 km', 30, 100, 0, 0);

INSERT INTO delivery_pincodes (postal_code, area_name, approx_distance_km, is_serviceable, requires_manual_approval) VALUES
('422001', 'Nashik Road', 4.2, 1, 0),
('422002', 'Panchavati', 3.5, 1, 0),
('422003', 'Satpur', 8.0, 1, 0),
('422004', 'Cidco', 6.1, 1, 0),
('422005', 'Gangapur Road', 10.2, 1, 0),
('422006', 'Adgaon', 12.4, 1, 0),
('422007', 'Ambad', 14.8, 1, 0),
('422008', 'Nashik Outskirts', 24.6, 1, 0),
('422009', 'Regional Edge', 32.0, 0, 1);

INSERT INTO delivery_time_slots (slot_label, start_time, end_time, fulfilment_mode, is_same_day_allowed, sort_order) VALUES
('09:00 AM - 11:00 AM', '09:00:00', '11:00:00', 'both', 0, 1),
('11:00 AM - 01:00 PM', '11:00:00', '13:00:00', 'both', 1, 2),
('01:00 PM - 03:00 PM', '13:00:00', '15:00:00', 'both', 1, 3),
('03:00 PM - 05:00 PM', '15:00:00', '17:00:00', 'both', 1, 4),
('05:00 PM - 07:00 PM', '17:00:00', '19:00:00', 'both', 1, 5),
('07:00 PM - 09:00 PM', '19:00:00', '21:00:00', 'delivery', 0, 6);

INSERT INTO coupons (code, discount_type, discount_value, max_discount, min_order_amount, usage_limit, starts_at, ends_at, is_active) VALUES
('WELCOME10', 'percentage', 10, 250, 799, 1000, NOW(), DATE_ADD(NOW(), INTERVAL 365 DAY), 1),
('B2BBULK5', 'percentage', 5, 1500, 5000, 500, NOW(), DATE_ADD(NOW(), INTERVAL 365 DAY), 1);

INSERT INTO pages (title, slug, content, seo_title, seo_description) VALUES
('About Cakeouflage', 'about', 'Premium artisanal bakery from Nashik.', 'About Cakeouflage', 'Know our bakery story'),
('Privacy Policy', 'privacy-policy', 'Privacy content managed by admin.', 'Privacy Policy', 'Cakeouflage privacy information'),
('Terms & Conditions', 'terms', 'Terms content managed by admin.', 'Terms', 'Cakeouflage terms and conditions'),
('Shipping & Delivery Info', 'shipping-info', 'Delivery policy for Nashik and pickup.', 'Shipping Info', 'Delivery and pickup policy');

INSERT INTO courses (title, slug, short_description, description, modules, duration_text, mode, fee_amount, image_url, cta_label, cta_url) VALUES
('Beginner Cake Workshop', 'beginner-cake-workshop', 'Perfect for first-time bakers.', 'Hands-on practical class for beginner bakers.', 'Basics|Sponge|Frosting|Decoration', '2 Days', 'offline', 4500, '/assets/images/course-1.jpg', 'Enroll Now', '/course'),
('Festive Workshop Batch', 'festive-workshop-batch', 'Seasonal festive cake curriculum.', 'Festival-focused baking and decorating sessions.', 'Theme Design|Flavor Pairing|Packaging', '3 Days', 'offline', 6500, '/assets/images/course-2.jpg', 'Book Seat', '/course'),
('Professional Cake Basics', 'professional-cake-basics', 'For aspiring professional bakers.', 'Foundation-level professional baking path.', 'Costing|Production|Tiering|Finishing', '4 Weeks', 'hybrid', 16500, '/assets/images/course-3.jpg', 'Apply Now', '/course'),
('Eggless Baking Masterclass', 'eggless-baking-masterclass', 'Advanced eggless techniques.', 'Specialized eggless baking curriculum.', 'Eggless Science|Texture|Decor|Storage', '3 Weeks', 'offline', 9800, '/assets/images/course-4.jpg', 'Enroll', '/course');

INSERT INTO course_batches (course_id, batch_name, starts_on, ends_on, seats_total, seats_available, fee_amount) VALUES
((SELECT id FROM courses WHERE slug = 'beginner-cake-workshop'), 'April Weekend Batch', '2026-04-12', '2026-04-13', 20, 14, 4500),
((SELECT id FROM courses WHERE slug = 'festive-workshop-batch'), 'May Festive Batch', '2026-05-02', '2026-05-04', 24, 18, 6500),
((SELECT id FROM courses WHERE slug = 'professional-cake-basics'), 'June Pro Cohort', '2026-06-01', '2026-06-28', 18, 12, 16500),
((SELECT id FROM courses WHERE slug = 'eggless-baking-masterclass'), 'April Eggless Cohort', '2026-04-20', '2026-05-10', 16, 9, 9800);

DROP TEMPORARY TABLE IF EXISTS seed_plan;
CREATE TEMPORARY TABLE seed_plan (
  group_code VARCHAR(10) NOT NULL,
  item_count INT NOT NULL,
  category_slug VARCHAR(160) NOT NULL,
  subcategory_slug VARCHAR(160) NULL,
  occasion_tag VARCHAR(120) NULL,
  dietary_tag VARCHAR(40) NOT NULL,
  base_name VARCHAR(120) NOT NULL,
  is_b2b_enabled TINYINT(1) NOT NULL DEFAULT 0
);

INSERT INTO seed_plan (group_code, item_count, category_slug, subcategory_slug, occasion_tag, dietary_tag, base_name, is_b2b_enabled) VALUES
('CC', 12, 'classic-cakes', 'classic-chocolate', NULL, 'regular', 'Belgian Velvet Truffle', 0),
('CH', 8, 'cheesecakes', 'cheesecake-non-chocolate', NULL, 'eggless', 'Raspberry Cocoa Bloom', 0),
('DS', 8, 'dessert-cakes', NULL, NULL, 'regular', 'Hazelnut Crunch Ribbon', 0),
('TT', 6, 'tart-cakes', NULL, NULL, 'regular', 'Citrus Opera Tart', 0),
('BD', 12, 'birthday-cakes', 'birthday-themed', 'birthday', 'regular', 'Celebration Spark Cake', 0),
('AN', 6, 'anniversary-cakes', NULL, 'anniversary', 'eggless', 'Pearl Anniversary Bloom', 0),
('BS', 8, 'baby-shower-cakes', NULL, 'baby_shower', 'regular', 'Blossom Baby Shower Cake', 0),
('WD', 6, 'engagement-wedding-cakes', 'wedding-classic-tiered', 'wedding', 'regular', 'Golden Tier Celebration Cake', 0),
('PT', 6, 'pinata-smash-themed-cakes', NULL, 'themed', 'regular', 'Pinata Party Burst', 0),
('SB', 8, 'brownies-cookies', NULL, NULL, 'vegan', 'Caramel Cocoa Bake Box', 1),
('GH', 6, 'gifting-hampers', NULL, 'gifting', 'regular', 'Mini Dessert Hamper Box', 1);

WITH RECURSIVE seq(n) AS (
  SELECT 1
  UNION ALL
  SELECT n + 1 FROM seq WHERE n < 20
)
INSERT INTO products (
  name, slug, short_description, long_description, sku,
  collection_category_id, subcategory_id, occasion_tag, dietary_tag,
  availability_status, lead_time_hours, customisation_note,
  delivery_eligible, pickup_eligible, featured_image,
  starting_price, base_price, discount_price,
  stock_quantity, is_featured, is_bestseller,
  seo_title, seo_description, is_b2b_enabled, b2b_minimum_quantity
)
SELECT
  CONCAT(sp.base_name, ' ', LPAD(seq.n, 2, '0')) AS name,
  CONCAT(LOWER(REPLACE(sp.base_name, ' ', '-')), '-', LPAD(seq.n, 2, '0')) AS slug,
  CONCAT('Premium handcrafted ', sp.base_name, ' cake with elegant finish.') AS short_description,
  CONCAT('Crafted in small batches with premium ingredients. ', sp.base_name, ' edition ', LPAD(seq.n, 2, '0'), ' supports custom notes and fulfilment rules.') AS long_description,
  CONCAT(sp.group_code, '-', LPAD(seq.n, 3, '0')) AS sku,
  (SELECT id FROM categories WHERE slug = sp.category_slug LIMIT 1) AS collection_category_id,
  (SELECT id FROM categories WHERE slug = sp.subcategory_slug LIMIT 1) AS subcategory_id,
  sp.occasion_tag,
  sp.dietary_tag,
  'in_stock' AS availability_status,
  CASE WHEN sp.group_code IN ('WD', 'PT') THEN 72 WHEN sp.group_code IN ('BD', 'BS', 'AN') THEN 36 ELSE 24 END AS lead_time_hours,
  'Share preferred flavor, theme, color palette, and message text while ordering.' AS customisation_note,
  1,
  1,
  CONCAT('/assets/images/products/', LOWER(sp.group_code), '-', LPAD(seq.n, 2, '0'), '.jpg') AS featured_image,
  (699 + seq.n * 25 + (CASE WHEN sp.group_code IN ('WD', 'GH') THEN 250 ELSE 0 END)) AS starting_price,
  (699 + seq.n * 25 + (CASE WHEN sp.group_code IN ('WD', 'GH') THEN 250 ELSE 0 END)) AS base_price,
  (649 + seq.n * 22 + (CASE WHEN sp.group_code IN ('WD', 'GH') THEN 210 ELSE 0 END)) AS discount_price,
  40,
  IF(seq.n % 5 = 0, 1, 0) AS is_featured,
  IF(seq.n % 4 = 0, 1, 0) AS is_bestseller,
  CONCAT(sp.base_name, ' | Cakeouflage') AS seo_title,
  CONCAT('Order ', sp.base_name, ' from Cakeouflage. Delivery and pickup in Nashik.') AS seo_description,
  sp.is_b2b_enabled,
  CASE WHEN sp.is_b2b_enabled = 1 THEN 10 ELSE NULL END
FROM seed_plan sp
JOIN seq ON seq.n <= sp.item_count;

INSERT INTO product_images (product_id, image_url, alt_text, sort_order)
SELECT id, featured_image, CONCAT(name, ' main image'), 1
FROM products;

DROP TEMPORARY TABLE IF EXISTS variant_template;
CREATE TEMPORARY TABLE variant_template (
  variant_label VARCHAR(30),
  weight_or_size VARCHAR(30),
  multiplier DECIMAL(6,3)
);

INSERT INTO variant_template VALUES
('0.5 kg', '0.5 kg', 1.00),
('1 lb', '1 lb', 1.10),
('1.5 lb', '1.5 lb', 1.28),
('2 lb', '2 lb', 1.45),
('2.5 lb', '2.5 lb', 1.70),
('3 lb', '3 lb', 1.95);

INSERT INTO product_variants (
  product_id, variant_label, weight_or_size, flavor, price, discount_price,
  stock_quantity, sku_suffix, is_default, is_active
)
SELECT
  p.id,
  vt.variant_label,
  vt.weight_or_size,
  'Signature',
  ROUND(p.base_price * vt.multiplier, 2),
  ROUND(COALESCE(p.discount_price, p.base_price) * vt.multiplier, 2),
  25,
  REPLACE(vt.variant_label, ' ', ''),
  IF(vt.variant_label = '0.5 kg', 1, 0),
  1
FROM products p
CROSS JOIN variant_template vt;

INSERT INTO b2b_accounts (
  user_id, company_name, account_type, gst_number, company_phone, company_email, approval_status, assigned_admin_id, notes
)
VALUES
(
  (SELECT id FROM users WHERE email = 'b2b@cakeouflage.com'),
  'Nashik Corporate Events LLP',
  'corporate_client',
  '27ABCDE1234F1Z5',
  '9999901234',
  'procurement@nashikevents.com',
  'approved',
  (SELECT id FROM admins WHERE email = 'sales@cakeouflage.com'),
  'Approved for monthly festival hamper orders.'
);

INSERT INTO b2b_addresses (b2b_account_id, address_type, recipient_name, phone, line1, city, state, postal_code, is_default)
VALUES
((SELECT id FROM b2b_accounts LIMIT 1), 'billing', 'Accounts Team', '9999901234', 'Business Park Tower A', 'Nashik', 'Maharashtra', '422003', 1),
((SELECT id FROM b2b_accounts LIMIT 1), 'shipping', 'Operations Team', '9999901235', 'Warehouse Gate 2', 'Nashik', 'Maharashtra', '422004', 1);

INSERT INTO b2b_quotes (
  quote_number, b2b_account_id, event_type, fulfilment_mode, scheduled_date, scheduled_slot_id, status, subtotal, discount_total, tax_total, grand_total, admin_note
)
VALUES
(
  'QTE-2026-0001',
  (SELECT id FROM b2b_accounts LIMIT 1),
  'Corporate Anniversary Celebration',
  'delivery',
  '2026-04-18',
  (SELECT id FROM delivery_time_slots ORDER BY id LIMIT 1),
  'sent',
  32500,
  2500,
  0,
  30000,
  'Proposed bundled pricing with custom logo toppers.'
);

INSERT INTO b2b_quote_items (quote_id, product_id, variant_id, quantity, unit_price, line_total, customisation_note)
SELECT
  (SELECT id FROM b2b_quotes WHERE quote_number = 'QTE-2026-0001'),
  p.id,
  pv.id,
  20,
  pv.price,
  pv.price * 20,
  'Corporate branding topper required.'
FROM products p
JOIN product_variants pv ON pv.product_id = p.id AND pv.variant_label = '1.5 lb'
WHERE p.is_b2b_enabled = 1
LIMIT 2;

INSERT INTO invoices (
  invoice_number, order_id, b2b_order_id, user_id, b2b_account_id, customer_type,
  invoice_status, payment_method, subtotal, discount_total, tax_total, grand_total,
  paid_amount, balance_due, due_on, issued_on, internal_note
)
VALUES
(
  'INV-2026-0001',
  NULL,
  NULL,
  (SELECT id FROM users WHERE email = 'customer@cakeouflage.com'),
  NULL,
  'retail',
  'pending_payment',
  'upi',
  1299,
  100,
  0,
  1199,
  0,
  1199,
  DATE_ADD(CURDATE(), INTERVAL 2 DAY),
  CURDATE(),
  'Awaiting manual UPI verification.'
),
(
  'INV-2026-0002',
  NULL,
  NULL,
  NULL,
  (SELECT id FROM b2b_accounts LIMIT 1),
  'b2b',
  'part_paid',
  'bank_transfer',
  30000,
  2500,
  0,
  27500,
  10000,
  17500,
  DATE_ADD(CURDATE(), INTERVAL 7 DAY),
  CURDATE(),
  'Corporate account with staged settlement.'
);

INSERT INTO invoice_items (invoice_id, item_label, quantity, unit_price, line_total)
VALUES
((SELECT id FROM invoices WHERE invoice_number = 'INV-2026-0001'), 'Raspberry Cocoa Bloom 1 lb', 1, 1199, 1199),
((SELECT id FROM invoices WHERE invoice_number = 'INV-2026-0002'), 'Festival Hamper Pack', 20, 1375, 27500);

INSERT INTO payments (invoice_id, payment_method, payment_status, amount, payment_reference, note, verified_by_admin_id, verified_at)
VALUES
((SELECT id FROM invoices WHERE invoice_number = 'INV-2026-0002'), 'bank_transfer', 'verified', 10000, 'UTR-NASHIK-88221', 'Advance received and verified.', (SELECT id FROM admins WHERE email = 'sales@cakeouflage.com'), NOW()),
((SELECT id FROM invoices WHERE invoice_number = 'INV-2026-0001'), 'upi', 'submitted', 1199, 'UPI-REF-PENDING-01', 'Customer shared UPI screenshot for verification.', NULL, NULL);

INSERT INTO payment_proofs (payment_id, file_url, uploaded_by)
VALUES
((SELECT id FROM payments WHERE payment_reference = 'UPI-REF-PENDING-01'), '/uploads/media/payment-proofs/demo-upi-proof.jpg', 'customer');

INSERT INTO payment_status_history (invoice_id, from_status, to_status, changed_by_admin_id, note)
VALUES
((SELECT id FROM invoices WHERE invoice_number = 'INV-2026-0001'), 'draft', 'pending_payment', (SELECT id FROM admins WHERE email = 'admin@cakeouflage.com'), 'Invoice issued to retail customer.'),
((SELECT id FROM invoices WHERE invoice_number = 'INV-2026-0002'), 'pending_payment', 'part_paid', (SELECT id FROM admins WHERE email = 'sales@cakeouflage.com'), 'Advance bank transfer verified.');

INSERT INTO smtp_settings (host, port, username, password_encrypted, encryption, from_name, from_email, is_active, updated_by_admin_id)
VALUES
('smtp.mailprovider.example', 587, 'noreply@cakeouflage.com', 'ENCRYPTED_PLACEHOLDER', 'tls', 'Cakeouflage', 'noreply@cakeouflage.com', 0, (SELECT id FROM admins WHERE email = 'admin@cakeouflage.com'));

INSERT INTO whatsapp_settings (provider_name, app_id, app_secret_encrypted, api_base_url, api_key_encrypted, access_token_encrypted, phone_number_id, business_account_id, webhook_callback_url, webhook_verify_token, default_language_code, default_category, namespace_reference, is_active, updated_by_admin_id)
VALUES
('meta-whatsapp-cloud', 'APP-ID-DEMO', 'APP-SECRET-DEMO', 'https://graph.facebook.com/v19.0', 'ENCRYPTED_PLACEHOLDER', 'ACCESS-TOKEN-DEMO', '1234567890', '9988776655', 'https://example.com/webhooks/whatsapp', 'cakeouflage-webhook-token', 'en_US', 'utility', 'cakeouflage_meta_namespace', 0, (SELECT id FROM admins WHERE email = 'admin@cakeouflage.com'));

INSERT INTO whatsapp_templates (
  internal_name, template_key, meta_template_name, meta_template_id_or_reference,
  waba_id, phone_number_id, category, language_code, header_type, header_text,
  body_text, footer_text, buttons_json, variables_json, approval_status,
  approval_reason, sync_status, last_synced_at, mapped_event_key, is_active,
  created_by, updated_by
)
VALUES
('Order Confirmation WhatsApp', 'order_confirmation_whatsapp', 'order_confirmation_whatsapp', NULL, '9988776655', '1234567890', 'utility', 'en_US', 'text', 'Cakeouflage Update', 'Hi {{first_name}}, your order {{order_number}} has been confirmed. We will share the next update soon.', 'Thank you for choosing Cakeouflage.', JSON_ARRAY(JSON_OBJECT('type', 'quick_reply', 'text', 'View Order')), JSON_ARRAY('first_name', 'order_number'), 'draft', NULL, 'local_only', NULL, 'order_created', 1, (SELECT id FROM admins WHERE email = 'admin@cakeouflage.com'), (SELECT id FROM admins WHERE email = 'admin@cakeouflage.com')),
('Payment Pending Reminder WhatsApp', 'payment_pending_whatsapp', 'payment_pending_whatsapp', NULL, '9988776655', '1234567890', 'utility', 'en_US', 'none', NULL, 'Hello {{first_name}}, invoice {{invoice_number}} for {{invoice_amount}} is pending. Please pay before {{due_date}}.', 'Need help? Reply to this message.', JSON_ARRAY(JSON_OBJECT('type', 'quick_reply', 'text', 'Need Help')), JSON_ARRAY('first_name', 'invoice_number', 'invoice_amount', 'due_date'), 'draft', NULL, 'local_only', NULL, 'payment_pending', 1, (SELECT id FROM admins WHERE email = 'admin@cakeouflage.com'), (SELECT id FROM admins WHERE email = 'admin@cakeouflage.com')),
('Birthday Wish WhatsApp', 'birthday_wish_whatsapp', 'birthday_wish_whatsapp', NULL, '9988776655', '1234567890', 'marketing', 'en_US', 'none', NULL, 'Happy Birthday {{first_name}}. Wishing you a day filled with sweet wonderful happy memories from Cakeouflage.', 'Celebrate with something handcrafted.', JSON_ARRAY(JSON_OBJECT('type', 'quick_reply', 'text', 'Shop Cakes')), JSON_ARRAY('first_name'), 'draft', NULL, 'local_only', NULL, 'birthday_today', 1, (SELECT id FROM admins WHERE email = 'admin@cakeouflage.com'), (SELECT id FROM admins WHERE email = 'admin@cakeouflage.com'));

INSERT INTO whatsapp_template_versions (template_id, version_number, snapshot_json, change_note, created_by)
SELECT id, 1,
  JSON_OBJECT(
    'internal_name', internal_name,
    'template_key', template_key,
    'meta_template_name', meta_template_name,
    'category', category,
    'language_code', language_code,
    'header_type', header_type,
    'header_text', header_text,
    'body_text', body_text,
    'footer_text', footer_text,
    'buttons_json', buttons_json,
    'variables_json', variables_json
  ),
  'Initial seed version',
  (SELECT id FROM admins WHERE email = 'admin@cakeouflage.com')
FROM whatsapp_templates;

INSERT INTO whatsapp_template_variables (template_id, variable_key, variable_label, component_scope, parameter_order, fallback_value, is_required)
VALUES
((SELECT id FROM whatsapp_templates WHERE template_key = 'order_confirmation_whatsapp'), 'first_name', 'Customer First Name', 'body', 1, 'Valued Customer', 1),
((SELECT id FROM whatsapp_templates WHERE template_key = 'order_confirmation_whatsapp'), 'order_number', 'Order Number', 'body', 2, NULL, 1),
((SELECT id FROM whatsapp_templates WHERE template_key = 'payment_pending_whatsapp'), 'first_name', 'Customer First Name', 'body', 1, 'Valued Customer', 1),
((SELECT id FROM whatsapp_templates WHERE template_key = 'payment_pending_whatsapp'), 'invoice_number', 'Invoice Number', 'body', 2, NULL, 1),
((SELECT id FROM whatsapp_templates WHERE template_key = 'payment_pending_whatsapp'), 'invoice_amount', 'Invoice Amount', 'body', 3, NULL, 1),
((SELECT id FROM whatsapp_templates WHERE template_key = 'payment_pending_whatsapp'), 'due_date', 'Due Date', 'body', 4, NULL, 1),
((SELECT id FROM whatsapp_templates WHERE template_key = 'birthday_wish_whatsapp'), 'first_name', 'Customer First Name', 'body', 1, 'Valued Customer', 1);

INSERT INTO whatsapp_template_buttons (template_id, button_type, button_text, button_value, sort_order)
VALUES
((SELECT id FROM whatsapp_templates WHERE template_key = 'order_confirmation_whatsapp'), 'quick_reply', 'View Order', NULL, 0),
((SELECT id FROM whatsapp_templates WHERE template_key = 'payment_pending_whatsapp'), 'quick_reply', 'Need Help', NULL, 0),
((SELECT id FROM whatsapp_templates WHERE template_key = 'birthday_wish_whatsapp'), 'quick_reply', 'Shop Cakes', NULL, 0);

INSERT INTO whatsapp_template_mappings (event_key, template_id, is_active, updated_by)
VALUES
('order_created', (SELECT id FROM whatsapp_templates WHERE template_key = 'order_confirmation_whatsapp'), 0, (SELECT id FROM admins WHERE email = 'admin@cakeouflage.com')),
('payment_pending', (SELECT id FROM whatsapp_templates WHERE template_key = 'payment_pending_whatsapp'), 0, (SELECT id FROM admins WHERE email = 'admin@cakeouflage.com')),
('birthday_today', (SELECT id FROM whatsapp_templates WHERE template_key = 'birthday_wish_whatsapp'), 0, (SELECT id FROM admins WHERE email = 'admin@cakeouflage.com'));

INSERT INTO communication_templates (channel, event_key, subject, body_template, is_active)
VALUES
('email', 'order_confirmation', 'Your Cakeouflage order is confirmed', 'Hi {{customer_name}}, your order {{order_number}} has been confirmed.', 1),
('email', 'payment_pending', 'Payment pending for invoice {{invoice_number}}', 'Please complete payment for invoice {{invoice_number}}. Amount due: {{balance_due}}.', 1),
('email', 'birthday_wish', 'Happy Birthday from Cakeouflage', 'Wishing you a sweet and joyful birthday, {{customer_name}}.', 1),
('whatsapp', 'order_out_for_delivery', NULL, 'Your Cakeouflage order {{order_number}} is out for delivery.', 1),
('whatsapp', 'payment_received', NULL, 'Payment received for invoice {{invoice_number}}. Thank you.', 1);

INSERT INTO automation_rules (rule_key, channel, trigger_event, template_id, offset_days, is_active)
VALUES
('birthday_pre_7d_email', 'email', 'birthday_pre_event', (SELECT id FROM communication_templates WHERE channel = 'email' AND event_key = 'birthday_wish' LIMIT 1), -7, 1),
('payment_due_whatsapp', 'whatsapp', 'invoice_due', (SELECT id FROM communication_templates WHERE channel = 'whatsapp' AND event_key = 'payment_received' LIMIT 1), 0, 1),
('order_confirm_email', 'email', 'order_confirmed', (SELECT id FROM communication_templates WHERE channel = 'email' AND event_key = 'order_confirmation' LIMIT 1), 0, 1);

INSERT INTO reminders (user_id, b2b_account_id, reminder_type, title, reminder_on, status, notes, created_by_admin_id)
VALUES
((SELECT id FROM users WHERE email = 'customer@cakeouflage.com'), NULL, 'birthday', 'Birthday follow-up for retail customer', DATE_ADD(NOW(), INTERVAL 5 DAY), 'pending', 'Offer pre-birthday combo coupon.', (SELECT id FROM admins WHERE email = 'sales@cakeouflage.com')),
(NULL, (SELECT id FROM b2b_accounts LIMIT 1), 'payment_due', 'Follow up for pending B2B balance', DATE_ADD(NOW(), INTERVAL 2 DAY), 'pending', 'Call accounts team for part-payment settlement.', (SELECT id FROM admins WHERE email = 'sales@cakeouflage.com'));

INSERT INTO communication_logs (user_id, b2b_account_id, order_id, invoice_id, channel, event_key, recipient, status, provider_message_id, error_message, payload_json, retry_count, sent_at)
VALUES
((SELECT id FROM users WHERE email = 'customer@cakeouflage.com'), NULL, NULL, (SELECT id FROM invoices WHERE invoice_number = 'INV-2026-0001'), 'email', 'payment_pending', 'customer@cakeouflage.com', 'sent', 'MSG-EMAIL-001', NULL, JSON_OBJECT('invoice_number', 'INV-2026-0001', 'balance_due', 1199), 0, NOW()),
(NULL, (SELECT id FROM b2b_accounts LIMIT 1), NULL, (SELECT id FROM invoices WHERE invoice_number = 'INV-2026-0002'), 'whatsapp', 'payment_due', '+919999901234', 'queued', NULL, NULL, JSON_OBJECT('invoice_number', 'INV-2026-0002', 'balance_due', 17500), 0, NULL);

INSERT INTO queue_jobs (job_type, payload_json, status, available_at, attempts, last_error)
VALUES
('send_communication', JSON_OBJECT('channel', 'whatsapp', 'log_id', (SELECT id FROM communication_logs WHERE status = 'queued' LIMIT 1)), 'queued', NOW(), 0, NULL),
('birthday_reminder', JSON_OBJECT('user_id', (SELECT id FROM users WHERE email = 'customer@cakeouflage.com')), 'queued', DATE_ADD(NOW(), INTERVAL 1 DAY), 0, NULL);

INSERT INTO settings (setting_key, setting_value, updated_by_admin_id) VALUES
('brand_name', 'Cakeouflage', (SELECT id FROM admins WHERE email = 'admin@cakeouflage.com')),
('brand_tagline', 'We bake sweet wonderful happy memories', (SELECT id FROM admins WHERE email = 'admin@cakeouflage.com')),
('delivery_radius_km', '30', (SELECT id FROM admins WHERE email = 'admin@cakeouflage.com')),
('city', 'Nashik', (SELECT id FROM admins WHERE email = 'admin@cakeouflage.com')),
('currency', 'INR', (SELECT id FROM admins WHERE email = 'admin@cakeouflage.com'));

INSERT INTO banners (title, subtitle, image_url, cta_label, cta_url, placement, sort_order)
VALUES
('Premium Artisanal Cakes', 'Elegantly handcrafted for every celebration.', '/assets/images/hero-main.jpg', 'Shop Cakes', '/shop', 'home_hero', 1),
('Corporate & Bulk Orders', 'Custom pricing for business gifting and events.', '/assets/images/b2b-hero.jpg', 'Request Quote', '/b2b', 'b2b_top', 1),
('Learn Cake Making', 'Join our signature workshop batches.', '/assets/images/course-hero.jpg', 'Explore Courses', '/course', 'course_top', 1);
