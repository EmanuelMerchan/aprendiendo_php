$(document).ready(function () {

	const boton = $('#guardarBtnEjercicio');
	const modal = document.getElementById('modalEjercicio');

	modal.addEventListener('show.bs.modal', function () {
		const nombreTarjeta = $('#txtEjercicioBuscar').val().trim();
		if (nombreTarjeta && !$('#txtEjercicio').val()) {
			$('#txtEjercicio').val(nombreTarjeta);
		}
	});

	boton.click(function (evento) {
		evento.preventDefault();

		const nombre = $('#txtEjercicio').val().trim();
		const repeticiones = $('#txtRepeticiones').val().trim();
		const descripcion = $('#txtDescripcion').val().trim();
		const urlVideo = $('#txtUrlVideo').val().trim();
		const idMusculo = $('#idMusculo_FK').val();
		const idMaquina = $('#idMaquina_FK').val();
		const series = $('#txtSeries').val().trim();

		if (nombre === '') {
			Swal.fire({ title: 'Digite el nombre del ejercicio', icon: 'warning', draggable: true });
			$('#txtEjercicio').focus();
		} else if (repeticiones === '' || Number(repeticiones) < 1 || !Number.isInteger(Number(repeticiones))) {
			Swal.fire({ title: 'Digite un número válido de repeticiones', icon: 'warning', draggable: true });
			$('#txtRepeticiones').focus();
		} else if (descripcion === '') {
			Swal.fire({ title: 'Digite la descripción del ejercicio', icon: 'warning', draggable: true });
			$('#txtDescripcion').focus();
		} else if (idMusculo === '0' || idMusculo === '') {
			Swal.fire({ title: 'Seleccione un músculo válido', icon: 'warning', draggable: true });
			$('#idMusculo_FK').focus();
		} else if (idMaquina === '0' || idMaquina === '') {
			Swal.fire({ title: 'Seleccione una máquina disponible', icon: 'warning', draggable: true });
			$('#idMaquina_FK').focus();
		} else if (series === '' || Number(series) < 1 || !Number.isInteger(Number(series))) {
			Swal.fire({ title: 'Digite un número válido de series', icon: 'warning', draggable: true });
			$('#txtSeries').focus();
		} else {
			boton.prop('disabled', true).text('Guardando...');
			$.ajax({
				url: '../controlador/ejerciciosControl.php',
				type: 'POST',
				data: {
					opcion: 'cargarEjercicios',
					txtEjercicio: nombre,
					txtRepeticiones: repeticiones,
					txtDescripcion: descripcion,
					txtUrlVideo: urlVideo,
					idMusculo_FK: idMusculo,
					idMaquina_FK: idMaquina,
					txtSeries: series
				},
				success: function (response) {
					const resp = String(response).trim();
					if (resp === '1') {
						Swal.fire({ title: 'El ejercicio ya existe', icon: 'warning', draggable: true });
						$('#txtEjercicio').focus();
					} else if (resp === '2') {
						Swal.fire({ title: 'Ejercicio guardado correctamente', icon: 'success', draggable: true });
						$('#txtEjercicioBuscar').val('').focus();
						$('#txtEjercicio, #txtRepeticiones, #txtDescripcion, #txtUrlVideo, #txtSeries').val('');
						$('#idMusculo_FK, #idMaquina_FK').val('0');
					} else if (resp === '3') {
					Swal.fire({ title: 'Verifique los datos del ejercicio', icon: 'warning', draggable: true });
				} else {
					Swal.fire({ title: 'Respuesta inesperada: ' + resp, icon: 'error', draggable: true });
				}
				},
				error: function (xhr) {
					const resp = String(xhr.responseText || '').trim();
					if (resp === '3') {
						Swal.fire({ title: 'Verifique los datos del ejercicio', icon: 'warning', draggable: true });
					} else {
						Swal.fire({ title: 'Error al guardar en la base de datos', icon: 'error', draggable: true });
					}
				},
				complete: function () {
					boton.prop('disabled', false).text('Guardar');
				}
			});
		}
	});
});
