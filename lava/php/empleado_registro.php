<?php
require 'Conexion2.php'; // Conexión a la base de datos

// Recoger datos del formulario
$nombre = $_POST['nom'];
$correo = $_POST['correo'];
$telefono = $_POST['numero'];
$contrasena = $_POST['pass']; // Guardamos tal cual el usuario lo escribió
$cargo = $_POST['car'];

// Verificar si el correo ya existe
$check = $conexion->prepare("SELECT * FROM usuarios WHERE correo = ?");
$check->bind_param("s", $correo);
$check->execute();
$result = $check->get_result();

if($result->num_rows > 0){
    // Usuario ya registrado, redirigimos con GET
    header("Location: ../dashboard_lanaderia.php?msj=existe");
    exit;
}

//Insertamos en la base de datos
$sql = "INSERT INTO usuarios (nombre, correo, telefono, pass, cargo) VALUES (?, ?, ?, ?, ?)";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("sssss", $nombre, $correo, $telefono, $contrasena, $cargo);

if($stmt->execute()){
    header("Location: ../dashboard_lanaderia.php?msj=ok"); // Registro correcto
} else {
    header("Location: ../dashboard_lanaderia.php?msj=error"); // Error al registrar
}

// Cerrar conexión
$stmt->close();
$conexion->close();
?>
