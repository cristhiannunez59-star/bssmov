<?php
$nrotimbrado = $_POST['nrotimbrado'];
$nrofactura = $_POST['nrofactura'];
$regimen = $_POST['regimen'];
$idcomprobante = $_POST['idcomprobante'];

$busqueda = strtoupper($_POST['busqueda']);

require_once('../../models/classVentas.php');
$consulta = new Ventas();

$resultado = $consulta->buscarProducto($busqueda);

$tableHTML = '
<table id="detalleTableprod" class="table">
    <thead>
        <tr>
            <th>COD</th>
            <th>DESCRIPCIÓN</th>
            <th>PRECIO</th>
            <th></th>
        </tr>
    </thead>
    <tbody>';

if ($resultado) {
    foreach ($resultado as $row) {
        $idproducto = $row['ID_PRODUCTO'];
        $precio = $row['PRECIOUNO']; // Asegúrate de que este es el valor correcto del precio
        $descripcion = utf8_encode($row['DESCRIPCION']);
        $pcosto = $row['PCOSTO'];
        $iva = $row['PORCENTAJE'];
        $idprecio = $row['ID_PRECIO'];
        $idmedida = $row['ID_MEDIDA'];
        $tableHTML .= '
       <tr>
            <td>' . $idproducto . '</td>
            <td>' . $descripcion . '</td>
            <td>' . $precio . '</td> <!-- Aquí el precio debe estar correcto -->
            <td>
              <button class="add-button" data-idproducto="' . $idproducto . '" data-descripcion="' 
              . $descripcion . '" data-precio="' . $precio . '" . data-pcosto="' . $pcosto . '" . 
              data-iva="' . $iva . '" . data-idprecio="' . $idprecio . '" . data-idmedida="' . $idmedida . '"  style="background: transparent; border: none;">
                    <i class="fas fa-cart-plus" style="color: blue; font-size: 1.8em;"></i>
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
<!-- Tu script JavaScript para inicializar DataTables -->
<script>
$(document).ready( function () {
    $('#detalleTableprod').DataTable({
        searching: false,        // Deshabilita la barra de búsqueda
        lengthChange: false,     // Deshabilita el selector de número de filas a mostrar
        paging: false,           // Deshabilita la paginación
        scrollY: '300px',        // Altura máxima del scroll vertical
        scrollCollapse: true,    // Permite colapsar el scroll si el contenido es menor que el área visible
        info: false              // Deshabilita la información del número de registros
    });
});
</script>