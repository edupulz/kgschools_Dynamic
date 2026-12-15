<?php

declare(strict_types=1);

use App\Core\Auth;
use App\Repositories\RoleRepository;
use PHPUnit\Framework\TestCase;

final class PermissionsTest extends TestCase
{
    protected function tearDown(): void
    {
        $_SESSION = [];
    }

    public function testSuperAdminHasAllPermissions(): void
    {
        $_SESSION['_auth_user'] = [
            'id' => 1,
            'school_id' => 1,
            'role_slug' => 'super_admin',
            'permissions' => ['*'],
        ];

        $this->assertTrue(Auth::check());
        $this->assertTrue(Auth::isSuperAdmin());
        $this->assertTrue(Auth::hasPermission('users.delete'));
        $this->assertTrue(Auth::hasPermission('enquiries.view'));
        $this->assertTrue(Auth::hasPermission('content.edit'));
        $this->assertTrue(Auth::hasPermission('settings.edit'));
    }

    public function testEditorCanManageContentAndMediaButNotEnquiriesOrUsers(): void
    {
        $role = (new RoleRepository())->findBySlug('editor');
        $this->assertNotNull($role);

        $perms = is_string($role['permissions']) ? (json_decode($role['permissions'], true) ?? []) : (array) $role['permissions'];
        $_SESSION['_auth_user'] = [
            'id' => 2,
            'school_id' => 1,
            'role_slug' => 'editor',
            'permissions' => $perms,
        ];

        $this->assertTrue(Auth::hasPermission('dashboard.view'));
        $this->assertTrue(Auth::hasPermission('content.view'));
        $this->assertTrue(Auth::hasPermission('content.edit'));
        $this->assertTrue(Auth::hasPermission('media.view'));
        $this->assertTrue(Auth::hasPermission('media.manage'));

        $this->assertFalse(Auth::hasPermission('enquiries.view'));
        $this->assertFalse(Auth::hasPermission('applications.view'));
        $this->assertFalse(Auth::hasPermission('users.view'));
        $this->assertFalse(Auth::hasPermission('settings.edit'));
    }

    public function testOfficeStaffCanManageEnquiriesAndApplicationsOnly(): void
    {
        $role = (new RoleRepository())->findBySlug('office_staff');
        $this->assertNotNull($role);

        $perms = is_string($role['permissions']) ? (json_decode($role['permissions'], true) ?? []) : (array) $role['permissions'];
        $_SESSION['_auth_user'] = [
            'id' => 3,
            'school_id' => 1,
            'role_slug' => 'office_staff',
            'permissions' => $perms,
        ];

        $this->assertTrue(Auth::hasPermission('dashboard.view'));
        $this->assertTrue(Auth::hasPermission('enquiries.view'));
        $this->assertTrue(Auth::hasPermission('enquiries.edit'));
        $this->assertTrue(Auth::hasPermission('applications.view'));
        $this->assertTrue(Auth::hasPermission('applications.edit'));

        $this->assertFalse(Auth::hasPermission('content.view'));
        $this->assertFalse(Auth::hasPermission('content.edit'));
        $this->assertFalse(Auth::hasPermission('media.view'));
        $this->assertFalse(Auth::hasPermission('users.view'));
        $this->assertFalse(Auth::hasPermission('settings.edit'));
    }
}
