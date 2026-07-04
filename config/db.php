<?php
// config/db.php
// Central database connection (PDO) used by all pages:
// auth/login.php, auth/register.php, events/*.php
//
// Setup (phpMyAdmin):
// 1. Open phpMyAdmin (usually http://localhost/phpmyadmin)
// 2. Click "New" in the left sidebar -> name it "even_tracker" -> Create
//    (or just run database/schema.sql via the "Import" tab, which creates
//    the database AND the tables in one step, since schema.sql includes
//    the CREATE DATABASE statement)
// 3. Confirm the credentials below match your local MySQL setup
//    (XAMPP/WAMP default is user "root" with an empty password on port 3306)

// --- Connection settings ---
// Loaded from config.php (copy config.php.example -> config.php and edit it).
// config.php is gitignored so real credentials never get committed; if it's
// missing, fall back to typical phpMyAdmin/XAMPP defaults so the project
// still runs out of the box.
$configPath = __DIR__ . '/../config.php';
$config = file_exists($configPath) ? require $configPath : [];

$dbHost    = $config['db_host']    ?? '127.0.0.1';
$dbPort    = $config['db_port']    ?? '3306';
$dbName    = $config['db_name']    ?? 'even_tracker';
$dbUser    = $config['db_user']    ?? 'root';
$dbPass    = $config['db_pass']    ?? '';
$dbCharset = $config['db_charset'] ?? 'utf8mb4';

$dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset={$dbCharset}";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // throw exceptions on errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,          // return rows as associative arrays
    PDO::ATTR_EMULATE_PREPARES   => false,                     // use real prepared statements
];

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, $options);
} catch (PDOException $e) {
    // Never expose raw DB errors (credentials, schema info) to the user
    error_log('Database connection failed: ' . $e->getMessage());
    die('Something went wrong connecting to the database. Please try again later.');
}