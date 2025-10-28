<?php
    require 'conexion.php';
    #Almacenamos en una variable
    #Post es del FORM - 'name'
    $nom_com = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $telefono = trim($_POST['cel']);
    $pass = trim($_POST['contra']);

 
    $sql_save="INSERT INTO usuarios(nombre,correo,telefono,pass)
               values('$nom_com','$correo','$telefono','$pass')";
    $resultado = $conexion->query($sql_save);  
    if($resultado){
        header('Location: ../index.php?msj=ok');
    }else{
        header('Location: ../index.php?msj=error');
    }
?>