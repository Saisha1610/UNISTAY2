
<?php
session_start();
include '../config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
  header("Location: ../auth/login.php");
  exit;
}

$message = "";
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'];
  $city = $_POST['city'];
  $address = $_POST['address'];
  $rent = $_POST['rent'];
  $food = $_POST['food_available'];
  $room_option = $_POST['room_option'];
  $total_rooms = $_POST['total_rooms'];
  $description = $_POST['description'];

  // Determine room type automatically
  $room_type = ($room_option === 'whole') ? 'apartment' : 'pg';

  // Insert PG
  $sql = "INSERT INTO pgs (owner_id, name, city, address, rent, room_type, food_available, total_rooms, available_rooms, description)
          VALUES ('$user_id','$name','$city','$address','$rent','$room_type','$food','$total_rooms','$total_rooms','$description')";

  if (mysqli_query($conn, $sql)) {
    $pg_id = mysqli_insert_id($conn);

    // Handle image uploads
    // multiple image upload
    if(!empty($_FILES['images']['name'][0])){
    foreach($_FILES['images']['tmp_name'] as $key=>$tmp_name){

        $file = time()."_".$_FILES['images']['name'][$key];
        move_uploaded_file($tmp_name,"../uploads/pg_images/".$file);

        mysqli_query($conn,"INSERT INTO pg_images(pg_id,image) VALUES('$pg_id','$file')");
    }
}

    $message = "<div class='alert alert-success'>PG Added Successfully! Waiting for Admin approval.</div>";
  } else {
    $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add PG - UniStay</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="font-family:'Poppins',sans-serif;background:#f5f6fa;">

<div class="container mt-4 mb-5">
  <h2>Add New PG</h2>
  <?php echo $message; ?>
  <form method="POST" enctype="multipart/form-data" class="mt-3">
    <div class="mb-3">
      <label>PG Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>City</label>
      <input type="text" name="city" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Address</label>
      <textarea name="address" class="form-control" rows="2" required></textarea>
    </div>
    <div class="mb-3">
      <label>Rent (per month)</label>
      <input type="number" name="rent" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Food Available?</label>
      <select name="food_available" class="form-select">
        <option value="yes">Yes</option>
        <option value="no">No</option>
      </select>
    </div>

    <div class="mb-3">
      <label>Rental Type</label>
      <select name="room_option" class="form-select" required>
        <option value="bed">Bed-wise (PG)</option>
        <option value="whole">Whole Room / Apartment</option>
      </select>
    </div>

    <div class="mb-3">
      <label>Total Rooms</label>
      <input type="number" name="total_rooms" class="form-control" value="1" required>
    </div>

    <div class="mb-3">
      <label>Description</label>
      <textarea name="description" class="form-control" rows="3"></textarea>
    </div>

    <div class="mb-3">
      <label>Upload PG Photos</label>
      <input type="file" name="images[]" class="form-control" multiple accept="image/*">
    </div>

    <button type="submit" class="btn btn-success w-100">Submit for Approval</button>
  </form>
</div>

</body>
</html>