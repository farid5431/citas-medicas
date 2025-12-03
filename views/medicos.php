<?php
// Seguridad de sesión
session_start();
error_reporting(0);

$varsesion = $_SESSION['nombre'] ?? null;
if ($varsesion == null || $varsesion == '') {
    header("Location: ../includes/_sesion/login.php");
    exit();
}

require_once "../includes/header.php";
require_once "../db.php";
?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Card principal -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h5 class="m-0 font-weight-bold text-primary">
                <i class="fa fa-user-md mr-2"></i> Lista de Odontólogos(as)
            </h5>
            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#doctor">
                <i class="fa fa-plus mr-1"></i> Agregar Odontólogo(a)
            </button>
        </div>

        <!-- Tabla -->
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="thead-light text-center">
                        <tr>
                            <th>ID</th>
                            <th>Nombre Completo</th>
                            <th>Sexo</th>
                            <th>Teléfono</th>
                            <th>Fecha Nacimiento</th>
                            <th>Correo</th>
                            <th>Especialidad</th>
                            <th>Fecha Registro</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT d.id,
                                       d.nombres,
                                       d.sexo,
                                       d.telefono,
                                       d.fecha,
                                       d.correo,
                                       d.fecha_registro,
                                       e.nombre AS especialidad
                                FROM doctor d
                                LEFT JOIN especialidades e ON d.id_especialidad = e.id
                                ORDER BY d.id ASC";

                        $result = mysqli_query($conexion, $sql);
                        $total  = mysqli_num_rows($result);
                        $contador = 1;

                        if ($total > 0):
                            while ($fila = mysqli_fetch_assoc($result)):
                        ?>
                                <tr class="text-center align-middle">
                                    <!-- Mostramos contador en lugar del id real -->
                                    <td><?php echo $contador++; ?></td>
                                    <td><?php echo htmlspecialchars($fila['nombres']); ?></td>
                                    <td><?php echo htmlspecialchars($fila['sexo']); ?></td>
                                    <td><?php echo htmlspecialchars($fila['telefono']); ?></td>
                                    <td><?php echo htmlspecialchars($fila['fecha']); ?></td>
                                    <td><?php echo htmlspecialchars($fila['correo']); ?></td>
                                    <td><?php echo htmlspecialchars($fila['especialidad'] ?? 'No asignada'); ?></td>
                                    <td><?php echo htmlspecialchars($fila['fecha_registro']); ?></td>
                                    <td>
                                        <a class="btn btn-warning btn-sm"
                                           href="../includes/editar_doctor.php?id=<?php echo $fila['id']; ?>">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <a href="../includes/eliminar_doctor.php?id=<?php echo $fila['id']; ?>"
                                           class="btn btn-danger btn-sm btn-del">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                        <?php
                            endwhile;
                        else:
                        ?>
                            <tr>
                                <td colspan="9"
                                    class="text-center py-4"
                                    style="background-color:#f8f9fa; color:#6c757d;">
                                    <i class="fa fa-info-circle mr-1"></i>
                                    No hay registros en la tabla.
                                </td>
                            </tr>
                        <?php
                        endif;
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

<!-- Modal Agregar Odontólogo -->
<?php include "../includes/form_doctor.php"; ?>

<!-- Footer -->
<?php include "../includes/footer.php"; ?>

<!-- SweetAlert2 (si no lo cargas globalmente) -->
<script src="../package/dist/sweetalert2.all.min.js"></script>

<script>
    // Confirmación al eliminar
    $(document).on('click', '.btn-del', function (e) {
        e.preventDefault();
        const href = $(this).attr('href');

        Swal.fire({
            title: '¿Estás seguro?',
            text: "Esta acción eliminará al odontólogo permanentemente.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Eliminado',
                    text: 'El odontólogo ha sido eliminado correctamente.',
                    icon: 'success',
                    showConfirmButton: false,
                    timer: 1100
                });

                setTimeout(() => {
                    window.location.href = href;
                }, 1150);
            }
        });
    });
</script>
