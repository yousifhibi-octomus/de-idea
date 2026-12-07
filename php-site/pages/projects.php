<?php
require_once __DIR__ . '/../includes/overrides.php';
require_once __DIR__ . '/../config/database.php';
$c = get_site_content();
$logoUrl = trim((string)($c['logo_url'] ?? '/media-deidea/logo1.png'));
$projectCategories = require __DIR__ . '/../config/project_categories.php';

// Build filter options from DB or JSON
$filterMap = [
    'category' => trim((string)($_GET['category'] ?? '')),
    'typology' => trim((string)($_GET['typology'] ?? '')),
    'construction_status' => trim((string)($_GET['status'] ?? '')),
    'country' => trim((string)($_GET['country'] ?? '')),
    'region' => trim((string)($_GET['region'] ?? '')),
];

$where = [];
$params = [];
foreach ($filterMap as $col => $val) {
    if ($val !== '') {
        $where[] = "{$col} = ?";
        $params[] = $val;
    }
}
$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

$distinctOptions = ['category' => $projectCategories, 'typology' => [], 'construction_status' => [], 'country' => [], 'region' => []];
$perPage = 9;

try {
    $pdo = get_db();
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM projects {$whereSql}");
    $countStmt->execute($params);
    $totalProjects = (int)$countStmt->fetchColumn();

    $totalPages = max(1, (int)ceil($totalProjects / $perPage));
    $currentPage = max(1, min($totalPages, (int)($_GET['page'] ?? 1)));
    $offset = ($currentPage - 1) * $perPage;

    $safePerPage = (int)$perPage;
    $safeOffset = (int)$offset;
    $listStmt = $pdo->prepare("SELECT * FROM projects {$whereSql} ORDER BY sort_order ASC, id ASC LIMIT {$safePerPage} OFFSET {$safeOffset}");
    $listStmt->execute($params);
    $projects = $listStmt->fetchAll();

    foreach (array_keys($distinctOptions) as $col) {
        if ($col === 'category') continue;
        $distinctOptions[$col] = $pdo->query("SELECT DISTINCT {$col} FROM projects WHERE {$col} IS NOT NULL AND {$col} != '' ORDER BY {$col} ASC")->fetchAll(PDO::FETCH_COLUMN);
    }
} catch (Throwable $e) {
    $deidea = json_decode((string)file_get_contents(__DIR__ . '/../data/deidea.json'), true);
    $all = is_array($deidea['projects'] ?? null) ? $deidea['projects'] : [];
    $filtered = array_values(array_filter($all, static function (array $p) use ($filterMap): bool {
        foreach ($filterMap as $k => $v) {
            if ($v !== '' && strcasecmp((string)($p[$k] ?? ''), $v) !== 0) return false;
        }
        return true;
    }));
    $totalProjects = count($filtered);
    $totalPages = max(1, (int)ceil($totalProjects / $perPage));
    $currentPage = max(1, min($totalPages, (int)($_GET['page'] ?? 1)));
    $projects = array_slice($filtered, ($currentPage - 1) * $perPage, $perPage);
    foreach ($all as $p) {
        foreach (array_keys($distinctOptions) as $col) {
            if ($col === 'category') continue;
            $val = trim((string)($p[$col] ?? ''));
            if ($val !== '' && !in_array($val, $distinctOptions[$col], true)) {
                $distinctOptions[$col][] = $val;
            }
        }
    }
    foreach ($distinctOptions as &$opts) { sort($opts); }
    unset($opts);
}

$notesMap = [
    'Kufr-Manda Intermediate School' => ['Education · Architecture', 'Contemporary intermediate school designed by De-iDEA Labs integrating daylight-filled learning courtyards and adaptive spatial tectonics.'],
    "Mazr'Aa Intermediate School" => ['Education · Architecture', 'Educational campus in Mazra\'a balancing civic presence, climate-responsive shading, and collaborative student spaces.'],
    'The Centre for Pedagogy' => ['Education · Cultural', 'The Centre for Pedagogical Development in Tamra — a flexible hub for teacher training, workshops, and educational innovation.'],
    "Mazra'a Village Hall" => ['Civic · Governance', 'Civic gathering hall and municipal centre for Mazra\'a, weaving local stone materiality with contemporary structural geometry.'],
    'Smart City.systems Residential' => ['Residential · Urban Design', 'Smart City.systems residential prototype exploring modular living, environmental performance, and computational urbanism.'],
    'Urban Design/ Master Planning' => ['Masterplans · Urban Design', 'Large-scale masterplanning and urban regeneration strategies connecting public realm, mobility, and ecological corridors.'],
    'Culture' => ['Culture · Civic', 'Cultural centres, theatres, and exhibition spaces designed by De-iDEA Labs across Haifa, Ibillin, and the region.'],
    'Education' => ['Education · Research', 'Schools and pedagogical centres engineered for collaborative learning, spatial clarity, and long-term adaptability.'],
    'Fair' => ['Exhibitions · Pavilions', 'Expo and fairground masterplans, including the Expo of Galilee, combining expressive structural canopies with fluid circulation.'],
    'Retail/ Restaurants' => ['Retail · Interior Architecture', 'Bespoke commercial, retail, and hospitality interiors such as BeautyMoon MiniMall crafted through parametric fabrication.'],
];

$heroImg = $projects[0]['image'] ?? '/media-deidea/projects/943383347b.jpg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Projects | <?= htmlspecialchars($c['site_title']) ?></title>
    <link rel="icon" href="/media-deidea/logo1.png" type="image/png">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="dark-page">
<?php include __DIR__ . '/../includes/site-header.php'; ?>

<main class="page-main" id="main-content">
    <!-- Unified Hero -->
    <section class="hero-band hero-thin">
        <img src="<?= htmlspecialchars($heroImg) ?>" alt="De-iDEA Labs Projects" class="hero-bg">
        <div class="hero-inner">
            <p class="tag" style="margin-bottom:0.75rem;">Portfolio</p>
            <h1 class="text-display-lg">De-iDEA Labs Projects</h1>
        </div>
    </section>

    <!-- Filter + Grid -->
    <section class="section-pad container">
        <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:1.5rem;margin-bottom:2.5rem;">
            <div>
                <h2 class="text-h1">Architecture, Urban Design &amp; Research</h2>
                <p style="margin-top:0.75rem;color:var(--fg-muted-warm);max-width:720px;" class="text-p">
                    Selected works across education, civic complexes, cultural centres, masterplanning, conservation, residential prototypes, and interior architecture.
                </p>
            </div>
            <span class="text-p-sm" style="color:var(--fg-muted-warm);"><?= $totalProjects ?> Projects · Page <?= $currentPage ?> of <?= $totalPages ?></span>
        </div>

        <!-- Category Filter Pills (replace dropdowns) -->
        <form method="get" action="/projects" id="projectFilters" style="display:flex;flex-wrap:wrap;gap:0.5rem;margin-bottom:2.25rem;padding:1rem;background:var(--bg-elevated);border:1px solid var(--divider-zinc);">
            <?php
            $filterGroups = [
                ['category', 'Category', $filterMap['category'], $distinctOptions['category']],
                ['status', 'Construction Status', $filterMap['construction_status'], $distinctOptions['construction_status']],
                ['country', 'Country', $filterMap['country'], $distinctOptions['country']],
                ['region', 'Region', $filterMap['region'], $distinctOptions['region']],
            ];
            foreach ($filterGroups as [$name, $label, $selectedVal, $opts]):
                if (empty($opts)) continue;
            ?>
            <div class="filter-group" style="display:flex;flex-wrap:wrap;gap:0.35rem;align-items:center;">
                <label style="font-size:0.65rem;text-transform:uppercase;letter-spacing:0.1em;color:var(--fg-muted);margin-right:0.5rem;white-space:nowrap;"><?= htmlspecialchars($label) ?>:</label>
                <div class="filter-pills" style="display:flex;flex-wrap:wrap;gap:0.35rem;">
                    <button type="button" class="filter-pill <?= $selectedVal === '' ? 'active' : '' ?>" data-filter="<?= htmlspecialchars($name) ?>" data-value="" style="padding:0.4rem 0.85rem;border:1px solid <?= $selectedVal === '' ? 'var(--fg-light)' : 'var(--border-medium)' ?>;background:<?= $selectedVal === '' ? 'var(--fg-light)' : 'transparent' ?>;color:<?= $selectedVal === '' ? 'var(--bg-dark)' : 'var(--fg-light)' ?>;font-size:0.7rem;text-transform:uppercase;letter-spacing:0.06em;cursor:pointer;transition:all var(--duration-fast);border-radius:0;">All</button>
                    <?php foreach ($opts as $opt): ?>
                        <button type="button" class="filter-pill <?= $selectedVal === $opt ? 'active' : '' ?>" data-filter="<?= htmlspecialchars($name) ?>" data-value="<?= htmlspecialchars($opt) ?>" style="padding:0.4rem 0.85rem;border:1px solid <?= $selectedVal === $opt ? 'var(--fg-light)' : 'var(--border-medium)' ?>;background:<?= $selectedVal === $opt ? 'var(--fg-light)' : 'transparent' ?>;color:<?= $selectedVal === $opt ? 'var(--bg-dark)' : 'var(--fg-light)' ?>;font-size:0.7rem;text-transform:uppercase;letter-spacing:0.06em;cursor:pointer;transition:all var(--duration-fast);border-radius:0;white-space:nowrap;"><?= htmlspecialchars($opt) ?></button>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>

            <?php if (array_filter($filterMap)): ?>
                <button type="button" id="clearFilters" class="btn-link" style="margin-left:auto;color:var(--fg-light);border-color:var(--border-medium);">Clear All</button>
            <?php endif; ?>

            <!-- Hidden inputs for form submission -->
            <?php foreach ($filterMap as $k => $v): ?>
                <?php if ($v !== ''): ?>
                    <input type="hidden" name="<?= htmlspecialchars($k) ?>" value="<?= htmlspecialchars($v) ?>">
                <?php endif; ?>
            <?php endforeach; ?>
        </form>

        <?php if (empty($projects)): ?>
            <div style="padding:3rem;background:var(--bg-elevated);border:1px solid var(--divider-zinc);color:var(--fg-muted-warm);text-align:center;">
                No projects match the selected filters. <a href="/projects" style="color:var(--fg-light);text-decoration:underline;">Reset filters</a>
            </div>
        <?php else: ?>
        <div class="grid-auto-fill" style="--gap:3rem 1.5rem;">
            <?php foreach ($projects as $p):
                $title = (string)($p['title'] ?? '');
                $slug = (string)($p['slug'] ?? trim((string)preg_replace('/[^a-z0-9]+/', '-', strtolower($title)), '-'));
                $tagLine = trim((string)($p['expertise'] ?? '')) ?: 'Architecture';
                $noteText = (string)($p['description'] ?? ($notesMap[$title][1] ?? ($title . ' — architectural and design project by De-iDEA Labs | [B.E.A.D].')));
            ?>
                <a href="/projects/<?= htmlspecialchars($slug) ?>" class="media-card" style="text-decoration:none;">
                    <div class="card-media">
                        <img src="<?= htmlspecialchars((string)$p['image']) ?>" alt="<?= htmlspecialchars($title) ?>" loading="lazy">
                    </div>
                    <div class="card-content">
                        <p class="tag" style="color:var(--fg-muted);margin:0;font-size:0.72rem;"><?php echo htmlspecialchars($tagLine); ?></p>
                        <h3 class="text-p" style="color:var(--fg-light);font-weight:400;line-height:1.25;margin-top:0.35rem;"><?php echo htmlspecialchars($title); ?></h3>
                        <p class="text-p-sm" style="color:var(--fg-muted-warm);line-height:1.5;"><?php echo htmlspecialchars($noteText); ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <nav aria-label="Projects pagination" style="display:flex;justify-content:center;align-items:center;gap:0.5rem;margin-top:3rem;padding-top:2rem;border-top:1px solid var(--border-light);">
            <?php if ($currentPage > 1): ?>
                <a href="/projects?page=<?= $currentPage - 1 ?>&<?= http_build_query(array_filter($filterMap)) ?>" class="btn-secondary" style="color:var(--fg-light);border-color:var(--border-medium);font-size:0.85rem;padding-bottom:0.2rem;">Previous</a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="/projects?page=<?= $i ?>&<?= http_build_query(array_filter($filterMap)) ?>" style="padding:0.6rem 0.95rem;border:1px solid <?= $i === $currentPage ? 'var(--fg-light)' : 'var(--border-medium)' ?>;background:<?= $i === $currentPage ? 'var(--fg-light)' : 'transparent' ?>;color:<?= $i === $currentPage ? 'var(--bg-dark)' : 'var(--fg-light)' ?>;text-decoration:none;font-size:0.85rem;transition:all var(--duration-fast);"><?= $i ?></a>
            <?php endfor; ?>
            <?php if ($currentPage < $totalPages): ?>
                <a href="/projects?page=<?= $currentPage + 1 ?>&<?= http_build_query(array_filter($filterMap)) ?>" class="btn-secondary" style="color:var(--fg-light);border-color:var(--border-medium);font-size:0.85rem;padding-bottom:0.2rem;">Next</a>
            <?php endif; ?>
        </nav>
        <?php endif; ?>
    </section>
</main>

<script>
(function () {
    const form = document.getElementById('projectFilters');
    const clearBtn = document.getElementById('clearFilters');
    const pills = form.querySelectorAll('.filter-pill');
    const hiddenInputs = {};

    // Track selected values
    const selected = {};
    document.querySelectorAll('input[type="hidden"][name]').forEach(input => {
        if (input.value) selected[input.name] = input.value;
    });

    pills.forEach(pill => {
        pill.addEventListener('click', function () {
            const filter = this.dataset.filter;
            const value = this.dataset.value;

            // Update selection
            if (value === '') {
                delete selected[filter];
            } else {
                selected[filter] = value;
            }

            // Update UI
            form.querySelectorAll(`[data-filter="${filter}"]`).forEach(p => {
                const isActive = (value === '' && p.dataset.value === '') || p.dataset.value === value;
                p.classList.toggle('active', isActive);
                p.style.borderColor = isActive ? 'var(--fg-light)' : 'var(--border-medium)';
                p.style.background = isActive ? 'var(--fg-light)' : 'transparent';
                p.style.color = isActive ? 'var(--bg-dark)' : 'var(--fg-light)';
            });

            // Update hidden inputs
            Object.keys(selected).forEach(key => {
                let input = form.querySelector(`input[name="${key}"]`);
                if (!input) {
                    input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = key;
                    form.appendChild(input);
                }
                input.value = selected[key];
            });
            // Remove hidden inputs for cleared filters
            const allFilterNames = ['expertise', 'typology', 'status', 'country', 'region'];
            allFilterNames.forEach(key => {
                if (!selected[key]) {
                    const input = form.querySelector(`input[name="${key}"]`);
                    if (input) input.remove();
                }
            });

            // Show/hide clear button
            if (clearBtn) clearBtn.style.display = Object.keys(selected).length ? 'inline-flex' : 'none';
        });
    });

    if (clearBtn) {
        clearBtn.addEventListener('click', function () {
            selected.expertise = '';
            selected.typology = '';
            selected.status = '';
            selected.country = '';
            selected.region = '';
            pills.forEach(pill => {
                const isAll = pill.dataset.value === '';
                pill.classList.toggle('active', isAll);
                pill.style.borderColor = isAll ? 'var(--fg-light)' : 'var(--border-medium)';
                pill.style.background = isAll ? 'var(--fg-light)' : 'transparent';
                pill.style.color = isAll ? 'var(--bg-dark)' : 'var(--fg-light)';
            });
            form.querySelectorAll('input[type="hidden"]').forEach(i => i.remove());
            clearBtn.style.display = 'none';
        });
    }

    // Submit form on filter change
    form.addEventListener('change', () => form.submit());
    // Also submit on pill click (for better UX)
    pills.forEach(pill => {
        pill.addEventListener('click', () => {
            // Small delay to let UI update
            setTimeout(() => form.submit(), 50);
        });
    });
})();
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
