<?php include("db.php"); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f6f9;
        }
        .header{
            background:#0d6efd;
            color:white;
            padding:15px;
        }
        .card{
            border-radius:12px;
        }
        table{
            background:white;
        }
    </style>
</head>

<body>

<div class="header">
    <h3>Admin Dashboard - Cyber Crime Portal</h3>
</div>

<div class="container mt-4">

    <div class="card shadow p-3">
        <h4 class="mb-3">All Complaints</h4>

        <table class="table table-bordered table-hover text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Complaint</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

<?php
$res = mysqli_query($conn,"SELECT * FROM complaints ORDER BY id DESC");

while($row = mysqli_fetch_assoc($res)){
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo substr($row['description'],0,30); ?>...</td>

    <td>
        <?php 
        if($row['status']=="Pending"){
            echo "<span class='badge bg-warning text-dark'>Pending</span>";
        }elseif($row['status']=="In Process"){
            echo "<span class='badge bg-info text-dark'>In Process</span>";
        }else{
            echo "<span class='badge bg-success'>Resolved</span>";
        }
        ?>
    </td>

    <td>
        <form method="POST" action="update.php" class="d-flex gap-2">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

            <select name="status" class="form-select form-select-sm">
                <option>Pending</option>
                <option>In Process</option>
                <option>Resolved</option>
            </select>

            <button name="update" class="btn btn-sm btn-primary">Update</button>
        </form>

        <a href="delete.php?id=<?php echo $row['id']; ?>" 
           class="btn btn-sm btn-danger mt-2"
           onclick="return confirm('Delete this complaint?')">
           Delete
        </a>
    </td>
</tr>

<?php } ?>

            </tbody>
        </table>
    </div>

</div>

</body>
</html>