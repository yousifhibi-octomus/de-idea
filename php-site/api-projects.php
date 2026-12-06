<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/src/autoload.php';

use Deidea\Repository\ProjectRepository;

$repo = new ProjectRepository();
echo json_encode(['projects' => $repo->findAll()], JSON_UNESCAPED_UNICODE);
