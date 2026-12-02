<?php require_once '../include/antiIntruccion_and_Testin.php'; ?>
<!DOCTYPE html>
<html lang="es">
	<head>
		<meta charset="utf-8">
		<title>GYM-Sena</title>
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<?php require_once 'head.php'; ?>
	</head>
	<body class="bg-light" oncontextmenu="return false" onkeydown="return false">
		<?php require_once 'hederMenu.php'; ?>
		<!-- ================= INICIO CONTENIDO DE CADA PAGINA ================= -->
			<main class="col p-4 min-vh-100">
				<h1 class="h3">FORMULARIO DE INGRESO DE JORNADAS</h1>
				<div class="card shadow-sm mt-4">
					<div class="card-body">
						<div class="row g-2 align-items-end">
							<div class="col-md-8">
								<label for="txtJornadaBuscar" class="form-label">Nombre de la jornada</label>
								<!-- stopPropagation permite escribir aunque el body tenga onkeydown="return false" -->
								<input type="text" class="form-control" id="txtJornadaBuscar" name="txtJornadaBuscar" placeholder="Escriba el nombre de la jornada" onkeydown="event.stopPropagation()">
							</div>
							<div class="col-md-4 d-grid">
								<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalJornada">
									Abrir modal
								</button>
							</div>
						</div>
					</div>
				</div>

				<!--   inicio de modal crear rol -->
				<div class="modal fade" id="modalJornada" tabindex="-1" aria-labelledby="modalJornadaLabel" aria-hidden="true">
					<div class="modal-dialog modal-dialog-centered">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title" id="modalJornadaLabel">Nueva jornada</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
							</div>
							<div class="modal-body">
								<div class="mb-3">
									<label for="txtJornada" class="col-form-label">Nombre de la jornada</label>
									<input type="text" id="txtJornada" name="txtJornada" class="form-control" maxlength="100" placeholder="Escriba el nombre de la jornada">
								</div>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
								<button type="button" class="btn btn-success" id="guardarBtnJornada">Guardar</button>
							</div>
						</div>
					</div>
				</div>
			</main>
		<!-- ================= CIERRE CONTENIDO DE CADA PAGINA ================= -->
		<?php require_once 'fooderMenu.php'; ?>
		<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
		<script src="../js/jornadas.js"></script>
	</body>
</html>
