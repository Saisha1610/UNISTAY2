<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>UniStay | Find a Home You Can Trust</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- 🔹 Static Background Image -->
<div class="background-holder">
  <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1920&q=80"
       class="background-img" alt="Room Background">
  <div class="blur-layer"></div>
</div>

<!-- 🔹 Centered UniStay Logo + Tagline + Dropdown -->
<div class="center-overlay text-center">
  <h1 class="logo-text">🏠 UniStay</h1>
  <p class="tagline"><strong>Don't just find a room.<br>Find a home you can trust.</strong></p>

  <div class="dropdown mt-4">
    <button class="btn btn-light btn-lg dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
      Register / Login
    </button>
    <ul class="dropdown-menu shadow-lg">
      <li><a class="dropdown-item" href="auth/register.php?role=student">Register as Student</a></li>
      <li><a class="dropdown-item" href="auth/register.php?role=owner">Register as Owner</a></li>
      <li><a class="dropdown-item" href="auth/register.php?role=admin">Register as Admin</a></li>
      <li><hr class="dropdown-divider"></li>
      <li><a class="dropdown-item" href="auth/login.php?role=student">Login as Student</a></li>
      <li><a class="dropdown-item" href="auth/login.php?role=owner">Login as Owner</a></li>
      <li><a class="dropdown-item" href="auth/login.php?role=admin">Login as Admin</a></li>
    </ul>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
