
<?php
$idempresa = isset($_GET['idempresa']) ? $_GET['idempresa'] : 10;
$idpresupuesto = isset($_GET['idpresupuesto']) ? $_GET['idpresupuesto'] : 0;


$barra = isset($_GET['barra']) ? $_GET['barra'] : null;


require_once '../../models/classPresupuesto.php';

$consulta = new Presupuesto();
$presupuestodetalle = $consulta->obtenerdetallepresupuestos($idempresa, $idpresupuesto, $barra);

?>
<!DOCTYPE html>
<html lang="es">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
 
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <title>BSS-MOV</title>
  <link href="../../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
  <link href="../../assets/css/sb-admin-2.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <style>
        .table-container {
            max-height: 400px;
            overflow-y: auto;
            margin-bottom: 20px;
        }
        .table-container table {
            width: 100%;
        }
        .table-container thead th {
            position: sticky;
            top: 0;
            background-color: #f8f9fc;
            z-index: 1;
        }
        .green-background {
            background-color: #90EE90; /* Un verde claro */
        }
    </style>
    <style>
    .form-group {
        margin-bottom: 0.5rem; /* Reduce el margen inferior entre los inputs */
    }
    .form-control {
        font-size: 0.9rem; /* Cambia el tamaño de fuente para que los inputs sean más pequeños */
        padding: 0.25rem; /* Reduce el padding dentro de los inputs */
    }
    .modal-body {
        padding: 1rem; /* Ajusta el padding de la modal */
    }
</style>
<style>
    /* Aumentar el tamaño del checkbox */
    .checkbox-large {
        transform: scale(1.5); /* Escala el tamaño del checkbox */
        margin-right: 8px; /* Opcional: añade un pequeño margen a la derecha para separar el label */
    }
</style>

</head>

<body class="sidebar-toggled">
  <div id="feedback-bg-info">
    <div id="wrapper">
      <?php include '../nav.php'; ?>
      <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
          <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
            <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
              <i class="fa fa-bars"></i>
            </button>
          </nav>
            <div class="container-fluid">
                 
                  <div class="row">
                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 ml-0 pl-0 d-flex align-items-center">
                        <input type="hidden" id="idempresa" value="<?php echo $idempresa ?>">  
                        <input type="hidden" id="idpresupuesto" value="<?php echo $idpresupuesto ?>"> 
                        <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Código de barras..." aria-label="Search" required autofocus >
                        <div class="form-check ml-2 mb-0">
                            <input type="checkbox" id="redirectCheck" class="form-check-input checkbox-large" <?php echo !isset($_GET['barra']) ? 'checked' : ''; ?>>
                            <label for="redirectCheck" class="form-check-label"></label>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-6 col-lg-8 text-right pr-0">
                        
                    <button class="btn btn-outline-secondary btn-sm" id="btn-refresh">
                        <i class="fas fa-sync" style="font-size: 32px; color: #2196F3;"></i>
                    </button>

                    <!--
                    <button class="btn btn-outline-secondary btn-sm" id="btn-confirmar">
                        <i class="fas fa-check" style="font-size: 32px; color: #4CAF50;"></i>
                    </button>
                    -->

                    </div>
                </div>
            </div>

           
              <div class="table-container">
                <table class="table table-striped table-sm" id="miTablas">
                    <thead>
                      <tr class="small">
                        
                          <th>Codigo</th>
                          <th>Descripción</th>
                          <th>Cant</th>
                          <th>Caja</th>
                          <th>Gest</th>
                       
                          
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach($presupuestodetalle as $fila): ?>
                          <tr class="small">
                              <td><?php echo htmlspecialchars($fila['CODIGO']); ?></td>
                              <td><?php echo htmlspecialchars(utf8_encode($fila['DESCRIPCION'])); ?></td>
                              <td><?php echo htmlspecialchars($fila['CANTIDADG1']); ?></td>
                              <td><?php echo htmlspecialchars($fila['CANT_MIN_VTAG1']); ?></td>
                              <td class="<?php echo ($fila['CANT_MIN_VTAG'] > 0) ? 'green-background' : ''; ?>"><?php echo htmlspecialchars($fila['CANT_MIN_VTAG']); ?></td>
                              <td>
                                <button type="button" class="btn btn-primary btn-sm editBtn"
                                    data-toggle="modal" data-target="#editModal"
                                    data-idpresupuestoe="<?php echo htmlspecialchars($fila['ID_PRESUPUESTO']); ?>"
                                    data-idop="<?php echo htmlspecialchars($fila['ID_TIPO_OP']); ?>"
                                    data-idempresa="<?php echo htmlspecialchars($fila['ID_EMPRESA']); ?>"
                                    data-idproducto="<?php echo htmlspecialchars($fila['ID_PRODUCTO']); ?>"
                                    data-codbarra="<?php echo htmlspecialchars($fila['CODIGO_BARRA']); ?>"
                                    data-orden="<?php echo htmlspecialchars($fila['ORDEN']); ?>"
                                    data-descripcion="<?php echo htmlspecialchars($fila['DESCRIPCION']); ?>"
                                    data-precio1="<?php echo htmlspecialchars($fila['PRECIO']); ?>"
                                    data-cantidad1="<?php echo htmlspecialchars($fila['CANT_MIN_VTAG']); ?>"
                                    data-cantidad="<?php echo htmlspecialchars($fila['CANTIDADG1']); ?>"
                                    data-cantidadg="<?php echo htmlspecialchars($fila['CANT_MIN_VTAG1']); ?>"
                                    data-referenciag="<?php echo htmlspecialchars($fila['REFERENCIAG']); ?>">
                                    <i class="fas fa-pencil-alt"></i>
                                </button>
                              </td>
                          </tr>
                        <?php endforeach; ?>
                    </tbody>
                  </table>
              </div>
           

      </div>
    </div>
  </div>
  <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Editar Presupuesto</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
            <form id="formProducto" name="formProducto">
                    <input type="hidden" class="form-control" id="idpresupuestoe" name="idpresupuestoe" value="10">
                    <input type="hidden" class="form-control" id="idop" name="idop" value="20">
                    <input type="hidden" class="form-control" id="idempresag" name="idempresag" value="30">
                    <input type="hidden" class="form-control" id="producto" name="producto" value="30">
                    <input type="hidden" class="form-control" id="orden" name="orden" value="40">
                    <!-- Otros campos del formulario -->
                    <div style="display: flex; gap: 5px;"> <!-- Reduce el gap -->
                        <div class="form-group" style="flex-basis: 50%;">
                            <label for="idproducto">Id:</label>
                            <input type="text" class="form-control" id="idproducto" name="idproducto" readonly>
                        </div>
                        <div class="form-group" style="flex-basis: 50%;">
                            <label for="codbarra">Cod Barra:</label>
                            <input type="text" class="form-control" id="codbarra" name="codbarra" readonly>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="descripcion">Descripcion:</label>
                        <input type="text" class="form-control" id="descripcion" name="descripcion" readonly>
                    </div>

                    <div style="display: flex; gap: 5px;"> <!-- Reduce el gap -->
                        <div class="form-group" style="flex-basis: 50%;">
                            <label for="precio1">Precio:</label>
                            <input type="text" class="form-control" id="precio1" name="precio1" readonly>
                        </div>
                        <div class="form-group" style="flex-basis: 50%;">
                            <label for="precio1">Cantidad:</label>
                            <input type="text" class="form-control" id="cantidad" name="cantidad" readonly>
                        </div>
                    </div>
                    <div style="display: flex; gap: 5px;"> <!-- Reduce el gap -->
                        <div class="form-group" style="flex-basis: 50%;">
                            <label for="cantidadg">Caja:</label>
                            <input type="text" class="form-control" id="cantidadg" name="cantidadg" readonly>
                        </div>
                        <div class="form-group" style="flex-basis: 50%;">
                            <label for="cantidad1">Existencia:</label>
                            <input type="text" class="form-control" id="cantidad1" name="cantidad1">
                        </div>
                    </div>
                    <div style="display: flex; gap: 5px;"> <!-- Reduce el gap -->
                        <div class="form-group" style="flex-basis: 100%;">
                            <label for="referenciag">Referencia:</label>
                            <input type="text" class="form-control" id="referenciag" name="referenciag">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>

               
            </div>
        </div>
    </div>
</div>



  <script src="../../assets/vendor/jquery/jquery.min.js"></script>
  <script src="../../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <script src="../../assets/vendor/jquery-easing/jquery.easing.min.js"></script>

  <script src="../../assets/js/sb-admin-2.min.js"></script>

  <script src="../../assets/vendor/chart.js/Chart.min.js"></script>

  <script src="../../assets/js/demo/chart-area-demo.js"></script>
  <script src="../../assets/js/demo/chart-pie-demo.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  
  <script>
document.getElementById("searchInput").addEventListener("keyup", function(event) {
    if (event.keyCode === 13) { // Detectar la tecla Enter
        const searchTerm = document.getElementById("searchInput").value.trim(); // Obtener el valor y eliminar espacios
        const idempresa = document.getElementById("idempresa").value;
        const idpresupuesto = document.getElementById("idpresupuesto").value;
        const redirectCheck = document.getElementById("redirectCheck").checked; // Verificar si el checkbox está marcado

        // Validar si el campo de búsqueda está vacío
        if (searchTerm === "") {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'El campo de código de barras no puede estar vacío.',
                confirmButtonText: 'Cerrar'
            });
            return; // Salir de la función si el campo está vacío
        }

        if (!redirectCheck) {
            // Si el checkbox está marcado, enviar los datos mediante AJAX a controllerconsultaproducto.php
            const xhr = new XMLHttpRequest();
            xhr.open("GET", "controllerbuscarproducto.php?idempresa=" + encodeURIComponent(idempresa) + "&idpresupuesto=" + encodeURIComponent(idpresupuesto) + "&barra=" + encodeURIComponent(searchTerm), true);
            
            xhr.onload = function() {
                if (xhr.status === 200) {
                    const response = JSON.parse(xhr.responseText); // Parsear la respuesta JSON

                    if (response.status === 'success') {
                        // Redirigir a la página principal si el producto se encuentra
                        window.location.href = "viewgestionarpresupuesto.php?idempresa=" + encodeURIComponent(idempresa) + "&idpresupuesto=" + encodeURIComponent(idpresupuesto) + "&barra=" + encodeURIComponent(searchTerm);
                    } else if (response.status === 'error') {
                        // Mostrar mensaje de error si no se encuentra el producto
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message,  // Mostrar el mensaje de error
                            confirmButtonText: 'Cerrar'
                        });
                    }
                } else {
                    console.error("Error en la solicitud:", xhr.statusText);
                }
            };
            
            xhr.onerror = function() {
                console.error("Error en la solicitud");
            };

            xhr.send(); // Enviar la solicitud
        } else {
            // Si el checkbox no está marcado, hacer la solicitud AJAX a controllergestpresup.php
            const xhr = new XMLHttpRequest();
            xhr.open("GET", "controllergestpresup.php?barra=" + encodeURIComponent(searchTerm) + "&idempresa=" + encodeURIComponent(idempresa) + "&idpresupuesto=" + encodeURIComponent(idpresupuesto), true);
            
            xhr.onload = function() {
                if (xhr.status === 200) {
                    const response = JSON.parse(xhr.responseText); // Parsear la respuesta JSON

                    // Manejar la respuesta dependiendo del estado
                    if (response.status === 'error') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message,  // Mostrar el mensaje de error
                            confirmButtonText: 'Cerrar'
                        }).then(() => {
                            window.location.reload(); // Recargar la página después de cerrar la alerta
                        });
                    } else if (response.status === 'success') {
                        window.location.reload(); // Recargar la página cuando sea éxito, sin mostrar alerta
                    }

                } else {
                    console.error("Error en la solicitud:", xhr.statusText);
                }
            };
            
            xhr.onerror = function() {
                console.error("Error en la solicitud");
            };

            xhr.send(); // Enviar la solicitud
        }
    }
});
</script>



<script>
        $(document).ready(function() {
            $('.editBtn').on('click', function() {
                var idpresupuestoe = $(this).data('idpresupuestoe');
                var idop = $(this).data('idop');
                var idempresa = $(this).data('idempresa');
                var idproducto = $(this).data('idproducto');
                var codbarra = $(this).data('codbarra');
                var orden = $(this).data('orden');
                var descripcion = $(this).data('descripcion');
                var precio1 = $(this).data('precio1');
                var cantidad1 = $(this).data('cantidad1');
                var cantidadg = $(this).data('cantidadg');
                var cantidad = $(this).data('cantidad');
                var referenciag = $(this).data('referenciag');

                

                $('#idpresupuestoe').val(idpresupuestoe);
                $('#idop').val(idop);
                $('#idempresag').val(idempresa);
                $('#idproducto').val(idproducto);
                $('#codbarra').val(codbarra);
                $('#orden').val(orden);
                $('#descripcion').val(descripcion);
                $('#precio1').val(precio1);
                $('#cantidad1').val(cantidad1);
                $('#cantidadg').val(cantidadg);
                $('#cantidad').val(cantidad);
                $('#referenciag').val(referenciag);

                $('#editModal').on('shown.bs.modal', function () {
                    var cantidadInput = $('#cantidad1');
    cantidadInput.focus(); // Da el foco al campo
    cantidadInput.select(); // Selecciona el contenido del campo
            });
                
            });
        });
    </script>
<script>
    document.getElementById("btn-enviar").addEventListener("click", function() {
        const idempresa = document.getElementById("idempresa").value;
        const idpresupuesto = document.getElementById("idpresupuesto").value;
        
        // Redirigir a otrapagina.php con los parámetros
        window.location.href = `viewgestionarprescabecera.php?idempresa=${idempresa}&idpresupuesto=${idpresupuesto}`;
    });
</script>
<script>
    // Manejar el evento de envío del formulario
    $('#formProducto').on('submit', function(event) {
        event.preventDefault(); // Evitar que el formulario se envíe de manera tradicional
        
        var formData = $(this).serialize(); // Serializar los datos del formulario
        
        $.ajax({
            url: 'controllergestpresupuesto.php',
            type: 'GET',
            data: formData,
            success: function(response) {
                var res = JSON.parse(response); // Suponiendo que el PHP devuelve un JSON
                
                if (res.status === 'error') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: res.message,
                        confirmButtonText: 'Cerrar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $('#editModal').modal('hide');  
                            // Cerrar el modal al aceptar
                        }
                    });
                } else if (res.status === 'success') {
                    $('#editModal').modal('hide'); // Cerrar el modal
                    // Recargar la página directamente al éxito
                    location.reload();
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo completar la solicitud',
                    confirmButtonText: 'Cerrar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#editModal').modal('hide'); // Cerrar el modal al aceptar
                        location.reload(); // Recargar la página en caso de error también
                    }
                });
            }
        });
    });
</script>
<script>
document.getElementById("btn-refresh").addEventListener("click", function() {
    // Obtener los parámetros de la URL
    const urlParams = new URLSearchParams(window.location.search);
    const idempresa = urlParams.get('idempresa');
    const idpresupuesto = urlParams.get('idpresupuesto');

    

    // Redirigir a la nueva página con los parámetros
    if (idempresa && idpresupuesto) {
        window.location.href = "viewgestionarpresupuesto.php?idempresa=" + encodeURIComponent(idempresa) + "&idpresupuesto=" + encodeURIComponent(idpresupuesto);
    } else {
        console.error("Los parámetros idempresa o idpresupuesto no están disponibles en la URL.");
    }
});
</script>

<script>

// Función para obtener los parámetros de la URL
function getUrlParameter(name) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(name);
}

// Al hacer clic en el botón confirmar, enviar los datos por AJAX
document.getElementById('btn-confirmar').addEventListener('click', function(event) {
    event.preventDefault(); // Evitar comportamiento predeterminado del botón

    // Mostrar confirmación antes de continuar con la solicitud AJAX
    Swal.fire({
        title: '¿Estás seguro?',
        text: '¿Deseas confirmar la actualización?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Aceptar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            // Si el usuario confirma, continuar con la operación
            const idpresupuesto = getUrlParameter('idpresupuesto');
            const idempresa = getUrlParameter('idempresa');

            if (idpresupuesto && idempresa) {
                // Crear un objeto FormData para enviar los datos
                const formData = new FormData();
                formData.append('idpresupuesto', idpresupuesto);
                formData.append('idempresa', idempresa);

                // Realizar la solicitud AJAX
                const xhr = new XMLHttpRequest();
                xhr.open('POST', 'controllerupdategestionarpresupuesto.php', true);

                xhr.onload = function() {
                    if (xhr.status === 200) {
                        const response = JSON.parse(xhr.responseText);

                        // Mostrar una alerta de éxito si la solicitud fue exitosa
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Actualización exitosa',
                                text: response.message,
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    // Redirigir a otra página
                                    window.location.href = 'viewgestionarprescabecera.php';
                                }
                            });
                        } else {
                            // Mostrar mensaje de error si la respuesta contiene un error
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.message,
                                confirmButtonText: 'Cerrar'
                            });
                        }
                    } else {
                        // Manejar errores de la solicitud
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Ocurrió un error en la solicitud.',
                            confirmButtonText: 'Cerrar'
                        });
                    }
                };

                xhr.onerror = function() {
                    // Manejar el error si no se puede hacer la solicitud
                    Swal.fire({
                        icon: 'error',
                        title: 'Error de red',
                        text: 'No se pudo completar la solicitud.',
                        confirmButtonText: 'Cerrar'
                    });
                };

                // Enviar los datos
                xhr.send(formData);
            } else {
                // Mostrar un error si no se encontraron los parámetros en la URL
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Faltan los parámetros idpresupuesto o idempresa en la URL.',
                    confirmButtonText: 'Cerrar'
                });
            }
        } else if (result.dismiss === Swal.DismissReason.cancel) {
            // Si el usuario cancela, recargar la página sin mostrar ningún mensaje
            window.location.reload();
        }
    });
});

</script>
