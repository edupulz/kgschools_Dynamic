<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Upload;
use App\Core\Validator;
use App\Core\View;
use App\Repositories\ActivityLogRepository;
use App\Repositories\MediaRepository;
use App\Repositories\UserRepository;

final class ProfileController
{
    public function show(): void
    {
        $user = (new UserRepository(Auth::schoolId()))->findById(Auth::id(), Auth::isSuperAdmin());
        if ($user === null) {
            redirect('/admin/login');
        }

        echo View::render('admin/screens/profile', [
            'pageTitle' => 'My Profile – KG SCHOOLS Admin',
            'user' => $user,
        ], 'admin/layouts/main');
    }

    public function update(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/profile');
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));

        $validator = new Validator();
        if (!$validator->validate(['name' => $name, 'email' => $email], [
            'name' => 'required|min:2|max:150',
            'email' => 'required|email|max:150',
        ])) {
            flash('error', 'Please provide a valid name and email.');
            redirect('/admin/profile');
        }

        $schoolId = Auth::schoolId();
        $userId = Auth::id();
        $userRepo = new UserRepository($schoolId);

        if ($userRepo->emailExists($email, $userId)) {
            flash('error', 'That email address is already in use by another account.');
            redirect('/admin/profile');
        }

        $current = $userRepo->findById($userId, Auth::isSuperAdmin());
        $avatarPath = $current['avatar_path'] ?? null;

        if (!empty($_FILES['avatar']['name']) && ($_FILES['avatar']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $uploaded = Upload::storeImage($_FILES['avatar'], 'avatars');
                (new MediaRepository($schoolId))->create([
                    'filename' => $uploaded['filename'],
                    'original_name' => $uploaded['original_name'],
                    'file_path' => $uploaded['file_path'],
                    'mime_type' => $uploaded['mime_type'],
                    'file_size' => $uploaded['file_size'],
                    'width' => $uploaded['width'],
                    'height' => $uploaded['height'],
                    'alt_text' => $name . ' avatar',
                    'folder' => 'avatars',
                    'uploaded_by' => $userId,
                ]);
                $avatarPath = $uploaded['file_path'];
            } catch (\Throwable $e) {
                flash('error', 'Avatar upload failed: ' . $e->getMessage());
                redirect('/admin/profile');
            }
        }

        $userRepo->updateProfile($userId, $name, $email, $avatarPath);
        Auth::refreshUser([
            'name' => $name,
            'email' => $email,
            'avatar_path' => $avatarPath,
        ]);

        (new ActivityLogRepository($schoolId))->log(
            'profile.updated',
            'user',
            $userId,
            'Updated own profile details.',
            $userId
        );

        flash('success', 'Profile updated successfully.');
        redirect('/admin/profile');
    }

    public function updatePassword(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/profile');
        }

        $currentPassword = (string) ($_POST['current_password'] ?? '');
        $newPassword = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['new_password_confirmation'] ?? '');

        $schoolId = Auth::schoolId();
        $userId = Auth::id();
        $userRepo = new UserRepository($schoolId);
        $user = $userRepo->findById($userId, Auth::isSuperAdmin());

        if ($user === null || !password_verify($currentPassword, (string) $user['password_hash'])) {
            flash('error', 'Current password is incorrect.');
            redirect('/admin/profile');
        }

        $validator = new Validator();
        if (!$validator->validate(['new_password' => $newPassword], ['new_password' => 'required|min:8'])) {
            flash('error', 'New password must be at least 8 characters.');
            redirect('/admin/profile');
        }

        if ($newPassword !== $confirm) {
            flash('error', 'New password confirmation does not match.');
            redirect('/admin/profile');
        }

        $userRepo->updatePassword($userId, password_hash($newPassword, PASSWORD_DEFAULT));

        (new ActivityLogRepository($schoolId))->log(
            'profile.password_updated',
            'user',
            $userId,
            'Changed own account password.',
            $userId
        );

        flash('success', 'Password changed successfully.');
        redirect('/admin/profile');
    }
}
