<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\View;
use App\Repositories\ActivityLogRepository;
use App\Repositories\JobApplicationRepository;

final class ApplicationController
{
    public const STATUSES = [
        'new' => 'New',
        'shortlisted' => 'Shortlisted',
        'interviewed' => 'Interviewed',
        'hired' => 'Hired',
        'rejected' => 'Rejected',
    ];

    public function index(): void
    {
        $schoolId = Auth::schoolId();
        $q = trim((string) ($_GET['q'] ?? ''));
        $status = trim((string) ($_GET['status'] ?? ''));

        $applications = (new JobApplicationRepository($schoolId))->search($q, $status);

        echo View::render('admin/screens/applications/index', [
            'pageTitle' => 'Job Applications – KG Schools Admin',
            'applications' => $applications,
            'statuses' => self::STATUSES,
            'q' => $q,
            'status' => $status,
        ], 'admin/layouts/main');
    }

    public function show(string $id): void
    {
        $schoolId = Auth::schoolId();
        $application = (new JobApplicationRepository($schoolId))->findWithDetails((int) $id);

        if ($application === null) {
            flash('error', 'Job application not found.');
            redirect('/admin/applications');
        }

        echo View::render('admin/screens/applications/show', [
            'pageTitle' => 'Application #' . (int) $application['id'] . ' – KG Schools Admin',
            'application' => $application,
            'statuses' => self::STATUSES,
        ], 'admin/layouts/main');
    }

    public function update(string $id): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/applications/' . (int) $id);
        }

        $schoolId = Auth::schoolId();
        $appId = (int) $id;
        $repo = new JobApplicationRepository($schoolId);
        $application = $repo->findWithDetails($appId);

        if ($application === null) {
            flash('error', 'Job application not found.');
            redirect('/admin/applications');
        }

        $status = trim((string) ($_POST['status'] ?? 'new'));
        if (!array_key_exists($status, self::STATUSES)) {
            flash('error', 'Invalid status selected.');
            redirect('/admin/applications/' . $appId);
        }

        $notes = trim((string) ($_POST['notes'] ?? ''));
        $repo->updateStatusAndNotes($appId, $status, $notes !== '' ? $notes : null);

        (new ActivityLogRepository($schoolId))->log(
            'application.updated',
            'job_application',
            $appId,
            "Updated application #{$appId} ({$application['name']}) status to '{$status}'.",
            Auth::id()
        );

        flash('success', 'Application status and notes updated.');
        redirect('/admin/applications/' . $appId);
    }

    public function downloadResume(string $id): void
    {
        $schoolId = Auth::schoolId();
        $appId = (int) $id;
        $application = (new JobApplicationRepository($schoolId))->findWithDetails($appId);

        if ($application === null || empty($application['resume_path'])) {
            http_response_code(404);
            exit('Resume not found.');
        }

        $resumeDir = realpath((string) config('uploads.resume_dir', base_path('storage/resumes')));
        $filename = basename((string) $application['resume_path']);
        $fullPath = $resumeDir !== false ? realpath($resumeDir . DIRECTORY_SEPARATOR . $filename) : false;

        if ($resumeDir === false || $fullPath === false || !str_starts_with($fullPath, $resumeDir . DIRECTORY_SEPARATOR) || !is_file($fullPath)) {
            http_response_code(404);
            exit('Resume file missing.');
        }

        (new ActivityLogRepository($schoolId))->log(
            'application.resume_downloaded',
            'job_application',
            $appId,
            "Downloaded resume for application #{$appId} ({$application['name']}).",
            Auth::id()
        );

        $downloadName = preg_replace('/[^a-zA-Z0-9._-]/', '_', (string) ($application['resume_original_name'] ?: $filename)) ?: $filename;
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = (string) ($finfo->file($fullPath) ?: 'application/octet-stream');

        header('Content-Type: ' . $mime);
        header('Content-Length: ' . (string) filesize($fullPath));
        header('Content-Disposition: attachment; filename="' . $downloadName . '"');
        header('X-Content-Type-Options: nosniff');
        readfile($fullPath);
        exit;
    }

    public function exportCsv(): void
    {
        $schoolId = Auth::schoolId();
        $q = trim((string) ($_GET['q'] ?? ''));
        $status = trim((string) ($_GET['status'] ?? ''));

        $rows = (new JobApplicationRepository($schoolId))->search($q, $status);

        (new ActivityLogRepository($schoolId))->log(
            'application.exported',
            'job_application',
            null,
            'Exported ' . count($rows) . ' job application row(s) to CSV.',
            Auth::id()
        );

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="job-applications-' . date('Y-m-d') . '.csv"');

        $out = fopen('php://output', 'w');
        if ($out !== false) {
            fputcsv($out, ['ID', 'Name', 'Email', 'Phone', 'City', 'State', 'Pincode', 'Resume', 'Status', 'Notes', 'Submitted At']);
            foreach ($rows as $r) {
                fputcsv($out, [
                    $r['id'],
                    $r['name'],
                    $r['email'] ?? '',
                    $r['phone'],
                    $r['city'] ?? '',
                    $r['state'] ?? '',
                    $r['pincode'] ?? '',
                    $r['resume_original_name'] ?? '',
                    self::STATUSES[$r['status']] ?? $r['status'],
                    $r['notes'] ?? '',
                    $r['created_at'],
                ]);
            }
            fclose($out);
        }
        exit;
    }

    public function delete(string $id): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/applications');
        }

        $schoolId = Auth::schoolId();
        $appId = (int) $id;
        $repo = new JobApplicationRepository($schoolId);
        $application = $repo->findWithDetails($appId);

        if ($application !== null) {
            if (!empty($application['resume_path'])) {
                $resumeDir = realpath((string) config('uploads.resume_dir', base_path('storage/resumes')));
                $filename = basename((string) $application['resume_path']);
                $fullPath = $resumeDir !== false ? realpath($resumeDir . DIRECTORY_SEPARATOR . $filename) : false;
                if ($resumeDir !== false && $fullPath !== false && str_starts_with($fullPath, $resumeDir . DIRECTORY_SEPARATOR) && is_file($fullPath)) {
                    @unlink($fullPath);
                }
            }

            $repo->delete($appId);
            (new ActivityLogRepository($schoolId))->log(
                'application.deleted',
                'job_application',
                $appId,
                "Deleted job application #{$appId} ({$application['name']}).",
                Auth::id()
            );
            flash('success', 'Job application deleted.');
        }

        redirect('/admin/applications');
    }
}
