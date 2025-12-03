<?php
// Evitamos warnings si la sesión ya está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Configuración de errores (solo para desarrollo, ocultar en producción)
// ini_set('display_errors', 0);
// error_reporting(0);

$varsesion = $_SESSION['nombre'] ?? null;
if ($varsesion === null || $varsesion === '') {
    header("Location: ../_sesion/login.php");
    exit();
}

// Definir BASE_URL
if (!defined('BASE_URL')) {
    define('BASE_URL', '/citas-medicas/'); // Asegúrate que esta ruta coincida con tu carpeta
}

// BD - Usamos include_once para evitar re-declaraciones
include_once __DIR__ . "/../db.php";

// Lógica del Avatar
$avatar_path = BASE_URL . "img/undraw_profile.svg"; // Avatar por defecto

if (isset($conexion)) {
    $sql_header = "SELECT avatar FROM user WHERE nombre = ?";
    $stmt_header = mysqli_prepare($conexion, $sql_header);

    if ($stmt_header) {
        mysqli_stmt_bind_param($stmt_header, "s", $varsesion);
        mysqli_stmt_execute($stmt_header);
        $resultado_header = mysqli_stmt_get_result($stmt_header);

        if ($resultado_header && $resultado_header->num_rows > 0) {
            $usuario_header = $resultado_header->fetch_assoc();
            $avatar_filename = $usuario_header['avatar'] ?? '';

            // Ruta física para comprobar si existe
            $file_check = __DIR__ . "/../uploads/avatars/" . $avatar_filename;

            if (!empty($avatar_filename) && file_exists($file_check)) {
                $avatar_path = BASE_URL . "uploads/avatars/" . $avatar_filename . "?v=" . time(); // Cache buster
            }
        }
        mysqli_stmt_close($stmt_header);
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Panel administrativo Consultorio Dental Carisma">
    <title>Dental Carisma | Panel</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

    <link href="../css/sb-admin-2.min.css" rel="stylesheet">

    <link href="../vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

    <link href="../css/styles.css" rel="stylesheet">

    <style>
        /* Ajustes rápidos inline para complementar el CSS principal */
        body {
            font-family: 'Poppins', sans-serif !important;
        }

        /* Widget de Fecha/Hora */
        .date-widget {
            background: rgba(58, 123, 213, 0.1);
            color: #3a7bd5;
            padding: 8px 15px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            border: 1px solid rgba(58, 123, 213, 0.2);
        }

        .date-widget i {
            margin-right: 8px;
        }

        /* Avatar Status */
        .img-profile-wrapper {
            position: relative;
            display: inline-block;
        }

        .status-indicator {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 12px;
            height: 12px;
            background-color: #1cc88a;
            /* Verde online */
            border: 2px solid #fff;
            border-radius: 50%;
        }
    </style>
</head>

<body id="page-top">

    <div id="wrapper">

        <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">

            <a class="sidebar-brand d-flex align-items-center justify-content-center my-3" href="../views/index.php">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-tooth fa-2x text-light"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Carisma <sup></sup></div>
            </a>

            <hr class="sidebar-divider my-0">

            <li class="nav-item active">
                <a class="nav-link" href="../views/index.php">
                    <i class="fas fa-fw fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <hr class="sidebar-divider">
            <div class="sidebar-heading">Gestión Clínica</div>

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#menuCitas"
                    aria-expanded="false">
                    <i class="fas fa-fw fa-calendar-check"></i>
                    <span>Citas Médicas</span>
                </a>
                <div id="menuCitas" class="collapse" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded shadow-lg">
                        <h6 class="collapse-header">Opciones:</h6>
                        <a class="collapse-item" href="../views/citas.php">Ver Citas</a>

                    </div>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="../views/pacientes.php">
                    <i class="fas fa-fw fa-user-injured"></i>
                    <span>Pacientes</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="../views/historial.php">
                    <i class="fas fa-fw fa-file-medical-alt"></i>
                    <span>Historial Clínico</span>
                </a>
            </li>

            <hr class="sidebar-divider">
            <div class="sidebar-heading">Administración</div>

            <li class="nav-item">
                <a class="nav-link" href="../views/medicos.php">
                    <i class="fas fa-fw fa-user-md"></i>
                    <span>Equipo Médico</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="../views/especialidades.php">
                    <i class="fas fa-fw fa-teeth-open"></i>
                    <span>Tratamientos</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="../views/horarios.php">
                    <i class="fas fa-fw fa-clock"></i>
                    <span>Horarios</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#menuConfig"
                    aria-expanded="false">
                    <i class="fas fa-fw fa-cogs"></i>
                    <span>Sistema</span>
                </a>
                <div id="menuConfig" class="collapse" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded shadow-lg">
                        <a class="collapse-item" href="../views/acceso.php">Usuarios</a>
                        <a class="collapse-item" href="../views/acerca.php">Acerca de</a>
                    </div>
                </div>
            </li>

            <div class="text-center d-none d-md-inline mt-4">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
        </ul>
        <div id="content-wrapper" class="d-flex flex-column">

            <div id="content">

                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow-sm">

                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <div class="d-none d-sm-block ml-2">
                        <div class="date-widget">
                            <i class="far fa-calendar-alt"></i>
                            <?php
                            // Incluimos tu lógica de fecha, asegurando que no imprima directo si no quieres
                            include_once __DIR__ . "/fecha.php";
                            ?>
                            <span class="mr-2"><?php echo fecha(); ?></span>
                            <span style="border-left: 1px solid #ccc; padding-left: 8px;" id="tiempo">00:00:00</span>
                        </div>
                    </div>

                    <ul class="navbar-nav ml-auto">

                        <li class="nav-item mx-1 d-flex align-items-center">
                            <button id="themeToggle" class="btn btn-circle btn-light" title="Cambiar Tema">
                                <i class="fas fa-moon text-gray-600"></i>
                            </button>
                        </li>

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small font-weight-bold">
                                    <?php echo htmlspecialchars($_SESSION['nombre']); ?>
                                </span>
                                <div class="img-profile-wrapper">
                                    <img class="img-profile rounded-circle"
                                        src="<?php echo htmlspecialchars($avatar_path); ?>">
                                    <div class="status-indicator"></div>
                                </div>
                            </a>

                            <style>
                                /* 1. SOLUCIÓN DEL MENÚ (Mantenemos esto) */
                                nav.topbar,
                                .navbar {
                                    position: relative !important;
                                    /* Bajamos un poco el z-index para no pelear con el modal (que suele ser 1050) */
                                    z-index: 50 !important;
                                    overflow: visible !important;
                                    /* CLAVE: Permite que el menú salga de la barra */
                                }

                                /* 2. SOLUCIÓN DEL CONGELAMIENTO (Eliminamos el z-index del contenido) */
                                /* Al quitar el z-index: 0 de aquí, el modal podrá flotar libremente de nuevo */
                                #content-wrapper {
                                    overflow-x: hidden;
                                    /* Solo aseguramos que no haya scroll horizontal feo */
                                }

                                /* 3. Estilo del Menú Desplegable (Estético) */
                                .topbar .dropdown-menu {
                                    position: absolute !important;
                                    z-index: 1000 !important;
                                    /* Alto, pero debajo del modal (que es 1050) */
                                    top: 100% !important;
                                    right: 0 !important;
                                    margin-top: 0.5rem;
                                    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15) !important;
                                    border: none !important;
                                    border-radius: 12px !important;
                                }

                                /* Estilos visuales de los items */
                                .dropdown-item {
                                    padding: 10px 20px;
                                    font-weight: 500;
                                }

                                .dropdown-item:hover {
                                    background-color: #f0f4ff;
                                    color: #3a7bd5;
                                }

                                .dropdown-header {
                                    background: #f8f9fc;
                                    border-radius: 12px 12px 0 0;
                                }
                            </style>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">

                                <h6 class="dropdown-header">
                                    CUENTA DE USUARIO
                                </h6>

                                <a class="dropdown-item" href="../views/perfil.php">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-primary"></i> Mi Perfil
                                </a>

                                <div class="dropdown-divider"></div>

                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-danger"></i> Cerrar sesión
                                </a>

                            </div>
                        </li>

                    </ul>

                </nav>
                <?php include __DIR__ . "/../views/salir.php"; ?>