<?php
require '../../models/classVentas.php';

// Validación de los datos recibidos
if (!isset($_POST['idproducto'], $_POST['cantidad'], $_POST['bodega'], $_POST['idusuario']) || 
    empty($_POST['idproducto']) || empty($_POST['bodega']) || empty($_POST['idusuario']) || 
    $_POST['cantidad'] === '') { // Verifica que 'stock' esté presente y no esté vacío, permitiendo el valor 0
    // Si algún campo está vacío o no está presente, retorna un error
    echo json_encode(['success' => false, 'message' => 'Faltan datos requeridos o hay campos vacíos.']);
    exit;
}

// Conversión de los datos
$idproducto = intval($_POST['idproducto']); // Mantener entero para idproducto
$stock = floatval($_POST['cantidad']); // Ahora permite decimales
$idbodega = intval($_POST['bodega']);
$idusuario = intval($_POST['idusuario']);
$idempresa = intval($_POST['idempresa']);
$observacion = empty($_POST['observacion']) ? null : $_POST['observacion']; // Asignar NULL si está vacío


// Insertar en el inventario
$inventarios = new Ventas();
$inventario = $inventarios->insertInventario($idproducto, $idempresa, $idbodega, $stock, $idusuario, $observacion );

// Retorna un JSON con información sobre el éxito y un mensaje
echo json_encode([
    'success' => $inventario, 
    'message' => $inventario ? 'El inventario se ha actualizado correctamente.' : 'Ocurrió un error al actualizar el inventario.'
]);

?>
