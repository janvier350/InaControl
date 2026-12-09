<?php
require_once("funciones.php");
require_once("conexionBD.php");
$conexion = conectarse();
session_start();

$nombre = trim($_POST['nombre'] ?? '');

if ($nombre === '') {
    echo "<script>alert('El nombre de la zona es obligatorio.'); history.back();</script>";
    exit();
}

$stmtChk = mysqli_prepare($conexion, "SELECT ID_ZONA FROM CCTV_ZONA WHERE NOMBRE = ?");
mysqli_stmt_bind_param($stmtChk, "s", $nombre);
mysqli_stmt_execute($stmtChk);
if (mysqli_stmt_get_result($stmtChk)->fetch_assoc()) {
    echo "<script>alert('Esa zona ya existe.'); window.location.href = '../CCTV_Camaras.php';</script>";
    exit();
}

$stmt = mysqli_prepare($conexion, "INSERT INTO CCTV_ZONA (NOMBRE) VALUES (?)");
mysqli_stmt_bind_param($stmt, "s", $nombre);

if (mysqli_stmt_execute($stmt)) {
    echo "<script>alert('Zona agregada correctamente.'); window.location.href = '../CCTV_Camaras.php';</script>";
} else {
    echo "<script>alert('Error al agregar la zona: " . addslashes($conexion->error) . "'); history.back();</script>";
}
mysqli_stmt_close($stmt);
mysqli_close($conexion);
?>
