<?php include 'db.php'; include 'navbar.php'; ?>
<style>
    .btt
    {
        
    }
</style>
<div class="container mt-5">

<form method="POST" class="card p-4 shadow">

<h4>Track Complaint</h4>

<input name="cid" class="form-control mb-2" placeholder="Enter Complaint ID">

<button class="btn btn-primary btt" >Track</button>

</form>

<?php
if(isset($_POST['cid'])){

$res=$conn->query("SELECT * FROM complaints WHERE complaint_id='$_POST[cid]'");

if($row=$res->fetch_assoc()){
echo "<div class='alert alert-info mt-3'>";
echo "<b>Status:</b> ".$row['status']."<br>";
echo "<b>Name:</b> ".$row['name']."<br>";
echo "<b>Complaint:</b> ".$row['description'];
echo "</div>";
}
else{
echo "<div class='alert alert-danger mt-3'>Invalid ID</div>";
}
}
?>

</div>