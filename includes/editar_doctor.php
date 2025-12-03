<?php
session_start();
error_reporting(0);

$varsesion = $_SESSION['nombre'] ?? null;
if ($varsesion == null || $varsesion == '') {
    header("Location: ../includes/_sesion/login.php");
    die();
}

// --- Conexión segura a la base de datos ---
include "../db.php";

$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
    die("Error: ID inválido");
}

// --- Consulta protegida con prepared statements ---
$sql = "SELECT * FROM doctor WHERE id = ?";
$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
$usuario = mysqli_fetch_assoc($resultado);
mysqli_stmt_close($stmt);

if (!$usuario) {
    die("Error: No se encontró el odontólogo solicitado.");
}

include_once "header.php";
?>

<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow border-left-primary">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fa fa-user-md mr-2"></i>
                        Editar Odontólogo(a): 
                        <strong><?php echo htmlspecialchars($usuario['nombres']); ?></strong>
                    </h4>
                </div>

                <div class="card-body">
                    <form action="../controlador/controlador.php" method="POST" autocomplete="off">
                        <input type="hidden" name="accion" value="editar_doctor">
                        <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">

                        <div class="form-group">
                            <label for="nombres"><strong>Nombre y Apellido*</strong></label>
                            <input type="text" id="nombres" name="nombres" 
                                   class="form-control" 
                                   value="<?php echo htmlspecialchars($usuario['nombres']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="sexo"><strong>Sexo*</strong></label>
                            <select name="sexo" id="sexo" class="form-control" required>
                                <option value="">-- Selecciona una opción --</option>
                                <option value="Femenino" <?php if ($usuario['sexo'] === 'Femenino') echo 'selected'; ?>>Femenino</option>
                                <option value="Masculino" <?php if ($usuario['sexo'] === 'Masculino') echo 'selected'; ?>>Masculino</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="telefono"><strong>Teléfono*</strong></label>
                            <input type="tel" id="telefono" name="telefono" class="form-control"
                                   value="<?php echo htmlspecialchars($usuario['telefono']); ?>"
                                   pattern="[0-9]{9}" maxlength="9" placeholder="Ej: 987654321" required>
                        </div>

                        <div class="form-group">
                            <label for="fecha"><strong>Fecha de Nacimiento*</strong></label>
                            <input type="date" id="fecha" name="fecha" class="form-control" 
                                   value="<?php echo htmlspecialchars($usuario['fecha']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="correo"><strong>Correo Electrónico*</strong></label>
                            <input type="email" id="correo" name="correo" class="form-control" 
                                   value="<?php echo htmlspecialchars($usuario['correo']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="id_especialidad"><strong>Especialidad*</strong></label>
                            <select id="id_especialidad" name="id_especialidad" class="form-control" required>
                                <option value="">-- Selecciona una especialidad --</option>
                                <?php
                                $sql_esp = "SELECT id, nombre FROM especialidades ORDER BY nombre ASC";
                                $res_esp = mysqli_query($conexion, $sql_esp);
                                while ($esp = mysqli_fetch_assoc($res_esp)) {
                                    $selected = ($usuario['id_especialidad'] == $esp['id']) ? 'selected' : '';
                                    echo '<option value="' . $esp['id'] . '" ' . $selected . '>' . htmlspecialchars($esp['nombre']) . '</option>';
                                }
                                ?>
                            </select>
                        </div>

                        <div class="text-right mt-4">
                            <button type="submit" class="btn btn-success">
                                <i class="fa fa-save mr-1"></i> Guardar Cambios
                            </button>
                            <a href="../views/medicos.php" class="btn btn-danger">
                                <i class="fa fa-times mr-1"></i> Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once "footer.php"; ?>
