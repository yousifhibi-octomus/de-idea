<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/database.php';
try {
    $pdo = get_db();
    $rows = $pdo->query('SELECT slug, title, category, expertise, typology, construction_status, country, region, city, image, description FROM projects ORDER BY sort_order ASC, id ASC')->fetchAll();
    echo json_encode(['projects' => $rows], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    $d = is_file(__DIR__ . '/data/deidea.json') ? json_decode((string)file_get_contents(__DIR__ . '/data/deidea.json'), true) : [];
    echo json_encode(['projects' => $d['projects'] ?? []], JSON_UNESCAPED_UNICODE);
}
