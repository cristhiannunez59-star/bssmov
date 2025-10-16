<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Registrar Postulantes – SB Admin 2</title>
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
            <h1 class="h4 mb-0 text-gray-800">Registrar Postulantes</h1>
            <div class="btn-group">
              <button class="btn btn-outline-secondary btn-sm">Nuevo postulante</button>
              <button class="btn btn-primary btn-sm">Guardar</button>
            </div>
          </div>

          <!-- Formulario Postulante -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Datos del Postulante</h6>
            </div>
            <div class="card-body">
              <form>
                <div class="form-row">
                  <div class="form-group col-md-4">
                    <label>Nombres</label>
                    <input type="text" class="form-control" placeholder="Juan Carlos">
                  </div>
                  <div class="form-group col-md-4">
                    <label>Apellidos</label>
                    <input type="text" class="form-control" placeholder="González Pérez">
                  </div>
                  <div class="form-group col-md-4">
                    <label>Cédula / Documento</label>
                    <input type="text" class="form-control" placeholder="1234567">
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-4">
                    <label>Correo electrónico</label>
                    <input type="email" class="form-control" placeholder="correo@ejemplo.com">
                  </div>
                  <div class="form-group col-md-4">
                    <label>Teléfono</label>
                    <input type="text" class="form-control" placeholder="0991 123 456">
                  </div>
                  <div class="form-group col-md-4">
                    <label>Fecha de postulación</label>
                    <input type="date" class="form-control">
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label>Carrera a la que aplica</label>
                    <select class="form-control">
                      <option>Informática</option>
                      <option>Administración</option>
                      <option>Contabilidad</option>
                    </select>
                  </div>
                  <div class="form-group col-md-6">
                    <label>Estado</label>
                    <select class="form-control">
                      <option>Pendiente</option>
                      <option>Aceptado</option>
                      <option>Rechazado</option>
                    </select>
                  </div>
                </div>
                <button type="button" class="btn btn-primary">Registrar Postulante</button>
              </form>
            </div>
          </div>

          <!-- Tabla de Postulantes -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Listado de Postulantes</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered table-sm">
                  <thead class="thead-light">
                    <tr>
                      <th>Nombre</th>
                      <th>Cédula</th>
                      <th>Correo</th>
                      <th>Carrera</th>
                      <th>Fecha Postulación</th>
                      <th>Estado</th>
                      <th>Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Juan González</td>
                      <td>1234567</td>
                      <td>juan@mail.com</td>
                      <td>Informática</td>
                      <td>2025-08-28</td>
                      <td><span class="badge badge-warning">Pendiente</span></td>
                      <td>
                        <button class="btn btn-sm btn-outline-secondary">Editar</button>
                        <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                      </td>
                    </tr>
                    <tr>
                      <td>Ana López</td>
                      <td>7654321</td>
                      <td>ana@mail.com</td>
                      <td>Administración</td>
                      <td>2025-08-20</td>
                      <td><span class="badge badge-success">Aceptado</span></td>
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
