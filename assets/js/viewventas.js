$(document).ready(function(){
    $('#modalventascabecera').on('shown.bs.modal', function () {
        var depositoId = "<?php echo $_GET['filterComboboxDeposito']; ?>";
        $('#deposito').val(depositoId);
    });
});


document.addEventListener('DOMContentLoaded', function() {
    var modal = document.getElementById('exampleModal');
    modal.addEventListener('show.bs.modal', function(event) {
        var button = event.relatedTarget;
        var nrofactura = button.getAttribute('data-nrofactura');
        var timbradonro = button.getAttribute('data-timbradonro');
        var regimen = button.getAttribute('data-regimen');
        
        var modalTitle = modal.querySelector('.modal-title');
        var modalBodyNroFactura = modal.querySelector('.modal-body #nrofactura');
        var modalBodyTimbradoNro = modal.querySelector('.modal-body #timbradonro');
        var modalBodyRegimen = modal.querySelector('.modal-body #regimen');
        
        modalTitle.textContent = 'Nro de Factura: ' + nrofactura;
        modalBodyNroFactura.textContent = nrofactura;
        modalBodyTimbradoNro.textContent = timbradonro;
        modalBodyRegimen.textContent = regimen;
    });
});