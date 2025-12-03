<?php
// ¡¡Paso 1: Muestra los errores!! (Temporal, para depurar)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// ¡¡Paso 2: NO HAY session_start() AQUÍ!! (Ya lo hace el header)

// ¡¡Paso 3: Usa include_once!!
include_once "../db.php";
include_once "../includes/header.php";

// 4. OBTENER DATOS DEL PERFIL
// Agregamos 'user.portada' a la consulta
$sql = "SELECT 
            user.id, user.nombre, user.correo, user.fecha, user.avatar, user.portada, roles.rol 
        FROM user 
        LEFT JOIN roles ON user.rol = roles.id 
        WHERE user.nombre = ?";

$stmt = mysqli_prepare($conexion, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "s", $varsesion);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();
    } else {
        echo "Error: No se pudieron cargar los datos del perfil.";
        exit();
    }
    mysqli_stmt_close($stmt);
} else {
    die("Error en la consulta del perfil.");
}

// 5a. Determinar qué AVATAR mostrar
if (!empty($usuario['avatar']) && file_exists(__DIR__ . "/../uploads/avatars/" . $usuario['avatar'])) {
    $ruta_avatar = BASE_URL . "uploads/avatars/" . $usuario['avatar'];
} else {
    $ruta_avatar = BASE_URL . "img/undraw_profile.svg";
}

// 5b. Determinar qué PORTADA mostrar (NUEVO)
// Si no tiene portada, usamos un degradado por defecto como imagen placeholder o un color sólido
if (!empty($usuario['portada']) && file_exists(__DIR__ . "/../uploads/covers/" . $usuario['portada'])) {
    $ruta_portada = BASE_URL . "uploads/covers/" . $usuario['portada'] . "?v=" . time(); // Cache buster
} else {
    // Puedes usar una imagen por defecto si quieres: BASE_URL . "img/default_cover.jpg";
    // O dejarlo vacío y que el CSS use un color de fondo. Usaremos un placeholder simple:
    $ruta_portada = "https://source.unsplash.com/random/800x200?medical,clinic"; // Imagen aleatoria bonita
}
?>

<style>
    /* Efecto de portada personalizable */
    .profile-cover {
        /* Quitamos el degradado fijo y usamos la imagen */
        background-color: #3a7bd5;
        /* Color de fondo por si falla la imagen */
        background-size: cover;
        background-position: center;
        height: 150px;
        /* Un poco más alta para que luzca la imagen */
        border-radius: 15px 15px 0 0;
        position: relative;
        /* Sombra interior para que el texto/botón resalte */
        box-shadow: inset 0 0 0 2000px rgba(0, 0, 0, 0.2);
    }

    /* Botón para cambiar la portada */
    .btn-change-cover {
        position: absolute;
        top: 15px;
        right: 15px;
        background: rgba(0, 0, 0, 0.5);
        color: #fff;
        border: none;
        border-radius: 50px;
        padding: 5px 12px;
        font-size: 0.8rem;
        cursor: pointer;
        transition: all 0.2s;
        opacity: 0.7;
    }

    .btn-change-cover:hover {
        background: rgba(0, 0, 0, 0.7);
        opacity: 1;
    }

    /* La imagen de perfil flotando sobre la portada */
    .profile-avatar-container {
        margin-top: -75px;
        /* Sube la imagen */
        text-align: center;
        position: relative;
    }

    .profile-avatar-img {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 50%;
        border: 5px solid #fff;
        /* Borde blanco grueso */
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        background-color: #fff;
    }

    /* Inputs modernos */
    .form-control-modern {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 15px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background-color: #f8fafc;
    }

    .form-control-modern:focus {
        background-color: #fff;
        border-color: #3a7bd5;
        box-shadow: 0 0 0 4px rgba(58, 123, 213, 0.1);
    }

    .form-control-modern[readonly] {
        background-color: #f1f5f9;
        color: #64748b;
        cursor: not-allowed;
    }

    /* Etiquetas del formulario */
    .form-label-modern {
        font-weight: 600;
        color: #475569;
        font-size: 0.85rem;
        margin-bottom: 8px;
        display: block;
    }
</style>

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-2">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Mi Perfil</h1>
    </div>

    <?php if (isset($_GET['upload']) && $_GET['upload'] == 'success'): ?>
        <div class="alert alert-success shadow-sm border-0 border-left-success rounded-lg">
            <i class="fas fa-check-circle mr-2"></i> ¡Foto de perfil actualizada!
        </div>
    <?php endif; ?>
    <?php if (isset($_GET['upload_cover']) && $_GET['upload_cover'] == 'success'): ?>
        <div class="alert alert-success shadow-sm border-0 border-left-success rounded-lg">
            <i class="fas fa-image mr-2"></i> ¡Imagen de portada actualizada!
        </div>
    <?php endif; ?>
    <?php if (isset($_GET['update']) && $_GET['update'] == 'success'): ?>
        <div class="alert alert-success shadow-sm border-0 border-left-success rounded-lg">
            <i class="fas fa-check-circle mr-2"></i> ¡Información actualizada con éxito!
        </div>
    <?php endif; ?>
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger shadow-sm border-0 border-left-danger rounded-lg">
            <i class="fas fa-exclamation-triangle mr-2"></i> Error:
            <?php
            if ($_GET['error'] == 'PasswordIncorrecto')
                echo "La contraseña actual es incorrecta.";
            else if ($_GET['error'] == 'EmailYaExiste')
                echo "El correo electrónico ya está en uso.";
            else
                echo htmlspecialchars($_GET['error']);
            ?>
        </div>
    <?php endif; ?>

    <div class="row">

        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4 border-0 rounded-lg">

                <div class="profile-cover" style="background-image: url('<?php echo $ruta_portada; ?>');">
                    <button class="btn-change-cover" data-toggle="modal" data-target="#modalCambiarPortada"
                        title="Cambiar portada">
                        <i class="fas fa-camera"></i> Editar portada
                    </button>
                </div>

                <div class="card-body pt-0">
                    <div class="profile-avatar-container">
                        <img class="profile-avatar-img" src="<?php echo $ruta_avatar; ?>?v=<?php echo time(); ?>"
                            alt="Avatar">

                        <div class="mt-3">
                            <h4 class="font-weight-bold text-gray-800 mb-1">
                                <?php echo htmlspecialchars($usuario['nombre']); ?>
                            </h4>
                            <p class="text-primary small mb-3"><?php echo htmlspecialchars($usuario['rol']); ?></p>

                            <button type="button" class="btn btn-primary btn-sm rounded-pill px-4 shadow-sm"
                                data-toggle="modal" data-target="#modalCambiarFoto">
                                <i class="fas fa-user-circle mr-1"></i> Cambiar Avatar
                            </button>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-between text-center">
                        <div class="w-100">
                            <small class="text-muted text-uppercase font-weight-bold">Miembro desde</small>
                            <div class="h6 font-weight-bold text-gray-800 mt-1">
                                <?php echo date('d M Y', strtotime($usuario['fecha'])); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4 border-0 rounded-lg">
                <div
                    class="card-header py-3 bg-white d-flex flex-row align-items-center justify-content-between border-bottom-0">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-user-edit mr-2"></i>Información de la Cuenta
                    </h6>
                </div>
                <div class="card-body">
                    <form action="../includes/actualizar_perfil.php" method="POST">

                        <input type="hidden" name="user_id" value="<?php echo $usuario['id']; ?>">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label-modern">Nombre de Usuario</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-0"><i
                                                class="fas fa-user text-gray-500"></i></span>
                                    </div>
                                    <input type="text" class="form-control form-control-modern border-left-0"
                                        name="nombre" value="<?php echo htmlspecialchars($usuario['nombre']); ?>"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label-modern">Correo Electrónico</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-0"><i
                                                class="fas fa-envelope text-gray-500"></i></span>
                                    </div>
                                    <input type="email" class="form-control form-control-modern border-left-0"
                                        name="correo" value="<?php echo htmlspecialchars($usuario['correo']); ?>"
                                        required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label-modern">Rol (No editable)</label>
                                <input type="text" readonly class="form-control form-control-modern"
                                    value="<?php echo htmlspecialchars($usuario['rol']); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label-modern">Fecha de Registro</label>
                                <input type="text" readonly class="form-control form-control-modern"
                                    value="<?php echo date('d/m/Y', strtotime($usuario['fecha'])); ?>">
                            </div>
                        </div>

                        <hr class="my-4 border-light">

                        <div class="alert alert-light border-0 bg-gray-100 rounded-lg p-4">
                            <div class="row align-items-center">
                                <div class="col-md-1 text-center text-warning mb-2 mb-md-0">
                                    <i class="fas fa-lock fa-2x"></i>
                                </div>
                                <div class="col-md-11">
                                    <label class="form-label-modern text-gray-800">Confirmar Cambios</label>
                                    <input type="password" class="form-control form-control-modern"
                                        name="password_actual"
                                        placeholder="Ingresa tu contraseña actual para guardar..." required>
                                    <small class="text-muted mt-1 d-block">Por seguridad, es obligatorio confirmar tu
                                        identidad.</small>
                                </div>
                            </div>
                        </div>

                        <div class="text-right mt-4">
                            <button type="submit" name="submit"
                                class="btn btn-success btn-lg shadow-sm rounded-pill px-5">
                                <i class="fas fa-save mr-2"></i> Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

<div class="modal fade" id="modalCambiarFoto" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg rounded-lg">
            <div class="modal-header bg-gradient-primary text-white border-0">
                <h5 class="modal-title font-weight-bold">
                    <i class="fas fa-user-circle mr-2"></i>Actualizar Avatar
                </h5>
                <button class="close text-white" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <form action="../includes/upload_avatar.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4 text-center">
                    <div class="mb-4">
                        <i class="fas fa-portrait fa-4x text-gray-300"></i>
                    </div>
                    <p class="text-gray-600 mb-4">Selecciona una nueva imagen de perfil (rostro).<br><small>(JPG/PNG,
                            Máx 2MB)</small></p>

                    <div class="custom-file text-left">
                        <input type="file" class="custom-file-input" id="avatarFile" name="avatar" required>
                        <label class="custom-file-label" for="avatarFile">Elegir archivo...</label>
                    </div>

                    <input type="hidden" name="user_id" value="<?php echo $usuario['id']; ?>">
                </div>
                <div class="modal-footer border-0 bg-gray-100">
                    <button class="btn btn-secondary rounded-pill" type="button" data-dismiss="modal">Cancelar</button>
                    <button class="btn btn-primary rounded-pill shadow-sm" type="submit" name="submit">Subir
                        Avatar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalCambiarPortada" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg rounded-lg">
            <div class="modal-header bg-gradient-info text-white border-0">
                <h5 class="modal-title font-weight-bold">
                    <i class="fas fa-image mr-2"></i>Cambiar Portada
                </h5>
                <button class="close text-white" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <form action="../includes/upload_cover.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4 text-center">
                    <div class="mb-4">
                        <i class="fas fa-panorama fa-4x text-gray-300"></i>
                    </div>
                    <p class="text-gray-600 mb-4">Selecciona una imagen panorámica para tu fondo.<br><small>(Recomendado
                            horizontal, JPG/PNG, Máx 2MB)</small></p>

                    <div class="custom-file text-left">
                        <input type="file" class="custom-file-input" id="portadaFile" name="portada" required>
                        <label class="custom-file-label" for="portadaFile">Elegir archivo...</label>
                    </div>

                    <input type="hidden" name="user_id" value="<?php echo $usuario['id']; ?>">
                </div>
                <div class="modal-footer border-0 bg-gray-100">
                    <button class="btn btn-secondary rounded-pill" type="button" data-dismiss="modal">Cancelar</button>
                    <button class="btn btn-info rounded-pill shadow-sm" type="submit" name="submit">Subir
                        Portada</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include_once "../includes/footer.php"; ?>

<script>
    // Script para que ambos inputs de archivo muestren el nombre seleccionado
    $('.custom-file-input').on('change', function () {
        var fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
    });
</script>