<?php
require_once __DIR__ . '/../src/autoload.php';
require_once __DIR__ . '/../includes/overrides.php';

use Deidea\Repository\ProjectRepository;
use Deidea\Support\Slug;

$c = get_site_content();
$projectRepo = new ProjectRepository();
$projects = $projectRepo->findAll();
$logoUrl = trim((string)($c['logo_url'] ?? '/media-deidea/logo1.png'));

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

$current = $projectRepo->findBySlug($slug);
if ($current === null) {
    header('Location: /projects', true, 302);
    exit;
}

$title = (string)$current['title'];
$meta = $notesMap[$title] ?? [
    trim((string)($current['typology'] ?? 'Architecture · Design')),
    trim((string)($current['city'] ?? 'London & Haifa')),
    trim((string)($current['project_date'] ?? '2015–2026')),
    trim((string)($current['description'] ?? ($title . ' — architectural and design project by De-iDEA Labs | [B.E.A.D].'))),
];
$gallery = !empty($current['gallery']) && is_array($current['gallery']) ? $current['gallery'] : [(string)$current['image']];
$heroImg = $gallery[0] ?? (string)$current['image'];
$projectNotes = $current['notes'] ?? [];
if (is_string($projectNotes)) {
    $projectNotes = [$projectNotes];
}
$notes = is_array($projectNotes)
    ? array_values(array_filter($projectNotes, static fn($note) => stripos((string)$note, 'Design Team') !== false))
    : [];
$teamText = !empty($notes) ? implode(' ', $notes) : 'Dr. Abed E. Badran, De-iDEA Labs | [B.E.A.D] Architecture & Design Team (London & Haifa).';
$otherProjects = array_values(array_filter($projects, fn($p) => (string)$p['title'] !== $title));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title) ?> | <?= htmlspecialchars($c['site_title']) ?></title>
    <link rel="icon" href="/media-deidea/logo1.png" type="image/png">
    <link rel="stylesheet" href="/css/style.css">
    <style>
        :root {
            --fg-light: #ffffff;
            --fg-muted: #A1A1AA;
            --border-light: #27272A;
            --border-medium: #3F3F46;
            --gutter: clamp(1.25rem, 4vw, 3.5rem);
        }
        html, body, main {
            background: #000000 !important;
            color: #ffffff !important;
            margin: 0;
        }
        h1, h2, h3, .text-display-lg, .text-h2 {
            color: #ffffff !important;
        }
        .hero-band.hero-thin {
            position: relative;
            width: 100%;
            height: 62vh;
            min-height: 420px;
            overflow: hidden;
            margin-top: 64px;
            background: #000000;
        }
        .hero-band.hero-thin img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .container {
            max-width: 1680px;
            margin: 0 auto;
            padding-left: var(--gutter);
            padding-right: var(--gutter);
        }
    </style>
</head>
<body class="dark-page">
<?php include __DIR__ . '/../includes/site-header.php'; ?>

<main>
    <!-- Hero Band -->
    <section class="hero-band hero-thin">
        <img src="<?= htmlspecialchars($heroImg) ?>" alt="<?= htmlspecialchars($title) ?>">
    </section>

    <!-- Intro with gradient accent -->
    <section class="intro-gradient" style="background: radial-gradient(ellipse at 26% 45%, #5b091a 0%, #2a040c 46%, #000000 84%); padding: clamp(2.5rem, 5vw, 4rem) 0 clamp(4.5rem, 8vw, 6.5rem);">
        <div class="container">
            <div class="intro-top-grid" style="display:grid;grid-template-columns:1fr;gap:2rem;align-items:center;">
                <h1 class="text-display-lg" style="font-size:clamp(2.4rem,4.6vw,4.35rem);line-height:1.06;letter-spacing:-0.025em;font-weight:400;margin:0;"><?php echo htmlspecialchars($title); ?></h1>
                <p class="text-p" style="color:var(--fg-muted);font-size:clamp(0.95rem,1.15vw,1.08rem);line-height:1.55;max-width:520px;margin:0;"><?php echo htmlspecialchars($meta[3]); ?></p>
            </div>
            <div class="intro-meta-row" style="margin-top:clamp(2.5rem,5vw,4rem);display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:1.5rem;">
                <div class="intro-meta-items" style="display:flex;flex-wrap:wrap;gap:1.5rem 3.5rem;font-size:0.98rem;color:rgba(255,255,255,0.92);">
                    <span><?php echo htmlspecialchars($meta[0]); ?></span>
                    <span><?php echo htmlspecialchars($meta[1]); ?></span>
                    <span><?php echo htmlspecialchars($meta[2]); ?></span>
                    <span>De-iDEA Labs | [B.E.A.D]</span>
                </div>
                <button type="button" class="btn-link" onclick="navigator.clipboard?.writeText(location.href);this.textContent='COPIED ✓'" style="color:var(--fg-light);border-color:rgba(255,255,255,0.5);font-size:0.78rem;letter-spacing:0.08em;text-transform:uppercase;padding-bottom:0.35rem;display:inline-flex;align-items:center;gap:0.65rem;">
                    SHARE &rarr;
                </button>
            </div>
        </div>
    </section>

    <!-- Media Carousel -->
    <section class="carousel-section section-pad container" style="padding-top:2rem;padding-bottom:4rem;position:relative;">
        <div class="carousel-viewport" style="position:relative;overflow:hidden;padding-left:var(--gutter);">
            <div class="carousel-track" id="morpheusTrack" style="display:flex;gap:1.15rem;transition:transform var(--duration-med) cubic-bezier(0.22,1,0.36,1);">
                <?php foreach ($gallery as $gImg): ?>
                    <div class="carousel-slide" style="position:relative;flex:0 0 80vw;max-width:1180px;aspect-ratio:16/9;background:#111;overflow:hidden;">
                        <img src="<?= htmlspecialchars((string)$gImg) ?>" alt="<?= htmlspecialchars($title) ?>" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;">
                        <span class="slide-credit" style="position:absolute;right:1rem;bottom:0.85rem;font-size:0.72rem;letter-spacing:0.06em;text-transform:uppercase;color:rgba(255,255,255,0.88);text-shadow:0 1px 6px rgba(0,0,0,0.8);">DE-IDEA LABS | [B.E.A.D]</span>
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="carousel-next-circle" id="nextSlideBtn" aria-label="Next slide"
                style="position:absolute;right:clamp(1.25rem,4vw,3.5rem);top:50%;transform:translateY(-50%);z-index:10;width:56px;height:56px;border-radius:50%;border:1px solid rgba(255,255,255,0.65);background:rgba(0,0,0,0.35);backdrop-filter:blur(6px);display:flex;align-items:center;justify-content:center;line-height:1;font-size:1.25rem;color:#fff;transition:background var(--duration-fast),color var(--duration-fast);">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:block;"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </button>
        </div>
        <div class="container" style="margin-top:1.5rem;">
            <div class="slide-numbers" id="slideNumbers" style="display:flex;flex-wrap:wrap;gap:1.35rem;font-size:0.82rem;letter-spacing:0.04em;">
                <?php foreach ($gallery as $idx => $_): ?>
                    <button type="button" class="slide-num-btn <?= $idx === 0 ? 'active' : '' ?>" data-slide="<?= $idx ?>"
                        style="color:<?= $idx === 0 ? '#fff' : 'rgba(255,255,255,0.38)' ?>;cursor:pointer;background:none;border:none;font:inherit;font-size:0.82rem;letter-spacing:0.04em;transition:color var(--duration-fast);"
                        onmouseover="this.style.color='#fff'" onmouseout="this.style.color=<?= $idx === 0 ? "'#fff'" : "'rgba(255,255,255,0.38)'" ?>">
                        <?= str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Editorial Text -->
    <section class="rich-text-module section-pad container" style="padding-top:clamp(3rem,6vw,5rem);">
        <div style="max-width:860px;">
            <p class="tag" style="margin-bottom:0.75rem;">Concept &amp; Strategy</p>
            <h2 class="text-h2" style="font-size:clamp(1.5rem,2.6vw,2.35rem);font-weight:400;letter-spacing:-0.02em;line-height:1.2;margin-bottom:1.25rem;">Architectural Concept and Spatial Strategy</h2>
            <p class="text-p" style="font-size:1.05rem;line-height:1.65;color:var(--fg-muted);">
                <?= htmlspecialchars($meta[3]) ?> Developed within De-iDEA Labs' interdisciplinary studio across London and Haifa, the project weaves structural clarity, environmental responsiveness, and local material craft into an adaptable spatial framework.
            </p>
        </div>
    </section>

    <section class="rich-text-module section-pad container" style="padding-top:0;">
        <div style="max-width:860px;">
            <p class="tag" style="margin-bottom:0.75rem;">Tectonics &amp; Collaboration</p>
            <h2 class="text-h2" style="font-size:clamp(1.5rem,2.6vw,2.35rem);font-weight:400;letter-spacing:-0.02em;line-height:1.2;margin-bottom:1.25rem;">Design Team &amp; Credits</h2>
            <p class="text-p" style="font-size:1.05rem;line-height:1.65;color:var(--fg-muted);"><?= htmlspecialchars($teamText) ?></p>
        </div>
    </section>

    <!-- More Projects -->
    <section class="section-pad container section-divider">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.75rem;">
            <h2 class="text-h2" style="font-size:1.5rem;font-weight:400;margin:0;">More De-iDEA Labs Projects</h2>
            <a href="/projects" class="btn-secondary" style="color:var(--fg-light);border-color:var(--border-medium);font-size:0.88rem;padding-bottom:0.2rem;">All Projects &rarr;</a>
        </div>
        <div class="related-track" style="display:flex;gap:1.25rem;overflow-x:auto;scrollbar-width:none;padding-inline:var(--gutter);">
            <?php foreach (array_slice($otherProjects, 0, 10) as $op):
                $opSlug = (string)($op['slug'] ?? Slug::make((string)$op['title']));
            ?>
                <a href="/projects/<?= htmlspecialchars($opSlug) ?>" class="related-card" style="flex:0 0 min(72vw,340px);display:flex;flex-direction:column;gap:0.7rem;text-decoration:none;color:inherit;">
                    <div class="related-img" style="aspect-ratio:4/3;overflow:hidden;background:#111;">
                        <img src="<?= htmlspecialchars((string)$op['image']) ?>" alt="<?= htmlspecialchars((string)$op['title']) ?>" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform 0.5s;" onmouseover="this.style.transform='scale(1.04)'" onmouseout="this.style.transform='scale(1)'">
                    </div>
                    <h3 class="text-p-sm related-title" style="font-size:1.1rem;font-weight:400;color:var(--fg-light);margin:0;"><?php echo htmlspecialchars((string)$op['title']); ?></h3>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<!-- Floating Bottom Pill Bar -->
<div class="pill-drawer" id="pillDrawer" aria-hidden="true"
     style="position:fixed;bottom:5.2rem;left:50%;transform:translateX(-50%);width:min(92vw,680px);background:rgba(14,14,14,0.96);backdrop-filter:blur(16px);border:1px solid rgba(255,255,255,0.16);border-radius:6px;padding:1.75rem;z-index:95;display:none;">
    <div class="pill-drawer-head" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;padding-bottom:0.65rem;border-bottom:1px solid rgba(255,255,255,0.12);">
        <span class="pill-drawer-title" id="pillDrawerTitle" style="font-size:0.8rem;text-transform:uppercase;letter-spacing:0.08em;color:rgba(255,255,255,0.65);">Key Facts</span>
        <button type="button" onclick="document.getElementById('pillDrawer').classList.remove('open')" aria-label="Close drawer"
            style="font-size:1.25rem;line-height:1;color:var(--fg-muted);cursor:pointer;background:none;border:none;">&times;</button>
    </div>
    <div class="pill-drawer-body" id="pillDrawerBody" style="font-size:0.96rem;line-height:1.6;color:rgba(255,255,255,0.88);"></div>
</div>

<div class="floating-pills" style="position:fixed;bottom:1.35rem;left:50%;transform:translateX(-50%);z-index:90;display:flex;flex-wrap:wrap;justify-content:center;gap:0.5rem 2rem;padding:0.85rem 2rem;background:rgba(18,18,18,0.86);backdrop-filter:blur(14px);border:1px solid rgba(255,255,255,0.14);border-radius:6px;">
    <button type="button" class="pill-btn" data-tab="facts" style="font-size:0.74rem;letter-spacing:0.08em;text-transform:uppercase;color:rgba(255,255,255,0.88);white-space:nowrap;background:none;border:none;cursor:pointer;font:inherit;">KEY FACTS +</button>
    <button type="button" class="pill-btn" data-tab="awards" style="font-size:0.74rem;letter-spacing:0.08em;text-transform:uppercase;color:rgba(255,255,255,0.88);white-space:nowrap;background:none;border:none;cursor:pointer;font:inherit;">AWARDS +</button>
    <button type="button" class="pill-btn" data-tab="people" style="font-size:0.74rem;letter-spacing:0.08em;text-transform:uppercase;color:rgba(255,255,255,0.88);white-space:nowrap;background:none;border:none;cursor:pointer;font:inherit;">PEOPLE +</button>
    <button type="button" class="pill-btn" data-tab="credits" style="font-size:0.74rem;letter-spacing:0.08em;text-transform:uppercase;color:rgba(255,255,255,0.88);white-space:nowrap;background:none;border:none;cursor:pointer;font:inherit;">CREDITS +</button>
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

    // Keyboard nav for carousel
    document.addEventListener('keydown', e => {
        if (e.key === 'ArrowRight') goTo(current + 1);
        if (e.key === 'ArrowLeft') goTo(current - 1);
    });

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
            if (!drawer || !drawerTitle || !drawerBody) return;
            const key = btn.dataset.tab;
            const isSame = drawer.classList.contains('open') && drawer.dataset.active === key;
            if (isSame) { drawer.classList.remove('open'); return; }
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
