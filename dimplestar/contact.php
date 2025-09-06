<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Contact Us - Dimplestar Transport</title>
  <link rel="stylesheet" href="style/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

  <!-- Navbar -->
  <?php include 'navbar.php'; ?>

  <!-- Page Hero -->
  <section class="page-hero">
    <div class="container">
      <h1>Contact Us</h1>
      <p>We’d love to hear from you</p>
    </div>
  </section>

  <!-- Contact Form -->
  <section class="page-content">
    <div class="container">
      <form class="contact-form" action="contact_process.php" method="POST">
        <div class="form-group">
          <label for="name">Name</label>
          <input id="name" type="text" name="name" required>
        </div>
        <div class="form-group">
          <label for="email">Email</label>
          <input id="email" type="email" name="email" required>
        </div>
        <div class="form-group">
          <label for="message">Message</label>
          <textarea id="message" name="message" rows="5" required></textarea>
        </div>
        <button type="submit" class="btn-primary">Send Message</button>
      </form>
    </div>
  </section>

  <!-- Footer -->
  <?php include 'footer.php'; ?>

</body>
</html>
