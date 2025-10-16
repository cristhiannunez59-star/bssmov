<?php
$usuario = isset($_GET['idusuario']) ? $_GET['idusuario'] : '';
$empresa = isset($_GET['id']) ? $_GET['id'] : '';
require_once '../../models/classUsuarios.php';
$consulta = new Usuarios();
$extracto = $consulta->obtenerregistros($empresa);


?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

    <title>Agro Altona</title>

    <!-- Bootstrap y SB Admin 2 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Estilos personalizados -->
    <style>
    .custom-layout {
        padding: 0 5px;
    }

    .search {
        width: 100%;
        max-width: 400px; /* achicado */
        margin-bottom: 10px;
        padding: 6px 10px; /* más flaco */
        font-size: 14px;
        border: 1px solid #ccc;
        border-radius: 5px;
        display: block;
    }

    .card {
    border-top: 1px solid #ddd;
    border-bottom: 1px solid #ddd;
    border-left: none;
    border-right: none;
    padding: 6px 8px;
    border-radius: 8px 8px; /* solo se aplica si el fondo tiene contraste */
    
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    width: 100%;
    background-color: #fff;
    background-clip: border-box;
}



    .card-info {
        flex: 1 1 70%;
    }

    .nombre {
        font-weight: bold;
        font-size: 16px;
        text-transform: uppercase;
        color: #333;
    }

    .detalle {
        font-size: 13px;
        color: #888;
    }

    
    .celular-monto {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.celular {
    font-size: 13px;
    color: #555;
    margin-right: 10px;
}

.monto {
    color: #e53935;
    font-weight: bold;
    font-size: 16px;
}
 .container, .container-fluid, .container-lg, .container-md, .container-sm, .container-xl {
    padding-left: 1rem;
    padding-right: 1rem;
}


    @media (max-width: 300px) {
        .card {
            flex-direction: column;
            align-items: flex-start;
        }

        .monto {
            align-self: flex-end;
            margin-top: 5px;
        }
    }
    .clickable-card {
    cursor: pointer;
    transition: background-color 0.2s ease;
  user-select: none;
  -webkit-user-select: none; /* Para Safari */
  -moz-user-select: none;    /* Para Firefox */
  -ms-user-select: none;     /* Para IE/Edge antiguos */
}

.clickable-card:hover {
    background-color: #f5f5f5;
}

</style>

</head>

<body class="sidebar-toggled">
    <div id="wrapper">
        <!-- Sidebar -->
       

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
   <a href="../dashboard.php?idusuario=<?= urlencode($usuario) ?>&idempresa=<?= urlencode($empresa) ?>" class="btn btn-link d-md-none rounded-circle mr-3">
  <i class="fa fa-arrow-left"></i>
</a>


         
        </nav>

                <!-- Main Content -->
                <div class="container-fluid">
                    <div class="custom-wrapper">
                     
                            <input type="text" class="search" placeholder="Buscar...">

                            <ul class="list-unstyled">
                                <?php foreach ($extracto as $row): ?>
                                    <li>
                                        <div class="card clickable-card" data-id="<?php echo $row['ID_AUTORIZACION']; ?>">
                                            <div class="card-info">
                                                <div class="nombre"><?php echo $row['TIPO']; ?></div>
                                                <div class="detalle"><?php echo $row['FECHAHORA']; ?></div>
                                               
                                                <div class="celular-monto">
                                                   <span class="celular"><?php echo utf8_encode($row['RAZONSOCIAL']); ?></span>

                                                    <span class="monto"><?php echo number_format($row['MONTO'], 0, '', '.'); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>


                      
                    </div>
                </div>
                <!-- End Main Content -->
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/js/sb-admin-2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.clickable-card').forEach(function (card) {
        card.addEventListener('click', function () {
            const idAutorizacion = this.getAttribute('data-id');

            Swal.fire({
                title: '¿Autorizar?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Aceptar',
                cancelButtonText: 'Rechazar',
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#dc3545'
            }).then((result) => {
                const parametros = new URLSearchParams({
                    usuario: "<?= $usuario ?>",
                    empresa: "<?= $empresa ?>",
                    idAutorizacion: idAutorizacion
                });

                const ruta = result.isConfirmed
                    ? '../../controllers/autorizacion/control.updateautorizacion.php'
                    : '../../controllers/autorizacion/control.updaterechazar.php';

                fetch(ruta, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: parametros
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        Swal.fire('Error', data.message || 'No se pudo actualizar', 'error')
                          .then(() => location.reload());
                    }
                })
                .catch(() => {
                    Swal.fire('Error', 'Error en la conexión', 'error')
                      .then(() => location.reload());
                });
            });
        });
    });
});
</script>



 <script>
    document.querySelector('.search').addEventListener('input', function () {
        const query = this.value.toLowerCase();
        const items = document.querySelectorAll("ul li");

        items.forEach(item => {
            const nombre = item.querySelector(".nombre")?.textContent.toLowerCase() || "";
            item.style.display = nombre.includes(query) ? 'block' : 'none';
        });
    });
    </script>

 


</body>

</html>
