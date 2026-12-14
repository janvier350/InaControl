<?php
require_once("funciones.php");
require_once("conexionBD.php");
$conexion = conectarse();
session_start();

$idUsuario = $_SESSION['iduser'] ?? null;
$nombre = trim($_POST['nombre_paleta'] ?? '');
$estados = $_POST['estado'] ?? [];
$fondos = $_POST['color_fondo'] ?? [];
$letras = $_POST['color_letra'] ?? [];

if (!$idUsuario || $nombre === '' || empty($estados)) {
    header("Location: ../SCH_Paletas.php?error=" . urlencode("Faltan datos para crear la paleta."));
    exit();
}

$hexValido = function($c) {
    return is_string($c) && preg_match('/^#[0-9A-Fa-f]{6}$/', $c);
};

mysqli_begin_transaction($conexion);
try {
    $stmt = mysqli_prepare($conexion, "INSERT INTO SCH_PALETA (NOMBRE, ID_USUARIO, ES_SISTEMA) VALUES (?, ?, 0)");
    mysqli_stmt_bind_param($stmt, "si", $nombre, $idUsuario);
    mysqli_stmt_execute($stmt);
    $idPaleta = mysqli_insert_id($conexion);
    mysqli_stmt_close($stmt);

    $stmtColor = mysqli_prepare($conexion, "INSERT INTO SCH_PALETA_COLOR (ID_PALETA, ESTADO_SOPORTE, COLOR_FONDO, COLOR_LETRA) VALUES (?, ?, ?, ?)");
    foreach ($estados as $i => $estado) {
        $estado = trim($estado);
        $fondo = $hexValido($fondos[$i] ?? null) ? $fondos[$i] : '#C3D4EF';
        $letra = $hexValido($letras[$i] ?? null) ? $letras[$i] : '#000000';
        if ($estado === '') { continue; }
        mysqli_stmt_bind_param($stmtColor, "isss", $idPaleta, $estado, $fondo, $letra);
        mysqli_stmt_execute($stmtColor);
    }
    mysqli_stmt_close($stmtColor);

    mysqli_commit($conexion);
    header("Location: ../SCH_Paletas.php?success=1");
} catch (\mysqli_sql_exception $e) {
    mysqli_rollback($conexion);
    header("Location: ../SCH_Paletas.php?error=" . urlencode($e->getMessage()));
}
mysqli_close($conexion);
?>
