<?php
require 'classConexion.php';

class Usuarios extends Conexion {
    
    public function login($nombre, $clave) {
        $consulta = "SELECT ALIAS, ID_USUARIO FROM mov_usuario WHERE ALIAS = '$nombre' AND CLAVE = '$clave'";
        $resultado = $this->ejecutarConsulta($consulta);

        $fila = ibase_fetch_assoc($resultado);
        if ($fila) {
            return $fila;
        }
        return false;
    }
    public function obtenerNombreEmpresa($idempresa) {
        $database = $this->obtenerConexion(); // Obtener la conexión a la base de datos
    
        // Consulta para obtener razonsocial y tipoempresa
        $query = "SELECT e.razonsocial, tp.nombre AS tipoempresa
                  FROM empresa e
                  INNER JOIN tipo_empresa tp ON e.id_tipo_empresa = tp.id_tipo_empresa
                  WHERE e.id_empresa = ?";
    
        // Preparar y ejecutar la consulta con parámetros
        $stmt = ibase_prepare($database, $query);
        $result = ibase_execute($stmt, $idempresa);
    
        // Obtener el resultado
        $datosEmpresa = null;
        if ($row = ibase_fetch_assoc($result)) {
            $datosEmpresa = [
                'razonsocial' => $row['RAZONSOCIAL'],
                'tipoempresa' => $row['TIPOEMPRESA']
            ];
        }
    
        // Liberar recursos
        ibase_free_result($result);
    
        // Devolver los datos de la empresa o null si no se encuentra
        return $datosEmpresa;
    }
public function obtenerregistros($empresa) {
    $database = $this->obtenerConexion(); 
    if (!$database) {
        throw new Exception("Error al conectar con la base de datos.");
    }

    $fechaActual = strtoupper(date('d-M-Y'));
    $query = "SELECT * FROM SOLICITUD_AUTORIZACION($empresa, '$fechaActual', '$fechaActual', 1)";
    
    $result = @ibase_query($database, $query); // el @ evita warning en caso de fallo

    $movcliente = [];

    if ($result) {
        while ($row = ibase_fetch_assoc($result)) {
            $movcliente[] = $row;
        }
        ibase_free_result($result);
    }

    ibase_close($database);
    return $movcliente; // Si no hubo resultados, retorna array vacío
}



public function updateautorizacion($idautorizacion, $usuariomov) {
    // Obtener la conexión
    $database = $this->obtenerConexion();

    if (!$database) {
        error_log("Error al conectar con la base de datos.");
        return false;
    }

    $fecha = strtoupper(date('d-M-Y H:i:s'));

    $query = "
        UPDATE AUTORIZACION SET
            AUTORIZADO = 'S',
            USUARIO_AUTO = ?,
            FECHAHORA_AUT = ?
        WHERE ID_AUTORIZACION = ?
    ";

    $stmt = @ibase_prepare($database, $query);
    
    if (!$stmt) {
        error_log('Error al preparar la consulta: ' . ibase_errmsg());
        return false;
    }

    $result = @ibase_execute($stmt, $usuariomov, $fecha, $idautorizacion);

    if (!$result) {
        error_log('Error en la ejecución: ' . ibase_errmsg());
        return false;
    }

  

    return true;
}



public function updateautorizacionr($idautorizacion, $usuariomov) {
    // Obtener la conexión
    $database = $this->obtenerConexion();

    if (!$database) {
        error_log("Error al conectar con la base de datos.");
        return false;
    }

    $fecha = strtoupper(date('d-M-Y H:i:s'));

    $query = "
        UPDATE AUTORIZACION SET
            AUTORIZADO = 'R',
            USUARIO_AUTO = ?,
            FECHAHORA_AUT = ?
        WHERE ID_AUTORIZACION = ?
    ";

    $stmt = @ibase_prepare($database, $query);
    
    if (!$stmt) {
        error_log('Error al preparar la consulta: ' . ibase_errmsg());
        return false;
    }

    $result = @ibase_execute($stmt, $usuariomov, $fecha, $idautorizacion);

    if (!$result) {
        error_log('Error en la ejecución: ' . ibase_errmsg());
        return false;
    }

  

    return true;
}

    public function obtenerusuario($idusuario) {
        $query = ibase_query("SELECT NOMBRE FROM MOV_USUARIO m WHERE m.id_usuario = $idusuario");
        $row = ibase_fetch_assoc($query);
        ibase_free_result($query); // Liberar memoria
        return $row ? $row['NOMBRE'] : 'MOV'; // Devolver el ID o 0 si no hay registros
    }

}
