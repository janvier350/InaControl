<?php
// Pagina temporal de diagnostico para la bitacora de auditoria.
// Visitarla una vez logueado, ver el resultado, y luego se puede borrar.
session_start();
require_once("funciones.php");
require_once("conexionBD.php");

header('Content-Type: text/plain; charset=utf-8');

if (!isset($_SESSION["rol"])) {
    echo "No hay sesion activa. Inicia sesion primero y vuelve a cargar esta pagina.\n";
    exit;
}

echo "Usuario en sesion: " . ($_SESSION['username'] ?? '(sin username)') . "\n";
echo "iduser en sesion: " . ($_SESSION['iduser'] ?? '(sin iduser)') . "\n";
echo "rol en sesion: " . ($_SESSION['rol'] ?? '(sin rol)') . "\n\n";

try {
    $conexion = conectarse();
    echo "Conexion a la base de datos: OK.\n";

    $existe = $conexion->query("SHOW TABLES LIKE 'AUDIT_LOG'");
    if ($existe->num_rows === 0) {
        echo "ERROR: la tabla AUDIT_LOG no existe en esta base de datos.\n";
        exit;
    }
    echo "La tabla AUDIT_LOG existe.\n\n";

    echo "Intentando insertar un registro de prueba (sin atrapar errores, para ver el mensaje real)...\n";

    $idUsuario = $_SESSION['iduser'] ?? null;
    $usuario   = $_SESSION['username'] ?? null;
    $rol       = $_SESSION['rol'] ?? null;
    $modulo    = 'Prueba';
    $accion    = 'PRUEBA';
    $entidad   = null;
    $entidadId = null;
    $detalle   = 'Entrada de prueba desde test_auditoria.php';
    $ip        = $_SERVER['REMOTE_ADDR'] ?? null;
    $dispositivo = 'Prueba manual';
    $ubicacion   = null;

    $stmt = $conexion->prepare(
        "INSERT INTO AUDIT_LOG
            (ID_USUARIO, USUARIO, ROL, MODULO, ACCION, ENTIDAD, ENTIDAD_ID, DETALLE, IP, DISPOSITIVO, UBICACION)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    if (!$stmt) {
        echo "ERROR en prepare(): " . $conexion->error . "\n";
        exit;
    }
    $stmt->bind_param(
        "isssssissss",
        $idUsuario, $usuario, $rol, $modulo, $accion, $entidad, $entidadId, $detalle, $ip, $dispositivo, $ubicacion
    );
    $stmt->execute();
    $stmt->close();

    echo "INSERT ejecutado sin excepciones.\n\n";

    $check = $conexion->query("SELECT COUNT(*) AS total FROM AUDIT_LOG WHERE MODULO='Prueba'");
    $row = $check->fetch_assoc();
    echo "Filas con MODULO='Prueba' en la tabla ahora mismo: " . $row['total'] . "\n";

    if ((int)$row['total'] > 0) {
        echo "\nEXITO: la insercion funciona correctamente. El problema debe estar en otro lado (revisar que se este llamando a registrarAuditoria() en el flujo real).\n";
    }
} catch (\Throwable $e) {
    echo "\nEXCEPCION CAPTURADA (esta es la causa real):\n";
    echo get_class($e) . ": " . $e->getMessage() . "\n";
    echo "Archivo: " . $e->getFile() . " linea " . $e->getLine() . "\n";
}
