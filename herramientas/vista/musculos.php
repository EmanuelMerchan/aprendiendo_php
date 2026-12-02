<?php require_once '../include/antiIntruccion_and_Testin.php'; ?>
<!DOCTYPE html>
<html lang="es">
	<head>
		<meta charset="utf-8">
		<title>Músculos - GYM-Sena</title>
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<?php require_once 'head.php'; ?>
	</head>
	<body class="bg-light">
		<?php require_once 'hederMenu.php'; ?>
		<main class="col p-4 min-vh-100">
			<h1 class="h3">FORMULARIO DE INGRESO DE MÚSCULOS</h1>
			<div class="card shadow-sm mt-4">
				<div class="card-body">
					<div class="row g-2 align-items-end">
						<div class="col-md-8">
							<label for="buscarMusculo" class="form-label">Nombre del músculo</label>
							<input type="text" class="form-control" id="buscarMusculo" placeholder="Escriba el nombre del músculo" onkeydown="event.stopPropagation()">
						</div>
						<div class="col-md-4 d-grid">
							<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalMusculo">Añadir músculo</button>
						</div>
					</div>
				</div>
			</div>

			<div class="modal fade" id="modalMusculo" tabindex="-1" aria-labelledby="modalMusculoLabel" aria-hidden="true">
				<div class="modal-dialog modal-dialog-centered">
					<div class="modal-content">
						<form id="formMusculo" novalidate>
							<div class="modal-header">
								<h2 class="modal-title fs-5" id="modalMusculoLabel">Registrar músculo</h2>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
							</div>
							<div class="modal-body">
								<div class="mb-3">
									<label for="nombre_musculos" class="form-label">Nombre del músculo</label>
									<input type="text" class="form-control" id="nombre_musculos" name="nombre_musculos" maxlength="100" required>
								</div>
								<div class="mb-3">
									<label for="descripcion_musculos" class="form-label">Descripción</label>
									<textarea class="form-control" id="descripcion_musculos" name="descripcion_musculos" rows="3" maxlength="200" required></textarea>
								</div>
								<div class="mb-3">
									<label for="id_partes" class="form-label">Parte del cuerpo</label>
									<select class="form-select" id="id_partes" name="id_partes" required>
										<option value="">Seleccione una parte</option>
										<option value="4">Brazos</option>
										<option value="7">Pecho</option>
										<option value="8">Espalda</option>
									</select>
								</div>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
								<button type="submit" class="btn btn-success" id="guardarMusculoBtn">Guardar</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</main>
		<?php require_once 'fooderMenu.php'; ?>
		<script src="../js/musculos.js"></script>
	</body>
</html>
