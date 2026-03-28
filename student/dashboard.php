<?php
include '../config.php';

// Session check
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

$name = $_SESSION['name'];
?>

<!DOCTYPE html>
<html>
<head>

<title>Student Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
font-family:Poppins;
background:#f4f6f9;
}

/* Sidebar */
.sidebar{
width:220px;
height:100vh;
background:#2c3e50;
color:white;
position:fixed;
padding-top:20px;
}

.sidebar a{
display:block;
color:white;
padding:12px;
text-decoration:none;
}

.sidebar a:hover{
background:#34495e;
}

/* Main */
.main{
margin-left:220px;
padding:20px;
}

.card{
border-radius:15px;
}

</style>

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

<h4 class="text-center">UniStay</h4>

<a href="dashboard.php">🏠 Home</a>
<a href="search.php">🔍 Search PGs</a>
<a href="my_bookings.php">📋 My Bookings</a>
<a href="wishlist.php">❤️ Wishlist</a>
<a href="profile.php">👤 Profile</a>
<a href="../auth/logout.php">🚪 Logout</a>

</div>

<!-- MAIN -->
<div class="main">

<h2>Welcome, <?php echo $name; ?> 👋</h2>

<div class="row mt-4">

<div class="col-md-4">
<div class="card p-3 shadow">
<h5>Total Bookings</h5>
<p>View your bookings</p>
</div>
</div>

<div class="col-md-4">
<div class="card p-3 shadow">
<h5>Wishlist</h5>
<p>Saved PGs</p>
</div>
</div>

<div class="col-md-4">
<div class="card p-3 shadow">
<h5>Search PG</h5>
<p>Find best PGs</p>
</div>
</div>

</div>

</div>

</body>
</html>