<?php
/**
 * De-iDEA Labs PHP homepage entrypoint.
 */
require_once __DIR__ . '/includes/overrides.php';
header('Content-Type: text/html; charset=UTF-8');

$html = (string)file_get_contents(__DIR__ . '/includes/exact_page.html');
echo apply_site_overrides($html);
