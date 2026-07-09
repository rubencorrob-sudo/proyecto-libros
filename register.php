<?php
require_once "config/database.php";
require_once "includes/header.php";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $nombre = trim($_POST["nombre"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if(!$nombre || !$correo || !$password){
        echo "<div class='alert alert-danger'>Todos los campos son obligatorios</div>";
    } elseif(!filter_var($correo, FILTER_VALIDATE_EMAIL)){
        echo "<div class='alert alert-danger'>Correo no válido</div>";
    } else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("
                INSERT INTO usuarios(nombre, correo, password)
                VALUES(:nombre, :correo, :password)
            ");

            $stmt->execute([
                ":nombre" => $nombre,
                ":correo" => $correo,
                ":password" => $hash
            ]);

            echo "<div class='alert alert-success'>Usuario registrado correctamente</div>";
        } catch (PDOException $e) {
            echo "<div class='alert alert-danger'>Error al registrar: " . htmlspecialchars($e->getMessage()) . "</div>";
        }
    }
}
?>

<h2 class="mb-4 text-center">Registro de Usuario</h2>

<form method="POST" class="card p-4 shadow-sm">
    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Correo</label>
        <input type="email" name="correo" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Contraseña</label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary w-100">Registrarse</button>

    <div class="text-center mt-3">
        <a href="login.php">Ir al login</a>
    </div>
</form>

<?php require_once "includes/footer.php"; ?>