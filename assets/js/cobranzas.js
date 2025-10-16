
	
   $(document).ready(function () {
    // Captura el evento de cambio en los checkboxes
    $('input[type="checkbox"]').change(function () {
        // Inicializa la suma de los montos seleccionados
        var sumaMontos = 0;
        // Recorre todos los checkboxes seleccionados
        $('input[type="checkbox"]:checked').each(function () {
            var montoArray = $(this).closest('.list-item').find('.total').text().trim().replace(/\./g, '');
            sumaMontos += parseInt(montoArray);
        });
        $('#montoCobro').val(sumaMontos);
    });
});

$('#modalventascabecera').on('shown.bs.modal', function () {
    $('#montoCobro').focus();
    $('#montoCobro').select();
});

var interesEncontrado = <?php echo isset($interesCalculado) ? $interesCalculado : "0"; ?>;
var interesFormateado = interesEncontrado.toLocaleString('es-ES');
function confirmarCobro() {
    var mensaje = 'INTERES ENCONTRADO: <span style="color: red;">' + interesFormateado + '</span> ¿DESEA COBRAR?';
    Swal.fire({
        title: '¿Estás seguro?',
        html: mensaje,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Aceptar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            // Redirigir a otra página al hacer clic en "Aceptar" con los tres parámetros adicionales
            window.location.href = 'interes.php?idCliente=<?php echo $idCliente; ?>&usuario=<?php echo $usuario; ?>';
        }
    });
}




function toggleCheckbox(event) {
    const checkbox = event.currentTarget.querySelector('input[type="checkbox"]');
    if (checkbox) {
        checkbox.checked = !checkbox.checked;
        checkbox.dispatchEvent(new Event('change'));
    }
}

document.addEventListener("DOMContentLoaded", function() {
    const checkboxes = document.querySelectorAll('input[type="checkbox"]');
    const btnCobrar = document.getElementById('btnCobrar');
    const btnExtracto = document.getElementById('btnExtracto');
    const btnInteres = document.getElementById('btnInteres');

    checkboxes.forEach(function(checkbox) {
        checkbox.addEventListener("change", function() {
            const checkedCheckboxes = document.querySelectorAll('input[type="checkbox"]:checked');
            if (checkedCheckboxes.length > 0) {
                btnCobrar.style.display = 'inline';
                btnExtracto.style.display = 'none';
                btnInteres.style.display = 'none';
            } else {
                btnCobrar.style.display = 'none';
                btnExtracto.style.display = 'inline';
                btnInteres.style.display = 'inline';
            }
        });
    });
});

$(document).ready(function () {
    // Función para formatear números en miles y reemplazar comas por puntos
    function formatNumber(number) {
        return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".").replace(",", ".");
    }

    // Captura el evento de cambio en los checkboxes
    $('input[type="checkbox"]').change(function () {
        // Inicializa la suma de los montos seleccionados
        var sumaMontos = 0;
        // Recorre todos los checkboxes seleccionados
        $('input[type="checkbox"]:checked').each(function () {
            // Obtén el valor del atributo 'value' del checkbox
            var valores = $(this).val().split('|');
            // El monto está en la posición 13 del array 'valores'
            var monto = parseInt(valores[14]);
            // Suma el monto al total
            sumaMontos += monto;
        });
        // Formatea el número y muestra la suma de los montos en miles con punto como separador
        $('#montoSumado').text(formatNumber(sumaMontos)); 
    });
});
