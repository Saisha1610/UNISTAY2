<?php
include '../config.php';

// FILTER
$where = "WHERE 1";

if(isset($_GET['search'])){
    
    $city = $_GET['city'] ?? '';
    $rent = $_GET['rent'] ?? '';
    $gender = $_GET['gender'] ?? '';

    if(!empty($city)){
        $where .= " AND city LIKE '%$city%'";
    }

    if(!empty($rent)){
        $where .= " AND rent <= '$rent'";
    }

    if(!empty($gender)){
        $where .= " AND gender='$gender'";
    }
}

$query = "SELECT * FROM pgs $where";
$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Explore PGs</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#eef2f7;
    font-family:Poppins;
}

.pg-card{
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 5px 20px rgba(0,0,0,0.2);
}

.pg-img{
    height:200px;
    object-fit:cover;
}

.carousel-inner img{
    height:200px;
    object-fit:cover;
}

.map{
    width:100%;
    height:150px;
    border:0;
}
</style>
</head>

<body>

<div class="container mt-4">

<h3 class="text-center mb-4">Explore PGs</h3>

<!-- FILTER -->
<form method="GET" class="row mb-4">

<div class="col-md-3">
<input type="text" name="city" class="form-control" placeholder="Enter City">
</div>

<div class="col-md-3">
<input type="number" name="rent" class="form-control" placeholder="Max Rent">
</div>

<div class="col-md-3">
<select name="gender" class="form-control">
<option value="">All</option>
<option value="boys">Boys</option>
<option value="girls">Girls</option>
<option value="unisex">Unisex</option>
</select>
</div>

<div class="col-md-3">
<button name="search" class="btn btn-primary w-100">Search</button>
</div>

</form>

<div class="row">

<?php while($pg=mysqli_fetch_assoc($result)){ ?>

<div class="col-md-4 mb-4">

<div class="card pg-card">

<!-- IMAGE SLIDER -->
<div id="carousel<?php echo $pg['id']; ?>" class="carousel slide" data-bs-ride="carousel">

<div class="carousel-inner">

<?php
$imgs = mysqli_query($conn,"SELECT * FROM pg_images WHERE pg_id=".$pg['id']);

$first = true;

if(mysqli_num_rows($imgs) > 0){

    while($img = mysqli_fetch_assoc($imgs)){
?>

<div class="carousel-item <?php if($first){ echo 'active'; $first=false; } ?>">
<img src="http://localhost/unistay/uploads/pg_images/<?php echo $img['image']; ?>" 
class="d-block w-100"
onerror="this.src='http://localhost/unistay/uploads/default.png'">
</div>

<?php 
    }

}else{
?>

<div class="carousel-item active">
<img src="http://localhost/unistay/uploads/default.png" class="d-block w-100">
</div>

<?php } ?>

</div>

<button class="carousel-control-prev" type="button" data-bs-target="#carousel<?php echo $pg['id']; ?>" data-bs-slide="prev">
<span class="carousel-control-prev-icon"></span>
</button>

<button class="carousel-control-next" type="button" data-bs-target="#carousel<?php echo $pg['id']; ?>" data-bs-slide="next">
<span class="carousel-control-next-icon"></span>
</button>

</div>

<!-- DETAILS -->
<div class="p-3">

<h5><?php echo $pg['pgs']; ?></h5>

<p>📍 <?php echo $pg['city']; ?></p>

<p>💰 ₹<?php echo $pg['rent']; ?></p>

<p>
👥 <?php echo $pg['gender']; ?> |
🛏 <?php echo $pg['beds']; ?>
</p>

<!-- MAP -->
<iframe class="map"
src="https://maps.google.com/maps?q=<?php echo urlencode($pg['city']); ?>&output=embed">
</iframe>

<a href="view_pg.php?id=<?php echo $pg['id']; ?>" class="btn btn-dark w-100 mt-2">View</a>

<a href="add_wishlist.php?id=<?php echo $pg['id']; ?>" class="btn btn-danger w-100 mt-2">Wishlist</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>