<?php
session_start();

// --- SIMULACIÓN DE VARIABLES DE SESIÓN Y NAVEGACIÓN ---
$nombre_trabajador = "Maite";
$rol_display = "Trabajador";
$current_page = 'mis_tareas'; 

// --- DATOS SIMULADOS PARA EL DISEÑO ---

// Datos de tareas con IDs y estados definidos para el filtrado JS
$tareas_db = [
    [
        'id_reservacion' => 101,
        'mascota' => 'Max',
        'servicio' => 'Baño completo.',
        'fecha_inicio' => '2025-12-12 14:30:00',
        'estatus' => 'En Progreso',
        'notas_cliente' => 'Requiere baño completo especial para piel irritable.',
        'costo' => 250.00
    ],
    [
        'id_reservacion' => 102,
        'mascota' => 'Luna',
        'servicio' => 'Corte de pelo',
        'fecha_inicio' => '2025-12-12 12:30:00',
        'estatus' => 'Pendiente',
        'notas_cliente' => 'Cliente llama a las 10:00 AM para confirmar la cita.',
        'costo' => 150.00
    ],
    [
        'id_reservacion' => 103,
        'mascota' => 'Pipo',
        'servicio' => 'Alojamiento Diurno',
        'fecha_inicio' => '2025-12-13 09:00:00',
        'estatus' => 'Confirmado', // Contará como Pendiente para el filtro visual
        'notas_cliente' => 'Dejar snacks veganos.',
        'costo' => 100.00
    ],
    [
        'id_reservacion' => 104,
        'mascota' => 'Bambi',
        'servicio' => 'Corte de uñas',
        'fecha_inicio' => '2025-12-13 16:00:00',
        'estatus' => 'Completado',
        'notas_cliente' => 'Muy tranquila, no necesitó sedación.',
        'costo' => 80.00
    ]
];

// Cálculo de métricas para mostrar en los botones
$total_tareas = count($tareas_db);
$en_progreso = 0;
$pendientes = 0; 

foreach ($tareas_db as $tarea) {
    if ($tarea['estatus'] == 'En Progreso') {
        $en_progreso++;
    } elseif ($tarea['estatus'] == 'Pendiente' || $tarea['estatus'] == 'Confirmado') {
        $pendientes++;
    }
}

// Funciones auxiliares de PHP (para el diseño)
function get_status_class($status) {
    // Convierte el estado a una clase CSS válida (ej: 'En Progreso' -> 'en-progreso')
    return strtolower(str_replace(' ', '-', $status));
}

function get_icon_data($servicio) {
    $servicio_lower = strtolower($servicio);
    $color = '#ff9900'; // Naranja por defecto
    $icon = '📋';
    if (strpos($servicio_lower, 'baño') !== false) {
        $icon = '☀️'; 
    } elseif (strpos($servicio_lower, 'corte') !== false || strpos($servicio_lower, 'pelo') !== false) {
        $icon = '✂️'; 
    }
    return ['icon' => $icon, 'color' => $color];
}


$titulo_pagina = "Mis Tareas - HostPet Trabajador";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $titulo_pagina; ?></title>
    <link rel="stylesheet" href="admin_dashboard.css">
    <link rel="stylesheet" href="trabajador_dashboard.css">
    <link rel="stylesheet" href="mis_tareas.css">
</head>
<body>
    
    <div class="sidebar">
        <div class="logo-section">
            <img src="pata_de_perro.jpg" alt="HostPet Logo">
            <span>HostPet</span>
        </div>

        <div class="nav-menu">
            <a href="inicio_trabajador.php">Inicio</a>
            <a href="mis_tareas.php" class="active">Mis tareas</a>
            <a href="mascotas_asignadas.php">Mascotas asignadas</a>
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
            <h1>Mis tareas</h1>
            <p><?php echo $total_tareas; ?> tareas en total</p>
        </header>

        <section class="search-and-filter">
            <div class="search-bar">
                <i class="search-icon">🔍</i>
                <input type="text" placeholder="Buscar por nombre de la mascota o correo del cliente">
            </div>

            <div class="filter-tabs">
                <button class="tab-button active" data-filter="all">Todas (<?php echo $total_tareas; ?>)</button>
                <button class="tab-button" data-filter="en-progreso">En progreso (<?php echo $en_progreso; ?>)</button>
                <button class="tab-button tag-pendiente" data-filter="pendiente">Pendientes (<?php echo $pendientes; ?>)</button>
            </div>
        </section>

        <section class="tareas-list">
            
            <?php foreach ($tareas_db as $tarea): 
                $status_class = get_status_class($tarea['estatus']);
                $icon_data = get_icon_data($tarea['servicio']);
                // Definir la categoría para el filtro JS (Pendiente o Confirmado = 'pendiente')
                $filter_category = ($status_class === 'pendiente' || $status_class === 'confirmado') ? 'pendiente' : $status_class;
            ?>

            <div class="tarea-card <?php echo $status_class; ?>" data-category="<?php echo $filter_category; ?>">
                
                <div class="main-details">
                    <div class="service-icon" style="background-color: <?php echo $icon_data['color']; ?>; color: white;">
                        <?php echo $icon_data['icon']; ?>
                    </div>
                    
                    <div class="text-details">
                        <h3 class="mascota-name"><?php echo htmlspecialchars($tarea['mascota']); ?>.</h3>
                        <p class="service-name"><?php echo htmlspecialchars($tarea['servicio']); ?></p>
                        <span class="date-time"><?php echo date('d/m/Y H:i', strtotime($tarea['fecha_inicio'])); ?> hrs</span>
                        
                        <?php if ($tarea['estatus'] !== 'En Progreso'): ?>
                            <span class="costo-servicio">$<?php echo number_format($tarea['costo'], 2); ?></span>
                        <?php endif; ?>
                        
                        <a href="#" class="mostrar-link" data-action="toggle-notes"><?php echo ($tarea['estatus'] === 'En Progreso') ? 'Mostrar menos' : 'Mostrar más'; ?></a>
                    </div>
                </div>
                
                <div class="notes-cliente" data-target="notes-<?php echo $tarea['id_reservacion']; ?>">
                    <p>Notas del cliente: <?php echo nl2br(htmlspecialchars($tarea['notas_cliente'] ?? 'Ninguna.')); ?></p>
                </div>

                
                <?php if ($tarea['estatus'] === 'En Progreso'): ?>
                    <div class="en-progreso-panel">
                        <textarea placeholder="Agregar nota ej: Max estuvo tranquilo durante el baño se observó..."></textarea>
                        
                        <div class="progress-actions">
                            <button class="btn-action btn-completar" data-id="<?php echo $tarea['id_reservacion']; ?>">Marcar como completado</button>
                        </div>
                    </div>
                <?php endif; ?>
                
                <?php if ($tarea['estatus'] === 'Pendiente' || $tarea['estatus'] === 'Confirmado'): ?>
                    <div class="actions-buttons actions-<?php echo $status_class; ?>">
                        <span class="tag-estado tag-<?php echo $status_class; ?>">Pendiente</span> 
                        <button class="btn-action btn-comenzar" data-id="<?php echo $tarea['id_reservacion']; ?>">Comenzar servicio</button>
                        <button class="btn-action btn-completar" data-id="<?php echo $tarea['id_reservacion']; ?>">Marcar como completado</button>
                    </div>
                <?php endif; ?>
                
                <?php if ($tarea['estatus'] === 'Completado'): ?>
                    <div class="actions-buttons actions-<?php echo $status_class; ?>">
                        <span class="tag-estado tag-<?php echo $status_class; ?>">Completado</span> 
                    </div>
                <?php endif; ?>
                
            </div>

            <?php endforeach; ?>
            
        </section>

    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const filterButtons = document.querySelectorAll('.filter-tabs .tab-button');
            const tareaCards = document.querySelectorAll('.tareas-list .tarea-card');
            const mostrarLinks = document.querySelectorAll('.mostrar-link');
            
            // 1. Lógica de Mostrar más/menos
            mostrarLinks.forEach(link => {
                const card = link.closest('.tarea-card');
                const notes = card.querySelector('.notes-cliente');
                
                // Inicialmente, si no es 'En Progreso', las notas deben estar ocultas
                if (!card.classList.contains('en-progreso')) {
                    notes.classList.add('hidden-notes');
                } else {
                    link.textContent = 'Mostrar menos';
                }

                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    notes.classList.toggle('hidden-notes');
                    
                    if (notes.classList.contains('hidden-notes')) {
                        link.textContent = 'Mostrar más';
                    } else {
                        link.textContent = 'Mostrar menos';
                    }
                });
            });

            // 2. Lógica de Filtrado por Estado
            filterButtons.forEach(button => {
                button.addEventListener('click', () => {
                    // Desactivar todos los botones
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    // Activar el botón clicado
                    button.classList.add('active');

                    const filter = button.dataset.filter;

                    tareaCards.forEach(card => {
                        const category = card.dataset.category;

                        if (filter === 'all' || category === filter) {
                            card.style.display = 'grid'; // Mostrar
                        } else {
                            card.style.display = 'none'; // Ocultar
                        }
                    });
                });
            });

            // 3. Simulación de acción de botones (Comenzar/Completar)
            const handleAction = (id, action) => {
                 alert(`Simulación: Tarea ${id} ejecutando acción: ${action}. (Se requiere AJAX para la BD)`);
            };
            
            document.querySelectorAll('.btn-comenzar').forEach(button => {
                button.addEventListener('click', (e) => handleAction(e.target.dataset.id, 'Comenzar servicio'));
            });

            document.querySelectorAll('.btn-completar').forEach(button => {
                button.addEventListener('click', (e) => {
                    if (confirm('¿Estás seguro de que deseas marcar esta tarea como COMPLETADA?')) {
                        handleAction(e.target.dataset.id, 'Marcar como completado');
                    }
                });
            });

        });
    </script>
</body>
</html>