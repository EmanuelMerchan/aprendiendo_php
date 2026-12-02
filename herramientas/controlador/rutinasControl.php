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

    /** Devuelve el parámetro solo si es texto. */
    function entradaRutina(array $origen, string $clave): string
    {
        $valor = $origen[$clave] ?? '';
        return is_string($valor) ? $valor : '';
    }

    function longitudRutina(string $texto): int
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

    $opcion = entradaRutina($_POST, 'opcion');
    $nombre = trim(entradaRutina($_POST, 'nombre_rutinas'));
    $instructor = filter_var(entradaRutina($_POST, 'id_instructor'), FILTER_VALIDATE_INT);
    $nivel = trim(entradaRutina($_POST, 'nivel_rutina'));
    $objetivo = trim(entradaRutina($_POST, 'objetivo_rutina'));
    $nivelesValidos = [
        'principiante' => 'Principiante',
        'intermedio' => 'Intermedio',
        'avanzado' => 'Avanzado',
    ];
    $nivelNormalizado = strtolower($nivel);
    $nivel = $nivelesValidos[$nivelNormalizado] ?? '';

    try {
        switch ($opcion) {
            case 'cargarRutinas':
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                    http_response_code(405);
                    echo '0';
                    break;
                }
                if ($nombre === '' || longitudRutina($nombre) > 100
                    || $instructor === false || !in_array($instructor, [3, 4, 5], true)
                    || $nivel === ''
                    || $objetivo === '' || longitudRutina($objetivo) > 200) {
                    http_response_code(422);
                    echo '3';
                    break;
                }

                $consultaDuplicado = $conexion->prepare('SELECT id_rutinas FROM rutinas WHERE LOWER(TRIM(nombre_rutinas)) = LOWER(?) LIMIT 1');
                if (!$consultaDuplicado) {
                    error_log('rutinasControl.php: no se pudo preparar la validación de duplicados: ' . $conexion->error);
                    http_response_code(500);
                    echo '4';
                    break;
                }
                $consultaDuplicado->bind_param('s', $nombre);
                $consultaDuplicado->execute();
                $resultadoDuplicado = $consultaDuplicado->get_result();
                $rutinaExiste = $resultadoDuplicado->num_rows > 0;
                $consultaDuplicado->close();
                if ($rutinaExiste) {
                    echo '1';
                    break;
                }

                $query = 'INSERT INTO rutinas (nombre_rutinas, id_instructores, nivel_rutina, objetivo_rutina) VALUES (?, ?, ?, ?)';
                $resultQuery = $conexion->prepare($query);
                if (!$resultQuery) {
                    error_log('rutinasControl.php: no se pudo preparar INSERT: ' . $conexion->error);
                    http_response_code(500);
                    echo '4';
                    break;
                }
                $resultQuery->bind_param('siss', $nombre, $instructor, $nivel, $objetivo);
                if ($resultQuery->execute()) {
                    echo '2';
                } else {
                    error_log('rutinasControl.php: no se pudo insertar: ' . $resultQuery->error);
                    http_response_code(500);
                    echo '4';
                }
                $resultQuery->close();
                break;

            default:
                http_response_code(400);
                echo '0';
                break;
        }
    } catch (Throwable $e) {
        error_log('rutinasControl.php: ' . $e->getMessage());
        http_response_code(500);
        echo '4';
    }
} else {
    http_response_code(403);
    exit('Acceso no autorizado.');
}
?>
