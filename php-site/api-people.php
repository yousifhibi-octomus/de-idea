<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/src/autoload.php';

use Deidea\Repository\TeamRepository;

$repo = new TeamRepository();
echo json_encode(['team' => $repo->findAll()], JSON_UNESCAPED_UNICODE);
