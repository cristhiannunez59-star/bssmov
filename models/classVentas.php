<?php
require_once('classConexion.php');

class Ventas extends Conexion {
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
    public function insertInventario($idproducto, $idempresa, $idbodega, $stock, $idusuario, $observacion ) {
        // Paso 1: Obtener el alias del usuario
        $sqlUsuario = "SELECT ALIAS FROM MOV_USUARIO WHERE ID_USUARIO = ?";
        $queryUsuario = ibase_prepare($sqlUsuario);
        if ($queryUsuario === false) {
            return false;
        }
    
        // Ejecutar la consulta para obtener el alias
        $resultUsuario = ibase_execute($queryUsuario, $idusuario);
        if ($resultUsuario === false || !($usuarioData = ibase_fetch_assoc($resultUsuario))) {
            return false; // Si la consulta falla o no hay datos
        }
    
        // Obtener el alias del usuario
        $aliasUsuario = $usuarioData['ALIAS'];
    
        // Paso 2: Insertar en inventario usando el alias recuperado
        $sqlInventario = "EXECUTE PROCEDURE MOV_INVENTARIO_INS(?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $queryInventario = ibase_prepare($sqlInventario);
        if ($queryInventario === false) {
            return false;
        }
    
        // Prepara los parámetros para el procedimiento almacenado
        $fecha = date('d-M-Y'); // Fecha actual
        $params = [$idempresa, 1, $fecha, $aliasUsuario, $idproducto, 1, $stock, null, $observacion, $idbodega ]; // Agregamos el alias aquí
    
        // Ejecutar el procedimiento almacenado
        $resultInventario = ibase_execute($queryInventario, ...$params);
        if ($resultInventario === false) {
            return false;
        }
    
        return true;
    }
    public function obtenerempresa() {
        $database = $this->obtenerConexion(); 
        $query = "SELECT * FROM EMPRESA";
        $result = ibase_query($database, $query);
        $empresa = array();
        while ($row = ibase_fetch_assoc($result)) {
            $empresa[] = $row; // Agregar cada fila al arreglo de ventas
        }
        return $empresa; // Devolver el arreglo de ventas
    }
    public function obtenerBodegas($idempresa) {
        $database = $this->obtenerConexion(); 
        $query = " select * from bodega where id_empresa = $idempresa"; 
        $result = ibase_query($database, $query);
        $bodegas = array();
    
        while ($row = ibase_fetch_assoc($result)) {
            $bodegas[] = array(
                'id_bodega' => $row['ID_BODEGA'],
                'nombre_bodega' => $row['NOMBRE'] 
            );
        }
        ibase_free_result($result);
        return $bodegas;
    }
    
    public function buscarProductos($producto,$idempresa) {
        $conex = $this->obtenerConexion(); 
        $consulta = " SELECT * FROM MOV2_PRODUCTO_BUSCAR(1, '$producto', 1, $idempresa, 1, 1, 5)        
                    ";
        $resultado = ibase_query($conex, $consulta);
        $productos = [];
        while ($row = ibase_fetch_assoc($resultado)) {
            $productos[] = $row;
        }
        ibase_free_result($resultado);
        return $productos;
    } 

    public function buscarProductosnombre($producto) {
        $conex = $this->obtenerConexion(); 
        $consulta = "SELECT * FROM MOV2_BUSCAR_PRODUCTO(1, '%', '$producto%', 1, 1, 5)";
        
        $resultado = ibase_query($conex, $consulta);
        $productos = [];
        while ($row = ibase_fetch_assoc($resultado)) {
            $productos[] = $row;
        }
        ibase_free_result($resultado);
        return $productos;
    }


    public function buscarProveedoresnombre($producto) {
        $conex = $this->obtenerConexion(); 
        $consulta = "SELECT * FROM PROVEEDOR WHERE UPPER(RAZONSOCIAL) LIKE '%' || UPPER('$producto') || '%'";
        $resultado = ibase_query($conex, $consulta);
        $productos = [];
        while ($row = ibase_fetch_assoc($resultado)) {
            $productos[] = $row;
        }
        ibase_free_result($resultado);
        return $productos;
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
    public function obtenerclientes() {
        $database = $this->obtenerConexion(); 
        $query = "SELECT * FROM CLIENTE where id_cliente = 1";
        $result = ibase_query($database, $query);
        $cliente = array();
        while ($row = ibase_fetch_assoc($result)) {
            $cliente[] = $row; // Agregar cada fila al arreglo de ventas
        }
        return $cliente; // Devolver el arreglo de ventas
    }
        public function obtenerformapago() {
        $database = $this->obtenerConexion(); 
        $query = "SELECT * FROM FORMA_PAGO";
        $result = ibase_query($database, $query);
        $formapago = array();
        while ($row = ibase_fetch_assoc($result)) {
            $formapago[] = $row; // Agregar cada fila al arreglo de ventas
        }
        return $formapago; // Devolver el arreglo de ventas
    }
     public function numeroventa($timbrado_nro, $vtce) {
        $stmt = ibase_prepare("SELECT MAX(NRO) + 1 AS NUM FROM venta v WHERE v.timbrado_nro = ? and v.vtce = ? and v.id_comprobante = 15
        ");
        $query = ibase_execute($stmt, $timbrado_nro, $vtce);
        if (!$query) {
            die('Error en la consulta: ' . ibase_errmsg());
        }
        $row = ibase_fetch_assoc($query);
        return $row['NUM'] ? $row['NUM'] : 1;
    }
  public function insertarventacabecera($nrotimbrado, $regimen, $nrofactura ,$idvendedor,$idcliente,$idcondicion, $idempresa) {

            
            $fecha = date('Y-m-d');
            $fechahora = date('Y-m-d H:i:s');
        $sql = "
                INSERT INTO VENTA (TIMBRADO_NRO, VTCE, NRO, ID_COMPROBANTE, ID_EMPRESA, 
                ID_DEFINIR_TPV, ID_CLIENTE, ID_EMPRESAC, ID_MONEDA, ID_VENDEDOR, ID_EMPRESA_V, ID_PRECIO, 
                ID_BODEGA, ID_USUARIO, ID_FORMA_PAGO, ID_ESTADO, FECHA, FECHA_HORA, LOGIN, ID_CONCEPTO_MOV, 
                ID_TASA_CAMBIO, PDESCUENTO, ID_PRESUPUESTO, ASIENTO, PAGADO, ID_CUOTA, TIPO, RCIN, 
                RDESCRIPCION, RPARENTESCO, RTEXTO1, RETENCIONES, ASIENTOC, ID_VEHICULO, ID_CONDUCTOR, 
                ID_TIPO_OP, VENCE, NPEDIDO, ID_RENDICION_CAJA, OBS, ID_TIPO_NOTA_CREDITO, FECHA_ANU, 
                FECHAHORAANU, ENTREGA, ID_CENTRO_COSTO, ID_CUENTA, NBOLETA, ORIGEN, DESTINO, TOLERANCIA, 
                NBDESTINO, FS, FLL, NREMISION, ID_TORDEN_TRABAJO, ID_MAQUINA, ID_CIERRE_CAJA, ID_CAMBIO_TURNO,
                ID_CAMBIO_TURNO2, COMPUTADORA, ID_ZAFRA, ID_USUARIO_C, ID_RESERVA_TURNO, ID_SOLICITUD_PRUEBA, 
                ID_INTERNACION, ID_MEDICO, NRO_CTACTE, GRUPO, PAGO, ID_SOLICITUD_RADIOLOGICA, ID_FACTURA, 
                ID_ESTADO1, ID_ORDEN_CARGA, ID_EMPRESAOC, ID_EMPRESA_GRUPO, CIERRE_EESS, ID_SEGURO_MEDICO, 
                ID_VIA_COBRO, ACUMULAR, FECHA_COB, ID_USUARIO_MOD, FECHA_HORAMOD, ID_RUBRO, ID_INTERES, 
                A_RETIRAR, ID_ZONA, ID_CLIENTE_PACIENTE, PAGOOM, ID_PROPIETARIO, COMISION_PORC, ENTREGADO, 
                FECHA_ENTREGA, FECHA_COBRO, BULTOS, ID_ESTADO_F, CANT_MIN_VTA, LOGIN_ANU, 
                ID_PRESUPUESTO_FACTURA, ID_CUENTA2, ID_CLIENTE2, REC, ID_CLIENTE_OBRA, 
                ID_CONDICION_PAGO, ACUMULADO, LOGIN_RESPONSABLE, ID_ESTADO_ENTREGA, 
                FECHA_HORA_ENTREGA, ID_USUARIO_ENTREGA, CANTIDAD_CUOTA, GRUPO_ACUMULADO, 
                FECHA_HORA_IMP, NUMERO_CARGA, FECHA_HORA_COBRO, ENTREGADO_DOC, FECHA_ENTREGA_DOC, 
                ID_BODEGA_OPERACION, ID_MEZA, ID_HABITACION, ID_APCICAJA, SMS, COMISION, 
                TEXTO_IMPRESION, ID_DEFINIR_NC) VALUES (?, ?, ?, 15, NULL, 15, ?, 1, 1, ?, 
                4, 2, 1, 6, 1, 1, ?, ?, 'MOV', 3, 1, 0, NULL, 'N', 
                'N', 1, 1, NULL, NULL, NULL, NULL, NULL, 'N', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 
                NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 
                NULL, NULL, NULL, NULL, 'MOVIL', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 
                NULL, NULL, NULL, 1, NULL, 1, 1, NULL, NULL, NULL, 'N', ?, 2, 
                ?, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 'N', NULL, NULL, 0, 
                NULL, 'S', NULL, NULL, NULL, NULL, NULL, NULL, 1, 'N', NULL, 1, NULL, NULL, NULL, NULL, 
                ?, NULL, NULL, 'N', NULL, NULL, NULL, NULL, NULL, 'N', 'N', NULL, NULL);";
        $query = ibase_prepare($sql);
        $params = array($nrotimbrado, $regimen, $nrofactura ,$idcliente, $idvendedor, $fecha, $fechahora, $fecha, $fechahora, $fechahora );
        $result = ibase_execute($query, ...$params);}

        public function obtenerNombreCliedntes($idCliente) {
            $database = $this->obtenerConexion(); 
            $query = "SELECT RAZONSOCIAL FROM cliente WHERE ID_CLIENTE = '$idCliente'";
            $result = ibase_query($database, $query);
            $row = ibase_fetch_assoc($result);
            $nombreCliente = isset($row['RAZONSOCIAL']) ? $row['RAZONSOCIAL'] : 'Nombre del Cliente';
            ibase_free_result($result);
            return $nombreCliente;
        }
public function obtenerventasdetalleid($nrotimbrado, $regimen, $nrofactura, $idcomprobante) {
        $database = $this->obtenerConexion(); 
        $query = "   SELECT 
                    v.timbrado_nro, 
                    v.vtce, 
                    v.nro, 
                    v.id_comprobante, 
                    v.id_producto, 
                    v.id_empresa_grupo, 
                    v.orden,
                    '(' || v.id_producto || ')' || p.descripcion || ' (' || CAST(ROUND(v.cantidad, 1) AS DECIMAL(10, 0)) || ' ' || m.alias || ')' AS DESCRI, 
                    v.cantidad,  
                    v.precio,
                    v.cantidad * v.precio AS subtotal,
                    p.descripcion

                FROM ventad v
                INNER JOIN producto p ON v.id_producto = p.id_producto
                INNER JOIN medida m ON p.id_medida = m.id_medida
                WHERE timbrado_nro = '$nrotimbrado'
                AND vtce = '$regimen'
                AND nro = $nrofactura
                AND id_comprobante = $idcomprobante

                ;

            " ;
        $result = ibase_query($database, $query);
        $ventadetalle = array();
        while ($row = ibase_fetch_assoc($result)) {
            $ventadetalle[] = $row; // Agregar cada fila al arreglo de ventas
        }
        return $ventadetalle; // Devolver el arreglo de ventas
    }
        public function obtenertimbradosactivos() {

        $database = $this->obtenerConexion(); 
        $query = "select * from TIMBRADO_LISTA_TPV(5, '%')
where ELECTRONICO = 'S'";
        $result = ibase_query($database, $query);
        $timbrado = array();
        while ($row = ibase_fetch_assoc($result)) {
            $timbrado[] = $row; // Agregar cada fila al arreglo de timbrados
        }
        return $timbrado; // Devolver el arreglo de timbrados
    }
    public function obtenerProducto($codigo) {
        $conex = $this->obtenerConexion(); 
        $consulta = " SELECT 
            tpv.descripcion, 
            tpv.preciouno, 
            tpv.id_precio, 
            tpv.promedio, 
            p.id_medida, 
            i.porcentaje,
            CASE 
                WHEN i.porcentaje = 10 THEN tpv.promedio - (tpv.promedio / 11)
                WHEN i.porcentaje = 5 THEN tpv.promedio - (tpv.promedio / 21)
                ELSE tpv.promedio
            END AS costo
        FROM  TPV_LISTA_PRODUCTO(5, '%', 2, 1, 0, '%', '%', 'N', NULL, 1, 1, 5) tpv 
        INNER JOIN producto p ON tpv.id_producto = p.id_producto
        INNER JOIN impuesto i ON p.id_impuesto = i.id_impuesto
        WHERE tpv.id_producto = $codigo";
        $resultado = ibase_query($conex, $consulta);
        $row = ibase_fetch_assoc($resultado);
        ibase_free_result($resultado);  // Liberar el resultado después del bucle
        if ($row) {
            return [
                'descripcion' => $row['DESCRIPCION'],
                'precio' => $row['PRECIOUNO'],
                'pcosto' => $row['COSTO'],
                'iva' => $row['PORCENTAJE'],
                'idmedida' => $row['ID_MEDIDA'],
                'idprecio' => $row['ID_PRECIO']
            ];  // Devuelve un array con la descripción y el precio
        } else {
            return [
                'descripcion' => "No se encontró la descripción para el código proporcionado",
                'precio' => 0,
                'pcosto' => 0,
                'iva' => 0,
                'idmedida' => 0,
                'idprecio' => 0
            ];
        }
    }
    

      public function insertarventadetalle($nrotimbrado, $regimen, $nrofactura, 
        $idcomprobante, $idempresa, $iva, $idmedida, $idprecio, $codigo, $cantidad, $precio) {
        
        $database = $this->obtenerConexion();
 
        $queryPrecioEspecial = "SELECT PRECIO FROM PRODUCTO_PRECIO_R 
                                WHERE ID_PRODUCTO = ? AND DE <= ? 
                                ORDER BY DE DESC 
                                ROWS 1";
        
        $precioEspecialPrep = ibase_prepare($database, $queryPrecioEspecial);
        $resultPrecioEspecial = ibase_execute($precioEspecialPrep, $codigo, $cantidad);
        
        // Variable para almacenar el precio a usar
        $precioAUsar = $precio;
        
        // Si existe un precio especial, validar
        if ($rowPrecioEspecial = ibase_fetch_assoc($resultPrecioEspecial)) {
            // Verificar si la cantidad cumple con el rango mínimo
            if ($cantidad >= $rowPrecioEspecial['DE']) {
                // Usar el precio especial
                $precioAUsar = $rowPrecioEspecial['PRECIO'];
                
                // Log opcional para rastrear cambios de precio
                error_log("Precio especial aplicado para producto $codigo: 
                    Cantidad: $cantidad, Precio original: $precio, Precio especial: $precioAUsar");
            }
        }
    
        // Resto de tu lógica de inserción original, usando $precioAUsar
        $query = "SELECT COALESCE(MAX(ORDEN), 0) + 1 AS nuevo_orden
                  FROM ventad
                  WHERE timbrado_nro = '$nrotimbrado' 
                  AND vtce = '$regimen' 
                  AND id_comprobante = '$idcomprobante'
                  AND nro = '$nrofactura' 
                  AND id_producto = '$codigo'";
        
        $result1 = ibase_query($database, $query);
        
        if ($row = ibase_fetch_assoc($result1)) {
            $nuevo_orden = $row['NUEVO_ORDEN'];
        } else {
            $nuevo_orden = 1; // En caso de que no haya registros previos
        }
    
        // Consultar datos adicionales del producto
        $queryProducto = "SELECT CODIGO_BARRA, DESCRIPCION, ID_MEDIDA 
                          FROM PRODUCTO 
                          WHERE ID_PRODUCTO = ?";
        
        $queryProductoPrep = ibase_prepare($database, $queryProducto);
        $resultProducto = ibase_execute($queryProductoPrep, $codigo);
        
        if ($rowProducto = ibase_fetch_assoc($resultProducto)) {
            $codigo_barra = $rowProducto['CODIGO_BARRA'];
            $descripcion = $rowProducto['DESCRIPCION'];
            $id_medida_producto = $rowProducto['ID_MEDIDA'];
        } else {
            throw new Exception("Producto no encontrado: ID_PRODUCTO = $codigo");
        }
    
        // Usar $precioAUsar en lugar de $precio original
        $sql = " INSERT INTO VENTAD (TIMBRADO_NRO, VTCE, NRO, ID_COMPROBANTE, ID_PRODUCTO, ID_EMPRESA_GRUPO, ORDEN, 
       ID_EMPRESA, FECHA, CANTIDAD, PRECIO, CANTIDAD1, PRECIO1, IVA, PDESCUENTO, ID_MEDIDA, ID_CENTRO_COSTO, 
       COSTO, PRECIO_FLETE, REF, GRAVADA, ID_RUBROS, ID_BODEGA_OPERACION_D, ID_BODEGA_OPERACION, ID_BODEGA_D, 
       ID_ORIGEN, ID_DESTINO, TIPOCOM, COMISION, EST, BONI, ENTREGA, KORIGEN, PCASTIGO, REFR, ROMANA, 
       ID_TORDEN_SERVICIO, CONCEP1, CONCEP2, CONCEP3, CONCEP4, CONCEP5, CONCEP6, PESO, ID_MAQUINA, ID_BODEGA, 
       ID_PRECIO, RESUMEN, FECHA_C, TIPO_INTERNACION_D, ID_INTERNACION_D, LOTE, VENCE, ID_VEHICULO, ID_CUENTA, 
       TASA_C, DESC_LOGIN, DESC_FECHA_HORA, PORC_COMISION, KILO_MP, CANT_MIN_VTA, ORDEN1, BRUTO_ORIGEN, 
       BRUTO_LLEGADA, FECHA_PEDIDO, ID_PRESUPUESTO, EMBALADO, FRACCION, BASE_IMPONIBLE, IN_ACUM, ERSAN, 
       ID_PRODUCTO_R, ORDEN_R, IMP, ID_MEDICO, PRECIO_PUBLICO, PRECIO_DESC, ID_VENDEDOR, ID_EMPRESAV, MEDICION,
        ID_CLIENTE_DEUDAS, MONTO_DEUDA, BONIFICACION, ID_TIPO_OP, ID_PRESUPUESTOD, CODIGO_BARRA, DESCRIPCION, 
        DESCRIP_CORTO, ALIAS, DESGLOSAR, ID_MARCA, REPLICAR, MOD_FH, ID_PLANILLA_D, VPN, PRECIO_PROV, 
        ID_CONTRA_CUENTA, ID_PLANTILLA_M, CANTIDADB, COSTO_REF) VALUES (? , ? , ? , ?, ?, 1, ?, 
        1, NULL, ?, ?, ?, ?, ?, 0, ?, NULL, NULL, NULL, 'N', 100, NULL, NULL, NULL, NULL,
         NULL, NULL, NULL, NULL, NULL, 'N', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 
         NULL, 0, NULL, NULL, 2, 'N', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 
         NULL, ?, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL,
          1, 0, 0, 0, 'N', NULL, NULL, ?, ?, NULL, NULL, 'N', ?, 'N', NULL, NULL, 
          'N', 0, NULL, NULL, 0, 0)";
    
        $query = ibase_prepare($sql);
        $params = array(
            $nrotimbrado, $regimen, $nrofactura, $idcomprobante, $codigo, 
             $nuevo_orden, $cantidad, $precioAUsar, $cantidad, 
            $precioAUsar, $iva, $idmedida, $nuevo_orden, 
            $codigo_barra, $descripcion, $id_medida_producto
        );
    
        $result = ibase_execute($query, ...$params);
    }
     public function obtenerventas( $fechain, $fechafin) {
        $database = $this->obtenerConexion(); 
        $query = "
         select 
         
    cliente.razonsocial,
    v.timbrado_nro,
    v.fecha_hora,
    v.vtce,
    v.nro,
    v.id_comprobante,
    fp.referencia CONDICION,
    vd.RAZONSOCIAL VENDEDOR,
    mon.descripcion Moneda,
    CO.nombre COMPROBANTE,
    (select sum (total) from VENTA_UNA_FACTURA (
    v.timbrado_nro,
     v.nro,
    v.id_comprobante,
    v.vtce)) TOTAL
from venta v
    inner join cliente on (v.id_cliente = cliente.id_cliente) and (v.id_empresac = cliente.id_empresa)
    inner join forma_pago fp on (fp.id_forma_pago = v.id_forma_pago)
    inner join moneda mon on (mon.id_moneda = v.id_moneda)
    inner join COMPROBANTE CO on (CO.id_comprobante = V.id_comprobante)
    inner join vendedor vd ON (v.Id_vendedor = vd.id_venderor)
where 
   (
      (v.fecha between '$fechain' and '$fechafin') and
      (v.id_estado not in (2,12))
   )
      order by v.fecha_hora  desc  
        ";

        $result = ibase_query($database, $query);
        $ventas = array();
        while ($row = ibase_fetch_assoc($result)) {
            $ventas[] = $row; // Agregar cada fila al arreglo de ventas
        }
        return $ventas; // Devolver el arreglo de ventas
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

  public function obtenervendedores() {
        $database = $this->obtenerConexion(); 
        $query = "SELECT * FROM VENDEDOR";
        $result = ibase_query($database, $query);
        $vendedor = array();
        while ($row = ibase_fetch_assoc($result)) {
            $vendedor[] = $row; 
        }
        return $vendedor; 
    }

    public function obtenerDatosProductoYPrecios($idproducto) {
        $conex = $this->obtenerConexion(); 
 
        $consultaProducto = "SELECT * FROM MOV2_PRODUCTO_BUSCAR(1, $idproducto, 1, 1, 1, 1, 1)";
        $stmtProducto = ibase_prepare($conex, $consultaProducto);
        $resultadoProducto = ibase_execute($stmtProducto);

        $datosProducto = [];
        if ($resultadoProducto && $rowProducto = ibase_fetch_assoc($resultadoProducto)) {
            $datosProducto['barra'] = $rowProducto['SALDO_CONSOLIDADO'];
            $datosProducto['descripcion'] = $rowProducto['DESCRIPCION'];
        } else {
            $datosProducto['barra'] = '';
            $datosProducto['descripcion'] = "No se encontró ningún artículo con ese ID";
        }
        $consultaPrecios = "SELECT * FROM PRODUCTO_PRECIO_TABLA('$idproducto', 1, 1)";
        $stmtPrecios = ibase_prepare($conex, $consultaPrecios);
        $resultadoPrecios = ibase_execute($stmtPrecios);
    
        $precios = [];
        while ($rowPrecio = ibase_fetch_assoc($resultadoPrecios)) {
            $precios[] = [
                'nombre_precio' => $rowPrecio['NOMBRE_PRECIO'],
                'importe' => $rowPrecio['IMPORTE'],
                'precio' => $rowPrecio['PRECIO']
            ];
        }
        $consultaListaPrecios = "SELECT lp.*,p.nombre NPRECIO FROM LISTA_PRECIO   lp
                                inner join  precio p on lp.id_precio = p.id_precio
                                WHERE lp.ID_PRODUCTO = $idproducto AND lp.ID_EMPRESA_GRUPO = 1";
        $stmtListaPrecios = ibase_prepare($conex, $consultaListaPrecios);
        $resultadoListaPrecios = ibase_execute($stmtListaPrecios);
    
        $listaPrecios = [];
        while ($rowListaPrecio = ibase_fetch_assoc($resultadoListaPrecios)) {
            $listaPrecios[] = [
                'nombre' => $rowListaPrecio['ID_PRECIO'],
                'precio' => $rowListaPrecio['PRECIO']
            ];
        }
  
        ibase_free_result($resultadoProducto);
        ibase_free_result($resultadoPrecios);
        ibase_free_result($resultadoListaPrecios);
    
        // Devolver el array con todos los datos
        return [
            'producto' => $datosProducto, 
            'precios' => $precios,
            'lista_precios' => $listaPrecios // Agregado para la nueva tabla
        ];
    }

}

