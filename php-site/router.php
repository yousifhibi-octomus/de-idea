<?php
ini_set('display_errors', '0');

// Security headers — applied to every PHP-rendered response
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: no-referrer-when-downgrade');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
// Content-Security-Policy: restrictive but functional for this site
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline' https://fonts.googleapis.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://use.typekit.net; font-src 'self' https://fonts.gstatic.com https://use.typekit.net; img-src 'self' data: https:; connect-src 'self';");

/**
 * PHP built-in server router for De-iDEA Labs site.
 */
require_once __DIR__ . '/includes/overrides.php';

$uri = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($uri, PHP_URL_PATH) ?: '/';
$cleanPath = '/' . trim($path, '/');
if ($cleanPath !== '/') {
    $cleanPath = rtrim($cleanPath, '/');
}

// 1. Serve existing static files or direct PHP scripts (admin.php, search.php)
$decodedPath = urldecode($path);
if (preg_match('#(^|/|\\\\)\.\.(/|\\\\|$)#', $decodedPath)) {
    http_response_code(403);
    return true;
}
$isMediaRewrite = false;
if (str_starts_with($decodedPath, '/media-prod/zhweb-prod-media/media-deidea/')) {
    $decodedPath = substr($decodedPath, strlen('/media-prod/zhweb-prod-media'));
    $isMediaRewrite = true;
}
$fsPath = __DIR__ . str_replace('/', DIRECTORY_SEPARATOR, $decodedPath);
$real = realpath($fsPath);
$root = realpath(__DIR__);
$mediaRoot = realpath(__DIR__ . DIRECTORY_SEPARATOR . 'media-deidea');
if ($path !== '/' && $real !== false && $root !== false && is_file($real)) {
    if (!str_starts_with($real, $root . DIRECTORY_SEPARATOR)) {
        http_response_code(403);
        return true;
    }
    if ($isMediaRewrite) {
        if ($mediaRoot === false || !str_starts_with($real, $mediaRoot . DIRECTORY_SEPARATOR)) {
            http_response_code(403);
            return true;
        }
        $ext = strtolower(pathinfo($real, PATHINFO_EXTENSION));
        $mimes = ['png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'webp' => 'image/webp', 'svg' => 'image/svg+xml', 'bmp' => 'image/bmp', 'mp4' => 'video/mp4'];
        if (!isset($mimes[$ext])) {
            http_response_code(403);
            return true;
        }
        header('Content-Type: ' . $mimes[$ext]);
        readfile($real);
        return true;
    }
    if (php_sapi_name() !== 'cli-server' && str_ends_with(strtolower($real), '.php') && $real !== __FILE__) {
        require $real;
        return true;
    }
    return false;
}

$key = $cleanPath === '/' ? 'home' : str_replace('/', '__', ltrim($cleanPath, '/'));

// 2. Serve Next.js RSC payloads for client-side navigation (?_rsc=...)
if (isset($_GET['_rsc'])) {
    if (str_starts_with($cleanPath, '/projects/') || $cleanPath === '/about-us' || $cleanPath === '/people' || str_starts_with($cleanPath, '/people/') || $cleanPath === '/contact-us' || $cleanPath === '/news-events' || $cleanPath === '/awards' || $cleanPath === '/conferences' || $cleanPath === '/publications' || $cleanPath === '/privacy-policy' || $cleanPath === '/terms-of-use' || str_starts_with($cleanPath, '/media-hub/news/') || str_starts_with($cleanPath, '/media-hub/events/')) {
        http_response_code(404);
        return true;
    }
    $rscFile = __DIR__ . '/includes/rsc/' . $key . '.rsc';
    if (is_file($rscFile)) {
        header('Content-Type: text/x-component; charset=utf-8');
        header('Cache-Control: no-store, no-cache, must-revalidate');
        header('Vary: RSC, Next-Router-State-Tree, Next-Router-Prefetch, Next-Url');
        $rsc = (string)file_get_contents($rscFile);
        echo apply_site_overrides($rsc);
        return true;
    }
}

// 3. Legacy WordPress 301 Redirects
$redirects = [
    '/about' => '/about-us',
    '/contact' => '/contact-us',
    '/category/news-events' => '/news-events',
    '/category/awards' => '/awards',
    '/category/conferences' => '/conferences',
    '/category/publication' => '/publications',
    '/publication' => '/publications',
];
if (isset($redirects[$cleanPath])) {
    header('Location: ' . $redirects[$cleanPath], true, 301);
    return true;
}
if (str_starts_with($cleanPath, '/project/')) {
    $slug = substr($cleanPath, strlen('/project/'));
    header('Location: /projects/' . $slug, true, 301);
    return true;
}

// 4. Direct HTML routes
if ($cleanPath === '/') {
    header('Cache-Control: no-store, no-cache, must-revalidate');
    require __DIR__ . '/index.php';
    return true;
}

if ($cleanPath === '/about-us' && is_file(__DIR__ . '/pages/about.php')) {
    header('Cache-Control: no-store, no-cache, must-revalidate');
    require __DIR__ . '/pages/about.php';
    return true;
}

if ($cleanPath === '/people' && is_file(__DIR__ . '/pages/people.php')) {
    header('Cache-Control: no-store, no-cache, must-revalidate');
    require __DIR__ . '/pages/people.php';
    return true;
}

if (str_starts_with($cleanPath, '/people/') && is_file(__DIR__ . '/pages/person-detail.php')) {
    header('Cache-Control: no-store, no-cache, must-revalidate');
    require __DIR__ . '/pages/person-detail.php';
    return true;
}

if ($cleanPath === '/contact-us' && is_file(__DIR__ . '/pages/contact.php')) {
    header('Cache-Control: no-store, no-cache, must-revalidate');
    require __DIR__ . '/pages/contact.php';
    return true;
}

if ($cleanPath === '/disciplines' && is_file(__DIR__ . '/pages/disciplines.php')) {
    header('Cache-Control: no-store, no-cache, must-revalidate');
    require __DIR__ . '/pages/disciplines.php';
    return true;
}

$mediaCategories = [
    '/news-events' => 'news-events',
    '/awards' => 'awards',
    '/conferences' => 'conferences',
    '/publications' => 'publications',
    '/media-hub' => 'all',
];
if (isset($mediaCategories[$cleanPath]) && is_file(__DIR__ . '/pages/media-hub.php')) {
    $_GET['category'] = $_GET['category'] ?? $mediaCategories[$cleanPath];
    header('Cache-Control: no-store, no-cache, must-revalidate');
    require __DIR__ . '/pages/media-hub.php';
    return true;
}

if ($cleanPath === '/privacy-policy' && is_file(__DIR__ . '/pages/privacy-policy.php')) {
    header('Cache-Control: no-store, no-cache, must-revalidate');
    require __DIR__ . '/pages/privacy-policy.php';
    return true;
}

if ($cleanPath === '/terms-of-use' && is_file(__DIR__ . '/pages/terms-of-use.php')) {
    header('Cache-Control: no-store, no-cache, must-revalidate');
    require __DIR__ . '/pages/terms-of-use.php';
    return true;
}

if (str_starts_with($cleanPath, '/projects/') && is_file(__DIR__ . '/pages/project-detail.php')) {
    header('Cache-Control: no-store, no-cache, must-revalidate');
    require __DIR__ . '/pages/project-detail.php';
    return true;
}

if ((str_starts_with($cleanPath, '/media-hub/news/') || str_starts_with($cleanPath, '/media-hub/events/')) && is_file(__DIR__ . '/pages/media-detail.php')) {
    header('Cache-Control: no-store, no-cache, must-revalidate');
    require __DIR__ . '/pages/media-detail.php';
    return true;
}

$htmlFile = __DIR__ . '/includes/pages_html/' . $key . '.html';
if (is_file($htmlFile)) {
    header('Content-Type: text/html; charset=UTF-8');
    echo apply_site_overrides((string)file_get_contents($htmlFile));
    return true;
}

if (is_file(__DIR__ . '/includes/rsc/' . $key . '.rsc')) {
    // Serve the homepage shell but tell the browser it is at the target URL.
    // We ONLY set history.replaceState so Next.js hydrates for the correct route.
    // We do NOT click any link — that was the cause of infinite loops.
    ob_start();
    require __DIR__ . '/index.php';
    $html = (string)ob_get_clean();
    $targetJson = json_encode($cleanPath);
    // Inject BEFORE </head>: set the URL to the target path so Next.js router
    // believes it is on the right page and fetches the RSC for that path only once.
    $headShim = "<script>(function(){
    var t={$targetJson};
    // Prevent loop: if we are already at the target URL (e.g. after a redirect),
    // do nothing — Next.js will hydrate normally from its RSC fetch.
    if(location.pathname===t){return;}
    history.replaceState(null,'',t);
    })();</script></head>";
    $html = str_replace('</head>', $headShim, $html);
    echo $html;
    return true;
}

http_response_code(404);
echo '<!DOCTYPE html><html><head><title>404 | De-iDEA Labs</title></head><body style="font-family:sans-serif;padding:3rem;"><h1>Page not found</h1><p><a href="/">Back to Home</a></p></body></html>';
