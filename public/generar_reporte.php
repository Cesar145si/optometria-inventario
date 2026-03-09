<?php
// /Celeris/src/views/publicas/generar_reporte.php
require_once __DIR__ . '/../libs/fpdf/fpdf.php';
require_once __DIR__ . '/../config/database.php';

// 1. CAPTURAR EL MODO Y DATOS (JS envía por POST)
$modo   = $_POST['modo'] ?? '';
$inicio = $_POST['inicio'] ?? '';
$fin    = $_POST['fin'] ?? '';
$ids    = $_POST['ids'] ?? '';

// 2. LÓGICA DE DATOS Y FILTROS
$query = "
    SELECT a.*, m.nombre AS nombre_marca, p.nombre AS nombre_proveedor
    FROM armazones a
    LEFT JOIN marcas_armazon m ON m.id = a.marca_id
    LEFT JOIN proveedores p    ON p.id = a.proveedor_id
    WHERE 1=1
";
$params = [];

// APLICAR FILTROS SEGÚN EL MODO
// Nota: Se agregó "a." antes de created_at para evitar ambigüedades en SQL
if ($modo === 'mes') {
    $query .= " AND MONTH(a.created_at) = MONTH(CURRENT_DATE()) 
                AND YEAR(a.created_at) = YEAR(CURRENT_DATE())";
} 
elseif ($modo === 'rango' && !empty($inicio) && !empty($fin)) {
    $query .= " AND a.created_at BETWEEN ? AND ?";
    $params[] = $inicio . " 00:00:00";
    $params[] = $fin . " 23:59:59";
}
elseif ($modo === 'manual' && !empty($ids)) {
    $listaIds = explode(',', $ids);
    $placeholders = implode(',', array_fill(0, count($listaIds), '?'));
    $query .= " AND a.id IN ($placeholders)";
    $params = $listaIds;
}

$query .= " ORDER BY a.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$armazones = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 3. DEFINICIÓN DE LA CLASE PDF (Diseño de la Clínica)
class PDF extends FPDF {
    function Header() {
        $verde_clinica = [45, 114, 53]; // Verde de tu logo
        
        // Logo (Ruta ajustada para asegurar que lo encuentre)
        if(file_exists(__DIR__ . '/../../public/assets/img/Logo.png')){
            $this->Image(__DIR__ . '/../../public/assets/img/Logo.png', 10, 8, 20);
        }

        $this->SetFont('Arial', 'B', 15);
        $this->SetTextColor($verde_clinica[0], $verde_clinica[1], $verde_clinica[2]);
        $this->Cell(0, 10, utf8_decode('CLÍNICA DE OPTOMETRÍA - OPTISTOCK'), 0, 1, 'C');
        
        $this->SetFont('Arial', 'I', 10);
        $this->SetTextColor(100);
        $this->Cell(0, 5, utf8_decode('Reporte Detallado de Inventario'), 0, 1, 'C');
        $this->Ln(10);

        // Encabezados de Tabla con tu color verde
        $this->SetFillColor($verde_clinica[0], $verde_clinica[1], $verde_clinica[2]);
        $this->SetTextColor(255);
        $this->SetFont('Arial', 'B', 10);
        
        $this->Cell(25, 8, 'CODIGO', 1, 0, 'C', true);
        $this->Cell(65, 8, 'DESCRIPCION', 1, 0, 'C', true);
        $this->Cell(30, 8, 'MARCA', 1, 0, 'C', true);
        $this->Cell(35, 8, 'MODELO', 1, 0, 'C', true);
        $this->Cell(35, 8, 'ESTADO', 1, 1, 'C', true);
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(120);
        $this->Cell(0, 10, utf8_decode('Página ').$this->PageNo().'/{nb}', 0, 0, 'C');
        $this->Cell(0, 10, 'Generado el: '.date('d/m/Y H:i'), 0, 0, 'R');
    }
}

// 4. GENERACIÓN DEL CONTENIDO
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 9);
$pdf->SetTextColor(0);

if (empty($armazones)) {
    $pdf->Ln(20);
    $pdf->Cell(0, 10, utf8_decode('No se encontraron registros para los criterios seleccionados.'), 0, 1, 'C');
} else {
    $fill = false;
    $pdf->SetFillColor(245, 245, 245); // Gris muy claro para filas

    foreach ($armazones as $a) {
        $pdf->Cell(25, 7, utf8_decode($a['codigo']), 1, 0, 'C', $fill);
        
        $desc = strlen($a['descripcion']) > 35 ? substr($a['descripcion'], 0, 32) . '...' : $a['descripcion'];
        $pdf->Cell(65, 7, utf8_decode($desc), 1, 0, 'L', $fill);
        
        // CORREGIDO: Se imprime el nombre de la marca en lugar del ID
        $marca = !empty($a['nombre_marca']) ? $a['nombre_marca'] : 'N/A';
        $pdf->Cell(30, 7, utf8_decode($marca), 1, 0, 'C', $fill);
        
        $pdf->Cell(35, 7, utf8_decode($a['modelo']), 1, 0, 'C', $fill);
        
        // Colores para el estado
        $est = strtoupper($a['estado']);
        if($est == 'DISPONIBLE') $pdf->SetTextColor(0, 128, 0);
        elseif($est == 'BAJA') $pdf->SetTextColor(200, 0, 0);
        else $pdf->SetTextColor(150, 150, 0);
        
        $pdf->Cell(35, 7, $est, 1, 1, 'C', $fill);
        
        $pdf->SetTextColor(0);
        $fill = !$fill; // Alternar color
    }
}

$pdf->Output('I', 'Reporte_Inventario.pdf');