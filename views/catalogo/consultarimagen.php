<?php
require_once '../../models/classInventario.php';

function slug_filename($str) {
    $str = @iconv('UTF-8', 'ASCII//TRANSLIT', $str);
    $str = preg_replace('/[^A-Za-z0-9_\-]+/', '_', $str);
    $str = trim($str, '_');
    return $str === '' ? 'imagen' : $str;
}

if (!isset($_GET['id'])) {
    echo json_encode(array('status'=>'error','mensaje'=>'ID de producto no proporcionado.'));
    exit;
}

$idProducto = (int)$_GET['id'];
$inv = new Inventario();


$nombreProducto = $inv->obtenerProductoNombre($idProducto);
if (!$nombreProducto) {
    echo json_encode(array('status'=>'not_found','mensaje'=>'El producto no existe.'));
    exit;
}

// Trae imágenes (tu método ya adaptado para devolver contenido + nombre)
$imgs = $inv->obtenerImagenes($idProducto); // devuelve array de ['contenido','nombre']

$rutas = array();
$nombres = array();

if (!empty($imgs)) {
    $carpeta = 'imagenes/' . $idProducto . '/';
    if (!file_exists($carpeta)) { @mkdir($carpeta, 0777, true); }

    foreach ($imgs as $i => $item) {
        $contenido = $item['contenido'];
        $nombreRaw = isset($item['nombre']) ? $item['nombre'] : $nombreProducto;

        $file = slug_filename($nombreRaw) . '_' . ($i+1) . '.jpg';
        $ruta = $carpeta . $file;
        @file_put_contents($ruta, $contenido);

        $rutas[]   = $ruta;
        $nombres[] = $nombreRaw;
    }
}

// status ok siempre que el producto exista; si no hay imágenes, enviamos listas vacías
echo json_encode(array(
    'status'        => 'ok',
    'nombreProducto'=> $nombreProducto,
    'imagenes'      => $rutas,
    'nombres'       => $nombres
));
