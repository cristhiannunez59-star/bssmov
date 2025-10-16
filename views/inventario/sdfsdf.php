<?php
require_once 'models/classProductos.php';
require_once 'models/classImagen.php';

header('Content-Type: application/json');

$idproducto = isset($_GET["idproducto"]) ? $_GET["idproducto"] : null;

$consultaProductos = new Productos();
$productos = $consultaProductos->Productos1($idproducto);

if ($productos !== null) {
    if (isset($productos['ID_PRODUCTO'])) {
        $productos = [$productos];
    }

    $productosUtf8 = [];
    $consultaImagen = new Imagen();

    foreach ($productos as $producto) {
        $nuevoProducto = [];

        foreach ($producto as $key => $value) {
            $keyLower = strtolower($key);
            $nuevoProducto[$keyLower] = (is_string($value) && $value !== '')
                ? mb_convert_encoding($value, 'UTF-8', 'ISO-8859-1')
                : $value;
        }

        // Obtener imágenes
        $imagenes = $consultaImagen->obtenerImagenes($producto['ID_PRODUCTO']);
        $imagenes_urls = [];

        foreach ($imagenes as $index => $img) {
            $nombreArchivo = "img_{$producto['ID_PRODUCTO']}_{$index}.jpg";
            $rutaCarpeta = __DIR__ . '/imagenes/';
            $urlBase = 'http://181.122.63.68:8080/imagenes/'; 


            // Asegurar que la carpeta exista
            if (!is_dir($rutaCarpeta)) {
                mkdir($rutaCarpeta, 0755, true);
            }

            // Guardar imagen en el servidor
            file_put_contents($rutaCarpeta . $nombreArchivo, $img);
            file_put_contents('debug_output.bin', $img);


            // Agregar la URL completa al array
            $imagenes_urls[] = $urlBase . $nombreArchivo;
        }

        // Agregar las 5 imágenes (o null si no hay)
        for ($i = 0; $i < 5; $i++) {
            $nuevoProducto["imagen" . ($i + 1)] = isset($imagenes_urls[$i]) ? $imagenes_urls[$i] : null;
        }

        $productosUtf8[] = $nuevoProducto;
    }

    echo json_encode([
        "success" => true,
        "data" => $productosUtf8
    ], JSON_PRETTY_PRINT);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Producto no encontrado."
    ]);
}