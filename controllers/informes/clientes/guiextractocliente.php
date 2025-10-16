<!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Detalle de Venta</h5>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body">
                <input type="text" name="idcliente" id="modalidcliente">
               
                <div class="form-group row">
                            <label for="filterDate" class="col-sm-2 col-form-label">Fecha: </label>
                            <div class="col-sm-5">
                                <input type="date" class="form-control" id="fechain" name="fechain" style="width: 130px; font-size: 14px;" value="<?= $fechain ?>">
                            </div>
                            <div class="col-sm-5">
                                <input type="date" class="form-control" id="fechafin" name="fechafin" style="width: 130px; font-size: 14px;" value="<?= $fechafin ?>">
                            </div>
                        </div>
                <div id="detalleVentas">
                    <!-- Aquí se mostrará el detalle de ventas -->
                </div>
            </div>
            <div class="modal-footer">
                <input data-dismiss="modal" type="button" id="cancelarProducto" class="btn btn-primary" value="Cerrar">
            </div>
        </div>
    </div>
</div>

<!-- JavaScript para llenar los campos del formulario antes de mostrar el modal -->
<script>
    $('#myModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); // Botón que activó el modal
        var idcliente = button.data('idcliente'); // Extrae el valor de data-ftimbrado
      
        var modal = $(this);
        modal.find('#modalidcliente').val(idcliente); // Asigna el valor al input del modal
    

        // Enviar solicitud AJAX al backend para obtener el detalle de ventas
        $.ajax({
            url: '../../controllers/informes/ventas/controldetalleventa.php',
            type: 'POST',
            data: { nrofactura: nrofactura, timbradonro: timbradonro, regimen: regimen },
            success: function(response) {
                // Mostrar el detalle de ventas en el modal
                modal.find('#detalleVentas').html(response);
            }
        });
    });
</script>
