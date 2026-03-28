<?php
session_start();
include("../config.php");

// check if student is logged in
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student'){
    header("Location: ../auth/login.php?role=student");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f5f7fa;
font-family:Poppins;
}

.dashboard-box{
margin-top:80px;
padding:40px;
background:white;
border-radius:15px;
box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

</style>

</head>

<body>

<div class="container">

<div class="dashboard-box text-center">

<h2>Welcome to UniStay 🎓</h2>

<p>You are logged in as <b>Student</b></p>

<hr>

<a href="#" class="btn btn-primary m-2">View PG Rooms</a>

<a href="#" class="btn btn-success m-2">My Bookings</a>

<a href="#" class="btn btn-info m-2">My Profile</a>

<a href="../auth/logout.php" class="btn btn-danger m-2">Logout</a>

</div>

</div>

</body>
</html>