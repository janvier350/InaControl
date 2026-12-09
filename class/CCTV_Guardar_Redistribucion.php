<?php
require_once("funciones.php");
require_once("conexionBD.php");
$conexion = conectarse();
session_start();

if (!isset($_SESSION["rol"])) {
    header("Location: ../index.php");
    exit();
}

$asignacionesJson = $_POST['asignaciones'] ?? '[]';
$asignaciones = json_decode($asignacionesJson, true);

if (!is_array($asignaciones)) {
    header("Location: ../CCTV_Redistribucion.php?error=" . urlencode("Datos inválidos."));
    exit();
}

try {
    $conexion->begin_transaction();

    // Respaldo automatico: guarda como propuesta la distribucion REAL tal
    // como estaba justo antes de aplicar este cambio, para poder restaurarla
    // con un clic si algo sale mal.
    $idUsuario = $_SESSION['iduser'] ?? null;
    $nombreRespaldo = 'Respaldo automático antes de aplicar - ' . date('d/m/Y H:i');
    $stmtResp = mysqli_prepare($conexion, "INSERT INTO CCTV_DISTRIBUCION_PROPUESTA (NOMBRE, ID_USUARIO) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmtResp, "si", $nombreRespaldo, $idUsuario);
    mysqli_stmt_execute($stmtResp);
    $idRespaldo = $conexion->insert_id;

    $stmtRespD = mysqli_prepare($conexion, "INSERT INTO CCTV_DISTRIBUCION_DETALLE (ID_PROPUESTA, ID_CAMARA, ID_DVR)
        SELECT ?, ID_CAMARA, ID_DVR FROM CCTV_CAMARA WHERE ESTADO = 'A'");
    mysqli_stmt_bind_param($stmtRespD, "i", $idRespaldo);
    mysqli_stmt_execute($stmtRespD);

    $stmt = mysqli_prepare($conexion, "UPDATE CCTV_CAMARA SET ID_DVR = ? WHERE ID_CAMARA = ?");
    foreach ($asignaciones as $a) {
        $idCamara = (int)($a['idCamara'] ?? 0);
        $idDvrRaw = trim((string)($a['idDvr'] ?? ''));
        if (!$idCamara) { continue; }
        $idDvr = $idDvrRaw === '' ? null : (int)$idDvrRaw;
        mysqli_stmt_bind_param($stmt, "ii", $idDvr, $idCamara);
        mysqli_stmt_execute($stmt);
    }

    $conexion->commit();
    header("Location: ../CCTV_Redistribucion.php?success=1");
} catch (\mysqli_sql_exception $e) {
    $conexion->rollback();
    header("Location: ../CCTV_Redistribucion.php?error=" . urlencode("No se pudo guardar la distribución."));
}
$conexion->close();
?>
