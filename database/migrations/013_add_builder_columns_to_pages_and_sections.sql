ALTER TABLE pages
    ADD COLUMN banner_image_path VARCHAR(500) DEFAULT NULL AFTER banner_description,
    ADD COLUMN is_system TINYINT(1) NOT NULL DEFAULT 0 AFTER template;

UPDATE pages
SET is_system = 1
WHERE slug IN ('home', 'about', 'academics', 'infrastructure', 'extracurricular', 'admission', 'join-the-team', 'privacy-policy', 'terms-of-service');

ALTER TABLE page_sections
    ADD COLUMN background ENUM('white', 'ivory') NOT NULL DEFAULT 'white' AFTER section_type;
