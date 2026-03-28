<?php
include '../config.php';

$id = $_SESSION['user_id'];

$user = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id=$id"));

if(isset($_POST['update'])){

$name = $_POST['name'];
$phone = $_POST['phone'];

mysqli_query($conn,"UPDATE users SET name='$name', phone='$phone' WHERE id=$id");

echo "<script>alert('Profile Updated'); window.location='profile.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
background:#eef2f7;
}

.form-box{
max-width:400px;
margin:80px auto;
background:white;
padding:25px;
border-radius:15px;
box-shadow:0 5px 20px rgba(0,0,0,0.2);
}
</style>

</head>

<body>

<div class="form-box">

<h4 class="text-center">Edit Profile</h4>

<form method="POST">

<input type="text" name="name" value="<?php echo $user['name']; ?>" class="form-control mb-3">

<input type="text" name="phone" value="<?php echo $user['phone']; ?>" class="form-control mb-3">

<button name="update" class="btn btn-success w-100">Update</button>

</form>

</div>

</body>
</html>