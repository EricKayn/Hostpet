<?php
session_start();

// Definir la página actual para marcar el enlace correcto como activo en el sidebar
$current_page = 'admin_reportes'; 

// --- SIMULACIÓN DE DATOS REALES DE LA BASE DE DATOS ---
$nombre_usuario = "Juan Pérez"; 

// Métricas de ejemplo que serían obtenidas de consultas complejas (SQL GROUP BY, SUM, COUNT)
$ganancias_totales = 10342.50; 
$reservaciones_mes_actual = 8; 
$servicios_completados = 42;
$mascotas_registradas = 13;

// Variables para simular el período de reporte
$periodo_reporte = "Últimos 30 días"; 

// --- FIN SIMULACIÓN DE DATOS REALES ---

$titulo_pagina = "Reportes y Análisis - HostPet Admin";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $titulo_pagina; ?></title>
    <link rel="stylesheet" href="admin_dashboard.css">
    <link rel="stylesheet" href="admin_reportes.css">
</head>
<body>
    
    <div class="sidebar">
        <div class="logo-section">
            <img src="pata_de_perro.jpg" alt="HostPet Logo">
            <span>HostPet</span>
        </div>

        <div class="nav-menu">
            <a href="inicio_administrador.php" class="<?php echo ($current_page == 'inicio_admin') ? 'active' : ''; ?>">Inicio</a>
            <a href="administrar_mascotas.php" class="<?php echo ($current_page == 'admin_mascotas') ? 'active' : ''; ?>">Administrar mascotas</a>
            <a href="admin_reservaciones.php" class="<?php echo ($current_page == 'admin_reservaciones') ? 'active' : ''; ?>">Reservaciones</a>
            <a href="admin_reportes.php" class="<?php echo ($current_page == 'admin_reportes') ? 'active' : ''; ?>">Reportes</a>
        </div>

        <div class="profile-logout">
            <div class="profile-info">
                <i class="icon-avatar">👤</i>
                <span><?php echo htmlspecialchars($nombre_usuario); ?></span>
                <span class="role">Administrador</span>
            </div>
            <div class="sign-out">
                <a href="logout_caso_practico3.php">Sign out</a>
            </div>
        </div>
    </div>
    <div class="main-content">
        <header class="admin-header reportes-header">
            <h1>Reportes y análisis</h1>
            <div class="header-actions">
                <select id="periodo-filtro" class="select-filtro">
                    <option selected>Últimos 30 días</option>
                    <option>Este Mes</option>
                    <option>Últimos 6 meses</option>
                    <option>Todo el historial</option>
                </select>
                <button class="btn-exportar">Exportar reporte</button>
            </div>
        </header>
        
        <p class="periodo-info">Datos mostrados para el período: **<?php echo $periodo_reporte; ?>**</p>

        <section class="kpi-cards-grid reportes-kpi-grid">
            
            <div class="kpi-card ganancias">
                <div class="card-icon">💰</div>
                <div class="card-content">
                    <p class="title">Ganancias totales</p>
                    <span class="value">$<?php echo number_format($ganancias_totales, 2); ?></span>
                    <span class="detail">Total acumulado</span>
                </div>
            </div>

            <div class="kpi-card reservaciones">
                <div class="card-icon">📅</div>
                <div class="card-content">
                    <p class="title">Reservaciones</p>
                    <span class="value"><?php echo $reservaciones_mes_actual; ?></span>
                    <span class="detail">Reservaciones en el período</span>
                </div>
            </div>

            <div class="kpi-card completados">
                <div class="card-icon">✅</div>
                <div class="card-content">
                    <p class="title">Completados</p>
                    <span class="value"><?php echo $servicios_completados; ?></span>
                    <span class="detail">Servicios finalizados</span>
                </div>
            </div>

            <div class="kpi-card mascotas-total">
                <div class="card-icon">🐕‍🦺</div>
                <div class="card-content">
                    <p class="title">Mascotas totales</p>
                    <span class="value"><?php echo $mascotas_registradas; ?></span>
                    <span class="detail">Mascotas registradas</span>
                </div>
            </div>
        </section>

        
        <section class="analysis-grid">
            
            <div class="chart-container">
                <h3>Tendencia de Ganancias y Servicios</h3>
                <div class="chart-placeholder">
                    <p>📈 Gráfica de ingresos vs. Número de Servicios (Mensual)</p>
                </div>
                <p class="chart-footer">Fuente de datos: Reservaciones Completadas y Pagadas.</p>
            </div>

            <div class="service-breakdown-container">
                <h3>Servicios más solicitados</h3>
                
                <ul class="breakdown-list">
                    <li>
                        <span>Alojamiento Diurno</span>
                        <span class="progress-bar-wrap"><span class="progress-bar progress-day"></span></span>
                        <span class="count">20 (45%)</span>
                    </li>
                    <li>
                        <span>Guardería (Noche)</span>
                        <span class="progress-bar-wrap"><span class="progress-bar progress-night"></span></span>
                        <span class="count">15 (33%)</span>
                    </li>
                    <li>
                        <span>Baños y Limpieza</span>
                        <span class="progress-bar-wrap"><span class="progress-bar progress-bath"></span></span>
                        <span class="count">10 (22%)</span>
                    </li>
                </ul>

                <h3>Desglose de Estatus</h3>
                <ul class="breakdown-list">
                    <li>
                        <span>Pendientes</span>
                        <span class="progress-bar-wrap"><span class="progress-bar status-pendiente"></span></span>
                        <span class="count">5</span>
                    </li>
                    <li>
                        <span>Completados</span>
                        <span class="progress-bar-wrap"><span class="progress-bar status-completado"></span></span>
                        <span class="count"><?php echo $servicios_completados; ?></span>
                    </li>
                </ul>
            </div>
        </section>

    </div>
</body>
</html>