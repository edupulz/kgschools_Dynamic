-- Migration 014: Add category column to downloads table

ALTER TABLE downloads
    ADD COLUMN category VARCHAR(80) NOT NULL DEFAULT 'General' AFTER title;
