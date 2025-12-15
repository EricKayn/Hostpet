<?php
session_start();

// --- SIMULACIÓN DE VARIABLES DE SESIÓN Y NAVEGACIÓN ---
$nombre_trabajador = "Maite";
$rol_display = "Trabajador"; // Rol simulado
$current_page = 'mascotas_asignadas'; 
$total_asignadas = 19; // Número total simulado

// --- DATOS SIMULADOS PARA EL DISEÑO ---
// La diferencia aquí es que la tarjeta muestra información general de la mascota/dueño
// y un RESUMEN del ÚLTIMO servicio/servicio ACTIVO.
$mascotas_db = [
    [
        'id_mascota' => 1,
        'nombre' => 'Max',
        'detalles_mascota' => 'Perro | Mediano | 3 años',
        'dueno_info' => 'Rogelio roge29@gmail.com',
        'notas' => 'Amistoso, alérgico a nuez, ama el pollo.',
        'estatus_mascota' => 'en-cuidados', // Para el tag de la tarjeta (imagen de la mascota)
        
        // Detalles del servicio asociado (Para el resumen de la derecha)
        'servicio_resumen' => 'Baño completo',
        'fecha_resumen' => '01/12/2025 12:30 hrs',
        'estatus_servicio' => 'Completado' // Estado del último servicio
    ],
    [
        'id_mascota' => 2,
        'nombre' => 'Luna',
        'detalles_mascota' => 'Gato | Chico | 5 años',
        'dueno_info' => 'Maris33@gmail.com',
        'notas' => 'Tímida, amorosa miedo a perros.',
        'estatus_mascota' => 'en-casa',
        
        // Detalles del servicio asociado (Actualmente en proceso)
        'servicio_resumen' => 'Corte de pelo',
        'fecha_resumen' => '04/12/2025 10:30 hrs',
        'estatus_servicio' => 'En proceso'
    ],
    [
        'id_mascota' => 3,
        'nombre' => 'Charlie',
        'detalles_mascota' => 'Perro | Chico | 2 años',
        'dueno_info' => 'Ximemont@gmail.com',
        'notas' => 'Alegico al pollo.',
        'estatus_mascota' => 'pendiente',
        
        // Detalles del servicio asociado (Próximo pendiente)
        'servicio_resumen' => 'Corte de garras',
        'fecha_resumen' => '09/12/2025 15:30 hrs',
        'estatus_servicio' => 'Pendiente'
    ]
];

// Cálculo de métricas para mostrar en los botones
$total_todas = count($mascotas_db);
$en_proceso = 0;
$pendientes = 0; 
$completado = 0; 

foreach ($mascotas_db as $mascota) {
    $status = strtolower($mascota['estatus_servicio']);
    if ($status == 'en proceso') {
        $en_proceso++;
    } elseif ($status == 'pendiente') {
        $pendientes++;
    } elseif ($status == 'completado') {
        $completado++;
    }
}


// Funciones auxiliares de PHP (para el diseño)
function get_status_class($status) {
    // Convierte el estado a una clase CSS válida (ej: 'En proceso' -> 'en-proceso')
    return strtolower(str_replace(' ', '-', $status));
}

function get_icon_html($nombre_mascota) {
    // Retorna el ícono de la mascota basado en el diseño
    return '🐾'; 
}

$titulo_pagina = "Mascotas asignadas - HostPet Trabajador";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $titulo_pagina; ?></title>
    <link rel="stylesheet" href="admin_dashboard.css">
    <link rel="stylesheet" href="trabajador_dashboard.css">
    <link rel="stylesheet" href="mascotas_asignadas.css"> 
</head>
<body>
    
    <div class="sidebar">
        <div class="logo-section">
            <img src="pata_de_perro.jpg" alt="HostPet Logo">
            <span>HostPet</span>
        </div>

        <div class="nav-menu">
            <a href="inicio_trabajador.php">Inicio</a>
            <a href="mis_tareas.php">Mis tareas</a>
            <a href="mascotas_asignadas.php" class="active">Mascotas asignadas</a>
            <a href="agenda.php">Agenda</a>
            <a href="perfil_trabajador.php">Perfil</a>
        </div>

        <div class="profile-logout">
            <div class="profile-info">
                <i class="icon-avatar">👤</i>
                <span><?php echo htmlspecialchars($nombre_trabajador); ?></span>
                <span class="role"><?php echo htmlspecialchars($rol_display); ?></span>
            </div>
            <div class="sign-out">
                <a href="logout_caso_practico3.php">Sign out</a>
            </div>
        </div>
    </div>
    <div class="main-content">
        <header class="page-header tareas-header">
            <a href="inicio_trabajador.php" class="back-link"> &lt; Volver al inicio</a>
            <h1>Mascotas asignadas</h1>
            <p><?php echo $total_asignadas; ?> mascotas asignadas</p>
        </header>

        <section class="search-and-filter">
            <div class="search-bar">
                <i class="search-icon">🔍</i>
                <input type="text" placeholder="Buscar por nombre de la mascota">
            </div>

            <div class="filter-tabs">
                <button class="tab-button active" data-filter="all">Todas (<?php echo $total_todas; ?>)</button>
                <button class="tab-button" data-filter="en-proceso">En proceso (<?php echo $en_proceso; ?>)</button>
                <button class="tab-button tag-pendiente" data-filter="pendiente">Pendientes (<?php echo $pendientes; ?>)</button>
                <button class="tab-button tag-completado" data-filter="completado">Completado (<?php echo $completado; ?>)</button>
            </div>
        </section>

        <section class="mascotas-list">
            
            <?php foreach ($mascotas_db as $mascota): 
                $status_service_class = get_status_class($mascota['estatus_servicio']);
            ?>

            <div class="mascota-card" data-category="<?php echo $status_service_class; ?>">
                
                <div class="mascota-info">
                    <div class="icon-mascota">
                        <?php echo get_icon_html($mascota['nombre']); ?>
                    </div>
                    
                    <div class="details-mascota">
                        <h3 class="nombre-mascota">
                            <?php echo htmlspecialchars($mascota['nombre']); ?>. 
                            <span class="tag-mascota tag-<?php echo htmlspecialchars($mascota['estatus_mascota']); ?>">
                                <?php echo ucfirst(str_replace('-', ' ', $mascota['estatus_mascota'])); ?>
                            </span>
                        </h3>
                        
                        <p class="caracteristicas"><?php echo htmlspecialchars($mascota['detalles_mascota']); ?></p>
                        <p class="dueno">Dueño: <?php echo htmlspecialchars($mascota['dueno_info']); ?></p>
                    </div>
                </div>
                
                <div class="notes-mascota">
                    <p>Notas: <?php echo nl2br(htmlspecialchars($mascota['notas'] ?? 'Sin notas.')); ?></p>
                </div>
                
                <div class="resumen-servicio">
                    <p>Servicio: <?php echo htmlspecialchars($mascota['servicio_resumen']); ?></p>
                    <p><?php echo htmlspecialchars($mascota['fecha_resumen']); ?></p>
                </div>
                
                <div class="status-tag-container">
                    <span class="tag-estado tag-<?php echo $status_service_class; ?>">
                        <?php echo htmlspecialchars($mascota['estatus_servicio']); ?>
                    </span>
                </div>
            </div>

            <?php endforeach; ?>
            
        </section>

    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const filterButtons = document.querySelectorAll('.filter-tabs .tab-button');
            const mascotaCards = document.querySelectorAll('.mascotas-list .mascota-card');
            
            // Lógica de Filtrado por Estado
            filterButtons.forEach(button => {
                button.addEventListener('click', () => {
                    // Desactivar todos los botones
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    // Activar el botón clicado
                    button.classList.add('active');

                    const filter = button.dataset.filter;

                    mascotaCards.forEach(card => {
                        const category = card.dataset.category;

                        if (filter === 'all' || category === filter) {
                            card.style.display = 'grid'; // Mostrar
                        } else {
                            card.style.display = 'none'; // Ocultar
                        }
                    });
                });
            });

            // Lógica de Búsqueda (Opcional, se implementa con JS si no hay recarga)
            const searchBar = document.querySelector('.search-bar input');
            searchBar.addEventListener('keyup', (e) => {
                const searchText = e.target.value.toLowerCase();
                mascotaCards.forEach(card => {
                    // Buscar en el nombre, dueño y notas (por simplicidad)
                    const textContent = card.textContent.toLowerCase();
                    
                    if (textContent.includes(searchText)) {
                        card.style.display = 'grid';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    </script>
</body>
</html>