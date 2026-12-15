<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\View;
use App\Repositories\ActivityLogRepository;
use App\Repositories\RoleRepository;

final class RoleController
{
    public const ALL_PERMISSIONS = [
        'dashboard.view' => 'View Dashboard',
        'content.view' => 'View Content',
        'content.edit' => 'Edit Content',
        'media.view' => 'View Media',
        'media.upload' => 'Upload Media',
        'enquiries.view' => 'View Admission Enquiries',
        'enquiries.edit' => 'Manage Admission Enquiries',
        'applications.view' => 'View Job Applications',
        'applications.edit' => 'Manage Job Applications',
        'users.view' => 'View Users',
        'users.create' => 'Create Users',
        'users.edit' => 'Edit Users',
        'users.delete' => 'Delete Users',
        'roles.view' => 'View Roles',
        'roles.edit' => 'Edit Roles',
        'logs.view' => 'View Audit Logs',
        'settings.edit' => 'Edit School Settings',
    ];

    public function index(): void
    {
        $roles = (new RoleRepository())->allWithUserCounts();

        echo View::render('admin/screens/roles/index', [
            'pageTitle' => 'Roles & Permissions – KG SCHOOLS Admin',
            'roles' => $roles,
        ], 'admin/layouts/main');
    }

    public function edit(string $id): void
    {
        $role = (new RoleRepository())->findById((int) $id);
        if ($role === null) {
            http_response_code(404);
            echo 'Role not found';
            return;
        }

        echo View::render('admin/screens/roles/edit', [
            'pageTitle' => 'Edit Role – KG SCHOOLS Admin',
            'role' => $role,
            'allPermissions' => self::ALL_PERMISSIONS,
        ], 'admin/layouts/main');
    }

    public function update(string $id): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/roles');
        }

        $roleId = (int) $id;
        $roleRepo = new RoleRepository();
        $role = $roleRepo->findById($roleId);
        if ($role === null) {
            flash('error', 'Role not found.');
            redirect('/admin/roles');
        }

        $name = trim((string) ($_POST['name'] ?? $role['name']));
        if ($name === '') {
            $name = (string) $role['name'];
        }

        if ($role['slug'] === 'super_admin') {
            $permissions = ['*'];
        } else {
            $submitted = $_POST['permissions'] ?? [];
            $permissions = array_values(array_intersect(
                is_array($submitted) ? $submitted : [],
                array_keys(self::ALL_PERMISSIONS)
            ));
        }

        $roleRepo->updatePermissions($roleId, $name, $permissions);

        (new ActivityLogRepository(Auth::schoolId()))->log(
            'role.updated',
            'role',
            $roleId,
            "Updated role {$role['slug']} permissions.",
            Auth::id()
        );

        flash('success', 'Role permissions updated.');
        redirect('/admin/roles');
    }
}
