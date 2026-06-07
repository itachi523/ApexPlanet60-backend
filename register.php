<?php
include("config/db.php");

$message = "";

if(isset($_POST['register']))
{
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
        "INSERT INTO users(username,email,password)
         VALUES(?,?,?)"
    );

    $stmt->bind_param(
        "sss",
        $username,
        $email,
        $password
    );

    if($stmt->execute())
    {
        $message = "Registration Successful";
    }
    else
    {
        $message = "Registration Failed";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

<h1>Register</h1>

<p><?php echo $message; ?></p>

<form method="POST">

<input
type="text"
name="username"
placeholder="Username"
required>

<input
type="email"
name="email"
placeholder="Email"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button
type="submit"
name="register">
Register
</button>

</form>

<br>

<a href="login.php">
Already have an account? Login
</a>

</div>

</body>
</html>