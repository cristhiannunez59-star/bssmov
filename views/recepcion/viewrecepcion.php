<?php
// Simulación de obtenerpresupuesto
$idempresa = $_GET['idempresa'];
$idusuario = $_GET['idusuario'];
$fecha =  date('d-m-Y');
require_once '../../models/classInventario.php';
$consulta = new Inventario();
$id = $consulta->obteneridoc() + 1;
$depositos = $consulta->obtenerdepositoidempresa($idempresa);

$condicion = $consulta->obtenercondicion();
$datosEmpresa = $consulta->obtenerNombreEmpresa($idempresa);
if ($datosEmpresa) {
    $razonsocial = $datosEmpresa['razonsocial'];
    $tipoempresa = $datosEmpresa['tipoempresa'];
} else {
    $razonsocial = 'No disponible';
    $tipoempresa = 'No disponible';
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
  <title>BSS-MOV</title>
  <link href="../../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
  <link href="../../assets/css/sb-admin-2.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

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
                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 ml-0 pl-0">
                        <input type="hidden" id="idempresa" value="<?php echo $idempresa?>">
                        <input type="hidden" id="idpresupuesto" class="form-control form-control-sm" placeholder="Presupuesto Nro..." aria-label="Search" autofocus>
                    </div>
                    <div class="col-12 col-sm-6 col-md-6 col-lg-8 text-right pr-0">
                    <button class="btn btn-danger btn-sm" id="btn-cancelar">
                            <i class="fas fa-times" style="color: white; font-size: 30px;"></i> 
                        </button>
                    <button type="button" class="btn btn-success btn-sm" id="btn-guardar">
                        <i class="fas fa-save" style="color: white; font-size: 30px;"></i>
                    </button>
                    </div>
                
                
                <form id="formProducto" name="formProducto" style="font-size: 0.9em;">
                    <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                    <input type="hidden" class="form-control form-control-sm" id="idempresa" name="idempresa"  value="<?php echo $idempresa; ?>">
                    <input type="hidden" class="form-control form-control-sm" id="idusuario" name="idusuario"  value="<?php echo $idusuario; ?>">
                        <div class="form-group" style="flex-basis: 40%; margin-bottom: 5px;">
                            <label for="fecha" style="margin-bottom: 2px;">Fecha:</label>
                            <input type="text" class="form-control form-control-sm" id="fecha" name="fecha" readonly value="<?php echo $fecha; ?>">
                        </div>
                        <div class="form-group" style="flex-basis: 40%; margin-bottom: 5px;">
                            <label for="id" style="margin-bottom: 2px;">Número:</label>
                            <input type="text" class="form-control form-control-sm" id="id" name="id" readonly value="<?php echo $id; ?>">
                        </div>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 6px; margin-bottom: 10px;">
                        <!-- Fila: Código + Documento + Botón buscar -->
                        <div style="display: flex; align-items: flex-end; gap: 8px;">
                            <!-- Código del proveedor -->
                            <div class="form-group mb-0" style="flex: 1;">
                                <label for="codigoProveedor" style="margin-bottom: 2px;">Código:</label>
                                <input type="text" class="form-control form-control-sm" id="codigoProveedor" name="codigoProveedor" value="200">
                            </div>

                            <!-- Documento del proveedor -->
                            <div class="form-group mb-0" style="flex: 2;">
                                <label for="documentoProveedor" style="margin-bottom: 2px;">Documento:</label>
                                <input type="text" class="form-control form-control-sm" id="documentoProveedor" name="documentoProveedor" placeholder="XXX" readonly >
                            </div>

                            <!-- Botón de búsqueda -->
                            <div style="flex-shrink: 0;">
                                <label style="visibility: hidden; display: block;">Buscar</label>
                                <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#segundoModal"
                                    style="padding: 6px 10px; font-size: 0.9rem;">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Fila: Nombre del proveedor -->
                        <div class="form-group mb-0">
                            <label for="nombreProveedor" style="margin-bottom: 2px;">Proveedor:</label>
                            <input type="text" class="form-control form-control-sm" id="nombreProveedor" name="nombreProveedor"
                                placeholder="SIN NOMBRE" value="" readonly>
                        </div>
                    </div>



                    <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                        <div class="form-group" style="flex-basis: 80%; margin-bottom: 5px;">
                            <label for="deposito" style="margin-bottom: 2px;">Deposito:</label>
                            <select class="form-control form-control-sm" id="deposito" name="deposito">
                                <option value="">Seleccione Deposito</option>
                                <?php
                                foreach ($depositos as $opcion) {
                                    $id_bodega = htmlspecialchars($opcion['ID_BODEGA'], ENT_QUOTES, 'UTF-8');
                                    $nombre_bodega = htmlspecialchars($opcion['NOMBRE'], ENT_QUOTES, 'UTF-8');
                                    $selected = ($resultado && $opcion['ID_BODEGA'] == $resultado['ID_BODEGA']) ? 'selected' : '1';
                                    echo "<option value='$id_bodega' $selected>$id_bodega - $nombre_bodega</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                        <div class="form-group" style="flex-basis: 50%; margin-bottom: 5px;">
                            <label for="condicion" style="margin-bottom: 2px;">Condicion:</label>
                            <select class="form-control form-control-sm" id="condicion" name="condicion">
                                <option value="">Seleccione condición</option>
                                <?php
                                // Valor predeterminado para la condición, si no existe valor seleccionado en $resultado
                                $condicionSeleccionada = isset($resultado) ? $resultado['ID_FORMA_PAGO'] : 1; // Si $resultado tiene datos, usará ese ID

                                foreach ($condicion as $opcion) {
                                    $idcondicion = htmlspecialchars($opcion['ID_FORMA_PAGO'], ENT_QUOTES, 'UTF-8');
                                    $condicionn = htmlspecialchars($opcion['REFERENCIA'], ENT_QUOTES, 'UTF-8');
                                    
                                    // Verifica si el ID de la condición coincide con la seleccionada
                                    $selected = ($idcondicion == $condicionSeleccionada) ? 'selected' : ''; 

                                    echo "<option value='$idcondicion' $selected>$idcondicion - $condicionn</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                 

                    <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                        <div class="form-group" style="flex-basis: 100%; margin-bottom: 5px;">
                            <label for="observacion" style="margin-bottom: 2px;">Observación:</label>
                            <input type="text" class="form-control form-control-sm" id="observacion" name="observacion" value="">
                        </div>
                    </div>
                </form>

                </div>
            </div>
      </div>
    </div>
  </div>
  
<div class="modal fade" id="segundoModal" tabindex="-1" role="dialog" aria-labelledby="segundoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="segundoModalLabel">Buscar Proveedor</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group d-flex align-items-center">
                    <input type="text" id="txtBusqueda" class="form-control form-control-sm mr-2" placeholder="Buscar Proveedor" style="width: 70%;">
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
    $(document).ready(function () {
        // Foco en input al abrir modal
        $('#segundoModal').on('shown.bs.modal', function () {
            $('#txtBusqueda').focus();
        });

        // Acción de búsqueda
        $('#btnBuscar').on('click', function () {
            var busqueda = $('#txtBusqueda').val();

            $.post('../../controllers/recepcion/control.buscarproveedor.php',
                { busqueda: busqueda },
                function (response) {
                    $('#resultadoBusqueda').html(response);

                    // 🔥 Delegar eventos luego de cargar la tabla
                    $('.add-button').on('click', function () {
                        const id = $(this).data('idproveedor');
                        const documento = $(this).data('documento');
                        const razonSocial = $(this).data('razonsocial');

                        // Asignar a los campos
                        $('#codigoProveedor').val(id);
                        $('#documentoProveedor').val(documento);
                        $('#nombreProveedor').val(razonSocial);

                        // Cerrar modal
                        $('#segundoModal').modal('hide');
                    });
                }
            );
        });
    });
</script>


<script>
document.getElementById('codigoProveedor').addEventListener('keydown', function (event) {
    if (event.key === 'Enter') {
        event.preventDefault(); // evita que se envíe el formulario

        const codigo = this.value.trim();

        if (codigo !== '') {
            fetch('../../controllers/recepcion/controlobtenerproveedor.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'codigo=' + encodeURIComponent(codigo)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('nombreProveedor').value = data.nombre;
                    document.getElementById('documentoProveedor').value = data.documento || ''; // Cargar documento
                } else {
                    document.getElementById('nombreProveedor').value = 'Proveedor no encontrado';
                    document.getElementById('documentoProveedor').value = '';
                }
            })
            .catch(error => {
                console.error('Error al consultar proveedor:', error);
                document.getElementById('nombreProveedor').value = 'Error de consulta';
                document.getElementById('documentoProveedor').value = '';
            });
        }
    }
});
</script>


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
document.getElementById('btn-guardar').addEventListener('click', function () {
    const form = document.getElementById('formProducto');
    const formData = new FormData(form);
    let camposIncompletos = false;

    const elementos = form.querySelectorAll('input:not([type="hidden"]), select, textarea');

    elementos.forEach(el => {
        const id = el.id;
        const valor = el.value.trim();

        // Ignorar ciertos campos
        if (id === "observacion" || id === "nombreProveedor" || id === "documentoProveedor") {
            return;
        }

        // Verificar campos visibles y vacíos
        if (el.offsetParent !== null && valor === "") {
            camposIncompletos = true;
        }
    });

    // Validar proveedor no válido
    const nombreProveedor = document.getElementById('nombreProveedor');
    if (nombreProveedor && nombreProveedor.value.trim().toUpperCase() === "PROVEEDOR NO ENCONTRADO") {
        camposIncompletos = true;
    }

    if (camposIncompletos) {
        Swal.fire({
            icon: 'warning',
            title: 'Completar datos',
            text: 'Por favor, complete todos los campos antes de continuar.',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ok'
        });
        return;
    }

    // Enviar datos si todo está completo
    fetch('../../controllers/recepcion/controlrecepcion.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'warning',
                title: 'Recepción inicializada',
                text: 'Ingresar productos.',
                confirmButtonColor: '#ffc107',
                confirmButtonText: 'Ir'
            }).then(() => {
                const id = formData.get('id');
                const idempresa = formData.get('idempresa');
                const idusuario = formData.get('idusuario');
                window.location.href = `viewrecepciondetalle.php?id=${encodeURIComponent(id)}&idempresa=${encodeURIComponent(idempresa)}&idusuario=${encodeURIComponent(idusuario)}`;
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message || 'Hubo un problema al guardar la transferencia.',
                confirmButtonColor: '#d33',
                confirmButtonText: 'OK'
            });
        }
    })
    .catch(error => {
        console.error('Error al enviar el formulario:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Hubo un error de conexión con el servidor.',
            confirmButtonColor: '#d33',
            confirmButtonText: 'OK'
        });
    });
});
</script>


    </body>
    </html>