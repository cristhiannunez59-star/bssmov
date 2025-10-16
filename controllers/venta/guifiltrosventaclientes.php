

 <!-- Modal -->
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
                    <form method="GET" action="../../../views/ventas/viewventaclientes.php">
                  
                        <div class="form-group row">
                            <label for="filterComboboxDeposito" class="col-sm-3 col-form-label">Vendedor: </label>
                            <div class="col-sm-9">
                                <select class="form-control" id="deposito" name="filterComboboxDeposito">
                                    <option value="%">Todos</option>
                                    <?php
                                    if ($depositos) {
                                        foreach ($depositos as $dep) {
                                            $selected = ($dep['ID_BODEGA'] == $_GET['filterComboboxDeposito']) ? 'selected' : '';
                                            echo "<option value=\"{$dep['ID_BODEGA']}\" $selected>{$dep['NOMBRE']}</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div> 
                        <div class="form-group row">
                            <label for="filterComboboxDeposito" class="col-sm-3 col-form-label">Cliente: </label>
                            <div class="col-sm-9">
                                <select class="form-control" id="deposito" name="filterComboboxDeposito">
                                    <option value="%">Todos</option>
                                    <?php
                                    if ($depositos) {
                                        foreach ($depositos as $dep) {
                                            $selected = ($dep['ID_BODEGA'] == $_GET['filterComboboxDeposito']) ? 'selected' : '';
                                            echo "<option value=\"{$dep['ID_BODEGA']}\" $selected>{$dep['NOMBRE']}</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="filterComboboxDeposito" class="col-sm-3 col-form-label">Condicion: </label>
                            <div class="col-sm-9">
                                <select class="form-control" id="moneda" name="filterComboboxMoneda">
                                    <option value="%">Todos</option>
                                    <?php
                                
                                    if ($monedas) {
                                        foreach ($monedas as $moneda) {
                                            $selected = ($moneda['ID_MONEDA'] == $_GET['filterComboboxMoneda']) ? 'selected' : '';
                                            echo "<option value=\"{$moneda['ID_MONEDA']}\"$selected>{$moneda['DESCRIPCION']}</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <input type="hidden" class="form-control" id="id" name="id" value="<?php echo $empresa ?>">                

           
          
            <div class="form-group row">
                <div class="col-sm-12 text-center">
                    <button type="submit" class="btn btn-primary">Aceptar</button>
                </div>
            </div>
        </form>
                </div>
               
            </div>
        </div>
    </div>
    