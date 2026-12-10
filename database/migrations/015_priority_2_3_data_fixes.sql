-- Migration 015: Priority 2 & Priority 3 Data Fixes
-- Vision Jeunesse Nouvelle

-- ============================================================================
-- 1. Programs & Social Enterprise (Tasks 6 & 16)
-- ============================================================================

-- Insert Lamennais Media & Studio as the 6th program / creative social enterprise
INSERT INTO `programs` (
    `id`, `title`, `subtitle`, `slug`, `short_description`, `full_description`, 
    `areas_of_work`, `who_we_serve`, `featured_image`, `icon`, `display_order`, 
    `is_featured`, `status`, `lang`
) VALUES (
    7, 
    'Lamennais Media & Studio', 
    'Creative Media, Audio & Video Production Social Enterprise', 
    'lamennais-media-studio', 
    'Professional audio recording, video production, photography, and digital creative skills training empowering youth through self-sustaining creative enterprises.', 
    '<p>Lamennais Media & Studio is Vision Jeunesse Nouvelle\'s creative social enterprise and digital hub in Rubavu. Operating state-of-the-art recording equipment, video cameras, and multimedia editing suites, the studio produces commercial audiovisual content while providing hands-on creative arts training, audio engineering internships, and digital marketing skills to talented Rwandan youth.</p><h3>Key Offerings</h3><ul><li>Professional multi-track audio recording and music production</li><li>Documentary filmmaking, event videography, and photography</li><li>Podcast production and broadcast media editing</li><li>Creative youth mentorship in multimedia and digital arts</li></ul>', 
    '[\"Professional Audio Recording\", \"Video Production & Film\", \"Photography Services\", \"Digital Media Training\"]', 
    'Youth artists, creative entrepreneurs, community members, and media professionals across Western Province.', 
    'assets/images/home/Studio_lamennais.webp', 
    'bi-mic-fill', 
    6, 
    1, 
    'published', 
    'en'
) ON DUPLICATE KEY UPDATE 
    `title` = VALUES(`title`),
    `subtitle` = VALUES(`subtitle`),
    `short_description` = VALUES(`short_description`),
    `featured_image` = VALUES(`featured_image`),
    `icon` = VALUES(`icon`),
    `display_order` = VALUES(`display_order`),
    `is_featured` = VALUES(`is_featured`),
    `status` = VALUES(`status`);

-- Standardize display order for homepage cards
UPDATE `programs` SET `display_order` = 1 WHERE `slug` = 'education';
UPDATE `programs` SET `display_order` = 2 WHERE `slug` = 'economic-empowerment';
UPDATE `programs` SET `display_order` = 3 WHERE `slug` = 'health';
UPDATE `programs` SET `display_order` = 4 WHERE `slug` = 'peace-building';
UPDATE `programs` SET `display_order` = 5 WHERE `slug` = 'sports-culture-arts';
UPDATE `programs` SET `display_order` = 6 WHERE `slug` = 'lamennais-media-studio';

-- Update homepage setting to show all 6 program cards
UPDATE `settings` SET `setting_value` = '6' WHERE `setting_key` = 'homepage_programs_count';

-- ============================================================================
-- 2. News Categories & Article Mappings (Tasks 11 & 14 & 15)
-- ============================================================================

-- Assign explicit valid categories to unassigned published articles
-- Article 10 (VTC Tailoring Internships) -> Education (Category ID 6)
UPDATE `news` SET `category_id` = 6 WHERE `id` = 10;

-- Article 20 (Countering Hate Speech) -> Peacebuilding (Category ID 10)
UPDATE `news` SET `category_id` = 10 WHERE `id` = 20;

-- Replace author 'Administrator' with professional byline 'Communications Team'
UPDATE `news` SET `author` = 'Communications Team' WHERE `author` = 'Administrator' OR `author` IS NULL OR `author` = '';

-- Localize hotlinked news images and add photo credits
-- Article 23: Izuba Radio & TV
UPDATE `news` 
SET `featured_image` = 'assets/images/news/news-23-izubaradiotv.webp',
    `image_caption` = 'Photo credit: Izuba Radio & TV',
    `image_alt` = 'Parents meeting in Rubavu - Photo credit: Izuba Radio & TV'
WHERE `id` = 23;

-- Article 20: Countering Hate Speech
UPDATE `news` 
SET `featured_image` = 'assets/images/news/news-20-hate-speech.webp',
    `image_alt` = 'Validation of National Action Plan to Prevent and Combat Hate Speech at Kigali Genocide Memorial'
WHERE `id` = 20;

-- Article 19: Inter-Camp Tournament
UPDATE `news` 
SET `og_image` = 'assets/images/news/news-19-intercamp-og.webp'
WHERE `id` = 19;

-- Article 22: Replace inline Twitter hotlink in article content with local image
UPDATE `news` 
SET `content` = REPLACE(`content`, 'https://pbs.twimg.com/media/HDmG7B1WEAEHhX8?format=jpg&amp;name=medium', 'assets/images/news/news-22-gbv-training.webp')
WHERE `id` = 22;

UPDATE `news` 
SET `content` = REPLACE(`content`, 'https://pbs.twimg.com/media/HDmG7B1WEAEHhX8?format=jpg&name=medium', 'assets/images/news/news-22-gbv-training.webp')
WHERE `id` = 22;

-- ============================================================================
-- 3. Publications Cleanups (Task 13)
-- ============================================================================

-- Fix stray space before comma in Inyandiko publication
UPDATE `publications` 
SET `title` = 'Inyandiko ngufi isobanura, Vision Jeunesse Nouvelle' 
WHERE `title` LIKE '%Inyandiko ngufi isobanura ,%' OR `id` = 107;

-- Fix Annual Report title to Title Case and match publication year
UPDATE `publications` 
SET `title` = 'Annual Report 2025', 
    `year` = 2025,
    `publication_date` = '2025-12-31'
WHERE `slug` LIKE '%annual-report%' OR `id` = 108;

-- ============================================================================
-- 4. Staff & Department Cleanups (Tasks 19, 20, 23)
-- ============================================================================

-- Reassign staff with job titles stored as departments to real departments
-- Move Jean de Dieu HAGENIMANA, Marie UWANKANA, Théophile DUSENGIMANA to Administration (ID 1)
UPDATE `staff` 
SET `department` = 'Administration', `department_id` = 1 
WHERE `id` IN (4, 15, 50);

-- Move Frodouard NZAMURAMBAHO (Driver) to General service (ID 6)
UPDATE `staff` 
SET `department` = 'General service', `department_id` = 6 
WHERE `id` = 23;

-- Fix Jean Bosco NIYITEGEKA MBONYURUGO: position is Communication and Visibility Officer, Department is Administration
UPDATE `staff` 
SET `position` = 'Communication and Visibility Officer',
    `department` = 'Administration',
    `department_id` = 1 
WHERE `id` = 32;

-- Deactivate bogus department records
UPDATE `departments` SET `status` = 'inactive' WHERE `id` IN (2, 5);

-- Standardize key staff leadership and set 6 featured leaders for homepage team grid
UPDATE `staff` SET `is_featured` = 1 WHERE `id` IN (21, 5, 48, 34, 4, 6);

-- ============================================================================
-- 5. Contact Information Settings (Task 21)
-- ============================================================================

UPDATE `settings` 
SET `setting_value` = 'info@visionjeunessenouvelle.org.rw' 
WHERE `setting_key` IN ('contact_email', 'contact_email_general');

UPDATE `settings` 
SET `setting_value` = '+250 784 847 218' 
WHERE `setting_key` = 'contact_phone';

UPDATE `settings` 
SET `setting_value` = 'Western Province, Rubavu District, Gisenyi Sector, Nengo Cell, Gikarani Village, opposite Gisenyi Public Beach' 
WHERE `setting_key` = 'contact_address';

-- ============================================================================
-- 6. Partners & Donors: Move USAID to Past Partners (Task 22)
-- ============================================================================

UPDATE `partners` 
SET `category` = 'Past Partners',
    `display_order` = 99 
WHERE `id` = 8;

-- ============================================================================
-- 7. Media Library Alt Texts & Asset Renaming (Task 26)
-- ============================================================================

-- Specific descriptive alt text for generic image records
UPDATE `media` 
SET `alt_text` = 'Vision Jeunesse Nouvelle vocational training students celebrating their graduation in Rubavu',
    `title` = 'VJN Vocational Training Centre Graduation'
WHERE `id` = 62;

UPDATE `media` 
SET `stored_name` = 'kids-swimmer.jpg',
    `file_path` = 'public/assets/images/home/kids-swimmer.jpg',
    `file_url` = 'assets/images/home/kids-swimmer.jpg',
    `thumbnail_url` = 'assets/images/home/kids-swimmer.jpg',
    `alt_text` = 'Youth swimmers practicing strokes in a swimming and water safety lesson at Lake Kivu in Rubavu',
    `title` = 'Youth Swimming and Sports for Peace in Lake Kivu'
WHERE `id` = 63;

UPDATE `media` 
SET `alt_text` = 'VJN Vocational Training Centre students learning automotive diagnostics and vehicle mechanics in the practical workshop',
    `title` = 'VJN Automotive Mechanics Workshop Training'
WHERE `id` = 66;

UPDATE `media` 
SET `alt_text` = 'Youth athletes participating in the swimming and sports competition for peace in Lake Kivu, Rubavu',
    `title` = 'Sports and Swimming Competition for Peace'
WHERE `id` = 89;

UPDATE `media` 
SET `alt_text` = 'Young people engaging in community peacebuilding dialogue and cross-border reconciliation workshop',
    `title` = 'Inter-Community Peacebuilding Dialogue'
WHERE `id` = 90;

UPDATE `media` 
SET `alt_text` = 'Youth leadership and conflict resolution training session organized by Vision Jeunesse Nouvelle',
    `title` = 'Youth Leadership for Peace Training'
WHERE `id` = 91;

UPDATE `media` 
SET `alt_text` = 'Community gathering celebrating peace and youth collaboration in Western Province, Rwanda',
    `title` = 'Community Celebration of Youth and Peace'
WHERE `id` = 92;
