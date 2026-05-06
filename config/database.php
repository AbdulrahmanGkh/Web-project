<?php
/* =========================================================================
 * Database connection
 * -------------------------------------------------------------------------
 * Adjust these credentials to match your local server (MAMP, XAMPP, ...).
 * After editing, no other file needs to change.
 * ========================================================================= */

$DB_HOST = '127.0.0.1';
$DB_PORT = '3306';        // MAMP often uses 8889. Change if needed.
$DB_NAME = 'discover_saudi';
$DB_USER = 'root';
$DB_PASS = '';             // XAMPP default is empty

try {
    $dsn = "mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};charset=utf8mb4";
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $ex) {
    http_response_code(500);
    die('فشل الاتصال بقاعدة البيانات: ' . htmlspecialchars($ex->getMessage(), ENT_QUOTES, 'UTF-8'));
}
