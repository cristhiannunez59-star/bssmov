
        $(document).ready( function () {
            $('#detalleTable').DataTable({
                searching: false,
                lengthChange: false,
                paging: false,
                scrollY: '300px',
                scrollCollapse: true,
                info: false
            });
        });

        function borrardetalleventa(timbradonro, regimen, nro, idcomprobante, idempresagrupo, idproducto, orden) {
            Swal.fire({
                title: 'Borrar registro?',
                text: "¡No podrás revertir esto!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#27BDBB',
                cancelButtonColor: '#E86F54',
                confirmButtonText: 'Aceptar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        type: 'POST',
                        url: "../../controllers/venta/control.eliminardetalleventa.php",
                        data: {
                            timbradonro: timbradonro,
                            regimen: regimen,
                            nro: nro,
                            idcomprobante: idcomprobante,
                            idempresagrupo: idempresagrupo,
                            idproducto: idproducto,
                            orden: orden
                        },
                        beforeSend: function(objeto) {
                            $('#resultados').html("Cargando...");
                        },
                        success: function(data) {
                            window.location.href = "../../views/ventas/viewventasdetalle.php?nrofactura=" +
                             nro + "&nrotimbrado=" + timbradonro + "&regimen=" + regimen + "&idcomprobante=" + 
                             idcomprobante + "&idproducto=" + idproducto + "&idempresa=" + idempresagrupo;
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                        }
                    });
                }
            });
        }
        