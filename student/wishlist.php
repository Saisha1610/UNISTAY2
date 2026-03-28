<?php
include '../config.php';

$user_id = $_SESSION['user_id'];

$query = "SELECT p.* FROM wishlist w 
JOIN pgs p ON w.pg_id=p.id 
WHERE w.user_id='$user_id'";

$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Wishlist</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h3>My Wishlist</h3>

<div class="row">

<?php while($pg=mysqli_fetch_assoc($result)){ ?>

<div class="col-md-4 mb-3">

<div class="card p-2">

<?php
$img=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM pg_images WHERE pg_id=".$pg['id']));
?>

<img src="../uploads/pg_images/<?php echo $img['image']; ?>" width="100%">

<h5><?php echo $pg['pgs']; ?></h5>

<a href="view_pg.php?id=<?php echo $pg['id']; ?>" class="btn btn-dark">View</a>

</div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>