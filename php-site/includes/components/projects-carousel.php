<?php
/**
 * Full-bleed featured-project carousel for the homepage.
 */
require_once __DIR__ . '/../../src/autoload.php';

$projects = (new \Deidea\Repository\ProjectRepository())->findAll();
$featuredProjects = [];
$fallbackImage = '/media-deidea/projects/a905fa9f64.jpg';

foreach ($projects as $project) {
    $title = trim((string)($project['title'] ?? ''));
    $slug = trim((string)($project['slug'] ?? ''));
    if ($title === '' || $slug === '') {
        continue;
    }

    $image = trim((string)($project['image'] ?? ''));
    if ($image === '' || !is_file(__DIR__ . '/../../' . ltrim($image, '/'))) {
        $image = $fallbackImage;
    }

    $featuredProjects[] = [
        'title' => $title,
        'slug' => $slug,
        'image' => $image,
        'category' => trim((string)($project['expertise'] ?? $project['category'] ?? 'Architecture')),
        'date' => trim((string)($project['project_date'] ?? '')),
    ];

    if (count($featuredProjects) === 12) {
        break;
    }
}

$carouselProjects = $featuredProjects;
if (count($carouselProjects) > 1) {
    $lastProject = array_pop($carouselProjects);
    array_unshift($carouselProjects, $lastProject);
}
?>

<?php if ($featuredProjects): ?>
<style>
.projects-carousel-section {
    --projects-carousel-height: 100vh;
    --projects-carousel-padding: clamp(12px, 2.5vw, 40px);
    position: relative;
    box-sizing: border-box;
    height: var(--projects-carousel-height);
    overflow: hidden;
    background: #000;
    color: #fff;
    padding: var(--projects-carousel-padding);
}
.projects-carousel-section .projects-carousel-sr-heading {
    position: absolute;
    width: 1px;
    height: 1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
}
.projects-carousel-section .projects-carousel-viewport {
    position: relative;
    height: calc(var(--projects-carousel-height) - var(--projects-carousel-padding) - var(--projects-carousel-padding));
    overflow-x: auto;
    scrollbar-width: none;
    scroll-snap-type: x mandatory;
    scroll-behavior: smooth;
}
.projects-carousel-section .projects-carousel-viewport::-webkit-scrollbar {
    display: none;
}
.projects-carousel-section .projects-carousel-track {
    display: flex;
    height: 100%;
    gap: 6px;
    padding: 0 9.6vw;
}
.projects-carousel-section .projects-carousel-card {
    position: relative;
    display: block;
    flex: 0 0 80.8vw;
    height: 100%;
    overflow: hidden;
    color: #fff;
    scroll-snap-align: center;
    text-decoration: none;
    background: #111;
}
.projects-carousel-section .projects-carousel-card img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 650ms cubic-bezier(0.22, 1, 0.36, 1);
}
.projects-carousel-section .projects-carousel-card:hover img,
.projects-carousel-section .projects-carousel-card:focus-visible img {
    transform: scale(1.035);
}
.projects-carousel-section .projects-carousel-card::after {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(0,0,0,0.16) 0%, rgba(0,0,0,0.12) 48%, rgba(0,0,0,0.78) 100%);
    content: "";
}
.projects-carousel-section .projects-carousel-card-content {
    position: absolute;
    z-index: 1;
    inset: 0;
    transition: top 420ms cubic-bezier(0.22, 1, 0.36, 1), background-color 250ms ease, border-radius 250ms ease;
}
.projects-carousel-section .projects-carousel-meta {
    position: absolute;
    top: 75.2%;
    right: 26px;
    left: 26px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    min-height: 31px;
    padding-top: 11px;
    border-top: 1px solid rgba(255,255,255,0.45);
    font-size: 0.75rem;
    letter-spacing: 0.04em;
    box-sizing: border-box;
}
.projects-carousel-section .projects-carousel-badge {
    display: inline-flex;
    align-items: center;
    min-height: 17px;
    padding: 1px 8px;
    border-radius: 999px;
    background: #fff;
    color: #111;
    font-size: 0.58rem;
    line-height: 1;
    text-transform: uppercase;
    white-space: nowrap;
}
.projects-carousel-section .projects-carousel-info {
    display: flex;
    gap: clamp(1rem, 3vw, 3.5rem);
    color: rgba(255,255,255,0.9);
    white-space: nowrap;
}
.projects-carousel-section .projects-carousel-count {
    position: absolute;
    top: 10px;
    left: 50%;
    display: none;
    transform: translateX(-50%);
    font-size: 0.9rem;
    letter-spacing: 0.06em;
    white-space: nowrap;
}
.projects-carousel-section .projects-carousel-card.is-active .projects-carousel-count {
    display: block;
}
.projects-carousel-section .projects-carousel-link {
    display: none;
}
.projects-carousel-section .projects-carousel-card h3 {
    position: absolute;
    top: calc(75.2% + 55px);
    left: 26px;
    max-width: min(55vw, 900px);
    margin: 0;
    font-size: clamp(2rem, 2.8vw, 3.5rem);
    font-weight: 400;
    line-height: 1;
    letter-spacing: -0.035em;
}
.projects-carousel-section .projects-carousel-card:hover .projects-carousel-card-content,
.projects-carousel-section .projects-carousel-card:focus-visible .projects-carousel-card-content {
    inset: auto 5px 8px;
    top: 75.2%;
    border-radius: 8px;
    background: #fff;
    color: #080808;
}
.projects-carousel-section .projects-carousel-card:hover .projects-carousel-meta,
.projects-carousel-section .projects-carousel-card:focus-visible .projects-carousel-meta {
    position: relative;
    inset: auto;
    min-height: 0;
    margin: 0 20px;
    padding-top: 20px;
    border: 0;
}
.projects-carousel-section .projects-carousel-card:hover .projects-carousel-badge,
.projects-carousel-section .projects-carousel-card:focus-visible .projects-carousel-badge {
    background: #050505;
    color: #fff;
}
.projects-carousel-section .projects-carousel-card:hover .projects-carousel-info,
.projects-carousel-section .projects-carousel-card:focus-visible .projects-carousel-info {
    color: #777;
}
.projects-carousel-section .projects-carousel-card:hover .projects-carousel-count,
.projects-carousel-section .projects-carousel-card:focus-visible .projects-carousel-count {
    top: 20px;
}
.projects-carousel-section .projects-carousel-card:hover h3,
.projects-carousel-section .projects-carousel-card:focus-visible h3 {
    position: relative;
    top: auto;
    left: auto;
    margin: 26px 20px 0;
    color: #050505;
    font-size: clamp(2rem, 3.2vw, 3.5rem);
}
.projects-carousel-section .projects-carousel-card:hover .projects-carousel-link,
.projects-carousel-section .projects-carousel-card:focus-visible .projects-carousel-link {
    position: absolute;
    right: 20px;
    bottom: 20px;
    display: inline-flex;
    align-items: center;
    padding: 14px 20px;
    background: #050505;
    color: #fff;
    font-size: 0.7rem;
    letter-spacing: 0.04em;
    text-transform: uppercase;
}
.projects-carousel-section .projects-carousel-control {
    position: absolute;
    z-index: 2;
    top: 50%;
    display: grid;
    width: 88px;
    height: 88px;
    place-items: center;
    border: 1px solid rgba(255,255,255,0.3);
    border-radius: 50%;
    background: rgba(255,255,255,0.12);
    color: #fff;
    cursor: pointer;
    transform: translateY(-50%);
    font-size: 22px;
}
.projects-carousel-section .projects-carousel-control:hover {
    background: #fff;
    color: #000;
}
.projects-carousel-section .projects-carousel-control.prev {
    left: var(--projects-carousel-padding);
}
.projects-carousel-section .projects-carousel-control.next {
    right: var(--projects-carousel-padding);
}
@media (max-width: 700px) {
    .projects-carousel-section .projects-carousel-track {
        padding: 0 9vw;
    }
    .projects-carousel-section .projects-carousel-card {
        flex-basis: 82vw;
    }
    .projects-carousel-section .projects-carousel-meta {
        right: 16px;
        left: 16px;
        font-size: 0.62rem;
    }
    .projects-carousel-section .projects-carousel-card h3 {
        left: 16px;
        max-width: 64vw;
        font-size: clamp(1.8rem, 7vw, 2.5rem);
    }
    .projects-carousel-section .projects-carousel-card:hover h3,
    .projects-carousel-section .projects-carousel-card:focus-visible h3 {
        margin: 20px 12px 0;
        font-size: clamp(1.5rem, 6vw, 2rem);
    }
    .projects-carousel-section .projects-carousel-card:hover .projects-carousel-meta,
    .projects-carousel-section .projects-carousel-card:focus-visible .projects-carousel-meta {
        margin: 0 12px;
        padding-top: 14px;
    }
    .projects-carousel-section .projects-carousel-card:hover .projects-carousel-link,
    .projects-carousel-section .projects-carousel-card:focus-visible .projects-carousel-link {
        right: 12px;
        bottom: 12px;
        padding: 10px 12px;
        font-size: 0.58rem;
    }
    .projects-carousel-section .projects-carousel-control {
        width: 48px;
        height: 48px;
        font-size: 18px;
    }
    .projects-carousel-section .projects-carousel-count {
        font-size: 0.7rem;
    }
}
</style>

<section class="projects-carousel-section" aria-labelledby="projectsCarouselTitle">
    <h2 id="projectsCarouselTitle" class="projects-carousel-sr-heading">Selected projects from De-iDEA Labs</h2>

    <button class="projects-carousel-control prev" type="button" aria-label="Previous project">&larr;</button>
    <div class="projects-carousel-viewport" role="region" aria-label="Featured projects" tabindex="0">
        <div class="projects-carousel-track">
            <?php foreach ($carouselProjects as $index => $project): ?>
                <?php $projectNumber = $index === 0 ? count($carouselProjects) : $index; ?>
                <a class="projects-carousel-card" href="/projects/<?= rawurlencode($project['slug']) ?>" aria-label="View project: <?= htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8') ?>" data-project-number="<?= $projectNumber ?>">
                    <img src="<?= htmlspecialchars($project['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8') ?>" loading="<?= $projectNumber === 1 ? 'eager' : 'lazy' ?>">
                    <div class="projects-carousel-card-content">
                        <div class="projects-carousel-meta">
                            <span class="projects-carousel-badge"><?= htmlspecialchars($project['category'], ENT_QUOTES, 'UTF-8') ?></span>
                            <span class="projects-carousel-count" aria-live="polite"><?= sprintf('%02d', $projectNumber) ?> / <?= sprintf('%02d', count($carouselProjects)) ?></span>
                            <div class="projects-carousel-info">
                                <span><?= htmlspecialchars($project['category'], ENT_QUOTES, 'UTF-8') ?></span>
                                <?php if ($project['date'] !== ''): ?><span><?= htmlspecialchars($project['date'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
                            </div>
                        </div>
                        <h3><?= htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <span class="projects-carousel-link">Read more &rarr;</span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    <button class="projects-carousel-control next" type="button" aria-label="Next project">&rarr;</button>
</section>
<?php endif; ?>
