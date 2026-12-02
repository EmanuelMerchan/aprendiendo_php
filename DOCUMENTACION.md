# Documentacion del proyecto - GYM Sena

Fecha de actualizacion: 26 de noviembre de 2026

## 1. Descripcion

Aplicacion web desarrollada en PHP con MySQL/MariaDB para la gestion de usuarios y areas del Centro Agropecuario. El proyecto incluye un inicio de sesion basado en sesiones PHP y un panel interno protegido, construido con Bootstrap.

El ingreso y cierre de sesion funcionan sobre una base de datos existente. La vista `maquinas.php` registra máquinas en la tabla `maquinas`; roles y áreas conservan sus propios formularios.

## 2. Tecnologias

- PHP y extension mysqli.
- MySQL o MariaDB.
- HTML5, JavaScript y jQuery.
- Bootstrap 5.3.2 o 5.3.3 segun la pagina.
- Bootstrap Icons.
- SweetAlert2.
- Fuentes locales Lato.

Las dependencias JavaScript y CSS se cargan desde CDNs, salvo las fuentes y estilos locales.

## 3. Estructura actual

```text
proyecto_php/
├── index.php
├── DOCUMENTACION.md
├── img/
│   ├── logoSenaFN.png
│   ├── logo_sena.png
│   ├── logo_sena.jpeg
│   └── logo_sena.avif
└── herramientas/
    ├── controlador/
    │   └── loguinControl.php
    ├── include/
    │   ├── antiIntruccion_and_Testin.php
    │   ├── conex.php
    │   └── head.php
    ├── js/
    │   ├── login.js
    │   └── opout.js
    ├── styles/
    │   ├── css/
    │   │   ├── style.css
    │   │   └── menu.css
    │   └── fonts/
    └── vista/
        ├── areas.php
        ├── fooderMenu.php
        ├── head.php
        ├── hederMenu.php
        ├── inici.php
        ├── inicio_principal.php
        ├── menu2.php
        ├── menuInico.php
        ├── rol.php
        └── maquinas.php
```

## 4. Entradas principales

| Ruta | Descripcion | Estado |
|---|---|---|
| `index.php` | Formulario publico de inicio de sesion | Activo |
| `herramientas/vista/inicio_principal.php` | Panel interno posterior al login | Activo, contenido principal basico |
| `herramientas/vista/maquinas.php` | Registro de máquinas | Con guardado en base de datos |
| `herramientas/vista/rol.php` | Formulario de roles | Solo interfaz |
| `herramientas/vista/areas.php` | Formulario de areas | Solo interfaz |
| `herramientas/vista/inici.php` | Prueba aislada de Bootstrap | Experimental |
| `herramientas/vista/menuInico.php` | Variante HTML del menu lateral | Experimental |
| `herramientas/vista/menu2.php` | Variante HTML del menu lateral | Experimental |

## 5. Inicio de sesion

### 5.1 Interfaz publica

El punto de entrada es `index.php`. La pagina contiene:

- Campo `correoUsu` de tipo email.
- Campo `claveUsu` de tipo password.
- Boton `entrarBtn`.
- Logo del SENA.
- Validacion basica realizada por `herramientas/js/login.js`.

La validacion JavaScript muestra alertas si el correo o la clave estan vacios. El envio se realiza mediante jQuery AJAX.

### 5.2 Proceso AJAX

`herramientas/js/login.js` envia una solicitud `POST` a `herramientas/controlador/loguinControl.php` con:

- `opcion`: `iniciarLogueo`.
- `correoUsu`: correo introducido por el usuario.
- `claveUsu`: clave introducida por el usuario.

La respuesta del servidor se compara con:

- `1`: acceso valido; el navegador redirige al panel principal.
- `0`: acceso denegado.
- Cualquier otro valor: respuesta inesperada.

### 5.3 Controlador

`herramientas/controlador/loguinControl.php` admite las opciones:

- `iniciarLogueo`: consulta las credenciales y crea la sesion.
- `activarUsuario`: pendiente; actualmente muestra texto informativo.
- `nueva_clave`: pendiente; actualmente muestra texto informativo.
- `salir`: elimina la sesion y redirige a `index.php`.

La consulta valida el correo y la clave mediante una sentencia preparada. Los datos encontrados se guardan en variables de sesion:

- `idUuarioSesion`: identificador del usuario. Se conserva asi por compatibilidad con el codigo existente.
- `correoUsuSesion`: correo.
- `idrolSesion`: identificador del rol.
- `nombreRolSesion`: nombre del rol.
- `loguinUsuSesion`: nombre abreviado construido con el nombre y apellido.

No se debe usar `idUsuarioSesion` en el codigo nuevo sin definir primero alias compatibles, porque las vistas actuales verifican `idUuarioSesion`.

## 6. Conexion a la base de datos

`herramientas/include/conex.php` crea una conexion mysqli con:

- Host: `localhost`.
- Usuario: `root`.
- Password: vacio.
- Base de datos: `modelo_adso_753`.
- Charset: `utf8`.

Ejemplo de configuracion actual:

```php
$conexion = new mysqli("localhost", "root", "", "modelo_adso_753");
$conexion->set_charset("utf8");
```

La conexion incluye la comprobacion de `connect_error` y finaliza la ejecucion si no puede conectarse.

## 7. Tablas esperadas

### Tabla `usuarios`

Campos utilizados por el login:

| Campo | Uso |
|---|---|
| `idUsuario` | Identificador primario |
| `correoUsuario` | Correo de acceso |
| `contrasenaUsuario` | Clave almacenada |
| `nombresUsuario` | Nombre |
| `apellidosUsuario` | Apellido |
| `idRol` | Rol asociado |

### Tabla `rol`

| Campo | Uso |
|---|---|
| `idRol` | Identificador primario |
| `nombreRol` | Nombre del rol |

Consulta utilizada por el controlador:

```sql
SELECT usu.idUsuario,
       usu.correoUsuario,
       CONCAT(
           SUBSTRING_INDEX(TRIM(nombresUsuario), ' ', 1),
           ' ',
           SUBSTRING_INDEX(TRIM(apellidosUsuario), ' ', 1)
       ) AS usuLoguedao,
       usu.contrasenaUsuario,
       rl.nombreRol,
       rl.idRol
FROM usuarios AS usu
INNER JOIN rol AS rl ON rl.idRol = usu.idRol
WHERE usu.correoUsuario = ?;
```

## 8. Proteccion de las vistas internas

Las paginas protegidas incluyen `herramientas/include/antiIntruccion_and_Testin.php` como primera accion PHP.

El archivo protege las paginas mediante:

- Bloqueo del acceso directo al include.
- Inicio de sesion PHP.
- Comprobacion de `$_SESSION['idUuarioSesion']`.
- Cierre automatico tras 1800 segundos de inactividad.
- Actualizacion de `ultimaActividad`.
- Cabeceras `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy` y `Cache-Control`.
- Cabecera `Content-Security-Policy`.
- Funcion `e()` para escapar texto HTML.
- Funcion `exigirRol()` para restringir vistas segun `idrolSesion`.

Rutas protegidas: `inicio_principal.php`, `maquinas.php`, `rol.php` y `areas.php`.

## 9. Cierre de sesion

El archivo `herramientas/js/opout.js` atiende los botones `opSalir1` y `opSalir2`. Ambos realizan una solicitud AJAX `POST` con:

```text
opcion = salir
```

Despues, el navegador redirige a `../../index.php`. El controlador elimina las variables de sesion, invalida la cookie y ejecuta `session_destroy()`.

## 10. Layout de las vistas protegidas

`herramientas/vista/hederMenu.php` contiene el layout de navegacion:

- Menu lateral responsive.
- Logo `img/logoSenaFN.png`.
- Enlace a Inicio.
- Submenu Gestión con enlaces a Máquinas, Roles, Areas y Rutinas.
- Submenu Reportes.
- Submenu Configuracion.
- Nombre del usuario autenticado.
- Botones de salida para escritorio y dispositivos moviles.

Las paginas protegiadas cargan este menu y utilizan `fooderMenu.php` para cerrar la estructura HTML y cargar Bootstrap y `opout.js`.

## 11. Formularios pendientes

### Máquinas

`maquinas.php` contiene:

- Formulario para nombre y estado de la máquina.
- Guardado en la tabla `maquinas` mediante `maquinasControl.php`.
- Validación para evitar nombres duplicados.

Actualmente el boton Guardar no ejecuta ninguna accion.

### Roles

`rol.php` contiene:

- Campo principal.
- Modal con selector de Almacenista, Aprendiz y Administrador.
- Botones visuales de cerrar y guardar.

No hay insercion ni consulta de datos.

### Areas

`areas.php` contiene:

- Campo principal para el nombre del area.
- Modal con selector de tipo de area.
- Botones visuales de cerrar y guardar.

No hay insercion ni consulta de datos.

## 12. Configuracion de sesiones

El login y el include utilizan modo estricto de sesiones y desactivan el envio de identificadores fuera de cookies.

Configuracion aplicada:

- `session.use_strict_mode`: activo.
- `session.use_only_cookies`: activo.
- Cookie `httponly`: activa.
- Cookie `samesite`: `Lax`.
- Duracion: cookie de sesion del navegador.
- `secure`: condicionado por HTTPS en `session_set_cookie_params()`.

El controlador define ademas `session.cookie_secure = 1` con `ini_set()`. Esta configuracion obliga a la cookie a ser segura independientemente de `session_set_cookie_params()` y puede impedir el acceso por HTTP. Antes de publicar, elimine esa instruccion o reemplacela por el mismo valor condicionado a HTTPS usado en `session_set_cookie_params()`.

## 13. Problemas conocidos y mejoras pendientes

1. `contrasenaUsuario` se compara directamente en SQL. Debe usar `password_hash()` y `password_verify()`.
2. Las credenciales de base de datos estan escritas directamente en `conex.php`.
3. El nombre de sesion `idUuarioSesion` contiene un typo y debe migrarse a `idUsuarioSesion`.
4. `session.cookie_secure = 1` puede romper sesiones en localhost HTTP.
5. Los formularios de roles y areas tienen funcionalidades parciales; el registro de máquinas usa `maquinasControl.php`.
6. Varias vistas (`inici.php`, `menuInico.php`, `menu2.php`) parecen prototipos y no forman parte del flujo principal.
7. `herramientas/include/head.php` esta vacio.
8. `onkeydown="return false"` bloquea herramientas y atajos del navegador, pero no constituye proteccion real; el control de acceso debe mantenerse siempre en el servidor.
9. Las etiquetas HTML como `labelfor` contienen errores de escritura y deben cambiarse a `label for`.
10. Las rutas relativas dependen de la ubicacion exacta de cada vista.
11. Varias paginas usan una version de Bootstrap diferente a otras.

## 14. Requisitos

- PHP 8.0 o posterior.
- Extension mysqli habilitada.
- MySQL o MariaDB.
- Apache o un servidor web capaz de ejecutar PHP.
- Base de datos `modelo_adso_753`.
- Tablas `usuarios` y `rol`.
- Conexion a Internet para los recursos cargados desde CDN.

## 15. Preparacion local

1. Ubicar el proyecto dentro del directorio web de WAMP, por ejemplo `C:\wamp64\www\proyecto_php`.
2. Crear o importar la base `modelo_adso_753`.
3. Crear las tablas `usuarios` y `rol`.
4. Registrar al menos un usuario.
5. Configurar `conex.php` con las credenciales disponibles.
6. Abrir `index.php` desde el servidor local.
7. Confirmar que la conexion AJAX apunta a `herramientas/controlador/loguinControl.php`.

## 16. Despliegue

Para produccion se recomienda:

- Usar HTTPS.
- Guardar las credenciales en variables de entorno o configuracion fuera del repositorio.
- Migrar la clave a un hash seguro.
- Usar `password_verify()`.
- Habilitar secure y httponly solo segun el protocolo real.
- Agregar excepcion global de errores y logs de servidor.
- Implementar CSRF para formularios de escritura.
- Implementar validaciones de datos en el servidor.
- Crear controladores para usuarios, roles y areas.
- Eliminar las paginas y archivos de prueba antes de publicar.
