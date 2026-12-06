<?php
require_once __DIR__ . '/../src/autoload.php';

use Deidea\Database\Connection;

/**
 * Backward-compatible PDO accessor delegating to Connection::getInstance().
 */
function get_db(): PDO
{
    return Connection::getInstance();
}
