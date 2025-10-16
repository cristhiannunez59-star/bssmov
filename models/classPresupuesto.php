<?php
require_once('classConexion.php');

class Presupuesto extends Conexion {
     


    public function updatePresupuestoDetalle($barra, $idempresa, $idpresupuesto) {
        $database = $this->obtenerConexion();
        if (!$database) {
            error_log('Error: No se pudo obtener la conexión a la base de datos.');
            return false;
        }
    
        // Array para almacenar las consultas
        $queries = [
            // Buscar por CODIGO
        "SELECT FIRST 1 P.ID_PRODUCTO, P.CANT_MIN_VTA CAJA, D.CANTIDADG, D.CANTIDAD
            FROM PRESUPUESTO_DETALLE D
            INNER JOIN PRODUCTO P ON D.ID_PRODUCTO = P.ID_PRODUCTO 
            AND D.ID_EMPRESA_GRUPO = P.ID_EMPRESA_GRUPO
            WHERE D.ID_PRESUPUESTO = ? 
            AND D.ID_TIPO_OP = 1 
            AND D.ID_EMPRESA = ? 
            AND UPPER(P.CODIGO) = ?",
        
        // Buscar por CODIGO_BARRA
        "SELECT FIRST 1 P.ID_PRODUCTO, P.CANT_MIN_VTA CAJA, D.CANTIDADG, D.CANTIDAD
            FROM PRESUPUESTO_DETALLE D
            INNER JOIN PRODUCTO P ON D.ID_PRODUCTO = P.ID_PRODUCTO 
            AND D.ID_EMPRESA_GRUPO = P.ID_EMPRESA_GRUPO
            WHERE D.ID_PRESUPUESTO = ? 
            AND D.ID_TIPO_OP = 1 
            AND D.ID_EMPRESA = ? 
            AND UPPER(P.CODIGO_BARRA) = ?",
        
        // Buscar por ID_PRODUCTO
        "SELECT FIRST 1 P.ID_PRODUCTO, P.CANT_MIN_VTA CAJA, D.CANTIDADG, D.CANTIDAD
            FROM PRESUPUESTO_DETALLE D
            INNER JOIN PRODUCTO P ON D.ID_PRODUCTO = P.ID_PRODUCTO 
            AND D.ID_EMPRESA_GRUPO = P.ID_EMPRESA_GRUPO
            WHERE D.ID_PRESUPUESTO = ? 
            AND D.ID_TIPO_OP = 1 
            AND D.ID_EMPRESA = ? 
            AND UPPER(CAST(P.ID_PRODUCTO AS VARCHAR(30))) = ?"
    ];

    foreach ($queries as $query) {
        $stmt = ibase_prepare($database, $query);
        $result = ibase_execute($stmt, $idpresupuesto, $idempresa, strtoupper($barra));
        $row = ibase_fetch_assoc($result);
        if ($row !== false) {
            break;  // Si encontramos un resultado, salimos del bucle
        }
    }

    if ($row === false) {
        return 'NO_REGISTRADO';
    }

    $id_producto = $row['ID_PRODUCTO'];
    $caja = $row['CAJA'];
    $cantidadg = $row['CANTIDADG'];
    $cantidad = $row['CANTIDAD'];

    $cantidadg = $cantidadg + $caja;
    
    if ($cantidadg > $cantidad) {
        return 'CANTIDAD_EXCEDIDA';
    }else {
        // Actualizar PRESUPUESTO_DETALLE
        $update_query = "UPDATE PRESUPUESTO_DETALLE SET 
        CANTIDADG = ? 
        WHERE ID_PRESUPUESTO = ?
        AND ID_EMPRESA = ?
        AND ID_PRODUCTO = ?";

        $update_stmt = ibase_prepare($database, $update_query);
        $update_result = ibase_execute($update_stmt, $cantidadg, $idpresupuesto, $idempresa, $id_producto);

        if ($update_result === false) {
            error_log('Error en la actualización: ' . ibase_errmsg());
            return false;
        }

        $affected_rows = ibase_affected_rows($database);
        if ($affected_rows > 0) {
            error_log("Actualización exitosa. Filas afectadas: $affected_rows");
            return true;
        } else {
            error_log('No se actualizó ningún registro.');
            return false;
        }
    }

    
}
 public function updatepresupuestodetalles($idpresupuestoe, $idop, $idempresag, $idproducto, $cantidad1, $referenciag) {
        // Obtener la conexión
        $database = $this->obtenerConexion();
        $query = "SELECT FIRST 1 P.CANT_MIN_VTA CAJA, D.CANTIDADG1
        FROM PRESUPUESTO_DETALLE D
        INNER JOIN PRODUCTO P ON D.ID_PRODUCTO = P.ID_PRODUCTO 
        AND D.ID_EMPRESA_GRUPO = P.ID_EMPRESA_GRUPO
        WHERE D.ID_PRESUPUESTO = ?
        AND D.ID_TIPO_OP = 1
        AND D.ID_EMPRESA = ?
        AND (
            P.CODIGO = ? 
            OR P.ID_PRODUCTO = ?
            OR P.CODIGO_BARRA = ?
        )";

    $stmt = ibase_prepare($database, $query);
    $result = ibase_execute($stmt, $idpresupuestoe, $idempresag, $idproducto, $idproducto, $idproducto);
        $row = ibase_fetch_assoc($result);
        
        $caja = $row['CAJA'];  
        $cantidadg = $row['CANTIDADG1'];      
        $cantidad = $cantidad1 * $caja;
       

        if ($cantidad >= 0 && $cantidadg >= $cantidad) {
            $query = "UPDATE PRESUPUESTO_DETALLE SET  
                    REFERENCIAG = ?,
                    CANTIDADG = ?
                    WHERE ID_PRESUPUESTO = ?
                    AND ID_EMPRESA = ?
                    AND ID_PRODUCTO = ?";
        
            $stmt = ibase_prepare($database, $query);
            $result = ibase_execute($stmt, $referenciag, $cantidad, $idpresupuestoe, $idempresag, $idproducto);
        
            if ($result === false) {
                error_log('Error en la actualización: ' . ibase_errmsg());
                return false;
            } else {
                return true;
            }     
        } else {
            error_log('Cantidad no valida para Gestionar');
            return FALSE;
        }  
            
    }

    public function updatepresupuesto($idempresa, $idpresupuesto) {
        // Obtener la conexión
        $database = $this->obtenerConexion();
    
        // Consulta para actualizar el estado de PRESUPUESTO
        $query = "UPDATE PRESUPUESTO SET GESTIONADO = 'S' 
                  WHERE ID_PRESUPUESTO = ? AND ID_TIPO_OP = 1 
                  AND ID_EMPRESA = ?";
    
        // Ejecutar la primera consulta
        $stmt = ibase_prepare($database, $query);
        $result = ibase_execute($stmt, $idpresupuesto, $idempresa);
    
        if ($result === false) {
            error_log('Error en la actualización de PRESUPUESTO: ' . ibase_errmsg());
            return false;
        }
    
        // Consulta para actualizar PRESUPUESTO_DETALLE
        $query1 = "UPDATE PRESUPUESTO_DETALLE P 
                   SET P.CANTIDAD = P.CANTIDADG, 
                       P.CANTIDAD1 = P.CANTIDADG,  
                       P.CANT_MIN_VTA = CASE 
                           WHEN P.CANTIDADG > 0 THEN 
                               P.CANTIDADG / (
                                   SELECT CASE 
                                       WHEN A.CANT_MIN_VTA > 0 THEN A.CANT_MIN_VTA ELSE 1 END 
                                   FROM PRODUCTO A 
                                   WHERE A.ID_PRODUCTO = P.ID_PRODUCTO 
                                   AND A.ID_EMPRESA_GRUPO = P.ID_EMPRESA_GRUPO
                               ) 
                           ELSE 0 END  
                   WHERE P.ID_PRESUPUESTO = ? 
                   AND P.ID_TIPO_OP = 1 
                   AND P.ID_EMPRESA = ?";
    
        // Ejecutar la segunda consulta
        $stmt1 = ibase_prepare($database, $query1);
        $result1 = ibase_execute($stmt1, $idpresupuesto, $idempresa);
    
        if ($result1 === false) {
            error_log('Error en la actualización de PRESUPUESTO_DETALLE: ' . ibase_errmsg());
            return false;
        }

        // Consulta para aprobar el PRESUPUESTO
        $query = "UPDATE PRESUPUESTO SET ID_ESTADO = 1 
                  WHERE ID_PRESUPUESTO = ? AND ID_TIPO_OP = 1 
                  AND ID_EMPRESA = ?";
    
        // Ejecutar la primera consulta
        $stmt = ibase_prepare($database, $query);
        $result = ibase_execute($stmt, $idpresupuesto, $idempresa);
    
        if ($result === false) {
            error_log('Error al aprobar el PRESUPUESTO: ' . ibase_errmsg());
            return false;
        }
    
        // Si ambas consultas se ejecutaron correctamente, devolver true
        return true;
    }
    

    public function obtenerpresupuesto($idempresa, $idpresupuesto) {
        // Si el valor de $idpresupuesto está vacío, asigna un 0
        if (empty($idpresupuesto)) {
            $idpresupuesto = 0;
        }
    
        // Obtener la conexión
        $database = $this->obtenerConexion(); 
    
        // Consulta SQL para obtener el presupuesto
        $query = "
            SELECT 
                D.ID_PRESUPUESTO,
                D.ID_TIPO_OP,
                D.ID_EMPRESA,
                D.FECHA,
                D.ID_CLIENTE,
                CASE WHEN C.DV IS NOT NULL THEN C.DOCUMENTO || '-' || C.DV ELSE C.DOCUMENTO END CDOCUMENTO,
                C.RAZONSOCIAL CRAZONSOCIAL,
                D.ID_MONEDA,
                M.DESCRIPCION MDESCRIPCION,
                D.ID_VENDEDOR,
                V.RAZONSOCIAL VRAZONSOCIAL,
                D.REFERENCIA,
                P.RAZONSOCIAL PRAZONSOCIAL,
                D.ID_ESTADO
            FROM PRESUPUESTO D
            INNER JOIN CLIENTE C ON D.ID_CLIENTE = C.ID_CLIENTE AND D.ID_EMPRESAC = C.ID_EMPRESA
            INNER JOIN MONEDA M ON D.ID_MONEDA = M.ID_MONEDA
            INNER JOIN VENDEDOR V ON D.ID_VENDEDOR = V.ID_VENDEROR AND D.ID_EMPRESA = V.ID_EMPRESA
            LEFT OUTER JOIN PROPIETARIO_VEHICULO P ON D.ID_PROPIETARIO = P.ID_PROPIETARIO AND D.ID_EMPRESA = P.ID_EMPRESA_GRUPO
            WHERE
                D.ID_PRESUPUESTO = $idpresupuesto AND
                D.ID_TIPO_OP = 1 AND
                D.ID_EMPRESA = $idempresa AND
                D.ID_ESTADO = 8 AND
                COALESCE(D.GESTIONADO, 'N') = 'N'
        ";
    
        // Ejecutar la consulta
        $result = ibase_query($database, $query);
        $ventad = array();
    
        // Iterar sobre los resultados de la consulta
        while ($row = ibase_fetch_assoc($result)) {
            $ventad[] = $row; // Agregar cada fila al arreglo de ventas
        }
    
        // Devolver el arreglo de ventas
        return $ventad;
    }
    
    public function obtenermonedas() {
        $database = $this->obtenerConexion(); 
        $query = "SELECT * FROM MONEDA";
        $result = ibase_query($database, $query);
        $moneda = array();
        while ($row = ibase_fetch_assoc($result)) {
            $moneda[] = $row; // Agregar cada fila al arreglo de ventas
        }
        return $moneda; // Devolver el arreglo de ventas
    }    
    public function idcuentacliented() {
        $query = ibase_query("SELECT MAX(ID_CUENTA_CLIENTED) + 1 AS ID_CUENTA_CLIENTED FROM CUENTA_CLIENTED");
        $row = ibase_fetch_assoc($query);
        $ultimoIDInsertado = $row['ID_CUENTA_CLIENTED'];
        return $ultimoIDInsertado;
    }


    public function obtenerdetallepresupuesto($idempresa, $idpresupuesto,$producto ) {
        $database = $this->obtenerConexion(); 
        $query = "SELECT 
    D.ID_PRESUPUESTO,
    D.ID_TIPO_OP,
    D.ID_EMPRESA,
    D.ID_PRODUCTO,
    P.CODIGO,
    D.ID_EMPRESA_GRUPO,
    D.ORDEN,
    P.CODIGO_BARRA,
    P.DESCRIPCION,
    D.CANTIDAD1,
    M.ALIAS,
    D.PRECIO1,
    D.CANTIDAD * D.PRECIO1 AS TOTAL,
    COALESCE(D.CANTIDADG, 0) AS CANTIDADG,
    D.REFERENCIAG,
    D.CANT_MIN_VTA,
    D.CANTIDAD,
    COALESCE(D.CANTIDADG / CASE WHEN P.CANT_MIN_VTA <> 0 THEN P.CANT_MIN_VTA ELSE 1 END, 0) AS CANT_MIN_VTAG
FROM PRESUPUESTO_DETALLE D
INNER JOIN PRODUCTO P ON D.ID_PRODUCTO = P.ID_PRODUCTO AND D.ID_EMPRESA_GRUPO = P.ID_EMPRESA_GRUPO
INNER JOIN MEDIDA M ON D.ID_MEDIDA = M.ID_MEDIDA
WHERE
    D.ID_PRESUPUESTO = $idpresupuesto AND
    D.ID_TIPO_OP = 1 AND
    D.ID_EMPRESA = $idempresa AND
    (
        '$producto' IS NULL OR '$producto' = '' OR 
        D.ID_PRODUCTO = '$producto' OR 
        P.CODIGO_BARRA = '$producto' OR 
        P.CODIGO = '$producto'
    )
ORDER BY D.ORDEN;
" ;
                $result = ibase_query($database, $query);
                $presupuestod = array();
                while ($row = ibase_fetch_assoc($result)) {
                    $presupuestod[] = $row; // Agregar cada fila al arreglo de ventas
                }
                return $presupuestod; // Devolver el arreglo de ventas
            }




            public function obtenerdetallepresupuestos($idempresa, $idpresupuesto,$producto ) {
                $database = $this->obtenerConexion(); 
                $query = "SELECT 
    D.ID_PRESUPUESTO,
    D.ID_TIPO_OP,
    D.ID_EMPRESA,
    P.CODIGO_BARRA,
    D.ID_PRODUCTO,
    D.ID_EMPRESA_GRUPO,
    D.ORDEN,
    P.CODIGO,
    P.DESCRIPCION,
    D.CANTIDADG1,  
    COALESCE(D.CANTIDADG1 / CASE WHEN P.CANT_MIN_VTA <> 0 THEN P.CANT_MIN_VTA ELSE 1 END, 0) CANT_MIN_VTAG1,
    M.ALIAS,
    D.PRECIO,
    D.CANTIDADG1 * D.PRECIO TOTAL,
    COALESCE(D.CANTIDADG, 0) CANTIDADG,        
    COALESCE(D.CANTIDADG / CASE WHEN P.CANT_MIN_VTA <> 0 THEN P.CANT_MIN_VTA ELSE 1 END, 0) CANT_MIN_VTAG,
    D.REFERENCIAG
FROM PRESUPUESTO_DETALLE D
INNER JOIN PRODUCTO P ON D.ID_PRODUCTO = P.ID_PRODUCTO AND D.ID_EMPRESA_GRUPO = P.ID_EMPRESA_GRUPO
INNER JOIN MEDIDA M ON D.ID_MEDIDA = M.ID_MEDIDA
WHERE
   D.ID_PRESUPUESTO = $idpresupuesto AND
    D.ID_TIPO_OP = 1 AND
    D.ID_EMPRESA = $idempresa AND
    (
        '$producto' IS NULL OR '$producto' = '' OR 
        D.ID_PRODUCTO = '$producto' OR 
        P.CODIGO_BARRA = '$producto' OR 
        P.CODIGO = '$producto'
    )
ORDER BY D.ORDEN;

        " ;
                        $result = ibase_query($database, $query);
                        $presupuestod = array();
                        while ($row = ibase_fetch_assoc($result)) {
                            $presupuestod[] = $row; // Agregar cada fila al arreglo de ventas
                        }
                        return $presupuestod; // Devolver el arreglo de ventas
                    }
                
        
        }
