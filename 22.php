<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Académico – SB Admin 2</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body id="page-top">
  <div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="dashboard.php">
        <div class="sidebar-brand-text mx-3">Sistema Académico</div>
      </a>

      <hr class="sidebar-divider">

      <!-- Gestión Académica -->
      <div class="sidebar-heading">Gestión Académica</div>
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseAcademica" aria-expanded="true" aria-controls="collapseAcademica">
          <span>Académica</span>
        </a>
        <div id="collapseAcademica" class="collapse" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="planificacion_cursos.php">Planificación Cursos y Horarios</a>
            <a class="collapse-item" href="malla_curricular.php">Malla Curricular</a>
            <a class="collapse-item" href="plan_estudio.php">Plan de Estudio Académico</a>
            <a class="collapse-item" href="requisitos_inscripcion.php">Requisitos de Inscripción</a>
            <a class="collapse-item" href="planificacion_examenes.php">Planificación de Exámenes</a>
          </div>
        </div>
      </li>

      <hr class="sidebar-divider">

      <!-- Gestión Documental -->
      <div class="sidebar-heading">Gestión Documental</div>
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseAlumnos" aria-expanded="true" aria-controls="collapseAlumnos">
          <span>Alumnos</span>
        </a>
        <div id="collapseAlumnos" class="collapse" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="inscripciones.php">Inscripciones y Ficha</a>
            <a class="collapse-item" href="asistencia_alumnos.php">Asistencia</a>
            <a class="collapse-item" href="justificativos_alumnos.php">Justificativos</a>
            <a class="collapse-item" href="sanciones_alumnos.php">Sanciones</a>
            <a class="collapse-item" href="deserciones.php">Deserciones</a>
            <a class="collapse-item" href="calificaciones_finales.php">Calificaciones Finales</a>
            <a class="collapse-item" href="planilla_calificaciones.php">Planilla de Calificaciones</a>
          </div>
        </div>
      </li>

      <hr class="sidebar-divider">

      <!-- Gestión Operativa -->
      <div class="sidebar-heading">Gestión Operativa</div>
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseDocentes" aria-expanded="true" aria-controls="collapseDocentes">
          <span>Docentes</span>
        </a>
        <div id="collapseDocentes" class="collapse" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="postulantes.php">Postulantes</a>
            <a class="collapse-item" href="contratos_docentes.php">Contratos</a>
            <a class="collapse-item" href="asistencia_docentes.php">Asistencia</a>
            <a class="collapse-item" href="justificativos_docentes.php">Justificativos</a>
            <a class="collapse-item" href="permisos_docentes.php">Permisos</a>
            <a class="collapse-item" href="reemplazantes.php">Reemplazantes</a>
            <a class="collapse-item" href="pagos_docentes.php">Pagos</a>
          </div>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseOperativo" aria-expanded="true" aria-controls="collapseOperativo">
          <span>Académico Operativo</span>
        </a>
        <div id="collapseOperativo" class="collapse" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="cronograma_academico.php">Cronograma Académico</a>
            <a class="collapse-item" href="cobros_aranceles.php">Cobros de Aranceles</a>
          </div>
        </div>
      </li>

      <hr class="sidebar-divider d-none d-md-block">
    </ul>
    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
          <span class="navbar-brand">Dashboard Académico</span>
        </nav>

        <div class="container-fluid">
          <!-- Títulos -->
          <h1 class="h3 mb-4 text-gray-800">Resumen General</h1>

          <!-- Tarjetas -->
          <div class="row">
            <div class="col-md-3 mb-4">
              <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                  <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Alumnos</div>
                  <div class="h5 mb-0 font-weight-bold text-gray-800">450</div>
                </div>
              </div>
            </div>
            <div class="col-md-3 mb-4">
              <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                  <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Postulantes Activos</div>
                  <div class="h5 mb-0 font-weight-bold text-gray-800">65</div>
                </div>
              </div>
            </div>
            <div class="col-md-3 mb-4">
              <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                  <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Docentes Activos</div>
                  <div class="h5 mb-0 font-weight-bold text-gray-800">32</div>
                </div>
              </div>
            </div>
            <div class="col-md-3 mb-4">
              <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                  <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Próximos Exámenes</div>
                  <div class="h5 mb-0 font-weight-bold text-gray-800">8</div>
                </div>
              </div>
            </div>
          </div>

          <!-- Gráficos -->
          <div class="row">
            <div class="col-lg-6 mb-4">
              <div class="card shadow mb-4">
                <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Distribución de Alumnos por Carrera</h6></div>
                <div class="card-body">
                  <canvas id="chartCarreras"></canvas>
                </div>
              </div>
            </div>
            <div class="col-lg-6 mb-4">
              <div class="card shadow mb-4">
                <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Ingresos por Aranceles</h6></div>
                <div class="card-body">
                  <canvas id="chartAranceles"></canvas>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const ctx1 = document.getElementById('chartCarreras');
    new Chart(ctx1, {
      type: 'pie',
      data: {
        labels: ['Informática', 'Administración', 'Contabilidad'],
        datasets: [{ data: [200, 150, 100], backgroundColor: ['#4e73df','#1cc88a','#36b9cc'] }]
      }
    });

    const ctx2 = document.getElementById('chartAranceles');
    new Chart(ctx2, {
      type: 'bar',
      data: {
        labels: ['Enero','Febrero','Marzo','Abril'],
        datasets: [{ label: 'Gs.', data: [12000000, 15000000, 10000000, 18000000], backgroundColor: '#f6c23e' }]
      }
    });
  </script>
</body>
</html>
