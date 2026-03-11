<?php


require_once __DIR__ . '/../../../config/database.php';


$codigo = $_POST['codigo'];

if ($_POST['descripcion'] != "") {
    $desc = "'" . $_POST['descripcion'] . "'";
} else {
    $desc = "NULL";
}

$area = $_POST['area'];

$marca_id = $_POST['marca'];

$material = $_POST['material'];

$modelo = $_POST['modelo'];

if ($_POST['proveedor'] != "") {
    $provedor = $_POST['proveedor'];
} else {
    $provedor = "NULL";
}

if (isset($_POST['garantia'])) {
    $garantia = "1";
} else {
    $garantia = "0";
}

$stock = $_POST['stock'];

$sql = "INSERT INTO armazones (
codigo,
descripcion,
area,
marca_id,
material,
modelo,
proveedor_id,
tiene_garantia,
cantidad_stock,
costo,
estado,
created_by
) VALUES (
'" . $codigo . "',
" . $desc . ",
'" . $area . "',
" . $marca_id . ",
'" . $material . "',
'" . $modelo . "',
" . $provedor . ",
" . $garantia . ",
". $stock . ",
NULL,
'disponible',
1
)";

try {
    $result = $pdo -> query($sql);
    http_response_code(201);
    header("refresh:0,url=/optometria-inventario/public/index.php?view=inventario");
    die("Creado con exito");
} catch (PDOException $e) {
    http_response_code(500);
    header("refresh:5,url=/optometria-inventario/public/index.php?view=agregar_armazon");
    die("Error al crear la cita." . $e);
}

?>