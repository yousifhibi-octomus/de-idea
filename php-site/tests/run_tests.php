<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use Deidea\Database\Connection;
use Deidea\Repository\MediaRepository;
use Deidea\Repository\ProjectRepository;
use Deidea\Repository\SiteContentRepository;
use Deidea\Repository\TeamRepository;
use Deidea\Support\Slug;

$failures = 0;

function assertTrue(bool $cond, string $label): void
{
    global $failures;
    if ($cond) {
        echo "PASS: {$label}\n";
        return;
    }
    $failures++;
    echo "FAIL: {$label}\n";
}

assertTrue(Slug::make('Dr. Abed E. Badran') === 'dr-abed-e-badran', 'Slug::make normalizes names');
assertTrue(Slug::make('  Kufr-Manda Intermediate School! ') === 'kufr-manda-intermediate-school', 'Slug::make normalizes titles');

$originalRequestUri = $_SERVER['REQUEST_URI'] ?? null;
$_SERVER['REQUEST_URI'] = '/';
require_once __DIR__ . '/../includes/overrides.php';
$homepageSource = (string)file_get_contents(__DIR__ . '/../includes/exact_page.html');
$homepage = apply_site_overrides($homepageSource);
if ($originalRequestUri === null) {
    unset($_SERVER['REQUEST_URI']);
} else {
    $_SERVER['REQUEST_URI'] = $originalRequestUri;
}
assertTrue(strpos($homepage, 'projects-carousel-section') !== false, 'Homepage renders the projects carousel');
assertTrue(strpos($homepage, 'Selected projects from De-iDEA Labs') !== false, 'Homepage projects carousel has a De-iDEA heading');
assertTrue(strpos($homepage, 'projects-carousel-card') !== false, 'Homepage projects carousel renders project cards');
assertTrue(strpos($homepage, '<section class="projects-carousel-section"') === false && strpos($homepage, 'insertAdjacentHTML("beforebegin"') !== false, 'Homepage adds the carousel after React hydration');
assertTrue(strpos($homepage, '<section class="news-carousel-section"') === false, 'Homepage no longer renders the news carousel');
assertTrue(strpos($homepage, '@media (max-width: 700px)') !== false, 'Homepage projects carousel includes responsive styling');
assertTrue(
    strpos($homepage, '--projects-carousel-height: 100vh;') !== false
    && strpos($homepage, 'padding: 0 9.6vw;') !== false
    && strpos($homepage, 'flex: 0 0 80.8vw;') !== false,
    'Homepage project carousel matches the wide reference proportions'
);
assertTrue(
    strpos($homepage, '--projects-carousel-padding: clamp(12px, 2.5vw, 40px);') !== false
    && strpos($homepage, 'padding: var(--projects-carousel-padding);') !== false
    && strpos($homepage, 'height: calc(var(--projects-carousel-height) - var(--projects-carousel-padding) - var(--projects-carousel-padding));') !== false,
    'Homepage project carousel adds responsive padding without exceeding the viewport height'
);
assertTrue(
    strpos($homepage, 'projects-carousel-control prev') !== false
    && strpos($homepage, 'projects-carousel-control next') !== false
    && strpos($homepage, 'width: 88px;') !== false,
    'Homepage project carousel has large edge navigation controls'
);
assertTrue(
    strpos($homepage, '.projects-carousel-card:hover .projects-carousel-card-content') !== false
    && strpos($homepage, '.projects-carousel-card:hover .projects-carousel-info') !== false
    && strpos($homepage, 'background: #fff;') !== false
    && strpos($homepage, 'projects-carousel-link') !== false,
    'Homepage project cards reveal a white details panel on hover'
);
assertTrue(
    strpos($homepage, 'header .header-logo .deidea-logo-text') !== false
    && strpos($homepage, 'header.show-nav .header-logo img,header .header-logo img{height:22px!important;') !== false
    && strpos($homepage, 'white-space:normal!important;') !== false
    && strpos($homepage, 'width:60px!important;') !== false,
    'Homepage header uses a compact stacked De-iDEA Labs logo'
);
assertTrue(
    strpos($homepage, '.nav-button.md.nav-item.main-nav') !== false
    && strpos($homepage, 'padding:0.5rem 0.75rem!important;margin:0.15rem 0.25rem!important;') !== false,
    'Homepage navigation links have additional padding and margin'
);
assertTrue(
    strpos($homepage, '@media(min-width:768px){header.show-nav .nav.meganav{align-items:center!important;}}') !== false,
    'Desktop navigation links are vertically centered in the header'
);
assertTrue(
    strpos($homepage, 'footer .footer-social-links') !== false
    && strpos($homepage, 'https://www.deidea.net/') !== false
    && strpos($homepage, 'https://www.facebook.com/DeideaLabs') !== false
    && strpos($homepage, 'https://www.archilovers.com/teams/573492/de-idea-labs-b-e-a-d.html#projects') !== false
    && strpos($homepage, 'https://www.linkedin.com/in/166358685') !== false
    && strpos($homepage, 'https://www.youtube.com/channel/UCey58hvt2N3rpmR0jDnnQvA') !== false,
    'Homepage footer includes all existing De-iDEA social links'
);
assertTrue(
    strpos($homepage, 'video.poster = poster;') !== false
    && strpos($homepage, 'bannerImage.src = "/media-deidea/banner-poster.jpg";') !== false,
    'Homepage WATCH NOW banner uses the supplied poster image'
);
assertTrue(
    strpos($homepage, 'img[src*="1_striatus_video_full-version00_04_03_07still003.jpg"]') !== false
    && strpos($homepage, 'sustainability-top-view.jpg') !== false,
    'Homepage Sustainability image uses the supplied top-view image'
);
$personDetailSource = (string)file_get_contents(__DIR__ . '/../pages/person-detail.php');
assertTrue(
    strpos($personDetailSource, '.team-member .card-media-holder img') !== false
    && strpos($personDetailSource, 'filter: grayscale(100%) contrast(1.06);') === false,
    'Person detail profile photo remains in color'
);
$peopleSource = (string)file_get_contents(__DIR__ . '/../pages/people.php');
$peopleStyles = (string)file_get_contents(__DIR__ . '/../css/style.css');
assertTrue(
    strpos($peopleSource, 'filter:grayscale(100%) contrast(1.06);') === false
    && strpos($peopleStyles, '.zha-person-photo-inner img') !== false
    && strpos($peopleStyles, '.zha-person-card:hover .zha-person-photo-inner img') !== false
    && strpos($peopleStyles, '.zha-person-card:focus-visible .zha-person-photo-inner img') !== false,
    'People card photos switch from grayscale to color on hover and keyboard focus'
);
$adminSource = (string)file_get_contents(__DIR__ . '/../admin.php');
assertTrue(
    substr_count($adminSource, '<select id="project_category_') === 2
    && substr_count($adminSource, '<select id="media_category_') === 2
    && strpos($adminSource, '$projectCategories') !== false
    && strpos($adminSource, '$mediaCategories') !== false,
    'Project and media category fields use dropdowns from existing categories'
);
assertTrue(strpos($homepage, 'projects-carousel-count') !== false && strpos($homepage, 'aria-live') !== false, 'Homepage slide count appears within project cards');

try {
    $pdo = Connection::getInstance();
    assertTrue($pdo instanceof PDO, 'Connection::getInstance returns PDO');
} catch (Throwable $e) {
    echo "SKIP: MySQL unavailable (" . $e->getMessage() . ")\n";
}

Connection::release();

// Exercise JSON-fallback path offline using an empty SQLite PDO (throws on missing tables -> triggers fallback)
$sqliteFallbackPdo = new PDO('sqlite::memory:');
$sqliteFallbackPdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$offlineProjects = (new ProjectRepository($sqliteFallbackPdo))->findAll();
assertTrue(count($offlineProjects) > 0, 'ProjectRepository falls back to JSON (' . count($offlineProjects) . ')');

$originalProjectRequestUri = $_SERVER['REQUEST_URI'] ?? null;
$_SERVER['REQUEST_URI'] = '/projects/mazraa-library';
$projectDetailHtml = '';
$projectDetailError = null;
ob_start();
try {
    require __DIR__ . '/../pages/project-detail.php';
    $projectDetailHtml = (string)ob_get_contents();
} catch (Throwable $e) {
    $projectDetailError = $e;
} finally {
    ob_end_clean();
    if ($originalProjectRequestUri === null) {
        unset($_SERVER['REQUEST_URI']);
    } else {
        $_SERVER['REQUEST_URI'] = $originalProjectRequestUri;
    }
}
assertTrue(
    $projectDetailError === null && strpos($projectDetailHtml, 'MazrAa library') !== false,
    'Mazraa library project detail renders from the project data'
);

$originalCategoryRequest = $_GET['category'] ?? null;
$originalMediaRequestUri = $_SERVER['REQUEST_URI'] ?? null;
$_GET['category'] = 'awards';
$_SERVER['REQUEST_URI'] = '/awards';
$awardsPageHtml = '';
$awardsPageError = null;
ob_start();
try {
    require __DIR__ . '/../pages/media-hub.php';
    $awardsPageHtml = (string)ob_get_contents();
} catch (Throwable $e) {
    $awardsPageError = $e;
} finally {
    ob_end_clean();
    if ($originalCategoryRequest === null) {
        unset($_GET['category']);
    } else {
        $_GET['category'] = $originalCategoryRequest;
    }
    if ($originalMediaRequestUri === null) {
        unset($_SERVER['REQUEST_URI']);
    } else {
        $_SERVER['REQUEST_URI'] = $originalMediaRequestUri;
    }
}
assertTrue(
    $awardsPageError === null
    && strpos($awardsPageHtml, 'Awards') !== false
    && strpos($awardsPageHtml, 'No items are available in this category yet.') !== false
    && strpos($awardsPageHtml, 'Now Hiring!') === false
    && strpos($awardsPageHtml, 'media-hub-hero-image') !== false
    && strpos($awardsPageHtml, 'zha-media-filters') === false,
    'Media page uses a background hero image without unrelated media or category filters'
);
$mediaDetailSource = (string)file_get_contents(__DIR__ . '/../pages/media-detail.php');
assertTrue(
    strpos($mediaDetailSource, '<a class="btn-link" href="/news-events"') === false
    && strpos($mediaDetailSource, 'Back to Media Hub') === false,
    'Media detail pages omit the Back to Media Hub link'
);
$originalMediaDetailRequestUri = $_SERVER['REQUEST_URI'] ?? null;
$_SERVER['REQUEST_URI'] = '/media-hub/news/now-hiring';
$mediaDetailHtml = '';
$mediaDetailError = null;
ob_start();
try {
    require __DIR__ . '/../pages/media-detail.php';
    $mediaDetailHtml = (string)ob_get_contents();
} catch (Throwable $e) {
    $mediaDetailError = $e;
} finally {
    ob_end_clean();
    if ($originalMediaDetailRequestUri === null) {
        unset($_SERVER['REQUEST_URI']);
    } else {
        $_SERVER['REQUEST_URI'] = $originalMediaDetailRequestUri;
    }
}
assertTrue(
    $mediaDetailError === null && preg_match('/\b20\d{2}-\d{2}-\d{2}\b/', $mediaDetailHtml) !== 1,
    'Media detail pages hide publication dates'
);

$filteredArch = (new ProjectRepository($sqliteFallbackPdo))->findAllByFilters(['expertise' => 'Architecture']);
assertTrue(count($filteredArch) > 0, 'ProjectRepository::findAllByFilters filters by expertise (' . count($filteredArch) . ')');

$distinct = (new ProjectRepository($sqliteFallbackPdo))->getDistinctOptions();
assertTrue(!empty($distinct['expertise']), 'ProjectRepository::getDistinctOptions returns expertise options');

$teamRepo = new TeamRepository($sqliteFallbackPdo);
$team = $teamRepo->findAll();
assertTrue(count($team) >= 9, 'TeamRepository falls back to JSON (' . count($team) . ')');

$abed = $teamRepo->findBySlug('dr-abed-e-badran');
assertTrue($abed !== null && ($abed['name'] ?? '') === 'Dr. Abed E. Badran', 'TeamRepository::findBySlug resolves dr-abed-e-badran');

$grouped = $teamRepo->groupByLeadership();
assertTrue(!empty($grouped['leadership']), 'TeamRepository::groupByLeadership returns leadership');

$media = (new MediaRepository($sqliteFallbackPdo))->findAll();
assertTrue(count($media) > 0, 'MediaRepository falls back to JSON (' . count($media) . ')');

$content = (new SiteContentRepository($sqliteFallbackPdo))->getContent();
assertTrue(!empty($content['logo_url']), 'SiteContentRepository::getContent includes logo_url');

exit($failures > 0 ? 1 : 0);
