<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Planificación de Cursos y Horarios – SB Admin 2</title>
  <!-- SB Admin 2 / Bootstrap (mock de estilo) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css">
  <style>
    /* Ajustes mínimos para el calendario dentro de SB Admin 2 */
    .cal-header{display:grid;grid-template-columns:80px repeat(5,1fr);gap:.5rem;color:#6c757d;font-weight:600}
    .cal-row{display:grid;grid-template-columns:80px repeat(5,1fr);gap:.5rem;margin-bottom:.5rem}
    .cal-hour{justify-self:end;align-self:start;font-size:.9rem;color:#6c757d;padding-top:.25rem}
    .cal-col{min-height:84px;background:#fff;border:1px solid #e3e6f0;border-radius:.5rem;position:relative}
    .slot{position:absolute;left:.4rem;right:.4rem;top:.4rem;min-height:44px;border:1px solid rgba(78,115,223,.45);background:rgba(78,115,223,.12);border-radius:.5rem;padding:.35rem .5rem}
    .slot .t{font-weight:700;font-size:.9rem}
    .slot .m{font-size:.8rem;color:#4e73df}
    .legend .dot{width:10px;height:10px;border-radius:50%;display:inline-block;margin-right:.4rem}
    .legend span{margin-right:1rem}
  </style>
</head>
<body id="page-top">
  <div id="wrapper">
    <!-- Si ya tenés tu sidebar de SB Admin 2, va aquí -->

    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <div class="container-fluid">

          <!-- Page Heading -->
          <div class="d-sm-flex align-items-center justify-content-between mb-3">
            <h1 class="h4 mb-0 text-gray-800">Gestión de Planificación de Cursos y Horarios</h1>
            <div class="btn-group">
              <button class="btn btn-outline-secondary btn-sm" data-toggle="modal" data-target="#modalFranja">Planificar rápido</button>
              <button class="btn btn-outline-secondary btn-sm">Importar</button>
              <button class="btn btn-primary btn-sm">Guardar</button>
            </div>
          </div>

          <!-- Filtros -->
          <div class="card shadow mb-3">
            <div class="card-body">
              <form>
                <div class="form-row">
                  <div class="form-group col-md-3">
                    <label>Periodo Académico</label>
                    <select class="form-control">
                      <option>2025 – 1er Semestre</option>
                      <option>2025 – 2do Semestre</option>
                    </select>
                  </div>
                  <div class="form-group col-md-3">
                    <label>Carrera / Programa</label>
                    <select class="form-control">
                      <option>Informática</option>
                      <option>Administración</option>
                    </select>
                  </div>
                  <div class="form-group col-md-2">
                    <label>Curso / Semestre</label>
                    <select class="form-control">
                      <option>2° Curso – A</option>
                      <option>3° Curso – B</option>
                    </select>
                  </div>
                  <div class="form-group col-md-2">
                    <label>Sección / Grupo</label>
                    <select class="form-control">
                      <option>A</option>
                      <option>B</option>
                    </select>
                  </div>
                  <div class="form-group col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-primary btn-block">Cargar</button>
                  </div>
                </div>
              </form>
            </div>
          </div>

          <div class="row">
            <!-- Izquierda: Asignaturas -->
            <div class="col-lg-4">
              <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                  <h6 class="m-0 font-weight-bold text-primary">Asignaturas del curso</h6>
                  <button class="btn btn-sm btn-outline-secondary">Agregar</button>
                </div>
                <div class="card-body">
                  <div class="alert alert-warning small">Arrastrá una asignatura al calendario para crear una franja (mock).</div>
                  <div class="table-responsive">
                    <table class="table table-sm">
                      <thead class="thead-light">
                        <tr><th>Asignatura</th><th>Docente</th><th>Estado</th></tr>
                      </thead>
                      <tbody>
                        <tr><td>Algoritmos y Estructuras</td><td>J. Vera</td><td><span class="badge badge-secondary">Pendiente</span></td></tr>
                        <tr><td>Base de Datos I</td><td>M. Benítez</td><td><span class="badge badge-success">Planificado</span></td></tr>
                        <tr><td>Ética Profesional</td><td>A. López</td><td><span class="badge badge-secondary">Pendiente</span></td></tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>

            <!-- Derecha: Calendario semanal -->
            <div class="col-lg-8">
              <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                  <h6 class="m-0 font-weight-bold text-primary">Calendario semanal</h6>
                  <div>
                    <button class="btn btn-sm btn-outline-secondary">Vista resumen</button>
                    <button class="btn btn-sm btn-primary">Publicar</button>
                  </div>
                </div>
                <div class="card-body">
                  <div class="cal-header mb-2">
                    <div></div><div>Lun</div><div>Mar</div><div>Mié</div><div>Jue</div><div>Vie</div>
                  </div>

                  <!-- 08:00 -->
                  <div class="cal-row">
                    <div class="cal-hour">08:00</div>
                    <div class="cal-col">
                      <div class="slot">
                        <div class="t">Base de Datos I</div>
                        <div class="m">08:00–09:00 · Aula 2 · M. Benítez</div>
                      </div>
                    </div>
                    <div class="cal-col"></div>
                    <div class="cal-col"></div>
                    <div class="cal-col"></div>
                    <div class="cal-col">
                      <div class="slot" style="border-color:rgba(28,200,138,.45);background:rgba(28,200,138,.12)">
                        <div class="t">Ética Profesional</div>
                        <div class="m">08:00–09:00 · Aula 1 · A. López</div>
                      </div>
                    </div>
                  </div>

                  <!-- 09:00 -->
                  <div class="cal-row">
                    <div class="cal-hour">09:00</div>
                    <div class="cal-col"></div>
                    <div class="cal-col">
                      <div class="slot" style="min-height:74px">
                        <div class="t">Algoritmos</div>
                        <div class="m">09:00–11:00 · Lab 3 · J. Vera</div>
                      </div>
                    </div>
                    <div class="cal-col"></div>
                    <div class="cal-col"></div>
                    <div class="cal-col"></div>
                  </div>

                  <div class="legend mt-3 text-muted small">
                    <span><span class="dot" style="background:#4e73df"></span>Asignaciones</span>
                    <span><span class="dot" style="background:#1cc88a"></span>Planificado</span>
                    <span><span class="dot" style="background:#f6c23e"></span>En revisión</span>
                    <span><span class="dot" style="background:#e74a3b"></span>Conflicto</span>
                  </div>
                </div>
              </div>

              <div class="text-right mb-4">
                <button class="btn btn-outline-secondary">Validar choques</button>
                <button class="btn btn-primary">Guardar cambios</button>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

  <!-- Modal: Planificación rápida -->
  <div class="modal fade" id="modalFranja" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Nueva franja horaria</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Asignatura</label>
              <select class="form-control"><option>Algoritmos y Estructuras</option><option>Base de Datos I</option><option>Ética Profesional</option></select>
            </div>
            <div class="form-group col-md-6">
              <label>Docente</label>
              <select class="form-control"><option>J. Vera</option><option>M. Benítez</option><option>A. López</option></select>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-4">
              <label>Día</label>
              <select class="form-control"><option>Lunes</option><option>Martes</option><option>Miércoles</option><option>Jueves</option><option>Viernes</option></select>
            </div>
            <div class="form-group col-md-4">
              <label>Aula</label>
              <select class="form-control"><option>Aula 1</option><option>Aula 2</option><option>Lab 3</option></select>
            </div>
            <div class="form-group col-md-2">
              <label>Hora inicio</label>
              <input type="time" class="form-control" value="08:00">
            </div>
            <div class="form-group col-md-2">
              <label>Hora fin</label>
              <input type="time" class="form-control" value="09:00">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Cerrar</button>
          <button type="button" class="btn btn-primary">Agregar</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
