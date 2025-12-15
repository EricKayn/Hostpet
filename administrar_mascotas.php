<?php
session_start();

// Definir la página actual para marcar el enlace correcto como activo en el sidebar
$current_page = 'admin_mascotas'; 

// Datos estáticos para la demostración
$mascotas_totales = 19; 
$nombre_usuario = "Juan"; // Nombre del administrador

$titulo_pagina = "Administrar Mascotas - HostPet Admin";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $titulo_pagina; ?></title>
    <link rel="stylesheet" href="admin_dashboard.css">
    <link rel="stylesheet" href="administrar_mascotas.css">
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
        <header class="page-header">
            <a href="inicio_administrador.php" class="back-link"> &lt; Volver al inicio</a>
            <h1>Administrar mascotas</h1>
            <p><?php echo $mascotas_totales; ?> mascotas registradas</p>
        </header>

        <section class="search-and-filter">
            <div class="search-bar">
                <i class="search-icon">🔍</i>
                <input type="text" placeholder="Buscar por nombre de la mascota">
            </div>

            <div class="filter-tabs">
                <button class="tab-button active">Todas (<?php echo $mascotas_totales; ?>)</button>
                <button class="tab-button">En cuidados (0)</button>
                <button class="tab-button">Pendientes (0)</button>
                <button class="tab-button">En casa (0)</button>
            </div>
        </section>

        <section class="mascotas-list">
            
            <div class="mascota-card en-cuidados">
                <div class="card-icon">🐶</div>
                <div class="card-details">
                    <div class="info-row">
                        <h3 class="name">Max.</h3>
                        <span class="status-tag tag-cuidados">En cuidados</span>
                    </div>
                    
                    <div class="metadata">
                        <span>Perro | Mediano | 3 años</span>
                        <span class="owner">Dueño: roge29@gmail.com</span>
                    </div>
                    
                    <div class="notes">
                        Notas: Amistoso, alérgico a nuez, ama el pollo.
                    </div>
                </div>

                <div class="card-actions">
                    <p class="current-carer">Cuidador actual: Melanie R.</p>
                    <select class="carer-select">
                        <option>Asignar cuidador</option>
                        <option selected>Melanie R.</option>
                        <option>Carlos V.</option>
                    </select>
                    <button class="btn-detalles">Ver detalles</button>
                </div>
            </div>

            <div class="mascota-card en-casa">
                <div class="card-icon">🐱</div>
                <div class="card-details">
                    <div class="info-row">
                        <h3 class="name">Luna.</h3>
                        <span class="status-tag tag-casa">En casa</span>
                    </div>
                    
                    <div class="metadata">
                        <span>Gato | Chico | 5 años</span>
                        <span class="owner">Dueño: Maris33@gmail.com</span>
                    </div>
                    
                    <div class="notes">
                        Notas: Tímida, amorosa miedo a perros.
                    </div>
                </div>

                <div class="card-actions">
                    <p class="current-carer">Dio de alta: Joaquín L.</p>
                    <button class="btn-detalles">Ver historial</button>
                </div>
            </div>

            <div class="mascota-card pendiente">
                <div class="card-icon">🐶</div>
                <div class="card-details">
                    <div class="info-row">
                        <h3 class="name">Charlie.</h3>
                        <span class="status-tag tag-pendiente">Pendiente</span>
                    </div>
                    
                    <div class="metadata">
                        <span>Perro | Chico | 2 años</span>
                        <span class="owner">Dueño: Ximemont@gmail.com</span>
                    </div>
                    
                    <div class="notes">
                        Notas: Alérgico al pollo.
                    </div>
                </div>

                <div class="card-actions">
                    <p class="current-carer">Confirmación pendiente.</p>
                    <button class="btn-confirmar">Confirmar Alta</button>
                </div>
            </div>

        </section>

    </div>
</body>
</html>