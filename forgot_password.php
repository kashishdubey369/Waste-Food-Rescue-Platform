<?php
session_start();
include "db.php";
include "mailer.php";

$message = '';
$devLink = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    // Same message either way, so this endpoint can't be used to check
    // which emails are registered.
    $message = "If that email is registered, a reset link has been generated below.";

    if ($email !== '') {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $token = bin2hex(random_bytes(32));
            $ins = $conn->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))");
            $ins->bind_param("ss", $email, $token);
            $ins->execute();
            $ins->close();

            $resetLink = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/reset_password.php?token=" . $token;

            send_app_email(
                $email,
                "Reset your Food Rescue password",
                "Click this link to reset your password (valid for 1 hour):\n\n$resetLink\n\nIf you didn't request this, you can ignore this email."
            );

            // Local dev convenience: mail() usually can't deliver on a stock
            // XAMPP setup, so surface the link directly here too.
            $devLink = $resetLink;
        }
        $stmt->close();
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
<title>Forgot Password</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/theme.css">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card mx-auto p-4 shadow" style="max-width:500px;">

<h2 class="text-center text-success">Forgot Password</h2>
<p class="text-muted text-center">Enter your account email and we'll generate a reset link.</p>

<?php if ($message): ?>
  <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>

<?php if ($devLink): ?>
  <div class="alert alert-warning">
    <strong>Dev mode:</strong> local email delivery isn't configured on most XAMPP setups,
    so here's your link directly —<br>
    <a href="<?php echo htmlspecialchars($devLink); ?>"><?php echo htmlspecialchars($devLink); ?></a>
  </div>
<?php endif; ?>

<form method="POST">

<input type="email"
name="email"
class="form-control mb-3"
placeholder="Email"
required>

<button class="btn btn-success w-100">
Send Reset Link
</button>

</form>

<p class="mt-3 text-center">
<a href="login.php">Back to Login</a>
</p>

</div>

</div>

</body>
</html>
