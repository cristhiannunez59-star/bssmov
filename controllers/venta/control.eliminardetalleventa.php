<?php 
	require_once('../../models/classVentas.php');
    $ventas = new Ventas();
	$timbradonro = $_POST['timbradonro'];
    $regimen = $_POST['regimen'];
    $nro = $_POST['nro'];
    $idcomprobante = $_POST['idcomprobante'];
    $idproducto = $_POST['idproducto'];
    $idempresagrupo = $_POST['idempresagrupo'];
    $orden = $_POST['orden'];


    $venta = $ventas->eliminardetalleventa($timbradonro, $regimen, $nro, $idcomprobante, $idproducto, $idempresagrupo, $orden );


// Construir la cadena de consulta con todos los parámetros
$queryString = http_build_query([
    'nrofactura' => $nro,
    'nrotimbrado' => $timbradonro,
    'regimen' => $regimen,
    'idcomprobante' => $idcomprobante,
    'idempresa' => $idempresagrupo,
]);

// Redirige a la página de detalles de la venta con los parámetros en la URL
header("Location: ../../views/ventas/viewventasdetalle.php?$queryString");
exit();
?>
