<?php
header('Content-Type: application/json'); // Asegurar que la respuesta sea JSON


$idempresa = $_POST['idempresa'];
$idusuario = $_POST['idempresa'];
$id = $_POST['id'];
$proveedor = $_POST['codigoProveedor'];
$deposito = $_POST['deposito'];
$condicion = $_POST['condicion'];
$observacion = $_POST['observacion'];



// Incluir la clase de base de datos
require_once '../../models/classInventario.php';

try {
    $consulta = new Inventario();
    $recepcion = $consulta->insertrecepcion($idempresa, $idusuario,$id, $proveedor, $deposito, $condicion, $observacion);

    if ($recepcion) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => "Error al guardar la transferencia."]);
    }
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Error del servidor: " . $e->getMessage()]);
}
?>
