<?php
require_once("funciones.php");
require_once("conexionBD.php");
$conexion = conectarse();
session_start();

$idUsuario = $_SESSION['iduser'] ?? null;
$idPaleta = (int)($_POST['id_paleta'] ?? 0);

if (!$idUsuario || $idPaleta <= 0) {
    header("Location: ../SCH_Paletas.php?error=" . urlencode("Paleta inválida."));
    exit();
}

$stmt = mysqli_prepare($conexion, "INSERT INTO SCH_PALETA_USUARIO (ID_USUARIO, ID_PALETA) VALUES (?, ?) ON DUPLICATE KEY UPDATE ID_PALETA = VALUES(ID_PALETA)");
mysqli_stmt_bind_param($stmt, "ii", $idUsuario, $idPaleta);

if (mysqli_stmt_execute($stmt)) {
    header("Location: ../SCH_Paletas.php?success=2");
} else {
    header("Location: ../SCH_Paletas.php?error=" . urlencode(mysqli_error($conexion)));
}
mysqli_stmt_close($stmt);
mysqli_close($conexion);
?>
