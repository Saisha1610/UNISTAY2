<?php
include '../config.php';

$user_id = $_SESSION['user_id'];
$pg_id = $_GET['id'];

mysqli_query($conn,"INSERT INTO wishlist (user_id, pg_id) VALUES ('$user_id','$pg_id')");

header("Location: wishlist.php");
?>