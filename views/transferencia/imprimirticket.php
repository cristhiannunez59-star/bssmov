<?php
require_once '../../models/classInventario.php';

// Obtener el ID desde la URL
$id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'ID no proporcionado']);
    exit;
}

$modelo = new Inventario();
$productosd = $modelo->obtenertransferenciad($id); // Detalle
$productos = $modelo->obtenertransferencia($id);   // Cabecera

if (empty($productosd)) {
    echo json_encode(['success' => false, 'message' => 'No se encontraron productos para imprimir']);
    exit;
}

// Función para limpiar caracteres especiales y convertir a UTF-8
function limpiarTexto($texto) {
    $texto = mb_convert_encoding($texto, 'UTF-8', 'ISO-8859-1');
    return str_replace(
        ['Ñ', 'ñ', 'á', 'é', 'í', 'ó', 'ú', 'Á', 'É', 'Í', 'Ó', 'Ú'],
        ['N', 'n', 'a', 'e', 'i', 'o', 'u', 'A', 'E', 'I', 'O', 'U'],
        strtoupper($texto)
    );
}

// Asumimos que $productos es un array con un solo registro (la cabecera)
$cabecera = $productos[0];

// Armar el ticket
$ticket = "\n";
$ticket .= "    *** TRANSFERENCIA DE INVENTARIO ***\n";
$ticket .= "==============================================\n";
$ticket .= " SUC:     ".$cabecera['EMPRESA'] . "\n";
$ticket .= " CODIGO:  ".$cabecera['ID_BODEGA_OPERACION'] . "\n";
$ticket .= " ORIGEN:  ".$cabecera['ORIGEN'] . "\n";
$ticket .= " DESTINO: ".$cabecera['DESTINO'] . "\n";
$ticket .= " HORA:    ".$cabecera['FECHAHORA'] . "\n";
$ticket .= "==============================================\n";

foreach ($productosd as $producto) {
    $nombre = limpiarTexto($producto['DESCRIPCION']);
    $cantidad = (int)$producto['CANTIDAD'];
    $codigoBarra = $producto['CODIGO_BARRA'];
    $ticket .= "  " . $nombre . "\n";
    $ticket .= sprintf("    %-15s              %2d Und\n", $codigoBarra, $cantidad);
    $ticket .= "  -----------------------------------------\n";
}


$ticket .= "              --USO INTERNO-- ";


// Asegurar codificación UTF-8
$ticket = mb_convert_encoding($ticket, 'UTF-8', 'ISO-8859-1');

// Devolver el ticket como JSON
header('Content-Type: application/json; charset=utf-8');

$response = ["success" => true, "ticket" => $ticket];

echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

// Verificar errores en la codificación JSON
if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode([
        "success" => false,
        "message" => "Error al codificar JSON: " . json_last_error_msg()
    ]);
}

exit;
?>
