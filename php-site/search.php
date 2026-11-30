<?php
$deideaFile = __DIR__ . '/data/deidea.json';
$raw = is_file($deideaFile) ? (json_decode((string)file_get_contents($deideaFile), true) ?: []) : [];
$data = [
    'news' => is_array($raw['news'] ?? null) ? $raw['news'] : [],
    'expertise' => is_array($raw['expertise'] ?? null) ? $raw['expertise'] : [],
];
$keyword = trim($_GET['keyword'] ?? '');
$results = [];

if ($keyword !== '') {
    $q = mb_strtolower($keyword);
    foreach ($data['news'] as $item) {
        if (str_contains(mb_strtolower($item['title']), $q) || str_contains(mb_strtolower($item['tag']), $q)) {
            $results[] = ['type' => 'News', 'title' => $item['title'], 'meta' => $item['date'], 'image' => $item['image'], 'href' => $item['href']];
        }
    }
    foreach ($data['expertise'] as $exp) {
        if (str_contains(mb_strtolower($exp['title']), $q)) {
            $results[] = ['type' => 'Expertise', 'title' => $exp['title'], 'meta' => 'Expertise', 'image' => $exp['image'], 'href' => $exp['href']];
        }
    }
}

$pageTitle = ($keyword !== '' ? "Search: $keyword | " : 'Search | ') . 'De-iDEA Labs';
require __DIR__ . '/includes/header.php';
?>

<main id="main-content" class="page-wrapper search-page">
    <section class="module pt-large pb-large">
        <div class="container">
            <p class="tag text-p-sm">Search</p>
            <h1 class="text-h1">Search De-iDEA</h1>
            <form action="/search.php" method="get" class="search-page-form">
                <input type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>" placeholder="Search news or expertise..." class="search-page-input">
                <button type="submit" class="button-secondary">
                    <span>Search</span>
                    <span class="arrow"><?= $arrowSvg ?></span>
                </button>
            </form>

            <?php if ($keyword !== ''): ?>
                <p class="text-p search-count"><?= count($results) ?> result(s) for "<?= htmlspecialchars($keyword) ?>"</p>
                <div class="expertise-grid">
                    <?php foreach ($results as $r): ?>
                        <a href="<?= htmlspecialchars($r['href']) ?>" class="expertise-card">
                            <div class="expertise-media">
                                <img src="<?= htmlspecialchars($r['image']) ?>" alt="<?= htmlspecialchars($r['title']) ?>" loading="lazy">
                            </div>
                            <div class="expertise-meta">
                                <span class="tag text-p-sm"><?= htmlspecialchars($r['type']) ?> &middot; <?= htmlspecialchars($r['meta']) ?></span>
                                <h2 class="text-h2"><?= htmlspecialchars($r['title']) ?></h2>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
