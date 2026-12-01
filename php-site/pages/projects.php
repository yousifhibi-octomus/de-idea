<?php
require_once __DIR__ . '/../includes/overrides.php';
require_once __DIR__ . '/../config/database.php';
$c = get_site_content();
$logoUrl = trim((string)($c['logo_url'] ?? '/media-deidea/logo.svg'));

$filterMap = [
    'expertise' => trim((string)($_GET['expertise'] ?? '')),
    'typology' => trim((string)($_GET['typology'] ?? '')),
    'construction_status' => trim((string)($_GET['status'] ?? '')),
    'country' => trim((string)($_GET['country'] ?? '')),
    'region' => trim((string)($_GET['region'] ?? '')),
];

$where = [];
$params = [];
foreach ($filterMap as $col => $val) {
    if ($val !== '') {
        $where[] = "{$col} = ?";
        $params[] = $val;
    }
}
$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

$distinctOptions = ['expertise' => [], 'typology' => [], 'construction_status' => [], 'country' => [], 'region' => []];
$perPage = 9;
try {
    $pdo = get_db();
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM projects {$whereSql}");
    $countStmt->execute($params);
    $totalProjects = (int)$countStmt->fetchColumn();

    $totalPages = max(1, (int)ceil($totalProjects / $perPage));
    $currentPage = max(1, min($totalPages, (int)($_GET['page'] ?? 1)));
    $offset = ($currentPage - 1) * $perPage;

    $listStmt = $pdo->prepare("SELECT * FROM projects {$whereSql} ORDER BY sort_order ASC, id ASC LIMIT {$perPage} OFFSET {$offset}");
    $listStmt->execute($params);
    $projects = $listStmt->fetchAll();

    foreach (array_keys($distinctOptions) as $col) {
        $distinctOptions[$col] = $pdo->query("SELECT DISTINCT {$col} FROM projects WHERE {$col} IS NOT NULL AND {$col} != '' ORDER BY {$col} ASC")->fetchAll(PDO::FETCH_COLUMN);
    }
} catch (Throwable $e) {
    $deidea = json_decode((string)file_get_contents(__DIR__ . '/../data/deidea.json'), true);
    $all = is_array($deidea['projects'] ?? null) ? $deidea['projects'] : [];
    $filtered = array_values(array_filter($all, static function (array $p) use ($filterMap): bool {
        foreach ($filterMap as $k => $v) {
            if ($v !== '' && strcasecmp((string)($p[$k] ?? ''), $v) !== 0) return false;
        }
        return true;
    }));
    $totalProjects = count($filtered);
    $totalPages = max(1, (int)ceil($totalProjects / $perPage));
    $currentPage = max(1, min($totalPages, (int)($_GET['page'] ?? 1)));
    $projects = array_slice($filtered, ($currentPage - 1) * $perPage, $perPage);
    foreach ($all as $p) {
        foreach (array_keys($distinctOptions) as $col) {
            $val = trim((string)($p[$col] ?? ''));
            if ($val !== '' && !in_array($val, $distinctOptions[$col], true)) {
                $distinctOptions[$col][] = $val;
            }
        }
    }
    foreach ($distinctOptions as &$opts) { sort($opts); }
    unset($opts);
}

$notesMap = [
    'Kufr-Manda Intermediate School' => ['Education · Architecture', 'Contemporary intermediate school designed by De-iDEA Labs integrating daylight-filled learning courtyards and adaptive spatial tectonics.'],
    "Mazr'Aa Intermediate School" => ['Education · Architecture', 'Educational campus in Mazra\'a balancing civic presence, climate-responsive shading, and collaborative student spaces.'],
    'The Centre for Pedagogy' => ['Education · Cultural', 'The Centre for Pedagogical Development in Tamra — a flexible hub for teacher training, workshops, and educational innovation.'],
    "Mazra'a Village Hall" => ['Civic · Governance', 'Civic gathering hall and municipal centre for Mazra\'a, weaving local stone materiality with contemporary structural geometry.'],
    'Smart City.systems Residential' => ['Residential · Urban Design', 'Smart City.systems residential prototype exploring modular living, environmental performance, and computational urbanism.'],
    'Urban Design/ Master Planning' => ['Masterplans · Urban Design', 'Large-scale masterplanning and urban regeneration strategies connecting public realm, mobility, and ecological corridors.'],
    'Culture' => ['Culture · Civic', 'Cultural centres, theatres, and exhibition spaces designed by De-iDEA Labs across Haifa, Ibillin, and the region.'],
    'Education' => ['Education · Research', 'Schools and pedagogical centres engineered for collaborative learning, spatial clarity, and long-term adaptability.'],
    'Fair' => ['Exhibitions · Pavilions', 'Expo and fairground masterplans, including the Expo of Galilee, combining expressive structural canopies with fluid circulation.'],
    'Retail/ Restaurants' => ['Retail · Interior Architecture', 'Bespoke commercial, retail, and hospitality interiors such as BeautyMoon MiniMall crafted through parametric fabrication.'],
];

$heroImg = $projects[0]['image'] ?? '/media-deidea/projects/943383347b.jpg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Projects | <?= htmlspecialchars($c['site_title']) ?></title>
    <link rel="icon" href="/media-deidea/logo.svg" type="image/svg+xml">
    <link rel="icon" href="/favicon-32x32.png" type="image/png">
    <link rel="icon" href="/favicon-16x16.png" type="image/png">
    <link rel="stylesheet" href="/typekit/fbk4ivn.css">
    <link rel="stylesheet" href="/typekit/xak8gpm.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body { background: #09090B; color: #ffffff; margin: 0; font-family: 'neue-haas-grotesk-display', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
        main.page-main { display: block; position: relative; width: 100%; background: #09090B; }
        header.show-nav { position: fixed; top: 0; left: 0; right: 0; height: 64px; z-index: 50; padding: 0 2.5rem; background: #09090B; border-bottom: 1px solid #27272A; display: flex; align-items: center; }
        header.show-nav .header-content { width: 100%; max-width: 1920px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; }
        header.show-nav .header-logo { display: flex; align-items: center; text-decoration: none; }
        header.show-nav .header-logo img { height: 34px; width: auto; max-width: none; object-fit: contain; }
        header.show-nav .header-nav { display: flex; flex-wrap: wrap; gap: 1.5rem; align-items: center; }
        header.show-nav .header-nav a { color: rgba(255,255,255,0.85); text-decoration: none; font-size: 0.85rem; letter-spacing: 0.04em; }
        header.show-nav .header-nav a:hover { color: #ffffff; }
        header.show-nav .button-nav-search { color: #ffffff; display: inline-flex; align-items: center; justify-content: center; padding: 0.4rem; }
        .proj-hero {
            position: relative;
            min-height: 58vh;
            display: flex;
            align-items: flex-end;
            padding: 7rem 2.5rem 3.5rem;
            background: #0a0a0a;
            color: #ffffff;
            overflow: hidden;
        }
        .proj-hero-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.45;
        }
        .proj-hero-inner {
            position: relative;
            z-index: 2;
            max-width: 1920px;
            width: 100%;
            margin: 0 auto;
        }
        .proj-section {
            max-width: 1920px;
            margin: 0 auto;
            padding: 4rem 2.5rem 5rem;
        }
        .proj-header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: flex-end;
            gap: 1.5rem;
            margin-bottom: 3rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }
        .proj-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 3rem 1.5rem;
        }
        .proj-card {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        .proj-media {
            aspect-ratio: 16 / 10;
            overflow: hidden;
            background: #f0f0ee;
        }
        .proj-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .proj-card:hover .proj-media img {
            transform: scale(1.03);
        }
        .proj-tag {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #666;
        }
        .proj-title {
            font-size: 1.35rem;
            line-height: 1.25;
            letter-spacing: -0.02em;
            color: #111;
            margin-top: 0.35rem;
        }
        .proj-note {
            font-size: 0.92rem;
            line-height: 1.5;
            color: #444;
            margin-top: 0.5rem;
        }
        .deidea-footer {
            background: #0a0a0a;
            color: #fff;
            padding: 3.5rem 2.5rem 2rem;
        }
        .deidea-footer-inner {
            max-width: 1920px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 1.5rem;
        }
        .deidea-footer-links {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
            font-size: 0.9rem;
        }
        .deidea-footer-links a { color: rgba(255,255,255,0.8); text-decoration: none; }
        .deidea-footer-links a:hover { color: #fff; }
        .deidea-footer-copy {
            max-width: 1920px;
            margin: 2rem auto 0;
            padding-top: 1.25rem;
            border-top: 1px solid rgba(255,255,255,0.12);
            font-size: 0.85rem;
            color: rgba(255,255,255,0.55);
        }
    </style>
</head>
<body>
<?php include __DIR__ . '/../includes/site-header.php'; ?>

<main class="page-main" id="main-content">
    <section class="proj-hero">
        <img src="<?= htmlspecialchars($heroImg) ?>" alt="De-iDEA Labs Projects" class="proj-hero-bg">
        <div class="proj-hero-inner">
            <p class="text font-primary text-p-sm" style="opacity:0.75; margin-bottom:0.75rem;">Portfolio</p>
            <h1 class="text font-primary text-display-lg">De-iDEA Labs Projects</h1>
        </div>
    </section>

    <section class="proj-section">
        <div class="proj-header">
            <div>
                <h2 class="text font-primary text-h1">Architecture, Urban Design &amp; Research</h2>
                <p class="text font-primary text-p" style="margin-top:0.75rem; max-width:720px; color:#a1a1aa;">
                    Selected works across education, civic complexes, cultural centres, masterplanning, conservation, residential prototypes, and interior architecture.
                </p>
            </div>
            <span class="text font-primary text-p-sm" style="color:#71717a;"><?= $totalProjects ?> Projects · Page <?= $currentPage ?> of <?= $totalPages ?></span>
        </div>

        <form method="get" action="/projects" style="display:flex;flex-wrap:wrap;gap:0.75rem;align-items:center;margin:0 0 2.25rem;padding:1rem;background:#18181B;border:1px solid #27272A;">
            <?php
                $selects = [
                    ['expertise', 'Expertise', $filterMap['expertise'], $distinctOptions['expertise']],
                    ['typology', 'Typologies', $filterMap['typology'], $distinctOptions['typology']],
                    ['status', 'Construction Status', $filterMap['construction_status'], $distinctOptions['construction_status']],
                    ['country', 'Country', $filterMap['country'], $distinctOptions['country']],
                    ['region', 'Region', $filterMap['region'], $distinctOptions['region']],
                ];
                foreach ($selects as [$name, $label, $selectedVal, $opts]):
            ?>
                <select name="<?= htmlspecialchars($name) ?>" onchange="this.form.submit()" aria-label="<?= htmlspecialchars($label) ?>" style="background:#09090B;color:#FFFFFF;border:1px solid #27272A;border-radius:0px;padding:0.65rem 1rem;font-size:0.82rem;text-transform:uppercase;letter-spacing:0.06em;min-width:170px;cursor:pointer;">
                    <option value=""><?= htmlspecialchars($label) ?> (All)</option>
                    <?php foreach ($opts as $opt): ?>
                        <option value="<?= htmlspecialchars($opt) ?>"<?= $selectedVal === $opt ? ' selected' : '' ?>><?= htmlspecialchars($opt) ?></option>
                    <?php endforeach; ?>
                </select>
            <?php endforeach; ?>
            <?php if (array_filter($filterMap)): ?>
                <a href="/projects" style="color:#FFFFFF;border:1px solid #27272A;padding:0.65rem 1rem;font-size:0.78rem;text-transform:uppercase;letter-spacing:0.08em;text-decoration:none;">Clear All</a>
            <?php endif; ?>
        </form>

        <?php if (empty($projects)): ?>
            <div style="padding:3rem;background:#18181B;border:1px solid #27272A;color:#a1a1aa;text-align:center;">
                No projects match the selected filters. <a href="/projects" style="color:#fff;text-decoration:underline;">Reset filters</a>
            </div>
        <?php else: ?>
        <div class="proj-grid">
            <?php foreach ($projects as $p):
                $title = (string)($p['title'] ?? '');
                $slug = (string)($p['slug'] ?? trim((string)preg_replace('/[^a-z0-9]+/', '-', strtolower($title)), '-'));
                $tagLine = trim(implode(' · ', array_filter([(string)($p['expertise'] ?? ''), (string)($p['typology'] ?? ''), (string)($p['country'] ?? '')])));
                $noteText = (string)($p['description'] ?? ($notesMap[$title][1] ?? ($title . ' — architectural and design project by De-iDEA Labs | [B.E.A.D].')));
            ?>
                <a href="/projects/<?= htmlspecialchars($slug) ?>" class="proj-card" style="text-decoration:none;background:#18181B;border:1px solid #27272A;padding:1rem;display:block;">
                    <div class="proj-media">
                        <img src="<?= htmlspecialchars((string)$p['image']) ?>" alt="<?= htmlspecialchars($title) ?>" loading="lazy">
                    </div>
                    <div style="padding-top:0.85rem;">
                        <p class="text font-primary proj-tag" style="color:#71717A;"><?= htmlspecialchars($tagLine) ?></p>
                        <h3 class="text font-primary proj-title" style="color:#FFFFFF;"><?= htmlspecialchars($title) ?></h3>
                        <p class="text font-primary proj-note" style="color:#A1A1AA;"><?= htmlspecialchars($noteText) ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if ($totalPages > 1): ?>
        <nav aria-label="Projects pagination" style="display:flex;justify-content:center;align-items:center;gap:0.5rem;margin-top:3rem;padding-top:2rem;border-top:1px solid #e5e5e5;">
            <?php if ($currentPage > 1): ?>
                <a href="/projects?page=<?= $currentPage - 1 ?>" style="padding:0.6rem 1.1rem;border:1px solid #111;color:#111;text-decoration:none;font-size:0.85rem;letter-spacing:0.04em;">Previous</a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="/projects?page=<?= $i ?>" style="padding:0.6rem 0.95rem;border:1px solid <?= $i === $currentPage ? '#111' : '#d4d4d8' ?>;background:<?= $i === $currentPage ? '#111' : '#fff' ?>;color:<?= $i === $currentPage ? '#fff' : '#111' ?>;text-decoration:none;font-size:0.85rem;"><?= $i ?></a>
            <?php endfor; ?>
            <?php if ($currentPage < $totalPages): ?>
                <a href="/projects?page=<?= $currentPage + 1 ?>" style="padding:0.6rem 1.1rem;border:1px solid #111;color:#111;text-decoration:none;font-size:0.85rem;letter-spacing:0.04em;">Next</a>
            <?php endif; ?>
        </nav>
        <?php endif; ?>
    </section>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
