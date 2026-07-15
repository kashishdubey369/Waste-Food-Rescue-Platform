<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: mydonations.php");
    exit();
}

$id      = intval($_POST['id'] ?? 0);
$user_id = $_SESSION['user_id'];

// Confirm ownership before touching anything
$check = $conn->prepare("SELECT image FROM donate WHERE id = ? AND user_id = ?");
$check->bind_param("ii", $id, $user_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    die("Item not found, or you don't have permission to edit it.");
}
$existing = $result->fetch_assoc();
$check->close();

$name     = $_POST['name'];
$category = $_POST['category'];
$location = $_POST['location'];
$email    = $_POST['email'];
$quantity = $_POST['quantity'];
$expiry   = $_POST['expiry'];
$image    = $existing['image'];

// Only touch the image if a new one was actually uploaded
if (!empty($_FILES['image']['name'])) {
    $originalName = basename($_FILES['image']['name']);
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($ext, $allowed)) {
        die("Invalid image type. Allowed: " . implode(", ", $allowed));
    }

    $newImage = uniqid('food_', true) . "." . $ext;
    $target = "uploads/" . $newImage;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        // Remove the old file so uploads/ doesn't fill up with orphans
        $oldPath = "uploads/" . $existing['image'];
        if (is_file($oldPath)) {
            @unlink($oldPath);
        }
        $image = $newImage;
    }
}

$sql = "UPDATE donate SET name = ?, category = ?, location = ?, email = ?, quantity = ?, expiry = ?, image = ?
        WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssssii", $name, $category, $location, $email, $quantity, $expiry, $image, $id, $user_id);

if ($stmt->execute()) {
    header("Location: mydonations.php");
    exit();
} else {
    echo "Error: " . $stmt->error;
}
$stmt->close();
$conn->close();
?>
