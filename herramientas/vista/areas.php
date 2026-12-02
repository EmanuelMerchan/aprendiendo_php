<?php require_once '../include/antiIntruccion_and_Testin.php'; ?>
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
		<!-- ================= INICIO CONTENIDO DE CADA PAGINA ================= -->
		<main class="col p-4 min-vh-100">
			<h1 class="h3">FORMAULRIO DE INGRESO AREAS DEL SENA CENTRO AGROPECUARIO REGIONAL CAUCA</h1>
			<div class="card shadow-sm mt-4">
				<div class="card-body">
					<div class="row g-2 align-items-end">
						<div class="col-md-8">
							<label for="txtAreaBuscar" class="form-label">Nombre del área</label>
							<!-- stopPropagation permite escribir aunque el body tenga onkeydown="return false" -->
							<input type="text" class="form-control" id="txtAreaBuscar" name="txtAreaBuscar" placeholder="Escriba el nombre del área" onkeydown="event.stopPropagation()">
						</div>
						<div class="col-md-4 d-grid">
							<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalArea">
								Abrir modal
							</button>
						</div>
					</div>
				</div>
			</div>

			<!--   inicio de modal crear rutina --> 				
			<div class="modal fade" id="modalArea" tabindex="-1" aria-labelledby="modalAreaLabel" aria-hidden="true">
				<div class="modal-dialog modal-dialog-centered">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="modalAreaLabel">Área ingresada</h5>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
						</div>
						<div class="modal-body">
							<div class="mb-3">
								<div class="mb-3">
									<label for="recipient-name" class="col-form-label">Nombre del área</label>
									<input type="text" id='txtArea' name='txtArea' class="form-control" title='' style='cursor:pointer;' >
								</div>
								<div class="mb-3">
									<label 	for="recipient-name" class="col-form-label">Centro</label>
									<select id='idCentro_FK' name='idCentro_FK' class="form-control" title='' style='cursor:pointer;' >
										<option value='0' >Seleccione :</option> 
										<option value='9113' >Centro Agropecuario</option> 
									</select>
								</div>
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
							<button type="button" class="btn btn-success" id="guardarBtnArea">Guardar</button>
						</div>
					</div>
				</div>
			</div>
			<!--   cierre de modal crear rutina -->
		</main>
		<!-- ================= CIERRE CONTENIDO DE CADA PAGINA ================= -->
		<?php require_once 'fooderMenu.php'; ?>
		<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
		<script src="../js/areas.js"></script>
	</body>
</html>