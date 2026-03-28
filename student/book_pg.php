<?php
session_start();
include '../config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
  header("Location: ../auth/login.php");
  exit;
}

$message = "";
$student_id = $_SESSION['user_id'];
$pg_id = $_GET['id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $move_in_date = $_POST['move_in_date'];
  $payment_proof = "";

  if (isset($_FILES['payment_screenshot']) && $_FILES['payment_screenshot']['error'] == 0) {
    $targetDir = "../uploads/payment_proofs/";
    if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
    $filename = time() . "_" . basename($_FILES["payment_screenshot"]["name"]);
    $targetFile = $targetDir . $filename;
    move_uploaded_file($_FILES["payment_screenshot"]["tmp_name"], $targetFile);
    $payment_proof = "uploads/payment_proofs/" . $filename;
  }

  $sql = "INSERT INTO bookings (pg_id, student_id, move_in_date, payment_proof, status)
          VALUES ('$pg_id','$student_id','$move_in_date','$payment_proof','pending')";
  if (mysqli_query($conn, $sql)) {
    $message = "<div class='alert alert-success'>Booking submitted! Await confirmation from Admin and Owner.</div>";
  } else {
    $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Book PG - UniStay</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="font-family:'Poppins',sans-serif;background:#f5f6fa;">
<div class="container mt-4 mb-5">
  <h2>Book This PG</h2>
  <?php echo $message; ?>
  <form method="POST" enctype="multipart/form-data" class="mt-3">
    <div class="mb-3">
      <label>Move-in Date</label>
      <input type="date" name="move_in_date" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Upload Payment Proof (Screenshot)</label>
      <input type="file" name="payment_screenshot" class="form-control" accept="image/*" required>
    </div>
    <button type="submit" class="btn btn-success w-100">Confirm Booking</button>
  </form>
</div>
</body>
</html>