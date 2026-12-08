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

$errorTabla = null;
$pendientes = [];
$resueltas = [];
try {
    $q = $conexion->query("SELECT N.*, U.NOMBRES, U.APELLIDOS FROM PEND_NOTA N LEFT JOIN ADM_USUARIO U ON N.ID_USUARIO = U.IDADM_USUARIO ORDER BY N.FECHA_REGISTRO DESC");
    while ($n = mysqli_fetch_assoc($q)) {
        if ($n['ESTADO'] === 'RESUELTO') { $resueltas[] = $n; } else { $pendientes[] = $n; }
    }
} catch (\mysqli_sql_exception $e) {
    $errorTabla = "No se pudo cargar. Verifique que se ejecutó sql/PEND_NOTAS.sql.";
}
?>
<head>
    <meta charset="utf-8">
    <title>Notas / Pendientes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="./main.css" rel="stylesheet">
    <style>
        .nota-item { border: 1px solid #e3e6ea; border-radius: 8px; padding: 10px 12px; margin-bottom: 8px; background: #fff; }
        .nota-item.resuelta { opacity: 0.6; }
        .nota-item .form-check-input { width: 1.3em; height: 1.3em; margin-top: 2px; }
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
                        <div class="page-title-icon"><i class="pe-7s-note icon-gradient bg-warm-flame"></i></div>
                        <div>
                            <div class="page-title-subheading text-black">Notas / Pendientes</div>
                            <p class="text-dark">Anota rápido lo que te piden y ve marcándolo en la próxima visita.</p>
                        </div>
                    </div>
                </div>

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show">Error: <?php echo htmlspecialchars($_GET['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                <?php endif; ?>
                <?php if ($errorTabla): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($errorTabla); ?></div>
                <?php endif; ?>

                <div class="main-card mb-3 card">
                    <div class="card-body">
                        <form method="POST" action="class/Insert_Nota.php" class="row g-2">
                            <div class="col-md-5">
                                <input type="text" class="form-control" name="titulo" placeholder="Ej. Revisión cPanel de INASAR" required autofocus>
                            </div>
                            <div class="col-md-5">
                                <input type="text" class="form-control" name="detalle" placeholder="Detalle (opcional)">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-plus-lg"></i> Agregar</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="main-card mb-3 card">
                            <div class="card-body">
                                <h6 class="mb-3"><i class="bi bi-hourglass-split"></i> Pendientes (<?php echo count($pendientes); ?>)</h6>
                                <?php if (empty($pendientes)): ?>
                                    <p class="text-muted small">No hay pendientes. 🎉</p>
                                <?php else: foreach ($pendientes as $n): ?>
                                    <div class="nota-item d-flex align-items-start gap-2">
                                        <form method="POST" action="class/Resolver_Nota.php">
                                            <input type="hidden" name="idNota" value="<?php echo $n['ID_NOTA']; ?>">
                                            <input type="hidden" name="estado" value="RESUELTO">
                                            <button type="submit" class="btn btn-sm btn-outline-success" title="Marcar resuelto"><i class="bi bi-check-lg"></i></button>
                                        </form>
                                        <div class="flex-grow-1">
                                            <div class="fw-bold"><?php echo htmlspecialchars($n['TITULO']); ?></div>
                                            <?php if ($n['DETALLE']): ?><div class="small text-muted"><?php echo htmlspecialchars($n['DETALLE']); ?></div><?php endif; ?>
                                            <div class="small text-muted">
                                                <?php echo date('d/m/Y', strtotime($n['FECHA_REGISTRO'])); ?>
                                                <?php if ($n['NOMBRES']): ?> — <?php echo htmlspecialchars($n['NOMBRES'].' '.$n['APELLIDOS']); ?><?php endif; ?>
                                            </div>
                                        </div>
                                        <form method="POST" action="class/Eliminar_Nota.php" onsubmit="return confirm('¿Eliminar esta nota?');">
                                            <input type="hidden" name="idNota" value="<?php echo $n['ID_NOTA']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                <?php endforeach; endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="main-card mb-3 card">
                            <div class="card-body">
                                <h6 class="mb-3 text-muted"><i class="bi bi-check2-circle"></i> Resueltas (<?php echo count($resueltas); ?>)</h6>
                                <?php if (empty($resueltas)): ?>
                                    <p class="text-muted small">Todavía no hay nada resuelto.</p>
                                <?php else: foreach ($resueltas as $n): ?>
                                    <div class="nota-item resuelta d-flex align-items-start gap-2">
                                        <form method="POST" action="class/Resolver_Nota.php">
                                            <input type="hidden" name="idNota" value="<?php echo $n['ID_NOTA']; ?>">
                                            <input type="hidden" name="estado" value="PENDIENTE">
                                            <button type="submit" class="btn btn-sm btn-outline-secondary" title="Reabrir"><i class="bi bi-arrow-counterclockwise"></i></button>
                                        </form>
                                        <div class="flex-grow-1">
                                            <div class="fw-bold text-decoration-line-through"><?php echo htmlspecialchars($n['TITULO']); ?></div>
                                            <?php if ($n['DETALLE']): ?><div class="small text-muted"><?php echo htmlspecialchars($n['DETALLE']); ?></div><?php endif; ?>
                                            <div class="small text-muted">Resuelto: <?php echo $n['FECHA_RESUELTO'] ? date('d/m/Y', strtotime($n['FECHA_RESUELTO'])) : '-'; ?></div>
                                        </div>
                                        <form method="POST" action="class/Eliminar_Nota.php" onsubmit="return confirm('¿Eliminar esta nota?');">
                                            <input type="hidden" name="idNota" value="<?php echo $n['ID_NOTA']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                <?php endforeach; endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="js/jquery.min.js"></script>
<script type="text/javascript" src="./assets/scripts/main.js"></script>
</body>
</html>
<?php ob_end_flush(); ?>
