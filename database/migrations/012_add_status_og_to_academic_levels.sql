ALTER TABLE academic_levels
    ADD COLUMN og_image_path VARCHAR(500) DEFAULT NULL AFTER meta_description,
    ADD COLUMN status ENUM('published', 'draft') NOT NULL DEFAULT 'published' AFTER og_image_path,
    ADD INDEX idx_academic_levels_status (school_id, status, sort_order);
