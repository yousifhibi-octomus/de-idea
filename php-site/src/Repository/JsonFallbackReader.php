<?php

declare(strict_types=1);

namespace Deidea\Repository;

/**
 * Reads and decodes JSON fallback files safely.
 */
final class JsonFallbackReader
{
    /**
     * @return array<mixed>
     */
    public static function readArray(string $path): array
    {
        if (!is_file($path)) {
            return [];
        }

        $decoded = json_decode((string)file_get_contents($path), true);
        return is_array($decoded) ? $decoded : [];
    }
}
