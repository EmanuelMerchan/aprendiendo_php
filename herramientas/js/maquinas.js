$(document).ready(function () {

	const formulario = $('#formMaquina');
	const boton = $('#guardarMaquinaBtn');
	const modal = document.getElementById('modalMaquina');

	modal.addEventListener('show.bs.modal', function () {
		const nombreTarjeta = $('#buscarMaquina').val().trim();
		if (nombreTarjeta && !$('#nombres_maquinas').val()) {
			$('#nombres_maquinas').val(nombreTarjeta);
		}
	});

	formulario.on('submit', function (evento) {
		evento.preventDefault();

		const nombre = $('#nombres_maquinas').val().trim();
		const estado = $('#estados_maquinas').val();

		if (nombre === '') {
			Swal.fire({ title: 'Digite el nombre de la máquina', icon: 'warning', draggable: true });
			$('#nombres_maquinas').focus();
			return;
		}
		if (estado === '') {
			Swal.fire({ title: 'Seleccione el estado de la máquina', icon: 'warning', draggable: true });
			$('#estados_maquinas').focus();
			return;
		}

		boton.prop('disabled', true).text('Guardando...');
		$.ajax({
			url: '../controlador/maquinasControl.php',
			type: 'POST',
			data: {
				opcion: 'cargarMaquinas',
				nombres_maquinas: nombre,
				estados_maquinas: estado
			},
			success: function (response) {
				const resp = String(response).trim();
				if (resp === '1') {
					Swal.fire({ title: 'La máquina ya existe', icon: 'warning', draggable: true });
					$('#nombres_maquinas').focus();
				} else if (resp === '2') {
					Swal.fire({ title: 'Máquina guardada correctamente', icon: 'success', draggable: true });
					formulario[0].reset();
					$('#buscarMaquina').val('').focus();
				} else if (resp === '3') {
					Swal.fire({ title: 'Verifique los datos de la máquina', icon: 'warning', draggable: true });
				} else {
					Swal.fire({ title: 'Respuesta inesperada: ' + resp, icon: 'error', draggable: true });
				}
			},
			error: function (xhr) {
				const resp = String(xhr.responseText || '').trim();
				if (resp === '3') {
					Swal.fire({ title: 'Verifique los datos de la máquina', icon: 'warning', draggable: true });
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
