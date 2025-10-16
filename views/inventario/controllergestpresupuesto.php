<?php
require '../../models/classPresupuesto.php';

// Obtener los parámetros de la URL
$idpresupuestoe = $_GET['idpresupuestoe'];
$idop = $_GET['idop'];
$idempresag = $_GET['idempresag'];
$idproducto = $_GET['idproducto'];
$cantidad1 = $_GET['cantidad1'];
$referenciag = $_GET['referenciag'];


$presupuesto = new Presupuesto();
$presupuestod = $presupuesto->updatepresupuestodetalles($idpresupuestoe,$idop,$idempresag, $idproducto, $cantidad1, $referenciag );

    $params = array(
        'idpresupuesto' => $idpresupuestoe
    );
    $queryString = http_build_query($params);
    
    header('Location: ../../views/presupuesto/viewgestionarpresupuesto.php?' . $queryString);
    exit();


