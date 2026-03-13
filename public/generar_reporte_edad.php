<?php
// 1. IMPORTACIÓN DE LIBRERÍAS (Rutas corregidas para carpeta public)
// __DIR__ es la carpeta 'public', por eso usamos '/../' para subir un nivel
require_once __DIR__ . '/../libs/fpdf/fpdf.php';
require_once __DIR__ . '/../config/database.php';

// 2. CONFIGURACIÓN DE LA CLASE PDF
class PDF extends FPDF {

    function Row($data) {
        $widths = [25, 50, 30, 35, 20, 35];
        $nb = 0;

        // Calculate number of lines needed
        for($i=0;$i<count($data);$i++){
            $nb = max($nb, $this->NbLines($widths[$i], $data[$i]));
        }

        $h = 6 * $nb;

        // Page break check
        $this->CheckPageBreak($h);

        for($i=0;$i<count($data);$i++){
            $w = $widths[$i];
            $x = $this->GetX();
            $y = $this->GetY();

            $this->Rect($x, $y, $w, $h);

            $this->MultiCell($w, 6, $data[$i], 0);

            $this->SetXY($x+$w, $y);
        }

        $this->Ln($h);
    }

    function CheckPageBreak($h){
        if($this->GetY()+$h > $this->PageBreakTrigger){
            $this->AddPage($this->CurOrientation);
        }
    }

    function NbLines($w, $txt){
        $cw = &$this->CurrentFont['cw'];
        if($w==0)
            $w = $this->w-$this->rMargin-$this->x;
        $wmax = ($w-2*$this->cMargin)*1000/$this->FontSize;
        $s = str_replace("\r",'',$txt);
        $nb = strlen($s);
        if($nb>0 && $s[$nb-1]=="\n")
            $nb--;
        $sep = -1;
        $i = 0;
        $j = 0;
        $l = 0;
        $nl = 1;

        while($i<$nb){
            $c = $s[$i];
            if($c=="\n"){
                $i++;
                $sep = -1;
                $j = $i;
                $l = 0;
                $nl++;
                continue;
            }
            if($c==' ')
                $sep = $i;
            $l += $cw[$c];
            if($l>$wmax){
                if($sep==-1){
                    if($i==$j)
                        $i++;
                }
                else
                    $i = $sep+1;

                $sep = -1;
                $j = $i;
                $l = 0;
                $nl++;
            }
            else
                $i++;
        }
        return $nl;
    }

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
        $this->Cell(50, 8, 'DESCRIPCION', 1, 0, 'C', true);
        $this->Cell(30, 8, 'MARCA', 1, 0, 'C', true);
        $this->Cell(35, 8, 'MODELO', 1, 0, 'C', true);
        $this->Cell(20, 8, 'EDAD', 1, 0, 'C', true);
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

$query .= " ORDER BY (created_at) ASC";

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
        $start = new DateTime($a['created_at']);
        $today = new DateTime();

        $age = $today->diff($start);

        if (intval($age->format('%a')) <90) {
            $period = 'Activo';
        } elseif (intval($age->format('%a')) < 150) {
            $period = 'Lento';
        } elseif (intval($age->format('%a')) < 399) {
            $period = 'Viejo';
        } else {
            $period = 'Inventario Muerto';
        }
        
        $pdf->Row([
            utf8_decode($a['codigo']),
            utf8_decode($a['descripcion']),
            utf8_decode($a['nombre_marca'] ?? 'N/A'),
            utf8_decode($a['modelo']),
            utf8_decode($age->format('%a días')),
            utf8_decode($period)
        ]);
    }
}

$pdf->Output('I', 'Reporte_Inventario_Edad.pdf'); // 'I' envía el PDF al navegador