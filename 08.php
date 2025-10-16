<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Registrar Justificativos de Alumnos – SB Admin 2</title>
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
            <h1 class="h4 mb-0 text-gray-800">Registrar Justificativos de Alumnos</h1>
            <div class="btn-group">
              <button class="btn btn-outline-secondary btn-sm">Nuevo justificativo</button>
              <button class="btn btn-primary btn-sm">Guardar</button>
            </div>
          </div>

          <!-- Formulario cargar justificativo -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Cargar justificativo</h6>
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
                    <label>Fecha de inasistencia</label>
                    <input type="date" class="form-control">
                  </div>
                  <div class="form-group col-md-4">
                    <label>Asignatura</label>
                    <select class="form-control">
                      <option>Algoritmos</option>
                      <option>Base de Datos I</option>
                    </select>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label>Archivo justificativo</label>
                    <input type="file" class="form-control-file">
                  </div>
                  <div class="form-group col-md-6">
                    <label>Motivo</label>
                    <input type="text" class="form-control" placeholder="Ej: Certificado médico">
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-4">
                    <label>Estado</label>
                    <select class="form-control">
                      <option>Pendiente</option>
                      <option>Aprobado</option>
                      <option>Rechazado</option>
                    </select>
                  </div>
                  <div class="form-group col-md-8">
                    <label>Observaciones</label>
                    <input type="text" class="form-control" placeholder="Comentario del revisor">
                  </div>
                </div>
                <button type="button" class="btn btn-primary">Registrar justificativo</button>
              </form>
            </div>
          </div>

          <!-- Tabla de justificativos -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Justificativos registrados</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered table-sm">
                  <thead class="thead-light">
                    <tr>
                      <th>Alumno</th>
                      <th>Fecha</th>
                      <th>Asignatura</th>
                      <th>Motivo</th>
                      <th>Archivo</th>
                      <th>Estado</th>
                      <th>Observaciones</th>
                      <th>Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Juan González</td>
                      <td>2025-08-25</td>
                      <td>Algoritmos</td>
                      <td>Certificado médico</td>
                      <td><a href="#">Ver archivo</a></td>
                      <td><span class="badge badge-warning">Pendiente</span></td>
                      <td>-</td>
                      <td>
                        <button class="btn btn-sm btn-outline-secondary">Revisar</button>
                        <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                      </td>
                    </tr>
                    <tr>
                      <td>Ana López</td>
                      <td>2025-08-20</td>
                      <td>Base de Datos I</td>
                      <td>Permiso familiar</td>
                      <td><a href="#">Ver archivo</a></td>
                      <td><span class="badge badge-success">Aprobado</span></td>
                      <td>Validado</td>
                      <td>
                        <button class="btn btn-sm btn-outline-secondary">Revisar</button>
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
