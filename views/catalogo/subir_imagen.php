<?php
header('Content-Type: application/json');

// Revisar que llegó el archivo
if (!isset($_FILES['imagen'])) {
    echo json_encode(array("success" => false, "message" => "No se recibió ninguna imagen (FILES vacío)."));
    exit;
}

// Revisar código de producto
$codigoProducto = isset($_POST['codigoProducto']) ? trim($_POST['codigoProducto']) : '';
if ($codigoProducto === '') {
    echo json_encode(array("success" => false, "message" => "Falta el código del producto."));
    exit;
}

// Revisar errores de subida
$err = isset($_FILES['imagen']['error']) ? (int)$_FILES['imagen']['error'] : UPLOAD_ERR_OK;
if ($err !== UPLOAD_ERR_OK) {
    $map = array(
        UPLOAD_ERR_INI_SIZE   => "La imagen excede upload_max_filesize.",
        UPLOAD_ERR_FORM_SIZE  => "La imagen excede MAX_FILE_SIZE del formulario.",
        UPLOAD_ERR_PARTIAL    => "La imagen se subió parcialmente.",
        UPLOAD_ERR_NO_FILE    => "No se subió ningún archivo.",
        UPLOAD_ERR_NO_TMP_DIR => "Falta la carpeta temporal (upload_tmp_dir).",
        UPLOAD_ERR_CANT_WRITE => "No se pudo escribir el archivo en disco.",
        UPLOAD_ERR_EXTENSION  => "Una extensión de PHP detuvo la subida."
    );
    $msg = isset($map[$err]) ? $map[$err] : "Error de subida ($err).";
    echo json_encode(array("success" => false, "message" => $msg));
    exit;
}

// Asegurarnos que viene de una subida HTTP válida
$tmp = $_FILES['imagen']['tmp_name'];
if (!is_uploaded_file($tmp)) {
    echo json_encode(array("success" => false, "message" => "El archivo temporal no es válido."));
    exit;
}

// Opción: mover a un tmp controlado (a veces lectura directa falla)
$tmpDest = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'up_' . uniqid() . '.bin';
if (!@move_uploaded_file($tmp, $tmpDest)) {
    // Si move falla por permisos, intentar leer directo:
    $tmpDest = $tmp;
}

// Leer binario
$imagenData = @file_get_contents($tmpDest);
if ($imagenData === false) {
    echo json_encode(array("success" => false, "message" => "No se pudo leer la imagen (file_get_contents)."));
    // No hacer exit aún: intentemos abrir via fopen como fallback
    $fh = @fopen($tmpDest, 'rb');
    if ($fh) {
        $imagenData = stream_get_contents($fh);
        fclose($fh);
    }
}
if ($imagenData === false) {
    echo json_encode(array("success" => false, "message" => "No se pudo leer la imagen (fopen fallback)."));
    exit;
}

// (Opcional) validar tamaño para evitar guardar monstruos accidentalmente
// if (strlen($imagenData) > 10 * 1024 * 1024) { echo json_encode(array("success"=>false,"message"=>"Imagen demasiado grande (>10MB).")); exit; }

require_once '../../models/classImagenes.php'; // ajusta la ruta

try {
    $img = new Imagen(); // hereda tu ConexionA
    $ok  = $img->insertarimagen_simple($codigoProducto, $imagenData);

    if ($ok) {
        echo json_encode(array("success" => true));
    } else {
        echo json_encode(array("success" => false, "message" => "No se pudo guardar la imagen en la BD."));
    }
} catch (Exception $e) {
    echo json_encode(array("success" => false, "message" => "Error del servidor: " . $e->getMessage()));
}
