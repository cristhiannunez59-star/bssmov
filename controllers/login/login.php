

<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$nombre = (isset($_REQUEST['nombre'])) ? $_REQUEST['nombre'] : '';
$clave = (isset($_REQUEST['clave'])) ? $_REQUEST['clave'] : '';

require_once('../../models/classUsuarios.php');

$usuarios = new Usuarios();
$usuario = $usuarios->login($nombre, $clave);

$data = null;
if ($usuario) {
    $_SESSION["ALIAS"] = $usuario['ALIAS'];
    $_SESSION["ID_USUARIO"] = $usuario['ID_USUARIO'];
    $data = $usuario;
} else {
    $_SESSION["ALIAS"] = null;
    $_SESSION["ID_USUARIO"] = null;
}

$usuarios->cerrarConexion();

header('Content-Type: application/json');
echo json_encode($data);
exit;
?>