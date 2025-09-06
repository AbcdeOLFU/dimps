<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = mysqli_connect("localhost", "root", null, "dimplestar");

// Optional: check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
