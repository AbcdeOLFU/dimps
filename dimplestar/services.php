<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Services - Dimplestar Transport</title>
  <link rel="stylesheet" href="style/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

  <!-- Navbar -->
  <?php include 'navbar.php'; ?>

  <!-- Page Hero -->
  <section class="page-hero">
    <div class="container">
      <h1>Our Services</h1>
      <p>What we offer to make your journey better</p>
    </div>
  </section>

  <!-- Services Section -->
  <section class="page-content">
    <div class="container grid">
      <div class="card">
        <h3>City Transport</h3>
        <p>Quick and reliable city rides at affordable rates.</p>
      </div>
      <div class="card">
        <h3>Long Distance</h3>
        <p>Safe and comfortable intercity transport for long trips.</p>
      </div>
      <div class="card">
        <h3>Private Hire</h3>
        <p>Exclusive rides tailored to your schedule and needs.</p>
      </div>
      <div class="card">
        <h3>Bus Rentals</h3>
        <p>Modern buses available for schools, companies, and private events.</p>
      </div>
      <div class="card">
        <h3>Package Delivery</h3>
        <p>Fast and secure transport for packages and cargo.</p>
      </div>
      <div class="card">
        <h3>Wi-Fi Onboard</h3>
        <p>Stay connected during your journey with free Wi-Fi.</p>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <?php include 'footer.php'; ?>

</body>
</html>
