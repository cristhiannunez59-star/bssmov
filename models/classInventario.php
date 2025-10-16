<?php
require_once('classConexion.php');

class Inventario extends Conexion {
 public function insertarimagen($codigoProducto, $imagenData) {
        $fecha = date('Y-m-d'); 
        $fechahora = date('Y-m-d H:i:s'); 
        $hora = date('H:i:s');
        $sql = "
                INSERT INTO PRODUCTO_ARCHIVO (ID_PRODUCTO, ID_EMPRESA_GRUPO, ORDEN, IMAGEN, NOMBRE, REFERENCIA,
                 MEMO, MOD_FH, ID_TIENDA_ONLINE) VALUES (6026, 1, 7, NULL, NULL, NULL, NULL, 
                 '11-JUN-2024 16:03:17.017', NULL);";
        $query = ibase_prepare($sql);
        $params = array($codigoProducto, $imagenData);
        $result = ibase_execute($query, ...$params);
        if ($result) {
            return true;
        } else {
            error_log("Error en la consulta: " . ibase_errmsg());
            return false;
        }
    }
    public function obtenerProductoNombre($idProducto) {
    $db = $this->obtenerConexion();
    $sql = "SELECT descripcion FROM producto WHERE id_producto = ? AND id_empresa_grupo = 1";
    $st  = ibase_prepare($db, $sql);
    $rs  = ibase_execute($st, $idProducto);
    $row = ibase_fetch_assoc($rs);
    ibase_free_result($rs);
    return $row ? $row['DESCRIPCION'] : null;
}

  public function obtenerImagenes($idProducto) {
    $db  = $this->obtenerConexion();
    $sql = "SELECT pi.*, p.descripcion 
            FROM PRODUCTO_IMAGEN(?, 1) pi
            INNER JOIN producto p 
              ON pi.id_producto = p.id_producto 
             AND pi.id_empresa_grupo = p.id_empresa_grupo";
    $stmt = ibase_prepare($db, $sql);
    $res  = ibase_execute($stmt, $idProducto);

    $imagenes = array();

    while ($row = ibase_fetch_assoc($res)) {
        if (isset($row['IMAGEN'])) {
            $blob_id = $row['IMAGEN'];

            // Abrir y leer BLOB
            $blob_handle = ibase_blob_open($blob_id);
            $contenido   = '';
            while ($segmento = ibase_blob_get($blob_handle, 8192)) {
                $contenido .= $segmento;
            }
            ibase_blob_close($blob_handle);

            // Nombre: prioriza NOMBRE (si viene en pi.*); si no, usa DESCRIPCION de PRODUCTO
            $nombre = '';
            if (isset($row['NOMBRE']) && trim($row['NOMBRE']) !== '') {
                $nombre = $row['NOMBRE'];
            } elseif (isset($row['DESCRIPCION'])) {
                $nombre = $row['DESCRIPCION'];
            } else {
                $nombre = 'Sin nombre';
            }

            $imagenes[] = array(
                'contenido' => $contenido,
                'nombre'    => $nombre
            );
        }
    }

    ibase_free_result($res);
    return $imagenes; // array de ['contenido'=>binario, 'nombre'=>string]
}




public function obtenerproductoimagen($producto) {
    $database = $this->obtenerConexion(); 
    $query = "SELECT * FROM PRODUCTO_IMAGEN($producto, 1)";
    $result = ibase_query($database, $query);
    $imagenes = [];

    while ($row = ibase_fetch_assoc($result)) {
        if (is_resource($row['IMAGEN'])) {
            $blobData = '';
            while (!feof($row['IMAGEN'])) {
                $blobData .= fread($row['IMAGEN'], 8192);
            }

            // Guardar en disco
            $ruta = "../imagenes_productos/$producto.jpg";
            file_put_contents($ruta, $blobData);

            $row['IMAGEN_URL'] = $ruta;
        } else {
            $row['IMAGEN_URL'] = 'imagenes_productos/default.jpg'; // imagen por defecto
        }

        $imagenes[] = $row;
    }

    return $imagenes;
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
    public function deleteordencomprad($id, $empresa, $tipo, $producto, $empresag, $orden) {
        $database = $this->obtenerConexion();
        
        $query = "DELETE FROM ORDEN_COMPRAD WHERE ID_ORDEN_COMPRA = ? AND ID_EMPRESA = ? 
        AND TIPO = ? AND ID_PRODUCTO = ? AND ID_EMPRESA_GRUPO = ? AND ORDEN = ?";
        
        $stmt = ibase_prepare($database, $query);
        
        if (!$stmt) {
            return false;
        }
        
        $result = ibase_execute($stmt, $id, $empresa, $tipo, $producto, $empresag, $orden);
        
        return $result ? true : false;
    }
    public function deletetransferenciad($id) {
        $database = $this->obtenerConexion();
        $query = "DELETE FROM BODEGA_OPERACION_D WHERE ID_BODEGA_OPERACION_D = ?";
        $stmt = ibase_prepare($database, $query);
        if (!$stmt) {
            return false;
        }
        $result = ibase_execute($stmt, $id);
        return $result ? true : false;
    }
    

    public function eliminarPorId($id) {
        $database = $this->obtenerConexion();
    
        // Primero verificar si cumple la condición
        $queryCheck = "SELECT * FROM BODEGA_OPERACION WHERE ID_BODEGA_OPERACION = ? AND ID_ESTADO = 1";
        $stmtCheck = ibase_prepare($database, $queryCheck);
        if (!$stmtCheck) {
            return false;
        }
    
        $checkResult = ibase_execute($stmtCheck, $id);
        $row = ibase_fetch_assoc($checkResult);
    
        if (!$row) {
            // No se cumple la condición, no eliminar
            return false;
        }
    
        // Ahora sí eliminar
        $queryDelete = "DELETE FROM BODEGA_OPERACION WHERE ID_BODEGA_OPERACION = ?";
        $stmtDelete = ibase_prepare($database, $queryDelete);
        if (!$stmtDelete) {
            return false;
        }
    
        $result = ibase_execute($stmtDelete, $id);
        return $result ? true : false;
    }
    public function deleteordencompra($id) {
        $database = $this->obtenerConexion();
    
        // Primero verificar si cumple la condición
        $queryCheck = "SELECT * FROM ORDEN_COMPRA WHERE ID_ORDEN_COMPRA = ? AND ID_ESTADO = 1";
        $stmtCheck = ibase_prepare($database, $queryCheck);
        if (!$stmtCheck) {
            return false;
        }
    
        $checkResult = ibase_execute($stmtCheck, $id);
        $row = ibase_fetch_assoc($checkResult);
    
        if (!$row) {
            // No se cumple la condición, no eliminar
            return false;
        }
    
        // Ahora sí eliminar
        $queryDelete = "DELETE FROM ORDEN_COMPRA WHERE ID_ORDEN_COMPRA = ?";
        $stmtDelete = ibase_prepare($database, $queryDelete);
        if (!$stmtDelete) {
            return false;
        }
    
        $result = ibase_execute($stmtDelete, $id);
        return $result ? true : false;
    }
    
    
    public function obtenerprodtransf($id) {
        $database = $this->obtenerConexion(); 
        $query = "SELECT * FROM bodega_operacion_d b where b.id_bodega_operacion = $id ";
        $result = ibase_query($database, $query);
        $productos = array();
        while ($row = ibase_fetch_assoc($result)) {
            $productos[] = $row; // Agregar cada fila al arreglo de ventas
        }
        return $productos; // Devolver el arreglo de ventas
    }  
    public function obtenerprodrecepcion($id,$idempresa) {
        $database = $this->obtenerConexion(); 
        $query = "SELECT * FROM ORDEN_COMPRAD b where b.ID_ORDEN_COMPRA = $id and b.ID_EMPRESA = $idempresa";
        $result = ibase_query($database, $query);
        $productos = array();
        while ($row = ibase_fetch_assoc($result)) {
            $productos[] = $row; // Agregar cada fila al arreglo de ventas
        }
        return $productos; // Devolver el arreglo de ventas
    }  
    public function obtenerproveedor($busqueda) {
        $database = $this->obtenerConexion();
    
        // Usar parámetros para prevenir inyección
        $query = "SELECT * FROM PROVEEDOR WHERE ID_PROVEEDOR = ?";
    
        $stmt = ibase_prepare($database, $query);
        $result = ibase_execute($stmt, $busqueda);
    
        $proveedor = [];
        while ($row = ibase_fetch_assoc($result)) {
            $proveedor[] = $row;
        }
    
        return $proveedor;
    }
    public function obtenertransferenciad($id) {
        $database = $this->obtenerConexion();
    
        // Usar parámetros para prevenir inyección
        $query = "SELECT * FROM BODEGA_OPERACION_D WHERE ID_BODEGA_OPERACION = ?";
    
        $stmt = ibase_prepare($database, $query);
        $result = ibase_execute($stmt, $id);
    
        $productos = [];
        while ($row = ibase_fetch_assoc($result)) {
            $productos[] = $row;
        }
        return $productos;
            }
        public function obtenertransferencia($id) {
                $database = $this->obtenerConexion();
            
                // Usar parámetros para prevenir inyección
                $query = "SELECT 
    bo.ID_BODEGA_OPERACION,
    origen.NOMBRE AS ORIGEN,
    destino.NOMBRE AS DESTINO,
    emp.RAZONSOCIAL AS EMPRESA,
    bo.fechahora
FROM 
    BODEGA_OPERACION bo
INNER JOIN 
    BODEGA origen ON bo.ID_BODEGA_ORIGEN = origen.ID_BODEGA
INNER JOIN 
    BODEGA destino ON bo.ID_BODEGA_DESTINO = destino.ID_BODEGA
INNER JOIN 
    EMPRESA emp ON bo.ID_EMPRESA = emp.ID_EMPRESA
WHERE 
    bo.ID_BODEGA_OPERACION = ?";
            
                $stmt = ibase_prepare($database, $query);
                $result = ibase_execute($stmt, $id);
            
                $productos = [];
                while ($row = ibase_fetch_assoc($result)) {
                    $productos[] = $row;
                }
                return $productos;
        }
    
    public function obtenercondicion() {
        $database = $this->obtenerConexion(); 
        $query = "SELECT * FROM FORMA_PAGO";
        $result = ibase_query($database, $query);
        $condicion = array();
        while ($row = ibase_fetch_assoc($result)) {
            $condicion[] = $row; // Agregar cada fila al arreglo de ventas
        }
        return $condicion; // Devolver el arreglo de ventas
    }    
    public function obtenerProducto($busqueda) {
        $database = $this->obtenerConexion();
        
        // Sanitizar la entrada para evitar inyecciones SQL
        $busqueda = trim($busqueda);
        
        // Escapar caracteres especiales para Firebird
        $busqueda_segura = str_replace("'", "''", $busqueda);
        
        // Limitar la longitud de la búsqueda para evitar consultas excesivamente largas
        $busqueda_segura = substr($busqueda_segura, 0, 50);
        
        // Buscar por ambos campos con la entrada escapada
        $query = "SELECT * FROM PRODUCTO WHERE CODIGO_BARRA = '$busqueda_segura' OR ID_PRODUCTO = $busqueda_segura";
        
        // Ejecutar la consulta
        $result = ibase_query($database, $query);
        
        if (!$result) {
            return ["success" => false, "message" => "Error en la consulta: " . ibase_errmsg()];
        }
        
        // Obtener el resultado y manejar posibles errores
        $producto = @ibase_fetch_assoc($result);
        
        if (!$producto) {
            return ["success" => false, "message" => "No se encontró el producto."];
        }
        
        return array_merge(["success" => true], $producto);
    }
    public function obtenerdepositoidempresa($idempresa) {
        $database = $this->obtenerConexion(); 
        $query = "SELECT * FROM BODEGA WHERE ID_EMPRESA = $idempresa";
        $result = ibase_query($database, $query);
        $bodega = array();
        while ($row = ibase_fetch_assoc($result)) {
            $bodega[] = $row; // Agregar cada fila al arreglo de ventas
        }
        return $bodega; // Devolver el arreglo de ventas
    }    
    public function obtenerproduc($busqueda) {
        $database = $this->obtenerConexion(); 
        $busqueda = trim($busqueda);
    
        // Validar longitud razonable para evitar overflow
        if (strlen($busqueda) > 18) {
            return ["success" => false, "message" => "Número demasiado largo."];
        }
    
        $query = "SELECT * FROM PRODUCTO 
                  WHERE CODIGO_BARRA = '$busqueda' 
                  OR CAST(ID_PRODUCTO AS VARCHAR(50)) = '$busqueda'";
    
        $result = @ibase_query($database, $query);
    
        if (!$result) {
            return ["success" => false, "message" => "Error al consultar la base de datos."];
        }
    
        $producto = array();
        while ($row = ibase_fetch_assoc($result)) {
            $producto[] = $row;
        }
    
        if (count($producto) > 0) {
            return ["success" => true, "data" => $producto[0]];
        } else {
            return ["success" => false, "message" => "Producto no encontrado."];
        }
    }
    
    



    public function obtenerdeposito() {
        $database = $this->obtenerConexion(); 
        $query = "SELECT * FROM BODEGA";
        $result = ibase_query($database, $query);
        $bodega = array();
        while ($row = ibase_fetch_assoc($result)) {
            $bodega[] = $row; // Agregar cada fila al arreglo de ventas
        }
        return $bodega; // Devolver el arreglo de ventas
    }    
    public function obtenerid() {
        $query = ibase_query("SELECT MAX(COALESCE(ID_BODEGA_OPERACION, 0)) AS max_id FROM BODEGA_OPERACION");
        $row = ibase_fetch_assoc($query);
        ibase_free_result($query); // Liberar memoria
        return $row ? $row['MAX_ID'] : 0; // Devolver el ID o 0 si no hay registros
    }
    public function obteneridoc() {
        $query = ibase_query("SELECT MAX(COALESCE(ID_ORDEN_COMPRA, 0)) AS max_id FROM ORDEN_COMPRA");
        $row = ibase_fetch_assoc($query);
        ibase_free_result($query); // Liberar memoria
        return $row ? $row['MAX_ID'] : 0; // Devolver el ID o 0 si no hay registros
    }
    public function inserttransferencia($idempresa, $idusuario, $id, $origen, $destino, $concepto, $observacion) {
        $fecha = date('Y-m-d'); 
        $fechahora = date('Y-m-d H:i:s'); 
        $hora = date('H:i:s');
        $sql = "INSERT INTO BODEGA_OPERACION (ID_BODEGA_OPERACION, ID_EMPRESA, ID_BODEGA_ORIGEN, 
        ID_BODEGA_DESTINO, ID_VENDEDOR, ID_CONCEPTO_MOV, FECHA, NUMERO, ID_COMPROBANTE, MEMO, ID_ESTADO, 
        FECHAHORA, ID_USUARIO, ASIENTO, ORDEN_PEDIDO, CONFIRMAR, FECHA_ANU, FECHA_HORAAN, ID_CENTRO_COSTO, 
        AUTORIZA, ID_CLIENTE, ID_PROVEEDOR, SERIE, MAQUINA, HORA, ID_MONEDA, TASA, ID_COMPRA, ID_ZAFRA, TIPO, 
        ID_CUENTA, ID_CUOTA, ID_CONCEPTO_CUENTA, ID_VEHICULO, LOGIN_CONFIRMA, FECHA_HORA_CONF, ORIGEN_OP, 
        ID_PEDIDO_PRODUCCION, ID_PRESUPUESTO, IMPRESO, ID_SOLICITUD_TRANSFERENCIA, ID_VENDEDOR_SOLICITANTE, 
        ID_PLANILLA, ID_REGISTRO_HAB, ID_INTERNACION) 
        VALUES (?, ?, ?, ?, 1, 10, ?, ?, 15, 'Desde Movil', 1, ?, ?, 'N', NULL, 'N', NULL, NULL, NULL, NULL, NULL, NULL, 
        NULL, NULL, ?, 1, 1, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, 
        'N', NULL, NULL, NULL, NULL, NULL);";
        $query = ibase_prepare($sql);
        $params = array($id, $idempresa, $origen, $destino, $fecha, $id, $fechahora, $idusuario, $hora);
        $result = ibase_execute($query, ...$params);
        if ($result) {
            return true;
        } else {
            error_log("Error en la consulta: " . ibase_errmsg());
            return false;
        }
    }
    public function obteneridtransferenciad() {
        $query = ibase_query("SELECT MAX(COALESCE(ID_BODEGA_OPERACION_D, 0)) AS max_id FROM BODEGA_OPERACION_D");
        $row = ibase_fetch_assoc($query);
        ibase_free_result($query); // Liberar memoria
        return $row ? $row['MAX_ID'] : 0; // Devolver el ID o 0 si no hay registros
    }
    public function obtenerdatosproducto($codigo) {
        $database = $this->obtenerConexion(); 
        $query = "SELECT p.*, i.porcentaje IVA FROM PRODUCTO p
                    inner join IMPUESTO i on p.id_impuesto = i.id_impuesto
                    WHERE p.ID_PRODUCTO = $codigo";
        $result = ibase_query($database, $query);
        $producto = array();
        while ($row = ibase_fetch_assoc($result)) {
            $producto[] = $row; // Agregar cada fila al arreglo de ventas
        }
        return $producto; // Devolver el arreglo de ventas
    } 
    public function obtenerusuario($idusuario) {
        $query = ibase_query("SELECT NOMBRE FROM MOV_USUARIO m WHERE m.id_usuario = $idusuario");
        $row = ibase_fetch_assoc($query);
        ibase_free_result($query); // Liberar memoria
        return $row ? $row['NOMBRE'] : 'MOV'; // Devolver el ID o 0 si no hay registros
    }

    
    public function inserttransferenciad($id, $idempresa,$idusuario, $codigo, $cantidad) {
        $idtransfd = $this->obteneridtransferenciad() + 1;
        $producto = $this->obtenerdatosproducto($codigo);
        if (empty($producto)) {
            return ["success" => false, "message" => "Producto no encontrado."];
        }
        $descripcion = $producto[0]['DESCRIPCION']; // Ajusta según el nombre real de la columna
        $precio = $producto[0]['PROMEDIO'];
        $impuesto = $producto[0]['IVA'];
        $idmedida = $producto[0]['ID_MEDIDA'];
        $barra = $producto[0]['CODIGO_BARRA'];
        $descripcion = $producto[0]['DESCRIPCION'];
        $usuario = $this->obtenerusuario($idusuario);

        $fecha = date('Y-m-d'); 
        $fechahora = date('Y-m-d H:i:s'); 
        $hora = date('H:i:s');
        $sql = "INSERT INTO BODEGA_OPERACION_D (ID_BODEGA_OPERACION_D, ID_BODEGA_OPERACION, ID_EMPRESA, 
        ID_PRODUCTO, ID_EMPRESA_GRUPO, CANTIDAD, PRECIO, IVA, EST, CONFIRMAR, FECHA_HORA, TIPO, SISTEMA, 
        ACTUAL, LOTE, VENCIMIENTO, COSTO, ID_ZAFRA, CANT_PAQ, ID_CONCEPTO_CUENTA, ID_CENTRO_COSTO, ID_CUENTA, 
        PESO, REFERENCIA, ID_CUENTA_V, ID_CUENTA_COND, TIPOCOM, COMISION, ID_MEDIDA, EMBALADO, FRACCION, 
        REINDEXAR, KM, ID_PRODUCTO_M, ID_PRODUCTO_FORMULA_M, CANT_PROD, MEDICION, ID_CONDUCTOR, CANTIDAD1, 
        PRECIO1, RELACION, ID_MEDIDA_HACIA, ID_PRODUCTO_ADJ, TIPO_GASTO, LOGIN, VENDEDOR_N, ID_PLANILLA, 
        ID_PLANILLA_D, CODIGO_BARRA, DESCRIPCION, ID_REGISTRO_HAB_D, ID_VENTA_CARNET, ID_PRESUPUESTO, 
        ORDEN_PRESUPUESTO, ID_SUMINISTRO_MEDICAMENTOS) VALUES (?, ?, ?, ?, 1, ?, ?, ?, 0, 'N',?, NULL, 0, 
        0, NULL, '30-DEC-1899', 0, NULL, 0, NULL, 0, NULL, 0, NULL, NULL, NULL, NULL, 0, ?, 0, 0, 'N', 
        0, NULL, NULL, 0, 0, NULL, ?, ?, 1, ?, NULL, NULL, ?, NULL, NULL, NULL, ?, ?, NULL, NULL, NULL, NULL, NULL);";
        $query = ibase_prepare($sql);
        $params = array($idtransfd, $id, $idempresa, $codigo, $cantidad, $precio, $impuesto, $fechahora,
        $idmedida, $cantidad, $precio, $idmedida, $usuario, $barra, $descripcion);
        $result = ibase_execute($query, ...$params);
        if ($result) {
            return true;
        } else {
            error_log("Error en la consulta: " . ibase_errmsg());
            return false;
        }
    }
    public function obtenerempresaproveedor($proveedor) {
        $query = ibase_query("SELECT ID_EMPRESA FROM PROVEEDOR WHERE ID_PROVEEDOR = $proveedor");
        $row = ibase_fetch_assoc($query);
        ibase_free_result($query); // Liberar memoria
        return $row ? $row['ID_EMPRESA'] : 0; // Devolver el ID o 0 si no hay registros
    }
    
    public function insertrecepcion($idempresa, $idusuario,$id, $proveedor, $deposito, $condicion, $observacion) {
        $fecha = date('Y-m-d'); 
        $fechahora = date('Y-m-d H:i:s'); 
        $hora = date('H:i:s');
        $idempresaprov = $this->obtenerempresaproveedor($proveedor);
        $sql = " INSERT INTO ORDEN_COMPRA (ID_ORDEN_COMPRA, ID_EMPRESA, TIPO, ID_PROVEEDOR, FECHA, ID_ESTADO, 
        ID_MONEDA, ID_USUARIO, FECHAHORA, ID_COMPROBANTE, OBSERVACION, ID_FORMA_PAGO, AUTORIZADO, 
        ID_USUARIOAUT, FECHAHORAAUT, ENTREGA, VENCE, ID_BODEGA, ID_CUENTA, FECHA_PAGO, NBOLETA, OC_TIPO, 
        ID_ORDENC_REF, RESPONSABLE, ID_PLANILLA_PP, ID_TASA_CAMBIO, INF_FECHA_ACTUAL, INF_FECHA_PROX, 
        INF_FECHA_VI, INF_FECHA_VF, INF_ID_DEPOSITO, INF_ID_DEPOSITO2, ID_ESTADO_MOD, PEDIDON, ID_EMPRESA_V, 
        ID_PROVEEDOR_2, ID_PROVEEDOR_3, ID_PROVEEDOR_4, ID_PROVEEDOR_5, ID_PROVEEDOR_6, ID_EMPRESA_V_2, 
        ID_EMPRESA_V_3, ID_EMPRESA_V_4, ID_EMPRESA_V_5, ID_EMPRESA_V_6) VALUES (?, ?, 1, ?, ? ,
         1, 1, ?, ?, 15, ?, ?, 'N', NULL, NULL, NULL, NULL, ?, NULL, NULL, NULL, 1, NULL, ?, NULL, NULL, 
         NULL, NULL, NULL, NULL, NULL, NULL, 1, '2', ?, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 
         NULL, NULL, NULL);";
        $query = ibase_prepare($sql);
        $params = array($id, $idempresa, $proveedor, $fecha, $idusuario, $fechahora, $observacion, $condicion
        , $deposito, $idusuario, $idempresaprov );
        $result = ibase_execute($query, ...$params);
        if ($result) {
            return true;
        } else {
            error_log("Error en la consulta: " . ibase_errmsg());
            return false;
        }
    }
    public function insertrecepciond($id, $idempresa, $codigo, $cantidad) {

        $producto = $this->obtenerdatosproducto($codigo);
        if (empty($producto)) {
            return ["success" => false, "message" => "Producto no encontrado."];
        }
        $idproducto = $producto[0]['ID_PRODUCTO']; 
        $descripcion = $producto[0]['DESCRIPCION']; // Ajusta según el nombre real de la columna
        $precio = $producto[0]['PROMEDIO'];
        $impuesto = $producto[0]['IVA'];
        $idmedida = $producto[0]['ID_MEDIDA'];
        $descripcion = $producto[0]['DESCRIPCION'];
      

        $sql = " INSERT INTO ORDEN_COMPRAD (ID_ORDEN_COMPRA, ID_EMPRESA, TIPO, ID_PRODUCTO, ID_EMPRESA_GRUPO, 
        ORDEN, DESCRIPCION, CANTIDAD, PRECIO, IVA, ID_PRE_PEDIDO, PESO, CANTPARCIAL, ID_MEDIDA, RECIBIDO, 
        OBSERVACION, U_VENCIMIENTO, CANT_UC, FECHA_UC, CANT_UV, FECHA_UV, SALDO) VALUES (?, ?, 1, ?,
         1, 8, ?, ?, ?, ?, NULL, 0, NULL, ?, NULL, NULL, NULL, NULL, NULL, 
         NULL, NULL, NULL);";
        $query = ibase_prepare($sql);
        $params = array($id, $idempresa, $idproducto, $descripcion, $cantidad, $precio, $impuesto,$idmedida);
        $result = ibase_execute($query, ...$params);
        if ($result) {
            return true;
        } else {
            error_log("Error en la consulta: " . ibase_errmsg());
            return false;
        }
    }




                
        
        }
