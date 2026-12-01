<?php
/**
 * Export a full JSON backup of all tables in MySQL deidea_db.
 */
require_once __DIR__ . '/../config/database.php';

$pdo = get_db();

$backup = [
    'exported_at' => date('c'),
    'database' => 'deidea_db',
    'tables' => [
        'site_settings' => $pdo->query('SELECT * FROM site_settings ORDER BY setting_key ASC')->fetchAll(),
        'offices' => $pdo->query('SELECT * FROM offices ORDER BY sort_order ASC, id ASC')->fetchAll(),
        'projects' => $pdo->query('SELECT * FROM projects ORDER BY sort_order ASC, id ASC')->fetchAll(),
        'team_members' => $pdo->query('SELECT * FROM team_members ORDER BY sort_order ASC, id ASC')->fetchAll(),
        'posts' => $pdo->query('SELECT * FROM posts ORDER BY sort_order ASC, id ASC')->fetchAll(),
        'contact_submissions' => $pdo->query('SELECT * FROM contact_submissions ORDER BY id DESC')->fetchAll(),
    ],
];

$outFile = __DIR__ . '/deidea_db_backup.json';
file_put_contents($outFile, json_encode($backup, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n");

foreach ($backup['tables'] as $tbl => $rows) {
    echo "  {$tbl}: " . count($rows) . " rows\n";
}
echo "Saved full backup to {$outFile}\n";
