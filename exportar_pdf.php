<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Mostrar errores para depuración (puedes quitarlo luego)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'conexion.php';

// Verifica si TCPDF está disponible
if(!file_exists('tcpdf_min/tcpdf.php')){
    die('TCPDF no encontrado. Descarga desde https://github.com/tecnickcom/TCPDF');
}
require_once('tcpdf_min/tcpdf.php');

// Obtener datos de proyectos
$result = $conn->query("SELECT * FROM proyectos ORDER BY id DESC");
if(!$result){
    die("Error al obtener proyectos: " . $conn->error);
}

// Crear PDF
$pdf = new TCPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Sistema Municipal');
$pdf->SetTitle('Reporte de Proyectos');
$pdf->SetMargins(15, 20, 15);
$pdf->AddPage();

// Título
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'Reporte de Proyectos - Sistema Municipal', 0, 1, 'C');
$pdf->Ln(5);

// Tabla
$pdf->SetFont('helvetica', '', 10);
$html = '<table border="1" cellpadding="4">
    <thead style="background-color:#007bff; color:white;">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Comunidad</th>
            <th>Estado</th>
            <th>Costo Total (Q)</th>
        </tr>
    </thead>
    <tbody>';

while ($row = $result->fetch_assoc()) {
    $html .= '<tr>
        <td>' . $row['id'] . '</td>
        <td>' . htmlspecialchars($row['nombre']) . '</td>
        <td>' . htmlspecialchars($row['comunidad']) . '</td>
        <td>' . ucfirst(str_replace('_', ' ', $row['estado'])) . '</td>
        <td>Q' . number_format($row['costo_total'], 2) . '</td>
    </tr>';
}

$html .= '</tbody></table>';
$pdf->writeHTML($html, true, false, true, false, '');

// Descargar PDF
$pdf->Output('reporte_proyectos.pdf', 'D');

