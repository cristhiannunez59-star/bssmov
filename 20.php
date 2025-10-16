<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Registrar Reemplazantes por Área – SB Admin 2</title>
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
            <h1 class="h4 mb-0 text-gray-800">Registrar Reemplazantes por Área</h1>
            <div class="btn-group">
              <button class="btn btn-outline-secondary btn-sm">Nuevo reemplazo</button>
              <button class="btn btn-primary btn-sm">Guardar</button>
            </div>
          </div>

          <!-- Formulario Reemplazo -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Cargar Reemplazo</h6>
            </div>
            <div class="card-body">
              <form>
                <div class="form-row">
                  <div class="form-group col-md-3">
                    <label>Área</label>
                    <select class="form-control">
                      <option>Informática</option>
                      <option>Administración</option>
                      <option>Contabilidad</option>
                    </select>
                  </div>
                  <div class="form-group col-md-3">
                    <label>Docente Titular</label>
                    <select class="form-control">
                      <option>Prof. Juan Vera</option>
                      <option>Lic. Ana López</option>
                    </select>
                  </div>
                  <div class="form-group col-md-3">
                    <label>Docente Reemplazante</label>
                    <select class="form-control">
                      <option>Prof. Carlos Ramírez</option>
                      <option>Lic. Marta Pérez</option>
                    </select>
                  </div>
                  <div class="form-group col-md-1">
                    <label>Desde</label>
                    <input type="date" class="form-control">
                  </div>
                  <div class="form-group col-md-1">
                    <label>Hasta</label>
                    <input type="date" class="form-control">
                  </div>
                  <div class="form-group col-md-1">
                    <label>Estado</label>
                    <select class="form-control">
                      <option>Activo</option>
                      <option>Finalizado</option>
                    </select>
                  </div>
                </div>
                <button type="button" class="btn btn-primary">Registrar Reemplazo</button>
              </form>
            </div>
          </div>

          <!-- Tabla Reemplazos -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Reemplazos Registrados</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered table-sm">
                  <thead class="thead-light">
                    <tr>
                      <th>Área</th>
                      <th>Titular</th>
                      <th>Reemplazante</th>
                      <th>Desde</th>
                      <th>Hasta</th>
                      <th>Estado</th>
                      <th>Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Informática</td>
                      <td>Prof. Juan Vera</td>
                      <td>Prof. Carlos Ramírez</td>
                      <td>2025-08-01</td>
                      <td>2025-08-15</td>
                      <td><span class="badge badge-success">Activo</span></td>
                      <td>
                        <button class="btn btn-sm btn-outline-secondary">Editar</button>
                        <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                      </td>
                    </tr>
                    <tr>
                      <td>Administración</td>
                      <td>Lic. Ana López</td>
                      <td>Lic. Marta Pérez</td>
                      <td>2025-07-10</td>
                      <td>2025-07-30</td>
                      <td><span class="badge badge-secondary">Finalizado</span></td>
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