<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Registrar Deserción de Alumnos – SB Admin 2</title>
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
            <h1 class="h4 mb-0 text-gray-800">Registrar Deserción de Alumnos</h1>
            <div class="btn-group">
              <button class="btn btn-outline-secondary btn-sm">Nueva deserción</button>
              <button class="btn btn-primary btn-sm">Guardar</button>
            </div>
          </div>

          <!-- Formulario deserción -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Cargar deserción</h6>
            </div>
            <div class="card-body">
              <form>
                <div class="form-row">
                  <div class="form-group col-md-4">
                    <label>Alumno</label>
                    <select class="form-control">
                      <option>Juan González</option>
                      <option>Ana López</option>
                    </select>
                  </div>
                  <div class="form-group col-md-4">
                    <label>Fecha de deserción</label>
                    <input type="date" class="form-control">
                  </div>
                  <div class="form-group col-md-4">
                    <label>Motivo</label>
                    <select class="form-control">
                      <option>Problemas económicos</option>
                      <option>Razones personales</option>
                      <option>Cambio de institución</option>
                      <option>Otros</option>
                    </select>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-12">
                    <label>Observaciones</label>
                    <textarea class="form-control" rows="2" placeholder="Detalle del motivo"></textarea>
                  </div>
                </div>
                <button type="button" class="btn btn-primary">Registrar deserción</button>
              </form>
            </div>
          </div>

          <!-- Tabla deserciones -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Historial de Deserciones</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered table-sm">
                  <thead class="thead-light">
                    <tr>
                      <th>Alumno</th>
                      <th>Fecha</th>
                      <th>Motivo</th>
                      <th>Observaciones</th>
                      <th>Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Juan González</td>
                      <td>2025-08-12</td>
                      <td>Problemas económicos</td>
                      <td>No pudo continuar pagando la matrícula</td>
                      <td>
                        <button class="btn btn-sm btn-outline-secondary">Editar</button>
                        <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                      </td>
                    </tr>
                    <tr>
                      <td>Ana López</td>
                      <td>2025-08-05</td>
                      <td>Cambio de institución</td>
                      <td>Transferida a otra universidad</td>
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
