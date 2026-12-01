<?php
require_once __DIR__ . '/../includes/overrides.php';
$c = get_site_content();
$logoUrl = trim((string)($c['logo_url'] ?? '/media-deidea/logo.svg'));

$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$parts = array_values(array_filter(explode('/', trim($uriPath, '/'))));
$slug = (string)end($parts);

$mediaFile = __DIR__ . '/../data/deidea_media.json';
$mediaData = is_file($mediaFile) ? json_decode((string)file_get_contents($mediaFile), true) : [];
$items = is_array($mediaData['items'] ?? null) ? $mediaData['items'] : [];

$article = null;
foreach ($items as $it) {
    if (($it['slug'] ?? '') === $slug) {
        $article = $it;
        break;
    }
}

if (!$article && !empty($items)) {
    $article = $items[0];
}

$title = trim((string)($article['title'] ?? 'De-iDEA Labs Dispatch'));
$date = trim((string)($article['date'] ?? ''));
$catName = trim((string)($article['categories'][0]['name'] ?? 'News & Events'));
$content = trim((string)($article['content'] ?? $article['excerpt'] ?? ''));
$content = preg_replace('/<[^>]*>?/u', ' ', $content);
$content = trim(preg_replace('/\s+/u', ' ', $content));

if (($article['slug'] ?? '') === 'design-at-the-boundary') {
    $content = '‘Design at the Boundary 2016’ — Arab Architect 1st International Conference on Boundary and Design. The conference establishes a state-of-the-art forum examining the relationships between spatial, cultural, and environmental boundaries and contemporary architectural design within sustainable development frameworks.';
}

$img = trim((string)($article['image'] ?? ''));
if ($img === '' || !is_file(__DIR__ . '/..' . $img)) {
    $img = '/media-deidea/projects/a905fa9f64.jpg';
}
$extLink = trim((string)($article['link'] ?? ''));
$related = array_values(array_filter($items, static function ($it) use ($article) {
    return ($it['slug'] ?? '') !== ($article['slug'] ?? '');
}));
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
        .container { max-width: 1200px; padding-inline: clamp(1.25rem, 3vw, 2.5rem); width: 100%; }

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

        .article-hero { padding: 7rem 0 2.5rem; border-bottom: 1px solid rgba(255,255,255,0.12); }
        .back-link { display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.72rem; letter-spacing: 0.12em; text-transform: uppercase; color: rgba(255,255,255,0.65); margin-bottom: 1.75rem; }
        .back-link:hover { color: #ffffff; }
        .meta-row { display: flex; align-items: center; gap: 1rem; font-size: 0.72rem; letter-spacing: 0.1em; text-transform: uppercase; color: rgba(255,255,255,0.6); margin-bottom: 1.1rem; }
        .cat-tag { padding: 0.22rem 0.55rem; border: 1px solid rgba(255,255,255,0.25); color: #ffffff; }
        .article-hero h1 { font-size: clamp(2rem, 4.4vw, 3.6rem); font-weight: 400; line-height: 1.08; letter-spacing: -0.02em; max-width: 960px; }

        .article-media { padding: 2.5rem 0 0; }
        .article-media img { width: 100%; max-height: 68vh; object-fit: cover; display: block; border: 1px solid rgba(255,255,255,0.12); }

        .article-body { padding: 3rem 0 4.5rem; border-bottom: 1px solid rgba(255,255,255,0.12); }
        .article-body p { font-size: clamp(1.02rem, 1.3vw, 1.18rem); line-height: 1.8; color: rgba(255,255,255,0.86); max-width: 820px; }
        .ext-btn {
            display: inline-block; margin-top: 2rem; padding: 0.75rem 1.4rem;
            border: 1px solid rgba(255,255,255,0.3); font-size: 0.72rem; letter-spacing: 0.12em; text-transform: uppercase;
            transition: background 0.2s, color 0.2s;
        }
        .ext-btn:hover { background: #ffffff; color: #000000; border-color: #ffffff; }

        .related-section { padding: 3.5rem 0 5rem; }
        .related-kicker { font-size: 0.72rem; letter-spacing: 0.14em; text-transform: uppercase; color: rgba(255,255,255,0.6); margin-bottom: 1.75rem; }
        .related-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1.5rem; }
        @media (max-width: 900px) { .related-grid { grid-template-columns: 1fr; } }
        .related-card { border: 1px solid rgba(255,255,255,0.12); padding: 1.4rem; display: flex; flex-direction: column; gap: 0.85rem; transition: border-color 0.2s; }
        .related-card:hover { border-color: rgba(255,255,255,0.4); }
        .related-card h3 { font-size: 1.05rem; font-weight: 400; line-height: 1.3; }
        .related-card span { font-size: 0.72rem; letter-spacing: 0.1em; text-transform: uppercase; color: rgba(255,255,255,0.55); }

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

    <article>
        <header class="article-hero">
            <div class="container">
                <a class="back-link" href="/media-hub">&larr; Back to Media Hub</a>
                <div class="meta-row">
                    <span class="cat-tag"><?= htmlspecialchars($catName) ?></span>
                    <?php if ($date !== ''): ?><span><?= htmlspecialchars($date) ?></span><?php endif; ?>
                </div>
                <h1><?= htmlspecialchars($title) ?></h1>
            </div>
        </header>

        <div class="article-media">
            <div class="container">
                <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($title) ?>">
            </div>
        </div>

        <div class="article-body">
            <div class="container">
                <p><?= htmlspecialchars($content) ?></p>
                <?php if ($extLink !== ''): ?>
                    <a class="ext-btn" href="<?= htmlspecialchars($extLink) ?>" target="_blank" rel="noopener noreferrer">View Original Post on De-iDEA.net &rarr;</a>
                <?php endif; ?>
            </div>
        </div>
    </article>

    <?php if (!empty($related)): ?>
    <section class="related-section">
        <div class="container">
            <div class="related-kicker">More from De-iDEA Labs Media Hub</div>
            <div class="related-grid">
                <?php foreach (array_slice($related, 0, 3) as $rel): ?>
                    <a class="related-card" href="/media-hub/news/<?= htmlspecialchars((string)$rel['slug']) ?>">
                        <span><?= htmlspecialchars((string)($rel['date'] ?? '')) ?></span>
                        <h3><?= htmlspecialchars((string)($rel['title'] ?? '')) ?></h3>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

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
</body>
</html>
