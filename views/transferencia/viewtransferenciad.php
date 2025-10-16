<?php
$id = $_GET['id'];
$idempresa = $_GET['idempresa'];
$idusuario = $_GET['idusuario'];
require_once '../../models/classInventario.php';
$consulta = new Inventario();
$transferenciadetalle = $consulta->obtenerprodtransf($id);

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
                    <div class="col-12 col-sm-8 col-md-8 col-lg-6 ml-0 pl-0 d-flex align-items-center gap-2">
                        <input type="number" id="barra" class="form-control form-control-sm" 
                            placeholder="Producto Nro..." aria-label="Search" autofocus
                            oninput="if(this.value.length > 20) this.value = this.value.slice(0, 20)">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#segundoModal"
                            style="height: 40px; padding: 0 14px; font-size: 1.1rem;">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>


                    <div class="d-flex justify-content-end gap-2">
                        <button class="btn btn-outline-danger btn-sm" id="btn-cancelar" style="background-color: white; border: 2px solid #dc3545;">
                            <i class="fas fa-times" style="color: #dc3545; font-size: 28px;"></i>
                        </button>
                        <button class="btn btn-outline-success btn-sm" id="btn-imprimir" style="background-color: white; border: 2px solid #28a745;">
                            <i class="fas fa-check" style="color: #28a745; font-size: 28px;"></i>
                        </button>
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
                        </tr>
                        </thead>
                        <tbody>
                            <?php foreach($transferenciadetalle as $fila): ?>
                                <tr class="small">
                                    <td><?php echo htmlspecialchars($fila['ID_PRODUCTO']); ?></td>
                                    <td><?php echo htmlspecialchars(utf8_encode($fila['DESCRIPCION'])); ?></td>
                                    <td><?php echo htmlspecialchars($fila['CANTIDAD']); ?></td>
                                    <td>
                                        <button type="button"
                                                class="btn btn-danger btn-sm deleteBtn"
                                                data-id="<?php echo htmlspecialchars($fila['ID_BODEGA_OPERACION_D']); ?>">
                                            <i class="fas fa-trash-alt"></i>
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
</div>

<!-- Modal -->
<div class="modal fade" id="modalProducto" tabindex="-1" aria-labelledby="modalProductoLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow-lg rounded-3">
      <div class="modal-header bg-primary text-white rounded-top">
        <h5 class="modal-title" id="modalProductoLabel">🧾 Detalle del Producto</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body px-4 pt-3">
        <div class="row mb-3">
          <div class="col-4">
            <label for="modalCodigo" class="form-label small mb-1">Código</label>
            <input type="text" name="modalCodigo" id="modalCodigo" class="form-control form-control-sm" readonly>
          </div>
          <div class="col-8">
            <label for="cantidad" class="form-label small mb-1">Cantidad</label>
            <input type="text" name="cantidad" id="cantidad" class="form-control form-control-sm">
          </div>
        </div>

        <div class="mb-3">
          <label for="modalNombre" class="form-label small mb-1">Descripción</label>
          <input type="text" name="modalNombre" id="modalNombre" class="form-control form-control-sm" readonly>
        </div>

        <!-- Inputs ocultos -->
        <input type="hidden" id="idempresa" value="<?php echo $idempresa ?>">  
        <input type="hidden" id="id" value="<?php echo $id ?>"> 
        <input type="hidden" id="idusuario" value="<?php echo $idusuario ?>"> 
      </div>
      <div class="modal-footer justify-content-end px-4 pb-3">
        <button type="button" class="btn btn-outline-danger rounded-pill px-3" data-bs-dismiss="modal">
          <i class="fas fa-times me-1"></i> Cancelar
        </button>
        <button type="button" class="btn btn-success rounded-pill px-3" id="btnGuardar">
          <i class="fas fa-save me-1"></i> Guardar
        </button>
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
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.getElementById('btn-imprimir').addEventListener('click', function () {
        Swal.fire({
            title: '¿Imprimir?',
          
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, Imprimir',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                const id = <?php echo json_encode($_GET['id']); ?>;
                const idempresa = <?php echo json_encode($_GET['idempresa']); ?>;
                const idusuario = <?php echo json_encode($_GET['idusuario']); ?>;

                fetch(`imprimirticket.php?id=${id}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Abrir RawBT con el contenido del ticket
                            window.location.href = "rawbt:" + encodeURIComponent(data.ticket);

                            // Redirigir después de imprimir
                            setTimeout(() => {
                                window.location.href = `../dashboard.php?idempresa=${idempresa}&idusuario=${idusuario}`;
                            }, 3000);
                        } else {
                            Swal.fire('Error', 'No se pudo generar el ticket.', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire('Error', 'Ocurrió un error al generar el ticket.', 'error');
                    });
            }
        });
    });
</script>


  <script>
document.querySelectorAll('.deleteBtn').forEach(button => {
    button.addEventListener('click', function () {
        const idDetalle = this.getAttribute('data-id');

        Swal.fire({
            title: '¿Eliminar item?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí',
            cancelButtonText: 'No'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('../../controllers/transferencia/controldeletetransferenciad.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: new URLSearchParams({ id: idDetalle })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload(); // ✅ Solo recarga si fue exitoso
                    } else {
                        Swal.fire('Error', data.message || 'No se pudo eliminar.', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire('Error', 'Ocurrió un error al eliminar.', 'error');
                });
            }
        });
    });
});
</script>


  <script>
document.getElementById('btn-cancelar').addEventListener('click', function () {
    const urlParams = new URLSearchParams(window.location.search);
    const id = urlParams.get('id');
    const idempresa = urlParams.get('idempresa');
    const idusuario = urlParams.get('idusuario');

    Swal.fire({
        title: '¿Desea cancelar la transferencia?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí',
        cancelButtonText: 'No',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('../../controllers/transferencia/controldeletetransferencia.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: `id=${encodeURIComponent(id)}`
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Redirigir al dashboard con los parámetros
                    window.location.href = `../dashboard.php?idempresa=${idempresa}&idusuario=${idusuario}`;
                } else {
                    Swal.fire('Error', data.message || 'No se pudo cancelar.', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error', 'Ocurrió un problema al cancelar.', 'error');
            });
        }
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

        var idproducto = $(this).data('idproducto');
        var descripcion = $(this).data('descripcion');
        var barra = $(this).data('barra');

        $('#segundoModal').modal('hide');

        // Establecer el valor del input
        $('#barra').val(idproducto).focus();

        // Simular el evento Enter en el campo #barra
        var e = jQuery.Event("keyup");  // Crear el evento keyup
        e.keyCode = 13;  // Código de tecla Enter
        $('#barra').trigger(e);  // Disparar el evento
    });

    // Acción cuando se presiona Enter en el campo #barra
    $('#barra').on('keyup', function(event) {
        if (event.keyCode === 13) {
            event.preventDefault();

            let codigoBarras = this.value.trim();

            if (codigoBarras === "") {
                Swal.fire({
                    icon: 'warning',
                    title: 'Campo vacío',
                    text: 'Por favor, ingrese un código de barras válido.'
                });
                return;
            }

            let formData = new URLSearchParams();
            formData.append("barra", codigoBarras);

            fetch("../../controllers/transferencia/controlobtenerproducto.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: formData.toString()
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById("modalCodigo").value = data.codigo;
                    document.getElementById("modalNombre").value = data.nombre;

                    let myModal = new bootstrap.Modal(document.getElementById("modalProducto"));
                    myModal.show();

                    setTimeout(() => { document.getElementById("cantidad").focus(); }, 500);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Producto no encontrado',
                        text: 'No se encontró el producto.'
                    }).then(() => {
                        location.reload();
                    });
                }
            })
            .catch(error => {
                console.error("Error:", error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error en la solicitud',
                    text: 'Hubo un problema al consultar los datos.'
                });
            });
        }
    });
});
</script>

<script>
document.getElementById("modalProducto").addEventListener("keydown", function(event) {
    if (event.key === "Enter") {
        event.preventDefault(); // Evita que se envíe el formulario si lo hubiera
        document.getElementById("btnGuardar").click(); // Simula el clic
    }
});
</script>
<script>
    document.getElementById("btnGuardar").addEventListener("click", function() {
    let codigo = document.getElementById("modalCodigo").value;
    let nombre = document.getElementById("modalNombre").value;
    let cantidad = document.getElementById("cantidad").value;
    let idempresa = document.getElementById("idempresa").value;
    let id = document.getElementById("id").value;
    let idusuario = document.getElementById("idusuario").value;

    if (cantidad.trim() === "" || isNaN(cantidad) || cantidad <= 0) {
        return; // No hace nada si la cantidad es inválida
    }

    let formData = new URLSearchParams();
    formData.append("codigo", codigo);
    formData.append("nombre", nombre);
    formData.append("cantidad", cantidad);
    formData.append("idempresa", idempresa);
    formData.append("id", id);
    formData.append("idusuario", idusuario);

    fetch("../../controllers/transferencia/controltransferenciad.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: formData.toString()
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload(); // Recargar la página si la inserción es exitosa
        }
    })
    .catch(error => console.error("Error:", error));
});
</script>
