<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\View;
use App\Repositories\ActivityLogRepository;
use App\Repositories\AdmissionEnquiryRepository;

final class EnquiryController
{
    public const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'visited' => 'Visited',
        'admitted' => 'Admitted',
        'rejected' => 'Rejected',
    ];

    public const GRADES = [
        'Pre Kg', 'LKG', 'UKG',
        'I', 'II', 'III', 'IV', 'V',
        'VI', 'VII', 'VIII', 'IX', 'X',
        'XI', 'XII',
    ];

    public function index(): void
    {
        $schoolId = Auth::schoolId();
        $q = trim((string) ($_GET['q'] ?? ''));
        $status = trim((string) ($_GET['status'] ?? ''));
        $grade = trim((string) ($_GET['grade'] ?? ''));

        $enquiries = (new AdmissionEnquiryRepository($schoolId))->search($q, $status, $grade);

        echo View::render('admin/screens/enquiries/index', [
            'pageTitle' => 'Admission Enquiries – KG Schools Admin',
            'enquiries' => $enquiries,
            'statuses' => self::STATUSES,
            'grades' => self::GRADES,
            'q' => $q,
            'status' => $status,
            'grade' => $grade,
        ], 'admin/layouts/main');
    }

    public function show(string $id): void
    {
        $schoolId = Auth::schoolId();
        $enquiry = (new AdmissionEnquiryRepository($schoolId))->findById((int) $id);

        if ($enquiry === null) {
            flash('error', 'Admission enquiry not found.');
            redirect('/admin/enquiries');
        }

        echo View::render('admin/screens/enquiries/show', [
            'pageTitle' => 'Enquiry #' . (int) $enquiry['id'] . ' – KG Schools Admin',
            'enquiry' => $enquiry,
            'statuses' => self::STATUSES,
        ], 'admin/layouts/main');
    }

    public function update(string $id): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/enquiries/' . (int) $id);
        }

        $schoolId = Auth::schoolId();
        $enqId = (int) $id;
        $repo = new AdmissionEnquiryRepository($schoolId);
        $enquiry = $repo->findById($enqId);

        if ($enquiry === null) {
            flash('error', 'Admission enquiry not found.');
            redirect('/admin/enquiries');
        }

        $status = trim((string) ($_POST['status'] ?? 'new'));
        if (!array_key_exists($status, self::STATUSES)) {
            flash('error', 'Invalid status selected.');
            redirect('/admin/enquiries/' . $enqId);
        }

        $notes = trim((string) ($_POST['notes'] ?? ''));
        $repo->updateStatusAndNotes($enqId, $status, $notes !== '' ? $notes : null);

        (new ActivityLogRepository($schoolId))->log(
            'enquiry.updated',
            'admission_enquiry',
            $enqId,
            "Updated enquiry #{$enqId} ({$enquiry['student_name']}) status to '{$status}'.",
            Auth::id()
        );

        flash('success', 'Enquiry status and notes updated.');
        redirect('/admin/enquiries/' . $enqId);
    }

    public function exportCsv(): void
    {
        $schoolId = Auth::schoolId();
        $q = trim((string) ($_GET['q'] ?? ''));
        $status = trim((string) ($_GET['status'] ?? ''));
        $grade = trim((string) ($_GET['grade'] ?? ''));

        $rows = (new AdmissionEnquiryRepository($schoolId))->search($q, $status, $grade);

        (new ActivityLogRepository($schoolId))->log(
            'enquiry.exported',
            'admission_enquiry',
            null,
            'Exported ' . count($rows) . ' admission enquiry row(s) to CSV.',
            Auth::id()
        );

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="admission-enquiries-' . date('Y-m-d') . '.csv"');

        $out = fopen('php://output', 'w');
        if ($out !== false) {
            fputcsv($out, ['ID', 'Student Name', 'Father Name', 'Phone', 'Grade', 'Address', 'Status', 'Notes', 'Submitted At']);
            foreach ($rows as $r) {
                fputcsv($out, [
                    $r['id'],
                    $r['student_name'],
                    $r['father_name'],
                    $r['phone'],
                    $r['grade'],
                    $r['address'] ?? '',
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
            redirect('/admin/enquiries');
        }

        $schoolId = Auth::schoolId();
        $enqId = (int) $id;
        $repo = new AdmissionEnquiryRepository($schoolId);
        $enquiry = $repo->findById($enqId);

        if ($enquiry !== null) {
            $repo->delete($enqId);
            (new ActivityLogRepository($schoolId))->log(
                'enquiry.deleted',
                'admission_enquiry',
                $enqId,
                "Deleted admission enquiry #{$enqId} ({$enquiry['student_name']}).",
                Auth::id()
            );
            flash('success', 'Enquiry deleted.');
        }

        redirect('/admin/enquiries');
    }
}
