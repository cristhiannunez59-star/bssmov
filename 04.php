<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Requisitos de Inscripción – SB Admin 2</title>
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
            <h1 class="h4 mb-0 text-gray-800">Requisitos de Inscripción</h1>
            <div class="btn-group">
              <button class="btn btn-outline-secondary btn-sm">Nuevo requisito</button>
              <button class="btn btn-primary btn-sm">Guardar</button>
            </div>
          </div>

          <!-- Filtros -->
          <div class="card shadow mb-4">
            <div class="card-body">
              <form>
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label>Carrera / Programa</label>
                    <select class="form-control">
                      <option>Informática</option>
                      <option>Administración</option>
                    </select>
                  </div>
                  <div class="form-group col-md-6">
                    <label>Plan de Estudio</label>
                    <select class="form-control">
                      <option>Plan 2025</option>
                      <option>Plan 2024</option>
                    </select>
                  </div>
                </div>
              </form>
            </div>
          </div>

          <!-- Formulario agregar requisito -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Agregar requisito</h6>
            </div>
            <div class="card-body">
              <form>
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label>Nombre del requisito</label>
                    <input type="text" class="form-control" placeholder="Cédula de Identidad">
                  </div>
                  <div class="form-group col-md-3">
                    <label>Obligatorio</label>
                    <select class="form-control">
                      <option>Sí</option>
                      <option>No</option>
                    </select>
                  </div>
                  <div class="form-group col-md-3">
                    <label>Formato</label>
                    <select class="form-control">
                      <option>PDF</option>
                      <option>Imagen</option>
                      <option>Documento físico</option>
                    </select>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label>Vencimiento</label>
                    <input type="date" class="form-control">
                  </div>
                  <div class="form-group col-md-6">
                    <label>Observaciones</label>
                    <input type="text" class="form-control" placeholder="Ej: válido hasta 3 meses antes">
                  </div>
                </div>
                <button type="button" class="btn btn-primary">Agregar requisito</button>
              </form>
            </div>
          </div>

          <!-- Tabla de requisitos -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Requisitos definidos</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered table-sm">
                  <thead class="thead-light">
                    <tr>
                      <th>Requisito</th>
                      <th>Obligatorio</th>
                      <th>Formato</th>
                      <th>Vencimiento</th>
                      <th>Observaciones</th>
                      <th>Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Cédula de Identidad</td>
                      <td>Sí</td>
                      <td>Imagen</td>
                      <td>-</td>
                      <td>Ambos lados</td>
                      <td>
                        <button class="btn btn-sm btn-outline-secondary">Editar</button>
                        <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                      </td>
                    </tr>
                    <tr>
                      <td>Título de Bachillerato</td>
                      <td>Sí</td>
                      <td>PDF</td>
                      <td>-</td>
                      <td>Escaneado legible</td>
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
