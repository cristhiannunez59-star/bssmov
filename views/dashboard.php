<?php
// Simulación de obtenerpresupuesto
$idempresa = $_GET['idempresa'];
$idusuario = $_GET['idusuario'];


require_once '../models/classUsuarios.php';
$consulta = new Usuarios();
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
    <link href="../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="../assets/css/sb-admin-2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>

<body class="sidebar-toggled">
<div id="feedback-bg-info">
    <div id="wrapper">
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion toggled" id="accordionSidebar">
            <hr class="sidebar-divider my-0">
            <li class="nav-item active">
                <a class="nav-link" href="dashboard.php?idempresa=<?php echo $idempresa; ?>&idusuario=<?php echo $idusuario; ?>">
                    <i class="fas fa-home"></i>
                    <span>Inicio</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="empresa/empresa.php?idusuario=<?php echo $idusuario; ?>">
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
                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <div class="text-center w-100" style="line-height: 0.4;">
                        <span class="navbar-text text-uppercase font-weight-bold text-dark" style="font-size: 13px; display: block;">
                            <?php echo htmlspecialchars($razonsocial); ?>
                        </span>
                    </div>
                </nav>
                <div class="row">


                      <div class="col-sm-6 col-lg-3 col-xl-3 col-md-4 mb-4 ">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <a href="autorizacion/viewautorizacion.php?id=<?= $idempresa ?>&idusuario=<?= $idusuario ?>">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1"> Autoriz.</div>
                                        </a>
                                    </div>

                                        <div class="col-auto">
                                <i class="fas fa-user-check fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-sm-6 col-lg-3 col-xl-3 col-md-4 mb-4 ">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <a href="../views/catalogo/vistacatalogo.php?idempresa=<?= $idempresa ?>&idusuario=<?= $idusuario ?>">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"> Catalogo</div>
                                        </a>
                                    </div>
                                        <div class="col-auto">
                                        <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        


                        
                    
                        <!-- Pending Requests Card Example -->
                        <div class="col-sm-6 col-lg-3 col-xl-3 col-md-4 mb-4">
                            <div class="card border-left-black shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                        <a href="https://bss.com.py">
                                            <div class="text-xs font-weight-bold text-black text-uppercase mb-1"> INFO</div>
                                        </a>
                                      

                                            
                                        </div>
                                        <div class="col-auto">
                                        <i class="fas fa-question-circle fa-2x text-gray-300"></i>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
                    
           
                <footer class="sticky-footer bg-white">
                    <div class="container my-auto">
                        <div class="copyright text-center my-auto">
                            <span>Copyright &copy; BSS.APP 2024</span>
                        </div>
                    </div>
                </footer>
        </div>
    </div>
</div>
   

    <!-- Bootstrap core JavaScript-->
    <script src="../assets/vendor/jquery/jquery.min.js"></script>
    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="../assets/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="../assets/js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="../assets/vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="../assets/js/demo/chart-area-demo.js"></script>
    <script src="../assets/js/demo/chart-pie-demo.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      
    <script>
    function confirmarCerrarSesion() {
        Swal.fire({
            title: '¿Estás seguro?',
            text: '¿Deseas cerrar la sesión?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Aceptar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                // Aquí puedes redirigir a cerrar_sesion.php o realizar otras acciones de cierre de sesión
                window.location.href = '../index.php';
            }
        });
    }
</script>
    

</body>

</html>