<?php
require_once __DIR__ . '/../includes/overrides.php';
$c = get_site_content();
$logoUrl = trim((string)($c['logo_url'] ?? '/media-deidea/logo.svg'));

$mediaFile = __DIR__ . '/../data/deidea_media.json';
$mediaData = is_file($mediaFile) ? json_decode((string)file_get_contents($mediaFile), true) : [];
$rawItems = is_array($mediaData['items'] ?? null) ? $mediaData['items'] : [];

$deideaFile = __DIR__ . '/../data/deidea.json';
$deideaData = is_file($deideaFile) ? json_decode((string)file_get_contents($deideaFile), true) : [];
$projects = is_array($deideaData['projects'] ?? null) ? $deideaData['projects'] : [];

$fallbackImages = [
    '/media-deidea/projects/a905fa9f64.jpg',
    '/media-deidea/projects/943383347b.jpg',
    '/media-deidea/projects/44ee74dd55.jpg',
    '/media-deidea/projects/08088235ee.jpg',
];
foreach ($fallbackImages as $idx => $img) {
    if (!is_file(__DIR__ . '/..' . $img)) {
        $fallbackImages[$idx] = '/media-deidea/news/IMG_4901.jpg';
    }
}

$heroImg = $fallbackImages[0];
if (!is_file(__DIR__ . '/..' . $heroImg) && !empty($projects[0]['image'])) {
    $heroImg = (string)$projects[0]['image'];
}

$items = [];
foreach ($rawItems as $idx => $it) {
    $title = trim((string)($it['title'] ?? ''));
    $excerpt = preg_replace('/<[^>]*>?/u', ' ', (string)($it['excerpt'] ?? ''));
    $excerpt = trim(preg_replace('/\s+/u', ' ', str_replace(['[…]', '[...]'], '...', $excerpt)));
    $content = preg_replace('/<[^>]*>?/u', ' ', (string)($it['content'] ?? $excerpt));
    $content = trim(preg_replace('/\s+/u', ' ', $content));

    if ($it['slug'] === 'design-at-the-boundary') {
        $excerpt = '‘Design at the Boundary 2016’ — 1st International Conference on Boundary and Design, examining relationships between forms of boundary, architecture, and sustainable development.';
        $content = '‘Design at the Boundary 2016’ — Arab Architect 1st International Conference on Boundary and Design. The conference establishes a state-of-the-art forum examining the relationships between spatial, cultural, and environmental boundaries and contemporary architectural design within sustainable development frameworks.';
    }

    $catName = 'News & Events';
    $catSlug = 'news-events';
    if (!empty($it['categories'][0]['name'])) {
        $catName = (string)$it['categories'][0]['name'];
        $catSlug = (string)($it['categories'][0]['slug'] ?? 'news-events');
    }

    $img = trim((string)($it['image'] ?? ''));
    if ($img === '' || !is_file(__DIR__ . '/..' . $img)) {
        $img = $fallbackImages[$idx % count($fallbackImages)];
    }

    $items[] = [
        'slug' => (string)($it['slug'] ?? ('item-' . $idx)),
        'date' => (string)($it['date'] ?? ''),
        'category' => $catName,
        'category_slug' => $catSlug,
        'title' => $title,
        'excerpt' => $excerpt,
        'content' => $content,
        'image' => $img,
        'link' => (string)($it['link'] ?? ''),
        'project_url' => '',
    ];
}

// Add curated De-iDEA Labs research, publication, and competition highlights
$extraItems = [
    [
        'slug' => 'kufr-manda-intermediate-school-dossier',
        'date' => '2024-06-15',
        'category' => 'Publication',
        'category_slug' => 'publication',
        'title' => 'Kufr-Manda Intermediate School: Spatial & Environmental Dossier',
        'excerpt' => 'Architectural documentation and spatial study of the Kufr-Manda Intermediate School, exploring courtyard daylighting, climatic responsiveness, and civic learning environments.',
        'content' => 'Architectural documentation and spatial study of the Kufr-Manda Intermediate School by De-iDEA Labs. The project investigates porous educational thresholds, shaded courtyard microclimates, and tactile local materiality tailored to contemporary civic pedagogy.',
        'image' => '/media-deidea/projects/kufr-manda-intermediate-school/01.jpg',
        'link' => '/projects/kufr-manda-intermediate-school',
        'project_url' => '/projects/kufr-manda-intermediate-school',
    ],
    [
        'slug' => 'evolvectonic-morphogenetic-research',
        'date' => '2023-11-10',
        'category' => 'Publication',
        'category_slug' => 'publication',
        'title' => 'Evolvectonic: Morphogenetic Architectural Design Research',
        'excerpt' => 'Research by Dr. Abed E. Badran investigating evolutionary design computation, bio-inspired structural logic, and tectonic adaptation in complex architectural systems.',
        'content' => 'Led by Dr. Abed E. Badran (B.Sc. & M.Sc. Technion; PhD University of East London), Evolvectonic advances morphogenetic architectural design methodologies—bridging computational geometry, environmental performance, and material fabrication across London and Haifa.',
        'image' => $fallbackImages[1],
        'link' => '/about-us',
        'project_url' => '/about-us',
    ],
    [
        'slug' => 'jericho-gate-invited-recognition',
        'date' => '2015-05-12',
        'category' => 'Awards',
        'category_slug' => 'awards',
        'title' => 'Invited International Competition Selection: Jericho Gate',
        'excerpt' => 'De-iDEA Labs selected by Padico to participate in the invited Jericho Gate architectural competition, proposing a civic and landscape connector across divided geographies.',
        'content' => 'De-iDEA Labs was formally invited by Padico to compete in the Jericho Gate international architectural competition. The proposal frames architecture as an ecological and civic bridge across fragmented landscapes.',
        'image' => '/media-deidea/news/IMG_2571.jpg',
        'link' => 'https://www.deidea.net/de-idea-labs-team-invited-to-take-part-in-jericho-gate-competition/',
        'project_url' => '/projects',
    ],
];

foreach ($extraItems as $ex) {
    if (!is_file(__DIR__ . '/..' . $ex['image'])) {
        $ex['image'] = $fallbackImages[0];
    }
    $items[] = $ex;
}

usort($items, static function ($a, $b) {
    return strcmp($b['date'], $a['date']);
});

$lead = $items[0] ?? null;
$gridItems = array_slice($items, 1);

$categories = [
    ['slug' => 'all', 'name' => 'All'],
    ['slug' => 'news-events', 'name' => 'News & Events'],
    ['slug' => 'conferences', 'name' => 'Conferences'],
    ['slug' => 'publication', 'name' => 'Publication'],
    ['slug' => 'awards', 'name' => 'Awards'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Media Hub | <?= htmlspecialchars($c['site_title']) ?></title>
    <link rel="icon" href="/favicon-32x32.png" type="image/png">
    <link rel="icon" href="/favicon-16x16.png" type="image/png">
    <link rel="stylesheet" href="/typekit/fbk4ivn.css">
    <link rel="stylesheet" href="/typekit/xak8gpm.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html, body {
            background: #000000;
            color: #ffffff;
            font-family: "neue-haas-unica", "Helvetica Neue", Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }
        a { color: inherit; text-decoration: none; }
        button { font-family: inherit; color: inherit; background: none; border: none; cursor: pointer; }
        .container { max-width: 1680px; padding-inline: clamp(1.25rem, 3vw, 2.5rem); width: 100%; }

        .site-header {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100; height: 68px;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 clamp(1.25rem, 3vw, 2.5rem);
            background: rgba(0, 0, 0, 0.35); backdrop-filter: blur(10px);
            color: #ffffff; transition: background 0.25s, color 0.25s;
        }
        .site-header:hover { background: #ffffff; color: #111111; }
        .site-header img { height: 32px; width: auto; display: block; transition: filter 0.25s; }
        .site-header:hover img { filter: invert(100%); }
        .header-nav { display: flex; flex-wrap: wrap; gap: 1.4rem; font-size: 0.72rem; letter-spacing: 0.08em; text-transform: uppercase; }
        @media (max-width: 820px) { .header-nav { display: none; } }

        .media-hero {
            position: relative;
            min-height: 44vh;
            display: flex;
            align-items: flex-end;
            padding: 7.5rem 0 3.25rem;
            background: #080808;
            overflow: hidden;
            border-bottom: 1px solid rgba(255,255,255,0.12);
        }
        .media-hero-bg { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0.34; }
        .media-hero-scrim {
            position: absolute; inset: 0;
            background: linear-gradient(180deg, rgba(0,0,0,0.45) 0%, rgba(0,0,0,0.88) 78%, #000000 100%);
        }
        .media-hero-content { position: relative; z-index: 2; max-width: 900px; }
        .kicker { font-size: 0.72rem; letter-spacing: 0.14em; text-transform: uppercase; color: rgba(255,255,255,0.65); margin-bottom: 0.9rem; }
        .media-hero h1 { font-size: clamp(2.4rem, 5vw, 4.4rem); font-weight: 400; line-height: 1.04; letter-spacing: -0.02em; margin-bottom: 1.1rem; }
        .media-hero p { font-size: clamp(1rem, 1.35vw, 1.15rem); line-height: 1.65; color: rgba(255,255,255,0.8); max-width: 660px; }

        .filter-bar {
            border-bottom: 1px solid rgba(255,255,255,0.12);
            padding: 1.25rem 0;
            position: sticky; top: 68px; z-index: 50;
            background: rgba(0,0,0,0.88); backdrop-filter: blur(12px);
        }
        .filter-list { display: flex; flex-wrap: wrap; gap: 0.65rem; align-items: center; }
        .filter-btn {
            padding: 0.5rem 1.05rem;
            border: 1px solid rgba(255,255,255,0.22);
            font-size: 0.72rem; letter-spacing: 0.1em; text-transform: uppercase;
            color: rgba(255,255,255,0.75);
            transition: background 0.2s, color 0.2s, border-color 0.2s;
        }
        .filter-btn:hover, .filter-btn.is-active {
            background: #ffffff; color: #000000; border-color: #ffffff;
        }

        .lead-section { padding: 3.5rem 0 2.5rem; }
        .lead-card {
            display: grid; grid-template-columns: 1.25fr 1fr; gap: 2.5rem;
            border: 1px solid rgba(255,255,255,0.12);
            background: rgba(255,255,255,0.02);
            overflow: hidden;
            transition: border-color 0.25s;
        }
        .lead-card:hover { border-color: rgba(255,255,255,0.35); }
        @media (max-width: 960px) { .lead-card { grid-template-columns: 1fr; gap: 0; } }
        .lead-media { position: relative; min-height: 360px; background: #111; overflow: hidden; }
        .lead-media img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.5s ease; }
        .lead-card:hover .lead-media img { transform: scale(1.03); }
        .lead-body { padding: clamp(1.75rem, 3vw, 2.75rem); display: flex; flex-direction: column; justify-content: space-between; gap: 1.5rem; }
        .meta-row { display: flex; align-items: center; gap: 1rem; font-size: 0.72rem; letter-spacing: 0.1em; text-transform: uppercase; color: rgba(255,255,255,0.6); }
        .cat-tag { padding: 0.22rem 0.55rem; border: 1px solid rgba(255,255,255,0.25); color: #ffffff; }
        .lead-body h2 { font-size: clamp(1.65rem, 2.6vw, 2.35rem); font-weight: 400; line-height: 1.15; letter-spacing: -0.015em; }
        .lead-body p { font-size: 0.98rem; line-height: 1.7; color: rgba(255,255,255,0.78); }

        .grid-section { padding: 1.5rem 0 5.5rem; }
        .media-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1.75rem;
        }
        @media (max-width: 1100px) { .media-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 680px) { .media-grid { grid-template-columns: 1fr; } }

        .media-card {
            display: flex; flex-direction: column;
            border: 1px solid rgba(255,255,255,0.12);
            background: rgba(255,255,255,0.02);
            transition: border-color 0.25s, transform 0.25s;
        }
        .media-card:hover { border-color: rgba(255,255,255,0.38); transform: translateY(-2px); }
        .media-card.is-hidden { display: none; }
        .card-thumb { aspect-ratio: 16 / 10; background: #111; overflow: hidden; }
        .card-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.5s ease; }
        .media-card:hover .card-thumb img { transform: scale(1.04); }
        .card-body { padding: 1.5rem; display: flex; flex-direction: column; gap: 0.9rem; flex: 1; }
        .card-body h3 { font-size: 1.2rem; font-weight: 400; line-height: 1.28; }
        .card-body p { font-size: 0.9rem; line-height: 1.65; color: rgba(255,255,255,0.72); flex: 1; }
        .card-actions { display: flex; align-items: center; justify-content: space-between; padding-top: 0.75rem; border-top: 1px solid rgba(255,255,255,0.08); }
        .read-btn {
            font-size: 0.72rem; letter-spacing: 0.12em; text-transform: uppercase;
            color: #ffffff; display: inline-flex; align-items: center; gap: 0.45rem;
        }
        .read-btn:hover { opacity: 0.75; }

        .empty-state {
            display: none;
            padding: 3rem; border: 1px solid rgba(255,255,255,0.12);
            text-align: center; color: rgba(255,255,255,0.65); font-size: 0.95rem;
        }

        .modal-backdrop {
            position: fixed; inset: 0; z-index: 200;
            background: rgba(0,0,0,0.82); backdrop-filter: blur(8px);
            display: none; align-items: center; justify-content: center; padding: 1.5rem;
        }
        .modal-backdrop.is-open { display: flex; }
        .modal-panel {
            background: #0a0a0a; border: 1px solid rgba(255,255,255,0.2);
            max-width: 780px; width: 100%; max-height: 88vh; overflow-y: auto;
        }
        .modal-media { aspect-ratio: 16 / 9; background: #111; overflow: hidden; }
        .modal-media img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .modal-body { padding: 2rem; display: flex; flex-direction: column; gap: 1.15rem; }
        .modal-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; }
        .modal-close {
            font-size: 0.72rem; letter-spacing: 0.12em; text-transform: uppercase;
            padding: 0.45rem 0.85rem; border: 1px solid rgba(255,255,255,0.25);
        }
        .modal-close:hover { background: #ffffff; color: #000000; }
        .modal-body h2 { font-size: clamp(1.5rem, 2.4vw, 2.1rem); font-weight: 400; line-height: 1.18; }
        .modal-body p { font-size: 0.98rem; line-height: 1.75; color: rgba(255,255,255,0.82); }
        .modal-ext {
            display: inline-block; align-self: flex-start;
            padding: 0.65rem 1.25rem; background: #ffffff; color: #000000;
            font-size: 0.72rem; letter-spacing: 0.12em; text-transform: uppercase;
        }

        .site-footer { border-top: 1px solid rgba(255,255,255,0.12); padding: 2.5rem 0; font-size: 0.8rem; color: rgba(255,255,255,0.6); }
        .footer-inner { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1rem; }
        .footer-links { display: flex; flex-wrap: wrap; gap: 1.5rem; text-transform: uppercase; letter-spacing: 0.08em; font-size: 0.72rem; }
    </style>
</head>
<body>
    <header class="site-header">
        <a href="/" aria-label="<?= htmlspecialchars($c['site_title']) ?>">
            <img src="<?= htmlspecialchars($logoUrl) ?>" alt="<?= htmlspecialchars($c['site_title']) ?>">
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
    </header>

    <section class="media-hero">
        <img class="media-hero-bg" src="<?= htmlspecialchars($heroImg) ?>" alt="De-iDEA Labs Media Hub">
        <div class="media-hero-scrim"></div>
        <div class="container media-hero-content">
            <?php
                $catTitles = [
                    'news-events' => 'News & Events',
                    'awards' => 'Awards',
                    'conferences' => 'Conferences',
                    'publications' => 'Publication',
                    'publication' => 'Publication',
                ];
                $activeCatKey = (string)($_GET['category'] ?? 'all');
                $pageHeading = $catTitles[$activeCatKey] ?? 'News, Conferences & Publications';
            ?>
            <h1><?= htmlspecialchars($pageHeading) ?></h1>
            <p>Studio announcements, international conference proceedings, invited competitions, and architectural research dispatches from De-iDEA Labs | [B.E.A.D].</p>
        </div>
    </section>

    <?php if ($lead): ?>
    <section class="lead-section" id="lead-section" data-category="<?= htmlspecialchars($lead['category_slug']) ?>">
        <div class="container">
            <article class="lead-card">
                <div class="lead-media">
                    <img src="<?= htmlspecialchars($lead['image']) ?>" alt="<?= htmlspecialchars($lead['title']) ?>">
                </div>
                <div class="lead-body">
                    <div>
                        <div class="meta-row" style="margin-bottom:1.1rem;">
                            <span class="cat-tag"><?= htmlspecialchars($lead['category']) ?></span>
                            <span><?= htmlspecialchars($lead['date']) ?></span>
                        </div>
                        <h2 style="margin-bottom:1rem;"><?= htmlspecialchars($lead['title']) ?></h2>
                        <p><?= htmlspecialchars($lead['excerpt']) ?></p>
                    </div>
                    <div class="card-actions" style="border-top:1px solid rgba(255,255,255,0.12); padding-top:1rem;">
                        <button
                            type="button"
                            class="read-btn open-dispatch"
                            data-title="<?= htmlspecialchars($lead['title']) ?>"
                            data-date="<?= htmlspecialchars($lead['date']) ?>"
                            data-cat="<?= htmlspecialchars($lead['category']) ?>"
                            data-img="<?= htmlspecialchars($lead['image']) ?>"
                            data-content="<?= htmlspecialchars($lead['content']) ?>"
                            data-link="<?= htmlspecialchars($lead['link']) ?>"
                        >Read Full Dispatch &rarr;</button>
                    </div>
                </div>
            </article>
        </div>
    </section>
    <?php endif; ?>

    <section class="grid-section">
        <div class="container">
            <div class="media-grid" id="media-grid">
                <?php foreach ($gridItems as $item): ?>
                    <article class="media-card" data-category="<?= htmlspecialchars($item['category_slug']) ?>">
                        <div class="card-thumb">
                            <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['title']) ?>">
                        </div>
                        <div class="card-body">
                            <div class="meta-row">
                                <span class="cat-tag"><?= htmlspecialchars($item['category']) ?></span>
                                <span><?= htmlspecialchars($item['date']) ?></span>
                            </div>
                            <h3><?= htmlspecialchars($item['title']) ?></h3>
                            <p><?= htmlspecialchars($item['excerpt']) ?></p>
                            <div class="card-actions">
                                <button
                                    type="button"
                                    class="read-btn open-dispatch"
                                    data-title="<?= htmlspecialchars($item['title']) ?>"
                                    data-date="<?= htmlspecialchars($item['date']) ?>"
                                    data-cat="<?= htmlspecialchars($item['category']) ?>"
                                    data-img="<?= htmlspecialchars($item['image']) ?>"
                                    data-content="<?= htmlspecialchars($item['content']) ?>"
                                    data-link="<?= htmlspecialchars($item['link']) ?>"
                                >Read More &rarr;</button>
                                <?php if (!empty($item['project_url'])): ?>
                                    <a class="read-btn" href="<?= htmlspecialchars($item['project_url']) ?>">View &rarr;</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <div class="empty-state" id="empty-state">No dispatches found in this category.</div>
        </div>
    </section>

    <div class="modal-backdrop" id="dispatch-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <div class="modal-panel">
            <div class="modal-media"><img id="modal-img" src="" alt=""></div>
            <div class="modal-body">
                <div class="modal-head">
                    <div class="meta-row">
                        <span class="cat-tag" id="modal-cat"></span>
                        <span id="modal-date"></span>
                    </div>
                    <button type="button" class="modal-close" id="modal-close">Close &times;</button>
                </div>
                <h2 id="modal-title"></h2>
                <p id="modal-content"></p>
                <a id="modal-link" class="modal-ext" href="#" target="_blank" rel="noopener noreferrer" style="display:none;">Source Link &rarr;</a>
            </div>
        </div>
    </div>

    <footer class="site-footer">
        <div class="container footer-inner">
            <span><?= htmlspecialchars($c['footer_copyright'] ?? '© De-iDEA Labs | [B.E.A.D]') ?></span>
            <div class="footer-links">
                <a href="/projects">Projects</a>
                <a href="/people">People</a>
                <a href="/about-us">About Us</a>
                <a href="/media-hub">Media Hub</a>
                <a href="/contact">Contact</a>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            const buttons = document.querySelectorAll('.filter-btn');
            const cards = document.querySelectorAll('.media-card');
            const lead = document.getElementById('lead-section');
            const emptyState = document.getElementById('empty-state');

            buttons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const filter = btn.getAttribute('data-filter');
                    buttons.forEach(function (b) { b.classList.remove('is-active'); });
                    btn.classList.add('is-active');

                    let visibleCount = 0;
                    if (lead) {
                        const leadCat = lead.getAttribute('data-category');
                        const showLead = (filter === 'all' || leadCat === filter);
                        lead.style.display = showLead ? '' : 'none';
                        if (showLead) visibleCount++;
                    }

                    cards.forEach(function (card) {
                        const cat = card.getAttribute('data-category');
                        const match = (filter === 'all' || cat === filter);
                        card.classList.toggle('is-hidden', !match);
                        if (match) visibleCount++;
                    });

                    if (emptyState) {
                        emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
                    }
                });
            });

            const initialCategory = <?= json_encode(($_GET['category'] ?? 'all') === 'publications' ? 'publication' : (string)($_GET['category'] ?? 'all')) ?>;
            if (initialCategory && initialCategory !== 'all') {
                let visibleCount = 0;
                if (lead) {
                    const showLead = lead.getAttribute('data-category') === initialCategory;
                    lead.style.display = showLead ? '' : 'none';
                    if (showLead) visibleCount++;
                }
                cards.forEach(function (card) {
                    const match = card.getAttribute('data-category') === initialCategory;
                    card.classList.toggle('is-hidden', !match);
                    if (match) visibleCount++;
                });
                if (emptyState) {
                    emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
                }
            }

            const modal = document.getElementById('dispatch-modal');
            const modalImg = document.getElementById('modal-img');
            const modalCat = document.getElementById('modal-cat');
            const modalDate = document.getElementById('modal-date');
            const modalTitle = document.getElementById('modal-title');
            const modalContent = document.getElementById('modal-content');
            const modalLink = document.getElementById('modal-link');
            const modalClose = document.getElementById('modal-close');

            document.querySelectorAll('.open-dispatch').forEach(function (trigger) {
                trigger.addEventListener('click', function () {
                    modalImg.src = trigger.getAttribute('data-img') || '';
                    modalImg.alt = trigger.getAttribute('data-title') || '';
                    modalCat.textContent = trigger.getAttribute('data-cat') || '';
                    modalDate.textContent = trigger.getAttribute('data-date') || '';
                    modalTitle.textContent = trigger.getAttribute('data-title') || '';
                    modalContent.textContent = trigger.getAttribute('data-content') || '';
                    const link = trigger.getAttribute('data-link') || '';
                    if (link) {
                        modalLink.href = link;
                        modalLink.style.display = 'inline-block';
                        if (link.startsWith('/')) {
                            modalLink.removeAttribute('target');
                            modalLink.textContent = 'Open Page \u2192';
                        } else {
                            modalLink.setAttribute('target', '_blank');
                            modalLink.textContent = 'Original Post \u2192';
                        }
                    } else {
                        modalLink.style.display = 'none';
                    }
                    modal.classList.add('is-open');
                });
            });

            modalClose.addEventListener('click', function () {
                modal.classList.remove('is-open');
            });
            modal.addEventListener('click', function (e) {
                if (e.target === modal) modal.classList.remove('is-open');
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') modal.classList.remove('is-open');
            });
        })();
    </script>
</body>
</html>
