<?php
// Recibir los parámetros POST
$vp_ip_servidor = '127.0.0.1';
$vl_puerto_REST = 8085;

$in_timbrado_nro = $_POST['nrotimbrado'];
$in_vtce = $_POST['regimen'];
$in_nro = $_POST['nrofactura'];
$in_id_comprobante = $_POST['idcomprobante'];
$id_emp = $_POST['idempresa'];

// Construir la URL
$vl_url = 'http://' . $vp_ip_servidor . ':' . $vl_puerto_REST .
          '/facturaE?timbrado_nro=' . urlencode($in_timbrado_nro) .
          '&vtce=' . urlencode($in_vtce) .
          '&nro=' . urlencode($in_nro) .
          '&id_comprobante=' . urlencode($in_id_comprobante) .
          '&id_empresa=' . urlencode($id_emp);

// Inicializar cURL
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $vl_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10); // Opcional: timeout de 10 segundos
curl_setopt($ch, CURLOPT_FAILONERROR, true); // Considerar HTTP codes de error

// Ejecutar la petición
$response = curl_exec($ch);

// Manejar errores de cURL
if (curl_errno($ch)) {
    $error_msg = curl_error($ch);
    curl_close($ch);
    // Responder al frontend con error
    http_response_code(500); // Error interno
    echo json_encode([
        'status' => 'error',
        'message' => 'Error al contactar al servidor: ' . $error_msg
    ]);
    exit;
}

// Cerrar conexión
curl_close($ch);

// Procesar la respuesta del servidor si viene JSON
// Asumiendo que responde algo tipo {"resultado":"ok","mensaje":"Factura generada"}
$datos = json_decode($response, true);

// Validar si el JSON es correcto
if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Respuesta inválida del servidor'
    ]);
    exit;
}

// Todo OK: responder al frontend
echo json_encode([
    'status' => 'success',
    'data' => $datos
]);
?>
