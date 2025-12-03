<?php

require('./fpdf.php');
include '../../db.php'; // Conexión a la BD

// Array para traducir los meses a español
$meses = [
    1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
    5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
    9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre'
];

class PDF extends FPDF
{
    // Cabecera
    function Header()
    {
        $this->Image('Consultorio.jpg', 240, 5, 20);
        $this->SetFont('Arial', 'B', 19);
        $this->Cell(45);
        $this->SetTextColor(0, 0, 0);
        $this->Cell(175, 15, utf8_decode('Consultorio Carisma'), 1, 1, 'C', 0);
        $this->Ln(3);
        $this->SetTextColor(103);

        $this->SetFont('Arial', 'B', 10);
        $this->Cell(0, 6, utf8_decode("Ubicación : Av. Vienrich, Tarma N° 12651 "), 0, 1, 'R', 0);
        $this->Cell(0, 6, utf8_decode("Teléfono : 955969955 "), 0, 1, 'R', 0);
        $this->Cell(0, 6, utf8_decode("Correo : zullymarcos3@gmail.com"), 0, 1, 'R', 0);
        $this->Cell(0, 6, utf8_decode("Sucursal : Tarma"), 0, 1, 'R', 0);
        $this->Ln(5);

        // Título
        $this->SetTextColor(228, 100, 0);
        $this->Cell(50);
        $this->SetFont('Arial', 'B', 15);
        $this->Cell(170, 10, utf8_decode("REPORTE DE CITAS"), 0, 1, 'C', 0);
        $this->Ln(7);

        // Encabezado tabla
        $this->SetFillColor(228, 100, 0);
        $this->SetTextColor(255, 255, 255);
        $this->SetDrawColor(163, 163, 163);
        $this->SetFont('Arial', 'B', 11);
        $this->Cell(50, 10, utf8_decode('Doctor'), 1, 0, 'C', 1);
        $this->Cell(45, 10, utf8_decode('Fecha'), 1, 0, 'C', 1);
        $this->Cell(25, 10, utf8_decode('Hora'), 1, 0, 'C', 1);
        $this->Cell(50, 10, utf8_decode('Paciente'), 1, 0, 'C', 1);
        $this->Cell(45, 10, utf8_decode('Atención'), 1, 0, 'C', 1);
        $this->Cell(30, 10, utf8_decode('Precio (S/)'), 1, 0, 'C', 1);
        $this->Cell(35, 10, utf8_decode('Estado'), 1, 1, 'C', 1);
    }

    // Pie de página
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $hoy = date('d/m/Y');
        $this->Cell(0, 10, utf8_decode($hoy), 0, 0, 'L');
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo() . '/{nb}', 0, 0, 'R');
    }
}

// --- Inicio del cuerpo ---
$pdf = new PDF();
$pdf->AddPage("landscape");
$pdf->AliasNbPages();

$pdf->SetFont('Arial', '', 11);
$pdf->SetDrawColor(163, 163, 163);

// Fechas recibidas
$fecha_inicio = $_GET['fech_ini'] ?? null;
$fecha_fin = $_GET['fech_fin'] ?? null;

if (!$fecha_inicio || !$fecha_fin) {
    die("Error: Fechas no proporcionadas.");
}

// Consulta con precios
$sql = "SELECT 
            c.id,
            c.fecha,
            c.hora,
            pacientes.nombre AS paciente,
            doctor.nombres AS doctor,
            especialidades.nombre AS especialidad,
            IF(c.total IS NULL OR c.total = 0, especialidades.precio, c.total) AS precio,
            c.observacion,
            c.fecha_registro,
            e.estado
        FROM citas c
        LEFT JOIN estado e ON c.estado = e.id
        INNER JOIN pacientes ON pacientes.id = c.id_paciente
        INNER JOIN doctor ON doctor.id = c.id_doctor
        INNER JOIN especialidades ON especialidades.id = c.id_especialidad
        WHERE c.fecha BETWEEN ? AND ?
        ORDER BY c.fecha ASC";

$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "ss", $fecha_inicio, $fecha_fin);
mysqli_stmt_execute($stmt);
$consulta_reporte_citas = mysqli_stmt_get_result($stmt);

$total_ganancia = 0; // acumulador

while ($datos = $consulta_reporte_citas->fetch_object()) {
    $hora_formateada = date("g:i a", strtotime($datos->hora));

    $timestamp = strtotime($datos->fecha);
    $dia = date('d', $timestamp);
    $mes_num = (int)date('n', $timestamp);
    $anio = date('Y', $timestamp);
    $fecha_formateada = "$dia de " . $meses[$mes_num] . " de $anio";

    $precio = (float)$datos->precio;
    $total_ganancia += $precio;

    $pdf->Cell(50, 10, utf8_decode($datos->doctor), 1, 0, 'C', 0);
    $pdf->Cell(45, 10, utf8_decode($fecha_formateada), 1, 0, 'C', 0);
    $pdf->Cell(25, 10, utf8_decode($hora_formateada), 1, 0, 'C', 0);
    $pdf->Cell(50, 10, utf8_decode($datos->paciente), 1, 0, 'C', 0);
    $pdf->Cell(45, 10, utf8_decode($datos->especialidad), 1, 0, 'C', 0);
    $pdf->Cell(30, 10, 'S/ ' . number_format($precio, 2), 1, 0, 'C', 0);
    $pdf->Cell(35, 10, utf8_decode($datos->estado), 1, 1, 'C', 0);
}

// Línea final con total
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 13);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(245, 10, utf8_decode("GANANCIA TOTAL:"), 1, 0, 'R', 0);
$pdf->SetTextColor(228, 100, 0);
$pdf->Cell(35, 10, 'S/ ' . number_format($total_ganancia, 2), 1, 1, 'C', 0);

mysqli_stmt_close($stmt);
$pdf->Output('Reporte_Citas.pdf', 'I');
?>
