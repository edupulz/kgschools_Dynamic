ALTER TABLE admission_enquiries
    ADD COLUMN is_demo TINYINT(1) NOT NULL DEFAULT 0 AFTER notes,
    ADD INDEX idx_enquiries_demo (school_id, is_demo);

ALTER TABLE job_applications
    ADD COLUMN is_demo TINYINT(1) NOT NULL DEFAULT 0 AFTER notes,
    ADD INDEX idx_applications_demo (school_id, is_demo);

INSERT INTO settings (school_id, setting_group, setting_key, setting_value)
SELECT id, 'admissions', 'admission_seats_json', '{"Pre-Primary":90,"Primary":150,"Secondary":150,"Higher Secondary":120}'
FROM schools
WHERE slug = 'kg-schools'
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);
