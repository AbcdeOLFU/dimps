<?php
session_start();
require 'db.php';
require 'audit.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $about = trim($_POST['about']);
    file_put_contents("about_content.txt", $about);

    // Log the change
    log_action($conn, $_SESSION['user_id'], "Edited About Page", substr($about, 0, 100) . "...");

    header("Location: admin.php?saved=1");
    exit;
}
