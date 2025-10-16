<?php
// control.insertventas.php

// Verifica si los parámetros esperados están presentes en la solicitud GET

// Recupera los valores de los parámetros
$idvendedor = $_GET['idvendedor'];
$idcliente = $_GET['idcliente'];
$idcondicion = $_GET['idcondicion'];
$nrotimbrado = $_GET['nrotimbrado'];

$idusuario = $_GET['idusuario'];

$regimen = $_GET['regimen'];
$idempresa = $_GET['idempresa'];
$idcomprobante = 15; // Valor añadido manualmente



require_once('../../models/classVentas.php');
$ventas = new Ventas();


$nrofactura = $ventas->numeroventa($nrotimbrado, $regimen);

$venta = $ventas->insertarventacabecera($nrotimbrado, $regimen, $nrofactura, $idvendedor, $idcliente, $idcondicion, $idempresa);

// Construir la cadena de consulta con todos los parámetros
$queryString = http_build_query([
    'nrofactura' => $nrofactura,
    'nrotimbrado' => $nrotimbrado,
    'regimen' => $regimen,
    'idcomprobante' => $idcomprobante,
    'idempresa' => $idempresa,
]);

// Redirige a la página de detalles de la venta con los parámetros en la URL
header("Location: ../../views/ventas/viewventasdetalle.php?$queryString");
exit();
?>
