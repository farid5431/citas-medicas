<?php
// Array de días para el select
$dias_semana_modal = [
    1 => "Lunes",
    2 => "Martes",
    3 => "Miércoles",
    4 => "Jueves",
    5 => "Viernes",
    6 => "Sábado",
    7 => "Domingo"
];
?>

<div class="modal fade" id="horario" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            
            <div class="modal-header bg-success text-white">
                <div>
                    <h3 class="modal-title mb-0" id="exampleModalLabel">Agregar Nuevo Horario</h3>
                    <small>Define la disponibilidad de atención del doctor.</small>
                </div>
                <button type="button" class="btn btn-success" data-dismiss="modal">
                    <i class="fa fa-times" aria-hidden="true"></i>
                </button>
            </div>

            <div class="modal-body">
                <!-- IMPORTANTE: usar controlador.php -->
                <form action="../controlador/controlador.php" method="POST" id="form-horario">

                    <!-- Día de atención -->
                    <div class="form-group">
                        <label for="dia_semana" class="form-label">Día de atención *</label>
                        <select name="dia_semana" id="dia_semana" class="form-control" required>
                            <option value="">-- Seleccionar día --</option>
                            <?php foreach ($dias_semana_modal as $numero_dia => $nombre_dia): ?>
                                <option value="<?php echo $numero_dia; ?>"><?php echo $nombre_dia; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Horario -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="hora_inicio" class="form-label">Hora inicio *</label>
                                <input type="time"
                                       id="hora_inicio"
                                       name="hora_inicio"
                                       class="form-control"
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
                                       required>
                            </div>
                        </div>
                    </div>

                    <!-- Doctor -->
                    <div class="form-group">
                        <label for="id_doctor" class="form-label">Doctor *</label>
                        <select class="form-control" id="id_doctor" name="id_doctor" required>
                            <option value="">-- Selecciona un doctor --</option>
                            <?php
                            // $conexion viene desde header.php
                            $sql = "SELECT id, nombres FROM doctor ORDER BY nombres ASC";
                            $resultado = mysqli_query($conexion, $sql);
                            while ($doc = mysqli_fetch_assoc($resultado)) {
                                echo '<option value="' . $doc['id'] . '">' . htmlspecialchars($doc['nombres']) . '</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Acción para el controlador -->
                    <input type="hidden" name="accion" value="insert_horario">

                    <!-- Botones -->
                    <div class="mt-3 d-flex justify-content-between">
                        <button type="submit" class="btn btn-success">
                            <i class="fa fa-save"></i> Guardar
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

<script>
// Validación básica: hora_fin > hora_inicio
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('form-horario');
    const horaInicio = document.getElementById('hora_inicio');
    const horaFin = document.getElementById('hora_fin');

    form.addEventListener('submit', function (e) {
        const hi = horaInicio.value;
        const hf = horaFin.value;

        if (!hi || !hf) return; // HTML5 ya valida required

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
