<?php

declare(strict_types=1);

namespace App\Repositories;

final class JobApplicationRepository extends BaseRepository
{
    public function all(?string $status = null): array
    {
        $sql = 'SELECT * FROM job_applications WHERE school_id = :school_id';
        $params = ['school_id' => $this->schoolId];

        if ($status !== null && $status !== '') {
            $sql .= ' AND status = :status';
            $params['status'] = $status;
        }

        $sql .= ' ORDER BY created_at DESC, id DESC';
        return $this->fetchAll($sql, $params);
    }

    public function findWithDetails(int $id): ?array
    {
        $app = $this->fetchOne(
            'SELECT * FROM job_applications WHERE id = :id AND school_id = :school_id LIMIT 1',
            ['id' => $id, 'school_id' => $this->schoolId]
        );

        if ($app === null) {
            return null;
        }

        $app['education'] = $this->fetchAll(
            'SELECT * FROM job_application_education
             WHERE school_id = :school_id AND application_id = :application_id
             ORDER BY sort_order ASC, id ASC',
            ['school_id' => $this->schoolId, 'application_id' => $id]
        );

        $app['experience'] = $this->fetchAll(
            'SELECT * FROM job_application_experience
             WHERE school_id = :school_id AND application_id = :application_id
             ORDER BY sort_order ASC, id ASC',
            ['school_id' => $this->schoolId, 'application_id' => $id]
        );

        return $app;
    }

    public function createWithDetails(array $application, array $educationRows = [], array $experienceRows = []): int
    {
        $this->db->beginTransaction();

        try {
            $this->execute(
                'INSERT INTO job_applications (school_id, name, email, phone, street_address, city, state, pincode, resume_path, resume_original_name, consent_accepted, status, ip_address, user_agent)
                 VALUES (:school_id, :name, :email, :phone, :street_address, :city, :state, :pincode, :resume_path, :resume_original_name, :consent_accepted, :status, :ip_address, :user_agent)',
                [
                    'school_id' => $this->schoolId,
                    'name' => $application['name'],
                    'email' => $application['email'] ?? null,
                    'phone' => $application['phone'],
                    'street_address' => $application['street_address'] ?? null,
                    'city' => $application['city'] ?? null,
                    'state' => $application['state'] ?? null,
                    'pincode' => $application['pincode'] ?? null,
                    'resume_path' => $application['resume_path'] ?? null,
                    'resume_original_name' => $application['resume_original_name'] ?? null,
                    'consent_accepted' => (int) ($application['consent_accepted'] ?? 1),
                    'status' => $application['status'] ?? 'new',
                    'ip_address' => $application['ip_address'] ?? null,
                    'user_agent' => $application['user_agent'] ?? null,
                ]
            );

            $applicationId = $this->lastInsertId();

            foreach ($educationRows as $index => $edu) {
                if (trim((string) ($edu['degree_title'] ?? '')) === '' && trim((string) ($edu['institution_name'] ?? '')) === '') {
                    continue;
                }
                $this->execute(
                    'INSERT INTO job_application_education (school_id, application_id, degree_title, graduated_year, institution_name, sort_order)
                     VALUES (:school_id, :application_id, :degree_title, :graduated_year, :institution_name, :sort_order)',
                    [
                        'school_id' => $this->schoolId,
                        'application_id' => $applicationId,
                        'degree_title' => $edu['degree_title'] ?? null,
                        'graduated_year' => !empty($edu['graduated_year']) ? (int) $edu['graduated_year'] : null,
                        'institution_name' => $edu['institution_name'] ?? null,
                        'sort_order' => $index,
                    ]
                );
            }

            foreach ($experienceRows as $index => $exp) {
                if (trim((string) ($exp['institute_name'] ?? '')) === '' && trim((string) ($exp['job_responsibilities'] ?? '')) === '') {
                    continue;
                }
                $this->execute(
                    'INSERT INTO job_application_experience (school_id, application_id, institute_name, years_experience, job_responsibilities, sort_order)
                     VALUES (:school_id, :application_id, :institute_name, :years_experience, :job_responsibilities, :sort_order)',
                    [
                        'school_id' => $this->schoolId,
                        'application_id' => $applicationId,
                        'institute_name' => $exp['institute_name'] ?? null,
                        'years_experience' => isset($exp['years_experience']) && $exp['years_experience'] !== '' ? (float) $exp['years_experience'] : null,
                        'job_responsibilities' => $exp['job_responsibilities'] ?? null,
                        'sort_order' => $index,
                    ]
                );
            }

            $this->db->commit();
            return $applicationId;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function countAll(): int
    {
        $row = $this->fetchOne(
            'SELECT COUNT(*) AS cnt FROM job_applications WHERE school_id = :school_id',
            ['school_id' => $this->schoolId]
        );
        return (int) ($row['cnt'] ?? 0);
    }

    public function countForMonth(int $monthsAgo = 0): int
    {
        $start = date('Y-m-01 00:00:00', strtotime("-{$monthsAgo} months"));
        $end = date('Y-m-t 23:59:59', strtotime("-{$monthsAgo} months"));

        $row = $this->fetchOne(
            'SELECT COUNT(*) AS cnt
             FROM job_applications
             WHERE school_id = :school_id
               AND created_at >= :start_at
               AND created_at <= :end_at',
            [
                'school_id' => $this->schoolId,
                'start_at' => $start,
                'end_at' => $end,
            ]
        );
        return (int) ($row['cnt'] ?? 0);
    }

    public function monthlyCounts(int $months = 6): array
    {
        $since = date('Y-m-01 00:00:00', strtotime('-' . ($months - 1) . ' months'));
        $rows = $this->fetchAll(
            "SELECT DATE_FORMAT(created_at, '%Y-%m') AS ym, COUNT(*) AS cnt
             FROM job_applications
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

    public function search(string $query = '', string $status = ''): array
    {
        $sql = 'SELECT * FROM job_applications WHERE school_id = :school_id';
        $params = ['school_id' => $this->schoolId];

        if ($status !== '') {
            $sql .= ' AND status = :status';
            $params['status'] = $status;
        }
        if ($query !== '') {
            $sql .= ' AND (name LIKE :q1 OR email LIKE :q2 OR phone LIKE :q3)';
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
            'UPDATE job_applications SET status = :status, notes = :notes WHERE id = :id AND school_id = :school_id',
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
            'DELETE FROM job_applications WHERE id = :id AND school_id = :school_id',
            ['id' => $id, 'school_id' => $this->schoolId]
        );
    }
}
