<?php
require_once __DIR__ . '/../includes/overrides.php';
$c = get_site_content();
$team = json_decode((string)file_get_contents(__DIR__ . '/../data/deidea_team.json'), true);
if (!is_array($team)) {
    $team = [];
}
$logoUrl = trim((string)($c['logo_url'] ?? '/media-deidea/logo.svg'));
$heroImg = '/media-prod/zhweb-prod-media/media/phmjyvqp/people-header-screenshot.jpg';
if (!is_file(__DIR__ . '/..' . $heroImg)) {
    $heroImg = '/media-deidea/projects/943383347b.jpg';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>People | <?= htmlspecialchars($c['site_title']) ?></title>
    <link rel="icon" href="/media-deidea/logo.svg" type="image/svg+xml">
    <link rel="icon" href="/favicon-32x32.png" type="image/png">
    <link rel="icon" href="/favicon-16x16.png" type="image/png">
    <link rel="stylesheet" href="/typekit/fbk4ivn.css">
    <link rel="stylesheet" href="/typekit/xak8gpm.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body { background: #09090B; color: #ffffff; margin: 0; font-family: 'neue-haas-grotesk-display', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
        main.page-main { display: block; position: relative; width: 100%; background: #09090B; }
        header.show-nav { position: fixed; top: 0; left: 0; right: 0; z-index: 50; padding: 1.25rem 2.5rem; background: rgba(10, 10, 10, 0.72); backdrop-filter: blur(8px); }
        header.show-nav .header-content { max-width: 1920px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; }
        header.show-nav .header-logo { display: flex; align-items: center; text-decoration: none; }
        header.show-nav .header-logo img { height: 34px; width: auto; max-width: none; object-fit: contain; }
        header.show-nav .button-nav-search { color: #ffffff; display: inline-flex; align-items: center; justify-content: center; padding: 0.4rem; }
        .people-hero {
            position: relative;
            min-height: 58vh;
            display: flex;
            align-items: flex-end;
            padding: 7rem 2.5rem 3.5rem;
            background: #0a0a0a;
            color: #ffffff;
            overflow: hidden;
        }
        .people-hero-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.48;
        }
        .people-hero-inner {
            position: relative;
            z-index: 2;
            max-width: 1920px;
            width: 100%;
            margin: 0 auto;
        }
        .people-section {
            max-width: 1920px;
            margin: 0 auto;
            padding: 4rem 2.5rem 5rem;
        }
        .people-intro {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: flex-end;
            gap: 1.5rem;
            margin-bottom: 3rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }
        .people-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2.5rem 1.5rem;
        }
        .person-card {
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
        }
        .person-photo-wrap {
            aspect-ratio: 4 / 5;
            overflow: hidden;
            background: #f0f0ee;
        }
        .person-photo-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
            transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .person-card:hover .person-photo-wrap img {
            transform: scale(1.03);
        }
        .person-name {
            font-size: 1.25rem;
            line-height: 1.25;
            letter-spacing: -0.02em;
            color: #111;
        }
        .person-role {
            font-size: 0.9rem;
            color: #666;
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
        <div class="box flex flex-initial shrink-0 nav-toggle-wrapper">
            <a href="/search" class="button button-nav-search md" aria-label="Open search">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"><path fill="currentColor" d="M13.13 12.38h-.66l-.233-.225a5.4 5.4 0 0 0 1.309-3.525 5.417 5.417 0 1 0-5.417 5.416 5.4 5.4 0 0 0 3.525-1.308l.225.233v.659l4.167 4.158 1.241-1.242zm-5 0a3.745 3.745 0 0 1-3.75-3.75 3.745 3.745 0 0 1 3.75-3.75 3.745 3.745 0 0 1 3.75 3.75 3.745 3.745 0 0 1-3.75 3.75"></path></svg>
            </a>
        </div>
    </div>
</header>

<main class="page-main" id="main-content">
    <section class="people-hero">
        <img src="<?= htmlspecialchars($heroImg) ?>" alt="De-iDEA Labs Team" class="people-hero-bg">
        <div class="people-hero-inner">
            <p class="text font-primary text-p-sm" style="opacity:0.75; margin-bottom:0.75rem;">People</p>
            <h1 class="text font-primary text-display-lg">De-iDEA Labs Team</h1>
        </div>
    </section>

    <section class="people-section">
        <div class="people-intro">
            <div>
                <h2 class="text font-primary text-h1">London &amp; Haifa Cloud-Based Practice</h2>
                <p class="text font-primary text-p" style="margin-top:0.75rem; max-width:680px; color:#444;">
                    Established by Dr. Abed E. Badran in 2012, our interdisciplinary team of architects, urban designers, structural engineers, industrial designers, and software engineers collaborates globally.
                </p>
            </div>
            <span class="text font-primary text-p-sm" style="color:#666;"><?= count($team) ?> Team Members</span>
        </div>

        <div class="people-grid">
            <?php foreach ($team as $member): ?>
                <article class="person-card">
                    <div class="person-photo-wrap">
                        <img src="<?= htmlspecialchars((string)$member['image']) ?>" alt="<?= htmlspecialchars((string)$member['name']) ?>" loading="lazy">
                    </div>
                    <div>
                        <h3 class="text font-primary person-name"><?= htmlspecialchars((string)$member['name']) ?></h3>
                        <p class="text font-primary person-role"><?= htmlspecialchars((string)$member['role']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<footer class="deidea-footer">
    <div class="deidea-footer-inner">
        <a href="/"><img src="<?= htmlspecialchars($logoUrl) ?>" alt="De-iDEA Labs" style="height:28px; width:auto; filter:brightness(0) invert(1);"></a>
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
