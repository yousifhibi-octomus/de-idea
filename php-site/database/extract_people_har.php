<?php
/**
 * Extract the exact ZHA /people HTML & hero media from people.har.
 */
$harPath = __DIR__ . '/../../people.har';
if (!is_file($harPath)) {
    exit("people.har not found\n");
}
$har = json_decode((string)file_get_contents($harPath), true);
$entries = $har['log']['entries'] ?? [];
echo "Entries in people.har: " . count($entries) . "\n";

$destMedia = __DIR__ . '/../media-deidea';
foreach ($entries as $i => $e) {
    $url = (string)($e['request']['url'] ?? '');
    $mime = strtolower((string)($e['response']['content']['mimeType'] ?? ''));
    $text = (string)($e['response']['content']['text'] ?? '');
    if ($text === '') continue;

    if (str_contains($mime, 'text/html') && str_contains($url, '/people')) {
        echo "Found HTML for {$url} (" . strlen($text) . " bytes)\n";
        file_put_contents(__DIR__ . '/../includes/people_har.html', $text);
    }
    if (str_contains($mime, 'video/') || str_contains($url, '.mp4')) {
        echo "Found video: {$url} ({$mime}, " . strlen($text) . " chars)\n";
    }
}
