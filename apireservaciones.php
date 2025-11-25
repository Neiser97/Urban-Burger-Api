<?php
// Configura la respuesta como JSON
header('Content-Type: application/json');

// Esto apunta al archivo de conexión en el mismo directorio
require_once 'configdb_conexion.php';

// Solo procesar solicitudes POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Obtener los datos JSON enviados en el cuerpo de la solicitud
    $data = json_decode(file_get_contents("php://input"), true);
    
    // Validar y sanear los datos
    $nombre = $conn->real_escape_string($data['Nombre'] ?? '');
    $email = $conn->real_escape_string($data['Email'] ?? '');
    $telefono = $conn->real_escape_string($data['Teléfono'] ?? '');
    $fecha = $conn->real_escape_string($data['Fecha_Reserva'] ?? '');
    $hora = $conn->real_escape_string($data['Hora'] ?? '');
    $personas = (int)($data['Personas'] ?? 0);
    $notas = $conn->real_escape_string($data['Notas'] ?? '');
    
    // 1. Validación de campos requeridos
    if (empty($nombre) || empty($email) || empty($fecha) || empty($hora) || $personas <= 0) {
        http_response_code(400); // Bad Request
        echo json_encode(["error" => "Error: Faltan campos obligatorios para la reserva."]);
        $conn->close();
        exit();
    }
    
    // 2. Preparar y ejecutar la consulta de inserción
    $sql = "INSERT INTO reservaciones (nombre_cliente, email_cliente, telefono_cliente, fecha_reserva, hora_reserva, numero_personas, notas)
            VALUES ('$nombre', '$email', '$telefono', '$fecha', '$hora', $personas, '$notas')";
            
    if ($conn->query($sql) === TRUE) {
        // Inserción exitosa
        $id_generado = $conn->insert_id;
        http_response_code(201); // Created
        echo json_encode([
            "mensaje" => "Reserva registrada exitosamente.",
            "id_reserva" => $id_generado,
            "estado" => "Pendiente"
        ]);
    } else {
        // Error en la inserción
        http_response_code(500); // Internal Server Error
        echo json_encode(["error" => "Error al registrar la reserva: " . $conn->error]);
    }
    
} else {
    // Método no permitido
    http_response_code(405); // Method Not Allowed
    echo json_encode(["error" => "Método no permitido. Use POST."]);
}

$conn->close();
?>