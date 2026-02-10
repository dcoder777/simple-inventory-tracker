<?php
require_once __DIR__ . '/../config/config.php';

/**
 * Creates and returns a reusable MySQLi connection.
 */
function db(): mysqli
{
    static $connection;

    if ($connection instanceof mysqli) {
        return $connection;
    }

    $connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, (int) DB_PORT);

    if ($connection->connect_errno) {
        http_response_code(500);
        exit('Database connection failed. Please check config/config.php');
    }

    $connection->set_charset('utf8mb4');
    return $connection;
}
