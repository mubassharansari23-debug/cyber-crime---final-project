<?php
include("db.php");

if(isset($_POST['update'])){
    $id = $_POST['id'];
    $status = $_POST['status'];

    mysqli_query($conn,"UPDATE complaints SET status='$status' WHERE id=$id");

    header("Location: admindashboard.php");
}
?>