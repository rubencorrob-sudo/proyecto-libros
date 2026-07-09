<?php
require_once "../includes/auth.php";
require_once "../config/database.php";
require_once "../includes/header.php";

$id = $_GET["id"] ?? null;

if (!$id) {
    die("ID no válido.");
}

try {
    $stmt = $pdo->prepare("
        SELECT * FROM libros
        WHERE id = :id AND usuario_id = :usuario_id
        LIMIT 1
    ");
    $stmt->execute([
        ":id" => $id,
        ":usuario_id" => $_SESSION["user_id"]
    ]);

    $libro = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$libro) {
        die("Libro no encontrado.");
    }
} catch (PDOException $e) {
    die("Error al consultar libro: " . htmlspecialchars($e->getMessage()));
}
?>

<div class="card shadow-sm p-4">
    <h2 class="mb-4">Editar Libro</h2>

    <form action="update.php" method="POST">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($libro["id"]); ?>">

        <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text" name="titulo" class="form-control" required
                   value="<?php echo htmlspecialchars($libro["titulo"]); ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Autor</label>
            <input type="text" name="autor" class="form-control" required
                   value="<?php echo htmlspecialchars($libro["autor"]); ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Año</label>
            <input type="number" name="anio" class="form-control" required
                   value="<?php echo htmlspecialchars($libro["anio"]); ?>">
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</div>

<?php require_once "../includes/footer.php"; ?>