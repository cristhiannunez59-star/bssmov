

<?php

$fechain = isset($_GET['fechain']) ? $_GET['fechain'] : date('Y-m-d');

$fechafin = isset($_GET['fechafin']) ? $_GET['fechafin'] : date('Y-m-d');
$empresa = isset($_GET['id']) ? $_GET['id'] : '%'; 

$deposito = isset($_GET['filterComboboxDeposito']) ? $_GET['filterComboboxDeposito'] : '%';
$moneda = isset($_GET['filterComboboxMoneda']) ? $_GET['filterComboboxMoneda'] : '%';
require_once '../../models/classVentas.php';
$consulta = new Ventas();
$depositos = $consulta->obtenerdeposito();
$monedas = $consulta->obtenermonedas();
$ventas = $consulta->obtenerventasproductos($fechain, $fechafin, $deposito, $moneda,$empresa);
?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Business Software Solution - Ventass</title>

    <link rel="stylesheet" href="../../assets/css/Ventass.css">
    <link href="../../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <link href="../../assets/css/sb-admin-2.min.css" rel="stylesheet">
    <style>
    .custom-checkbox {
        transform: scale(2.5); /* Ajusta el tamaño del checkbox */
        margin-right: 10px; /* Espacio a la derecha del checkbox */
        /* Otros estilos de diseño según tu preferencia */
    }
</style>
<style>
        /* Estilos personalizados para el tamaño de la letra */
        h1 {
            font-size: 1.5rem; /* Título más pequeño */
        }
        table th, table td {
            font-size: 0.75rem; /* Tamaño de letra de la tabla */
           
        }
        .table-responsive {
            overflow-x: auto; /* Para asegurar que la tabla sea responsiva */
        }


    </style>
    <style>
    .col-nro {
        width: 5%; /* Ajusta este valor según sea necesario */
    }
    .col-razon-social {
        width: 70%; /* Ajusta este valor según sea necesario */
    }
    .col-condicion {
        width: 15%; /* Ajusta este valor según sea necesario */
    }
    .col-total {
        width: 15%; /* Ajusta este valor según sea necesario */
    }
    .table-responsive {
        overflow-x: auto;
    }
</style>


    <link rel="stylesheet" href="../assetss/css/estilo.css">
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#009578">
    <link rel="apple-touch-icon" href="img/icono.png">
    <script src="http://code.jquery.com/jquery-latest.js"></script>


    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10.9.0/dist/sweetalert2.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.9.0/dist/sweetalert2.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
        integrity="sha512-xxxxxxx" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>



</head>

<body class="sidebar-toggled">
    <div id="feedback-bg-info">
        <div id="wrapper">
            <?php include '../nav.php'; ?>
            <div id="content-wrapper" class="d-flex flex-column">
                <div id="content">
                    <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                        <!-- Sidebar Toggle (Topbar) -->
                        <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                            <i class="fa fa-bars"></i>
                        </button>
                    </nav>
                    <div class="row">
            <div class="col-12">
            <table class="table table-striped table-responsive">
    <thead class="thead-dark">
        <tr>
            <th class="col-nro">Codigo</th>
            <th class="col-razon-social">Descripcion</th>
            <th class="col-condicion">Cantidad</th>
            <th class="col-total">Total</th>
            <th>Accion</th>
        </tr>
    </thead>
    
    <tbody>
    <?php
        $totalGeneral = 0;
        
        // Verificar si hay resultados
        if ($ventas) {
            // Recorrer los resultados y generar las filas de la tabla
            foreach ($ventas as $row) {
                $totalGeneral += $row["TOTAL"];
                echo "<tr>";
                echo "<td class='col-nro'>" . $row["ID_PRODUCTO"] . "</td>";
                echo "<td class='col-razon-social'>" . $row["DESCRIPCION"] . "</td>";
                echo "<td class='col-condicion'>" . $row["CANTIDAD"] . "</td>";
                echo "<td class='col-total'><strong><em>" . number_format($row["TOTAL"], 0, ',', '.') . "</em></strong></td>";
                echo '<td>
                <button class="btn btn-primary" data-toggle="modal" data-target="#myModal" 
                data-nrofactura="' . $row['ID_PRODUCTO'] . '"
                data-timbradonro="' . $row['ID_PRODUCTO'] . '"
                data-regimen="' . $row['ID_PRODUCTO'] . '">
                    <i class="fas fa-eye"></i>
                </button>
              </td>';
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No hay datos disponibles</td></tr>";
        }
    ?>
    </tbody>
</table>

            </div>
        </div>
                </div>
            </div>
        </div>
    </div>
    <?php include '../../controllers/informes/ventas/guifiltroventaproductos.php'; ?>
    <?php include '../../controllers/informes/ventas/guidetalleventa.php'; ?>
    
 
</div>
<div id="footer" style="position: fixed; bottom: 0; left: 0; width: 100%; background-color: #f8f9fa; text-align: center; padding: 10px;">
    <button id="btnCobrar" class="btn btn-success" data-toggle="modal" data-target="#modalCobrar">
        <i class="fas fa-hand-holding-usd"></i> Filtros 
    </button> 
    <button id="btnCobrar" class="btn btn-danger" data-toggle="modal" data-target="#modalCobrar">
        <i class="fas fa-hand-holding-usd"></i> PDF
    </button> 
    <span id="totalGeneral" style="margin-left: 20px; font-weight: bold; font-style: italic;"></span>
</div>


    
    <script src="../../assets/vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="../../assets/js/sb-admin-2.min.js"></script>
    <script src="../../assets/vendor/chart.js/Chart.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"
        crossorigin="anonymous"></script>
    <script src="../../assets/js/datatables-simple-demo.js"></script>
    <script src="../../assets/js/busqcliente.js"></script>
    <script src="../../assets/js/Ventass.js"></script>
   <script src="https://code.jquery.com/jquery-3.5.1.min.js"></scrip>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
    $(document).ready(function(){
        $('#modalCobrar').on('shown.bs.modal', function () {
            var depositoId = "<?php echo $_GET['filterComboboxDeposito']; ?>";
            $('#deposito').val(depositoId);
        });
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var modal = document.getElementById('exampleModal');
    modal.addEventListener('show.bs.modal', function(event) {
        var button = event.relatedTarget; // Botón que activó el modal
        var nrofactura = button.getAttribute('data-nrofactura'); // Extraer el valor de data-ftimbrado
        var timbradonro = button.getAttribute('data-timbradonro'); // Extraer el valor de data-ftimbrado
        
        // Aquí puedes hacer lo que necesites con el valor de ftimbrado, por ejemplo, mostrarlo en el modal
        var modalBody = modal.querySelector('.modal-body');
        modalBody.textContent = 'Número del elemento seleccionado: ' + nrofactura + timbradonro ;
    });
});
</script>
<script>
    document.getElementById('totalGeneral').textContent = '<?php echo number_format($totalGeneral, 0, ',', '.'); ?>';
</script>

</body>

</html>
