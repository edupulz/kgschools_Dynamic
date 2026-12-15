<?php

declare(strict_types=1);

namespace App\Controllers\Site;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Mailer;
use App\Core\RateLimiter;
use App\Core\Upload;
use App\Core\Validator;
use App\Repositories\AdmissionEnquiryRepository;
use App\Repositories\JobApplicationRepository;
use App\Repositories\SchoolRepository;
use App\Repositories\SettingRepository;

final class FormController
{
    private const GRADES = [
        'Pre Kg', 'LKG', 'UKG',
        'I', 'II', 'III', 'IV', 'V',
        'VI', 'VII', 'VIII', 'IX', 'X',
        'XI', 'XII',
    ];

    public function submitAdmission(): void
    {
        Auth::startSession();
        $isAjax = $this->isAjax();

        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            $this->respondError($isAjax, '/admission#enquiry', 'Your session expired. Please reload the page and try again.', [], 403);
        }

        if (trim((string) ($_POST['website_url'] ?? '')) !== '') {
            // Honeypot triggered: silently pretend success
            $this->respondSuccess($isAjax, '/admission#enquiry', 'Thank you! Your admission enquiry has been submitted. Our school office will contact you shortly.');
        }

        if (RateLimiter::tooManyAttempts('admission_form', 5, 600)) {
            $this->respondError($isAjax, '/admission#enquiry', 'Too many submissions. Please wait a few minutes before trying again.', [], 429);
        }

        $data = [
            'studentName' => trim((string) ($_POST['studentName'] ?? '')),
            'fatherName' => trim((string) ($_POST['fatherName'] ?? '')),
            'phoneNumber' => trim((string) ($_POST['phoneNumber'] ?? '')),
            'grade' => trim((string) ($_POST['grade'] ?? '')),
            'address' => trim((string) ($_POST['address'] ?? '')),
        ];

        $validator = new Validator();
        $valid = $validator->validate($data, [
            'studentName' => 'required|max:150',
            'fatherName' => 'required|max:150',
            'phoneNumber' => 'required|phone',
            'grade' => 'required|in:' . implode(',', self::GRADES),
            'address' => 'max:1000',
        ]);

        if (!$valid) {
            $this->respondError($isAjax, '/admission#enquiry', 'Please correct the highlighted fields before submitting.', $validator->errors(), 422);
        }

        RateLimiter::hit('admission_form');

        [$school, $settings] = $this->schoolContext();
        $schoolId = (int) ($school['id'] ?? 1);

        $enquiryData = [
            'student_name' => $data['studentName'],
            'father_name' => $data['fatherName'],
            'phone' => $data['phoneNumber'],
            'grade' => $data['grade'],
            'address' => $data['address'] !== '' ? $data['address'] : null,
            'status' => 'new',
            'ip_address' => (string) ($_SERVER['REMOTE_ADDR'] ?? ''),
            'user_agent' => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 500),
        ];

        (new AdmissionEnquiryRepository($schoolId))->create($enquiryData);
        Mailer::sendAdmissionNotifications($enquiryData, $school, $settings);

        $this->respondSuccess($isAjax, '/admission#enquiry', 'Thank you! Your admission enquiry has been submitted. Our school office will contact you shortly.');
    }

    public function submitCareer(): void
    {
        Auth::startSession();
        $isAjax = $this->isAjax();

        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            $this->respondError($isAjax, '/join-the-team#careerForm', 'Your session expired. Please reload the page and try again.', [], 403);
        }

        if (trim((string) ($_POST['website_url'] ?? '')) !== '') {
            $this->respondSuccess($isAjax, '/join-the-team#careerForm', 'Thank you for your application! Our school office will review your details and contact you shortly.');
        }

        if (RateLimiter::tooManyAttempts('career_form', 5, 600)) {
            $this->respondError($isAjax, '/join-the-team#careerForm', 'Too many submissions. Please wait a few minutes before trying again.', [], 429);
        }

        $data = [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')),
            'phone' => trim((string) ($_POST['phone'] ?? '')),
            'street_address' => trim((string) ($_POST['street_address'] ?? '')),
            'city' => trim((string) ($_POST['city'] ?? '')),
            'state' => trim((string) ($_POST['state'] ?? '')),
            'zip' => trim((string) ($_POST['zip'] ?? '')),
            'consent' => isset($_POST['consent']) ? '1' : '',
        ];

        $validator = new Validator();
        $valid = $validator->validate($data, [
            'name' => 'required|max:150',
            'email' => 'email|max:150',
            'phone' => 'required|phone',
            'street_address' => 'max:255',
            'city' => 'max:100',
            'state' => 'max:100',
            'zip' => 'max:20',
            'consent' => 'required',
        ]);

        if (!$valid) {
            $this->respondError($isAjax, '/join-the-team#careerForm', 'Please correct the highlighted fields before submitting.', $validator->errors(), 422);
        }

        $resumePath = null;
        $resumeOriginal = null;
        if (!empty($_FILES['resume']['name']) && ($_FILES['resume']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $uploaded = Upload::storeResume($_FILES['resume']);
                $resumePath = $uploaded['file_path'];
                $resumeOriginal = $uploaded['original_name'];
            } catch (\Throwable $e) {
                $this->respondError(
                    $isAjax,
                    '/join-the-team#careerForm',
                    'Resume upload failed: ' . $e->getMessage(),
                    ['resume' => $e->getMessage()],
                    422
                );
            }
        }

        $educationRows = [];
        $degrees = (array) ($_POST['degree_title'] ?? []);
        $gradYears = (array) ($_POST['graduated_year'] ?? []);
        $eduInsts = (array) ($_POST['edu_institution'] ?? []);
        $eduCount = max(count($degrees), count($gradYears), count($eduInsts));
        for ($i = 0; $i < $eduCount; $i++) {
            $educationRows[] = [
                'degree_title' => trim((string) ($degrees[$i] ?? '')),
                'graduated_year' => trim((string) ($gradYears[$i] ?? '')),
                'institution_name' => trim((string) ($eduInsts[$i] ?? '')),
            ];
        }

        $experienceRows = [];
        $expInsts = (array) ($_POST['exp_institute'] ?? []);
        $expYears = (array) ($_POST['years_experience'] ?? []);
        $expResps = (array) ($_POST['job_responsibilities'] ?? []);
        $expCount = max(count($expInsts), count($expYears), count($expResps));
        for ($i = 0; $i < $expCount; $i++) {
            $experienceRows[] = [
                'institute_name' => trim((string) ($expInsts[$i] ?? '')),
                'years_experience' => trim((string) ($expYears[$i] ?? '')),
                'job_responsibilities' => trim((string) ($expResps[$i] ?? '')),
            ];
        }

        RateLimiter::hit('career_form');

        [$school, $settings] = $this->schoolContext();
        $schoolId = (int) ($school['id'] ?? 1);

        $applicationData = [
            'name' => $data['name'],
            'email' => $data['email'] !== '' ? $data['email'] : null,
            'phone' => $data['phone'],
            'street_address' => $data['street_address'] !== '' ? $data['street_address'] : null,
            'city' => $data['city'] !== '' ? $data['city'] : null,
            'state' => $data['state'] !== '' ? $data['state'] : null,
            'pincode' => $data['zip'] !== '' ? $data['zip'] : null,
            'resume_path' => $resumePath,
            'resume_original_name' => $resumeOriginal,
            'consent_accepted' => 1,
            'status' => 'new',
            'ip_address' => (string) ($_SERVER['REMOTE_ADDR'] ?? ''),
            'user_agent' => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 500),
        ];

        (new JobApplicationRepository($schoolId))->createWithDetails($applicationData, $educationRows, $experienceRows);
        Mailer::sendCareerNotifications($applicationData, $school, $settings);

        $this->respondSuccess($isAjax, '/join-the-team#careerForm', 'Thank you for your application! Our school office will review your details and contact you shortly.');
    }

    private function schoolContext(): array
    {
        $schoolRepo = new SchoolRepository();
        $slug = (string) config('app.default_school_slug', 'kg-schools');
        $school = $schoolRepo->findBySlug($slug) ?? $schoolRepo->findDefault() ?? [];
        $schoolId = (int) ($school['id'] ?? 1);
        $settings = (new SettingRepository($schoolId))->allAsMap();
        return [$school, $settings];
    }

    private function isAjax(): bool
    {
        $xhr = strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? ''));
        $accept = strtolower((string) ($_SERVER['HTTP_ACCEPT'] ?? ''));
        return $xhr === 'xmlhttprequest' || str_contains($accept, 'application/json');
    }

    private function respondSuccess(bool $isAjax, string $redirectUrl, string $message): never
    {
        if ($isAjax) {
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode(['ok' => true, 'message' => $message], JSON_UNESCAPED_UNICODE);
            exit;
        }
        flash('form_success', $message);
        redirect($redirectUrl);
    }

    private function respondError(bool $isAjax, string $redirectUrl, string $message, array $errors = [], int $statusCode = 422): never
    {
        if ($isAjax) {
            http_response_code($statusCode);
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode(['ok' => false, 'message' => $message, 'errors' => $errors], JSON_UNESCAPED_UNICODE);
            exit;
        }
        flash('form_error', $message);
        redirect($redirectUrl);
    }
}
