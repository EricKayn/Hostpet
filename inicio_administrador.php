<?php
session_start();

// Definir la página actual para marcar el enlace correcto como activo en el sidebar
$current_page = 'inicio_admin'; 

// Datos estáticos para la demostración del dashboard (serán reemplazados por datos reales)
$mascotas_en_guarderia = 4;
$reservas_del_dia = 0;
$reservas_pendientes = 4;
$mascotas_totales = 13;
$mascotas_en_cuidado = 4;
$mascotas_en_casa = 9;

$nombre_usuario = "Juan"; // Asumimos que es el nombre del administrador

$titulo_pagina = "Vista de Administrador - HostPet";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $titulo_pagina; ?></title>
    <link rel="stylesheet" href="admin_dashboard.css">
    <link rel="stylesheet" href="inicio_administrador.css">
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
                <i class="icon-avatar">👤</i> <span><?php echo htmlspecialchars($nombre_usuario); ?></span>
                <span class="role">Administrador</span>
            </div>
            <div class="sign-out">
                <a href="logout_caso_practico3.php">Sign out</a>
            </div>
        </div>
    </div>
    <div class="main-content">
        <header class="admin-header">
            <h1>Vista de administrador</h1>
            <h2>Bienvenido <?php echo htmlspecialchars($nombre_usuario); ?>.</h2>
            <a href="logout_caso_practico3.php" class="btn-cerrar-sesion">Cerrar sesión</a>
        </header>

        <section class="kpi-cards-grid">
            
            <div class="kpi-card guarderia">
                <div class="card-icon">🐾</div>
                <div class="card-content">
                    <p class="title">Mascotas en guardería</p>
                    <span class="value"><?php echo $mascotas_en_guarderia; ?></span>
                    <span class="detail">Actualmente en el sitio</span>
                </div>
            </div>

            <div class="kpi-card del-dia">
                <div class="card-icon">🗓️</div>
                <div class="card-content">
                    <p class="title">Reservaciones del día</p>
                    <span class="value"><?php echo $reservas_del_dia; ?></span>
                    <span class="detail">0 completadas</span>
                </div>
            </div>

            <div class="kpi-card pendientes">
                <div class="card-icon">🕒</div>
                <div class="card-content">
                    <p class="title">Pendientes</p>
                    <span class="value"><?php echo $reservas_pendientes; ?></span>
                    <span class="detail">En espera de confirmación</span>
                </div>
            </div>

            <div class="kpi-card totales">
                <div class="card-icon">🐕</div>
                <div class="card-content">
                    <p class="title">Mascotas totales</p>
                    <span class="value"><?php echo $mascotas_totales; ?></span>
                    <span class="detail">Mascotas registradas</span>
                </div>
            </div>
        </section>

        <section class="tools-grid">
            
            <a href="administrar_mascotas.php" class="tool-card mascotas">
                <div class="tool-icon">🟠</div>
                <p class="tool-title">Administrar mascotas</p>
                <p class="tool-description">Ver todas las mascotas</p>
            </a>

            <a href="admin_reservaciones.php" class="tool-card reservaciones">
                <div class="tool-icon">🔵</div>
                <p class="tool-title">Reservaciones</p>
                <p class="tool-description">Administrar reservaciones</p>
            </a>
            
            <a href="admin_reportes.php" class="tool-card reportes">
                <div class="tool-icon">🟣</div>
                <p class="tool-title">Reportes</p>
                <p class="tool-description">Ver análisis</p>
            </a>
            
            <a href="admin_ajustes.php" class="tool-card ajustes">
                <div class="tool-icon">⚙️</div>
                <p class="tool-title">Ajustes</p>
                <p class="tool-description">Ajustes del sistema</p>
            </a>
        </section>
        
        <section class="details-row">
            
            <div class="recent-reservations">
                <div class="title-row">
                    <h3>Reservaciones recientes</h3>
                    <a href="admin_reservaciones.php" class="ver-todo">Ver todo →</a>
                </div>
                
                <div class="reservation-list">
                    <div class="reservation-item">
                        <div class="status-indicator completed"></div>
                        <div class="res-info">
                            <span class="name">Max.</span>
                            <span class="service">Corte de uñas.</span>
                        </div>
                        <span class="date">01/12/2025</span>
                        <span class="tag tag-completed">Completed</span>
                    </div>
                    
                    <div class="reservation-item">
                        <div class="status-indicator confirmed"></div>
                        <div class="res-info">
                            <span class="name">Luna.</span>
                            <span class="service">Baño completo.</span>
                        </div>
                        <span class="date">01/12/2025</span>
                        <span class="tag tag-confirmed">Confirmed</span>
                    </div>
                    
                </div>
            </div>

            <div class="status-summary">
                <div class="title-row">
                    <h3>Resumen</h3>
                    <a href="administrar_mascotas.php" class="ver-todo">Ver todo →</a>
                </div>
                
                <div class="summary-box">
                    <div class="summary-item cuidados">
                        <i class="icon">🐶</i>
                        <span>En cuidados.</span>
                        <span class="count"><?php echo $mascotas_en_cuidado; ?></span>
                    </div>
                    <div class="summary-item casa">
                        <i class="icon">🏡</i>
                        <span>En casa.</span>
                        <span class="count"><?php echo $mascotas_en_casa; ?></span>
                    </div>
                </div>
            </div>

        </section>

    </div>
</body>
</html>