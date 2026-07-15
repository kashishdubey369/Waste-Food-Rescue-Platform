<?php
session_start();
header('Content-Type: application/json');
include "db.php";

$myEmail = $_SESSION['user_email'] ?? null;

$sql = "SELECT * FROM donate WHERE status = 'available' AND expiry >= NOW() ORDER BY expiry ASC";
$result = $conn->query($sql);

$items = [];
while ($row = $result->fetch_assoc()) {
    $requestedByMe = false;

    if ($myEmail) {
        $check = $conn->prepare("SELECT id FROM pickup_requests WHERE donation_id = ? AND requester_email = ? AND status = 'pending'");
        $check->bind_param("is", $row['id'], $myEmail);
        $check->execute();
        $requestedByMe = $check->get_result()->num_rows > 0;
        $check->close();
    }

    $items[] = [
        "id" => (int)$row['id'],
        "name" => htmlspecialchars($row['name']),
        "category" => htmlspecialchars($row['category']),
        "location" => htmlspecialchars($row['location']),
        "email" => htmlspecialchars($row['email']),
        "quantity" => htmlspecialchars($row['quantity']),
        "expiry" => htmlspecialchars($row['expiry']),
        "image" => htmlspecialchars($row['image']),
        "requestedByMe" => $requestedByMe
    ];
}

echo json_encode(["success" => true, "items" => $items, "loggedIn" => isset($_SESSION['user_id'])]);
$conn->close();
?>
