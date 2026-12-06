<?php

declare(strict_types=1);

namespace Deidea\Repository;

use Deidea\Database\Connection;
use PDO;
use Throwable;

/**
 * Loads De-iDEA Labs media hub posts from MySQL with JSON fallback.
 */
final class MediaRepository
{
    private ?PDO $pdo;
    private string $fallbackPath;

    public function __construct(?PDO $pdo = null, ?string $fallbackPath = null)
    {
        $this->pdo = $pdo;
        $this->fallbackPath = $fallbackPath ?? __DIR__ . '/../../data/deidea_media.json';
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function findAll(): array
    {
        try {
            $pdo = $this->pdo ?? Connection::getInstance();
            $rows = $pdo->query(
                'SELECT slug, title, category, published_at, image, summary, body FROM media_posts ORDER BY id ASC'
            )->fetchAll();
            if (is_array($rows) && count($rows) > 0) {
                return $rows;
            }
        } catch (Throwable $e) {
            // Fall back to static JSON when MySQL is unavailable.
        }

        return JsonFallbackReader::readArray($this->fallbackPath);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findBySlug(string $slug): ?array
    {
        foreach ($this->findAll() as $post) {
            if (($post['slug'] ?? '') === $slug) {
                return $post;
            }
        }
        return null;
    }
}
