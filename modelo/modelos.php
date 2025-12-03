<?php
// Incluimos la BD UNA SOLA VEZ
require_once("../db.php");

// =================================================================
// FUNCIÓN DE LOGIN (¡ARREGLADA!)
// =================================================================
function acceso_user()
{
    global $conexion; // Usamos la conexión global
    extract($_POST);

    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $password = $conexion->real_escape_string($_POST['password']);
    session_start();

    $consulta = "SELECT * FROM user where nombre='$nombre' and password='$password'";
    $resultado = mysqli_query($conexion, $consulta);
    $filas = mysqli_fetch_array($resultado);

    if ($filas) { // 1. Login exitoso
        
        // 2. Guardamos los datos de la BD en la sesión
        $_SESSION['nombre'] = $filas['nombre'];
        $_SESSION['user_id'] = $filas['id']; 
        $_SESSION['user_rol'] = $filas['rol']; 

        // 3. Lógica de redirección (Corregida)
        if ($filas['rol'] == 1) { // Admin
            header('Location: ../views/index.php');
            die();
        } else if ($filas['rol'] == 2) { // Empleado
            header('Location: ../views/index.php');
            die();
        } else {
            header('Location: ../views/index.php');
            die();
        }

    } else {
        // Usuario o contraseña incorrecta
        echo "<script language='JavaScript'>
        alert('Usuario o Contraseña Incorrecta');
        location.assign('../includes/_sesion/login.php');
        </script>";
        session_destroy();
    }
}

// =================================================================
// FUNCIONES DE INSERTAR
// =================================================================

function insert_esp()
{
    global $conexion;

    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $precio = isset($_POST['precio']) ? (float)$_POST['precio'] : 0;

    $consulta = "INSERT INTO especialidades (nombre, precio, fecha)
                 VALUES ('$nombre', $precio, NOW())";
    $resultado = mysqli_query($conexion, $consulta);

    if ($resultado) {
        echo "<script>location.assign('../views/especialidades.php');</script>";
    } else {
        echo "<script>alert('Error al guardar la especialidad');location.assign('../views/especialidades.php');</script>";
    }
}


function insert_horario()
{
    global $conexion;
    extract($_POST);
    // <<< CORREGIDO: Usa los campos correctos de la BD >>>
    $consulta = "INSERT INTO horario (dia_semana, hora_inicio, hora_fin, id_doctor) 
                 VALUES ('$dia_semana', '$hora_inicio', '$hora_fin', '$id_doctor')";
    $resultado = mysqli_query($conexion, $consulta);
    // (alertas...)
    if ($resultado) { echo "<script>location.assign('../views/horarios.php');</script>"; }
}

function insert_paciente()
{
    global $conexion;
    extract($_POST);
    // <<< CORREGIDO: La tabla 'pacientes' NO tiene columna 'estado' >>>
    $consulta = "INSERT INTO pacientes (nombre, sexo, correo, telefono)
     VALUES ('$nombre', '$sexo', '$correo', '$telefono')";
    $resultado = mysqli_query($conexion, $consulta);
    // (alertas...)
    if ($resultado) { echo "<script>location.assign('../views/pacientes.php');</script>"; }
}

function insert_cita()
{
    global $conexion;

    $fecha           = $_POST['fecha'];
    $hora            = $_POST['hora'];
    $id_paciente     = (int)$_POST['id_paciente'];
    $id_doctor       = (int)$_POST['id_doctor'];
    $id_especialidad = (int)$_POST['id_especialidad'];
    $observacion     = $conexion->real_escape_string($_POST['observacion']);
    $estado          = $conexion->real_escape_string($_POST['estado']);

    // Traer precio de la especialidad
    $q  = "SELECT precio FROM especialidades WHERE id = $id_especialidad LIMIT 1";
    $rq = mysqli_query($conexion, $q);
    $row = mysqli_fetch_assoc($rq);
    $total = $row ? (float)$row['precio'] : 0;

    $sql = "INSERT INTO citas (fecha, hora, id_paciente, id_doctor, id_especialidad,
                               observacion, estado, total, pagado, fecha_registro)
            VALUES ('$fecha', '$hora', $id_paciente, $id_doctor, $id_especialidad,
                    '$observacion', '$estado', $total, 0, NOW())";

    $res = mysqli_query($conexion, $sql);

    if ($res) {
        echo "<script>location.assign('../views/citas.php');</script>";
    } else {
        echo "<script>alert('Error al guardar la cita');location.assign('../views/citas.php');</script>";
    }
    exit;
}


function insert_doctor()
{
    global $conexion;

    // 1. Recibir datos de forma segura
    $nombres         = trim($_POST['nombres'] ?? '');
    $id_especialidad = intval($_POST['id_especialidad'] ?? 0);
    $sexo            = trim($_POST['sexo'] ?? '');
    $telefono        = trim($_POST['telefono'] ?? '');
    $fecha           = trim($_POST['fecha'] ?? '');
    $correo          = trim($_POST['correo'] ?? '');

    // 2. Validaciones básicas (puedes ajustarlas según tus reglas)
    if ($nombres === '' || $id_especialidad <= 0 || $sexo === '' || $telefono === '' || $fecha === '' || $correo === '') {
        echo "<script>
            alert('Por favor completa todos los campos obligatorios.');
            location.assign('../views/medicos.php');
        </script>";
        return;
    }

    // 3. Insert seguro con prepared statement
    $sql = "INSERT INTO doctor (nombres, id_especialidad, sexo, telefono, fecha, correo)
            VALUES (?, ?, ?, ?, ?, ?)";

    if ($stmt = mysqli_prepare($conexion, $sql)) {
        mysqli_stmt_bind_param($stmt, "sissss",
            $nombres,
            $id_especialidad,
            $sexo,
            $telefono,
            $fecha,
            $correo
        );

        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if ($ok) {
            echo "<script>
                location.assign('../views/medicos.php');
            </script>";
        } else {
            echo "<script>
                alert('Error al registrar el odontólogo.');
                location.assign('../views/medicos.php');
            </script>";
        }
    } else {
        echo "<script>
            alert('Error al preparar la consulta.');
            location.assign('../views/medicos.php');
        </script>";
    }
}


function insertar_antecedente()
{
    global $conexion;
    extract($_POST);
    $nombre_paciente_form = $_POST['filtro_nombre_form'];

    $consulta = "INSERT INTO historial_medico (id_paciente, id_usuario, tipo_antecedente, descripcion) 
                 VALUES ('$id_paciente', '$id_usuario', '$tipo_antecedente', '$descripcion')";
    $resultado = mysqli_query($conexion, $consulta);
 
    if ($resultado) {
        echo "<script>
            alert('Antecedente guardado'); 
            location.assign('../views/historial.php?filtro_nombre=" . urlencode($nombre_paciente_form) . "');
        </script>";
    } else {
        echo "<script>
            alert('Error al guardar'); 
            location.assign('../views/historial.php?filtro_nombre=" . urlencode($nombre_paciente_form) . "');
        </script>";
    }
}

// =================================================================
// FUNCIONES DE EDICIÓN
// =================================================================

function editar_user()
{
    // 1. Usamos la conexión global (requiere 'require_once("../db.php");' al inicio del archivo)
    global $conexion;
    extract($_POST); // Obtiene $id, $nombre, $correo, $password, $rol
    
    // 2. Comprobamos si el campo de contraseña se llenó
    if (!empty($password)) {
        // --- Si SÍ escribieron una nueva contraseña, la actualizamos ---
        // (¡Advertencia! Esto guarda la contraseña como texto simple. 
        // Deberías usar password_hash() si tu login usa password_verify())
        $consulta = "UPDATE user SET 
                       nombre = '$nombre', 
                       correo = '$correo', 
                       password = '$password',
                       rol = '$rol' 
                   WHERE id = '$id' ";
    } else {
        // --- Si NO escribieron una contraseña, la IGNORAMOS ---
        // (Actualizamos todo EXCEPTO la contraseña)
        $consulta = "UPDATE user SET 
                       nombre = '$nombre', 
                       correo = '$correo', 
                       rol = '$rol' 
                   WHERE id = '$id' ";
    }

    $resultado = mysqli_query($conexion, $consulta);

    // 3. Redirigimos
    if ($resultado) {
        echo "<script language='JavaScript'>
        alert('El registro fue actualizado correctamente');
        location.assign('../views/acceso.php'); 
        </script>";
    } else {
        echo "<script language='JavaScript'>
          alert('Error al actualizar');
          location.assign('../views/acceso.php');
          </script>";
    }
}

function editar_paciente()
{
    global $conexion;
    extract($_POST);
    // <<< CORREGIDO: La tabla 'pacientes' NO tiene columna 'estado' >>>
    $consulta = "UPDATE pacientes SET nombre = '$nombre', sexo = '$sexo', correo = '$correo', 
    telefono = '$telefono' WHERE id = '$id' ";
    $resultado = mysqli_query($conexion, $consulta);
    // (alertas...)
    if ($resultado) { echo "<script>location.assign('../views/pacientes.php');</script>"; }
}

function editar_esp()
{
    global $conexion;

    $id     = (int)$_POST['id'];
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $precio = isset($_POST['precio']) ? (float)$_POST['precio'] : 0;

    $consulta = "UPDATE especialidades 
                 SET nombre = '$nombre', precio = $precio
                 WHERE id = $id";
    $resultado = mysqli_query($conexion, $consulta);

    if ($resultado) {
        echo "<script>location.assign('../views/especialidades.php');</script>";
    } else {
        echo "<script>alert('Error al actualizar');location.assign('../views/especialidades.php');</script>";
    }
}



function editar_doctor()
{
    global $conexion;

    // 1. Recibir y limpiar datos
    $id              = intval($_POST['id'] ?? 0);
    $nombres         = trim($_POST['nombres'] ?? '');
    $id_especialidad = intval($_POST['id_especialidad'] ?? 0);
    $sexo            = trim($_POST['sexo'] ?? '');
    $telefono        = trim($_POST['telefono'] ?? '');
    $fecha           = trim($_POST['fecha'] ?? '');
    $correo          = trim($_POST['correo'] ?? '');

    // 2. Validaciones básicas
    if ($id <= 0 || $nombres === '' || $id_especialidad <= 0 || $sexo === '' || $telefono === '' || $fecha === '' || $correo === '') {
        echo "<script>
            alert('Error: completa todos los campos obligatorios.');
            location.assign('../views/medicos.php');
        </script>";
        return;
    }

    // 3. Consulta segura con prepared statement
    $sql = "UPDATE doctor 
            SET nombres = ?, 
                id_especialidad = ?, 
                sexo = ?, 
                telefono = ?, 
                fecha = ?, 
                correo = ?
            WHERE id = ?";

    if ($stmt = mysqli_prepare($conexion, $sql)) {
        mysqli_stmt_bind_param(
            $stmt,
            "sissssi",
            $nombres,
            $id_especialidad,
            $sexo,
            $telefono,
            $fecha,
            $correo,
            $id
        );

        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if ($ok) {
            echo "<script>
                location.assign('../views/medicos.php');
            </script>";
        } else {
            echo "<script>
                alert('Error al actualizar los datos del odontólogo.');
                location.assign('../views/medicos.php');
            </script>";
        }
    } else {
        echo "<script>
            alert('Error al preparar la consulta.');
            location.assign('../views/medicos.php');
        </script>";
    }
}


function editar_hora()
{
    global $conexion;
    extract($_POST);
    // <<< CORREGIDO: Usa los campos correctos de la BD >>>
    $consulta = "UPDATE horario SET dia_semana = '$dia_semana', hora_inicio = '$hora_inicio', 
                 hora_fin = '$hora_fin', id_doctor = '$id_doctor' WHERE id = '$id' ";
    $resultado = mysqli_query($conexion, $consulta);
    // (alertas...)
    if ($resultado) { echo "<script>location.assign('../views/horarios.php');</script>"; }
}

function editar_cita()
{
    global $conexion;
    extract($_POST);
    $consulta = "UPDATE citas SET fecha = '$fecha', hora = '$hora', id_paciente = '$id_paciente', id_doctor = '$id_doctor',
     id_especialidad = '$id_especialidad', observacion = '$observacion' , estado= '$estado' 
     WHERE id = '$id' ";
    $resultado = mysqli_query($conexion, $consulta);
    // (alertas...)
    if ($resultado) { echo "<script>location.assign('../views/citas.php');</script>"; }
}




?>