<?php
$host = "localhost";
$user = "root";       
$pass = "";           
$db   = "web";

$conn = new mysqli($host, $user, $pass, $db);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
} else {
    // para depurar
    //echo " Conexión exitosa a la BD";
}
?>