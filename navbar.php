<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="bg-light border-bottom py-2">
<div class="container d-flex align-items-center">

<img src="assets/images/l1.webp" width="50">

<div class="ms-2">
<h6 class="mb-0">Cyber Crime Portal</h6>
<small>Government of India</small>
</div>

</div>
</div>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
<div class="container">

<a class="navbar-brand fw-bold" href="#">Portal</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="nav">

<ul class="navbar-nav me-auto">

<li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
<li class="nav-item"><a href="complaint_type.php" class="nav-link">Complaint</a></li>
<li class="nav-item"><a class="nav-link" href="track.php">Track</a></li>

</ul>

<div>
<a href="login.php" class="btn btn-warning me-2">Login</a>
<a href="register.php" class="btn btn-light">Register</a>
</div>

</div>
</div>
</nav>