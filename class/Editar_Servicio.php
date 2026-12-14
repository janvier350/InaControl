<?php
require_once("funciones.php");
require_once("conexionBD.php");
$conexion = conectarse();
session_start();

$idServicio = (int)($_POST['id_servicio'] ?? 0);
$nombre = trim($_POST['nombre_servicio'] ?? '');
$tipo = trim($_POST['tipo'] ?? '');
$link = trim($_POST['link'] ?? '');
$usuario = trim($_POST['usuario'] ?? '');
$clave = trim($_POST['clave'] ?? '');
$contacto = trim($_POST['contacto'] ?? '');
$fechaVencimiento = trim($_POST['fecha_vencimiento'] ?? '');
$diasAlerta = (int)($_POST['dias_alerta'] ?? 30);
$observacion = trim($_POST['observacion'] ?? '');

if ($idServicio <= 0 || $nombre === '' || $tipo === '' || $fechaVencimiento === '') {
    header("Location: ../ACC_Renovaciones.php?error=" . urlencode("Datos incompletos para editar el servicio."));
    exit();
}

if ($diasAlerta <= 0) { $diasAlerta = 30; }

$stmt = mysqli_prepare($conexion, "UPDATE ACC_SERVICIO SET NOMBRE_SERVICIO=?, TIPO=?, LINK=?, USUARIO=?, CLAVE=?, CONTACTO=?, FECHA_VENCIMIENTO=?, DIAS_ALERTA=?, OBSERVACION=? WHERE ID_SERVICIO=?");
mysqli_stmt_bind_param($stmt, "sssssssisi", $nombre, $tipo, $link, $usuario, $clave, $contacto, $fechaVencimiento, $diasAlerta, $observacion, $idServicio);

if (mysqli_stmt_execute($stmt)) {
    header("Location: ../ACC_Renovaciones.php?success=2");
} else {
    header("Location: ../ACC_Renovaciones.php?error=" . urlencode(mysqli_error($conexion)));
}
mysqli_stmt_close($stmt);
mysqli_close($conexion);
?>
