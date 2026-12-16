<?php
session_start();
require_once("funciones.php");
require_once("conexionBD.php");
require_once("auditoria.php");
$conexion = conectarse();

if (!isset($_SESSION["rol"])) {
    header("Location: ../break.php");
    exit();
}

$usuarioFiltro = trim($_GET['usuario'] ?? '');
$moduloFiltro  = trim($_GET['modulo'] ?? '');
$accionFiltro  = trim($_GET['accion'] ?? '');
$desdeFiltro   = trim($_GET['desde'] ?? '');
$hastaFiltro   = trim($_GET['hasta'] ?? '');
$buscarFiltro  = trim($_GET['buscar'] ?? '');

[$where, $tipos, $valores] = construirFiltrosAuditoria($usuarioFiltro, $moduloFiltro, $accionFiltro, $desdeFiltro, $hastaFiltro, $buscarFiltro);

$sql = "SELECT FECHA_HORA, USUARIO, ROL, MODULO, ACCION, DETALLE, ENTIDAD_ID, IP, DISPOSITIVO, UBICACION
        FROM AUDIT_LOG $where ORDER BY FECHA_HORA DESC";
if ($tipos !== '') {
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param($tipos, ...$valores);
    $stmt->execute();
    $res = $stmt->get_result();
} else {
    $res = $conexion->query($sql);
}

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="bitacora_auditoria_' . date('Y-m-d_His') . '.csv"');

$salida = fopen('php://output', 'w');
fwrite($salida, "\xEF\xBB\xBF"); // BOM UTF-8 para que Excel detecte bien los acentos
fputcsv($salida, ['Fecha/hora', 'Usuario', 'Rol', 'Módulo', 'Acción', 'Detalle', 'Registro #', 'IP', 'Dispositivo', 'Ubicación']);

while ($row = mysqli_fetch_assoc($res)) {
    fputcsv($salida, [
        date('d/m/Y H:i', strtotime($row['FECHA_HORA'])),
        $row['USUARIO'],
        $row['ROL'],
        $row['MODULO'],
        $row['ACCION'],
        $row['DETALLE'],
        $row['ENTIDAD_ID'],
        $row['IP'],
        $row['DISPOSITIVO'],
        $row['UBICACION'],
    ]);
}
fclose($salida);
$conexion->close();
