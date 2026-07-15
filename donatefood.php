<?php
session_start();
include "db.php";
include "partials/session_check.php";
requireLogin($conn);

if ($_SESSION['role'] !== 'donor') {
    die("Only donor accounts can list food items.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id  = $_SESSION['user_id'];
    $name     = $_POST['name'];
    $category = $_POST['category'];
    $location = $_POST['location'];
    $email    = $_POST['email'];
    $quantity = $_POST['quantity'];
    $expiry   = $_POST['expiry'];

    // Handle image upload with a safe, unique filename
    $originalName = basename($_FILES['image']['name']);
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($ext, $allowed)) {
        die("Invalid image type. Allowed: " . implode(", ", $allowed));
    }

    $image = uniqid('food_', true) . "." . $ext;
    $target = "uploads/" . $image;

    if (!is_dir("uploads")) {
        mkdir("uploads", 0777, true);
    }
    move_uploaded_file($_FILES['image']['tmp_name'], $target);

    $sql = "INSERT INTO donate (user_id, name, category, location, email, quantity, expiry, image, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'available')";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("issssiss", $user_id, $name, $category, $location, $email, $quantity, $expiry, $image);

    if ($stmt->execute()) {
        header("Location: mydonations.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
$conn->close();
?>
