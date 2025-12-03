<?php
// 1. Incluimos el header (que ya tiene la sesión, la BD y $conexion)
include_once "../includes/header.php";

// --- INICIO: LÓGICA DEL NUEVO DASHBOARD (INTACTA) ---

// 2. Conteo para las Tarjetas
$q_pendientes = mysqli_query($conexion, "SELECT COUNT(id) AS total FROM citas WHERE estado = 2");
$total_pendientes = mysqli_fetch_assoc($q_pendientes)['total'];

$q_pacientes = mysqli_query($conexion, "SELECT COUNT(id) AS total FROM pacientes");
$total_pacientes = mysqli_fetch_assoc($q_pacientes)['total'];

$q_hoy = mysqli_query($conexion, "SELECT COUNT(id) AS total FROM citas WHERE fecha = CURDATE()");
$citas_hoy = mysqli_fetch_assoc($q_hoy)['total'];

$q_doctores = mysqli_query($conexion, "SELECT COUNT(id) AS total FROM doctor");
$total_doctores = mysqli_fetch_assoc($q_doctores)['total'];


// 3. Tabla de "Citas para Hoy"
$citas_del_dia = [];
$sql_citas_hoy = "SELECT 
                    c.hora, 
                    pacientes.nombre AS paciente_nombre, 
                    doctor.nombres AS doctor_nombre, 
                    e.estado 
                  FROM citas c
                  JOIN pacientes ON c.id_paciente = pacientes.id
                  JOIN doctor ON c.id_doctor = doctor.id
                  LEFT JOIN estado e ON c.estado = e.id
                  WHERE c.fecha = CURDATE()
                  ORDER BY c.hora ASC";

$resultado_citas_hoy = mysqli_query($conexion, $sql_citas_hoy);
if ($resultado_citas_hoy) {
    while ($fila = mysqli_fetch_assoc($resultado_citas_hoy)) {
        $citas_del_dia[] = $fila;
    }
}
// --- FIN: LÓGICA DEL NUEVO DASHBOARD ---
?>

<style>
    /* Tarjetas Modernas */
    .card-modern {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        background: #fff;
        overflow: hidden;
    }

    .card-modern:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .card-icon-bg {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    /* Colores de fondo suaves para iconos */
    .bg-light-info {
        background-color: #e3f2fd;
        color: #36b9cc;
    }

    .bg-light-warning {
        background-color: #fff3cd;
        color: #f6c23e;
    }

    .bg-light-success {
        background-color: #d4edda;
        color: #1cc88a;
    }

    .bg-light-primary {
        background-color: #e8f0fe;
        color: #4e73df;
    }

    /* Tabla Moderna */
    .table-modern thead th {
        border-top: none;
        border-bottom: 2px solid #f1f3f9;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        color: #858796;
        letter-spacing: 0.5px;
    }

    .table-modern tbody td {
        vertical-align: middle;
        border-bottom: 1px solid #f8f9fc;
        padding: 1rem 0.75rem;
        font-size: 0.95rem;
    }

    .badge-pill-custom {
        padding: 0.5em 1em;
        border-radius: 50px;
        font-weight: 500;
    }

    .page-title {
        font-weight: 700;
        color: #4e73df;
        /* Color primario */
    }
</style>

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-2">
        <h1 class="h3 mb-0 text-gray-800 page-title">Panel Administrativo</h1>
        <span class="d-none d-sm-inline-block text-gray-600 small">Resumen general de la clínica</span>
    </div>

    <div class="row">

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-modern h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Citas para Hoy</div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800"><?php echo $citas_hoy; ?></div>
                        </div>
                        <div class="col-auto">
                            <div class="card-icon-bg bg-light-info">
                                <i class="fas fa-calendar-day"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-modern h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pendientes (Total)
                            </div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800"><?php echo $total_pendientes; ?></div>
                        </div>
                        <div class="col-auto">
                            <div class="card-icon-bg bg-light-warning">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-modern h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Pacientes Activos
                            </div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800"><?php echo $total_pacientes; ?></div>
                        </div>
                        <div class="col-auto">
                            <div class="card-icon-bg bg-light-success">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-modern h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Odontólogos</div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800"><?php echo $total_doctores; ?></div>
                        </div>
                        <div class="col-auto">
                            <div class="card-icon-bg bg-light-primary">
                                <i class="fas fa-user-md"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card card-modern shadow mb-4">
                <div
                    class="card-header py-3 bg-white border-bottom-0 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-list-alt mr-2"></i>Agenda del Día (Hoy)
                    </h6>
                    <small class="text-muted"><?php echo date("d/m/Y"); ?></small>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-modern width=" 100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th class="pl-4">Hora</th>
                                    <th>Paciente</th>
                                    <th>Doctor</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($citas_del_dia) > 0): ?>
                                    <?php foreach ($citas_del_dia as $cita): ?>
                                        <tr>
                                            <td class="pl-4">
                                                <div class="font-weight-bold text-gray-800">
                                                    <?php echo date("g:i a", strtotime($cita['hora'])); ?>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="font-weight-bold">
                                                    <?php echo htmlspecialchars($cita['paciente_nombre']); ?>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="small text-muted">Dr.
                                                    <?php echo htmlspecialchars($cita['doctor_nombre']); ?>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if ($cita['estado'] == 'Pendiente'): ?>
                                                    <span class="badge badge-warning badge-pill-custom shadow-sm">Pendiente</span>
                                                <?php elseif ($cita['estado'] == 'Atendido'): ?>
                                                    <span class="badge badge-success badge-pill-custom shadow-sm">Atendido</span>
                                                <?php else: ?>
                                                    <span
                                                        class="badge badge-secondary badge-pill-custom shadow-sm"><?php echo htmlspecialchars($cita['estado']); ?></span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-5">
                                            <div class="text-gray-400 mb-2">
                                                <i class="fas fa-clipboard-check fa-3x"></i>
                                            </div>
                                            <p class="text-gray-600 mb-0">¡Todo tranquilo! No hay citas programadas para
                                                hoy.</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?php
// 4. Incluimos el footer (que tiene los scripts)
include_once "../includes/footer.php";
?>