<?php
session_start();
include "db.php";
include "partials/session_check.php";
requireLogin($conn);

// Platform-wide stats
$totalDonations = 0;
$foodSaved = 0;
$activeListings = 0;
$peopleReached = 0;

if ($res = $conn->query("SELECT COUNT(*) AS c FROM donate")) {
    $totalDonations = (int)($res->fetch_assoc()['c'] ?? 0);
}

if ($res = $conn->query("SELECT COALESCE(SUM(quantity),0) AS c FROM donate WHERE status != 'available'")) {
    $foodSaved = (int)($res->fetch_assoc()['c'] ?? 0);
}

if ($res = $conn->query("SELECT COUNT(*) AS c FROM donate WHERE status = 'available' AND expiry >= NOW()")) {
    $activeListings = (int)($res->fetch_assoc()['c'] ?? 0);
}

if ($res = $conn->query("SELECT COUNT(DISTINCT requester_email) AS c FROM pickup_requests WHERE status = 'accepted'")) {
    $peopleReached = (int)($res->fetch_assoc()['c'] ?? 0);
}

// Personal stats for the logged-in donor
$myDonations = 0;
$myPending = 0;
$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

if ($role === 'donor') {
    if ($stmt = $conn->prepare("SELECT COUNT(*) AS c FROM donate WHERE user_id = ?")) {
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $myDonations = (int)($stmt->get_result()->fetch_assoc()['c'] ?? 0);
        $stmt->close();
    }

    if ($stmt = $conn->prepare("SELECT COUNT(*) AS c FROM pickup_requests pr JOIN donate d ON pr.donation_id = d.id WHERE d.user_id = ? AND pr.status = 'pending'")) {
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $myPending = (int)($stmt->get_result()->fetch_assoc()['c'] ?? 0);
        $stmt->close();
    }
} else {
    // NGO account: track their own outgoing requests instead
    $user_email = $_SESSION['user_email'];

    if ($stmt = $conn->prepare("SELECT COUNT(*) AS c FROM pickup_requests WHERE requester_email = ?")) {
        $stmt->bind_param("s", $user_email);
        $stmt->execute();
        $myDonations = (int)($stmt->get_result()->fetch_assoc()['c'] ?? 0);
        $stmt->close();
    }

    if ($stmt = $conn->prepare("SELECT COUNT(*) AS c FROM pickup_requests WHERE requester_email = ? AND status = 'pending'")) {
        $stmt->bind_param("s", $user_email);
        $stmt->execute();
        $myPending = (int)($stmt->get_result()->fetch_assoc()['c'] ?? 0);
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Food Waste Rescue Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/theme.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial,sans-serif;
    background:#f5f7fa;
}

.wrapper{
    display:flex;
}

.sidebar{
    width:250px;
    min-height:100vh;
    background:#198754;
    color:white;
    transition:0.3s;
}

.sidebar.collapsed{
    width:80px;
}

.sidebar .logo{
    padding:20px;
    text-align:center;
    font-size:22px;
    font-weight:bold;
}

.sidebar ul{
    list-style:none;
    padding:0;
}

.sidebar ul li{
    padding:15px 20px;
}

.sidebar ul li a{
    color:white;
    text-decoration:none;
    display:flex;
    align-items:center;
    gap:12px;
}

.sidebar ul li:hover{
    background:rgba(255,255,255,0.15);
}

.sidebar.collapsed .menu-text{
    display:none;
}

.main-content{
    flex:1;
    padding:20px;
}

.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.card-box{
    border:none;
    border-radius:15px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.section{
    display:none;
}

.section.active{
    display:block;
}

.section-heading{
    margin-bottom:15px;
    color:#198754;
}

@media(max-width:768px){

.sidebar{
    width:80px;
}

.menu-text{
    display:none;
}

}

</style>
</head>
<body>

<div class="wrapper">

    <!-- Sidebar -->

    <div class="sidebar" id="sidebar">

        <div class="logo">
            Dashboard
        </div>

        <ul>

            <li>
                <a href="#" onclick="showSection('overview'); return false;">
                    <i class="bi bi-speedometer2"></i>
                    <span class="menu-text">Overview</span>
                </a>
            </li>

            <li>
                <a href="<?php echo $role === 'donor' ? 'mydonations.php' : 'myrequests.php'; ?>">
                    <i class="bi bi-box-seam"></i>
                    <span class="menu-text"><?php echo $role === 'donor' ? 'My Donations' : 'My Requests'; ?></span>
                </a>
            </li>

            <li>
                <a href="about.php">
                    <i class="bi bi-info-circle"></i>
                    <span class="menu-text">About</span>
                </a>
            </li>

            <li>
                <a href="ngo.php">
                    <i class="bi bi-buildings"></i>
                    <span class="menu-text">NGOs</span>
                </a>
            </li>

            <li>
                <a href="contact.php">
                    <i class="bi bi-telephone"></i>
                    <span class="menu-text">Contact</span>
                </a>
            </li>

            <li>
                <a href="#" onclick="showSection('notifications'); return false;">
                    <i class="bi bi-bell"></i>
                    <span class="menu-text">Notifications</span>
                    <?php if ($myPending > 0): ?>
                        <span class="badge bg-warning text-dark"><?php echo $myPending; ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <li>
                <a href="index.php">
                    <i class="bi bi-arrow-left"></i>
                    <span class="menu-text">Back Home</span>
                </a>
            </li>

        </ul>

    </div>

    <!-- Main Content -->

    <div class="main-content">

        <div class="topbar">

            <button class="btn btn-success" id="toggleBtn">
                ☰
            </button>

            <span class="text-muted">Welcome, <strong><?php echo htmlspecialchars($_SESSION['user']); ?></strong></span>

        </div>

        <!-- Overview -->

        <div id="overview" class="section active">

            <h5 class="section-heading">Platform-Wide</h5>

            <div class="row">

                <div class="col-md-3 mb-3">
                    <div class="card card-box p-3 text-center">
                        <h5>Total Donations</h5>
                        <h2><?php echo $totalDonations; ?></h2>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card card-box p-3 text-center">
                        <h5>Food Rescued</h5>
                        <h2><?php echo $foodSaved; ?> lbs</h2>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card card-box p-3 text-center">
                        <h5>Active Listings</h5>
                        <h2><?php echo $activeListings; ?></h2>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card card-box p-3 text-center">
                        <h5>People Reached</h5>
                        <h2><?php echo $peopleReached; ?></h2>
                    </div>
                </div>

            </div>

            <h5 class="section-heading mt-4">Your Activity</h5>

            <div class="row">

                <div class="col-md-4 mb-3">
                    <div class="card card-box p-3 text-center">
                        <h5><?php echo $role === 'donor' ? 'Your Listings' : 'Requests Sent'; ?></h5>
                        <h2><?php echo $myDonations; ?></h2>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card card-box p-3 text-center">
                        <h5>Pending Requests</h5>
                        <h2><?php echo $myPending; ?></h2>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card card-box p-3 text-center d-flex align-items-center justify-content-center">
                        <a href="<?php echo $role === 'donor' ? 'mydonations.php' : 'myrequests.php'; ?>" class="btn btn-success">
                            <?php echo $role === 'donor' ? 'Manage My Donations' : 'View My Requests'; ?>
                        </a>
                    </div>
                </div>

            </div>

        </div>

        <!-- Notifications -->

        <div id="notifications" class="section">

            <h2 class="mb-3">Notifications</h2>

            <?php if ($myPending > 0): ?>
                <div class="alert alert-warning">
                    <?php if ($role === 'donor'): ?>
                        You have <?php echo $myPending; ?> pending pickup request<?php echo $myPending === 1 ? '' : 's'; ?> waiting for a response.
                        <a href="mydonations.php" class="alert-link">Review them now</a>.
                    <?php else: ?>
                        You have <?php echo $myPending; ?> pickup request<?php echo $myPending === 1 ? '' : 's'; ?> still awaiting a response from the donor.
                        <a href="myrequests.php" class="alert-link">View status</a>.
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-success">
                    No pending requests right now — you're all caught up.
                </div>
            <?php endif; ?>

            <div class="alert alert-info">
                Tip: listings automatically stop showing once they expire, so keep expiry dates accurate.
            </div>

        </div>

    </div>

</div>

<script>

function showSection(sectionId){

    let sections =
    document.querySelectorAll('.section');

    sections.forEach(section=>{
        section.classList.remove('active');
    });

    document
    .getElementById(sectionId)
    .classList.add('active');
}

document
.getElementById('toggleBtn')
.addEventListener('click',()=>{

    document
    .getElementById('sidebar')
    .classList.toggle('collapsed');

});

</script>

</body>
</html>
