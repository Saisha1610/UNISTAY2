<?php
session_start();
include '../config.php';

if($_SESSION['role']!='admin'){
header("Location: ../auth/login.php");
}

if(isset($_GET['approve'])){
$id=$_GET['approve'];

mysqli_query($conn,"UPDATE bookings SET status='approved' WHERE id=$id");
}

if(isset($_GET['reject'])){
$id=$_GET['reject'];

mysqli_query($conn,"UPDATE bookings SET status='rejected' WHERE id=$id");
}

$query="SELECT bookings.*, users.name AS student_name, pgs.name AS pg_name
FROM bookings
JOIN users ON bookings.student_id = users.id
JOIN pgs ON bookings.pg_id = pgs.id";

$result=mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html>

<head>

<title>Manage Bookings</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2 class="mb-4">Booking Requests</h2>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Student</th>
<th>PG</th>
<th>Move In</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['student_name']; ?></td>

<td><?php echo $row['pg_name']; ?></td>

<td><?php echo $row['move_in_date']; ?></td>

<td><?php echo $row['status']; ?></td>

<td>

<a href="?approve=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">Approve</a>

<a href="?reject=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Reject</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>