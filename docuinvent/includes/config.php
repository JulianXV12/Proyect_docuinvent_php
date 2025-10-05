<?php
// includes/config.php
$DB_HOST = '127.0.0.1';
$DB_NAME = 'docuinventsolutions';
$DB_USER = 'root';
$DB_PASS = ''; // si tu XAMPP no tiene pass para root deja vacío

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (Exception $e) {
    die('Error DB: ' . $e->getMessage());
}
