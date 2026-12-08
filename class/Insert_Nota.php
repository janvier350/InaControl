<?php
require_once("funciones.php");
require_once("conexionBD.php");
$conexion = conectarse();
session_start();

$titulo = trim($_POST['titulo'] ?? '');
$detalle = trim($_POST['detalle'] ?? '');
$idUsuario = $_SESSION['iduser'] ?? null;

if ($titulo === '') {
    header("Location: ../PEND_Notas.php?error=" . urlencode("El título es obligatorio."));
    exit();
}

$stmt = mysqli_prepare($conexion, "INSERT INTO PEND_NOTA (TITULO, DETALLE, ID_USUARIO) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssi", $titulo, $detalle, $idUsuario);

if (mysqli_stmt_execute($stmt)) {
    header("Location: ../PEND_Notas.php?success=1");
} else {
    header("Location: ../PEND_Notas.php?error=" . urlencode(mysqli_error($conexion)));
}
mysqli_stmt_close($stmt);
mysqli_close($conexion);
?>
