$(document).ready(function () {

	const boton = $('#guardarBtnTipoDoc');
	const modal = document.getElementById('modalTipoDoc');

	modal.addEventListener('show.bs.modal', function () {
		const nombreTarjeta = $('#txtTipoDocBuscar').val().trim();
		if (nombreTarjeta && !$('#txtTipoDoc').val()) {
			$('#txtTipoDoc').val(nombreTarjeta);
		}
	});

	boton.click(function (evento) {
		evento.preventDefault();
		const nombre = $('#txtTipoDoc').val().trim();

		if (nombre === '') {
			Swal.fire({ title: 'Digite el nombre del tipo de documento', icon: 'warning', draggable: true });
			$('#txtTipoDoc').focus();
			return;
		}
		if (nombre.length > 50) {
			Swal.fire({ title: 'El tipo de documento no puede superar 50 caracteres', icon: 'warning', draggable: true });
			$('#txtTipoDoc').focus();
			return;
		}

		boton.prop('disabled', true).text('Guardando...');
		$.ajax({
			url: '../controlador/tipo_docControl.php',
			type: 'POST',
			data: {
				opcion: 'cargarTipoDoc',
				txtTipoDoc: nombre
			},
			success: function (response) {
				const resp = String(response).trim();
				if (resp === '1') {
					Swal.fire({ title: 'El tipo de documento ya existe', icon: 'warning', draggable: true });
					$('#txtTipoDoc').focus();
				} else if (resp === '2') {
					Swal.fire({ title: 'Tipo de documento guardado correctamente', icon: 'success', draggable: true });
					$('#txtTipoDoc, #txtTipoDocBuscar').val('');
					$('#txtTipoDocBuscar').focus();
				} else if (resp === '3') {
					Swal.fire({ title: 'Verifique el nombre del tipo de documento', icon: 'warning', draggable: true });
				} else {
					Swal.fire({ title: 'Respuesta inesperada: ' + resp, icon: 'error', draggable: true });
				}
			},
			error: function (xhr) {
				const resp = String(xhr.responseText || '').trim();
				if (resp === '3') {
					Swal.fire({ title: 'Verifique el nombre del tipo de documento', icon: 'warning', draggable: true });
				} else {
					Swal.fire({ title: 'Error al guardar en la base de datos', icon: 'error', draggable: true });
				}
			},
			complete: function () {
				boton.prop('disabled', false).text('Guardar');
			}
		});
	});
});
