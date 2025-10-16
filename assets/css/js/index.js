$('#formLogin').submit(function(e) {
    e.preventDefault();
    var nombre = $.trim($("#nombre").val());
    var clave = $.trim($("#clave").val());

    if (nombre.length == "" || clave.length == "") {
        Swal.fire({
            icon: 'warning',
            title: 'Ingrese un usuario y/o contraseña',
            confirmButtonColor: '#DF1D40',
            confirmButtonText: 'Aceptar'
        });
        return false;
    } else {
        $.ajax({
            url: "bss/class/acceso/login.php",
            type: "post",
            datatype: "json",
            data: { nombre: nombre, clave: clave },
            success: function(data) {
                //console.log(data);
                if (data == 'null') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Usuario y/o clave incorrecta',
                        confirmButtonColor: '#DF1D40',
                        confirmButtonText: 'Aceptar'
                    });
                } else {
                    console.log(data);
                    Swal.fire({
                        icon: 'success',
                        title: '¡Conexión exitosa!',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'Ingresar'
                    }).then((result) => {
                        if (result.value) {
                            window.location.href = "../app/dashboard.php";
                        }
                    })
                }
            }
        });
    }
});