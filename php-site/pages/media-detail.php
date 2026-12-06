<?php
require_once __DIR__ . '/../includes/overrides.php';
$c = get_site_content();
$logoUrl = trim((string)($c['logo_url'] ?? '/media-deidea/logo1.png'));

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
    $content = 'Design at the Boundary 2016 — Arab Architect 1st International Conference on Boundary and Design. The conference establishes a state-of-the-art forum examining the relationships between spatial, cultural, and environmental boundaries and contemporary architectural design within sustainable development frameworks.';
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
    <link rel="icon" href="/media-deidea/logo1.png" type="image/png">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="dark-page">
<?php include __DIR__ . '/../includes/site-header.php'; ?>

<article>
    <header class="article-hero section-pad container" style="border-bottom:1px solid var(--border-light);padding-top:calc(var(--header-height) + 2rem);">
        <a class="btn-link" href="/news-events" style="margin-bottom:1.75rem;color:var(--fg-muted);border-color:var(--border-medium);">&larr; Back to Media Hub</a>
        <div class="meta-row" style="display:flex;align-items:center;gap:1rem;font-size:0.72rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--fg-muted);margin-bottom:1.1rem;">
            <span class="cat-tag" style="padding:0.22rem 0.55rem;border:1px solid var(--border-light);color:var(--fg-light);font-size:0.68rem;"><?= htmlspecialchars($catName) ?></span>
            <?php if ($date !== ''): ?><span><?= htmlspecialchars($date) ?></span><?php endif; ?>
        </div>
        <h1 class="text-h1" style="font-size:clamp(2rem,4.4vw,3.6rem);font-weight:400;line-height:1.08;letter-spacing:-0.02em;max-width:960px;"><?= htmlspecialchars($title) ?></h1>
    </header>

    <div class="article-media section-pad container">
        <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($title) ?>" style="width:100%;max-height:68vh;object-fit:cover;display:block;border:1px solid var(--border-light);">
    </div>

    <div class="article-body section-pad container" style="border-bottom:1px solid var(--border-light);">
        <p class="text-p" style="font-size:clamp(1.02rem,1.3vw,1.18rem);line-height:1.8;color:var(--fg-muted);max-width:820px;"><?= htmlspecialchars($content) ?></p>
        <?php if ($extLink !== ''): ?>
            <a class="btn-primary" href="<?= htmlspecialchars($extLink) ?>" target="_blank" rel="noopener noreferrer" style="display:inline-block;margin-top:2rem;">View Original Post on De-iDEA.net &rarr;</a>
        <?php endif; ?>
    </div>
</article>

<?php if (!empty($related)): ?>
<section class="related-section section-pad container">
    <p class="tag" style="margin-bottom:1.75rem;">More from De-iDEA Labs Media Hub</p>
    <div class="grid-3col" style="gap:1.5rem;">
        <?php foreach (array_slice($related, 0, 3) as $rel): ?>
            <a class="media-card" href="/media-hub/news/<?= htmlspecialchars((string)$rel['slug']) ?>" style="text-decoration:none;color:inherit;">
                <div class="card-media" style="aspect-ratio:16/10;background:#111;">
                    <img src="<?= htmlspecialchars((string)$rel['image'] ?? '/media-deidea/projects/943383347b.jpg') ?>" alt="" style="width:100%;height:100%;object-fit:cover;display:block;">
                </div>
                <div class="card-content">
                    <div class="meta-row" style="display:flex;align-items:center;gap:1rem;font-size:0.72rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--fg-muted);margin-bottom:0.5rem;">
                        <span class="cat-tag" style="padding:0.2rem 0.5rem;border:1px solid var(--border-light);color:var(--fg-light);font-size:0.68rem;"><?= htmlspecialchars((string)($rel['categories'][0]['name'] ?? 'News')) ?></span>
                        <?php if (!empty($rel['date'])): ?><span><?= htmlspecialchars((string)$rel['date']) ?></span><?php endif; ?>
                    </div>
                    <h3 class="text-p-sm" style="font-size:1.05rem;font-weight:400;line-height:1.3;color:var(--fg-light);margin:0;"><?= htmlspecialchars((string)$rel['title']) ?></h3>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
