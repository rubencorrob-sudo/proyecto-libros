<?php
session_start();
require_once "config/database.php";
require_once "includes/header.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = trim($_POST["correo"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if (!$correo || !$password) {
        echo "<div class='alert alert-danger'>Todos los campos son obligatorios</div>";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        echo "<div class='alert alert-danger'>Correo no válido</div>";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE correo = :correo LIMIT 1");
            $stmt->execute([":correo" => $correo]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($usuario && password_verify($password, $usuario["password"])) {
                $_SESSION["user_id"] = $usuario["id"];
                $_SESSION["user_nombre"] = $usuario["nombre"];
                $_SESSION["user_correo"] = $usuario["correo"];

                header("Location: dashboard.php");
                exit;
            } else {
                echo "<div class='alert alert-danger'>Credenciales incorrectas</div>";
            }
        } catch (PDOException $e) {
            echo "<div class='alert alert-danger'>Error en login: " . htmlspecialchars($e->getMessage()) . "</div>";
        }
    }
}
?>

<h2 class="mb-4 text-center">Iniciar Sesión</h2>

<form method="POST" class="card p-4 shadow-sm">
    <div class="mb-3">
        <label class="form-label">Correo</label>
        <input type="email" name="correo" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Contraseña</label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success w-100">Ingresar</button>

    <div class="text-center mt-3">
        <a href="register.php">Crear cuenta</a>
    </div>
</form>

<?php require_once "includes/footer.php"; ?>