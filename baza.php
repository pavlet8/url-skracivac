<?php

$host = "localhost";
$user = "root";
$pass = "";
$name = "urlbaza";

$dsn = "mysql:host=$host;dbname=$name;";

$opcije = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, 
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
];

$conn;

try {
    $conn = new PDO($dsn, $user, $pass, $opcije);
} catch (PDOException $e) {
    die("Greska pri povezivanju sa bazom: " . $e->getMessage());
}

