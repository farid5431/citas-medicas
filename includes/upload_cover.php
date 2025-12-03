<?php
// includes/upload_cover.php
session_start();
require_once "../db.php";

if (isset($_POST['submit']) && isset($_FILES['portada'])) {

    $user_id = $_POST['user_id'];
    $img_name = $_FILES['portada']['name'];
    $img_size = $_FILES['portada']['size'];
    $tmp_name = $_FILES['portada']['tmp_name'];
    $error = $_FILES['portada']['error'];

    // Validaciones básicas
    if ($error === 0) {
        if ($img_size > 2 * 1024 * 1024) { // 2MB máximo
            header("Location: ../views/perfil.php?error=ArchivoMuyGrande");
            exit();
        } else {
            $img_ex = pathinfo($img_name, PATHINFO_EXTENSION);
            $img_ex_lc = strtolower($img_ex);
            $allowed_exs = array("jpg", "jpeg", "png");

            if (in_array($img_ex_lc, $allowed_exs)) {
                // Nombre único para la imagen
                $new_img_name = uniqid("COVER-", true) . '.' . $img_ex_lc;
                // Ruta de guardado (Asegúrate de crear la carpeta 'uploads/covers/')
                $img_upload_path = '../uploads/covers/' . $new_img_name;

                // 1. Obtener la portada antigua para borrarla
                $sql_old = "SELECT portada FROM user WHERE id = $user_id";
                $res_old = mysqli_query($conexion, $sql_old);
                if ($row_old = mysqli_fetch_assoc($res_old)) {
                    $old_cover = $row_old['portada'];
                    if (!empty($old_cover) && file_exists('../uploads/covers/' . $old_cover)) {
                        unlink('../uploads/covers/' . $old_cover);
                    }
                }

                // 2. Mover la nueva imagen
                move_uploaded_file($tmp_name, $img_upload_path);

                // 3. Actualizar la BD
                $sql = "UPDATE user SET portada = ? WHERE id = ?";
                $stmt = mysqli_prepare($conexion, $sql);
                mysqli_stmt_bind_param($stmt, "si", $new_img_name, $user_id);

                if (mysqli_stmt_execute($stmt)) {
                    // Actualizamos la sesión si es necesario (opcional)
                    // $_SESSION['portada'] = $new_img_name; 
                    header("Location: ../views/perfil.php?upload_cover=success");
                    exit();
                } else {
                    header("Location: ../views/perfil.php?error=ErrorBD");
                    exit();
                }
            } else {
                header("Location: ../views/perfil.php?error=TipoArchivoNoPermitido");
                exit();
            }
        }
    } else {
        header("Location: ../views/perfil.php?error=ErrorDesconocidoUpload");
        exit();
    }
} else {
    header("Location: ../views/perfil.php");
    exit();
}