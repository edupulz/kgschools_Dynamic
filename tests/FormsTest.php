<?php

declare(strict_types=1);

use App\Core\Csrf;
use App\Core\RateLimiter;
use App\Core\Validator;
use App\Repositories\AdmissionEnquiryRepository;
use App\Repositories\JobApplicationRepository;
use PHPUnit\Framework\TestCase;

final class FormsTest extends TestCase
{
    public function testValidatorAcceptsValidAdmissionDataAndRejectsInvalidData(): void
    {
        $validator = new Validator();
        $ok = $validator->validate([
            'studentName' => 'Aarav Kumar',
            'fatherName' => 'Senthil Kumar',
            'phoneNumber' => '+91 98765 43210',
            'grade' => 'V',
        ], [
            'studentName' => 'required|max:150',
            'fatherName' => 'required|max:150',
            'phoneNumber' => 'required|phone',
            'grade' => 'required|in:Pre Kg,LKG,UKG,I,II,III,IV,V',
        ]);
        $this->assertTrue($ok);
        $this->assertSame([], $validator->errors());

        $bad = $validator->validate([
            'studentName' => '',
            'fatherName' => 'Parent',
            'phoneNumber' => '123',
            'grade' => 'Invalid',
        ], [
            'studentName' => 'required',
            'fatherName' => 'required',
            'phoneNumber' => 'required|phone',
            'grade' => 'required|in:Pre Kg,LKG,UKG,I,II,III,IV,V',
        ]);
        $this->assertFalse($bad);
        $errors = $validator->errors();
        $this->assertArrayHasKey('studentName', $errors);
        $this->assertArrayHasKey('phoneNumber', $errors);
        $this->assertArrayHasKey('grade', $errors);
    }

    public function testCsrfAndRateLimiterWorkCorrectly(): void
    {
        $token = Csrf::token();
        $this->assertNotEmpty($token);
        $this->assertTrue(Csrf::verify($token));
        $this->assertFalse(Csrf::verify('wrong-token'));

        $_SERVER['REMOTE_ADDR'] = '127.0.0.99';
        $bucket = 'phpunit_bucket_' . bin2hex(random_bytes(4));
        $this->assertFalse(RateLimiter::tooManyAttempts($bucket, 2, 60));
        RateLimiter::hit($bucket);
        RateLimiter::hit($bucket);
        $this->assertTrue(RateLimiter::tooManyAttempts($bucket, 2, 60));
    }

    public function testEnquiryAndApplicationPersistenceWithSchoolIsolation(): void
    {
        $enqRepo = new AdmissionEnquiryRepository(1);
        $enqId = $enqRepo->create([
            'student_name' => 'PHPUnit Student',
            'father_name' => 'PHPUnit Father',
            'phone' => '9876500001',
            'grade' => 'VI',
            'status' => 'new',
        ]);
        $this->assertGreaterThan(0, $enqId);

        $enqRepo->updateStatusAndNotes($enqId, 'visited', 'Tour scheduled');
        $fetched = $enqRepo->findById($enqId);
        $this->assertSame('visited', $fetched['status'] ?? null);
        $this->assertSame('Tour scheduled', $fetched['notes'] ?? null);

        // School 2 must not see School 1's enquiry
        $otherSchoolEnq = new AdmissionEnquiryRepository(9999);
        $this->assertNull($otherSchoolEnq->findById($enqId));
        $enqRepo->delete($enqId);

        $appRepo = new JobApplicationRepository(1);
        $appId = $appRepo->createWithDetails([
            'name' => 'PHPUnit Teacher',
            'email' => 'teacher@example.com',
            'phone' => '9876500002',
            'status' => 'new',
        ], [
            ['degree_title' => 'M.Sc', 'graduated_year' => '2020', 'institution_name' => 'PSG'],
        ], [
            ['institute_name' => 'KG School', 'years_experience' => '2.5', 'job_responsibilities' => 'Physics'],
        ]);
        $this->assertGreaterThan(0, $appId);

        $details = $appRepo->findWithDetails($appId);
        $this->assertCount(1, $details['education'] ?? []);
        $this->assertCount(1, $details['experience'] ?? []);
        $appRepo->delete($appId);
    }
}
