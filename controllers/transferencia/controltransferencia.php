<?php
header('Content-Type: application/json'); // Asegurar que la respuesta sea JSON

// Verificar que la solicitud sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Método no permitido."]);
    exit;
}

// Recoger todos los valores enviados por el formulario
$idempresa = isset($_POST['idempresa']) ? trim($_POST['idempresa']) : null;
$idusuario = isset($_POST['idusuario']) ? trim($_POST['idusuario']) : null;
$fecha = isset($_POST['fecha']) ? trim($_POST['fecha']) : null;
$id = isset($_POST['id']) ? trim($_POST['id']) : null;
$origen = isset($_POST['origen']) ? trim($_POST['origen']) : null;
$destino = isset($_POST['destino']) ? trim($_POST['destino']) : null;
$concepto = isset($_POST['concepto']) ? trim($_POST['concepto']) : null;
$observacion = isset($_POST['observacion']) ? trim($_POST['observacion']) : null;

// Validar que ningún campo obligatorio esté vacío
if (empty($fecha) || empty($id) || empty($origen) || empty($destino) || empty($concepto)) {
    echo json_encode(["success" => false, "message" => "Todos los campos son obligatorios."]);
    exit;
}

// Incluir la clase de base de datos
require_once '../../models/classInventario.php';

try {
    $consulta = new Inventario();
    $transferencia = $consulta->inserttransferencia($idempresa, $idusuario,$id, $origen, $destino, $concepto, $observacion);

    if ($transferencia) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => "Error al guardar la transferencia."]);
    }
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Error del servidor: " . $e->getMessage()]);
}
?>
