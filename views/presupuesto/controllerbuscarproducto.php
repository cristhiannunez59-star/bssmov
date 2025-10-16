<?php
require '../../models/classPresupuesto.php';

// Obtén los parámetros de la URL
$barra = isset($_GET['barra']) ? $_GET['barra'] : null;
$idempresa = isset($_GET['idempresa']) ? $_GET['idempresa'] : null;
$idpresupuesto = isset($_GET['idpresupuesto']) ? $_GET['idpresupuesto'] : null;

$presupuesto = new Presupuesto();

// Llama al método obtenerdetallepresupuesto
$presupuestod = $presupuesto->obtenerdetallepresupuesto($idempresa, $idpresupuesto, $barra);

// Si encuentra el detalle, devolver una respuesta de éxito
if ($presupuestod) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Producto encontrado'
    ]);
} else {
    // Si no encuentra coincidencias, devolver un error
    echo json_encode([
        'status' => 'error',
        'message' => 'No se encontró el producto'
    ]);
}
