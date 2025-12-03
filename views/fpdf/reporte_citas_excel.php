<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 1. Incluimos la BD y el autoload de Composer
include '../../db.php';              // Ajusta ruta si es necesario
require '../../vendor/autoload.php'; // PhpSpreadsheet

// 2. Usamos las clases de PhpSpreadsheet
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// 3. Array para traducir los meses
$meses = [
    1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
    5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
    9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre'
];

// 4. Creamos el archivo Excel
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Reporte de Citas');

// 5. Cabeceras de la tabla
$sheet->setCellValue('A1', 'NumCita#');
$sheet->setCellValue('B1', 'Fecha Cita');
$sheet->setCellValue('C1', 'Horario');
$sheet->setCellValue('D1', 'Paciente');
$sheet->setCellValue('E1', 'Doctor');
$sheet->setCellValue('F1', 'Tipo de Atención');
$sheet->setCellValue('G1', 'Precio (S/)');
$sheet->setCellValue('H1', 'Estado');
$sheet->setCellValue('I1', 'Observación');

// 6. Negrita en cabeceras
$sheet->getStyle('A1:I1')->getFont()->setBold(true);

// 7. Fechas del filtro
$fecha_inicio = $_GET['fech_ini'] ?? null;
$fecha_fin    = $_GET['fech_fin'] ?? null;

if (!$fecha_inicio || !$fecha_fin) {
    die("Error: Debe proporcionar una fecha de inicio y una fecha de fin.");
}

// 8. Consulta con PRECIO (mismo criterio que el PDF)
$sql = "SELECT 
            c.id,
            c.fecha,
            c.hora,
            pacientes.nombre         AS paciente,
            doctor.nombres           AS doctor,
            especialidades.nombre    AS nom,
            IF(c.total IS NULL OR c.total = 0, especialidades.precio, c.total) AS precio,
            c.observacion,
            e.estado
        FROM citas c
        LEFT JOIN estado e         ON c.estado = e.id
        INNER JOIN pacientes       ON pacientes.id = c.id_paciente
        INNER JOIN doctor          ON doctor.id = c.id_doctor
        INNER JOIN especialidades  ON especialidades.id = c.id_especialidad
        WHERE c.fecha BETWEEN ? AND ?
        ORDER BY c.fecha ASC";

$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "ss", $fecha_inicio, $fecha_fin);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);

// 9. Rellenar filas
$fila_excel = 2;
$contador = 1;
$total_ganancia = 0;

while ($fila = mysqli_fetch_assoc($resultado)) {

    // Formato de hora
    $hora_formateada = date("g:i a", strtotime($fila['hora']));

    // Formato de fecha
    $timestamp = strtotime($fila['fecha']);
    $dia      = date('d', $timestamp);
    $mes_num  = (int)date('n', $timestamp);
    $anio     = date('Y', $timestamp);
    $fecha_formateada = "$dia de " . $meses[$mes_num] . " de $anio";

    $precio = (float)$fila['precio'];
    $total_ganancia += $precio; // si quieres solo atendidas, aquí se puede filtrar

    // Escribir datos
    $sheet->setCellValue('A' . $fila_excel, $contador); // NumCita consecutivo
    $sheet->setCellValue('B' . $fila_excel, $fecha_formateada);
    $sheet->setCellValue('C' . $fila_excel, $hora_formateada);
    $sheet->setCellValue('D' . $fila_excel, $fila['paciente']);
    $sheet->setCellValue('E' . $fila_excel, $fila['doctor']);
    $sheet->setCellValue('F' . $fila_excel, $fila['nom']);
    $sheet->setCellValue('G' . $fila_excel, $precio);
    $sheet->setCellValue('H' . $fila_excel, $fila['estado']);
    $sheet->setCellValue('I' . $fila_excel, $fila['observacion']);

    $contador++;
    $fila_excel++;
}

// 10. Mostrar la ganancia total en la fila siguiente
$sheet->setCellValue('F' . $fila_excel, 'Ganancia Total:');
$sheet->setCellValue('G' . $fila_excel, $total_ganancia);
$sheet->getStyle('F' . $fila_excel . ':G' . $fila_excel)->getFont()->setBold(true);

// 11. Ajustar ancho de columnas
foreach (range('A', 'I') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// 12. Headers para descarga
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Reporte_Citas.xlsx"');
header('Cache-Control: max-age=0');

// 13. Generar archivo
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');

mysqli_stmt_close($stmt);
exit;
