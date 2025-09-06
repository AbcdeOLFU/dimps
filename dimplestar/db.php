<?php
$host = "localhost";  // or 127.0.0.1
$user = "root";       // your MySQL username
$pass = "";           // your MySQL password
$dbname = "dimplestar";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
