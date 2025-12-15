<?php
session_start();

// Aquí irían las variables de conexión a la base de datos
// require("lib_caso_practico3.php"); // Descomentar al integrar la DB

// Definir la página actual para marcar el enlace correcto como activo en el sidebar
$current_page = 'admin_reservaciones'; 

// --- SIMULACIÓN DE DATOS REALES DE LA BASE DE DATOS ---

// **IMPORTANTE:** Cuando conectes la base de datos, reemplazarás esta sección 
// por una consulta (SELECT) que llene el array $reservaciones_db
// y calcularás $reservaciones_totales dinámicamente.

// Simulando el administrador logueado
$nombre_usuario = "Juan Pérez"; 

// Estructura de datos que simula los resultados de la DB
$reservaciones_db = [
    [
        'id' => 101,
        'mascota' => 'Max',
        'servicio' => 'Baño completo',
        'costo' => null,
        'fecha' => '2025-12-12',
        'estatus' => 'Pendiente',
        'notas_cliente' => 'Requiere baño completo especial para piel irritable.',
        'trabajador_asignado' => 'Maite (estilista)',
        'disponibilidad' => '12:00 hrs a 16:00 hrs',
        'icon' => '🟠', // Icono del servicio (puede ser una variable de clase CSS)
        'expanded_default' => true // Para simular la primera tarjeta expandida
    ],
    [
        'id' => 102,
        'mascota' => 'Luna',
        'servicio' => 'Corte de pelo',
        'costo' => 150.00,
        'fecha' => '2025-12-12',
        'estatus' => 'En Progreso',
        'notas_cliente' => 'Mascota tranquila, cita recurrente.',
        'trabajador_asignado' => 'Maite (estilista)',
        'disponibilidad' => null,
        'icon' => '✂️',
        'expanded_default' => false
    ],
    [
        'id' => 103,
        'mascota' => 'Charlie',
        'servicio' => 'Guardería (Noche)',
        'costo' => 350.00,
        'fecha' => '2025-12-15',
        'estatus' => 'Confirmado',
        'notas_cliente' => 'Necesita paseo a las 6 AM.',
        'trabajador_asignado' => 'Carlos (cuidador)',
        'disponibilidad' => null,
        'icon' => '🏠',
        'expanded_default' => false
    ],
    [
        'id' => 104,
        'mascota' => 'Rocky',
        'servicio' => 'Alojamiento Diurno',
        'costo' => 150.00,
        'fecha' => '2025-12-10',
        'estatus' => 'Completado',
        'notas_cliente' => 'Recogido por el dueño a las 5 PM.',
        'trabajador_asignado' => 'Melanie (cuidadora)',
        'disponibilidad' => null,
        'icon' => '🌞',
        'expanded_default' => false
    ]
];

// Cálculo de datos para el dashboard y los filtros
$reservaciones_totales = count($reservaciones_db);

// Función para obtener el CSS class del estado
function get_status_class($status) {
    switch (strtolower($status)) {
        case 'pendiente':
            return 'pendiente';
        case 'en progreso':
            return 'en-progreso';
        case 'confirmado':
            return 'confirmado';
        case 'completado':
            return 'completado';
        default:
            return 'desconocido';
    }
}

$titulo_pagina = "Administrar Reservaciones - HostPet Admin";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $titulo_pagina; ?></title>
    <link rel="stylesheet" href="admin_dashboard.css">
    <link rel="stylesheet" href="admin_reservaciones.css">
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
            <h1>Administrar reservaciones</h1>
            <p><?php echo $reservaciones_totales; ?> reservaciones en total</p>
        </header>

        <section class="search-and-filter">
            <div class="search-bar">
                <i class="search-icon">🔍</i>
                <input type="text" placeholder="Buscar por nombre de la mascota o correo del cliente">
            </div>

            <div class="filter-tabs">
                <button class="tab-button active">Todas (<?php echo $reservaciones_totales; ?>)</button>
                <button class="tab-button">En progreso(0)</button>
                <button class="tab-button">Pendientes(<?php // CÁLCULO PENDIENTES ?>)</button> 
                <button class="tab-button">Confirmado(0)</button>
                <button class="tab-button">Completado(0)</button>
            </div>
        </section>

        <section class="reservaciones-list">
            
            <?php foreach ($reservaciones_db as $reserva): 
                $status_class = get_status_class($reserva['estatus']);
                $card_id = 'reserva-' . $reserva['id'];
                $expanded_class = $reserva['expanded_default'] ? 'expanded' : '';
            ?>

            <div class="reservacion-card <?php echo $status_class . ' ' . $expanded_class; ?>" id="<?php echo $card_id; ?>">
                
                <div class="minimized-view">
                    <div class="service-icon icon-naranja"><?php echo $reserva['icon']; ?></div>
                    <div class="main-info">
                        <h3 class="name"><?php echo htmlspecialchars($reserva['mascota']); ?>.</h3>
                        <p class="service-name"><?php echo htmlspecialchars($reserva['servicio']); ?>.</p>
                        <?php 
                        // Muestra fecha y costo en la vista minimizada
                        $costo_display = $reserva['costo'] ? ' | $' . number_format($reserva['costo'], 2) : '';
                        ?>
                        <span class="date-cost-min"><?php echo date('d/m/Y', strtotime($reserva['fecha'])) . $costo_display; ?></span>
                    </div>
                    
                    <div class="actions-min">
                        <span class="tag-estado tag-<?php echo $status_class; ?>"><?php echo htmlspecialchars($reserva['estatus']); ?></span>
                        
                        <?php if ($reserva['trabajador_asignado']): ?>
                            <span class="detail-worker-min">Trabajador: <?php echo htmlspecialchars($reserva['trabajador_asignado']); ?></span>
                        <?php endif; ?>

                        <a href="#" class="toggle-details toggle-more" data-target="<?php echo $card_id; ?>">Mostrar más</a> 
                    </div>
                </div>

                <div class="expanded-details">
                    <div class="expanded-grid">
                        
                        <div class="column-notes">
                            <p class="client-notes">
                                **Notas del Cliente:** <?php echo nl2br(htmlspecialchars($reserva['notas_cliente'])); ?>
                            </p>
                            <?php if ($reserva['trabajador_asignado']): ?>
                                <span class="detail-worker-info">Trabajador asignado: <?php echo htmlspecialchars($reserva['trabajador_asignado']); ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <?php if ($reserva['estatus'] == 'Pendiente' || $reserva['estatus'] == 'En Progreso'): ?>
                        <div class="column-worker">
                            <label for="trabajador-<?php echo $reserva['id']; ?>">Asignar trabajador</label>
                            <select id="trabajador-<?php echo $reserva['id']; ?>" class="carer-select">
                                <option>Seleccionar trabajador</option>
                                <option <?php echo ($reserva['trabajador_asignado'] == 'Maite (estilista)') ? 'selected' : ''; ?>>Maite (estilista)</option>
                                <option <?php echo ($reserva['trabajador_asignado'] == 'Carlos (cuidador)') ? 'selected' : ''; ?>>Carlos (cuidador)</option>
                                <option <?php echo ($reserva['trabajador_asignado'] == 'Melanie (cuidadora)') ? 'selected' : ''; ?>>Melanie (cuidadora)</option>
                            </select>
                            
                            <?php if ($reserva['disponibilidad']): ?>
                            <div class="worker-availability">
                                <p><?php echo htmlspecialchars(explode('(', $reserva['trabajador_asignado'])[0]); ?> disponible de **<?php echo $reserva['disponibilidad']; ?>**</p>
                            </div>
                            <?php endif; ?>
                        </div>

                        <div class="column-calendar">
                            <div class="calendar-container">
                                <span class="calendar-date"><?php echo date('F d, Y', strtotime($reserva['fecha'])); ?></span>
                                <div class="calendar">
                                    <table class="calendar-table">
                                        <thead>
                                            <tr><th>Su</th><th>Mo</th><th>Tu</th><th>We</th><th>Th</th><th>Fr</th><th>Sa</th></tr>
                                        </thead>
                                        <tbody>
                                            <tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>1</td><td>2</td></tr>
                                            <tr><td>3</td><td>4</td><td>5</td><td>6</td><td>7</td><td>8</td><td>9</td></tr>
                                            <tr><td>10</td><td>11</td><td class="current-day">12</td><td>13</td><td>14</td><td class="selected-day">15</td><td>16</td></tr>
                                            <tr><td class="unavailable-day">17</td><td class="unavailable-day">18</td><td>19</td><td>20</td><td>21</td><td>22</td><td>23</td></tr>
                                            <tr><td>24</td><td>25</td><td>26</td><td>27</td><td>28</td><td>29</td><td>30</td></tr>
                                            <tr><td>31</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                                </div>
                        </div>
                        <?php endif; ?>

                        <div class="column-actions">
                            <?php if ($reserva['estatus'] == 'Pendiente'): ?>
                                <button class="btn-action btn-aceptar">Aceptar</button>
                                <button class="btn-action btn-rechazar">Rechazar</button>
                                <button class="btn-action btn-reagendar">Reagendar</button>
                            <?php elseif ($reserva['estatus'] == 'Confirmado' || $reserva['estatus'] == 'En Progreso'): ?>
                                <button class="btn-action btn-completar">Marcar como Completado</button>
                                <button class="btn-action btn-cancelar">Cancelar</button>
                            <?php else: ?>
                                <button class="btn-action btn-historial">Ver Historial</button>
                            <?php endif; ?>
                        </div>

                    </div>
                    <a href="#" class="toggle-details toggle-less" data-target="<?php echo $card_id; ?>">Mostrar menos</a>
                </div>
            </div>

            <?php endforeach; ?>
            
        </section>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggleLinks = document.querySelectorAll('.toggle-details');

            toggleLinks.forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    const targetId = link.getAttribute('data-target');
                    const card = document.getElementById(targetId);

                    if (card) {
                        // Togglea la clase 'expanded', lo cual maneja el CSS y la visibilidad de los botones
                        card.classList.toggle('expanded');
                    }
                });
            });
        });
    </script>
</body>
</html>