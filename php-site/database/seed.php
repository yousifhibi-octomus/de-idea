<?php
/**
 * Seed MySQL database (deidea_db) from php-site/data/*.json.
 */
$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: '3306';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';

$pdo = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

$schema = (string)file_get_contents(__DIR__ . '/schema.sql');
foreach (array_filter(array_map('trim', explode(';', $schema))) as $stmt) {
    if ($stmt !== '') {
        $pdo->exec($stmt);
    }
}

$pdo->exec('USE deidea_db');

// 1. Seed site_settings from content.json
$contentFile = __DIR__ . '/../data/content.json';
if (is_file($contentFile)) {
    $content = json_decode((string)file_get_contents($contentFile), true) ?: [];
    $stmt = $pdo->prepare('REPLACE INTO site_settings (setting_key, setting_value) VALUES (?, ?)');
    foreach ($content as $k => $v) {
        $stmt->execute([(string)$k, is_string($v) ? $v : json_encode($v, JSON_UNESCAPED_UNICODE)]);
    }
}

// 2. Seed offices
$offices = [
    ['haifa', 'Haifa', 'Middle East Studio', '+972 (0) 4851 6001', '+97248516001', 'Haifa@deidea.net', 'de.idea.labs', 1],
    ['london', 'London', 'UK Headquarters', '+44 (0) 2081 4440 90', '+442081444090', 'London@deidea.net', 'de.idea.labs', 2],
];
$offStmt = $pdo->prepare('REPLACE INTO offices (office_code, city_name, role_label, phone_display, phone_tel, email, social_handle, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
foreach ($offices as $o) {
    $offStmt->execute($o);
}

// 3. Seed projects from deidea.json
$deideaFile = __DIR__ . '/../data/deidea.json';
$deidea = is_file($deideaFile) ? (json_decode((string)file_get_contents($deideaFile), true) ?: []) : [];
$projects = is_array($deidea['projects'] ?? null) ? $deidea['projects'] : [];

$metaDefaults = [
    'kufr-manda-intermediate-school' => ['Architecture', 'Education', 'Complete', 'Israel', 'Middle East', 'Kufr-Manda'],
    'mazr-aa-intermediate-school'    => ['Architecture', 'Education', 'Complete', 'Israel', 'Middle East', "Mazra'a"],
    'the-centre-for-pedagogy'        => ['Interior', 'Education', 'Complete', 'Israel', 'Middle East', 'Tamra'],
    'mazra-a-village-hall'           => ['Architecture', 'Civic', 'Complete', 'Israel', 'Middle East', "Mazra'a"],
    'smart-city-systems-residential' => ['Parametric Design', 'Residential', 'Concept', 'United Kingdom', 'Europe', 'London'],
    'urban-design-master-planning'   => ['Urban Design', 'Masterplans', 'Design', 'United Kingdom', 'Europe', 'London / Haifa'],
    'culture'                        => ['Architecture', 'Culture', 'Complete', 'Israel', 'Middle East', 'Haifa / Ibillin'],
    'education'                      => ['Research', 'Education', 'Complete', 'Israel', 'Middle East', 'Galilee'],
    'fair'                           => ['Urban Design', 'Fair', 'Design', 'Israel', 'Middle East', 'Galilee'],
    'retail-restaurants'             => ['Interior', 'Retail/ Restaurants', 'Complete', 'Israel', 'Middle East', 'Haifa'],
];

$projStmt = $pdo->prepare(
    'REPLACE INTO projects (slug, title, category, expertise, typology, construction_status, country, region, city, client, project_date, image, gallery_json, description, note, is_featured, sort_order)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
);

foreach ($projects as $idx => $p) {
    $title = trim((string)($p['title'] ?? ''));
    $slug = trim((string)($p['slug'] ?? preg_replace('/[^a-z0-9]+/', '-', strtolower($title))), '-');
    $m = $metaDefaults[$slug] ?? ['Architecture', 'Culture', 'Complete', 'Israel', 'Middle East', 'Haifa'];
    $projStmt->execute([
        $slug,
        $title,
        (string)($p['category'] ?? 'Architecture & Design'),
        $m[0],
        $m[1],
        $m[2],
        $m[3],
        $m[4],
        $m[5],
        (string)($p['client'] ?? 'De-iDEA Labs Client'),
        (string)($p['date'] ?? '2012–2026'),
        (string)($p['image'] ?? ''),
        json_encode($p['gallery'] ?? [], JSON_UNESCAPED_UNICODE),
        (string)($p['description'] ?? ''),
        (string)($p['note'] ?? ''),
        $idx < 6 ? 1 : 0,
        $idx + 1,
    ]);
}

// 4. Seed team_members from deidea_team.json / people.json
$teamFile = __DIR__ . '/../data/deidea_team.json';
$teamData = is_file($teamFile) ? (json_decode((string)file_get_contents($teamFile), true) ?: []) : [];
$members = is_array($teamData['members'] ?? null) ? $teamData['members'] : (is_array($teamData) ? $teamData : []);
$teamStmt = $pdo->prepare('REPLACE INTO team_members (slug, full_name, role_title, credentials, short_bio, full_bio, headshot_url, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)');
foreach ($members as $idx => $tm) {
    $name = trim((string)($tm['name'] ?? $tm['full_name'] ?? ''));
    if ($name === '') continue;
    $slug = trim((string)($tm['slug'] ?? preg_replace('/[^a-z0-9]+/', '-', strtolower($name))), '-');
    $teamStmt->execute([
        $slug,
        $name,
        (string)($tm['role'] ?? $tm['role_title'] ?? 'Architect / Designer'),
        (string)($tm['credentials'] ?? ''),
        (string)($tm['bio'] ?? $tm['short_bio'] ?? ''),
        (string)($tm['full_bio'] ?? $tm['bio'] ?? ''),
        (string)($tm['image'] ?? $tm['headshot_url'] ?? ''),
        $idx + 1,
    ]);
}

// 5. Seed posts from deidea_media.json
$mediaFile = __DIR__ . '/../data/deidea_media.json';
$mediaData = is_file($mediaFile) ? (json_decode((string)file_get_contents($mediaFile), true) ?: []) : [];
$items = is_array($mediaData['items'] ?? null) ? $mediaData['items'] : [];
$postStmt = $pdo->prepare('REPLACE INTO posts (slug, title, category_slug, category_name, published_date, image, excerpt, content, external_url, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
foreach ($items as $idx => $it) {
    $title = trim((string)($it['title'] ?? ''));
    if ($title === '') continue;
    $slug = trim((string)($it['slug'] ?? ('item-' . $idx)), '-');
    $catName = (string)($it['categories'][0]['name'] ?? 'News & Events');
    $catSlug = (string)($it['categories'][0]['slug'] ?? 'news-events');
    $postStmt->execute([
        $slug,
        $title,
        $catSlug,
        $catName,
        (string)($it['date'] ?? ''),
        (string)($it['image'] ?? ''),
        (string)($it['excerpt'] ?? ''),
        (string)($it['content'] ?? $it['excerpt'] ?? ''),
        (string)($it['url'] ?? ''),
        $idx + 1,
    ]);
}

echo "Seeded deidea_db successfully.\n";
