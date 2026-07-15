<?php
header('Content-Type: application/json');
include "db.php";

$stats = [
    "donors" => 0,
    "meals" => 0,
    "cities" => 0,
    "matches" => 0
];

if ($res = $conn->query("SELECT COUNT(DISTINCT user_id) AS c FROM donate")) {
    $stats["donors"] = (int)($res->fetch_assoc()['c'] ?? 0);
}

if ($res = $conn->query("SELECT COALESCE(SUM(quantity),0) AS c FROM donate")) {
    $stats["meals"] = (int)($res->fetch_assoc()['c'] ?? 0);
}

if ($res = $conn->query("SELECT COUNT(DISTINCT location) AS c FROM donate")) {
    $stats["cities"] = (int)($res->fetch_assoc()['c'] ?? 0);
}

if ($res = $conn->query("SELECT COUNT(*) AS c FROM pickup_requests WHERE status = 'accepted'")) {
    $stats["matches"] = (int)($res->fetch_assoc()['c'] ?? 0);
}

echo json_encode(["success" => true, "stats" => $stats]);
$conn->close();
?>
