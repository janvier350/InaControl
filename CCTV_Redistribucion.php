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

$dvrs = [];
$q = $conexion->query("SELECT * FROM CCTV_DVR WHERE ESTADO = 'A' ORDER BY UBICACION, MARCA");
while ($d = mysqli_fetch_assoc($q)) { $dvrs[$d['ID_DVR']] = $d; }

$camaras = [];
$zonas = [];
$qc = $conexion->query("SELECT * FROM CCTV_CAMARA WHERE ESTADO = 'A' ORDER BY UBICACION, MARCA");
while ($c = mysqli_fetch_assoc($qc)) {
    $camaras[] = $c;
    $zona = $c['UBICACION'] ?: 'Sin zona';
    if (!in_array($zona, $zonas, true)) { $zonas[] = $zona; }
}
sort($zonas);
?>
<head>
    <meta charset="utf-8">
    <title>CCTV - Redistribución de Cámaras</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="./main.css" rel="stylesheet">
    <style>
        .col-dvr { min-width: 300px; }
        .dvr-drop {
            min-height: 120px; background: #fafbfc; border: 1px dashed #d0d5dd; border-radius: 8px;
            padding: 8px; transition: background .15s, border-color .15s;
        }
        .dvr-drop.drag-over { background: #eaf2ff; border-color: #0f3460; }
        .cam-card {
            display: flex; align-items: center; gap: 8px; padding: 6px 8px; margin-bottom: 6px;
            border: 1px solid #e3e6ea; border-radius: 6px; background: #fff; cursor: grab; font-size: 0.85rem;
        }
        .cam-card:active { cursor: grabbing; }
        .cam-card.dragging { opacity: 0.4; }
        .cam-card .bi-grip-vertical { color: #c1c7d0; }
        .badge-canales.over { background: #dc3545 !important; }
        .zona-pill { font-size: 0.7rem; }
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
                        <div class="page-title-icon"><i class="pe-7s-shuffle icon-gradient bg-warm-flame"></i></div>
                        <div>
                            <div class="page-title-subheading text-black">Redistribución de Cámaras</div>
                            <p class="text-dark">Simula cómo quedarían las cámaras repartidas entre los DVR/NVR antes de aplicar el cambio real.</p>
                        </div>
                        <div class="ms-auto d-flex gap-2 align-items-center">
                            <select class="form-select form-select-sm" id="filtroZona" onchange="filtrarZona()">
                                <option value="">Todas las zonas</option>
                                <?php foreach ($zonas as $z): ?>
                                    <option value="<?php echo htmlspecialchars($z); ?>"><?php echo htmlspecialchars($z); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="button" class="btn btn-success" onclick="guardarDistribucion()">
                                <i class="bi bi-check2-circle"></i> Guardar Distribución
                            </button>
                        </div>
                    </div>
                </div>

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">Distribución guardada correctamente.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                <?php endif; ?>
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show">Error: <?php echo htmlspecialchars($_GET['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                <?php endif; ?>
                <p class="text-muted small"><i class="bi bi-info-circle"></i> Arrastra las cámaras entre columnas para simular. Nada se guarda en el sistema hasta que presiones "Guardar Distribución".</p>

                <div class="d-flex gap-3 align-items-start" style="overflow-x:auto; padding-bottom: 10px;">
                    <?php foreach ($dvrs as $d):
                        $camarasDvr = array_filter($camaras, fn($c) => (int)$c['ID_DVR'] === (int)$d['ID_DVR']);
                    ?>
                    <div class="col-dvr flex-shrink-0">
                        <div class="card shadow-sm">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span class="small fw-bold"><i class="bi bi-hdd-network"></i> <?php echo htmlspecialchars($d['TIPO'].' '.$d['MARCA'].' '.$d['MODELO']); ?></span>
                                <span class="badge bg-primary badge-canales" id="contador-<?php echo $d['ID_DVR']; ?>"
                                      data-canales="<?php echo (int)$d['CANALES']; ?>"><?php echo count($camarasDvr); ?>/<?php echo $d['CANALES'] ?: '?'; ?></span>
                            </div>
                            <div class="card-body">
                                <p class="small text-muted mb-2"><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($d['UBICACION'] ?: 'Sin ubicación'); ?></p>
                                <div class="dvr-drop" data-dvr-id="<?php echo $d['ID_DVR']; ?>"
                                     ondragover="onDragOver(event)" ondragleave="onDragLeave(event)" ondrop="onDrop(event)">
                                    <?php foreach ($camarasDvr as $cam): ?>
                                        <?php echo renderCamCard($cam); ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <div class="col-dvr flex-shrink-0">
                        <div class="card shadow-sm" style="border-left:4px solid #6c757d;">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span class="small fw-bold"><i class="bi bi-camera-video"></i> Independientes / Sin asignar</span>
                                <span class="badge bg-secondary" id="contador-independientes"></span>
                            </div>
                            <div class="card-body">
                                <div class="dvr-drop" data-dvr-id=""
                                     ondragover="onDragOver(event)" ondragleave="onDragLeave(event)" ondrop="onDrop(event)">
                                    <?php foreach ($camaras as $cam): if ($cam['ID_DVR']) { continue; } ?>
                                        <?php echo renderCamCard($cam); ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
function renderCamCard($cam) {
    $zona = htmlspecialchars($cam['UBICACION'] ?: 'Sin zona');
    $nombre = htmlspecialchars(trim($cam['MARCA'].' '.$cam['MODELO']));
    return '<div class="cam-card" draggable="true" data-cam-id="'.$cam['ID_CAMARA'].'" data-zona="'.$zona.'" ondragstart="onDragStart(event)" ondragend="onDragEnd(event)">'
        .'<i class="bi bi-grip-vertical"></i>'
        .'<div class="flex-grow-1"><div class="fw-bold">'.$nombre.'</div>'
        .'<span class="badge bg-light text-dark border zona-pill">'.$zona.'</span></div>'
        .'</div>';
}
?>

<script>
function onDragStart(e) {
    e.dataTransfer.setData('text/plain', e.target.closest('.cam-card').dataset.camId);
    e.target.closest('.cam-card').classList.add('dragging');
}
function onDragEnd(e) {
    e.target.closest('.cam-card').classList.remove('dragging');
}
function onDragOver(e) {
    e.preventDefault();
    e.currentTarget.classList.add('drag-over');
}
function onDragLeave(e) {
    e.currentTarget.classList.remove('drag-over');
}
function onDrop(e) {
    e.preventDefault();
    e.currentTarget.classList.remove('drag-over');
    var camId = e.dataTransfer.getData('text/plain');
    var card = document.querySelector('.cam-card[data-cam-id="' + camId + '"]');
    if (!card) return;
    e.currentTarget.appendChild(card);
    actualizarContadores();
}

function actualizarContadores() {
    document.querySelectorAll('.dvr-drop').forEach(function(drop) {
        var dvrId = drop.dataset.dvrId;
        var n = drop.querySelectorAll('.cam-card').length;
        if (dvrId === '') {
            document.getElementById('contador-independientes').textContent = n;
        } else {
            var badge = document.getElementById('contador-' + dvrId);
            var max = parseInt(badge.dataset.canales) || 0;
            badge.textContent = n + '/' + (max || '?');
            badge.classList.toggle('over', max > 0 && n > max);
        }
    });
}

function filtrarZona() {
    var zona = document.getElementById('filtroZona').value;
    document.querySelectorAll('.cam-card').forEach(function(card) {
        card.style.display = (!zona || card.dataset.zona === zona) ? '' : 'none';
    });
}

function guardarDistribucion() {
    var asignaciones = [];
    document.querySelectorAll('.dvr-drop').forEach(function(drop) {
        var dvrId = drop.dataset.dvrId;
        drop.querySelectorAll('.cam-card').forEach(function(card) {
            asignaciones.push({ idCamara: card.dataset.camId, idDvr: dvrId });
        });
    });
    if (!confirm('¿Guardar esta distribución? Se actualizará el DVR/NVR asignado de ' + asignaciones.length + ' cámaras.')) {
        return;
    }
    var form = document.createElement('form');
    form.method = 'POST';
    form.action = 'class/CCTV_Guardar_Redistribucion.php';
    var input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'asignaciones';
    input.value = JSON.stringify(asignaciones);
    form.appendChild(input);
    document.body.appendChild(form);
    form.submit();
}

actualizarContadores();
</script>
<script src="js/jquery.min.js"></script>
<script type="text/javascript" src="./assets/scripts/main.js"></script>
</body>
</html>
<?php ob_end_flush(); ?>
