<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Validator;
use App\Core\View;
use App\Repositories\ActivityLogRepository;
use App\Repositories\RoleRepository;
use App\Repositories\SchoolRepository;
use App\Repositories\UserRepository;

final class UserController
{
    public function index(): void
    {
        $isSuper = Auth::isSuperAdmin();
        $users = (new UserRepository(Auth::schoolId()))->all($isSuper);

        echo View::render('admin/screens/users/index', [
            'pageTitle' => 'Users – KG SCHOOLS Admin',
            'users' => $users,
            'isSuper' => $isSuper,
        ], 'admin/layouts/main');
    }

    public function create(): void
    {
        $isSuper = Auth::isSuperAdmin();
        $roles = $this->availableRoles($isSuper);
        $schools = $isSuper ? (new SchoolRepository())->all() : [];

        echo View::render('admin/screens/users/form', [
            'pageTitle' => 'Create User – KG SCHOOLS Admin',
            'user' => null,
            'roles' => $roles,
            'schools' => $schools,
            'isSuper' => $isSuper,
        ], 'admin/layouts/main');
    }

    public function store(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/users');
        }

        $isSuper = Auth::isSuperAdmin();
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $roleId = (int) ($_POST['role_id'] ?? 0);
        $schoolId = $isSuper ? (int) ($_POST['school_id'] ?? Auth::schoolId()) : Auth::schoolId();
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        $validator = new Validator();
        if (!$validator->validate([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ], [
            'name' => 'required|min:2|max:150',
            'email' => 'required|email|max:150',
            'password' => 'required|min:8',
        ])) {
            flash('error', 'Please fill in all required fields (password minimum 8 characters).');
            redirect('/admin/users/create');
        }

        $role = (new RoleRepository())->findById($roleId);
        if ($role === null || (!$isSuper && $role['slug'] === 'super_admin')) {
            flash('error', 'Invalid role selection.');
            redirect('/admin/users/create');
        }

        $userRepo = new UserRepository(Auth::schoolId());
        if ($userRepo->emailExists($email)) {
            flash('error', 'An account with that email already exists.');
            redirect('/admin/users/create');
        }

        $newId = $userRepo->create([
            'school_id' => $schoolId,
            'role_id' => $roleId,
            'name' => $name,
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'is_active' => $isActive,
        ]);

        (new ActivityLogRepository($schoolId))->log(
            'user.created',
            'user',
            $newId,
            "Created user {$email} ({$role['name']}).",
            Auth::id()
        );

        flash('success', 'User created successfully.');
        redirect('/admin/users');
    }

    public function edit(string $id): void
    {
        $isSuper = Auth::isSuperAdmin();
        $user = (new UserRepository(Auth::schoolId()))->findById((int) $id, $isSuper);

        if ($user === null || (!$isSuper && $user['role_slug'] === 'super_admin')) {
            http_response_code(403);
            echo View::render('admin/screens/403', ['pageTitle' => 'Access Denied'], 'admin/layouts/main');
            return;
        }

        $roles = $this->availableRoles($isSuper);
        $schools = $isSuper ? (new SchoolRepository())->all() : [];

        echo View::render('admin/screens/users/form', [
            'pageTitle' => 'Edit User – KG SCHOOLS Admin',
            'user' => $user,
            'roles' => $roles,
            'schools' => $schools,
            'isSuper' => $isSuper,
        ], 'admin/layouts/main');
    }

    public function update(string $id): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/users');
        }

        $userId = (int) $id;
        $isSuper = Auth::isSuperAdmin();
        $userRepo = new UserRepository(Auth::schoolId());
        $existing = $userRepo->findById($userId, $isSuper);

        if ($existing === null || (!$isSuper && $existing['role_slug'] === 'super_admin')) {
            http_response_code(403);
            echo View::render('admin/screens/403', ['pageTitle' => 'Access Denied'], 'admin/layouts/main');
            return;
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $roleId = (int) ($_POST['role_id'] ?? 0);
        $schoolId = $isSuper ? (int) ($_POST['school_id'] ?? $existing['school_id']) : Auth::schoolId();
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        $validator = new Validator();
        if (!$validator->validate(['name' => $name, 'email' => $email], [
            'name' => 'required|min:2|max:150',
            'email' => 'required|email|max:150',
        ])) {
            flash('error', 'Please provide a valid name and email.');
            redirect('/admin/users/' . $userId . '/edit');
        }

        if ($password !== '' && mb_strlen($password) < 8) {
            flash('error', 'New password must be at least 8 characters.');
            redirect('/admin/users/' . $userId . '/edit');
        }

        $role = (new RoleRepository())->findById($roleId);
        if ($role === null || (!$isSuper && $role['slug'] === 'super_admin')) {
            flash('error', 'Invalid role selection.');
            redirect('/admin/users/' . $userId . '/edit');
        }

        if ($userRepo->emailExists($email, $userId)) {
            flash('error', 'That email address is already used by another user.');
            redirect('/admin/users/' . $userId . '/edit');
        }

        $userRepo->update($userId, [
            'school_id' => $schoolId,
            'role_id' => $roleId,
            'name' => $name,
            'email' => $email,
            'is_active' => $isActive,
        ], $isSuper);

        if ($password !== '') {
            $userRepo->updatePassword($userId, password_hash($password, PASSWORD_DEFAULT));
        }

        if ($userId === Auth::id()) {
            $perms = is_string($role['permissions'] ?? null) ? (json_decode($role['permissions'], true) ?? []) : [];
            Auth::refreshUser([
                'name' => $name,
                'email' => $email,
                'role_id' => $roleId,
                'role_name' => $role['name'],
                'role_slug' => $role['slug'],
                'permissions' => $perms,
            ]);
        }

        (new ActivityLogRepository($schoolId))->log(
            'user.updated',
            'user',
            $userId,
            "Updated user {$email} ({$role['name']}).",
            Auth::id()
        );

        flash('success', 'User updated successfully.');
        redirect('/admin/users');
    }

    public function destroy(string $id): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/users');
        }

        $userId = (int) $id;
        if ($userId === Auth::id()) {
            flash('error', 'You cannot delete your own account.');
            redirect('/admin/users');
        }

        $isSuper = Auth::isSuperAdmin();
        $userRepo = new UserRepository(Auth::schoolId());
        $target = $userRepo->findById($userId, $isSuper);

        if ($target === null || (!$isSuper && $target['role_slug'] === 'super_admin')) {
            http_response_code(403);
            echo View::render('admin/screens/403', ['pageTitle' => 'Access Denied'], 'admin/layouts/main');
            return;
        }

        if ($target['role_slug'] === 'super_admin' && $userRepo->countSuperAdmins() <= 1) {
            flash('error', 'Cannot delete the last active Super Admin.');
            redirect('/admin/users');
        }

        $userRepo->delete($userId, $isSuper);

        (new ActivityLogRepository((int) $target['school_id']))->log(
            'user.deleted',
            'user',
            $userId,
            "Deleted user {$target['email']}.",
            Auth::id()
        );

        flash('success', 'User deleted.');
        redirect('/admin/users');
    }

    private function availableRoles(bool $isSuper): array
    {
        $roles = (new RoleRepository())->all();
        if ($isSuper) {
            return $roles;
        }

        return array_values(array_filter(
            $roles,
            static fn (array $r): bool => ($r['slug'] ?? '') !== 'super_admin'
        ));
    }
}
