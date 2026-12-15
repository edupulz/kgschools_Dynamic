<?php

declare(strict_types=1);

namespace App\Core;

use PHPMailer\PHPMailer\PHPMailer;

final class Mailer
{
    public static function isConfigured(): bool
    {
        $host = (string) config('mail.host', '');
        $username = (string) config('mail.username', '');
        return $host !== '' && $host !== 'smtp.example.com' && $username !== '';
    }

    public static function send(string $toEmail, string $toName, string $subject, string $htmlBody, string $plainBody = '', ?string $replyToEmail = null, ?string $replyToName = null): bool
    {
        if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        if (!self::isConfigured() || !class_exists(PHPMailer::class)) {
            log_error(sprintf(
                'MAIL_LOG (SMTP not configured): to=%s <%s> | subject=%s | body=%s',
                $toName,
                $toEmail,
                $subject,
                trim(preg_replace('/\s+/', ' ', strip_tags($plainBody !== '' ? $plainBody : $htmlBody)) ?? '')
            ));
            return true;
        }

        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = (string) config('mail.host');
            $mail->Port = (int) config('mail.port', 587);
            $mail->SMTPAuth = true;
            $mail->Username = (string) config('mail.username');
            $mail->Password = (string) config('mail.password');

            $enc = strtolower((string) config('mail.encryption', 'tls'));
            if ($enc === 'ssl') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            } elseif ($enc === 'tls') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            }

            $mail->CharSet = 'UTF-8';
            $mail->setFrom((string) config('mail.from_address', 'noreply@kgschools.org'), (string) config('mail.from_name', 'KG Schools'));
            $mail->addAddress($toEmail, $toName);

            if ($replyToEmail !== null && filter_var($replyToEmail, FILTER_VALIDATE_EMAIL)) {
                $mail->addReplyTo($replyToEmail, $replyToName ?? '');
            }

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $htmlBody;
            $mail->AltBody = $plainBody !== '' ? $plainBody : strip_tags($htmlBody);

            return $mail->send();
        } catch (\Throwable $e) {
            log_error('MAIL_ERROR: ' . $e->getMessage());
            return false;
        }
    }

    public static function sendAdmissionNotifications(array $enquiry, array $school, array $settings): void
    {
        $schoolName = (string) ($school['name'] ?? 'KG Matric Hr. Sec. School');
        $schoolEmail = (string) ($settings['admission_email'] ?? $settings['primary_email'] ?? 'admissions@kgschools.org');

        $subject = "New Admission Enquiry: {$enquiry['student_name']} ({$enquiry['grade']})";
        $html = '<h2>New Admission Enquiry</h2>'
            . '<p><strong>Student Name:</strong> ' . e($enquiry['student_name']) . '</p>'
            . '<p><strong>Father / Guardian Name:</strong> ' . e($enquiry['father_name']) . '</p>'
            . '<p><strong>Phone:</strong> ' . e($enquiry['phone']) . '</p>'
            . '<p><strong>Grade:</strong> ' . e($enquiry['grade']) . '</p>'
            . '<p><strong>Address:</strong> ' . nl2br(e((string) ($enquiry['address'] ?? '—'))) . '</p>';

        self::send($schoolEmail, $schoolName, $subject, $html);
    }

    public static function sendCareerNotifications(array $application, array $school, array $settings): void
    {
        $schoolName = (string) ($school['name'] ?? 'KG Matric Hr. Sec. School');
        $schoolEmail = (string) ($settings['careers_email'] ?? $settings['primary_email'] ?? 'careers@kgschools.org');

        $subject = "New Job Application: {$application['name']}";
        $html = '<h2>New Career Application</h2>'
            . '<p><strong>Applicant Name:</strong> ' . e($application['name']) . '</p>'
            . '<p><strong>Email:</strong> ' . e((string) ($application['email'] ?? '—')) . '</p>'
            . '<p><strong>Phone:</strong> ' . e($application['phone']) . '</p>'
            . '<p><strong>Location:</strong> ' . e(trim(($application['city'] ?? '') . ', ' . ($application['state'] ?? ''), ', ')) . '</p>';

        self::send(
            $schoolEmail,
            $schoolName,
            $subject,
            $html,
            '',
            $application['email'] ?? null,
            $application['name'] ?? null
        );

        $applicantEmail = (string) ($application['email'] ?? '');
        if ($applicantEmail !== '' && filter_var($applicantEmail, FILTER_VALIDATE_EMAIL)) {
            $ackSubject = "Application Received – {$schoolName}";
            $ackHtml = '<p>Dear ' . e($application['name']) . ',</p>'
                . '<p>Thank you for applying to join <strong>' . e($schoolName) . '</strong>. '
                . 'We have received your application and our HR team will review it shortly.</p>'
                . '<p>Warm regards,<br>' . e($schoolName) . '</p>';
            self::send($applicantEmail, (string) $application['name'], $ackSubject, $ackHtml);
        }
    }
}
