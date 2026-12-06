<?php

declare(strict_types=1);

namespace Deidea\Repository;

use Deidea\Database\Connection;
use Deidea\Support\Slug;
use PDO;
use Throwable;

/**
 * Loads De-iDEA Labs projects from MySQL with JSON fallback.
 */
final class ProjectRepository
{
    private ?PDO $pdo;
    private string $fallbackPath;

    public function __construct(?PDO $pdo = null, ?string $fallbackPath = null)
    {
        $this->pdo = $pdo;
        $this->fallbackPath = $fallbackPath ?? __DIR__ . '/../../data/deidea.json';
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function findAll(): array
    {
        try {
            $pdo = $this->pdo ?? Connection::getInstance();
            $rows = $pdo->query(
                'SELECT slug, title, category, expertise, typology, construction_status, country, region, city, image, description, gallery_json, project_date FROM projects ORDER BY sort_order ASC, id ASC'
            )->fetchAll();
            if (is_array($rows) && count($rows) > 0) {
                foreach ($rows as &$row) {
                    if (empty($row['gallery']) && !empty($row['gallery_json'])) {
                        $row['gallery'] = json_decode((string)$row['gallery_json'], true) ?: [];
                    }
                    if (empty($row['slug'])) {
                        $row['slug'] = Slug::make((string)($row['title'] ?? ''));
                    }
                }
                unset($row);
                return $rows;
            }
        } catch (Throwable $e) {
            // Fall back to static JSON when MySQL is unavailable (e.g., Render).
        }

        $data = JsonFallbackReader::readArray($this->fallbackPath);
        $projects = $data['projects'] ?? [];
        if (!is_array($projects)) {
            return [];
        }
        foreach ($projects as &$project) {
            if (empty($project['slug'])) {
                $project['slug'] = Slug::make((string)($project['title'] ?? ''));
            }
        }
        unset($project);
        return $projects;
    }

    /**
     * @param array<string, string> $filters
     * @return array<int, array<string, mixed>>
     */
    public function findAllByFilters(array $filters): array
    {
        $all = $this->findAll();
        return array_values(array_filter($all, static function (array $p) use ($filters): bool {
            foreach ($filters as $key => $val) {
                $val = trim((string)$val);
                if ($val !== '' && strcasecmp((string)($p[$key] ?? ''), $val) !== 0) {
                    return false;
                }
            }
            return true;
        }));
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function getDistinctOptions(): array
    {
        $cols = ['expertise', 'typology', 'construction_status', 'country', 'region'];
        $options = array_fill_keys($cols, []);
        foreach ($this->findAll() as $p) {
            foreach ($cols as $col) {
                $val = trim((string)($p[$col] ?? ''));
                if ($val !== '' && !in_array($val, $options[$col], true)) {
                    $options[$col][] = $val;
                }
            }
        }
        foreach ($cols as $col) {
            sort($options[$col]);
        }
        return $options;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findBySlug(string $slug): ?array
    {
        $target = strtolower(trim($slug));
        foreach ($this->findAll() as $project) {
            if (strtolower((string)($project['slug'] ?? '')) === $target) {
                return $project;
            }
            if (Slug::make((string)($project['title'] ?? '')) === $target) {
                return $project;
            }
        }
        return null;
    }
}
