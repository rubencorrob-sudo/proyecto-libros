<?php
require_once "../includes/auth.php";
require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST["id"] ?? null;
    $titulo = trim($_POST["titulo"] ?? "");
    $autor = trim($_POST["autor"] ?? "");
    $anio = trim($_POST["anio"] ?? "");

    if (!$id || $titulo === "" || $autor === "" || $anio === "") {
        die("Datos incompletos.");
    }

    try {
        $stmt = $pdo->prepare("
            UPDATE libros
            SET titulo = :titulo,
                autor = :autor,
                anio = :anio,
                fecha_actualizacion = CURRENT_TIMESTAMP
            WHERE id = :id AND usuario_id = :usuario_id
        ");

        $stmt->execute([
            ":titulo" => $titulo,
            ":autor" => $autor,
            ":anio" => $anio,
            ":id" => $id,
            ":usuario_id" => $_SESSION["user_id"]
        ]);

        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        die("Error al actualizar libro: " . htmlspecialchars($e->getMessage()));
    }
}

header("Location: index.php");
exit;