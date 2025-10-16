<?php
require '../../models/classPresupuesto.php';

$barra = $_GET['barra'];
$idempresa = $_GET['idempresa'];
$idpresupuesto = $_GET['idpresupuesto'];

$presupuesto = new Presupuesto();
// Llama a la función y captura el resultado (puede ser 'NO_REGISTRADO', 'CANTIDAD_EXCEDIDA' o true)
$presupuestod = $presupuesto->updatepresupuestodetalle($barra, $idempresa, $idpresupuesto);

// Preparar la respuesta en formato JSON
$response = array();

// Verificar el resultado y preparar los mensajes adecuados
if ($presupuestod === 'NO_REGISTRADO') {
    // Si el producto no está registrado en el presupuesto
    $response['status'] = 'error';
    $response['message'] = 'Este producto no está registrado en el presupuesto.';
} elseif ($presupuestod === 'CANTIDAD_EXCEDIDA') {
    // Si la cantidad excede el límite permitido
    $response['status'] = 'error';
    $response['message'] = 'La cantidad supera el stock disponible en el presupuesto.';
} else {
    // Si todo está bien, enviar estado success
    $response['status'] = 'success';
    $response['message'] = 'El presupuesto se actualizó correctamente.';
}

// Enviar la respuesta como JSON
echo json_encode($response);
?>
