<?php
require_once("funciones.php");
require_once("conexionBD.php");
$conexion = conectarse();
session_start();

$idNota = (int)($_POST['idNota'] ?? 0);

if (!$idNota) {
    header("Location: ../PEND_Notas.php?error=" . urlencode("Nota inválida."));
    exit();
}

$stmt = mysqli_prepare($conexion, "DELETE FROM PEND_NOTA WHERE ID_NOTA = ?");
mysqli_stmt_bind_param($stmt, "i", $idNota);

if (mysqli_stmt_execute($stmt)) {
    header("Location: ../PEND_Notas.php?success=1");
} else {
    header("Location: ../PEND_Notas.php?error=" . urlencode(mysqli_error($conexion)));
}
mysqli_stmt_close($stmt);
mysqli_close($conexion);
?>
