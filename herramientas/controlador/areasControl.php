<?php
if (realpath(__FILE__) === realpath($_SERVER["SCRIPT_FILENAME"])) {
    // Cabeceras de seguridad ----------
    header('Content-Type: text/html; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: same-origin');
    header('Cache-Control: no-store, no-cache, must-revalidate');
    // ---------- Sesión ----------
    // 'secure' solo se activa si hay HTTPS, para que siga funcionando en localhost por HTTP.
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
    function cerrarSesion(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $p['path'],
                'domain' => $p['domain'],
                'secure' => $p['secure'],
                'httponly' => $p['httponly'],
                'samesite' => $p['samesite'] ?: 'Lax',
            ]);
        }
        session_destroy();
    }
    /** Devuelve el parámetro solo si es texto (evita arreglos como correoUsu[]=x). */
    function entrada(array $origen, string $clave): string
    {
        $valor = $origen[$clave] ?? '';
        return is_string($valor) ? $valor : '';
    }
    function redirigirInicio(): void
    {
        header('Location: ../../index.php');
        exit;
    }
    include('../include/conex.php');
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_strict_mode', 1);
    ini_set('session.cookie_secure', 1);
    session_start();

    // Validar sesión de usuario (igual que antiIntruccion_and_Testin.php - nota el typo: idUuarioSesion)
    if (empty($_SESSION['idUuarioSesion'])) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'No autenticado']);
        exit;
    }

    $opcion = entrada($_POST, 'opcion');
    if ($opcion === '') {
        $opcion = entrada($_GET, 'opcion');
    }
    $txtArea = trim(entrada($_POST, 'txtArea'));

    // Para listarCentros no se requiere txtArea
    if ($opcion !== 'listarCentros' && (!isset($opcion) || !isset($txtArea))) {
        redirigirInicio();
        return;
    }
    if ($opcion === 'listarCentros') {
        // permitir sin txtArea
    } elseif (!isset($opcion) || !isset($txtArea)) {
        redirigirInicio();
        return;
    }

    try {
        switch ($opcion) {
            case 'cargarAreas':
                // Las credenciales solo se aceptan por POST (nunca en la URL)
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                    http_response_code(405);
                    echo '0';
                    break;
                }
                $estado = '0';
                $query = "SELECT nombreArea
                            FROM area
                            WHERE nombreArea = ?";
                $resultQuery = $conexion->prepare($query);
                $resultQuery->bind_param("s", $txtArea);
                $resultQuery->execute();
                $vector = $resultQuery->get_result();
                while ($datos_fila = $vector->fetch_assoc()) {
                    $estado = '1';
                }
                if($estado=='0')   {
                $idCentro = (int)entrada($_POST, 'idCentro_FK');
                $query = "INSERT INTO area (nombreArea, idCentro_FK) VALUES (?, ?)";
                $resultQuery = $conexion->prepare($query);
                $resultQuery->bind_param("si", $txtArea, $idCentro);
                if ($resultQuery->execute()) {
                    $estado = '2'; // Insertado correctamente
                } else {
                    $estado = '3'; // Error al insertar
                }
                }
                echo $estado;
                $resultQuery->close();
                break;
        }
    } catch (Throwable $e) {
        // El detalle va al log del servidor, nunca al navegador
        error_log('areasControl.php: ' . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Error interno']);
    }
} else {
    redirigirInicio();
}
?>