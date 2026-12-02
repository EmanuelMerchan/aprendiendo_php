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

    function entradaEjercicio(array $origen, string $clave): string
    {
        $valor = $origen[$clave] ?? '';
        return is_string($valor) ? $valor : '';
    }

    function longitudEjercicio(string $texto): int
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

    $opcion = entradaEjercicio($_POST, 'opcion');
    $nombre = trim(entradaEjercicio($_POST, 'txtEjercicio'));
    $repeticiones = filter_var(entradaEjercicio($_POST, 'txtRepeticiones'), FILTER_VALIDATE_INT);
    $descripcion = trim(entradaEjercicio($_POST, 'txtDescripcion'));
    $url = trim(entradaEjercicio($_POST, 'txtUrlVideo'));
    $idMusculo = filter_var(entradaEjercicio($_POST, 'idMusculo_FK'), FILTER_VALIDATE_INT);
    $idMaquina = filter_var(entradaEjercicio($_POST, 'idMaquina_FK'), FILTER_VALIDATE_INT);
    $series = filter_var(entradaEjercicio($_POST, 'txtSeries'), FILTER_VALIDATE_INT);

    if ($opcion !== 'cargarEjercicios') {
        http_response_code(400);
        echo '0';
        exit;
    }

    if ($nombre === '' || longitudEjercicio($nombre) > 100
        || $repeticiones === false || $repeticiones < 1
        || $descripcion === '' || longitudEjercicio($descripcion) > 200
        || ($url !== '' && (longitudEjercicio($url) > 200 || filter_var($url, FILTER_VALIDATE_URL) === false))
        || $idMusculo === false || $idMusculo < 1
        || $idMaquina === false || $idMaquina < 1
        || $series === false || $series < 1) {
        http_response_code(422);
        echo '3';
        exit;
    }

    try {
        $consultaDuplicado = $conexion->prepare(
            'SELECT id_ejercicios FROM ejercicios WHERE LOWER(TRIM(nombres_ejercicios)) = LOWER(?) LIMIT 1'
        );
        if (!$consultaDuplicado) {
            error_log('ejerciciosControl.php: no se pudo preparar la validación de duplicados: ' . $conexion->error);
            http_response_code(500);
            echo '4';
            exit;
        }
        $consultaDuplicado->bind_param('s', $nombre);
        $consultaDuplicado->execute();
        $resultadoDuplicado = $consultaDuplicado->get_result();
        $ejercicioExiste = $resultadoDuplicado->num_rows > 0;
        $consultaDuplicado->close();
        if ($ejercicioExiste) {
            echo '1';
            exit;
        }

        $consulta = $conexion->prepare(
            'INSERT INTO ejercicios (nombres_ejercicios, repeticiones_ejercicios, descripcion_ejercicios, url_ejercicios, id_musculos, id_maquinas, series) VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        if (!$consulta) {
            error_log('ejerciciosControl.php: no se pudo preparar INSERT: ' . $conexion->error);
            http_response_code(500);
            echo '4';
            exit;
        }

        $consulta->bind_param('sissiii', $nombre, $repeticiones, $descripcion, $url, $idMusculo, $idMaquina, $series);
        if ($consulta->execute()) {
            echo '2';
        } else {
            error_log('ejerciciosControl.php: no se pudo insertar: ' . $consulta->error);
            http_response_code(500);
            echo '4';
        }
        $consulta->close();
    } catch (Throwable $e) {
        error_log('ejerciciosControl.php: ' . $e->getMessage());
        http_response_code(500);
        echo '4';
    }
} else {
    http_response_code(403);
    exit('Acceso no autorizado.');
}
?>
