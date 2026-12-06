<?php
$h = json_decode((string)file_get_contents(__DIR__ . '/../../personal page.har'), true);
foreach ($h['log']['entries'] ?? [] as $e) {
    $m = (string)($e['response']['content']['mimeType'] ?? '');
    if (stripos($m, 'text/html') !== false) {
        $t = (string)($e['response']['content']['text'] ?? '');
        echo ($e['request']['url'] ?? '') . ' (' . strlen($t) . " bytes)\n";
        if (strlen($t) > 10000) {
            file_put_contents(__DIR__ . '/../includes/person_har.html', $t);
        }
    }
}
