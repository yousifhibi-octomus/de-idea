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
    strpos($homepage, 'header .header-logo .deidea-logo-text:hover{color:#000!important;}') !== false,
    'De-iDEA Labs logo text turns black when hovered'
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
    preg_match('/"\/media-deidea\/arab-culture-centre-video\.mp4",\s*"deidea-banner-vid",\s*"\/media-deidea\/banner-poster\.jpg"/', $homepage) === 1,
    'Homepage banner uses the supplied Arab Culture Centre video'
);
assertTrue(
    strpos($homepage, 'heroImage.src = "/media-deidea/banner-poster.jpg";') !== false
    && preg_match('/"\/media-deidea\/site-hero-video\.mp4",\s*"deidea-hero-vid",\s*"\/media-deidea\/banner-poster\.jpg"/', $homepage) === 1,
    'Homepage hero uses the supplied site video and banner poster'
);
assertTrue(
    strpos($homepage, 'if (existingVideo.paused && document.visibilityState === "visible")') !== false
    && strpos($homepage, 'existingVideo.play().catch(function (error)') !== false,
    'Homepage background videos resume after an unexpected pause'
);
assertTrue(
    strpos($homepage, 'cat==="Structural Design"?"/media-deidea/structural-design-card.png"') !== false,
    'Structural Design expertise card uses its supplied image'
);
assertTrue(
    strpos($homepage, 'cat==="Interior"?"/media-deidea/interior-card.jpg"') !== false,
    'Interior expertise card uses its supplied image'
);
assertTrue(
    strpos($homepage, 'cat==="Product Design"?"/media-deidea/product-design-card.jpg"') !== false,
    'Product Design expertise card uses its supplied image'
);
assertTrue(
    strpos($homepage, 'cat==="Landscape"?"/media-deidea/landscape-card.png"') !== false,
    'Landscape expertise card uses its supplied image'
);
assertTrue(
    strpos($homepage, 'cat==="Parametric Design"?"/media-deidea/parametric-design-card.png"') !== false,
    'Parametric Design expertise card uses its supplied image'
);
$homepageSource = (string)file_get_contents(__DIR__ . '/../includes/exact_page.html');
assertTrue(
    strpos($homepageSource, 'still_home_reel.jpg') === false
    && strpos($homepageSource, 'src="/media-deidea/banner-poster.jpg"') !== false,
    'Homepage source markup points directly to the replacement hero image'
);
$expertiseRscSource = (string)file_get_contents(__DIR__ . '/../includes/rsc/expertise.rsc');
assertTrue(
    strpos($expertiseRscSource, 'still_home_reel.jpg') === false
    && strpos($expertiseRscSource, '/media-deidea/banner-poster.jpg') !== false,
    'Research module data uses the replacement image'
);
assertTrue(
    strpos($homepageSource, 'zha_demo_video_1-2160p-00_00_00_00still003.jpg') === false
    && strpos($homepageSource, 'src="/media-deidea/sustainability-bridge.jpg"') !== false,
    'Homepage Sustainability card uses the supplied bridge image in its source markup'
);
assertTrue(
    strpos($expertiseRscSource, 'zha_demo_video_1-2160p-00_00_00_00still003.jpg') === false
    && strpos($expertiseRscSource, '/media-deidea/sustainability-bridge.jpg') !== false
    && strpos($homepage, 'sustainabilityVideoImage') !== false,
    'Sustainability card replacement survives page hydration'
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
$expectedProjectCategories = [
    'Smart City.systems',
    'Residential',
    'Urban Design/ Master Planning',
    'Culture',
    'Education',
    'Fair',
    'Retail/ Restaurants',
    'Office',
    'Governance',
    'Leisure and Sport',
    'Conservation',
    'Green',
    'Parametric Design',
    'Interior',
    'Urban Conservation',
    'Product Design',
    'Religon',
    'Structural Design',
    'Landscape',
    'Exhibitions',
    'Competitions',
    'Conferences',
    'Publication',
    'Research',
];
$projectCategories = require __DIR__ . '/../config/project_categories.php';
assertTrue(
    $projectCategories === $expectedProjectCategories
    && strpos($adminSource, "require __DIR__ . '/config/project_categories.php'") !== false
    && strpos($adminSource, 'Existing category:') === false
    && strpos($adminSource, "'Category required'") !== false,
    'Project category dropdown shares the approved list and flags unassigned records'
);
assertTrue(
    substr_count($adminSource, '<select id="project_category_') === 2
    && substr_count($adminSource, '<select id="media_category_') === 2
    && strpos($adminSource, '$projectCategories') !== false
    && strpos($adminSource, '$mediaCategories') !== false,
    'Project and media category fields use dropdowns from existing categories'
);
assertTrue(
    strpos($adminSource, "\$projectConstructionStatuses = ['Complete', 'Under Construction', 'Planning', 'Concept', 'Design'];") !== false
    && substr_count($adminSource, '<select id="project_construction_status_') === 2
    && substr_count($adminSource, 'foreach ($projectConstructionStatuses as $projectConstructionStatusOption)') === 2
    && strpos($adminSource, "'construction_status' => trim((string)(\$_POST['construction_status'] ?? 'Complete'))") !== false,
    'Project forms use a Construction Status dropdown and save the selected value'
);
$projectsMarkup = (string)file_get_contents(__DIR__ . '/../includes/pages_html/projects.html');
$projectsRscSource = (string)file_get_contents(__DIR__ . '/../includes/rsc/projects.rsc');
$projectFilterStyles = (string)file_get_contents(__DIR__ . '/../css/style.css');
$projectCategoryFilter = '';
$filterWrapperMarker = 'popover-wrapper popover-wrapper-popover';
$categoryFilterStart = strpos($projectsMarkup, $filterWrapperMarker);
$nextFilterStart = strpos(
    $projectsMarkup,
    $filterWrapperMarker,
    $categoryFilterStart === false ? 0 : $categoryFilterStart + strlen($filterWrapperMarker)
);
if ($categoryFilterStart !== false && $nextFilterStart !== false) {
    $projectCategoryFilter = substr($projectsMarkup, $categoryFilterStart, $nextFilterStart - $categoryFilterStart);
}
$rscCategoryNames = [];
if (preg_match('/"filterName":"Category","filterValue":"category","singleSelect":false,"filters":(\[.*?\])\}/s', $projectsRscSource, $rscFilterMatch) === 1) {
    $rscOptions = json_decode($rscFilterMatch[1], true);
    if (is_array($rscOptions)) {
        $rscCategoryNames = array_column($rscOptions, 'name');
    }
}
$missingPublicCategories = array_filter(
    $expectedProjectCategories,
    static fn (string $category): bool => strpos($projectCategoryFilter, '>' . $category . '</p>') === false
);
$originalProjectsRequestUri = $_SERVER['REQUEST_URI'] ?? null;
$_SERVER['REQUEST_URI'] = '/projects';
$renderedProjects = apply_site_overrides($projectsMarkup);
if ($originalProjectsRequestUri === null) {
    unset($_SERVER['REQUEST_URI']);
} else {
    $_SERVER['REQUEST_URI'] = $originalProjectsRequestUri;
}
$publicCategoriesJson = json_encode(
    $expectedProjectCategories,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
);
assertTrue(
    strpos($renderedProjects, 'function mountProjectsHeroVideo()') !== false
    && strpos($renderedProjects, 'deidea-projects-hero-vid') !== false
    && strpos($renderedProjects, '"/media-deidea/hero-video.mp4"') !== false,
    'Projects hero mounts a local background video'
);
assertTrue(
    strpos($projectFilterStyles, '.listing-grid.project .filter-wrapper .popover-wrapper') !== false
    && strpos($projectFilterStyles, 'min-width: 0;') !== false
    && strpos($projectFilterStyles, 'max-width: max-content;') !== false
    && strpos($projectFilterStyles, 'display: flex !important;') !== false
    && strpos($projectFilterStyles, 'justify-content: flex-start;') !== false
    && strpos($projectFilterStyles, '.listing-grid.project .filter-wrapper .popover-wrapper .popover-content') !== false
    && strpos($projectFilterStyles, 'width: max-content !important;') !== false
    && strpos($projectFilterStyles, 'min-width: 100% !important;') !== false
    && strpos($projectFilterStyles, 'max-width: calc(100vw - 24px) !important;') !== false
    && strpos($renderedProjects, 'justify-content:flex-start;gap:.65rem;') !== false
    && strpos($renderedProjects, '.listing-grid.project .filter-wrapper .popover-wrapper{min-width:0;max-width:max-content;}') !== false
    && strpos($renderedProjects, '.popover-wrapper .popover-content{width:max-content!important;min-width:100%!important;max-width:calc(100vw - 24px)!important;}') !== false
    && strpos($renderedProjects, 'Math.min(Math.max(220,rect.width),maxWidth)') !== false
    && strpos($renderedProjects, 'var menuHeight=menu.getBoundingClientRect().height;') !== false,
    'Native project filter menu aligns with its trigger and fits within the viewport'
);
assertTrue(
    strpos($projectCategoryFilter, '>Category</p>') !== false
    && strpos($projectCategoryFilter, '>expertise</p>') === false
    && $missingPublicCategories === []
    && strpos($projectsMarkup, '\\"filterName\\":\\"Category\\"') !== false
    && strpos($projectsMarkup, '\\"filterName\\":\\"expertise\\"') === false
    && strpos($projectsMarkup, '>Typologies</p>') === false
    && strpos($projectsMarkup, '\\"filterName\\":\\"Typologies\\"') === false
    && $rscCategoryNames === $expectedProjectCategories
    && strpos($projectsRscSource, '"filterName":"expertise"') === false
    && strpos($projectsRscSource, '"filterName":"Typologies"') === false
    && strpos($projectCategoryFilter, '>Interior Architecture</p>') === false,
    'Public Projects filter presents the approved categories instead of Expertise options'
);
assertTrue(
    is_string($publicCategoriesJson)
    && strpos($renderedProjects, '"category":' . $publicCategoriesJson) !== false
    && strpos($renderedProjects, 'selectedCategoryMap') !== false
    && strpos($renderedProjects, '"typologies":') === false
    && strpos($renderedProjects, 'document.querySelectorAll(".result-count-wrapper button")') !== false
    && strpos($renderedProjects, 'clearAllButton.disabled=selected.length===0&&selectedCategories.length===0') !== false
    && strpos($renderedProjects, 'String(p.category||"").trim().toLowerCase()') !== false
    && strpos($renderedProjects, 'window.addEventListener("scroll",positionMenu') !== false
    && strpos($renderedProjects, 'activeButton.getBoundingClientRect()') !== false
    && strpos($renderedProjects, 'menu.style.width="max-content"') !== false,
    'Public Category filter applies selections and remains anchored while scrolling'
);
$projectsFallbackSource = (string)file_get_contents(__DIR__ . '/../pages/projects.php');
assertTrue(
    strpos($projectsFallbackSource, "'category' => trim((string)(\$_GET['category'] ?? ''))") !== false
    && strpos($projectsFallbackSource, "['category', 'Category',") !== false
    && strpos($projectsFallbackSource, "['typology', 'Typologies',") === false,
    'Fallback Projects page exposes Category without the Typologies filter'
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
    $projectDetailError === null
    && strpos($projectDetailHtml, 'MazrAa library') !== false
    && strpos($projectDetailHtml, 'floating-pills') === false
    && strpos($projectDetailHtml, 'pillDrawer') === false
    && strpos($projectDetailHtml, 'pill-btn') === false,
    'Mazraa library project detail renders without the floating pill navigation'
);
assertTrue(
    strpos($projectDetailHtml, 'slide.offsetLeft - firstSlide.offsetLeft') !== false
    && strpos($projectDetailHtml, 'button.style.color = isActive ? "#fff" : "rgba(255,255,255,0.38)"') !== false
    && strpos($projectDetailHtml, 'aria-current') !== false,
    'Project carousel aligns the selected image and highlights its number'
);
assertTrue(
    strpos($projectDetailHtml, 'id="prevSlideBtn"') !== false
    && strpos($projectDetailHtml, 'aria-label="Previous slide"') !== false
    && strpos($projectDetailHtml, 'prevBtn?.addEventListener(\'click\', () => goTo(current - 1))') !== false,
    'Project carousel provides a previous-slide control'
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
