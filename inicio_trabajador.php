<?php
session_start();

// Definir la página actual para marcar el enlace correcto como activo en el sidebar
$current_page = 'inicio_trabajador'; 

// --- SIMULACIÓN DE DATOS REALES DEL TRABAJADOR ---
// Estos datos se obtendrían de la base de datos tras el login
$id_trabajador = 5;
$nombre_trabajador = "Maite"; 
$rol_trabajador = "Estilista"; 

// Métricas de ejemplo (Obtenidas de consultas filtradas por $id_trabajador)
$mascotas_asignadas_hoy = 4;
$servicios_programados_total = 5; 
$tareas_pendientes = 4;
$total_completado = 4;
$total_pendiente = 9;

// Tareas recientes (Simula tareas asignadas o completadas por el trabajador)
$tareas_recientes = [
    [
        'mascota' => 'Max',
        'servicio' => 'Corte de uñas',
        'fecha' => '01/12/2025',
        'estatus' => 'Completed', // Completado
        'icon' => '✅'
    ],
    [
        'mascota' => 'Luna',
        'servicio' => 'Baño completo',
        'fecha' => '03/12/2025',
        'estatus' => 'Confirmed', // Confirmado (listo para realizar)
        'icon' => '🛁'
    ]
];

// Resumen del Estatus de Tareas
$resumen_estatus = [
    'En cuidados' => 4, // Mascotas que tiene actualmente bajo su custodia (ejemplo para cuidador)
    'En casa' => 9    // Mascotas que han sido devueltas
];

// FIN SIMULACIÓN DE DATOS REALES

$titulo_pagina = "Inicio - HostPet Trabajador";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $titulo_pagina; ?></title>
    <link rel="stylesheet" href="admin_dashboard.css">
    <link rel="stylesheet" href="trabajador_dashboard.css">
</head>
<body>
    
    <div class="sidebar">
        <div class="logo-section">
            <img src="pata_de_perro.jpg" alt="HostPet Logo">
            <span>HostPet</span>
        </div>

        <div class="nav-menu">
            <a href="inicio_trabajador.php" class="<?php echo ($current_page == 'inicio_trabajador') ? 'active' : ''; ?>">Inicio</a>
            <a href="mis_tareas.php" class="<?php echo ($current_page == 'mis_tareas') ? 'active' : ''; ?>">Mis tareas</a>
            <a href="mascotas_asignadas.php" class="<?php echo ($current_page == 'mascotas_asignadas') ? 'active' : ''; ?>">Mascotas asignadas</a>
            <a href="agenda.php" class="<?php echo ($current_page == 'agenda') ? 'active' : ''; ?>">Agenda</a>
            <a href="perfil_trabajador.php" class="<?php echo ($current_page == 'perfil_trabajador') ? 'active' : ''; ?>">Perfil</a>
        </div>

        <div class="profile-logout">
            <div class="profile-info">
                <i class="icon-avatar">👤</i>
                <span><?php echo htmlspecialchars($nombre_trabajador); ?></span>
                <span class="role"><?php echo htmlspecialchars($rol_trabajador); ?></span>
            </div>
            <div class="sign-out">
                <a href="logout_caso_practico3.php">Sign out</a>
            </div>
        </div>
    </div>
    <div class="main-content">
        <header class="admin-header">
            <h1 class="page-title">Vista de trabajador</h1>
            <h2 class="welcome-message">Bienvenida, <?php echo htmlspecialchars($nombre_trabajador); ?>.</h2>
            <button class="btn-cerrar-sesion">Cerrar sesión</button>
        </header>

        <section class="kpi-cards-grid">
            
            <div class="kpi-card mascotas-asignadas">
                <div class="card-icon icon-naranja">🐶</div>
                <div class="card-content">
                    <p class="title">Mascotas asignadas</p>
                    <span class="value"><?php echo $mascotas_asignadas_hoy; ?></span>
                    <span class="detail">Asignadas hoy</span>
                </div>
            </div>

            <div class="kpi-card servicios-programados">
                <div class="card-icon icon-azul">🗓️</div>
                <div class="card-content">
                    <p class="title">Servicios programados</p>
                    <span class="value"><?php echo $servicios_programados_total; ?></span>
                    <span class="detail">Servicios</span>
                </div>
            </div>

            <div class="kpi-card pendientes">
                <div class="card-icon icon-morado">🕒</div>
                <div class="card-content">
                    <p class="title">Pendientes</p>
                    <span class="value"><?php echo $tareas_pendientes; ?></span>
                    <span class="detail">En espera</span>
                </div>
            </div>

            <div class="kpi-card tareas-resumen">
                <div class="card-icon icon-verde">📋</div>
                <div class="card-content">
                    <p class="title">Mi desempeño</p>
                    <span class="value"><?php echo $total_completado; ?></span>
                    <span class="detail">Completados esta semana</span>
                </div>
            </div>
        </section>


        <section class="quick-access-grid">
            
            <div class="quick-link mis-tareas">
                <div class="link-icon icon-naranja">🧡</div>
                <div class="link-content">
                    <h3>Mis tareas</h3>
                    <p>Ver todas las tareas</p>
                </div>
            </div>

            <div class="quick-link mascotas-asignadas">
                <div class="link-icon icon-azul">📅</div>
                <div class="link-content">
                    <h3>Mascotas asignadas</h3>
                    <p>Ver las mascotas asignadas</p>
                </div>
            </div>

            <div class="quick-link horario-trabajo">
                <div class="link-icon icon-morado">📈</div>
                <div class="link-content">
                    <h3>Horario de trabajo</h3>
                    <p>Agenda personal.</p>
                </div>
            </div>

            <div class="quick-link perfil">
                <div class="link-icon icon-gris">⚙️</div>
                <div class="link-content">
                    <h3>Perfil</h3>
                    <p>Ajustes del perfil.</p>
                </div>
            </div>
        </section>


        <section class="recent-and-summary-grid">
            
            <div class="panel tareas-recientes-panel">
                <div class="panel-header">
                    <h2>Mis tareas</h2>
                    <a href="mis_tareas.php" class="ver-todo">Ver todo ></a>
                </div>
                
                <ul class="task-list">
                    <?php foreach ($tareas_recientes as $tarea): ?>
                    <li class="task-item">
                        <div class="task-icon"><?php echo $tarea['icon']; ?></div>
                        <div class="task-details">
                            <span class="mascota-name"><?php echo htmlspecialchars($tarea['mascota']); ?>.</span>
                            <span class="service-name"><?php echo htmlspecialchars($tarea['servicio']); ?>.</span>
                        </div>
                        <span class="task-date"><?php echo $tarea['fecha']; ?></span>
                        <span class="task-status status-<?php echo strtolower($tarea['estatus']); ?>"><?php echo htmlspecialchars($tarea['estatus']); ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="panel resumen-panel">
                <div class="panel-header">
                    <h2>Resumen</h2>
                    <a href="mis_tareas.php" class="ver-todo">Ver todo ></a>
                </div>
                
                <div class="summary-list">
                    <div class="summary-item item-completado">
                        <div class="icon">✅</div>
                        <span>Completado</span>
                        <span class="count"><?php echo $total_completado; ?></span>
                    </div>
                    <div class="summary-item item-pendiente">
                        <div class="icon">🕒</div>
                        <span>Pendiente</span>
                        <span class="count"><?php echo $total_pendiente; ?></span>
                    </div>
                </div>
            </div>
        </section>
    </div>
</body>
</html>