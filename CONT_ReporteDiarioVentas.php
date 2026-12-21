<!doctype html>
<html lang="es">
<?php
ob_start();
session_start();
require_once("class/funciones.php");
require_once("class/conexionBD.php");
$conexion = conectarse();

if(!isset($_SESSION["rol"])){
    header("Location: break.php");
    exit();
}else {
    $now = time();
    if ($now > $_SESSION['expire']) {
        session_destroy();
        header("Location: expirada.php");
        exit();
    }
}
$rol_usuario = $_SESSION["rol"];

$fechaFiltro = trim($_GET['fecha'] ?? date('Y-m-d'));
$facturaFiltro = trim($_GET['factura'] ?? '');

$errorTabla = null;
$filas = [];
$sumQQ = 0; $sumSubtotal = 0; $sumRetencion = 0; $sumTotal = 0;

try {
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
    while ($row = mysqli_fetch_assoc($res)) {
        $filas[] = $row;
        $sumQQ += $row['QQ'];
        $sumSubtotal += $row['TOTAL'];
        $sumRetencion += $row['VALOR_RETENCION'];
        $sumTotal += $row['TOTAL_A_COBRAR'] ?? $row['TOTAL'];
    }
} catch (\Throwable $e) {
    $errorTabla = "No se pudo cargar el reporte: " . $e->getMessage();
}
?>
<head>
    <meta charset="utf-8">
    <title>Reporte Diario de Ventas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="./main.css" rel="stylesheet">
    <style>
        .fila-reporte td { vertical-align: middle; font-size: 0.86rem; }
    </style>
</head>
<body>
<div class="app-container app-theme-white body-tabs-shadow fixed-sidebar fixed-header">
    <div class="app-header header-shadow">
        <div class="app-header__logo">
            <div class="logo-src"></div>
            <div class="header__pane ml-auto">
                <button type="button" class="hamburger close-sidebar-btn hamburger--elastic" data-class="closed-sidebar">
                    <span class="hamburger-box"><span class="hamburger-inner"></span></span>
                </button>
            </div>
        </div>
        <div class="app-header__content">
            <div class="app-header-right">
                <div class="widget-content-left header-user-info ms-auto">
                    <div class="widget-heading">Admin <?php echo htmlspecialchars($_SESSION["username"]); ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="app-main">
        <div class="app-sidebar sidebar-shadow">
            <?php include("./menu/menu_$rol_usuario.php"); ?>
        </div>
        <div class="app-main__outer">
            <div class="app-main__inner">
                <div class="app-page-title">
                    <div class="page-title-wrapper">
                        <div class="page-title-icon"><i class="pe-7s-cash icon-gradient bg-warm-flame"></i></div>
                        <div>
                            <div class="page-title-subheading text-black">Reporte Diario de Ventas</div>
                            <p class="text-dark">Detalle de ventas de un día, con retención y total a cobrar.</p>
                        </div>
                    </div>
                </div>

                <?php if ($errorTabla): ?>
                    <div class="alert alert-warning"><?php echo htmlspecialchars($errorTabla); ?></div>
                <?php else: ?>

                <div class="card mb-3">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Fecha</label>
                                <input type="date" name="fecha" class="form-control" value="<?php echo htmlspecialchars($fechaFiltro); ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">N° Factura</label>
                                <input type="text" name="factura" class="form-control" placeholder="Filtrar por N° factura..." value="<?php echo htmlspecialchars($facturaFiltro); ?>">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Buscar</button>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <a href="CONT_ReporteDiarioVentas.php" class="btn btn-outline-secondary w-100"><i class="bi bi-x-circle"></i> Limpiar</a>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">
                                Mostrando <?php echo count($filas); ?> registros del <?php echo htmlspecialchars(date('d/m/Y', strtotime($fechaFiltro))); ?>.
                            </span>
                            <a class="btn btn-success btn-sm" href="class/exportar_reporte_diario_ventas.php?<?php echo htmlspecialchars(http_build_query($_GET)); ?>">
                                <i class="bi bi-file-earmark-excel"></i> Exportar a Excel
                            </a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Cliente</th>
                                        <th>N° Factura</th>
                                        <th>ID Venta</th>
                                        <th>Código</th>
                                        <th>Producto</th>
                                        <th>Cantidad</th>
                                        <th>Precio</th>
                                        <th>Subtotal</th>
                                        <th>Retención</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!$filas): ?>
                                        <tr><td colspan="11" class="text-center text-muted py-4">No hay ventas con esos filtros.</td></tr>
                                    <?php endif; ?>
                                    <?php foreach ($filas as $f): ?>
                                        <tr class="fila-reporte">
                                            <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($f['FECHA']))); ?></td>
                                            <td><?php echo htmlspecialchars($f['CLIENTE'] ?? '—'); ?></td>
                                            <td><?php echo htmlspecialchars($f['FACTURA_NO'] ?: '—'); ?></td>
                                            <td><?php echo (int)$f['ID_VENTA']; ?></td>
                                            <td><strong><?php echo htmlspecialchars($f['PRODUCTO_CODIGO']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($f['PRODUCTO_NOMBRE']); ?></td>
                                            <td><?php echo number_format($f['QQ'], 2); ?></td>
                                            <td>$<?php echo number_format($f['PRECIO'], 2); ?></td>
                                            <td>$<?php echo number_format($f['TOTAL'], 2); ?></td>
                                            <td><?php echo $f['VALOR_RETENCION'] > 0 ? '$' . number_format($f['VALOR_RETENCION'], 2) : '—'; ?></td>
                                            <td>$<?php echo number_format($f['TOTAL_A_COBRAR'] ?? $f['TOTAL'], 2); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <?php if ($filas): ?>
                                <tfoot>
                                    <tr class="fw-bold">
                                        <td colspan="6" class="text-end">Totales:</td>
                                        <td><?php echo number_format($sumQQ, 2); ?></td>
                                        <td></td>
                                        <td>$<?php echo number_format($sumSubtotal, 2); ?></td>
                                        <td>$<?php echo number_format($sumRetencion, 2); ?></td>
                                        <td>$<?php echo number_format($sumTotal, 2); ?></td>
                                    </tr>
                                </tfoot>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>
                </div>

                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script src="js/jquery.min.js"></script>
<script src="./assets/scripts/main.js"></script>
</body>
</html>
