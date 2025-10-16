<div class="modal fade" id="modalbusquedaproducto" tabindex="-1" role="dialog" aria-labelledby="modalProductosLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalProductosLabel">Lista de productos</h5>
            </div>
            <div class="modal-body" id="modalProductosBody">
                <input type="hidden" id="nrotimbrado" value="<?php echo $nrotimbrado; ?>">
                <input type="hidden" id="nrofactura" value="<?php echo $nrofactura; ?>">
                <input type="hidden" id="regimen" value="<?php echo $regimen; ?>">
                <input type="hidden" id="idempresa" value="<?php echo $idempresa; ?>">
                <input type="hidden" id="idcomprobante" value="<?php echo $idcomprobante; ?>">
                <input type="text" id="txtBusqueda" placeholder="Buscar producto" accept-charset="UTF-8">
                <!-- Botón de búsqueda -->
                <button id="btnBuscar" class="btn btn-primary">Buscar</button>
                <!-- Aquí se cargarán los resultados de la consulta -->
                <div id="resultadoBusqueda"></div>
            </div>
            <div id="seleccionado"></div>
        </div>
    </div>
</div>
<script>
$(document).ready(function() {
    $('#modalbusquedaproducto').on('click', '#btnBuscar', function() {
        var nrotimbrado = $('#nrotimbrado').val();
        var nrofactura = $('#nrofactura').val();
        var regimen = $('#regimen').val();
        var idcomprobante = $('#idcomprobante').val();
        var busqueda = $('#txtBusqueda').val();

        $.post('../../controllers/venta/control.buscarproducto.php', 
            { busqueda: busqueda, nrotimbrado: nrotimbrado, nrofactura: nrofactura, regimen: regimen, 
                idcomprobante : idcomprobante}, function(response) {
            // Mostrar los resultados en el modal
            $('#resultadoBusqueda').html(response);
        });
    });

    // Evento al hacer clic en el campo de código de barras
    $('#txtBusqueda').on('click', function() {
        $('#modalbusquedaproducto').modal('show');
    });

    // Darle el foco al campo de búsqueda en el modal
    $('#modalbusquedaproducto').on('shown.bs.modal', function() {
        $('#txtBusqueda').focus();
    });

    // Manejar el clic en los botones de selección de producto
  // Manejar el clic en los botones de selección de producto
$('#modalbusquedaproducto').on('click', '.add-button', function(event) {
    event.preventDefault();
    var idproducto = $(this).data('idproducto');
    var descripcion = $(this).data('descripcion');
    var precio = $(this).data('precio');
    var pcosto = $(this).data('pcosto');
    var iva = $(this).data('iva');
    var idmedida = $(this).data('idmedida');
    var idprecio = $(this).data('idprecio');

    // Actualizar los campos del formulario principal
    $('#codigo').val(idproducto);
    $('#descripcion').val(descripcion);
    $('#precio').val(precio);
    $('#pcosto').val(pcosto);
    $('#iva').val(iva);
    $('#idmedida').val(idmedida);
    $('#idprecio').val(idprecio);
    
    $('#modalbusquedaproducto').modal('hide');
    
    setTimeout(function() {
        $('#cantidad').focus();
    }, 1000);
});

});

</script>
