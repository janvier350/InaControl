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
$idUsuario = $_SESSION['iduser'] ?? 0;

$ESTADOS = ['Pendiente', 'Confirmada', 'Cancelada'];

$errorTabla = null;
$paletas = [];
$idPaletaActiva = null;
try {
    $q = $conexion->query("SELECT ID_PALETA, NOMBRE, ID_USUARIO, ES_SISTEMA FROM SCH_PALETA WHERE ESTADO='A' AND (ES_SISTEMA = 1 OR ID_USUARIO = $idUsuario) ORDER BY ES_SISTEMA DESC, ID_PALETA ASC");
    while ($p = mysqli_fetch_assoc($q)) {
        $qc = $conexion->query("SELECT ESTADO_SOPORTE, COLOR_FONDO, COLOR_LETRA FROM SCH_PALETA_COLOR WHERE ID_PALETA = " . (int)$p['ID_PALETA']);
        $colores = [];
        while ($c = mysqli_fetch_assoc($qc)) { $colores[$c['ESTADO_SOPORTE']] = $c; }
        $p['colores'] = $colores;
        $paletas[] = $p;
    }
    $qa = $conexion->query("SELECT ID_PALETA FROM SCH_PALETA_USUARIO WHERE ID_USUARIO = " . (int)$idUsuario);
    if ($ra = mysqli_fetch_assoc($qa)) { $idPaletaActiva = (int)$ra['ID_PALETA']; }
    if (!$idPaletaActiva) {
        foreach ($paletas as $p) { if ($p['ES_SISTEMA']) { $idPaletaActiva = (int)$p['ID_PALETA']; break; } }
    }
} catch (\mysqli_sql_exception $e) {
    $errorTabla = "No se pudo cargar. Verifique que se ejecutó sql/SCH_PALETA_CALENDARIO.sql.";
}
?>
<head>
    <meta charset="utf-8">
    <title>Colores del Calendario</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="./main.css" rel="stylesheet">
    <style>
        .paleta-card { border: 1px solid #e3e6ea; border-radius: 10px; padding: 14px; margin-bottom: 14px; background: #fff; }
        .paleta-card.en-uso { border: 2px solid #28a745; }
        .swatch-muestra { display: inline-flex; align-items: center; justify-content: center; width: 42px; height: 30px; border-radius: 6px; font-weight: 700; font-size: 0.8em; margin-right: 6px; }
        .color-input-group { display: flex; align-items: center; gap: 6px; }
        .color-input-group input[type="color"] { width: 42px; height: 32px; padding: 2px; }
        .color-input-group input[type="text"] { width: 100px; }
        .fila-estado { border-top: 1px solid #eee; padding: 10px 0; }
        .preview-chip { display: inline-block; padding: 4px 10px; border-radius: 6px; font-weight: 700; font-size: 0.85em; }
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
                        <div class="page-title-icon"><i class="pe-7s-palette icon-gradient bg-warm-flame"></i></div>
                        <div>
                            <div class="page-title-subheading text-black">Colores del Calendario</div>
                            <p class="text-dark">Elige o crea la paleta de colores (fondo y letra) que usa el calendario de soportes para cada estado.</p>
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

                <div class="row">
                    <?php foreach ($paletas as $p):
                        $enUso = ((int)$p['ID_PALETA'] === (int)$idPaletaActiva);
                    ?>
                    <div class="col-md-4">
                        <div class="paleta-card <?php echo $enUso ? 'en-uso' : ''; ?>">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <strong><?php echo htmlspecialchars($p['NOMBRE']); ?></strong>
                                <?php if ($p['ES_SISTEMA']): ?><span class="badge bg-secondary">Sistema</span><?php endif; ?>
                            </div>
                            <div class="mb-3">
                                <?php foreach ($ESTADOS as $estado):
                                    $c = $p['colores'][$estado] ?? ['COLOR_FONDO' => '#C3D4EF', 'COLOR_LETRA' => '#000000'];
                                ?>
                                <span class="swatch-muestra" style="background:<?php echo htmlspecialchars($c['COLOR_FONDO']); ?>; color:<?php echo htmlspecialchars($c['COLOR_LETRA']); ?>;" title="<?php echo htmlspecialchars($estado); ?>">Aa</span>
                                <?php endforeach; ?>
                            </div>
                            <?php if ($enUso): ?>
                                <button type="button" class="btn btn-success btn-sm w-100" disabled><i class="bi bi-check-lg"></i> En uso</button>
                            <?php else: ?>
                                <form method="POST" action="class/Usar_Paleta.php">
                                    <input type="hidden" name="id_paleta" value="<?php echo (int)$p['ID_PALETA']; ?>">
                                    <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-check2"></i> Usar</button>
                                </form>
                            <?php endif; ?>
                            <?php if (!$p['ES_SISTEMA']): ?>
                                <form method="POST" action="class/Eliminar_Paleta.php" class="mt-2" onsubmit="return confirm('¿Eliminar esta paleta?');">
                                    <input type="hidden" name="id_paleta" value="<?php echo (int)$p['ID_PALETA']; ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm w-100"><i class="bi bi-trash"></i> Eliminar</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="main-card mb-3 card">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-plus-circle"></i> Crear paleta personalizada</h5>
                        <p class="text-muted small">Define el color de fondo y de letra para cada estado de la cita. Se guarda en tu perfil y queda elegible desde las tarjetas de arriba.</p>
                        <form method="POST" action="class/Insert_Paleta.php" id="formPaleta">
                            <div class="mb-3 col-md-4">
                                <label class="form-label">Nombre de la paleta</label>
                                <input type="text" class="form-control" name="nombre_paleta" placeholder="Ej. Mis colores" required>
                            </div>
                            <table class="table">
                                <thead>
                                    <tr><th>Estado</th><th>Fondo</th><th>Letra</th><th>Vista previa</th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($ESTADOS as $i => $estado): ?>
                                    <tr>
                                        <td class="align-middle"><?php echo htmlspecialchars($estado); ?>
                                            <input type="hidden" name="estado[]" value="<?php echo htmlspecialchars($estado); ?>">
                                        </td>
                                        <td>
                                            <div class="color-input-group">
                                                <input type="color" class="form-control form-control-color" value="#C3D4EF" data-rol="fondo" data-idx="<?php echo $i; ?>">
                                                <input type="text" class="form-control form-control-sm" name="color_fondo[]" value="#C3D4EF" data-rol="fondo-hex" data-idx="<?php echo $i; ?>">
                                            </div>
                                        </td>
                                        <td>
                                            <div class="color-input-group">
                                                <input type="color" class="form-control form-control-color" value="#000000" data-rol="letra" data-idx="<?php echo $i; ?>">
                                                <input type="text" class="form-control form-control-sm" name="color_letra[]" value="#000000" data-rol="letra-hex" data-idx="<?php echo $i; ?>">
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <span class="preview-chip" id="preview-<?php echo $i; ?>" style="background:#C3D4EF; color:#000000;">10:00 Cliente</span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Guardar paleta</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.querySelectorAll('#formPaleta [data-idx]').forEach(function(input) {
    input.addEventListener('input', function() {
        var idx = this.dataset.idx;
        var rol = this.dataset.rol;
        var row = document.querySelectorAll('[data-idx="' + idx + '"]');
        var color = document.querySelector('input[data-idx="' + idx + '"][data-rol="' + (rol.indexOf('fondo') === 0 ? 'fondo' : 'letra') + '"]');
        var hex = document.querySelector('input[data-idx="' + idx + '"][data-rol="' + (rol.indexOf('fondo') === 0 ? 'fondo-hex' : 'letra-hex') + '"]');
        if (rol === 'fondo' || rol === 'letra') {
            hex.value = this.value;
        } else {
            if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) { color.value = this.value; }
        }
        var preview = document.getElementById('preview-' + idx);
        var fondoHex = document.querySelector('input[data-idx="' + idx + '"][data-rol="fondo-hex"]').value;
        var letraHex = document.querySelector('input[data-idx="' + idx + '"][data-rol="letra-hex"]').value;
        preview.style.background = fondoHex;
        preview.style.color = letraHex;
    });
});
</script>
<script src="js/jquery.min.js"></script>
<script type="text/javascript" src="./assets/scripts/main.js"></script>
</body>
</html>
<?php ob_end_flush(); ?>
