<?php
require '../../models/classPresupuesto.php';

$idempresa = $_POST['idempresa'];
$idpresupuesto = $_POST['idpresupuesto'];

$presupuesto = new Presupuesto();

// Ejecutar la actualización
$gestionarpresup = $presupuesto->updatepresupuesto($idempresa, $idpresupuesto);

// Devolver respuesta JSON
header('Content-Type: application/json');

// Verificar el resultado de la función y devolver respuesta adecuada
if ($gestionarpresup) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Presupuesto actualizado exitosamente.'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Error al actualizar el presupuesto.'
    ]);
}
?>
