<?php
session_start(); // Iniciar la sesión (si aún no está iniciada)

// Verificar si se ha enviado una solicitud para cerrar sesión
if (isset($_GET['logout'])) {
    // Destruir todas las variables de sesión
    session_unset();
    
    // Destruir la sesión
    session_destroy();
    
    // Redirigir a la página de inicio de sesión u otra página deseada
    header("Location: ../../index.php");
    exit();
}
?>
