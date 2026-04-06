<?php
// Database configuration file

$host = "localhost";      // Server name
$user = "root";           // Default MySQL user
$password = "";           // Default password (empty for XAMPP)
$dbname = "dbobias";      // Database name

// Data Source Name (DSN)
$dsn = "mysql:host={$host};dbname={$dbname}";

try {
    // Create PDO connection
    $pdo = new PDO($dsn, $user, $password);

    // Set error mode to exception for debugging
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Successfully connected to database!";
} catch (PDOException $e) {
    // Show error if connection fails
    echo "Connection failed: " . $e->getMessage();
}
?>