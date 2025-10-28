<?php
header('Content-Type: application/json');
require 'conexion.php'; // Tu conexión a la base de datos

$nombre = $_POST['nombre'] ?? '';
$precio  = $_POST['precio'] ?? '';
$tipo = $_POST['tipo'] ?? '';

if($tipo == 'producto'){
    $tabla = 'productos';
    // Obtener id del producto
    $sql = "SELECT id_producto FROM productos WHERE nombre = ?";
} else {
    $tabla = 'servicios';
    $sql = "SELECT id_servicio FROM servicios WHERE nombre = ?";
}

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $nombre);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0){
    $row = $result->fetch_assoc();
    $id = $tipo == 'producto' ? $row['id_producto'] : $row['id_servicio'];

    // Insertar pedido
    $sql_insert = "INSERT INTO pedidos(id_producto, tipo) VALUES (?, ?)";
    $stmt_insert = $conn->prepare($sql_insert);
    $stmt_insert->bind_param("is", $id, $tipo);
    if($stmt_insert->execute()){
        echo json_encode(['status'=>'ok','msg'=>'Pedido registrado correctamente']);
    } else {
        echo json_encode(['status'=>'error','msg'=>'Error al registrar el pedido']);
    }
} else {
    echo json_encode(['status'=>'error','msg'=>'No se encontró el producto o servicio']);
}
?>
