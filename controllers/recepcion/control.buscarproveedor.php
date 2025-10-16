<?php
$busqueda = strtoupper($_POST['busqueda']);

$busqueda = str_replace('*', '%', $busqueda);

require_once('../../models/classVentas.php');
$consulta = new Ventas();

$resultado = $consulta->buscarProveedoresnombre($busqueda);

$tableHTML = '
<table id="detalleTableprod" class="table table-striped text-sm" style="font-size: 10px;">
    <thead>
        <tr>
            <th>Cod</th>
            <th>Descripción</th>
            <th>Acción</th>
        </tr>
    </thead>
    <tbody>
';

if ($resultado) {
    foreach ($resultado as $row) {
        $idproveedor = $row['ID_PROVEEDOR'];
        $documento = ($row['DOCUMENTO']);
        $razonsocial = utf8_encode($row['RAZONSOCIAL']);

        

        $tableHTML .= '
        <tr>
            <td>' . htmlspecialchars($idproveedor) . '</td>
            <td>' . htmlspecialchars($razonsocial) . '</td>


            <td>
                <button class="add-button" 
                    data-idproveedor="' . htmlspecialchars($idproveedor) . '" 
                    data-documento="' . htmlspecialchars($documento) . '" 
                    data-razonsocial="' . htmlspecialchars($razonsocial) . '" 
                    style="background: transparent; border: none;">
                    <i class="fas fa-plus-circle fa-2x" style="color: green;"></i>
                </button>
            </td>
        </tr>';
    }
}
$tableHTML .= '
    </tbody>
</table>';

echo $tableHTML;
?>
