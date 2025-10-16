<?php
session_start();
$idempresa = $_GET['idempresa'];
$idusuario = $_GET['idusuario'];
$producto = isset($_GET['producto']) ? $_GET['producto'] : -1;
require_once '../../models/classVentas.php';
$consulta = new Ventas();
$presupuestod = $consulta->buscarProductos($producto,$idempresa);
$bodegas = $consulta->obtenerBodegas($idempresa);

$datosEmpresa = $consulta->obtenerNombreEmpresa($idempresa);
if ($datosEmpresa) {
    $razonsocial = $datosEmpresa['razonsocial'];
    $tipoempresa = $datosEmpresa['tipoempresa'];
} else {
    $razonsocial = 'No disponible';
    $tipoempresa = 'No disponible';
}

if (!empty($presupuestod) && isset($presupuestod[0])) {
    $resultado = $presupuestod[0];
} else {
    $resultado = null; 
}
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
        .footer-image {
            margin-top: auto;
            text-align: center;
        }
        .footer-image img {
            max-width: 150%;
            height: auto;
        }
  </style>
</head>

<body class="sidebar-toggled">
  <div id="feedback-bg-info">
    <div id="wrapper">
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion toggled" id="accordionSidebar">
            <hr class="sidebar-divider my-0">
            <li class="nav-item active">
                <a class="nav-link" href="../dashboard.php?idempresa=<?php echo $idempresa; ?>&idusuario=<?php echo $idusuario; ?>">
                    <i class="fas fa-home"></i>
                    <span>Inicio</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="../empresa/empresa.php?idusuario=<?php echo $idusuario; ?>">
                    <i class="fas fa-city"></i>
                    <span>Cambiar Empresa</span>
                </a>
            </li>

            <hr class="sidebar-divider">
            <li class="nav-item">
                <a class="nav-link" href="#" onclick="confirmarCerrarSesion()">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Cerrar Sesión</span>
                </a>
            </li>

            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
        </ul>
      <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
          <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
            <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                    <i class="fa fa-bars"></i>
            </button>
            <div class="text-center w-100" style="line-height: 0.4;">
                <span class="navbar-text text-uppercase font-weight-bold text-dark" style="font-size: 13px; display: block;">
                    <?php echo htmlspecialchars($razonsocial); ?>
                </span>
            </div>
          </nav>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 col-sm-8 col-md-8 col-lg-6 ml-0 pl-0 d-flex">
                        <input type="text" id="productobusq" class="form-control form-control-sm" placeholder="Producto Nro..." aria-label="Search" autofocus>
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#segundoModal">
                                <i class="fas fa-search"></i>
                            </button>
                            
                    </div>

                    <button class="btn btn-outline-danger btn-sm" id="btn-cancelar" style="background-color: white; border: 2px solid #dc3545;">
                            <i class="fas fa-times" style="color: #dc3545; font-size: 28px;"></i>
                        </button>
                    <form id="formProducto" name="formProducto" style="font-size: 0.9em;">
                        
                        <div class="d-flex justify-content-end">

                        
                        <button class="btn btn-outline-success btn-sm" id="btn-enviar" style="background-color: white; border: 2px solid #28a745;">
                            <i class="fas fa-check" style="color: #28a745; font-size: 28px;"></i>
                        </button>
                        </div>
                        </div>
                        </div>
                        <div class="modal-body" style="padding: 10px;">
                      
                        <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                            <div class="form-group" style="flex-basis: 100%; margin-bottom: 5px;">
                                <label for="bodega" style="margin-bottom: 2px;">Depósito:</label>
                                <select class="form-control form-control-sm" id="bodega" name="bodega">
                                    <option value="">Selecciona una bodega</option>
                                    <?php
                                    // Asumimos que $bodegas ya contiene los datos obtenidos de obtenerBodegas()
                                    foreach ($bodegas as $bodega) {
                                        // Verificar si es el ID_BODEGA 1 para seleccionarlo por defecto
                                        $selected = ($bodega['id_bodega'] == 101) ? 'selected' : '';
                                        echo '<option value="' . $bodega['id_bodega'] . '" ' . $selected . '>' . $bodega['nombre_bodega'] . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                       
                        <input type="hidden" class="form-control form-control-sm" id="idempresa" name="idempresa" value="<?php echo $idempresa  ?>">
                        <input type="hidden" class="form-control form-control-sm" id="idusuario" name="idusuario" value="<?php echo $idusuario  ?>">
                        <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                            <div class="form-group" style="flex-basis: 30%; margin-bottom: 5px;">
                                <label for="idproducto" style="margin-bottom: 2px;">ID:</label>
                                <input type="text" class="form-control form-control-sm" id="idproducto" name="idproducto" readonly value="<?php echo $resultado ? $resultado['ID_PRODUCTO'] : ''; ?>">
                            </div>
                            <div class="form-group" style="flex-basis: 60%; margin-bottom: 5px;">
                                <label for="barra" style="margin-bottom: 2px;">COD BARRA</label>
                                <input type="text" class="form-control form-control-sm" id="barra" name="barra" readonly value="<?php echo $resultado ? $resultado['BARRA'] : ''; ?>">
                            </div>
                          
                        </div>
                        <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                            <div class="form-group" style="flex-basis: 100%; margin-bottom: 5px;">
                            <label for="barra" style="margin-bottom: 2px;">PRODUCTO</label>
                                <input type="text" class="form-control form-control-sm" id="descripcion" name="descripcion" readonly value="<?php echo $resultado ? $resultado['DESCRIPCION'] : ''; ?>">
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 40px; margin-bottom: 10px;">
                            <div class="form-group" style="flex-basis: 60%; margin-bottom: 0;">
                                <label for="medida" style="margin-bottom: 2px; display: block;">Und Med:</label>
                                <input type="text" class="form-control form-control-sm" id="medida" name="medida" readonly 
                                    value="<?php echo $resultado ? $resultado['ID_MEDIDA'] : ''; ?>">
                            </div>
                            <div class="form-group" style="flex-basis: 50%; margin-bottom: 0; display: flex; align-items: center;">
                                <label for="stock" style="margin: 0;">Recolectar?</label>
                                <input type="checkbox" class="form-check-input" id="checkboxAumentar" name="stock" 
                                    style="width: 20px; height: 20px; margin-left: 90px;">
                            </div>
                        </div>
                        <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                        
                            <div class="form-group" style="flex-basis: 30%; margin-bottom: 5px;">
                                <label for="stock" style="margin-bottom: 2px;">Stock:</label>
                                <input type="text" class="form-control form-control-sm" id="stock" name="stock"  value="<?php echo $resultado ? $resultado['SALDO_CONSOLIDADO'] : ''; ?> "readonly>
                            </div>
                           
                            <div style="border: 2px solid #4caf50; padding: 10px; border-radius: 5px;">
                                <div class="form-group" style="flex-basis: 35%; margin-bottom: 5px;">
                                    <label for="stock" style="margin-bottom: 2px;">Encontrado:</label>
                                    <input type="number" 
                                        class="form-control form-control-sm" 
                                        id="cantidad" 
                                        name="cantidad" 
                                        value="" 
                                        placeholder="0" 
                                        step="any"
                                        style="background-color: #5cf266; height: 35px; font-size: 16px;">
                                </div>
                            </div>
                           
                        </div>
                        <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                            <div class="form-group" style="flex-basis: 100%; margin-bottom: 5px;">
                                <label for="observacion" style="margin-bottom: 2px;">Observacion: </label>
                                <input type="text" class="form-control form-control-sm" id="observacion" name="observacion"  value="">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            </div>
        </div>
  <div class="modal fade" id="segundoModal" tabindex="-1" role="dialog" aria-labelledby="segundoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="segundoModalLabel">Buscar Producto</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group d-flex align-items-center">
                    <input type="text" id="txtBusqueda" class="form-control form-control-sm mr-2" placeholder="Buscar producto" style="width: 70%;">
                    <button id="btnBuscar" class="btn btn-primary btn-sm">Buscar</button>
                </div>
                <div id="resultadoBusqueda" class="table-responsive mt-3">
                    <!-- Tabla se llenará aquí con PHP -->
                </div>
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
    document.getElementById('btn-cancelar').addEventListener('click', function() {
        // Obtener los parámetros de la URL
        const urlParams = new URLSearchParams(window.location.search);
        const idempresa = urlParams.get('idempresa');
        const idusuario = urlParams.get('idusuario');
        
        // Usar SweetAlert para preguntar al usuario
        Swal.fire({
            title: '¿Cancelar?',
          
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Si',
            cancelButtonText: 'No',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Redirigir a dashboard.php con los parámetros idempresa e idusuario
                window.location.href = `../dashboard.php?idempresa=${idempresa}&idusuario=${idusuario}`;
            }
        });
    });
</script>
  <script>
    const idempresa = "<?php echo $_GET['idempresa']; ?>";
    const idusuario = "<?php echo $_GET['idusuario']; ?>";
</script>

  <script>
    document.getElementById("productobusq").addEventListener("keyup", function(event) {
    if (event.keyCode === 13) {
        const producto = document.getElementById("productobusq").value.trim();
        const checkbox = document.getElementById("checkboxAumentar");
        const cantidadInput = document.getElementById("cantidad");

        const idproducto = document.getElementById("idproducto") ? document.getElementById("idproducto").value.trim() : "";
        const barra = document.getElementById("barra") ? document.getElementById("barra").value.trim() : "";
        const codigo = document.getElementById("codigo") ? document.getElementById("codigo").value.trim() : "";

        if (checkbox.checked) {
            if (producto === idproducto || producto === barra || producto === codigo) {
                const cantidadActual = parseFloat(cantidadInput.value) || 0;
                cantidadInput.value = (cantidadActual + 1).toFixed(0);
                document.getElementById("productobusq").value = "";
                document.getElementById("productobusq").focus();
            } else {
                Swal.fire({
                    icon: 'warning',
                    title: 'No es el producto Seleccionado',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'Entendido'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById("productobusq").value = "";
                        document.getElementById("productobusq").focus();
                    }
                });
            }
        } else {
            if (producto !== "") {
                window.location.href = `viewajustestock.php?producto=${encodeURIComponent(producto)}&idempresa=${idempresa}&idusuario=${idusuario}`;
            } else {
                Swal.fire({
                    icon: 'warning',
                    title: 'Campo vacío',
                    text: 'Por favor, ingrese un producto antes de buscar.',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'Entendido'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById("productobusq").focus();
                    }
                });
            }
        }
        event.preventDefault();
    }
});

  </script>

<script>
  $(document).ready(function() {
    $('#formProducto').submit(function(e) {
      e.preventDefault();

      $.ajax({
        url: 'controllerinsertarinventario.php',
        type: 'POST',
        data: $(this).serialize(),
        success: function(response) {
          const data = JSON.parse(response);
          if (data.success) {
            Swal.fire({
              icon: 'success',
              title: '¡Éxito!',
              text: 'El inventario se ha actualizado correctamente.'
            }).then((result) => {
              if (result.isConfirmed) {
                // Redireccionar a la página deseada
                window.location.href = `viewajustestock.php?idempresa=${idempresa}&idusuario=${idusuario}`;

              }
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Oops...',
              text: 'Algo salió mal. Por favor, inténtalo de nuevo.'
            });
          }
        }
      });
    });
  });
</script>

<script>
$(document).ready(function() {
    // Foco en el campo de búsqueda cuando se abre el modal
    $('#segundoModal').on('shown.bs.modal', function() {
        $('#txtBusqueda').focus();
    });

    // Acción de búsqueda
    $('#btnBuscar').on('click', function() {
        var busqueda = $('#txtBusqueda').val();

        $.post('../../controllers/venta/control.buscarproductos.php', 
            { busqueda: busqueda }, 
            function(response) {
                $('#resultadoBusqueda').html(response);
            }
        );
    });

    // Acción cuando se hace clic en el botón de agregar
    $('#resultadoBusqueda').on('click', '.add-button', function(event) {
        event.preventDefault();

        // Obtener los datos desde atributos data-*
        var idproducto = $(this).data('idproducto');
        var descripcion = $(this).data('descripcion');
        var barra = $(this).data('barra');

        // Cerrar el modal
        $('#segundoModal').modal('hide');

        // Redirigir a la página con los parámetros en la URL
        var url = 'viewajustestock.php?producto=' + encodeURIComponent(idproducto) +
                  '&idempresa=' + encodeURIComponent(idempresa) +
                  '&idusuario=' + encodeURIComponent(idusuario);

        window.location.href = url;
    });
});
</script>

    </body>



    