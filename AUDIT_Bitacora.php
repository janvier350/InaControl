<!doctype html>
<html lang="es">
<?php
ob_start();
session_start();
require_once("class/funciones.php");
require_once("class/conexionBD.php");
require_once("class/auditoria.php");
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

$usuarioFiltro  = trim($_GET['usuario'] ?? '');
$moduloFiltro   = trim($_GET['modulo'] ?? '');
$accionFiltro   = trim($_GET['accion'] ?? '');
$desdeFiltro    = trim($_GET['desde'] ?? '');
$hastaFiltro    = trim($_GET['hasta'] ?? '');
$buscarFiltro   = trim($_GET['buscar'] ?? '');

$errorTabla = null;
$registros = [];
$totalRegistros = 0;
$usuariosDisponibles = [];
$modulosDisponibles = [];
$accionesDisponibles = [];

try {
    [$where, $tipos, $valores] = construirFiltrosAuditoria($usuarioFiltro, $moduloFiltro, $accionFiltro, $desdeFiltro, $hastaFiltro, $buscarFiltro);

    $sqlCount = "SELECT COUNT(*) AS total FROM AUDIT_LOG $where";
    if ($tipos !== '') {
        $stmtCount = $conexion->prepare($sqlCount);
        $stmtCount->bind_param($tipos, ...$valores);
        $stmtCount->execute();
        $totalRegistros = (int)($stmtCount->get_result()->fetch_assoc()['total'] ?? 0);
        $stmtCount->close();
    } else {
        $totalRegistros = (int)($conexion->query($sqlCount)->fetch_assoc()['total'] ?? 0);
    }

    $sql = "SELECT * FROM AUDIT_LOG $where ORDER BY FECHA_HORA DESC LIMIT 500";
    if ($tipos !== '') {
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param($tipos, ...$valores);
        $stmt->execute();
        $res = $stmt->get_result();
    } else {
        $res = $conexion->query($sql);
    }
    while ($row = mysqli_fetch_assoc($res)) {
        $registros[] = $row;
    }

    $q = $conexion->query("SELECT DISTINCT USUARIO FROM AUDIT_LOG WHERE USUARIO IS NOT NULL ORDER BY USUARIO");
    while ($r = mysqli_fetch_assoc($q)) { $usuariosDisponibles[] = $r['USUARIO']; }

    $q = $conexion->query("SELECT DISTINCT MODULO FROM AUDIT_LOG ORDER BY MODULO");
    while ($r = mysqli_fetch_assoc($q)) { $modulosDisponibles[] = $r['MODULO']; }

    $q = $conexion->query("SELECT DISTINCT ACCION FROM AUDIT_LOG ORDER BY ACCION");
    while ($r = mysqli_fetch_assoc($q)) { $accionesDisponibles[] = $r['ACCION']; }
} catch (\mysqli_sql_exception $e) {
    $errorTabla = "No se pudo cargar la bitácora. Verifique que se ejecutó sql/AUDIT_LOG.sql.";
}

function badgeAccion($accion) {
    $colores = [
        'INGRESÓ'        => 'bg-info',
        'SALIO'          => 'bg-secondary',
        'CREÓ'           => 'bg-success',
        'EDITÓ'          => 'bg-primary',
        'ANULÓ'          => 'bg-danger',
        'ATENDIÓ'        => 'bg-success',
        'CANCELÓ'        => 'bg-warning text-dark',
        'CAMBIÓ ESTADO'  => 'bg-secondary',
    ];
    $clase = $colores[$accion] ?? 'bg-dark';
    return '<span class="badge ' . $clase . '">' . htmlspecialchars($accion) . '</span>';
}
?>
<head>
    <meta charset="utf-8">
    <title>Bitácora de Auditoría</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="./main.css" rel="stylesheet">
    <style>
        .fila-audit td { vertical-align: middle; font-size: 0.86rem; }
        .texto-secundario { font-size: 0.76rem; color: #8a94a6; }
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
                        <div class="page-title-icon"><i class="pe-7s-note2 icon-gradient bg-warm-flame"></i></div>
                        <div>
                            <div class="page-title-subheading text-black">Bitácora de cambios (auditoría)</div>
                            <p class="text-dark">Quién crea, edita o elimina información, y en qué módulo.</p>
                        </div>
                    </div>
                </div>

                <?php if ($errorTabla): ?>
                    <div class="alert alert-warning"><?php echo htmlspecialchars($errorTabla); ?></div>
                <?php else: ?>

                <div class="card mb-3">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-2">
                                <label class="form-label">Usuario</label>
                                <select name="usuario" class="form-select">
                                    <option value="">Todos</option>
                                    <?php foreach ($usuariosDisponibles as $u): ?>
                                        <option value="<?php echo htmlspecialchars($u); ?>" <?php echo $usuarioFiltro === $u ? 'selected' : ''; ?>><?php echo htmlspecialchars($u); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Módulo</label>
                                <select name="modulo" class="form-select">
                                    <option value="">Todos</option>
                                    <?php foreach ($modulosDisponibles as $m): ?>
                                        <option value="<?php echo htmlspecialchars($m); ?>" <?php echo $moduloFiltro === $m ? 'selected' : ''; ?>><?php echo htmlspecialchars($m); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Acción</label>
                                <select name="accion" class="form-select">
                                    <option value="">Todas</option>
                                    <?php foreach ($accionesDisponibles as $a): ?>
                                        <option value="<?php echo htmlspecialchars($a); ?>" <?php echo $accionFiltro === $a ? 'selected' : ''; ?>><?php echo htmlspecialchars($a); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Desde</label>
                                <input type="date" name="desde" class="form-control" value="<?php echo htmlspecialchars($desdeFiltro); ?>">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Hasta</label>
                                <input type="date" name="hasta" class="form-control" value="<?php echo htmlspecialchars($hastaFiltro); ?>">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Buscar</button>
                            </div>
                            <div class="col-md-10">
                                <input type="text" name="buscar" class="form-control" placeholder="Buscar por usuario o detalle..." value="<?php echo htmlspecialchars($buscarFiltro); ?>">
                            </div>
                            <div class="col-md-2">
                                <a href="AUDIT_Bitacora.php" class="btn btn-outline-secondary w-100"><i class="bi bi-x-circle"></i> Limpiar</a>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">
                                Mostrando <?php echo count($registros); ?> de <?php echo $totalRegistros; ?> registros<?php echo $totalRegistros > 500 ? ' (últimos 500)' : ''; ?>.
                            </span>
                            <a class="btn btn-success btn-sm" href="class/exportar_auditoria.php?<?php echo htmlspecialchars(http_build_query($_GET)); ?>">
                                <i class="bi bi-file-earmark-excel"></i> Exportar a Excel
                            </a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Fecha/hora</th>
                                        <th>Usuario</th>
                                        <th>Rol</th>
                                        <th>Módulo</th>
                                        <th>Acción</th>
                                        <th>Detalle</th>
                                        <th>Dispositivo</th>
                                        <th>Ubicación</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!$registros): ?>
                                        <tr><td colspan="8" class="text-center text-muted py-4">No hay registros con esos filtros.</td></tr>
                                    <?php endif; ?>
                                    <?php foreach ($registros as $r): ?>
                                        <tr class="fila-audit">
                                            <td><?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($r['FECHA_HORA']))); ?></td>
                                            <td><?php echo htmlspecialchars($r['USUARIO'] ?? '—'); ?></td>
                                            <td><?php echo htmlspecialchars($r['ROL'] ?? '—'); ?></td>
                                            <td><?php echo htmlspecialchars($r['MODULO']); ?></td>
                                            <td><?php echo badgeAccion($r['ACCION']); ?></td>
                                            <td>
                                                <?php echo htmlspecialchars($r['DETALLE'] ?? ''); ?>
                                                <?php if ($r['ENTIDAD_ID']): ?><span class="texto-secundario">(#<?php echo (int)$r['ENTIDAD_ID']; ?>)</span><?php endif; ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($r['DISPOSITIVO'] ?? '—'); ?></td>
                                            <td>
                                                <?php echo htmlspecialchars($r['UBICACION'] ?? '—'); ?>
                                                <?php if ($r['IP']): ?><br><span class="texto-secundario"><?php echo htmlspecialchars($r['IP']); ?></span><?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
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
