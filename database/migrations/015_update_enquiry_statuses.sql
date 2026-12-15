-- Migration 015: Align admission_enquiries status enum with New, Contacted, Visited, Admitted, Rejected

ALTER TABLE admission_enquiries
    MODIFY COLUMN status ENUM('new', 'contacted', 'visited', 'admitted', 'rejected', 'enrolled', 'archived') NOT NULL DEFAULT 'new';

UPDATE admission_enquiries SET status = 'admitted' WHERE status = 'enrolled';
UPDATE admission_enquiries SET status = 'rejected' WHERE status = 'archived';

ALTER TABLE admission_enquiries
    MODIFY COLUMN status ENUM('new', 'contacted', 'visited', 'admitted', 'rejected') NOT NULL DEFAULT 'new';
