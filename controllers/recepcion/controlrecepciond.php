<?php
header('Content-Type: application/json'); // Asegurar que la respuesta sea JSON

// Verificar que la solicitud sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Método no permitido."]);
    exit;
}


$id = $_POST['id'];
$idempresa = $_POST['idempresa'];
$codigo = $_POST['codigo'];
$cantidad = $_POST['cantidad'];

require_once '../../models/classInventario.php';

try {
    $consulta = new Inventario();
    $recepciond = $consulta->insertrecepciond($id, $idempresa, $codigo, $cantidad);

    if ($recepciond) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => "Error al guardar la transferencia."]);
    }
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Error del servidor: " . $e->getMessage()]);
}
?>
