<?php
include '../config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

$pg_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// SAFE INSERT
$query = "INSERT INTO bookings (user_id, pg_id, status) 
VALUES ('$user_id', '$pg_id', 'Pending')";

if(mysqli_query($conn,$query)){
    echo "<script>alert('Booking Successful'); window.location='my_bookings.php';</script>";
}else{
    echo "Error: ".mysqli_error($conn);
}
?>