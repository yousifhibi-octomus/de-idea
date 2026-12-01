<?php
/**
 * Extract architectural projects & images from www.facebook.com.har into MySQL deidea_db.projects.
 */
require_once __DIR__ . '/../config/database.php';

$harPath = 'C:\\Users\\OCTOMUS II\\Downloads\\www.facebook.com.har';
if (!is_file($harPath)) {
    exit("HAR file not found: {$harPath}\n");
}

$har = json_decode((string)file_get_contents($harPath), true);
$entries = $har['log']['entries'] ?? [];

$destDir = __DIR__ . '/../media-deidea/projects';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}

// 1. Save any image responses directly from the HAR (no network needed)
$savedByUrl = [];
foreach ($entries as $entry) {
    $url = (string)($entry['request']['url'] ?? '');
    $mime = strtolower((string)($entry['response']['content']['mimeType'] ?? ''));
    $raw = (string)($entry['response']['content']['text'] ?? '');
    if ($raw === '' || stripos($mime, 'image/') !== 0) continue;
    if (stripos($url, 'scontent') === false) continue;

    $bin = (!empty($entry['response']['content']['encoding']) && $entry['response']['content']['encoding'] === 'base64')
        ? (string)base64_decode($raw)
        : $raw;
    if (strlen($bin) < 8000) continue; // skip tiny avatars/icons

    $ext = str_contains($mime, 'png') ? 'png' : (str_contains($mime, 'webp') ? 'webp' : 'jpg');
    $fname = 'fb_' . substr(md5($url), 0, 10) . '.' . $ext;
    file_put_contents($destDir . DIRECTORY_SEPARATOR . $fname, $bin);
    $savedByUrl[$url] = '/media-deidea/projects/' . $fname;
}

echo 'Saved ' . count($savedByUrl) . " Facebook project images from HAR.\n";
$fbImages = array_values($savedByUrl);

// 2. Define the real project entries extracted from the HAR post texts
$fbProjects = [
    [
        'slug' => 'ibillin-theatre',
        'title' => "I'billin Theatre",
        'expertise' => 'Architecture',
        'typology' => 'Culture',
        'status' => 'Complete',
        'country' => 'Israel',
        'region' => 'Middle East',
        'city' => "I'billin",
        'description' => "Our I'billin Theatre coming to life with music, lighting, and performance tectonics — cultural theatre designed by De-iDEA Labs | [B.E.A.D].",
    ],
    [
        'slug' => 'ghajar-heritage-study',
        'title' => 'Ghajar Heritage & Riverfront Scope',
        'expertise' => 'Urban Design',
        'typology' => 'Urban Conservation',
        'status' => 'Design',
        'country' => 'Israel',
        'region' => 'Middle East',
        'city' => 'Ghajar',
        'description' => 'Ghajar is a unique border village located on the Hasbani River in the foothills of Mount Hermon. Architectural and urban conservation scope by De-iDEA Labs.',
    ],
    [
        'slug' => 'shafa-amr-castle-phase-2',
        'title' => 'Shafa-Amr Castle Renovation (Phase 2)',
        'expertise' => 'Conservation',
        'typology' => 'Building Conservation',
        'status' => 'Under Construction',
        'country' => 'Israel',
        'region' => 'Middle East',
        'city' => 'Shafa-Amr',
        'description' => 'Second phase of the historical restoration and adaptive renovation of Shafa-Amr Castle, blending heritage masonry with contemporary architectural intervention.',
    ],
    [
        'slug' => 'tamra-mini-mall',
        'title' => 'Tamra Mini-Mall',
        'expertise' => 'Architecture',
        'typology' => 'Retail',
        'status' => 'Design',
        'country' => 'Israel',
        'region' => 'Middle East',
        'city' => 'Tamra',
        'description' => 'Tamra Mini-Mall — spaces of commerce designed as spaces of social interaction and contemporary urban gathering.',
    ],
    [
        'slug' => 'mazraa-library',
        'title' => "Mazr'Aa Library",
        'expertise' => 'Interior',
        'typology' => 'Education',
        'status' => 'Complete',
        'country' => 'Israel',
        'region' => 'Middle East',
        'city' => "Mazra'a",
        'description' => "Mazr'Aa Library — an architectural sanctuary for the mind, where every corner invites exploration and community learning.",
    ],
    [
        'slug' => 'r-housing-six-unit-residential',
        'title' => 'R. Housing (Six-Unit Residential)',
        'expertise' => 'Architecture',
        'typology' => 'Residential',
        'status' => 'Design',
        'country' => 'Israel',
        'region' => 'Middle East',
        'city' => 'Haifa / Galilee',
        'description' => 'R. Housing — a six-unit residential design redefining contemporary multi-family living spaces with responsive geometry.',
    ],
    [
        'slug' => 'mazraa-civic-centre',
        'title' => "Mazra'a Civic Centre",
        'expertise' => 'Architecture',
        'typology' => 'Civic',
        'status' => 'Complete',
        'country' => 'Israel',
        'region' => 'Middle East',
        'city' => "Mazra'a",
        'description' => "The Civic Centre in Mazra'a Village — designed by De-iDEA Labs | [B.E.A.D], head architect and structural engineer Dr. Abed E. Badran.",
    ],
    [
        'slug' => 'the-internet-museum-london',
        'title' => 'The Internet Museum @ London',
        'expertise' => 'Parametric Design',
        'typology' => 'Competitions',
        'status' => 'Concept',
        'country' => 'United Kingdom',
        'region' => 'Europe',
        'city' => 'London',
        'description' => 'International competition entry (London, 2016) for The Internet Museum — exploring digital spatiality and futuristic exhibition tectonics.',
    ],
    [
        'slug' => 'zero-energy-mixed-use-housing',
        'title' => 'Zero Energy Mixed-Use Housing',
        'expertise' => 'Parametric Design',
        'typology' => 'Residential',
        'status' => 'Concept',
        'country' => 'United Kingdom',
        'region' => 'Europe',
        'city' => 'London / Haifa',
        'description' => 'Zero-energy mixed-use housing concept developed with Evolvectonic Lab & De-iDEA Labs, integrating environmental performance and morphogenesis.',
    ],
];

$pdo = get_db();
$maxOrder = (int)$pdo->query('SELECT COALESCE(MAX(sort_order), 0) FROM projects')->fetchColumn();

$stmt = $pdo->prepare(
    'INSERT INTO projects (slug, title, category, expertise, typology, construction_status, country, region, city, client, project_date, image, gallery_json, description, note, is_featured, sort_order)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, ?)
     ON DUPLICATE KEY UPDATE title = VALUES(title), description = VALUES(description), image = VALUES(image), gallery_json = VALUES(gallery_json)'
);

$added = 0;
foreach ($fbProjects as $i => $fp) {
    $img = $fbImages[$i % max(1, count($fbImages))] ?? '/media-deidea/projects/943383347b.jpg';
    $gallery = !empty($fbImages) ? [$img] : ['/media-deidea/projects/943383347b.jpg'];
    $stmt->execute([
        $fp['slug'],
        $fp['title'],
        $fp['typology'],
        $fp['expertise'],
        $fp['typology'],
        $fp['status'],
        $fp['country'],
        $fp['region'],
        $fp['city'],
        'De-iDEA Labs | [B.E.A.D]',
        '2016–2025',
        $img,
        json_encode($gallery, JSON_UNESCAPED_UNICODE),
        $fp['description'],
        $fp['description'],
        $maxOrder + $i + 1,
    ]);
    $added++;
}

$total = (int)$pdo->query('SELECT COUNT(*) FROM projects')->fetchColumn();
echo "Upserted {$added} Facebook projects. Total projects in MySQL: {$total}\n";

$deideaFile = __DIR__ . '/../data/deidea.json';
if (is_file($deideaFile)) {
    $d = json_decode((string)file_get_contents($deideaFile), true) ?: [];
    $d['projects'] = $pdo->query('SELECT slug, title, category, expertise, typology, construction_status, country, region, city, client, project_date, image, description, note FROM projects ORDER BY sort_order ASC, id ASC')->fetchAll();
    file_put_contents($deideaFile, json_encode($d, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo 'Synced ' . count($d['projects']) . " projects to deidea.json.\n";
}

// 3. Upsert Facebook News & Conferences into posts & sync deidea_media.json
$fbPosts = [
    [
        'slug' => 'keynote-simplifying-biomimetic-tectonics-amman',
        'title' => 'Keynote: “Simplifying Biomimetic Tectonics” — 17th Architectural Week in Amman',
        'cat_slug' => 'conferences',
        'cat_name' => 'Conferences',
        'date' => '2024',
        'image' => $fbImages[0] ?? '/media-deidea/news/IMG_4901.jpg',
        'excerpt' => 'Dr. Abed E. Badran keynote lecture on “Simplifying Biomimetic Tectonics” at the 17th Architectural Week in Amman.',
    ],
    [
        'slug' => 'digital-triplets-heritage-conservation-bzu',
        'title' => 'Lecture: “Digital Triplets in Heritage Conservation” @ BZU',
        'cat_slug' => 'conferences',
        'cat_name' => 'Conferences',
        'date' => '2024',
        'image' => $fbImages[1] ?? '/media-deidea/news/IMG_2571.jpg',
        'excerpt' => 'Architectural design and heritage conservation lecture on Digital Triplets presented at Birzeit University (BZU).',
    ],
    [
        'slug' => 'tectonic-culture-3-nazareth-heterotrophic-city',
        'title' => 'Lecture: “Tectonic Culture (3): Nazareth the Heterotrophic City”',
        'cat_slug' => 'conferences',
        'cat_name' => 'Conferences',
        'date' => '2024',
        'image' => $fbImages[2] ?? '/media-deidea/news/IMG_4901.jpg',
        'excerpt' => 'Lecture by Dr. Abed E. Badran and the De-iDEA Labs team examining Nazareth as a heterotrophic urban condition.',
    ],
    [
        'slug' => 'haifa-office-hiring-structural-engineers',
        'title' => 'Expanding Haifa Office — Hiring Structural Engineers',
        'cat_slug' => 'news-events',
        'cat_name' => 'News & Events',
        'date' => '2024',
        'image' => '/media-deidea/news/we-are-hiring3.jpg',
        'excerpt' => 'Our Haifa studio is expanding and looking for structural engineers. Contact haifa@deidea.net.',
    ],
    [
        'slug' => 'rapid-licensing-public-buildings-schools',
        'title' => 'Authorized Rapid Licensing for Public Buildings & Schools',
        'cat_slug' => 'news-events',
        'cat_name' => 'News & Events',
        'date' => '2024',
        'image' => $fbImages[3] ?? '/media-deidea/news/IMG_2571.jpg',
        'excerpt' => 'De-iDEA Labs | [B.E.A.D] is now authorized to issue expedited building permits for public buildings and schools.',
    ],
];

$maxPostOrder = (int)$pdo->query('SELECT COALESCE(MAX(sort_order), 0) FROM posts')->fetchColumn();
$pStmt = $pdo->prepare(
    'INSERT INTO posts (slug, title, category_slug, category_name, published_date, image, excerpt, content, external_url, sort_order)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE title = VALUES(title), excerpt = VALUES(excerpt), content = VALUES(content), image = VALUES(image)'
);
foreach ($fbPosts as $i => $fp) {
    $pStmt->execute([
        $fp['slug'],
        $fp['title'],
        $fp['cat_slug'],
        $fp['cat_name'],
        $fp['date'],
        $fp['image'],
        $fp['excerpt'],
        $fp['excerpt'],
        'https://www.facebook.com/DeideaLabs',
        $maxPostOrder + $i + 1,
    ]);
}

$mediaFile = __DIR__ . '/../data/deidea_media.json';
$allPosts = $pdo->query('SELECT * FROM posts ORDER BY sort_order ASC, id ASC')->fetchAll();
$mediaOut = [
    'categories' => [
        ['name' => 'Awards', 'slug' => 'awards'],
        ['name' => 'Conferences', 'slug' => 'conferences'],
        ['name' => 'News & Events', 'slug' => 'news-events'],
        ['name' => 'Publication', 'slug' => 'publication'],
    ],
    'items' => array_map(static function (array $r): array {
        return [
            'slug' => $r['slug'],
            'title' => $r['title'],
            'date' => $r['published_date'],
            'image' => $r['image'],
            'excerpt' => $r['excerpt'],
            'content' => $r['content'],
            'url' => $r['external_url'],
            'categories' => [['name' => $r['category_name'], 'slug' => $r['category_slug']]],
        ];
    }, $allPosts),
];
file_put_contents($mediaFile, json_encode($mediaOut, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
echo 'Synced ' . count($mediaOut['items']) . " items to deidea_media.json.\n";
