<?php
require_once __DIR__ . '/../includes/overrides.php';
$c = get_site_content();
$deidea = json_decode((string)file_get_contents(__DIR__ . '/../data/deidea.json'), true);
$allProjects = is_array($deidea['projects'] ?? null) ? $deidea['projects'] : [];
$totalProjects = count($allProjects);
$perPage = 6;
$totalPages = max(1, (int)ceil($totalProjects / $perPage));
$currentPage = max(1, min($totalPages, (int)($_GET['page'] ?? 1)));
$projects = array_slice($allProjects, ($currentPage - 1) * $perPage, $perPage);
$logoUrl = trim((string)($c['logo_url'] ?? '/media-deidea/logo.svg'));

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

$heroImg = '/media-prod/zhweb-prod-media/media/0pbhfkh4/projects-video-screenshot.jpg';
if (!is_file(__DIR__ . '/..' . $heroImg)) {
    $heroImg = $projects[0]['image'] ?? '/media-deidea/projects/943383347b.jpg';
}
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
<header class="box show-nav">
    <div class="stack flex flex-row items-start header-content">
        <a href="/" class="box flex flex-initial shrink-0 header-logo" aria-label="De-iDEA Labs Home">
            <img src="<?= htmlspecialchars($logoUrl) ?>" alt="De-iDEA Labs" width="80" height="31">
        </a>
        <nav class="header-nav" aria-label="Primary navigation">
            <a href="/about-us">About Us</a>
            <a href="/people">People</a>
            <a href="/projects">Projects</a>
            <a href="/news-events">News &amp; Events</a>
            <a href="/awards">Awards</a>
            <a href="/conferences">Conferences</a>
            <a href="/publications">Publication</a>
            <a href="/contact-us">Contact Us</a>
        </nav>
        <div class="box flex flex-initial shrink-0 nav-toggle-wrapper">
            <a href="/search" class="button button-nav-search md" aria-label="Open search">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"><path fill="currentColor" d="M13.13 12.38h-.66l-.233-.225a5.4 5.4 0 0 0 1.309-3.525 5.417 5.417 0 1 0-5.417 5.416 5.4 5.4 0 0 0 3.525-1.308l.225.233v.659l4.167 4.158 1.241-1.242zm-5 0a3.745 3.745 0 0 1-3.75-3.75 3.745 3.745 0 0 1 3.75-3.75 3.745 3.745 0 0 1 3.75 3.75 3.745 3.745 0 0 1-3.75 3.75"></path></svg>
            </a>
        </div>
    </div>
</header>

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

        <div class="proj-grid">
            <?php foreach ($projects as $p):
                $title = (string)($p['title'] ?? '');
                $slug = trim((string)preg_replace('/[^a-z0-9]+/', '-', strtolower($title)), '-');
                $info = $notesMap[$title] ?? ['Architecture · Design', $title . ' — architectural and design project by De-iDEA Labs | [B.E.A.D].'];
            ?>
                <a href="/projects/<?= htmlspecialchars($slug) ?>" class="proj-card" style="text-decoration:none;">
                    <div class="proj-media">
                        <img src="<?= htmlspecialchars((string)$p['image']) ?>" alt="<?= htmlspecialchars($title) ?>" loading="lazy">
                    </div>
                    <div>
                        <p class="text font-primary proj-tag"><?= htmlspecialchars($info[0]) ?></p>
                        <h3 class="text font-primary proj-title"><?= htmlspecialchars($title) ?></h3>
                        <p class="text font-primary proj-note"><?= htmlspecialchars($info[1]) ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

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

<footer class="deidea-footer">
    <div class="deidea-footer-inner">
        <a href="/"><img src="<?= htmlspecialchars($logoUrl) ?>" alt="De-iDEA Labs" style="height:28px; width:auto;"></a>
        <nav class="deidea-footer-links">
            <a href="/">Home</a>
            <a href="/projects">Projects</a>
            <a href="/about-us">About Us</a>
            <a href="/people">People</a>
            <a href="/expertise">Expertise</a>
            <a href="/research">Research</a>
            <a href="/contact">Contact</a>
        </nav>
    </div>
    <div class="deidea-footer-copy">
        <?= htmlspecialchars((string)$c['footer_copyright']) ?>
    </div>
</footer>
</body>
</html>
