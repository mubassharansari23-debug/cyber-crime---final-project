
<?php include 'db.php'; include 'navbar.php'; ?>

<div class="container mt-5">

<form method="POST" class="card p-4">

<h4>Login</h4>

<input name="email" class="form-control mb-2" placeholder="Email">
<input type="password" name="password" class="form-control mb-2" placeholder="Password">

<button name="login" class="btn btn-success">Login</button>

</form>

</div>

<?php
if(isset($_POST['login'])){

$res=$conn->query("SELECT * FROM users WHERE email='$_POST[email]'");
$row=$res->fetch_assoc();

if(password_verify($_POST['password'],$row['password'])){
session_start();
$_SESSION['user_id']=$row['id'];
header("Location: complaint.php");
}
}
?>