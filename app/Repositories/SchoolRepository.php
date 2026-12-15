<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class SchoolRepository extends BaseRepository
{
    public function __construct(?PDO $db = null)
    {
        parent::__construct(1, $db);
    }

    public function findDefault(): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM schools WHERE is_active = 1 ORDER BY is_default DESC, id ASC LIMIT 1'
        );
    }

    public function findBySlug(string $slug): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM schools WHERE slug = :slug AND is_active = 1 LIMIT 1',
            ['slug' => $slug]
        );
    }

    public function findById(int $id): ?array
    {
        return $this->fetchOne('SELECT * FROM schools WHERE id = :id LIMIT 1', ['id' => $id]);
    }

    public function all(): array
    {
        return $this->fetchAll('SELECT * FROM schools ORDER BY is_default DESC, name ASC');
    }

    public function create(array $data): int
    {
        $this->execute(
            'INSERT INTO schools (name, short_name, slug, tagline, established_year, address, city, state, pincode, phone_primary, phone_secondary, email, whatsapp_number, map_embed_url, logo_path, brochure_url, parent_app_url, is_default, is_active)
             VALUES (:name, :short_name, :slug, :tagline, :established_year, :address, :city, :state, :pincode, :phone_primary, :phone_secondary, :email, :whatsapp_number, :map_embed_url, :logo_path, :brochure_url, :parent_app_url, :is_default, :is_active)',
            [
                'name' => $data['name'],
                'short_name' => $data['short_name'],
                'slug' => $data['slug'],
                'tagline' => $data['tagline'] ?? null,
                'established_year' => $data['established_year'] ?? null,
                'address' => $data['address'] ?? null,
                'city' => $data['city'] ?? null,
                'state' => $data['state'] ?? null,
                'pincode' => $data['pincode'] ?? null,
                'phone_primary' => $data['phone_primary'] ?? null,
                'phone_secondary' => $data['phone_secondary'] ?? null,
                'email' => $data['email'] ?? null,
                'whatsapp_number' => $data['whatsapp_number'] ?? null,
                'map_embed_url' => $data['map_embed_url'] ?? null,
                'logo_path' => $data['logo_path'] ?? null,
                'brochure_url' => $data['brochure_url'] ?? null,
                'parent_app_url' => $data['parent_app_url'] ?? null,
                'is_default' => (int) ($data['is_default'] ?? 0),
                'is_active' => (int) ($data['is_active'] ?? 1),
            ]
        );

        return $this->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        return $this->execute(
            'UPDATE schools
             SET name = :name,
                 short_name = :short_name,
                 address = :address,
                 phone_primary = :phone_primary,
                 phone_secondary = :phone_secondary,
                 email = :email,
                 whatsapp_number = :whatsapp_number,
                 map_embed_url = :map_embed_url,
                 logo_path = :logo_path,
                 brochure_url = :brochure_url,
                 parent_app_url = :parent_app_url
             WHERE id = :id',
            [
                'name' => $data['name'],
                'short_name' => $data['short_name'],
                'address' => $data['address'] ?? null,
                'phone_primary' => $data['phone_primary'] ?? null,
                'phone_secondary' => $data['phone_secondary'] ?? null,
                'email' => $data['email'] ?? null,
                'whatsapp_number' => $data['whatsapp_number'] ?? null,
                'map_embed_url' => $data['map_embed_url'] ?? null,
                'logo_path' => $data['logo_path'] ?? null,
                'brochure_url' => $data['brochure_url'] ?? null,
                'parent_app_url' => $data['parent_app_url'] ?? null,
                'id' => $id,
            ]
        );
    }
}
