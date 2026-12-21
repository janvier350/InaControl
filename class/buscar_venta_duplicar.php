<?php
session_start();
require_once("funciones.php");
require_once("conexionBD.php");
$conexion = conectarse();

header('Content-Type: application/json; charset=UTF-8');

if (!isset($_SESSION["rol"])) {
    http_response_code(401);
    echo json_encode([]);
    exit();
}

$facturaFiltro = trim($_GET['factura'] ?? '');

if ($facturaFiltro === '') {
    echo json_encode([]);
    exit();
}

$sql = "SELECT V.ID_VENTA, V.FECHA, V.CLIENTE, V.FACTURA_NO, V.TIPO, V.ID_PRODUCTO, V.QQ, V.PRECIO,
               P.CODIGO AS PRODUCTO_CODIGO, P.NOMBRE AS PRODUCTO_NOMBRE
        FROM CONT_VENTA V
        INNER JOIN CONT_PRODUCTO P ON V.ID_PRODUCTO = P.ID_PRODUCTO
        WHERE V.ESTADO = 'A' AND V.FACTURA_NO LIKE ?
        ORDER BY V.FECHA DESC, V.ID_VENTA DESC
        LIMIT 20";
$stmt = mysqli_prepare($conexion, $sql);
$like = "%$facturaFiltro%";
mysqli_stmt_bind_param($stmt, "s", $like);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

$filas = [];
while ($f = mysqli_fetch_assoc($res)) {
    $filas[] = $f;
}

echo json_encode($filas);
mysqli_stmt_close($stmt);
mysqli_close($conexion);
?>
