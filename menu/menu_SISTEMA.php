
    <style>
        .app-sidebar .scrollbar-sidebar { overflow-y: auto !important; max-height: calc(100vh - 60px) !important; }
    </style>
    <div class="app-header__logo">
                    <div class="logo-src"></div>
                    <div class="header__pane ml-auto">
                        <div>
                            <button type="button" class="hamburger close-sidebar-btn hamburger--elastic" data-class="closed-sidebar">
                                <span class="hamburger-box">
                                    <span class="hamburger-inner"></span>
                                </span>
                            </button>
                        </div>
                    </div>
    </div>
    <div class="app-header__mobile-menu">
                    <div>
                        <button type="button" class="hamburger hamburger--elastic mobile-toggle-nav">
                            <span class="hamburger-box">
                                <span class="hamburger-inner"></span>
                            </span>
                        </button>
                    </div>
    </div>
    <div class="app-header__menu">
                    <span>
                        <button type="button" class="btn-icon btn-icon-only btn btn-primary btn-sm mobile-toggle-header-nav">
                            <span class="btn-icon-wrapper">
                                <i class="fa fa-ellipsis-v fa-w-6"></i>
                            </span>
                        </button>
                    </span>
    </div>
    <div class="scrollbar-sidebar">
        <div class="app-sidebar__inner">
            <ul class="vertical-nav-menu">
                <li class="app-sidebar__heading">Dashboards</li>
                <li>
                    <a href="SCH_Calendar_SOP.php" class="mm-active">
                        <i class="metismenu-icon pe-7s-rocket"></i>
                        General (sistema)
                    </a><!-- <a href="home_adm.php" class="mm-active">
                        <i class="metismenu-icon pe-7s-rocket"></i>
                        General
                    </a> -->
                </li>
                <li>
                    <!--<a href="#">-->
                    <!--    <i class="metismenu-icon pe-7s-add-user"></i>-->
                    <!--    Clientes-->
                    <!--    <i class="metismenu-state-icon pe-7s-angle-down caret-left"></i>-->
                    <!--</a>-->
                    <ul>
                        <!--<li>-->
                        <!--    <a href="PNC_PacienteCrear.php">-->
                        <!--        <i class="metismenu-icon"></i>-->
                        <!--        Crear cliente-->
                        <!--    </a>-->
                        <!--</li>-->
                        <!--  <li>
                            <a href="#">
                              <i class="metismenu-icon">
                                </i>Listado
                            </a>
                        </li>
                         -->
                        
                    </ul>
                    
             
                </li>
                <li class="app-sidebar__heading">Agenda</li>
                 <li>
                    <a href="SCH_Calendar_SOP.php">
                        <i class="metismenu-icon pe-7s-display2 "></i>
                        Calendario soportes
                    </a>
                </li>
                <li>
                    <a href="SCH_Paletas.php">
                        <i class="metismenu-icon pe-7s-palette"></i>
                        Colores del Calendario
                    </a>
                </li>
                <!--<li>-->
                <!--    <a href="SCH_Calendar.php">-->
                <!--        <i class="metismenu-icon pe-7s-display2"></i>-->
                <!--        Calendario-->
                <!--    </a>-->
                <!--</li>-->
                <li>
                    <a href="COTI_Editar_Soporte.php">
                        <i class="metismenu-icon pe-7s-date"></i>
                        Editar calendario
                    </a>
                </li>
                <li class="app-sidebar__heading">Contralor</li>
                <li>
                    <a href="CONT_Ventas.php">
                        <i class="metismenu-icon pe-7s-cash"></i>
                        Ventas
                    </a>
                </li>
                <li>
                    <a href="CONT_ReporteDiarioVentas.php">
                        <i class="metismenu-icon pe-7s-note2"></i>
                        Reporte Diario de Ventas
                    </a>
                </li>
                <li>
                    <a href="CONT_Productos.php">
                        <i class="metismenu-icon pe-7s-box1"></i>
                        Catálogo de Productos
                    </a>
                </li>
                <li>
                    <a href="CONT_Clientes.php">
                        <i class="metismenu-icon pe-7s-id"></i>
                        Clientes
                    </a>
                </li>
                <li>
                    <a href="CONT_Compras.php">
                        <i class="metismenu-icon pe-7s-car"></i>
                        Compras
                    </a>
                </li>
                <li>
                    <a href="CONT_Bascula.php">
                        <i class="metismenu-icon pe-7s-note2"></i>
                        Báscula
                    </a>
                </li>
                <li>
                    <a href="CONT_Estadisticas.php">
                        <i class="metismenu-icon pe-7s-graph3"></i>
                        Estadísticas
                    </a>
                </li>
                <li class="app-sidebar__heading">CCTV</li>
                <li>
                    <a href="CCTV_Dashboard.php">
                        <i class="metismenu-icon pe-7s-graph3"></i>
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="CCTV_DVR.php">
                        <i class="metismenu-icon pe-7s-server"></i>
                        DVR / NVR
                    </a>
                </li>
                <li>
                    <a href="CCTV_Camaras.php">
                        <i class="metismenu-icon pe-7s-camera"></i>
                        Cámaras
                    </a>
                </li>
                <li>
                    <a href="CCTV_Mapa.php">
                        <i class="metismenu-icon pe-7s-map"></i>
                        Mapa de Conexiones
                    </a>
                </li>
                <li>
                    <a href="CCTV_Redistribucion.php">
                        <i class="metismenu-icon pe-7s-shuffle"></i>
                        Redistribución de Cámaras
                    </a>
                </li>
                <li>
                    <a href="PEND_Notas.php">
                        <i class="metismenu-icon pe-7s-note"></i>
                        Notas / Pendientes
                    </a>
                </li>
                <li>
                    <a href="CCTV_Incidencias.php">
                        <i class="metismenu-icon pe-7s-tools"></i>
                        Incidencias
                    </a>
                </li>
                <!--<li>-->
                <!--    <a href="Agenda_Atendidas.php">-->
                <!--        <i class="metismenu-icon pe-7s-date"></i>-->
                <!--        Atendidas-->
                <!--    </a>-->
                <!--</li>                -->
                <!--<li>-->
                <!--    <a href="VTA_Concretado.php">-->
                <!--        <i class="metismenu-icon pe-7s-diamond"></i>-->
                <!--        Canceladas-->
                <!--    </a>-->
                <!--</li>-->
                <!--<li>-->
                <!--    <a href="Enviar_Notificacion.php">-->
                <!--        <i class="metismenu-icon pe-7s-mail"></i>-->
                <!--        Enviar Notificaci贸n-->
                <!--    </a>-->
                <!--</li>-->
                
                
             
                
              
                <li class="app-sidebar__heading">Reportes</li>
                <li>
                    <a href="Dashboard_Soportes.php">
                        <i class="metismenu-icon pe-7s-graph3"></i>
                        Dashboard Soportes
                        <i class="metismenu-state-icon pe-7s-angle-down caret-left"></i>
                    </a>
                </li>
                <li>
                    <a href="TotalSoportes.php">
                        <i class="metismenu-icon pe-7s-monitor"></i>
                        Total Soportes
                        <i class="metismenu-state-icon pe-7s-angle-down caret-left"></i>
                    </a>            
                </li>
                <li>
                    <a href="TotalSoportes2025.php">
                        <i class="metismenu-icon pe-7s-monitor"></i>
                        Total Soportes 2025
                        <i class="metismenu-state-icon pe-7s-angle-down caret-left"></i>
                    </a>            
                </li>
                <li>
                    <a href="#">
                        <i class="metismenu-icon pe-7s-graph"></i>
                        Reportes estadisticos
                    </a>  
                    <a href="subir_excel.html">
                        <i class="metismenu-icon pe-7s-graph"></i>
                        Reporte biometrico
                    </a> 
                </li>
                <li>
                    <a href="Informe_Gerencial.php">
                        <i class="metismenu-icon pe-7s-file"></i>
                        Informe Ejecutivo
                    </a>
                </li>

                <li class="app-sidebar__heading">Panel de Control</li>
                
                <li>
                    <a href="#">
                        <i class="metismenu-icon pe-7s-users"></i>
                        Usuarios
                        <i class="metismenu-state-icon pe-7s-angle-down caret-left"></i>
                    </a>
                    <ul>
                        <li>
                            <a href="PNC_UsuarioCrear.php">
                                <i class="metismenu-icon">
                                </i>Crear Nuevo
                            </a>
                        </li>
                        <li>
                            <a href="PNC_UsuarioListado.php">
                                <i class="metismenu-icon">
                                </i>Listado
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="INV_EQUIPO.php">
                        <i class="metismenu-icon pe-7s-date"></i>
                        Inventario Equipos
                    </a>
                </li>
                <li>
                   <a href="ACC_Renovaciones.php">
                        <i class="metismenu-icon pe-7s-key"></i>
                        Accesos y Vencimientos
                    </a>
                </li>
                <li>
                   <a href="AUDIT_Bitacora.php">
                        <i class="metismenu-icon pe-7s-note2"></i>
                        Bitácora de Auditoría
                    </a>
                </li>
                <li>
                    <a href="COR_Correos.php">
                        <i class="metismenu-icon pe-7s-mail"></i>
                        Correos Corporativos
                    </a>
                </li>

                <li class="app-sidebar__heading">Tutoriales</li>
                
                <li>
                    <a href="#">
                        <i class="metismenu-icon pe-7s-users"></i>
                        Usuarios
                        <i class="metismenu-state-icon pe-7s-angle-down caret-left"></i>
                    </a>
                    <ul>
                        <li>
                            <a href="tables-regular.html">
                                <i class="metismenu-icon">
                                </i>Tables Regular
                            </a>
                        </li>
                        <li>
                            <a href="PNC_UsuarioListado.php">
                                <i class="metismenu-icon">
                                </i>Listado
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="app-sidebar__heading">Sesión</li>
                <li>
                    <a href="salir.php">
                        <i class="metismenu-icon pe-7s-close-circle"></i>
                        Cerrar Sesión
                    </a>
                </li>

            </ul>
        </div>
    </div>  
 
<script>
(function() {
    var paginaActual = window.location.pathname.split('/').pop();
    document.querySelectorAll('.vertical-nav-menu a[href]').forEach(function(a) {
        var href = a.getAttribute('href').split('/').pop();
        if (href === paginaActual) {
            a.classList.add('mm-active');
        } else {
            a.classList.remove('mm-active');
        }
    });
})();
</script>
