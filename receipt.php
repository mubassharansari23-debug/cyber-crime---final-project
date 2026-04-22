<?php
include 'db.php';
include 'navbar.php';

if(!isset($_GET['cid'])){
    echo "Invalid";
    exit();
}

$cid = $_GET['cid'];

$res = $conn->query("SELECT * FROM complaints WHERE complaint_id='$cid'");

if($res->num_rows==0){
    echo "No Record";
    exit();
}

$row = $res->fetch_assoc();
?>

<div class="container mt-5">
<div class="card p-4 shadow">

<h3>Receipt</h3>
<p><b>Complaint Type:</b> <?php echo $row['type']; ?></p>
<p>ID: <?php echo $row['complaint_id']; ?></p>
<p>Name: <?php echo $row['name']; ?></p>
<p>Phone: <?php echo $row['phone']; ?></p>
<p>Email: <?php echo $row['email']; ?></p>
<p>Status: <?php echo $row['status']; ?></p>

<button onclick="window.print()" class="btn btn-success">Print</button>

</div>
</div>