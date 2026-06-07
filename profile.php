<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$id = $_SESSION['user_id'];

if(isset($_POST['upload']))
{
    $filename = $_FILES['image']['name'];
    $tempname = $_FILES['image']['tmp_name'];

    move_uploaded_file(
        $tempname,
        "uploads/".$filename
    );

    mysqli_query(
        $conn,
        "UPDATE users
         SET profile_pic='$filename'
         WHERE id=$id"
    );

    header("Location: profile.php");
    exit();
}

$result = mysqli_query(
$conn,
"SELECT * FROM users WHERE id=$id"
);

$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Profile</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

<h1>My Profile</h1>

<?php
if(!empty($user['profile_pic']))
{
?>
<center>
<img
src="uploads/<?php echo $user['profile_pic']; ?>"
width="200">
</center>
<br>
<?php
}
?>

<p><b>Username:</b> <?php echo $user['username']; ?></p>

<br>

<p><b>Email:</b> <?php echo $user['email']; ?></p>

<br><br>

<form
method="POST"
enctype="multipart/form-data">

<input
type="file"
name="image"
required>

<button
type="submit"
name="upload">
Upload Profile Picture
</button>

</form>

<br>

<a href="dashboard.php">
⬅ Back To Dashboard
</a>

</div>

</body>
</html>