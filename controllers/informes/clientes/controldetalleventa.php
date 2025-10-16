
<?php
require_once '../../../models/classVentas.php';

if (isset($_POST['nrofactura'])) {
    $nrofactura = $_POST['nrofactura'];
    $timbradonro = $_POST['timbradonro'];
    $regimen = $_POST['regimen'];

    $consulta = new Ventas();
    $ventad = $consulta->obtenerventasdetalle($nrofactura, $timbradonro, $regimen);

    // Inicializar el total general
    $totalGeneral = 0;

    // Devuelve el detalle de ventas como HTML en una tabla
    if ($ventad) {
        echo "<table class='table table-striped'>";
        echo "<thead>";
        echo "<tr>";
        echo "<th style='font-size: 0.75rem; text-align: -webkit-center;'>Descripcion</th>";
        echo "<th style='font-size: 0.75rem; text-align: -webkit-center;'>Cant</th>";
        echo "<th style='font-size: 0.75rem; text-align: -webkit-center;'>Precio</th>";
        echo "<th style='font-size: 0.75rem; text-align: -webkit-center;'>Total</th>";
        echo "</tr>";
        echo "</thead>";
        echo "<tbody>";
        foreach ($ventad as $detalle) {
            $cantidad = $detalle['CANTIDAD'];
            $precio = $detalle['PRECIO'];
            $total = $cantidad * $precio;

            // Sumar el total del item al total general
            $totalGeneral += $total;
            echo "<tr>";
            echo "<td style='font-size: 0.75rem; text-align: -webkit-center;'>{$detalle['DESCRIPCION']}</td>";
            echo "<td style='font-size: 0.75rem; text-align: -webkit-center;'>{$cantidad}</td>";
            echo "<td style='font-size: 0.75rem; text-align: -webkit-center;'>{$precio}</td>";
            echo "<td style='font-size: 0.75rem; text-align: -webkit-center;'>{$total}</td>";
            echo "</tr>";
            
        }
        echo "</tbody>";
       
        echo "</table>";
    } else {
        echo "<p>No se encontraron detalles para este timbrado.</p>";
    }
} else {
    echo "No se recibió el valor de nrofactura";
}
?>
