<?php
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();
require_once __DIR__ . '/src/autoload.php';
require_once __DIR__ . '/includes/overrides.php';
require_once __DIR__ . '/config/database.php';

use Deidea\Admin\AdminContentSyncer;
use Deidea\Repository\JsonFallbackReader;

$auth = require __DIR__ . '/data/auth.php';
$contentFile = __DIR__ . '/data/content.json';
$deideaFile = __DIR__ . '/data/deidea.json';
$teamFile = __DIR__ . '/data/deidea_team.json';
$mediaFile = __DIR__ . '/data/deidea_media.json';
$defaults = get_site_defaults();
$projectConstructionStatuses = ['Complete', 'Under Construction', 'Planning', 'Concept', 'Design'];

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function handle_admin_upload(array $fileInfo, string $subDir, string $prefix): ?string
{
    if (empty($fileInfo['tmp_name']) || !is_uploaded_file($fileInfo['tmp_name'])) {
        return null;
    }
    $ext = strtolower(pathinfo((string)($fileInfo['name'] ?? ''), PATHINFO_EXTENSION));
    if (!in_array($ext, ['png', 'jpg', 'jpeg', 'webp'], true)) {
        return null;
    }
    $targetDir = __DIR__ . '/media-deidea' . ($subDir !== '' ? '/' . trim($subDir, '/') : '');
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }
    $destName = $prefix . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
    if (move_uploaded_file($fileInfo['tmp_name'], $targetDir . '/' . $destName)) {
        return '/media-deidea' . ($subDir !== '' ? '/' . trim($subDir, '/') : '') . '/' . $destName;
    }
    return null;
}

function load_json_array(string $path): array
{
    if (!is_file($path)) {
        return [];
    }
    $data = json_decode((string)file_get_contents($path), true);
    return is_array($data) ? $data : [];
}

function save_json_array(string $path, array $data): void
{
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n");

    try {
        $base = basename($path);
        $pdo = get_db();

        if ($base === 'deidea.json' && isset($data['projects']) && is_array($data['projects'])) {
            $keepSlugs = [];
            $stmt = $pdo->prepare(
                'INSERT INTO projects (slug, title, category, expertise, typology, construction_status, country, region, city, client, project_date, image, description, note, sort_order)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE title = VALUES(title), category = VALUES(category), expertise = VALUES(expertise), typology = VALUES(typology), construction_status = VALUES(construction_status), country = VALUES(country), region = VALUES(region), city = VALUES(city), client = VALUES(client), project_date = VALUES(project_date), image = VALUES(image), description = VALUES(description), note = VALUES(note), sort_order = VALUES(sort_order)'
            );
            foreach ($data['projects'] as $idx => $p) {
                $title = trim((string)($p['title'] ?? ''));
                if ($title === '') continue;
                $slug = trim((string)($p['slug'] ?? make_slug($title)), '-');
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
            } else {
                $pdo->exec('TRUNCATE TABLE projects');
            }
        } elseif ($base === 'deidea_media.json' && isset($data['items']) && is_array($data['items'])) {
            $keepSlugs = [];
            $stmt = $pdo->prepare(
                'INSERT INTO posts (slug, title, category_slug, category_name, published_date, image, excerpt, content, external_url, sort_order)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE title = VALUES(title), category_slug = VALUES(category_slug), category_name = VALUES(category_name), published_date = VALUES(published_date), image = VALUES(image), excerpt = VALUES(excerpt), content = VALUES(content), external_url = VALUES(external_url), sort_order = VALUES(sort_order)'
            );
            foreach ($data['items'] as $idx => $it) {
                $title = trim((string)($it['title'] ?? ''));
                if ($title === '') continue;
                $slug = trim((string)($it['slug'] ?? make_slug($title)), '-');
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
            } else {
                $pdo->exec('TRUNCATE TABLE posts');
            }
        } elseif ($base === 'deidea_team.json') {
            $members = is_array($data['members'] ?? null) ? $data['members'] : $data;
            $keepSlugs = [];
            $stmt = $pdo->prepare(
                'INSERT INTO team_members (slug, full_name, role_title, credentials, short_bio, full_bio, headshot_url, sort_order, is_active)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)
                 ON DUPLICATE KEY UPDATE full_name = VALUES(full_name), role_title = VALUES(role_title), short_bio = VALUES(short_bio), full_bio = VALUES(full_bio), headshot_url = VALUES(headshot_url), sort_order = VALUES(sort_order), is_active = 1'
            );
            foreach ($members as $idx => $tm) {
                $name = trim((string)($tm['name'] ?? $tm['full_name'] ?? ''));
                if ($name === '') continue;
                $slug = trim((string)($tm['slug'] ?? make_slug($name)), '-');
                $keepSlugs[] = $slug;
                $stmt->execute([
                    $slug,
                    $name,
                    (string)($tm['role'] ?? $tm['role_title'] ?? ''),
                    (string)($tm['credentials'] ?? ''),
                    (string)($tm['bio'] ?? $tm['short_bio'] ?? ''),
                    (string)($tm['full_bio'] ?? $tm['bio'] ?? ''),
                    (string)($tm['image'] ?? $tm['headshot_url'] ?? ''),
                    $idx + 1,
                ]);
            }
            if ($keepSlugs) {
                $in = implode(',', array_fill(0, count($keepSlugs), '?'));
                $del = $pdo->prepare("DELETE FROM team_members WHERE slug NOT IN ({$in})");
                $del->execute($keepSlugs);
            } else {
                $pdo->exec('TRUNCATE TABLE team_members');
            }
        }
    } catch (Throwable $e) {
        // Keep JSON save working even if MySQL is temporarily unavailable
    }
}

function make_slug(string $text): string
{
    $s = strtolower(trim($text));
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim((string)$s, '-') ?: ('item-' . time());
}

$error = '';
$notice = '';
$tab = (string)($_GET['tab'] ?? $_POST['tab'] ?? 'general');
if (!in_array($tab, ['general', 'pages', 'projects', 'people', 'media'], true)) {
    $tab = 'general';
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: /admin.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'login') {
    $ip = (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    $rateFile = __DIR__ . '/data/login_attempts.json';
    $attempts = is_file($rateFile) ? (json_decode((string)file_get_contents($rateFile), true) ?: []) : [];
    $now = time();
    $rec = $attempts[$ip] ?? ['count' => 0, 'first' => $now];
    if ($now - ($rec['first'] ?? $now) > 300) {
        $rec = ['count' => 0, 'first' => $now];
    }
    if (($rec['count'] ?? 0) >= 5) {
        $error = 'Too many failed login attempts. Please wait 5 minutes and try again.';
    } elseif (!hash_equals($_SESSION['csrf_token'], (string)($_POST['csrf_token'] ?? ''))) {
        $error = 'Invalid security token. Please try again.';
    } else {
        $user = trim((string)($_POST['username'] ?? ''));
        $pass = (string)($_POST['password'] ?? '');
        if ($user === $auth['username'] && password_verify($pass, $auth['password_hash'])) {
            unset($attempts[$ip]);
            @file_put_contents($rateFile, json_encode($attempts));
            session_regenerate_id(true);
            $_SESSION['admin_logged_in'] = true;
            header('Location: /admin.php');
            exit;
        }
        $rec['count'] = ($rec['count'] ?? 0) + 1;
        $attempts[$ip] = $rec;
        @file_put_contents($rateFile, json_encode($attempts));
        sleep(1);
        $error = 'Invalid username or password.';
    }
}

$isLoggedIn = !empty($_SESSION['admin_logged_in']);

if ($isLoggedIn && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string)($_POST['action'] ?? '');
    if (!hash_equals($_SESSION['csrf_token'], (string)($_POST['csrf_token'] ?? ''))) {
        $error = 'Invalid security token. Please refresh and try again.';
    } elseif ($action === 'reset') {
        save_json_array($contentFile, $defaults);
        $notice = 'All general & page settings reset to De-iDEA Labs defaults.';
    } elseif ($action === 'save_general' || $action === 'save_pages') {
        $newData = get_site_content();
        foreach (array_keys($defaults) as $key) {
            if ($key === 'custom_replacements') {
                continue;
            }
            if (isset($_POST[$key])) {
                $newData[$key] = trim((string)$_POST[$key]);
            }
        }

        $uploadMap = [
            'logo_upload' => ['logo_url', '', 'logo-custom'],
            'about_hero_upload' => ['about_hero_image', 'projects', 'about-hero'],
            'about_img_1_upload' => ['about_img_1', 'projects', 'about-1'],
            'about_img_2_upload' => ['about_img_2', 'projects', 'about-2'],
            'about_img_3_upload' => ['about_img_3', 'projects', 'about-3'],
            'about_founder_upload' => ['about_founder_image', 'people', 'founder'],
            'contact_hero_upload' => ['contact_hero_image', 'projects', 'contact-hero'],
            'media_hub_hero_upload' => ['media_hub_hero_image', 'news', 'media-hero'],
        ];
        foreach ($uploadMap as $field => [$targetKey, $subDir, $prefix]) {
            if (!empty($_FILES[$field])) {
                $uploaded = handle_admin_upload($_FILES[$field], $subDir, $prefix);
                if ($uploaded !== null) {
                    $newData[$targetKey] = $uploaded;
                }
            }
        }

        if ($action === 'save_general') {
            $froms = $_POST['custom_from'] ?? [];
            $tos = $_POST['custom_to'] ?? [];
            $rules = [];
            if (is_array($froms) && is_array($tos)) {
                foreach ($froms as $i => $from) {
                    $f = trim((string)$from);
                    $t = trim((string)($tos[$i] ?? ''));
                    if ($f !== '') {
                        $rules[] = ['from' => $f, 'to' => $t];
                    }
                }
            }
            $newData['custom_replacements'] = $rules;
        }

        save_json_array($contentFile, $newData);
        $notice = 'Saved! Refresh the live site to see your updates.';
    } elseif ($action === 'save_project') {
        $deidea = load_json_array($deideaFile);
        $projects = is_array($deidea['projects'] ?? null) ? $deidea['projects'] : [];
        $idx = (int)($_POST['project_index'] ?? -1);

        $title = trim((string)($_POST['title'] ?? ''));
        $slug = trim((string)($_POST['slug'] ?? ''));
        if ($slug === '' && $title !== '') {
            $slug = make_slug($title);
        }

        $galleryRaw = (string)($_POST['gallery_lines'] ?? '');
        $gallery = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $galleryRaw) ?: [])));

        if (!empty($_FILES['gallery_uploads']['tmp_name']) && is_array($_FILES['gallery_uploads']['tmp_name'])) {
            foreach ($_FILES['gallery_uploads']['tmp_name'] as $k => $tmp) {
                $fileItem = [
                    'tmp_name' => $tmp,
                    'name' => $_FILES['gallery_uploads']['name'][$k] ?? '',
                ];
                $up = handle_admin_upload($fileItem, 'projects', $slug . '-gal');
                if ($up !== null) {
                    $gallery[] = $up;
                }
            }
        }

        $cover = trim((string)($_POST['image'] ?? ''));
        if (!empty($_FILES['image_upload'])) {
            $upCover = handle_admin_upload($_FILES['image_upload'], 'projects', $slug . '-cover');
            if ($upCover !== null) {
                $cover = $upCover;
            }
        }

        $existing = ($idx >= 0 && isset($projects[$idx])) ? $projects[$idx] : [];
        $updated = array_merge($existing, [
            'title' => $title,
            'slug' => $slug,
            'category' => trim((string)($_POST['category'] ?? 'Architecture')),
            'construction_status' => trim((string)($_POST['construction_status'] ?? 'Complete')),
            'location' => trim((string)($_POST['location'] ?? '')),
            'year' => trim((string)($_POST['year'] ?? '')),
            'notes' => trim((string)($_POST['notes'] ?? '')),
            'image' => $cover,
            'gallery' => $gallery,
        ]);

        if ($idx >= 0 && isset($projects[$idx])) {
            $projects[$idx] = $updated;
            $notice = 'Project "' . $title . '" updated.';
        } else {
            array_unshift($projects, $updated);
            $notice = 'New project "' . $title . '" added.';
        }
        $deidea['projects'] = $projects;
        save_json_array($deideaFile, $deidea);
    } elseif ($action === 'delete_project') {
        $deidea = load_json_array($deideaFile);
        $projects = is_array($deidea['projects'] ?? null) ? $deidea['projects'] : [];
        $idx = (int)($_POST['project_index'] ?? -1);
        if ($idx >= 0 && isset($projects[$idx])) {
            array_splice($projects, $idx, 1);
            $deidea['projects'] = $projects;
            save_json_array($deideaFile, $deidea);
            $notice = 'Project removed.';
        }
    } elseif ($action === 'save_person') {
        $deidea = load_json_array($deideaFile);
        $team = load_json_array($teamFile);
        $idx = (int)($_POST['person_index'] ?? -1);
        $name = trim((string)($_POST['name'] ?? ''));
        $photo = trim((string)($_POST['image'] ?? ''));
        if (!empty($_FILES['image_upload'])) {
            $up = handle_admin_upload($_FILES['image_upload'], 'people', make_slug($name ?: 'member'));
            if ($up !== null) {
                $photo = $up;
            }
        }
        $existing = ($idx >= 0 && isset($team[$idx])) ? $team[$idx] : [];
        $updated = array_merge($existing, [
            'name' => $name,
            'role' => trim((string)($_POST['role'] ?? '')),
            'bio' => trim((string)($_POST['bio'] ?? '')),
            'image' => $photo,
        ]);
        if ($idx >= 0 && isset($team[$idx])) {
            $team[$idx] = $updated;
            $notice = 'Team member "' . $name . '" updated.';
        } else {
            $team[] = $updated;
            $notice = 'Team member "' . $name . '" added.';
        }
        save_json_array($teamFile, $team);
    } elseif ($action === 'delete_person') {
        $deidea = load_json_array($deideaFile);
        $team = load_json_array($teamFile);
        $idx = (int)($_POST['person_index'] ?? -1);
        if ($idx >= 0 && isset($team[$idx])) {
            array_splice($team, $idx, 1);
            $deidea['team'] = $team;
            save_json_array($deideaFile, $deidea);
            $notice = 'Team member removed.';
        }
    } elseif ($action === 'save_media') {
        $media = load_json_array($mediaFile);
        $items = is_array($media['items'] ?? null) ? $media['items'] : [];
        $idx = (int)($_POST['media_index'] ?? -1);
        $title = trim((string)($_POST['title'] ?? ''));
        $slug = trim((string)($_POST['slug'] ?? ''));
        if ($slug === '' && $title !== '') {
            $slug = make_slug($title);
        }
        $img = trim((string)($_POST['image'] ?? ''));
        if (!empty($_FILES['image_upload'])) {
            $up = handle_admin_upload($_FILES['image_upload'], 'news', $slug);
            if ($up !== null) {
                $img = $up;
            }
        }
        $catName = trim((string)($_POST['category'] ?? 'News & Events'));
        $existing = ($idx >= 0 && isset($items[$idx])) ? $items[$idx] : ['id' => time()];
        $updated = array_merge($existing, [
            'slug' => $slug,
            'date' => trim((string)($_POST['date'] ?? date('Y-m-d'))),
            'title' => $title,
            'excerpt' => trim((string)($_POST['excerpt'] ?? '')),
            'content' => trim((string)($_POST['content'] ?? '')),
            'link' => trim((string)($_POST['link'] ?? '')),
            'image' => $img,
            'categories' => [['name' => $catName, 'slug' => make_slug($catName)]],
        ]);
        if ($idx >= 0 && isset($items[$idx])) {
            $items[$idx] = $updated;
            $notice = 'Media item "' . $title . '" updated.';
        } else {
            array_unshift($items, $updated);
            $notice = 'New media item "' . $title . '" added.';
        }
        $media['items'] = $items;
        save_json_array($mediaFile, $media);
    } elseif ($action === 'delete_media') {
        $media = load_json_array($mediaFile);
        $items = is_array($media['items'] ?? null) ? $media['items'] : [];
        $idx = (int)($_POST['media_index'] ?? -1);
        if ($idx >= 0 && isset($items[$idx])) {
            array_splice($items, $idx, 1);
            $media['items'] = $items;
            save_json_array($mediaFile, $media);
            $notice = 'Media item removed.';
        }
    }
}

$current = get_site_content();
$deidea = load_json_array($deideaFile);
$projects = is_array($deidea['projects'] ?? null) ? $deidea['projects'] : [];
$team = load_json_array($teamFile);
$mediaData = load_json_array($mediaFile);
$mediaItems = is_array($mediaData['items'] ?? null) ? $mediaData['items'] : [];

$projectCategories = require __DIR__ . '/config/project_categories.php';

$mediaCategories = ['News & Events'];
foreach ($mediaItems as $item) {
    $category = trim((string)($item['categories'][0]['name'] ?? ''));
    if ($category !== '' && !in_array($category, $mediaCategories, true)) {
        $mediaCategories[] = $category;
    }
}
sort($mediaCategories, SORT_NATURAL | SORT_FLAG_CASE);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>De-iDEA Labs | Admin Panel</title>
    <link rel="icon" href="/media-deidea/logo1.png" type="image/png">
    <link rel="stylesheet" href="/typekit/fbk4ivn.css">
    <style>
        :root {
            --bg: #f6f6f5; --card: #ffffff; --fg: #111111; --muted: #666666;
            --border: #e2e2df; --accent: #111111;
            --success-bg: #ecfdf5; --success-fg: #065f46;
            --err-bg: #fef2f2; --err-fg: #991b1b;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0; font-family: "neue-haas-unica", "Helvetica Neue", Arial, sans-serif;
            background: var(--bg); color: var(--fg); line-height: 1.5;
        }
        .topbar {
            background: #111; color: #fff; padding: 0.9rem 2rem;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 20; flex-wrap: wrap; gap: 1rem;
        }
        .topbar-left { display: flex; align-items: center; gap: 1rem; }
        .topbar-left img { height: 28px; width: auto; }
        .topbar-title { font-size: 0.85rem; letter-spacing: 0.08em; text-transform: uppercase; opacity: 0.75; }
        .topbar-actions { display: flex; gap: 0.75rem; align-items: center; }
        .tabs {
            background: #fff; border-bottom: 1px solid var(--border);
            padding: 0 2rem; display: flex; gap: 0.25rem; overflow-x: auto;
        }
        .tab-link {
            padding: 0.95rem 1.25rem; text-decoration: none; color: var(--muted);
            font-size: 0.82rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.06em;
            border-bottom: 2px solid transparent; white-space: nowrap;
        }
        .tab-link.active { color: var(--fg); border-bottom-color: var(--fg); }
        .btn {
            display: inline-flex; align-items: center; gap: 0.4rem;
            padding: 0.55rem 1.1rem; font-size: 0.85rem; font-weight: 500;
            border: 1px solid transparent; cursor: pointer; text-decoration: none;
            font-family: inherit; transition: opacity 0.15s, background 0.15s;
        }
        .btn:hover { opacity: 0.85; }
        .btn-primary { background: var(--accent); color: #fff; }
        .btn-outline { background: transparent; color: var(--fg); border-color: var(--border); }
        .btn-dark-outline { background: transparent; color: #fff; border-color: rgba(255,255,255,0.3); }
        .btn-danger { background: #b91c1c; color: #fff; }
        .wrap { max-width: 1100px; margin: 2rem auto; padding: 0 1.5rem 4rem; }
        .card {
            background: var(--card); border: 1px solid var(--border);
            padding: 1.75rem 2rem; margin-bottom: 1.5rem;
        }
        .card h2 {
            margin: 0 0 1.25rem; font-size: 1.05rem; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.06em;
            border-bottom: 1px solid var(--border); padding-bottom: 0.65rem;
        }
        .grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.25rem; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.25rem; }
        @media (max-width: 760px) { .grid-2, .grid-3 { grid-template-columns: 1fr; } }
        .field { margin-bottom: 1.1rem; }
        .field label {
            display: block; font-size: 0.78rem; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.05em;
            color: var(--muted); margin-bottom: 0.4rem;
        }
        .field input[type="text"], .field input[type="password"], .field input[type="date"], .field textarea, .field select {
            width: 100%; padding: 0.65rem 0.75rem; border: 1px solid var(--border);
            font: inherit; font-size: 0.95rem; background: #fff; color: var(--fg);
        }
        .field textarea { min-height: 92px; resize: vertical; }
        .field input:focus, .field textarea:focus { outline: none; border-color: #111; }
        .alert { padding: 0.85rem 1.1rem; margin-bottom: 1.5rem; font-size: 0.9rem; border: 1px solid; }
        .alert-success { background: var(--success-bg); color: var(--success-fg); border-color: #a7f3d0; }
        .alert-error { background: var(--err-bg); color: var(--err-fg); border-color: #fecaca; }
        .login-box { max-width: 420px; margin: 5rem auto; }
        .hint { font-size: 0.82rem; color: var(--muted); margin-top: 0.5rem; }
        .rule-row { display: grid; grid-template-columns: 1fr 1fr auto; gap: 0.65rem; margin-bottom: 0.65rem; align-items: center; }
        .rule-row input { padding: 0.55rem 0.7rem; border: 1px solid var(--border); font: inherit; font-size: 0.9rem; }
        .actions-bar { display: flex; justify-content: space-between; align-items: center; gap: 1rem; flex-wrap: wrap; }
        .logo-preview { height: 34px; width: auto; background: #111; padding: 6px 10px; margin-bottom: 0.5rem; }
        .img-thumb { width: 100%; max-width: 240px; height: 130px; object-fit: cover; border: 1px solid var(--border); margin-bottom: 0.5rem; display: block; background: #eee; }
        details.item-box { border: 1px solid var(--border); margin-bottom: 0.85rem; background: #fff; }
        details.item-box summary {
            padding: 0.9rem 1.25rem; cursor: pointer; font-weight: 600;
            display: flex; align-items: center; justify-content: space-between; gap: 1rem;
            list-style: none;
        }
        details.item-box summary::-webkit-details-marker { display: none; }
        .summary-meta { font-size: 0.8rem; color: var(--muted); font-weight: 400; }
        .item-body { padding: 1.25rem; border-top: 1px solid var(--border); }
    </style>
</head>
<body>
<header class="topbar">
    <div class="topbar-left">
        <img src="<?= htmlspecialchars($current['logo_url']) ?>" alt="De-iDEA Labs">
        <span class="topbar-title">Site Editor</span>
    </div>
    <div class="topbar-actions">
        <a href="/" target="_blank" class="btn btn-dark-outline">View Live Site &nearr;</a>
        <?php if ($isLoggedIn): ?>
            <a href="/admin.php?logout=1" class="btn btn-dark-outline">Sign Out</a>
        <?php endif; ?>
    </div>
</header>

<?php if ($isLoggedIn): ?>
<nav class="tabs" aria-label="Editor sections">
    <a class="tab-link<?= $tab === 'general' ? ' active' : '' ?>" href="/admin.php?tab=general">General &amp; Home</a>
    <a class="tab-link<?= $tab === 'pages' ? ' active' : '' ?>" href="/admin.php?tab=pages">About, Contact &amp; Media Hub</a>
    <a class="tab-link<?= $tab === 'projects' ? ' active' : '' ?>" href="/admin.php?tab=projects">Projects (<?= count($projects) ?>)</a>
    <a class="tab-link<?= $tab === 'people' ? ' active' : '' ?>" href="/admin.php?tab=people">People (<?= count($team) ?>)</a>
    <a class="tab-link<?= $tab === 'media' ? ' active' : '' ?>" href="/admin.php?tab=media">Media Hub Items (<?= count($mediaItems) ?>)</a>
</nav>
<?php endif; ?>

<div class="wrap">
    <?php if ($error !== ''): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($notice !== ''): ?><div class="alert alert-success"><?= htmlspecialchars($notice) ?></div><?php endif; ?>

    <?php if (!$isLoggedIn): ?>
        <div class="card login-box">
            <h2>Sign In</h2>
            <form method="post" action="/admin.php">
                <input type="hidden" name="action" value="login">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                <div class="field">
                    <label for="username">Username</label>
                    <input id="username" type="text" name="username" value="admin" required autofocus>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Sign In</button>
                <p class="hint">Default local credentials: <strong>admin</strong> / <strong>password</strong> (configurable in <code>data/auth.php</code>).</p>
            </form>
        </div>

    <?php elseif ($tab === 'general'): ?>
        <form method="post" action="/admin.php?tab=general" id="adminForm" enctype="multipart/form-data">
            <input type="hidden" name="action" value="save_general" id="formAction">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <div class="card">
                <h2>Brand &amp; Logo</h2>
                <div class="grid-2">
                    <div class="field">
                        <label for="site_title">Site Title</label>
                        <input id="site_title" type="text" name="site_title" value="<?= htmlspecialchars($current['site_title']) ?>">
                    </div>
                    <div class="field">
                        <label for="logo_url">Logo Path / URL</label>
                        <input id="logo_url" type="text" name="logo_url" value="<?= htmlspecialchars($current['logo_url']) ?>">
                    </div>
                </div>
                <div class="field">
                    <label for="logo_upload">Upload New Logo (PNG, SVG, JPG, WEBP)</label>
                    <img src="<?= htmlspecialchars($current['logo_url']) ?>" alt="Current logo" class="logo-preview">
                    <input id="logo_upload" type="file" name="logo_upload" accept=".png,.svg,.jpg,.jpeg,.webp">
                </div>
                <div class="field">
                    <label for="footer_copyright">Footer Copyright &amp; Contact Line</label>
                    <input id="footer_copyright" type="text" name="footer_copyright" value="<?= htmlspecialchars($current['footer_copyright']) ?>">
                </div>
            </div>

            <div class="card">
                <h2>Hero Display Title</h2>
                <div class="grid-3">
                    <div class="field"><label for="hero_line_1">Line 1</label><input id="hero_line_1" type="text" name="hero_line_1" value="<?= htmlspecialchars($current['hero_line_1']) ?>"></div>
                    <div class="field"><label for="hero_line_2">Line 2</label><input id="hero_line_2" type="text" name="hero_line_2" value="<?= htmlspecialchars($current['hero_line_2']) ?>"></div>
                    <div class="field"><label for="hero_line_3">Line 3</label><input id="hero_line_3" type="text" name="hero_line_3" value="<?= htmlspecialchars($current['hero_line_3']) ?>"></div>
                </div>
            </div>

            <div class="card">
                <h2>Editorial Intro &amp; News Section</h2>
                <div class="field"><label for="intro_heading">Intro Heading</label><input id="intro_heading" type="text" name="intro_heading" value="<?= htmlspecialchars($current['intro_heading']) ?>"></div>
                <div class="field"><label for="intro_description">Intro Description</label><textarea id="intro_description" name="intro_description"><?= htmlspecialchars($current['intro_description']) ?></textarea></div>
                <div class="field"><label for="news_heading">News Heading</label><input id="news_heading" type="text" name="news_heading" value="<?= htmlspecialchars($current['news_heading']) ?>"></div>
                <div class="field"><label for="news_description">News Description</label><textarea id="news_description" name="news_description"><?= htmlspecialchars($current['news_description']) ?></textarea></div>
            </div>

            <div class="card">
                <h2>Homepage Section Headings</h2>
                <div class="grid-2">
                    <div class="field"><label for="expertise_heading">Expertise / Disciplines</label><input id="expertise_heading" type="text" name="expertise_heading" value="<?= htmlspecialchars($current['expertise_heading']) ?>"></div>
                    <div class="field"><label for="about_heading">About Us</label><input id="about_heading" type="text" name="about_heading" value="<?= htmlspecialchars($current['about_heading']) ?>"></div>
                    <div class="field"><label for="research_heading">Research</label><input id="research_heading" type="text" name="research_heading" value="<?= htmlspecialchars($current['research_heading']) ?>"></div>
                    <div class="field"><label for="sustainability_heading">Sustainability</label><input id="sustainability_heading" type="text" name="sustainability_heading" value="<?= htmlspecialchars($current['sustainability_heading']) ?>"></div>
                </div>
            </div>

            <div class="card">
                <h2>Custom Text &amp; Image Replacements</h2>
                <div id="rulesList">
                    <?php
                    $rules = $current['custom_replacements'] ?? [];
                    if (empty($rules)) { $rules = [['from' => '', 'to' => '']]; }
                    foreach ($rules as $rule):
                    ?>
                        <div class="rule-row">
                            <input type="text" name="custom_from[]" placeholder="Original text or /media/... path" value="<?= htmlspecialchars((string)($rule['from'] ?? '')) ?>">
                            <input type="text" name="custom_to[]" placeholder="New text or /media-deidea/... path" value="<?= htmlspecialchars((string)($rule['to'] ?? '')) ?>">
                            <button type="button" class="btn btn-outline" onclick="this.parentElement.remove()">Remove</button>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="btn btn-outline" onclick="addRule()" style="margin-top:0.5rem;">+ Add Replacement Rule</button>
                <p class="hint">Works across all pages (including Expertise, Research, Sustainability, and any remaining text or image path).</p>
            </div>

            <div class="actions-bar">
                <button type="submit" class="btn btn-danger" onclick="document.getElementById('formAction').value='reset'; return confirm('Reset general & page settings to defaults?');">Reset to Defaults</button>
                <button type="submit" class="btn btn-primary" onclick="document.getElementById('formAction').value='save_general';">Save Changes</button>
            </div>
        </form>

    <?php elseif ($tab === 'pages'): ?>
        <form method="post" action="/admin.php?tab=pages" enctype="multipart/form-data">
            <input type="hidden" name="action" value="save_pages">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <div class="card">
                <h2>About Us Page</h2>
                <div class="grid-2">
                    <div class="field"><label>Hero Title</label><input type="text" name="about_title" value="<?= htmlspecialchars($current['about_title']) ?>"></div>
                    <div class="field"><label>Profile Heading</label><input type="text" name="about_profile_heading" value="<?= htmlspecialchars($current['about_profile_heading']) ?>"></div>
                </div>
                <div class="field">
                    <label>About Hero Image</label>
                    <img src="<?= htmlspecialchars($current['about_hero_image']) ?>" class="img-thumb" alt="">
                    <input type="text" name="about_hero_image" value="<?= htmlspecialchars($current['about_hero_image']) ?>" style="margin-bottom:0.4rem;">
                    <input type="file" name="about_hero_upload" accept=".png,.jpg,.jpeg,.webp">
                </div>
                <div class="field"><label>Profile Paragraph 1</label><textarea name="about_profile_p1"><?= htmlspecialchars($current['about_profile_p1']) ?></textarea></div>
                <div class="field"><label>Profile Paragraph 2</label><textarea name="about_profile_p2"><?= htmlspecialchars($current['about_profile_p2']) ?></textarea></div>
                <div class="field"><label>Profile Paragraph 3</label><textarea name="about_profile_p3"><?= htmlspecialchars($current['about_profile_p3']) ?></textarea></div>
                <div class="grid-3">
                    <div class="field">
                        <label>Gallery Image 1</label>
                        <img src="<?= htmlspecialchars($current['about_img_1']) ?>" class="img-thumb" alt="">
                        <input type="text" name="about_img_1" value="<?= htmlspecialchars($current['about_img_1']) ?>" style="margin-bottom:0.4rem;">
                        <input type="file" name="about_img_1_upload" accept=".png,.jpg,.jpeg,.webp">
                    </div>
                    <div class="field">
                        <label>Gallery Image 2</label>
                        <img src="<?= htmlspecialchars($current['about_img_2']) ?>" class="img-thumb" alt="">
                        <input type="text" name="about_img_2" value="<?= htmlspecialchars($current['about_img_2']) ?>" style="margin-bottom:0.4rem;">
                        <input type="file" name="about_img_2_upload" accept=".png,.jpg,.jpeg,.webp">
                    </div>
                    <div class="field">
                        <label>Gallery Image 3</label>
                        <img src="<?= htmlspecialchars($current['about_img_3']) ?>" class="img-thumb" alt="">
                        <input type="text" name="about_img_3" value="<?= htmlspecialchars($current['about_img_3']) ?>" style="margin-bottom:0.4rem;">
                        <input type="file" name="about_img_3_upload" accept=".png,.jpg,.jpeg,.webp">
                    </div>
                </div>
                <div class="field"><label>Vision Heading</label><input type="text" name="about_vision_heading" value="<?= htmlspecialchars($current['about_vision_heading']) ?>"></div>
                <div class="field"><label>Vision Paragraph 1</label><textarea name="about_vision_p1"><?= htmlspecialchars($current['about_vision_p1']) ?></textarea></div>
                <div class="field"><label>Vision Paragraph 2</label><textarea name="about_vision_p2"><?= htmlspecialchars($current['about_vision_p2']) ?></textarea></div>
                <div class="grid-2">
                    <div class="field">
                        <label>Founder Name</label>
                        <input type="text" name="about_founder_name" value="<?= htmlspecialchars($current['about_founder_name']) ?>">
                        <label style="margin-top:0.8rem;">Founder Bio</label>
                        <textarea name="about_founder_bio"><?= htmlspecialchars($current['about_founder_bio']) ?></textarea>
                    </div>
                    <div class="field">
                        <label>Founder Portrait</label>
                        <img src="<?= htmlspecialchars($current['about_founder_image']) ?>" class="img-thumb" alt="">
                        <input type="text" name="about_founder_image" value="<?= htmlspecialchars($current['about_founder_image']) ?>" style="margin-bottom:0.4rem;">
                        <input type="file" name="about_founder_upload" accept=".png,.jpg,.jpeg,.webp">
                    </div>
                </div>
            </div>

            <div class="card">
                <h2>Contact Page</h2>
                <div class="grid-2">
                    <div class="field"><label>Contact Title</label><input type="text" name="contact_title" value="<?= htmlspecialchars($current['contact_title']) ?>"></div>
                    <div class="field">
                        <label>Contact Hero Image</label>
                        <img src="<?= htmlspecialchars($current['contact_hero_image']) ?>" class="img-thumb" alt="">
                        <input type="text" name="contact_hero_image" value="<?= htmlspecialchars($current['contact_hero_image']) ?>" style="margin-bottom:0.4rem;">
                        <input type="file" name="contact_hero_upload" accept=".png,.jpg,.jpeg,.webp">
                    </div>
                </div>
                <div class="grid-3">
                    <div class="field"><label>London Phone</label><input type="text" name="contact_london_phone" value="<?= htmlspecialchars($current['contact_london_phone']) ?>"></div>
                    <div class="field"><label>London Email</label><input type="text" name="contact_london_email" value="<?= htmlspecialchars($current['contact_london_email']) ?>"></div>
                    <div class="field"><label>London Location</label><input type="text" name="contact_london_location" value="<?= htmlspecialchars($current['contact_london_location']) ?>"></div>
                </div>
                <div class="grid-3">
                    <div class="field"><label>Haifa Phone</label><input type="text" name="contact_haifa_phone" value="<?= htmlspecialchars($current['contact_haifa_phone']) ?>"></div>
                    <div class="field"><label>Haifa Email</label><input type="text" name="contact_haifa_email" value="<?= htmlspecialchars($current['contact_haifa_email']) ?>"></div>
                    <div class="field"><label>Haifa Location</label><input type="text" name="contact_haifa_location" value="<?= htmlspecialchars($current['contact_haifa_location']) ?>"></div>
                </div>
            </div>

            <div class="card">
                <h2>Media Hub Page Header</h2>
                <div class="field"><label>News Section Heading</label><input type="text" name="media_hub_heading" value="<?= htmlspecialchars($current['media_hub_heading']) ?>"></div>
                <div class="field"><label>News Section Description</label><textarea name="media_hub_description"><?= htmlspecialchars($current['media_hub_description']) ?></textarea></div>
                <div class="field"><label>Events Section Description</label><textarea name="media_hub_events_description"><?= htmlspecialchars($current['media_hub_events_description']) ?></textarea></div>
                <div class="field">
                    <label>Media Hub Hero Image</label>
                    <img src="<?= htmlspecialchars($current['media_hub_hero_image']) ?>" class="img-thumb" alt="">
                    <input type="text" name="media_hub_hero_image" value="<?= htmlspecialchars($current['media_hub_hero_image']) ?>" style="margin-bottom:0.4rem;">
                    <input type="file" name="media_hub_hero_upload" accept=".png,.jpg,.jpeg,.webp">
                </div>
            </div>

            <div class="actions-bar" style="justify-content:flex-end;">
                <button type="submit" class="btn btn-primary">Save Page Settings</button>
            </div>
        </form>

    <?php elseif ($tab === 'projects'): ?>
        <div class="card">
            <h2>Add New Project</h2>
            <form method="post" action="/admin.php?tab=projects" enctype="multipart/form-data">
                <input type="hidden" name="action" value="save_project">
                <input type="hidden" name="project_index" value="-1">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                <div class="grid-3">
                    <div class="field"><label>Title</label><input type="text" name="title" required></div>
                    <div class="field">
                        <label for="project_category_new">Category</label>
                        <select id="project_category_new" name="category" required>
                            <option value="" selected disabled>Choose a category</option>
                            <?php foreach ($projectCategories as $projectCategoryOption): ?>
                                <option value="<?= htmlspecialchars($projectCategoryOption, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($projectCategoryOption, ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field"><label>Location</label><input type="text" name="location" placeholder="London / Haifa"></div>
                </div>
                <div class="grid-2">
                    <div class="field"><label>Year</label><input type="text" name="year" placeholder="2026"></div>
                    <div class="field">
                        <label for="project_construction_status_new">Construction Status</label>
                        <select id="project_construction_status_new" name="construction_status" required>
                            <?php foreach ($projectConstructionStatuses as $projectConstructionStatusOption): ?>
                                <option value="<?= htmlspecialchars($projectConstructionStatusOption, ENT_QUOTES, 'UTF-8') ?>" <?= $projectConstructionStatusOption === 'Complete' ? 'selected' : '' ?>><?= htmlspecialchars($projectConstructionStatusOption, ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="grid-2">
                    <div class="field"><label>Cover Image Path</label><input type="text" name="image" placeholder="/media-deidea/projects/..."></div>
                    <div class="field"><label>Upload Cover Image</label><input type="file" name="image_upload" accept=".png,.jpg,.jpeg,.webp"></div>
                </div>
                <div class="field"><label>Description / Notes</label><textarea name="notes"></textarea></div>
                <div class="field"><label>Upload Gallery Images (multiple)</label><input type="file" name="gallery_uploads[]" multiple accept=".png,.jpg,.jpeg,.webp"></div>
                <button type="submit" class="btn btn-primary">+ Add Project</button>
            </form>
        </div>

        <?php foreach ($projects as $idx => $p):
            $selectedProjectCategory = trim((string)($p['category'] ?? ''));
            $selectedProjectConstructionStatus = trim((string)($p['construction_status'] ?? 'Complete'));
            $projectCategorySummary = in_array($selectedProjectCategory, $projectCategories, true)
                ? $selectedProjectCategory
                : 'Category required';
        ?>
        <details class="item-box">
            <summary>
                <span><?= htmlspecialchars((string)($p['title'] ?? 'Untitled')) ?></span>
                <span class="summary-meta"><?= htmlspecialchars($projectCategorySummary) ?> · /projects/<?= htmlspecialchars((string)($p['slug'] ?? '')) ?></span>
            </summary>
            <div class="item-body">
                <form method="post" action="/admin.php?tab=projects" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="save_project">
                    <input type="hidden" name="project_index" value="<?= $idx ?>">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                    <div class="grid-2">
                        <div class="field"><label>Title</label><input type="text" name="title" value="<?= htmlspecialchars((string)($p['title'] ?? '')) ?>" required></div>
                        <div class="field"><label>Slug</label><input type="text" name="slug" value="<?= htmlspecialchars((string)($p['slug'] ?? '')) ?>"></div>
                    </div>
                    <div class="grid-2">
                        <div class="field">
                            <label for="project_category_<?= $idx ?>">Category</label>
                            <select id="project_category_<?= $idx ?>" name="category" required>
                                <?php if (!in_array($selectedProjectCategory, $projectCategories, true)): ?>
                                    <option value="" selected disabled>Choose a category</option>
                                <?php endif; ?>
                                <?php foreach ($projectCategories as $projectCategoryOption): ?>
                                    <option value="<?= htmlspecialchars($projectCategoryOption, ENT_QUOTES, 'UTF-8') ?>" <?= $projectCategoryOption === $selectedProjectCategory ? 'selected' : '' ?>><?= htmlspecialchars($projectCategoryOption, ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="field">
                            <label for="project_construction_status_<?= $idx ?>">Construction Status</label>
                            <select id="project_construction_status_<?= $idx ?>" name="construction_status" required>
                                <?php if (!in_array($selectedProjectConstructionStatus, $projectConstructionStatuses, true)): ?>
                                    <option value="<?= htmlspecialchars($selectedProjectConstructionStatus, ENT_QUOTES, 'UTF-8') ?>" selected><?= htmlspecialchars($selectedProjectConstructionStatus, ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endif; ?>
                                <?php foreach ($projectConstructionStatuses as $projectConstructionStatusOption): ?>
                                    <option value="<?= htmlspecialchars($projectConstructionStatusOption, ENT_QUOTES, 'UTF-8') ?>" <?= $projectConstructionStatusOption === $selectedProjectConstructionStatus ? 'selected' : '' ?>><?= htmlspecialchars($projectConstructionStatusOption, ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="grid-2">
                        <div class="field"><label>Location</label><input type="text" name="location" value="<?= htmlspecialchars((string)($p['location'] ?? '')) ?>"></div>
                        <div class="field"><label>Year</label><input type="text" name="year" value="<?= htmlspecialchars((string)($p['year'] ?? '')) ?>"></div>
                    </div>
                    <div class="grid-2">
                        <div class="field">
                            <label>Cover Image</label>
                            <?php if (!empty($p['image'])): ?><img src="<?= htmlspecialchars((string)$p['image']) ?>" class="img-thumb" alt=""><?php endif; ?>
                            <input type="text" name="image" value="<?= htmlspecialchars((string)($p['image'] ?? '')) ?>" style="margin-bottom:0.4rem;">
                            <input type="file" name="image_upload" accept=".png,.jpg,.jpeg,.webp">
                        </div>
                        <div class="field">
                            <label>Gallery Image Paths (one per line)</label>
                            <textarea name="gallery_lines" style="min-height:130px;"><?= htmlspecialchars(implode("\n", is_array($p['gallery'] ?? null) ? $p['gallery'] : [])) ?></textarea>
                            <label style="margin-top:0.5rem;">Add Gallery Images</label>
                            <input type="file" name="gallery_uploads[]" multiple accept=".png,.jpg,.jpeg,.webp">
                        </div>
                    </div>
                    <div class="field"><label>Description / Notes</label><textarea name="notes"><?= htmlspecialchars((string)($p['notes'] ?? '')) ?></textarea></div>
                    <div class="actions-bar">
                        <a href="/projects/<?= htmlspecialchars((string)($p['slug'] ?? '')) ?>" target="_blank" class="btn btn-outline">View Project &nearr;</a>
                        <div style="display:flex; gap:0.5rem;">
                            <button type="submit" class="btn btn-primary">Save Project</button>
                        </div>
                    </div>
                </form>
                <form method="post" action="/admin.php?tab=projects" style="margin-top:0.75rem;" onsubmit="return confirm('Delete this project?');">
                    <input type="hidden" name="action" value="delete_project">
                    <input type="hidden" name="project_index" value="<?= $idx ?>">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                    <button type="submit" class="btn btn-danger">Delete Project</button>
                </form>
            </div>
        </details>
        <?php endforeach; ?>

    <?php elseif ($tab === 'people'): ?>
        <div class="card">
            <h2>Add Team Member</h2>
            <form method="post" action="/admin.php?tab=people" enctype="multipart/form-data">
                <input type="hidden" name="action" value="save_person">
                <input type="hidden" name="person_index" value="-1">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                <div class="grid-2">
                    <div class="field"><label>Name</label><input type="text" name="name" required></div>
                    <div class="field"><label>Role</label><input type="text" name="role"></div>
                </div>
                <div class="grid-2">
                    <div class="field"><label>Portrait Path</label><input type="text" name="image" placeholder="/media-deidea/people/..."></div>
                    <div class="field"><label>Upload Portrait</label><input type="file" name="image_upload" accept=".png,.jpg,.jpeg,.webp"></div>
                </div>
                <div class="field"><label>Bio</label><textarea name="bio"></textarea></div>
                <button type="submit" class="btn btn-primary">+ Add Member</button>
            </form>
        </div>

        <?php foreach ($team as $idx => $m): ?>
        <details class="item-box">
            <summary>
                <span><?= htmlspecialchars((string)($m['name'] ?? 'Member')) ?></span>
                <span class="summary-meta"><?= htmlspecialchars((string)($m['role'] ?? '')) ?></span>
            </summary>
            <div class="item-body">
                <form method="post" action="/admin.php?tab=people" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="save_person">
                    <input type="hidden" name="person_index" value="<?= $idx ?>">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                    <div class="grid-2">
                        <div class="field"><label>Name</label><input type="text" name="name" value="<?= htmlspecialchars((string)($m['name'] ?? '')) ?>" required></div>
                        <div class="field"><label>Role</label><input type="text" name="role" value="<?= htmlspecialchars((string)($m['role'] ?? '')) ?>"></div>
                    </div>
                    <div class="field">
                        <label>Portrait</label>
                        <?php if (!empty($m['image'])): ?><img src="<?= htmlspecialchars((string)$m['image']) ?>" class="img-thumb" alt=""><?php endif; ?>
                        <input type="text" name="image" value="<?= htmlspecialchars((string)($m['image'] ?? '')) ?>" style="margin-bottom:0.4rem;">
                        <input type="file" name="image_upload" accept=".png,.jpg,.jpeg,.webp">
                    </div>
                    <div class="field"><label>Bio</label><textarea name="bio"><?= htmlspecialchars((string)($m['bio'] ?? '')) ?></textarea></div>
                    <button type="submit" class="btn btn-primary">Save Member</button>
                </form>
                <form method="post" action="/admin.php?tab=people" style="margin-top:0.75rem;" onsubmit="return confirm('Remove this team member?');">
                    <input type="hidden" name="action" value="delete_person">
                    <input type="hidden" name="person_index" value="<?= $idx ?>">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                    <button type="submit" class="btn btn-danger">Delete Member</button>
                </form>
            </div>
        </details>
        <?php endforeach; ?>

    <?php elseif ($tab === 'media'): ?>
        <div class="card">
            <h2>Add Media Hub Dispatch</h2>
            <form method="post" action="/admin.php?tab=media" enctype="multipart/form-data">
                <input type="hidden" name="action" value="save_media">
                <input type="hidden" name="media_index" value="-1">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                <div class="grid-3">
                    <div class="field"><label>Title</label><input type="text" name="title" required></div>
                    <div class="field">
                        <label for="media_category_new">Category</label>
                        <select id="media_category_new" name="category">
                            <?php foreach ($mediaCategories as $mediaCategoryOption): ?>
                                <option value="<?= htmlspecialchars($mediaCategoryOption, ENT_QUOTES, 'UTF-8') ?>" <?= $mediaCategoryOption === 'News & Events' ? 'selected' : '' ?>><?= htmlspecialchars($mediaCategoryOption, ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field"><label>Date</label><input type="date" name="date" value="<?= date('Y-m-d') ?>"></div>
                </div>
                <div class="grid-2">
                    <div class="field"><label>Image Path</label><input type="text" name="image" placeholder="/media-deidea/news/..."></div>
                    <div class="field"><label>Upload Image</label><input type="file" name="image_upload" accept=".png,.jpg,.jpeg,.webp"></div>
                </div>
                <div class="field"><label>Excerpt</label><textarea name="excerpt"></textarea></div>
                <div class="field"><label>Full Content</label><textarea name="content"></textarea></div>
                <div class="field"><label>External Link (optional)</label><input type="text" name="link" placeholder="https://www.deidea.net/..."></div>
                <button type="submit" class="btn btn-primary">+ Add Dispatch</button>
            </form>
        </div>

        <?php foreach ($mediaItems as $idx => $it): ?>
        <details class="item-box">
            <summary>
                <span><?= htmlspecialchars((string)($it['title'] ?? 'Untitled')) ?></span>
                <span class="summary-meta"><?= htmlspecialchars((string)($it['date'] ?? '')) ?> · <?= htmlspecialchars((string)($it['categories'][0]['name'] ?? 'News')) ?></span>
            </summary>
            <div class="item-body">
                <form method="post" action="/admin.php?tab=media" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="save_media">
                    <input type="hidden" name="media_index" value="<?= $idx ?>">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                    <div class="grid-2">
                        <div class="field"><label>Title</label><input type="text" name="title" value="<?= htmlspecialchars((string)($it['title'] ?? '')) ?>" required></div>
                        <div class="field"><label>Slug</label><input type="text" name="slug" value="<?= htmlspecialchars((string)($it['slug'] ?? '')) ?>"></div>
                    </div>
                    <div class="grid-2">
                        <?php $selectedMediaCategory = trim((string)($it['categories'][0]['name'] ?? 'News & Events')); ?>
                        <div class="field">
                            <label for="media_category_<?= $idx ?>">Category</label>
                            <select id="media_category_<?= $idx ?>" name="category">
                                <?php foreach ($mediaCategories as $mediaCategoryOption): ?>
                                    <option value="<?= htmlspecialchars($mediaCategoryOption, ENT_QUOTES, 'UTF-8') ?>" <?= $mediaCategoryOption === $selectedMediaCategory ? 'selected' : '' ?>><?= htmlspecialchars($mediaCategoryOption, ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="field"><label>Date</label><input type="date" name="date" value="<?= htmlspecialchars((string)($it['date'] ?? '')) ?>"></div>
                    </div>
                    <div class="field">
                        <label>Image</label>
                        <?php if (!empty($it['image'])): ?><img src="<?= htmlspecialchars((string)$it['image']) ?>" class="img-thumb" alt=""><?php endif; ?>
                        <input type="text" name="image" value="<?= htmlspecialchars((string)($it['image'] ?? '')) ?>" style="margin-bottom:0.4rem;">
                        <input type="file" name="image_upload" accept=".png,.jpg,.jpeg,.webp">
                    </div>
                    <div class="field"><label>Excerpt</label><textarea name="excerpt"><?= htmlspecialchars((string)($it['excerpt'] ?? '')) ?></textarea></div>
                    <div class="field"><label>Full Content</label><textarea name="content"><?= htmlspecialchars((string)($it['content'] ?? '')) ?></textarea></div>
                    <div class="field"><label>External Link</label><input type="text" name="link" value="<?= htmlspecialchars((string)($it['link'] ?? '')) ?>"></div>
                    <button type="submit" class="btn btn-primary">Save Dispatch</button>
                </form>
                <form method="post" action="/admin.php?tab=media" style="margin-top:0.75rem;" onsubmit="return confirm('Delete this dispatch?');">
                    <input type="hidden" name="action" value="delete_media">
                    <input type="hidden" name="media_index" value="<?= $idx ?>">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                    <button type="submit" class="btn btn-danger">Delete Dispatch</button>
                </form>
            </div>
        </details>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script>
function addRule() {
    var list = document.getElementById('rulesList');
    if (!list) return;
    var row = document.createElement('div');
    row.className = 'rule-row';
    row.innerHTML = '<input type="text" name="custom_from[]" placeholder="Original text or /media/... path"><input type="text" name="custom_to[]" placeholder="New text or /media-deidea/... path"><button type="button" class="btn btn-outline" onclick="this.parentElement.remove()">Remove</button>';
    list.appendChild(row);
}
</script>
</body>
</html>
