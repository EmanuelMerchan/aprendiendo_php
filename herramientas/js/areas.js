$(document).ready(function() {

    $("#guardarBtnArea").click(function() {        // guardarBtnArea es el id del botón de guardar

        if ($("#txtArea").val() == "") {        // Validar si el campo de área está vacío
            Swal.fire({
                title: "Digite el nombre del área",
                icon: "warning",
                draggable: true
            });
            $("#txtArea").focus();
        } else {
            if ($("#idCentro_FK").val() == "") {
                Swal.fire({
                    title: "Digite el centro",
                    icon: "warning",
                    draggable: true
                });
                $("#idCentro_FK").focus();
            } else if ($("#idCentro_FK").val() == "0") {
                Swal.fire({
                    title: "Seleccione un centro válido",
                    icon: "warning",
                    draggable: true
                });
                $("#idCentro_FK").focus();
            } else {
                $.ajax({
                    url: "../controlador/areasControl.php",
                    type: "POST",
                    data: {
                        opcion: "cargarAreas",
                        txtArea: $("#txtArea").val().trim(),
                        idCentro_FK: $("#idCentro_FK").val()
                    },
                    success: function(response) {
                        const resp = response.trim();
                        if (resp === "1") {
                            Swal.fire({
                                title: "El área ya existe",
                                icon: "warning",
                                draggable: true
                            });
                            $("#txtArea").focus();
                        } else if (resp === "2") {
                            Swal.fire({
                                title: "Área guardada correctamente",
                                icon: "success",
                                draggable: true
                            });
                            $("#txtArea").val("");
                            $("#idCentro_FK").val("");
                            $("#txtArea").focus();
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
        }
    });
});