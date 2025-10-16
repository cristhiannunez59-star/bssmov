<?php
$idusuario = isset($_GET['idusuario']) ? $_GET['idusuario'] : '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seleccionar Empresa</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</head>
<body>

<div class="modal fade" id="miModal1" tabindex="-1" role="dialog" aria-labelledby="miModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="miModalLabel">Seleccionar Empresa</h5>
                
            </div>
            <div class="modal-body">
                <!-- Aquí se cargará dinámicamente el listado de empresas -->
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(){
        // Capturar el valor de alias desde PHP
        var idusuario = '<?php echo htmlspecialchars($idusuario, ENT_QUOTES, 'UTF-8'); ?>';

        // Realizar una petición AJAX para obtener el listado de empresas al cargar la página
        $.ajax({
            url: '../../controllers/empresa/controlempresa.php',
            type: 'GET', 
            dataType: 'html',
            success: function(data) {
                $('#miModal1 .modal-body').html(data);
                $('#miModal1').modal('show');
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });

        $(document).on('click', '.seleccionar-empresa', function() {
            var empresaId = $(this).data('id'); 
            // Redirigir a la URL incluyendo empresaId y alias
            var url = '../dashboard.php?idempresa=' + empresaId + '&idusuario=' + encodeURIComponent(idusuario);
            window.location.href = url;
        });
    });
</script>

</body>
</html>
