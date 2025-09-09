<?php
$host = "localhost";
$user = "root";   // ajusta si aplica
$pass = "";       // ajusta si aplica
$db   = "perritos_rescate";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
$conn->set_charset('utf8mb4');
?>
