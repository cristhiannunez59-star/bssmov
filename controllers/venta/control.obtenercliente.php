<?php
require_once('../../models/classVentas.php');

// Suponiendo que tienes una instancia del modelo Ventas
$ventas = new Ventas();

header('Content-Type: application/json');

$response = array('error' => 'Error desconocido');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['cedula'])) {
        $cedula = $_POST['cedula'];

        // Llama al método del modelo para obtener la razón social por cédula
        $razonSocial = $ventas->obtenerRazonSocialPorCedula($cedula);

        if ($razonSocial) {
            $response = array('descripcion' => $razonSocial);
        } else {
            $response = array('error' => 'No se encontró la razón social.');
        }
    } else {
        $response = array('error' => 'No se recibió la cédula.');
    }
} else {
    $response = array('error' => 'Método no permitido.');
}

echo json_encode($response);
exit; // Asegúrate de que no se envíe nada más después de la respuesta JSON
?>
