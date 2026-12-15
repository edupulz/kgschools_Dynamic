INSERT INTO page_sections (school_id, page_id, section_key, section_type, eyebrow, title, subtitle, image_id, cta_label, cta_url, sort_order, is_active)
SELECT
    p.school_id,
    p.id,
    'parent_band',
    'parent_band',
    NULL,
    'Parent Connect App',
    'Attendance, progress and announcements — in real time.',
    NULL,
    'Get it on Google Play',
    'https://play.google.com/store/apps/details?id=com.vijayantech.komarasamy_gounder_mhss&hl=en_IN',
    5,
    1
FROM pages p
WHERE p.slug = 'home'
  AND NOT EXISTS (
      SELECT 1 FROM page_sections ps WHERE ps.page_id = p.id AND ps.section_key = 'parent_band'
  );

INSERT INTO page_sections (school_id, page_id, section_key, section_type, eyebrow, title, subtitle, image_id, cta_label, cta_url, sort_order, is_active)
SELECT
    p.school_id,
    p.id,
    'brochure',
    'brochure',
    'PROSPECTUS',
    'School Brochure',
    'Explore our academic programs from Pre-Primary to Class XII, campus facilities, extra-curricular activities, and admission guidelines in our official school brochure.',
    (SELECT m.id FROM media m WHERE m.school_id = p.school_id AND m.filename = 'brochure.webp' LIMIT 1),
    'Download Brochure',
    'https://www.kgschools.org/wp-content/uploads/2026/04/kgschool_broucher.pdf',
    6,
    1
FROM pages p
WHERE p.slug = 'home'
  AND NOT EXISTS (
      SELECT 1 FROM page_sections ps WHERE ps.page_id = p.id AND ps.section_key = 'brochure'
  );
