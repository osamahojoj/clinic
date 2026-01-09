<?php
session_start();
include("connected.php");
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'Admin') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include("navbar.php"); ?>
    <div class="container text-center mt-5">
        <div class="card shadow p-5">
            <h1>Welcome, <?php echo $_SESSION['username']; ?></h1>
           
            <hr>
            <div class="row mt-4">
                <div class="col-md-6"><a href="doctors.php" class="btn btn-primary p-4 w-100">Manage Doctors</a></div>
                <div class="col-md-6"><a href="appointments_list.php" class="btn btn-success p-4 w-100">Manage Appointments</a></div>
            </div>
        </div>
    </div>
</body>
</html>