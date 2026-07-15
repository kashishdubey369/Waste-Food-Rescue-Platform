<?php
/**
 * Call this near the top of any protected page, right after
 * session_start() and include("db.php").
 *
 * Why this exists: role and user_email were added to the session at
 * login time after some users may have already been logged in. Without
 * this, a page reading $_SESSION['role'] on one of those older sessions
 * would hit an "Undefined array key" warning — which, on an AJAX
 * endpoint, gets printed into the response body and breaks JSON parsing
 * client-side (shows up as a vague "Something went wrong" toast).
 *
 * This backfills the missing session fields from the DB instead of
 * failing, and only forces a fresh login if the account genuinely
 * doesn't exist anymore.
 */
function requireLogin($conn) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    if (!isset($_SESSION['role']) || !isset($_SESSION['user_email']) || !isset($_SESSION['user'])) {
        $stmt = $conn->prepare("SELECT name, email, role FROM users WHERE id = ?");
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            session_unset();
            session_destroy();
            header("Location: login.php");
            exit();
        }

        $user = $result->fetch_assoc();
        $_SESSION['user'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $stmt->close();
    }
}

/**
 * Same idea, but for JSON API endpoints — returns a JSON error and exits
 * instead of doing a header() redirect (which makes no sense for fetch()).
 */
function requireLoginJson($conn) {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(["success" => false, "message" => "Please log in."]);
        exit();
    }

    if (!isset($_SESSION['role']) || !isset($_SESSION['user_email']) || !isset($_SESSION['user'])) {
        $stmt = $conn->prepare("SELECT name, email, role FROM users WHERE id = ?");
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            session_unset();
            session_destroy();
            echo json_encode(["success" => false, "message" => "Your session has expired. Please log in again."]);
            exit();
        }

        $user = $result->fetch_assoc();
        $_SESSION['user'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $stmt->close();
    }
}
?>
