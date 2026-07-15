<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Food Listings | Food Waste Rescue</title>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/theme.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>

    body{
      background:#f8f8f5;
      font-family:'Segoe UI',sans-serif;
    }

    .page-title{
      font-size:2.2rem;
      font-weight:700;
      color:#2f6b4f;
      margin-bottom:10px;
    }

    .filter-bar{
      background:#fff;
      border-radius:15px;
      padding:20px;
      box-shadow:0 4px 15px rgba(0,0,0,0.06);
      margin-bottom:30px;
    }

    .food-card{
      border:none;
      border-radius:20px;
      overflow:hidden;
      transition:0.3s;
      box-shadow:0 4px 15px rgba(0,0,0,0.08);
      background:#fff;
      height:100%;
    }

    .food-card:hover{
      transform:translateY(-8px);
      box-shadow:0 10px 25px rgba(0,0,0,0.15);
    }

    .food-img{
      height:250px;
      object-fit:cover;
      width:100%;
    }

    .card-title{
      font-size:1.4rem;
      font-weight:700;
      color:#1c2b22;
    }

    .food-info{
      color:#555;
      line-height:1.8;
      font-size:15px;
    }

    .pickup-btn{
      background:#2f6b4f;
      border:none;
      border-radius:30px;
      width:100%;
      padding:12px;
      font-weight:600;
      color:#fff;
    }

    .pickup-btn:hover{
      background:#24563f;
      color:#fff;
    }

    .pickup-btn:disabled{
      background:#adb5bd;
    }

    .listing-count{
      color:#666;
      margin-bottom:25px;
      font-size:18px;
    }

    .live-dot{
      display:inline-block;
      width:8px;height:8px;
      border-radius:50%;
      background:#28a745;
      margin-right:6px;
      animation:pulse 1.5s infinite;
    }

    @keyframes pulse{0%{opacity:1;}50%{opacity:.3;}100%{opacity:1;}}

    .empty-state{
      background:#fff;
      border-radius:15px;
      padding:60px 20px;
      text-align:center;
      color:#777;
    }

    .toast-wrap{
      position:fixed;
      top:90px;
      right:20px;
      z-index:2000;
    }

  </style>
</head>
<body>

  <?php include "partials/navbar.php"; ?>

  <div class="container py-5">

    <?php if (($_GET['notice'] ?? '') === 'ngo_cannot_donate'): ?>
      <div class="alert alert-warning alert-dismissible fade show" role="alert">
        NGO accounts can't create donations — that's for donor accounts. You're all set to browse and request pickups below.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <h2 class="page-title">🍲 Available Food Listings</h2>
    <p class="listing-count">
      <span class="live-dot"></span>
      <span id="countText">Loading live listings...</span>
    </p>

    <div class="filter-bar row g-3 align-items-end">

      <div class="col-md-4">
        <label class="form-label mb-1">Category</label>
        <select id="categoryFilter" class="form-select">
          <option value="">All Categories</option>
          <option value="Bakery">Bakery</option>
          <option value="Produce">Produce</option>
          <option value="Cooked Meals">Cooked Meals</option>
        </select>
      </div>

      <div class="col-md-5">
        <label class="form-label mb-1">Location</label>
        <input type="text" id="locationFilter" class="form-control" placeholder="Search by location...">
      </div>

      <div class="col-md-3">
        <button class="btn btn-outline-success w-100" id="refreshBtn">
          <i class="bi bi-arrow-clockwise"></i> Refresh
        </button>
      </div>

    </div>

    <div class="row" id="listingsGrid">
      <!-- populated by JS -->
    </div>

    <div class="empty-state d-none" id="emptyState">
      <h4>No items match right now</h4>
      <p>Try clearing your filters, or check back soon — new listings appear here automatically.</p>
    </div>

  </div>

  <div class="toast-wrap">
    <div id="liveToast" class="toast align-items-center text-white bg-success border-0" role="alert">
      <div class="d-flex">
        <div class="toast-body" id="toastBody">Done</div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
      </div>
    </div>
  </div>

  <footer class="bg-dark text-white text-center p-3 mt-5">
    © 2026 Food Waste Rescue. All Rights Reserved.
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    const isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
    const userRole = <?php echo isset($_SESSION['role']) ? "'" . $_SESSION['role'] . "'" : 'null'; ?>;
    let allItems = [];

    function showToast(message, isError = false) {
      const toastEl = document.getElementById('liveToast');
      document.getElementById('toastBody').innerText = message;
      toastEl.classList.toggle('bg-success', !isError);
      toastEl.classList.toggle('bg-danger', isError);
      new bootstrap.Toast(toastEl, { delay: 3500 }).show();
    }

    function render() {
      const category = document.getElementById('categoryFilter').value.toLowerCase();
      const location = document.getElementById('locationFilter').value.toLowerCase();

      const filtered = allItems.filter(item => {
        const matchesCategory = !category || item.category.toLowerCase() === category;
        const matchesLocation = !location || item.location.toLowerCase().includes(location);
        return matchesCategory && matchesLocation;
      });

      document.getElementById('countText').innerText =
        `Showing ${filtered.length} available donation${filtered.length === 1 ? '' : 's'}`;

      const grid = document.getElementById('listingsGrid');
      const empty = document.getElementById('emptyState');

      if (filtered.length === 0) {
        grid.innerHTML = '';
        empty.classList.remove('d-none');
        return;
      }
      empty.classList.add('d-none');

      grid.innerHTML = filtered.map(item => {
        let buttonHtml;
        if (!isLoggedIn) {
          buttonHtml = `<a href="login.php" class="btn pickup-btn">Login To Request</a>`;
        } else if (userRole === 'donor') {
          buttonHtml = `<button class="btn pickup-btn" disabled title="Donor accounts list food; NGO accounts request pickups.">Donor Account</button>`;
        } else if (item.requestedByMe) {
          buttonHtml = `<button class="btn pickup-btn" disabled>Request Sent ✓</button>`;
        } else {
          buttonHtml = `<button class="btn pickup-btn" onclick="requestPickup(${item.id}, this)">Request Pickup</button>`;
        }

        return `
        <div class="col-lg-4 col-md-6 mb-4">
          <div class="food-card">
            <img src="uploads/${item.image}" class="food-img" alt="Item Image">
            <div class="card-body">
              <span class="badge bg-info">${item.category}</span>
              <h5 class="card-title mt-2">${item.name}</h5>
              <p class="card-text food-info">
                <strong>Location:</strong> ${item.location}<br>
                <strong>Email:</strong> ${item.email}<br>
                <strong>Quantity:</strong> ${item.quantity} lbs<br>
                <strong>Expires:</strong> ${item.expiry}
              </p>
              ${buttonHtml}
            </div>
          </div>
        </div>`;
      }).join('');
    }

    async function loadListings(showSpinnerText = false) {
      if (showSpinnerText) {
        document.getElementById('countText').innerText = 'Refreshing...';
      }
      try {
        const res = await fetch('get_listings.php');
        const data = await res.json();
        if (data.success) {
          allItems = data.items;
          render();
        }
      } catch (e) {
        document.getElementById('countText').innerText = 'Could not load listings.';
      }
    }

    async function requestPickup(donationId, btn) {
      btn.disabled = true;
      btn.innerText = 'Sending...';

      const formData = new FormData();
      formData.append('donation_id', donationId);

      try {
        const res = await fetch('requestpickup.php', { method: 'POST', body: formData });
        const data = await res.json();
        showToast(data.message, !data.success);
        await loadListings();
      } catch (e) {
        showToast('Something went wrong. Please try again.', true);
        btn.disabled = false;
        btn.innerText = 'Request Pickup';
      }
    }

    document.getElementById('categoryFilter').addEventListener('change', render);
    document.getElementById('locationFilter').addEventListener('keyup', render);
    document.getElementById('refreshBtn').addEventListener('click', () => loadListings(true));

    loadListings();
    setInterval(() => loadListings(), 10000); // auto-refresh every 10s so new donations show up live
  </script>

</body>
</html>
