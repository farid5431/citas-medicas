<?php
session_start();
error_reporting(0);

$varsesion = $_SESSION['nombre'];
if ($varsesion == null || $varsesion == '') {
    header("Location: ../includes/_sesion/login.php");
    die();
}

include "../db.php";

if (!isset($_GET['id'])) {
    header("Location: ../views/especialidades.php");
    die();
}

$id = (int)$_GET['id'];

$consulta = "SELECT * FROM especialidades WHERE id = $id LIMIT 1";
$resultado = mysqli_query($conexion, $consulta);
$fila = mysqli_fetch_assoc($resultado);

if (!$fila) {
    header("Location: ../views/especialidades.php");
    die();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Especialidad</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>

<body>
<div class="container mt-5">
    <div class="card">
        <div class="card-header bg-dark text-white">
            <h4>Editar Especialidad / Tipo de Atención</h4>
        </div>

        <div class="card-body">
            <form action="../controlador/controlador.php" method="POST">
                <input type="hidden" name="accion" value="editar_esp">
                <input type="hidden" name="id" value="<?php echo $fila['id']; ?>">

                <div class="form-group">
                    <label for="nombre">Nombre de la Especialidad</label>
                    <input type="text"
                           id="nombre"
                           name="nombre"
                           class="form-control"
                           value="<?php echo htmlspecialchars($fila['nombre']); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label for="precio">Precio (S/)</label>
                    <input type="number"
                           id="precio"
                           name="precio"
                           class="form-control"
                           value="<?php echo number_format((float)$fila['precio'], 2, '.', ''); ?>"
                           step="0.01"
                           min="0"
                           required>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    <a href="../views/especialidades.php" class="btn btn-danger">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>
