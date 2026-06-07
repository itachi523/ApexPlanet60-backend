<?php
include("config/db.php");

if(isset($_POST['save']))
{
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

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

    $stmt->execute();

    header("Location: users.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add User</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

<h1>Add User</h1>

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
name="save">
Add User
</button>

</form>

<br>

<a href="users.php">
⬅ Back
</a>

</div>

</body>
</html>