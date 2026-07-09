<?php
require_once "includes/auth.php";
require_once "includes/header.php";
?>
<?php
require_once "includes/auth.php";
require_once "config/database.php";
require_once "includes/header.php";
?>

<div class="row mt-4">

<div class="col-md-4">
<div class="card shadow border-0">
<div class="card-body text-center">
<h5>Total Libros</h5>
<div class="col-md-4">
<div class="card shadow border-0">
<div class="card-body text-center">
<h5>Total Libros</h5>
<h2 class="text-primary">
<?php
$stmt = $pdo->prepare("SELECT COUNT(*) FROM libros WHERE usuario_id=:id");
$stmt->execute(["id"=>$_SESSION["user_id"]]);
echo $stmt->fetchColumn();
?>
</h2>
</div>
</div>
</div>
<h2 class="text-primary">
<?php
$stmt = $pdo->prepare("SELECT COUNT(*) FROM libros WHERE usuario_id=:id");
$stmt->execute(["id"=>$_SESSION["user_id"]]);
echo $stmt->fetchColumn();
?>
</h2>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow border-0">
<div class="card-body text-center">
<h5>Usuario</h5>
<h4 class="text-success">
<?php echo $_SESSION["user_nombre"]; ?>
</h4>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow border-0">
<div class="card-body text-center">
<a href="/books/create.php" class="btn btn-primary">
Agregar Libro
</a>
</div>
</div>
</div>

</div>

<?php require_once "includes/footer.php"; ?>