<?php



$nrotimbrado = $_GET['nrotimbrado'];
$nrofactura = $_GET['nrofactura'];
$regimen = $_GET['regimen'];
$idcomprobante = $_GET['idcomprobante'];
$idempresa = $_GET['idempresa'];
$pcosto = $_GET['pcosto'];
$iva = $_GET['iva'];
$idmedida = $_GET['idmedida'];
$idprecio = $_GET['idprecio'];
$codigo = $_GET['codigo'];
$precio = $_GET['precio'];
$cantidad = $_GET['cantidad'];

require_once('../../models/classVentas.php');
$ventas = new Ventas();
$venta = $ventas->insertarventadetalle($nrotimbrado, $regimen, $nrofactura, $idcomprobante, $idempresa, $iva,
$idmedida, $idprecio, $codigo, $cantidad, $precio);
// Construir la cadena de consulta con todos los parámetros
$queryString = http_build_query([
    'nrofactura' => $nrofactura,
    'nrotimbrado' => $nrotimbrado,
    'regimen' => $regimen,
    'idcomprobante' => $idcomprobante,
    'idempresa' => $idempresa
]);

// Redirige a la página de detalles de la venta con los parámetros en la URL
header("Location: ../../views/ventas/viewventasdetalle.php?$queryString");
exit();
?>
