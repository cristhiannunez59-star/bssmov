<?php
header("Content-Type: application/json");

if (!isset($_POST['id'])) {
    echo json_encode(["success" => false, "message" => "Falta el ID."]);
    exit;
}

$id = $_POST['id'];
$empresa = $_POST['empresa'];
$tipo = $_POST['tipo'];
$producto = $_POST['producto'];
$empresag = $_POST['empresa_grupo'];
$orden = $_POST['orden'];

require_once '../../models/classInventario.php';
$modelo = new Inventario();

$resultado = $modelo->deleteordencomprad($id, $empresa, $tipo, $producto, $empresag, $orden);

echo json_encode(["success" => $resultado]);
