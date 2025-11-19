<?php
$host = "localhost";   
$dbname = "webgenerator";            
$user = "adm_webgenerator";              
$pass = "webgenerator2024";  

try {
    $conexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
