$(document).ready(function () {

	const formulario = $('#formRutina');
	const boton = $('#guardarRutinaBtn');
	const modal = document.getElementById('modalRutinas');

	formulario.on('submit', function (evento) {
		evento.preventDefault();

		const nombre = $('#nombre_rutinas').val().trim();
		const instructor = $('#id_instructor').val();
		const nivel = $('#nivel_rutina').val().trim();
		const objetivo = $('#objetivo_rutina').val().trim();

		if (nombre === '') {
			Swal.fire({ title: 'Digite el nombre de la rutina', icon: 'warning', draggable: true });
			$('#nombre_rutinas').focus();
			return;
		}
		if (instructor === '') {
			Swal.fire({ title: 'Seleccione un instructor', icon: 'warning', draggable: true });
			$('#id_instructor').focus();
			return;
		}
		if (nivel === '') {
			Swal.fire({ title: 'Digite el nivel de la rutina', icon: 'warning', draggable: true });
			$('#nivel_rutina').focus();
			return;
		}
		if (objetivo === '') {
			Swal.fire({ title: 'Digite el objetivo de la rutina', icon: 'warning', draggable: true });
			$('#objetivo_rutina').focus();
			return;
		}

		boton.prop('disabled', true).text('Guardando...');
		$.ajax({
			url: '../controlador/rutinasControl.php',
			type: 'POST',
			data: {
				opcion: 'cargarRutinas',
				nombre_rutinas: nombre,
				id_instructor: instructor,
				nivel_rutina: nivel,
				objetivo_rutina: objetivo
			},
			success: function (response) {
				const resp = String(response).trim();
				if (resp === '1') {
					Swal.fire({ title: 'La rutina ya existe', icon: 'warning', draggable: true });
					$('#nombre_rutinas').focus();
				} else if (resp === '2') {
					Swal.fire({ title: 'Rutina guardada correctamente', icon: 'success', draggable: true });
					formulario[0].reset();
				} else if (resp === '3') {
					Swal.fire({ title: 'Verifique los datos de la rutina', text: 'El nivel debe ser Principiante, Intermedio o Avanzado.', icon: 'warning', draggable: true });
				} else {
					Swal.fire({ title: 'Respuesta inesperada: ' + resp, icon: 'error', draggable: true });
				}
			},
			error: function (xhr) {
				const resp = String(xhr.responseText || '').trim();
				if (resp === '3') {
					Swal.fire({ title: 'Verifique los datos de la rutina', text: 'El nivel debe ser Principiante, Intermedio o Avanzado.', icon: 'warning', draggable: true });
				} else {
					Swal.fire({ title: 'Error al guardar en la base de datos', icon: 'error', draggable: true });
				}
			},
			complete: function () {
				boton.prop('disabled', false).text('Guardar rutina');
			}
		});
	});

	modal.addEventListener('hidden.bs.modal', function () {
		formulario[0].reset();
	});
});
