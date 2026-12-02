$(document).ready(function() {

    $("#guardarBtnRol").click(function() {

        if ($("#txtRol").val().trim() == "") {
            Swal.fire({
                title: "Digite el nombre del rol",
                icon: "warning",
                draggable: true
            });
            $("#txtRol").focus();
        } else {
            $.ajax({
                url: "../controlador/rolControl.php",
                type: "POST",
                data: {
                    opcion: "cargarRol",
                    txtRol: $("#txtRol").val().trim()
                },
                success: function(response) {
                    const resp = response.trim();
                    if (resp === "1") {
                        Swal.fire({
                            title: "El rol ya existe",
                            icon: "warning",
                            draggable: true
                        });
                        $("#txtRol").focus();
                    } else if (resp === "2") {
                        Swal.fire({
                            title: "Rol guardado correctamente",
                            icon: "success",
                            draggable: true
                        });
                        $("#txtRol").val("");
                        $("#txtRol").focus();
                    } else if (resp === "3") {
                        Swal.fire({
                            title: "Error al guardar en la base de datos",
                            icon: "error",
                            draggable: true
                        });
                    } else {
                        Swal.fire({
                            title: "Respuesta inesperada: " + resp,
                            icon: "error",
                            draggable: true
                        });
                    }
                }
            });
        }
    });

});