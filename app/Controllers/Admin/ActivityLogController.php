<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\View;
use App\Repositories\ActivityLogRepository;

final class ActivityLogController
{
    public function index(): void
    {
        $isSuper = Auth::isSuperAdmin();
        $logs = (new ActivityLogRepository(Auth::schoolId()))->recent(100, $isSuper);

        echo View::render('admin/screens/logs/index', [
            'pageTitle' => 'Audit Logs – KG SCHOOLS Admin',
            'logs' => $logs,
            'isSuper' => $isSuper,
        ], 'admin/layouts/main');
    }
}
