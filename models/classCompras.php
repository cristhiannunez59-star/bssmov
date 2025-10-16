<?php
require_once('classConexion.php');

class Compras extends Conexion {
     
    public function buscarProducto($busqueda) {
        $conex = $this->obtenerConexion(); 
        $consulta = "SELECT FIRST 30 *
        FROM cliente
        WHERE 
            RAZONSOCIAL LIKE '%$busqueda%'
            OR ID_CLIENTE LIKE '%$busqueda%'
            OR DOCUMENTO LIKE '%$busqueda%'
            ORDER BY RAZONSOCIAL ASC;
        ";
        $resultado = ibase_query($conex, $consulta);
        $productos = array();
        while ($row = ibase_fetch_assoc($resultado)) {
            $productos[] = $row;
        }
        ibase_free_result($resultado);  // Liberar el resultado después del bucle
        return $productos;
    }

    public function obtenercuentacliente($idCliente = null) {
        $database = $this->obtenerConexion(); 
        $query = ($idCliente !== null) 
            ? "SELECT * FROM CLIENTE_VISUALIZAR_Ventas('$idCliente', 20, 'S', null, '%')" 
            : "SELECT * FROM CLIENTE_VISUALIZAR_Ventas(NULL, 1, 'S', 1, '%')";
        $result = ibase_query($database, $query);
        $cuentacliente = array();
        while ($row = ibase_fetch_assoc($result)) {
            $cuentacliente[] = $row;
        }
        ibase_free_result($result);
        ibase_close($database);
        return $cuentacliente;
    }

    public function obtenermovimientos($idCliente) {
        $database = $this->obtenerConexion(); 
        $query =  "SELECT * FROM DETALLE_CUENTA($idCliente, 1)
        WHERE (DETALLE_CUENTA.DEBITO > 0.01) OR (DETALLE_CUENTA.DEBITO < -0.01)
        ORDER BY DETALLE_CUENTA.FECHA DESC,
                 DETALLE_CUENTA.NRO DESC,
                 DETALLE_CUENTA.DEBITO DESC;";
        $result = ibase_query($database, $query);
        $movcliente = array();
        while ($row = ibase_fetch_assoc($result)) {
            $movcliente[] = $row;
        }
        ibase_free_result($result);
        ibase_close($database);
        return $movcliente;
    }

    public function obtenerNombreCliente($idCliente) {
        $database = $this->obtenerConexion(); 
        
        // Asumiendo que tienes una tabla llamada "clientes" con columnas "id" y "nombre"
        $query = "SELECT RAZONSOCIAL FROM cliente WHERE ID_CLIENTE = '$idCliente'";
        
        $result = ibase_query($database, $query);
        $row = ibase_fetch_assoc($result);

        $nombreCliente = isset($row['RAZONSOCIAL']) ? $row['RAZONSOCIAL'] : 'Nombre del Cliente';

        ibase_free_result($result);

        return $nombreCliente;
    }
    public function obtenerDatosCliente($idCliente) {
        $database = $this->obtenerConexion(); 
        
        // Asumiendo que tienes una tabla llamada "cliente" con columnas "ID_CLIENTE", "RAZONSOCIAL" y "RUC"
        $query = "SELECT RAZONSOCIAL, DOCUMENTO FROM cliente WHERE ID_CLIENTE = '$idCliente'";
        
        $result = ibase_query($database, $query);
        $row = ibase_fetch_assoc($result);
    
        $datosCliente = array(
            'nombre' => isset($row['RAZONSOCIAL']) ? $row['RAZONSOCIAL'] : 'Nombre del Cliente',
            'ruc' => isset($row['DOCUMENTO']) ? $row['DOCUMENTO'] : 'RUC del Cliente'
        );
    
        ibase_free_result($result);
    
        return $datosCliente;
    }
    public function obtenerNombreVendedor($idvendedor) {
        $database = $this->obtenerConexion(); 
        
        // Asumiendo que tienes una tabla llamada "clientes" con columnas "id" y "nombre"
        $query = "SELECT RAZONSOCIAL FROM VENDEDOR WHERE ID_VENDEROR = '$idvendedor'";
        
        $result = ibase_query($database, $query);
        $row = ibase_fetch_assoc($result);

        $nombreVendedor = isset($row['RAZONSOCIAL']) ? $row['RAZONSOCIAL'] : 'Nombre del Vendedor';

        ibase_free_result($result);

        return $nombreVendedor;
    }
    
    public function obtenercomprasgeneral( $fechain, $fechafin, $deposito, $moneda, $empresa) {
        $database = $this->obtenerConexion(); 
        $query = "SELECT * FROM COMPRA_FECHA_MONEDA('$deposito','$fechain', '$fechafin',$empresa, '$moneda','%','%','%','%')";
        $result = ibase_query($database, $query);
        $comprasgeneral = array();
        while ($row = ibase_fetch_assoc($result)) {
            $comprasgeneral[] = $row; // Agregar cada fila al arreglo de ventas
        }
        return $comprasgeneral; // Devolver el arreglo de ventas
    }
    public function obtenerventasproductos( $fechain, $fechafin, $deposito, $moneda, $empresa) {
        $database = $this->obtenerConexion(); 
        $query = "
                SELECT 
                VENTAS_FECHA_MONEDA.ID_PRODUCTO,
                VENTAS_FECHA_MONEDA.DESCRIPCION,
                SUM(VENTAS_FECHA_MONEDA.CANTIDAD1) AS CANTIDAD,
                SUM(VENTAS_FECHA_MONEDA.TOTAL) AS TOTAL,
                VENTAS_FECHA_MONEDA.CLASE_NOMBRE,
                VENTAS_FECHA_MONEDA.MARCA_NOMBRE,
                VENTAS_FECHA_MONEDA.NOMBREGRUPO,
                VENTAS_FECHA_MONEDA.ID_MONEDA,
                VENTAS_FECHA_MONEDA.MONEDA,
                VENTAS_FECHA_MONEDA.ID_MEDIDA,
                VENTAS_FECHA_MONEDA.MEDIDAN,
                VENTAS_FECHA_MONEDA.CODIGO_BARRA,
                VENTAS_FECHA_MONEDA.codigo,
                ventas_fecha_moneda.sub_grupo_desc,
                SUM(VENTAS_FECHA_MONEDA.costo * VENTAS_FECHA_MONEDA.cantidad) AS COSTO,
                SUM(VENTAS_FECHA_MONEDA.Pcosto * VENTAS_FECHA_MONEDA.cantidad) AS PCOSTO
                FROM
                VENTAS_FECHA_MONEDA('$fechain', '$fechafin', '$deposito', $empresa, '$moneda')
                GROUP BY
                VENTAS_FECHA_MONEDA.ID_PRODUCTO,
                VENTAS_FECHA_MONEDA.DESCRIPCION,
                VENTAS_FECHA_MONEDA.CLASE_NOMBRE,
                VENTAS_FECHA_MONEDA.MARCA_NOMBRE,
                VENTAS_FECHA_MONEDA.NOMBREGRUPO,
                VENTAS_FECHA_MONEDA.ID_MONEDA,
                VENTAS_FECHA_MONEDA.MONEDA,
                VENTAS_FECHA_MONEDA.ID_MEDIDA,
                VENTAS_FECHA_MONEDA.MEDIDAN,
                VENTAS_FECHA_MONEDA.CODIGO_BARRA,
                VENTAS_FECHA_MONEDA.codigo,
                ventas_fecha_moneda.sub_grupo_desc
                ORDER BY
                VENTAS_FECHA_MONEDA.DESCRIPCION,
                TOTAL DESC";
        $result = ibase_query($database, $query);
        $ventas = array();
        while ($row = ibase_fetch_assoc($result)) {
            $ventas[] = $row; // Agregar cada fila al arreglo de ventas
        }
        return $ventas; // Devolver el arreglo de ventas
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
    
    public function obtenerventasdetalle($nrofactura,  $timbradonro, $regimen) {
        $database = $this->obtenerConexion(); 
        $query = "SELECT * FROM ventad where nro = $nrofactura and TIMBRADO_NRO = '$timbradonro' AND VTCE = '$regimen'" ;
        $result = ibase_query($database, $query);
        $ventad = array();
        while ($row = ibase_fetch_assoc($result)) {
            $ventad[] = $row; // Agregar cada fila al arreglo de ventas
        }
        return $ventad; // Devolver el arreglo de ventas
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

    public function obtenerIdVendedor($usuario) {
        $database = $this->obtenerConexion(); 
        
        // Asumiendo que tienes una tabla llamada "MOV_USUARIO" con columnas "ID_VENDEDOR" y "ID_USUARIO"
        $query = "SELECT M.ID_VENDEDOR
                  FROM MOV_USUARIO M
                  WHERE M.ID_USUARIO = '$usuario'";
        
        $result = ibase_query($database, $query);
        $row = ibase_fetch_assoc($result);
    
        $idVendedor = isset($row['ID_VENDEDOR']) ? $row['ID_VENDEDOR'] : null;
    
        ibase_free_result($result);
    
        return $idVendedor;
    }

    
    public function calcularInteres($idCliente) {
        $fechaActual = date('Y-m-d');
        $database = $this->obtenerConexion(); 
        
        if (!$database) {
            return "Error de conexión: " . ibase_errmsg();
        }
        
        $query = "select sum(interes) as INTERESES from cliente_calcular_interes_un($idCliente , 20, '$fechaActual', 40, 'N', 1, 1)";
        
        $result = ibase_query($database, $query);
        
        if (!$result) {
            return "Error de consulta: " . ibase_errmsg();
        }
        
        $row = ibase_fetch_assoc($result);
        
        if (!$row || !isset($row['INTERESES'])) {
            return "No se encontraron resultados de interés.";
        }
        
        $interesCalculado = $row['INTERESES'];
        
        ibase_free_result($result);
        
        return $interesCalculado;
    }
    
    public function idcuentacliented() {
        $query = ibase_query("SELECT MAX(ID_CUENTA_CLIENTED) + 1 AS ID_CUENTA_CLIENTED FROM CUENTA_CLIENTED");
        $row = ibase_fetch_assoc($query);
        $ultimoIDInsertado = $row['ID_CUENTA_CLIENTED'];
        return $ultimoIDInsertado;
    }

    public function idrecibo() {
        $query = ibase_query("SELECT MAX(NRO) + 1 AS RECNRO FROM CUENTA_CLIENTED");
        $row = ibase_fetch_assoc($query);
        $nrorecibo = $row['RECNRO'];
        return $nrorecibo;
    }

    public function insertarCobro($idcuentacliented, $empresa, $cliente, $idvendedor, $ftimbrado, $fvtce, 
        $fnro, $comprobante, $fecha, $nrorecibo, $vencimiento, $monto, $cuentagrupo, 
        $usuario, $fechahora, $nrocuota, $cantcuota, $documento) {
        $sql = "INSERT INTO CUENTA_CLIENTED (ID_CUENTA_CLIENTED, 
        ID_EMPRESA, ID_CLIENTE, ID_EMPRESAC, ID_VENDEDOR, TIPO, ID_CONCEPTO_CUENTA, FTIMBRADO_NRO, 
        FVTCE, FNRO, FID_COMPROBANTE, ID_COMPROBANTE, FECHA, NRO, VENCIMIENTO, DESCRIPCION, 
        CREDITO, DEBITO, ID_ESTADO, CUENTA_GRUPO, ID_USUARIO, GRUPO, ID_CUOTA, ID_MONEDA, 
        FECHA_HORA, ASIENTO, ID_CUENTA, TASA, TURNO, ID_CONDICION_PAGO, FINANZAS, LI, 
        TIPCOM, RECUPERADO, FECHA_DEP, ID_CONCEPTO_GRUPO, REGIMEN, ID_CENTRO_COSTO, RVTCE, 
        RMANUAL, SIN_MOV, ID_TIPO_COBRO, NRO_CUOTA, CANT_CUOTA, ID_DOCUMENTO, MOD_FH, SMS, 
        ID_LIQUIDACION_SALARIO, COMPUTADORA, DOC_PENDIENTE, ID_FIJACION_RS) VALUES 
        (?, ?, ?, ?, ?, 1, 64, ?, ?, ?, 15, 16 , ?, ?,'PAGO CUOTA', 0, ?, 1, ?, ?, ? , 1, 1, ?, 'N',
        1, 5150, 0, 1, 'N', 'N', 'PA', 'N', ?, 60, '001-001' , 0, '001-001', 'N', 'N', 1, ?, ?, ?, ?, 'N', 0, 'MOVIL','N',0);";
        $query = ibase_prepare($sql);
        $params = array($idcuentacliented, $empresa, $cliente, $empresa, $idvendedor, $ftimbrado, $fvtce, 
        $fnro, $fecha, $nrorecibo, $vencimiento, $monto, $cuentagrupo, 
        $usuario, $idcuentacliented, $fechahora, $fecha, $nrocuota, $cantcuota, $documento, $fechahora);
        $result = ibase_execute($query, ...$params);}
}
