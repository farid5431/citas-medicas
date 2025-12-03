<?php
session_start();
error_reporting(0);
$varsesion = $_SESSION['nombre'];

// Ojo: aquí tenías "=" en vez de "=="
if ($varsesion == null || $varsesion == '') {
    header("Location: ../includes/_sesion/login.php");
    die();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <script src="../js/jquery.min.js"></script>
</head>

<?php include "../includes/header.php"; ?>

<body id="page-top">
    <div class="container-fluid">

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Tipo de Atención</h6>
                <br>
                <button type="button" class="btn btn.success btn-success" data-toggle="modal" data-target="#especialidad">
                    Agregar Tipo de Atención <i class="fa fa-medkit" aria-hidden="true"></i>
                </button>
            </div>
            
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Tipo de Atención</th>
                                <th>Precio (S/)</th>
                                <th>Fecha_Registro</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        include "../db.php";
                        $result = mysqli_query($conexion, "SELECT * FROM especialidades ORDER BY nombre ASC");
                        while ($fila = mysqli_fetch_assoc($result)):
                        ?>
                            <tr>
                                <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
                                <td><?php echo number_format($fila['precio'], 2); ?></td>
                                <td><?php echo $fila['fecha']; ?></td>
                                <td>
                                    <a class="btn btn-warning" href="../includes/editar_esp.php?id=<?php echo $fila['id']; ?>">
                                        <i class="fa fa-edit "></i>
                                    </a>
                                    <a href="../includes/eliminar_esp.php?id=<?php echo $fila['id']; ?>" class="btn btn-danger btn-del">
                                        <i class="fa fa-trash "></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>

                    <script>
                        $('.btn-del').on('click', function(e) {
                            e.preventDefault();
                            const href = $(this).attr('href');

                            Swal.fire({
                                title: '¿Estás seguro de eliminar esta especialidad?',
                                text: "¡No podrás revertir esto!",
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonColor: '#3085d6',
                                cancelButtonColor: '#d33',
                                confirmButtonText: 'Sí, eliminar',
                                cancelButtonText: 'Cancelar',
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    Swal.fire(
                                        'Eliminado',
                                        'La especialidad fue eliminada.',
                                        'success'
                                    );
                                    document.location.href = href;
                                }
                            });
                        });
                    </script>

                    <script src="../package/dist/sweetalert2.all.js"></script>
                    <script src="../package/dist/sweetalert2.all.min.js"></script>
                    <script src="../package/jquery-3.6.0.min.js"></script>
                </div>
            </div>
        </div>
    </div>

    <?php include "../includes/footer.php"; ?>
    <?php include "../includes/form_esp.php"; ?>

</body>
</html>
