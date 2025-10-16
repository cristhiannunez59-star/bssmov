


$('#formLogin').on('submit', function(e) {
    e.preventDefault();
    var nombre = $.trim($("#nombre").val());
    var clave = $.trim($("#clave").val());

    if (nombre.length === 0 || clave.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Ingrese un usuario y/o contraseña',
            confirmButtonColor: '#DF1D40',
            confirmButtonText: 'Aceptar'
        });
        return false;
    } else {
        $.ajax({
            url: "../../controllers/login/login.php",
            type: "post",
            datatype: "json",
            data: { nombre: nombre, clave: clave },
            success: function(data) {
                if (data === null) {
                    console.log('Redireccionando a dashboard...');
                    Swal.fire({
                        icon: 'error',
                        title: 'Usuario y/o clave incorrecta',
                        confirmButtonColor: '#DF1D40',
                        confirmButtonText: 'Aceptar'
                    });
                } else {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Conexión exitosa!',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'Ingresar'
                    }).then((result) => {
                        if (result.value) {
                            console.log('Redireccionando a dashboard...');
                            var idUsuario = data.ID_USUARIO; // Obtener el ID_USUARIO del objeto data
                            var alias = data.ALIAS; // Obtener el ALIAS del objeto data
                            var url = "../../views/empresa/empresa.php?idusuario=" + encodeURIComponent(idUsuario);
                            window.location.href = url; // Redireccionar a la URL con los parámetros
                        }
                        
                    });
                }
            }
        });
    }
});
