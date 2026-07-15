<?php
include "db.php";

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = ($_POST['role'] ?? '') === 'ngo' ? 'ngo' : 'donor';

    $sql = "INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $name, $email, $password, $role);

    if($stmt->execute()){
        echo "<script>
                alert('Registration Successful');
                window.location='login.php';
              </script>";
    } else{
        echo "Email already exists.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/theme.css">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card mx-auto p-4 shadow" style="max-width:500px;">

<h2 class="text-center text-success">Register</h2>

<form method="POST">

<input type="text" name="name"
class="form-control mb-3"
placeholder="Full Name" required>

<input type="email" name="email"
class="form-control mb-3"
placeholder="Email" required>

<input type="password" name="password"
class="form-control mb-3"
placeholder="Password" required>

<label class="form-label fw-bold">I am registering as a...</label>
<div class="mb-3">

  <div class="form-check">
    <input class="form-check-input" type="radio" name="role" id="roleDonor" value="donor" checked>
    <label class="form-check-label" for="roleDonor">
      <strong>Donor</strong> — I have surplus food to give away
    </label>
  </div>

  <div class="form-check">
    <input class="form-check-input" type="radio" name="role" id="roleNgo" value="ngo">
    <label class="form-check-label" for="roleNgo">
      <strong>NGO / Volunteer</strong> — I want to request and pick up food
    </label>
  </div>

</div>

<button name="register"
class="btn btn-success w-100">
Register
</button>

</form>

<p class="mt-3 text-center">
Already have an account?
<a href="login.php">Login</a>
</p>

</div>
</div>

</body>
</html>