		<nav class="navbar navbar-dark bg-dark d-lg-none py-1">
			<div class="container-fluid">
				<button class="navbar-toggler p-1" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuLateral" aria-controls="menuLateral" aria-label="Abrir menú">
					<span class="navbar-toggler-icon"></span>
				</button>
				<button type="button" id="opSalir1" name="opSalir1" title="Salir" class="btn btn-primary btn-sm ms-auto">
					<?= e($_SESSION['loguinUsuSesion']) ?> - Salir - <i class="bi bi-box-arrow-right"></i>
				</button>
			</div>
		</nav>

		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-3 col-xl-2 bg-dark p-0">
					<aside class="offcanvas-lg offcanvas-start text-bg-dark sticky-lg-top" tabindex="-1" id="menuLateral" aria-labelledby="tituloMenu">
						<div class="offcanvas-header border-bottom border-secondary">
							<h5 class="offcanvas-title ms-2 me-auto" id="tituloMenu">
								<img src="../../img/logoSenaFN.png" alt="SENA" width="50" height="50">
								<span class="fs-5 fw-semibold">GYM - Sena</span>
							</h5>
							<button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#menuLateral" aria-label="Cerrar"></button>
						</div>
						<div class="offcanvas-body flex-column p-3">
							<a href="inicio_principal.php" class="d-none d-lg-flex align-items-center gap-2 mb-3 pb-3 text-white text-decoration-none border-bottom border-secondary">
								<img src="../../img/logoSenaFN.png" alt="SENA" width="50" height="50">
								<span class="fs-5 fw-semibold">GYM - Sena</span>
							</a>
							<ul class="nav nav-pills flex-column gap-1" id="listaMenu">
								<li class="nav-item">
									<a class="nav-link text-white d-flex align-items-center gap-2" href="inicio_principal.php">
										<i class="bi bi-house-door"></i> Inicio
									</a>
								</li>

								<li class="nav-item">
									<a class="nav-link text-white d-flex align-items-center gap-2" href="#subEntrenamiento" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="subEntrenamiento">
										<i class="bi bi-activity"></i> Entrenamiento <i class="bi bi-chevron-down ms-auto small"></i>
									</a>
									<div class="collapse" id="subEntrenamiento" data-bs-parent="#listaMenu">
										<ul class="nav flex-column ms-4 small">
											<li><a class="nav-link text-white-50" href="ejercicios.php">Ejercicios</a></li>
											<li><a class="nav-link text-white-50" href="rutinas.php">Rutinas</a></li>
										</ul>
									</div>
								</li>

								<li class="nav-item">
									<a class="nav-link text-white d-flex align-items-center gap-2" href="#subCatalogos" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="subCatalogos">
										<i class="bi bi-collection"></i> Catálogos <i class="bi bi-chevron-down ms-auto small"></i>
									</a>
									<div class="collapse" id="subCatalogos" data-bs-parent="#listaMenu">
										<ul class="nav flex-column ms-4 small">
											<li><a class="nav-link text-white-50" href="musculos.php">Músculos</a></li>
											<li><a class="nav-link text-white-50" href="maquinas.php">Máquinas</a></li>
										</ul>
									</div>
								</li>

								<li class="nav-item">
									<a class="nav-link text-white d-flex align-items-center gap-2" href="#subAdministracion" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="subAdministracion">
										<i class="bi bi-gear"></i> Administración <i class="bi bi-chevron-down ms-auto small"></i>
									</a>
									<div class="collapse" id="subAdministracion" data-bs-parent="#listaMenu">
										<ul class="nav flex-column ms-4 small">
											<li><a class="nav-link text-white-50" href="areas.php">Áreas</a></li>
											<li><a class="nav-link text-white-50" href="rol.php">Roles</a></li>
										</ul>
									</div>
								</li>

								<li class="nav-item">
									<a class="nav-link text-white d-flex align-items-center gap-2" href="#subReportes" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="subReportes">
										<i class="bi bi-bar-chart"></i> Reportes <i class="bi bi-chevron-down ms-auto small"></i>
									</a>
									<div class="collapse" id="subReportes" data-bs-parent="#listaMenu">
										<ul class="nav flex-column ms-4 small">
											<li><a class="nav-link text-white-50" href="#"></a></li>
											<li><a class="nav-link text-white-50" href="#"></a></li>
										</ul>
									</div>
								</li>
							</ul>

							<div class="border-top border-secondary pt-3 mt-3">
								<div class="d-flex align-items-center gap-2 mb-2 px-3 small text-white-50">
									<i class="bi bi-person-circle fs-5"></i>
									<span><?= e($_SESSION['loguinUsuSesion']) ?></span>
								</div>
								<button type="button" id="opSalir2" name="opSalir2" title="Salir" class="btn btn-primary w-100 text-start">
									<i class="bi bi-box-arrow-right"></i> Salir
								</button>
							</div>
						</div>
					</aside>
				</div>
