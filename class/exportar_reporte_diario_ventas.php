<?php
session_start();
require_once("funciones.php");
require_once("conexionBD.php");
$conexion = conectarse();

if (!isset($_SESSION["rol"])) {
    header("Location: ../break.php");
    exit();
}

$fechaFiltro = trim($_GET['fecha'] ?? date('Y-m-d'));
$facturaFiltro = trim($_GET['factura'] ?? '');

$sql = "SELECT V.*, P.CODIGO AS PRODUCTO_CODIGO, P.NOMBRE AS PRODUCTO_NOMBRE
        FROM CONT_VENTA V INNER JOIN CONT_PRODUCTO P ON V.ID_PRODUCTO = P.ID_PRODUCTO
        WHERE V.ESTADO = 'A' AND V.FECHA = ?";
$tipos = "s"; $valores = [$fechaFiltro];
if ($facturaFiltro !== '') {
    $sql .= " AND V.FACTURA_NO LIKE ?";
    $tipos .= "s";
    $valores[] = "%$facturaFiltro%";
}
$sql .= " ORDER BY V.CLIENTE ASC, V.FACTURA_NO ASC, V.ID_VENTA ASC";

$stmt = $conexion->prepare($sql);
$stmt->bind_param($tipos, ...$valores);
$stmt->execute();
$res = $stmt->get_result();

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="reporte_diario_ventas_' . $fechaFiltro . '.csv"');

$salida = fopen('php://output', 'w');
fwrite($salida, "\xEF\xBB\xBF"); // BOM UTF-8 para que Excel detecte bien los acentos
fputcsv($salida, ['Fecha', 'Cliente', 'N° Factura', 'ID Venta', 'Código', 'Producto', 'Cantidad', 'Precio', 'Subtotal', 'Retención', 'Total']);

$sumQQ = 0; $sumSubtotal = 0; $sumRetencion = 0; $sumTotal = 0;
while ($row = mysqli_fetch_assoc($res)) {
    $totalACobrar = $row['TOTAL_A_COBRAR'] ?? $row['TOTAL'];
    fputcsv($salida, [
        date('d/m/Y', strtotime($row['FECHA'])),
        $row['CLIENTE'],
        $row['FACTURA_NO'],
        $row['ID_VENTA'],
        $row['PRODUCTO_CODIGO'],
        $row['PRODUCTO_NOMBRE'],
        number_format($row['QQ'], 2, '.', ''),
        number_format($row['PRECIO'], 2, '.', ''),
        number_format($row['TOTAL'], 2, '.', ''),
        number_format($row['VALOR_RETENCION'], 2, '.', ''),
        number_format($totalACobrar, 2, '.', ''),
    ]);
    $sumQQ += $row['QQ'];
    $sumSubtotal += $row['TOTAL'];
    $sumRetencion += $row['VALOR_RETENCION'];
    $sumTotal += $totalACobrar;
}

fputcsv($salida, []);
fputcsv($salida, [
    '', '', '', '', '', 'Totales:',
    number_format($sumQQ, 2, '.', ''),
    '',
    number_format($sumSubtotal, 2, '.', ''),
    number_format($sumRetencion, 2, '.', ''),
    number_format($sumTotal, 2, '.', ''),
]);

fclose($salida);
$conexion->close();
