<?php
session_start();
header('Content-Type: application/json');
include "db.php";
include "mailer.php";
include "partials/session_check.php";
requireLoginJson($conn);

if ($_SESSION['role'] !== 'ngo') {
    echo json_encode(["success" => false, "message" => "Only NGO accounts can request pickups. Donor accounts list food, NGO accounts collect it."]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $donation_id = intval($_POST['donation_id'] ?? 0);
    $requester_name  = $_SESSION['user'];
    $requester_email = $_SESSION['user_email'];

    if ($donation_id <= 0) {
        echo json_encode(["success" => false, "message" => "Invalid item."]);
        exit();
    }

    // Make sure the item still exists and is available
    $check = $conn->prepare("SELECT status, name, email FROM donate WHERE id = ?");
    $check->bind_param("i", $donation_id);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows === 0) {
        echo json_encode(["success" => false, "message" => "This item no longer exists."]);
        exit();
    }

    $item = $res->fetch_assoc();
    if ($item['status'] !== 'available') {
        echo json_encode(["success" => false, "message" => "This item is no longer available."]);
        exit();
    }
    $check->close();

    // Prevent the same person from requesting the same item twice while pending
    $dupe = $conn->prepare("SELECT id FROM pickup_requests WHERE donation_id = ? AND requester_email = ? AND status = 'pending'");
    $dupe->bind_param("is", $donation_id, $requester_email);
    $dupe->execute();
    if ($dupe->get_result()->num_rows > 0) {
        echo json_encode(["success" => false, "message" => "You've already requested this item. Waiting on the donor."]);
        exit();
    }
    $dupe->close();

    $stmt = $conn->prepare("INSERT INTO pickup_requests (donation_id, requester_name, requester_email) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $donation_id, $requester_name, $requester_email);

    if ($stmt->execute()) {
        send_app_email(
            $item['email'],
            "New pickup request for \"{$item['name']}\"",
            "{$requester_name} ({$requester_email}) has requested to pick up your donation \"{$item['name']}\".\n\n"
            . "Log in to My Donations to accept or reject this request:\n"
            . "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/mydonations.php"
        );
        echo json_encode(["success" => true, "message" => "Pickup requested! The donor has been notified."]);
    } else {
        echo json_encode(["success" => false, "message" => "Error: " . $stmt->error]);
    }
    $stmt->close();
}

$conn->close();
?>
