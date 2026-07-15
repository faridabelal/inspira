<?php
date_default_timezone_set('America/Chicago');

$host = "YOUR_DB_HOST";
$dbname = "YOUR_DB_NAME";
$username = "YOUR_DB_USERNAME";
$password = "YOUR_DB_PASSWORD";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname",
        $username,
        $password
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("DB Connection failed.");
}
?>