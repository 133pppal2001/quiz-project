<?php
// db.php - put this in your project root and update credentials
$host = "localhost";        // or your DB host
$dbname = "your_database";  // change to your DB name
$username = "your_user";    // change to your DB username
$password = "your_pass";    // change to your DB password

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, $options);
} catch (PDOException $e) {
    // In production, do not echo detailed errors
    die("Database connection failed: " . $e->getMessage());
}
