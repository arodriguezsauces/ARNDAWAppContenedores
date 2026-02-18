<?php

$host = "db";
$dbname = "miapp";
$user = "usuario";
$pass = "password";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    echo "Conexión exitosa a MariaDB ";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
