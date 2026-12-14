<?php
require_once("funciones.php");
require_once("conexionBD.php");
$conexion = conectarse();
session_start();

$nombre = trim($_POST['nombre_servicio'] ?? '');
$tipo = trim($_POST['tipo'] ?? '');
$link = trim($_POST['link'] ?? '');
$usuario = trim($_POST['usuario'] ?? '');
$clave = trim($_POST['clave'] ?? '');
$contacto = trim($_POST['contacto'] ?? '');
$fechaVencimiento = trim($_POST['fecha_vencimiento'] ?? '');
$diasAlerta = (int)($_POST['dias_alerta'] ?? 30);
$observacion = trim($_POST['observacion'] ?? '');
$idUsuario = $_SESSION['iduser'] ?? null;

if ($nombre === '' || $tipo === '' || $fechaVencimiento === '') {
    header("Location: ../ACC_Renovaciones.php?error=" . urlencode("Nombre del servicio, tipo y fecha de vencimiento son obligatorios."));
    exit();
}

if ($diasAlerta <= 0) { $diasAlerta = 30; }

$stmt = mysqli_prepare($conexion, "INSERT INTO ACC_SERVICIO (NOMBRE_SERVICIO, TIPO, LINK, USUARIO, CLAVE, CONTACTO, FECHA_VENCIMIENTO, DIAS_ALERTA, OBSERVACION, ID_USUARIO) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sssssssisi", $nombre, $tipo, $link, $usuario, $clave, $contacto, $fechaVencimiento, $diasAlerta, $observacion, $idUsuario);

if (mysqli_stmt_execute($stmt)) {
    header("Location: ../ACC_Renovaciones.php?success=1");
} else {
    header("Location: ../ACC_Renovaciones.php?error=" . urlencode(mysqli_error($conexion)));
}
mysqli_stmt_close($stmt);
mysqli_close($conexion);
?>
