<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "mysqli";

$mysqli = new mysqli($servername, $username, $password, $database);

if ($mysqli->connect_error) {
    die("Kết nối thất bại: " . $mysqli->connect_error);
}

$mysqli->set_charset("utf8mb4");
?>