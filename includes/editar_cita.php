<?php


include_once "../includes/header.php";
$id_cita = $_GET['id'];

$sql = "SELECT 
            citas.*, 
            pacientes.nombre AS nombre_del_paciente 
        FROM citas 
        INNER JOIN pacientes ON citas.id_paciente = pacientes.id 
        WHERE citas.id = ?"; // Usamos '?' para seguridad

// 3. Preparamos y ejecutamos la consulta
$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_cita); // "i" porque el ID es un entero
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
$usuario = mysqli_fetch_assoc($resultado); // Tu array '$usuario' ahora SÍ tiene el nombre
mysqli_stmt_close($stmt);
?>


<form action="../controlador/controlador.php" id="form" method="POST">

    <div class="container">
        <div id="login-row" class="row justify-content-center align-items-center">
            <div id="login-column" class="col-md-6">
                <div id="login-box" class="col-md-12">

                    <h3 class="text-center">Editar Cita del Paciente <?php echo $usuario['nombre_del_paciente']; ?></h3>
                    <br>
                    <div class="form-group ">
                        <label for="fecha" class="form-label">Fecha*</label>
                        <input type="date" id="fecha" name="fecha" class="form-control" value="<?php echo $usuario['fecha']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="hora" class="form-label">Hora*</label>
                        <input type="time" id="hora" name="hora" class="form-control" value="<?php echo $usuario['hora']; ?>" required>
                    </div>

                    <div class="form-group ">
                        <label>Paciente</label>
                        <select class="form-control" id="id_paciente" name="id_paciente">
                            <option value="0">--Selecciona una opcion--</option>
                            <?php
                             // (No es necesario incluir db.php de nuevo)
                            $sql_pac = "SELECT * FROM pacientes ";
                            $resultado_pac = mysqli_query($conexion, $sql_pac);
                            while ($consulta_pac = mysqli_fetch_array($resultado_pac)) {
                                echo '<option value="' . $consulta_pac['id'] . '" '.(($consulta_pac['id']==$usuario['id_paciente'])?'selected':'').'>' . $consulta_pac['nombre'] . '</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group ">
                        <label>Doctor</label>
                        <select class="form-control" id="id_doctor" name="id_doctor">
                            <option value="0">--Selecciona una opcion--</option>
                            <?php
                            // (No es necesario incluir db.php de nuevo)
                            $sql_doc = "SELECT * FROM doctor ";
                            $resultado_doc = mysqli_query($conexion, $sql_doc);
                            while ($consulta_doc = mysqli_fetch_array($resultado_doc)) {
                                echo '<option value="' . $consulta_doc['id'] . '" '.(($consulta_doc['id']==$usuario['id_doctor'])?'selected':'').'>' . $consulta_doc['nombres'] . '</option>';
                            }
                            ?>
                        </select>
                    </div>


                    <div class="form-group ">
                        <label>Tipo de Atencion</label>
                        <select class="form-control" id="id_especialidad" name="id_especialidad">
                            <option value="0">--Selecciona una opcion--</option>
                            <?php
                            // (No es necesario incluir db.php de nuevo)
                            $sql_esp = "SELECT * FROM especialidades ";
                            $resultado_esp = mysqli_query($conexion, $sql_esp);
                            while ($consulta_esp = mysqli_fetch_array($resultado_esp)) {
                                echo '<option value="' . $consulta_esp['id'] . '" '.(($consulta_esp['id']==$usuario['id_especialidad'])?'selected':'').'>' . $consulta_esp['nombre'] . '</option>';
                            }
                            ?>
                        </select>
                    </div>


                    <div class="form-group ">
                        <label for="observacion">Observacion:</label>
                        <textarea required id="observacion" name="observacion" cols="30" rows="5" class="form-control"><?php echo $usuario['observacion']; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="pendiente" class="form-label">Estado:</label>
                        <select name="estado" id="estado" class="form-control" required>
                            <option <?php echo $usuario['estado'] === '2' ? "selected='selected' " : "" ?> value="2">Pendiente</option>
                            <option <?php echo $usuario['estado'] === '1' ? "selected='selected' " : "" ?> value="1">Atendido</option>
                        </select>
                    </div>

                                         <input type="hidden" name="accion" value="editar_cita">
                    <input type="hidden" name="id" value="<?php echo $id_cita; ?>">                     <br>
                    <div class="mb-3">
                        <button type="submit" id="form" name="form" class="btn btn-success">Editar</button>
                        <a href="../views/citas.php" class="btn btn-danger">Cancelar</a>
                    </div>

                </div>             </div>         </div>     </div> </form> <?php include_once "footer.php"; ?>