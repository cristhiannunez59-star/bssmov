<?php
header("Content-Type: application/json");

$idautorizacion = isset($_POST['idAutorizacion']) ? $_POST['idAutorizacion'] : null;
$empresa = isset($_POST['empresa']) ? $_POST['empresa'] : null;
$usuario = isset($_POST['usuario']) ? $_POST['usuario'] : null;

if (!$idautorizacion || !$usuario) {
    echo json_encode([
        "success" => false,
        "message" => "Datos faltantes."
    ]);
    exit;
}

require_once '../../models/classUsuarios.php';
$consulta = new Usuarios();


$usuariomov = $consulta->obtenerusuario($usuario);
$resultado = $consulta->updateautorizacionr($idautorizacion, $usuariomov);

if ($resultado) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "No se pudo actualizar el registro."
    ]);
}
