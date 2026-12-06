<?php

declare(strict_types=1);

namespace Deidea\Admin;

/**
 * Handles validated media uploads in the admin panel.
 */
final class AdminUploadHandler
{
    private string $targetDir;

    /** @var array<int, string> */
    private array $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'svg', 'mp4'];

    public function __construct(?string $targetDir = null)
    {
        $this->targetDir = $targetDir ?? __DIR__ . '/../../media-deidea/uploads';
    }

    /**
     * @param array<string, mixed> $file
     */
    public function handle(array $file): ?string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }

        $tmp = (string)($file['tmp_name'] ?? '');
        $orig = (string)($file['name'] ?? '');
        $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
        if (!in_array($ext, $this->allowedExtensions, true) || !is_uploaded_file($tmp)) {
            return null;
        }

        if (!is_dir($this->targetDir)) {
            mkdir($this->targetDir, 0775, true);
        }

        $filename = date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $dest = $this->targetDir . DIRECTORY_SEPARATOR . $filename;
        if (!move_uploaded_file($tmp, $dest)) {
            return null;
        }

        return '/media-deidea/uploads/' . $filename;
    }
}
