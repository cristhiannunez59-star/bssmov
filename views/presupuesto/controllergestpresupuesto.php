<?php
require '../../models/classPresupuesto.php';

// Obtener los parámetros de la URL
$idpresupuestoe = $_GET['idpresupuestoe'];
$idop = $_GET['idop'];
$idempresag = $_GET['idempresag'];
$idproducto = $_GET['idproducto'];
$cantidad1 = floatval($_GET['cantidad1']);
$referenciag = $_GET['referenciag'];

$presupuesto = new Presupuesto();
$updated = $presupuesto->updatepresupuestodetalles($idpresupuestoe, $idop, $idempresag, $idproducto, $cantidad1, $referenciag);

// Preparar la respuesta en formato JSON
$response = array();

if ($updated == false) {
    $response['status'] = 'error';
    $response['message'] = 'La cantidad ingresada excede el máximo permitido.';
} else {
    $response['status'] = 'success';
}

echo json_encode($response);
