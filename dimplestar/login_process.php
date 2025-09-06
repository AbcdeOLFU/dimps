<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Fetch user with role included
    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $row = $result->fetch_assoc()) {
        // Verify password hash
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role']; // ✅ store role

            // Redirect admins to admin panel
            if ($row['role'] === 'admin') {
                header("Location: admin.php");
            } else {
                header("Location: index.php?login=success");
            }
            exit;
        } else {
            $_SESSION['error'] = "Invalid username or password!";
            header("Location: login.php");
            exit;
        }
    } else {
        $_SESSION['error'] = "Invalid username or password!";
        header("Location: login.php");
        exit;
    }
}
?>
