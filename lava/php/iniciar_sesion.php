<?php
require 'conexion.php';
session_start();

$userCorreo = trim($_POST['correo']);
$userPass   = trim($_POST['contra']);

$sql = "SELECT * FROM usuarios WHERE correo = '$userCorreo' LIMIT 1";
$result = $conexion->query($sql);

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    if ($row['pass'] == $userPass) {
        $_SESSION['user_sesion'] = $row;          // guarda todo el registro
        $_SESSION['nombre'] = $row['nombre'];     // para mostrar "Hola, usuario"
        // ya no necesitas $_SESSION['roles'], solo usa $row['cargo'] en index.php
        header("Location: ../index.php?msj=ok_login");
        exit();
    } else {
        header("Location: ../index.php?error=user");
        exit();
    }
} else {
    header("Location: ../index.php?error=user");
    exit();
}
?>
