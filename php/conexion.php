<?php
// Datos de conexión (por defecto para XAMPP local; cámbialos si subes a InfinityFree)
$host = "sql208.infinityfree.com";
$bd   = "if0_43407588_prevencion_bullying";
$user = "if0_43407588";
$pass = "Diaeli2009";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$bd;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión con la base de datos.");
}
