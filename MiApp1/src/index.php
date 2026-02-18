<?php

$host = "db";
$dbname = getenv("MYSQL_DATABASE");
$user = getenv("MYSQL_USER");
$pass = getenv("MYSQL_PASSWORD");

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    echo "Conexión exitosa a MariaDB ";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
