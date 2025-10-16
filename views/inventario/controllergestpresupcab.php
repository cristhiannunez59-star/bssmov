<?php
require '../../models/classPresupuesto.php';

$idempresa = $_GET['idempresa'];
$idpresupuesto = $_GET['idpresupuesto'];

$presupuesto = new Presupuesto();
$presupuestod = $presupuesto->obtenerpresupuesto($idempresa, $idpresupuesto);

header('Content-Type: application/json');
echo json_encode($presupuestod);
?>
