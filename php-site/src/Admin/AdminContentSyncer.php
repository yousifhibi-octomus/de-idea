<?php

declare(strict_types=1);

namespace Deidea\Admin;

use Deidea\Database\Connection;
use Deidea\Support\Slug;
use PDO;
use Throwable;

/**
 * Persists admin JSON edits and synchronizes them to MySQL.
 */
final class AdminContentSyncer
{
    private ?PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo;
    }

    /**
     * @param array<mixed> $data
     */
    public function saveJsonAndSync(string $path, array $data): void
    {
        file_put_contents(
            $path,
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n"
        );

        try {
            $pdo = $this->pdo ?? Connection::getInstance();
            $base = basename($path);

            if ($base === 'deidea.json' && isset($data['projects']) && is_array($data['projects'])) {
                $this->syncProjects($pdo, $data['projects']);
            } elseif ($base === 'deidea_media.json' && isset($data['items']) && is_array($data['items'])) {
                $this->syncMediaPosts($pdo, $data['items']);
            } elseif ($base === 'deidea_team.json') {
                $this->syncTeam($pdo, $data);
            }
        } catch (Throwable $e) {
            // JSON file is already saved; DB sync is best-effort when MySQL is unavailable.
        }
    }

    /**
     * @param array<int, array<string, mixed>> $projects
     */
    private function syncProjects(PDO $pdo, array $projects): void
    {
        if (empty($projects)) {
            return;
        }

        $keepSlugs = [];
        $stmt = $pdo->prepare(
            'INSERT INTO projects (slug, title, category, expertise, typology, construction_status, country, region, city, client, project_date, image, description, note, sort_order)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE title = VALUES(title), category = VALUES(category), expertise = VALUES(expertise), typology = VALUES(typology), construction_status = VALUES(construction_status), country = VALUES(country), region = VALUES(region), city = VALUES(city), client = VALUES(client), project_date = VALUES(project_date), image = VALUES(image), description = VALUES(description), note = VALUES(note), sort_order = VALUES(sort_order)'
        );

        foreach ($projects as $idx => $p) {
            $title = trim((string)($p['title'] ?? ''));
            if ($title === '') {
                continue;
            }
            $slug = trim((string)($p['slug'] ?? Slug::make($title)), '-');
            $keepSlugs[] = $slug;
            $stmt->execute([
                $slug,
                $title,
                (string)($p['category'] ?? 'Architecture & Design'),
                (string)($p['expertise'] ?? 'Architecture'),
                (string)($p['typology'] ?? ($p['category'] ?? 'Culture')),
                (string)($p['construction_status'] ?? 'Complete'),
                (string)($p['country'] ?? 'Israel'),
                (string)($p['region'] ?? 'Middle East'),
                (string)($p['city'] ?? 'Haifa / London'),
                (string)($p['client'] ?? 'De-iDEA Labs Client'),
                (string)($p['project_date'] ?? '2012–2026'),
                (string)($p['image'] ?? '/media-deidea/projects/943383347b.jpg'),
                (string)($p['description'] ?? ''),
                (string)($p['note'] ?? ($p['description'] ?? '')),
                $idx + 1,
            ]);
        }

        if ($keepSlugs) {
            $in = implode(',', array_fill(0, count($keepSlugs), '?'));
            $del = $pdo->prepare("DELETE FROM projects WHERE slug NOT IN ({$in})");
            $del->execute($keepSlugs);
        }
    }

    /**
     * @param array<int, array<string, mixed>> $items
     */
    private function syncMediaPosts(PDO $pdo, array $items): void
    {
        if (empty($items)) {
            return;
        }

        $keepSlugs = [];
        $stmt = $pdo->prepare(
            'INSERT INTO posts (slug, title, category_slug, category_name, published_date, image, excerpt, content, external_url, sort_order)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE title = VALUES(title), category_slug = VALUES(category_slug), category_name = VALUES(category_name), published_date = VALUES(published_date), image = VALUES(image), excerpt = VALUES(excerpt), content = VALUES(content), external_url = VALUES(external_url), sort_order = VALUES(sort_order)'
        );

        foreach ($items as $idx => $it) {
            $title = trim((string)($it['title'] ?? ''));
            if ($title === '') {
                continue;
            }
            $slug = trim((string)($it['slug'] ?? Slug::make($title)), '-');
            $keepSlugs[] = $slug;
            $catName = (string)($it['categories'][0]['name'] ?? 'News & Events');
            $catSlug = (string)($it['categories'][0]['slug'] ?? 'news-events');
            $stmt->execute([
                $slug,
                $title,
                $catSlug,
                $catName,
                (string)($it['date'] ?? ''),
                (string)($it['image'] ?? ''),
                (string)($it['excerpt'] ?? ''),
                (string)($it['content'] ?? ($it['excerpt'] ?? '')),
                (string)($it['url'] ?? ''),
                $idx + 1,
            ]);
        }

        if ($keepSlugs) {
            $in = implode(',', array_fill(0, count($keepSlugs), '?'));
            $del = $pdo->prepare("DELETE FROM posts WHERE slug NOT IN ({$in})");
            $del->execute($keepSlugs);
        }
    }

    /**
     * @param array<int, array<string, mixed>> $members
     */
    private function syncTeam(PDO $pdo, array $members): void
    {
        if (empty($members)) {
            return;
        }

        $keepSlugs = [];
        $stmt = $pdo->prepare(
            'INSERT INTO team_members (slug, full_name, role_title, short_bio, full_bio, headshot_url, sort_order, is_active)
             VALUES (?, ?, ?, ?, ?, ?, ?, 1)
             ON DUPLICATE KEY UPDATE full_name = VALUES(full_name), role_title = VALUES(role_title), short_bio = VALUES(short_bio), full_bio = VALUES(full_bio), headshot_url = VALUES(headshot_url), sort_order = VALUES(sort_order), is_active = 1'
        );

        foreach ($members as $idx => $m) {
            $name = trim((string)($m['name'] ?? ''));
            if ($name === '') {
                continue;
            }
            $slug = trim((string)($m['slug'] ?? Slug::make($name)), '-');
            $keepSlugs[] = $slug;
            $bio = (string)($m['bio'] ?? '');
            $stmt->execute([
                $slug,
                $name,
                (string)($m['role'] ?? ''),
                $bio,
                (string)($m['full_bio'] ?? $bio),
                (string)($m['image'] ?? ''),
                $idx + 1,
            ]);
        }

        if ($keepSlugs) {
            $in = implode(',', array_fill(0, count($keepSlugs), '?'));
            $del = $pdo->prepare("DELETE FROM team_members WHERE slug NOT IN ({$in})");
            $del->execute($keepSlugs);
        }
    }
}
