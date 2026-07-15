<?php
session_start();
include "db.php";

$token = $_GET['token'] ?? $_POST['token'] ?? '';
$error = '';
$success = false;
$tokenValid = false;

if ($token === '') {
    $error = "Missing reset token.";
} else {
    $stmt = $conn->prepare("SELECT email FROM password_resets WHERE token = ? AND used = 0 AND expires_at >= NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        $error = "This reset link is invalid or has expired. Request a new one.";
    } else {
        $tokenValid = true;
        $resetEmail = $result->fetch_assoc()['email'];
    }
    $stmt->close();
}

if ($tokenValid && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($password !== $confirm) {
        $error = "Passwords don't match.";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $upd = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
        $upd->bind_param("ss", $hashed, $resetEmail);
        $upd->execute();
        $upd->close();

        $markUsed = $conn->prepare("UPDATE password_resets SET used = 1 WHERE token = ?");
        $markUsed->bind_param("s", $token);
        $markUsed->execute();
        $markUsed->close();

        $success = true;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
<title>Reset Password</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/theme.css">
</head>

<body class="bg-light">

<div class="container mt-5">
<div class="card mx-auto p-4 shadow" style="max-width:500px;">

<h2 class="text-center text-success">Reset Password</h2>

<?php if ($success): ?>

  <div class="alert alert-success">
    Your password has been updated. You can log in with your new password now.
  </div>
  <a href="login.php" class="btn btn-success w-100">Go to Login</a>

<?php else: ?>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <?php if ($tokenValid): ?>
  <form method="POST">
    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

    <input type="password" name="password"
    class="form-control mb-3"
    placeholder="New Password" required>

    <input type="password" name="confirm"
    class="form-control mb-3"
    placeholder="Confirm New Password" required>

    <button class="btn btn-success w-100">
      Update Password
    </button>
  </form>
  <?php else: ?>
    <a href="forgot_password.php" class="btn btn-outline-success w-100">Request A New Link</a>
  <?php endif; ?>

<?php endif; ?>

</div>
</div>

</body>
</html>
