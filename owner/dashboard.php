<?php
session_start();
include '../config.php';

// AUTH CHECK
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
  header("Location: ../auth/login.php");
  exit;
}

$user_id = $_SESSION['user_id'];

// FETCH USER
$result = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Owner Dashboard - UniStay</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
  font-family:Poppins;
  background:#eef2f7;
}

.card-box{
  background:#fff;
  padding:20px;
  border-radius:15px;
  box-shadow:0 5px 20px rgba(0,0,0,0.2);
  margin-bottom:20px;
}

.chat-btn{
  text-decoration:none;
}
</style>
</head>

<body>

<div class="container mt-4">

<!-- HEADER -->
<div class="card-box d-flex justify-content-between align-items-center">
  <div>
    <h3>👨‍💼 Welcome, <?php echo htmlspecialchars($user['name']); ?></h3>
    <p class="text-muted">Manage your PG listings & chats</p>
  </div>

  <div>
    <a href="add_pg.php" class="btn btn-primary">➕ Add PG</a>
    <a href="../logout.php" class="btn btn-danger">Logout</a>
  </div>
</div>

<!-- PG LIST -->
<div class="card-box">

<h4>Your PG Listings</h4>

<?php
$pgs = mysqli_query($conn, "SELECT * FROM pgs WHERE owner_id = $user_id");

if (mysqli_num_rows($pgs) == 0) {
  echo "<p>No PG listings yet.</p>";
} else {

echo "<table class='table table-bordered mt-3'>
<thead>
<tr>
<th>PG Name</th>
<th>City</th>
<th>Rent</th>
<th>Status</th>
</tr>
</thead>
<tbody>";

while ($pg = mysqli_fetch_assoc($pgs)) {

$statusColor = ($pg['approved'] == 'approved') ? 'success' : 
               (($pg['approved'] == 'pending') ? 'warning' : 'danger');

echo "<tr>
<td>{$pg['pgs']}</td>
<td>{$pg['city']}</td>
<td>₹{$pg['rent']}</td>
<td><span class='badge bg-$statusColor'>{$pg['approved']}</span></td>
</tr>";
}

echo "</tbody></table>";
}
?>

</div>

<!-- CHAT SECTION -->
<div class="card-box">

<h4>💬 Student Chats</h4>

<?php
$chats = mysqli_query($conn,"
SELECT DISTINCT sender_id 
FROM chats 
WHERE receiver_id = '$user_id'
");

if(mysqli_num_rows($chats)==0){
    echo "<p>No chats yet.</p>";
}else{

while($c = mysqli_fetch_assoc($chats)){
?>

<a href="chat.php?student_id=<?php echo $c['sender_id']; ?>" 
class="btn btn-outline-dark w-100 mb-2 chat-btn">

💬 Chat with Student ID: <?php echo $c['sender_id']; ?>

</a>

<?php } } ?>

</div>

</div>

</body>
</html>