<?php
session_start();
include "../db.php"; // Incluimos la conexión

// 1. Verificar que se esté enviando el formulario
if (isset($_POST['submit'])) {

    // 2. Obtener los datos (ID del usuario y el archivo)
    $user_id = $_POST['user_id'];
    $archivo = $_FILES['avatar']; // $_FILES es una variable especial para archivos

    // 3. Definir la ruta de destino
    // (Desde 'includes' debemos subir 1 nivel '..' y luego entrar a 'uploads/avatars/')
    $target_dir = "../uploads/avatars/"; 

    // 4. Validar el archivo
    $fileName = $archivo['name'];
    $fileTmpName = $archivo['tmp_name']; // Ubicación temporal del archivo
    $fileSize = $archivo['size'];
    $fileError = $archivo['error'];

    // Obtenemos la extensión del archivo (ej. "jpg", "png")
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    // Extensiones permitidas
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];

    if (in_array($fileExt, $allowed)) {
        if ($fileError === 0) {
            // Límite de 2MB (2 * 1024 * 1024 bytes)
            if ($fileSize < 2000000) {
                
                // 5. Crear un nombre de archivo ÚNICO
                // Usaremos el ID del usuario. Así, '5.jpg' siempre será del usuario 5.
                $new_filename = $user_id . "." . $fileExt;
                $target_file = $target_dir . $new_filename;

                // 6. Mover el archivo a la carpeta de destino
                if (move_uploaded_file($fileTmpName, $target_file)) {
                    
                    // 7. Actualizar la base de datos (¡CON CONSULTA PREPARADA!)
                    $sql = "UPDATE user SET avatar = ? WHERE id = ?";
                    $stmt = mysqli_prepare($conexion, $sql);
                    
                    // "si" = string (el nombre del archivo), integer (el id)
                    mysqli_stmt_bind_param($stmt, "si", $new_filename, $user_id);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);

                    // 8. Redirigir de vuelta al perfil con éxito
                    header("Location: ../views/perfil.php?upload=success");
                    exit();

                } else {
                    header("Location: ../views/perfil.php?error=ErrorAlMoverArchivo");
                    exit();
                }

            } else {
                header("Location: ../views/perfil.php?error=ArchivoMuyGrande(Max2MB)");
                exit();
            }
        } else {
            header("Location: ../views/perfil.php?error=ErrorAlSubirArchivo");
            exit();
        }
    } else {
        header("Location: ../views/perfil.php?error=TipoDeArchivoNoPermitido(jpg,png,gif)");
        exit();
    }

} else {
    // Si alguien intenta acceder a este script directamente
    header("Location: ../views/perfil.php");
    exit();
}
?>