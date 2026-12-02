<?php
require_once '../include/antiIntruccion_and_Testin.php';
require_once '../include/conex.php';
$listaMusculos = $conexion->query('SELECT id_musculos, nombre_musculos FROM musculos ORDER BY nombre_musculos');
$listaMaquinas = $conexion->query("SELECT id_maquinas, nombres_maquinas FROM maquinas WHERE estados_maquinas = 'disponible' ORDER BY nombres_maquinas");
?>
<!DOCTYPE html>
<html lang="es">
	<head>
		<meta charset="utf-8">
		<title>GYM-Sena</title>
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<?php require_once 'head.php'; ?>
	</head>
	<body class="bg-light">
		<?php require_once 'hederMenu.php'; ?>
		<main class="col p-4 min-vh-100">
			<h1 class="h3">FORMAULRIO DE INGRESO DE EJERCICIOS</h1>
			<div class="card shadow-sm mt-4">
				<div class="card-body">
					<div class="row g-2 align-items-end">
						<div class="col-md-8">
							<label for="txtEjercicioBuscar" class="form-label">Nombre del ejercicio</label>
							<input type="text" class="form-control" id="txtEjercicioBuscar" name="txtEjercicioBuscar" placeholder="Escriba el nombre del ejercicio" onkeydown="event.stopPropagation()">
						</div>
						<div class="col-md-4 d-grid">
							<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalEjercicio">Abrir modal</button>
						</div>
					</div>
				</div>
			</div>

			<div class="modal fade" id="modalEjercicio" tabindex="-1" aria-labelledby="modalEjercicioLabel" aria-hidden="true">
				<div class="modal-dialog modal-dialog-centered">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="modalEjercicioLabel">Ejercicio ingresado</h5>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
						</div>
						<div class="modal-body">
							<div class="mb-3">
								<label for="txtEjercicio" class="col-form-label">Nombre del ejercicio</label>
								<input type="text" id="txtEjercicio" name="txtEjercicio" class="form-control" maxlength="100">
							</div>
							<div class="mb-3">
								<label for="txtRepeticiones" class="col-form-label">Repeticiones</label>
								<input type="number" min="1" id="txtRepeticiones" name="txtRepeticiones" class="form-control">
							</div>
							<div class="mb-3">
								<label for="txtDescripcion" class="col-form-label">Descripción del ejercicio</label>
								<input type="text" id="txtDescripcion" name="txtDescripcion" class="form-control" maxlength="200">
							</div>
							<div class="mb-3">
								<label for="txtUrlVideo" class="col-form-label">URL de video del ejercicio (opcional)</label>
								<input type="url" id="txtUrlVideo" name="txtUrlVideo" class="form-control" maxlength="200">
							</div>
							<div class="mb-3">
								<label for="idMusculo_FK" class="col-form-label">Músculo trabajado</label>
								<select id="idMusculo_FK" name="idMusculo_FK" class="form-control">
									<option value="0">Seleccione:</option>
									<?php if ($listaMusculos): while ($musculo = $listaMusculos->fetch_assoc()): ?>
										<option value="<?= (int) $musculo['id_musculos'] ?>"><?= e($musculo['nombre_musculos']) ?></option>
									<?php endwhile; endif; ?>
								</select>
							</div>
							<div class="mb-3">
								<label for="idMaquina_FK" class="col-form-label">Máquina necesaria</label>
								<select id="idMaquina_FK" name="idMaquina_FK" class="form-control">
									<option value="0">Seleccione:</option>
									<?php if ($listaMaquinas): while ($maquina = $listaMaquinas->fetch_assoc()): ?>
										<option value="<?= (int) $maquina['id_maquinas'] ?>"><?= e($maquina['nombres_maquinas']) ?></option>
									<?php endwhile; endif; ?>
								</select>
							</div>
							<div class="mb-3">
								<label for="txtSeries" class="col-form-label">Series</label>
								<input type="number" min="1" id="txtSeries" name="txtSeries" class="form-control">
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
							<button type="button" class="btn btn-success" id="guardarBtnEjercicio">Guardar</button>
						</div>
					</div>
				</div>
			</div>
		</main>
		<?php require_once 'fooderMenu.php'; ?>
		<script src="../js/ejercicios.js"></script>
	</body>
</html>
