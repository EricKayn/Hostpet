<?php
session_start();

// --- SIMULACIÓN DE DATOS DEL TRABAJADOR LOGUEADO ---
// Estos datos se cargarían desde la base de datos para el usuario actual.
$trabajador = [
    'nombre' => 'Maite',
    'apellido' => 'Rodríguez',
    'correo' => 'maite@hostpet.com',
    'telefono' => '+52 55 1234 5678', // Incluimos el prefijo para la visualización
    'rol_dashboard' => 'Trabajador', 
    'rol_display' => 'Estilista Profesional', // Información de especialidad/rol más detallada
    'avatar_img' => 'avatar_maite.png' // Ruta de imagen de perfil
];

$nombre_trabajador = $trabajador['nombre'];
$rol_display = $trabajador['rol_dashboard'];

$titulo_pagina = "Mi Perfil - HostPet Trabajador";
$url_inicio = 'inicio_trabajador.php';
$alerta = null; // Para mensajes de éxito/error (e.g., al guardar cambios)
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $titulo_pagina; ?></title>
    <link rel="stylesheet" href="admin_dashboard.css">
    <link rel="stylesheet" href="trabajador_dashboard.css"> 
    <link rel="stylesheet" href="perfil_trabajador.css">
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
            <a href="mascotas_asignadas.php">Mascotas asignadas</a>
            <a href="agenda.php">Agenda</a>
            <a href="perfil_trabajador.php" class="active">Perfil</a> </div>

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
        
        <header class="page-header">
            <a href="<?php echo $url_inicio; ?>" class="back-link"> &lt; Volver al inicio</a>
            <h1>Mi Perfil</h1>
            <p class="subtitle">Administra la información de tu cuenta.</p>
        </header>

        <div class="profile-card-container">
            
            <div class="profile-card">
                
                <div class="profile-header">
                    <div class="avatar-box">
                        <img src="<?php echo htmlspecialchars($trabajador['avatar_img'] ?? 'avatar_default.png'); ?>" 
                             alt="Foto de Perfil" 
                             class="avatar-img">
                        <button class="btn-change-photo">+</button> 
                    </div>
                    
                    <h2><?php echo htmlspecialchars($trabajador['nombre'] . ' ' . $trabajador['apellido']); ?></h2>
                    <p class="email-display"><?php echo htmlspecialchars($trabajador['correo']); ?></p>
                </div>

                <form id="profile-form">
                    
                    <div class="input-group-profile">
                        <label for="nombre_completo">Nombre Completo</label>
                        <input 
                            type="text" 
                            id="nombre_completo" 
                            name="nombre_completo" 
                            value="<?php echo htmlspecialchars($trabajador['nombre'] . ' ' . $trabajador['apellido']); ?>" 
                            readonly>
                    </div>

                    <div class="input-group-profile">
                        <label for="correo">Correo Electrónico</label>
                        <input type="email" id="correo" name="correo" value="<?php echo htmlspecialchars($trabajador['correo']); ?>" readonly>
                    </div>

                    <div class="input-group-profile">
                        <label for="telefono">Teléfono</label>
                        <input type="text" id="telefono" name="telefono" value="<?php echo htmlspecialchars($trabajador['telefono']); ?>" readonly>
                    </div>
                    
                    <div class="input-group-profile">
                        <label>Especialidad</label>
                        <input type="text" value="<?php echo htmlspecialchars($trabajador['rol_display']); ?>" readonly>
                    </div>

                    <div class="button-group">
                        <button type="button" id="btn-edit" class="btn-primary btn-edit">Editar información</button>
                        <button type="submit" id="btn-save" class="btn-success" style="display:none;">Guardar Cambios</button>
                        <button type="button" id="btn-cancel" class="btn-secondary" style="display:none;">Cancelar</button>
                    </div>
                    
                    <a href="logout_caso_practico3.php" class="btn-logout-link">Cerrar Sesión</a>
                </form>
                
            </div>
            
        </div>
        
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('profile-form');
            const btnEdit = document.getElementById('btn-edit');
            const btnSave = document.getElementById('btn-save');
            const btnCancel = document.getElementById('btn-cancel');
            
            // Campos que el trabajador puede editar: Nombre Completo, Teléfono
            const inputsEditable = form.querySelectorAll('#nombre_completo, #telefono'); 
            const initialValues = {}; // Para guardar valores iniciales

            // Función para alternar el modo de edición
            const toggleEditMode = (editing) => {
                inputsEditable.forEach(input => {
                    input.readOnly = !editing;
                    input.classList.toggle('editable', editing); 
                });

                // Alternar la visibilidad de los botones
                btnEdit.style.display = editing ? 'none' : 'block';
                btnSave.style.display = editing ? 'block' : 'none';
                btnCancel.style.display = editing ? 'block' : 'none';
            };

            // Guarda los valores iniciales al cargar
            inputsEditable.forEach(input => {
                initialValues[input.id] = input.value;
            });

            // 1. Evento para activar la edición
            btnEdit.addEventListener('click', (e) => {
                e.preventDefault();
                toggleEditMode(true);
            });
            
            // 2. Evento para cancelar la edición
            btnCancel.addEventListener('click', (e) => {
                e.preventDefault();
                // Restaurar los valores originales
                inputsEditable.forEach(input => {
                    input.value = initialValues[input.id];
                });
                toggleEditMode(false);
            });

            // 3. Evento de Envío del Formulario (Guardar)
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                
                // *** SIMULACIÓN DE GUARDADO ***
                console.log("Guardando cambios para:", initialValues);
                alert("Simulación: Perfil actualizado con éxito.");
                
                // Actualizar valores iniciales (simulando un éxito de DB)
                inputsEditable.forEach(input => {
                    initialValues[input.id] = input.value;
                });

                toggleEditMode(false);
            });
            
            // Iniciar en modo no editable
            toggleEditMode(false);
        });
    </script>
</body>
</html>