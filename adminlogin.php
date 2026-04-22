<?php include 'db.php'; session_start(); ?>

<form method="POST" class="card p-4 mt-5 container">

<h3>Admin Login</h3>

<input name="username" class="form-control mb-2" placeholder="Username">
<input type="password" name="password" class="form-control mb-2" placeholder="Password">

<button name="login" class="btn btn-danger">Login</button>

</form>

<?php
if(isset($_POST['login'])){

$u=$_POST['username'];
$p=md5($_POST['password']);

$res=$conn->query("SELECT * FROM admin WHERE username='$u' AND password='$p'");

if($res->num_rows>0){
$_SESSION['admin']=true;
header("Location: admindashboard.php");
}
else{
echo "Invalid login";
}
}
?>