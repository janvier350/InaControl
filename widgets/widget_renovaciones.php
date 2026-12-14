<?php
// Requiere $conexion ya conectado. No genera HTML: solo deja variables listas para
// que cada página las pinte con su propio estilo.
// $renovError, $renovServicios (array ordenado por fecha de vencimiento asc, solo los que
// están vencidos o entran dentro de su propio margen de alerta), $renovVencidos, $renovPorVencer.

$renovError = null;
$renovServicios = [];
$renovVencidos = 0;
$renovPorVencer = 0;

try {
    $q = $conexion->query("SELECT * FROM ACC_SERVICIO WHERE ESTADO='A' AND FECHA_VENCIMIENTO <= DATE_ADD(CURDATE(), INTERVAL DIAS_ALERTA DAY) ORDER BY FECHA_VENCIMIENTO ASC");
    while ($s = mysqli_fetch_assoc($q)) {
        $dias = (int)floor((strtotime($s['FECHA_VENCIMIENTO']) - strtotime(date('Y-m-d'))) / 86400);
        $s['DIAS_RESTANTES'] = $dias;
        if ($dias < 0) { $renovVencidos++; } else { $renovPorVencer++; }
        $renovServicios[] = $s;
    }
} catch (\mysqli_sql_exception $e) {
    $renovError = "Falta ejecutar sql/ACC_SERVICIO.sql";
}
?>
