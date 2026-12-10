<?php
// Datos de conexión (por defecto para XAMPP local; cámbialos si subes a InfinityFree)
$host = "localhost";
$bd   = "safe_place";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$bd;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión con la base de datos.");
}
