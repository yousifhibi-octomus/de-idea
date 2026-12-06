<?php
require_once __DIR__ . '/../src/autoload.php';
require_once __DIR__ . '/../includes/overrides.php';

use Deidea\Repository\ProjectRepository;
use Deidea\Repository\TeamRepository;

$c = get_site_content();

$reqPath = trim((string)(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: ''), '/');
$parts = explode('/', $reqPath);
$slug = end($parts) ?: '';

$teamRepo = new TeamRepository();
$person = $teamRepo->findBySlug($slug);

if ($person === null) {
    header('Location: /people', true, 302);
    exit;
}

$name = trim((string)($person['name'] ?? ''));
$nameParts = preg_split('/\s+/', $name);
$firstName = $nameParts[0] ?? $name;
$role = trim((string)($person['role'] ?? 'Architect / Designer'));
$creds = trim((string)($person['credentials'] ?? 'De-iDEA Labs | [B.E.A.D]'));
$bio = trim((string)($person['full_bio'] ?? $person['bio'] ?? ($name . ' is ' . $role . ' at De-iDEA Labs | [B.E.A.D], operating collaboratively across London and Haifa on architecture, urban design, structural engineering, and computational research.')));
$img = trim((string)($person['image'] ?? '/media-deidea/people/51551fd23c.jpg'));

$bioParas = array_values(array_filter(array_map('trim', preg_split("/\r?\n\r?\n/", $bio))));
$leadPara = $bioParas[0] ?? '';
$restParas = array_slice($bioParas, 1);

$projRepo = new ProjectRepository();
$projList = $projRepo->findAll();
$profileImg = (string)($projList[0]['image'] ?? '/media-deidea/about-card.jpg');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($name) ?> | People | <?= htmlspecialchars((string)($c['site_title'] ?? 'De-iDEA Labs | [B.E.A.D]')) ?></title>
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
        }
        .team-member .card-media-holder img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: 50% 15%;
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
                        <p class="text font-primary text-p-sm info-tag" style="opacity: 1; transform: none;"><?= htmlspecialchars($role) ?></p>
                        <?php if ($creds !== ''): ?>
                            <p class="text font-primary text-p-sm info-tag" style="opacity: 1; transform: none;"><?= htmlspecialchars($creds) ?></p>
                        <?php endif; ?>
                        <p class="text font-primary text-p-sm info-tag" style="opacity: 1; transform: none;">London &amp; Haifa</p>
                    </div>
                </div>
                <p class="text font-primary text-display-sm heading-title" style="opacity: 1; transform: none;"><?= htmlspecialchars($name) ?></p>
            </div>
        </div>
    </section>

    <section class="box module pt-0 pb-0 rich-text-and-one-media team-member" style="opacity: 1;">
        <div class="grid card card-rich-text-and-one-media">
            <div class="box flex flex-initial shrink-0 media-holder card-media-holder">
                <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($name) ?>">
                <p class="text font-primary text-p-sm caption"><?= htmlspecialchars($name) ?></p>
            </div>
            <div class="stack flex flex-col items-start text-left content-block content-block-richTextAndOneMedia card-content">
                <h1 class="text font-primary text-h1 heading-title">About <?= htmlspecialchars($firstName) ?></h1>
                <?php if ($leadPara !== ''): ?>
                    <div class="text font-primary text-p description"><?= htmlspecialchars($leadPara) ?></div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php if (!empty($restParas)): ?>
    <section class="box module pt-medium pb-medium rich-text" style="opacity: 1;">
        <div class="grid card card-rich-text">
            <div class="box flex flex-initial shrink-0 media-holder card-media-holder">
                <img src="<?= htmlspecialchars($profileImg) ?>" alt="<?= htmlspecialchars($name) ?>" style="width:100%; height:100%; object-fit:cover; display:block;">
            </div>
            <div class="stack flex flex-col items-start text-left content-block content-block-richText card-content">
                <h2 class="text font-primary text-h1 heading-title">Profile</h2>
                <div class="text font-primary text-p description">
                    <?php foreach ($restParas as $para): ?>
                        <p><?= htmlspecialchars($para) ?></p>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>
</main>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
