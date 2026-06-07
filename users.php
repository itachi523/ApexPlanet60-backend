<?php
session_start();
include("config/db.php");

$result = mysqli_query(
$conn,
"SELECT * FROM users"
);
?>

<!DOCTYPE html>
<html>
<head>
<title>User Management</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

<h1>User Management</h1>

<a href="add_user.php">
➕ Add User
</a>

<br><br>

<table>

<tr>
<th>ID</th>
<th>Username</th>
<th>Email</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['username']; ?></td>

<td><?php echo $row['email']; ?></td>

<td>

<a href="edit_user.php?id=<?php echo $row['id']; ?>">
✏ Edit
</a>

|

<a
href="delete_user.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Are you sure?')">
🗑 Delete
</a>

</td>

</tr>

<?php } ?>

</table>

<br>

<a href="dashboard.php">
⬅ Back To Dashboard
</a>

</div>

</body>
</html>