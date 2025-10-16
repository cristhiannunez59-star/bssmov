
<?php
$idempresa = isset($_GET['idempresa']) ? $_GET['idempresa'] : 10;
$idpresupuesto = isset($_GET['idpresupuesto']) ? $_GET['idpresupuesto'] : 0;
require_once '../../models/classPresupuesto.php';

$consulta = new Presupuesto();
$presupuestodetalle = $consulta->obtenerdetallepresupuesto($idempresa, $idpresupuesto);
?>
<!DOCTYPE html>
<html lang="es">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
 
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <title>SB Admin 2 - Dashboard</title>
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
                      <div class="col-12 col-sm-6 col-md-6 col-lg-4 ml-0 pl-0">
                        <div class="input-group mb-3">
                      
                          <input type="hidden" id="idempresa" value="<?php echo $idempresa?>">  
                          <input type="hidden" id="idpresupuesto" value="<?php echo $idpresupuesto?>"> 
                          <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Codigo de barras..." aria-label="Search" autofocus>
                        </div>
                      </div>
                      <div class="col-12 col-sm-6 col-md-6 col-lg-8 text-right pr-0">
                          <button class="btn btn-outline-secondary btn-sm" id="btn-enviar">
                              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                                  <path fill="none" d="M0 0h24v24H0z"/>
                                  <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 15.17z" fill="#4CAF50" stroke="#4CAF50" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                              </svg>
                          </button>
                      </div>
                  </div>
            </div>

           
              <div class="table-container">
                <table class="table table-striped table-sm" id="miTablas">
                    <thead>
                      <tr class="small">
                        
                          <th>id</th>
                          <th>Descripción</th>
                          <th>Cant</th>
                          <th>Gest</th>
                          <th>Accion</th>
                          
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach($presupuestodetalle as $fila): ?>
                          <tr class="small">
                              <td><?php echo htmlspecialchars($fila['ID_PRODUCTO']); ?></td>
                              <td><?php echo htmlspecialchars($fila['DESCRIPCION']); ?></td>
                              <td><?php echo htmlspecialchars($fila['CANTIDADG']); ?></td>
                              <td class="green-background"><?php echo htmlspecialchars($fila['CANTIDAD1']); ?></td>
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
                                    data-precio1="<?php echo htmlspecialchars($fila['PRECIO1']); ?>"
                                    data-cantidad1="<?php echo htmlspecialchars($fila['CANTIDAD1']); ?>"
                                    data-cantidadg="<?php echo htmlspecialchars($fila['CANTIDADG']); ?>"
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
                <h5 class="modal-title" id="editModalLabel">Editar Producto</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
              <form id="formProducto" name="formProducto" action="controllergestpresupuesto.php" method="GET">
                <input type="hidden" class="form-control" id="idpresupuestoe" name="idpresupuestoe" value="10">
                <input type="hidden" class="form-control" id="idop" name="idop" value="20">
                <input type="hidden" class="form-control" id="idempresag" name="idempresag" value="30">
                <input type="hidden" class="form-control" id="orden" name="orden" value="40">

                <div style="display: flex; gap: 10px;">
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

                <div style="display: flex; gap: 10px;">
                    <div class="form-group" style="flex-basis: 50%;">
                        <label for="precio1">Precio:</label>
                        <input type="text" class="form-control" id="precio1" name="precio1" readonly>
                    </div>
                </div>
                <div style="display: flex; gap: 10px;">
                    <div class="form-group" style="flex-basis: 50%;">
                        <label for="cantidadg">Cantidad:</label>
                        <input type="text" class="form-control" id="cantidadg" name="cantidadg" readonly>
                    </div>
                    <div class="form-group" style="flex-basis: 50%;">
                        <label for="cantidad1">Existencia:</label>
                        <input type="text" class="form-control" id="cantidad1" name="cantidad1">
                    </div>
                </div>
                <div style="display: flex; gap: 10px;">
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
        if (event.keyCode === 13) {
            const searchTerm = document.getElementById("searchInput").value;
            const idempresa = document.getElementById("idempresa").value;
            const idpresupuesto = document.getElementById("idpresupuesto").value;

            // Crear una nueva solicitud AJAX
            const xhr = new XMLHttpRequest();
            xhr.open("GET", "controllergestpresup.php?barra=" + searchTerm + "&idempresa=" + idempresa + "&idpresupuesto=" + idpresupuesto, true);
            xhr.onload = function() {
                // Manejar la respuesta de controllergestpresup.php (opcional)
                if (xhr.status === 200) {
                    console.log(xhr.responseText);
                    // Recargar la página después de la ejecución exitosa
                    window.location.reload();
                } else {
                    console.error("Error al realizar la solicitud:", xhr.statusText);
                }
            };
            xhr.send();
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
                $('#referenciag').val(referenciag);

                $('#editModal').on('shown.bs.modal', function () {
                $('#cantidad1').focus();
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