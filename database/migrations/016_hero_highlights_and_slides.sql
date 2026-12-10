-- ============================================================================
-- 016: Key facts on hero slides + five new homepage slides
--
-- Import once in phpMyAdmin (select the website database first). Safe to run
-- again: the columns are only added if missing and a slide is only inserted if
-- no slide with the same headline exists.
--
-- Every statement of fact in the slides comes from the program pages, the
-- volunteer page and the donation settings already on the website.
-- ============================================================================

SET NAMES utf8mb4;

-- 1. Columns for the "key facts" chips --------------------------------------
SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'hero_slides' AND COLUMN_NAME = 'highlights');
SET @ddl := IF(@has = 0,
    'ALTER TABLE hero_slides ADD COLUMN highlights VARCHAR(255) DEFAULT NULL AFTER badge, ADD COLUMN highlights_fr VARCHAR(255) DEFAULT NULL AFTER highlights',
    'DO 0');
PREPARE stmt FROM @ddl;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 2. Make room after the three slides visitors see today ---------------------
-- The homepage now rotates through eight slides. Published slides that were
-- hidden by the old three-slide limit are moved behind the new ones, so they do
-- not suddenly appear.
SET @added := (SELECT COUNT(*) FROM hero_slides WHERE title IN (
    'Peace Begins\nWith Young People.', 'Healthy Youth.\nStronger Communities.',
    'Every Young Mother\nDeserves a Second Chance.', 'Share Your Skills.\nShape a Future.',
    'Your Gift Opens\nthe Next Door.'));
SET @cut := (SELECT display_order FROM hero_slides
             WHERE status = 'published'
               AND (start_at IS NULL OR start_at <= NOW()) AND (end_at IS NULL OR end_at >= NOW())
             ORDER BY display_order, id LIMIT 2, 1);
SET @cut := COALESCE(@cut, (SELECT COALESCE(MAX(display_order), 0) FROM hero_slides));
UPDATE hero_slides SET display_order = display_order + 100 WHERE @added = 0 AND display_order > @cut;

-- 3. The five new slides ------------------------------------------------------
INSERT INTO hero_slides
 (eyebrow, title, description, highlights, eyebrow_fr, title_fr, description_fr, highlights_fr,
  desktop_image, mobile_image, alt_text, focal_x, focal_y, text_align, overlay_strength,
  primary_cta_text, primary_cta_url, primary_cta_text_fr,
  secondary_cta_text, secondary_cta_url, secondary_cta_text_fr, display_order, status)
SELECT
 'PEACE BUILDING',
 'Peace Begins\nWith Young People.',
 'Young peace ambassadors practise civic dialogue and active non-violence, support one another through trauma healing and lead community initiatives together.',
 'Youth peace clubs | Trauma healing | Regional dialogue',
 'CONSOLIDATION DE LA PAIX',
 'La paix commence\navec les jeunes.',
 'De jeunes ambassadeurs de la paix pratiquent le dialogue citoyen et la non-violence active, s''entraident pour guérir les traumatismes et mènent des initiatives communautaires.',
 'Clubs de paix | Guérison des traumatismes | Dialogue régional',
 'assets/images/hero/peace-2560.jpg', 'assets/images/hero/peace-m-900.jpg',
 'A large group of young peace ambassadors in blue shirts standing together at a Vision Jeunesse Nouvelle dialogue event',
 50, 40, 'left', 78,
 'Explore Peace Building', 'programs/peace-building', 'Découvrir la paix',
 'All Programs', 'programs', 'Tous les programmes', COALESCE(@cut, 0) + 1, 'published'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM hero_slides WHERE title = 'Peace Begins\nWith Young People.');

INSERT INTO hero_slides
 (eyebrow, title, description, highlights, eyebrow_fr, title_fr, description_fr, highlights_fr,
  desktop_image, mobile_image, alt_text, focal_x, focal_y, text_align, overlay_strength,
  primary_cta_text, primary_cta_url, primary_cta_text_fr,
  secondary_cta_text, secondary_cta_url, secondary_cta_text_fr, display_order, status)
SELECT
 'HEALTH & WELLBEING',
 'Healthy Youth.\nStronger Communities.',
 'Youth-friendly health education, confidential counseling, nutrition outreach and support for survivors of gender-based violence, for young people aged 10 to 24.',
 'Confidential counseling | HIV prevention | Mental health',
 'SANTÉ & BIEN-ÊTRE',
 'Des jeunes en bonne santé.\nDes communautés plus fortes.',
 'Éducation à la santé adaptée aux jeunes, écoute confidentielle, appui nutritionnel et soutien aux victimes de violences basées sur le genre, pour les 10 à 24 ans.',
 'Écoute confidentielle | Prévention du VIH | Santé mentale',
 'assets/images/hero/wellbeing-2560.jpg', 'assets/images/hero/wellbeing-m-900.jpg',
 'Volunteers serving a warm meal to children during a Vision Jeunesse Nouvelle nutrition outreach',
 55, 30, 'left', 76,
 'Explore Health', 'programs/health', 'Découvrir la santé',
 'Talk to Us', 'contact', 'Contactez-nous', COALESCE(@cut, 0) + 2, 'published'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM hero_slides WHERE title = 'Healthy Youth.\nStronger Communities.');

INSERT INTO hero_slides
 (eyebrow, title, description, highlights, eyebrow_fr, title_fr, description_fr, highlights_fr,
  desktop_image, mobile_image, alt_text, focal_x, focal_y, text_align, overlay_strength,
  primary_cta_text, primary_cta_url, primary_cta_text_fr,
  secondary_cta_text, secondary_cta_url, secondary_cta_text_fr, display_order, status)
SELECT
 'YOUNG MOTHERS',
 'Every Young Mother\nDeserves a Second Chance.',
 'Maternal care, counseling and practical skills such as tailoring help young mothers look after their children and build their own self-reliance.',
 'Maternal care | Counseling | Tailoring skills',
 'JEUNES MÈRES',
 'Chaque jeune mère mérite\nune seconde chance.',
 'Soins maternels, accompagnement et compétences pratiques comme la couture aident les jeunes mères à prendre soin de leurs enfants et à gagner leur autonomie.',
 'Santé maternelle | Accompagnement | Couture',
 'assets/images/hero/mothers-1920.jpg', 'assets/images/hero/mothers-m-900.jpg',
 'A Vision Jeunesse Nouvelle facilitator leading a session with young mothers holding their babies',
 70, 45, 'left', 86,
 'How We Support Mothers', 'programs/health', 'Notre accompagnement',
 'Support Young Mothers', 'donate', 'Soutenir une mère', COALESCE(@cut, 0) + 3, 'published'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM hero_slides WHERE title = 'Every Young Mother\nDeserves a Second Chance.');

INSERT INTO hero_slides
 (eyebrow, title, description, highlights, eyebrow_fr, title_fr, description_fr, highlights_fr,
  desktop_image, mobile_image, alt_text, focal_x, focal_y, text_align, overlay_strength,
  primary_cta_text, primary_cta_url, primary_cta_text_fr,
  secondary_cta_text, secondary_cta_url, secondary_cta_text_fr, display_order, status)
SELECT
 'VOLUNTEER WITH US',
 'Share Your Skills.\nShape a Future.',
 'Tutor, coach or mentor young people in Rubavu. Join weekend workshops, weekday tutoring or a short project, and receive an official certificate of volunteer service.',
 'Flexible schedules | Service certificate | On-site or hybrid',
 'DEVENEZ BÉNÉVOLE',
 'Partagez vos talents.\nFaçonnez un avenir.',
 'Accompagnez les jeunes de Rubavu : ateliers le week-end, soutien scolaire en semaine ou projet de courte durée, avec un certificat officiel de service bénévole.',
 'Horaires flexibles | Certificat de service | Sur place ou hybride',
 'assets/images/hero/volunteer-2560.jpg', 'assets/images/hero/volunteer-m-900.jpg',
 'Young people in blue Vision Jeunesse Nouvelle shirts standing together outside the centre',
 50, 45, 'left', 78,
 'Apply to Volunteer', 'volunteer', 'Devenir bénévole',
 'Contact Us', 'contact', 'Contactez-nous', COALESCE(@cut, 0) + 4, 'published'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM hero_slides WHERE title = 'Share Your Skills.\nShape a Future.');

INSERT INTO hero_slides
 (eyebrow, title, description, highlights, eyebrow_fr, title_fr, description_fr, highlights_fr,
  desktop_image, mobile_image, alt_text, focal_x, focal_y, text_align, overlay_strength,
  primary_cta_text, primary_cta_url, primary_cta_text_fr,
  secondary_cta_text, secondary_cta_url, secondary_cta_text_fr, display_order, status)
SELECT
 'SUPPORT OUR WORK',
 'Your Gift Opens\nthe Next Door.',
 'Give to vocational training, young mothers, health, peace or sport. Mobile Money donors can pay with MTN MoMo Pay code 7620.',
 'MoMo Pay 7620 | One-time or monthly | Choose your cause',
 'SOUTENEZ NOTRE ACTION',
 'Votre don ouvre\nla prochaine porte.',
 'Soutenez la formation professionnelle, les jeunes mères, la santé, la paix ou le sport. Par Mobile Money, payez avec le code MTN MoMo Pay 7620.',
 'MoMo Pay 7620 | Ponctuel ou mensuel | Choisissez votre cause',
 'assets/images/hero/give-2560.jpg', 'assets/images/hero/give-m-900.jpg',
 'Graduates holding up their certificates after completing training with Vision Jeunesse Nouvelle',
 50, 60, 'left', 76,
 'Donate Now', 'donate', 'Faire un don',
 'Our Partners', 'partners', 'Nos partenaires', COALESCE(@cut, 0) + 5, 'published'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM hero_slides WHERE title = 'Your Gift Opens\nthe Next Door.');
