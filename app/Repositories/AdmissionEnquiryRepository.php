<?php

declare(strict_types=1);

namespace App\Repositories;

final class AdmissionEnquiryRepository extends BaseRepository
{
    public function all(?string $status = null): array
    {
        $sql = 'SELECT * FROM admission_enquiries WHERE school_id = :school_id';
        $params = ['school_id' => $this->schoolId];

        if ($status !== null && $status !== '') {
            $sql .= ' AND status = :status';
            $params['status'] = $status;
        }

        $sql .= ' ORDER BY created_at DESC, id DESC';
        return $this->fetchAll($sql, $params);
    }

    public function findById(int $id): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM admission_enquiries WHERE id = :id AND school_id = :school_id LIMIT 1',
            ['id' => $id, 'school_id' => $this->schoolId]
        );
    }

    public function create(array $data): int
    {
        $this->execute(
            'INSERT INTO admission_enquiries (school_id, student_name, father_name, phone, grade, address, status, ip_address, user_agent)
             VALUES (:school_id, :student_name, :father_name, :phone, :grade, :address, :status, :ip_address, :user_agent)',
            [
                'school_id' => $this->schoolId,
                'student_name' => $data['student_name'],
                'father_name' => $data['father_name'],
                'phone' => $data['phone'],
                'grade' => $data['grade'],
                'address' => $data['address'] ?? null,
                'status' => $data['status'] ?? 'new',
                'ip_address' => $data['ip_address'] ?? null,
                'user_agent' => $data['user_agent'] ?? null,
            ]
        );

        return $this->lastInsertId();
    }

    public function search(string $query = '', string $status = '', string $grade = ''): array
    {
        $sql = 'SELECT * FROM admission_enquiries WHERE school_id = :school_id';
        $params = ['school_id' => $this->schoolId];

        if ($status !== '') {
            $sql .= ' AND status = :status';
            $params['status'] = $status;
        }
        if ($grade !== '') {
            $sql .= ' AND grade = :grade';
            $params['grade'] = $grade;
        }
        if ($query !== '') {
            $sql .= ' AND (student_name LIKE :q1 OR father_name LIKE :q2 OR phone LIKE :q3)';
            $like = '%' . $query . '%';
            $params['q1'] = $like;
            $params['q2'] = $like;
            $params['q3'] = $like;
        }

        $sql .= ' ORDER BY created_at DESC, id DESC';
        return $this->fetchAll($sql, $params);
    }

    public function updateStatusAndNotes(int $id, string $status, ?string $notes): bool
    {
        return $this->execute(
            'UPDATE admission_enquiries SET status = :status, notes = :notes WHERE id = :id AND school_id = :school_id',
            [
                'status' => $status,
                'notes' => $notes,
                'id' => $id,
                'school_id' => $this->schoolId,
            ]
        );
    }

    public function delete(int $id): bool
    {
        return $this->execute(
            'DELETE FROM admission_enquiries WHERE id = :id AND school_id = :school_id',
            ['id' => $id, 'school_id' => $this->schoolId]
        );
    }

    public function countAll(): int
    {
        $row = $this->fetchOne(
            'SELECT COUNT(*) AS cnt FROM admission_enquiries WHERE school_id = :school_id',
            ['school_id' => $this->schoolId]
        );
        return (int) ($row['cnt'] ?? 0);
    }

    public function countByStatus(string $status): int
    {
        $row = $this->fetchOne(
            'SELECT COUNT(*) AS cnt FROM admission_enquiries WHERE school_id = :school_id AND status = :status',
            ['school_id' => $this->schoolId, 'status' => $status]
        );
        return (int) ($row['cnt'] ?? 0);
    }

    public function countForMonth(int $monthsAgo = 0, ?string $status = null): int
    {
        $start = date('Y-m-01 00:00:00', strtotime("-{$monthsAgo} months"));
        $end = date('Y-m-t 23:59:59', strtotime("-{$monthsAgo} months"));

        $sql = 'SELECT COUNT(*) AS cnt
                FROM admission_enquiries
                WHERE school_id = :school_id
                  AND created_at >= :start_at
                  AND created_at <= :end_at';
        $params = [
            'school_id' => $this->schoolId,
            'start_at' => $start,
            'end_at' => $end,
        ];

        if ($status !== null) {
            $sql .= ' AND status = :status';
            $params['status'] = $status;
        }

        $row = $this->fetchOne($sql, $params);
        return (int) ($row['cnt'] ?? 0);
    }

    public function monthlyCounts(int $months = 6): array
    {
        $since = date('Y-m-01 00:00:00', strtotime('-' . ($months - 1) . ' months'));
        $rows = $this->fetchAll(
            "SELECT DATE_FORMAT(created_at, '%Y-%m') AS ym, COUNT(*) AS cnt
             FROM admission_enquiries
             WHERE school_id = :school_id AND created_at >= :since
             GROUP BY ym
             ORDER BY ym ASC",
            ['school_id' => $this->schoolId, 'since' => $since]
        );

        $map = [];
        foreach ($rows as $r) {
            $map[(string) $r['ym']] = (int) $r['cnt'];
        }
        return $map;
    }

    public function countsByGradeGroup(): array
    {
        $rows = $this->fetchAll(
            'SELECT grade, status, COUNT(*) AS cnt
             FROM admission_enquiries
             WHERE school_id = :school_id
             GROUP BY grade, status',
            ['school_id' => $this->schoolId]
        );

        $groups = [
            'Pre-Primary' => ['total' => 0, 'enrolled' => 0],
            'Primary' => ['total' => 0, 'enrolled' => 0],
            'Secondary' => ['total' => 0, 'enrolled' => 0],
            'Higher Secondary' => ['total' => 0, 'enrolled' => 0],
        ];

        $gradeMap = [
            'Pre Kg' => 'Pre-Primary',
            'LKG' => 'Pre-Primary',
            'UKG' => 'Pre-Primary',
            'I' => 'Primary',
            'II' => 'Primary',
            'III' => 'Primary',
            'IV' => 'Primary',
            'V' => 'Primary',
            'VI' => 'Secondary',
            'VII' => 'Secondary',
            'VIII' => 'Secondary',
            'IX' => 'Secondary',
            'X' => 'Secondary',
            'XI' => 'Higher Secondary',
            'XII' => 'Higher Secondary',
        ];

        foreach ($rows as $row) {
            $group = $gradeMap[(string) $row['grade']] ?? 'Primary';
            $cnt = (int) $row['cnt'];
            $groups[$group]['total'] += $cnt;
            if ($row['status'] === 'admitted' || $row['status'] === 'enrolled') {
                $groups[$group]['enrolled'] += $cnt;
            }
        }

        return $groups;
    }

    public function recent(int $limit = 5): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM admission_enquiries
             WHERE school_id = :school_id
             ORDER BY created_at DESC, id DESC
             LIMIT :limit'
        );
        $stmt->bindValue(':school_id', $this->schoolId, \PDO::PARAM_INT);
        $stmt->bindValue(':limit', max(1, $limit), \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
