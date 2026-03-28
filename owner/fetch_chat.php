<?php
include '../config.php';

$owner = $_SESSION['user_id'];
$student = $_GET['student_id'];

$query = mysqli_query($conn,"
SELECT * FROM chats 
WHERE 
(sender_id='$owner' AND receiver_id='$student') 
OR 
(sender_id='$student' AND receiver_id='$owner')
ORDER BY id ASC
");

while($row=mysqli_fetch_assoc($query)){

$class = ($row['sender_id']==$owner) ? 'me' : 'other';

echo "<div class='msg $class'>".$row['message']."</div><div class='clear'></div>";
}