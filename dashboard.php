<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

<h1>
Welcome <?php echo $_SESSION['username']; ?>
</h1>

<div class="menu">

<a href="users.php">
👥 Manage Users
</a>

<a href="profile.php">
👤 My Profile
</a>

<a href="logout.php">
🚪 Logout
</a>

</div>

</div>

</body>
</html>