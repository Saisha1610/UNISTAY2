<?php
session_start();
include '../config.php';

if ($_SESSION['role'] != 'admin') {
header("Location: ../auth/login.php");
}

if(isset($_GET['approve'])){
$id=$_GET['approve'];

mysqli_query($conn,"UPDATE pgs SET approved='approved' WHERE id=$id");
}

if(isset($_GET['reject'])){
$id=$_GET['reject'];

mysqli_query($conn,"UPDATE pgs SET approved='rejected' WHERE id=$id");
}

$pgs=mysqli_query($conn,"SELECT * FROM pgs");

?>

<!DOCTYPE html>
<html>
<head>

<title>Manage PGs</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2 class="mb-4">PG Approval Panel</h2>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Name</th>
<th>City</th>
<th>Rent</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($pgs)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['city']; ?></td>

<td><?php echo $row['rent']; ?></td>

<td><?php echo $row['approved']; ?></td>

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