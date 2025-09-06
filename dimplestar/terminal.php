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
  <title>Our Terminals - Dimple Star Transport</title>
  <link rel="stylesheet" type="text/css" href="style/style.css">
  <link rel="icon" href="images/icon.ico" type="image/x-icon">
</head>
<body>

  <!-- Header / Navbar -->
  <?php include 'navbar.php'; ?>

  <!-- Content -->
  <div id="content" style="padding:40px; max-width:900px; margin:auto;">
    <h2 class="title">Our Terminals</h2>
    <p style="text-align:center; color:#555;">Find our terminals across major locations</p>
    <hr style="margin:20px 0;">

    <table style="width:100%; border-collapse:collapse; text-align:center;" border="1" cellpadding="10">
      <tr style="background:#333; color:#fff;">
        <th>Terminal</th>
        <th>Address</th>
        <th>Contact</th>
      </tr>
      <tr>
        <td>Ali Mall Cubao Terminal</td>
        <td>Ali Mall, Cubao, Quezon City</td>
        <td>(+63) 912-345-6789</td>
      </tr>
      <tr>
        <td>Alabang Terminal</td>
        <td>South Station, Alabang, Muntinlupa</td>
        <td>(+63) 923-456-7890</td>
      </tr>
      <tr>
        <td>Cabuyao Terminal</td>
        <td>Cabuyao, Laguna</td>
        <td>(+63) 934-567-8901</td>
      </tr>
      <tr>
        <td>España Terminal</td>
        <td>España Blvd, Manila</td>
        <td>(+63) 945-678-9012</td>
      </tr>
      <tr>
        <td>San Lazaro Terminal</td>
        <td>San Lazaro, Manila</td>
        <td>(+63) 956-789-0123</td>
      </tr>
      <tr>
        <td>Pasay Terminal</td>
        <td>EDSA Pasay City</td>
        <td>(+63) 967-890-1234</td>
      </tr>
    </table>
  </div>

  <!-- Footer -->
  <?php include 'footer.php'; ?>

</body>
</html>
