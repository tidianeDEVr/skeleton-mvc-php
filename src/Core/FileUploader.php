<?php

declare(strict_types=1);

namespace App\Core;

class FileUploader
{
    /** Allowed image MIME types => extension used for the stored file. */
    private const IMAGE_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    private const MAX_SIZE = 2 * 1024 * 1024; // 2 MB

    /**
     * Store an uploaded image under public/{$directory} with a random name.
     * Validates the real MIME type (not the client-provided filename).
     *
     * @param array $file An entry from $_FILES (see Request::file())
     * @return string|null The stored filename, or null when the upload is invalid.
     */
    public static function storeImage(array $file, string $directory): ?string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            return null;
        }

        if ($file['size'] > self::MAX_SIZE) {
            return null;
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $extension = self::IMAGE_MIMES[$mime] ?? null;

        if ($extension === null) {
            return null;
        }

        $target = public_path($directory);
        if (!is_dir($target)) {
            mkdir($target, 0755, true);
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $extension;

        if (!move_uploaded_file($file['tmp_name'], $target . '/' . $filename)) {
            return null;
        }

        return $filename;
    }
}
