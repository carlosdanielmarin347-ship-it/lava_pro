<?php
// Datos de conexión
$host = "localhost";     // normalmente localhost si usas XAMPP o MySQL local
$usuario = "root";       // tu usuario de MySQL
$clave = "";             // tu contraseña de MySQL, normalmente vacía en XAMPP
$base_de_datos = "lavanderia";  // el nombre de tu base de datos

// Crear la conexión
$conexion = new mysqli($host, $usuario, $clave, $base_de_datos);

// Verificar si la conexión falla
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}
?>
