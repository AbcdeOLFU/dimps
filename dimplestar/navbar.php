<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>

<header class="navbar">
  <div class="container nav-container">
    <a href="index.php" class="logo">Dimplestar Transport</a>
    
    <nav>
      <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="services.php">Services</a></li>
        <li><a href="contact.php">Contact</a></li>

        <?php if (isset($_SESSION['user_id'])): ?>
          <li><span class="welcome">Hi, <?= htmlspecialchars($_SESSION['username']); ?></span></li>
          <li><a href="logout.php" class="btn-danger">Logout</a></li>
        <?php else: ?>
          <li><a href="login.php" class="btn-primary">Login</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </div>
</header>
