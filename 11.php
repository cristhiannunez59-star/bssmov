<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Registrar Calificación de Procesos y Trabajos Finales – SB Admin 2</title>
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
            <h1 class="h4 mb-0 text-gray-800">Registrar Calificación de Procesos y Trabajos Finales</h1>
            <div class="btn-group">
              <button class="btn btn-outline-secondary btn-sm">Nuevo registro</button>
              <button class="btn btn-primary btn-sm">Guardar</button>
            </div>
          </div>

          <!-- Formulario calificación -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Cargar calificación</h6>
            </div>
            <div class="card-body">
              <form>
                <div class="form-row">
                  <div class="form-group col-md-3">
                    <label>Alumno</label>
                    <select class="form-control">
                      <option>Juan González</option>
                      <option>Ana López</option>
                    </select>
                  </div>
                  <div class="form-group col-md-3">
                    <label>Asignatura / Proyecto</label>
                    <select class="form-control">
                      <option>Trabajo Final – Algoritmos</option>
                      <option>Proyecto – Base de Datos</option>
                    </select>
                  </div>
                  <div class="form-group col-md-2">
                    <label>Fecha</label>
                    <input type="date" class="form-control">
                  </div>
                  <div class="form-group col-md-2">
                    <label>Nota</label>
                    <input type="number" class="form-control" min="1" max="100">
                  </div>
                  <div class="form-group col-md-2">
                    <label>Estado</label>
                    <select class="form-control">
                      <option>Aprobado</option>
                      <option>Reprobado</option>
                    </select>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-12">
                    <label>Observaciones</label>
                    <textarea class="form-control" rows="2" placeholder="Comentarios del docente"></textarea>
                  </div>
                </div>
                <button type="button" class="btn btn-primary">Registrar calificación</button>
              </form>
            </div>
          </div>

          <!-- Tabla calificaciones -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Calificaciones registradas</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered table-sm">
                  <thead class="thead-light">
                    <tr>
                      <th>Alumno</th>
                      <th>Asignatura / Proyecto</th>
                      <th>Fecha</th>
                      <th>Nota</th>
                      <th>Estado</th>
                      <th>Observaciones</th>
                      <th>Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Juan González</td>
                      <td>Trabajo Final – Algoritmos</td>
                      <td>2025-08-20</td>
                      <td>85</td>
                      <td><span class="badge badge-success">Aprobado</span></td>
                      <td>Buen desempeño</td>
                      <td>
                        <button class="btn btn-sm btn-outline-secondary">Editar</button>
                        <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                      </td>
                    </tr>
                    <tr>
                      <td>Ana López</td>
                      <td>Proyecto – Base de Datos</td>
                      <td>2025-08-18</td>
                      <td>60</td>
                      <td><span class="badge badge-danger">Reprobado</span></td>
                      <td>No cumplió con los requisitos</td>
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
