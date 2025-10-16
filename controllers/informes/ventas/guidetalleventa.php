<!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Detalle de Venta</h5>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="nrofactura" id="modalNroFactura">
                <input type="hidden" name="timbradonro" id="modalNroTimbrado">
                <input type="hidden" name="regimen" id="modalRegimen">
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
        var nrofactura = button.data('nrofactura'); // Extrae el valor de data-ftimbrado
        var timbradonro = button.data('timbradonro'); // Extrae el valor de data-ftimbrado
        var regimen = button.data('regimen');
        var modal = $(this);
        modal.find('#modalNroFactura').val(nrofactura); // Asigna el valor al input del modal
        modal.find('#modalNroTimbrado').val(timbradonro); // Asigna el valor al input del modal
        modal.find('#modalRegimen').val(regimen);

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
