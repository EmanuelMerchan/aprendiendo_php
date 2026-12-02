<?php require_once '../include/antiIntruccion_and_Testin.php'; ?>
<!DOCTYPE html>
<html lang="es">
	<head>
		<meta charset="utf-8">
		<title>Máquinas - GYM-Sena</title>
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<?php require_once 'head.php'; ?>
	</head>
	<body class="bg-light">
		<?php require_once 'hederMenu.php'; ?>
		<main class="col p-4 min-vh-100">
			<h1 class="h3">FORMULARIO DE INGRESO DE MÁQUINAS</h1>
			<div class="card shadow-sm mt-4">
				<div class="card-body">
					<div class="row g-2 align-items-end">
						<div class="col-md-8">
							<label for="buscarMaquina" class="form-label">Nombre de la máquina</label>
							<input type="text" class="form-control" id="buscarMaquina" placeholder="Escriba el nombre de la máquina" onkeydown="event.stopPropagation()">
						</div>
						<div class="col-md-4 d-grid">
							<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalMaquina">Añadir máquina</button>
						</div>
					</div>
				</div>
			</div>

			<div class="modal fade" id="modalMaquina" tabindex="-1" aria-labelledby="modalMaquinaLabel" aria-hidden="true">
				<div class="modal-dialog modal-dialog-centered">
					<div class="modal-content">
						<form id="formMaquina" novalidate>
							<div class="modal-header">
								<h2 class="modal-title fs-5" id="modalMaquinaLabel">Registrar máquina</h2>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
							</div>
							<div class="modal-body">
								<div class="mb-3">
									<label for="nombres_maquinas" class="form-label">Nombre de la máquina</label>
									<input type="text" class="form-control" id="nombres_maquinas" name="nombres_maquinas" maxlength="100" required>
								</div>
								<div class="mb-3">
									<label for="estados_maquinas" class="form-label">Estado</label>
									<select class="form-select" id="estados_maquinas" name="estados_maquinas" required>
										<option value="">Seleccione el estado</option>
										<option value="disponible">Disponible</option>
										<option value="inabilitada">Inhabilitada</option>
										<option value="mantenimiento">Mantenimiento</option>
									</select>
								</div>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
								<button type="submit" class="btn btn-success" id="guardarMaquinaBtn">Guardar</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</main>
		<?php require_once 'fooderMenu.php'; ?>
		<script src="../js/maquinas.js"></script>
	</body>
</html>
