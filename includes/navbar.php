<?php
if(session_status() === PHP_SESSION_NONE){
session_start();
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand fw-bold" href="#">UniStay</a>

<div class="collapse navbar-collapse justify-content-end">

<?php if(isset($_SESSION['user_id'])){ ?>

<div class="d-flex align-items-center">

<img src="../uploads/profile_photos/<?php echo $_SESSION['photo']; ?>"
style="width:35px;height:35px;border-radius:50%;margin-right:10px;object-fit:cover;">

<span class="text-white me-3">
<?php echo $_SESSION['name']; ?>
</span>

<a class="btn btn-danger btn-sm" href="../auth/logout.php">Logout</a>

</div>

<?php } ?>

</div>

</div>

</nav>