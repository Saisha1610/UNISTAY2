<?php
include '../config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$query = "SELECT b.*, p.pgs 
FROM bookings b 
JOIN pgs p ON b.pg_id = p.id 
WHERE b.user_id = '$user_id'";

$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Bookings</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h3 class="text-center mb-4">My Bookings</h3>

<?php if(mysqli_num_rows($result)>0){ ?>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<div class="card p-3 mb-3">

<h5><?php echo $row['pgs']; ?></h5>
<p>Status: <?php echo $row['status']; ?></p>

</div>

<?php } ?>

<?php } else { ?>

<h5 class="text-center">No bookings yet</h5>

<?php } ?>

</div>

</body>
</html>