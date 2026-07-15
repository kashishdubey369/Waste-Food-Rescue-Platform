<?php
session_start();
include "db.php";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){

        $user = $result->fetch_assoc();

        if(password_verify($password,$user['password'])){

            $_SESSION['user'] = $user['name'];
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            header("Location: dashboard.php");
            exit();
        }
    }

    $stmt->close();

    echo "<script>alert('Invalid Email or Password');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/theme.css">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card mx-auto p-4 shadow" style="max-width:500px;">

<h2 class="text-center text-success">Login</h2>

<form method="POST">

<input type="email"
name="email"
class="form-control mb-3"
placeholder="Email"
required>

<input type="password"
name="password"
class="form-control mb-3"
placeholder="Password"
required>

<button
name="login"
class="btn btn-success w-100">
Login
</button>

</form>

<p class="mt-3 text-center">
Don't have an account?
<a href="register.php">Register</a>
</p>

<p class="text-center">
<a href="forgot_password.php" class="text-muted small">Forgot your password?</a>
</p>

</div>

</div>

</body>
</html>