<?php
require_once "../includes/auth.php";
require_once "../includes/header.php";
?>

<div class="card shadow-sm p-4">
    <h2 class="mb-4">Nuevo Libro</h2>

    <form action="store.php" method="POST">
        <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text" name="titulo" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Autor</label>
            <input type="text" name="autor" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Año</label>
            <input type="number" name="anio" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</div>

<?php require_once "../includes/footer.php"; ?>