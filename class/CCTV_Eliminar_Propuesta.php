<?php
require_once("funciones.php");
require_once("conexionBD.php");
$conexion = conectarse();
session_start();

$idPropuesta = (int)($_POST['idPropuesta'] ?? 0);

if (!$idPropuesta) {
    header("Location: ../CCTV_Redistribucion.php?error=" . urlencode("Propuesta inválida."));
    exit();
}

try {
    $conexion->begin_transaction();
    $stmt1 = mysqli_prepare($conexion, "DELETE FROM CCTV_DISTRIBUCION_DETALLE WHERE ID_PROPUESTA = ?");
    mysqli_stmt_bind_param($stmt1, "i", $idPropuesta);
    mysqli_stmt_execute($stmt1);

    $stmt2 = mysqli_prepare($conexion, "DELETE FROM CCTV_DISTRIBUCION_PROPUESTA WHERE ID_PROPUESTA = ?");
    mysqli_stmt_bind_param($stmt2, "i", $idPropuesta);
    mysqli_stmt_execute($stmt2);

    $conexion->commit();
    header("Location: ../CCTV_Redistribucion.php?success=1");
} catch (\mysqli_sql_exception $e) {
    $conexion->rollback();
    header("Location: ../CCTV_Redistribucion.php?error=" . urlencode("No se pudo eliminar la propuesta."));
}
$conexion->close();
?>
