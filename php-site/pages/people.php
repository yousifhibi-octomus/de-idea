<?php
require_once __DIR__ . '/../includes/overrides.php';
require_once __DIR__ . '/../src/autoload.php';

use Deidea\Repository\TeamRepository;

$c = get_site_content();
$teamRepo = new TeamRepository();
$grouped = $teamRepo->groupByLeadership();
$leadership = $grouped['leadership'];
$members = $grouped['members'];

// Merge all members for a flat list when needed
$allMembers = array_merge($leadership, $members);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>People | <?= htmlspecialchars((string)($c['site_title'] ?? 'De-iDEA Labs | [B.E.A.D]')) ?></title>
    <link rel="icon" href="/media-deidea/logo1.png" type="image/png">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="dark-page">
<?php include __DIR__ . '/../includes/site-header.php'; ?>

<!-- Video Hero -->
<section class="zha-people-hero" style="position:relative;width:100%;height:100vh;min-height:540px;overflow:hidden;background:#000;">
    <video autoplay muted loop playsinline poster="/media-deidea/about-card.jpg"
           style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;">
        <source src="/media-deidea/hero-video.mp4" type="video/mp4">
    </video>
    <div style="position:absolute;inset:0;background:linear-gradient(to top,#000 0%,rgba(0,0,0,0.35) 38%,rgba(0,0,0,0.1) 100%);pointer-events:none;z-index:1;"></div>
    <h1 class="zha-people-hero-title" style="position:absolute;left:clamp(1.25rem,3vw,2.5rem);bottom:clamp(2rem,5vh,3.5rem);z-index:2;margin:0;font-size:clamp(3.25rem,6.2vw,5.5rem);font-weight:400;line-height:1;letter-spacing:-0.03em;color:#fff;">People</h1>
</section>

<main class="zha-people-main" id="main-content" style="padding:3.5rem clamp(1.25rem,3vw,2.5rem) 5rem;max-width:1920px;background:#000;">
    <?php if (!empty($allMembers)): ?>
    <section class="zha-people-section" style="margin-bottom:4.5rem;">
        <h1 class="zha-people-heading" style="font-size:clamp(1.75rem,2.4vw,2.35rem);font-weight:400;letter-spacing:-0.02em;color:#fff;margin:0 0 1.5rem;">Team</h1>
        <div class="zha-people-grid" style="display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:0;border-top:1px solid #27272a;border-left:1px solid #27272a;">
            <?php foreach ($allMembers as $member):
                $name = trim((string)($member['name'] ?? ''));
                $role = trim((string)($member['role'] ?? ''));
                $bio = trim((string)($member['full_bio'] ?? $member['bio'] ?? ''));
                $img = trim((string)($member['image'] ?? '/media-deidea/people/51551fd23c.jpg'));
                $slug = trim((string)($member['slug'] ?? preg_replace('/[^a-z0-9]+/', '-', strtolower($name))), '-');
                if ($name === '') continue;
            ?>
                <a href="/people/<?= htmlspecialchars($slug) ?>" class="zha-person-card"
                   data-name="<?= htmlspecialchars($name) ?>"
                   data-role="<?= htmlspecialchars($role) ?>"
                   data-bio="<?= htmlspecialchars($bio) ?>"
                   data-img="<?= htmlspecialchars($img) ?>"
                   style="background:#000;border:none;border-right:1px solid #27272a;border-bottom:1px solid #27272a;display:flex;flex-direction:column;justify-content:space-between;cursor:pointer;text-align:left;text-decoration:none;padding:0;color:inherit;transition:background var(--duration-fast);">
                    <div class="zha-person-photo" style="padding:1.25rem 1.25rem 0;width:100%;">
                        <div class="zha-person-photo-inner" style="width:100%;aspect-ratio:4/5;overflow:hidden;background:#141416;">
                            <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($name) ?>" loading="lazy"
                                 style="width:100%;height:100%;object-fit:cover;object-position:50% 20%;display:block;filter:grayscale(100%) contrast(1.06);transition:transform var(--duration-med) ease;">
                        </div>
                    </div>
                    <div class="zha-person-meta" style="display:flex;align-items:flex-end;justify-content:space-between;gap:0.75rem;padding:1.1rem 1rem 1.25rem;">
                        <?php
                            $parts = preg_split('/\s+/', $name);
                            $last = count($parts) > 1 ? array_pop($parts) : '';
                            $first = implode(' ', $parts);
                        ?>
                        <div>
                            <p class="zha-person-name" style="margin:0;font-size:1rem;font-weight:400;line-height:1.25;color:#fff;"><?= htmlspecialchars($first) ?><?php if ($last !== ''): ?><br><?= htmlspecialchars($last) ?><?php endif; ?></p>
                            <?php if ($role !== ''): ?>
                                <p class="zha-person-role" style="margin:0.35rem 0 0;font-size:0.78rem;line-height:1.35;color:#a1a1aa;"><?php echo htmlspecialchars($role); ?></p>
                            <?php endif; ?>
                        </div>
                        <svg class="zha-person-arrow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true"
                             style="color:#fff;width:20px;height:20px;transition:transform var(--duration-fast);">
                            <path fill="currentColor" fill-rule="evenodd" d="M17.045 9.25h-2.329l-3.64-4.096Q11.73 4.579 12.378 4zM4.663 10.768v1.738h12.586l-6.965 6.191q.578.65 1.152 1.303l7.291-6.482c.264-.236.447-.484.54-.756.096-.279.083-.54.026-.77a1.6 1.6 0 0 0-.48-.815c-.263-.236-.614-.383-1.043-.408H4.663" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
