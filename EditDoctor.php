<?php
session_start();
include("connected.php");
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'Admin') { header("Location: login.php"); exit(); }

$id = $_GET["id"];
$res = mysqli_query($conn, "SELECT * FROM doctors WHERE docID='$id'");
$data = mysqli_fetch_assoc($res);

if(isset($_POST["b1"])){
     $name = $_POST["name"];
     $spec = $_POST["spec"];
     $sql = "UPDATE doctors SET docName='$name', specialization='$spec' WHERE docID='$id'";
     if(mysqli_query($conn, $sql)){
        header("Location: doctors.php");
        exit();
     }
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><?php include("navbar.php"); ?>
    <div class="container mt-5 col-md-5 card p-4 shadow">
        <h3 class="text-primary mb-4">Edit Doctor Data</h3>
        <form method="post">
            <div class="mb-3">
                <label>Doctor Name</label>
                <input type="text" name="name" value="<?php echo $data['docName'];?>" class="form-control">
            </div>
            <div class="mb-3">
                <label>Specialization</label>
                <input type="text" name="spec" value="<?php echo $data['specialization'];?>" class="form-control">
            </div>
            <input type="submit" name="b1" value="Update Doctor" class="btn btn-primary w-100 fw-bold">
        </form>
    </div>
</body>
</html>