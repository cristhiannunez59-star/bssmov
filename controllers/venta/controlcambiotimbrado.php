<?php

if (isset($_GET['timbrado'])) {
    $timbrado_nro = $_GET['timbrado'];
    require_once('../../models/classVentas.php');
    $venta = new Ventas();
    $nro = $venta->numeroventa($timbrado_nro);
    echo $nro ? $nro : 1; 

}