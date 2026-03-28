<?php
include '../config.php';

$student = $_SESSION['user_id'];
$owner = $_GET['owner_id'];

$query = mysqli_query($conn,"
SELECT * FROM chats 
WHERE 
(sender_id='$student' AND receiver_id='$owner') 
OR 
(sender_id='$owner' AND receiver_id='$student')
ORDER BY id ASC
");

while($row=mysqli_fetch_assoc($query)){

$class = ($row['sender_id']==$student) ? 'me' : 'other';

echo "<div class='msg $class'>".$row['message']."</div><div class='clear'></div>";
}