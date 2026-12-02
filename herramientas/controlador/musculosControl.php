<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'])) {
    header('Content-Type: text/html; charset=utf-8');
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

    function entradaMusculo(array $origen, string $clave): string
    {
        $valor = $origen[$clave] ?? '';
        return is_string($valor) ? $valor : '';
    }

    function longitudMusculo(string $texto): int
    {
        return preg_match_all('/./us', $texto, $coincidencias) ?: 0;
    }

    include('../include/conex.php');
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_strict_mode', 1);
    ini_set('session.cookie_secure', $esHttps ? 1 : 0);
    session_start();

    if (empty($_SESSION['idUuarioSesion'])) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo '0';
        exit;
    }

    $opcion = entradaMusculo($_POST, 'opcion');
    $nombre = trim(entradaMusculo($_POST, 'nombre_musculos'));
    $descripcion = trim(entradaMusculo($_POST, 'descripcion_musculos'));
    $idParte = filter_var(entradaMusculo($_POST, 'id_partes'), FILTER_VALIDATE_INT);

    try {
        switch ($opcion) {
            case 'cargarMusculos':
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                    http_response_code(405);
                    echo '0';
                    break;
                }
                if ($nombre === '' || longitudMusculo($nombre) > 100
                    || $descripcion === '' || longitudMusculo($descripcion) > 200
                    || $idParte === false || !in_array($idParte, [4, 7, 8], true)) {
                    http_response_code(422);
                    echo '3';
                    break;
                }

                $consultaDuplicado = $conexion->prepare(
                    'SELECT id_musculos FROM musculos WHERE LOWER(TRIM(nombre_musculos)) = LOWER(?) LIMIT 1'
                );
                if (!$consultaDuplicado) {
                    error_log('musculosControl.php: no se pudo preparar validación de duplicados: ' . $conexion->error);
                    http_response_code(500);
                    echo '4';
                    break;
                }
                $consultaDuplicado->bind_param('s', $nombre);
                $consultaDuplicado->execute();
                $resultadoDuplicado = $consultaDuplicado->get_result();
                $musculoExiste = $resultadoDuplicado->num_rows > 0;
                $consultaDuplicado->close();
                if ($musculoExiste) {
                    echo '1';
                    break;
                }

                $consulta = $conexion->prepare(
                    'INSERT INTO musculos (nombre_musculos, descripcion_musculos, id_partes) VALUES (?, ?, ?)'
                );
                if (!$consulta) {
                    error_log('musculosControl.php: no se pudo preparar INSERT: ' . $conexion->error);
                    http_response_code(500);
                    echo '4';
                    break;
                }
                $consulta->bind_param('ssi', $nombre, $descripcion, $idParte);
                if ($consulta->execute()) {
                    echo '2';
                } else {
                    error_log('musculosControl.php: no se pudo insertar: ' . $consulta->error);
                    http_response_code(500);
                    echo '4';
                }
                $consulta->close();
                break;

            default:
                http_response_code(400);
                echo '0';
                break;
        }
    } catch (Throwable $e) {
        error_log('musculosControl.php: ' . $e->getMessage());
        http_response_code(500);
        echo '4';
    }
} else {
    http_response_code(403);
    exit('Acceso no autorizado.');
}
?>
