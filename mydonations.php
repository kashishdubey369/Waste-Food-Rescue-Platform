<?php
session_start();
include "db.php";
include "partials/session_check.php";
requireLogin($conn);

if ($_SESSION['role'] !== 'donor') {
    header("Location: myrequests.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM donate WHERE user_id = ? ORDER BY expiry ASC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Donations | Food Waste Rescue</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/theme.css">
<style>
  body{background:#f8f8f5;font-family:'Segoe UI',sans-serif;}
  .status-available{background:#198754;}
  .status-requested{background:#fd7e14;}
  .status-completed{background:#6c757d;}
  .request-row{border-bottom:1px solid #eee;padding:8px 0;}
  .live-dot{display:inline-block;width:8px;height:8px;border-radius:50%;background:#28a745;margin-right:6px;animation:pulse 1.5s infinite;}
  @keyframes pulse{0%{opacity:1;}50%{opacity:.3;}100%{opacity:1;}}
</style>
</head>
<body>

<?php include "partials/navbar.php"; ?>

<div class="container py-5">
  <h2 class="mb-4">📦 My Donations</h2>

  <?php if ($result->num_rows === 0): ?>
    <p class="text-muted">You haven't listed any items yet. <a href="donate.php">Add one now</a>.</p>
  <?php else: ?>
    <div class="row" id="donationsGrid">
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="col-lg-6 mb-4">
          <div class="card shadow-sm">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-start">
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
                </div>
                <div>
                  <a href="editfood.php?id=<?php echo (int)$row['id']; ?>"
                     class="btn btn-sm btn-outline-secondary me-1">
                    Edit
                  </a>
                  <a href="deletefood.php?id=<?php echo (int)$row['id']; ?>"
                     class="btn btn-sm btn-outline-danger"
                     onclick="return confirm('Delete this donation?');">
                    Delete
                  </a>
                </div>
              </div>

              <hr>

              <div class="d-flex justify-content-between align-items-center">
                <strong><span class="live-dot"></span>Pickup Requests</strong>
              </div>
              <div class="requests-container" data-donation-id="<?php echo (int)$row['id']; ?>">
                <p class="text-muted small mt-2">Loading requests...</p>
              </div>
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

<script>
async function loadRequests(container) {
  const donationId = container.dataset.donationId;
  try {
    const res = await fetch(`getrequests.php?donation_id=${donationId}`);
    const data = await res.json();

    if (!data.success) {
      container.innerHTML = `<p class="text-muted small mt-2">${data.message}</p>`;
      return;
    }

    if (data.requests.length === 0) {
      container.innerHTML = `<p class="text-muted small mt-2">No requests yet.</p>`;
      return;
    }

    container.innerHTML = data.requests.map(r => `
      <div class="request-row d-flex justify-content-between align-items-center">
        <div>
          <div><strong>${r.name}</strong> <span class="text-muted small">${r.email}</span></div>
          <span class="badge bg-secondary">${r.status}</span>
        </div>
        ${r.status === 'pending' ? `
          <div>
            <button class="btn btn-sm btn-success" onclick="respond(${r.id}, 'accept', this)">Accept</button>
            <button class="btn btn-sm btn-outline-danger" onclick="respond(${r.id}, 'reject', this)">Reject</button>
          </div>` : ``}
      </div>
    `).join('');
  } catch (e) {
    container.innerHTML = `<p class="text-danger small mt-2">Couldn't load requests.</p>`;
  }
}

async function respond(requestId, action, btn) {
  btn.closest('.d-flex').querySelectorAll('button').forEach(b => b.disabled = true);
  const formData = new FormData();
  formData.append('request_id', requestId);
  formData.append('action', action);

  const res = await fetch('updaterequest.php', { method: 'POST', body: formData });
  const data = await res.json();
  if (data.success) {
    document.querySelectorAll('.requests-container').forEach(loadRequests);
  } else {
    alert(data.message);
  }
}

function refreshAll() {
  document.querySelectorAll('.requests-container').forEach(loadRequests);
}

refreshAll();
setInterval(refreshAll, 8000); // live-ish polling every 8s
</script>

</body>
</html>
<?php $conn->close(); ?>
