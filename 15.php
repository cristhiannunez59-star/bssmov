<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Registrar Asistencia de Docentes – SB Admin 2</title>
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
            <h1 class="h4 mb-0 text-gray-800">Registrar Asistencia de Docentes</h1>
            <div class="btn-group">
              <button class="btn btn-primary btn-sm">Guardar asistencia</button>
            </div>
          </div>

          <!-- Filtros -->
          <div class="card shadow mb-4">
            <div class="card-body">
              <form>
                <div class="form-row">
                  <div class="form-group col-md-3">
                    <label>Fecha</label>
                    <input type="date" class="form-control" value="2025-08-28">
                  </div>
                  <div class="form-group col-md-3">
                    <label>Área</label>
                    <select class="form-control">
                      <option>Informática</option>
                      <option>Administración</option>
                    </select>
                  </div>
                  <div class="form-group col-md-3">
                    <label>Asignatura</label>
                    <select class="form-control">
                      <option>Algoritmos</option>
                      <option>Base de Datos I</option>
                    </select>
                  </div>
                  <div class="form-group col-md-3">
                    <label>Periodo</label>
                    <select class="form-control">
                      <option>Mañana</option>
                      <option>Tarde</option>
                      <option>Noche</option>
                    </select>
                  </div>
                </div>
              </form>
            </div>
          </div>

          <!-- Tabla asistencia docentes -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Lista de docentes</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered table-sm">
                  <thead class="thead-light">
                    <tr>
                      <th>#</th>
                      <th>Docente</th>
                      <th>Asignatura</th>
                      <th>Estado</th>
                      <th>Observación</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>1</td>
                      <td>Prof. Juan Vera</td>
                      <td>Algoritmos</td>
                      <td>
                        <select class="form-control form-control-sm">
                          <option>Presente</option>
                          <option>Ausente</option>
                          <option>Justificado</option>
                        </select>
                      </td>
                      <td><input type="text" class="form-control form-control-sm" placeholder="Observación"></td>
                    </tr>
                    <tr>
                      <td>2</td>
                      <td>Lic. Ana López</td>
                      <td>Base de Datos I</td>
                      <td>
                        <select class="form-control form-control-sm">
                          <option>Presente</option>
                          <option>Ausente</option>
                          <option>Justificado</option>
                        </select>
                      </td>
                      <td><input type="text" class="form-control form-control-sm" placeholder="Observación"></td>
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