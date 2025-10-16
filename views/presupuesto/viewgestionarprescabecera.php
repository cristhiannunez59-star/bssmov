<?php
// Simulación de obtenerpresupuesto
$idempresa = isset($_GET['idempresa']) ? $_GET['idempresa'] : 10;
$idpresupuesto = isset($_GET['idpresupuesto']) ? $_GET['idpresupuesto'] : 0;
require_once '../../models/classPresupuesto.php';
$consulta = new Presupuesto();
$presupuestod = $consulta->obtenerpresupuesto($idempresa, $idpresupuesto);

// Verificar si se obtuvo un resultado
if (!empty($presupuestod) && isset($presupuestod[0])) {
    $resultado = $presupuestod[0];
} else {
    $resultado = null; // Manejo en caso de que no haya datos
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
                        <input type="hidden" id="idempresa" value="<?php echo $idempresa?>">
                        <input type="number" id="idpresupuesto" class="form-control form-control-sm" placeholder="Presupuesto Nro..." aria-label="Search" autofocus>
                    </div>
                    <div class="col-12 col-sm-6 col-md-6 col-lg-8 text-right pr-0">
                        <label id="label-estado">
                        <?php 
                        if ($resultado['ID_ESTADO'] == 8) {
                            echo 'PENDIENTE';
                        }
                        ?>
                        </label>

                        <button class="btn btn-outline-secondary btn-sm" id="btn-enviar">
    <i class="fas fa-edit" style="color: blue; font-size: 30px;"></i>
</button>



                    </div>
                </div>
            </div>
            <div class="modal-body" style="padding: 10px;">
            <form id="formProducto" name="formProducto" style="font-size: 0.9em;">
                <div style="display: flex; gap: 10px; margin-bottom: 10px;">
             
                <div class="form-group" style="flex-basis: 40%; margin-bottom: 5px;">
                    <label for="fecha" style="margin-bottom: 2px;">Fecha:</label>
                    <input type="text" class="form-control form-control-sm" id="fecha" readonly value="<?php echo $resultado ? $resultado['FECHA'] : ''; ?>">
                </div>
                <div class="form-group" style="flex-basis: 40%; margin-bottom: 5px;">
                    <label for="pedido" style="margin-bottom: 2px;">Pedido:</label>
                    <input type="text" class="form-control form-control-sm" id="pedido" readonly value="<?php echo $resultado ? $resultado['ID_PRESUPUESTO'] : ''; ?>">
                </div>
                </div>
                <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                    <div class="form-group" style="flex-basis: 20%; margin-bottom: 5px;">
                        <label for="id" style="margin-bottom: 2px;">Id:</label>
                        <input type="text" class="form-control form-control-sm" id="fecha" readonly value="<?php echo $resultado ? $resultado['ID_CLIENTE'] : ''; ?>">
                    </div>
                    <div class="form-group" style="flex-basis: 80%; margin-bottom: 5px;">
                        <label for="cliente" style="margin-bottom: 2px;">Cliente:</label>
                        <input type="text" class="form-control form-control-sm" id="fecha" readonly value="<?php echo htmlspecialchars(utf8_encode($resultado['CRAZONSOCIAL'])); ?>">
                    </div>
                </div>
                <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                <div class="form-group" style="flex-basis: 30%; margin-bottom: 5px;">
                    <label for="ruc" style="margin-bottom: 2px;">Ruc:</label>
                    <input type="text" class="form-control form-control-sm" id="fecha" readonly value="<?php echo $resultado ? $resultado['CDOCUMENTO'] : ''; ?>">
                </div>
                <div class="form-group" style="flex-basis: 40%; margin-bottom: 5px;">
                    <label for="moneda" style="margin-bottom: 2px;">Moneda:</label>

                    <input type="text" class="form-control form-control-sm" id="fecha" readonly value="<?php echo htmlspecialchars(utf8_encode($resultado['MDESCRIPCION'])); ?>">
                </div>
                </div>
                <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                <div class="form-group" style="flex-basis: 20%; margin-bottom: 5px;">
                    <label for="id2" style="margin-bottom: 2px;">id:</label>
                    <input type="text" class="form-control form-control-sm" id="fecha" readonly value="<?php echo $resultado ? $resultado['ID_VENDEDOR'] : ''; ?>">
                </div>
                <div class="form-group" style="flex-basis: 60%; margin-bottom: 5px;">
                    <label for="vendedor" style="margin-bottom: 2px;">Vendedor:</label>
                    <input type="text" class="form-control form-control-sm" id="fecha" readonly value="<?php echo htmlspecialchars(utf8_encode($resultado['VRAZONSOCIAL'])); ?>">
                </div>
                </div>
                <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                    <div class="form-group" style="flex-basis: 70%; margin-bottom: 5px;">
                        <label for="transporte" style="margin-bottom: 2px;">Transporte:</label>
                        <input type="text" class="form-control form-control-sm" id="fecha" readonly value="<?php echo htmlspecialchars(utf8_encode($resultado['PRAZONSOCIAL'])); ?>">
                    </div>
                </div>
                <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                    <div class="form-group" style="flex-basis: 90%; margin-bottom: 5px;">
                    <label for="referencia" style="margin-bottom: 2px;">Referencia:</label>
                    <input type="text" class="form-control form-control-sm" id="fecha" readonly value="<?php echo htmlspecialchars(utf8_encode($resultado['REFERENCIA'])); ?>">
                    </div>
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
    // Captura el evento keyup en el campo de idpresupuesto
    document.getElementById("idpresupuesto").addEventListener("keyup", function(event) {
        // Verificar si la tecla presionada es Enter (código 13)
        if (event.keyCode === 13) {
            // Capturar los valores de idempresa y idpresupuesto
            const idempresa = document.getElementById("idempresa").value;
            const idpresupuesto = document.getElementById("idpresupuesto").value;

            // Redireccionar a la página con los parámetros en la URL
            window.location.href = "viewgestionarprescabecera.php?idempresa=" + idempresa + "&idpresupuesto=" + idpresupuesto;
        }
    });
</script>

<script>
    document.getElementById("btn-enviar").addEventListener("click", function() {
        const idempresa = document.getElementById("idempresa").value;
        const idpresupuesto = document.getElementById("pedido").value;
        
        // Validar que ambos campos tengan valor
        if (!idempresa || !idpresupuesto) {
            // Mostrar mensaje de error usando SweetAlert2
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Por favor, ingrese todos los datos requeridos.',
                confirmButtonText: 'OK'
            });
        } else {
            // Redirigir a otrapagina.php con los parámetros
            window.location.href = `viewgestionarpresupuesto.php?idempresa=${idempresa}&idpresupuesto=${idpresupuesto}`;
        }
    });
</script>

    
    </body>