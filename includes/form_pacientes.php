<?php
// Este archivo normalmente se incluye desde una vista que YA validó la sesión
// (por ejemplo pacientes.php con header.php). No repetimos session_start ni redirecciones aquí.
?>

<div class="modal fade" id="paciente" tabindex="-1" role="dialog" aria-labelledby="modalPacienteLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <!-- Encabezado -->
            <div class="modal-header bg-primary text-white">
                <h3 class="modal-title mb-0" id="modalPacienteLabel">
                    <i class="fa fa-user-plus mr-2"></i> Agregar nuevo paciente
                </h3>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Cuerpo -->
            <div class="modal-body">
                <form action="../controlador/controlador.php" method="POST" id="form-paciente">

                    <!-- Nombre -->
                    <div class="form-group">
                        <label for="nombre" class="form-label">Nombre y Apellidos *</label>
                        <input 
                            type="text" 
                            id="nombre" 
                            name="nombre" 
                            class="form-control" 
                            placeholder="Ejemplo: Juan Pérez López"
                            required
                        >
                    </div>

                    <!-- Sexo -->
                    <div class="form-group">
                        <label for="sexo" class="form-label">Sexo *</label>
                        <select name="sexo" id="sexo" class="form-control" required>
                            <option value="">-- Selecciona una opción --</option>
                            <option value="Masculino">Masculino</option>
                            <option value="Femenino">Femenino</option>
                        </select>
                    </div>

                    <!-- Correo -->
                    <div class="form-group">
                        <label for="correo" class="form-label">Correo electrónico</label>
                        <input 
                            type="email" 
                            name="correo" 
                            id="correo" 
                            class="form-control" 
                            placeholder="ejemplo@correo.com (opcional)"
                        >
                    </div>

                    <!-- Teléfono -->
                    <div class="form-group">
                        <label for="telefono" class="form-label">Teléfono *</label>
                        <input 
                            type="tel" 
                            name="telefono" 
                            id="telefono" 
                            class="form-control" 
                            maxlength="15"
                            placeholder="Ejemplo: 955123456"
                            required
                        >
                    </div>

                    <!-- Acción -->
                    <input type="hidden" name="accion" value="insert_paciente">

                    <!-- Botones -->
                    <div class="mt-3 d-flex justify-content-end">
                        <button type="button" class="btn btn-secondary mr-2" data-dismiss="modal">
                            Cancelar
                        </button>
                        <button type="submit" id="register" name="registrar" class="btn btn-success">
                            Guardar
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
