<?php
session_start();
header('Content-Type: application/json');
include "db.php";
include "partials/session_check.php";
requireLoginJson($conn);

$donation_id = intval($_GET['donation_id'] ?? 0);
$user_id = $_SESSION['user_id'];

// Confirm ownership before returning any requester data
$check = $conn->prepare("SELECT id FROM donate WHERE id = ? AND user_id = ?");
$check->bind_param("ii", $donation_id, $user_id);
$check->execute();
if ($check->get_result()->num_rows === 0) {
    echo json_encode(["success" => false, "message" => "Not your donation."]);
    exit();
}
$check->close();

$stmt = $conn->prepare("SELECT id, requester_name, requester_email, status, created_at FROM pickup_requests WHERE donation_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $donation_id);
$stmt->execute();
$res = $stmt->get_result();

$requests = [];
while ($row = $res->fetch_assoc()) {
    $requests[] = [
        "id" => $row['id'],
        "name" => htmlspecialchars($row['requester_name']),
        "email" => htmlspecialchars($row['requester_email']),
        "status" => $row['status'],
        "created_at" => $row['created_at']
    ];
}

echo json_encode(["success" => true, "requests" => $requests]);
$conn->close();
?>
