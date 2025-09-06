<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Routes & Schedules - Dimple Star Transport</title>
  <link rel="stylesheet" type="text/css" href="style/style.css">
  <link rel="icon" href="images/icon.ico" type="image/x-icon">
</head>
<body>

  <!-- Header / Navbar -->
  <?php include 'navbar.php'; ?>

  <!-- Content -->
  <div id="content" style="padding:40px; max-width:900px; margin:auto;">
    <h2 class="title">Routes & Schedules</h2>
    <p style="text-align:center; color:#555;">(All trips are vice versa)</p>
    <hr style="margin:20px 0;">

    <table style="width:100%; border-collapse:collapse; text-align:center;" border="1" cellpadding="10">
      <tr style="background:#333; color:#fff;">
        <th>Origin</th>
        <th>Regular Schedule</th>
        <th>Destination</th>
      </tr>
      <tr>
        <td>Ali Mall Cubao Terminal</td>
        <td>9:00 am / 10:00 am / 1:00 pm / 4:00 pm</td>
        <td>San Jose</td>
      </tr>
      <tr>
        <td>Alabang Terminal</td>
        <td>6:00 am / 7:00 am / 2:00 pm / 6:00 pm / 10:00 pm</td>
        <td>San Jose</td>
      </tr>
      <tr>
        <td>Cabuyao Terminal</td>
        <td>8:00 am / 9:00 am / 4:00 pm / 8:00 pm</td>
        <td>San Jose</td>
      </tr>
      <tr>
        <td>España Terminal</td>
        <td>4:30 am / 5:30 am / 12:00 pm / 4:00 pm / 8:00 pm</td>
        <td>San Jose</td>
      </tr>
      <tr>
        <td>San Lazaro Terminal</td>
        <td>3:00 am / 4:30 am / 11:00 am / 3:00 pm / 7:00 pm</td>
        <td>San Jose</td>
      </tr>
      <tr>
        <td>Pasay Terminal</td>
        <td>5:00 am / 6:00 am / 1:00 pm / 3:00 pm</td>
        <td>San Jose</td>
      </tr>
    </table>
  </div>

  <!-- Footer -->
  <?php include 'footer.php'; ?>

</body>
</html>
