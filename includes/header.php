<?php if(session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestor de Libros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/dashboard.php">
            📚 Gestor de Libros
        </a>

        <div class="ms-auto d-flex gap-2">
            <?php if(isset($_SESSION["user_id"])): ?>
                <a href="/dashboard.php" class="btn btn-light btn-sm">Dashboard</a>
                <a href="/books/index.php" class="btn btn-light btn-sm">Libros</a>
                <a href="/logout.php" class="btn btn-danger btn-sm">Salir</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<div class="container mt-5">