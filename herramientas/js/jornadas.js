$(document).ready(function () {

	const boton = $('#guardarBtnJornada');
	const modal = document.getElementById('modalJornada');

	modal.addEventListener('show.bs.modal', function () {
		const nombreTarjeta = $('#txtJornadaBuscar').val().trim();
		if (nombreTarjeta && !$('#txtJornada').val()) {
			$('#txtJornada').val(nombreTarjeta);
		}
	});

	boton.click(function (evento) {
		evento.preventDefault();
		const nombre = $('#txtJornada').val().trim();

		if (nombre === '') {
			Swal.fire({ title: 'Digite el nombre de la jornada', 
                icon: 'warning', 
                draggable: true });
			$('#txtJornada').focus();
			return;
		}
		if (nombre.length > 100) {
			Swal.fire({ title: 'El nombre no puede superar 100 caracteres', 
                icon: 'warning', 
                draggable: true });
			$('#txtJornada').focus();
			return;
		}

		boton.prop('disabled', true).text('Guardando...');
		$.ajax({
			url: '../controlador/jornadasControl.php',
			type: 'POST',
			data: {
				opcion: 'cargarJornadas',
				txtJornada: nombre
			},
			success: function (response) {
				const resp = String(response).trim();
				if (resp === '1') {
					Swal.fire({ title: 'La jornada ya existe', 
                        icon: 'warning', 
                        draggable: true });
					$('#txtJornada').focus();
				} else if (resp === '2') {
					Swal.fire({ title: 'Jornada guardada correctamente', 
                        icon: 'success', 
                        draggable: true });
					$('#txtJornada, #txtJornadaBuscar').val('');
					$('#txtJornadaBuscar').focus();
				} else if (resp === '3') {
					Swal.fire({ title: 'Verifique el nombre de la jornada', 
                        icon: 'warning', 
                        draggable: true });
				} else {
					Swal.fire({ title: 'Respuesta inesperada: ' + resp, 
                        icon: 'error', 
                        draggable: true });
				}
			},
			error: function (xhr) {
				const resp = String(xhr.responseText || '').trim();
				if (resp === '3') {
					Swal.fire({ title: 'Verifique el nombre de la jornada', 
                        icon: 'warning', 
                        draggable: true });
				} else {
					Swal.fire({ title: 'Error al guardar en la base de datos', icon: 'error', draggable: true });
				}
			},
			complete: function () {
				boton.prop('disabled', false).text('Guardar');
			}
		});
	});

	modal.addEventListener('hidden.bs.modal', function () {
		$('#txtJornada').val('');
	});
});
