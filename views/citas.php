<?php
// Seguridad de sesiones
session_start();
error_reporting(0);
$varsesion = $_SESSION['nombre'];

if ($varsesion == null || $varsesion == '') {
    header("Location: ../includes/_sesion/login.php");
    die();
}

// Traducción de meses
$meses = [
    1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
    5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
    9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre'
];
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
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            
            <!-- 🔹 IZQUIERDA: título -->
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-calendar-alt mr-2"></i> Lista de Citas
            </h6>

            <!-- 🔹 DERECHA: botones y filtros -->
            <div class="d-flex align-items-center gap-2">
                <input type="date" id="fech_ini" class="form-control form-control-sm" style="width: 140px;">
                <input type="date" id="fech_fin" class="form-control form-control-sm mx-2" style="width: 140px;">
                
                <button type="button" class="btn btn-success btn-sm mx-1" data-toggle="modal" data-target="#citas">
                    <i class="fa fa-plus-circle"></i> Agregar Cita
                </button>

                <button class="btn btn-danger btn-sm mx-1" onclick="generarReporte('pdf');" title="Generar PDF">
                    <i class="fas fa-file-pdf"></i>
                </button>

                <button class="btn btn-success btn-sm mx-1" onclick="generarReporte('excel');" title="Generar Excel">
                    <i class="fas fa-file-excel"></i>
                </button>
            </div>
        </div>

        <script type="text/javascript">
            function generarReporte(tipo) {
                var fech_ini = $("#fech_ini").val();
                var fech_fin = $("#fech_fin").val();

                if (fech_ini === "" || fech_fin === "") {
                    alert("¡Debe completar la fecha de inicio y fin!");
                    return;
                }

                var url = (tipo === 'pdf') ? "fpdf/PruebaH.php" : "fpdf/reporte_citas_excel.php";
                window.open(url + "?fech_ini=" + fech_ini + "&fech_fin=" + fech_fin, '_blank');
            }
        </script>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>NumCita#</th>
                            <th>Fecha_Cita</th>
                            <th>Horario</th>
                            <th>Paciente</th>
                            <th>Doctor</th>
                            <th>Tipo de Atención</th>
                            <th>Precio (S/)</th>
                            <th>Observación</th>
                            <th>Estado</th>
                            <th>Fecha_Registro</th>
                            <th>Acciones..</th>
                        </tr>
                    </thead>

                    <?php
                    include "../db.php";
                    $result = mysqli_query($conexion, "
                        SELECT 
                            c.id,
                            c.fecha,
                            c.hora,
                            p.nombre AS paciente,
                            d.nombres AS doctor,
                            e.nombre AS nom,
                            IF(c.total IS NULL OR c.total = 0, e.precio, c.total) AS total,
                            c.observacion,
                            est.estado AS estado,
                            c.fecha_registro
                        FROM citas c
                        INNER JOIN pacientes p ON p.id = c.id_paciente
                        INNER JOIN doctor d ON d.id = c.id_doctor
                        INNER JOIN especialidades e ON e.id = c.id_especialidad
                        LEFT JOIN estado est ON est.id = c.estado
                        ORDER BY c.id ASC
                    ");

                    $contador = 1; // <-- Este contador hace que NumCita empiece en 1
                    while ($fila = mysqli_fetch_assoc($result)):
                        $hora_formateada = date("g:i a", strtotime($fila['hora']));
                        $timestamp = strtotime($fila['fecha']);
                        $dia = date('d', $timestamp);
                        $mes_num = (int)date('n', $timestamp);
                        $anio = date('Y', $timestamp);
                        $fecha_formateada = "$dia de " . $meses[$mes_num] . " de $anio";
                    ?>
                        <tr>
                            <td><?php echo $contador++; ?></td>
                            <td><?php echo $fecha_formateada; ?></td>
                            <td><?php echo $hora_formateada; ?></td>
                            <td><?php echo htmlspecialchars($fila['paciente']); ?></td>
                            <td><?php echo htmlspecialchars($fila['doctor']); ?></td>
                            <td><?php echo htmlspecialchars($fila['nom']); ?></td>
                            <td>S/ <?php echo number_format($fila['total'], 2); ?></td>
                            <td><?php echo htmlspecialchars($fila['observacion']); ?></td>
                            <td><?php echo htmlspecialchars($fila['estado']); ?></td>
                            <td><?php echo $fila['fecha_registro']; ?></td>
                            <td>
                                <a class="btn btn-warning" href="../includes/editar_cita.php?id=<?php echo $fila['id']; ?>">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <a href="../includes/eliminar_cita.php?id=<?php echo $fila['id']; ?>" class="btn btn-danger btn-del">
                                    <i class="fa fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </table>

                <script>
                    $('.btn-del').on('click', function(e) {
                        e.preventDefault();
                        const href = $(this).attr('href');

                        Swal.fire({
                            title: '¿Estás seguro de eliminar esta cita?',
                            text: "¡No podrás revertir esto!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Sí, eliminar',
                            cancelButtonText: 'Cancelar'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                Swal.fire('Eliminado!', 'La cita fue eliminada.', 'success');
                                document.location.href = href;
                            }
                        });
                    });
                </script>

                <script src="../package/dist/sweetalert2.all.min.js"></script>
                <script src="../package/jquery-3.6.0.min.js"></script>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
<?php include "../includes/form_cita.php"; ?>

</body>
</html>
