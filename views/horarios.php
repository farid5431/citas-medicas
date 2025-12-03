<?php
// Asumiendo que header.php ya hace session_start() y conecta a la BD
include_once "../includes/header.php";

// Array para traducir los días (usa valores numéricos que guardas en horario.dia_semana)
$dias_semana = [
    1 => "Lunes",
    2 => "Martes",
    3 => "Miércoles",
    4 => "Jueves",
    5 => "Viernes",
    6 => "Sábado",
    7 => "Domingo"
];
?>

<div class="container-fluid">

    <div class="card shadow mb-4">

        <!-- Header -->
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <div>
                <h6 class="m-0 font-weight-bold text-primary">Lista de Disponibilidad</h6>
            </div>

            <div>
                <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#horario">
                    <i class="fa fa-plus-circle"></i> Agregar horario
                </button>
            </div>
        </div>

        <!-- Filtros -->
        <div class="px-4 pt-3">
            <div class="row mb-2">
                <div class="col-md-3 mb-2">
                    <label class="mb-1"><small>Filtrar por Doctor</small></label>
                    <select id="filtroDoctor" class="form-control form-control-sm">
                        <option value="">Todos</option>
                        <?php
                        // doctores únicos
                        $sql_docs = "SELECT DISTINCT d.id, d.nombres 
                                     FROM horario h 
                                     INNER JOIN doctor d ON h.id_doctor = d.id
                                     ORDER BY d.nombres ASC";
                        $res_docs = mysqli_query($conexion, $sql_docs);
                        while ($doc = mysqli_fetch_assoc($res_docs)) {
                            echo '<option value="' . htmlspecialchars($doc['nombres']) . '">' . htmlspecialchars($doc['nombres']) . '</option>';
                        }
                        ?>
                    </select>
                </div>

                <div class="col-md-3 mb-2">
                    <label class="mb-1"><small>Filtrar por Día</small></label>
                    <select id="filtroDia" class="form-control form-control-sm">
                        <option value="">Todos</option>
                        <?php foreach ($dias_semana as $num => $nombre): ?>
                            <option value="<?php echo $nombre; ?>"><?php echo $nombre; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>

        <!-- Tabla -->
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>Folio#</th>
                            <th>Día de Atención</th>
                            <th>Hora Inicio</th>
                            <th>Hora Fin</th>
                            <th>Duración</th>
                            <th>Doctor</th>
                            <th>Fecha Registro</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT 
                                h.id,
                                h.dia_semana,
                                h.hora_inicio,
                                h.hora_fin,
                                h.fecha,
                                d.nombres AS nombre_doctor
                            FROM horario h
                            INNER JOIN doctor d ON h.id_doctor = d.id
                            ORDER BY h.dia_semana, h.hora_inicio ASC";

                        $result = mysqli_query($conexion, $sql);
                        $folio = 1;

                        while ($fila = mysqli_fetch_assoc($result)):
                            $dia_texto = $dias_semana[$fila['dia_semana']] ?? 'N/D';

                            $hora_inicio_f = date("g:i a", strtotime($fila['hora_inicio']));
                            $hora_fin_f = date("g:i a", strtotime($fila['hora_fin']));

                            // Calcular duración del turno en horas/minutos
                            $inicio = new DateTime($fila['hora_inicio']);
                            $fin = new DateTime($fila['hora_fin']);
                            $diff = $inicio->diff($fin);
                            $duracion = $diff->h . 'h';
                            if ($diff->i > 0) {
                                $duracion .= ' ' . $diff->i . 'm';
                            }
                            ?>
                            <tr>
                                <td><?php echo $folio++; ?></td>
                                <td class="td-dia"><?php echo htmlspecialchars($dia_texto); ?></td>
                                <td><?php echo $hora_inicio_f; ?></td>
                                <td><?php echo $hora_fin_f; ?></td>
                                <td><?php echo $duracion; ?></td>
                                <td class="td-doctor"><?php echo htmlspecialchars($fila['nombre_doctor']); ?></td>
                                <td><?php echo $fila['fecha']; ?></td>
                                <td>
                                    <a class="btn btn-warning btn-sm"
                                        href="../includes/editar_horario.php?id=<?php echo $fila['id']; ?>" title="Editar">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <a href="../includes/eliminar_horario.php?id=<?php echo $fila['id']; ?>"
                                        class="btn btn-danger btn-sm btn-del" title="Eliminar">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>

<?php include "../includes/form_horario.php"; ?>
<?php include "../includes/footer.php"; ?>

<!-- SweetAlert eliminar -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        $('.btn-del').on('click', function (e) {
            e.preventDefault();
            const href = $(this).attr('href');

            Swal.fire({
                title: '¿Eliminar este horario?',
                text: "Esta acción no se puede deshacer.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.location.href = href;
                }
            });
        });

        // Filtros front-end simples (sin tocar backend)
        $('#filtroDoctor, #filtroDia').on('change', function () {
            filtrarTabla();
        });

        function filtrarTabla() {
            const filtroDoctor = $('#filtroDoctor').val().toLowerCase();
            const filtroDia = $('#filtroDia').val().toLowerCase();

            $('#dataTable tbody tr').each(function () {
                const doctor = $(this).find('.td-doctor').text().toLowerCase();
                const dia = $(this).find('.td-dia').text().toLowerCase();

                let mostrar = true;
                if (filtroDoctor && !doctor.includes(filtroDoctor)) {
                    mostrar = false;
                }
                if (filtroDia && !dia.includes(filtroDia)) {
                    mostrar = false;
                }

                $(this).toggle(mostrar);
            });
        }
    });
</script>