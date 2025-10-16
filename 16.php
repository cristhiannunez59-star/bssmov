<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Generar Cronograma Académico – SB Admin 2</title>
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
            <h1 class="h4 mb-0 text-gray-800">Generar Cronograma Académico</h1>
            <div class="btn-group">
              <button class="btn btn-outline-secondary btn-sm">Nuevo evento</button>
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
                    <label>Curso</label>
                    <select class="form-control">
                      <option>1° Año</option>
                      <option>2° Año</option>
                    </select>
                  </div>
                  <div class="form-group col-md-3">
                    <label>Vista</label>
                    <select class="form-control">
                      <option>Tabla</option>
                      <option>Calendario</option>
                    </select>
                  </div>
                </div>
              </form>
            </div>
          </div>

          <!-- Formulario agregar evento -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Agregar Evento al Cronograma</h6>
            </div>
            <div class="card-body">
              <form>
                <div class="form-row">
                  <div class="form-group col-md-4">
                    <label>Nombre del Evento</label>
                    <input type="text" class="form-control" placeholder="Inicio de clases">
                  </div>
                  <div class="form-group col-md-2">
                    <label>Fecha</label>
                    <input type="date" class="form-control">
                  </div>
                  <div class="form-group col-md-2">
                    <label>Hora</label>
                    <input type="time" class="form-control">
                  </div>
                  <div class="form-group col-md-4">
                    <label>Descripción</label>
                    <input type="text" class="form-control" placeholder="Detalle del evento">
                  </div>
                </div>
                <button type="button" class="btn btn-primary">Agregar al cronograma</button>
              </form>
            </div>
          </div>

          <!-- Tabla de cronograma -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Eventos del Cronograma</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered table-sm">
                  <thead class="thead-light">
                    <tr>
                      <th>Evento</th>
                      <th>Fecha</th>
                      <th>Hora</th>
                      <th>Descripción</th>
                      <th>Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Inicio de Clases</td>
                      <td>2025-03-01</td>
                      <td>08:00</td>
                      <td>Bienvenida a los alumnos</td>
                      <td>
                        <button class="btn btn-sm btn-outline-secondary">Editar</button>
                        <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                      </td>
                    </tr>
                    <tr>
                      <td>Examen Parcial</td>
                      <td>2025-05-15</td>
                      <td>09:00</td>
                      <td>Evaluación del primer bloque</td>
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
