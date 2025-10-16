

 <!-- Modal -->
 <div class="modal fade" id="modalventascabecera" tabindex="-1" aria-labelledby="modalventascabeceraLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalventascabeceraLabel">Aplicar Filtros</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Contenido del modal, como campos de filtro -->
                    <form method="GET" action="../../../views/ventas/viewventaproductos.php">
                    <div class="form-group row">
                            <label for="filterDate" class="col-sm-2 col-form-label">Fecha: </label>
                            <div class="col-sm-5">
                                <input type="date" class="form-control" id="fechain" name="fechain" style="width: 130px; font-size: 14px;" value="<?= $fechain ?>">
                            </div>
                            <div class="col-sm-5">
                                <input type="date" class="form-control" id="fechafin" name="fechafin" style="width: 130px; font-size: 14px;" value="<?= $fechafin ?>">
                            </div>
                        </div>
                                            <!-- En el HTML de tu modal -->
                        <div class="form-group row">
                            <label for="filterComboboxDeposito" class="col-sm-3 col-form-label">Depósito: </label>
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
                            <label for="filterComboboxDeposito" class="col-sm-3 col-form-label">Moneda: </label>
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
                <label for="filterComboboxOrden" class="col-sm-3 col-form-label">Orden: </label>
                <div class="col-sm-9">
                    <select class="form-control" id="filterComboboxOrden" name="filterComboboxOrden">
                        <option value="%">Todos</option>
                        <option value="opcion1">Opción 1</option>
                        <option value="opcion2">Opción 2</option>
                        <option value="opcion3">Opción 3</option>
                    </select>
                </div>
            </div>
            <div class="form-group row">
                <div class="col-sm-12 text-center">
                    <button type="submit" class="btn btn-primary">Aplicar Filtros</button>
                </div>
            </div>
        </form>
                </div>
               
            </div>
        </div>
    </div>
    