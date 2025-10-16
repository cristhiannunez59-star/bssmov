<?php
header("Content-Type: application/json");

if (!isset($_POST['codigo']) || empty($_POST['codigo'])) {
    echo json_encode(["success" => false, "message" => "Código vacío."]);
    exit;
}

$busqueda = strtoupper(trim($_POST['codigo']));

require_once('../../models/classInventario.php');
$consulta = new Inventario();

$resultado = $consulta->obtenerproveedor($busqueda);

if (!empty($resultado)) {
    echo json_encode([
        "success" => true,
        "nombre" => $resultado[0]['RAZONSOCIAL'], // Confirmá que este sea el campo correcto
        "documento" => $resultado[0]['DOCUMENTO'] // Nuevo campo agregado
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Proveedor no encontrado."
    ]);
}
