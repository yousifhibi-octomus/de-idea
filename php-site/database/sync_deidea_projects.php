<?php
/**
 * Scrape all real projects from https://www.deidea.net/ and sync into MySQL deidea_db.projects.
 */
require_once __DIR__ . '/../config/database.php';

function fetch_url(string $url): string
{
    $ctx = stream_context_create([
        'http' => [
            'timeout' => 15,
            'header' => "User-Agent: Mozilla/5.0\r\n",
        ],
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
        ],
    ]);
    return (string)@file_get_contents($url, false, $ctx);
}

function download_img(string $url, string $destDir): string
{
    if ($url === '') return '';
    if (!is_dir($destDir)) {
        mkdir($destDir, 0777, true);
    }
    $ext = strtolower(pathinfo((string)parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
        $ext = 'jpg';
    }
    $filename = substr(md5($url), 0, 10) . '.' . $ext;
    $localPath = $destDir . DIRECTORY_SEPARATOR . $filename;
    if (!is_file($localPath) || filesize($localPath) < 100) {
        $data = fetch_url($url);
        if ($data !== '' && strlen($data) > 100) {
            file_put_contents($localPath, $data);
        } else {
            return '';
        }
    }
    return '/media-deidea/projects/' . $filename;
}

$mediaDir = __DIR__ . '/../media-deidea/projects';
$catHtml = fetch_url('https://www.deidea.net/projects/');
preg_match_all('#href="(https?://(?:www\.)?deidea\.net/projects/[^"]+)"#i', $catHtml, $catMatches);
$catUrls = array_values(array_unique($catMatches[1] ?? []));

$projectUrls = [];
$homeHtml = fetch_url('https://www.deidea.net/');
if (preg_match_all('#href="(https?://(?:www\.)?deidea\.net/project/[^"]+)"#i', $homeHtml, $hm)) {
    foreach ($hm[1] as $u) {
        $projectUrls[$u] = 'Architecture';
    }
}

foreach ($catUrls as $cUrl) {
    $slugPart = trim((string)basename((string)parse_url($cUrl, PHP_URL_PATH)), '/');
    $catLabel = ucwords(str_replace('-', ' ', $slugPart));
    $html = fetch_url($cUrl);
    if (preg_match_all('#href="(https?://(?:www\.)?deidea\.net/project/[^"]+)"#i', $html, $pm)) {
        foreach ($pm[1] as $u) {
            if (!isset($projectUrls[$u])) {
                $projectUrls[$u] = $catLabel;
            }
        }
    }
}

echo 'Found ' . count($projectUrls) . " unique projects on deidea.net.\n";

$pdo = get_db();
$pdo->exec('TRUNCATE TABLE projects');

$stmt = $pdo->prepare(
    'INSERT INTO projects (slug, title, category, expertise, typology, construction_status, country, region, city, client, project_date, image, gallery_json, description, note, is_featured, sort_order)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
);

$idx = 0;
foreach ($projectUrls as $pUrl => $typology) {
    $html = fetch_url($pUrl);
    if ($html === '') continue;

    $slug = trim((string)basename((string)parse_url($pUrl, PHP_URL_PATH)), '/');

    $title = $slug;
    if (preg_match('#<h1[^>]*>(.*?)</h1>#is', $html, $tm)) {
        $title = trim(html_entity_decode(strip_tags($tm[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    } elseif (preg_match('#<title>(.*?)</title>#is', $html, $tm)) {
        $title = trim(explode(':', html_entity_decode(strip_tags($tm[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'))[0]);
    }
    if ($title === '' || stripos($title, 'Page not found') !== false) continue;

    // Extract images
    $gallery = [];
    if (preg_match_all('#(?:src|href)="(https?://(?:www\.)?deidea\.net/wp-content/uploads/[^"]+\.(?:jpg|jpeg|png|webp))"#i', $html, $im)) {
        foreach (array_unique($im[1]) as $imgUrl) {
            if (stripos($imgUrl, 'logo') !== false || stripos($imgUrl, 'icon') !== false) continue;
            $local = download_img($imgUrl, $mediaDir);
            if ($local !== '') {
                $gallery[] = $local;
            }
            if (count($gallery) >= 10) break;
        }
    }
    $cover = $gallery[0] ?? '/media-deidea/projects/943383347b.jpg';

    // Extract description paragraphs
    $desc = '';
    if (preg_match_all('#<p[^>]*>(.*?)</p>#is', $html, $pm)) {
        $chunks = [];
        foreach ($pm[1] as $rawP) {
            $txt = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($rawP), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
            if (strlen($txt) > 35 && stripos($txt, 'All rights reserved') === false) {
                $chunks[] = $txt;
            }
        }
        $desc = implode("\n\n", array_slice($chunks, 0, 3));
    }
    if ($desc === '') {
        $desc = $title . ' — architectural and design project by De-iDEA Labs | [B.E.A.D].';
    }

    $city = 'Haifa / London';
    if (preg_match('#Location\s*:?\s*</[^>]+>\s*([^<]+)#i', $html, $lm)) {
        $city = trim(html_entity_decode($lm[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }
    $client = 'De-iDEA Labs Client';
    if (preg_match('#Client\s*:?\s*</[^>]+>\s*([^<]+)#i', $html, $cm)) {
        $client = trim(html_entity_decode($cm[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }
    $pDate = '2012–2026';
    if (preg_match('#(?:Design\s*Year|Date)\s*:?\s*</[^>]+>\s*([^<]+)#i', $html, $dm)) {
        $pDate = trim(html_entity_decode($dm[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    $country = (stripos($city, 'London') !== false || stripos($title, 'London') !== false) ? 'United Kingdom' : 'Israel';
    $region = $country === 'United Kingdom' ? 'Europe' : 'Middle East';
    $expertise = (stripos($typology, 'Urban') !== false) ? 'Urban Design' : ((stripos($typology, 'Interior') !== false || stripos($typology, 'Retail') !== false) ? 'Interior' : 'Architecture');

    $idx++;
    $stmt->execute([
        $slug,
        $title,
        $typology,
        $expertise,
        $typology,
        'Complete',
        $country,
        $region,
        $city,
        $client,
        $pDate,
        $cover,
        json_encode($gallery, JSON_UNESCAPED_UNICODE),
        $desc,
        $desc,
        $idx <= 6 ? 1 : 0,
        $idx,
    ]);
    echo "  [{$idx}] {$title} ({$slug}) - " . count($gallery) . " imgs\n";
}
echo "Synced {$idx} projects to MySQL.\n";
