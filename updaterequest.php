<?php
session_start();
header('Content-Type: application/json');
include "db.php";
include "mailer.php";
include "partials/session_check.php";
requireLoginJson($conn);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $request_id = intval($_POST['request_id'] ?? 0);
    $action = $_POST['action'] ?? '';
    $user_id = $_SESSION['user_id'];

    if (!in_array($action, ['accept', 'reject']) || $request_id <= 0) {
        echo json_encode(["success" => false, "message" => "Invalid request."]);
        exit();
    }

    // Confirm this request belongs to a donation owned by the logged-in user
    $sql = "SELECT pr.id, pr.donation_id, pr.requester_name, pr.requester_email, d.user_id, d.name AS item_name
            FROM pickup_requests pr
            JOIN donate d ON pr.donation_id = d.id
            WHERE pr.id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $request_id);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 0) {
        echo json_encode(["success" => false, "message" => "Request not found."]);
        exit();
    }

    $row = $res->fetch_assoc();
    if ((int)$row['user_id'] !== (int)$user_id) {
        echo json_encode(["success" => false, "message" => "You don't own this donation."]);
        exit();
    }
    $stmt->close();

    $donation_id = $row['donation_id'];
    $newStatus = $action === 'accept' ? 'accepted' : 'rejected';

    $update = $conn->prepare("UPDATE pickup_requests SET status = ? WHERE id = ?");
    $update->bind_param("si", $newStatus, $request_id);
    $update->execute();
    $update->close();

    if ($action === 'accept') {
        // Mark the donation as claimed and auto-reject any other pending requests for it
        $conn->query("UPDATE donate SET status = 'requested' WHERE id = " . intval($donation_id));

        $rejectOthers = $conn->prepare("UPDATE pickup_requests SET status = 'rejected' WHERE donation_id = ? AND id != ? AND status = 'pending'");
        $rejectOthers->bind_param("ii", $donation_id, $request_id);
        $rejectOthers->execute();
        $rejectOthers->close();
    }

    $subject = $action === 'accept'
        ? "Your pickup request was accepted!"
        : "Update on your pickup request";

    $body = $action === 'accept'
        ? "Good news — your request for \"{$row['item_name']}\" was accepted. Coordinate pickup details with the donor directly."
        : "Your request for \"{$row['item_name']}\" was declined by the donor. Check the listings page for other available items.";

    send_app_email($row['requester_email'], $subject, $body);

    echo json_encode(["success" => true, "message" => "Request " . $newStatus . "."]);
}

$conn->close();
?>
