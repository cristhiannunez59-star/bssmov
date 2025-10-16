<?php
require_once('classConexionA.php');

class Imagen extends ConexionA
{


    public function insertarimagen_simple($codigoProducto, $imagenData, $idEmpresaGrupo = 1, $idTiendaOnline = null)
    {
        $fechahora = date('Y-m-d H:i:s');
        $sqlOrden = "SELECT COALESCE(MAX(ORDEN), 0) + 1 AS NEXT_ORDEN
                     FROM PRODUCTO_ARCHIVO
                     WHERE ID_PRODUCTO = ? AND ID_EMPRESA_GRUPO = ?";

        $stOrden = ibase_prepare($sqlOrden);
        if (!$stOrden) {
            error_log("Error preparar SELECT ORDEN: " . ibase_errmsg());
            return false;
        }

        $rsOrden = ibase_execute($stOrden, $codigoProducto, $idEmpresaGrupo);
        if (!$rsOrden) {
            error_log("Error ejecutar SELECT ORDEN: " . ibase_errmsg());
            return false;
        }

        $row = ibase_fetch_row($rsOrden);
        $orden = 1;
        if ($row && isset($row[0])) {
            $orden = (int)$row[0];
        }

        $sqlIns = "INSERT INTO PRODUCTO_ARCHIVO
                   (ID_PRODUCTO, ID_EMPRESA_GRUPO, ORDEN, IMAGEN, NOMBRE, REFERENCIA, MEMO, MOD_FH, ID_TIENDA_ONLINE)
                   VALUES (?, ?, ?, ?, NULL, NULL, NULL, ?, ?)";
        $stIns = ibase_prepare($sqlIns);
        if (!$stIns) {
            error_log("Error preparar INSERT: " . ibase_errmsg());
            return false;
        }

        $ok = ibase_execute($stIns, $codigoProducto, $idEmpresaGrupo, $orden, $imagenData, $fechahora, $idTiendaOnline);
        if (!$ok) {
            error_log("Error ejecutar INSERT: " . ibase_errmsg());
            return false;
        }

        return true;
    }
}
