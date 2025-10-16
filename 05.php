<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Registrar Planificación de Exámenes – SB Admin 2</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css">
</head>
<body id="page-top">
  <div id="wrapper">
    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <div class="container-fluid">

          <!-- Encabezado -->
          <div class="d-sm-flex align-items-center justify-content-between mb-3">
            <h1 class="h4 mb-0 text-gray-800">Registrar Planificación de Exámenes</h1>
            <div class="btn-group">
              <button class="btn btn-outline-secondary btn-sm">Nuevo examen</button>
              <button class="btn btn-primary btn-sm">Guardar</button>
            </div>
          </div>

          <!-- Filtros -->
          <div class="card shadow mb-4">
            <div class="card-body">
              <form>
                <div class="form-row">
                  <div class="form-group col-md-3">
                    <label>Periodo Académico</label>
                    <select class="form-control">
                      <option>2025 – 1er Semestre</option>
                      <option>2025 – 2do Semestre</option>
                    </select>
                  </div>
                  <div class="form-group col-md-3">
                    <label>Carrera</label>
                    <select class="form-control">
                      <option>Informática</option>
                      <option>Administración</option>
                    </select>
                  </div>
                  <div class="form-group col-md-3">
                    <label>Curso / Semestre</label>
                    <select class="form-control">
                      <option>2° – Semestre A</option>
                      <option>3° – Semestre B</option>
                    </select>
                  </div>
                  <div class="form-group col-md-3">
                    <label>Tipo de examen</label>
                    <select class="form-control">
                      <option>Parcial</option>
                      <option>Final</option>
                      <option>Recuperatorio</option>
                    </select>
                  </div>
                </div>
              </form>
            </div>
          </div>

          <!-- Formulario agregar examen -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Agregar examen</h6>
            </div>
            <div class="card-body">
              <form>
                <div class="form-row">
                  <div class="form-group col-md-4">
                    <label>Asignatura</label>
                    <select class="form-control">
                      <option>Algoritmos</option>
                      <option>Base de Datos I</option>
                      <option>Ética Profesional</option>
                    </select>
                  </div>
                  <div class="form-group col-md-2">
                    <label>Fecha</label>
                    <input type="date" class="form-control">
                  </div>
                  <div class="form-group col-md-2">
                    <label>Hora inicio</label>
                    <input type="time" class="form-control">
                  </div>
                  <div class="form-group col-md-2">
                    <label>Hora fin</label>
                    <input type="time" class="form-control">
                  </div>
                  <div class="form-group col-md-2">
                    <label>Aula</label>
                    <select class="form-control">
                      <option>Aula 1</option>
                      <option>Aula 2</option>
                      <option>Lab 3</option>
                    </select>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label>Docente responsable</label>
                    <input type="text" class="form-control" placeholder="Nombre del docente">
                  </div>
                  <div class="form-group col-md-6">
                    <label>Observaciones</label>
                    <input type="text" class="form-control" placeholder="Ej: traer calculadora">
                  </div>
                </div>
                <button type="button" class="btn btn-primary">Agregar examen</button>
              </form>
            </div>
          </div>

          <!-- Tabla de exámenes -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Cronograma de Exámenes</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered table-sm">
                  <thead class="thead-light">
                    <tr>
                      <th>Asignatura</th>
                      <th>Fecha</th>
                      <th>Hora inicio</th>
                      <th>Hora fin</th>
                      <th>Aula</th>
                      <th>Docente</th>
                      <th>Tipo</th>
                      <th>Observaciones</th>
                      <th>Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Algoritmos</td>
                      <td>2025-05-10</td>
                      <td>08:00</td>
                      <td>10:00</td>
                      <td>Aula 1</td>
                      <td>Prof. Vera</td>
                      <td>Parcial</td>
                      <td>Traer laptop</td>
                      <td>
                        <button class="btn btn-sm btn-outline-secondary">Editar</button>
                        <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                      </td>
                    </tr>
                    <tr>
                      <td>Base de Datos I</td>
                      <td>2025-05-15</td>
                      <td>10:00</td>
                      <td>12:00</td>
                      <td>Lab 3</td>
                      <td>M. Benítez</td>
                      <td>Final</td>
                      <td>-</td>
                      <td>
                        <button class="btn btn-sm btn-outline-secondary">Editar</button>
                        <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>