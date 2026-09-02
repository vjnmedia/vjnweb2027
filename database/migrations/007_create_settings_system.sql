-- ============================================================================
-- Migration 007: Comprehensive Settings System for VJN CMS
-- ============================================================================

-- 1. Create centralized settings table
CREATE TABLE IF NOT EXISTS `settings` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `setting_key` VARCHAR(100) NOT NULL UNIQUE,
  `setting_value` LONGTEXT NULL,
  `setting_type` VARCHAR(30) NOT NULL DEFAULT 'string',
  `setting_group` VARCHAR(50) NOT NULL DEFAULT 'general',
  `is_public` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` VARCHAR(36) NULL,
  INDEX `idx_group` (`setting_group`),
  INDEX `idx_public` (`is_public`),
  INDEX `idx_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Seed Default Settings
INSERT INTO `settings` (`setting_key`, `setting_value`, `setting_type`, `setting_group`, `is_public`) VALUES
-- GENERAL
('organization_name', 'Vision Jeunesse Nouvelle', 'string', 'general', 1),
('organization_short_name', 'VJN', 'string', 'general', 1),
('organization_tagline', 'Empowering Youth for a Better Future', 'string', 'general', 1),
('organization_tagline_fr', 'Autonomiser les Jeunes pour un Avenir Meilleur', 'string', 'general', 1),
('organization_description', 'Vision Jeunesse Nouvelle is a non-governmental organization in Rwanda empowering vulnerable youth through vocational training, sports, culture, peace building, and economic initiatives.', 'text', 'general', 1),
('organization_description_fr', 'Vision Jeunesse Nouvelle est une organisation non gouvernementale au Rwanda qui autonomise les jeunes vulnérables grâce à la formation professionnelle, au sport, à la culture, à la consolidation de la paix et aux initiatives économiques.', 'text', 'general', 1),
('organization_founded_year', '2002', 'string', 'general', 1),
('site_url', 'http://localhost/vjn-php', 'url', 'general', 1),
('timezone', 'Africa/Kigali', 'string', 'general', 0),
('default_language', 'en', 'string', 'general', 1),
('date_format', 'M d, Y', 'string', 'general', 1),
('time_format', 'H:i', 'string', 'general', 1),

-- BRANDING & DESIGN
('primary_logo', 'assets/images/VJN_LOGO.jpg', 'string', 'branding', 1),
('light_logo', 'assets/images/logo-white.png', 'string', 'branding', 1),
('footer_logo', 'assets/images/logo-white.png', 'string', 'branding', 1),
('favicon', 'assets/images/favicon.png', 'string', 'branding', 1),
('apple_touch_icon', 'assets/images/apple-touch-icon.png', 'string', 'branding', 1),
('default_og_image', 'assets/images/og-image.png', 'string', 'branding', 1),
('default_placeholder_image', 'assets/images/placeholder.svg', 'string', 'branding', 1),
('brand_primary_color', '#0d47a1', 'color', 'branding', 1),
('brand_secondary_color', '#00695c', 'color', 'branding', 1),
('brand_accent_color', '#f59e0b', 'color', 'branding', 1),
('brand_text_color', '#1e293b', 'color', 'branding', 1),
('brand_heading_color', '#0f172a', 'color', 'branding', 1),
('brand_bg_color', '#ffffff', 'color', 'branding', 1),
('font_heading', 'Poppins', 'string', 'branding', 1),
('font_body', 'Inter', 'string', 'branding', 1),

-- CONTACT INFORMATION
('contact_address', 'Gisenyi, Rubavu District, Western Province, Rwanda', 'string', 'contact', 1),
('contact_city', 'Gisenyi', 'string', 'contact', 1),
('contact_district', 'Rubavu', 'string', 'contact', 1),
('contact_province', 'Western Province', 'string', 'contact', 1),
('contact_country', 'Rwanda', 'string', 'contact', 1),
('contact_phone', '+250 784 847 218', 'string', 'contact', 1),
('contact_phone_secondary', '+250 788 123 456', 'string', 'contact', 1),
('contact_email', 'info@vjn.rw', 'email', 'contact', 1),
('contact_email_general', 'visionjeunesse2050@gmail.com', 'email', 'contact', 1),
('contact_email_inquiries', 'contact@visionjeunessenouvelle.org.rw', 'email', 'contact', 1),
('contact_email_donations', 'donations@vjn.org', 'email', 'contact', 1),
('contact_map_url', 'https://maps.google.com/?q=Rubavu,Rwanda', 'url', 'contact', 1),
('contact_latitude', '-1.6975', 'string', 'contact', 1),
('contact_longitude', '29.2564', 'string', 'contact', 1),

-- SOCIAL MEDIA HANDLES
('social_facebook', 'https://facebook.com/visionjeunesse', 'url', 'social', 1),
('social_twitter', 'https://x.com/visionjeunesse2', 'url', 'social', 1),
('social_instagram', 'https://instagram.com/visionjeunesse2', 'url', 'social', 1),
('social_youtube', 'https://youtube.com/@visionjeunesse', 'url', 'social', 1),
('social_linkedin', 'https://linkedin.com/company/visionjeunesse', 'url', 'social', 1),
('social_whatsapp', '+250784847218', 'string', 'social', 1),
('social_tiktok', '', 'url', 'social', 1),
('social_telegram', '', 'url', 'social', 1),

-- SEO & SEARCH ENGINE CONFIGURATION
('seo_site_title', 'Vision Jeunesse Nouvelle | Empowering Young People in Rwanda', 'string', 'seo', 1),
('seo_default_description', 'Vision Jeunesse Nouvelle empowers young Rwandans through sports, vocational training, arts & culture, peace building, and health initiatives.', 'text', 'seo', 1),
('seo_default_keywords', 'youth empowerment, Rwanda, TVET, vocational training, sports, culture, peace building, Rubavu, Gisenyi', 'string', 'seo', 1),
('seo_og_title', 'Vision Jeunesse Nouvelle - Empowering Rwandan Youth', 'string', 'seo', 1),
('seo_og_description', 'Transforming untapped potential into marketable vocational mastery, athletic excellence, and civic dialogue.', 'text', 'seo', 1),
('seo_og_image', 'assets/images/og-image.png', 'string', 'seo', 1),
('seo_canonical_base_url', '', 'url', 'seo', 1),
('seo_robots', 'index, follow', 'string', 'seo', 1),
('analytics_google_id', '', 'string', 'seo', 1),
('analytics_gtm_id', '', 'string', 'seo', 1),
('search_console_google_verification', '', 'string', 'seo', 1),
('search_console_bing_verification', '', 'string', 'seo', 1),

-- HOMEPAGE & HERO SETTINGS
('homepage_hero_enabled', '1', 'boolean', 'homepage', 1),
('homepage_stats_enabled', '1', 'boolean', 'homepage', 1),
('homepage_partners_enabled', '1', 'boolean', 'homepage', 1),
('homepage_events_enabled', '1', 'boolean', 'homepage', 1),
('homepage_news_enabled', '1', 'boolean', 'homepage', 1),
('homepage_programs_count', '5', 'integer', 'homepage', 1),
('homepage_news_count', '3', 'integer', 'homepage', 1),
('homepage_events_count', '3', 'integer', 'homepage', 1),
('homepage_staff_count', '6', 'integer', 'homepage', 1),
('homepage_partners_count', '10', 'integer', 'homepage', 1),
('hero_autoplay', '1', 'boolean', 'homepage', 1),
('hero_slide_duration', '6000', 'integer', 'homepage', 1),
('hero_show_navigation', '1', 'boolean', 'homepage', 1),
('hero_show_progress', '1', 'boolean', 'homepage', 1),
('hero_show_cta', '1', 'boolean', 'homepage', 1),
('hero_animation_style', 'fade', 'string', 'homepage', 1),

-- NAVIGATION SETTINGS
('nav_sticky', '1', 'boolean', 'navigation', 1),
('nav_show_donate_btn', '1', 'boolean', 'navigation', 1),
('nav_show_language_switcher', '1', 'boolean', 'navigation', 1),

-- FOOTER SETTINGS
('footer_tagline', 'Empowering young Rwandans through sport, education, peace building, enterprise and health.', 'text', 'footer', 1),
('footer_tagline_fr', 'Autonomiser les jeunes rwandais par le sport, l’éducation, la paix, l’entrepreneuriat et la santé.', 'text', 'footer', 1),
('footer_since_text', 'Serving Rwandan youth since 2002', 'string', 'footer', 1),
('footer_since_text_fr', 'Au service de la jeunesse depuis 2002', 'string', 'footer', 1),
('footer_copyright_template', '© {year} Vision Jeunesse Nouvelle. All rights reserved.', 'string', 'footer', 1),
('footer_copyright_template_fr', '© {year} Vision Jeunesse Nouvelle. Tous droits réservés.', 'string', 'footer', 1),
('footer_show_programs', '1', 'boolean', 'footer', 1),
('footer_show_quick_links', '1', 'boolean', 'footer', 1),
('footer_show_contact', '1', 'boolean', 'footer', 1),
('footer_show_social', '1', 'boolean', 'footer', 1),
('footer_show_back_to_top', '1', 'boolean', 'footer', 1),

-- CONTENT MODULE SETTINGS
('news_per_page', '9', 'integer', 'content', 1),
('news_show_author', '1', 'boolean', 'content', 1),
('news_show_date', '1', 'boolean', 'content', 1),
('news_show_reading_time', '1', 'boolean', 'content', 1),
('news_show_related', '1', 'boolean', 'content', 1),
('news_show_social_share', '1', 'boolean', 'content', 1),
('news_enable_comments', '0', 'boolean', 'content', 1),
('publications_per_page', '12', 'integer', 'content', 1),
('publications_show_downloads', '1', 'boolean', 'content', 1),
('publications_show_filesize', '1', 'boolean', 'content', 1),
('publications_show_type_filter', '1', 'boolean', 'content', 1),
('programs_per_page', '10', 'integer', 'content', 1),
('programs_show_brochure_cta', '1', 'boolean', 'content', 1),
('programs_show_areas', '1', 'boolean', 'content', 1),
('staff_per_page', '12', 'integer', 'content', 1),
('staff_show_departments', '1', 'boolean', 'content', 1),
('staff_show_positions', '1', 'boolean', 'content', 1),
('staff_show_leadership', '1', 'boolean', 'content', 1),
('donations_momo_code', '*182*8*1*123456# (Code: 123456)', 'string', 'content', 1),
('donations_airtel_code', '*182*8*1*654321# (Code: 654321)', 'string', 'content', 1),
('donations_paypal_email', 'donations@vjn.org', 'email', 'content', 1),
('donations_bank_details', 'Bank of Kigali: 000123-456789-01 (Vision Jeunesse Nouvelle)', 'string', 'content', 1),

-- MEDIA SETTINGS
('media_max_image_size_mb', '5', 'integer', 'media', 1),
('media_max_document_size_mb', '20', 'integer', 'media', 1),
('media_allowed_image_types', 'jpg,jpeg,png,webp,gif', 'string', 'media', 1),
('media_allowed_doc_types', 'pdf,doc,docx,xls,xlsx', 'string', 'media', 1),
('media_image_quality', '85', 'integer', 'media', 1),
('media_generate_webp', '1', 'boolean', 'media', 1),

-- EMAIL & SMTP SETTINGS
('mail_from_name', 'Vision Jeunesse Nouvelle', 'string', 'email', 0),
('mail_from_email', 'noreply@visionjeunessenouvelle.org.rw', 'email', 'email', 0),
('mail_reply_to', 'info@vjn.rw', 'email', 'email', 0),
('smtp_host', 'localhost', 'string', 'email', 0),
('smtp_port', '587', 'integer', 'email', 0),
('smtp_encryption', 'tls', 'string', 'email', 0),
('smtp_username', '', 'string', 'email', 0),
('smtp_password', '', 'string', 'email', 0),
('contact_form_recipient', 'contact@visionjeunessenouvelle.org.rw', 'email', 'email', 0),
('contact_form_auto_reply', '1', 'boolean', 'email', 0),
('contact_form_auto_reply_subject', 'Thank you for contacting Vision Jeunesse Nouvelle', 'string', 'email', 0),
('contact_form_success_message', 'Thank you for reaching out! Our team will get back to you shortly.', 'text', 'email', 1),

-- SECURITY SETTINGS
('session_lifetime_minutes', '120', 'integer', 'security', 0),
('login_max_attempts', '5', 'integer', 'security', 0),
('login_lockout_minutes', '15', 'integer', 'security', 0),
('password_min_length', '8', 'integer', 'security', 0),
('password_require_special', '0', 'boolean', 'security', 0),
('security_csrf_enabled', '1', 'boolean', 'security', 0),

-- MAINTENANCE MODE
('maintenance_mode', '0', 'boolean', 'maintenance', 1),
('maintenance_title', 'Website Under Maintenance', 'string', 'maintenance', 1),
('maintenance_title_fr', 'Site Web en Maintenance', 'string', 'maintenance', 1),
('maintenance_message', 'Vision Jeunesse Nouvelle is currently undergoing scheduled system maintenance to serve you better. We will be back online shortly.', 'text', 'maintenance', 1),
('maintenance_message_fr', 'Vision Jeunesse Nouvelle effectue actuellement une maintenance système programmée pour mieux vous servir. Nous serons de retour très bientôt.', 'text', 'maintenance', 1),
('maintenance_estimated_return', '', 'string', 'maintenance', 1)

ON DUPLICATE KEY UPDATE
  `setting_type` = VALUES(`setting_type`),
  `setting_group` = VALUES(`setting_group`),
  `is_public` = VALUES(`is_public`);

-- 3. Seed Default Menu and Menu Items if empty
INSERT IGNORE INTO `menus` (`id`, `name`, `slug`, `description`, `is_active`) VALUES
(1, 'Main Header Navigation', 'main-menu', 'Primary top navigation bar links for VJN website', 1);

INSERT IGNORE INTO `menu_items` (`id`, `menu_id`, `parent_id`, `title`, `url`, `target`, `icon`, `display_order`, `is_active`) VALUES
(1, 1, 0, 'Home', '', '_self', 'bi-house-door', 1, 1),
(2, 1, 0, 'About Us', 'about', '_self', 'bi-info-circle', 2, 1),
(3, 1, 2, 'About VJN', 'about', '_self', 'bi-info-circle', 1, 1),
(4, 1, 2, 'Our Team & Staff', 'staff', '_self', 'bi-people', 2, 1),
(5, 1, 2, 'Our Partners & Donors', 'partners', '_self', 'bi-buildings', 3, 1),
(6, 1, 2, 'Volunteer With Us', 'volunteer', '_self', 'bi-heart', 4, 1),
(7, 1, 0, 'Programs', 'programs', '_self', 'bi-layers', 3, 1),
(8, 1, 0, 'Events', 'events', '_self', 'bi-calendar-event', 4, 1),
(9, 1, 0, 'News', 'news', '_self', 'bi-newspaper', 5, 1),
(10, 1, 0, 'Publications', 'publications', '_self', 'bi-file-pdf', 6, 1),
(11, 1, 0, 'Contact', 'contact', '_self', 'bi-envelope', 7, 1),
(12, 1, 0, 'Donate', 'donate', '_self', 'bi-heart-fill', 8, 1);
