<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'])) {
    header('Content-Type: text/plain; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: same-origin');
    header('Cache-Control: no-store, no-cache, must-revalidate');

    $esHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $esHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    function entradaTipoDoc(array $origen, string $clave): string
    {
        $valor = $origen[$clave] ?? '';
        return is_string($valor) ? $valor : '';
    }

    function longitudTipoDoc(string $texto): int
    {
        return preg_match_all('/./us', $texto, $coincidencias) ?: 0;
    }

    require_once '../include/conex.php';
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_strict_mode', 1);
    ini_set('session.cookie_secure', $esHttps ? 1 : 0);
    session_start();

    if (empty($_SESSION['idUuarioSesion'])) {
        http_response_code(401);
        echo '0';
        exit;
    }
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo '0';
        exit;
    }

    $opcion = entradaTipoDoc($_POST, 'opcion');
    $nombre = trim(entradaTipoDoc($_POST, 'txtTipoDoc'));
    if ($opcion !== 'cargarTipoDoc') {
        http_response_code(400);
        echo '0';
        exit;
    }
    if ($nombre === '' || longitudTipoDoc($nombre) > 50) {
        http_response_code(422);
        echo '3';
        exit;
    }

    try {
        $duplicado = $conexion->prepare('SELECT id_tipodoc FROM tipo_doc WHERE LOWER(TRIM(tipodoc)) = LOWER(?) LIMIT 1');
        if (!$duplicado) {
            error_log('tipo_docControl.php: no se pudo preparar la validación de duplicados: ' . $conexion->error);
            http_response_code(500);
            echo '4';
            exit;
        }
        $duplicado->bind_param('s', $nombre);
        $duplicado->execute();
        $resultado = $duplicado->get_result();
        $existe = $resultado->num_rows > 0;
        $duplicado->close();
        if ($existe) {
            echo '1';
            exit;
        }

        $consulta = $conexion->prepare('INSERT INTO tipo_doc (tipodoc) VALUES (?)');
        if (!$consulta) {
            error_log('tipo_docControl.php: no se pudo preparar INSERT: ' . $conexion->error);
            http_response_code(500);
            echo '4';
            exit;
        }
        $consulta->bind_param('s', $nombre);
        if ($consulta->execute()) {
            echo '2';
        } else {
            error_log('tipo_docControl.php: no se pudo insertar: ' . $consulta->error);
            http_response_code(500);
            echo '4';
        }
        $consulta->close();
    } catch (Throwable $e) {
        error_log('tipo_docControl.php: ' . $e->getMessage());
        http_response_code(500);
        echo '4';
    }
} else {
    http_response_code(403);
    exit('Acceso no autorizado.');
}
?>
