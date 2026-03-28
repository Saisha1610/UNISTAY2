<?php
include '../includes/navbar.php';
session_start();
include '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard - UniStay</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4f6fb;
font-family:Poppins;
}

.card{
border-radius:12px;
}

</style>

</head>

<body>

<div class="container mt-5">

<h2 class="mb-4">Admin Dashboard</h2>

<div class="row">

<div class="col-md-6">
<div class="card shadow p-4 text-center">
<h4>Manage PG Listings</h4>
<a href="manage_pgs.php" class="btn btn-primary mt-3">Open</a>
</div>
</div>

<div class="col-md-6">
<div class="card shadow p-4 text-center">
<h4>Manage Bookings</h4>
<a href="manage_bookings.php" class="btn btn-success mt-3">Open</a>
</div>
</div>

</div>

</div>

</body>
</html>