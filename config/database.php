<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

$host = "TU_HOST_MYSQL_DE_INFINITYFREE";
$db   = "TU_NOMBRE_BD";
$user = "TU_USUARIO_BD";
$pass = "TU_PASSWORD_BD";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}