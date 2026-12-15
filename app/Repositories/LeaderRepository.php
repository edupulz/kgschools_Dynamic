<?php

declare(strict_types=1);

namespace App\Repositories;

final class LeaderRepository extends BaseRepository
{
    public function founder(): ?array
    {
        return $this->fetchOne(
            'SELECT l.*, m.file_path AS photo_path, m.alt_text AS photo_alt
             FROM leaders l
             LEFT JOIN media m ON m.id = l.photo_id AND m.school_id = l.school_id
             WHERE l.school_id = :school_id AND l.is_founder = 1 AND l.is_active = 1
             ORDER BY l.sort_order ASC LIMIT 1',
            ['school_id' => $this->schoolId]
        );
    }

    public function board(): array
    {
        return $this->fetchAll(
            'SELECT l.*, m.file_path AS photo_path, m.alt_text AS photo_alt
             FROM leaders l
             LEFT JOIN media m ON m.id = l.photo_id AND m.school_id = l.school_id
             WHERE l.school_id = :school_id AND l.show_in_board = 1 AND l.is_active = 1
             ORDER BY l.sort_order ASC, l.id ASC',
            ['school_id' => $this->schoolId]
        );
    }

    public function all(): array
    {
        return $this->fetchAll(
            'SELECT l.*, m.file_path AS photo_path
             FROM leaders l
             LEFT JOIN media m ON m.id = l.photo_id AND m.school_id = l.school_id
             WHERE l.school_id = :school_id
             ORDER BY l.sort_order ASC, l.id ASC',
            ['school_id' => $this->schoolId]
        );
    }

    public function findById(int $id): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM leaders WHERE id = :id AND school_id = :school_id LIMIT 1',
            ['id' => $id, 'school_id' => $this->schoolId]
        );
    }

    public function update(int $id, array $data): bool
    {
        return $this->execute(
            'UPDATE leaders
             SET name = :name,
                 role_title = :role_title,
                 quote_eyebrow = :quote_eyebrow,
                 quote_title = :quote_title,
                 quote_html = :quote_html,
                 photo_id = :photo_id,
                 is_founder = :is_founder,
                 show_in_board = :show_in_board,
                 sort_order = :sort_order,
                 is_active = :is_active
             WHERE id = :id AND school_id = :school_id',
            [
                'name' => $data['name'],
                'role_title' => $data['role_title'],
                'quote_eyebrow' => $data['quote_eyebrow'] ?? null,
                'quote_title' => $data['quote_title'] ?? null,
                'quote_html' => $data['quote_html'] ?? null,
                'photo_id' => $data['photo_id'] ?? null,
                'is_founder' => (int) ($data['is_founder'] ?? 0),
                'show_in_board' => (int) ($data['show_in_board'] ?? 1),
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => (int) ($data['is_active'] ?? 1),
                'id' => $id,
                'school_id' => $this->schoolId,
            ]
        );
    }

    public function delete(int $id): bool
    {
        return $this->execute(
            'DELETE FROM leaders WHERE id = :id AND school_id = :school_id',
            ['id' => $id, 'school_id' => $this->schoolId]
        );
    }

    public function create(array $data): int
    {
        $this->execute(
            'INSERT INTO leaders (school_id, name, role_title, bio_html, quote_eyebrow, quote_title, quote_html, photo_id, is_founder, show_in_board, sort_order, is_active)
             VALUES (:school_id, :name, :role_title, :bio_html, :quote_eyebrow, :quote_title, :quote_html, :photo_id, :is_founder, :show_in_board, :sort_order, :is_active)',
            [
                'school_id' => $this->schoolId,
                'name' => $data['name'],
                'role_title' => $data['role_title'],
                'bio_html' => $data['bio_html'] ?? null,
                'quote_eyebrow' => $data['quote_eyebrow'] ?? null,
                'quote_title' => $data['quote_title'] ?? null,
                'quote_html' => $data['quote_html'] ?? null,
                'photo_id' => $data['photo_id'] ?? null,
                'is_founder' => (int) ($data['is_founder'] ?? 0),
                'show_in_board' => (int) ($data['show_in_board'] ?? 1),
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => (int) ($data['is_active'] ?? 1),
            ]
        );

        return $this->lastInsertId();
    }
}
