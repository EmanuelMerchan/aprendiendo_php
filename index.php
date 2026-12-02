<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Inicio de Sesión - Centro Agropecuario</title>

  <link rel="stylesheet" href="herramientas/styles/css/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
  <main class="contenedor-principal">
    <section class="formulario-login" aria-label="Cuenta">
      <header class="cabecera">
        <span class="logo" aria-hidden="true">
          <img src="img/logo_sena.png" height="40" width="40" alt="Logo SENA">
        </span>
        <p class="titulo-principal">Inicio de sesión</p>
        <p class="subtitulo">Centro agropecuario</p>
      </header>

      <form class="formulario" novalidate>
        <h1 class="titulo-formulario">Bienvenido</h1>

        <div class="campo" data-campo>
          <label class="etiqueta" for="correoUsu">Correo electrónico</label>
          <input class="entrada" id="correoUsu" name="correoUsu" type="email" autocomplete="username" required aria-describedby="correoUsu-error">
          <p class="mensaje-error" id="correoUsu-error" data-error></p>
        </div>

        <div class="campo" data-campo>
          <label class="etiqueta" for="claveUsu">Contraseña</label>
          <input class="entrada" id="claveUsu" name="claveUsu" type="password" autocomplete="current-password" minlength="8" required aria-describedby="claveUsu-error">
          <p class="mensaje-error" id="claveUsu-error" data-error></p>
        </div>

        <button type="button" id='entrarBtn' name='entrarBtn' style='cursor: pointer;' title='Iniciar Sesión' class="cl-form-control cl-btn cl-btn-primary cl-rounded submit cl-px-3 boton-enviar">
          Iniciar Sesion
				</button>
      </form>

    </section>
  </main>

  <!-- Librerías necesarias para login.js -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="herramientas/js/login.js"></script>
</body>
</html>