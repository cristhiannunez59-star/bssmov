<?php
session_start();
$idempresa = $_GET['idempresa'];

require_once '../../models/classVentas.php';
$consulta = new Ventas();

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
  <title>SB Admin 2 - Dashboard</title>

  <link href="../../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
  <link href="../../assets/css/sb-admin-2.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

  <style>
    #imagenContainer {
      height: 60vh;
      /* O el tamaño que prefieras */
      display: flex;
      align-items: center;
      justify-content: center;
      background: #f8f9fc;
      border: 1px solid #ddd;
      border-radius: 0.25rem;
    }

    #imagenActual {
      max-height: 100%;
      display: none;
      transition: opacity 0.3s ease;
    }

    #paginador button {
      border-radius: 50%;
      width: 36px;
      height: 36px;
      padding: 0;
      font-size: 18px;
    }
  </style>
</head>

<body class="sidebar-toggled">
  <div id="feedback-bg-info">
    <div id="wrapper">
      <!-- Sidebar -->
      <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion toggled" id="accordionSidebar">
        <hr class="sidebar-divider my-0">
        <li class="nav-item active">
          <a class="nav-link" href="../dashboard.php?idempresa=<?= $idempresa; ?>&idusuario=<?= $idusuario ?>">
            <i class="fas fa-home"></i>
            <span>Inicio</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="../empresa/empresa.php?idusuario=<?= $idusuario ?>">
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
      <!-- Fin Sidebar -->

      <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
          <!-- Topbar -->
          <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
            <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
              <i class="fa fa-bars"></i>
            </button>
            <div class="text-center w-100" style="line-height: 0.4;">
             
            </div>
          </nav>
          <!-- Fin Topbar -->

          <div class="container-fluid">
            <div class="row justify-content-center">
              <div class="row align-items-center mb-3">
                <!-- Izquierda: input + botón buscar -->
                <div class="col">
                  <form id="formBusqueda" class="d-flex">
                    <input type="number" id="codigoProducto" class="form-control flex-grow-1 mr-2" placeholder="Ingrese código">
                    <button type="button" class="btn btn-primary" onclick="buscarImagen()">
                      <i class="fas fa-search"></i>
                    </button>
                  </form>
                </div>

                <!-- Derecha: botón + -->
                <div class="col-auto">
                  <button class="btn btn-outline-success" id="btn-agregar" style="background-color: white; border: 2px solid #28a745;">
                    <i class="fas fa-plus-circle" style="font-size: 22px;"></i>
                  </button>
                  <!-- Input oculto para la cámara -->
                  <input type="file" id="cameraInput" accept="image/*" capture="environment" style="display:none;">
                </div>
              </div>
            </div>
            <div id="paginador" class="d-flex justify-content-between align-items-center mt-3" style="display: none;">
              <button class="btn btn-outline-primary btn-sm" onclick="anteriorImagen()">&larr;</button>
              <span id="contador" class="text-muted small">Imagen 1 de 1</span>
              <button class="btn btn-outline-primary btn-sm" onclick="siguienteImagen()">&rarr;</button>
            </div>
            <!-- Contenedor imagen + paginador -->
            <div class="row justify-content-center">
              <div class="col-12 mt-4">
                <div class="card shadow-sm mx-auto" style="max-width: 320px;">
                  <div class="card-body p-2 text-center">
                    <div id="imagenContainer">
                      <img id="imagenActual" src="" class="img-fluid rounded" alt="Imagen de producto">
                    </div>
                    <div id="nombreImagen" class="mt-2 font-weight-bold text-dark" style="display:none;"></div>
                    <div id="mensajeError" class="text-muted small mt-2" style="display: none;">No se encontraron imágenes.</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="../../assets/vendor/jquery/jquery.min.js"></script>
  <script src="../../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../../assets/js/sb-admin-2.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  document.getElementById('codigoProducto').addEventListener('keypress', function(e) {
  if (e.key === 'Enter') {
    e.preventDefault();
    buscarImagen();
  }
});

let imagenes = [];
let nombres  = [];
let indexActual = 0;

function buscarImagen() {
  const id = document.getElementById('codigoProducto').value.trim();
  if (!id) {
    Swal.fire({ icon: 'info', title: 'Ingrese un código', text: 'Escriba el código del producto para buscar sus imágenes.' });
    return;
  }

  fetch('consultarimagen.php?id=' + encodeURIComponent(id))
    .then(response => response.json())
    .then(data => {
      const img       = document.getElementById('imagenActual');
      const mensaje   = document.getElementById('mensajeError');
      const nombreDiv = document.getElementById('nombreImagen');
      const paginador = document.getElementById('paginador');

      // Caso: producto no existe
      if (data.status === 'not_found') {
        imagenes = []; nombres = []; indexActual = 0;
        img.style.display = 'none'; img.src = '';
        nombreDiv.style.display = 'none';
        mensaje.style.display = 'block';
        mensaje.textContent = 'Producto no encontrado.';
        if (paginador) { paginador.style.display = 'none'; }
        if (document.getElementById('contador')) { document.getElementById('contador').textContent = ''; }

        Swal.fire({ icon: 'warning', title: 'Producto no encontrado' });
        return;
      }

      // Caso: producto existe (status ok)
      if (data.status === 'ok') {
        // Mostrar nombre del producto siempre
        if (data.nombreProducto) {
          nombreDiv.textContent = data.nombreProducto;
          nombreDiv.style.display = 'block';
        } else {
          nombreDiv.style.display = 'none';
        }

        imagenes = Array.isArray(data.imagenes) ? data.imagenes : [];
        nombres  = Array.isArray(data.nombres)  ? data.nombres  : [];
        indexActual = 0;

        if (imagenes.length > 0) {
          mensaje.style.display = 'none';
          mostrarImagen();
        } else {
          // Existe pero sin imágenes
          img.style.display = 'none';
          img.src = '';
          mensaje.style.display = 'block';
          mensaje.textContent = 'Este producto no tiene imágenes aún.';
          if (paginador) { paginador.style.display = 'none'; }
          if (document.getElementById('contador')) { document.getElementById('contador').textContent = ''; }
        }
        return;
      }

      // Cualquier otro estado
      imagenes = []; nombres = []; indexActual = 0;
      img.style.display = 'none'; img.src = '';
      nombreDiv.style.display = 'none';
      mensaje.style.display = 'block';
      mensaje.textContent = 'No se pudieron obtener datos.';
      if (paginador) { paginador.style.display = 'none'; }
      if (document.getElementById('contador')) { document.getElementById('contador').textContent = ''; }
    })
    .catch(err => {
      console.error('Error:', err);
      Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo consultar las imágenes.' });
    });
}


function mostrarImagen() {
  const img = document.getElementById('imagenActual');
  const nombreDiv = document.getElementById('nombreImagen'); // <-- NUEVO

  if (!imagenes.length) {
    img.style.display = 'none';
    img.src = '';
    nombreDiv.style.display = 'none'; // <-- NUEVO
    return;
  }

  img.style.opacity = 0;
  img.onload = () => {
    img.style.opacity = 1;
  };
  img.src = imagenes[indexActual] + '?t=' + Date.now();
  img.style.display = 'block';

  // Mostrar nombre si existe
  if (nombres[indexActual]) {
    nombreDiv.textContent = nombres[indexActual];
    nombreDiv.style.display = 'block';
  } else {
    nombreDiv.style.display = 'none';
  }

  const paginador = document.getElementById('paginador');
  paginador.style.display = (imagenes.length > 1) ? 'flex' : 'none';

  document.getElementById('contador').textContent = `Imagen ${indexActual + 1} de ${imagenes.length}`;
}

function siguienteImagen() {
  if (indexActual < imagenes.length - 1) {
    indexActual++;
    mostrarImagen();
  }
}

function anteriorImagen() {
  if (indexActual > 0) {
    indexActual--;
    mostrarImagen();
  }
}

function confirmarCerrarSesion() {
  Swal.fire({
    title: '¿Seguro que deseas cerrar sesión?',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Sí, cerrar sesión',
    cancelButtonText: 'Cancelar'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = 'logout.php';
    }
  });
}

// Botón + y carga de imagen
document.getElementById("btn-agregar").addEventListener("click", function(e) {
  e.preventDefault();
  var codigoProducto = document.getElementById("codigoProducto").value.replace(/^\s+|\s+$/g, '');
  if (!codigoProducto) {
    Swal.fire({
      icon: 'warning',
      title: 'Selecciona un producto',
      text: 'Debes elegir un producto antes de agregar una imagen.'
    });
    return;
  }
  document.getElementById("cameraInput").click();
});

document.getElementById("cameraInput").addEventListener("change", function(event) {
  var file = event.target.files[0];
  if (!file) return;

  var codigoProducto = document.getElementById("codigoProducto").value.replace(/^\s+|\s+$/g, '');
  if (!codigoProducto) {
    Swal.fire({
      icon: 'error',
      title: 'Error',
      text: 'No se encontró código de producto.'
    });
    return;
  }

  var formData = new FormData();
  formData.append("imagen", file);
  formData.append("codigoProducto", codigoProducto);

  var xhr = new XMLHttpRequest();
  xhr.open("POST", "subir_imagen.php", true);
  xhr.onreadystatechange = function() {
    if (xhr.readyState === 4) {
      try {
        var data = JSON.parse(xhr.responseText);
        if (data.success) {
          Swal.fire({
            icon: 'success',
            title: 'Imagen guardada',
            timer: 1500,
            showConfirmButton: false
          });
          document.getElementById("cameraInput").value = "";
          if (typeof buscarImagen === 'function') {
            buscarImagen();
          }
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: (data && data.message) ? data.message : 'No se pudo guardar.'
          });
        }
      } catch (e) {
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: 'Respuesta inválida del servidor.'
        });
      }
    }
  };
  xhr.send(formData);
});

</script>

<script>
// --- Foco SIEMPRE en #codigoProducto (inicio y tras cada SweetAlert) ---
function focusCodigo() {
  var el = document.getElementById('codigoProducto');
  if (!el) return;
  el.focus();
  // Seleccionar todo el contenido
  try { el.select(); } catch (e) {
    // fallback para móviles
    el.setSelectionRange(0, el.value.length);
  }
}

// Al cargar la página
window.addEventListener('DOMContentLoaded', focusCodigo);

// Monkey patch: cada Swal.fire(...) refoca al cerrar
(function () {
  if (!window.Swal || !Swal.fire) return;
  var _fire = Swal.fire.bind(Swal);
  Swal.fire = function () {
    return _fire.apply(Swal, arguments).then(function (res) {
      focusCodigo();
      return res;
    });
  };
})();
</script>
</body>

</html>