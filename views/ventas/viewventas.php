

<?php
 $fecha = date('m-d-Y');
 $fechahora = date('m-d-Y H:i:s');
 $idusuario = $_GET['idusuario'];


$fechain = isset($_GET['fechain']) ? $_GET['fechain'] : date('Y-m-d');
$fechafin = isset($_GET['fechafin']) ? $_GET['fechafin'] : date('Y-m-d');
$idempresa = $_GET['id'];

$deposito = isset($_GET['filterComboboxDeposito']) ? $_GET['filterComboboxDeposito'] : '%';
$moneda = isset($_GET['filterComboboxMoneda']) ? $_GET['filterComboboxMoneda'] : '%';
require_once '../../models/classVentas.php';
$consulta = new Ventas();
$depositos = $consulta->obtenerdeposito();
$monedas = $consulta->obtenermonedas();
$vendedores = $consulta->obtenervendedores();
$clientes = $consulta->obtenerclientes();
$formapagos = $consulta->obtenerformapago();
$timbrados = $consulta->obtenertimbradosactivos();

$ventas = $consulta->obtenerventas($fechain, $fechafin, $deposito, $moneda,$idempresa);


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
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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
    .sidebar {
    width: 6.5rem !important;
    min-height: 100vh;
}

.sidebar .nav-item {
    position: relative;
}

.sidebar .nav-item .nav-link {
    text-align: center;
    padding: 0.75rem 1rem;
    width: 6.5rem;
}

.sidebar .nav-item .nav-link span {
    display: none;
}

.sidebar .nav-item.active .nav-link {
    font-weight: 700;
}

.sidebar-dark .nav-item .nav-link i {
    font-size: 1rem;
}

/* Cuando está expandido */
.sidebar.expanded {
    width: 14rem !important;
}

.sidebar.expanded .nav-item .nav-link {
    text-align: left;
    width: 14rem;
}

.sidebar.expanded .nav-item .nav-link span {
    display: inline;
    font-size: 0.85rem;
    margin-left: 0.5rem;
}

/* CSS */
#accordionSidebar {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    height: 100vh;
    transition: all 0.3s;
}

#accordionSidebar.show-nav {
    display: block;
}

/* Asegurar que el botón siempre sea visible */
#sidebarToggleTop {
    display: block !important;
}
.col-nro {
        width: 15%; /* Ajusta este valor según sea necesario */
    }
    .col-fecha {
        width: 20%; /* Ajusta este valor según sea necesario */
    }
    .col-responsable {
        width: 25%; /* Ajusta este valor según sea necesario */
    }

    .col-razon-social {
        width: 30%; /* Ajusta este valor según sea necesario */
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


    <link rel="stylesheet" href="../assets/css/estilo.css">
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
                        <button id="sidebarToggleTop" class="btn btn-link rounded-circle mr-3">
                            <i class="fa fa-bars"></i>
                        </button>
                    </nav>            
                </div>
            </div>
        </div>
    </div>


              
 
    <?php include 'modal/modalventacabecera.php'; ?>
    <?php include 'modal/modalnuevocliente.php'; ?>
    <?php include '../../controllers/venta/guidetalleventa.php'; ?>

<div id="footer" style="
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    background-color: rgba(255, 255, 255, 0); /* Fondo completamente transparente */
    display: flex;
    justify-content: center;
    align-items: center;
    height: 70px;
    padding: 10px 0;
    z-index: 999;
">
    <button type="button" class="btn btn-success shadow-lg rounded-pill"
        onclick="reloadAndOpenModal()"
        style="width: 70px; height: 70px; font-size: 28px;">
        <i class="fa fa-plus" aria-hidden="true"></i>
    </button>
</div>




    <script src="../../assets/vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="../../assets/js/sb-admin-2.min.js"></script>
    <script src="../../assets/vendor/chart.js/Chart.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"
        crossorigin="anonymous"></script>
    <script src="../../assets/js/datatables-simple-demo.js"></script>
    <script src="../../assets/js/busqcliente.js"></script>
    <script src="../../assets/js/Ventass.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
// Función para recargar la página y abrir el modal
function reloadAndOpenModal() {
    // Guardar una clave en el localStorage
    localStorage.setItem('openModal', 'modalventascabecera');
    // Recargar la página
    location.reload();
}

// Verificar si hay una clave en el localStorage después del recargado
document.addEventListener('DOMContentLoaded', function () {
    const modalToOpen = localStorage.getItem('openModal');
    if (modalToOpen) {
        // Abrir el modal si la clave existe
        $(`#${modalToOpen}`).modal('show');
        // Eliminar la clave para que no se vuelva a abrir en futuros recargados
        localStorage.removeItem('openModal');
    }
});




document.getElementById('sidebarToggleTop').addEventListener('click', function(e) {
    e.preventDefault();
    const sidebar = document.getElementById('accordionSidebar');
    sidebar.classList.toggle('show-nav');
});


document.addEventListener('click', function(e) {
    const sidebar = document.getElementById('accordionSidebar');
    const toggleButton = document.getElementById('sidebar-toggled');
    
    if (!sidebar.contains(e.target) && e.target !== toggleButton && !toggleButton.contains(e.target)) {
        sidebar.classList.remove('show-nav');
    }
});
</script>
<script>
        $(document).ready(function(){
            $('#modalventascabecera').on('shown.bs.modal', function () {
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
<script>
$(document).ready(function() {
    $('#cedula').on('keypress', function(event) {
        if (event.which === 13) {
            event.preventDefault();
            var cedula = $(this).val();
            $.ajax({
                url: "../../controllers/venta/control.obtenercliente.php",
                type: 'POST',
                data: {cedula: cedula},
                success: function(response) {
                    console.log('Server response:', response); // Log the raw response
                    try {
                        var clientes = JSON.parse(response);
                        if (clientes.error) {
                            console.error(clientes.error);
                        } else {
                            $('#razonsocial').val(clientes.descripcion);
                        }
                    } catch (e) {
                        console.error('Error parsing JSON response:', e, response);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error('AJAX error:', textStatus, errorThrown);
                }
            });
        }
    });
});
</script>
<script>
    function redirectToInforme() {
        // Redirige a la página viewventasinforme.php
        window.location.href = "viewventasinforme.php";
    }

</script>


</body>

</html>
