<?php
include '../config.php';

$sender = $_SESSION['user_id'];
$receiver = $_POST['owner_id'];
$msg = $_POST['msg'];

mysqli_query($conn,"INSERT INTO chats(sender_id,receiver_id,message)
VALUES('$sender','$receiver','$msg')");