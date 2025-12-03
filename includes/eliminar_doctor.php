<?php
session_start();
error_reporting(0);

// 1. Validar sesión
$varsesion = $_SESSION['nombre'] ?? null;
if ($varsesion == null || $varsesion == '') {
    // OJO: este archivo está en /includes, por eso la ruta es SIN ../
    header("Location: _sesion/login.php");
    exit();
}

// 2. Validar ID recibido
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header("Location: ../views/medicos.php?m=error_id");
    exit();
}

$id = (int) $_GET['id'];

require_once "../db.php";

// 3. Intentar borrar (versión segura)
$sql = "DELETE FROM doctor WHERE id = ?";
$stmt = mysqli_prepare($conexion, $sql);

if (!$stmt) {
    // Error al preparar consulta
    header("Location: ../views/medicos.php?m=prep_error");
    exit();
}

mysqli_stmt_bind_param($stmt, "i", $id);
$ok = mysqli_stmt_execute($stmt);

// Capturar posible error por llave foránea
if (!$ok) {
    $error = mysqli_errno($conexion);
    mysqli_stmt_close($stmt);

    // 1451 = Cannot delete or update a parent row (foreign key constraint)
    if ($error == 1451) {
        header("Location: ../views/medicos.php?m=fk_error");
    } else {
        header("Location: ../views/medicos.php?m=del_error");
    }
    exit();
}

$filas = mysqli_stmt_affected_rows($stmt);
mysqli_stmt_close($stmt);

// 4. Si no afectó filas, probablemente ya no existía
if ($filas <= 0) {
    header("Location: ../views/medicos.php?m=no_row");
    exit();
}

// 5. Borrado OK
header("Location: ../views/medicos.php?m=1");
exit();
