<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Elaborar Plan de Estudio Académico – SB Admin 2</title>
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
            <h1 class="h4 mb-0 text-gray-800">Elaborar Plan de Estudio Académico</h1>
            <div class="btn-group">
              <button class="btn btn-outline-secondary btn-sm">Nuevo plan</button>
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
                    </select>
                  </div>
                  <div class="form-group col-md-4">
                    <label>Cohorte</label>
                    <select class="form-control">
                      <option>2025</option>
                      <option>2024</option>
                    </select>
                  </div>
                  <div class="form-group col-md-4">
                    <label>Estado</label>
                    <select class="form-control">
                      <option>Borrador</option>
                      <option>Aprobado</option>
                      <option>Publicado</option>
                    </select>
                  </div>
                </div>
              </form>
            </div>
          </div>

          <!-- Formulario agregar semestre/módulo -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Agregar semestre / módulo</h6>
            </div>
            <div class="card-body">
              <form>
                <div class="form-row">
                  <div class="form-group col-md-3">
                    <label>Semestre</label>
                    <select class="form-control">
                      <option>1°</option>
                      <option>2°</option>
                      <option>3°</option>
                    </select>
                  </div>
                  <div class="form-group col-md-3">
                    <label>Código Asignatura</label>
                    <input type="text" class="form-control" placeholder="INF101">
                  </div>
                  <div class="form-group col-md-4">
                    <label>Nombre Asignatura</label>
                    <input type="text" class="form-control" placeholder="Algoritmos">
                  </div>
                  <div class="form-group col-md-2">
                    <label>Créditos</label>
                    <input type="number" class="form-control" value="4">
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-12">
                    <label>Resultados de aprendizaje</label>
                    <textarea class="form-control" rows="2" placeholder="Definir resultados esperados"></textarea>
                  </div>
                </div>
                <button type="button" class="btn btn-primary">Agregar al plan</button>
              </form>
            </div>
          </div>

          <!-- Tabla plan de estudio -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Asignaturas del Plan</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered table-sm">
                  <thead class="thead-light">
                    <tr>
                      <th>Semestre</th>
                      <th>Código</th>
                      <th>Asignatura</th>
                      <th>Créditos</th>
                      <th>Resultados</th>
                      <th>Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>1°</td>
                      <td>INF101</td>
                      <td>Algoritmos</td>
                      <td>4</td>
                      <td>Resolver problemas básicos de programación</td>
                      <td>
                        <button class="btn btn-sm btn-outline-secondary">Editar</button>
                        <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                      </td>
                    </tr>
                    <tr>
                      <td>2°</td>
                      <td>INF202</td>
                      <td>Base de Datos I</td>
                      <td>4</td>
                      <td>Diseñar bases de datos relacionales</td>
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
