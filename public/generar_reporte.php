<?php
// 1. IMPORTACIÓN DE LIBRERÍAS (Rutas corregidas para carpeta public)
// __DIR__ es la carpeta 'public', por eso usamos '/../' para subir un nivel
require_once __DIR__ . '/../libs/fpdf/fpdf.php';
require_once __DIR__ . '/../config/database.php';

// 2. CONFIGURACIÓN DE LA CLASE PDF
class PDF extends FPDF {
    // Cabecera del reporte
    function Header() {
        // Logo - Ajusta la ruta si es necesario
        if(file_exists('assets/img/Logo.png')){
            $this->Image('assets/img/Logo.png', 10, 8, 22);
        }
        
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, utf8_decode('CLÍNICA DE OPTOMETRÍA - OPTISTOCK'), 0, 1, 'C');
        $this->SetFont('Arial', 'I', 10);
        $this->Cell(0, 5, utf8_decode('Reporte de Inventario de Armazones'), 0, 1, 'C');
        $this->Ln(15);

        // Encabezados de la tabla (Colores verdes como tu botón)
        $this->SetFillColor(25, 135, 84); 
        $this->SetTextColor(255);
        $this->SetFont('Arial', 'B', 10);
        
        // Celdas del encabezado: Ancho, Alto, Texto, Borde, Siguiente, Alineación, Relleno
        $this->Cell(25, 8, 'CODIGO', 1, 0, 'C', true);
        $this->Cell(60, 8, 'DESCRIPCION', 1, 0, 'C', true);
        $this->Cell(35, 8, 'MARCA', 1, 0, 'C', true);
        $this->Cell(35, 8, 'MODELO', 1, 0, 'C', true);
        $this->Cell(35, 8, 'ESTADO', 1, 1, 'C', true);
        $this->SetTextColor(0); // Volver a texto negro
    }

    // Pie de página
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, utf8_decode('Página ').$this->PageNo().'/{nb}', 0, 0, 'C');
    }
}

// 3. LÓGICA DE DATOS Y FILTROS
$query = "
    SELECT a.*, m.nombre AS nombre_marca, p.nombre AS nombre_proveedor
    FROM armazones a
    LEFT JOIN marcas_armazon m ON m.id = a.marca_id
    LEFT JOIN proveedores p    ON p.id = a.proveedor_id
    WHERE 1=1
";
$params = [];

// Filtro de búsqueda (código o modelo)
if (!empty($_GET['buscar'])) {
    $busqueda = "%" . $_GET['buscar'] . "%";
    $query .= " AND (codigo LIKE ? OR modelo LIKE ? OR descripcion LIKE ?)";
    $params = [$busqueda, $busqueda, $busqueda];
}

// Filtro de estado
if (!empty($_GET['estado'])) {
    $query .= " AND LOWER(estado) = ?";
    $params[] = strtolower($_GET['estado']);
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$armazones = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 4. GENERACIÓN DEL PDF
$pdf = new PDF('P', 'mm', 'A4'); // P = Retrato, mm = milímetros, A4 = Tamaño papel
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 9);

if (empty($armazones)) {
    $pdf->Cell(0, 10, utf8_decode('No se encontraron resultados para los filtros aplicados.'), 0, 1, 'C');
} else {
    foreach ($armazones as $a) {
        $pdf->Cell(25, 7, utf8_decode($a['codigo']), 1);
        $pdf->Cell(60, 7, utf8_decode(substr($a['descripcion'], 0, 35)), 1);
        $pdf->Cell(35, 7, utf8_decode($a['nombre_marca'] ?? 'N/A'), 1);
        $pdf->Cell(35, 7, utf8_decode($a['modelo']), 1);
        $pdf->Cell(35, 7, utf8_decode($a['estado']), 1, 1);
    }
}

$pdf->Output('I', 'Reporte_Inventario.pdf'); // 'I' envía el PDF al navegador