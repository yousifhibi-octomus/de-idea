<?php
require_once __DIR__ . '/../includes/overrides.php';
require_once __DIR__ . '/../config/database.php';
$c = get_site_content();
$projects = [];
try {
    $pdo = get_db();
    $projects = $pdo->query('SELECT * FROM projects ORDER BY sort_order ASC, id ASC')->fetchAll();
    foreach ($projects as &$pr) {
        $pr['gallery'] = json_decode((string)($pr['gallery_json'] ?? '[]'), true) ?: [];
    }
    unset($pr);
} catch (Throwable $e) {
    $deidea = json_decode((string)file_get_contents(__DIR__ . '/../data/deidea.json'), true);
    $projects = is_array($deidea['projects'] ?? null) ? $deidea['projects'] : [];
}
$logoUrl = trim((string)($c['logo_url'] ?? '/media-deidea/logo.svg'));

function deidea_slug(string $title): string
{
    $s = strtolower(trim($title));
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim((string)$s, '-');
}

$notesMap = [
    'Kufr-Manda Intermediate School' => ['Education · Architecture', 'Kufr-Manda', '2015', 'Contemporary intermediate school designed by De-iDEA Labs integrating daylight-filled learning courtyards, cantilevered volumes, and adaptive spatial tectonics.'],
    "Mazr'Aa Intermediate School" => ['Education · Architecture', "Mazra'a", '2016', "Educational campus in Mazra'a balancing civic presence, climate-responsive shading, and collaborative student spaces."],
    'The Centre for Pedagogy' => ['Education · Cultural', 'Tamra', '2015', 'The Centre for Pedagogical Development in Tamra — a flexible hub for teacher training, workshops, and educational innovation.'],
    "Mazra'a Village Hall" => ['Civic · Governance', "Mazra'a", '2015', "Civic gathering hall and municipal centre for Mazra'a, weaving local stone materiality with contemporary structural geometry."],
    'Smart City.systems Residential' => ['Residential · Urban Design', 'London / Haifa', '2018', 'Smart City.systems residential prototype exploring modular living, environmental performance, and computational urbanism.'],
    'Urban Design/ Master Planning' => ['Masterplans · Urban Design', 'Regional', '2017', 'Large-scale masterplanning and urban regeneration strategies connecting public realm, mobility, and ecological corridors.'],
    'Culture' => ['Culture · Civic', 'Haifa / Ibillin', '2016', 'Cultural centres, theatres, and exhibition spaces designed by De-iDEA Labs across Haifa, Ibillin, and the region.'],
    'Education' => ['Education · Research', 'Regional', '2016', 'Schools and pedagogical centres engineered for collaborative learning, spatial clarity, and long-term adaptability.'],
    'Fair' => ['Exhibitions · Pavilions', 'Galilee', '2016', 'Expo and fairground masterplans, including the Expo of Galilee, combining expressive structural canopies with fluid circulation.'],
    'Retail/ Restaurants' => ['Retail · Interior Architecture', 'Regional', '2017', 'Bespoke commercial, retail, and hospitality interiors such as BeautyMoon MiniMall crafted through parametric fabrication.'],
];

$reqPath = trim((string)(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: ''), '/');
$parts = explode('/', $reqPath);
$slug = end($parts) ?: '';

$current = null;
foreach ($projects as $p) {
    if ((string)($p['slug'] ?? '') === $slug || deidea_slug((string)$p['title']) === $slug) {
        $current = $p;
        break;
    }
}
if ($current === null) {
    header('Location: /projects', true, 302);
    exit;
}

$title = (string)$current['title'];
$meta = $notesMap[$title] ?? [
    trim((string)($current['typology'] ?? 'Architecture · Design')),
    trim((string)($current['city'] ?? 'London & Haifa')),
    trim((string)($current['project_date'] ?? '2015 - 2026')),
    trim((string)($current['description'] ?? ($title . ' — architectural and design project by De-iDEA Labs | [B.E.A.D].'))),
];
$gallery = !empty($current['gallery']) && is_array($current['gallery']) ? $current['gallery'] : [(string)$current['image']];
$heroImg = $gallery[0] ?? (string)$current['image'];
$notes = array_values(array_unique(array_filter($current['notes'] ?? [], fn($n) => stripos((string)$n, 'Design Team') !== false)));
$teamText = !empty($notes) ? implode(' ', $notes) : 'Dr. Abed E. Badran, De-iDEA Labs | [B.E.A.D] Architecture & Design Team (London & Haifa).';
$otherProjects = array_values(array_filter($projects, fn($p) => (string)$p['title'] !== $title));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title) ?> | <?= htmlspecialchars($c['site_title']) ?></title>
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
        button { font: inherit; color: inherit; background: none; border: none; cursor: pointer; }
        .container { max-width: 1680px; padding-inline: clamp(1.25rem, 3vw, 2.5rem); width: 100%; }

        /* Top Header matching ZHA */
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

        /* Top Cropped Banner + Crimson-to-Black Gradient Block */
        .hero-band { width: 100%; height: clamp(220px, 34vh, 360px); overflow: hidden; background: #0a0a0a; }
        .hero-band img { width: 100%; height: 100%; object-fit: cover; display: block; }

        .intro-gradient {
            background: radial-gradient(ellipse at 26% 45%, #5b091a 0%, #2a040c 46%, #000000 84%);
            padding: clamp(2.5rem, 5vw, 4rem) 0 clamp(4.5rem, 8vw, 6.5rem);
        }
        .intro-top-grid {
            display: grid; grid-template-columns: 1fr; gap: 2rem; align-items: center;
        }
        @media (min-width: 960px) {
            .intro-top-grid { grid-template-columns: 1.25fr 0.85fr; gap: 4rem; }
        }
        .hero-display-title {
            font-size: clamp(2.4rem, 4.6vw, 4.35rem);
            line-height: 1.06;
            letter-spacing: -0.025em;
            font-weight: 400;
        }
        .hero-summary {
            font-size: clamp(0.95rem, 1.15vw, 1.08rem);
            line-height: 1.55;
            color: rgba(255, 255, 255, 0.9);
            max-width: 520px;
        }
        .intro-meta-row {
            margin-top: clamp(2.5rem, 5vw, 4rem);
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 1.5rem;
        }
        .intro-meta-items {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem 3.5rem;
            font-size: 0.98rem;
            color: rgba(255, 255, 255, 0.92);
        }
        .share-btn {
            font-size: 0.78rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding-bottom: 0.35rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.5);
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
        }

        /* Peek Media Carousel with Numbered Pagination */
        .carousel-section { padding: 2rem 0 4rem; position: relative; }
        .carousel-viewport {
            position: relative;
            overflow: hidden;
            padding-left: clamp(1.25rem, 3vw, 2.5rem);
        }
        .carousel-track {
            display: flex;
            gap: 1.15rem;
            transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .carousel-slide {
            position: relative;
            flex: 0 0 80vw;
            max-width: 1180px;
            aspect-ratio: 16 / 9;
            background: #111;
            overflow: hidden;
        }
        .carousel-slide img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .slide-credit {
            position: absolute; right: 1rem; bottom: 0.85rem;
            font-size: 0.72rem; letter-spacing: 0.06em; text-transform: uppercase;
            color: rgba(255, 255, 255, 0.88);
            text-shadow: 0 1px 6px rgba(0, 0, 0, 0.8);
        }
        .carousel-next-circle {
            position: absolute;
            right: clamp(1.25rem, 4vw, 3.5rem);
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            width: 56px;
            height: 56px;
            padding: 0;
            margin: 0;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.65);
            background: rgba(0, 0, 0, 0.35);
            backdrop-filter: blur(6px);
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
            font-size: 1.25rem;
            transition: background 0.2s, color 0.2s;
        }
        .carousel-next-circle:hover { background: #ffffff; color: #000000; }

        .slide-numbers {
            margin-top: 1.5rem;
            display: flex;
            flex-wrap: wrap;
            gap: 1.35rem;
            font-size: 0.82rem;
            letter-spacing: 0.04em;
        }
        .slide-num-btn { color: rgba(255, 255, 255, 0.38); transition: color 0.2s; }
        .slide-num-btn.active, .slide-num-btn:hover { color: #ffffff; }

        /* Editorial Text Sections under Carousel */
        .rich-text-module { padding: clamp(3rem, 6vw, 5rem) 0; }
        .rich-text-wrap { max-width: 860px; margin-left: auto; margin-right: clamp(0rem, 8vw, 10rem); }
        .section-tag { font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.06em; color: rgba(255,255,255,0.55); margin-bottom: 0.75rem; }
        .rich-heading { font-size: clamp(1.5rem, 2.6vw, 2.35rem); font-weight: 400; letter-spacing: -0.02em; line-height: 1.2; margin-bottom: 1.25rem; }
        .rich-body { font-size: 1.05rem; line-height: 1.65; color: rgba(255,255,255,0.84); }

        /* Related Projects */
        .related-module { padding: 3.5rem 0 6.5rem; border-top: 1px solid rgba(255,255,255,0.12); }
        .related-track { display: flex; gap: 1.25rem; overflow-x: auto; scrollbar-width: none; padding-inline: clamp(1.25rem, 3vw, 2.5rem); margin-top: 1.75rem; }
        .related-track::-webkit-scrollbar { display: none; }
        .related-card { flex: 0 0 min(72vw, 340px); display: flex; flex-direction: column; gap: 0.7rem; }
        .related-img { aspect-ratio: 4 / 3; overflow: hidden; background: #111; }
        .related-img img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.5s; }
        .related-card:hover .related-img img { transform: scale(1.04); }
        .related-title { font-size: 1.1rem; font-weight: 400; }

        /* Floating Bottom Pill Bar (KEY FACTS + / AWARDS + / PEOPLE + / CREDITS +) */
        .floating-pills {
            position: fixed;
            bottom: 1.35rem;
            left: 50%;
            transform: translateX(-50%);
            z-index: 90;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.5rem 2rem;
            padding: 0.85rem 2rem;
            background: rgba(18, 18, 18, 0.86);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 6px;
        }
        .pill-btn {
            font-size: 0.74rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.88);
            white-space: nowrap;
        }
        .pill-btn:hover { color: #ffffff; }

        /* Pill Drawer Modal */
        .pill-drawer {
            position: fixed;
            bottom: 5.2rem;
            left: 50%;
            transform: translateX(-50%);
            width: min(92vw, 680px);
            background: rgba(14, 14, 14, 0.96);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 6px;
            padding: 1.75rem;
            z-index: 95;
            display: none;
        }
        .pill-drawer.open { display: block; }
        .pill-drawer-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; padding-bottom: 0.65rem; border-bottom: 1px solid rgba(255,255,255,0.12); }
        .pill-drawer-title { font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.08em; color: rgba(255,255,255,0.65); }
        .pill-drawer-body { font-size: 0.96rem; line-height: 1.6; color: rgba(255,255,255,0.88); }

        /* Footer */
        .deidea-footer { background: #0a0a0a; color: #fff; padding: 3.5rem 0 6rem; border-top: 1px solid rgba(255,255,255,0.12); }
        .deidea-footer-inner { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1.5rem; }
        .deidea-footer-links { display: flex; flex-wrap: wrap; gap: 1.5rem; font-size: 0.88rem; }
        .deidea-footer-links a { color: rgba(255,255,255,0.8); }
        .deidea-footer-copy { margin-top: 2rem; padding-top: 1.25rem; border-top: 1px solid rgba(255,255,255,0.12); font-size: 0.85rem; color: rgba(255,255,255,0.55); }
    </style>
</head>
<body>
<?php include __DIR__ . '/../includes/site-header.php'; ?>

<main>
    <!-- Top Cropped Hero Image -->
    <section class="hero-band">
        <img src="<?= htmlspecialchars($heroImg) ?>" alt="<?= htmlspecialchars($title) ?>">
    </section>

    <!-- Crimson-to-Black Gradient Intro Block -->
    <section class="intro-gradient">
        <div class="container">
            <div class="intro-top-grid">
                <h1 class="hero-display-title"><?= htmlspecialchars($title) ?></h1>
                <p class="hero-summary"><?= htmlspecialchars($meta[3]) ?></p>
            </div>
            <div class="intro-meta-row">
                <div class="intro-meta-items">
                    <span><?= htmlspecialchars($meta[1]) ?></span>
                    <span><?= htmlspecialchars($meta[2]) ?></span>
                    <span>De-iDEA Labs | [B.E.A.D]</span>
                </div>
                <button type="button" class="share-btn" onclick="navigator.clipboard?.writeText(location.href);this.textContent='COPIED ✓'">
                    SHARE &rarr;
                </button>
            </div>
        </div>
    </section>

    <!-- Peek Media Carousel + Numbered Index -->
    <section class="carousel-section">
        <div class="carousel-viewport">
            <div class="carousel-track" id="morpheusTrack">
                <?php foreach ($gallery as $gImg): ?>
                    <div class="carousel-slide">
                        <img src="<?= htmlspecialchars((string)$gImg) ?>" alt="<?= htmlspecialchars($title) ?>" loading="lazy">
                        <span class="slide-credit">DE-IDEA LABS | [B.E.A.D]</span>
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="carousel-next-circle" id="nextSlideBtn" aria-label="Next slide"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:block;"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></button>
        </div>

        <div class="container">
            <div class="slide-numbers" id="slideNumbers">
                <?php foreach ($gallery as $idx => $_): ?>
                    <button type="button" class="slide-num-btn <?= $idx === 0 ? 'active' : '' ?>" data-slide="<?= $idx ?>">
                        <?= str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Editorial Text Sections Under Carousel -->
    <section class="rich-text-module">
        <div class="container">
            <div class="rich-text-wrap">
                <p class="section-tag">Concept &amp; Strategy</p>
                <h2 class="rich-heading">Architectural Concept and Spatial Strategy</h2>
                <p class="rich-body">
                    <?= htmlspecialchars($meta[3]) ?> Developed within De-iDEA Labs' interdisciplinary studio across London and Haifa, the project weaves structural clarity, environmental responsiveness, and local material craft into an adaptable spatial framework.
                </p>
            </div>
        </div>
    </section>

    <section class="rich-text-module" style="padding-top:0;">
        <div class="container">
            <div class="rich-text-wrap">
                <p class="section-tag">Tectonics &amp; Collaboration</p>
                <h2 class="rich-heading">Design Team &amp; Credits</h2>
                <p class="rich-body"><?= htmlspecialchars($teamText) ?></p>
            </div>
        </div>
    </section>

    <!-- Other Projects -->
    <section class="related-module">
        <div class="container" style="display:flex; justify-content:space-between; align-items:center;">
            <h2 style="font-size:1.5rem; font-weight:400;">More De-iDEA Labs Projects</h2>
            <a href="/projects" style="border-bottom:1px solid #fff; padding-bottom:2px; font-size:0.88rem;">All Projects &rarr;</a>
        </div>
        <div class="related-track">
            <?php foreach (array_slice($otherProjects, 0, 10) as $op):
                $opSlug = (string)($op['slug'] ?? deidea_slug((string)$op['title']));
            ?>
                <a href="/projects/<?= htmlspecialchars($opSlug) ?>" class="related-card">
                    <div class="related-img"><img src="<?= htmlspecialchars((string)$op['image']) ?>" alt="<?= htmlspecialchars((string)$op['title']) ?>" loading="lazy"></div>
                    <h3 class="related-title"><?= htmlspecialchars((string)$op['title']) ?></h3>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<!-- Floating Bottom Pill Bar -->
<div class="pill-drawer" id="pillDrawer" aria-hidden="true">
    <div class="pill-drawer-head">
        <span class="pill-drawer-title" id="pillDrawerTitle">Key Facts</span>
        <button type="button" onclick="document.getElementById('pillDrawer').classList.remove('open')" style="font-size:1.25rem; line-height:1;">&times;</button>
    </div>
    <div class="pill-drawer-body" id="pillDrawerBody"></div>
</div>

<div class="floating-pills">
    <button type="button" class="pill-btn" data-tab="facts">KEY FACTS +</button>
    <button type="button" class="pill-btn" data-tab="awards">AWARDS +</button>
    <button type="button" class="pill-btn" data-tab="people">PEOPLE +</button>
    <button type="button" class="pill-btn" data-tab="credits">CREDITS +</button>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<script>
(() => {
    const track = document.getElementById('morpheusTrack');
    const btns = Array.from(document.querySelectorAll('.slide-num-btn'));
    const nextBtn = document.getElementById('nextSlideBtn');
    const total = btns.length;
    let current = 0;

    function goTo(idx) {
        if (!track || total === 0) return;
        current = (idx + total) % total;
        const slide = track.children[current];
        if (slide) {
            track.style.transform = `translateX(-${slide.offsetLeft}px)`;
        }
        btns.forEach((b, i) => b.classList.toggle('active', i === current));
    }

    btns.forEach(b => b.addEventListener('click', () => goTo(Number(b.dataset.slide || 0))));
    nextBtn?.addEventListener('click', () => goTo(current + 1));

    const drawer = document.getElementById('pillDrawer');
    const drawerTitle = document.getElementById('pillDrawerTitle');
    const drawerBody = document.getElementById('pillDrawerBody');
    const contentMap = {
        facts: <?= json_encode("Discipline: {$meta[0]} · Location: {$meta[1]} · Year: {$meta[2]} · Practice: De-iDEA Labs Ltd | [B.E.A.D]") ?>,
        awards: <?= json_encode("De-iDEA Labs Ltd | [B.E.A.D] — recognised internationally for architectural, urban, structural, and computational design excellence.") ?>,
        people: <?= json_encode($teamText) ?>,
        credits: <?= json_encode("Architecture & Design: De-iDEA Labs Ltd | [B.E.A.D] · Principal: Dr. Abed E. Badran · Offices: London & Haifa") ?>
    };

    document.querySelectorAll('.pill-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const key = btn.dataset.tab;
            if (!drawer || !drawerTitle || !drawerBody) return;
            const isSame = drawer.classList.contains('open') && drawer.dataset.active === key;
            if (isSame) {
                drawer.classList.remove('open');
                return;
            }
            drawer.dataset.active = key;
            drawerTitle.textContent = btn.textContent.replace('+', '').trim();
            drawerBody.textContent = contentMap[key] || '';
            drawer.classList.add('open');
        });
    });
})();
</script>
</body>
</html>
