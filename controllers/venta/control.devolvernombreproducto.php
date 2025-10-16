<?php
// Conexión a la base de datos y consulta obtener_datos(cedula, 1)
// Aquí debes adaptar el código según tu entorno y base de datos
require_once('../../models/classVentas.php');

// Suponiendo que tienes una instancia del modelo Ventas
$ventas = new Ventas();

if (isset($_POST['codigo'])) {
    $codigo = $_POST['codigo'];

    // Llama al método del modelo para obtener la descripción y el precio por código
    $producto = $ventas->obtenerProducto($codigo);

    // Asegúrate de que la función obtenerProducto devuelva un array con 'descripcion', 'precio', 'pcosto', 'iva', 'idmedida', 'idprecio'
    echo json_encode($producto); // Devuelve la descripción y el precio al JavaScript
} else {
    echo json_encode(["error" => "Error: No se recibió el código."]);
}
?>