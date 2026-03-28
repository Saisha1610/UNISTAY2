<?php
include '../config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

$id = $_SESSION['user_id'];

$user = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id=$id"));

?>

<!DOCTYPE html>
<html>
<head>

<title>Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
background: linear-gradient(135deg,#74ebd5,#9face6);
font-family:Poppins;
}

.card{
max-width:500px;
margin:70px auto;
padding:30px;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,0.2);
text-align:center;
}

.profile-img{
width:120px;
height:120px;
border-radius:50%;
object-fit:cover;
border:4px solid #007bff;
margin-bottom:15px;
}

.edit-btn{
margin-top:15px;
}
</style>

</head>

<body>

<div class="card">

<?php
$img = !empty($user['photo']) ? $user['photo'] : 'uploads/default.png';
?>

<img src="../<?php echo $img; ?>" class="profile-img">

<h4><?php echo $user['name']; ?></h4>

<p><strong>Email:</strong> <?php echo $user['email']; ?></p>
<p><strong>Contact:</strong> <?php echo $user['phone']; ?></p>

<a href="edit_profile.php" class="btn btn-primary edit-btn">Edit Profile</a>

</div>

</body>
</html>