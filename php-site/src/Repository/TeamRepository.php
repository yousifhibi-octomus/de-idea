<?php

declare(strict_types=1);

namespace Deidea\Repository;

use Deidea\Database\Connection;
use Deidea\Support\Slug;
use PDO;
use Throwable;

/**
 * Loads De-iDEA Labs team members from MySQL with JSON fallback.
 */
final class TeamRepository
{
    private ?PDO $pdo;
    private string $fallbackPath;

    public function __construct(?PDO $pdo = null, ?string $fallbackPath = null)
    {
        $this->pdo = $pdo;
        $this->fallbackPath = $fallbackPath ?? __DIR__ . '/../../data/deidea_team.json';
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function findAll(): array
    {
        try {
            $pdo = $this->pdo ?? Connection::getInstance();
            $rows = $pdo->query(
                'SELECT slug, full_name AS name, role_title AS role, credentials, short_bio AS bio, full_bio, headshot_url AS image FROM team_members WHERE is_active = 1 ORDER BY sort_order ASC, id ASC'
            )->fetchAll();
            if (is_array($rows) && count($rows) > 0) {
                return array_map(static function (array $row): array {
                    if (empty($row['slug'])) {
                        $row['slug'] = Slug::make((string)($row['name'] ?? ''));
                    }
                    return $row;
                }, $rows);
            }
        } catch (Throwable $e) {
            // Fall back to static JSON when MySQL is unavailable.
        }

        $rows = JsonFallbackReader::readArray($this->fallbackPath);
        return array_map(static function (array $row): array {
            if (empty($row['slug'])) {
                $row['slug'] = Slug::make((string)($row['name'] ?? ''));
            }
            return $row;
        }, $rows);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findBySlug(string $slug): ?array
    {
        $target = strtolower(trim($slug));
        foreach ($this->findAll() as $member) {
            if (strtolower((string)($member['slug'] ?? '')) === $target) {
                return $member;
            }
            if (Slug::make((string)($member['name'] ?? '')) === $target) {
                return $member;
            }
        }
        return null;
    }

    /**
     * @return array{leadership: array<int, array<string, mixed>>, members: array<int, array<string, mixed>>}
     */
    public function groupByLeadership(): array
    {
        $leadership = [];
        $members = [];

        foreach ($this->findAll() as $tm) {
            $role = strtolower((string)($tm['role'] ?? ''));
            if (
                str_contains($role, 'founder') ||
                str_contains($role, 'principal') ||
                str_contains($role, 'associate') ||
                str_contains($role, 'lead') ||
                str_contains($role, 'director')
            ) {
                $leadership[] = $tm;
                continue;
            }
            $members[] = $tm;
        }

        if (empty($leadership) && !empty($members)) {
            $leadership = $members;
            $members = [];
        }

        return ['leadership' => $leadership, 'members' => $members];
    }
}
