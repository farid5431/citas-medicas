<?php

require('./fpdf.php'); // Asumo que fpdf.php está en la misma carpeta
include '../../db.php';

class PDF extends FPDF
{
    // (Tu función Header() va aquí - la copié de tu reporte de pacientes)
    function Header()
    {
        global $conexion;
        $this->Image('Consultorio.jpg', 185, 5, 20);
        $this->SetFont('Arial', 'B', 19);
        $this->Cell(45);
        $this->SetTextColor(0, 0, 0);
        $this->Cell(110, 15, utf8_decode('Consultorio Carisma'), 1, 1, 'C', 0);
        $this->Ln(3);
        $this->SetTextColor(103);

        // ... (Todo tu código de Ubicación, Teléfono, Correo) ...
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(0, 6, utf8_decode("Ubicación : Av. Vienrich, Tarma N° 12651 "), 0, 1, 'R', 0);
        $this->Cell(0, 6, utf8_decode("Teléfono : 955969955 "), 0, 1, 'R', 0);
        $this->Cell(0, 6, utf8_decode("Correo : zullymarcos3@gmail.com"), 0, 1, 'R', 0);
        $this->Ln(10);

        /* TITULO DE LA TABLA */
        $this->SetTextColor(228, 100, 0);
        $this->Cell(50);
        $this->SetFont('Arial', 'B', 15);
        $this->Cell(100, 10, utf8_decode("REPORTE DE PACIENTES "), 0, 1, 'C', 0);
        $this->Ln(7);

        /* CAMPOS DE LA TABLA */
        $this->SetFillColor(228, 100, 0);
        $this->SetTextColor(255, 255, 255);
        $this->SetDrawColor(163, 163, 163);
        $this->SetFont('Arial', 'B', 11);
        $this->Cell(12, 10, utf8_decode('Folio'), 1, 0, 'C', 1);
        $this->Cell(70, 10, utf8_decode('Nombre/Apellido'), 1, 0, 'C', 1);
        $this->Cell(30, 10, utf8_decode('Sexo'), 1, 0, 'C', 1);
        $this->Cell(50, 10, utf8_decode('Correo'), 1, 0, 'C', 1);
        $this->Cell(30, 10, utf8_decode('Telefono'), 1, 1, 'C', 1); // Salto de línea
    }

    // (Tu función Footer() va aquí)
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $hoy = date('d/m/Y');
        $this->Cell(0, 10, utf8_decode($hoy), 0, 0, 'L');
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo() . '/{nb}', 0, 0, 'R');
    }
}

// --- INICIO DE LA LÓGICA DE FILTRADO ---

// 1. Consulta base
$sql_base = "SELECT * FROM pacientes";

// 2. Arrays para la consulta preparada
$where_clauses = []; // Almacena las condiciones (ej. "sexo = ?")
$params_types = "";    // Almacena los tipos (ej. "s")
$params_values = [];   // Almacena los valores (ej. "Masculino")

// 3. Revisar y añadir filtro de NOMBRE
if (!empty($_GET['filtro_nombre'])) {
    $where_clauses[] = "nombre LIKE ?"; // Añade la condición
    $params_types .= "s"; // 's' por string
    $params_values[] = "%" . $_GET['filtro_nombre'] . "%"; // Añade el valor con % para 'LIKE'
}

// 4. Revisar y añadir filtro de SEXO
if (!empty($_GET['filtro_sexo'])) {
    $where_clauses[] = "sexo = ?";
    $params_types .= "s";
    $params_values[] = $_GET['filtro_sexo'];
}

// 5. Construir la consulta final
if (count($where_clauses) > 0) {
    // Si hay filtros, los unimos con "AND"
    $sql_final = $sql_base . " WHERE " . implode(" AND ", $where_clauses);
} else {
    // Si no hay filtros, se usa la consulta base
    $sql_final = $sql_base;
}

// 6. Preparar y ejecutar la consulta de forma SEGURA
$stmt = mysqli_prepare($conexion, $sql_final);

if (count($params_values) > 0) {
    // Si hay parámetros, los vinculamos
    mysqli_stmt_bind_param($stmt, $params_types, ...$params_values);
}

mysqli_stmt_execute($stmt);
$resultado_pacientes = mysqli_stmt_get_result($stmt);

// --- FIN DE LA LÓGICA DE FILTRADO ---


// --- Creación del PDF ---
$pdf = new PDF();
$pdf->AddPage();
$pdf->AliasNbPages();

$i = 1; // Contador para el Folio
$pdf->SetFont('Arial', '', 12);
$pdf->SetDrawColor(163, 163, 163);

while ($datos_reporte = $resultado_pacientes->fetch_object()) {
    $pdf->Cell(12, 10, utf8_decode($i), 1, 0, 'C', 0);
    $pdf->Cell(70, 10, utf8_decode($datos_reporte->nombre), 1, 0, 'C', 0);
    $pdf->Cell(30, 10, utf8_decode($datos_reporte->sexo), 1, 0, 'C', 0);
    $pdf->Cell(50, 10, utf8_decode($datos_reporte->correo), 1, 0, 'C', 0);
    $pdf->Cell(30, 10, utf8_decode($datos_reporte->telefono), 1, 1, 'C', 0); // Salto de línea
    $i++;
}

mysqli_stmt_close($stmt);
$pdf->Output('Reporte_Pacientes.pdf', 'I');
?>