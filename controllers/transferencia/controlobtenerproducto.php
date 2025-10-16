<?php
header("Content-Type: application/json"); 

if (!isset($_POST['barra']) || empty($_POST['barra'])) {
    echo json_encode(["success" => false, "message" => "Código de barras vacío."]);
    exit;
}

$busqueda = strtoupper(trim($_POST['barra'])); 

require_once('../../models/classInventario.php');
$consulta = new Inventario();

$resultado = $consulta->obtenerproduc($busqueda);

if ($resultado["success"]) {
    echo json_encode([
        "success" => true,
        "codigo" => $resultado['data']['ID_PRODUCTO'],
       "nombre" => utf8_encode($resultado['data']['DESCRIPCION'])

    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => $resultado["message"]
    ]);
}