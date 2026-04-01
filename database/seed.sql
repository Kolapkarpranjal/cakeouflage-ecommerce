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
('Cakeouflage Super Admin', 'admin@cakeouflage.com', '$2y$10$9q4VYEEYwBbti9S3Aq8S4eTF9vjxj3DgQ8C1QKQk6lXnY9sDb2O5S', 'super_admin');

INSERT INTO users (full_name, email, phone, password_hash, role) VALUES
('Retail User Demo', 'customer@cakeouflage.com', '9999990001', '$2y$10$9q4VYEEYwBbti9S3Aq8S4eTF9vjxj3DgQ8C1QKQk6lXnY9sDb2O5S', 'customer'),
('B2B User Demo', 'b2b@cakeouflage.com', '9999990002', '$2y$10$9q4VYEEYwBbti9S3Aq8S4eTF9vjxj3DgQ8C1QKQk6lXnY9sDb2O5S', 'b2b_user');

INSERT INTO categories (id, parent_id, name, slug, description, image, banner_image, menu_icon, sort_order, show_in_menu, is_featured, is_active, seo_title, seo_description) VALUES
(1, NULL, 'Cakes', 'cakes', 'Premium cake collections for daily indulgence and celebrations.', '/assets/images/categories/cakes.jpg', '/assets/images/banners/cakes.jpg', 'cake', 1, 1, 1, 1, 'Cakes | Cakeouflage', 'Browse premium handcrafted cakes in Nashik.'),
(2, NULL, 'Customised Cakes', 'customised-cakes', 'Occasion-led bespoke cake collections.', '/assets/images/categories/customised.jpg', '/assets/images/banners/customised.jpg', 'sparkles', 2, 1, 1, 1, 'Customised Cakes | Cakeouflage', 'Designer and occasion cakes for every milestone.'),
(3, NULL, 'Small Bakes', 'small-bakes', 'Brownies, cookies and mini desserts.', '/assets/images/categories/small-bakes.jpg', '/assets/images/banners/small-bakes.jpg', 'cookie', 3, 1, 0, 1, 'Small Bakes | Cakeouflage', 'Artisanal baked treats and dessert bites.'),
(4, NULL, 'Gifting', 'gifting', 'Curated gifting edits for family and corporate moments.', '/assets/images/categories/gifting.jpg', '/assets/images/banners/gifting.jpg', 'gift', 4, 1, 1, 1, 'Gifting | Cakeouflage', 'Luxury gifting hampers and platters.'),
(5, NULL, 'Cake Making Courses', 'cake-making-courses', 'Hands-on baking workshops and certification tracks.', '/assets/images/categories/courses.jpg', '/assets/images/banners/courses.jpg', 'graduation-cap', 5, 1, 0, 1, 'Cake Courses | Cakeouflage', 'Beginner to professional cake learning programs.'),
(6, NULL, 'B2B / Bulk Orders', 'b2b-bulk-orders', 'Bulk and business ordering for events and teams.', '/assets/images/categories/b2b.jpg', '/assets/images/banners/b2b.jpg', 'building', 6, 1, 0, 1, 'B2B Bulk Orders | Cakeouflage', 'Corporate and reseller ordering at scale.'),

(10, 1, 'Classic Cakes', 'classic-cakes', 'Evergreen sponge and layered classics.', NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL),
(11, 1, 'Cheesecakes', 'cheesecakes', 'Creamy baked and chilled cheesecakes.', NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL),
(12, 1, 'Dessert Cakes', 'dessert-cakes', 'Dessert-inspired pastry cakes.', NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL),
(13, 1, 'Tart Cakes', 'tart-cakes', 'Crunchy-base tart style cakes.', NULL, NULL, NULL, 4, 1, 0, 1, NULL, NULL),
(14, 1, 'Tea Cakes / Travel Cakes', 'tea-cakes-travel-cakes', 'Travel-safe loaves and tea cakes.', NULL, NULL, NULL, 5, 1, 0, 1, NULL, NULL),
(15, 1, 'Mini Cake Platters', 'mini-cake-platters', 'Mini cake assortments for gatherings.', NULL, NULL, NULL, 6, 1, 0, 1, NULL, NULL),
(16, 1, 'Liquor Cakes', 'liquor-cakes', 'Matured spirit-infused cakes.', NULL, NULL, NULL, 7, 1, 0, 1, NULL, NULL),

(20, 2, 'Birthday Cakes', 'birthday-cakes', 'Birthday-ready premium edits.', NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL),
(21, 2, 'Anniversary Cakes', 'anniversary-cakes', 'Elegant anniversary themes.', NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL),
(22, 2, 'Baby Shower Cakes', 'baby-shower-cakes', 'Soft pastel celebration cakes.', NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL),
(23, 2, 'Engagement / Wedding Cakes', 'engagement-wedding-cakes', 'Luxury engagement and wedding tiers.', NULL, NULL, NULL, 4, 1, 1, 1, NULL, NULL),
(24, 2, 'Pinatas', 'pinatas', 'Smashable surprise pinata cakes.', NULL, NULL, NULL, 5, 1, 0, 1, NULL, NULL),
(25, 2, 'Cake Smash Cakes', 'cake-smash-cakes', 'Safe-texture smash cakes.', NULL, NULL, NULL, 6, 1, 0, 1, NULL, NULL),
(26, 2, 'Bride To Be / Groom To Be', 'bride-to-be-groom-to-be', 'Pre-wedding themed cakes.', NULL, NULL, NULL, 7, 1, 0, 1, NULL, NULL),
(27, 2, 'Congratulatory / Graduation Cakes', 'congratulatory-graduation-cakes', 'Achievement celebration designs.', NULL, NULL, NULL, 8, 1, 0, 1, NULL, NULL),
(28, 2, 'Trending', 'trending', 'Latest social-favorite styles.', NULL, NULL, NULL, 9, 1, 1, 1, NULL, NULL),
(29, 2, 'Graphic Cakes', 'graphic-cakes', 'Printed and graphic-forward cakes.', NULL, NULL, NULL, 10, 1, 0, 1, NULL, NULL),

(30, 3, 'Brownies', 'brownies', 'Fudgy brownie boxes.', NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL),
(31, 3, 'Cookies', 'cookies', 'Freshly baked premium cookies.', NULL, NULL, NULL, 2, 1, 0, 1, NULL, NULL),
(32, 3, 'Chocolates', 'chocolates', 'Handmade chocolate bites.', NULL, NULL, NULL, 3, 1, 0, 1, NULL, NULL),
(33, 3, 'Mini Tarts', 'mini-tarts', 'Fruit and ganache mini tarts.', NULL, NULL, NULL, 4, 1, 0, 1, NULL, NULL),
(34, 3, 'Dessert Tubs', 'dessert-tubs', 'Layered spoon desserts.', NULL, NULL, NULL, 5, 1, 0, 1, NULL, NULL),

(40, 4, 'Hampers', 'hampers', 'Curated premium hamper boxes.', NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL),
(41, 4, 'Platters', 'platters', 'Sharing dessert platters.', NULL, NULL, NULL, 2, 1, 0, 1, NULL, NULL),
(42, 4, 'Festive Gifting', 'festive-gifting', 'Festival special gifting edits.', NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL),
(43, 4, 'Corporate Gifting', 'corporate-gifting', 'Bulk-ready corporate packs.', NULL, NULL, NULL, 4, 1, 1, 1, NULL, NULL),

(50, 5, 'Beginner Workshops', 'beginner-workshops', 'Foundational workshop modules.', NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL),
(51, 5, 'Eggless Baking', 'eggless-baking', 'Eggless baking science and recipes.', NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL),
(52, 5, 'Festive Workshops', 'festive-workshops', 'Seasonal cake workshop tracks.', NULL, NULL, NULL, 3, 1, 0, 1, NULL, NULL),
(53, 5, 'Professional Basics', 'professional-basics', 'Production-level foundational program.', NULL, NULL, NULL, 4, 1, 1, 1, NULL, NULL),

(60, 6, 'Corporate Orders', 'corporate-orders', 'Bulk event and employee orders.', NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL),
(61, 6, 'Reseller / Cake Shop Owners', 'reseller-cake-shop-owners', 'Reseller and wholesale ordering.', NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL),
(62, 6, 'Bulk Dessert Orders', 'bulk-dessert-orders', 'Dessert trays and high-volume packs.', NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL),
(63, 6, 'Event Orders', 'event-orders', 'Dessert tables and event bundles.', NULL, NULL, NULL, 4, 1, 1, 1, NULL, NULL),
(64, 6, 'Request Quote', 'request-quote', 'Quote-based custom bulk requirements.', NULL, NULL, NULL, 5, 1, 0, 1, NULL, NULL),

(100, 10, 'Chocolate', 'classic-chocolate', 'Classic chocolate cake edits.', NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL),
(101, 10, 'Non Chocolate', 'classic-non-chocolate', 'Classic non-chocolate cake edits.', NULL, NULL, NULL, 2, 1, 0, 1, NULL, NULL),
(102, 11, 'Chocolate', 'cheesecakes-chocolate', 'Chocolate cheesecake range.', NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL),
(103, 11, 'Non Chocolate', 'cheesecakes-non-chocolate', 'Fruit and vanilla cheesecake range.', NULL, NULL, NULL, 2, 1, 0, 1, NULL, NULL),
(104, 12, 'Opera Cakes', 'opera-cakes', 'Layered opera-style cakes.', NULL, NULL, NULL, 1, 1, 0, 1, NULL, NULL),
(105, 12, 'Mousse Cakes', 'mousse-cakes', 'Airy mousse textures.', NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL),
(106, 12, 'Tiramisu', 'tiramisu', 'Coffee mascarpone dessert cakes.', NULL, NULL, NULL, 3, 1, 0, 1, NULL, NULL),
(107, 14, 'Chocolate', 'tea-cakes-chocolate', 'Chocolate tea and travel cakes.', NULL, NULL, NULL, 1, 1, 0, 1, NULL, NULL),
(108, 14, 'Non Chocolate', 'tea-cakes-non-chocolate', 'Non-chocolate tea and travel cakes.', NULL, NULL, NULL, 2, 1, 0, 1, NULL, NULL),

(200, 20, 'Florals (Chocolate Based)', 'birthday-florals-chocolate', 'Chocolate floral birthday designs.', NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL),
(201, 20, 'Florals (Non Chocolate Based)', 'birthday-florals-non-chocolate', 'Vanilla and berry floral birthday designs.', NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL),
(202, 20, 'Non Floral (Chocolate Based)', 'birthday-non-floral-chocolate', 'Modern chocolate birthday themes.', NULL, NULL, NULL, 3, 1, 0, 1, NULL, NULL),
(203, 20, 'Non Floral (Non Chocolate Based)', 'birthday-non-floral-non-chocolate', 'Modern non-chocolate birthday themes.', NULL, NULL, NULL, 4, 1, 0, 1, NULL, NULL),
(204, 20, 'Themed Cakes (Kids)', 'birthday-themed-kids', 'Kids character and playful themes.', NULL, NULL, NULL, 5, 1, 1, 1, NULL, NULL),
(205, 20, 'Themed Cakes (Adults)', 'birthday-themed-adults', 'Adult milestone and minimal themes.', NULL, NULL, NULL, 6, 1, 0, 1, NULL, NULL),
(206, 20, 'Half Birthday Cakes', 'birthday-half-birthday', 'Half birthday mini format edits.', NULL, NULL, NULL, 7, 1, 0, 1, NULL, NULL),
(207, 20, 'Dual / Triple Cakes', 'birthday-dual-triple', 'Split-flavor dual and triple concepts.', NULL, NULL, NULL, 8, 1, 0, 1, NULL, NULL),
(208, 20, 'Top Forward Cakes', 'birthday-top-forward', 'Top-forward sculptural presentation.', NULL, NULL, NULL, 9, 1, 0, 1, NULL, NULL),
(209, 20, 'Rotating Tier Cakes', 'birthday-rotating-tier', 'Rotating stand premium builds.', NULL, NULL, NULL, 10, 1, 0, 1, NULL, NULL),

(210, 21, 'Floral (Chocolate Based)', 'anniversary-floral-chocolate', 'Chocolate floral anniversary cakes.', NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL),
(211, 21, 'Floral (Non Chocolate Based)', 'anniversary-floral-non-chocolate', 'Floral non-chocolate anniversary cakes.', NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL),
(212, 21, 'Non Floral (Chocolate Based)', 'anniversary-non-floral-chocolate', 'Minimal chocolate anniversary cakes.', NULL, NULL, NULL, 3, 1, 0, 1, NULL, NULL),
(213, 21, 'Non Floral (Non Chocolate Based)', 'anniversary-non-floral-non-chocolate', 'Minimal non-chocolate anniversary cakes.', NULL, NULL, NULL, 4, 1, 0, 1, NULL, NULL),

(220, 23, 'Chandelier Cakes', 'wedding-chandelier-cakes', 'Crystal and chandelier inspired tiers.', NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL),
(221, 23, 'Grand Wedding Cakes', 'wedding-grand-cakes', 'Grand scale wedding centerpieces.', NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL),
(222, 23, 'Acrylic Tier / Spacer Cakes', 'wedding-acrylic-tier-spacer', 'Acrylic spacer and floating tier builds.', NULL, NULL, NULL, 3, 1, 0, 1, NULL, NULL),
(223, 23, 'Classic Tiered', 'wedding-classic-tiered', 'Classic tiered wedding designs.', NULL, NULL, NULL, 4, 1, 1, 1, NULL, NULL),
(224, 23, 'Deconstructed Tiered', 'wedding-deconstructed-tiered', 'Modern separated-tier concepts.', NULL, NULL, NULL, 5, 1, 0, 1, NULL, NULL);

INSERT INTO delivery_distance_slabs (slab_label, min_km, max_km, delivery_fee, is_available) VALUES
('0-5 km', 0, 5, 60, 1),
('5-10 km', 5, 10, 100, 1),
('10-20 km', 10, 20, 160, 1),
('20-30 km', 20, 30, 260, 1),
('Above 30 km', 30, 99, 0, 0);

INSERT INTO delivery_time_slots (slot_label, start_time, end_time, fulfilment_mode, is_same_day_allowed, sort_order) VALUES
('09:00 AM - 11:00 AM', '09:00:00', '11:00:00', 'both', 0, 1),
('11:00 AM - 01:00 PM', '11:00:00', '13:00:00', 'both', 1, 2),
('01:00 PM - 03:00 PM', '13:00:00', '15:00:00', 'both', 1, 3),
('03:00 PM - 05:00 PM', '15:00:00', '17:00:00', 'both', 1, 4),
('05:00 PM - 07:00 PM', '17:00:00', '19:00:00', 'both', 1, 5),
('07:00 PM - 09:00 PM', '19:00:00', '21:00:00', 'delivery', 0, 6);

INSERT INTO delivery_pincodes (postal_code, area_name, approx_distance_km, is_serviceable, requires_manual_approval) VALUES
('422001', 'Nashik Road', 4.2, 1, 0),
('422002', 'Panchavati', 3.8, 1, 0),
('422003', 'Satpur', 8.4, 1, 0),
('422004', 'Cidco', 6.7, 1, 0),
('422005', 'Gangapur Road', 10.8, 1, 0),
('422006', 'Adgaon', 12.5, 1, 0),
('422007', 'Ambad', 14.2, 1, 0),
('422008', 'Nashik Outskirts', 24.7, 1, 0),
('422009', 'Regional Edge', 32.1, 0, 1);

INSERT INTO banners (title, subtitle, image_url, cta_label, cta_url, page_key, sort_order, is_active) VALUES
('Handcrafted Celebration Cakes', 'Premium bakery experience in Nashik', '/assets/images/banners/home-hero-1.jpg', 'Shop Cakes', '/category/cakes', 'home', 1, 1),
('Designer Custom Cake Studio', 'From birthdays to weddings, made to your brief', '/assets/images/banners/home-hero-2.jpg', 'Explore Customised', '/category/customised-cakes', 'home', 2, 1),
('Course Admissions Open', 'Beginner to professional cake workshops', '/assets/images/banners/home-hero-3.jpg', 'View Courses', '/course', 'home', 3, 1);

INSERT INTO pages (title, slug, content, seo_title, seo_description) VALUES
('About Cakeouflage', 'about', 'Cakeouflage is a premium artisanal pâtisserie crafting memorable celebration desserts in Nashik.', 'About Cakeouflage', 'Learn about Cakeouflage handcrafted bakery philosophy.'),
('Privacy Policy', 'privacy-policy', 'Privacy policy content managed by admin.', 'Privacy Policy', 'Cakeouflage privacy and data policy.'),
('Terms & Conditions', 'terms', 'Terms content managed by admin.', 'Terms & Conditions', 'Cakeouflage terms and service conditions.'),
('Shipping & Delivery', 'shipping-info', 'Nashik 30 km service radius with delivery and pickup options.', 'Shipping & Delivery', 'Delivery and pickup terms for Cakeouflage orders.');

INSERT INTO courses (title, slug, short_description, description, modules, duration_text, mode, fee_amount, image_url, cta_label, cta_url) VALUES
('Beginner Workshop Program', 'beginner-workshop-program', 'Perfect starting point for first-time bakers.', 'Hands-on sessions focused on sponge chemistry, buttercream control, piping basics and simple festive decorations.', 'Sponge foundations|Buttercream basics|Piping patterns|Simple celebration finish', '2 Days', 'offline', 4200.00, '/assets/images/courses/beginner-workshop.jpg', 'Enroll Now', '/course'),
('Eggless Baking Essentials', 'eggless-baking-essentials', 'Master stable eggless textures and flavor balance.', 'Deep dive into eggless emulsions, rise support systems, shelf life control and premium decoration compatibility.', 'Eggless science|Texture balancing|Frosting stability|Storage protocols', '3 Days', 'offline', 6800.00, '/assets/images/courses/eggless-baking.jpg', 'Book Seat', '/course'),
('Festive Workshop Batches', 'festive-workshop-batches', 'Seasonal showpiece cakes and dessert gifting.', 'Festival-led concepts designed for gifting demand, batch production speed, and premium packaging presentation.', 'Theme planning|Batch production|Decor workflow|Gifting assembly', '3 Days', 'hybrid', 7600.00, '/assets/images/courses/festive-workshops.jpg', 'Enroll Now', '/course'),
('Professional Cake Basics', 'professional-cake-basics-course', 'Structured route for aspiring professionals.', 'A strong foundational curriculum covering costing, scaling recipes, quality controls, production planning and client briefing.', 'Recipe scaling|Costing|Production SOP|Client briefing', '4 Weeks', 'hybrid', 16500.00, '/assets/images/courses/professional-basics.jpg', 'Apply', '/course');

INSERT INTO course_batches (course_id, batch_name, starts_on, ends_on, seats_total, seats_available, fee_amount) VALUES
((SELECT id FROM courses WHERE slug = 'beginner-workshop-program'), 'April Weekend Batch', '2026-04-13', '2026-04-14', 20, 14, 4200.00),
((SELECT id FROM courses WHERE slug = 'eggless-baking-essentials'), 'May Master Batch', '2026-05-05', '2026-05-07', 18, 11, 6800.00),
((SELECT id FROM courses WHERE slug = 'festive-workshop-batches'), 'June Festive Batch', '2026-06-10', '2026-06-12', 22, 17, 7600.00),
((SELECT id FROM courses WHERE slug = 'professional-cake-basics-course'), 'July Pro Cohort', '2026-07-01', '2026-07-28', 16, 9, 16500.00);

DROP TEMPORARY TABLE IF EXISTS seed_plan;
CREATE TEMPORARY TABLE seed_plan (
  leaf_slug VARCHAR(180) NOT NULL,
  item_count INT NOT NULL,
  title_prefix VARCHAR(140) NOT NULL,
  slug_prefix VARCHAR(160) NOT NULL,
  dietary_tag ENUM('regular','eggless','vegan','sugar_free') NOT NULL DEFAULT 'regular',
  occasion_tag VARCHAR(120) NULL,
  is_b2b_enabled TINYINT(1) NOT NULL DEFAULT 0
);

INSERT INTO seed_plan (leaf_slug, item_count, title_prefix, slug_prefix, dietary_tag, occasion_tag, is_b2b_enabled) VALUES
('classic-chocolate', 12, 'Belgian Velvet Hazelnut Gateau', 'belgian-velvet-hazelnut-gateau', 'regular', NULL, 0),
('classic-non-chocolate', 10, 'Madagascar Vanilla Bloom Cake', 'madagascar-vanilla-bloom-cake', 'eggless', NULL, 0),
('cheesecakes-chocolate', 8, 'Cocoa Silk Cheesecake', 'cocoa-silk-cheesecake', 'regular', NULL, 0),
('cheesecakes-non-chocolate', 8, 'Berry Cloud Cheesecake', 'berry-cloud-cheesecake', 'eggless', NULL, 0),
('opera-cakes', 4, 'Opera Noir Layer Cake', 'opera-noir-layer-cake', 'regular', NULL, 0),
('mousse-cakes', 6, 'Mousse Eclipse Cake', 'mousse-eclipse-cake', 'regular', NULL, 0),
('tiramisu', 4, 'Mascarpone Tiramisu Indulgence', 'mascarpone-tiramisu-indulgence', 'regular', NULL, 0),
('tart-cakes', 6, 'Citrus Cacao Tart Cake', 'citrus-cacao-tart-cake', 'regular', NULL, 0),
('tea-cakes-chocolate', 5, 'Chocolate Travel Loaf Luxe', 'chocolate-travel-loaf-luxe', 'regular', NULL, 0),
('tea-cakes-non-chocolate', 5, 'Honey Almond Travel Loaf', 'honey-almond-travel-loaf', 'eggless', NULL, 0),
('mini-cake-platters', 6, 'Mini Celebration Platter', 'mini-celebration-platter', 'regular', NULL, 0),
('liquor-cakes', 5, 'Reserve Barrel Infusion Cake', 'reserve-barrel-infusion-cake', 'regular', NULL, 0),

('birthday-florals-chocolate', 3, 'Floral Cocoa Birthday Cake', 'floral-cocoa-birthday-cake', 'regular', 'birthday', 0),
('birthday-florals-non-chocolate', 3, 'Floral Vanilla Birthday Cake', 'floral-vanilla-birthday-cake', 'eggless', 'birthday', 0),
('birthday-non-floral-chocolate', 3, 'Modern Cocoa Birthday Cake', 'modern-cocoa-birthday-cake', 'regular', 'birthday', 0),
('birthday-non-floral-non-chocolate', 3, 'Modern Vanilla Birthday Cake', 'modern-vanilla-birthday-cake', 'eggless', 'birthday', 0),
('birthday-themed-kids', 3, 'Kids Theme Party Cake', 'kids-theme-party-cake', 'regular', 'birthday', 0),
('birthday-themed-adults', 3, 'Adult Theme Signature Cake', 'adult-theme-signature-cake', 'regular', 'birthday', 0),
('birthday-half-birthday', 3, 'Half Birthday Petite Cake', 'half-birthday-petite-cake', 'regular', 'birthday', 0),
('birthday-dual-triple', 3, 'Dual Triple Flavor Cake', 'dual-triple-flavor-cake', 'regular', 'birthday', 0),
('birthday-top-forward', 3, 'Top Forward Accent Cake', 'top-forward-accent-cake', 'regular', 'birthday', 0),
('birthday-rotating-tier', 3, 'Rotating Tier Luxe Cake', 'rotating-tier-luxe-cake', 'regular', 'birthday', 0),

('anniversary-floral-chocolate', 3, 'Anniversary Floral Cocoa Cake', 'anniversary-floral-cocoa-cake', 'regular', 'anniversary', 0),
('anniversary-floral-non-chocolate', 3, 'Anniversary Floral Vanilla Cake', 'anniversary-floral-vanilla-cake', 'eggless', 'anniversary', 0),
('anniversary-non-floral-chocolate', 3, 'Anniversary Cocoa Minimal Cake', 'anniversary-cocoa-minimal-cake', 'regular', 'anniversary', 0),
('anniversary-non-floral-non-chocolate', 3, 'Anniversary Vanilla Minimal Cake', 'anniversary-vanilla-minimal-cake', 'eggless', 'anniversary', 0),

('baby-shower-cakes', 10, 'Moonbeam Baby Shower Cake', 'moonbeam-baby-shower-cake', 'regular', 'baby_shower', 0),

('wedding-chandelier-cakes', 3, 'Chandelier Wedding Luxe Cake', 'chandelier-wedding-luxe-cake', 'regular', 'wedding', 0),
('wedding-grand-cakes', 3, 'Grand Wedding Statement Cake', 'grand-wedding-statement-cake', 'regular', 'wedding', 0),
('wedding-acrylic-tier-spacer', 3, 'Acrylic Spacer Tier Cake', 'acrylic-spacer-tier-cake', 'regular', 'wedding', 0),
('wedding-classic-tiered', 3, 'Classic Tier Wedding Cake', 'classic-tier-wedding-cake', 'regular', 'wedding', 0),
('wedding-deconstructed-tiered', 3, 'Deconstructed Tier Wedding Cake', 'deconstructed-tier-wedding-cake', 'regular', 'wedding', 0),

('pinatas', 5, 'Pinata Surprise Smash Cake', 'pinata-surprise-smash-cake', 'regular', 'themed', 0),
('cake-smash-cakes', 5, 'Cake Smash Portrait Cake', 'cake-smash-portrait-cake', 'regular', 'themed', 0),
('bride-to-be-groom-to-be', 4, 'Bride Groom Party Cake', 'bride-groom-party-cake', 'regular', 'wedding', 0),
('congratulatory-graduation-cakes', 4, 'Graduation Glory Cake', 'graduation-glory-cake', 'regular', 'graduation', 0),
('trending', 6, 'Trending Artisan Cake', 'trending-artisan-cake', 'regular', NULL, 0),
('graphic-cakes', 6, 'Graphic Statement Cake', 'graphic-statement-cake', 'regular', NULL, 0),

('brownies', 6, 'Cocoa Fudge Brownie Box', 'cocoa-fudge-brownie-box', 'vegan', NULL, 0),
('cookies', 6, 'Buttercrisp Cookie Jar', 'buttercrisp-cookie-jar', 'regular', NULL, 0),
('chocolates', 6, 'Artisan Chocolate Collection', 'artisan-chocolate-collection', 'regular', NULL, 0),
('mini-tarts', 5, 'Mini Tart Indulgence Box', 'mini-tart-indulgence-box', 'regular', NULL, 0),
('dessert-tubs', 5, 'Dessert Tub Delight', 'dessert-tub-delight', 'eggless', NULL, 0),

('hampers', 6, 'Mini Dessert Indulgence Hamper', 'mini-dessert-indulgence-hamper', 'regular', 'gifting', 1),
('platters', 4, 'Celebration Dessert Platter', 'celebration-dessert-platter', 'regular', 'gifting', 1),
('festive-gifting', 4, 'Festive Luxe Gifting Box', 'festive-luxe-gifting-box', 'regular', 'gifting', 1),
('corporate-gifting', 4, 'Corporate Signature Gifting Box', 'corporate-signature-gifting-box', 'regular', 'gifting', 1),

('beginner-workshops', 2, 'Workshop Seat Package', 'workshop-seat-package', 'regular', 'course', 0),
('eggless-baking', 2, 'Eggless Masterclass Seat', 'eggless-masterclass-seat', 'regular', 'course', 0),
('festive-workshops', 2, 'Festive Workshop Seat', 'festive-workshop-seat', 'regular', 'course', 0),
('professional-basics', 2, 'Professional Basics Seat', 'professional-basics-seat', 'regular', 'course', 0),

('corporate-orders', 3, 'Corporate Bulk Cake Pack', 'corporate-bulk-cake-pack', 'regular', 'b2b', 1),
('reseller-cake-shop-owners', 3, 'Reseller Stock Cake Pack', 'reseller-stock-cake-pack', 'regular', 'b2b', 1),
('bulk-dessert-orders', 3, 'Bulk Dessert Service Pack', 'bulk-dessert-service-pack', 'regular', 'b2b', 1),
('event-orders', 3, 'Event Dessert Table Pack', 'event-dessert-table-pack', 'regular', 'b2b', 1),
('request-quote', 2, 'Custom Quote Product Set', 'custom-quote-product-set', 'regular', 'b2b', 1);

SET @sku = 100000;

WITH RECURSIVE seq(n) AS (
  SELECT 1
  UNION ALL
  SELECT n + 1 FROM seq WHERE n < 20
)
INSERT INTO products (
  name, slug, short_description, long_description,
  flavour_notes, texture_notes, ingredients_summary, packaging_note, topper_note,
  sku, collection_category_id, subcategory_id, child_category_id,
  occasion_tag, dietary_tag, availability_status, lead_time_hours, customisation_note,
  delivery_eligible, pickup_eligible, featured_image, starting_price, base_price, discount_price,
  stock_quantity, is_featured, is_bestseller, seo_title, seo_description, is_b2b_enabled, b2b_minimum_quantity
)
SELECT
  CONCAT(sp.title_prefix, ' ', LPAD(seq.n, 2, '0')) AS name,
  CONCAT(sp.slug_prefix, '-', LPAD(seq.n, 2, '0')) AS slug,
  CONCAT('Premium ', lc.name, ' selection with signature finish and balanced sweetness.') AS short_description,
  CONCAT(
    'This handcrafted creation is prepared in small batches using premium couverture, fresh dairy, and house-made components to maintain a refined finish and clean flavor profile. ',
    'Each order is layered, rested, and finished by our pastry team for stable transport and elegant presentation. ',
    'The profile is designed for celebrations where visual detail and reliable texture both matter. ',
    'You can share preferred color palette, message plaque copy, and topper requirements at checkout. ',
    'Lead time and slot selection rules are applied before final confirmation for fresh production scheduling.'
  ) AS long_description,
  'Balanced sweetness with cocoa depth and aromatic dairy notes.' AS flavour_notes,
  'Soft sponge structure with smooth frosting and stable slicing texture.' AS texture_notes,
  'Premium flour, cultured dairy, couverture chocolate, cane sugar, natural flavors.' AS ingredients_summary,
  'Delivered in rigid premium box with food-safe support board and care card.' AS packaging_note,
  'Custom topper text supported where design format permits.' AS topper_note,
  CONCAT('CK', LPAD((@sku := @sku + 1), 8, '0')) AS sku,
  CASE WHEN p2.id IS NOT NULL THEN p2.id WHEN p1.id IS NOT NULL THEN p1.id ELSE lc.id END AS collection_category_id,
  CASE WHEN p2.id IS NOT NULL THEN p1.id WHEN p1.id IS NOT NULL THEN lc.id ELSE NULL END AS subcategory_id,
  CASE WHEN p2.id IS NOT NULL THEN lc.id ELSE NULL END AS child_category_id,
  sp.occasion_tag,
  sp.dietary_tag,
  'in_stock' AS availability_status,
  CASE
    WHEN lc.slug LIKE 'wedding-%' THEN 72
    WHEN lc.slug LIKE 'birthday-%' OR lc.slug LIKE 'anniversary-%' OR lc.slug LIKE 'baby-shower-%' THEN 36
    WHEN lc.slug IN ('request-quote', 'event-orders', 'corporate-orders') THEN 48
    ELSE 24
  END AS lead_time_hours,
  'Please include preferred flavor notes, color palette, writing text, and topper request while placing the order.' AS customisation_note,
  1,
  1,
  CONCAT('/assets/images/products/', lc.slug, '/', sp.slug_prefix, '-', LPAD(seq.n, 2, '0'), '-01.jpg') AS featured_image,
  ROUND(
    CASE
      WHEN lc.slug LIKE 'wedding-%' OR lc.slug LIKE 'corporate-%' THEN 1699 + (seq.n * 70)
      WHEN lc.slug LIKE 'birthday-%' OR lc.slug LIKE 'anniversary-%' THEN 1199 + (seq.n * 55)
      WHEN lc.slug IN ('hampers', 'platters', 'festive-gifting', 'corporate-gifting') THEN 1499 + (seq.n * 60)
      WHEN lc.slug IN ('brownies','cookies','chocolates','mini-tarts','dessert-tubs') THEN 549 + (seq.n * 30)
      ELSE 899 + (seq.n * 45)
    END, 2
  ) AS starting_price,
  ROUND(
    CASE
      WHEN lc.slug LIKE 'wedding-%' OR lc.slug LIKE 'corporate-%' THEN 1699 + (seq.n * 70)
      WHEN lc.slug LIKE 'birthday-%' OR lc.slug LIKE 'anniversary-%' THEN 1199 + (seq.n * 55)
      WHEN lc.slug IN ('hampers', 'platters', 'festive-gifting', 'corporate-gifting') THEN 1499 + (seq.n * 60)
      WHEN lc.slug IN ('brownies','cookies','chocolates','mini-tarts','dessert-tubs') THEN 549 + (seq.n * 30)
      ELSE 899 + (seq.n * 45)
    END, 2
  ) AS base_price,
  ROUND(
    CASE
      WHEN lc.slug LIKE 'wedding-%' OR lc.slug LIKE 'corporate-%' THEN 1599 + (seq.n * 66)
      WHEN lc.slug LIKE 'birthday-%' OR lc.slug LIKE 'anniversary-%' THEN 1129 + (seq.n * 52)
      WHEN lc.slug IN ('hampers', 'platters', 'festive-gifting', 'corporate-gifting') THEN 1419 + (seq.n * 57)
      WHEN lc.slug IN ('brownies','cookies','chocolates','mini-tarts','dessert-tubs') THEN 519 + (seq.n * 28)
      ELSE 849 + (seq.n * 42)
    END, 2
  ) AS discount_price,
  60,
  IF(seq.n % 6 = 0, 1, 0) AS is_featured,
  IF(seq.n % 5 = 0, 1, 0) AS is_bestseller,
  CONCAT(sp.title_prefix, ' | Cakeouflage') AS seo_title,
  CONCAT('Order ', sp.title_prefix, ' with delivery or pickup in Nashik. Variant pricing and custom notes supported.') AS seo_description,
  sp.is_b2b_enabled,
  CASE WHEN sp.is_b2b_enabled = 1 THEN 10 ELSE NULL END AS b2b_minimum_quantity
FROM seed_plan sp
JOIN categories lc ON lc.slug = sp.leaf_slug
LEFT JOIN categories p1 ON p1.id = lc.parent_id
LEFT JOIN categories p2 ON p2.id = p1.parent_id
JOIN seq ON seq.n <= sp.item_count;

INSERT INTO product_images (product_id, image_url, alt_text, sort_order)
SELECT p.id, CONCAT('/assets/images/products/', lc.slug, '/', p.slug, '-01.jpg'), CONCAT(p.name, ' hero image'), 1
FROM products p
JOIN categories lc ON lc.id = COALESCE(p.child_category_id, p.subcategory_id, p.collection_category_id);

INSERT INTO product_images (product_id, image_url, alt_text, sort_order)
SELECT p.id, CONCAT('/assets/images/products/', lc.slug, '/', p.slug, '-02.jpg'), CONCAT(p.name, ' gallery image'), 2
FROM products p
JOIN categories lc ON lc.id = COALESCE(p.child_category_id, p.subcategory_id, p.collection_category_id);

INSERT INTO product_images (product_id, image_url, alt_text, sort_order)
SELECT p.id, CONCAT('/assets/images/products/', lc.slug, '/', p.slug, '-03.jpg'), CONCAT(p.name, ' detail image'), 3
FROM products p
JOIN categories lc ON lc.id = COALESCE(p.child_category_id, p.subcategory_id, p.collection_category_id);

DROP TEMPORARY TABLE IF EXISTS variant_template;
CREATE TEMPORARY TABLE variant_template (
  variant_label VARCHAR(40),
  weight_or_size VARCHAR(40),
  multiplier DECIMAL(8,3)
);

INSERT INTO variant_template (variant_label, weight_or_size, multiplier) VALUES
('1 lb', '1 lb', 1.00),
('1.5 lb', '1.5 lb', 1.28),
('2 lb', '2 lb', 1.56),
('2.5 lb', '2.5 lb', 1.86),
('3 lb', '3 lb', 2.18),
('4 lb', '4 lb', 2.72);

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
  24,
  REPLACE(vt.weight_or_size, ' ', ''),
  IF(vt.variant_label = '1 lb', 1, 0),
  1
FROM products p
CROSS JOIN variant_template vt;

INSERT INTO b2b_accounts (user_id, company_name, account_type, gst_number, company_phone, company_email, approval_status, notes)
VALUES
((SELECT id FROM users WHERE email = 'b2b@cakeouflage.com'), 'Nashik Corporate Events LLP', 'corporate_client', '27ABCDE1234F1Z5', '9999901234', 'procurement@nashikevents.com', 'approved', 'Approved for recurring gifting and event orders.');

INSERT INTO b2b_addresses (b2b_account_id, address_type, recipient_name, phone, line1, city, state, postal_code, is_default)
VALUES
((SELECT id FROM b2b_accounts LIMIT 1), 'billing', 'Accounts Team', '9999901234', 'Business Park Tower A', 'Nashik', 'Maharashtra', '422003', 1),
((SELECT id FROM b2b_accounts LIMIT 1), 'shipping', 'Operations Team', '9999901235', 'Warehouse Gate 2', 'Nashik', 'Maharashtra', '422004', 1);

INSERT INTO settings (`key`, `value`) VALUES
('catalog.menu.mode', 'mega'),
('catalog.default.sort', 'featured'),
('delivery.radius.km', '30'),
('brand.tagline', 'We bake sweet wonderful happy memories')
ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
