<?php
session_start();
include("config/db.php");

$msg = "";

if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE email=?"
    );

    $stmt->bind_param("s",$email);
    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows > 0)
    {
        $user = $result->fetch_assoc();

        if(password_verify(
            $password,
            $user['password']
        ))
        {
            $_SESSION['user_id']
            = $user['id'];

            $_SESSION['username']
            = $user['username'];

            header("Location: dashboard.php");
            exit();
        }
    }

    $msg = "Invalid Email or Password";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

<h1>Login</h1>

<p style="color:red;text-align:center;">
<?php echo $msg; ?>
</p>

<form method="POST">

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
name="login">
Login
</button>

</form>

<br>

<a href="register.php">
Create New Account
</a>

</div>

</body>
</html>