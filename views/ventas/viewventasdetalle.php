<?php
$nrotimbrado = $_GET['nrotimbrado'];
$nrofactura = $_GET['nrofactura'];
$regimen = $_GET['regimen'];
$idcomprobante = $_GET['idcomprobante'];
$idempresa = $_GET['idempresa'];
require_once '../../models/classVentas.php';
$consulta = new Ventas();
$ventasdetalle = $consulta->obtenerventasdetalleid($nrotimbrado, $regimen, $nrofactura, $idcomprobante);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de Venta</title>
    <link rel="stylesheet" href="../../assets/css/Ventass.css">
    <link href="../../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="../../assets/css/sb-admin-2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/estilo.css">
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#009578">
    <link rel="apple-touch-icon" href="img/icono.png">
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
    <link rel="stylesheet" href="../../assets/css/ventadetalle.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    
    <style>
        html, body {
    height: 100%;
}

#content-wrapper {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

#content {
    flex: 1;
}

.sticky-footer {
    position: fixed;
    bottom: 0;
    width: 100%;
    background-color: #f8f9fc;
    border-top: 1px solid #e3e6f0;
    padding: 1rem 0;
    text-align: center;
}

    </style>
    

<style>
.btn-add-product {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 0.75rem 1rem;
    border-radius: 10px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.btn-add-product i {
    font-size: 1.5rem;
    transition: transform 0.2s ease;
}

.btn-add-product:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 8px rgba(0,0,0,0.15);
}

.btn-add-product:active {
    transform: scale(0.95);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
</style>
<style>
    /* Estilos base para dispositivos pequeños desde 400px */
    @media (min-width: 400px) {
        .form-add-product .form-control-lg {
            font-size: 1rem;
            padding: 0.75rem 1rem;
            height: auto;
        }

        .form-add-product .form-label {
            font-size: 1rem;
            margin-bottom: 0.5rem;
        }

        .form-add-product .btn-add-product {
            height: 55px;
            font-size: 1.25rem;
        }
    }

    /* Estilos para tablets y escritorio */
    @media (min-width: 768px) {
        .form-add-product .form-control-lg {
            font-size: 1.1rem;
            padding: 1rem 1.25rem;
            height: auto;
        }

        .form-add-product .form-label {
            font-size: 1.1rem;
            margin-bottom: 0.75rem;
        }

        .form-add-product .btn-add-product {
            height: 65px;
            font-size: 1.5rem;
        }
    }

    /* Estilos de transición suave */
    .form-add-product .form-control-lg,
    .form-add-product .form-label,
    .form-add-product .btn-add-product {
        transition: all 0.3s ease;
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

</style>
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
             
                             

                     <div class="btn-group-custom mt-3">
    <form id="agregarProductoForm" method="GET" action="../../controllers/venta/control.insertventadetalle.php" class="form-add-product">
        <!-- Campos ocultos -->
        <input type="hidden" id="nrotimbrado" name="nrotimbrado" value="<?php echo $_GET['nrotimbrado']; ?>">
        <input type="hidden" id="nrofactura" name="nrofactura" value="<?php echo $_GET['nrofactura']; ?>">
        <input type="hidden" id="regimen" name="regimen" value="<?php echo $_GET['regimen']; ?>">
        <input type="hidden" id="idcomprobante" name="idcomprobante" value="<?php echo $_GET['idcomprobante']; ?>">
        <input type="hidden" id="idempresa" name="idempresa" value="<?php echo $_GET['idempresa']; ?>">
        <input type="hidden" id="pcosto" name="pcosto">
        <input type="hidden" id="iva" name="iva">
        <input type="hidden" id="idmedida" name="idmedida">
        <input type="hidden" id="idprecio" name="idprecio">

        <div class="row gx-2 gy-2 align-items-end">
            <!-- Código y buscar en el mismo bloque -->
            <div class="col-3">
                <label for="codigo" class="form-label">Código</label>
                <div class="d-flex">
                    <input type="text" class="form-control form-control-sm me-2" id="codigo" name="codigo"
                        placeholder="Código" required inputmode="numeric" autofocus enterkeyhint="enter"
                        style="background-color: #9dff5d; color: black;">
                    <button type="button" class="btn btn-secondary btn-sm" data-toggle="modal" data-target="#modalbusquedaproducto">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>

            <!-- Cantidad más grande -->
            <div class="col-3">
                <label for="cantidad" class="form-label">Cantidad</label>
                <input type="number" class="form-control form-control-sm" id="cantidad" name="cantidad"
                    placeholder="Cant." required min="1">
            </div>

            <!-- Precio aún más grande -->
            <div class="col-4">
                <label for="precio" class="form-label">Precio</label>
                <input type="number" class="form-control form-control-sm" id="precio" name="precio"
                    placeholder="Precio" required readonly>
            </div>

            <!-- Botón Agregar -->
            <div class="col-2 d-grid">
                <button type="submit" class="btn btn-primary btn-sm btn-add-product">
                    <i class="fas fa-plus"></i>
                </button>
            </div>

            <!-- Descripción abajo -->
            <div class="col-12">
                <label for="descripcion" class="form-label">Descripción</label>
                <input type="text" class="form-control form-control-sm" id="descripcion" name="descripcion"
                    placeholder="Descripción del producto" required readonly>
            </div>
        </div>
    </form>
</div>

                       <div class="row g-3" id="detalleCards">
    <?php
    $totalGeneral = 0;
    if ($ventasdetalle) {
        foreach ($ventasdetalle as $row) {
            $subtotal = $row["CANTIDAD"] * $row["PRECIO"];
            $totalGeneral += $subtotal;
    ?>
            <div class="col-12">
                <div class="card shadow-sm border-start border-4 border-primary position-relative">
                    <div class="card-body py-2 px-3">
                        <!-- Encabezado: ID + Descripción -->
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <small class="text-muted">ID: <?php echo $row["ID_PRODUCTO"]; ?></small>
                                <h6 class="mb-1"><?php echo $row["DESCRIPCION"]; ?></h6>
                            </div>
                            <!-- Subtotal a la derecha -->
                            <div class="text-end">
                                <span class="fw-bold text-danger">₲ <?php echo number_format($subtotal, 0, ',', '.'); ?></span>
                            </div>
                        </div>

                        <!-- Cantidad y Precio -->
                        <div class="d-flex justify-content-between mt-2">
                            <div>
                                <span class="badge bg-secondary">Cantidad: <?php echo $row["CANTIDAD"]; ?></span>
                            </div>
                            <div>
                                <span class="badge bg-info text-dark">Precio: ₲ <?php echo number_format($row["PRECIO"], 0, ',', '.'); ?></span>
                            </div>
                        </div>

                        <!-- Botón eliminar -->
                        <div class="position-absolute end-0 bottom-0 me-2 mb-2">
                            <button type="button" onclick="borrardetalleventa(
                                <?php echo $row['TIMBRADO_NRO']; ?>,
                                '<?php echo $row['VTCE']; ?>',
                                <?php echo $row['NRO']; ?>,
                                <?php echo $row['ID_COMPROBANTE']; ?>,
                                <?php echo $row['ID_EMPRESA_GRUPO']; ?>,
                                <?php echo $row['ID_PRODUCTO']; ?>,
                                <?php echo $row['ORDEN']; ?>
                            )" class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
    <?php
        }
    } else {
        echo "<div class='col-12'><div class='alert alert-secondary text-center'>Sin productos agregados.</div></div>";
    }
    ?>
</div>

                    </div>
                </div>
    
                 <?php include 'modal/modalbusquedaproducto.php'; ?>
                      
            </div>
        </div>
    </div>
    <button type="button" class="btn btn-success btn-confirm">
        <i class="fas fa-check fa-4x"></i>
    </button>

    <script src="../../assets/vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="../../assets/js/sb-admin-2.min.js"></script>
    <script src="../../assets/vendor/chart.js/Chart.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <script src="../../assets/js/datatables-simple-demo.js"></script>
    <script src="../../assets/js/busqcliente.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="../../assets/js/ventadetalle.js"></script>
    <script src="../../assets/js/busquedaproducto.js"></script>
    
    <script>
document.getElementById('sidebarToggleTop').addEventListener('click', function(e) {
    e.preventDefault();
    const sidebar = document.getElementById('accordionSidebar');
    sidebar.classList.toggle('show-nav');
});

// Opcional: Cerrar el navbar al hacer clic fuera de él
document.addEventListener('click', function(e) {
    const sidebar = document.getElementById('accordionSidebar');
    const toggleButton = document.getElementById('sidebar-toggled');
    
    if (!sidebar.contains(e.target) && e.target !== toggleButton && !toggleButton.contains(e.target)) {
        sidebar.classList.remove('show-nav');
    }
});
</script>
    <script>
       
    $(document).ready(function() {
        $('#codigo').on('keypress', function(event) {
            if (event.which === 13) { // Enter key pressed
                event.preventDefault(); // Prevent form submission
                var codigo = $(this).val();
                $.ajax({
                    url: '../../controllers/venta/control.devolvernombreproducto.php',
                    type: 'POST',
                    data: {codigo: codigo},
                    success: function(response) {
                        var producto = JSON.parse(response);
                        
                        // Verifica si la descripción tiene el mensaje de error
                        if (producto.descripcion === "No se encontró la descripción para el código proporcionado") {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Producto inexistente'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    // Recarga la página después de hacer clic en "Aceptar"
                                    location.reload();
                                }
                            });
                        } else if (producto.error) {
                            // Mostrar el error si no se recibió el código
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: producto.error
                            });
                        } else {
                            // Si no hay error, actualizar los campos
                            $('#descripcion').val(producto.descripcion);
                            $('#precio').val(producto.precio);
                            $('#cantidad').focus(); // Set focus to the cantidad field
                            // Actualizar los campos ocultos
                            $('#pcosto').val(producto.pcosto);
                            $('#iva').val(producto.iva);
                            $('#idmedida').val(producto.idmedida);
                            $('#idprecio').val(producto.idprecio);
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.error(textStatus, errorThrown);
                    }
                });
            }
        });
    });
</script>
<script>
$('.btn-confirm').click(function() {
    Swal.fire({
        icon: 'question',
        title: '¿Estás seguro?',
        text: '¿Quieres confirmar la operación?',
        showCancelButton: true,
        confirmButtonText: 'Sí',
        cancelButtonText: 'No',
        reverseButtons: false
    }).then((result) => {
        if (result.isConfirmed) {
            // Obtener los parámetros de la URL
            var nrotimbrado = "<?php echo $_GET['nrotimbrado']; ?>";
            var nrofactura = "<?php echo $_GET['nrofactura']; ?>";
            var regimen = "<?php echo $_GET['regimen']; ?>";
            var idcomprobante = "<?php echo $_GET['idcomprobante']; ?>";
            var idempresa = "<?php echo $_GET['idempresa']; ?>";
            
            // Enviar los datos al controlador a través de AJAX
            $.ajax({
                url: '../../controllers/venta/control.updateventa.php',
                type: 'POST',
                data: {
                    nrotimbrado: nrotimbrado,
                    nrofactura: nrofactura,
                    regimen: regimen,
                    idcomprobante: idcomprobante,
                    idempresa: idempresa
                },
                success: function(response) {
                   
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Ocurrió un problema al procesar la solicitud'
                    });
                }
            });
        }
    });
});
</script>
<script>
    document.getElementById('agregarProductoForm').addEventListener('submit', function (event) {
        const descripcion = document.getElementById('descripcion').value.trim();
        
        // Verifica si la descripción está vacía
        if (descripcion === '') {
            event.preventDefault(); // Evita que el formulario se envíe
            
            // Muestra el mensaje de error con SweetAlert
            Swal.fire({
                icon: 'error',
                
                text: 'Por favor, ingrese codigo y luego enter.',
                confirmButtonText: 'Aceptar'
            }).then(() => {
                // Recarga la página al cerrar el mensaje
                window.location.reload();
            });
        }
    });
</script>
<script>
function eliminarVenta(nrotimbrado, regimen, nrofactura, idcomprobante) {
    Swal.fire({
        title: '¿Borrar Venta?',
        text: "¡No podrás revertir esto!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'deleteventacabecera.php',
                type: 'GET',
                data: {
                    nrotimbrado: nrotimbrado,
                    regimen: regimen,
                    nrofactura: nrofactura,
                    idcomprobante: idcomprobante
                },
                success: function(response) {
                    window.location.href = 'viewventas.php';
                },
                error: function() {
                    Swal.fire(
                        'Error',
                        'Ocurrió un error al procesar la solicitud.',
                        'error'
                    );
                }
            });
        }
    });
}
</script>

</body>
</html>
