
<!-- El Modal -->
<div class="modal" id="modalnuevocliente">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Datos del Cliente</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal Body -->
      <div class="modal-body">
        <form id="clienteForm">
          <div class="form-group">
            <label for="cedula">CEDULA DE IDENTIDAD:</label>
            <input type="text" class="form-control" id="cedula" name="cedula">
          </div>
          <div class="form-group">
            <label for="razonSocial">RAZON SOCIAL:</label>
            <input type="text" class="form-control" id="razonSocial" name="razonSocial" readonly>
          </div>
        </form>
      </div>

      <!-- Modal Footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        <button type="submit" form="clienteForm" class="btn btn-primary">Consultar Nombre</button>
      </div>

    </div>
  </div>
</div>
