<?php

declare(strict_types=1);

namespace Deidea\Repository;

use Deidea\Database\Connection;
use PDO;
use Throwable;

/**
 * Loads site settings from content.json and merges overrides from MySQL site_settings.
 */
final class SiteContentRepository
{
    private ?PDO $pdo;
    private string $contentPath;

    public function __construct(?PDO $pdo = null, ?string $contentPath = null)
    {
        $this->pdo = $pdo;
        $this->contentPath = $contentPath ?? __DIR__ . '/../../data/content.json';
    }

    /**
     * @return array<string, mixed>
     */
    public function getContent(): array
    {
        $content = JsonFallbackReader::readArray($this->contentPath);

        try {
            $pdo = $this->pdo ?? Connection::getInstance();
            $rows = $pdo->query('SELECT setting_key, setting_value FROM site_settings')->fetchAll();
            foreach ($rows as $row) {
                $key = (string)($row['setting_key'] ?? '');
                if ($key !== '') {
                    $content[$key] = $row['setting_value'];
                }
            }
        } catch (Throwable $e) {
            // Fall back to content.json when MySQL is unavailable.
        }

        return $content;
    }
}
