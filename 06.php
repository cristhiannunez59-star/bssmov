<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Elaborar Inscripciones y Generar Ficha – SB Admin 2</title>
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
            <h1 class="h4 mb-0 text-gray-800">Elaborar Inscripciones y Generar Ficha</h1>
            <div class="btn-group">
              <button class="btn btn-outline-secondary btn-sm">Nueva inscripción</button>
              <button class="btn btn-primary btn-sm">Guardar</button>
            </div>
          </div>

          <!-- Formulario inscripción -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Datos del Alumno</h6>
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
                    <label>Fecha de nacimiento</label>
                    <input type="date" class="form-control">
                  </div>
                </div>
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
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label>Requisitos presentados</label>
                    <select multiple class="form-control">
                      <option>Cédula</option>
                      <option>Título Bachillerato</option>
                      <option>Foto carnet</option>
                    </select>
                  </div>
                  <div class="form-group col-md-6">
                    <label>Forma de pago matrícula</label>
                    <select class="form-control">
                      <option>Efectivo</option>
                      <option>Transferencia</option>
                      <option>Tarjeta</option>
                    </select>
                  </div>
                </div>
                <button type="button" class="btn btn-primary">Generar Ficha</button>
              </form>
            </div>
          </div>

          <!-- Ficha generada -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Ficha de Inscripción (Vista previa)</h6>
            </div>
            <div class="card-body">
              <div class="border p-3 bg-light">
                <h5 class="text-center">Instituto XYZ</h5>
                <p><strong>Alumno:</strong> Juan Carlos González</p>
                <p><strong>Cédula:</strong> 1234567</p>
                <p><strong>Carrera:</strong> Informática – Plan 2025</p>
                <p><strong>Fecha de inscripción:</strong> 01/03/2025</p>
                <p><strong>Requisitos entregados:</strong> Cédula, Título Bachillerato</p>
                <hr>
                <p class="text-center">Firma del alumno _____________________</p>
              </div>
            </div>
          </div>

          <!-- Tabla inscripciones -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Inscripciones registradas</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered table-sm">
                  <thead class="thead-light">
                    <tr>
                      <th>Alumno</th>
                      <th>Cédula</th>
                      <th>Carrera</th>
                      <th>Plan</th>
                      <th>Fecha</th>
                      <th>Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Juan Carlos González</td>
                      <td>1234567</td>
                      <td>Informática</td>
                      <td>2025</td>
                      <td>01/03/2025</td>
                      <td>
                        <button class="btn btn-sm btn-outline-secondary">Ver ficha</button>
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
