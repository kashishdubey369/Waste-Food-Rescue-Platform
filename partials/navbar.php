<?php
// Caller must run session_start() before including this file.
$current = basename($_SERVER['PHP_SELF']);
function navActive($page, $current) {
    return $page === $current ? ' active' : '';
}
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">Food Rescue</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">

        <li class="nav-item">
          <a class="nav-link<?php echo navActive('index.php', $current); ?>" href="index.php">Home</a>
        </li>

        <?php if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') === 'donor'): ?>
        <li class="nav-item">
          <a class="nav-link<?php echo navActive('donate.php', $current); ?>" href="donate.php">Donate</a>
        </li>
        <?php endif; ?>

        <li class="nav-item">
          <a class="nav-link<?php echo navActive('listingfood.php', $current); ?>" href="listingfood.php">Listing Food</a>
        </li>

        <?php if (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'donor'): ?>
        <li class="nav-item">
          <a class="nav-link<?php echo navActive('mydonations.php', $current); ?>" href="mydonations.php">My Donations</a>
        </li>
        <?php elseif (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'ngo'): ?>
        <li class="nav-item">
          <a class="nav-link<?php echo navActive('myrequests.php', $current); ?>" href="myrequests.php">My Requests</a>
        </li>
        <?php endif; ?>

        <li class="nav-item">
          <a class="nav-link<?php echo navActive('dashboard.php', $current); ?>" href="dashboard.php">Dashboard</a>
        </li>

        <li class="nav-item">
          <a class="nav-link<?php echo navActive('about.php', $current); ?>" href="about.php">About</a>
        </li>

        <li class="nav-item">
          <a class="nav-link<?php echo navActive('ngo.php', $current); ?>" href="ngo.php">NGOs</a>
        </li>

        <li class="nav-item">
          <a class="nav-link<?php echo navActive('contact.php', $current); ?>" href="contact.php">Contact</a>
        </li>

        <?php if (isset($_SESSION['user_id'])): ?>
        <li class="nav-item">
          <a class="nav-link" href="logout.php">
            Logout <span class="badge bg-light text-success ms-1"><?php echo htmlspecialchars($_SESSION['user'] ?? ''); ?> · <?php echo htmlspecialchars(ucfirst($_SESSION['role'] ?? '')); ?></span>
          </a>
        </li>
        <?php else: ?>
        <li class="nav-item">
          <a class="nav-link<?php echo navActive('login.php', $current); ?>" href="login.php">Login</a>
        </li>
        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>
