<?php

declare(strict_types=1);

return [
    'app' => [
        'name' => 'KG SCHOOLS',
        'env' => 'production', // 'local' or 'production'
        'debug' => false,
        'url' => 'https://www.kgschools.org',
        'timezone' => 'Asia/Kolkata',
        'default_school_slug' => 'kg-schools',
    ],
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'database' => 'kg_schools',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ],
    'session' => [
        'name' => 'kg_schools_session',
        'lifetime' => 7200,
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Lax',
    ],
    'mail' => [
        'host' => 'smtp.example.com',
        'port' => 587,
        'username' => '',
        'password' => '',
        'encryption' => 'tls',
        'from_address' => 'noreply@kgschools.org',
        'from_name' => 'KG Matric Hr. Sec. School',
    ],
    'uploads' => [
        'max_image_bytes' => 5 * 1024 * 1024, // 5 MB
        'max_resume_bytes' => 5 * 1024 * 1024, // 5 MB
        'public_dir' => __DIR__ . '/../public/uploads',
        'resume_dir' => __DIR__ . '/../storage/resumes',
    ],
];
