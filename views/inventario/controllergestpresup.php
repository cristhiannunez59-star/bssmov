<?php
require '../../models/classPresupuesto.php';
$barra = $_GET['barra'];
$idempresa = $_GET['idempresa'];
$idpresupuesto = $_GET['idpresupuesto'];


$presupuesto = new Presupuesto();
$presupuestod = $presupuesto->updatepresupuestodetalle($barra,$idempresa,$idpresupuesto );

    $params = array(
        'idpresupuesto' => $idpresupuesto
    );
    $queryString = http_build_query($params);
    
    header('Location: ../../views/presupuesto/viewgestionarpresupuesto.php?' . $queryString);
    exit();

?>
