-- Migration 014: Priority 1 Data Fixes & Typo Corrections
-- Vision Jeunesse Nouvelle

-- 1. Fix typos in positions
UPDATE `staff` SET `position` = 'Logistics Officer' WHERE `position` LIKE '%Logistics Ofiicer%';
UPDATE `staff` SET `position` = 'Storekeeper' WHERE `position` = 'Store Keeperer';
UPDATE `staff` SET `position` = 'Teacher in Beauty and Hairdressing' WHERE `position` = 'Teacher in beauty and Hair dressing';
UPDATE `staff` SET `position` = 'Teacher in Tailoring' WHERE `position` = 'Teacher in tailoring';
UPDATE `staff` SET `position` = 'Teacher in Welding' WHERE `position` = 'Teacher in welding';
UPDATE `staff` SET `position` = 'Teacher in Automobile Mechanics' WHERE `position` = 'Teacher in Automobile';
UPDATE `staff` SET `position` = 'Technical Director of VJN FC' WHERE `position` = 'Technical director of VJN FC';

-- Also synchronize position titles in staff_positions table if present
UPDATE `staff_positions` SET `title` = 'Storekeeper', `slug` = 'storekeeper' WHERE `title` = 'Store Keeperer';
UPDATE `staff_positions` SET `title` = 'Teacher in Beauty and Hairdressing', `slug` = 'teacher-in-beauty-and-hairdressing' WHERE `title` = 'Teacher in beauty and Hair dressing';
UPDATE `staff_positions` SET `title` = 'Teacher in Tailoring', `slug` = 'teacher-in-tailoring' WHERE `title` = 'Teacher in tailoring';
UPDATE `staff_positions` SET `title` = 'Teacher in Welding', `slug` = 'teacher-in-welding' WHERE `title` = 'Teacher in welding';
UPDATE `staff_positions` SET `title` = 'Teacher in Automobile Mechanics', `slug` = 'teacher-in-automobile-mechanics' WHERE `title` = 'Teacher in Automobile';
UPDATE `staff_positions` SET `title` = 'Technical Director of VJN FC', `slug` = 'technical-director-of-vjn-fc' WHERE `title` = 'Technical director of VJN FC';

-- 2. Fix corrupted accent characters in staff names and update transliterated slugs
UPDATE `staff` 
SET `name` = 'Jean Damascène RURIHOSE', 
    `full_name` = 'Jean Damascène RURIHOSE', 
    `slug` = 'jean-damascene-rurihose' 
WHERE `id` = 20;

UPDATE `staff` 
SET `name` = 'Moïse NDAKENGERWA', 
    `full_name` = 'Moïse NDAKENGERWA', 
    `slug` = 'moise-ndakengerwa' 
WHERE `id` = 34;

UPDATE `staff` 
SET `name` = 'Vénant IMANANTIRENGANYA', 
    `full_name` = 'Vénant IMANANTIRENGANYA', 
    `slug` = 'venant-imanantirenganya' 
WHERE `id` = 45;

UPDATE `staff` 
SET `name` = 'Théogène DUSENGIMANA', 
    `full_name` = 'Théogène DUSENGIMANA', 
    `slug` = 'theogene-dusengimana' 
WHERE `id` = 49;

UPDATE `staff` 
SET `name` = 'Théophile DUSENGIMANA', 
    `full_name` = 'Théophile DUSENGIMANA', 
    `slug` = 'theophile-dusengimana' 
WHERE `id` = 50;

-- 3. Mark suspect sample/demo stories as 'draft' (preserves records without public display)
UPDATE `news` SET `status` = 'draft' WHERE `id` IN (12, 13, 14, 15, 16);

-- 4. Shorten excessively long article slug (250+ chars) for Inter-Camp Tournament
UPDATE `news` 
SET `slug` = 'inter-camp-tournament-2026-mahama-refugee-camp' 
WHERE `id` = 19;

-- 5. Clean localhost image URLs in news content
UPDATE `news` 
SET `content` = REPLACE(`content`, 'http://localhost/vjn-php/uploads/', '/uploads/')
WHERE `content` LIKE '%http://localhost/vjn-php/uploads/%';

UPDATE `news` 
SET `content` = REPLACE(`content`, 'http://localhost/vjn-php/public/', '/')
WHERE `content` LIKE '%http://localhost/vjn-php/public/%';
