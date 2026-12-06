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
        if (str_contains(mb_strtolower($item['title'] ?? ''), $q) || str_contains(mb_strtolower($item['tag'] ?? ''), $q)) {
            $results[] = ['type' => 'News', 'title' => $item['title'], 'meta' => $item['date'] ?? '', 'image' => $item['image'] ?? '', 'href' => $item['href'] ?? '#'];
        }
    }
    foreach ($data['expertise'] as $exp) {
        if (str_contains(mb_strtolower($exp['title'] ?? ''), $q)) {
            $results[] = ['type' => 'Expertise', 'title' => $exp['title'], 'meta' => 'Expertise', 'image' => $exp['image'] ?? '', 'href' => $exp['href'] ?? '#'];
        }
    }
}

$pageTitle = ($keyword !== '' ? "Search: $keyword | " : 'Search | ') . 'De-iDEA Labs';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="icon" href="/media-deidea/logo1.png" type="image/png">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="dark-page">
<?php include __DIR__ . '/includes/site-header.php'; ?>

<main id="main-content" class="page-wrapper search-page" style="padding-top:calc(var(--header-height) + 4rem);min-height:60vh;background:#0b0b0b;color:#fff;">
    <div class="container" style="max-width:760px;padding-inline:var(--gutter);">
        <p class="tag" style="margin-bottom:1.5rem;color:var(--fg-muted);">Search</p>
        <form method="get" action="/search.php" style="display:flex;gap:0.75rem;margin-bottom:3rem;">
            <label for="searchKeyword" class="sr-only">Search</label>
            <input type="text" id="searchKeyword" name="keyword" value="<?= htmlspecialchars($keyword) ?>" placeholder="Search projects, news, expertise..." autocomplete="off"
                style="flex:1;background:var(--bg-elevated);border:1px solid var(--divider-zinc);color:var(--fg-light);padding:0.75rem 1rem;font-size:0.95rem;outline:none;min-height:44px;">
            <button type="submit" class="btn-primary">Search</button>
        </form>

        <?php if ($keyword !== ''): ?>
            <p class="text-p-sm" style="color:var(--fg-muted);margin-bottom:2rem;" aria-live="polite"><?php echo count($results); ?> result<?php echo count($results) !== 1 ? 's' : ''; ?> for "<?php echo htmlspecialchars($keyword); ?>"</p>

            <?php if (empty($results)): ?>
                <p style="color:var(--fg-muted);padding:2rem 0;border:1px solid var(--border-light);text-align:center;">No results found. Try different keywords.</p>
            <?php else: ?>
                <ul style="list-style:none;display:flex;flex-direction:column;gap:1.25rem;" aria-label="Search results">
                    <?php foreach ($results as $r): ?>
                        <li>
                            <a href="<?= htmlspecialchars($r['href']) ?>" style="display:flex;align-items:center;gap:1.25rem;padding:1.25rem;background:var(--bg-elevated);border:1px solid var(--border-light);text-decoration:none;color:inherit;transition:border-color var(--duration-fast);min-height:60px;">
                                <span style="padding:0.2rem 0.6rem;font-size:0.68rem;text-transform:uppercase;letter-spacing:0.1em;color:var(--fg-light);border:1px solid var(--border-light);white-space:nowrap;"><?= htmlspecialchars($r['type']) ?></span>
                                <div>
                                    <p style="font-size:1.05rem;font-weight:400;margin:0 0 0.25rem;color:var(--fg-light);"><?= htmlspecialchars($r['title']) ?></p>
                                    <p style="font-size:0.82rem;color:var(--fg-muted);margin:0;"><?= htmlspecialchars($r['meta']) ?></p>
                                </div>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
