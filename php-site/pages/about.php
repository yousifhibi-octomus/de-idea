<?php
require_once __DIR__ . '/../src/autoload.php';
require_once __DIR__ . '/../includes/overrides.php';

use Deidea\Repository\JsonFallbackReader;
use Deidea\Repository\ProjectRepository;
use Deidea\Repository\TeamRepository;

$c = get_site_content();
$deidea = JsonFallbackReader::readArray(__DIR__ . '/../data/deidea.json');
$projects = (new ProjectRepository())->findAll();
$aboutParas = is_array($deidea['about']['paragraphs'] ?? null) ? $deidea['about']['paragraphs'] : [];

$heroImg = trim((string)($c['about_hero_image'] ?? '/media-deidea/projects/kufr-manda/f527f4cb77.jpg'));
if ($heroImg === '' || !is_file(__DIR__ . '/..' . $heroImg)) {
    $heroImg = (string)($projects[0]['image'] ?? '/media-deidea/projects/943383347b.jpg');
}
$img1 = trim((string)($c['about_img_1'] ?? ($projects[1]['image'] ?? '/media-deidea/projects/3766910fd9.jpg')));
$img2 = trim((string)($c['about_img_2'] ?? ($projects[2]['image'] ?? '/media-deidea/projects/1fe5667ae4.jpg')));
$img3 = trim((string)($c['about_img_3'] ?? ($projects[3]['image'] ?? '/media-deidea/projects/a905fa9f64.jpg')));
$founderImg = trim((string)($c['about_founder_image'] ?? '/media-deidea/people/51551fd23c.jpg'));

$defaultProfile1 = trim((string)($aboutParas[2] ?? 'De-iDEA Labs Ltd | [B.E.A.D], is an emergent architectural and design practice based between London and Haifa. Established by Dr. Abed Badran in 2012, an award-winning architect, urban designer, structural designer, industrial designer, and software engineer.'));
$defaultProfile2 = 'Nowadays, in the post-geographical era, a team of architects, designers, and engineers operate collaboratively across different cities as a cloud-based practice headquartered in London and Haifa, delivering architecture, urban design, structural engineering, industrial design, and research.';
$defaultVision1 = trim((string)($aboutParas[4] ?? '"Architecture is something that you can see, you can touch, you can hear and you can smell." Architecture is also a lifeform that breathes, evolves, and transforms, because nature and design tempt one another, follow one another, and transcend one another.'));
$defaultVision2 = 'Through interdisciplinary design, parametric modeling, and digital fabrication, each of our designs is post-typological and unique—weaving tectonics and structures together to represent a form of culture and identity.';

$abed = (new TeamRepository())->findBySlug('dr-abed-e-badran');
$defaultFounderBio = trim((string)($abed['full_bio'] ?? $abed['bio'] ?? 'Dr. Abed E. Badran is the Founder and Principal Architect & Structural Designer of De-iDEA Labs | [B.E.A.D], leading the studio across London and Haifa in computational architecture, structural engineering, and digital fabrication.'));

$p1 = trim((string)($c['about_profile_p1'] ?? '')) ?: $defaultProfile1;
$p2 = trim((string)($c['about_profile_p2'] ?? '')) ?: $defaultProfile2;
$p3 = trim((string)($c['about_profile_p3'] ?? ''));
$v1 = trim((string)($c['about_vision_p1'] ?? '')) ?: $defaultVision1;
$v2 = trim((string)($c['about_vision_p2'] ?? '')) ?: $defaultVision2;
$founderBio = trim((string)($c['about_founder_bio'] ?? '')) ?: $defaultFounderBio;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About Us | <?= htmlspecialchars((string)($c['site_title'] ?? 'De-iDEA Labs | [B.E.A.D]')) ?></title>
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
        }
        .about-hero {
            position: relative;
            min-height: 52vh;
            display: flex;
            align-items: flex-end;
            overflow: hidden;
            border-bottom: 1px solid #27272A;
        }
        .about-hero-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .about-hero-scrim {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.88) 0%, rgba(0,0,0,0.35) 55%, rgba(0,0,0,0.5) 100%);
        }
        .about-hero-inner {
            position: relative;
            z-index: 2;
            width: 100%;
            padding: 3.5rem clamp(1.25rem, 4vw, 3.5rem);
        }
        .about-tag {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #A1A1AA;
            margin: 0 0 0.75rem;
        }
        .about-title {
            font-size: clamp(2.25rem, 5vw, 4.25rem);
            font-weight: 400;
            line-height: 1.06;
            letter-spacing: -0.025em;
            color: #FFFFFF;
            margin: 0;
        }
        .about-section {
            padding: clamp(3rem, 6vw, 5.5rem) clamp(1.25rem, 4vw, 3.5rem);
            border-bottom: 1px solid #27272A;
            background: #000000;
        }
        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: clamp(2rem, 5vw, 5rem);
            align-items: center;
        }
        @media (max-width: 860px) {
            .about-grid { grid-template-columns: 1fr; }
        }
        .about-heading {
            font-size: clamp(1.6rem, 3vw, 2.5rem);
            font-weight: 400;
            line-height: 1.15;
            color: #FFFFFF;
            margin: 0 0 1.5rem;
        }
        .about-copy {
            font-size: 1.02rem;
            line-height: 1.75;
            color: #A1A1AA;
            margin: 0 0 1.25rem;
        }
        .about-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 2rem;
        }
        .about-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.8rem 1.4rem;
            border: 1px solid #27272A;
            color: #FFFFFF;
            text-decoration: none;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            transition: background 0.2s, color 0.2s, border-color 0.2s;
        }
        .about-btn:hover {
            background: #FFFFFF;
            color: #000000;
            border-color: #FFFFFF;
        }
    </style>
</head>
<body>
<?php include __DIR__ . '/../includes/site-header.php'; ?>

<div class="stack flex flex-col items-start text-left page-wrapper">
<main class="page-main" id="main-content" style="width:100%;">
    <section class="about-hero">
        <img src="<?= htmlspecialchars($heroImg) ?>" alt="De-iDEA Labs Architecture" class="about-hero-bg">
        <div class="about-hero-scrim"></div>
        <div class="about-hero-inner">
            <p class="about-tag">About Us</p>
            <h1 class="about-title"><?= htmlspecialchars((string)($c['about_title'] ?? 'Creation and Excellence')) ?></h1>
        </div>
    </section>

    <section class="about-section">
        <div class="about-grid">
            <div>
                <p class="about-tag">Profile</p>
                <h2 class="about-heading"><?= htmlspecialchars((string)($c['about_profile_heading'] ?? 'De-iDEA Labs Ltd | [B.E.A.D]')) ?></h2>
                <p class="about-copy"><?= htmlspecialchars($p1) ?></p>
                <p class="about-copy"><?= htmlspecialchars($p2) ?></p>
                <?php if ($p3 !== ''): ?>
                    <p class="about-copy"><?= htmlspecialchars($p3) ?></p>
                <?php endif; ?>
                <div class="about-actions">
                    <a href="/people" class="about-btn">Meet the Team &rarr;</a>
                    <a href="/projects" class="about-btn">Explore Projects &rarr;</a>
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                <div style="aspect-ratio:4/5;overflow:hidden;background:#18181B;border:1px solid #27272A;">
                    <img src="<?= htmlspecialchars($img1) ?>" alt="De-iDEA Labs Architecture" style="width:100%;height:100%;object-fit:cover;display:block;">
                </div>
                <div style="aspect-ratio:4/5;overflow:hidden;background:#18181B;border:1px solid #27272A;">
                    <img src="<?= htmlspecialchars($img2) ?>" alt="De-iDEA Labs Design" style="width:100%;height:100%;object-fit:cover;display:block;">
                </div>
            </div>
        </div>
    </section>

    <section class="about-section">
        <div class="about-grid">
            <div style="aspect-ratio:16/10;overflow:hidden;background:#18181B;border:1px solid #27272A;">
                <img src="<?= htmlspecialchars($img3) ?>" alt="De-iDEA Labs Project" style="width:100%;height:100%;object-fit:cover;display:block;">
            </div>
            <div>
                <p class="about-tag">Vision</p>
                <h2 class="about-heading"><?= htmlspecialchars((string)($c['about_vision_heading'] ?? 'Sensation in Motion')) ?></h2>
                <p class="about-copy"><?= htmlspecialchars($v1) ?></p>
                <p class="about-copy"><?= htmlspecialchars($v2) ?></p>
            </div>
        </div>
    </section>

    <section class="about-section" style="border-bottom:none;">
        <div class="about-grid">
            <div>
                <p class="about-tag">Leadership</p>
                <h2 class="about-heading"><?= htmlspecialchars((string)($c['about_founder_name'] ?? 'Dr. Abed E. Badran')) ?></h2>
                <?php foreach (preg_split("/\r?\n\r?\n/", $founderBio) as $fbPara):
                    $fbPara = trim((string)$fbPara);
                    if ($fbPara === '') continue;
                ?>
                    <p class="about-copy"><?= htmlspecialchars($fbPara) ?></p>
                <?php endforeach; ?>
                <div class="about-actions">
                    <a href="/people/dr-abed-e-badran" class="about-btn">View Profile &rarr;</a>
                    <a href="/contact-us" class="about-btn">London &amp; Haifa Offices &rarr;</a>
                </div>
            </div>
            <div style="max-width:440px;justify-self:end;width:100%;">
                <div style="aspect-ratio:4/5;overflow:hidden;background:#18181B;border:1px solid #27272A;">
                    <img src="<?= htmlspecialchars($founderImg) ?>" alt="Dr. Abed E. Badran" style="width:100%;height:100%;object-fit:cover;object-position:50% 15%;filter:grayscale(100%) contrast(1.06);display:block;">
                </div>
            </div>
        </div>
    </section>
</main>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
