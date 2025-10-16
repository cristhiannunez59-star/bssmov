<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Elaborar Planilla de Calificaciones – SB Admin 2</title>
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
            <h1 class="h4 mb-0 text-gray-800">Elaborar Planilla de Calificaciones</h1>
            <div class="btn-group">
              <button class="btn btn-outline-secondary btn-sm">Nueva planilla</button>
              <button class="btn btn-primary btn-sm">Guardar</button>
            </div>
          </div>

          <!-- Filtros -->
          <div class="card shadow mb-4">
            <div class="card-body">
              <form>
                <div class="form-row">
                  <div class="form-group col-md-3">
                    <label>Carrera / Curso</label>
                    <select class="form-control">
                      <option>Informática – 2° Año</option>
                      <option>Administración – 1° Año</option>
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
                      <option>1° Parcial</option>
                      <option>2° Parcial</option>
                      <option>Examen Final</option>
                    </select>
                  </div>
                  <div class="form-group col-md-3">
                    <label>Docente</label>
                    <input type="text" class="form-control" value="Prof. Vera">
                  </div>
                </div>
              </form>
            </div>
          </div>

          <!-- Planilla de calificaciones -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Planilla de alumnos</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered table-sm">
                  <thead class="thead-light">
                    <tr>
                      <th>#</th>
                      <th>Alumno</th>
                      <th>Cédula</th>
                      <th>Nota 1</th>
                      <th>Nota 2</th>
                      <th>Nota Final</th>
                      <th>Estado</th>
                      <th>Observaciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>1</td>
                      <td>Juan González</td>
                      <td>1234567</td>
                      <td><input type="number" class="form-control form-control-sm" value="80"></td>
                      <td><input type="number" class="form-control form-control-sm" value="85"></td>
                      <td><input type="number" class="form-control form-control-sm" value="83"></td>
                      <td><span class="badge badge-success">Aprobado</span></td>
                      <td><input type="text" class="form-control form-control-sm" placeholder="-"/></td>
                    </tr>
                    <tr>
                      <td>2</td>
                      <td>Ana López</td>
                      <td>9876543</td>
                      <td><input type="number" class="form-control form-control-sm" value="55"></td>
                      <td><input type="number" class="form-control form-control-sm" value="60"></td>
                      <td><input type="number" class="form-control form-control-sm" value="58"></td>
                      <td><span class="badge badge-danger">Reprobado</span></td>
                      <td><input type="text" class="form-control form-control-sm" placeholder="Necesita reforzar"/></td>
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