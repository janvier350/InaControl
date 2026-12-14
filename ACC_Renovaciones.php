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
$servicios = [];
try {
    $q = $conexion->query("SELECT * FROM ACC_SERVICIO WHERE ESTADO='A' ORDER BY FECHA_VENCIMIENTO ASC");
    while ($s = mysqli_fetch_assoc($q)) {
        $dias = (int)floor((strtotime($s['FECHA_VENCIMIENTO']) - strtotime(date('Y-m-d'))) / 86400);
        $s['DIAS_RESTANTES'] = $dias;
        $servicios[] = $s;
    }
} catch (\mysqli_sql_exception $e) {
    $errorTabla = "No se pudo cargar. Verifique que se ejecutó sql/ACC_SERVICIO.sql.";
}
?>
<head>
    <meta charset="utf-8">
    <title>Accesos y Vencimientos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="./main.css" rel="stylesheet">
    <style>
        .clave-oculta { letter-spacing: 2px; }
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
                        <div class="page-title-icon"><i class="pe-7s-key icon-gradient bg-warm-flame"></i></div>
                        <div>
                            <div class="page-title-subheading text-black">Accesos y Vencimientos</div>
                            <p class="text-dark">Dominio, hosting, licencias y otros servicios: accesos y fechas de renovación.</p>
                        </div>
                    </div>
                </div>

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">Guardado correctamente.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                <?php endif; ?>
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show">Error: <?php echo htmlspecialchars($_GET['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                <?php endif; ?>
                <?php if ($errorTabla): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($errorTabla); ?></div>
                <?php endif; ?>

                <div class="main-card mb-3 card">
                    <div class="card-body">
                        <h5 class="card-title">Registrar servicio</h5>
                        <form method="POST" action="class/Insert_Servicio.php" class="row g-2">
                            <div class="col-md-3">
                                <label class="form-label">Nombre del servicio</label>
                                <input type="text" class="form-control" name="nombre_servicio" placeholder="Ej. Dominio inasar.com" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Tipo</label>
                                <input type="text" class="form-control" name="tipo" list="listaTipos" placeholder="Dominio, Hosting..." required>
                                <datalist id="listaTipos">
                                    <option value="Dominio">
                                    <option value="Hosting">
                                    <option value="Licencia de Software">
                                    <option value="Certificado SSL">
                                    <option value="Correo Corporativo">
                                    <option value="Suscripción">
                                </datalist>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Fecha de vencimiento</label>
                                <input type="date" class="form-control" name="fecha_vencimiento" required>
                            </div>
                            <div class="col-md-1">
                                <label class="form-label">Alerta (días)</label>
                                <input type="number" class="form-control" name="dias_alerta" value="30" min="1">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Nombre de contacto</label>
                                <input type="text" class="form-control" name="contacto" placeholder="Opcional">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Link / URL</label>
                                <input type="text" class="form-control" name="link" placeholder="https://...">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Usuario</label>
                                <input type="text" class="form-control" name="usuario">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Clave</label>
                                <input type="text" class="form-control" name="clave">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Observación</label>
                                <input type="text" class="form-control" name="observacion" placeholder="Opcional">
                            </div>
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Guardar</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="main-card mb-3 card">
                    <div class="card-body">
                        <h5 class="card-title">Listado (<?php echo count($servicios); ?>)</h5>
                        <div class="table-responsive">
                        <table class="table table-striped table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Servicio</th>
                                    <th>Tipo</th>
                                    <th>Vencimiento</th>
                                    <th>Contacto</th>
                                    <th>Usuario</th>
                                    <th>Clave</th>
                                    <th>Link</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($servicios as $s):
                                    $dias = $s['DIAS_RESTANTES'];
                                    if ($dias < 0) {
                                        $badge = '<span class="badge bg-danger">Vencido hace ' . abs($dias) . ' día(s)</span>';
                                    } elseif ($dias <= (int)$s['DIAS_ALERTA']) {
                                        $badge = '<span class="badge bg-warning text-dark">Vence en ' . $dias . ' día(s)</span>';
                                    } else {
                                        $badge = '<span class="badge bg-success">Vence en ' . $dias . ' día(s)</span>';
                                    }
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($s['NOMBRE_SERVICIO']); ?></td>
                                    <td><?php echo htmlspecialchars($s['TIPO']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($s['FECHA_VENCIMIENTO'])); ?><br><?php echo $badge; ?></td>
                                    <td><?php echo htmlspecialchars($s['CONTACTO'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($s['USUARIO'] ?? ''); ?></td>
                                    <td>
                                        <span class="clave-oculta" data-clave="<?php echo htmlspecialchars($s['CLAVE'] ?? ''); ?>">••••••••</span>
                                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="toggleClave(this)"><i class="bi bi-eye"></i></button>
                                    </td>
                                    <td><?php if (!empty($s['LINK'])): ?><a href="<?php echo htmlspecialchars($s['LINK']); ?>" target="_blank"><i class="bi bi-box-arrow-up-right"></i></a><?php endif; ?></td>
                                    <td class="text-nowrap">
                                        <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editModal"
                                            onclick='cargarServicio(<?php echo json_encode($s, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'><i class="bi bi-pencil"></i></button>
                                        <form method="POST" action="class/Anular_Servicio.php" class="d-inline" onsubmit="return confirm('¿Anular este servicio?');">
                                            <input type="hidden" name="id_servicio" value="<?php echo $s['ID_SERVICIO']; ?>">
                                            <input type="hidden" name="estado" value="I">
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($servicios)): ?>
                                <tr><td colspan="8" class="text-center text-muted">No hay servicios registrados.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar servicio</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="class/Editar_Servicio.php" class="row g-2">
                    <input type="hidden" name="id_servicio" id="editId">
                    <div class="col-md-12">
                        <label class="form-label">Nombre del servicio</label>
                        <input type="text" class="form-control" name="nombre_servicio" id="editNombre" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tipo</label>
                        <input type="text" class="form-control" name="tipo" id="editTipo" list="listaTipos" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Fecha de vencimiento</label>
                        <input type="date" class="form-control" name="fecha_vencimiento" id="editFecha" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Alerta (días)</label>
                        <input type="number" class="form-control" name="dias_alerta" id="editDiasAlerta" min="1">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nombre de contacto</label>
                        <input type="text" class="form-control" name="contacto" id="editContacto">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Link / URL</label>
                        <input type="text" class="form-control" name="link" id="editLink">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Usuario</label>
                        <input type="text" class="form-control" name="usuario" id="editUsuario">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Clave</label>
                        <input type="text" class="form-control" name="clave" id="editClave">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Observación</label>
                        <input type="text" class="form-control" name="observacion" id="editObservacion">
                    </div>
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary">Guardar cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function toggleClave(btn) {
    var span = btn.previousElementSibling;
    if (span.textContent === '••••••••') {
        span.textContent = span.getAttribute('data-clave') || '(sin clave)';
    } else {
        span.textContent = '••••••••';
    }
}
function cargarServicio(s) {
    document.getElementById('editId').value = s.ID_SERVICIO;
    document.getElementById('editNombre').value = s.NOMBRE_SERVICIO || '';
    document.getElementById('editTipo').value = s.TIPO || '';
    document.getElementById('editFecha').value = s.FECHA_VENCIMIENTO || '';
    document.getElementById('editDiasAlerta').value = s.DIAS_ALERTA || 30;
    document.getElementById('editContacto').value = s.CONTACTO || '';
    document.getElementById('editLink').value = s.LINK || '';
    document.getElementById('editUsuario').value = s.USUARIO || '';
    document.getElementById('editClave').value = s.CLAVE || '';
    document.getElementById('editObservacion').value = s.OBSERVACION || '';
}
</script>
<script src="js/jquery.min.js"></script>
<script type="text/javascript" src="./assets/scripts/main.js"></script>
</body>
</html>
<?php ob_end_flush(); ?>
