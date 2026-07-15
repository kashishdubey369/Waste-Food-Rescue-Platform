<?php
session_start();
include "db.php";
include "partials/session_check.php";
requireLogin($conn);

if ($_SESSION['role'] !== 'donor') {
    header("Location: listingfood.php?notice=ngo_cannot_donate");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Add Item</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/theme.css">
</head>
<body>
    <?php include "partials/navbar.php"; ?>
    <div class="container mt-4">
  <h2>Add New Item</h2>
  <form action="donatefood.php" method="POST" enctype="multipart/form-data">
    
    <div class="mb-3">
      <label class="form-label">Item Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Category</label>
      <select name="category" class="form-select" required>
        <option value="Bakery">Bakery</option>
        <option value="Produce">Produce</option>
        <option value="Cooked Meals">Cooked Meals</option>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Location</label>
      <input type="text" name="location" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Quantity (lbs)</label>
      <input type="number" name="quantity" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Expiry Date/Time</label>
      <input type="datetime-local" name="expiry" id="expiry" class="form-control" required>
      <div class="form-text">Must be in the future — expired items won't be shown to anyone.</div>
    </div>

    <div class="mb-3">
      <label class="form-label">Upload Image</label>
      <input type="file" name="image" class="form-control" accept="image/*" required>
    </div>

    <button type="submit" class="btn btn-primary" id="saveBtn">Save Item</button>
  </form>
</div>
  <!-- Footer -->
    <footer class="bg-dark text-white text-center mt-3 p-3">
        © 2026 Food Waste Rescue. All Rights Reserved.
    </footer>

  <script>
    // Prevent picking an expiry time in the past
    const expiryInput = document.getElementById('expiry');
    const now = new Date();
    now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
    expiryInput.min = now.toISOString().slice(0, 16);

    // Avoid double-submits on slower connections
    document.querySelector('form').addEventListener('submit', function () {
      document.getElementById('saveBtn').disabled = true;
      document.getElementById('saveBtn').innerText = 'Saving...';
    });
  </script>
</body>
</html>
