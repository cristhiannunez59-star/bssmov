<?php

    session_start();
    unset( $_SESSION['usuario'] );
    session_destroy();

    require_once ($_SERVER['DOCUMENT_ROOT']."/tallerfull32/routes.php");

    header('location: ' . ROOT_PHP . 'index.php' );


?>