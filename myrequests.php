<?php
session_start();
include "db.php";
include "partials/session_check.php";
requireLogin($conn);

if ($_SESSION['role'] !== 'ngo') {
    header("Location: mydonations.php");
    exit();
}

$user_email = $_SESSION['user_email'];

$sql = "SELECT pr.id, pr.status, pr.created_at, d.name, d.location, d.quantity, d.expiry, d.image
        FROM pickup_requests pr
        JOIN donate d ON pr.donation_id = d.id
        WHERE pr.requester_email = ?
        ORDER BY pr.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Requests | Food Waste Rescue</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/theme.css">
<style>
  body{background:#f8f8f5;font-family:'Segoe UI',sans-serif;}
  .status-pending{background:#fd7e14;}
  .status-accepted{background:#198754;}
  .status-rejected{background:#dc3545;}
</style>
</head>
<body>

<?php include "partials/navbar.php"; ?>

<div class="container py-5">
  <h2 class="mb-4">📋 My Pickup Requests</h2>

  <?php if ($result->num_rows === 0): ?>
    <p class="text-muted">You haven't requested any items yet. <a href="listingfood.php">Browse available food</a>.</p>
  <?php else: ?>
    <div class="row">
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="col-lg-6 mb-4">
          <div class="card shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-start">
              <div>
                <span class="badge status-<?php echo htmlspecialchars($row['status']); ?>">
                  <?php echo htmlspecialchars(ucfirst($row['status'])); ?>
                </span>
                <h5 class="mt-2"><?php echo htmlspecialchars($row['name']); ?></h5>
                <p class="text-muted mb-1">
                  <?php echo htmlspecialchars($row['location']); ?> ·
                  <?php echo htmlspecialchars($row['quantity']); ?> lbs ·
                  Expires <?php echo htmlspecialchars($row['expiry']); ?>
                </p>
                <p class="text-muted small mb-0">Requested <?php echo htmlspecialchars($row['created_at']); ?></p>
              </div>
              <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" style="width:70px;height:70px;object-fit:cover;border-radius:10px;">
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php endif; ?>
</div>

<footer class="bg-dark text-white text-center p-3">
  © 2026 Food Waste Rescue. All Rights Reserved.
</footer>

</body>
</html>
<?php $stmt->close(); $conn->close(); ?>
