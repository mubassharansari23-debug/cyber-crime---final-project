<?php
$type = isset($_GET['type']) ? $_GET['type'] : 'General';
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';
include 'navbar.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['user_id'])){
    echo "<script>alert('Login first');window.location='login.php';</script>";
    exit();
}
?>

<div class="container mt-5">
<div class="card p-4 shadow">

<h4>File Complaint</h4>

<form method="POST" enctype="multipart/form-data">
<input type="text" name="type" value="<?php echo $type; ?>" class="form-control mb-3" readonly>
<input name="name" class="form-control mb-2" placeholder="Name" required>
<input name="phone" class="form-control mb-2" placeholder="Phone" required>
<input name="email" class="form-control mb-2" placeholder="Email" required>
<input name="address" class="form-control mb-2" placeholder="Address" required>

<textarea name="desc" class="form-control mb-2" placeholder="Description" required></textarea>

<input type="file" name="file" class="form-control mb-2">

<button name="submit" class="btn btn-danger">Submit</button>

</form>

</div>
</div>

<?php
if(isset($_POST['submit'])){

$cid = "CC".time();

$user_id = $_SESSION['user_id'];

$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$address = $_POST['address'];
$desc = $_POST['desc'];

$file = $_FILES['file']['name'];
$tmp = $_FILES['file']['tmp_name'];

if($file!=""){
    move_uploaded_file($tmp,"uploads/".$file);
}

$sql = $sql = "INSERT INTO complaints 
(complaint_id,user_id,name,phone,email,address,description,status,file,type)
VALUES('$cid','$user_id','$name','$phone','$email','$address','$desc','Pending','$file','$type')";

if($conn->query($sql)){
    echo "<script>window.location='receipt.php?cid=$cid';</script>";
    exit();
}else{
    echo $conn->error;
}
}


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    
    $mail->Username = 'your_email@gmail.com';  // your gmail
    $mail->Password = 'your_app_password';     // app password
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('your_email@gmail.com', 'Cyber Crime Portal');
    $mail->addAddress($email); // user email

    $mail->isHTML(true);
    $mail->Subject = 'Complaint Receipt';

    $mail->Body = "
        <h2>Complaint Registered Successfully</h2>
        <p><b>ID:</b> $complaint_id</p>
        <p><b>Name:</b> $name</p>
        <p><b>Status:</b> Pending</p>
    ";

    $mail->send();
    echo "Email Sent";
} catch (Exception $e) {
    echo "Email Failed: {$mail->ErrorInfo}";
}?>