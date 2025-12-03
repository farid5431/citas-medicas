<?php
// ¡Activa los errores para ver qué pasa si algo falla!
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
$varsesion = $_SESSION['nombre'] ?? null; // Forma más segura

if ($varsesion == null) {
    header("Location: _sesion/login.php");
    die(); // Detener el script
}

$id = $_GET['id'];
include_once "../db.php"; // Usar include_once

// --- INICIO: BORRADO SEGURO CON TRANSACCIONES ---

// 1. Iniciar una transacción
// (Esto asegura que si algo falla, no se borre nada)
mysqli_begin_transaction($conexion);

try {
    // 2. Borrar "hijos" de la tabla 'historial_medico'
    // (Usamos Consultas Preparadas para evitar Inyección SQL)
    $sql_hist = "DELETE FROM historial_medico WHERE id_paciente = ?";
    $stmt_hist = mysqli_prepare($conexion, $sql_hist);
    mysqli_stmt_bind_param($stmt_hist, "i", $id); // "i" = integer
    mysqli_stmt_execute($stmt_hist);
    mysqli_stmt_close($stmt_hist);

    // 3. Borrar "hijos" de la tabla 'citas'
    $sql_citas = "DELETE FROM citas WHERE id_paciente = ?";
    $stmt_citas = mysqli_prepare($conexion, $sql_citas);
    mysqli_stmt_bind_param($stmt_citas, "i", $id);
    mysqli_stmt_execute($stmt_citas);
    mysqli_stmt_close($stmt_citas);

    // 4. Borrar "padre" de la tabla 'pacientes'
    $sql_pac = "DELETE FROM pacientes WHERE id = ?";
    $stmt_pac = mysqli_prepare($conexion, $sql_pac);
    mysqli_stmt_bind_param($stmt_pac, "i", $id);
    mysqli_stmt_execute($stmt_pac);
    mysqli_stmt_close($stmt_pac);

    // 5. Si todo salió bien, confirmar los cambios
    mysqli_commit($conexion);

    // 6. Redirigir
    header('Location: ../views/pacientes.php?m=1');
    die();

} catch (mysqli_sql_exception $exception) {
    // 7. Si algo falló, revertir todos los cambios
    mysqli_rollback($conexion);
    
    // Muestra el error
    echo "Error al borrar el paciente: " . $exception->getMessage();
    // (O redirigir a una página de error)
    // header('Location: ../views/pacientes.php?m=error');
}
?>