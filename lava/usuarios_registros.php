<?php
require 'php/Conexion2.php'; // tu conexión a la base de datos

// Consulta para traer todos los usuarios
$sql = "SELECT id_usuario, nombre, correo, telefono, cargo FROM usuarios";
$result = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios Registrados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/tabla.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>
<div class="container mt-4">
    <h1 class="mb-3">Usuarios Registrados</h1>
    <div class="table-responsive">
        <table class="table table-pro">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Cargo</th>
                    <th>Opciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()){ ?>
                    <tr>
                        <td><?= $row['id_usuario'] ?></td>
                        <td><?= $row['nombre'] ?></td>
                        <td><?= $row['correo'] ?></td>
                        <td><?= $row['telefono'] ?></td>
                        <td><?= $row['cargo'] ?></td>
                        <td>
                            <div class="boton-group">
                                <button class="boton edit"><i class="fa-solid fa-pen"></i> Editar</button>
                                <button class="boton delete"><i class="fa-solid fa-trash"></i> Eliminar</button>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
