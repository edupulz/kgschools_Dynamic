<?php

declare(strict_types=1);

namespace App\Repositories;

final class MenuRepository extends BaseRepository
{
    public function byLocation(string $location, bool $onlyActive = true): array
    {
        $sql = 'SELECT * FROM menus WHERE school_id = :school_id AND location = :location';
        if ($onlyActive) {
            $sql .= ' AND is_active = 1';
        }
        $sql .= ' ORDER BY sort_order ASC, id ASC';

        $rows = $this->fetchAll($sql, [
            'school_id' => $this->schoolId,
            'location' => $location,
        ]);

        return $this->buildTree($rows);
    }

    public function create(array $data): int
    {
        $this->execute(
            'INSERT INTO menus (school_id, location, parent_id, label, url, target, icon_key, css_class, sort_order, is_active)
             VALUES (:school_id, :location, :parent_id, :label, :url, :target, :icon_key, :css_class, :sort_order, :is_active)',
            [
                'school_id' => $this->schoolId,
                'location' => $data['location'] ?? 'header',
                'parent_id' => $data['parent_id'] ?? null,
                'label' => $data['label'],
                'url' => $data['url'],
                'target' => $data['target'] ?? '_self',
                'icon_key' => $data['icon_key'] ?? null,
                'css_class' => $data['css_class'] ?? null,
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => (int) ($data['is_active'] ?? 1),
            ]
        );

        return $this->lastInsertId();
    }

    public function allFlatByLocation(string $location): array
    {
        return $this->fetchAll(
            'SELECT m.*, p.label AS parent_label
             FROM menus m
             LEFT JOIN menus p ON p.id = m.parent_id AND p.school_id = m.school_id
             WHERE m.school_id = :school_id AND m.location = :location
             ORDER BY COALESCE(m.parent_id, m.id) ASC, m.parent_id IS NOT NULL ASC, m.sort_order ASC, m.id ASC',
            ['school_id' => $this->schoolId, 'location' => $location]
        );
    }

    public function topLevelByLocation(string $location): array
    {
        return $this->fetchAll(
            'SELECT * FROM menus
             WHERE school_id = :school_id AND location = :location AND parent_id IS NULL
             ORDER BY sort_order ASC, id ASC',
            ['school_id' => $this->schoolId, 'location' => $location]
        );
    }

    public function findById(int $id): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM menus WHERE id = :id AND school_id = :school_id LIMIT 1',
            ['id' => $id, 'school_id' => $this->schoolId]
        );
    }

    public function update(int $id, array $data): bool
    {
        return $this->execute(
            'UPDATE menus
             SET location = :location,
                 parent_id = :parent_id,
                 label = :label,
                 url = :url,
                 target = :target,
                 sort_order = :sort_order,
                 is_active = :is_active
             WHERE id = :id AND school_id = :school_id',
            [
                'location' => $data['location'] ?? 'header',
                'parent_id' => $data['parent_id'] ?? null,
                'label' => $data['label'],
                'url' => $data['url'],
                'target' => $data['target'] ?? '_self',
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
            'DELETE FROM menus WHERE id = :id AND school_id = :school_id',
            ['id' => $id, 'school_id' => $this->schoolId]
        );
    }

    private function buildTree(array $rows): array
    {
        $byId = [];
        foreach ($rows as $row) {
            $row['children'] = [];
            $byId[(int) $row['id']] = $row;
        }

        $tree = [];
        foreach ($byId as $id => &$node) {
            $parentId = $node['parent_id'] !== null ? (int) $node['parent_id'] : null;
            if ($parentId !== null && isset($byId[$parentId])) {
                $byId[$parentId]['children'][] = &$node;
            } else {
                $tree[] = &$node;
            }
        }
        unset($node);

        return $tree;
    }
}
