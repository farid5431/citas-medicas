<?php
// 1. Incluimos el header (que ya tiene la sesión y la BD)
include_once "../includes/header.php";

// 2. Inicializamos variables
$paciente_encontrado = null;
$historial_paciente = [];
$nombre_buscado = '';

// 3. Lógica de Búsqueda: Verificamos si el usuario buscó un NOMBRE
if (isset($_GET['filtro_nombre']) && !empty($_GET['filtro_nombre'])) {
    
    $nombre_buscado = $_GET['filtro_nombre'];

    // 4. Buscamos al paciente de forma SEGURA usando LIKE
    // (Usamos LIMIT 1 para que solo traiga al primer paciente que coincida)
    $sql_paciente = "SELECT * FROM pacientes WHERE nombre LIKE ? LIMIT 1"; 
    $stmt_paciente = mysqli_prepare($conexion, $sql_paciente);
    
    // Añadimos '%' para que busque coincidencias (ej. 'Carlos' trae 'Carlos Alcántara')
    $nombre_like = "%" . $nombre_buscado . "%";
    mysqli_stmt_bind_param($stmt_paciente, "s", $nombre_like);
    mysqli_stmt_execute($stmt_paciente);
    $resultado_paciente = mysqli_stmt_get_result($stmt_paciente);

    if ($resultado_paciente->num_rows > 0) {
        $paciente_encontrado = $resultado_paciente->fetch_assoc();

        // 5. Si encontramos al paciente, buscamos su historial
        $sql_historial = "SELECT h.fecha_registro, h.tipo_antecedente, h.descripcion, u.nombre AS nombre_usuario
                          FROM historial_medico h
                          JOIN user u ON h.id_usuario = u.id
                          WHERE h.id_paciente = ?
                          ORDER BY h.fecha_registro DESC";
        
        $stmt_historial = mysqli_prepare($conexion, $sql_historial);
        mysqli_stmt_bind_param($stmt_historial, "i", $paciente_encontrado['id']);
        mysqli_stmt_execute($stmt_historial);
        $resultado_historial = mysqli_stmt_get_result($stmt_historial);
        
        while ($fila = mysqli_fetch_assoc($resultado_historial)) {
            $historial_paciente[] = $fila;
        }
        mysqli_stmt_close($stmt_historial);
    }
    mysqli_stmt_close($stmt_paciente);
}
?>

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Historial Clínico de Pacientes</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Buscar Paciente</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="historial.php" class="form-inline">
                <div class="form-group mr-3">
                    <label for="filtro_nombre" class="mr-2">Nombre del Paciente:</label>
                    <input type="text" class="form-control" id="filtro_nombre" name="filtro_nombre" 
                           placeholder="Escriba el nombre o apellido..."
                           value="<?php echo htmlspecialchars($nombre_buscado); ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Buscar
                </button>
            </form>
        </div>
    </div>

    <?php if ($paciente_encontrado): ?>
    
    <div class="row">
        <div class="col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header bg-info text-white py-3">
                    <h6 class="m-0 font-weight-bold">
                        Agregar Antecedente para: <?php echo htmlspecialchars($paciente_encontrado['nombre']); ?>
                    </h6>
                </div>
                <div class="card-body">
                    <form action="../controlador/controlador.php" method="POST">
                        <input type="hidden" name="accion" value="insertar_antecedente">
                        <input type="hidden" name="id_paciente" value="<?php echo $paciente_encontrado['id']; ?>">
                        
                        <input type="hidden" name="id_usuario" value="<?php echo $_SESSION['user_id']; ?>">
                        
                        <input type="hidden" name="filtro_nombre_form" value="<?php echo htmlspecialchars($nombre_buscado); ?>">

                        <div class="form-group">
                            <label>Tipo de Antecedente</label>
                            <select name="tipo_antecedente" class="form-control" required>
                                <option value="">-- Seleccionar --</option>
                                <option value="Alergia">Alergia (Ej. Penicilina, Látex)</option>
                                <option value="Enfermedad Crónica">Enfermedad Crónica (Ej. Diabetes, Hipertensión)</option>
                                <option value="Medicación Actual">Medicación Actual (Ej. Anticoagulantes)</option>
                                <option value="Quirúrgico">Antecedente Quirúrgico</option>
                                <option value="Nota General">Nota General</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="4" placeholder="Escriba aquí los detalles..." required></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-info btn-block">Guardar Antecedente</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Historial Existente</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Tipo</th>
                                    <th>Descripción</th>
                                    <th>Registrado por</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($historial_paciente) > 0): ?>
                                    <?php foreach ($historial_paciente as $entrada): ?>
                                        <tr>
                                            <td><?php echo date("d/m/Y H:i", strtotime($entrada['fecha_registro'])); ?></td>
                                            <td><?php echo htmlspecialchars($entrada['tipo_antecedente']); ?></td>
                                            <td><?php echo htmlspecialchars($entrada['descripcion']); ?></td>
                                            <td><?php echo htmlspecialchars($entrada['nombre_usuario']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center">Este paciente no tiene antecedentes registrados.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div> <?php elseif (isset($_GET['filtro_nombre'])): ?>
        <div class="alert alert-danger">
            No se encontró ningún paciente que coincida con: "<?php echo htmlspecialchars($nombre_buscado); ?>"
        </div>
    <?php endif; ?>

</div>
<?php
// 4. Incluimos el footer
include_once "../includes/footer.php";
?>