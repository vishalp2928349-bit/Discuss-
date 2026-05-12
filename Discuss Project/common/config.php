<?php

$host = "localhost";
$database = "discuss";
$user = "root";
$password = null;

// $conn = new PDO("");

$conn = new mysqli($host, $user, $password, $database);

// if ($conn->connect_error) {
//     echo "Not Connected";
// } else {
//     echo "Connected Successduly";
// }

?>