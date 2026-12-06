<?php

declare(strict_types=1);

namespace Deidea\Support;

/**
 * Generates URL-safe lowercase slugs from titles and names.
 */
final class Slug
{
    public static function make(string $text): string
    {
        $slug = strtolower(trim($text));
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        return trim((string)$slug, '-');
    }
}
