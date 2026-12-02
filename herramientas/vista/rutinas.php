<?php require_once '../include/antiIntruccion_and_Testin.php'; ?>
<!DOCTYPE html>
<html lang="es">
	<head>
		<meta charset="utf-8">
		<title>Rutinas - GYM-Sena</title>
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<?php require_once 'head.php'; ?>
	</head>
	<body class="bg-light">
		<?php require_once 'hederMenu.php'; ?>
		<main class="col p-4 min-vh-100">
			<h1 class="h3">FORMAULRIO DE RUTINAS</h1>
			<div class="card shadow-sm mt-4">
				<div class="card-body">
					<div class="row g-2 align-items-end">
						<div class="col-md-8">
							<label for="txtArea" class="form-label">Nombre de la rutina</label>
							<input type="text" class="form-control" id="txtArea" name="txtArea" placeholder="Escriba el nombre de la rutina" onkeydown="event.stopPropagation()">
						</div>
						<div class="col-md-4 d-grid">
							<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalRutinas">Añadir Rutina</button>
						</div>
					</div>
				</div>
			</div>
		</main>

		<div class="modal fade" id="modalRutinas" tabindex="-1" aria-labelledby="modalRutinasLabel" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered">
				<div class="modal-content">
					<form id="formRutina" novalidate>
						<div class="modal-header">
							<h2 class="modal-title fs-5" id="modalRutinasLabel">Crear rutina</h2>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
						</div>
						<div class="modal-body">
							<div class="mb-3">
								<label for="nombre_rutinas" class="form-label">Nombre de la rutina</label>
								<input type="text" class="form-control" id="nombre_rutinas" name="nombre_rutinas" maxlength="100" required>
							</div>
							<div class="mb-3">
								<label for="id_instructor" class="form-label">Instructor</label>
								<select class="form-select" id="id_instructor" name="id_instructor" required>
									<option value="">Seleccione un instructor</option>
									<option value="3">Instructor 1</option>
									<option value="4">Instructor 2</option>
									<option value="5">Instructor 3</option>
								</select>
							</div>
							<div class="mb-3">
								<label for="nivel_rutina" class="form-label">Nivel de la rutina</label>
								<input type="text" class="form-control" id="nivel_rutina" name="nivel_rutina" placeholder="Principiante, Intermedio o Avanzado" maxlength="20" required>
							</div>
							<div class="mb-3">
								<label for="objetivo_rutina" class="form-label">Objetivo de la rutina</label>
								<textarea class="form-control" id="objetivo_rutina" name="objetivo_rutina" rows="3" maxlength="200" required></textarea>
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
							<button type="submit" class="btn btn-success" id="guardarRutinaBtn">Guardar rutina</button>
						</div>
					</form>
				</div>
			</div>
		</div>
		<?php require_once 'fooderMenu.php'; ?>
		<script src="../js/rutinas.js"></script>
	</body>
</html>
