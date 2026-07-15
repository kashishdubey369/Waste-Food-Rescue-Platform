<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "db.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $user_id = $_SESSION['user_id'];

    // Only allow deleting a donation that belongs to the logged-in user
    $sql = "DELETE FROM donate WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $id, $user_id);

    if ($stmt->execute()) {
        header("Location: mydonations.php");
        exit();
    } else {
        echo "Error deleting item: " . $stmt->error;
    }
    $stmt->close();
}
$conn->close();
?>
