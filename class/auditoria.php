<?php
// Bitacora de auditoria: registra quien crea/edita/elimina que, desde donde.
// Uso: require_once("auditoria.php"); registrarAuditoria($conexion, 'Ventas', 'CREÓ', 'Venta #123 - Vicarleg S.A. ($3,410.00)', idEntidad: 123);

function obtenerIpCliente() {
    $candidatos = ['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
    foreach ($candidatos as $campo) {
        if (!empty($_SERVER[$campo])) {
            $ip = trim(explode(',', $_SERVER[$campo])[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP)) {
                return $ip;
            }
        }
    }
    return $_SERVER['REMOTE_ADDR'] ?? null;
}

function detectarDispositivo($userAgent) {
    $ua = $userAgent ?? '';

    if (preg_match('/Android/i', $ua))            { $tipo = 'Teléfono';    $so = 'Android'; }
    elseif (preg_match('/iPad/i', $ua))            { $tipo = 'Tablet';      $so = 'iPadOS'; }
    elseif (preg_match('/iPhone/i', $ua))          { $tipo = 'Teléfono';    $so = 'iOS'; }
    elseif (preg_match('/Windows/i', $ua))         { $tipo = 'Computadora'; $so = 'Windows'; }
    elseif (preg_match('/Macintosh|Mac OS/i', $ua)){ $tipo = 'Computadora'; $so = 'macOS'; }
    elseif (preg_match('/Linux/i', $ua))           { $tipo = 'Computadora'; $so = 'Linux'; }
    else                                            { $tipo = 'Dispositivo'; $so = 'Desconocido'; }

    if (preg_match('/Edg\//i', $ua))        { $navegador = 'Edge'; }
    elseif (preg_match('/OPR\//i', $ua))    { $navegador = 'Opera'; }
    elseif (preg_match('/Firefox/i', $ua))  { $navegador = 'Firefox'; }
    elseif (preg_match('/Chrome/i', $ua))   { $navegador = 'Chrome'; }
    elseif (preg_match('/Safari/i', $ua))   { $navegador = 'Safari'; }
    else                                     { $navegador = 'Navegador'; }

    return ['tipo' => $tipo, 'so' => $so, 'navegador' => $navegador, 'texto' => "$tipo $so · $navegador"];
}

function obtenerUbicacion($ip) {
    if (!$ip || !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
        return null; // IP privada/local (ej. pruebas desde el mismo servidor), no tiene sentido geolocalizar
    }

    // Cache en sesion: si el mismo usuario hace varias acciones seguidas, solo se consulta una vez
    if (isset($_SESSION['_geo_cache']) && ($_SESSION['_geo_cache']['ip'] ?? null) === $ip) {
        return $_SESSION['_geo_cache']['ubicacion'];
    }

    $ubicacion = null;
    if (function_exists('curl_init')) {
        $ch = curl_init("http://ip-api.com/json/" . urlencode($ip) . "?fields=status,city,country");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 2,
            CURLOPT_CONNECTTIMEOUT => 2,
        ]);
        $respuesta = curl_exec($ch);
        curl_close($ch);

        if ($respuesta) {
            $datos = json_decode($respuesta, true);
            if (($datos['status'] ?? '') === 'success') {
                $partes = array_filter([$datos['city'] ?? '', $datos['country'] ?? '']);
                $ubicacion = $partes ? implode(', ', $partes) : null;
            }
        }
    }

    $_SESSION['_geo_cache'] = ['ip' => $ip, 'ubicacion' => $ubicacion];
    return $ubicacion;
}

/**
 * Registra una entrada en la bitacora de auditoria. Nunca interrumpe el flujo
 * principal de la pagina (si la tabla no existe todavia o falla, solo se
 * registra en el error_log del servidor).
 */
function registrarAuditoria($conexion, $modulo, $accion, $detalle, $entidad = null, $entidadId = null) {
    try {
        $idUsuario = $_SESSION['iduser'] ?? null;
        $usuario   = $_SESSION['username'] ?? ($_SESSION['user'] ?? null);
        $rol       = $_SESSION['rol'] ?? null;
        $ip        = obtenerIpCliente();
        $dispositivo = detectarDispositivo($_SERVER['HTTP_USER_AGENT'] ?? '')['texto'];
        $ubicacion   = obtenerUbicacion($ip);
        $fechaHora   = (new \DateTime('now', new \DateTimeZone('America/Guayaquil')))->format('Y-m-d H:i:s');

        $stmt = $conexion->prepare(
            "INSERT INTO AUDIT_LOG
                (FECHA_HORA, ID_USUARIO, USUARIO, ROL, MODULO, ACCION, ENTIDAD, ENTIDAD_ID, DETALLE, IP, DISPOSITIVO, UBICACION)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param(
            "sisssssissss",
            $fechaHora, $idUsuario, $usuario, $rol, $modulo, $accion, $entidad, $entidadId, $detalle, $ip, $dispositivo, $ubicacion
        );
        $stmt->execute();
        $stmt->close();
    } catch (\Throwable $e) {
        error_log("Auditoria: " . $e->getMessage());
    }
}

/**
 * Construye la clausula WHERE + bind_param para filtrar AUDIT_LOG, reutilizada
 * por AUDIT_Bitacora.php y class/exportar_auditoria.php.
 */
function construirFiltrosAuditoria($usuarioFiltro, $moduloFiltro, $accionFiltro, $desdeFiltro, $hastaFiltro, $buscarFiltro) {
    $condiciones = [];
    $tipos = '';
    $valores = [];

    if ($usuarioFiltro !== '') {
        $condiciones[] = 'USUARIO = ?';
        $tipos .= 's';
        $valores[] = $usuarioFiltro;
    }
    if ($moduloFiltro !== '') {
        $condiciones[] = 'MODULO = ?';
        $tipos .= 's';
        $valores[] = $moduloFiltro;
    }
    if ($accionFiltro !== '') {
        $condiciones[] = 'ACCION = ?';
        $tipos .= 's';
        $valores[] = $accionFiltro;
    }
    if ($desdeFiltro !== '') {
        $condiciones[] = 'FECHA_HORA >= ?';
        $tipos .= 's';
        $valores[] = $desdeFiltro . ' 00:00:00';
    }
    if ($hastaFiltro !== '') {
        $condiciones[] = 'FECHA_HORA <= ?';
        $tipos .= 's';
        $valores[] = $hastaFiltro . ' 23:59:59';
    }
    if ($buscarFiltro !== '') {
        $condiciones[] = '(ENTIDAD LIKE ? OR USUARIO LIKE ? OR DETALLE LIKE ?)';
        $tipos .= 'sss';
        $like = '%' . $buscarFiltro . '%';
        $valores[] = $like;
        $valores[] = $like;
        $valores[] = $like;
    }

    $where = $condiciones ? ('WHERE ' . implode(' AND ', $condiciones)) : '';
    return [$where, $tipos, $valores];
}
