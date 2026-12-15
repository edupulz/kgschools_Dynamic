<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Validator;
use App\Core\View;
use App\Repositories\ActivityLogRepository;
use App\Repositories\PasswordResetRepository;
use App\Repositories\UserRepository;

final class AuthController
{
    public function showLogin(): void
    {
        echo View::render('admin/screens/auth/login', [
            'pageTitle' => 'Sign In – KG SCHOOLS Admin',
        ], 'admin/layouts/auth');
    }

    public function login(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Your session expired. Please try again.');
            redirect('/admin/login');
        }

        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $rateKey = ($_SERVER['REMOTE_ADDR'] ?? 'cli') . '|' . $email;

        if (Auth::isRateLimited($rateKey)) {
            flash('error', 'Too many login attempts. Please wait 15 minutes and try again.');
            redirect('/admin/login');
        }

        $validator = new Validator();
        if (!$validator->validate(['email' => $email, 'password' => $password], [
            'email' => 'required|email',
            'password' => 'required',
        ])) {
            flash('error', 'Please enter a valid email address and password.');
            redirect('/admin/login');
        }

        $userRepo = new UserRepository();
        $user = $userRepo->findByEmailForAuth($email);

        if ($user === null || !password_verify($password, (string) $user['password_hash'])) {
            Auth::recordFailedAttempt($rateKey);
            flash('error', 'Invalid email or password.');
            redirect('/admin/login');
        }

        Auth::login($user);
        $userRepo->touchLastLogin((int) $user['id']);

        (new ActivityLogRepository((int) $user['school_id']))->log(
            'auth.login',
            'user',
            (int) $user['id'],
            'Signed in to admin panel.',
            (int) $user['id']
        );

        redirect('/admin');
    }

    public function logout(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid request token.');
            redirect('/admin');
        }

        if (Auth::check()) {
            (new ActivityLogRepository(Auth::schoolId()))->log(
                'auth.logout',
                'user',
                Auth::id(),
                'Signed out of admin panel.',
                Auth::id()
            );
        }

        Auth::logout();
        Auth::startSession();
        flash('success', 'You have been signed out.');
        redirect('/admin/login');
    }

    public function showForgotPassword(): void
    {
        echo View::render('admin/screens/auth/forgot-password', [
            'pageTitle' => 'Forgot Password – KG SCHOOLS Admin',
        ], 'admin/layouts/auth');
    }

    public function sendResetLink(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Your session expired. Please try again.');
            redirect('/admin/forgot-password');
        }

        $email = trim((string) ($_POST['email'] ?? ''));
        $rateKey = 'reset|' . ($_SERVER['REMOTE_ADDR'] ?? 'cli') . '|' . $email;

        if (Auth::isRateLimited($rateKey)) {
            flash('error', 'Too many reset requests. Please wait 15 minutes and try again.');
            redirect('/admin/forgot-password');
        }

        $validator = new Validator();
        if (!$validator->validate(['email' => $email], ['email' => 'required|email'])) {
            flash('error', 'Please enter a valid email address.');
            redirect('/admin/forgot-password');
        }

        Auth::recordFailedAttempt($rateKey);

        $userRepo = new UserRepository();
        $user = $userRepo->findByEmailForAuth($email);

        if ($user !== null) {
            $rawToken = bin2hex(random_bytes(32));
            $tokenHash = hash('sha256', $rawToken);
            $expiresAt = date('Y-m-d H:i:s', time() + 3600);

            (new PasswordResetRepository())->createToken((int) $user['id'], $tokenHash, $expiresAt);

            $appUrl = rtrim((string) config('app.url', 'http://127.0.0.1:8000'), '/');
            $resetUrl = $appUrl . '/admin/reset-password?token=' . urlencode($rawToken);

            $this->deliverResetEmail((string) $user['email'], (string) $user['name'], $resetUrl);

            (new ActivityLogRepository((int) $user['school_id']))->log(
                'auth.password_reset_requested',
                'user',
                (int) $user['id'],
                'Password reset link requested.',
                (int) $user['id']
            );
        }

        flash('success', 'If an active account matches that email, a password reset link has been sent (valid for 60 minutes).');
        redirect('/admin/forgot-password');
    }

    public function showResetPassword(): void
    {
        $token = trim((string) ($_GET['token'] ?? ''));
        $resetRecord = $token !== ''
            ? (new PasswordResetRepository())->findValidByTokenHash(hash('sha256', $token))
            : null;

        echo View::render('admin/screens/auth/reset-password', [
            'pageTitle' => 'Reset Password – KG SCHOOLS Admin',
            'token' => $token,
            'isValidToken' => $resetRecord !== null,
        ], 'admin/layouts/auth');
    }

    public function resetPassword(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Your session expired. Please try again.');
            redirect('/admin/forgot-password');
        }

        $token = trim((string) ($_POST['token'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $confirm = (string) ($_POST['password_confirmation'] ?? '');

        $resetRepo = new PasswordResetRepository();
        $resetRecord = $token !== ''
            ? $resetRepo->findValidByTokenHash(hash('sha256', $token))
            : null;

        if ($resetRecord === null) {
            flash('error', 'This password reset link is invalid or has expired.');
            redirect('/admin/forgot-password');
        }

        $validator = new Validator();
        if (!$validator->validate(['password' => $password], ['password' => 'required|min:8'])) {
            flash('error', 'Password must be at least 8 characters.');
            redirect('/admin/reset-password?token=' . urlencode($token));
        }

        if ($password !== $confirm) {
            flash('error', 'Password confirmation does not match.');
            redirect('/admin/reset-password?token=' . urlencode($token));
        }

        $userRepo = new UserRepository((int) $resetRecord['school_id']);
        $userRepo->updatePassword((int) $resetRecord['user_id'], password_hash($password, PASSWORD_DEFAULT));
        $resetRepo->markUsed((int) $resetRecord['id']);

        (new ActivityLogRepository((int) $resetRecord['school_id']))->log(
            'auth.password_reset',
            'user',
            (int) $resetRecord['user_id'],
            'Password reset completed using one-time token.',
            (int) $resetRecord['user_id']
        );

        flash('success', 'Your password has been updated. You can now sign in.');
        redirect('/admin/login');
    }

    private function deliverResetEmail(string $toEmail, string $toName, string $resetUrl): void
    {
        $smtpUser = (string) config('mail.username', '');
        if ($smtpUser !== '' && class_exists(\PHPMailer\PHPMailer\PHPMailer::class)) {
            try {
                $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
                $mail->isSMTP();
                $mail->Host = (string) config('mail.host', '');
                $mail->Port = (int) config('mail.port', 587);
                $mail->SMTPAuth = true;
                $mail->Username = $smtpUser;
                $mail->Password = (string) config('mail.password', '');
                $enc = (string) config('mail.encryption', 'tls');
                if ($enc !== '') {
                    $mail->SMTPSecure = $enc;
                }
                $mail->setFrom((string) config('mail.from_address', 'noreply@kgschools.org'), (string) config('mail.from_name', 'KG SCHOOLS'));
                $mail->addAddress($toEmail, $toName);
                $mail->Subject = 'Reset your KG SCHOOLS Admin password';
                $mail->Body = "Hello {$toName},\n\nUse this one-time link (expires in 60 minutes) to reset your password:\n{$resetUrl}\n";
                $mail->send();
                return;
            } catch (\Throwable $e) {
                log_error('Failed to send reset email', ['error' => $e->getMessage()]);
            }
        }

        // Local development fallback: write reset link to storage/logs/mail.log
        $logDir = base_path('storage/logs');
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0755, true);
        }
        $entry = sprintf("[%s] PASSWORD RESET TO %s: %s\n", date('Y-m-d H:i:s'), $toEmail, $resetUrl);
        @file_put_contents($logDir . '/mail.log', $entry, FILE_APPEND | LOCK_EX);
    }
}
