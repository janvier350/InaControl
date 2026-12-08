<?php
require_once("funciones.php");
require_once("conexionBD.php");
$conexion = conectarse();
session_start();

if (!isset($_SESSION["rol"])) {
    header("Location: ../index.php");
    exit();
}

$nombre = trim($_POST['nombre'] ?? '');
$asignaciones = json_decode($_POST['asignaciones'] ?? '[]', true);
$idUsuario = $_SESSION['iduser'] ?? null;

if ($nombre === '' || !is_array($asignaciones)) {
    header("Location: ../CCTV_Redistribucion.php?error=" . urlencode("Datos inválidos para guardar la propuesta."));
    exit();
}

try {
    $conexion->begin_transaction();

    $stmtP = mysqli_prepare($conexion, "INSERT INTO CCTV_DISTRIBUCION_PROPUESTA (NOMBRE, ID_USUARIO) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmtP, "si", $nombre, $idUsuario);
    mysqli_stmt_execute($stmtP);
    $idPropuesta = $conexion->insert_id;

    $stmtD = mysqli_prepare($conexion, "INSERT INTO CCTV_DISTRIBUCION_DETALLE (ID_PROPUESTA, ID_CAMARA, ID_DVR) VALUES (?, ?, ?)");
    foreach ($asignaciones as $a) {
        $idCamara = (int)($a['idCamara'] ?? 0);
        $idDvrRaw = trim((string)($a['idDvr'] ?? ''));
        if (!$idCamara) { continue; }
        $idDvr = $idDvrRaw === '' ? null : (int)$idDvrRaw;
        mysqli_stmt_bind_param($stmtD, "iii", $idPropuesta, $idCamara, $idDvr);
        mysqli_stmt_execute($stmtD);
    }

    $conexion->commit();
    header("Location: ../CCTV_Redistribucion.php?success=1");
} catch (\mysqli_sql_exception $e) {
    $conexion->rollback();
    header("Location: ../CCTV_Redistribucion.php?error=" . urlencode("No se pudo guardar la propuesta."));
}
$conexion->close();
?>
