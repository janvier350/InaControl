<?php
require_once("funciones.php");
require_once("conexionBD.php");
$conexion = conectarse();
session_start();

$idUsuario = $_SESSION['iduser'] ?? null;
$idPaleta = (int)($_POST['id_paleta'] ?? 0);
$nombre = trim($_POST['nombre_paleta'] ?? '');
$estados = $_POST['estado'] ?? [];
$fondos = $_POST['color_fondo'] ?? [];
$letras = $_POST['color_letra'] ?? [];

if (!$idUsuario || $idPaleta <= 0 || $nombre === '' || empty($estados)) {
    header("Location: ../SCH_Paletas.php?error=" . urlencode("Faltan datos para actualizar la paleta."));
    exit();
}

$hexValido = function($c) {
    return is_string($c) && preg_match('/^#[0-9A-Fa-f]{6}$/', $c);
};

mysqli_begin_transaction($conexion);
try {
    $stmtCheck = mysqli_prepare($conexion, "SELECT ID_PALETA FROM SCH_PALETA WHERE ID_PALETA = ? AND ID_USUARIO = ? AND ES_SISTEMA = 0");
    mysqli_stmt_bind_param($stmtCheck, "ii", $idPaleta, $idUsuario);
    mysqli_stmt_execute($stmtCheck);
    mysqli_stmt_store_result($stmtCheck);
    $esPropia = mysqli_stmt_num_rows($stmtCheck) > 0;
    mysqli_stmt_close($stmtCheck);

    if (!$esPropia) {
        throw new \RuntimeException("No tienes permiso para editar esta paleta.");
    }

    $stmtNombre = mysqli_prepare($conexion, "UPDATE SCH_PALETA SET NOMBRE = ? WHERE ID_PALETA = ?");
    mysqli_stmt_bind_param($stmtNombre, "si", $nombre, $idPaleta);
    mysqli_stmt_execute($stmtNombre);
    mysqli_stmt_close($stmtNombre);

    $stmtDel = mysqli_prepare($conexion, "DELETE FROM SCH_PALETA_COLOR WHERE ID_PALETA = ?");
    mysqli_stmt_bind_param($stmtDel, "i", $idPaleta);
    mysqli_stmt_execute($stmtDel);
    mysqli_stmt_close($stmtDel);

    $stmtColor = mysqli_prepare($conexion, "INSERT INTO SCH_PALETA_COLOR (ID_PALETA, ESTADO_SOPORTE, COLOR_FONDO, COLOR_LETRA) VALUES (?, ?, ?, ?)");
    foreach ($estados as $i => $estado) {
        $estado = trim($estado);
        if ($estado === '') { continue; }
        $fondo = $hexValido($fondos[$i] ?? null) ? $fondos[$i] : '#C3D4EF';
        $letra = $hexValido($letras[$i] ?? null) ? $letras[$i] : '#000000';
        mysqli_stmt_bind_param($stmtColor, "isss", $idPaleta, $estado, $fondo, $letra);
        mysqli_stmt_execute($stmtColor);
    }
    mysqli_stmt_close($stmtColor);

    mysqli_commit($conexion);
    header("Location: ../SCH_Paletas.php?success=4");
} catch (\Throwable $e) {
    mysqli_rollback($conexion);
    header("Location: ../SCH_Paletas.php?error=" . urlencode($e->getMessage()));
}
mysqli_close($conexion);
?>
