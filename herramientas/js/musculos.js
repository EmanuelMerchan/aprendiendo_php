$(document).ready(function () {

	const formulario = $('#formMusculo');
	const boton = $('#guardarMusculoBtn');
	const modal = document.getElementById('modalMusculo');

	modal.addEventListener('show.bs.modal', function () {
		const nombreTarjeta = $('#buscarMusculo').val().trim();
		if (nombreTarjeta && !$('#nombre_musculos').val()) {
			$('#nombre_musculos').val(nombreTarjeta);
		}
	});

	formulario.on('submit', function (evento) {
		evento.preventDefault();

		const nombre = $('#nombre_musculos').val().trim();
		const descripcion = $('#descripcion_musculos').val().trim();
		const parte = $('#id_partes').val();

		if (nombre === '') {
			Swal.fire({ title: 'Digite el nombre del músculo', icon: 'warning', draggable: true });
			$('#nombre_musculos').focus();
			return;
		}
		if (descripcion === '') {
			Swal.fire({ title: 'Digite la descripción del músculo', icon: 'warning', draggable: true });
			$('#descripcion_musculos').focus();
			return;
		}
		if (parte === '') {
			Swal.fire({ title: 'Seleccione una parte del cuerpo', icon: 'warning', draggable: true });
			$('#id_partes').focus();
			return;
		}

		boton.prop('disabled', true).text('Guardando...');
		$.ajax({
			url: '../controlador/musculosControl.php',
			type: 'POST',
			data: {
				opcion: 'cargarMusculos',
				nombre_musculos: nombre,
				descripcion_musculos: descripcion,
				id_partes: parte
			},
			success: function (response) {
				const resp = String(response).trim();
				if (resp === '1') {
					Swal.fire({ title: 'El músculo ya existe', icon: 'warning', draggable: true });
					$('#nombre_musculos').focus();
				} else if (resp === '2') {
					Swal.fire({ title: 'Músculo guardado correctamente', icon: 'success', draggable: true });
					formulario[0].reset();
					$('#buscarMusculo').val('').focus();
				} else if (resp === '3') {
					Swal.fire({ title: 'Verifique los datos del músculo', icon: 'warning', draggable: true });
				} else {
					Swal.fire({ title: 'Respuesta inesperada: ' + resp, icon: 'error', draggable: true });
				}
			},
			error: function (xhr) {
				const resp = String(xhr.responseText || '').trim();
				if (resp === '3') {
					Swal.fire({ title: 'Verifique los datos del músculo', icon: 'warning', draggable: true });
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
		formulario[0].reset();
	});
});
