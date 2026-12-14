<?php
require_once("funciones.php");
require_once("conexionBD.php");
$conexion = conectarse();
session_start();

$idServicio = (int)($_POST['id_servicio'] ?? 0);
$estado = trim($_POST['estado'] ?? 'I');
if (!in_array($estado, ['A', 'I'], true)) { $estado = 'I'; }

if ($idServicio <= 0) {
    header("Location: ../ACC_Renovaciones.php?error=" . urlencode("Servicio inválido."));
    exit();
}

$stmt = mysqli_prepare($conexion, "UPDATE ACC_SERVICIO SET ESTADO=? WHERE ID_SERVICIO=?");
mysqli_stmt_bind_param($stmt, "si", $estado, $idServicio);

if (mysqli_stmt_execute($stmt)) {
    header("Location: ../ACC_Renovaciones.php?success=3");
} else {
    header("Location: ../ACC_Renovaciones.php?error=" . urlencode(mysqli_error($conexion)));
}
mysqli_stmt_close($stmt);
mysqli_close($conexion);
?>
