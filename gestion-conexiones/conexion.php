<?php
$conn = new mysqli("localhost", "root", "", "gestion_conexiones");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>