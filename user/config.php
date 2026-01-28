<?php
// config.php
$DB_HOST = "localhost";
$DB_NAME = "blog_project";  // Your DB name
$DB_USER = "root";          // XAMPP default (change if needed)
$DB_PASS = "";              // XAMPP default (change if needed)

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    exit("DB Connection failed: " . $e->getMessage());
}
