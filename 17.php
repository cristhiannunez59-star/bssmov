<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Generar Cobros de Aranceles – SB Admin 2</title>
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
            <h1 class="h4 mb-0 text-gray-800">Generar Cobros de Aranceles</h1>
            <div class="btn-group">
              <button class="btn btn-outline-secondary btn-sm">Nuevo cobro</button>
              <button class="btn btn-primary btn-sm">Guardar</button>
            </div>
          </div>

          <!-- Formulario Cobros -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Datos del Cobro</h6>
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
                    <label>Concepto</label>
                    <select class="form-control">
                      <option>Matrícula</option>
                      <option>Mensualidad</option>
                      <option>Examen</option>
                    </select>
                  </div>
                  <div class="form-group col-md-4">
                    <label>Monto (Gs.)</label>
                    <input type="number" class="form-control" placeholder="0">
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-3">
                    <label>Fecha de emisión</label>
                    <input type="date" class="form-control">
                  </div>
                  <div class="form-group col-md-3">
                    <label>Fecha de vencimiento</label>
                    <input type="date" class="form-control">
                  </div>
                  <div class="form-group col-md-3">
                    <label>Estado</label>
                    <select class="form-control">
                      <option>Pendiente</option>
                      <option>Pagado</option>
                      <option>Vencido</option>
                    </select>
                  </div>
                  <div class="form-group col-md-3">
                    <label>Método de pago</label>
                    <select class="form-control">
                      <option>Efectivo</option>
                      <option>Transferencia</option>
                      <option>Tarjeta</option>
                    </select>
                  </div>
                </div>
                <button type="button" class="btn btn-primary">Generar Cobro</button>
              </form>
            </div>
          </div>

          <!-- Tabla Cobros -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Cobros Generados</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered table-sm">
                  <thead class="thead-light">
                    <tr>
                      <th>Alumno</th>
                      <th>Concepto</th>
                      <th>Monto</th>
                      <th>Emisión</th>
                      <th>Vencimiento</th>
                      <th>Estado</th>
                      <th>Método</th>
                      <th>Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Juan González</td>
                      <td>Mensualidad</td>
                      <td>500.000</td>
                      <td>2025-08-01</td>
                      <td>2025-08-10</td>
                      <td><span class="badge badge-warning">Pendiente</span></td>
                      <td>-</td>
                      <td>
                        <button class="btn btn-sm btn-outline-success">Registrar pago</button>
                        <button class="btn btn-sm btn-outline-info">Imprimir</button>
                        <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                      </td>
                    </tr>
                    <tr>
                      <td>Ana López</td>
                      <td>Matrícula</td>
                      <td>700.000</td>
                      <td>2025-02-15</td>
                      <td>2025-02-20</td>
                      <td><span class="badge badge-success">Pagado</span></td>
                      <td>Transferencia</td>
                      <td>
                        <button class="btn btn-sm btn-outline-info">Imprimir</button>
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