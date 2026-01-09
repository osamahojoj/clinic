<?php
session_start();
include("connected.php");

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'Admin') {
    header("Location: login.php");
    exit();
}

if (isset($_POST['save_patient'])) {
    $name = $_POST['name'];
    $pass = $_POST['password'];
    
    $sql = "INSERT INTO users (name, password, role) VALUES ('$name', '$pass', 'Patient')";
    if (mysqli_query($conn, $sql)) {
        header("Location: users_list.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include("navbar.php"); ?>
    <div class="container mt-5">
        <div class="card mx-auto p-4 shadow-sm" style="max-width: 450px;">
            <h3 class="text-primary text-center mb-4">Add New Patient</h3>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold">Patient Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" name="save_patient" class="btn btn-primary w-100 fw-bold">Save Patient</button>
                <a href="users_list.php" class="btn btn-link w-100 text-secondary mt-2">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>