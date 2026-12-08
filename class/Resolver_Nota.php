<?php
require_once("funciones.php");
require_once("conexionBD.php");
$conexion = conectarse();
session_start();

$idNota = (int)($_POST['idNota'] ?? 0);
$estado = ($_POST['estado'] ?? 'RESUELTO') === 'PENDIENTE' ? 'PENDIENTE' : 'RESUELTO';

if (!$idNota) {
    header("Location: ../PEND_Notas.php?error=" . urlencode("Nota inválida."));
    exit();
}

if ($estado === 'RESUELTO') {
    $stmt = mysqli_prepare($conexion, "UPDATE PEND_NOTA SET ESTADO = 'RESUELTO', FECHA_RESUELTO = NOW() WHERE ID_NOTA = ?");
} else {
    $stmt = mysqli_prepare($conexion, "UPDATE PEND_NOTA SET ESTADO = 'PENDIENTE', FECHA_RESUELTO = NULL WHERE ID_NOTA = ?");
}
mysqli_stmt_bind_param($stmt, "i", $idNota);

if (mysqli_stmt_execute($stmt)) {
    header("Location: ../PEND_Notas.php?success=1");
} else {
    header("Location: ../PEND_Notas.php?error=" . urlencode(mysqli_error($conexion)));
}
mysqli_stmt_close($stmt);
mysqli_close($conexion);
?>
