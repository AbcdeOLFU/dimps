<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register - Dimplestar Transport</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #6610f2, #0d6efd);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    .navbar {
      background: #212529 !important;
      box-shadow: 0 4px 10px rgba(0,0,0,0.25);
      z-index: 1000;
    }
    .register-card {
      background: #fff;
      border-radius: 1rem;
      padding: 2rem;
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
      transition: transform 0.2s ease-in-out;
    }
    .register-card:hover {
      transform: translateY(-5px);
    }
    .btn-dark {
      background: #6610f2;
      border: none;
    }
    .btn-dark:hover {
      background: #520dc2;
    }
    .btn-warning {
      font-weight: 500;
    }
    footer {
      background: #212529;
      color: #f8f9fa;
      text-align: center;
      padding: 1rem 0;
      margin-top: auto; /* ensures footer sticks to bottom */
      box-shadow: 0 -4px 10px rgba(0,0,0,0.2);
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="index.php">🚍 Dimplestar Transport</a>
    </div>
  </nav>

  <!-- Register Form -->
  <div class="container d-flex justify-content-center align-items-center flex-grow-1">
    <div class="register-card" style="max-width: 400px; width: 100%;">
      <h3 class="text-center mb-4 fw-bold text-primary">Create Account</h3>
      <form action="register_process.php" method="POST">
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" class="form-control" name="username" placeholder="Choose a username" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" class="form-control" name="password" placeholder="Create a password" required>
        </div>
        <button type="submit" class="btn btn-dark w-100">Register</button>
      </form>
      <div class="text-center mt-4">
        <p class="mb-2">Already have an account?</p>
        <a href="login.php" class="btn btn-warning w-100">Login</a>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <p class="mb-0">&copy; 2025 Dimplestar Transport | All Rights Reserved</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
