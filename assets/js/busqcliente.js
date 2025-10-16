// Evento al hacer clic en el campo de código de barras
$('#codigo_barras').on('click', function() {
    $('#modalbusquedaproducto').modal('show');
});

// Darle el foco al campo de búsqueda en el modal
$('#modalbusquedaproducto').on('shown.bs.modal', function() {
    $('#txtBusqueda').focus();
});

// Evento al hacer clic en el botón de búsqueda
// Evento al hacer clic en el botón de búsqueda en el modal
$('#modalbusquedaproducto').on('click', '#btnBuscarClienteModal', function() {
    var busqueda = $('#txtBusqueda').val();
    var alias = $('#alias').val();
    var usuario = $('#usuario').val();

    // Realizar solicitud AJAX para buscar el cliente
    $.post('../Ventass/controlbuscarcliente.php', { busqueda: busqueda, alias: alias, usuario: usuario }, function(response) {
        // Mostrar los resultados en el modal
        $('#resultadoBusqueda').html(response);
    });
});


// Capturar el evento de teclado en el campo de búsqueda
$('#txtBusqueda').on('keyup', function(event) {
    // Verificar si se presionó la tecla "Enter"
    if (event.keyCode === 13) {
        // Ejecutar la función de búsqueda al presionar "Enter"
        buscar();
    }
});

// Función de búsqueda
function buscar() {
    var busqueda = $('#txtBusqueda').val();
    var alias = $('#alias').val();

    // Realizar solicitud AJAX para buscar el producto
    $.post('../Ventass/controlbuscarcliente.php', { busqueda: busqueda, alias: alias }, function(response) {
        // Mostrar los resultados en el modal
        $('#resultadoBusqueda').html(response);
    });
}
function showConfirmationDialog(message, callback) {
    Swal.fire({
      title: 'Confirmación',
      text: message,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Sí',
      cancelButtonText: 'No'
    }).then((result) => {
      callback(result.isConfirmed);
    });
  }
