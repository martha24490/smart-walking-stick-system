<?php

/*
 * Local XAMPP: uses the values below by default.
 * Render: set DB_HOST, DB_PORT, DB_NAME, DB_USER and DB_PASS
 * in the Render Dashboard (Environment section).
 */

$host = getenv("DB_HOST") ?: "localhost";
$port = getenv("DB_PORT") ?: "3306";
$dbname = getenv("DB_NAME") ?: "smart_walking_stick";
$username = getenv("DB_USER") ?: "root";
$passwordEnv = getenv("DB_PASS");
$password = $passwordEnv === false ? "" : $passwordEnv;

$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    // Do not expose database credentials/errors to visitors.
    error_log("Database connection failed: " . $e->getMessage());
    http_response_code(500);
    die("Database connection failed. Please check the server logs.");
}

require_once __DIR__ . "/schema.php";
ensure_device_schema($pdo);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
