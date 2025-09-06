<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About Us - Dimplestar Transport</title>
  <link rel="stylesheet" href="style/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

  <?php include 'navbar.php'; ?>

  <!-- Page Hero -->
  <section class="page-hero">
    <div class="container">
      <h1>About Us</h1>
      <p>Learn more about Dimplestar Transport</p>
    </div>
  </section>

  <!-- Content -->
  <section class="page-content">
    <div class="container">
      <div class="info-card">
        <p>
          <?php
            if (file_exists("about_content.txt")) {
                echo nl2br(htmlspecialchars(file_get_contents("about_content.txt")));
            } else {
                echo "Welcome to Dimplestar Transport! We are dedicated to providing safe, reliable, and comfortable transport services.";
            }
          ?>
        </p>
      </div>

      <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <div class="edit-btn">
          <a href="admin.php" class="btn-secondary">✏️ Edit About Page</a>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <?php include 'footer.php'; ?>

</body>
</html>
