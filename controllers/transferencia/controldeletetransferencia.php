<?php
header("Content-Type: application/json");

if (!isset($_POST['id'])) {
    echo json_encode(["success" => false, "message" => "Falta el ID."]);
    exit;
}

$id = $_POST['id'];

require_once '../../models/classInventario.php';
$modelo = new Inventario();

$resultado = $modelo->eliminarPorId($id); // suponiendo que existe este método

if ($resultado) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => "No se pudo eliminar el registro."]);
}



