<?php include 'db.php'; include 'navbar.php'; ?>

<div class="container mt-5">

<form method="POST" class="card p-4">

<h4>Register</h4>

<input name="name" class="form-control mb-2" placeholder="Name">
<input name="email" class="form-control mb-2" placeholder="Email">
<input type="password" name="password" class="form-control mb-2" placeholder="Password">

<button name="register" class="btn btn-primary">Register</button>

</form>

</div>

<?php
if(isset($_POST['register'])){

$email=$_POST['email'];

$check=$conn->query("SELECT * FROM users WHERE email='$email'");

if($check->num_rows>0){
echo "<script>alert('Account already exists');</script>";
}
else{
$pass=password_hash($_POST['password'],PASSWORD_DEFAULT);

$conn->query("INSERT INTO users(name,email,password) VALUES('$_POST[name]','$email','$pass')");

session_start();
$_SESSION['user_id']=$conn->insert_id;

header("Location: complaint.php");
}
}
?>