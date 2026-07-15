<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = intval($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM donate WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Item not found, or you don't have permission to edit it.");
}

$item = $result->fetch_assoc();
$stmt->close();
$conn->close();

// datetime-local inputs need "Y-m-d\TH:i"
$expiryForInput = str_replace(' ', 'T', substr($item['expiry'], 0, 16));
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Item</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/theme.css">
</head>
<body>

  <?php include "partials/navbar.php"; ?>

  <div class="container mt-4">
    <h2>Edit Item</h2>

    <form action="updatefood.php" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?php echo (int)$item['id']; ?>">

      <div class="mb-3">
        <label class="form-label">Item Name</label>
        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($item['name']); ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Category</label>
        <select name="category" class="form-select" required>
          <?php foreach (['Bakery', 'Produce', 'Cooked Meals'] as $cat): ?>
            <option value="<?php echo $cat; ?>" <?php echo $item['category'] === $cat ? 'selected' : ''; ?>><?php echo $cat; ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Location</label>
        <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($item['location']); ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($item['email']); ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Quantity (lbs)</label>
        <input type="number" name="quantity" class="form-control" value="<?php echo htmlspecialchars($item['quantity']); ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Expiry Date/Time</label>
        <input type="datetime-local" name="expiry" id="expiry" class="form-control" value="<?php echo htmlspecialchars($expiryForInput); ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Replace Image (optional)</label>
        <input type="file" name="image" class="form-control" accept="image/*">
        <div class="form-text">Current image: <?php echo htmlspecialchars($item['image']); ?>. Leave blank to keep it.</div>
      </div>

      <button type="submit" class="btn btn-primary">Save Changes</button>
      <a href="mydonations.php" class="btn btn-outline-secondary">Cancel</a>
    </form>
  </div>

  <footer class="bg-dark text-white text-center mt-4 p-3">
    © 2026 Food Waste Rescue. All Rights Reserved.
  </footer>

  <script>
    const expiryInput = document.getElementById('expiry');
    const now = new Date();
    now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
    expiryInput.min = now.toISOString().slice(0, 16);
  </script>

</body>
</html>
