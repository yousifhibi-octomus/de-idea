<?php
require_once __DIR__ . '/../includes/overrides.php';
$c = get_site_content();
$deidea = json_decode((string)file_get_contents(__DIR__ . '/../data/deidea.json'), true);
$projects = is_array($deidea['projects'] ?? null) ? $deidea['projects'] : [];
$logoUrl = trim((string)($c['logo_url'] ?? '/media-deidea/logo.svg'));

$heroImg = trim((string)($c['about_hero_image'] ?? '/media-deidea/projects/kufr-manda/f527f4cb77.jpg'));
if ($heroImg === '' || !is_file(__DIR__ . '/..' . $heroImg)) {
    $heroImg = $projects[0]['image'] ?? '/media-deidea/projects/943383347b.jpg';
}
$img1 = trim((string)($c['about_img_1'] ?? ($projects[1]['image'] ?? '/media-deidea/projects/3766910fd9.jpg')));
$img2 = trim((string)($c['about_img_2'] ?? ($projects[2]['image'] ?? '/media-deidea/projects/1fe5667ae4.jpg')));
$img3 = trim((string)($c['about_img_3'] ?? ($projects[3]['image'] ?? '/media-deidea/projects/a905fa9f64.jpg')));
$founderImg = trim((string)($c['about_founder_image'] ?? '/media-deidea/people/51551fd23c.jpg'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About Us | <?= htmlspecialchars($c['site_title']) ?></title>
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
        .container { max-width: 1680px; margin: 0 auto; padding-inline: clamp(1.25rem, 3vw, 2.5rem); width: 100%; }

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

        .about-hero {
            position: relative;
            min-height: 68vh;
            display: flex;
            align-items: flex-end;
            padding: 7rem 0 4rem;
            background: #0a0a0a;
            overflow: hidden;
        }
        .about-hero-bg { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0.48; }
        .about-hero::after {
            content: ""; position: absolute; inset: 0;
            background: linear-gradient(to top, #000000 0%, rgba(0,0,0,0.2) 60%, rgba(0,0,0,0.45) 100%);
        }
        .about-hero-inner { position: relative; z-index: 2; }
        .section-tag { font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.06em; color: rgba(255,255,255,0.6); margin-bottom: 0.85rem; }
        .display-title { font-size: clamp(2.4rem, 5vw, 4.75rem); line-height: 1.06; letter-spacing: -0.025em; font-weight: 400; max-width: 1050px; }

        .split-section { padding: clamp(3.5rem, 7vw, 6rem) 0; border-top: 1px solid rgba(255,255,255,0.1); }
        .split-grid { display: grid; grid-template-columns: 1fr; gap: 3rem; align-items: start; }
        @media (min-width: 960px) { .split-grid { grid-template-columns: 1fr 1.15fr; gap: 5rem; } }
        .split-heading { font-size: clamp(1.6rem, 2.8vw, 2.5rem); font-weight: 400; letter-spacing: -0.02em; line-height: 1.18; margin-bottom: 1.5rem; }
        .split-body { font-size: 1.04rem; line-height: 1.68; color: rgba(255,255,255,0.82); margin-bottom: 1.25rem; }
        .two-media { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .media-box { aspect-ratio: 4 / 5; overflow: hidden; background: #111; }
        .media-box img, .wide-media img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .wide-media { aspect-ratio: 16 / 10; overflow: hidden; background: #111; }

        .cta-row { display: flex; flex-wrap: wrap; gap: 1.5rem; margin-top: 1.75rem; }
        .cta-link { font-size: 0.92rem; padding-bottom: 0.25rem; border-bottom: 1px solid #ffffff; }

        .deidea-footer { background: #0a0a0a; color: #fff; padding: 3.5rem 0 2.5rem; border-top: 1px solid rgba(255,255,255,0.12); }
        .deidea-footer-inner { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1.5rem; }
        .deidea-footer-links { display: flex; flex-wrap: wrap; gap: 1.5rem; font-size: 0.88rem; }
        .deidea-footer-links a { color: rgba(255,255,255,0.8); }
        .deidea-footer-copy { margin-top: 2rem; padding-top: 1.25rem; border-top: 1px solid rgba(255,255,255,0.12); font-size: 0.85rem; color: rgba(255,255,255,0.55); }
    </style>
</head>
<body>
<header class="site-header">
    <a href="/" aria-label="De-iDEA Labs Home"><img src="<?= htmlspecialchars($logoUrl) ?>" alt="De-iDEA Labs"></a>
    <nav class="header-nav">
        <a href="/projects">Projects</a>
        <a href="/expertise">Expertise</a>
        <a href="/people">People</a>
        <a href="/about-us">About Us</a>
        <a href="/research">Research</a>
        <a href="/sustainability">Sustainability</a>
        <a href="/media-hub">Media Hub</a>
        <a href="/contact">Contact</a>
    </nav>
</header>

<main>
    <section class="about-hero">
        <img src="<?= htmlspecialchars($heroImg) ?>" alt="De-iDEA Labs Architecture" class="about-hero-bg">
        <div class="container about-hero-inner">
            <p class="section-tag">About Us</p>
            <h1 class="display-title"><?= htmlspecialchars((string)($c['about_title'] ?? 'Creation and Excellence')) ?></h1>
        </div>
    </section>

    <section class="split-section">
        <div class="container split-grid">
            <div>
                <p class="section-tag">Profile</p>
                <h2 class="split-heading"><?= htmlspecialchars((string)($c['about_profile_heading'] ?? 'De-iDEA Labs Ltd | [B.E.A.D]')) ?></h2>
                <p class="split-body"><?= htmlspecialchars((string)($c['about_profile_p1'] ?? '')) ?></p>
                <p class="split-body"><?= htmlspecialchars((string)($c['about_profile_p2'] ?? '')) ?></p>
                <p class="split-body"><?= htmlspecialchars((string)($c['about_profile_p3'] ?? '')) ?></p>
                <div class="cta-row">
                    <a href="/people" class="cta-link">Meet the Team &rarr;</a>
                    <a href="/projects" class="cta-link">Explore Projects &rarr;</a>
                </div>
            </div>
            <div class="two-media">
                <div class="media-box"><img src="<?= htmlspecialchars($img1) ?>" alt="De-iDEA Labs Architecture"></div>
                <div class="media-box"><img src="<?= htmlspecialchars($img2) ?>" alt="De-iDEA Labs Design"></div>
            </div>
        </div>
    </section>

    <section class="split-section">
        <div class="container split-grid">
            <div class="wide-media">
                <img src="<?= htmlspecialchars($img3) ?>" alt="De-iDEA Labs Project">
            </div>
            <div>
                <p class="section-tag">Vision</p>
                <h2 class="split-heading"><?= htmlspecialchars((string)($c['about_vision_heading'] ?? 'Sensation in Motion')) ?></h2>
                <p class="split-body"><?= htmlspecialchars((string)($c['about_vision_p1'] ?? '')) ?></p>
                <p class="split-body"><?= htmlspecialchars((string)($c['about_vision_p2'] ?? '')) ?></p>
            </div>
        </div>
    </section>

    <section class="split-section">
        <div class="container split-grid">
            <div>
                <p class="section-tag">Leadership</p>
                <h2 class="split-heading"><?= htmlspecialchars((string)($c['about_founder_name'] ?? 'Dr. Abed E. Badran')) ?></h2>
                <p class="split-body"><?= htmlspecialchars((string)($c['about_founder_bio'] ?? '')) ?></p>
                <div class="cta-row">
                    <a href="/people" class="cta-link">View Full Team &rarr;</a>
                    <a href="/contact" class="cta-link">London &amp; Haifa Offices &rarr;</a>
                </div>
            </div>
            <div class="media-box" style="max-width:420px;">
                <img src="<?= htmlspecialchars($founderImg) ?>" alt="Dr. Abed E. Badran" style="object-position: top center;">
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
