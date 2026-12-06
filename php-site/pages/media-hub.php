<?php
require_once __DIR__ . '/../src/autoload.php';
require_once __DIR__ . '/../includes/overrides.php';

use Deidea\Database\Connection;
use Deidea\Repository\JsonFallbackReader;

$c = get_site_content();

$categories = [
    ['slug' => 'all', 'name' => 'All', 'href' => '/media-hub'],
    ['slug' => 'news-events', 'name' => 'News & Events', 'href' => '/news-events'],
    ['slug' => 'conferences', 'name' => 'Conferences', 'href' => '/conferences'],
    ['slug' => 'publications', 'name' => 'Publications', 'href' => '/publications'],
    ['slug' => 'awards', 'name' => 'Awards', 'href' => '/awards'],
];

$currentCategory = strtolower(trim((string)($_GET['category'] ?? 'all')));
if ($currentCategory === 'publication') {
    $currentCategory = 'publications';
}

$headingMap = [
    'all' => 'Media Hub',
    'news-events' => 'News & Events',
    'conferences' => 'Conferences',
    'publications' => 'Publications',
    'awards' => 'Awards',
];
$pageHeading = $headingMap[$currentCategory] ?? 'Media Hub';

$items = [];
try {
    $pdo = Connection::getInstance();
    foreach ($pdo->query('SELECT * FROM posts ORDER BY sort_order ASC, id ASC')->fetchAll() as $row) {
        $catSlug = strtolower((string)($row['category_slug'] ?? 'news-events'));
        if ($catSlug === 'publication') {
            $catSlug = 'publications';
        }
        $items[] = [
            'slug' => (string)($row['slug'] ?? ''),
            'title' => (string)($row['title'] ?? ''),
            'date' => (string)($row['published_date'] ?? ''),
            'image' => (string)($row['image'] ?? ''),
            'excerpt' => (string)($row['excerpt'] ?? ''),
            'category' => (string)($row['category_name'] ?? 'News & Events'),
            'category_slug' => $catSlug,
        ];
    }
} catch (Throwable $e) {
    $mediaData = JsonFallbackReader::readArray(__DIR__ . '/../data/deidea_media.json');
    $rawItems = is_array($mediaData['items'] ?? null) ? $mediaData['items'] : $mediaData;
    foreach ($rawItems as $idx => $it) {
        $catName = (string)($it['categories'][0]['name'] ?? $it['category'] ?? 'News & Events');
        $catSlug = strtolower((string)($it['categories'][0]['slug'] ?? 'news-events'));
        if ($catSlug === 'publication') {
            $catSlug = 'publications';
        }
        $items[] = [
            'slug' => (string)($it['slug'] ?? ('item-' . $idx)),
            'title' => (string)($it['title'] ?? ''),
            'date' => (string)($it['date'] ?? $it['published_at'] ?? ''),
            'image' => (string)($it['image'] ?? ''),
            'excerpt' => (string)($it['excerpt'] ?? $it['summary'] ?? ''),
            'category' => $catName,
            'category_slug' => $catSlug,
        ];
    }
}

$fallbackImages = [
    '/media-deidea/projects/a905fa9f64.jpg',
    '/media-deidea/projects/943383347b.jpg',
    '/media-deidea/projects/44ee74dd55.jpg',
    '/media-deidea/projects/08088235ee.jpg',
];

$filtered = [];
foreach ($items as $idx => $it) {
    $title = trim((string)($it['title'] ?? ''));
    if ($title === '') {
        continue;
    }
    if ($currentCategory !== 'all' && ($it['category_slug'] ?? '') !== $currentCategory) {
        continue;
    }
    $excerpt = trim((string)preg_replace('/\s+/u', ' ', strip_tags((string)($it['excerpt'] ?? ''))));
    $img = trim((string)($it['image'] ?? ''));
    if ($img === '' || !is_file(__DIR__ . '/..' . $img)) {
        $img = $fallbackImages[$idx % count($fallbackImages)];
    }
    $it['image'] = $img;
    $it['excerpt'] = $excerpt !== '' ? $excerpt : 'Dispatch from De-iDEA Labs | [B.E.A.D] across London and Haifa.';
    $filtered[] = $it;
}

$arrowSvg = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path fill="currentColor" fill-rule="evenodd" d="M17.045 9.25h-2.329l-3.64-4.096Q11.73 4.579 12.378 4zM4.663 10.768v1.738h12.586l-6.965 6.191q.578.65 1.152 1.303l7.291-6.482c.264-.236.447-.484.54-.756.096-.279.083-.54.026-.77a1.6 1.6 0 0 0-.48-.815c-.263-.236-.614-.383-1.043-.408H4.663" clip-rule="evenodd"></path></svg>';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageHeading) ?> | <?= htmlspecialchars((string)($c['site_title'] ?? 'De-iDEA Labs | [B.E.A.D]')) ?></title>
    <link rel="icon" href="/media-deidea/logo1.png" type="image/png">
    <?php foreach (glob(__DIR__ . '/../_next/static/css/*.css') ?: [] as $cssFile): ?>
        <link rel="stylesheet" href="/_next/static/css/<?= htmlspecialchars(basename($cssFile)) ?>">
    <?php endforeach; ?>
    <style>
        html, body {
            background: #000000;
            color: #ffffff;
            margin: 0;
        }
        main.page-main {
            padding-top: 64px;
            background: #000000;
            min-height: 80vh;
        }
        .zha-media-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 0.65rem;
            padding: 1.25rem clamp(1rem, 3vw, 2.5rem);
            border-top: 1px solid #27272A;
            border-bottom: 1px solid #27272A;
            background: #000000;
        }
        .zha-media-filter-btn {
            padding: 0.5rem 1.05rem;
            border: 1px solid #27272A;
            font-size: 0.75rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            text-decoration: none;
            color: #A1A1AA;
            background: transparent;
            transition: background 0.2s, color 0.2s, border-color 0.2s;
        }
        .zha-media-filter-btn:hover {
            border-color: #71717A;
            color: #FFFFFF;
        }
        .zha-media-filter-btn.is-active {
            background: #FFFFFF;
            color: #000000;
            border-color: #FFFFFF;
        }
        .zha-media-grid-wrap {
            padding: 2rem clamp(1rem, 3vw, 2.5rem) 4rem;
        }
        .zha-media-empty {
            grid-column: 1 / -1;
            margin: 0;
            padding: 3rem 1rem;
            color: #A1A1AA;
            text-align: center;
        }
        .listing-grid-content {
            display: grid !important;
            width: 100% !important;
            grid-template-columns: repeat(1, minmax(0, 1fr)) !important;
            gap: 2.5rem 1.5rem !important;
        }
        @media (min-width: 640px) {
            .listing-grid-content { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
        }
        @media (min-width: 1024px) {
            .listing-grid-content { grid-template-columns: repeat(4, minmax(0, 1fr)) !important; }
        }
        .card-generic-wrapper {
            cursor: pointer;
        }
        .card-generic .media-holder {
            position: relative;
            aspect-ratio: 16 / 10;
            overflow: hidden;
            background: #18181B;
        }
        .card-generic .media-holder img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
    </style>
</head>
<body>
<?php include __DIR__ . '/../includes/site-header.php'; ?>

<div class="stack flex flex-col items-start text-left page-wrapper">
<main class="page-main" id="main-content">
    <section class="box module pt-0 pb-0 article-hero no-image" style="opacity: 1;">
        <div class="grid card card-article-hero">
            <div class="stack flex flex-col items-start text-left content-block content-block-articleHero card-content">
                <div class="stack flex flex-row items-start pre-content">
                    <div class="stack flex flex-row items-start info" style="opacity: 1;">
                        <p class="text font-primary text-p-sm info-tag" style="opacity: 1; transform: none;"><?= count($filtered) ?> <?= count($filtered) === 1 ? 'Article' : 'Articles' ?></p>
                        <p class="text font-primary text-p-sm info-tag" style="opacity: 1; transform: none;">De-iDEA Labs | [B.E.A.D]</p>
                    </div>
                </div>
                <p class="text font-primary text-display-sm heading-title" style="opacity: 1; transform: none;"><?= htmlspecialchars($pageHeading) ?></p>
            </div>
        </div>
    </section>

    <nav class="zha-media-filters" aria-label="Category filters">
        <?php foreach ($categories as $cat): ?>
            <a href="<?= htmlspecialchars($cat['href']) ?>"
               class="zha-media-filter-btn <?= $cat['slug'] === $currentCategory ? 'is-active' : '' ?>">
                <?= htmlspecialchars($cat['name']) ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <section class="zha-media-grid-wrap">
        <div class="box flex flex-initial shrink-0 listing-grid-content" style="opacity: 1;">
            <?php if (empty($filtered)): ?>
                <p class="zha-media-empty">No items are available in this category yet.</p>
            <?php else: ?>
            <?php foreach ($filtered as $item):
                $href = '/media-hub/news/' . urlencode($item['slug']);
                $tag = trim(($item['category'] ?? 'News & Events') . (!empty($item['date']) ? ' · ' . $item['date'] : ''));
            ?>
            <div class="box" style="display:block!important;opacity:1!important;">
                <div class="card-generic-wrapper" onclick="window.location.href='<?= htmlspecialchars($href) ?>'">
                    <div class="card card-generic">
                        <div class="box flex flex-initial shrink-0 media-holder card-media-holder">
                            <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['title']) ?>" loading="lazy">
                        </div>
                        <div class="stack flex flex-col items-start text-left content-block content-block-generic card-content">
                            <div class="stack flex flex-row items-start pre-content">
                                <div class="stack flex flex-row items-start info">
                                    <p class="text font-primary text-i-xs info-tag"><?= htmlspecialchars($tag) ?></p>
                                </div>
                            </div>
                            <h4 class="text font-primary text-h4 heading-title">
                                <span class="clamp"><?= htmlspecialchars($item['title']) ?></span>
                            </h4>
                            <p class="text font-primary text-p-sm description">
                                <span class="clamp"><?= htmlspecialchars($item['excerpt']) ?></span>
                            </p>
                            <div class="stack flex flex-row items-start button-group row">
                                <a class="button button-primary md primary-cta" href="<?= htmlspecialchars($href) ?>" aria-label="Read More" title="Read More">
                                    <div class="stack flex flex-row items-start">Read More<div class="box flex flex-initial shrink-0 arrow"><div class="box flex flex-initial shrink-0 arrow-1" style="opacity: 1; transform: none;"><?= $arrowSvg ?></div></div></div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</main>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
