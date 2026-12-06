<?php
/**
 * News Carousel Component — De-iDEA Labs
 * Renders a focus-style carousel with lead item + grid
 * Usage: include __DIR__ . '/includes/components/news-carousel.php';
 */
require_once __DIR__ . '/../../config/database.php';

$items = [];
$projects = [];
try {
    $pdo = get_db();
    foreach ($pdo->query('SELECT * FROM posts ORDER BY sort_order ASC, id ASC')->fetchAll() as $row) {
        $items[] = [
            'slug' => $row['slug'],
            'title' => $row['title'],
            'date' => $row['published_date'],
            'image' => $row['image'],
            'excerpt' => $row['excerpt'],
            'content' => $row['content'],
            'url' => $row['external_url'],
            'categories' => [['name' => $row['category_name'], 'slug' => $row['category_slug']]],
        ];
    }
    $projects = $pdo->query('SELECT * FROM projects ORDER BY sort_order ASC, id ASC')->fetchAll();
} catch (Throwable $e) {
    $mediaFile = __DIR__ . '/../../data/deidea_media.json';
    $mediaData = is_file($mediaFile) ? json_decode((string)file_get_contents($mediaFile), true) : [];
    $items = is_array($mediaData['items'] ?? null) ? $mediaData['items'] : [];
    $deideaFile = __DIR__ . '/../../data/deidea.json';
    $deideaData = is_file($deideaFile) ? json_decode((string)file_get_contents($deideaFile), true) : [];
    $projects = is_array($deideaData['projects'] ?? null) ? $deideaData['projects'] : [];
}

$fallbackImages = [
    '/media-deidea/projects/a905fa9f64.jpg',
    '/media-deidea/projects/943383347b.jpg',
    '/media-deidea/projects/44ee74dd55.jpg',
    '/media-deidea/projects/08088235ee.jpg',
];
foreach ($fallbackImages as $idx => $img) {
    if (!is_file(__DIR__ . '/../..' . $img)) {
        $fallbackImages[$idx] = '/media-deidea/news/IMG_4901.jpg';
    }
}

$carouselItems = [];
foreach ($items as $idx => $it) {
    $title = trim((string)($it['title'] ?? ''));
    $excerpt = preg_replace('/<[^>]*>?/u', ' ', (string)($it['excerpt'] ?? ''));
    $excerpt = trim(preg_replace('/\s+/u', ' ', str_replace(['[…]', '[...]'], '...', $excerpt)));

    $catName = 'News & Events';
    $catSlug = 'news-events';
    if (!empty($it['categories'][0]['name'])) {
        $catName = (string)$it['categories'][0]['name'];
        $catSlug = (string)($it['categories'][0]['slug'] ?? 'news-events');
    }

    $img = trim((string)($it['image'] ?? ''));
    if ($img === '' || !is_file(__DIR__ . '/../..' . $img)) {
        $img = $fallbackImages[$idx % count($fallbackImages)];
    }

    $carouselItems[] = [
        'slug' => (string)($it['slug'] ?? ('item-' . $idx)),
        'date' => (string)($it['date'] ?? ''),
        'category' => $catName,
        'category_slug' => $catSlug,
        'title' => $title,
        'excerpt' => $excerpt,
        'image' => $img,
        'link' => (string)($it['link'] ?? ''),
    ];
}

// Add curated De-iDEA Labs items
$extraItems = [
    [
        'slug' => 'kufr-manda-intermediate-school-dossier',
        'date' => '2024-06-15',
        'category' => 'Publication',
        'category_slug' => 'publication',
        'title' => 'Kufr-Manda Intermediate School: Spatial & Environmental Dossier',
        'excerpt' => 'Architectural documentation and spatial study of the Kufr-Manda Intermediate School, exploring courtyard daylighting, climatic responsiveness, and civic learning environments.',
        'image' => '/media-deidea/projects/kufr-manda-intermediate-school/01.jpg',
        'link' => '/projects/kufr-manda-intermediate-school',
    ],
    [
        'slug' => 'evolvectonic-morphogenetic-research',
        'date' => '2023-11-10',
        'category' => 'Publication',
        'category_slug' => 'publication',
        'title' => 'Evolvectonic: Morphogenetic Architectural Design Research',
        'excerpt' => 'Research by Dr. Abed E. Badran investigating evolutionary design computation, bio-inspired structural logic, and tectonic adaptation in complex architectural systems.',
        'image' => $fallbackImages[1],
        'link' => '/about-us',
    ],
    [
        'slug' => 'jericho-gate-invited-recognition',
        'date' => '2015-05-12',
        'category' => 'Awards',
        'category_slug' => 'awards',
        'title' => 'Invited International Competition Selection: Jericho Gate',
        'excerpt' => 'De-iDEA Labs selected by Padico to participate in the invited Jericho Gate architectural competition.',
        'image' => '/media-deidea/news/IMG_2571.jpg',
        'link' => 'https://www.deidea.net/de-idea-labs-team-invited-to-take-part-in-jericho-gate-competition/',
    ],
    [
        'slug' => 'raaf-group-swiss-collection-almaty',
        'date' => '2026-12-02',
        'category' => 'News & Events',
        'category_slug' => 'news-events',
        'title' => 'RAAF Group announce Swiss Collection Almaty',
        'excerpt' => 'RAAF Group announces the Swiss Collection Almaty — a new cultural and architectural landmark in Kazakhstan, blending contemporary design with local heritage.',
        'image' => '/media-deidea/news/raaf-almaty.jpg',
        'link' => '/media-hub/news/raaf-group-swiss-collection-almaty',
    ],
];
foreach ($extraItems as $ex) {
    if (!is_file(__DIR__ . '/../..' . $ex['image'])) {
        $ex['image'] = $fallbackImages[0];
    }
    $carouselItems[] = $ex;
}

usort($carouselItems, static function ($a, $b) {
    return strcmp($b['date'], $a['date']);
});

$lead = $carouselItems[0] ?? null;
$gridItems = array_slice($carouselItems, 1);
?>

<?php if (!empty($carouselItems)): ?>
<style>
.news-carousel-section .heading-side-row {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.5rem;
    margin-bottom: 1.5rem;
}
.news-carousel-section .carousel-viewport::-webkit-scrollbar {
    display: none;
}
@media (min-width: 900px) {
    .news-carousel-section .heading-side-row {
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
    }
}
</style>
<section class="news-carousel-section" aria-labelledby="newsCarouselLabel" style="padding: clamp(3.5rem, 7vw, 6.5rem) 0;">
    <div class="container">
        <!-- Section Header -->
        <div class="heading-side-row">
            <div>
                <p class="tag" style="margin-bottom:0.5rem;">News</p>
                <h2 id="newsCarouselLabel" class="text-h1" style="font-size:clamp(1.5rem,2.8vw,2.75rem);line-height:1.15;letter-spacing:-0.025em;font-weight:400;">Latest from De-iDEA Labs</h2>
            </div>
        </div>

        <!-- Carousel Viewport -->
        <div class="carousel-viewport" style="position:relative;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none;padding-inline:var(--gutter);">
            <div class="carousel-track" style="display:flex;gap:1.25rem;">
                <?php if ($lead): ?>
                <!-- Lead Item (wider) -->
                <article class="carousel-slide lead" style="flex:0 0 min(82vw,560px);scroll-snap-align:start;display:flex;flex-direction:column;gap:1rem;">
                    <a href="<?= htmlspecialchars($lead['link'] ?: '/media-hub/news/' . $lead['slug']) ?>" class="card-focus" style="display:flex;flex-direction:column;gap:1rem;text-decoration:none;color:inherit;">
                        <div class="card-media-holder" style="position:relative;aspect-ratio:16/10;overflow:hidden;background:#eaeaea;">
                            <img src="<?= htmlspecialchars($lead['image']) ?>" alt="<?= htmlspecialchars($lead['title']) ?>" loading="eager" style="width:100%;height:100%;object-fit:cover;transition:transform 0.6s cubic-bezier(0.22,1,0.36,1);" onmouseover="this.style.transform='scale(1.03)'" onmouseout="this.style.transform='scale(1)'">
                            <?php if (!empty($lead['photographer'] ?? '')): ?>
                                <p class="caption" style="position:absolute;left:0.75rem;bottom:0.65rem;color:#fff;text-shadow:0 1px 6px rgba(0,0,0,0.65);font-size:0.72rem;"><?= htmlspecialchars($lead['photographer']) ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="card-content" style="display:flex;flex-direction:column;gap:0.5rem;">
                            <div class="pre-content" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.5rem;color:var(--fg-muted);font-size:0.72rem;letter-spacing:0.1em;text-transform:uppercase;">
                                <span class="tag" style="color:var(--fg-muted);"><?= htmlspecialchars($lead['category']) ?></span>
                                <?php if (!empty($lead['date'])): ?><span class="info-tag" style="color:var(--fg-muted);"><?= htmlspecialchars($lead['date']) ?></span><?php endif; ?>
                            </div>
                            <h3 class="text-h2" style="font-size:clamp(1.25rem,1.8vw,1.65rem);font-weight:400;line-height:1.25;letter-spacing:-0.02em;margin:0;"><?= htmlspecialchars($lead['title']) ?></h3>
                        </div>
                    </a>
                </article>
                <?php endif; ?>

                <?php foreach ($gridItems as $item): ?>
                <article class="carousel-slide" style="flex:0 0 min(82vw,560px);scroll-snap-align:start;display:flex;flex-direction:column;gap:1rem;">
                    <a href="<?= htmlspecialchars($item['link'] ?: '/media-hub/news/' . $item['slug']) ?>" class="card-focus" style="display:flex;flex-direction:column;gap:1rem;text-decoration:none;color:inherit;">
                        <div class="card-media-holder" style="position:relative;aspect-ratio:16/10;overflow:hidden;background:#eaeaea;">
                            <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['title']) ?>" loading="lazy" style="width:100%;height:100%;object-fit:cover;transition:transform 0.6s cubic-bezier(0.22,1,0.36,1);" onmouseover="this.style.transform='scale(1.03)'" onmouseout="this.style.transform='scale(1)'">
                        </div>
                        <div class="card-content" style="display:flex;flex-direction:column;gap:0.5rem;">
                            <div class="pre-content" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.5rem;color:var(--fg-muted);font-size:0.72rem;letter-spacing:0.1em;text-transform:uppercase;">
                                <span class="tag" style="color:var(--fg-muted);"><?= htmlspecialchars($item['category']) ?></span>
                                <?php if (!empty($item['date'])): ?><span class="info-tag" style="color:var(--fg-muted);"><?= htmlspecialchars($item['date']) ?></span><?php endif; ?>
                            </div>
                            <h3 class="text-h2" style="font-size:clamp(1.25rem,1.8vw,1.65rem);font-weight:400;line-height:1.25;letter-spacing:-0.02em;margin:0;"><?= htmlspecialchars($item['title']) ?></h3>
                        </div>
                    </a>
                </article>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Carousel Controls -->
        <div class="carousel-controls" style="display:flex;gap:0.75rem;margin-top:1.5rem;justify-content:center;">
            <button type="button" class="carousel-btn prev" aria-label="Previous news item" style="width:42px;height:42px;border:1px solid var(--border-light);display:grid;place-items:center;font-size:1.1rem;transition:background 0.2s,color 0.2s;background:transparent;color:var(--fg-light);cursor:pointer;" onmouseover="this.style.background='var(--fg-light)';this.style.color='var(--bg-dark)'" onmouseout="this.style.background='transparent';this.style.color='var(--fg-light)'">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
            </button>
            <button type="button" class="carousel-btn next" aria-label="Next news item" style="width:42px;height:42px;border:1px solid var(--border-light);display:grid;place-items:center;font-size:1.1rem;transition:background 0.2s,color 0.2s;background:transparent;color:var(--fg-light);cursor:pointer;" onmouseover="this.style.background='var(--fg_light)';this.style.color='var(--bg-dark)'" onmouseout="this.style.background='transparent';this.style.color='var(--fg_light)'">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
            </button>
        </div>

        <!-- Slide Indicator Dots -->
        <div class="slide-indicators" style="display:flex;justify-content:center;gap:0.5rem;margin-top:1rem;" aria-label="Slide indicators">
            <?php foreach ($carouselItems as $idx => $_): ?>
                <button type="button" class="slide-indicator <?= $idx === 0 ? 'active' : '' ?>" data-slide="<?= $idx ?>" aria-label="Go to slide <?= $idx + 1 ?>" style="width:8px;height:8px;border-radius:50%;border:none;background:<?= $idx === 0 ? 'var(--fg-light)' : 'rgba(255,255,255,0.3)' ?>;cursor:pointer;transition:background 0.2s,width 0.2s;width:<?= $idx === 0 ? '24px' : '8px' ?>;" onmouseover="this.style.background='var(--fg-light)'" onmouseout="this.style.background='<?= $idx === 0 ? 'var(--fg-light)' : 'rgba(255,255,255,0.3)' ?>'"></button>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
(function () {
    const viewport = document.querySelector('.news-carousel-section .carousel-viewport');
    const track = document.querySelector('.news-carousel-section .carousel-track');
    const prevBtn = document.querySelector('.news-carousel-section .carousel-btn.prev');
    const nextBtn = document.querySelector('.news-carousel-section .carousel-btn.next');
    const indicators = document.querySelectorAll('.news-carousel-section .slide-indicator');
    if (!viewport || !track || !prevBtn || !nextBtn) return;

    const slides = track.querySelectorAll('.carousel-slide');
    if (slides.length <= 1) { prevBtn.style.display = 'none'; nextBtn.style.display = 'none'; return; }

    let currentIndex = 0;
    const isLead = slides[0]?.classList.contains('lead');

    function updateIndicators() {
        indicators.forEach((ind, i) => {
            ind.classList.toggle('active', i === currentIndex);
            ind.style.width = (i === currentIndex) ? '24px' : '8px';
            ind.style.background = (i === currentIndex) ? 'var(--fg-light)' : 'rgba(255,255,255,0.3)';
        });
    }

    function goTo(index) {
        if (index < 0) index = slides.length - 1;
        if (index >= slides.length) index = 0;
        currentIndex = index;
        const slide = slides[currentIndex];
        if (slide) {
            viewport.scrollTo({ left: slide.offsetLeft - viewport.offsetLeft, behavior: 'smooth' });
        }
        updateIndicators();
    }

    prevBtn.addEventListener('click', () => goTo(currentIndex - 1));
    nextBtn.addEventListener('click', () => goTo(currentIndex + 1));

    indicators.forEach((ind, i) => {
        ind.addEventListener('click', () => goTo(i));
    });

    // Keyboard navigation
    viewport.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') goTo(currentIndex - 1);
        if (e.key === 'ArrowRight') goTo(currentIndex + 1);
    });

    // Auto-scroll sync indicators (optional)
    let scrollTimer;
    viewport.addEventListener('scroll', () => {
        clearTimeout(scrollTimer);
        scrollTimer = setTimeout(() => {
            const viewportCenter = viewport.scrollLeft + viewport.clientWidth / 2;
            let closest = 0;
            let minDist = Infinity;
            slides.forEach((slide, i) => {
                const slideCenter = slide.offsetLeft + slide.clientWidth / 2;
                const dist = Math.abs(slideCenter - viewportCenter);
                if (dist < minDist) { minDist = dist; closest = i; }
            });
            if (closest !== currentIndex) {
                currentIndex = closest;
                updateIndicators();
            }
        }, 100);
    });
})();
</script>
<?php endif; ?>
