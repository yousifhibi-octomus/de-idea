<?php
require_once __DIR__ . '/../src/autoload.php';
require_once __DIR__ . '/../includes/overrides.php';

use Deidea\Repository\ProjectRepository;

$c = get_site_content();
$projects = (new ProjectRepository())->findAll();

$counts = [];
$catImages = [];
foreach ($projects as $p) {
    $exp = trim((string)($p['expertise'] ?? ''));
    if ($exp === '') {
        continue;
    }
    $counts[$exp] = ($counts[$exp] ?? 0) + 1;
    if (!isset($catImages[$exp]) && !empty($p['image'])) {
        $catImages[$exp] = (string)$p['image'];
    }
}

$categories = array_keys($counts);
sort($categories);
if (empty($categories)) {
    $categories = ['Architecture', 'Urban Design', 'Structural Design', 'Interior', 'Parametric Design', 'Product Design', 'Landscape', 'Conservation', 'Research'];
}

$fallbackImg = (string)($projects[0]['image'] ?? '/media-deidea/projects/943383347b.jpg');
$arrowSvg = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path fill="currentColor" fill-rule="evenodd" d="M17.045 9.25h-2.329l-3.64-4.096Q11.73 4.579 12.378 4zM4.663 10.768v1.738h12.586l-6.965 6.191q.578.65 1.152 1.303l7.291-6.482c.264-.236.447-.484.54-.756.096-.279.083-.54.026-.77a1.6 1.6 0 0 0-.48-.815c-.263-.236-.614-.383-1.043-.408H4.663" clip-rule="evenodd"></path></svg>';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Disciplines | <?= htmlspecialchars((string)($c['site_title'] ?? 'De-iDEA Labs | [B.E.A.D]')) ?></title>
    <link rel="icon" href="/media-deidea/logo1.png" type="image/png">
    <?php foreach (glob(__DIR__ . '/../_next/static/css/*.css') ?: [] as $cssFile): ?>
        <link rel="stylesheet" href="/_next/static/css/<?= htmlspecialchars(basename($cssFile)) ?>">
    <?php endforeach; ?>
    <style>
        html, body {
            background: #000000 !important;
            color: #ffffff !important;
            margin: 0;
        }
        main.page-main {
            padding-top: 64px;
            background: #000000;
            width: 100%;
        }
        .zha-disc-grid-wrap {
            padding: 2rem clamp(1rem, 3vw, 2.5rem) 4rem;
            border-top: 1px solid #27272A;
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
        .card-generic-wrapper { cursor: pointer; }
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
                        <p class="text font-primary text-p-sm info-tag" style="opacity: 1; transform: none;"><?= count($categories) ?> Disciplines</p>
                        <p class="text font-primary text-p-sm info-tag" style="opacity: 1; transform: none;">Architecture, Urban Design &amp; Research</p>
                    </div>
                </div>
                <p class="text font-primary text-display-sm heading-title" style="opacity: 1; transform: none;">Our Expertise</p>
            </div>
        </div>
    </section>

    <section class="zha-disc-grid-wrap">
        <div class="box flex flex-initial shrink-0 listing-grid-content" style="opacity: 1;">
            <?php foreach ($categories as $cat):
                $href = '/projects?expertise=' . urlencode($cat);
                $img = $catImages[$cat] ?? $fallbackImg;
                $cnt = (int)($counts[$cat] ?? 0);
            ?>
            <div class="box" style="display:block!important;opacity:1!important;">
                <div class="card-generic-wrapper" onclick="window.location.href='<?= htmlspecialchars($href) ?>'">
                    <div class="card card-generic">
                        <div class="box flex flex-initial shrink-0 media-holder card-media-holder">
                            <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($cat) ?>" loading="lazy">
                        </div>
                        <div class="stack flex flex-col items-start text-left content-block content-block-generic card-content">
                            <div class="stack flex flex-row items-start pre-content">
                                <div class="stack flex flex-row items-start info">
                                    <p class="text font-primary text-i-xs info-tag"><?= $cnt ?> <?= $cnt === 1 ? 'Project' : 'Projects' ?></p>
                                </div>
                            </div>
                            <h4 class="text font-primary text-h4 heading-title">
                                <span class="clamp"><?= htmlspecialchars($cat) ?></span>
                            </h4>
                            <div class="stack flex flex-row items-start button-group row">
                                <a class="button button-primary md primary-cta" href="<?= htmlspecialchars($href) ?>" aria-label="View More" title="View More">
                                    <div class="stack flex flex-row items-start">View More<div class="box flex flex-initial shrink-0 arrow"><div class="box flex flex-initial shrink-0 arrow-1" style="opacity: 1; transform: none;"><?= $arrowSvg ?></div></div></div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
