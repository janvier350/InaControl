<?php
 @session_start(); //Iniciar una nueva sesion o reanudar la existente

if (!empty($_SESSION["loggedin"])) {
    require_once(__DIR__ . "/class/conexionBD.php");
    require_once(__DIR__ . "/class/auditoria.php");
    $conexionSalir = conectarse();
    registrarAuditoria($conexionSalir, "Sesion", "SALIO", "Cerro sesion");
    $conexionSalir->close();
}

    session_destroy(); //Destruye la sesion
//**** Redireccionar pagina web *****
header ("Location: index.php"); 
exit();
?>
