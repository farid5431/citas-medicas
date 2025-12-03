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
?>

<div class="modal fade" id="especialidad" tabindex="-1" role="dialog" aria-labelledby="modalEspLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <!-- Encabezado -->
            <div class="modal-header bg-dark text-white">
                <div>
                    <h3 class="modal-title mb-0" id="modalEspLabel">Nueva Especialidad</h3>
                    <small>Registra un nuevo tipo de atención con su precio correspondiente.</small>
                </div>
                <button type="button" class="btn btn-dark" data-dismiss="modal">
                    <i class="fa fa-times" aria-hidden="true"></i>
                </button>
            </div>

            <!-- Cuerpo del formulario -->
            <div class="modal-body">
                <form action="../controlador/controlador.php" method="POST" id="form-especialidad">

                    <!-- Nombre -->
                    <div class="form-group">
                        <label for="nombre" class="form-label">Nombre de la especialidad *</label>
                        <input type="text"
                               id="nombre"
                               name="nombre"
                               class="form-control"
                               placeholder="Ej. Limpieza dental, Ortodoncia..."
                               required>
                    </div>

                    <!-- Precio -->
                    <div class="form-group mt-3">
                        <label for="precio" class="form-label">Precio (S/.) *</label>
                        <input type="number"
                               id="precio"
                               name="precio"
                               class="form-control"
                               step="0.01"
                               min="0"
                               placeholder="Ej. 35.00"
                               required>
                    </div>

                    <!-- Acción oculta -->
                    <input type="hidden" name="accion" value="insert_esp">

                    <!-- Botones -->
                    <div class="mt-4 d-flex justify-content-between">
                        <button type="submit" class="btn btn-success">
                            <i class="fa fa-save"></i> Guardar
                        </button>
                        <a href="../views/especialidades.php" class="btn btn-danger">
                            <i class="fa fa-times-circle"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<!-- Validación con SweetAlert -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('form-especialidad');
    const nombre = document.getElementById('nombre');
    const precio = document.getElementById('precio');

    form.addEventListener('submit', function (e) {
        const nombreVal = nombre.value.trim();
        const precioVal = parseFloat(precio.value);

        if (nombreVal === '' || isNaN(precioVal) || precioVal <= 0) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Verifica los datos',
                text: 'El nombre no puede estar vacío y el precio debe ser mayor a S/ 0.00.'
            });
        }
    });
});
</script>
