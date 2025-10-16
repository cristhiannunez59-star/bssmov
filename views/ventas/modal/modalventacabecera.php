<div class="modal fade" id="modalventascabecera" tabindex="-1" aria-labelledby="modalventascabeceraLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalventascabeceraLabel">Nueva Venta</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Contenido del modal, como campos de filtro -->
                <form method="GET" action="../../../controllers/venta/control.insertventas.php">
                    <div style="display: flex; gap: 10px;">
							<div class="form-group" style="flex-basis: 40%;">
                                <label for="timbrado">Timbrado:</label>
                                <select class="form-control" name="nrotimbrado" id="nrotimbrado" readonly>
                                    <?php foreach ($timbrados as $timbradoactivo): ?>
                                        <option value="<?php echo $timbradoactivo['TIMBRADO_NRO']; ?>" data-regimen="<?php echo $timbradoactivo['VTCE']; ?>">
                                            <?php echo $timbradoactivo['TIMBRADO_NRO']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
							</div>
							<div class="form-group" style="flex-basis: 30%;">
								<label for="regimen">Regimen :</label>
                                <?php $nrofactura = $consulta->numeroventa($timbrados[0]['TIMBRADO_NRO'], $timbrados[0]['REGIMEN'] );?>
                                <input type="text" class="form-control" id="regimen" name="regimen"  readonly value="<?php echo $timbrados[0]['REGIMEN']; ?> ">
							</div>
                            <div class="form-group" style="flex-basis: 30%;">
								<label for="regimen">Numero :</label>
                                <input type="text" class="form-control" id="numfactura" name="nrofactura" readonly value="<?php echo $nrofactura ?>">
							</div>
					</div>            
                    <div class="form-group">
                        <label for="vendedor">Vendedor:</label>
                        <select class="form-control" name="idvendedor" id="idvendedor">
                            <?php foreach ($vendedores as $vendedor): ?>
                                <option value="<?php echo isset($vendedor['ID_VENDEROR']) ? $vendedor['ID_VENDEROR'] : ''; ?>">
                                    <?php echo isset($vendedor['RAZONSOCIAL']) ? $vendedor['RAZONSOCIAL'] : 'Sin nombre'; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        
                    </div> 
                    
                   
    
                    <div class="form-group">
                        <label for="cliente">Cliente:</label>
                        <select class="form-control" name="idcliente" id="idcliente">
                            <?php foreach ($clientes as $cliente): ?>
                                <option value="<?php echo isset($cliente['ID_CLIENTE']) ? $cliente['ID_CLIENTE'] : ''; ?>"
                                    <?php echo ($cliente['ID_CLIENTE'] == 1) ? 'selected' : ''; ?>>
                                    <?php echo isset($cliente['RAZONSOCIAL']) ? $cliente['RAZONSOCIAL'] : 'Sin nombre'; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="condicion">Condición:</label>
                        <select class="form-control" name="idcondicion" id="idcondicion">
                            <?php foreach ($formapagos as $formapago): ?>
                                <option value="<?php echo isset($formapago['ID_FORMA_PAGO']) ? $formapago['ID_FORMA_PAGO'] : ''; ?>">
                                    <?php echo isset($formapago['REFERENCIA']) ? $formapago['REFERENCIA'] : 'Sin referencia'; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                        
                    <input type="hidden" class="form-control" id="idempresa" name="idempresa" value="<?php echo $idempresa ?>">
                    <input type="hidden" class="form-control" id="idusuario" name="idusuario"  readonly value="<?php echo $idusuario ?> ">
                    <div class="form-group text-center">
                        <button type="submit" class="btn btn-primary">Aceptar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<style>
    .modal-content {
        border-radius: 10px;
    }
    .modal-header {
        background-color: #007bff;
        color: white;
    }
    .modal-title {
        font-weight: bold;
    }
    .close {
        color: white;
    }
    .form-group label {
        font-weight: bold;
    }
    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
    }
    .btn-primary:hover {
        background-color: #0056b3;
        border-color: #004085;
    }
</style>
