<?php
session_start();
include "../db.php";

// 1. Verificar que el formulario fue enviado
if (isset($_POST['submit'])) {

    // 2. Obtener los datos del formulario
    $user_id = $_POST['user_id'];
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $password_actual = $_POST['password_actual'];

    // 3. Obtener el usuario actual de la BD (para verificar la contraseña)
    // Usamos 'id' esta vez, ya que es más seguro que 'nombre'
    $sql_fetch = "SELECT * FROM user WHERE id = ?";
    $stmt_fetch = mysqli_prepare($conexion, $sql_fetch);
    mysqli_stmt_bind_param($stmt_fetch, "i", $user_id);
    mysqli_stmt_execute($stmt_fetch);
    $resultado = mysqli_stmt_get_result($stmt_fetch);

    if ($resultado->num_rows !== 1) {
        // Error, no se encontró al usuario
        header("Location: ../views/perfil.php?error=UsuarioNoValido");
        exit();
    }

    $usuario = $resultado->fetch_assoc();
    mysqli_stmt_close($stmt_fetch);

    // 4. Verificar la contraseña actual
    if ($password_actual === $usuario['password']) {

        // Contraseña es correcta, procedemos a actualizar.

        // 4.1 (Opcional pero recomendado) Verificar si el nuevo email ya existe
        if ($correo != $usuario['correo']) {
            $sql_check_email = "SELECT id FROM user WHERE correo = ? AND id != ?";
            $stmt_check = mysqli_prepare($conexion, $sql_check_email);
            mysqli_stmt_bind_param($stmt_check, "si", $correo, $user_id);
            mysqli_stmt_execute($stmt_check);
            $res_check = mysqli_stmt_get_result($stmt_check);
            if ($res_check->num_rows > 0) {
                // El email ya está en uso
                header("Location: ../views/perfil.php?error=EmailYaExiste");
                exit();
            }
            mysqli_stmt_close($stmt_check);
        }

        // 5. Actualizar la información (¡Usando Consulta Preparada!)
        $sql_update = "UPDATE user SET nombre = ?, correo = ? WHERE id = ?";
        $stmt_update = mysqli_prepare($conexion, $sql_update);

        // "ssi" = string, string, integer
        mysqli_stmt_bind_param($stmt_update, "ssi", $nombre, $correo, $user_id);

        if (mysqli_stmt_execute($stmt_update)) {
            // Éxito

            // <<< IMPORTANTE: Actualizar el nombre en la sesión >>>
            $_SESSION['nombre'] = $nombre;

            mysqli_stmt_close($stmt_update);
            header("Location: ../views/perfil.php?update=success");
            exit();
        } else {
            // Error al actualizar
            mysqli_stmt_close($stmt_update);
            header("Location: ../views/perfil.php?error=ErrorAlActualizar");
            exit();
        }

    } else {
        // 6. Contraseña actual incorrecta
        header("Location: ../views/perfil.php?error=PasswordIncorrecto");
        exit();
    }

} else {
    // Si alguien accede al script directamente, lo redirigimos
    header("Location: ../views/perfil.php");
    exit();
}
?>