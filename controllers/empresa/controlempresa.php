<?php
require_once '../../models/classVentas.php';
$consulta = new Ventas();
$empresas = $consulta->obtenerempresa();

// Generar el HTML del listado de empresas con botones
$html = '<form id="empresaForm" class="text-center">';
foreach ($empresas as $empresa) {
    $html .= '<button type="button" class="btn btn-primary seleccionar-empresa mb-2 shadow-sm" style="width: 100%; max-width: 300px; font-size: 16px;" data-id="' . $empresa['ID_EMPRESA'] . '">';
    $html .= '<i class="fas fa-building mr-2"></i>' . $empresa['RAZONSOCIAL'];
    $html .= '</button><br>';
}
$html .= '</form>';

// Enviar el HTML generado
echo $html;
?>
