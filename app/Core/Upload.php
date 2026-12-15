<?php

declare(strict_types=1);

namespace App\Core;

final class Upload
{
    private const IMAGE_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/avif' => 'avif',
        'image/gif' => 'gif',
        'image/x-icon' => 'ico',
        'image/vnd.microsoft.icon' => 'ico',
    ];

    private const DOCUMENT_MIMES = [
        'application/pdf' => 'pdf',
    ];

    private const RESUME_MIMES = [
        'application/pdf' => 'pdf',
        'application/msword' => 'doc',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
    ];

    /**
     * Store a validated public image under public/uploads/.
     *
     * @return array{filename: string, original_name: string, file_path: string, mime_type: string, file_size: int, width: int|null, height: int|null}
     */
    public static function storeImage(array $file, string $subDir = ''): array
    {
        $maxBytes = (int) config('uploads.max_image_bytes', 5 * 1024 * 1024);
        $baseDir = rtrim((string) config('uploads.public_dir', base_path('public/uploads')), '/\\');
        $targetDir = $subDir !== '' ? $baseDir . '/' . trim($subDir, '/\\') : $baseDir;

        $saved = self::processUpload($file, self::IMAGE_MIMES, $maxBytes, $targetDir);
        $relativePrefix = $subDir !== '' ? 'uploads/' . trim($subDir, '/\\') . '/' : 'uploads/';

        self::optimizeImage($saved['full_path'], $saved['mime_type']);
        clearstatcache(true, $saved['full_path']);
        $finalSize = @filesize($saved['full_path']);
        $dimensions = @getimagesize($saved['full_path']);

        return [
            'filename' => $saved['filename'],
            'original_name' => $saved['original_name'],
            'file_path' => $relativePrefix . $saved['filename'],
            'mime_type' => $saved['mime_type'],
            'file_size' => is_int($finalSize) ? $finalSize : $saved['file_size'],
            'width' => is_array($dimensions) ? (int) $dimensions[0] : null,
            'height' => is_array($dimensions) ? (int) $dimensions[1] : null,
        ];
    }

    /**
     * Delete a file inside public/uploads/ if it exists.
     */
    public static function deletePublicFile(string $relativePath): void
    {
        $normalized = ltrim(str_replace('\\', '/', $relativePath), '/');
        if (!str_starts_with($normalized, 'uploads/')) {
            return;
        }
        $baseDir = realpath((string) config('uploads.public_dir', base_path('public/uploads')));
        if ($baseDir === false) {
            return;
        }
        $subPath = substr($normalized, strlen('uploads/'));
        $fullPath = realpath($baseDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $subPath));
        if ($fullPath !== false && str_starts_with($fullPath, $baseDir . DIRECTORY_SEPARATOR) && is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

    /**
     * Resize and compress large JPEG/PNG/WebP images when PHP GD is available.
     */
    private static function optimizeImage(string $fullPath, string $mimeType, int $maxDim = 1920): void
    {
        if (!extension_loaded('gd')) {
            return;
        }

        $info = @getimagesize($fullPath);
        if (!is_array($info) || empty($info[0]) || empty($info[1])) {
            return;
        }

        $origW = (int) $info[0];
        $origH = (int) $info[1];
        $needsResize = ($origW > $maxDim || $origH > $maxDim);
        $fileSize = (int) (@filesize($fullPath) ?: 0);
        if (!$needsResize && $fileSize < 350 * 1024) {
            return;
        }

        $src = match ($mimeType) {
            'image/jpeg' => @imagecreatefromjpeg($fullPath),
            'image/png' => @imagecreatefrompng($fullPath),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($fullPath) : false,
            default => false,
        };
        if (!$src) {
            return;
        }

        $targetW = $origW;
        $targetH = $origH;
        if ($needsResize) {
            $ratio = min($maxDim / $origW, $maxDim / $origH);
            $targetW = max(1, (int) round($origW * $ratio));
            $targetH = max(1, (int) round($origH * $ratio));
        }

        $dst = imagecreatetruecolor($targetW, $targetH);
        if (!$dst) {
            imagedestroy($src);
            return;
        }

        if ($mimeType === 'image/png' || $mimeType === 'image/webp') {
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
            imagefilledrectangle($dst, 0, 0, $targetW, $targetH, $transparent);
        }

        imagecopyresampled($dst, $src, 0, 0, 0, 0, $targetW, $targetH, $origW, $origH);

        match ($mimeType) {
            'image/jpeg' => @imagejpeg($dst, $fullPath, 82),
            'image/png' => @imagepng($dst, $fullPath, 6),
            'image/webp' => function_exists('imagewebp') ? @imagewebp($dst, $fullPath, 82) : null,
            default => null,
        };

        imagedestroy($dst);
        imagedestroy($src);
    }

    /**
     * Store a validated public PDF document under public/uploads/.
     *
     * @return array{filename: string, original_name: string, file_path: string, mime_type: string, file_size: int}
     */
    public static function storeDocument(array $file, string $subDir = 'documents'): array
    {
        $maxBytes = (int) config('uploads.max_resume_bytes', 5 * 1024 * 1024);
        $baseDir = rtrim((string) config('uploads.public_dir', base_path('public/uploads')), '/\\');
        $targetDir = $subDir !== '' ? $baseDir . '/' . trim($subDir, '/\\') : $baseDir;

        $saved = self::processUpload($file, self::DOCUMENT_MIMES, $maxBytes, $targetDir);
        $relativePrefix = $subDir !== '' ? 'uploads/' . trim($subDir, '/\\') . '/' : 'uploads/';

        return [
            'filename' => $saved['filename'],
            'original_name' => $saved['original_name'],
            'file_path' => $relativePrefix . $saved['filename'],
            'mime_type' => $saved['mime_type'],
            'file_size' => $saved['file_size'],
        ];
    }

    /**
     * Store a validated resume privately under storage/resumes/.
     *
     * @return array{filename: string, original_name: string, file_path: string, mime_type: string, file_size: int}
     */
    public static function storeResume(array $file): array
    {
        $maxBytes = (int) config('uploads.max_resume_bytes', 5 * 1024 * 1024);
        $targetDir = rtrim((string) config('uploads.resume_dir', base_path('storage/resumes')), '/\\');

        $saved = self::processUpload($file, self::RESUME_MIMES, $maxBytes, $targetDir);

        return [
            'filename' => $saved['filename'],
            'original_name' => $saved['original_name'],
            'file_path' => 'storage/resumes/' . $saved['filename'],
            'mime_type' => $saved['mime_type'],
            'file_size' => $saved['file_size'],
        ];
    }

    private static function processUpload(array $file, array $allowedMimes, int $maxBytes, string $targetDir): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new \RuntimeException('File upload failed.');
        }

        $size = (int) ($file['size'] ?? 0);
        if ($size <= 0 || $size > $maxBytes) {
            throw new \RuntimeException('Uploaded file exceeds maximum allowed size.');
        }

        $tmpPath = (string) ($file['tmp_name'] ?? '');
        if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
            throw new \RuntimeException('Invalid uploaded file.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = (string) $finfo->file($tmpPath);
        if (!isset($allowedMimes[$mimeType])) {
            throw new \RuntimeException('Unsupported file type: ' . $mimeType);
        }

        if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true)) {
            throw new \RuntimeException('Unable to create upload directory.');
        }

        $ext = $allowedMimes[$mimeType];
        $filename = bin2hex(random_bytes(16)) . '.' . $ext;
        $destination = $targetDir . '/' . $filename;

        if (!move_uploaded_file($tmpPath, $destination)) {
            throw new \RuntimeException('Failed to move uploaded file.');
        }

        return [
            'filename' => $filename,
            'original_name' => basename((string) ($file['name'] ?? $filename)),
            'full_path' => $destination,
            'mime_type' => $mimeType,
            'file_size' => $size,
        ];
    }
}
