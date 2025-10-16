<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Gestionar e Imprimir Contrato de Docentes – SB Admin 2</title>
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
            <h1 class="h4 mb-0 text-gray-800">Gestionar e Imprimir Contrato de Docentes</h1>
            <div class="btn-group">
              <button class="btn btn-outline-secondary btn-sm">Nuevo contrato</button>
              <button class="btn btn-outline-secondary btn-sm">Imprimir</button>
              <button class="btn btn-primary btn-sm">Guardar</button>
            </div>
          </div>

          <!-- Formulario Contrato -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Datos del Contrato</h6>
            </div>
            <div class="card-body">
              <form>
                <div class="form-row">
                  <div class="form-group col-md-4">
                    <label>Docente</label>
                    <select class="form-control">
                      <option>Prof. Juan Vera</option>
                      <option>Lic. Ana López</option>
                    </select>
                  </div>
                  <div class="form-group col-md-4">
                    <label>Tipo de Contrato</label>
                    <select class="form-control">
                      <option>Tiempo completo</option>
                      <option>Medio tiempo</option>
                      <option>Por horas</option>
                    </select>
                  </div>
                  <div class="form-group col-md-2">
                    <label>Fecha Inicio</label>
                    <input type="date" class="form-control">
                  </div>
                  <div class="form-group col-md-2">
                    <label>Fecha Fin</label>
                    <input type="date" class="form-control">
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-3">
                    <label>Salario</label>
                    <input type="number" class="form-control" placeholder="Monto en Gs.">
                  </div>
                  <div class="form-group col-md-5">
                    <label>Asignatura / Área</label>
                    <input type="text" class="form-control" placeholder="Ej: Base de Datos I">
                  </div>
                  <div class="form-group col-md-4">
                    <label>Archivo Contrato</label>
                    <input type="file" class="form-control-file">
                  </div>
                </div>
                <button type="button" class="btn btn-primary">Registrar Contrato</button>
              </form>
            </div>
          </div>

          <!-- Tabla Contratos -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Contratos Registrados</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered table-sm">
                  <thead class="thead-light">
                    <tr>
                      <th>Docente</th>
                      <th>Tipo</th>
                      <th>Fecha Inicio</th>
                      <th>Fecha Fin</th>
                      <th>Salario</th>
                      <th>Área</th>
                      <th>Archivo</th>
                      <th>Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Prof. Juan Vera</td>
                      <td>Tiempo completo</td>
                      <td>2025-02-01</td>
                      <td>2025-12-15</td>
                      <td>6.000.000 Gs.</td>
                      <td>Algoritmos</td>
                      <td><a href="#">Ver</a></td>
                      <td>
                        <button class="btn btn-sm btn-outline-secondary">Editar</button>
                        <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                        <button class="btn btn-sm btn-outline-info">Imprimir</button>
                      </td>
                    </tr>
                    <tr>
                      <td>Lic. Ana López</td>
                      <td>Por horas</td>
                      <td>2025-03-01</td>
                      <td>2025-11-30</td>
                      <td>120.000 Gs./hora</td>
                      <td>Base de Datos I</td>
                      <td>-</td>
                      <td>
                        <button class="btn btn-sm btn-outline-secondary">Editar</button>
                        <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                        <button class="btn btn-sm btn-outline-info">Imprimir</button>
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
