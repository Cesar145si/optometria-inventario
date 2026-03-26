<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario_id'])) {
    http_response_code(403);
    exit('Acceso denegado. Inicia sesión primero.');
}

// ============================================================
// public/generar_reporte_critico.php
// Reporte de armazones con stock crítico.
//
// CORRECCIONES:
//   - Agrupa por código BASE (sin el sufijo -A, -B, -C… que se
//     genera automáticamente al agregar lotes). La lógica es:
//     si el código termina en '-' seguido de solo letras mayúsculas
//     (sufijo automático), se toma el código sin esa última parte.
//     De lo contrario se usa el código tal cual.
//   - Se SUMAN los cantidad_stock de todas las unidades del mismo
//     código base. Esto evita que ARM-001-A y ARM-001-B aparezcan
//     como dos filas con stock 1 cada una; ahora aparecen como
//     ARM-001 con stock 2.
//   - El filtro de cantidad mínima se aplica DESPUÉS de la suma
//     (HAVING en lugar de WHERE) para comparar contra el total
//     agrupado.
//   - Se mantiene compatibilidad con el parámetro ?cantidad=N
//     que define el umbral (por defecto 2).
// ============================================================

require_once __DIR__ . '/../libs/fpdf/fpdf.php';
require_once __DIR__ . '/../config/database.php';

// Umbral de stock crítico — se valida que sea un entero positivo
$cantidad = intval(trim($_GET['cantidad'] ?? '2'));
if ($cantidad < 1) $cantidad = 2;

class PDFCritico extends FPDF
{
    public $umbral = 2;

    function Row($data, $widths) {
        $nb = 0;
        for ($i = 0; $i < count($data); $i++) {
            $nb = max($nb, $this->NbLines($widths[$i], $data[$i]));
        }
        $h = 6 * $nb;
        $this->CheckPageBreak($h);
        for ($i = 0; $i < count($data); $i++) {
            $w = $widths[$i];
            $x = $this->GetX(); $y = $this->GetY();
            $this->Rect($x, $y, $w, $h);
            $this->MultiCell($w, 6, $data[$i], 0);
            $this->SetXY($x + $w, $y);
        }
        $this->Ln($h);
    }

    function CheckPageBreak($h) {
        if ($this->GetY() + $h > $this->PageBreakTrigger)
            $this->AddPage($this->CurOrientation);
    }

    function NbLines($w, $txt) {
        $cw = &$this->CurrentFont['cw'];
        if ($w == 0) $w = $this->w - $this->rMargin - $this->x;
        $wmax = ($w - 2 * $this->cMargin) * 1000 / $this->FontSize;
        $s = str_replace("\r", '', $txt);
        $nb = strlen($s);
        if ($nb > 0 && $s[$nb-1] == "\n") $nb--;
        $sep = -1; $i = 0; $j = 0; $l = 0; $nl = 1;
        while ($i < $nb) {
            $c = $s[$i];
            if ($c == "\n") { $i++; $sep=-1; $j=$i; $l=0; $nl++; continue; }
            if ($c == ' ') $sep = $i;
            $l += $cw[$c];
            if ($l > $wmax) {
                if ($sep == -1) { if ($i == $j) $i++; } else $i = $sep + 1;
                $sep=-1; $j=$i; $l=0; $nl++;
            } else $i++;
        }
        return $nl;
    }

    function Header() {
        if (file_exists(__DIR__ . '/assets/img/Logo.png'))
            $this->Image(__DIR__ . '/assets/img/Logo.png', 10, 8, 22);

        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, utf8_decode('CLÍNICA DE OPTOMETRÍA - OPTISTOCK'), 0, 1, 'C');
        $this->SetFont('Arial', 'I', 10);
        $this->Cell(0, 5, utf8_decode('Reporte de Inventario Crítico (Stock < ' . $this->umbral . ')'), 0, 1, 'C');
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(100);
        $this->Cell(0, 4, utf8_decode('Armazones agrupados por código base; stock sumado de todas sus unidades'), 0, 1, 'C');
        $this->SetTextColor(0);
        $this->Ln(3);

        $this->SetFillColor(25, 135, 84);
        $this->SetTextColor(255);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(30, 8, utf8_decode('CÓDIGO BASE'),  1, 0, 'C', true);
        $this->Cell(55, 8, utf8_decode('DESCRIPCIÓN'),  1, 0, 'C', true);
        $this->Cell(35, 8, 'MARCA',                     1, 0, 'C', true);
        $this->Cell(35, 8, 'MODELO',                    1, 0, 'C', true);
        $this->Cell(25, 8, 'UNIDADES',                  1, 0, 'C', true);
        $this->Cell(25, 8, 'STOCK TOTAL',               1, 1, 'C', true);
        $this->SetTextColor(0);
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10,
            utf8_decode('Generado el ' . date('d/m/Y H:i') . '   -   Página ') . $this->PageNo() . '/{nb}',
            0, 0, 'C');
    }
}

// ── Query principal ───────────────────────────────────────────
// Se usa REGEXP_REPLACE para quitar el sufijo alfabético automático
// (-A, -B, -AA…) y obtener el código base.
// La expresión '-[A-Z]+$' coincide con: guion + una o más letras
// mayúsculas al final del código.
//
// Luego se agrupa por ese código base y se suma el stock.
// El HAVING filtra los grupos con stock total < umbral.

$where  = '';
$params = [':umbral' => $cantidad];

if (!empty($_GET['buscar'])) {
    $b = '%' . $_GET['buscar'] . '%';
    $where .= ' AND (a.codigo LIKE :b1 OR a.modelo LIKE :b2 OR a.descripcion LIKE :b3)';
    $params['b1'] = $b; $params['b2'] = $b; $params['b3'] = $b;
}

if (!empty($_GET['estado'])) {
    $estados_validos = ['disponible', 'baja', 'en_garantia', 'dañado', 'donado', 'inventario_muerto'];
    if (in_array($_GET['estado'], $estados_validos)) {
        $where .= ' AND a.estado = :estado';
        $params['estado'] = $_GET['estado'];
    }
}

// REGEXP_REPLACE quita '-[A-Z]+' al final → obtiene el código base
// COUNT(a.id) = número de registros (unidades individuales) del grupo
// SUM(a.cantidad_stock) = stock total del grupo
$sql = "
    SELECT
        REGEXP_REPLACE(a.codigo, '-[A-Z]+\$', '')  AS CODIGO_BASE,
        a.descripcion,
        a.modelo,
        m.nombre                                    AS nombre_marca,
        COUNT(a.id)                                 AS UNIDADES,
        SUM(a.cantidad_stock)                       AS STOCK_TOTAL
    FROM armazones a
    LEFT JOIN marcas_armazon m ON m.id = a.marca_id
    WHERE 1=1 $where
    GROUP BY
        REGEXP_REPLACE(a.codigo, '-[A-Z]+\$', ''),
        a.descripcion,
        a.modelo,
        m.nombre
    HAVING SUM(a.cantidad_stock) < :umbral
    ORDER BY STOCK_TOTAL ASC, CODIGO_BASE ASC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$armazones = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ── Generar PDF ───────────────────────────────────────────────
$pdf = new PDFCritico('P', 'mm', 'A4');
$pdf->umbral = $cantidad;
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 9);

$widths = [30, 55, 35, 35, 25, 25];

if (empty($armazones)) {
    $pdf->SetFont('Arial', 'I', 10);
    $pdf->Cell(0, 10, utf8_decode('No hay armazones con stock crítico (< ' . $cantidad . ').'), 0, 1, 'C');
} else {
    foreach ($armazones as $a) {
        $pdf->Row([
            utf8_decode($a['CODIGO_BASE']),
            utf8_decode($a['descripcion'] ?? ''),
            utf8_decode($a['nombre_marca'] ?? 'N/A'),
            utf8_decode($a['modelo'] ?? ''),
            utf8_decode((string)$a['UNIDADES']),
            utf8_decode((string)$a['STOCK_TOTAL']),
        ], $widths);
    }
    $pdf->Ln(2);
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->Cell(0, 6,
        utf8_decode('Total: ' . count($armazones) . ' código(s) de armazón con stock crítico'),
        0, 1, 'R');
}

$pdf->Output('I', 'Reporte_Inventario_Critico_' . date('Ymd') . '.pdf');