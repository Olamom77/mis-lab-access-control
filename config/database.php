<?php
// Railway MySQL variables are supported, with DB_* fallbacks for local development.
$dbHost = getenv('DB_HOST') ?: (getenv('MYSQLHOST') ?: 'localhost');
$dbName = getenv('DB_NAME') ?: (getenv('MYSQLDATABASE') ?: 'mis_lab_access');
$dbUser = getenv('DB_USER') ?: (getenv('MYSQLUSER') ?: 'root');
$dbPass = getenv('DB_PASS') ?: (getenv('MYSQLPASSWORD') ?: '');
$dbPort = getenv('DB_PORT') ?: (getenv('MYSQLPORT') ?: '3306');

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Database connection failed. Please check the database configuration.');
}