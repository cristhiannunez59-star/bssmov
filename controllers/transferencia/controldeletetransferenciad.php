<?php
header("Content-Type: application/json");

if (!isset($_POST['id'])) {
    echo json_encode(["success" => false, "message" => "Falta el ID."]);
    exit;
}

$id = $_POST['id'];

require_once '../../models/classInventario.php';
$modelo = new Inventario();

$resultado = $modelo->deletetransferenciad($id);

echo json_encode(["success" => $resultado]);
