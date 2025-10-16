// Evento al hacer clic en el campo de código de barras
$('#codigo_barras').on('click', function() {
    $('#modalProductos').modal('show');
});

// Darle el foco al campo de búsqueda en el modal
$('#modalProductos').on('shown.bs.modal', function() {
    $('#txtBusqueda').focus();
});

// Evento al hacer clic en el botón de búsqueda
$('#modalProductos').on('click', '#btnBuscar', function() {
    var busqueda = $('#txtBusqueda').val();
    var id_tpv_carnet = document.getElementById("id_tpv_carnet").value;
    var id_mesa = document.getElementById("id_mesa").value;
    var alias = document.getElementById("alias").value;
    
    // Realizar solicitud AJAX para buscar el producto
    $.post('../producto/buscarProducto.php', { busqueda: busqueda, id_tpv_carnet: id_tpv_carnet, id_mesa: id_mesa, alias: alias }, function(response) {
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
    var id_tpv_carnet = $('#id_tpv_carnet').val();
    var id_mesa = $('#id_mesa').val();
    var alias = $('#alias').val();

    // Realizar solicitud AJAX para buscar el producto
    $.post('../producto/buscarProducto.php', { busqueda: busqueda, id_tpv_carnet: id_tpv_carnet, id_mesa: id_mesa, alias: alias }, function(response) {
        // Mostrar los resultados en el modal
        $('#resultadoBusqueda').html(response);
    });
}

function incrementar(id) {
    var campoCantidad = document.getElementById('cantidad_' + id);
    var valor = parseInt(campoCantidad.value);
    campoCantidad.value = valor + 1;

    var campoEnviar = document.getElementById('cantidad_enviar_' + id);
    campoEnviar.value = campoCantidad.value;
}

function decrementar(id) {
    var campoCantidad = document.getElementById('cantidad_' + id);
    var valor = parseInt(campoCantidad.value);
    if (valor > 1) {
        campoCantidad.value = valor - 1;

        var campoEnviar = document.getElementById('cantidad_enviar_' + id);
        campoEnviar.value = campoCantidad.value;
    }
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
