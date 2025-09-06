<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();}

include 'php_includes/connection.php';
include 'php_includes/book.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Book Now - Dimplestar Transport</title>
  <link rel="stylesheet" href="style/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <script type="text/javascript" src="js/datepickr.js"></script>
</head>
<body>

  <!-- Navbar -->
  <?php include 'navbar.php'; ?>

  <!-- Page Hero -->
  <section class="page-hero">
    <div class="container">
      <h1>Book Your Trip</h1>
      <p>Plan your journey with Dimplestar Transport</p>
    </div>
  </section>

  <!-- Booking Form -->
  <section class="page-content">
    <div class="container">
      <form class="booking-form" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">

        <div class="form-group">
          <label>Trip Type</label>
          <div class="radio-group">
            <label><input type="radio" name="way" value="1" onclick="document.getElementById('datepick2').disabled=true" checked> One Way</label>
            <label><input type="radio" name="way" value="2" onclick="document.getElementById('datepick2').disabled=false"> Two Way</label>
          </div>
        </div>

        <div class="form-group">
          <label for="origin">Origin</label>
          <select id="origin" name="Origin" required>
            <option value="">Select Origin</option>
            <option value="San Lazaro">San Lazaro</option>
            <option value="Espana">Espana</option>
            <option value="Alabang">Alabang</option>
            <option value="Cabuyao">Cabuyao</option>
            <option value="Naujan">Naujan</option>
            <option value="Victoria">Victoria</option>
            <option value="Pinamalayan">Pinamalayan</option>
            <option value="Gloria">Gloria</option>
            <option value="Bongabong">Bongabong</option>
            <option value="Roxas">Roxas</option>
            <option value="Mansalay">Mansalay</option>
            <option value="Bulalacao">Bulalacao</option>
            <option value="Magsaysay">Magsaysay</option>
            <option value="San Jose">San Jose</option>
            <option value="Pola">Pola</option>
            <option value="Soccoro">Soccoro</option>
          </select>
        </div>

        <div class="form-group">
          <label for="destination">Destination</label>
          <select id="destination" name="Destination" required>
            <option value="">Select Destination</option>
            <option value="San Lazaro">San Lazaro</option>
            <option value="Espana">Espana</option>
            <option value="Alabang">Alabang</option>
            <option value="Cabuyao">Cabuyao</option>
            <option value="Naujan">Naujan</option>
            <option value="Victoria">Victoria</option>
            <option value="Pinamalayan">Pinamalayan</option>
            <option value="Gloria">Gloria</option>
            <option value="Bongabong">Bongabong</option>
            <option value="Roxas">Roxas</option>
            <option value="Mansalay">Mansalay</option>
            <option value="Bulalacao">Bulalacao</option>
            <option value="Magsaysay">Magsaysay</option>
            <option value="San Jose">San Jose</option>
            <option value="Pola">Pola</option>
            <option value="Soccoro">Soccoro</option>
          </select>
        </div>

        <div class="form-group">
          <label for="no_of_pass">Number of Passengers</label>
          <input type="number" id="no_of_pass" name="no_of_pass" min="1" required>
        </div>

        <div class="form-group">
          <label for="datepick1">Departure Date</label>
          <input id="datepick1" name="Departure" required>
        </div>

        <div class="form-group">
          <label for="datepick2">Return Date</label>
          <input id="datepick2" name="Return" disabled>
        </div>

        <div class="form-group">
          <label for="bustype">Bus Type</label>
          <select id="bustype" name="bustype" required>
            <option value="">Select Bus Type</option>
            <option value="Air Conditioned">Air Conditioned</option>
            <option value="Ordinary">Ordinary</option>
          </select>
        </div>

        <button type="submit" name="submit" class="btn-primary">Book Now</button>

      </form>
    </div>
  </section>

  <!-- Footer -->
  <?php include 'footer.php'; ?>

  <script>
    new datepickr('datepick1', { 'dateFormat': '20y-m-d' });
    new datepickr('datepick2', { 'dateFormat': '20y-m-d' });
  </script>

</body>
</html>
