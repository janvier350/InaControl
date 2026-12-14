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

mysqli_begin_transaction($conexion);
try {
    $stmt = mysqli_prepare($conexion, "DELETE FROM SCH_PALETA WHERE ID_PALETA = ? AND ID_USUARIO = ? AND ES_SISTEMA = 0");
    mysqli_stmt_bind_param($stmt, "ii", $idPaleta, $idUsuario);
    mysqli_stmt_execute($stmt);
    $afectadas = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    if ($afectadas > 0) {
        $stmtColor = mysqli_prepare($conexion, "DELETE FROM SCH_PALETA_COLOR WHERE ID_PALETA = ?");
        mysqli_stmt_bind_param($stmtColor, "i", $idPaleta);
        mysqli_stmt_execute($stmtColor);
        mysqli_stmt_close($stmtColor);

        $stmtUso = mysqli_prepare($conexion, "DELETE FROM SCH_PALETA_USUARIO WHERE ID_PALETA = ?");
        mysqli_stmt_bind_param($stmtUso, "i", $idPaleta);
        mysqli_stmt_execute($stmtUso);
        mysqli_stmt_close($stmtUso);
    }

    mysqli_commit($conexion);
    header("Location: ../SCH_Paletas.php?success=3");
} catch (\mysqli_sql_exception $e) {
    mysqli_rollback($conexion);
    header("Location: ../SCH_Paletas.php?error=" . urlencode($e->getMessage()));
}
mysqli_close($conexion);
?>
