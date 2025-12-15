<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("location: iniciar_sesion.php"); 
    exit;
}

require("lib_caso_practico3.php");

// 1. Configuración de la conexión a la base de datos
$server = "localhost";
$base   = "guarderia";
$usr    = "root";
$pass   = "12345";

// 2. Verificar que la solicitud sea POST y que los datos necesarios existan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && 
    isset($_POST['idusuario'], $_POST['nombre'], $_POST['telefono'])) {
    
    // 3. Obtener los datos del formulario (el campo 'nombre' del HTML)
    $id_usuario = (int)$_POST['idusuario'];
    $nuevo_nombre = $_POST['nombre']; 
    $nuevo_telefono = $_POST['telefono'];

    // 4. Escapar datos para seguridad (usamos una conexión temporal si la función actualizar no lo hace)
    $cnx = mysqli_connect($server, $usr, $pass, $base);
    if ($cnx) {
        $nombre_escapado = mysqli_real_escape_string($cnx, $nuevo_nombre);
        $telefono_escapado = mysqli_real_escape_string($cnx, $nuevo_telefono);
        mysqli_close($cnx);
    } else {
        header("location: perfil.php?status=error&msg=conn_error");
        exit;
    }

    // 5. Consulta SQL: Actualiza la columna 'usuario' (el nombre) y 'telefono'
    $query_update = "UPDATE usuarios 
                     SET usuario = '$nombre_escapado', 
                         telefono = '$telefono_escapado' 
                     WHERE idusuarios = $id_usuario";
                         
    // 6. Ejecutar la actualización usando tu función de librería (debe ser 'actualizar' o 'ejecutar')
    $resultado = actualizar($query_update, $server, $base, $usr, $pass); 
    
    // 7. Manejo de la respuesta
    if ($resultado === true) {
        // Redirigir con mensaje de éxito
        header("location: perfil.php?status=success");
        exit;
    } else {
        // Redirigir con mensaje de error
        header("location: perfil.php?status=error&msg=db_error");
        exit;
    }
} else {
    // Redirigir si no hay datos POST válidos
    header("location: perfil.php");
    exit;
}
?>