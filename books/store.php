<?php
require_once "../includes/auth.php";
require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titulo = trim($_POST["titulo"] ?? "");
    $autor = trim($_POST["autor"] ?? "");
    $anio = trim($_POST["anio"] ?? "");

    if ($titulo === "" || $autor === "" || $anio === "") {
        die("Todos los campos son obligatorios.");
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO libros (titulo, autor, anio, usuario_id)
            VALUES (:titulo, :autor, :anio, :usuario_id)
        ");

        $stmt->execute([
            ":titulo" => $titulo,
            ":autor" => $autor,
            ":anio" => $anio,
            ":usuario_id" => $_SESSION["user_id"]
        ]);

        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        die("Error al guardar libro: " . htmlspecialchars($e->getMessage()));
    }
}

header("Location: index.php");
exit;