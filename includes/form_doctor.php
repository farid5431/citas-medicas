<?php
error_reporting(0);
session_start();

$varsesion = $_SESSION['nombre'];
if ($varsesion == null || $varsesion == '') {
    header("Location: _sesion/login.php");
    die();
}
?>

<div class="modal fade" id="doctor" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            
            <!-- Encabezado -->
            <div class="modal-header bg-primary text-white">
                <h4 class="modal-title" id="exampleModalLabel">
                    <i class="fa fa-user-md mr-2"></i> Registrar Nuevo Odontólogo(a)
                </h4>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Cuerpo -->
            <div class="modal-body">
                <form action="../controlador/controlador.php" method="POST" autocomplete="off">
                    <input type="hidden" name="accion" value="insert_doctor">

                    <div class="form-group">
                        <label for="nombres" class="form-label"><strong>Nombre y Apellido*</strong></label>
                        <input type="text" id="nombres" name="nombres" class="form-control" placeholder="Ej: María Pérez" required>
                    </div>

                    <div class="form-group">
                        <label for="sexo" class="form-label"><strong>Sexo*</strong></label>
                        <select name="sexo" id="sexo" class="form-control" required>
                            <option value="">-- Selecciona una opción --</option>
                            <option value="Femenino">Femenino</option>
                            <option value="Masculino">Masculino</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="telefono" class="form-label"><strong>Teléfono*</strong></label>
                        <input type="tel" id="telefono" name="telefono" class="form-control" pattern="[0-9]{9}" maxlength="9" 
                               placeholder="Ej: 987654321" required>
                    </div>

                    <div class="form-group">
                        <label for="fecha" class="form-label"><strong>Fecha de Nacimiento*</strong></label>
                        <input type="date" id="fecha" name="fecha" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="correo" class="form-label"><strong>Correo Electrónico*</strong></label>
                        <input type="email" id="correo" name="correo" class="form-control" 
                               placeholder="Ej: odontologa@carisma.com" required>
                    </div>

                    <div class="form-group">
                        <label for="id_especialidad" class="form-label"><strong>Especialidad*</strong></label>
                        <select id="id_especialidad" name="id_especialidad" class="form-control" required>
                            <option value="">-- Selecciona una especialidad --</option>
                            <?php
                            include("../db.php");
                            $sql = "SELECT id, nombre FROM especialidades ORDER BY nombre ASC";
                            $resultado = mysqli_query($conexion, $sql);
                            while ($esp = mysqli_fetch_assoc($resultado)) {
                                echo '<option value="' . $esp['id'] . '">' . htmlspecialchars($esp['nombre']) . '</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="text-right mt-4">
                        <button type="submit" class="btn btn-success">
                            <i class="fa fa-save mr-1"></i> Guardar
                        </button>
                        <a href="medicos.php" class="btn btn-danger">
                            <i class="fa fa-times mr-1"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
