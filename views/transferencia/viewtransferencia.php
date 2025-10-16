<?php
// Simulación de obtenerpresupuesto
$idempresa = $_GET['idempresa'];
$idusuario = $_GET['idusuario'];
$fecha =  date('d-m-Y');
require_once '../../models/classInventario.php';
$consulta = new Inventario();
$id = $consulta->obtenerid() + 1;
$depositoid = $consulta->obtenerdepositoidempresa($idempresa);
$depositos = $consulta->obtenerdeposito();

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

                    <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                        <div class="form-group" style="flex-basis: 100%; margin-bottom: 5px;">
                            <label for="origen" style="margin-bottom: 2px;">Origen:</label>
                            <select class="form-control form-control-sm" id="origen" name="origen">
                                <option value="">Seleccione depósito origen</option>
                                <?php
                                foreach ($depositoid as $opcion) {
                                    $id_bodega = htmlspecialchars($opcion['ID_BODEGA'], ENT_QUOTES, 'UTF-8');
                                    $nombre_bodega = htmlspecialchars($opcion['NOMBRE'], ENT_QUOTES, 'UTF-8');
                                    $selected = ($resultado && $opcion['ID_BODEGA'] == $resultado['ID_BODEGA']) ? 'selected' : '';
                                    echo "<option value='$id_bodega' $selected>$id_bodega - $nombre_bodega</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                        <div class="form-group" style="flex-basis: 100%; margin-bottom: 5px;">
                            <label for="destino" style="margin-bottom: 2px;">Destino:</label>
                            <select class="form-control form-control-sm" id="destino" name="destino">
                                <option value="">Seleccione depósito destino</option>
                                <?php
                                foreach ($depositos as $opcion) {
                                    $id_bodega = htmlspecialchars($opcion['ID_BODEGA'], ENT_QUOTES, 'UTF-8');
                                    $nombre_bodega = htmlspecialchars($opcion['NOMBRE'], ENT_QUOTES, 'UTF-8');
                                    $selected = ($resultado && $opcion['ID_BODEGA'] == $resultado['ID_BODEGA']) ? 'selected' : '';
                                    echo "<option value='$id_bodega' $selected>$id_bodega - $nombre_bodega</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                        <div class="form-group" style="flex-basis: 80%; margin-bottom: 5px;">
                            <label for="concepto" style="margin-bottom: 2px;">Concepto:</label>
                            <input type="text" class="form-control form-control-sm" id="concepto" name="concepto" readonly value="TRANSFERENCIA">
                        </div>
                    </div>

                </form>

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
    document.getElementById('btn-guardar').addEventListener('click', function() {
        const form = document.getElementById('formProducto');
        const formData = new FormData(form);

        // Validar que todos los campos estén completos
        const fecha = formData.get('fecha');
        const id = formData.get('id');
        const origen = formData.get('origen');
        const destino = formData.get('destino');
        const concepto = formData.get('concepto');
       

        if (!fecha || !id || !origen || !destino || !concepto ) {
            Swal.fire({
                icon: 'warning',
                title: 'Completar datos',
                text: 'Por favor, complete todos los campos antes de continuar.',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK'
            });
            return; // Detener el envío si falta algún campo
        }

        // Enviar datos al backend
        fetch('../../controllers/transferencia/controltransferencia.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())  // Suponiendo que el servidor devuelve JSON
        .then(data => {
            if (data.success) {  
            Swal.fire({
                icon: 'warning', // Ahora es una advertencia en vez de éxito
                title: 'Transferencia inicializada',
                text: 'Ingresar productos.',
                confirmButtonColor: '#ffc107',
                confirmButtonText: 'Ir'
            }).then(() => {
                // Redirigir a viewdetalletransferencia.php con parámetros
                const id = formData.get('id');
                const origen = formData.get('origen');
                const destino = formData.get('destino');
                const idempresa = "<?= htmlspecialchars($_GET['idempresa']) ?>";
                const idusuario = "<?= htmlspecialchars($_GET['idusuario']) ?>";
                window.location.href = `viewtransferenciad.php?id=${encodeURIComponent(id)}&origen=${encodeURIComponent(origen)}&destino=${encodeURIComponent(destino)}&idempresa=${encodeURIComponent(idempresa)}&idusuario=${encodeURIComponent(idusuario)}`;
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