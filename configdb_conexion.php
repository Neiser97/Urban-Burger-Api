<?php
// Parámetros de conexión a la base de datos
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); // Usuario por defecto de XAMPP/WAMP
define('DB_PASSWORD', '');     // Contraseña por defecto de XAMPP/WAMP
define('DB_NAME', 'urban_burger_db'); // Nombre de la DB que creaste

// Intentar la conexión a MySQL
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Verificar la conexión
if ($conn->connect_error) {
    // Si la conexión falla, se detiene el script y devuelve un error
    http_response_code(500);
    die(json_encode(["error" => "Error de conexión a la base de datos: " . $conn->connect_error]));
}

// Establecer el juego de caracteres a UTF8 para evitar problemas de tildes/ñ
$conn->set_charset("utf8");

// La variable $conn contiene el objeto de conexión
?>