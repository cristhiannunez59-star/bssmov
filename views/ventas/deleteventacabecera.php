<?php 
	require_once('../../models/classVentas.php');
    $ventas = new Ventas();


	$timbradonro = $_GET['nrotimbrado'];
    $regimen = $_GET['regimen'];
    $nro = $_GET['nrofactura'];
    $idcomprobante = $_GET['idcomprobante'];

    
    $venta = $ventas->eliminarventacabecera($timbradonro, $regimen, $nro, $idcomprobante );


   
