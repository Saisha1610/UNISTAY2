<?php
include '../config.php';

$id = $_GET['id'];

$pg = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM pgs WHERE id=$id"));
$images = mysqli_query($conn,"SELECT * FROM pg_images WHERE pg_id=$id");
?>

<!DOCTYPE html>
<html>
<head>

<title>PG Details</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
background:#f4f6f9;
font-family:Poppins;
}

.pg-box{
max-width:800px;
margin:auto;
margin-top:40px;
background:white;
padding:25px;
border-radius:15px;
box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

.pg-img{
height:200px;
object-fit:cover;
}
</style>

</head>

<body>

<div class="pg-box">

<h2 class="text-center"><?php echo $pg['pgs']; ?></h2>

<div class="row">

<?php while($img=mysqli_fetch_assoc($images)){ ?>
<div class="col-md-4 mb-2">
<img src="../uploads/pg_images/<?php echo $img['image']; ?>" class="pg-img w-100">
</div>
<?php } ?>

</div>

<hr>

<p><strong>📍 City:</strong> <?php echo $pg['city']; ?></p>
<p><strong>💰 Rent:</strong> ₹<?php echo $pg['rent']; ?></p>
<p><strong>👥 Gender:</strong> <?php echo $pg['gender']; ?></p>
<p><strong>🛏 Beds:</strong> <?php echo $pg['beds']; ?></p>

<a href="book.php?id=<?php echo $pg['id']; ?>" class="btn btn-success w-100 mt-3">Book Now</a>

</div>

</body>
</html>