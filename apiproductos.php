<?php
// Configura la respuesta como JSON
header('Content-Type: application/json');

// Esto apunta al archivo de conexión en el mismo directorio
require_once 'configdb_conexion.php';

// Consulta para obtener todos los productos
$sql = "SELECT id_producto, nombre, descripcion, precio, categoria, url_imagen FROM productos";

$result = $conn->query($sql);
$productos = [];

if ($result) {
    if ($result->num_rows > 0) {
        // Recorre los resultados y los añade al array
        while($row = $result->fetch_assoc()) {
            $productos[] = $row;
        }
        // Devuelve el array completo como JSON con estado 200 OK
        http_response_code(200);
        echo json_encode($productos);
    } else {
        // No hay productos, devuelve un array vacío
        http_response_code(200);
        echo json_encode([]);
    }
} else {
    // Error en la consulta SQL
    http_response_code(500);
    echo json_encode(["error" => "Error al ejecutar la consulta de productos: " . $conn->error]);
}

// Cierra la conexión a la base de datos
$conn->close();
?>