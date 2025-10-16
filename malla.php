<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Registrar Malla Curricular – SB Admin 2</title>
  <!-- Bootstrap + SB Admin 2 -->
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
            <h1 class="h4 mb-0 text-gray-800">Registrar Malla Curricular</h1>
            <div class="btn-group">
              <button class="btn btn-outline-secondary btn-sm">Nueva malla</button>
              <button class="btn btn-outline-secondary btn-sm">Exportar</button>
              <button class="btn btn-primary btn-sm">Guardar</button>
            </div>
          </div>

          <!-- Filtros -->
          <div class="card shadow mb-4">
            <div class="card-body">
              <form>
                <div class="form-row">
                  <div class="form-group col-md-4">
                    <label>Carrera / Programa</label>
                    <select class="form-control">
                      <option>Informática</option>
                      <option>Administración</option>
                      <option>Contabilidad</option>
                    </select>
                  </div>
                  <div class="form-group col-md-4">
                    <label>Versión de malla</label>
                    <select class="form-control">
                      <option>2025</option>
                      <option>2024</option>
                    </select>
                  </div>
                  <div class="form-group col-md-4">
                    <label>Estado</label>
                    <select class="form-control">
                      <option>Borrador</option>
                      <option>Activa</option>
                      <option>Archivada</option>
                    </select>
                  </div>
                </div>
              </form>
            </div>
          </div>

          <!-- Formulario agregar asignatura -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Agregar asignatura</h6>
            </div>
            <div class="card-body">
              <form>
                <div class="form-row">
                  <div class="form-group col-md-2">
                    <label>Código</label>
                    <input type="text" class="form-control" placeholder="INF101">
                  </div>
                  <div class="form-group col-md-4">
                    <label>Nombre</label>
                    <input type="text" class="form-control" placeholder="Algoritmos y Estructuras">
                  </div>
                  <div class="form-group col-md-2">
                    <label>Créditos</label>
                    <input type="number" class="form-control" value="4">
                  </div>
                  <div class="form-group col-md-2">
                    <label>Horas</label>
                    <input type="number" class="form-control" value="64">
                  </div>
                  <div class="form-group col-md-2">
                    <label>Tipo</label>
                    <select class="form-control">
                      <option>Obligatoria</option>
                      <option>Optativa</option>
                    </select>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-12">
                    <label>Prerrequisitos</label>
                    <select multiple class="form-control">
                      <option>Ninguno</option>
                      <option>Matemática Básica</option>
                      <option>Introducción a la Informática</option>
                    </select>
                    <small class="form-text text-muted">Podés seleccionar más de uno (Ctrl + clic)</small>
                  </div>
                </div>
                <button type="button" class="btn btn-primary">Agregar a la malla</button>
              </form>
            </div>
          </div>

          <!-- Tabla de asignaturas -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Asignaturas de la malla</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered table-sm">
                  <thead class="thead-light">
                    <tr>
                      <th>Código</th>
                      <th>Nombre</th>
                      <th>Créditos</th>
                      <th>Horas</th>
                      <th>Tipo</th>
                      <th>Prerrequisitos</th>
                      <th>Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>INF101</td>
                      <td>Algoritmos y Estructuras</td>
                      <td>4</td>
                      <td>64</td>
                      <td>Obligatoria</td>
                      <td>Ninguno</td>
                      <td>
                        <button class="btn btn-sm btn-outline-secondary">Editar</button>
                        <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                      </td>
                    </tr>
                    <tr>
                      <td>INF202</td>
                      <td>Base de Datos I</td>
                      <td>4</td>
                      <td>64</td>
                      <td>Obligatoria</td>
                      <td>Algoritmos</td>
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
