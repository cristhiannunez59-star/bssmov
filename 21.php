<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Registrar Pago a Docentes – SB Admin 2</title>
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
            <h1 class="h4 mb-0 text-gray-800">Registrar Pago a Docentes</h1>
            <div class="btn-group">
              <button class="btn btn-outline-secondary btn-sm">Nuevo pago</button>
              <button class="btn btn-primary btn-sm">Guardar</button>
            </div>
          </div>

          <!-- Formulario Pago -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Datos del Pago</h6>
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
                    <label>Concepto</label>
                    <select class="form-control">
                      <option>Salario mensual</option>
                      <option>Pago por clase</option>
                      <option>Examen</option>
                      <option>Extra</option>
                    </select>
                  </div>
                  <div class="form-group col-md-4">
                    <label>Monto (Gs.)</label>
                    <input type="number" class="form-control" placeholder="0">
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-3">
                    <label>Fecha de pago</label>
                    <input type="date" class="form-control">
                  </div>
                  <div class="form-group col-md-3">
                    <label>Método</label>
                    <select class="form-control">
                      <option>Efectivo</option>
                      <option>Transferencia</option>
                      <option>Cheque</option>
                    </select>
                  </div>
                  <div class="form-group col-md-6">
                    <label>Observaciones</label>
                    <input type="text" class="form-control" placeholder="Ej: pago de horas extras">
                  </div>
                </div>
                <button type="button" class="btn btn-primary">Registrar Pago</button>
              </form>
            </div>
          </div>

          <!-- Tabla Pagos -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Pagos Registrados</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered table-sm">
                  <thead class="thead-light">
                    <tr>
                      <th>Docente</th>
                      <th>Concepto</th>
                      <th>Monto</th>
                      <th>Fecha</th>
                      <th>Método</th>
                      <th>Observaciones</th>
                      <th>Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Prof. Juan Vera</td>
                      <td>Salario mensual</td>
                      <td>6.000.000</td>
                      <td>2025-08-28</td>
                      <td>Transferencia</td>
                      <td>Pago correspondiente a agosto</td>
                      <td>
                        <button class="btn btn-sm btn-outline-info">Imprimir</button>
                        <button class="btn btn-sm btn-outline-secondary">Editar</button>
                        <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                      </td>
                    </tr>
                    <tr>
                      <td>Lic. Ana López</td>
                      <td>Pago por clase</td>
                      <td>1.200.000</td>
                      <td>2025-08-25</td>
                      <td>Efectivo</td>
                      <td>3 clases extra</td>
                      <td>
                        <button class="btn btn-sm btn-outline-info">Imprimir</button>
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
