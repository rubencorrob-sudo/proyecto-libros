<?php
require_once "../includes/auth.php";
require_once "../config/database.php";

$id = $_GET["id"] ?? null;

if (!$id) {
    die("ID no válido.");
}

try {
    $stmt = $pdo->prepare("
        DELETE FROM libros
        WHERE id = :id AND usuario_id = :usuario_id
    ");
    $stmt->execute([
        ":id" => $id,
        ":usuario_id" => $_SESSION["user_id"]
    ]);

    header("Location: index.php");
    exit;
} catch (PDOException $e) {
    die("Error al eliminar libro: " . htmlspecialchars($e->getMessage()));
}