<?php
// includes/db_connect.php
$host = '127.0.0.1';
$dbname = 'dolphin_crm';
$username = 'root'; // Default XAMPP username
$password = '';     // Default XAMPP password is blank

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Database Connection failed: " . $e->getMessage());
}
?>