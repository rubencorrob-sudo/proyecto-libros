<?php
require_once "../includes/auth.php";
require_once "../config/database.php";
require_once "../includes/header.php";

try {
    $stmt = $pdo->prepare("
        SELECT id, titulo, autor, anio, fecha_creacion
        FROM libros
        WHERE usuario_id = :usuario_id
        ORDER BY id DESC
    ");

    $stmt->execute([
        ":usuario_id" => $_SESSION["user_id"]
    ]);

    $libros = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error al listar libros: " . htmlspecialchars($e->getMessage()));
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Mis Libros</h2>
    <a href="create.php" class="btn btn-success">Nuevo Libro</a>
</div>
<table class="table table-hover table-striped align-middle">
    <thead class="table-primary">
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Autor</th>
            <th>Año</th>
            <th>Fecha creación</th>
            <th>Acciones</th>
        </tr>
    </thead>

<div class="card shadow-sm p-3">
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Año</th>
                    <th>Fecha creación</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($libros) > 0): ?>
                    <?php foreach ($libros as $libro): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($libro["id"]); ?></td>
                            <td><?php echo htmlspecialchars($libro["titulo"]); ?></td>
                            <td><?php echo htmlspecialchars($libro["autor"]); ?></td>
                            <td><?php echo htmlspecialchars($libro["anio"]); ?></td>
                            <td><?php echo htmlspecialchars($libro["fecha_creacion"]); ?></td>
                            <td>
                                <a href="create.php" class="btn btn-success">
<i class="fa fa-plus"></i> Nuevo Libro
</a>
                                <a href="edit.php?id=<?php echo $libro["id"]; ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="delete.php?id=<?php echo $libro["id"]; ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('¿Seguro que deseas eliminar este libro?');">
                                   Eliminar
                                </a>
                                <i class="fa fa-edit"></i>
                                <i class="fa fa-trash"></i>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center">No tienes libros registrados.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once "../includes/footer.php"; ?>