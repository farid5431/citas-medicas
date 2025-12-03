<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
error_reporting(0);

$varsesion = $_SESSION['nombre'] ?? null;
if ($varsesion == null || $varsesion == '') {
    header("Location: _sesion/login.php");
    die();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID de horario no válido.");
}

$id = (int)$_GET['id'];

include_once "../db.php";

// Array días de la semana
$dias_semana = [
    1 => "Lunes",
    2 => "Martes",
    3 => "Miércoles",
    4 => "Jueves",
    5 => "Viernes",
    6 => "Sábado",
    7 => "Domingo"
];

// Obtener datos del horario
$sql = "SELECT 
            h.id,
            h.dia_semana,
            h.hora_inicio,
            h.hora_fin,
            h.id_doctor,
            d.nombres AS nombre_doctor
        FROM horario h
        INNER JOIN doctor d ON h.id_doctor = d.id
        WHERE h.id = ?";

$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
$horario = mysqli_fetch_assoc($resultado);
mysqli_stmt_close($stmt);

if (!$horario) {
    die("Horario no encontrado.");
}

include_once "../includes/header.php";
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0">
                            Editar Disponibilidad
                        </h4>
                        <small>
                            Doctor: <?php echo htmlspecialchars($horario['nombre_doctor']); ?>
                        </small>
                    </div>
                    <a href="../views/horarios.php" class="btn btn-dark btn-sm">
                        <i class="fa fa-arrow-left"></i> Volver
                    </a>
                </div>

                <div class="card-body">
                    <form action="../controlador/controlador.php" method="POST" id="form-editar-horario">
                        
                        <!-- Día -->
                        <div class="form-group">
                            <label for="dia_semana" class="form-label">Día de atención *</label>
                            <select name="dia_semana" id="dia_semana" class="form-control" required>
                                <?php foreach ($dias_semana as $numero_dia => $nombre_dia): ?>
                                    <option value="<?php echo $numero_dia; ?>"
                                        <?php echo ($numero_dia == $horario['dia_semana']) ? 'selected' : ''; ?>>
                                        <?php echo $nombre_dia; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Horarios -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="hora_inicio" class="form-label">Hora inicio *</label>
                                    <input type="time"
                                           id="hora_inicio"
                                           name="hora_inicio"
                                           class="form-control"
                                           value="<?php echo htmlspecialchars($horario['hora_inicio']); ?>"
                                           required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="hora_fin" class="form-label">Hora fin *</label>
                                    <input type="time"
                                           id="hora_fin"
                                           name="hora_fin"
                                           class="form-control"
                                           value="<?php echo htmlspecialchars($horario['hora_fin']); ?>"
                                           required>
                                </div>
                            </div>
                        </div>

                        <!-- Doctor -->
                        <div class="form-group">
                            <label for="id_doctor" class="form-label">Doctor *</label>
                            <select class="form-control" id="id_doctor" name="id_doctor" required>
                                <?php
                                $doctor_seleccionado_id = $horario['id_doctor'];
                                $sql_doctores = "SELECT id, nombres FROM doctor ORDER BY nombres ASC";
                                $resultado_doctores = mysqli_query($conexion, $sql_doctores);

                                while ($doctor = mysqli_fetch_assoc($resultado_doctores)) {
                                    $selected = ($doctor['id'] == $doctor_seleccionado_id) ? "selected" : "";
                                    echo '<option value="' . $doctor['id'] . '" ' . $selected . '>' .
                                            htmlspecialchars($doctor['nombres']) .
                                         '</option>';
                                }
                                ?>
                            </select>
                        </div>

                        <!-- Hidden fields -->
                        <input type="hidden" name="accion" value="editar_hora">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">

                        <!-- Botones -->
                        <div class="mt-3 d-flex justify-content-between">
                            <button type="submit" class="btn btn-success">
                                <i class="fa fa-save"></i> Guardar cambios
                            </button>
                            <a href="../views/horarios.php" class="btn btn-danger">
                                Cancelar
                            </a>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include_once "../includes/footer.php"; ?>

<script>
// Validación: hora_fin > hora_inicio
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('form-editar-horario');
    const horaInicio = document.getElementById('hora_inicio');
    const horaFin = document.getElementById('hora_fin');

    form.addEventListener('submit', function (e) {
        const hi = horaInicio.value;
        const hf = horaFin.value;

        if (!hi || !hf) return;

        if (hf <= hi) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Revisa el horario',
                text: 'La hora de fin debe ser mayor que la hora de inicio.'
            });
        }
    });
});
</script>
