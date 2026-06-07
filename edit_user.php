<?php
include("config/db.php");

$id = $_GET['id'];

$result = mysqli_query(
$conn,
"SELECT * FROM users WHERE id=$id"
);

$user = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $username = $_POST['username'];
    $email = $_POST['email'];

    mysqli_query(
    $conn,
    "UPDATE users
    SET username='$username',
    email='$email'
    WHERE id=$id"
    );

    header("Location: users.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit User</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

<h1>Edit User</h1>

<form method="POST">

<input
type="text"
name="username"
value="<?php echo $user['username']; ?>"
required>

<input
type="email"
name="email"
value="<?php echo $user['email']; ?>"
required>

<button
type="submit"
name="update">
Update User
</button>

</form>

<br>

<a href="users.php">
⬅ Back
</a>

</div>

</body>
</html>