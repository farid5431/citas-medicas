<?php
// Seguridad de sesiones
session_start();
error_reporting(0);
$varsesion = $_SESSION['nombre'];

if ($varsesion == null || $varsesion = '') {

    header("Location: ../includes/_sesion/login.php");
    die();
}
?>

<?php include "../includes/header.php"; ?>
<?php include "../db.php"; ?> <div class="container-fluid">

    <div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">

        <!-- 🔹 IZQUIERDA: título -->
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-users mr-2"></i> Lista de Pacientes
        </h6>

        <!-- 🔹 DERECHA: filtros y botones -->
        <div class="d-flex align-items-center gap-2">

            <!-- Formulario de búsqueda -->
            <form action="fpdf/PruebaV.php" method="GET" target="_blank" class="d-flex align-items-center gap-2 mb-0">
                <input type="text" name="filtro_nombre" placeholder="Buscar por nombre..." 
                       class="form-control form-control-sm" style="width: 180px;">
                
                <select name="filtro_sexo" class="form-control form-control-sm" style="width: 140px;">
                    <option value="">Todos los sexos</option>
                    <option value="Masculino">Masculino</option>
                    <option value="Femenino">Femenino</option>
                </select>

                <button type="submit" class="btn btn-primary btn-sm" title="Generar Reporte Filtrado">
                    <i class="fas fa-file-pdf"></i> Generar Reporte
                </button>
            </form>

            <!-- Botón reporte total -->
            <a href="fpdf/PruebaV.php" target="_blank" 
               class="btn btn-success btn-sm mx-1" title="Generar reporte de todos los pacientes">
                <i class="fas fa-file-download"></i> Reporte Total
            </a>

            <!-- Botón agregar paciente -->
            <button type="button" class="btn btn-success btn-sm mx-1" data-toggle="modal" data-target="#paciente">
                <i class="fa fa-user-plus"></i> Agregar Paciente
            </button>
        </div>
    </div>
</div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Folio#</th>
                            <th>Nombre/Apellido</th>
                            <th>Sexo</th>
                            <th>Correo</th>
                            <th>Telefono#</th>
                            <th>Fecha_Registro</th>
                            <th>Acciones</th>
                        </tr>

                    </thead>
                    
                    <tbody>
                        <?php
                        // <<< CORRECCIÓN: La conexión a la BD se movió al inicio del archivo
                        $result = mysqli_query($conexion, "SELECT * FROM pacientes  order by id asc");
                        
                        $contador = 1; 
                        
                        while ($fila = mysqli_fetch_assoc($result)) :
                        ?>
                            <tr>
                                <td><?php echo $contador; ?></td>
                                <td><?php echo $fila['nombre']; ?></td>
                                <td><?php echo $fila['sexo']; ?></td>
                                <td><?php echo $fila['correo']; ?></td>
                                <td><?php echo $fila['telefono']; ?></td>
                                <td><?php echo $fila['fecha']; ?></td>
                                <td>
                                    <a class="btn btn-warning" href="../includes/editar_paciente.php?id=<?php echo $fila['id'] ?> ">
                                        <i class="fa fa-edit "></i> </a>
                                        
                                    <a href="../includes/eliminar_paciente.php?id=<?php echo $fila['id'] ?> " class="btn btn-danger btn-del">
                                        <i class="fa fa-trash "></i></a></button>
                                </td>
                            </tr>
                        <?php 
                            $contador++;
                        endwhile; 
                        ?>
                    </tbody> </table>


                <script>
                    // (Tu script de SweetAlert está bien)
                    $('.btn-del').on('click', function(e) {
                        e.preventDefault();
                        const href = $(this).attr('href')

                        Swal.fire({
                            title: 'Estas seguro de eliminar este paciente?',
                            text: "¡No podrás revertir esto!!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Si, eliminar!',
                            cancelButtonText: 'Cancelar!',
                        }).then((result) => {
                            if (result.value) {
                                if (result.isConfirmed) {
                                    Swal.fire(
                                        'Eliminado!',
                                        'El usuario fue eliminado.',
                                        'success'
                                    )
                                }
                                document.location.href = href;
                            }
                        })
                    })
                </script>
                
                </div>
        </div>
    </div>

</div>
</div>
<?php include "../includes/footer.php"; ?>

<?php include "../includes/form_pacientes.php"; ?>

</div>
</div>