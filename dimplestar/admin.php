<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <h2 class="mb-4">Admin Panel</h2>

  <form action="save_about.php" method="POST">
    <div class="mb-3">
      <label for="about" class="form-label">Edit About Page</label>
      <textarea class="form-control" name="about" id="about" rows="8"><?php
        if (file_exists("about_content.txt")) {
        echo htmlspecialchars(file_get_contents("about_content.txt"));
        } else {
        echo "Welcome to Dimplestar Transport! We are dedicated to providing safe, reliable, and comfortable transport services.";
        }
        ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Save Changes</button>
  </form>

  <a href="index.php" class="btn btn-secondary mt-3">Back to Home</a>
</div>

</body>
</html>
