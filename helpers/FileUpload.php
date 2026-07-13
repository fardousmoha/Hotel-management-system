<?php

declare(strict_types=1);

namespace Helpers;

class FileUpload
{
    public static function image(array $file, string $directory, ?string $filename = null): ?string
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = app_config('allowed_images');

        if (!in_array($ext, $allowed, true)) {
            throw new \RuntimeException('Invalid file type. Allowed: ' . implode(', ', $allowed));
        }

        if ($file['size'] > app_config('upload_max_size')) {
            throw new \RuntimeException('File too large. Maximum: ' . (app_config('upload_max_size') / 1048576) . 'MB');
        }

        $uploadDir = __DIR__ . '/../uploads/' . $directory;
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filename = $filename ?? (generate_uuid() . '.' . $ext);
        $destination = $uploadDir . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new \RuntimeException('Failed to upload file.');
        }

        return $directory . '/' . $filename;
    }

    public static function delete(string $path): bool
    {
        $fullPath = __DIR__ . '/../uploads/' . $path;
        if (file_exists($fullPath)) {
            return unlink($fullPath);
        }
        return false;
    }
}
